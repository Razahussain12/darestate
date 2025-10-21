<?php
header('Content-Type: application/json');
require_once '../partials/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $name = trim($input['name'] ?? '');
    $message = trim($input['message'] ?? '');
    $rating = intval($input['rating'] ?? 0);
    if (!$name || !$message || !$rating) {
        echo json_encode(['success' => false, 'error' => 'All fields are required.']);
        exit;
    }
    try {
        $stmt = $pdo->prepare('INSERT INTO feedback (name, message, rating) VALUES (?, ?, ?)');
        $stmt->execute([$name, $message, $rating]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

try {
    $stmt = $pdo->query('SELECT * FROM feedback ORDER BY id DESC');
    $rows = $stmt->fetchAll();
    // Add placeholder fields for frontend
    foreach ($rows as &$row) {
        $row['title'] = 'Just as I Expected, Great Result';
        $row['role'] = 'Property Investor';
        $row['image'] = 'https://randomuser.me/api/portraits/men/32.jpg';
        $row['avatar'] = 'https://randomuser.me/api/portraits/men/32.jpg';
    }
    echo json_encode(['success' => true, 'data' => $rows]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} 




