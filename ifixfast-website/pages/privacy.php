<?php
/**
 * Privacy Policy Page
 */

require_once BASE_PATH . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Privacy Policy</h1>
        <?php echo getBreadcrumb('privacy'); ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="content-wrapper" style="max-width: 800px; margin: 0 auto;">
            <h2>Privacy Policy for <?php echo SITE_NAME; ?></h2>
            <p><em>Last updated: <?php echo date('F d, Y'); ?></em></p>
            
            <h3>1. Information We Collect</h3>
            <p>We collect information that you provide directly to us when you:</p>
            <ul>
                <li>Submit a contact form</li>
                <li>Request a service quote</li>
                <li>Register for training courses</li>
                <li>Submit an unlock request</li>
                <li>Subscribe to our newsletter</li>
            </ul>
            
            <h3>2. How We Use Your Information</h3>
            <p>We use the information we collect to:</p>
            <ul>
                <li>Provide and improve our services</li>
                <li>Respond to your inquiries and requests</li>
                <li>Send you updates about our services</li>
                <li>Process your service requests</li>
                <li>Communicate with you about training programs</li>
            </ul>
            
            <h3>3. Information Sharing</h3>
            <p>We do not sell, trade, or rent your personal information to third parties. We may share your information only in the following circumstances:</p>
            <ul>
                <li>With your consent</li>
                <li>To comply with legal obligations</li>
                <li>To protect our rights and safety</li>
            </ul>
            
            <h3>4. Facebook Content Attribution</h3>
            <p>This website displays content from our official Facebook pages. All Facebook assets are used with proper attribution to their original sources. The content includes:</p>
            <ul>
                <li>Images and videos from our Facebook pages</li>
                <li>Posts and updates</li>
                <li>Customer testimonials shared on Facebook</li>
            </ul>
            <p>Each piece of content includes a link to the original Facebook post. If you are the owner of any content and wish to have it removed, please <a href="<?php echo BASE_URL; ?>?page=contact">contact us</a>.</p>
            
            <h3>5. Cookies</h3>
            <p>We use cookies to improve your browsing experience. Cookies are small text files stored on your device. You can control cookies through your browser settings.</p>
            
            <h3>6. Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information. However, no method of transmission over the internet is 100% secure.</p>
            
            <h3>7. Your Rights</h3>
            <p>You have the right to:</p>
            <ul>
                <li>Access your personal information</li>
                <li>Correct inaccurate information</li>
                <li>Request deletion of your information</li>
                <li>Opt-out of marketing communications</li>
            </ul>
            
            <h3>8. Children's Privacy</h3>
            <p>Our services are not directed to children under 13. We do not knowingly collect information from children under 13.</p>
            
            <h3>9. Changes to This Policy</h3>
            <p>We may update this privacy policy from time to time. We will notify you of any changes by posting the new policy on this page.</p>
            
            <h3>10. Contact Us</h3>
            <p>If you have any questions about this privacy policy, please contact us:</p>
            <ul>
                <li>Email: <?php echo SITE_EMAIL; ?></li>
                <li>Phone: <?php echo SITE_PHONE; ?></li>
                <li>Address: <?php echo SITE_ADDRESS; ?></li>
            </ul>
            
            <div class="mt-4 text-center">
                <a href="<?php echo BASE_URL; ?>?page=contact" class="btn btn-primary">Contact Us</a>
            </div>
        </div>
    </div>
</section>

<style>
.content-wrapper h3 {
    margin-top: 30px;
    margin-bottom: 15px;
    color: var(--dark-color);
}
.content-wrapper ul {
    margin-left: 30px;
    margin-bottom: 20px;
}
.content-wrapper ul li {
    margin-bottom: 8px;
}
</style>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
