<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');
require_once '../partials/db.php';
require_once '../partials/upload_helper.php';
require_once '../vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$jwt_secret = 'your_jwt_secret_key';
if (!isset($_COOKIE['dar_jwt'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}
try {
    $payload = JWT::decode($_COOKIE['dar_jwt'], new Key($jwt_secret, 'HS256'));
    if (!isset($payload->role) || $payload->role !== 'admin') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
} catch (Exception $e) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}
function send($success, $data = [], $error = '') {
    echo json_encode(['success' => $success, 'data' => $data, 'message' => $success ? $data : '', 'error' => $error]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'GET' || (isset($_GET['action']) && $_GET['action'] === 'list')) {
    $stmt = $pdo->query('SELECT * FROM properties ORDER BY id DESC');
    send(true, $stmt->fetchAll());
}
$input = json_decode(file_get_contents('php://input'), true);
$action = $_POST['action'] ?? ($input['action'] ?? '');
if ($action === 'add') {
    $title = trim($_POST['title'] ?? $input['title'] ?? '');
    $description = trim($_POST['description'] ?? $input['description'] ?? '');
    $price = $_POST['price'] ?? $input['price'] ?? '';
    $size = $_POST['size'] ?? $input['size'] ?? '';
    $address = trim($_POST['address'] ?? $input['address'] ?? '');
    $city_id = intval($_POST['city_id'] ?? $input['city_id'] ?? 0);
    $state_id = intval($_POST['state_id'] ?? $input['state_id'] ?? 0);
    $type = trim($_POST['type'] ?? $input['type'] ?? '');
    $status = trim($_POST['status'] ?? $input['status'] ?? '');
    $added_by = $payload->id ?? 0;
    $added_role = $payload->role ?? '';
    $created_at = date('Y-m-d H:i:s');
    if (!$title || strlen($title) < 3) send(false, [], 'Title is required (min 3 chars).');
    if (!$price || !is_numeric($price) || $price < 0) send(false, [], 'Price must be a positive number.');
    if (!$size || !is_numeric($size) || $size < 0) send(false, [], 'Size must be a positive number.');
    if (!$address || strlen($address) < 5) send(false, [], 'Address is required (min 5 chars).');
    if (!$city_id) send(false, [], 'City is required.');
    if (!$state_id) send(false, [], 'State is required.');
    if (!$type) send(false, [], 'Type is required.');
    if (!in_array($status, ['pending','approved','sold','rented'])) send(false, [], 'Invalid status.');
    $stmt = $pdo->prepare('INSERT INTO properties (title, description, price, size, address, city_id, state_id, type, status, video, added_by, added_role, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$title, $description, $price, $size, $address, $city_id, $state_id, $type, $status, null, $added_by, $added_role, $created_at]);
    $property_id = $pdo->lastInsertId();
    
    // Handle video upload if provided
    if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
        $fileTmpName = $_FILES['video']['tmp_name'];
        $fileName = $_FILES['video']['name'];
        $fileType = $_FILES['video']['type'];
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
        $uniqueFileName = uniqid() . '_' . time() . '.' . $fileExtension;
        $uploadDir = __DIR__ . '/../images/videos/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $uploadPath = $uploadDir . $uniqueFileName;
        $dbPath = 'images/videos/' . $uniqueFileName;
        if (!move_uploaded_file($fileTmpName, $uploadPath)) {
            error_log('Video upload failed (add): Could not move file from ' . $fileTmpName . ' to ' . $uploadPath);
            send(false, [], 'Video upload failed. Could not move file.');
        }
        if (!file_exists($uploadPath)) {
            error_log('Video upload failed (add): File does not exist after move: ' . $uploadPath);
            send(false, [], 'Video upload failed. File missing after move.');
        }
        $stmt = $pdo->prepare('UPDATE properties SET video = ? WHERE id = ?');
        $stmt->execute([$dbPath, $property_id]);
    }
    // Handle images
    if (!empty($_FILES['images']['name'][0])) {
        $uploadDir = __DIR__ . '/../images/properties/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        foreach ($_FILES['images']['tmp_name'] as $idx => $tmpName) {
            $name = basename($_FILES['images']['name'][$idx]);
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg','jpeg','png'])) continue;
            $newName = uniqid('propimg_') . '.' . $ext;
            $dest = $uploadDir . $newName;
            if (move_uploaded_file($tmpName, $dest)) {
                $relPath = 'images/properties/' . $newName;
                $pdo->prepare('INSERT INTO property_images (property_id, image_path) VALUES (?, ?)')->execute([$property_id, $relPath]);
            }
        }
    }
    // Handle features
    if (isset($_POST['features'])) {
        $features = $_POST['features'];
    } else {
        $features = [];
        foreach ($_POST as $k => $v) {
            if (preg_match('/^features\\[(\\d+)\\]\\[key\\]$/', $k, $m)) {
                $idx = $m[1];
                $features[$idx]['key'] = $v;
            }
            if (preg_match('/^features\\[(\\d+)\\]\\[value\\]$/', $k, $m)) {
                $idx = $m[1];
                $features[$idx]['value'] = $v;
            }
        }
    }
    foreach ($features as $f) {
        $key = trim($f['key'] ?? '');
        $value = trim($f['value'] ?? '');
        if ($key && $value) {
            $pdo->prepare('INSERT INTO property_features (property_id, feature_key, feature_value) VALUES (?, ?, ?)')->execute([$property_id, $key, $value]);
        }
    }
    send(true, ['id'=>$property_id], 'Property added successfully.');
}
if ($action === 'edit') {
    $id = intval($_POST['id'] ?? $input['id'] ?? 0);
    $title = trim($_POST['title'] ?? $input['title'] ?? '');
    $description = trim($_POST['description'] ?? $input['description'] ?? '');
    $price = $_POST['price'] ?? $input['price'] ?? '';
    $size = $_POST['size'] ?? $input['size'] ?? '';
    $address = trim($_POST['address'] ?? $input['address'] ?? '');
    $city_id = intval($_POST['city_id'] ?? $input['city_id'] ?? 0);
    $state_id = intval($_POST['state_id'] ?? $input['state_id'] ?? 0);
    $type = trim($_POST['type'] ?? $input['type'] ?? '');
    $status = trim($_POST['status'] ?? $input['status'] ?? '');
    if (!$id) send(false, [], 'Invalid property ID.');
    if (!$title || strlen($title) < 3) send(false, [], 'Title is required (min 3 chars).');
    if (!$price || !is_numeric($price) || $price < 0) send(false, [], 'Price must be a positive number.');
    if (!$size || !is_numeric($size) || $size < 0) send(false, [], 'Size must be a positive number.');
    if (!$address || strlen($address) < 5) send(false, [], 'Address is required (min 5 chars).');
    if (!$city_id) send(false, [], 'City is required.');
    if (!$state_id) send(false, [], 'State is required.');
    if (!$type) send(false, [], 'Type is required.');
    if (!in_array($status, ['pending','approved','sold','rented'])) send(false, [], 'Invalid status.');
    $stmt = $pdo->prepare('UPDATE properties SET title=?, description=?, price=?, size=?, address=?, city_id=?, state_id=?, type=?, status=? WHERE id=?');
    $stmt->execute([$title, $description, $price, $size, $address, $city_id, $state_id, $type, $status, $id]);
    
    // Handle video upload if provided
    if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
        $fileTmpName = $_FILES['video']['tmp_name'];
        $fileName = $_FILES['video']['name'];
        $fileType = $_FILES['video']['type'];
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
        $uniqueFileName = uniqid() . '_' . time() . '.' . $fileExtension;
        $uploadDir = __DIR__ . '/../images/videos/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $uploadPath = $uploadDir . $uniqueFileName;
        $dbPath = 'images/videos/' . $uniqueFileName;
        if (!move_uploaded_file($fileTmpName, $uploadPath)) {
            error_log('Video upload failed (edit): Could not move file from ' . $fileTmpName . ' to ' . $uploadPath);
            send(false, [], 'Video upload failed. Could not move file.');
        }
        if (!file_exists($uploadPath)) {
            error_log('Video upload failed (edit): File does not exist after move: ' . $uploadPath);
            send(false, [], 'Video upload failed. File missing after move.');
        }
        $stmt = $pdo->prepare('UPDATE properties SET video = ? WHERE id = ?');
        $stmt->execute([$dbPath, $id]);
    }
    // Handle new images
    if (!empty($_FILES['images']['name'][0])) {
        $uploadDir = __DIR__ . '/../images/properties/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        foreach ($_FILES['images']['tmp_name'] as $idx => $tmpName) {
            $name = basename($_FILES['images']['name'][$idx]);
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg','jpeg','png'])) continue;
            $newName = uniqid('propimg_') . '.' . $ext;
            $dest = $uploadDir . $newName;
            if (move_uploaded_file($tmpName, $dest)) {
                $relPath = 'images/properties/' . $newName;
                $pdo->prepare('INSERT INTO property_images (property_id, image_path) VALUES (?, ?)')->execute([$id, $relPath]);
            }
        }
    }
    // Handle features: delete old, insert new
    $pdo->prepare('DELETE FROM property_features WHERE property_id=?')->execute([$id]);
    if (isset($_POST['features'])) {
        $features = $_POST['features'];
    } else {
        $features = [];
        foreach ($_POST as $k => $v) {
            if (preg_match('/^features\\[(\\d+)\\]\\[key\\]$/', $k, $m)) {
                $idx = $m[1];
                $features[$idx]['key'] = $v;
            }
            if (preg_match('/^features\\[(\\d+)\\]\\[value\\]$/', $k, $m)) {
                $idx = $m[1];
                $features[$idx]['value'] = $v;
            }
        }
    }
    foreach ($features as $f) {
        $key = trim($f['key'] ?? '');
        $value = trim($f['value'] ?? '');
        if ($key && $value) {
            $pdo->prepare('INSERT INTO property_features (property_id, feature_key, feature_value) VALUES (?, ?, ?)')->execute([$id, $key, $value]);
        }
    }
    send(true, ['id'=>$id], 'Property updated successfully.');
}
if ($action === 'delete') {
    $id = intval($input['id'] ?? 0);
    if (!$id) send(false, [], 'Invalid property ID.');
    // Delete images from disk and DB
    $imgs = $pdo->prepare('SELECT image_path FROM property_images WHERE property_id=?');
    $imgs->execute([$id]);
    foreach ($imgs->fetchAll() as $img) {
        $imgPath = __DIR__ . '/../' . $img['image_path'];
        if (file_exists($imgPath)) @unlink($imgPath);
    }
    $pdo->prepare('DELETE FROM property_images WHERE property_id=?')->execute([$id]);
    $pdo->prepare('DELETE FROM property_features WHERE property_id=?')->execute([$id]);
    $stmt = $pdo->prepare('DELETE FROM properties WHERE id=?');
    $stmt->execute([$id]);
    send(true, 'Property deleted successfully.');
}
if ($action === 'get_images') {
    $property_id = intval($input['property_id'] ?? 0);
    if (!$property_id) send(false, [], 'Invalid property ID.');
    $stmt = $pdo->prepare('SELECT id, image_path FROM property_images WHERE property_id=?');
    $stmt->execute([$property_id]);
    // Fetch features
    $fstmt = $pdo->prepare('SELECT id, feature_key, feature_value FROM property_features WHERE property_id=?');
    $fstmt->execute([$property_id]);
    $features = $fstmt->fetchAll();
    echo json_encode(['success'=>true, 'data'=>$stmt->fetchAll(), 'features'=>$features]);
    exit;
}
if ($action === 'delete_image') {
    $img_id = intval($input['id'] ?? 0);
    if (!$img_id) send(false, [], 'Invalid image ID.');
    $stmt = $pdo->prepare('SELECT image_path FROM property_images WHERE id=?');
    $stmt->execute([$img_id]);
    $img = $stmt->fetch();
    if ($img && file_exists(__DIR__ . '/../' . $img['image_path'])) {
        @unlink(__DIR__ . '/../' . $img['image_path']);
    }
    $pdo->prepare('DELETE FROM property_images WHERE id=?')->execute([$img_id]);
    send(true, 'Image deleted.');
}
send(false, [], 'Invalid request.'); 




