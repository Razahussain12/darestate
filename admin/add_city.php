<?php
// Standardized admin authentication
require_once 'auth_admin.php';

require_once '../partials/db.php';
require_once '../vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
$jwt_secret = 'your_jwt_secret_key';
if (!isset($_COOKIE['dar_jwt'])) {
    header('Location: login.php'); exit;
}
try {
    $payload = JWT::decode($_COOKIE['dar_jwt'], new Key($jwt_secret, 'HS256'));
    if (!isset($payload->role) || $payload->role !== 'admin') {
        header('Location: login.php'); exit;
    }
} catch (Exception $e) {
    header('Location: login.php'); exit;
}
$msg = '';
$states = $pdo->query('SELECT id, name FROM state ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    $state_id = intval($_POST['state_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    if ($state_id && $name) {
        $stmt = $pdo->prepare('INSERT INTO city (state_id, name) VALUES (?, ?)');
        if ($stmt->execute([$state_id, $name])) {
            $msg = '<div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">City added successfully!</div>';
        } else {
            $msg = '<div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">Error adding city.</div>';
        }
    } else {
        $msg = '<div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">State and city name are required.</div>';
    }
}
// AJAX for table actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    $input = json_decode(file_get_contents('php://input'), true);
    if ($input['action'] === 'edit') {
        $id = intval($input['id']);
        $name = trim($input['name']);
        $state_id = intval($input['state_id']);
        $stmt = $pdo->prepare('UPDATE city SET name=?, state_id=? WHERE id=?');
        $ok = $stmt->execute([$name, $state_id, $id]);
        echo json_encode(['success' => $ok]);
        exit;
    } elseif ($input['action'] === 'delete') {
        $id = intval($input['id']);
        $stmt = $pdo->prepare('DELETE FROM city WHERE id=?');
        $ok = $stmt->execute([$id]);
        echo json_encode(['success' => $ok]);
        exit;
    } elseif ($input['action'] === 'fetch') {
        $search = trim($input['search'] ?? '');
        $page = max(1, intval($input['page'] ?? 1));
        $perPage = 10;
        $where = $search ? 'WHERE city.name LIKE ? OR state.name LIKE ?' : '';
        $params = $search ? ["%$search%", "%$search%"] : [];
        $total = $pdo->prepare("SELECT COUNT(*) FROM city JOIN state ON city.state_id = state.id $where");
        $total->execute($params);
        $totalRows = $total->fetchColumn();
        $offset = ($page-1)*$perPage;
        $stmt = $pdo->prepare("SELECT city.id, city.name, state.name AS state_name, city.state_id FROM city JOIN state ON city.state_id = state.id $where ORDER BY state.name, city.name LIMIT $perPage OFFSET $offset");
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode([
            'rows' => $rows,
            'total' => $totalRows,
            'page' => $page,
            'perPage' => $perPage,
            'states' => $states
        ]);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add City | DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<?php require_once 'sidebar.php'; ?>
<main class="ml-64 max-w-3xl mx-auto py-12 px-4">
    <h1 class="text-2xl font-bold text-blue-900 mb-6">Add City</h1>
    <?= $msg ?>
    <form method="post" class="bg-white rounded shadow p-6 flex flex-col gap-4">
        <label class="font-semibold text-blue-900">State</label>
        <select name="state_id" class="px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" required>
            <option value="">Select State</option>
            <?php foreach ($states as $state): ?>
                <option value="<?= $state['id'] ?>"><?= htmlspecialchars($state['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <label class="font-semibold text-blue-900">City Name</label>
        <input type="text" name="name" class="px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Enter city name" required>
        <button type="submit" class="bg-blue-900 text-yellow-400 px-4 py-2 rounded font-semibold hover:bg-blue-800 transition">Add City</button>
    </form>
    <div class="mt-10">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-blue-900">All Cities</h2>
            <input id="citySearch" type="text" placeholder="Search cities or states..." class="px-3 py-2 border rounded w-64 focus:outline-none focus:ring-2 focus:ring-blue-700">
        </div>
        <div id="citiesTableWrap"></div>
    </div>
</main>
<script>
let cityPage = 1;
let citySearch = '';
let cityStates = <?php echo json_encode($states); ?>;
function fetchCities() {
    fetch('add_city.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({ action: 'fetch', search: citySearch, page: cityPage })
    })
    .then(res => res.json())
    .then(data => {
        cityStates = data.states;
        renderCitiesTable(data.rows, data.total, data.page, data.perPage);
    });
}
function renderCitiesTable(rows, total, page, perPage) {
    let html = `<table class=\"min-w-full bg-white rounded shadow divide-y divide-gray-200\">
        <thead class=\"bg-blue-900 text-yellow-400\">
            <tr>
                <th class=\"px-4 py-2 text-left\">City Name</th>
                <th class=\"px-4 py-2 text-left\">State</th>
                <th class=\"px-4 py-2 text-center\">Actions</th>
            </tr>
        </thead>
        <tbody id=\"citiesTbody\">`;
    if (rows.length === 0) {
        html += `<tr><td colspan=\"3\" class=\"text-center text-gray-400 py-6\">No cities found.</td></tr>`;
    } else {
        rows.forEach(city => {
            html += `<tr data-id=\"${city.id}\">
                <td class=\"px-4 py-2\">${city.name.replace(/</g, '&lt;')}</td>
                <td class=\"px-4 py-2\">${city.state_name.replace(/</g, '&lt;')}</td>
                <td class=\"px-4 py-2 text-center flex gap-2 justify-center\">
                    <button class=\"edit-btn text-blue-900 hover:text-yellow-500\" data-id=\"${city.id}\" data-name=\"${city.name.replace(/"/g, '&quot;')}\" data-state_id=\"${city.state_id}\"><i class=\"fas fa-edit\"></i></button>
                    <button class=\"delete-btn text-red-600 hover:text-yellow-500\" data-id=\"${city.id}\"><i class=\"fas fa-trash\"></i></button>
                </td>
            </tr>`;
        });
    }
    html += `</tbody></table>`;
    // Pagination
    const totalPages = Math.ceil(total/perPage);
    html += `<div class=\"flex justify-between items-center mt-4\">`;
    html += `<span class=\"text-sm text-gray-600\">Page ${page} of ${totalPages || 1}</span>`;
    html += `<div class=\"flex gap-2\">`;
    html += `<button class=\"px-3 py-1 rounded ${page<=1?'bg-gray-200 text-gray-400':'bg-blue-900 text-yellow-400 hover:bg-blue-800'}\" ${page<=1?'disabled':''} onclick=\"cityPrevPage()\">Prev</button>`;
    html += `<button class=\"px-3 py-1 rounded ${page>=totalPages?'bg-gray-200 text-gray-400':'bg-blue-900 text-yellow-400 hover:bg-blue-800'}\" ${page>=totalPages?'disabled':''} onclick=\"cityNextPage(${totalPages})\">Next</button>`;
    html += `</div></div>`;
    document.getElementById('citiesTableWrap').innerHTML = html;
    attachCityTableEvents();
}
function cityPrevPage() { if (cityPage > 1) { cityPage--; fetchCities(); } }
function cityNextPage(totalPages) { if (cityPage < totalPages) { cityPage++; fetchCities(); } }
document.getElementById('citySearch').addEventListener('input', function() {
    citySearch = this.value;
    cityPage = 1;
    fetchCities();
});
function attachCityTableEvents() {
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.onclick = function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const state_id = this.getAttribute('data-state_id');
            let stateOptions = cityStates.map(s => `<option value=\"${s.id}\" ${s.id == state_id ? 'selected' : ''}>${s.name}</option>`).join('');
            Swal.fire({
                title: 'Edit City',
                html: `<input id=\"swal-city-name\" class=\"swal2-input\" value=\"${name}\" placeholder=\"City Name\">
                       <select id=\"swal-state-id\" class=\"swal2-input\">${stateOptions}</select>`,
                focusConfirm: false,
                showCancelButton: true,
                confirmButtonText: 'Save',
                preConfirm: () => {
                    const newName = document.getElementById('swal-city-name').value.trim();
                    const newStateId = document.getElementById('swal-state-id').value;
                    if (!newName) {
                        Swal.showValidationMessage('City name required');
                        return false;
                    }
                    if (!newStateId) {
                        Swal.showValidationMessage('State required');
                        return false;
                    }
                    return { newName, newStateId };
                }
            }).then(result => {
                if (result.isConfirmed && result.value) {
                    fetch('add_city.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: JSON.stringify({ action: 'edit', id, name: result.value.newName, state_id: result.value.newStateId })
                    })
                    .then(res => res.json())
                    .then(res => {
                        if (res.success) {
                            Swal.fire('Saved!', 'City updated.', 'success');
                            fetchCities();
                        } else {
                            Swal.fire('Error', res.error || 'Could not update city.', 'error');
                        }
                    });
                }
            });
        };
    });
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.onclick = function() {
            const id = this.getAttribute('data-id');
            Swal.fire({
                title: 'Delete city?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete',
                confirmButtonColor: '#d33',
            }).then(result => {
                if (result.isConfirmed) {
                    fetch('add_city.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: JSON.stringify({ action: 'delete', id })
                    })
                    .then(res => res.json())
                    .then(res => {
                        if (res.success) {
                            Swal.fire('Deleted!', 'City deleted.', 'success');
                            fetchCities();
                        } else {
                            Swal.fire('Error', res.error || 'Could not delete city.', 'error');
                        }
                    });
                }
            });
        };
    });
}
document.addEventListener('DOMContentLoaded', fetchCities);
</script>
</body>
</html> 




