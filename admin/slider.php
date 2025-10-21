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
$upload_dir = '../images/sliders/';
if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
// Handle AJAX actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $caption = trim($_POST['caption'] ?? '');
        $link = trim($_POST['link'] ?? '');
        $sort_order = intval($_POST['sort_order'] ?? 0);
        $image_path = '';
        if (isset($_FILES['image']) && $_FILES['image']['tmp_name']) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $fname = uniqid('slider_', true) . '.' . $ext;
            $target = $upload_dir . $fname;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $image_path = 'images/sliders/' . $fname;
            }
        }
        if ($image_path) {
            $stmt = $pdo->prepare('INSERT INTO sliders (image_path, caption, link, sort_order) VALUES (?, ?, ?, ?)');
            $ok = $stmt->execute([$image_path, $caption, $link, $sort_order]);
            echo json_encode(['success' => $ok]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Image required']);
        }
        exit;
    } elseif (isset($_POST['action']) && $_POST['action'] === 'edit') {
        $id = intval($_POST['id']);
        $caption = trim($_POST['caption'] ?? '');
        $link = trim($_POST['link'] ?? '');
        $sort_order = intval($_POST['sort_order'] ?? 0);
        $image_path = trim($_POST['current_image'] ?? '');
        if (isset($_FILES['image']) && $_FILES['image']['tmp_name']) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $fname = uniqid('slider_', true) . '.' . $ext;
            $target = $upload_dir . $fname;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $image_path = 'images/sliders/' . $fname;
            }
        }
        $stmt = $pdo->prepare('UPDATE sliders SET image_path=?, caption=?, link=?, sort_order=? WHERE id=?');
        $ok = $stmt->execute([$image_path, $caption, $link, $sort_order, $id]);
        echo json_encode(['success' => $ok]);
        exit;
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $id = intval($_POST['id']);
        $stmt = $pdo->prepare('DELETE FROM sliders WHERE id=?');
        $ok = $stmt->execute([$id]);
        echo json_encode(['success' => $ok]);
        exit;
    } elseif (isset($_POST['action']) && $_POST['action'] === 'fetch') {
        $rows = $pdo->query('SELECT * FROM sliders ORDER BY sort_order, id')->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['rows' => $rows]);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slider Management | DAR ESTATE</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<?php require_once 'sidebar.php'; ?>
<main class="ml-64 max-w-3xl mx-auto py-12 px-4">
    <h1 class="text-2xl font-bold text-blue-900 mb-6">Home Page Slider</h1>
    <form id="addSliderForm" class="bg-white rounded shadow p-6 flex flex-col gap-4 mb-10" enctype="multipart/form-data">
        <h2 class="text-lg font-bold text-blue-900 mb-2">Add New Slide</h2>
        <div class="flex flex-col md:flex-row gap-4">
            <input type="file" name="image" accept="image/*" required class="px-3 py-2 border rounded w-full md:w-1/3">
            <input type="text" name="caption" placeholder="Caption" class="px-3 py-2 border rounded w-full md:w-1/3">
            <input type="text" name="link" placeholder="Link (optional)" class="px-3 py-2 border rounded w-full md:w-1/3">
            <input type="number" name="sort_order" placeholder="Sort Order" class="px-3 py-2 border rounded w-32" min="0" value="0">
        </div>
        <button type="submit" class="bg-blue-900 text-yellow-400 px-4 py-2 rounded font-semibold hover:bg-blue-800 transition w-40">Add Slide</button>
    </form>
    <div id="sliderTableWrap"></div>
