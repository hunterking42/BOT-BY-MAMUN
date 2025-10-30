<?php
/**
 * Services Page
 */

$services = $db->fetchAll("SELECT * FROM services WHERE status = 'active' ORDER BY id ASC");

require_once BASE_PATH . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Our Services</h1>
        <?php echo getBreadcrumb('services'); ?>
    </div>
</section>

<section class="services-detail-section section">
    <div class="container">
        <div class="section-intro">
            <p>At <?php echo SITE_NAME; ?>, we provide comprehensive mobile device repair, unlock, and training services. Our experienced technicians use industry-standard tools and techniques to ensure quality service.</p>
        </div>
        
        <?php foreach ($services as $index => $service): ?>
        <div class="service-detail" id="service-<?php echo $service['id']; ?>">
            <div class="service-detail-content <?php echo ($index % 2 == 0) ? 'left' : 'right'; ?>">
                <div class="service-detail-text">
                    <h2><?php echo htmlspecialchars($service['title']); ?></h2>
                    <p><?php echo nl2br(htmlspecialchars($service['description'])); ?></p>
                    
                    <div class="service-info">
                        <?php if ($service['price_range']): ?>
                        <div class="info-item">
                            <i class="fas fa-tag"></i>
                            <div>
                                <strong>Price Range</strong>
                                <p><?php echo htmlspecialchars($service['price_range']); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($service['duration']): ?>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <strong>Service Duration</strong>
                                <p><?php echo htmlspecialchars($service['duration']); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($service['fb_source']): ?>
                        <?php echo getFacebookAttribution($service['fb_source'], 'IFixFast Official'); ?>
                    <?php endif; ?>
                    
                    <a href="<?php echo BASE_URL; ?>?page=contact&service=<?php echo urlencode($service['title']); ?>" class="btn btn-primary">Get a Quote</a>
                </div>
                
                <div class="service-detail-image">
                    <?php if ($service['image']): ?>
                    <img src="<?php echo getAssetUrl($service['image']); ?>" alt="<?php echo htmlspecialchars($service['title']); ?>" loading="lazy">
                    <?php else: ?>
                    <div class="placeholder-image">
                        <i class="fas fa-<?php echo $service['icon'] ?: 'mobile-alt'; ?>"></i>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Service Features -->
<section class="service-features section bg-light">
    <div class="container">
        <div class="section-header">
            <h2>Why Choose Us?</h2>
        </div>
        
        <div class="features-grid">
            <div class="feature-item">
                <i class="fas fa-tools"></i>
                <h3>Expert Technicians</h3>
                <p>Certified and experienced professionals</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-shield-alt"></i>
                <h3>Quality Guarantee</h3>
                <p>Warranty on all repairs</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-clock"></i>
                <h3>Fast Service</h3>
                <p>Quick turnaround time</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-dollar-sign"></i>
                <h3>Affordable Pricing</h3>
                <p>Competitive rates</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-mobile-alt"></i>
                <h3>All Brands</h3>
                <p>Support for all device brands</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-headset"></i>
                <h3>Customer Support</h3>
                <p>24/7 customer assistance</p>
            </div>
        </div>
    </div>
</section>

<!-- Quote Form -->
<section class="quote-section section">
    <div class="container">
        <div class="quote-form-wrapper">
            <h2>Request a Quote</h2>
            <p>Fill out the form below and we'll get back to you with a quote</p>
            
            <form action="<?php echo BASE_URL; ?>?page=services&action=quote" method="POST" class="quote-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone *</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email">
                    </div>
                    <div class="form-group">
                        <label for="service">Service *</label>
                        <select id="service" name="service" required>
                            <option value="">Select Service</option>
                            <?php foreach ($services as $service): ?>
                            <option value="<?php echo htmlspecialchars($service['title']); ?>"><?php echo htmlspecialchars($service['title']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="message">Details</label>
                    <textarea id="message" name="message" rows="4"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Submit Request</button>
            </form>
        </div>
    </div>
</section>

<?php
// Handle quote submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_GET['action']) && $_GET['action'] == 'quote') {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $service = sanitize($_POST['service']);
    $message = sanitize($_POST['message']);
    
    $data = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'subject' => 'Quote Request: ' . $service,
        'message' => $message
    ];
    
    if ($db->insert('contact_messages', $data)) {
        echo '<script>alert("Your quote request has been submitted successfully!");</script>';
    }
}
?>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
