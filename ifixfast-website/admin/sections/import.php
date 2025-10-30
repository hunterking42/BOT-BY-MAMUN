<?php
/**
 * Facebook Content Import Section
 */

$import_success = false;
$import_error = '';

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['import_content'])) {
    $content_type = sanitize($_POST['content_type']);
    $fb_source = sanitize($_POST['fb_source']);
    
    if (isset($_FILES['content_file']) && $_FILES['content_file']['error'] == 0) {
        $upload = uploadFile($_FILES['content_file']);
        
        if ($upload['success']) {
            $data = [];
            
            switch ($content_type) {
                case 'gallery':
                    $data = [
                        'title' => sanitize($_POST['title']),
                        'description' => sanitize($_POST['description']),
                        'image_path' => $upload['filename'],
                        'type' => 'image',
                        'category' => sanitize($_POST['category']),
                        'fb_source' => $fb_source,
                        'fb_post_date' => !empty($_POST['fb_post_date']) ? $_POST['fb_post_date'] : null,
                        'requires_permission' => isset($_POST['requires_permission']) ? 1 : 0,
                        'status' => 'active'
                    ];
                    $db->insert('gallery', $data);
                    break;
                    
                case 'blog':
                    $data = [
                        'title' => sanitize($_POST['title']),
                        'content' => sanitize($_POST['content']),
                        'excerpt' => sanitize($_POST['excerpt']),
                        'image' => $upload['filename'],
                        'fb_source' => $fb_source,
                        'fb_post_date' => !empty($_POST['fb_post_date']) ? $_POST['fb_post_date'] : null,
                        'author' => sanitize($_POST['author']),
                        'status' => 'published'
                    ];
                    $db->insert('blog_posts', $data);
                    break;
                    
                case 'testimonial':
                    $data = [
                        'name' => sanitize($_POST['name']),
                        'designation' => sanitize($_POST['designation']),
                        'content' => sanitize($_POST['content']),
                        'image' => $upload['filename'],
                        'rating' => (int)$_POST['rating'],
                        'fb_source' => $fb_source,
                        'status' => 'active'
                    ];
                    $db->insert('testimonials', $data);
                    break;
            }
            
            $import_success = true;
        } else {
            $import_error = $upload['message'];
        }
    } else {
        $import_error = 'Please select a file to upload.';
    }
}
?>

<div class="admin-header">
    <h1>Import Facebook Content</h1>
    <p>Upload content from Facebook pages with proper attribution</p>
</div>

<?php if ($import_success): ?>
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i> Content imported successfully!
</div>
<?php endif; ?>

<?php if ($import_error): ?>
<div class="alert alert-error">
    <i class="fas fa-exclamation-circle"></i> <?php echo $import_error; ?>
</div>
<?php endif; ?>

<div class="admin-card">
    <h2>Facebook Pages</h2>
    <p>Content can be imported from the following Facebook pages:</p>
    <ul class="fb-pages-list">
        <li><a href="<?php echo FB_PAGES['official']; ?>" target="_blank"><i class="fab fa-facebook"></i> IFixFast Official</a></li>
        <li><a href="<?php echo FB_PAGES['training']; ?>" target="_blank"><i class="fab fa-facebook"></i> IFixFast Training Center</a></li>
        <li><a href="<?php echo FB_PAGES['training_bd']; ?>" target="_blank"><i class="fab fa-facebook"></i> IFixFast Training Center BD</a></li>
        <li><a href="<?php echo FB_PAGES['unlock']; ?>" target="_blank"><i class="fab fa-facebook"></i> IFixFast Unlock</a></li>
    </ul>
</div>

<div class="admin-card">
    <h2>Import Instructions</h2>
    <div class="import-instructions">
        <h3>How to Import Content:</h3>
        <ol>
            <li>Visit one of the Facebook pages listed above</li>
            <li>Find the post/image/video you want to import</li>
            <li>Download or screenshot the content</li>
            <li>Copy the Facebook post URL</li>
            <li>Fill out the form below with the content details</li>
            <li>Upload the file and submit</li>
        </ol>
        
        <h3>Important Notes:</h3>
        <ul>
            <li>✓ Only import publicly accessible content</li>
            <li>✓ Always provide the original Facebook post URL for attribution</li>
            <li>✓ Check "Requires Permission" if you're unsure about copyright</li>
            <li>✓ Optimize images before uploading (recommended: WebP format, max 2MB)</li>
            <li>✓ Videos should be in MP4 format, max 10MB</li>
        </ul>
    </div>
