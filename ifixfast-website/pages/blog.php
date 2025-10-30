<?php
/**
 * Blog Page
 */

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($post_id > 0) {
    // Single post view
    $post = $db->fetchOne("SELECT * FROM blog_posts WHERE id = :id AND status = 'published'", ['id' => $post_id]);
    
    if (!$post) {
        header("Location: " . BASE_URL . "?page=blog");
        exit();
    }
    
    require_once BASE_PATH . '/includes/header.php';
    ?>
    
    <section class="page-header">
        <div class="container">
            <h1><?php echo htmlspecialchars($post['title']); ?></h1>
            <?php echo getBreadcrumb('blog'); ?>
        </div>
    </section>
    
    <section class="blog-single section">
        <div class="container">
            <article class="blog-post">
                <?php if ($post['image']): ?>
                <div class="post-image">
                    <img src="<?php echo getAssetUrl($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                </div>
                <?php endif; ?>
                
                <div class="post-meta">
                    <span><i class="fas fa-calendar"></i> <?php echo formatDate($post['created_at'], 'd F, Y'); ?></span>
                    <?php if ($post['author']): ?>
                    <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($post['author']); ?></span>
                    <?php endif; ?>
                    <?php if ($post['fb_post_date']): ?>
                    <span><i class="fab fa-facebook"></i> Posted on <?php echo formatDate($post['fb_post_date']); ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="post-content">
                    <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                </div>
                
                <?php if ($post['fb_source']): ?>
                <div class="post-source">
                    <?php echo getFacebookAttribution($post['fb_source'], 'IFixFast Facebook'); ?>
                    <p><small>This content was originally posted on our Facebook page. All rights reserved.</small></p>
                </div>
                <?php endif; ?>
                
                <div class="post-actions">
                    <a href="<?php echo BASE_URL; ?>?page=blog" class="btn btn-secondary">← Back to Blog</a>
                    <a href="<?php echo BASE_URL; ?>?page=contact" class="btn btn-primary">Contact Us</a>
                </div>
            </article>
        </div>
    </section>
    
    <?php
} else {
    // Blog list view
    $posts = $db->fetchAll("SELECT * FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC");
    
    require_once BASE_PATH . '/includes/header.php';
    ?>
    
    <section class="page-header">
        <div class="container">
            <h1>Blog & News</h1>
            <?php echo getBreadcrumb('blog'); ?>
        </div>
    </section>
    
    <section class="blog-list section">
        <div class="container">
            <div class="blog-intro">
                <h2>Latest Updates</h2>
                <p>Stay informed with our latest news, tips, and updates</p>
            </div>
            
            <?php if (empty($posts)): ?>
            <div class="no-content">
                <i class="fas fa-newspaper"></i>
                <h3>No posts yet</h3>
                <p>Blog posts from Facebook pages will be displayed here once content is imported.</p>
                <a href="<?php echo BASE_URL; ?>?page=admin" class="btn btn-primary">Import Content</a>
            </div>
            <?php else: ?>
            <div class="blog-grid">
                <?php foreach ($posts as $post): ?>
                <div class="blog-card">
                    <?php if ($post['image']): ?>
                    <div class="blog-image">
                        <img src="<?php echo getAssetUrl($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" loading="lazy">
                    </div>
                    <?php endif; ?>
                    
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span><i class="fas fa-calendar"></i> <?php echo formatDate($post['created_at']); ?></span>
                            <?php if ($post['author']): ?>
                            <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($post['author']); ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                        <p><?php echo truncate($post['excerpt'] ?: $post['content'], 200); ?></p>
                        
                        <?php if ($post['fb_source']): ?>
                            <?php echo getFacebookAttribution($post['fb_source']); ?>
                        <?php endif; ?>
                        
                        <a href="<?php echo BASE_URL; ?>?page=blog&id=<?php echo $post['id']; ?>" class="btn btn-small">Read More →</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
    
    <?php
}

require_once BASE_PATH . '/includes/footer.php';
?>
