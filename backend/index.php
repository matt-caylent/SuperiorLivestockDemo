<?php
// Serve frontend files from backend server
$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

// Serve frontend files
if ($path === '/' || $path === '/index.html') {
    header('Content-Type: text/html');
    readfile(__DIR__ . '/../frontend/index.html');
    exit;
}

if ($path === '/style.css') {
    header('Content-Type: text/css');
    readfile(__DIR__ . '/../frontend/style.css');
    exit;
}

if ($path === '/script.js') {
    header('Content-Type: application/javascript');
    readfile(__DIR__ . '/../frontend/script.js');
    exit;
}

// Default 404
http_response_code(404);
echo "File not found";
?>