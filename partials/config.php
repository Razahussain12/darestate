<?php
// Detect if running on localhost or development environment
if (isset($_SERVER['HTTP_HOST'])) {
    $host = $_SERVER['HTTP_HOST'];
    if (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false || strpos($host, 'dev') !== false) {
        // Development environment
        $base_url = '/darestate/';
        $api_base_url = '/darestate/api/';
        $image_base_url = '/darestate/public/';
    } else {
        // Production environment
        $base_url = '/';
        $api_base_url = '/api/';
        $image_base_url = '/';
    }
} else {
    // Fallback
    $base_url = '/';
    $api_base_url = '/api/';
    $image_base_url = '/';
}
?>





