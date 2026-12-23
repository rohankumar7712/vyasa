<?php
// ========================================================
// VYASA - DYNAMIC CONTACT US PAGE
// Powered by config/page_schemas.json & MySQL page_sections
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_title = "Contact Us - Admissions & Support";
$page_desc = "Get in touch with Vyasa International School. Call, email, visit our campus, or book an appointment.";
$active_nav = "contact";
$extra_css = ['css/pages/home.css', 'css/pages/contact-us.css'];

$contactSections = get_page_sections('contact-us');

// 01. Hero Section
$hero = $contactSections['hero_section'] ?? ($contactSections['hero'] ?? []);
$heroBadge = $hero['badge_text'] ?? 'ALWAYS CONNECTED';
$heroTitle = $hero['title'] ?? 'Contact Us';
$heroDesc = $hero['description'] ?? "We're here to help you every step of the way. Get in touch with our administrative, admissions, or support teams.";
$heroBg = get_img($hero['bg_image'] ?? null, 'Images/Campus.webp', 'Vyasa Campus Grounds');

// 02. Direct Lines Section
$direct = $contactSections['direct_lines_section'] ?? ($contactSections['direct_lines'] ?? []);
$dirSub = $direct['subtitle'] ?? 'DIRECT LINES';
$dirTitle = $direct['title'] ?? 'Get In Touch With Us';
$dirDesc = $direct['description'] ?? 'Reach out directly through our core contact channels. Our administrative desk is available to guide you to the right department.';
$channels = !empty($direct['channels']) && is_array($direct['channels']) ? $direct['channels'] : [];

$getChannelSvg = function(string $icon): string {
    return match (strtolower(trim($icon))) {
        'email', 'mail' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>',
        'clock', 'time', 'hours' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>',
        'whatsapp', 'chat' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>',
        default => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>'
    };
};

// 03. Locate Us Section
$locate = $contactSections['locate_us_section'] ?? ($contactSections['locate_us'] ?? []);
$locSub = $locate['subtitle'] ?? 'OUR CAMPUS';
$locTitle = $locate['title'] ?? 'Locate Vyasa International';
$locDesc = $locate['description'] ?? 'Nestled in a serene and secure neighborhood, our state-of-the-art campus is designed to foster focus and growth. Plan your visit today.';
$locMapImg = get_img($locate['map_image'] ?? null, 'Images/Map Graphic.webp', 'Map Location');
$locCardSub = $locate['card_subtitle'] ?? 'CAMPUS LOCATION';
$locCardTitle = $locate['card_title'] ?? 'Vyasa International School';
$locCardAddr = $locate['card_address'] ?? 'Sy.101/2, BEL North Gate, Vidyaranyapura, Bangalore - 560097';
$locBtn = get_btn($locate['directions_button'] ?? null, 'Get Directions', 'https://maps.google.com/?q=Vyasa+International+School+Bangalore');

// 04. Enquiry Section
$enq = $contactSections['enquiry_section'] ?? ($contactSections['enquiry'] ?? []);
$enqImg = get_img($enq['image'] ?? null, 'Images/Happy Students Image.webp', 'Students walking on campus');
$admSub = $enq['admissions_subtitle'] ?? 'ONBOARDING';
$admTitle = $enq['admissions_title'] ?? 'Admissions Enquiry';
$admDesc = $enq['admissions_description'] ?? "Nurture your child's future. Fill out the form below to receive detailed admissions prospectuses and schedule academic counseling.";
$admBtnText = $enq['admissions_button_text'] ?? 'Submit Admissions Enquiry';

$quickSub = $enq['quick_subtitle'] ?? 'QUICK ASSISTANCE';
$quickTitle = $enq['quick_title'] ?? 'General Enquiry';
$quickDesc = $enq['quick_description'] ?? 'Have general questions about our curriculum, events, or school schedules? Send us a quick note and our admin desk will respond within 24 hours.';
$quickBtnText = $enq['quick_button_text'] ?? 'Send General Message';

