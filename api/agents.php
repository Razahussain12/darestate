<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');
require_once '../partials/db.php';
require_once '../vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// --- AUTHENTICATION (admin only) ---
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

// --- HELPERS ---
function send($success, $data = [], $error = '', $message = '') {
    echo json_encode(['success' => $success, 'data' => $data, 'message' => $message, 'error' => $error]);
    exit;
}

// --- LIST AGENTS ---
if ($_SERVER['REQUEST_METHOD'] === 'GET' || (isset($_GET['action']) && $_GET['action'] === 'list')) {
    $stmt = $pdo->query('SELECT id, name, username, email, phone, designation, status, profile, created_at FROM agents ORDER BY id DESC');
    $agents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($agents as &$agent) {
        $agent['id'] = (int)$agent['id'];
    }
    send(true, $agents, '', 'Agents retrieved successfully.');
}

// --- HANDLE POST (add, edit, delete) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $designation = trim($_POST['designation'] ?? '');
        $password = $_POST['password'] ?? '';
        $status = $_POST['status'] ?? 'active';
        if (!$name || !$username || !$email || !$phone || !$designation || !$password) {
            send(false, [], 'All fields are required.');
        }
        if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
            send(false, [], 'Username must be 3-20 characters and contain only letters, numbers, or underscores.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            send(false, [], 'Invalid email address.');
        }
        if (!preg_match('/^\+?\d{7,15}$/', $phone)) {
            send(false, [], 'Invalid phone number format.');
        }
        if (strlen($password) < 6) {
            send(false, [], 'Password must be at least 6 characters.');
        }
        // Unique username/email
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM agents WHERE username = ? OR email = ?');
        $stmt->execute([$username, $email]);
        if ($stmt->fetchColumn() > 0) {
            send(false, [], 'Username or email already exists.');
        }
        $profilePath = '';
        if (isset($_FILES['profile']) && $_FILES['profile']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['profile']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg','jpeg','png'])) {
                send(false, [], 'Invalid image type. Only jpg, jpeg, png allowed.');
            }
            $uploadDir = __DIR__ . '/../images/agents/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $newName = uniqid('agent_') . '.' . $ext;
            $dest = $uploadDir . $newName;
            if (!move_uploaded_file($_FILES['profile']['tmp_name'], $dest)) {
                send(false, [], 'Failed to upload profile image.');
            }
            $profilePath = 'images/agents/' . $newName;
        }
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare('INSERT INTO agents (name, username, email, phone, designation, password, status, profile) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$name, $username, $email, $phone, $designation, $hash, $status, $profilePath]);
        $id = $pdo->lastInsertId();
        send(true, ['id'=>$id], '', 'Agent added successfully.');
    }
    if ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        if (!is_numeric($_POST['id']) || $id <= 0) {
            send(false, [], 'Invalid agent ID.');
        }
        $name = trim($_POST['name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $designation = trim($_POST['designation'] ?? '');
        $status = $_POST['status'] ?? 'active';
        if (!$id || !$name || !$username || !$email || !$phone || !$designation) {
            send(false, [], 'All fields are required.');
        }
        if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
            send(false, [], 'Username must be 3-20 characters and contain only letters, numbers, or underscores.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            send(false, [], 'Invalid email address.');
        }
        if (!preg_match('/^\+?\d{7,15}$/', $phone)) {
            send(false, [], 'Invalid phone number format.');
        }
        // Unique username/email (exclude self)
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM agents WHERE (username = ? OR email = ?) AND id != ?');
        $stmt->execute([$username, $email, $id]);
        if ($stmt->fetchColumn() > 0) {
            send(false, [], 'Username or email already exists.');
        }
        $profilePath = '';
        if (isset($_FILES['profile']) && $_FILES['profile']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['profile']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg','jpeg','png'])) {
                send(false, [], 'Invalid image type. Only jpg, jpeg, png allowed.');
            }
            $uploadDir = __DIR__ . '/../images/agents/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $newName = uniqid('agent_') . '.' . $ext;
            $dest = $uploadDir . $newName;
            if (!move_uploaded_file($_FILES['profile']['tmp_name'], $dest)) {
                send(false, [], 'Failed to upload profile image.');
            }
            $profilePath = 'images/agents/' . $newName;
        }
        if ($profilePath) {
            $stmt = $pdo->prepare('UPDATE agents SET name=?, username=?, email=?, phone=?, designation=?, status=?, profile=? WHERE id=?');
            $stmt->execute([$name, $username, $email, $phone, $designation, $status, $profilePath, $id]);
        } else {
            $stmt = $pdo->prepare('UPDATE agents SET name=?, username=?, email=?, phone=?, designation=?, status=? WHERE id=?');
            $stmt->execute([$name, $username, $email, $phone, $designation, $status, $id]);
        }
        send(true, ['id'=>$id], '', 'Agent updated successfully.');
    }
    if ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        if (!is_numeric($_POST['id']) || $id <= 0) send(false, [], 'Invalid agent ID.');
        if (!$id) send(false, [], 'Invalid agent ID.');
        $stmt = $pdo->prepare('DELETE FROM agents WHERE id=?');
        $stmt->execute([$id]);
        send(true, [], '', 'Agent deleted successfully.');
    }
    send(false, [], 'Invalid request.');
} 




