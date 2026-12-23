<?php
// ========================================================
// VYASA - PARENTS HUB & RESOURCES - VYASA
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_sections = get_page_sections('parent');

$hero = $page_sections['hero_section'] ?? [];
$quick_access = $page_sections['quick_access_section'] ?? [];
$parent_portal = $page_sections['parent_portal_section'] ?? [];
$important_downloads = $page_sections['important_downloads_section'] ?? [];
$support_contact = $page_sections['support_contact_section'] ?? [];

$page_title = "Parents Hub & Resources - Vyasa";
$active_nav = "parents";
$extra_css = ['css/pages/home.css', 'css/pages/parent.css'];

// Quick access card SVG icon resolver
$getQuickCardSvg = function(string $icon): string {
    $icon = trim($icon);
    if (str_starts_with($icon, '<svg')) {
        return $icon;
    }
    return match (strtolower($icon)) {
        'circulars', 'bell', 'announcements' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>',
        'portal', 'screen' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>',
        'guide', 'handbook' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>',
        'uniform', 'shirt' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.38 3.46L16 2a8 8 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"></path></svg>',
        'clock', 'time', 'timings' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>',
        'calendar', 'academic' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>',
        'transport', 'bus', 'routes' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>',
        'policies', 'shield' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>',
        'books', 'book', 'reading' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>',
        'ptm', 'users', 'meeting' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
        'downloads', 'download' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>',
        'holiday', 'sun' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>',
        'contact', 'message', 'chat' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>',
        'faqs', 'faq', 'help', 'question' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>',
        'safety', 'shield-check', 'security' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 12l2 2 4-4"></path></svg>',
        default => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>'
    };
};

