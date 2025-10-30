<?php
/**
 * Admin Panel
 */

// Check if login action
if (isset($_GET['action']) && $_GET['action'] == 'login') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = sanitize($_POST['email']);
        $password = $_POST['password'];
        
        $admin = $db->fetchOne("SELECT * FROM admin_users WHERE email = :email AND status = 'active'", ['email' => $email]);
        
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_role'] = $admin['role'];
            
            $db->update('admin_users', ['last_login' => date('Y-m-d H:i:s')], 'id = :id', ['id' => $admin['id']]);
            
            redirect(BASE_URL . '?page=admin');
        } else {
            $login_error = 'Invalid email or password';
        }
    }
    
    // Show login form
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login - <?php echo SITE_NAME; ?></title>
        <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    </head>
    <body class="admin-login-page">
        <div class="login-container">
            <div class="login-box">
                <h1><?php echo SITE_NAME; ?></h1>
                <h2>Admin Login</h2>
                
                <?php if (isset($login_error)): ?>
                <div class="alert alert-error"><?php echo $login_error; ?></div>
                <?php endif; ?>
                
                <form method="POST" class="login-form">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required autofocus>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                </form>
                
                <p class="login-note">Default credentials: admin@ifixfast.com / admin123</p>
                <a href="<?php echo BASE_URL; ?>" class="back-link">← Back to Website</a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// Check if logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    redirect(BASE_URL . '?page=admin&action=login');
}

// Require login for all other admin actions
requireLogin();

// Handle actions
$action = isset($_GET['action']) ? sanitize($_GET['action']) : 'dashboard';
$section = isset($_GET['section']) ? sanitize($_GET['section']) : 'dashboard';

require_once BASE_PATH . '/includes/header.php';
?>

<section class="admin-panel">
    <div class="admin-container">
        <aside class="admin-sidebar">
            <div class="admin-logo">
                <h2><?php echo SITE_NAME; ?></h2>
                <p>Admin Panel</p>
            </div>
            
            <nav class="admin-nav">
                <a href="<?php echo BASE_URL; ?>?page=admin&section=dashboard" class="<?php echo ($section == 'dashboard') ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="<?php echo BASE_URL; ?>?page=admin&section=services" class="<?php echo ($section == 'services') ? 'active' : ''; ?>">
                    <i class="fas fa-tools"></i> Services
                </a>
                <a href="<?php echo BASE_URL; ?>?page=admin&section=courses" class="<?php echo ($section == 'courses') ? 'active' : ''; ?>">
                    <i class="fas fa-graduation-cap"></i> Courses
                </a>
                <a href="<?php echo BASE_URL; ?>?page=admin&section=gallery" class="<?php echo ($section == 'gallery') ? 'active' : ''; ?>">
                    <i class="fas fa-images"></i> Gallery
                </a>
                <a href="<?php echo BASE_URL; ?>?page=admin&section=blog" class="<?php echo ($section == 'blog') ? 'active' : ''; ?>">
                    <i class="fas fa-newspaper"></i> Blog Posts
                </a>
                <a href="<?php echo BASE_URL; ?>?page=admin&section=testimonials" class="<?php echo ($section == 'testimonials') ? 'active' : ''; ?>">
                    <i class="fas fa-star"></i> Testimonials
                </a>
                <a href="<?php echo BASE_URL; ?>?page=admin&section=messages" class="<?php echo ($section == 'messages') ? 'active' : ''; ?>">
                    <i class="fas fa-envelope"></i> Messages
                </a>
                <a href="<?php echo BASE_URL; ?>?page=admin&section=unlock-requests" class="<?php echo ($section == 'unlock-requests') ? 'active' : ''; ?>">
                    <i class="fas fa-unlock"></i> Unlock Requests
                </a>
                <a href="<?php echo BASE_URL; ?>?page=admin&section=import" class="<?php echo ($section == 'import') ? 'active' : ''; ?>">
                    <i class="fas fa-upload"></i> Import from Facebook
                </a>
                <hr>
                <a href="<?php echo BASE_URL; ?>"><i class="fas fa-home"></i> View Website</a>
                <a href="<?php echo BASE_URL; ?>?page=admin&action=logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </aside>
        
        <main class="admin-content">
            <?php
            // Load section content
            $section_file = BASE_PATH . '/admin/sections/' . $section . '.php';
            if (file_exists($section_file)) {
                require_once $section_file;
            } else {
                echo '<h1>Dashboard</h1>';
                echo '<p>Welcome to the admin panel. Use the sidebar to navigate.</p>';
            }
            ?>
        </main>
    </div>
</section>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
