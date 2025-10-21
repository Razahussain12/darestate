<?php
header('Content-Type: application/json');
require_once '../partials/db.php';
try {
    $stmt = $pdo->query('SELECT id, name, state_id FROM city ORDER BY name');
    echo json_encode(['success'=>true, 'data'=>$stmt->fetchAll()]);
} catch (Exception $e) {
    echo json_encode(['success'=>false, 'error'=>'Database error: ' . $e->getMessage()]);
} 




