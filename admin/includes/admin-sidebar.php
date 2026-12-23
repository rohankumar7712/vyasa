<?php
// ========================================================
// ADMIN SIDEBAR NAVIGATION
// Exact layout matching designer UI (image)
// ========================================================

$currentAdmin = get_logged_in_admin();
$activePage = $active_admin_page ?? 'dashboard';
$adminHomeUrl = get_admin_home_url();

$canDashboard     = admin_can('dashboard', 'view');
$canPages         = admin_can('pages', 'view');
$canArticles      = admin_can('articles', 'view');
$canAnnouncements = admin_can('announcements', 'view');
$canEvents        = admin_can('events', 'view');
$canAchievements  = admin_can('achievements', 'view');
$canTestimonials  = admin_can('testimonials', 'view');
$canResources     = admin_can('resources', 'view');
$showContentGroup = $canPages || $canArticles || $canAnnouncements || $canEvents || $canAchievements || $canTestimonials || $canResources;

$canInquiries     = admin_can('inquiries', 'view');
$canCareers       = admin_can('careers', 'view');
$showCommsGroup   = $canInquiries || $canCareers;

$canRoles         = admin_can('roles', 'view');
$canSettings      = admin_can('settings', 'view');
?>
<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <a href="<?php echo e($adminHomeUrl); ?>">
                <img src="<?php echo BASE_URL; ?>/Images/vyasa logo.webp" alt="Vyasa Logo" onerror="this.src='https://placehold.co/120x40/002b7f/white?text=VYASA'">
            </a>
        </div>
    </div>

    <nav class="sidebar-nav">
        <ul>
            <?php if ($canDashboard): ?>
                <!-- 1. Dashboard -->
                <li class="<?php echo $activePage === 'dashboard' ? 'active' : ''; ?>" data-page="dashboard.php">
                    <a href="<?php echo BASE_URL; ?>/admin/dashboard.php">
                        <i class="fa-solid fa-border-all"></i> Dashboard
                    </a>
                </li>
            <?php endif; ?>

            <?php if ($showContentGroup): ?>
                <!-- 2. Content Management -->
                <li class="menu-item-has-children <?php echo in_array($activePage, ['pages', 'page_editor', 'articles', 'announcements', 'events', 'achievements', 'testimonials', 'resources']) ? 'open' : ''; ?>" data-group="content">
                    <a href="#"><i class="fa-solid fa-layer-group"></i> Content Management</a>
                    <ul class="sub-menu <?php echo in_array($activePage, ['pages', 'page_editor', 'articles', 'announcements', 'events', 'achievements', 'testimonials', 'resources']) ? 'open' : ''; ?>">
                        <?php if ($canPages): ?>
                            <li class="<?php echo $activePage === 'pages' ? 'active' : ''; ?>" data-page="pages.php">
                                <a href="<?php echo BASE_URL; ?>/admin/pages.php"><i class="fa-regular fa-file-lines"></i> Pages</a>
                            </li>
                        <?php endif; ?>
                        <?php if ($canArticles): ?>
                            <li class="<?php echo $activePage === 'articles' ? 'active' : ''; ?>" data-page="articles.php">
                                <a href="<?php echo BASE_URL; ?>/admin/articles.php"><i class="fa-regular fa-newspaper"></i> Articles / Blog</a>
                            </li>
                        <?php endif; ?>
                        <?php if ($canAnnouncements): ?>
                            <li class="<?php echo $activePage === 'announcements' ? 'active' : ''; ?>" data-page="announcements.php">
                                <a href="<?php echo BASE_URL; ?>/admin/announcements.php"><i class="fa-solid fa-bullhorn"></i> Announcements</a>
                            </li>
                        <?php endif; ?>
                        <?php if ($canEvents): ?>
                            <li class="<?php echo $activePage === 'events' ? 'active' : ''; ?>" data-page="events.php">
                                <a href="<?php echo BASE_URL; ?>/admin/events.php"><i class="fa-regular fa-calendar-days"></i> Events & Programs</a>
                            </li>
                        <?php endif; ?>
                        <?php if ($canAchievements): ?>
                            <li class="<?php echo $activePage === 'achievements' ? 'active' : ''; ?>" data-page="achievements.php">
                                <a href="<?php echo BASE_URL; ?>/admin/achievements.php"><i class="fa-solid fa-award"></i> Achievements</a>
                            </li>
                        <?php endif; ?>
                        <?php if ($canTestimonials): ?>
                            <li class="<?php echo $activePage === 'testimonials' ? 'active' : ''; ?>" data-page="testimonials.php">
                                <a href="<?php echo BASE_URL; ?>/admin/testimonials.php"><i class="fa-regular fa-comment-dots"></i> Testimonials</a>
                            </li>
                        <?php endif; ?>
                        <?php if ($canResources): ?>
                            <li class="<?php echo $activePage === 'resources' ? 'active' : ''; ?>" data-page="resources.php">
                                <a href="<?php echo BASE_URL; ?>/admin/resources.php"><i class="fa-solid fa-file-arrow-down"></i> Newsletters & Downloads</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </li>
            <?php endif; ?>

            <?php if ($showCommsGroup): ?>
                <!-- 3. Communications & HR -->
                <li class="menu-item-has-children <?php echo in_array($activePage, ['inquiries', 'campus_visits', 'newsletter_subscribers', 'careers', 'jobs', 'job_applications']) ? 'open' : ''; ?>" data-group="comms">
                    <a href="#"><i class="fa-solid fa-envelope-open-text"></i> Communications & HR</a>
                    <ul class="sub-menu <?php echo in_array($activePage, ['inquiries', 'campus_visits', 'newsletter_subscribers', 'careers', 'jobs', 'job_applications']) ? 'open' : ''; ?>">
                        <?php if ($canInquiries): ?>
                            <li class="<?php echo $activePage === 'inquiries' ? 'active' : ''; ?>" data-page="inquiries.php">
                                <a href="<?php echo BASE_URL; ?>/admin/inquiries.php"><i class="fa-solid fa-circle-question"></i> Inquiries</a>
                            </li>
                            <li class="<?php echo $activePage === 'campus_visits' ? 'active' : ''; ?>" data-page="campus-visits.php">
                                <a href="<?php echo BASE_URL; ?>/admin/campus-visits.php"><i class="fa-solid fa-calendar-check"></i> Campus Visits</a>
                            </li>
                            <li class="<?php echo $activePage === 'newsletter_subscribers' ? 'active' : ''; ?>" data-page="newsletter-subscribers.php">
                                <a href="<?php echo BASE_URL; ?>/admin/newsletter-subscribers.php"><i class="fa-solid fa-newspaper"></i> Newsletter Subscribers</a>
                            </li>
                        <?php endif; ?>
                        <?php if ($canCareers): ?>
                            <li class="<?php echo in_array($activePage, ['careers', 'jobs']) ? 'active' : ''; ?>" data-page="jobs.php">
                                <a href="<?php echo BASE_URL; ?>/admin/jobs.php"><i class="fa-solid fa-briefcase"></i> Job Vacancies</a>
                            </li>
                            <li class="<?php echo $activePage === 'job_applications' ? 'active' : ''; ?>" data-page="job-applications.php">
                                <a href="<?php echo BASE_URL; ?>/admin/job-applications.php"><i class="fa-solid fa-users"></i> Job Applicants</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </li>
            <?php endif; ?>

            <?php if ($canRoles): ?>
                <!-- 4. Role & Access Management -->
                <li class="<?php echo $activePage === 'roles' ? 'active' : ''; ?>" data-page="roles.php">
                    <a href="<?php echo BASE_URL; ?>/admin/roles.php">
                        <i class="fa-solid fa-user-shield"></i> Role & Access Management
                    </a>
                </li>
            <?php endif; ?>

            <?php if ($canSettings): ?>
                <!-- 5. Settings -->
                <li class="<?php echo $activePage === 'settings' ? 'active' : ''; ?>" data-page="settings.php">
                    <a href="<?php echo BASE_URL; ?>/admin/settings.php">
                        <i class="fa-solid fa-gear"></i> Settings
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <button class="collapse-menu-btn"><i class="fa-regular fa-circle-left"></i> Collapse Menu</button>
    </div>
</aside>
