<?php
// Router script for PHP built-in server

// Decode the URL path
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// List of extensions that are commonly requested (CSS, JS, images, etc.)
$extensions = ['css', 'js', 'jpg', 'jpeg', 'png', 'gif', 'svg', 'woff', 'woff2', 'ttf', 'eot'];

// Check if the request is for an asset file (JS, CSS, images, etc.)
$extension = pathinfo($uri, PATHINFO_EXTENSION);

if ($uri !== '/' && (file_exists(__DIR__ . $uri) || in_array($extension, $extensions))) {
    // If it's a file that exists or an asset (like CSS, JS), serve it directly
    return false;
}

// Otherwise, route the request to index.php (or any other main entry file)
require_once __DIR__ . '/index.php';
