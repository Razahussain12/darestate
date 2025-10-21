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
// Export CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="user_feedbacks.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Name', 'Message', 'Rating', 'Date']);
    $rows = $pdo->query('SELECT name, message, rating, created_at FROM feedback ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        fputcsv($out, [$row['name'], $row['message'], $row['rating'], $row['created_at']]);
    }
    fclose($out);
    exit;
}
// Handle AJAX actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    $input = json_decode(file_get_contents('php://input'), true);
    if ($input['action'] === 'fetch') {
        $search = trim($input['search'] ?? '');
        $page = max(1, intval($input['page'] ?? 1));
        $perPage = 10;
        $where = $search ? 'WHERE name LIKE ? OR message LIKE ? OR rating LIKE ?' : '';
        $params = $search ? ["%$search%", "%$search%", "%$search%"] : [];
        $total = $pdo->prepare("SELECT COUNT(*) FROM feedback $where");
        $total->execute($params);
        $totalRows = $total->fetchColumn();
        $offset = ($page-1)*$perPage;
        $stmt = $pdo->prepare("SELECT * FROM feedback $where ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode([
            'rows' => $rows,
            'total' => $totalRows,
            'page' => $page,
            'perPage' => $perPage
        ]);
        exit;
    } elseif ($input['action'] === 'delete') {
        $id = intval($input['id']);
        $stmt = $pdo->prepare('DELETE FROM feedback WHERE id=?');
        $ok = $stmt->execute([$id]);
        echo json_encode(['success' => $ok]);
        exit;
    } elseif ($input['action'] === 'view') {
        $id = intval($input['id']);
        $stmt = $pdo->prepare('SELECT * FROM feedback WHERE id=?');
        $stmt->execute([$id]);
        $fb = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode(['fb' => $fb]);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Feedbacks | DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<?php require_once 'sidebar.php'; ?>
<main class="ml-64 max-w-4xl mx-auto py-12 px-4">
    <h1 class="text-2xl font-bold text-blue-900 mb-6">User Feedbacks</h1>
    <div class="flex justify-between items-center mb-4">
        <input id="fbSearch" type="text" placeholder="Search feedbacks..." class="px-3 py-2 border rounded w-64 focus:outline-none focus:ring-2 focus:ring-blue-700">
        <a href="feedbacks.php?export=csv" class="bg-blue-900 text-yellow-400 px-4 py-2 rounded font-semibold hover:bg-blue-800 transition ml-4">Export CSV</a>
    </div>
    <div id="feedbacksTableWrap"></div>
</main>
<script>
let fbPage = 1;
let fbSearch = '';
function fetchFeedbacks() {
    fetch('feedbacks.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({ action: 'fetch', search: fbSearch, page: fbPage })
    })
    .then(res => res.json())
    .then(data => {
        renderFeedbacksTable(data.rows, data.total, data.page, data.perPage);
    });
}
function renderFeedbacksTable(rows, total, page, perPage) {
    let html = `<table class=\"min-w-full bg-white rounded shadow divide-y divide-gray-200\">
        <thead class=\"bg-blue-900 text-yellow-400\">
            <tr>
                <th class=\"px-4 py-2\">Name</th>
                <th class=\"px-4 py-2\">Message</th>
                <th class=\"px-4 py-2\">Rating</th>
                <th class=\"px-4 py-2\">Date</th>
                <th class=\"px-4 py-2 text-center\">Actions</th>
            </tr>
        </thead>
        <tbody>`;
    if (rows.length === 0) {
        html += `<tr><td colspan=\"5\" class=\"text-center text-gray-400 py-6\">No feedbacks found.</td></tr>`;
    } else {
        rows.forEach(fb => {
            html += `<tr data-id=\"${fb.id}\">
                <td class=\"px-4 py-2\">${fb.name ? fb.name.replace(/</g, '&lt;') : ''}</td>
                <td class=\"px-4 py-2 truncate max-w-xs\">${fb.message ? fb.message.replace(/</g, '&lt;') : ''}</td>
                <td class=\"px-4 py-2\">${fb.rating ? '★'.repeat(fb.rating) : ''}</td>
                <td class=\"px-4 py-2\">${fb.created_at}</td>
                <td class=\"px-4 py-2 text-center flex gap-2 justify-center\">
                    <button class=\"view-btn text-blue-900 hover:text-yellow-500\" data-id=\"${fb.id}\"><i class=\"fas fa-eye\"></i></button>
                    <button class=\"delete-btn text-red-600 hover:text-yellow-500\" data-id=\"${fb.id}\"><i class=\"fas fa-trash\"></i></button>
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
    html += `<button class=\"px-3 py-1 rounded ${page<=1?'bg-gray-200 text-gray-400':'bg-blue-900 text-yellow-400 hover:bg-blue-800'}\" ${page<=1?'disabled':''} onclick=\"fbPrevPage()\">Prev</button>`;
    html += `<button class=\"px-3 py-1 rounded ${page>=totalPages?'bg-gray-200 text-gray-400':'bg-blue-900 text-yellow-400 hover:bg-blue-800'}\" ${page>=totalPages?'disabled':''} onclick=\"fbNextPage(${totalPages})\">Next</button>`;
    html += `</div></div>`;
    document.getElementById('feedbacksTableWrap').innerHTML = html;
    attachFbTableEvents();
}
function fbPrevPage() { if (fbPage > 1) { fbPage--; fetchFeedbacks(); } }
function fbNextPage(totalPages) { if (fbPage < totalPages) { fbPage++; fetchFeedbacks(); } }
document.getElementById('fbSearch').addEventListener('input', function() {
    fbSearch = this.value;
    fbPage = 1;
    fetchFeedbacks();
});
function attachFbTableEvents() {
    document.querySelectorAll('.view-btn').forEach(btn => {
        btn.onclick = function() {
            const id = this.getAttribute('data-id');
            fetch('feedbacks.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ action: 'view', id })
            })
            .then(res => res.json())
            .then(res => {
                const fb = res.fb;
                Swal.fire({
                    title: 'Feedback Details',
                    html: `<div class='text-left'>
                        <b>Name:</b> ${fb.name ? fb.name.replace(/</g, '&lt;') : ''}<br>
                        <b>Date:</b> ${fb.created_at}<br>
                        <b>Rating:</b> ${fb.rating ? '★'.repeat(fb.rating) : ''}<br>
                        <b>Message:</b><br><div class='bg-gray-100 rounded p-2 mt-1'>${fb.message ? fb.message.replace(/</g, '&lt;').replace(/\n/g, '<br>') : ''}</div>
                    </div>`,
                    showCloseButton: true,
                    showConfirmButton: false,
                    width: 600
                });
            });
        };
    });
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.onclick = function() {
            const id = this.getAttribute('data-id');
            Swal.fire({
                title: 'Delete feedback?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete',
                confirmButtonColor: '#d33',
            }).then(result => {
                if (result.isConfirmed) {
                    fetch('feedbacks.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: JSON.stringify({ action: 'delete', id })
                    })
                    .then(res => res.json())
                    .then(res => {
                        if (res.success) {
                            Swal.fire('Deleted!', 'Feedback deleted.', 'success');
                            fetchFeedbacks();
                        } else {
                            Swal.fire('Error', res.error || 'Could not delete feedback.', 'error');
                        }
                    });
                }
            });
        };
    });
}
document.addEventListener('DOMContentLoaded', fetchFeedbacks);
</script>
</body>
</html> 




