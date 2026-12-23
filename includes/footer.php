<?php
// ========================================================
// PUBLIC REUSABLE FOOTER COMPONENT
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';

$whatsappUrl = get_whatsapp_url();
$whatsappEnabled = get_setting('whatsapp_enabled', '1');
?>
    <!-- Footer Section -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-top">
                <!-- Column 1 -->
                <div class="footer-col-brand">
                    <div class="footer-logo-box">
                        <img src="<?php echo BASE_URL; ?>/Images/vyasa logo.webp" alt="VYASA Logo" class="footer-logo">
                    </div>
                    <p class="footer-desc">Experience excellence in education with Vyasa International School. Nurturing minds, building futures.</p>
                    <div class="footer-socials">
                        <a href="<?php echo e(get_setting('social_facebook', '#')); ?>" aria-label="Facebook"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg></a>
                        <a href="<?php echo e(get_setting('social_instagram', '#')); ?>" aria-label="Instagram"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></a>
                        <a href="<?php echo e(get_setting('social_linkedin', '#')); ?>" aria-label="LinkedIn"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg></a>
                        <a href="<?php echo e(get_setting('social_twitter', '#')); ?>" aria-label="Telegram"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg></a>
                    </div>
                </div>

                <!-- Column 2 -->
                <div class="footer-col-links">
                    <h4 class="footer-heading">Menu</h4>
                    <ul class="footer-menu">
                        <li><a href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/about-us.php">About us</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/vyasa-news-and-events.php">Blog</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/vyasa-news-and-events.php">Blog Details</a></li>
                    </ul>
                </div>

                <!-- Column 3 -->
                <div class="footer-col-links">
                    <h4 class="footer-heading">Facilities</h4>
                    <ul class="footer-menu">
                        <li><a href="<?php echo BASE_URL; ?>/vyasa-facilities.php">Features</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/careers.php">Careers</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/about-us.php">How it works</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/contact-us.php">Contact</a></li>
                    </ul>
                </div>

                <!-- Column 4 -->
                <div class="footer-col-newsletter">
                    <h4 class="footer-heading">Newsletter</h4>
                    <p class="footer-newsletter-text">Stay updated on the latest news, events, and announcements from Vyasa.</p>
                    <form class="footer-subscribe-form" action="<?php echo BASE_URL; ?>/api/subscribe-newsletter.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                        <input type="hidden" name="source_page" value="footer_newsletter">
                        <div style="display:none !important; opacity:0; position:absolute; left:-9999px;"><input type="text" name="website_url" tabindex="-1" autocomplete="off"></div>
                        <input type="email" name="EmailAddress" placeholder="Email address" required>
                        <button type="submit">Subscribe <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg></button>
                    </form>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="footer-bottom-inner">
                    <div class="footer-copyright">
                        &copy; <?php echo date('Y'); ?> <?php echo e(get_setting('site_name', 'Vyasa International School')); ?>. All rights reserved
                    </div>
                    <div class="footer-legal">
                        <a href="<?php echo BASE_URL; ?>/privacy-policy.php">Privacy Policy</a>
                        <a href="<?php echo BASE_URL; ?>/terms-of-service.php">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <?php if ($whatsappEnabled === '1' && !empty($whatsappUrl) && $whatsappUrl !== '#'): ?>
    <!-- WhatsApp Floating Button -->
    <a href="<?php echo e($whatsappUrl); ?>" class="whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="Chat with Vyasa on WhatsApp" title="Chat with Vyasa on WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zM223.9 413.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 334.1l-4.4-7.1c-18.9-30.2-28.9-65.3-28.9-101.4 0-103.1 84-187.2 187.3-187.2 50 0 97 19.5 132.3 54.8 35.4 35.3 54.8 82.4 54.8 132.3 0 103.2-84.1 187.3-187.3 187.3zm102.6-139.7c-5.6-2.8-33.3-16.4-38.5-18.3-5.2-1.9-9-2.8-12.8 2.8-3.7 5.6-14.6 18.3-17.9 22-3.3 3.8-6.6 4.2-12.2 1.4-5.6-2.8-23.7-8.8-45.2-28.1-16.7-15-28-33.5-31.3-39.1-3.3-5.6-.4-8.6 2.4-11.4 2.5-2.5 5.6-6.6 8.4-9.9 2.8-3.3 3.7-5.6 5.6-9.4 1.9-3.8 .9-7.1-.5-9.9-1.4-2.8-12.8-30.9-17.5-42.3-4.6-11.2-9.3-9.7-12.8-9.9-3.3-.2-7.1-.2-10.8-.2-3.8 0-9.9 1.4-15 7-5.2 5.6-19.7 19.3-19.7 47s20.2 54.4 23 58.2c2.8 3.8 39.7 60.5 96.1 84.9 13.4 5.8 23.9 9.2 32.1 11.8 13.5 4.3 25.8 3.7 35.5 2.2 10.9-1.7 33.3-13.6 38-26.8 4.7-13.1 4.7-24.4 3.3-26.8-1.4-2.4-5.2-3.8-10.8-6.6z"/></svg>
    </a>
    <?php endif; ?>

    <!-- Global Scripts -->
    <script src="<?php echo BASE_URL; ?>/js/components.js?v=4"></script>
    <script src="<?php echo BASE_URL; ?>/js/main.js?v=2"></script>
    
    <!-- Backend Form Integration Bridge -->
    <script>
        window.VYASA_CONFIG = {
            baseUrl: <?php echo json_encode(BASE_URL); ?>,
            csrfToken: <?php echo json_encode(csrf_token()); ?>
        };
    </script>
    <script src="<?php echo BASE_URL; ?>/assets/js/custom-alert.js?v=1"></script>
    <script src="<?php echo BASE_URL; ?>/assets/js/form-bridge.js?v=2"></script>
    <script src="<?php echo BASE_URL; ?>/js/announcements.js"></script>
</body>
</html>