// 05. Departmental Directory Section
$deptSec = $contactSections['department_directory_section'] ?? ($contactSections['department_directory'] ?? []);
$deptSub = $deptSec['subtitle'] ?? 'SPECIALIZED DESKS';
$deptTitle = $deptSec['title'] ?? 'Departmental Directory';
$deptDesc = $deptSec['description'] ?? 'Contact specific administrative blocks directly. We ensure clear communication to resolve transport, accounts, or executive matters.';
$departments = !empty($deptSec['departments']) && is_array($deptSec['departments']) ? $deptSec['departments'] : [];

$getDeptSvg = function(string $icon): string {
    return match (strtolower(trim($icon))) {
        'accounts', 'card', 'finance' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2" ry="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>',
        'principal', 'building', 'office' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>',
        default => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>'
    };
};

// 06. Campus Visit Booking Section
$visitSec = $contactSections['campus_visit_section'] ?? ($contactSections['campus_visit'] ?? []);
$visSub = $visitSec['subtitle'] ?? 'BOOK TOUR';
$visTitle = $visitSec['title'] ?? 'Campus Visit Booking';
$visDesc = $visitSec['description'] ?? 'Explore our grand facilities firsthand. Book a guided walkthrough of our modern science laboratories, sports fields, and classes.';
$visitSteps = !empty($visitSec['steps']) && is_array($visitSec['steps']) ? $visitSec['steps'] : [];
$visCtaTitle = $visitSec['cta_title'] ?? 'Ready to Experience Vyasa?';
$visCtaDesc = $visitSec['cta_desc'] ?? 'Schedule a custom guided tour with our academic coordinators.';
$visCtaBtn = get_btn($visitSec['cta_button'] ?? null, 'Book a Campus Tour', '#tour');

// 07. Emergency Contacts Section
$emSec = $contactSections['emergency_contacts_section'] ?? ($contactSections['emergency_contacts'] ?? []);
$emSub = $emSec['subtitle'] ?? 'URGENT SUPPORT';
$emTitle = $emSec['title'] ?? 'Emergency Contacts';
$emDesc = $emSec['description'] ?? 'For immediate assistance regarding security, urgent medical events, or safety hazards on-campus, contact our specialized hotlines directly.';
$emList = !empty($emSec['emergency_contacts']) && is_array($emSec['emergency_contacts']) ? $emSec['emergency_contacts'] : [];

$getEmergencySvg = function(string $icon): string {
    return match (strtolower(trim($icon))) {
        'medical', 'doctor', 'health' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path><polyline points="9 12 11 14 15 10"></polyline></svg>',
        'safety', 'disaster', 'fire' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"></path></svg>',
        default => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>'
    };
};

// 08. Floating WhatsApp
$wa = $contactSections['whatsapp_floating'] ?? [];
$waPhone = $wa['phone_number'] ?? '+919876543210';
$waMsg = $wa['message'] ?? 'Hello Vyasa International School, I am interested in admissions...';
$waClean = preg_replace('/[^\d]/', '', $waPhone);

