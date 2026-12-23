<?php
// ========================================================
// PUBLIC REUSABLE NAVBAR WITH MEGA MENU
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../core/helpers.php';

$activeNav = $active_nav ?? 'home';
?>
<!-- Navigation Bar -->
<nav class="navbar">
    <div class="logo">
        <a href="<?php echo BASE_URL; ?>/index.php">
            <img src="<?php echo BASE_URL; ?>/Images/vyasa logo.webp" alt="<?php echo e(get_setting('site_name', 'Vyasa Logo')); ?>" onerror="this.src='https://placehold.co/140x50/002b7f/white?text=VYASA'">
        </a>
    </div>
    <ul class="nav-links">
        <li class="mobile-drawer-header">
            <span class="drawer-title">Menu</span>
            <button class="nav-close-btn" type="button" aria-label="Close Navigation">&times;</button>
        </li>
        <li><a href="<?php echo BASE_URL; ?>/index.php" class="<?php echo $activeNav === 'home' ? 'active' : ''; ?>">Home</a></li>
        <li class="has-mega-menu">
            <a href="<?php echo BASE_URL; ?>/about-us.php" class="dropdown-toggle <?php echo $activeNav === 'about' ? 'active' : ''; ?>">
                <span>About Us</span>
                <span class="dropdown-icon">+</span>
            </a>
            <div class="mega-menu">
                <div class="mega-menu-column">
                    <h4>ABOUT US</h4>
                    <ul>
                        <li><a href="<?php echo BASE_URL; ?>/about-us.php#history">OUR HISTORY</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/about-us.php#values">OUR VALUES</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/about-us.php#milestones">MILESTONES</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/about-us.php#advisory-board">ADVISORY BOARD</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/about-us.php#management">MANAGEMENT</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/vyasa-gallery.php">CAMPUS GALLERY</a></li>
                    </ul>
                </div>
                <div class="mega-menu-column">
                    <h4>INSTITUTIONS</h4>
                    <ul>
                        <li><a href="<?php echo BASE_URL; ?>/vyasa-international-school.php">INTL. SCHOOL</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/vyasa-pu-college.php">PU COLLEGE</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/integrated-coaching-programs.php">COACHING PROGRAMS</a></li>
                    </ul>
                </div>
                <div class="mega-menu-column">
                    <h4>LIFE AT VYASA</h4>
                    <ul>
                        <li><a href="<?php echo BASE_URL; ?>/vyasa-curriculum.php">CURRICULUM</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/campuslife.php">ACTIVITIES</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/mun.php">VYASA MUN</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/vyasa-assessment.php">ASSESSMENTS</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/circulars.php">CIRCULARS</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/results.php">RESULTS</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/vyasa-achievements.php">ACHIEVEMENTS</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/campuslife.php#co-curricular">CO-CURRICULAR</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/vyasa-facilities.php">INFRASTRUCTURE</a></li>
                    </ul>
                </div>
                <div class="mega-menu-column">
                    <h4>HELP CENTER</h4>
                    <ul>
                        <li><a href="<?php echo BASE_URL; ?>/resources.php">KNOWLEDGE BASE</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/parent.php">PARENTS GUIDE</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/vyasa-faq.php">FAQS</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/admissions.php#fee-structure">FEE STRUCTURE</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/careers.php">CAREERS</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/vyasa-news-and-events.php">NEWS & EVENTS</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/contact-us.php">CONTACT US</a></li>
                    </ul>
                </div>
            </div>
        </li>
        <li><a href="<?php echo BASE_URL; ?>/academics.php" class="<?php echo $activeNav === 'academics' ? 'active' : ''; ?>">Academics</a></li>
        <li><a href="<?php echo BASE_URL; ?>/admissions.php" class="<?php echo $activeNav === 'admissions' ? 'active' : ''; ?>">Admissions</a></li>
        <li><a href="<?php echo BASE_URL; ?>/circulars.php" class="<?php echo $activeNav === 'circulars' ? 'active' : ''; ?>">Circulars</a></li>
        <li><a href="<?php echo BASE_URL; ?>/campuslife.php" class="<?php echo $activeNav === 'campuslife' ? 'active' : ''; ?>">Campus Life</a></li>
        <li><a href="<?php echo BASE_URL; ?>/contact-us.php" class="<?php echo $activeNav === 'contact' ? 'active' : ''; ?>">Contact Us</a></li>
    
        <li class="mobile-apply-li"><a href="#" class="apply-btn mobile-apply-btn">APPLY NOW</a></li>
    </ul>
    <a href="#" class="apply-btn">APPLY NOW</a>
    <button class="menu-btn" aria-label="Toggle Navigation">☰</button>
</nav>
<div class="menu-overlay"></div>

