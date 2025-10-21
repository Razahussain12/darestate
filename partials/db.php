<?php
// Database connection using PDO
$host = 'localhost';
$db   = 'u413835178_darestate_main';
$user = 'u413835178_root_main';
$pass = 'Admin110786@@@';
$charset = 'utf8mb4';

// $host = 'localhost';
// $db   = 'darestate';
// $user = 'root';
// $pass = '';
// $charset = 'utf8mb4';


$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed.']);
    exit;
} 




