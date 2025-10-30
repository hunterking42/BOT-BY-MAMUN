<?php
/**
 * IFixFast Website - Main Entry Point
 * A complete responsive website for IFixFast brand
 */

session_start();

// Configuration
define('BASE_PATH', __DIR__);
define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST']);

// Auto-load classes
spl_autoload_register(function ($class) {
    $file = BASE_PATH . '/includes/classes/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Load configuration
require_once BASE_PATH . '/config/config.php';
require_once BASE_PATH . '/includes/functions.php';

// Initialize database
$db = new Database();

// Router
$page = isset($_GET['page']) ? sanitize($_GET['page']) : 'home';
$action = isset($_GET['action']) ? sanitize($_GET['action']) : '';

// Define valid pages
$valid_pages = [
    'home', 'services', 'training', 'unlock', 'gallery', 
    'about', 'contact', 'blog', 'admin'
];

// Validate page
if (!in_array($page, $valid_pages)) {
    $page = 'home';
}

// Load page
$page_file = BASE_PATH . '/pages/' . $page . '.php';

if (file_exists($page_file)) {
    require_once $page_file;
} else {
    require_once BASE_PATH . '/pages/404.php';
}
