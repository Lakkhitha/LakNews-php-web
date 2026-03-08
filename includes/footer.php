    </main>
    
    <footer class="footer">
        <div class="footer-content">
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-col">
                        <h3>About LakNews</h3>
                        <p>LakNews is Sri Lanka's trusted source for news and information. We deliver accurate, timely, and comprehensive coverage of events that matter to you.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                    
                    <div class="footer-col">
                        <h3>Categories</h3>
                        <ul>
                            <?php
                            $categories = getCategories();
                            $count = 0;
                            foreach ($categories as $cat):
                                if ($count < 6):
                            ?>
                            <li><a href="<?php echo SITE_URL; ?>/category.php?slug=<?php echo $cat['slug']; ?>"><?php echo $cat['name']; ?></a></li>
                            <?php
                                $count++;
                                endif;
                            endforeach;
                            ?>
                        </ul>
                    </div>
                    
                    <div class="footer-col">
                        <h3>Quick Links</h3>
                        <ul>
                            <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/about.php">About Us</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/contact.php">Contact Us</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/admin">Admin Panel</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-col">
                        <h3>Contact Info</h3>
                        <ul class="contact-list">
                            <li><i class="fas fa-map-marker-alt"></i> Homagama, Sri Lanka</li>
                            <li><i class="fas fa-phone"></i> 076-754-8229</li>
                            <li><i class="fas fa-envelope"></i> info@laknews.lk</li>
                            <li><i class="fas fa-user"></i> Lakkitha</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; <?php echo date('Y'); ?> LakNews. All Rights Reserved. Developed by Lakkitha.</p>
            </div>
        </div>
    </footer>
    
    <script src="<?php echo SITE_URL; ?>/assets/js/script.js"></script>
</body>
</html>
