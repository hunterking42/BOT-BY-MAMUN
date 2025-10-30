<?php
/**
 * 404 Page
 */

require_once BASE_PATH . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>404 - Page Not Found</h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="no-content">
            <i class="fas fa-exclamation-triangle"></i>
            <h2>Oops! Page Not Found</h2>
            <p>The page you are looking for doesn't exist or has been moved.</p>
            <a href="<?php echo BASE_URL; ?>" class="btn btn-primary">Go to Homepage</a>
        </div>
    </div>
</section>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
