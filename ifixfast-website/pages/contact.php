<?php
/**
 * Contact Page
 */

require_once BASE_PATH . '/includes/header.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_contact'])) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all required fields.';
    } else {
        $data = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'subject' => $subject,
            'message' => $message,
            'status' => 'new'
        ];
        
        if ($db->insert('contact_messages', $data)) {
            $success = true;
            
            // Send email notification
            $email_subject = "New Contact Message: " . $subject;
            $email_message = "Name: $name\nEmail: $email\nPhone: $phone\n\nMessage:\n$message";
            sendEmail(SITE_EMAIL, $email_subject, nl2br($email_message));
        } else {
            $error = 'Failed to send message. Please try again.';
        }
    }
}

$preselected_service = isset($_GET['service']) ? sanitize($_GET['service']) : '';
?>

<section class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <?php echo getBreadcrumb('contact'); ?>
    </div>
</section>

<section class="contact-section section">
    <div class="container">
        <div class="contact-intro">
            <h2>Get In Touch</h2>
            <p>Have a question or need assistance? We're here to help!</p>
        </div>
        
        <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <div>
                <h3>Message Sent Successfully!</h3>
                <p>Thank you for contacting us. We will get back to you as soon as possible.</p>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <p><?php echo $error; ?></p>
        </div>
        <?php endif; ?>
        
        <div class="contact-content">
            <div class="contact-info">
                <h3>Contact Information</h3>
                
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h4>Address</h4>
                        <p><?php echo SITE_ADDRESS; ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h4>Phone</h4>
                        <p><a href="tel:<?php echo SITE_PHONE; ?>"><?php echo SITE_PHONE; ?></a></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>Email</h4>
                        <p><a href="mailto:<?php echo SITE_EMAIL; ?>"><?php echo SITE_EMAIL; ?></a></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h4>Business Hours</h4>
                        <p>Saturday - Thursday: 10:00 AM - 8:00 PM</p>
                        <p>Friday: Closed</p>
                    </div>
                </div>
                
                <div class="social-links">
                    <h4>Follow Us</h4>
                    <div class="social-icons">
                        <a href="<?php echo FB_PAGES['official']; ?>" target="_blank" rel="noopener" title="IFixFast Official"><i class="fab fa-facebook"></i></a>
                        <a href="<?php echo FB_PAGES['training']; ?>" target="_blank" rel="noopener" title="Training Center"><i class="fas fa-graduation-cap"></i></a>
                        <a href="<?php echo FB_PAGES['unlock']; ?>" target="_blank" rel="noopener" title="Unlock Services"><i class="fas fa-unlock"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-wrapper">
                <h3>Send Us a Message</h3>
                
                <form action="<?php echo BASE_URL; ?>?page=contact" method="POST" class="contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($preselected_service); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="6" required></textarea>
                    </div>
                    
                    <button type="submit" name="submit_contact" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="map-section">
    <div class="container-fluid">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d233668.38703692693!2d90.25446!3d23.810332!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8b087026b81%3A0x8fa563bbdd5904c2!2sDhaka!5e0!3m2!1sen!2sbd!4v1234567890" 
            width="100%" 
            height="450" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</section>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
