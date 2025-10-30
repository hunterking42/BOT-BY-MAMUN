<?php
/**
 * Unlock Request Page
 */

require_once BASE_PATH . '/includes/header.php';

// Handle form submission
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_unlock'])) {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $device_model = sanitize($_POST['device_model']);
    $imei = sanitize($_POST['imei']);
    $serial_number = sanitize($_POST['serial_number']);
    $notes = sanitize($_POST['notes']);
    
    $file_path = '';
    if (isset($_FILES['device_file']) && $_FILES['device_file']['error'] == 0) {
        $upload = uploadFile($_FILES['device_file']);
        if ($upload['success']) {
            $file_path = $upload['filename'];
        } else {
            $error = $upload['message'];
        }
    }
    
    if (empty($error)) {
        $data = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'device_model' => $device_model,
            'imei' => $imei,
            'serial_number' => $serial_number,
            'file_path' => $file_path,
            'notes' => $notes,
            'status' => 'pending'
        ];
        
        if ($db->insert('unlock_requests', $data)) {
            $success = true;
        } else {
            $error = 'Failed to submit request. Please try again.';
        }
    }
}
?>

<section class="page-header">
    <div class="container">
        <h1>Device Unlock Request</h1>
        <?php echo getBreadcrumb('unlock'); ?>
    </div>
</section>

<section class="unlock-section section">
    <div class="container">
        <div class="unlock-intro">
            <h2>Professional Device Unlock Services</h2>
            <p>We provide reliable and secure unlock services for all types of mobile devices including iCloud unlock, FRP bypass, network unlock, and more.</p>
            
            <div class="unlock-features">
                <div class="feature-item">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Safe & Secure</h3>
                    <p>100% safe unlocking process</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-clock"></i>
                    <h3>Fast Service</h3>
                    <p>Quick turnaround time</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-mobile-alt"></i>
                    <h3>All Devices</h3>
                    <p>Support for all brands</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-headset"></i>
                    <h3>24/7 Support</h3>
                    <p>Round-the-clock assistance</p>
                </div>
            </div>
        </div>
        
        <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <div>
                <h3>Request Submitted Successfully!</h3>
                <p>Thank you for your unlock request. We will review your request and contact you within 24 hours.</p>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <p><?php echo $error; ?></p>
        </div>
        <?php endif; ?>
        
        <div class="unlock-form-wrapper">
            <h2>Submit Unlock Request</h2>
            <p>Fill out the form below with your device details</p>
            
            <form action="<?php echo BASE_URL; ?>?page=unlock" method="POST" enctype="multipart/form-data" class="unlock-form">
                <div class="form-section">
                    <h3>Personal Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>
                
                <div class="form-section">
                    <h3>Device Information</h3>
                    <div class="form-group">
                        <label for="device_model">Device Model *</label>
                        <input type="text" id="device_model" name="device_model" placeholder="e.g., iPhone 13 Pro, Samsung Galaxy S21" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="imei">IMEI Number</label>
                            <input type="text" id="imei" name="imei" placeholder="15-digit IMEI number">
                            <small>Dial *#06# to find your IMEI</small>
                        </div>
                        <div class="form-group">
                            <label for="serial_number">Serial Number</label>
                            <input type="text" id="serial_number" name="serial_number">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="device_file">Upload Device Screenshot (Optional)</label>
                        <input type="file" id="device_file" name="device_file" accept="image/*,.pdf">
                        <small>Upload a screenshot of your device lock screen or activation screen (Max 10MB)</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Additional Notes</label>
                        <textarea id="notes" name="notes" rows="4" placeholder="Describe the issue or any additional information"></textarea>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" name="submit_unlock" class="btn btn-primary">Submit Request</button>
                    <button type="reset" class="btn btn-secondary">Reset Form</button>
                </div>
            </form>
        </div>
    </div>
</section>

<section class="unlock-services section bg-light">
    <div class="container">
        <div class="section-header">
            <h2>Our Unlock Services</h2>
        </div>
        
        <div class="services-grid">
            <div class="service-item">
                <i class="fab fa-apple"></i>
                <h3>iCloud Unlock</h3>
                <p>Remove iCloud activation lock from iPhone and iPad</p>
            </div>
            <div class="service-item">
                <i class="fab fa-android"></i>
                <h3>FRP Bypass</h3>
                <p>Google account verification bypass for Android devices</p>
            </div>
            <div class="service-item">
                <i class="fas fa-network-wired"></i>
                <h3>Network Unlock</h3>
                <p>Unlock carrier restrictions for all networks</p>
            </div>
            <div class="service-item">
                <i class="fas fa-lock-open"></i>
                <h3>Screen Lock Removal</h3>
                <p>Remove pattern, PIN, password, and fingerprint locks</p>
            </div>
            <div class="service-item">
                <i class="fas fa-sim-card"></i>
                <h3>SIM Unlock</h3>
                <p>Use any SIM card from any carrier</p>
            </div>
            <div class="service-item">
                <i class="fas fa-mobile-alt"></i>
                <h3>MDM Bypass</h3>
                <p>Remove Mobile Device Management restrictions</p>
            </div>
        </div>
        
        <div class="fb-attribution-box">
            <?php echo getFacebookAttribution(FB_PAGES['unlock'], 'IFixFast Unlock Services'); ?>
        </div>
    </div>
</section>

<section class="unlock-faq section">
    <div class="container">
        <div class="section-header">
            <h2>Frequently Asked Questions</h2>
        </div>
        
        <div class="faq-list">
            <div class="faq-item">
                <h3>How long does the unlock process take?</h3>
                <p>The unlock process typically takes 1-24 hours depending on the device model and unlock type. Some complex unlocks may take up to 48 hours.</p>
            </div>
            <div class="faq-item">
                <h3>Is the unlock process safe?</h3>
                <p>Yes, our unlock process is 100% safe and does not harm your device. We use professional tools and techniques.</p>
            </div>
            <div class="faq-item">
                <h3>What information do I need to provide?</h3>
                <p>You need to provide your device model, IMEI number (optional but recommended), and a description of the lock issue.</p>
            </div>
            <div class="faq-item">
                <h3>Do you offer a warranty?</h3>
                <p>Yes, we provide a warranty on all our unlock services. If the device gets locked again, we will unlock it free of charge.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
