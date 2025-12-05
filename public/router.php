<?php

// Router script for PHP built-in server
// This ensures Symfony routes are handled correctly

// Decline static file requests back to the PHP built-in webserver
if (php_sapi_name() === 'cli-server') {
    $path = realpath(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

    // Check if it's a real file (CSS, JS, images, etc.)
    if ($path && is_file($path)) {
        return false;
    }
}

// All other requests go through Symfony's front controller
require __DIR__ . '/index.php';