</div>

<div class="admin-card">
    <h2>Upload Content</h2>
    
    <form method="POST" enctype="multipart/form-data" class="import-form">
        <div class="form-group">
            <label for="content_type">Content Type *</label>
            <select id="content_type" name="content_type" required onchange="toggleFields()">
                <option value="">Select Type</option>
                <option value="gallery">Gallery Image/Video</option>
                <option value="blog">Blog Post</option>
                <option value="testimonial">Testimonial</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="fb_source">Facebook Post URL *</label>
            <input type="url" id="fb_source" name="fb_source" placeholder="https://www.facebook.com/..." required>
            <small>Paste the URL of the original Facebook post for attribution</small>
        </div>
        
        <div class="form-group">
            <label for="content_file">Upload File *</label>
            <input type="file" id="content_file" name="content_file" accept="image/*,video/*" required>
            <small>Max file size: 10MB. Supported formats: JPG, PNG, WebP, MP4</small>
        </div>
        
        <!-- Common Fields -->
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title">
        </div>
        
        <div class="form-group field-gallery field-blog">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3"></textarea>
        </div>
        
        <!-- Gallery Fields -->
        <div class="form-group field-gallery">
            <label for="category">Category</label>
            <input type="text" id="category" name="category" placeholder="e.g., Repair, Training, Before/After">
        </div>
        
        <!-- Blog Fields -->
        <div class="form-group field-blog">
            <label for="content">Full Content *</label>
            <textarea id="content" name="content" rows="8"></textarea>
        </div>
        
        <div class="form-group field-blog">
            <label for="excerpt">Excerpt</label>
            <textarea id="excerpt" name="excerpt" rows="2"></textarea>
        </div>
        
        <div class="form-group field-blog">
            <label for="author">Author</label>
            <input type="text" id="author" name="author" value="IFixFast Team">
        </div>
        
        <!-- Testimonial Fields -->
        <div class="form-group field-testimonial">
            <label for="name">Customer Name *</label>
            <input type="text" id="name" name="name">
        </div>
        
        <div class="form-group field-testimonial">
            <label for="designation">Designation</label>
            <input type="text" id="designation" name="designation" placeholder="e.g., Student, Customer">
        </div>
        
        <div class="form-group field-testimonial">
            <label for="content">Testimonial Text *</label>
            <textarea id="content" name="content" rows="4"></textarea>
        </div>
        
        <div class="form-group field-testimonial">
            <label for="rating">Rating</label>
            <select id="rating" name="rating">
                <option value="5">5 Stars</option>
                <option value="4">4 Stars</option>
                <option value="3">3 Stars</option>
            </select>
        </div>
        
        <!-- Common Fields -->
        <div class="form-group">
            <label for="fb_post_date">Facebook Post Date</label>
            <input type="date" id="fb_post_date" name="fb_post_date">
        </div>
        
        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="requires_permission">
                This content may require permission from the original source
            </label>
        </div>
        
        <button type="submit" name="import_content" class="btn btn-primary">Import Content</button>
    </form>
</div>

<script>
function toggleFields() {
    const contentType = document.getElementById('content_type').value;
    
    // Hide all type-specific fields
    document.querySelectorAll('.field-gallery, .field-blog, .field-testimonial').forEach(el => {
        el.style.display = 'none';
        el.querySelectorAll('input, textarea, select').forEach(input => {
            input.removeAttribute('required');
        });
    });
    
    // Show relevant fields
    if (contentType) {
        document.querySelectorAll('.field-' + contentType).forEach(el => {
            el.style.display = 'block';
        });
    }
}

// Initialize
toggleFields();
</script>
