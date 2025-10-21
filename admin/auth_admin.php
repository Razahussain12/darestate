<?php
require_once '../vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$jwt_secret = 'your_jwt_secret_key';

// Check if JWT exists in cookie
if (!isset($_COOKIE['dar_jwt'])) {
    // If no cookie, redirect to login
    header('Location: login.php');
    exit;
}

$jwt = $_COOKIE['dar_jwt'];

try {
    $payload = JWT::decode($jwt, new Key($jwt_secret, 'HS256'));
    
    // Check if token is expired
    if (isset($payload->exp) && $payload->exp < time()) {
        // Token expired, clear cookie and redirect
        setcookie('dar_jwt', '', time() - 3600, '/');
        header('Location: login.php');
        exit;
    }
    
    // Check if role is admin
    if (!isset($payload->role) || $payload->role !== 'admin') {
        // Not admin, clear cookie and redirect
        setcookie('dar_jwt', '', time() - 3600, '/');
        header('Location: login.php');
        exit;
    }
    
    // Authentication successful, store user info in session for PHP use
    if (!isset($_SESSION)) {
        session_start();
    }
    $_SESSION['admin_user'] = [
        'id' => $payload->sub,
        'username' => $payload->username,
        'role' => $payload->role
    ];
    
} catch (Exception $e) {
    // JWT decode failed, clear cookie and redirect
    setcookie('dar_jwt', '', time() - 3600, '/');
    header('Location: login.php');
    exit;
} 




