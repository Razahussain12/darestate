<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

require_once '../partials/db.php';
require_once '../vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function getUserByUsername($pdo, $role, $username) {
    if ($role === 'admin') {
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
    } elseif ($role === 'agent') {
        $stmt = $pdo->prepare('SELECT * FROM agents WHERE username = ? LIMIT 1');
    } else {
        return false;
    }
    $stmt->execute([$username]);
    return $stmt->fetch();
}

function sendResponse($success, $data = [], $error = '') {
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'error' => $error
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, [], 'Invalid request method.');
}

$input = json_decode(file_get_contents('php://input'), true);
$username = isset($input['username']) ? trim($input['username']) : '';
$password = isset($input['password']) ? $input['password'] : '';
$role     = isset($input['role']) ? strtolower($input['role']) : '';

if (!$username || !$password || !in_array($role, ['admin','agent'])) {
    sendResponse(false, [], 'Username, password, and role are required.');
}

$user = getUserByUsername($pdo, $role, $username);
if (!$user || !password_verify($password, $user['password'])) {
    sendResponse(false, [], 'Invalid credentials.');
}

$payload = [
    'sub' => $user['id'],
    'username' => $user['username'],
    'role' => $role,
    'iat' => time(),
    'exp' => time() + (60*60*8) // 8 hours
];
$jwt_secret = 'your_jwt_secret_key'; // Change this in production
$jwt = JWT::encode($payload, $jwt_secret, 'HS256');

sendResponse(true, [
    'token' => $jwt,
    'user' => [
        'id' => $user['id'],
        'username' => $user['username'],
        'name' => $user['name'],
        'email' => $user['email'],
        'phone' => $user['phone'],
        'role' => $role
    ]
]); 




