<?php
header('Content-Type: application/json');

echo json_encode([
    'status' => 'PHP is working',
    'timestamp' => date('Y-m-d H:i:s'),
    'post_data' => $_POST,
    'server_info' => [
        'PHP_VERSION' => PHP_VERSION,
        'REQUEST_METHOD' => $_SERVER['REQUEST_METHOD']
    ]
]);
?>