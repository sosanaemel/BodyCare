<?php
// UTF-8 and timezone
mb_internal_encoding('UTF-8');
date_default_timezone_set('UTC');

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'bodycare');
define('DB_USER', 'root');
define('DB_PASS', '');

// Paths
define('ASSETS_IMAGES_DIR', realpath(__DIR__ . 'assets/images'));
define('ASSETS_IMAGES_URL', 'assets/images'); // Adjust if serving from different base

// Security: simple helper to sanitize file names
function sanitize_filename(string $name): string {
    $name = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $name);
    return $name ?: ('file_' . uniqid());
}