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
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    $name = trim($_POST['name'] ?? '');
    if ($name) {
        $stmt = $pdo->prepare('INSERT INTO state (name) VALUES (?)');
        if ($stmt->execute([$name])) {
            $msg = '<div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">State added successfully!</div>';
        } else {
            $msg = '<div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">Error adding state.</div>';
        }
    } else {
        $msg = '<div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">State name is required.</div>';
    }
}
// AJAX for table actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    $input = json_decode(file_get_contents('php://input'), true);
    if ($input['action'] === 'edit') {
        $id = intval($input['id']);
        $name = trim($input['name']);
        $stmt = $pdo->prepare('UPDATE state SET name=? WHERE id=?');
        $ok = $stmt->execute([$name, $id]);
        echo json_encode(['success' => $ok]);
        exit;
    } elseif ($input['action'] === 'delete') {
        $id = intval($input['id']);
        $stmt = $pdo->prepare('DELETE FROM state WHERE id=?');
        $ok = $stmt->execute([$id]);
        echo json_encode(['success' => $ok]);
        exit;
    } elseif ($input['action'] === 'fetch') {
        $search = trim($input['search'] ?? '');
        $page = max(1, intval($input['page'] ?? 1));
        $perPage = 10;
        $where = $search ? 'WHERE name LIKE ?' : '';
        $params = $search ? ["%$search%"] : [];
        $total = $pdo->prepare("SELECT COUNT(*) FROM state $where");
        $total->execute($params);
        $totalRows = $total->fetchColumn();
        $offset = ($page-1)*$perPage;
        $stmt = $pdo->prepare("SELECT * FROM state $where ORDER BY name LIMIT $perPage OFFSET $offset");
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode([
            'rows' => $rows,
            'total' => $totalRows,
            'page' => $page,
            'perPage' => $perPage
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
    <title>Add State | DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<?php require_once 'sidebar.php'; ?>
<main class="ml-64 max-w-2xl mx-auto py-12 px-4">
    <h1 class="text-2xl font-bold text-blue-900 mb-6">Add State</h1>
    <?= $msg ?>
    <form method="post" class="bg-white rounded shadow p-6 flex flex-col gap-4">
        <label class="font-semibold text-blue-900">State Name</label>
        <input type="text" name="name" class="px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-700" placeholder="Enter state name" required>
        <button type="submit" class="bg-blue-900 text-yellow-400 px-4 py-2 rounded font-semibold hover:bg-blue-800 transition">Add State</button>
    </form>
    <div class="mt-10">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold text-blue-900">All States</h2>
            <input id="stateSearch" type="text" placeholder="Search states..." class="px-3 py-2 border rounded w-64 focus:outline-none focus:ring-2 focus:ring-blue-700">
        </div>
        <div id="statesTableWrap"></div>
    </div>
</main>
<script>
let statePage = 1;
let stateSearch = '';
function fetchStates() {
    fetch('add_state.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({ action: 'fetch', search: stateSearch, page: statePage })
    })
    .then(res => res.json())
    .then(data => {
        renderStatesTable(data.rows, data.total, data.page, data.perPage);
    });
}
function renderStatesTable(rows, total, page, perPage) {
    let html = `<table class=\"min-w-full bg-white rounded shadow divide-y divide-gray-200\">
        <thead class=\"bg-blue-900 text-yellow-400\">
            <tr>
                <th class=\"px-4 py-2 text-left\">State Name</th>
                <th class=\"px-4 py-2 text-center\">Actions</th>
            </tr>
        </thead>
        <tbody id=\"statesTbody\">`;
    if (rows.length === 0) {
        html += `<tr><td colspan=\"2\" class=\"text-center text-gray-400 py-6\">No states found.</td></tr>`;
    } else {
        rows.forEach(state => {
            html += `<tr data-id=\"${state.id}\">
                <td class=\"px-4 py-2\">${state.name.replace(/</g, '&lt;')}</td>
                <td class=\"px-4 py-2 text-center flex gap-2 justify-center\">
                    <button class=\"edit-btn text-blue-900 hover:text-yellow-500\" data-id=\"${state.id}\" data-name=\"${state.name.replace(/"/g, '&quot;')}\"><i class=\"fas fa-edit\"></i></button>
                    <button class=\"delete-btn text-red-600 hover:text-yellow-500\" data-id=\"${state.id}\"><i class=\"fas fa-trash\"></i></button>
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
    html += `<button class=\"px-3 py-1 rounded ${page<=1?'bg-gray-200 text-gray-400':'bg-blue-900 text-yellow-400 hover:bg-blue-800'}\" ${page<=1?'disabled':''} onclick=\"statePrevPage()\">Prev</button>`;
    html += `<button class=\"px-3 py-1 rounded ${page>=totalPages?'bg-gray-200 text-gray-400':'bg-blue-900 text-yellow-400 hover:bg-blue-800'}\" ${page>=totalPages?'disabled':''} onclick=\"stateNextPage(${totalPages})\">Next</button>`;
    html += `</div></div>`;
    document.getElementById('statesTableWrap').innerHTML = html;
    attachStateTableEvents();
}
function statePrevPage() { if (statePage > 1) { statePage--; fetchStates(); } }
function stateNextPage(totalPages) { if (statePage < totalPages) { statePage++; fetchStates(); } }
document.getElementById('stateSearch').addEventListener('input', function() {
    stateSearch = this.value;
    statePage = 1;
    fetchStates();
});
function attachStateTableEvents() {
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.onclick = function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            Swal.fire({
                title: 'Edit State',
                input: 'text',
                inputValue: name,
                showCancelButton: true,
                confirmButtonText: 'Save',
                preConfirm: (newName) => {
                    if (!newName.trim()) {
                        Swal.showValidationMessage('State name required');
                        return false;
                    }
                    return newName.trim();
                }
            }).then(result => {
                if (result.isConfirmed) {
                    fetch('add_state.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: JSON.stringify({ action: 'edit', id, name: result.value })
                    })
                    .then(res => res.json())
                    .then(res => {
                        if (res.success) {
                            Swal.fire('Saved!', 'State updated.', 'success');
                            fetchStates();
                        } else {
                            Swal.fire('Error', res.error || 'Could not update state.', 'error');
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
                title: 'Delete state?',
                text: 'This will also delete all cities in this state!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete',
                confirmButtonColor: '#d33',
            }).then(result => {
                if (result.isConfirmed) {
                    fetch('add_state.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: JSON.stringify({ action: 'delete', id })
                    })
                    .then(res => res.json())
                    .then(res => {
                        if (res.success) {
                            Swal.fire('Deleted!', 'State deleted.', 'success');
                            fetchStates();
                        } else {
                            Swal.fire('Error', res.error || 'Could not delete state.', 'error');
                        }
                    });
                }
            });
        };
    });
}
document.addEventListener('DOMContentLoaded', fetchStates);
</script>
</body>
</html> 




