<?php
header('Content-Type: application/json');
require_once '../partials/db.php';
$stmt = $pdo->query('SELECT * FROM sliders ORDER BY sort_order ASC, id ASC');
echo json_encode(['success'=>true, 'data'=>$stmt->fetchAll()]); 