require_once __DIR__ . '/includes/header.php';
?>

    <!-- 01. Hero Section -->
    <section class="contact-hero-section section" style="background: url('<?php echo asset_url($heroBg['src']); ?>') no-repeat center center/cover;">
        <div class="hero-overlay"></div>
        <div class="container hero-container">
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <div class="contact-hero-content">
                <div class="contact-badge">
                    <span class="badge-icon"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg></span> <?php echo e($heroBadge); ?>
                </div>
                <h1 class="contact-main-heading"><?php echo e($heroTitle); ?></h1>
                <p class="contact-description">
                    <?php echo e($heroDesc); ?>
                </p>
            </div>
        </div>
    </section>
    
    <!-- 02. Direct Lines Section -->
    <section class="direct-lines-section section">
        <div class="container">
            <div class="contact-section-header">
                <span class="contact-subtitle"><?php echo e($dirSub); ?></span>
                <h2 class="contact-heading"><?php echo render_heading_with_breaks($dirTitle); ?></h2>
                <p class="contact-desc">
                    <?php echo e($dirDesc); ?>
                </p>
            </div>

            <div class="contact-cards-grid">
                <?php foreach ($channels as $c): 
                    $cardClass = !empty($c['card_style']) ? $c['card_style'] : 'white-card';
                    $btnClass = 'btn btn-dark-blue';
                    if ($cardClass === 'dark-blue-card') {
                        $btnClass = 'btn btn-white';
                    } elseif ($cardClass === 'green-card') {
                        $btnClass = 'btn btn-green';
                    }
                    $cBtn = get_btn($c['button'] ?? null, 'Contact', '#');
                    $cBtnLink = $cBtn['link'];
                    if (($c['icon'] ?? '') === 'whatsapp' && (empty($cBtnLink) || $cBtnLink === '#' || str_contains($cBtnLink, 'wa.me'))) {
                        $cBtnLink = get_whatsapp_url();
                    }
                    $cIconSvg = $getChannelSvg($c['icon'] ?? 'phone');
                ?>
                <div class="contact-card <?php echo e($cardClass); ?>">
                    <?php if (!empty($c['badge_text'])): ?>
                        <span class="online-badge"><?php echo e($c['badge_text']); ?></span>
                    <?php endif; ?>
                    <div class="card-icon-wrapper">
                        <?php echo $cIconSvg; ?>
                    </div>
                    <h3><?php echo e($c['title'] ?? ''); ?></h3>
                    <p><?php echo nl2br(e($c['info_text'] ?? '')); ?></p>
                    <a href="<?php echo e($cBtnLink); ?>" <?php echo str_contains($cBtnLink, 'wa.me') ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> class="<?php echo e($btnClass); ?>"><?php echo e($cBtn['text']); ?></a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 03. Locate Us Section -->
    <section class="locate-us-section section">
        <div class="container">
            <div class="contact-section-header">
                <span class="contact-subtitle"><?php echo e($locSub); ?></span>
                <h2 class="contact-heading"><?php echo render_heading_with_breaks($locTitle); ?></h2>
                <p class="contact-desc">
                    <?php echo e($locDesc); ?>
                </p>
            </div>

            <div class="map-container-wrapper">
                <div class="map-embed">
                    <img src="<?php echo asset_url($locMapImg['src']); ?>" alt="<?php echo e($locMapImg['alt']); ?>" class="map-image-placeholder" style="width: 100%; height: 100%; object-fit: cover;">
                    
                    <div class="map-info-card">
                        <span class="info-card-subtitle"><?php echo e($locCardSub); ?></span>
                        <h3><?php echo e($locCardTitle); ?></h3>
                        <p><?php echo e($locCardAddr); ?></p>
                        <a href="<?php echo e($locBtn['link']); ?>" target="_blank" class="btn btn-red">
                            <?php echo e($locBtn['text']); ?> 
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 04. Admissions & General Enquiry Section -->
    <section class="admissions-enquiry-section section">
        <div class="container">
            <div class="enquiry-grid">
                
                <!-- Left Column (Admissions Form) -->
                <div class="enquiry-left">
                    <div class="enquiry-image">
                        <img src="<?php echo asset_url($enqImg['src']); ?>" alt="<?php echo e($enqImg['alt']); ?>">
                    </div>

                    <span class="contact-subtitle"><?php echo e($admSub); ?></span>
                    <h2 class="contact-heading"><?php echo render_heading_with_breaks($admTitle); ?></h2>
                    <p class="enquiry-desc">
                        <?php echo e($admDesc); ?>
                    </p>
                    
                    <form id="admissionsEnquiryForm" class="admissions-form">
                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                        <input type="hidden" name="source_page" value="contact_us_admissions">
                        <div style="display:none !important; opacity:0; position:absolute; left:-9999px;"><input type="text" name="website_url" tabindex="-1" autocomplete="off"></div>

                        <div class="form-group full-width">
                            <label>Student Name</label>
                            <input type="text" name="FullName" placeholder="Enter student's full name" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Parent Name</label>
                                <input type="text" name="ParentName" placeholder="Enter parent/guardian name">
                            </div>
                            <div class="form-group">
                                <label>Parent Contact Number</label>
                                <input type="tel" name="PhoneNumber" placeholder="+91 - 99999 99999" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" name="EmailAddress" placeholder="parent@example.com" required>
                            </div>
                            <div class="form-group">
                                <label>Program Interested In</label>
                                <select name="Subject" required>
                                    <option value="" disabled selected>Select Curriculum</option>
                                    <option value="Pre-Primary">Pre-Primary</option>
                                    <option value="Primary">Primary</option>
                                    <option value="Middle School">Middle School</option>
                                    <option value="High School">High School</option>
                                    <option value="PU College">PU College</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <label>Message or Query</label>
                            <textarea name="Message" placeholder="Tell us about your child's academic background..." rows="4"></textarea>
                        </div>
                        <button type="submit" id="admSubmitBtn" class="btn btn-red btn-full"><?php echo e($admBtnText); ?></button>
                    </form>
                </div>

                <!-- Right Column (Quick Assistance / General Form) -->
                <div class="enquiry-right">
                    <div class="quick-assistance-card">
                        <span class="contact-subtitle" style="color: #d4a373;"><?php echo e($quickSub); ?></span>
                        <h3 class="quick-heading"><?php echo e($quickTitle); ?></h3>
                        <p class="quick-desc">
                            <?php echo e($quickDesc); ?>
                        </p>
                        
                        <form id="generalEnquiryForm" class="general-form">
                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                            <input type="hidden" name="source_page" value="contact_us_general">
                            <div style="display:none !important; opacity:0; position:absolute; left:-9999px;"><input type="text" name="website_url" tabindex="-1" autocomplete="off"></div>

                            <div class="form-group">
                                <label>Your Name</label>
                                <input type="text" name="FullName" placeholder="Enter your full name" required>
                            </div>
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" name="EmailAddress" placeholder="yourname@example.com" required>
                            </div>
                            <div class="form-group">
                                <label>Contact Number (Optional)</label>
                                <input type="tel" name="PhoneNumber" placeholder="+91 - 99999 99999">
                            </div>
                            <div class="form-group">
                                <label>Your Question</label>
                                <textarea name="Message" placeholder="What would you like to know?" rows="4" required></textarea>
                            </div>
                            <button type="submit" id="genSubmitBtn" class="btn btn-dark-blue btn-full"><?php echo e($quickBtnText); ?></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 05. Departmental Directory Section -->
    <section class="department-directory-section section">
        <div class="container">
            <div class="contact-section-header">
                <span class="contact-subtitle"><?php echo e($deptSub); ?></span>
                <h2 class="contact-heading"><?php echo render_heading_with_breaks($deptTitle); ?></h2>
                <p class="contact-desc">
                    <?php echo e($deptDesc); ?>
                </p>
            </div>

            <div class="dept-cards-grid">
                <?php foreach ($departments as $dept): 
                    $deptSvg = $getDeptSvg($dept['icon'] ?? 'bus');
                ?>
                <div class="dept-card">
                    <div class="dept-card-header">
                        <div class="dept-icon">
                            <?php echo $deptSvg; ?>
                        </div>
                        <?php if (!empty($dept['badge'])): ?>
                            <span class="dept-badge"><?php echo e($dept['badge']); ?></span>
                        <?php endif; ?>
                    </div>
                    <h3><?php echo e($dept['title'] ?? ''); ?></h3>
                    <ul class="dept-info-list">
                        <?php if (!empty($dept['phone'])): ?>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            <a href="tel:<?php echo preg_replace('/[^\d\+]/', '', $dept['phone']); ?>" style="color: inherit; text-decoration: none;"><?php echo e($dept['phone']); ?></a>
                        </li>
                        <?php endif; ?>
                        <?php if (!empty($dept['email'])): ?>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            <a href="mailto:<?php echo e($dept['email']); ?>" style="color: inherit; text-decoration: none;"><?php echo e($dept['email']); ?></a>
                        </li>
                        <?php endif; ?>
                        <?php if (!empty($dept['hours'])): ?>
                        <li>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            <?php echo e($dept['hours']); ?>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 06. Campus Visit Booking Section -->
    <section class="campus-visit-section section">
        <div class="container">
            <div class="contact-section-header">
                <span class="contact-subtitle"><?php echo e($visSub); ?></span>
                <h2 class="contact-heading"><?php echo render_heading_with_breaks($visTitle); ?></h2>
                <p class="contact-desc">
                    <?php echo e($visDesc); ?>
                </p>
            </div>

            <div class="visit-steps-grid">
                <?php foreach ($visitSteps as $idx => $step): ?>
                <div class="visit-step-card">
                    <div class="step-card-header">
                        <div class="step-number"><?php echo e($step['step_number'] ?? ($idx + 1)); ?></div>
                        <?php if (!empty($step['badge'])): ?>
                            <span class="step-badge"><?php echo e($step['badge']); ?></span>
                        <?php endif; ?>
                    </div>
                    <h3><?php echo e($step['title'] ?? ''); ?></h3>
                    <p><?php echo e($step['desc'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- CTA Banner -->
            <div class="visit-cta-banner">
                <div class="visit-cta-content">
                    <h3><?php echo e($visCtaTitle); ?></h3>
                    <p><?php echo e($visCtaDesc); ?></p>
                </div>
                <a href="<?php echo e($visCtaBtn['link']); ?>" class="btn btn-red"><?php echo e($visCtaBtn['text']); ?></a>
            </div>
        </div>
    </section>

    <!-- 07. Emergency Contacts Section -->
    <section class="emergency-contacts-section section">
        <div class="container">
            <div class="contact-section-header">
                <span class="contact-subtitle"><?php echo e($emSub); ?></span>
                <h2 class="contact-heading"><?php echo render_heading_with_breaks($emTitle); ?></h2>
                <p class="contact-desc">
                    <?php echo e($emDesc); ?>
                </p>
            </div>

            <div class="emergency-cards-grid">
                <?php foreach ($emList as $em): 
                    $emSvg = $getEmergencySvg($em['icon'] ?? 'security');
                ?>
                <div class="emergency-card">
                    <div class="emergency-card-header">
                        <div class="emergency-icon">
                            <?php echo $emSvg; ?>
                        </div>
                        <h3><?php echo e($em['title'] ?? ''); ?></h3>
                    </div>
                    <div class="emergency-number"><?php echo e($em['number'] ?? ''); ?></div>
                    <p class="emergency-desc"><?php echo e($em['desc'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>



    <script>
    function handleAjaxSubmit(formId, btnId, successMsg) {
        const form = document.getElementById(formId);
        if (!form) return;
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById(btnId);
            const origText = btn ? btn.innerHTML : '';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = 'Submitting... <i class="fa-solid fa-spinner fa-spin"></i>';
            }

            const formData = new FormData(this);
            fetch('<?php echo BASE_URL; ?>/api/submit-enquiry.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = origText;
                }
                if (data.success) {
                    alert(data.message || successMsg);
                    form.reset();
                } else {
                    alert(data.message || 'Error submitting form. Please try again.');
                }
            })
            .catch(err => {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = origText;
                }
                alert('An error occurred. Please try again.');
            });
        });
    }

    handleAjaxSubmit('admissionsEnquiryForm', 'admSubmitBtn', 'Thank you! Your admissions enquiry has been received.');
    handleAjaxSubmit('generalEnquiryForm', 'genSubmitBtn', 'Thank you! Your general message has been received.');
    </script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
