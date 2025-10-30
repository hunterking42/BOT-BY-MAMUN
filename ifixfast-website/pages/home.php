<?php
/**
 * Home Page
 */

// Fetch featured content
$featured_services = $db->fetchAll("SELECT * FROM services WHERE status = 'active' LIMIT 3");
$featured_posts = $db->fetchAll("SELECT * FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC LIMIT 3");
$testimonials = $db->fetchAll("SELECT * FROM testimonials WHERE status = 'active' ORDER BY RAND() LIMIT 6");
$gallery_items = $db->fetchAll("SELECT * FROM gallery WHERE status = 'active' ORDER BY created_at DESC LIMIT 8");

require_once BASE_PATH . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Welcome to <?php echo SITE_NAME; ?></h1>
            <p class="hero-subtitle"><?php echo SITE_TAGLINE; ?></p>
            <div class="hero-buttons">
                <a href="<?php echo BASE_URL; ?>?page=services" class="btn btn-primary">Our Services</a>
                <a href="<?php echo BASE_URL; ?>?page=contact" class="btn btn-secondary">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services-section section">
    <div class="container">
        <div class="section-header">
            <h2>Our Services</h2>
            <p>Professional mobile repair, training, and unlock services</p>
        </div>
        
        <div class="services-grid">
            <?php foreach ($featured_services as $service): ?>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-<?php echo $service['icon'] ?: 'mobile-alt'; ?>"></i>
                </div>
                <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                <p><?php echo truncate($service['description'], 120); ?></p>
                <div class="service-meta">
                    <?php if ($service['price_range']): ?>
                    <span><i class="fas fa-tag"></i> <?php echo htmlspecialchars($service['price_range']); ?></span>
                    <?php endif; ?>
                    <?php if ($service['duration']): ?>
                    <span><i class="fas fa-clock"></i> <?php echo htmlspecialchars($service['duration']); ?></span>
                    <?php endif; ?>
                </div>
                <?php if ($service['fb_source']): ?>
                    <?php echo getFacebookAttribution($service['fb_source'], 'IFixFast Official'); ?>
                <?php endif; ?>
                <a href="<?php echo BASE_URL; ?>?page=services#service-<?php echo $service['id']; ?>" class="btn btn-small">Learn More</a>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo BASE_URL; ?>?page=services" class="btn btn-primary">View All Services</a>
        </div>
    </div>
</section>

<!-- Featured Gallery Carousel -->
<?php if (!empty($gallery_items)): ?>
<section class="gallery-carousel-section section bg-light">
    <div class="container">
        <div class="section-header">
            <h2>Our Work</h2>
            <p>See our recent projects and repairs</p>
        </div>
        
        <div class="gallery-carousel">
            <?php foreach ($gallery_items as $item): ?>
            <div class="gallery-item">
                <?php if ($item['type'] == 'video' && $item['video_path']): ?>
                    <video controls>
                        <source src="<?php echo getAssetUrl($item['video_path']); ?>" type="video/mp4">
                    </video>
                <?php else: ?>
                    <img src="<?php echo getAssetUrl($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" loading="lazy">
                <?php endif; ?>
                <?php if ($item['title']): ?>
                <div class="gallery-caption">
                    <h4><?php echo htmlspecialchars($item['title']); ?></h4>
                    <?php if ($item['fb_source']): ?>
                        <?php echo getFacebookAttribution($item['fb_source']); ?>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo BASE_URL; ?>?page=gallery" class="btn btn-primary">View Full Gallery</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Training Section -->
<section class="training-section section">
    <div class="container">
        <div class="section-header">
            <h2>Training Programs</h2>
            <p>Learn professional mobile repair skills</p>
        </div>
        
        <div class="training-highlight">
            <div class="training-content">
                <h3>Become a Certified Mobile Repair Technician</h3>
                <ul class="feature-list">
                    <li><i class="fas fa-check"></i> Hands-on practical training</li>
                    <li><i class="fas fa-check"></i> Industry-standard tools and equipment</li>
                    <li><i class="fas fa-check"></i> Experienced instructors</li>
                    <li><i class="fas fa-check"></i> Job placement assistance</li>
                    <li><i class="fas fa-check"></i> Certification upon completion</li>
                </ul>
                <a href="<?php echo BASE_URL; ?>?page=training" class="btn btn-primary">View Courses</a>
            </div>
            <div class="training-image">
                <img src="<?php echo BASE_URL; ?>/assets/images/training-placeholder.jpg" alt="Training" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<?php if (!empty($testimonials)): ?>
<section class="testimonials-section section bg-light">
    <div class="container">
        <div class="section-header">
            <h2>What Our Clients Say</h2>
            <p>Real feedback from our satisfied customers</p>
        </div>
        
        <div class="testimonials-grid">
            <?php foreach ($testimonials as $testimonial): ?>
            <div class="testimonial-card">
                <?php if ($testimonial['image']): ?>
                <img src="<?php echo getAssetUrl($testimonial['image']); ?>" alt="<?php echo htmlspecialchars($testimonial['name']); ?>" class="testimonial-image">
                <?php else: ?>
                <div class="testimonial-avatar"><?php echo strtoupper(substr($testimonial['name'], 0, 1)); ?></div>
                <?php endif; ?>
                <div class="testimonial-content">
                    <p>"<?php echo htmlspecialchars($testimonial['content']); ?>"</p>
                    <?php echo renderStars($testimonial['rating']); ?>
                    <h4><?php echo htmlspecialchars($testimonial['name']); ?></h4>
                    <?php if ($testimonial['designation']): ?>
                    <p class="designation"><?php echo htmlspecialchars($testimonial['designation']); ?></p>
                    <?php endif; ?>
                    <?php if ($testimonial['fb_source']): ?>
                        <?php echo getFacebookAttribution($testimonial['fb_source']); ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Blog Section -->
<?php if (!empty($featured_posts)): ?>
<section class="blog-section section">
    <div class="container">
        <div class="section-header">
            <h2>Latest News & Updates</h2>
            <p>Stay updated with our latest posts</p>
        </div>
        
        <div class="blog-grid">
            <?php foreach ($featured_posts as $post): ?>
            <div class="blog-card">
                <?php if ($post['image']): ?>
                <img src="<?php echo getAssetUrl($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" loading="lazy">
                <?php endif; ?>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="fas fa-calendar"></i> <?php echo formatDate($post['created_at']); ?></span>
                        <?php if ($post['author']): ?>
                        <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($post['author']); ?></span>
                        <?php endif; ?>
                    </div>
                    <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                    <p><?php echo truncate($post['excerpt'] ?: $post['content'], 150); ?></p>
                    <?php if ($post['fb_source']): ?>
                        <?php echo getFacebookAttribution($post['fb_source']); ?>
                    <?php endif; ?>
                    <a href="<?php echo BASE_URL; ?>?page=blog&id=<?php echo $post['id']; ?>" class="btn btn-small">Read More</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo BASE_URL; ?>?page=blog" class="btn btn-primary">View All Posts</a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="cta-section section bg-primary">
    <div class="container">
        <div class="cta-content">
            <h2>Need Help with Your Device?</h2>
            <p>Contact us today for professional repair services</p>
            <div class="cta-buttons">
                <a href="<?php echo BASE_URL; ?>?page=contact" class="btn btn-light">Contact Us</a>
                <a href="<?php echo BASE_URL; ?>?page=unlock" class="btn btn-secondary">Request Unlock</a>
            </div>
        </div>
    </div>
</section>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
