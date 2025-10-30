<?php
/**
 * About Us Page
 */

require_once BASE_PATH . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>About Us</h1>
        <?php echo getBreadcrumb('about'); ?>
    </div>
</section>

<section class="about-intro section">
    <div class="container">
        <div class="about-content">
            <div class="about-text">
                <h2>Welcome to <?php echo SITE_NAME; ?></h2>
                <p><?php echo SITE_NAME; ?> is a leading mobile device repair, training, and unlock service provider in Bangladesh. With years of experience and a team of skilled technicians, we have successfully served thousands of satisfied customers.</p>
                <p>Our mission is to provide high-quality, affordable, and reliable mobile repair services while also empowering individuals through professional training programs.</p>
            </div>
            <div class="about-image">
                <img src="<?php echo BASE_URL; ?>/assets/images/about-placeholder.jpg" alt="About IFixFast" loading="lazy">
            </div>
        </div>
    </div>
</section>

<section class="mission-vision section bg-light">
    <div class="container">
        <div class="mv-grid">
            <div class="mv-item">
                <i class="fas fa-bullseye"></i>
                <h3>Our Mission</h3>
                <p>To provide exceptional mobile repair services and professional training that empowers individuals and businesses to succeed in the mobile technology industry.</p>
            </div>
            <div class="mv-item">
                <i class="fas fa-eye"></i>
                <h3>Our Vision</h3>
                <p>To become the most trusted and recognized mobile repair and training center in Bangladesh, setting industry standards for quality and customer satisfaction.</p>
            </div>
            <div class="mv-item">
                <i class="fas fa-heart"></i>
                <h3>Our Values</h3>
                <p>Integrity, Excellence, Customer Focus, Innovation, and Continuous Learning are the core values that drive everything we do.</p>
            </div>
        </div>
    </div>
</section>

<section class="why-choose section">
    <div class="container">
        <div class="section-header">
            <h2>Why Choose Us?</h2>
        </div>
        
        <div class="features-grid">
            <div class="feature-item">
                <i class="fas fa-award"></i>
                <h3>Experienced Team</h3>
                <p>Our technicians have years of experience in mobile repair and training</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-tools"></i>
                <h3>Professional Equipment</h3>
                <p>We use industry-standard tools and equipment for all repairs</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-shield-alt"></i>
                <h3>Quality Guarantee</h3>
                <p>All repairs come with a warranty for your peace of mind</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-clock"></i>
                <h3>Fast Turnaround</h3>
                <p>Quick and efficient service without compromising quality</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-dollar-sign"></i>
                <h3>Affordable Pricing</h3>
                <p>Competitive rates without hidden charges</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-headset"></i>
                <h3>Customer Support</h3>
                <p>Dedicated support team available to assist you</p>
            </div>
        </div>
    </div>
</section>

<section class="stats-section section bg-primary">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fas fa-users"></i>
                <h3>10,000+</h3>
                <p>Happy Customers</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-mobile-alt"></i>
                <h3>50,000+</h3>
                <p>Devices Repaired</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-graduation-cap"></i>
                <h3>500+</h3>
                <p>Students Trained</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-star"></i>
                <h3>5 Years</h3>
                <p>Of Excellence</p>
            </div>
        </div>
    </div>
</section>

<section class="location-section section">
    <div class="container">
        <div class="section-header">
            <h2>Our Location</h2>
            <p>Visit us at our service center</p>
        </div>
        
        <div class="location-content">
            <div class="location-info">
                <h3><?php echo SITE_NAME; ?></h3>
                <ul class="contact-list">
                    <li><i class="fas fa-map-marker-alt"></i> <?php echo SITE_ADDRESS; ?></li>
                    <li><i class="fas fa-phone"></i> <a href="tel:<?php echo SITE_PHONE; ?>"><?php echo SITE_PHONE; ?></a></li>
                    <li><i class="fas fa-envelope"></i> <a href="mailto:<?php echo SITE_EMAIL; ?>"><?php echo SITE_EMAIL; ?></a></li>
                </ul>
                
                <div class="social-links">
                    <h4>Follow Us</h4>
                    <a href="<?php echo FB_PAGES['official']; ?>" target="_blank" rel="noopener" title="IFixFast Official"><i class="fab fa-facebook"></i> Official Page</a>
                    <a href="<?php echo FB_PAGES['training']; ?>" target="_blank" rel="noopener" title="Training Center"><i class="fas fa-graduation-cap"></i> Training Center</a>
                    <a href="<?php echo FB_PAGES['unlock']; ?>" target="_blank" rel="noopener" title="Unlock Services"><i class="fas fa-unlock"></i> Unlock Services</a>
                </div>
            </div>
            
            <div class="location-map">
                <!-- Google Maps Embed - Replace with actual coordinates -->
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d233668.38703692693!2d90.25446!3d23.810332!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8b087026b81%3A0x8fa563bbdd5904c2!2sDhaka!5e0!3m2!1sen!2sbd!4v1234567890" 
                    width="100%" 
                    height="400" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</section>

<section class="team-section section bg-light">
    <div class="container">
        <div class="section-header">
            <h2>Our Team</h2>
            <p>Meet the experts behind our success</p>
        </div>
        
        <div class="team-grid">
            <div class="team-member">
                <div class="team-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <h3>Team Member</h3>
                <p class="designation">Founder & CEO</p>
                <p>Leading the vision and growth of IFixFast</p>
            </div>
            <div class="team-member">
                <div class="team-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <h3>Team Member</h3>
                <p class="designation">Head Technician</p>
                <p>Expert in mobile repair and diagnostics</p>
            </div>
            <div class="team-member">
                <div class="team-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <h3>Team Member</h3>
                <p class="designation">Training Coordinator</p>
                <p>Managing training programs and student success</p>
            </div>
        </div>
        
        <div class="team-note">
            <p><em>Note: Team member information and photos can be updated from the admin panel once Facebook content is imported.</em></p>
        </div>
    </div>
</section>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