</main>
<script>
function fetchSliders() {
    const formData = new FormData();
    formData.append('action', 'fetch');
    fetch('slider.php', { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(res => res.json())
        .then(data => renderSliderTable(data.rows));
}
function renderSliderTable(rows) {
    let html = `<table class=\"min-w-full bg-white rounded shadow divide-y divide-gray-200\">
        <thead class=\"bg-blue-900 text-yellow-400\">
            <tr>
                <th class=\"px-4 py-2\">Image</th>
                <th class=\"px-4 py-2\">Caption</th>
                <th class=\"px-4 py-2\">Link</th>
                <th class=\"px-4 py-2\">Sort</th>
                <th class=\"px-4 py-2 text-center\">Actions</th>
            </tr>
        </thead>
        <tbody>`;
    if (rows.length === 0) {
        html += `<tr><td colspan=\"5\" class=\"text-center text-gray-400 py-6\">No slides found.</td></tr>`;
    } else {
        rows.forEach(slide => {
            html += `<tr data-id=\"${slide.id}\">
                <td class=\"px-4 py-2\"><img src="../${slide.image_path}" class=\"h-16 rounded shadow\" style=\"max-width:120px\"></td>
                <td class=\"px-4 py-2\">${slide.caption ? slide.caption.replace(/</g, '&lt;') : ''}</td>
                <td class=\"px-4 py-2\"><a href="${slide.link ? slide.link.replace(/"/g, '&quot;') : '#'}" class=\"text-blue-700 underline\" target="_blank">${slide.link ? slide.link.replace(/</g, '&lt;') : ''}</a></td>
                <td class=\"px-4 py-2\">${slide.sort_order}</td>
                <td class=\"px-4 py-2 text-center flex gap-2 justify-center\">
                    <button class=\"edit-btn text-blue-900 hover:text-yellow-500\" data-id=\"${slide.id}\" data-caption=\"${slide.caption ? slide.caption.replace(/"/g, '&quot;') : ''}\" data-link=\"${slide.link ? slide.link.replace(/"/g, '&quot;') : ''}\" data-sort=\"${slide.sort_order}\" data-image=\"${slide.image_path}\"><i class=\"fas fa-edit\"></i></button>
                    <button class=\"delete-btn text-red-600 hover:text-yellow-500\" data-id=\"${slide.id}\"><i class=\"fas fa-trash\"></i></button>
                </td>
            </tr>`;
        });
    }
    html += `</tbody></table>`;
    document.getElementById('sliderTableWrap').innerHTML = html;
    attachSliderTableEvents();
}
var addSliderForm = document.getElementById('addSliderForm');
if (addSliderForm) {
    addSliderForm.onsubmit = function(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        formData.append('action', 'add');
        fetch('slider.php', { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    Swal.fire('Added!', 'Slide added.', 'success');
                    form.reset();
                    fetchSliders();
                } else {
                    Swal.fire('Error', res.error || 'Could not add slide.', 'error');
                }
            });
    };
}
function attachSliderTableEvents() {
    var tableWrap = document.getElementById('sliderTableWrap');
    if (!tableWrap) return;
    tableWrap.onclick = function(e) {
        var target = e.target;
        // If the click is on an <i> inside a button, get the button
        if (target.tagName === 'I' && target.parentElement.tagName === 'BUTTON') {
            target = target.parentElement;
        }
        if (target.classList.contains('edit-btn')) {
            const id = target.getAttribute('data-id');
            const caption = target.getAttribute('data-caption');
            const link = target.getAttribute('data-link');
            const sort = target.getAttribute('data-sort');
            const image = target.getAttribute('data-image');
            Swal.fire({
                title: 'Edit Slide',
                html: `<img src="../${image}" class=\"h-16 rounded shadow mb-2\"><br>
                       <input id=\"swal-caption\" class=\"swal2-input\" value=\"${caption || ''}\" placeholder=\"Caption\">
                       <input id=\"swal-link\" class=\"swal2-input\" value=\"${link || ''}\" placeholder=\"Link\">
                       <input id=\"swal-sort\" class=\"swal2-input\" type=\"number\" value=\"${sort || 0}\" placeholder=\"Sort Order\">
                       <input id=\"swal-image\" type=\"file\" class=\"swal2-file\" accept=\"image/*\">`,
                focusConfirm: false,
                showCancelButton: true,
                confirmButtonText: 'Save',
                preConfirm: () => {
                    return {
                        caption: document.getElementById('swal-caption').value,
                        link: document.getElementById('swal-link').value,
                        sort_order: document.getElementById('swal-sort').value,
                        image: document.getElementById('swal-image').files[0]
                    };
                }
            }).then(result => {
                if (result.isConfirmed && result.value) {
                    const formData = new FormData();
                    formData.append('action', 'edit');
                    formData.append('id', id);
                    formData.append('caption', result.value.caption);
                    formData.append('link', result.value.link);
                    formData.append('sort_order', result.value.sort_order);
                    formData.append('current_image', image);
                    if (result.value.image) formData.append('image', result.value.image);
                    fetch('slider.php', { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(res => res.json())
                        .then(res => {
                            if (res.success) {
                                Swal.fire('Saved!', 'Slide updated.', 'success');
                                fetchSliders();
                            } else {
                                Swal.fire('Error', res.error || 'Could not update slide.', 'error');
                            }
                        });
                }
            });
        } else if (target.classList.contains('delete-btn')) {
            const id = target.getAttribute('data-id');
            Swal.fire({
                title: 'Delete slide?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete',
                confirmButtonColor: '#d33',
            }).then(result => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('action', 'delete');
                    formData.append('id', id);
                    fetch('slider.php', { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(res => res.json())
                        .then(res => {
                            if (res.success) {
                                Swal.fire('Deleted!', 'Slide deleted.', 'success');
                                fetchSliders();
                            } else {
                                Swal.fire('Error', res.error || 'Could not delete slide.', 'error');
                            }
                        });
                }
            });
        }
    };
}
document.addEventListener('DOMContentLoaded', fetchSliders);
</script>
</body>
</html> 




