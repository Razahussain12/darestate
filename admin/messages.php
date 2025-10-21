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
    header('Content-Disposition: attachment; filename="user_messages.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Name', 'Email', 'Phone', 'Message', 'Date']);
    $rows = $pdo->query('SELECT name, email, phone, message, created_at FROM contact_messages ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        fputcsv($out, [$row['name'], $row['email'], $row['phone'], $row['message'], $row['created_at']]);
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
        $where = $search ? 'WHERE name LIKE ? OR email LIKE ? OR phone LIKE ? OR message LIKE ?' : '';
        $params = $search ? ["%$search%", "%$search%", "%$search%", "%$search%"] : [];
        $total = $pdo->prepare("SELECT COUNT(*) FROM contact_messages $where");
        $total->execute($params);
        $totalRows = $total->fetchColumn();
        $offset = ($page-1)*$perPage;
        $stmt = $pdo->prepare("SELECT * FROM contact_messages $where ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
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
        $stmt = $pdo->prepare('DELETE FROM contact_messages WHERE id=?');
        $ok = $stmt->execute([$id]);
        echo json_encode(['success' => $ok]);
        exit;
    } elseif ($input['action'] === 'view') {
        $id = intval($input['id']);
        $stmt = $pdo->prepare('SELECT * FROM contact_messages WHERE id=?');
        $stmt->execute([$id]);
        $msg = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode(['msg' => $msg]);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Messages | DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<?php require_once 'sidebar.php'; ?>
<main class="ml-64 max-w-4xl mx-auto py-12 px-4">
    <h1 class="text-2xl font-bold text-blue-900 mb-6">User Messages</h1>
    <div class="flex justify-between items-center mb-4">
        <input id="msgSearch" type="text" placeholder="Search messages..." class="px-3 py-2 border rounded w-64 focus:outline-none focus:ring-2 focus:ring-blue-700">
        <a href="messages.php?export=csv" class="bg-blue-900 text-yellow-400 px-4 py-2 rounded font-semibold hover:bg-blue-800 transition ml-4">Export CSV</a>
    </div>
    <div id="messagesTableWrap"></div>
</main>
<script>
let msgPage = 1;
let msgSearch = '';
function fetchMessages() {
    fetch('messages.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify({ action: 'fetch', search: msgSearch, page: msgPage })
    })
    .then(res => res.json())
    .then(data => {
        renderMessagesTable(data.rows, data.total, data.page, data.perPage);
    });
}
function renderMessagesTable(rows, total, page, perPage) {
    let html = `<table class=\"min-w-full bg-white rounded shadow divide-y divide-gray-200\">
        <thead class=\"bg-blue-900 text-yellow-400\">
            <tr>
                <th class=\"px-4 py-2\">Name</th>
                <th class=\"px-4 py-2\">Email</th>
                <th class=\"px-4 py-2\">Phone</th>
                <th class=\"px-4 py-2\">Message</th>
                <th class=\"px-4 py-2\">Date</th>
                <th class=\"px-4 py-2 text-center\">Actions</th>
            </tr>
        </thead>
        <tbody>`;
    if (rows.length === 0) {
        html += `<tr><td colspan=\"6\" class=\"text-center text-gray-400 py-6\">No messages found.</td></tr>`;
    } else {
        rows.forEach(msg => {
            html += `<tr data-id=\"${msg.id}\">
                <td class=\"px-4 py-2\">${msg.name ? msg.name.replace(/</g, '&lt;') : ''}</td>
                <td class=\"px-4 py-2\">${msg.email ? msg.email.replace(/</g, '&lt;') : ''}</td>
                <td class=\"px-4 py-2\">${msg.phone ? msg.phone.replace(/</g, '&lt;') : ''}</td>
                <td class=\"px-4 py-2 truncate max-w-xs\">${msg.message ? msg.message.replace(/</g, '&lt;') : ''}</td>
                <td class=\"px-4 py-2\">${msg.created_at}</td>
                <td class=\"px-4 py-2 text-center flex gap-2 justify-center\">
                    <button class=\"view-btn text-blue-900 hover:text-yellow-500\" data-id=\"${msg.id}\"><i class=\"fas fa-eye\"></i></button>
                    <button class=\"delete-btn text-red-600 hover:text-yellow-500\" data-id=\"${msg.id}\"><i class=\"fas fa-trash\"></i></button>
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
    html += `<button class=\"px-3 py-1 rounded ${page<=1?'bg-gray-200 text-gray-400':'bg-blue-900 text-yellow-400 hover:bg-blue-800'}\" ${page<=1?'disabled':''} onclick=\"msgPrevPage()\">Prev</button>`;
    html += `<button class=\"px-3 py-1 rounded ${page>=totalPages?'bg-gray-200 text-gray-400':'bg-blue-900 text-yellow-400 hover:bg-blue-800'}\" ${page>=totalPages?'disabled':''} onclick=\"msgNextPage(${totalPages})\">Next</button>`;
    html += `</div></div>`;
    document.getElementById('messagesTableWrap').innerHTML = html;
    attachMsgTableEvents();
}
function msgPrevPage() { if (msgPage > 1) { msgPage--; fetchMessages(); } }
function msgNextPage(totalPages) { if (msgPage < totalPages) { msgPage++; fetchMessages(); } }
document.getElementById('msgSearch').addEventListener('input', function() {
    msgSearch = this.value;
    msgPage = 1;
    fetchMessages();
});
function attachMsgTableEvents() {
    document.querySelectorAll('.view-btn').forEach(btn => {
        btn.onclick = function() {
            const id = this.getAttribute('data-id');
            fetch('messages.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ action: 'view', id })
            })
            .then(res => res.json())
            .then(res => {
                const msg = res.msg;
                Swal.fire({
                    title: 'Message Details',
                    html: `<div class='text-left'>
                        <b>Name:</b> ${msg.name ? msg.name.replace(/</g, '&lt;') : ''}<br>
                        <b>Email:</b> ${msg.email ? msg.email.replace(/</g, '&lt;') : ''}<br>
                        <b>Phone:</b> ${msg.phone ? msg.phone.replace(/</g, '&lt;') : ''}<br>
                        <b>Date:</b> ${msg.created_at}<br>
                        <b>Message:</b><br><div class='bg-gray-100 rounded p-2 mt-1'>${msg.message ? msg.message.replace(/</g, '&lt;').replace(/\n/g, '<br>') : ''}</div>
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
                title: 'Delete message?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete',
                confirmButtonColor: '#d33',
            }).then(result => {
                if (result.isConfirmed) {
                    fetch('messages.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: JSON.stringify({ action: 'delete', id })
                    })
                    .then(res => res.json())
                    .then(res => {
                        if (res.success) {
                            Swal.fire('Deleted!', 'Message deleted.', 'success');
                            fetchMessages();
                        } else {
                            Swal.fire('Error', res.error || 'Could not delete message.', 'error');
                        }
                    });
                }
            });
        };
    });
}
document.addEventListener('DOMContentLoaded', fetchMessages);
</script>
</body>
</html> 




