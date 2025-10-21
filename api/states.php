<?php
header('Content-Type: application/json');
require_once '../partials/db.php';
$stmt = $pdo->query('SELECT id, name FROM state ORDER BY name');
echo json_encode(['success'=>true, 'data'=>$stmt->fetchAll()]); 




