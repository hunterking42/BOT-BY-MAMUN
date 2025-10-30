<?php
/**
 * Admin Dashboard
 */

$stats = [
    'services' => $db->fetchOne("SELECT COUNT(*) as count FROM services WHERE status = 'active'")['count'],
    'courses' => $db->fetchOne("SELECT COUNT(*) as count FROM courses WHERE status = 'active'")['count'],
    'gallery' => $db->fetchOne("SELECT COUNT(*) as count FROM gallery WHERE status = 'active'")['count'],
    'blog_posts' => $db->fetchOne("SELECT COUNT(*) as count FROM blog_posts WHERE status = 'published'")['count'],
    'testimonials' => $db->fetchOne("SELECT COUNT(*) as count FROM testimonials WHERE status = 'active'")['count'],
    'messages' => $db->fetchOne("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'")['count'],
    'unlock_requests' => $db->fetchOne("SELECT COUNT(*) as count FROM unlock_requests WHERE status = 'pending'")['count']
];

$recent_messages = $db->fetchAll("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
$recent_unlocks = $db->fetchAll("SELECT * FROM unlock_requests ORDER BY created_at DESC LIMIT 5");
?>

<div class="admin-header">
    <h1>Dashboard</h1>
    <p>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_email']); ?></p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <i class="fas fa-tools"></i>
        <div>
            <h3><?php echo $stats['services']; ?></h3>
            <p>Active Services</p>
        </div>
    </div>
    <div class="stat-card">
        <i class="fas fa-graduation-cap"></i>
        <div>
            <h3><?php echo $stats['courses']; ?></h3>
            <p>Training Courses</p>
        </div>
    </div>
    <div class="stat-card">
        <i class="fas fa-images"></i>
        <div>
            <h3><?php echo $stats['gallery']; ?></h3>
            <p>Gallery Items</p>
        </div>
    </div>
    <div class="stat-card">
        <i class="fas fa-newspaper"></i>
        <div>
            <h3><?php echo $stats['blog_posts']; ?></h3>
            <p>Blog Posts</p>
        </div>
    </div>
    <div class="stat-card">
        <i class="fas fa-star"></i>
        <div>
            <h3><?php echo $stats['testimonials']; ?></h3>
            <p>Testimonials</p>
        </div>
    </div>
    <div class="stat-card alert">
        <i class="fas fa-envelope"></i>
        <div>
            <h3><?php echo $stats['messages']; ?></h3>
            <p>New Messages</p>
        </div>
    </div>
    <div class="stat-card alert">
        <i class="fas fa-unlock"></i>
        <div>
            <h3><?php echo $stats['unlock_requests']; ?></h3>
            <p>Pending Unlocks</p>
        </div>
    </div>
</div>

<div class="admin-grid">
    <div class="admin-card">
        <h2>Recent Messages</h2>
        <?php if (empty($recent_messages)): ?>
            <p>No messages yet.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_messages as $msg): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($msg['name']); ?></td>
                        <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                        <td><?php echo formatDate($msg['created_at']); ?></td>
                        <td><span class="badge badge-<?php echo $msg['status']; ?>"><?php echo $msg['status']; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <a href="<?php echo BASE_URL; ?>?page=admin&section=messages" class="btn btn-small">View All</a>
        <?php endif; ?>
    </div>
    
    <div class="admin-card">
        <h2>Recent Unlock Requests</h2>
        <?php if (empty($recent_unlocks)): ?>
            <p>No unlock requests yet.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Device</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_unlocks as $unlock): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($unlock['name']); ?></td>
                        <td><?php echo htmlspecialchars($unlock['device_model']); ?></td>
                        <td><?php echo formatDate($unlock['created_at']); ?></td>
                        <td><span class="badge badge-<?php echo $unlock['status']; ?>"><?php echo $unlock['status']; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <a href="<?php echo BASE_URL; ?>?page=admin&section=unlock-requests" class="btn btn-small">View All</a>
        <?php endif; ?>
    </div>
</div>

<div class="admin-card">
    <h2>Quick Actions</h2>
    <div class="quick-actions">
        <a href="<?php echo BASE_URL; ?>?page=admin&section=import" class="btn btn-primary">
            <i class="fas fa-upload"></i> Import Facebook Content
        </a>
        <a href="<?php echo BASE_URL; ?>?page=admin&section=gallery" class="btn btn-secondary">
            <i class="fas fa-plus"></i> Add Gallery Item
        </a>
        <a href="<?php echo BASE_URL; ?>?page=admin&section=blog" class="btn btn-secondary">
            <i class="fas fa-plus"></i> Create Blog Post
        </a>
        <a href="<?php echo BASE_URL; ?>?page=admin&section=messages" class="btn btn-secondary">
            <i class="fas fa-envelope"></i> View Messages
        </a>
    </div>
</div>
