<?php
header('Content-Type: application/json');
require_once '../partials/db.php';
require_once '../vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$jwt_secret = 'your_jwt_secret_key';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Publicly allow GET requests for site settings
    $stmt = $pdo->query('SELECT * FROM site_settings ORDER BY id');
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    exit;
}

// Only require JWT for POST (admin) actions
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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? '';
    if ($action === 'add') {
        $key = trim($input['setting_key'] ?? '');
        $value = trim($input['setting_value'] ?? '');
        if (!$key) send(false, [], 'Setting key required.');
        $stmt = $pdo->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
        $stmt->execute([$key, $value]);
        send(true, [], 'Setting added.');
    }
    if ($action === 'delete') {
        $id = intval($input['id'] ?? 0);
        if (!$id) send(false, [], 'ID required.');
        $stmt = $pdo->prepare('DELETE FROM site_settings WHERE id=?');
        $stmt->execute([$id]);
        send(true, [], 'Setting deleted.');
    }
    if ($action === 'reset') {
        $id = intval($input['id'] ?? 0);
        if (!$id) send(false, [], 'ID required.');
        $stmt = $pdo->prepare('UPDATE site_settings SET setting_value = default_value WHERE id=?');
        $stmt->execute([$id]);
        $stmt2 = $pdo->prepare('SELECT setting_value FROM site_settings WHERE id=?');
        $stmt2->execute([$id]);
        $row = $stmt2->fetch();
        send(true, ['setting_value' => $row ? $row['setting_value'] : null], 'Setting reset to default.');
    }
    if ($action === 'upload_logo') {
        if (!isset($_FILES['logo']) || !is_uploaded_file($_FILES['logo']['tmp_name'])) {
            send(false, [], 'No file uploaded.');
        }
        $file = $_FILES['logo'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            send(false, [], 'Invalid file type. Allowed: jpg, jpeg, png, gif, webp.');
        }
        if ($file['size'] > 5 * 1024 * 1024) { // 5MB limit
            send(false, [], 'File too large. Max 5MB allowed.');
        }
        $uploadDir = __DIR__ . '/../images/logo/';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0777, true)) {
            send(false, [], 'Failed to create logo directory. Check permissions.');
        }
        $newName = 'logo_' . uniqid() . '.' . $ext;
        $dest = $uploadDir . $newName;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            send(false, [], 'Failed to save file. Check folder permissions.');
        }
        $relPath = 'images/logo/' . $newName;
        // Remove old logo file if exists
        $stmt = $pdo->prepare('SELECT setting_value FROM site_settings WHERE setting_key=?');
        $stmt->execute(['site_logo']);
        $old = $stmt->fetchColumn();
        if ($old && file_exists(__DIR__ . '/../' . $old)) @unlink(__DIR__ . '/../' . $old);
        // Update DB
        $stmt = $pdo->prepare('UPDATE site_settings SET setting_value=? WHERE setting_key=?');
        $stmt->execute([$relPath, 'site_logo']);
        send(true, ['logo_path' => $relPath], 'Logo updated.');
    }
    if ($action === 'update') {
        $id = intval($input['id'] ?? 0);
        $key = trim($input['setting_key'] ?? '');
        $value = trim($input['setting_value'] ?? '');
        if (!$id && !$key) send(false, [], 'ID or setting_key required.');
        if ($id) {
            $stmt = $pdo->prepare('UPDATE site_settings SET setting_value=? WHERE id=?');
            $stmt->execute([$value, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
            $stmt->execute([$key, $value]);
        }
        send(true, [], 'Setting updated.');
    }
}
send(false, [], 'Invalid request.'); 