require_once __DIR__ . '/includes/header.php';
?>

    <section class="parents-hero-section">
        <div class="parents-hero-overlay"></div>

        <div class="container hero-container">
            <!-- Navigation Bar -->
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <!-- Parents Hero Content -->
            <div class="hero-content parents-hero-content">
                <h1 class="parents-main-heading"><?php echo e($hero['title'] ?? 'Welcome to the Parents Hub'); ?></h1>
                <p class="parents-sub-heading">
                    <?php echo nl2br(e($hero['subtitle'] ?? "Everything you need to stay active, connected, and supportive during your\nchild's educational journey at Vyasa.")); ?>
                </p>
            </div>
        </div>
    </section>

    <!-- Quick Access Directory Section -->
    <section class="quick-access-section section">
        <div class="container">
            <span class="section-subtitle"><?php echo e($quick_access['badge'] ?? 'RESOURCES & PORTALS'); ?></span>
            <h2 class="section-title"><?php echo e($quick_access['title'] ?? 'Quick Access Directory'); ?></h2>
            
            <div class="quick-access-grid">
                <?php 
                $cards = $quick_access['cards'] ?? [];
                foreach ($cards as $card): 
                    $rawUrl = $card['link_url'] ?? '#';
                    $cardUrl = (!empty($rawUrl) && $rawUrl !== '#') 
                        ? (str_starts_with($rawUrl, 'http://') || str_starts_with($rawUrl, 'https://') || str_starts_with($rawUrl, '#') ? $rawUrl : BASE_URL . '/' . ltrim($rawUrl, '/'))
                        : '#';
                    $iconSvg = $getQuickCardSvg($card['icon'] ?? 'circulars');
                ?>
                <a href="<?php echo e($cardUrl); ?>" class="quick-card">
                    <div class="quick-card-header">
                        <div class="quick-icon">
                            <?php echo $iconSvg; ?>
                        </div>
                        <div class="quick-arrow">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </div>
                    </div>
                    <div class="quick-card-body">
                        <h3><?php echo e($card['title'] ?? ''); ?></h3>
                        <p><?php echo e($card['desc'] ?? ''); ?></p>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Parent Portal Section -->
    <section class="parent-portal-section section">
        <div class="container parent-portal-container">
            <div class="portal-content">
                <span class="section-subtitle"><?php echo e($parent_portal['badge'] ?? 'PARENT PORTAL'); ?></span>
                <h2 class="section-title"><?php echo e($parent_portal['title'] ?? 'Stay Synced with the Vyasa Parent Portal'); ?></h2>
                <p class="portal-desc"><?php echo nl2br(e($parent_portal['desc'] ?? "Access our integrated administrative and academic environment designed to keep you directly involved in your child's progress. From tracking micro-attendance to reviewing holistic performance scorecards.")); ?></p>
                
                <div class="portal-features">
                    <?php 
                    $features = $parent_portal['features'] ?? [];
                    foreach ($features as $f): 
                    ?>
                    <div class="portal-feature-item">
                        <div class="portal-feature-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 12l2 2 4-4"></path></svg>
                        </div>
                        <div class="portal-feature-text">
                            <h4><?php echo e($f['title'] ?? ''); ?></h4>
                            <p><?php echo e($f['desc'] ?? ''); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="portal-actions">
                    <?php 
                    $primaryBtn = get_btn($parent_portal['primary_btn'] ?? [], 'Launch Parent Portal', '#');
                    $secondaryBtn = get_btn($parent_portal['secondary_btn'] ?? [], 'Portal User Guide', '#');
                    ?>
                    <a href="<?php echo e($primaryBtn['link'] ?? '#'); ?>" class="portal-btn-primary"><?php echo e($primaryBtn['text']); ?></a>
                    <a href="<?php echo e($secondaryBtn['link'] ?? '#'); ?>" class="portal-btn-outline"><?php echo e($secondaryBtn['text']); ?></a>
                </div>
            </div>
            
            <div class="portal-image">
                <?php $portalImg = get_img($parent_portal['image'] ?? [], 'Images/Hero imge.webp', 'Vyasa Parent Portal Tablet UI'); ?>
                <img src="<?php echo e(asset_url($portalImg['src'])); ?>" alt="<?php echo e($portalImg['alt']); ?>">
            </div>
        </div>
    </section>

    <!-- Important Downloads Section -->
    <section class="important-downloads-section section">
        <div class="container">
            <span class="section-subtitle"><?php echo e($important_downloads['badge'] ?? 'FORMS & RESOURCES'); ?></span>
            <h2 class="section-title"><?php echo e($important_downloads['title'] ?? 'Important Downloads'); ?></h2>
            
            <div class="downloads-table-container">
                <table class="downloads-table">
                    <thead>
                        <tr>
                            <th>Document Title</th>
                            <th>Format</th>
                            <th>Size</th>
                            <th>Uploaded</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $downloads = $important_downloads['downloads'] ?? [];
                        foreach ($downloads as $doc): 
                            $rawDocUrl = $doc['file_url'] ?? '#';
                            $docUrl = (!empty($rawDocUrl) && $rawDocUrl !== '#') 
                                ? (str_starts_with($rawDocUrl, 'http://') || str_starts_with($rawDocUrl, 'https://') || str_starts_with($rawDocUrl, '#') ? $rawDocUrl : BASE_URL . '/' . ltrim($rawDocUrl, '/'))
                                : '#';
                        ?>
                        <tr>
                            <td data-label="Document Title">
                                <div class="doc-title">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#c49955" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                    <span><?php echo e($doc['title'] ?? ''); ?></span>
                                </div>
                            </td>
                            <td data-label="Format"><?php echo e($doc['format'] ?? 'PDF'); ?></td>
                            <td data-label="Size"><?php echo e($doc['size'] ?? ''); ?></td>
                            <td data-label="Uploaded"><?php echo e($doc['uploaded'] ?? ''); ?></td>
                            <td data-label="Action"><a href="<?php echo e($docUrl); ?>" class="download-btn"><?php echo e($doc['btn_text'] ?? 'Download'); ?></a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Support Contact Section -->
    <section class="support-contact-section section">
        <div class="container support-contact-container">
            <?php 
            $desk = $support_contact['desk_info'] ?? [];
            $enquiry = $support_contact['enquiry_card'] ?? [];
            ?>
            <!-- Left Card: Contact Info -->
            <div class="support-card support-card-left">
                <span class="section-subtitle"><?php echo e($desk['badge'] ?? 'PERSONALISED SUPPORT'); ?></span>
                <h2><?php echo e($desk['title'] ?? 'Admissions & Admin Desk'); ?></h2>
                <p class="desc"><?php echo nl2br(e($desk['desc'] ?? 'Our concierge desk acts as your personal guide. We are committed to making your onboarding journey smooth, private, and reassuring.')); ?></p>
                
                <div class="contact-info-list">
                    <?php 
                    $infoItems = $desk['info_items'] ?? [];
                    foreach ($infoItems as $item): 
                    ?>
                    <div class="contact-info-item">
                        <span class="contact-label"><?php echo e($item['label'] ?? ''); ?></span>
                        <span class="contact-value"><?php echo e($item['value'] ?? ''); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right Card: Enquiry Form -->
            <div class="support-card support-card-right">
                <h2><?php echo e($enquiry['title'] ?? 'Submit an Enquiry'); ?></h2>
                <p class="desc"><?php echo nl2br(e($enquiry['desc'] ?? 'Have a question about admissions, transportation, or portal access? Send us a quick note.')); ?></p>
                
                <form class="enquiry-form" method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                    <input type="hidden" name="source_page" value="parent_enquiry">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" name="FullName" class="form-control" placeholder="John Doe" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Contact Number</label>
                            <input type="tel" id="phone" name="PhoneNumber" class="form-control" placeholder="+91 98765 43210" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="EmailAddress" class="form-control" placeholder="parent@example.com" required>
                    </div>
                    <div class="form-group">
                        <label for="child">Child's Name &amp; Grade</label>
                        <input type="text" id="child" name="Subject" class="form-control" placeholder="Ananya Doe - Grade 5" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="Message" class="form-control" placeholder="Enter your message here..." required></textarea>
                    </div>
                    <button type="submit" class="submit-btn"><?php echo e($enquiry['btn_text'] ?? 'Submit Message'); ?></button>
                </form>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
