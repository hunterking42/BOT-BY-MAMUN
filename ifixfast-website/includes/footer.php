    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><?php echo SITE_NAME; ?></h3>
                    <p><?php echo SITE_TAGLINE; ?></p>
                    <div class="social-links">
                        <a href="<?php echo FB_PAGES['official']; ?>" target="_blank" rel="noopener" title="IFixFast Official"><i class="fab fa-facebook"></i></a>
                        <a href="<?php echo FB_PAGES['training']; ?>" target="_blank" rel="noopener" title="Training Center"><i class="fas fa-graduation-cap"></i></a>
                        <a href="<?php echo FB_PAGES['unlock']; ?>" target="_blank" rel="noopener" title="Unlock Services"><i class="fas fa-unlock"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="<?php echo BASE_URL; ?>?page=services">Services</a></li>
                        <li><a href="<?php echo BASE_URL; ?>?page=training">Training</a></li>
                        <li><a href="<?php echo BASE_URL; ?>?page=unlock">Unlock Request</a></li>
                        <li><a href="<?php echo BASE_URL; ?>?page=gallery">Gallery</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Information</h4>
                    <ul>
                        <li><a href="<?php echo BASE_URL; ?>?page=about">About Us</a></li>
                        <li><a href="<?php echo BASE_URL; ?>?page=blog">Blog</a></li>
                        <li><a href="<?php echo BASE_URL; ?>?page=contact">Contact</a></li>
                        <li><a href="<?php echo BASE_URL; ?>?page=privacy">Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Contact Us</h4>
                    <ul class="contact-list">
                        <li><i class="fas fa-phone"></i> <?php echo SITE_PHONE; ?></li>
                        <li><i class="fas fa-envelope"></i> <?php echo SITE_EMAIL; ?></li>
                        <li><i class="fas fa-map-marker-alt"></i> <?php echo SITE_ADDRESS; ?></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
                <p class="attribution-notice">
                    <small>All Facebook assets are used with attribution to their original pages. 
                    <a href="<?php echo BASE_URL; ?>?page=contact">Contact us</a> for removal requests.</small>
                </p>
            </div>
        </div>
    </footer>
    
    <!-- Scripts -->
    <script src="<?php echo BASE_URL; ?>/assets/js/script.js"></script>
</body>
</html>
