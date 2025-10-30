<?php
/**
 * Configuration File
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'ifixfast_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site Configuration
define('SITE_NAME', 'IFixFast');
define('SITE_TAGLINE', 'Professional Mobile & Device Repair, Training & Unlock Services');
define('SITE_EMAIL', 'info@ifixfast.com');
define('SITE_PHONE', '+880 1XXX-XXXXXX');
define('SITE_ADDRESS', 'Dhaka, Bangladesh');

// Facebook Pages
define('FB_PAGES', [
    'official' => 'https://www.facebook.com/IFixFastOfficial',
    'training' => 'https://www.facebook.com/IFixFastTrainingCenter',
    'training_bd' => 'https://www.facebook.com/IFixFastTrainingCenterbd',
    'unlock' => 'https://www.facebook.com/IFixFastUnlock'
]);

// Upload Configuration
define('UPLOAD_PATH', BASE_PATH . '/uploads/');
define('MAX_FILE_SIZE', 10485760); // 10MB

// Admin Configuration
define('ADMIN_EMAIL', 'admin@ifixfast.com');
define('ADMIN_PASSWORD', password_hash('admin123', PASSWORD_DEFAULT)); // Change this!

// Timezone
date_default_timezone_set('Asia/Dhaka');

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
