<?php
header('Content-Type: application/json');
require_once '../partials/db.php';

$stmt = $pdo->prepare('SELECT setting_value FROM site_settings WHERE setting_key = ? LIMIT 1');
$stmt->execute(['whatsapp_number']);
$number = $stmt->fetchColumn();
echo json_encode([
    'success' => true,
    'number' => $number ? $number : null
]); 




