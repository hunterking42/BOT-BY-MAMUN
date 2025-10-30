<?php
/**
 * Helper Functions
 */

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect(BASE_URL . '?page=admin&action=login');
    }
}

function uploadFile($file, $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'mp4', 'webp']) {
    if (!isset($file['error']) || is_array($file['error'])) {
        return ['success' => false, 'message' => 'Invalid file upload'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload error: ' . $file['error']];
    }

    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File too large. Max size: ' . (MAX_FILE_SIZE / 1048576) . 'MB'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_types)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }

    $filename = uniqid() . '_' . time() . '.' . $ext;
    $upload_path = UPLOAD_PATH . $filename;

    if (!is_dir(UPLOAD_PATH)) {
        mkdir(UPLOAD_PATH, 0755, true);
    }

    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
        return ['success' => true, 'filename' => $filename, 'path' => $upload_path];
    }

    return ['success' => false, 'message' => 'Failed to move uploaded file'];
}

function getAssetUrl($filename) {
    return BASE_URL . '/uploads/' . $filename;
}

function formatDate($date, $format = 'd M, Y') {
    return date($format, strtotime($date));
}

function truncate($text, $length = 150) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

function sendEmail($to, $subject, $message) {
    $headers = "From: " . SITE_EMAIL . "\r\n";
    $headers .= "Reply-To: " . SITE_EMAIL . "\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    return mail($to, $subject, $message, $headers);
}

function generateMetaTags($title, $description, $image = '') {
    $meta = [
        'title' => $title . ' - ' . SITE_NAME,
        'description' => $description,
        'image' => $image ?: BASE_URL . '/assets/images/logo.png'
    ];
    return $meta;
}

function renderStars($rating) {
    $html = '<div class="stars">';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $rating) {
            $html .= '<span class="star filled">★</span>';
        } else {
            $html .= '<span class="star">☆</span>';
        }
    }
    $html .= '</div>';
    return $html;
}

function getFacebookAttribution($fb_url, $page_name = '') {
    if (empty($fb_url)) {
        return '';
    }
    
    $page_name = $page_name ?: 'Facebook';
    return '<div class="fb-attribution">
        <small>
            <i class="fab fa-facebook"></i> 
            Source: <a href="' . htmlspecialchars($fb_url) . '" target="_blank" rel="noopener">' . htmlspecialchars($page_name) . '</a>
        </small>
    </div>';
}

function getPageTitle($page) {
    $titles = [
        'home' => 'Home',
        'services' => 'Our Services',
        'training' => 'Training Programs',
        'unlock' => 'Unlock Request',
        'gallery' => 'Gallery',
        'about' => 'About Us',
        'contact' => 'Contact Us',
        'blog' => 'Blog & News'
    ];
    return $titles[$page] ?? 'Page';
}

function getBreadcrumb($page) {
    return '<nav class="breadcrumb">
        <a href="' . BASE_URL . '">Home</a> / 
        <span>' . getPageTitle($page) . '</span>
    </nav>';
}
