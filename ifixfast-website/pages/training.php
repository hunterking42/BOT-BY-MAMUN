<?php
/**
 * Training Page
 */

$courses = $db->fetchAll("SELECT * FROM courses WHERE status = 'active' ORDER BY id ASC");
$testimonials = $db->fetchAll("SELECT * FROM testimonials WHERE status = 'active' ORDER BY RAND() LIMIT 3");

require_once BASE_PATH . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Training Programs</h1>
        <?php echo getBreadcrumb('training'); ?>
    </div>
</section>

<section class="training-intro section">
    <div class="container">
        <div class="intro-content">
            <h2>Professional Mobile Repair Training</h2>
            <p>Learn from industry experts and become a certified mobile repair technician. Our comprehensive training programs cover everything from basic repairs to advanced chip-level troubleshooting.</p>
            
            <div class="training-benefits">
                <div class="benefit-item">
                    <i class="fas fa-certificate"></i>
                    <h3>Certification</h3>
                    <p>Industry-recognized certificate upon completion</p>
                </div>
                <div class="benefit-item">
                    <i class="fas fa-hands-helping"></i>
                    <h3>Hands-on Training</h3>
                    <p>Practical experience with real devices</p>
                </div>
                <div class="benefit-item">
                    <i class="fas fa-briefcase"></i>
                    <h3>Job Assistance</h3>
                    <p>Career guidance and placement support</p>
                </div>
                <div class="benefit-item">
                    <i class="fas fa-users"></i>
                    <h3>Expert Instructors</h3>
                    <p>Learn from experienced professionals</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="courses-section section bg-light">
    <div class="container">
        <div class="section-header">
            <h2>Available Courses</h2>
            <p>Choose the right course for your career goals</p>
        </div>
        
        <div class="courses-grid">
            <?php foreach ($courses as $course): ?>
            <div class="course-card">
                <?php if ($course['image']): ?>
                <img src="<?php echo getAssetUrl($course['image']); ?>" alt="<?php echo htmlspecialchars($course['title']); ?>" loading="lazy">
                <?php else: ?>
                <div class="course-placeholder">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <?php endif; ?>
                
                <div class="course-content">
                    <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                    <p><?php echo truncate($course['description'], 150); ?></p>
                    
                    <div class="course-info">
                        <?php if ($course['duration']): ?>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span><?php echo htmlspecialchars($course['duration']); ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($course['fee']): ?>
                        <div class="info-item">
                            <i class="fas fa-tag"></i>
                            <span><?php echo htmlspecialchars($course['fee']); ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($course['next_batch']): ?>
                        <div class="info-item">
                            <i class="fas fa-calendar"></i>
                            <span>Next Batch: <?php echo formatDate($course['next_batch']); ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($course['fb_source']): ?>
                        <?php echo getFacebookAttribution($course['fb_source'], 'IFixFast Training Center'); ?>
                    <?php endif; ?>
                    
                    <a href="#register" class="btn btn-primary" onclick="selectCourse('<?php echo htmlspecialchars($course['title']); ?>')">Register Now</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if (!empty($testimonials)): ?>
<section class="student-testimonials section">
    <div class="container">
        <div class="section-header">
            <h2>Student Success Stories</h2>
            <p>Hear from our successful graduates</p>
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

<section class="registration-section section bg-light" id="register">
    <div class="container">
        <div class="registration-wrapper">
            <h2>Course Registration</h2>
            <p>Fill out the form below to register for a course</p>
            
            <form action="<?php echo BASE_URL; ?>?page=training&action=register" method="POST" class="registration-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone *</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="course">Select Course *</label>
                        <select id="course" name="course" required>
                            <option value="">Choose a course</option>
                            <?php foreach ($courses as $course): ?>
                            <option value="<?php echo htmlspecialchars($course['title']); ?>"><?php echo htmlspecialchars($course['title']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="education">Educational Background</label>
                    <input type="text" id="education" name="education">
                </div>
                
                <div class="form-group">
                    <label for="message">Why do you want to join this course?</label>
                    <textarea id="message" name="message" rows="4"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Submit Registration</button>
            </form>
        </div>
    </div>
</section>

<?php
// Handle registration submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_GET['action']) && $_GET['action'] == 'register') {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $course = sanitize($_POST['course']);
    $education = sanitize($_POST['education']);
    $message = sanitize($_POST['message']);
    
    $data = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'subject' => 'Course Registration: ' . $course,
        'message' => "Education: $education\n\nMessage: $message"
    ];
    
    if ($db->insert('contact_messages', $data)) {
        echo '<script>alert("Your registration has been submitted successfully! We will contact you soon.");</script>';
    }
}
?>

<script>
function selectCourse(courseName) {
    document.getElementById('course').value = courseName;
}
</script>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
