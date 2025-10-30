<?php
/**
 * Gallery Page
 */

$category = isset($_GET['category']) ? sanitize($_GET['category']) : 'all';
$type = isset($_GET['type']) ? sanitize($_GET['type']) : 'all';

$sql = "SELECT * FROM gallery WHERE status = 'active'";
$params = [];

if ($category != 'all') {
    $sql .= " AND category = :category";
    $params['category'] = $category;
}

if ($type != 'all') {
    $sql .= " AND type = :type";
    $params['type'] = $type;
}

$sql .= " ORDER BY created_at DESC";

$gallery_items = $db->fetchAll($sql, $params);
$categories = $db->fetchAll("SELECT DISTINCT category FROM gallery WHERE status = 'active' AND category IS NOT NULL");

require_once BASE_PATH . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h1>Gallery</h1>
        <?php echo getBreadcrumb('gallery'); ?>
    </div>
</section>

<section class="gallery-section section">
    <div class="container">
        <div class="gallery-intro">
            <h2>Our Work Portfolio</h2>
            <p>Browse through our collection of repair work, training sessions, and customer success stories</p>
        </div>
        
        <!-- Filters -->
        <div class="gallery-filters">
            <div class="filter-group">
                <label>Category:</label>
                <a href="<?php echo BASE_URL; ?>?page=gallery&type=<?php echo $type; ?>" class="filter-btn <?php echo ($category == 'all') ? 'active' : ''; ?>">All</a>
                <?php foreach ($categories as $cat): ?>
                    <?php if (!empty($cat['category'])): ?>
                    <a href="<?php echo BASE_URL; ?>?page=gallery&category=<?php echo urlencode($cat['category']); ?>&type=<?php echo $type; ?>" 
                       class="filter-btn <?php echo ($category == $cat['category']) ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($cat['category']); ?>
                    </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            
            <div class="filter-group">
                <label>Type:</label>
                <a href="<?php echo BASE_URL; ?>?page=gallery&category=<?php echo $category; ?>" class="filter-btn <?php echo ($type == 'all') ? 'active' : ''; ?>">All</a>
                <a href="<?php echo BASE_URL; ?>?page=gallery&category=<?php echo $category; ?>&type=image" class="filter-btn <?php echo ($type == 'image') ? 'active' : ''; ?>">Images</a>
                <a href="<?php echo BASE_URL; ?>?page=gallery&category=<?php echo $category; ?>&type=video" class="filter-btn <?php echo ($type == 'video') ? 'active' : ''; ?>">Videos</a>
            </div>
        </div>
        
        <?php if (empty($gallery_items)): ?>
        <div class="no-content">
            <i class="fas fa-images"></i>
            <h3>No items found</h3>
            <p>Gallery items will be displayed here once content is uploaded from Facebook pages.</p>
            <a href="<?php echo BASE_URL; ?>?page=admin" class="btn btn-primary">Upload Content</a>
        </div>
        <?php else: ?>
        <!-- Gallery Grid -->
        <div class="gallery-grid">
            <?php foreach ($gallery_items as $item): ?>
            <div class="gallery-item" data-id="<?php echo $item['id']; ?>">
                <div class="gallery-item-inner">
                    <?php if ($item['type'] == 'video' && $item['video_path']): ?>
                        <video controls>
                            <source src="<?php echo getAssetUrl($item['video_path']); ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                        <div class="video-overlay">
                            <i class="fas fa-play-circle"></i>
                        </div>
                    <?php else: ?>
                        <img src="<?php echo getAssetUrl($item['image_path']); ?>" 
                             alt="<?php echo htmlspecialchars($item['title']); ?>" 
                             loading="lazy"
                             onclick="openLightbox(<?php echo $item['id']; ?>)">
                    <?php endif; ?>
                    
                    <?php if ($item['requires_permission']): ?>
                    <div class="permission-badge" title="This content may require permission from the original source">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php if ($item['title'] || $item['description'] || $item['fb_source']): ?>
                <div class="gallery-caption">
                    <?php if ($item['title']): ?>
                    <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                    <?php endif; ?>
                    
                    <?php if ($item['description']): ?>
                    <p><?php echo htmlspecialchars($item['description']); ?></p>
                    <?php endif; ?>
                    
                    <?php if ($item['category']): ?>
                    <span class="category-badge"><?php echo htmlspecialchars($item['category']); ?></span>
                    <?php endif; ?>
                    
                    <?php if ($item['fb_source']): ?>
                        <?php echo getFacebookAttribution($item['fb_source']); ?>
                    <?php endif; ?>
                    
                    <?php if ($item['fb_post_date']): ?>
                    <small class="post-date"><i class="fas fa-calendar"></i> <?php echo formatDate($item['fb_post_date']); ?></small>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <span class="lightbox-close">&times;</span>
    <div class="lightbox-content" onclick="event.stopPropagation()">
        <img id="lightbox-image" src="" alt="">
        <div id="lightbox-caption"></div>
    </div>
    <button class="lightbox-prev" onclick="event.stopPropagation(); navigateLightbox(-1)">&#10094;</button>
    <button class="lightbox-next" onclick="event.stopPropagation(); navigateLightbox(1)">&#10095;</button>
</div>

<script>
let currentLightboxIndex = 0;
const galleryItems = <?php echo json_encode($gallery_items); ?>;

function openLightbox(itemId) {
    const index = galleryItems.findIndex(item => item.id == itemId);
    if (index !== -1) {
        currentLightboxIndex = index;
        showLightboxImage();
        document.getElementById('lightbox').style.display = 'flex';
    }
}

function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
}

function navigateLightbox(direction) {
    currentLightboxIndex += direction;
    if (currentLightboxIndex < 0) currentLightboxIndex = galleryItems.length - 1;
    if (currentLightboxIndex >= galleryItems.length) currentLightboxIndex = 0;
    showLightboxImage();
}

function showLightboxImage() {
    const item = galleryItems[currentLightboxIndex];
    const img = document.getElementById('lightbox-image');
    const caption = document.getElementById('lightbox-caption');
    
    img.src = '<?php echo BASE_URL; ?>/uploads/' + item.image_path;
    img.alt = item.title || '';
    
    let captionHTML = '';
    if (item.title) captionHTML += '<h3>' + item.title + '</h3>';
    if (item.description) captionHTML += '<p>' + item.description + '</p>';
    if (item.fb_source) {
        captionHTML += '<div class="fb-attribution"><small><i class="fab fa-facebook"></i> Source: <a href="' + item.fb_source + '" target="_blank">Facebook</a></small></div>';
    }
    
    caption.innerHTML = captionHTML;
}

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    const lightbox = document.getElementById('lightbox');
    if (lightbox.style.display === 'flex') {
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') navigateLightbox(-1);
        if (e.key === 'ArrowRight') navigateLightbox(1);
    }
});
</script>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
