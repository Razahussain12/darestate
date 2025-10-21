<?php
header('Content-Type: application/json');
require_once '../partials/db.php';

function send($success, $data = [], $error = '') {
    echo json_encode(['success' => $success, 'data' => $data, 'error' => $error]);
    exit;
}

$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = isset($_GET['limit']) ? max(1, intval($_GET['limit'])) : 12;
$offset = ($page - 1) * $limit;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$type = isset($_GET['type']) ? trim($_GET['type']) : '';
$state = isset($_GET['state']) ? intval($_GET['state']) : 0;
$city = isset($_GET['city']) ? intval($_GET['city']) : 0;

$where = [];
$params = [];
if ($search) {
    $where[] = '(p.title LIKE ? OR p.description LIKE ? OR p.address LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($type) {
    $where[] = 'p.type = ?';
    $params[] = $type;
}
if ($state) {
    $where[] = 'p.state_id = ?';
    $params[] = $state;
}
if ($city) {
    $where[] = 'p.city_id = ?';
    $params[] = $city;
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

// Get total count
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM properties p $whereSql");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();

// Get properties
$sql = "SELECT p.*, s.name AS state_name, c.name AS city_name FROM properties p
        LEFT JOIN state s ON p.state_id = s.id
        LEFT JOIN city c ON p.city_id = c.id
        $whereSql
        ORDER BY p.id DESC
        LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$properties = $stmt->fetchAll();

// Attach images
foreach ($properties as &$prop) {
    $imgStmt = $pdo->prepare('SELECT image_path FROM property_images WHERE property_id = ? LIMIT 1');
    $imgStmt->execute([$prop['id']]);
    $img = $imgStmt->fetchColumn();
    $prop['image'] = $img ? $img : null;
}

send(true, [
    'properties' => $properties,
    'total' => intval($total),
    'page' => $page,
    'limit' => $limit
]); 




