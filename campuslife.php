<?php
// ========================================================
// VYASA - DYNAMIC CAMPUS LIFE & ACTIVITIES
// Powered by config/page_schemas.json & MySQL page_sections
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_title = "Campus Life & Activities - Vyasa";
$page_desc  = "Nurturing curious minds, building resilient character, and inspiring lifelong creative learning outside the classroom at Vyasa.";
$active_nav = "campuslife";
$extra_css  = ['css/pages/home.css', 'css/pages/campuslife.css'];

$campusSections = get_page_sections('campuslife');

// 01. Hero Section
$hero = $campusSections['hero_section'] ?? ($campusSections['hero'] ?? []);
$heroBadge = $hero['badge'] ?? 'VIBRANT CAMPUS LIFE';
$heroTitle = $hero['title'] ?? 'Life at Vyasa';
$heroSub   = $hero['subtitle'] ?? 'Nurturing curious minds, building resilient character, and inspiring lifelong creative learning outside the classroom.';

// 02. Campus Environment Section
$env_sec = $campusSections['environment_section'] ?? ($campusSections['environment'] ?? []);
$envSub   = $env_sec['subtitle'] ?? 'CAMPUS ENVIRONMENT';
$envTitle = $env_sec['title'] ?? 'Nurturing Space for Holistic Growth';
$envDesc  = $env_sec['description'] ?? 'VYASA offers premium facilities designed to transition seamlessly from academic rigor to collaborative project-based development and personal creative time.';
$envCards = !empty($env_sec['cards']) && is_array($env_sec['cards']) ? $env_sec['cards'] : [];

// 03. Co-Curricular Brilliance Section
$cc_sec = $campusSections['co_curricular_section'] ?? ($campusSections['co_curricular'] ?? []);
$ccSub   = $cc_sec['subtitle'] ?? 'CO-CURRICULAR BRILLIANCE';
$ccTitle = $cc_sec['title'] ?? 'Discovering Talents Beyond Academics';
$ccDesc  = $cc_sec['description'] ?? 'From stadium floodlights to acoustical concert halls, we empower students to discover their voice, physical endurance, and creative perspective.';
$ccCards = !empty($cc_sec['activities']) && is_array($cc_sec['activities']) ? $cc_sec['activities'] : [];

// 04. Leadership & Clubs Section
$lead_sec = $campusSections['leadership_section'] ?? ($campusSections['leadership'] ?? []);
$leadSub   = $lead_sec['subtitle'] ?? 'LEADERSHIP & CLUBS';
$leadTitle = $lead_sec['title'] ?? 'Fostering Ownership & Active Voices';
$leadDesc  = $lead_sec['description'] ?? 'Students drive our vibrant community. Under faculty mentorship, they coordinate fundraisers, program automated robots, and debate geopolitics.';
$clubsTitle = $lead_sec['clubs_title'] ?? 'Student-Led Clubs';
$clubsList = !empty($lead_sec['clubs']) && is_array($lead_sec['clubs']) ? $lead_sec['clubs'] : [];
$programsList = !empty($lead_sec['programs']) && is_array($lead_sec['programs']) ? $lead_sec['programs'] : [];
$defaultProgramIcons = [
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>',
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 12l2 2 4-4"></path></svg>'
];

// 05. Events Timeline Section
$event_sec = $campusSections['events_section'] ?? ($campusSections['events'] ?? []);
$evSub   = $event_sec['subtitle'] ?? 'EVENTS TIMELINE';
$evTitle = $event_sec['title'] ?? 'High Points of the Academic Calendar';
$evDesc  = $event_sec['description'] ?? 'Our landmark annual gatherings provide students the space to project their talents, develop organizational mastery, and represent VYASA at elite competitive levels.';
$eventsList = !empty($event_sec['events']) && is_array($event_sec['events']) ? $event_sec['events'] : [];

// 06. Global Exposures Section
$exp_sec = $campusSections['global_exposure_section'] ?? ($campusSections['global_exposure'] ?? []);
$expSub   = $exp_sec['subtitle'] ?? 'GLOBAL EXPOSURES';
$expTitle = $exp_sec['title'] ?? 'Educational Tours & Exchange Programs';
$expDesc  = $exp_sec['description'] ?? 'Learning goes far beyond school walls. VYASA conducts curated national field trips, environmental research camps, and international exchange programs that immerse students in diverse cultures and global systems.';
$expHighlights = !empty($exp_sec['highlights']) && is_array($exp_sec['highlights']) ? $exp_sec['highlights'] : [];
$expImg   = get_img($exp_sec['image'] ?? null, 'Images/Student Wellbeing.webp', 'Students on an educational tour');

// 07. Student Wellbeing Section
$wb_sec = $campusSections['wellbeing_section'] ?? ($campusSections['wellbeing'] ?? []);
$wbSub   = $wb_sec['subtitle'] ?? 'STUDENT WELLBEING';
$wbTitle = $wb_sec['title'] ?? 'Mindful Hearts. Resilient Spirits.';
$wbDesc  = $wb_sec['description'] ?? 'At VYASA, we believe a healthy mind is the canvas of true learning. We integrate active wellness classes, counselling support, and peer spaces directly into daily routines.';
$wbCards = !empty($wb_sec['cards']) && is_array($wb_sec['cards']) ? $wb_sec['cards'] : [];
$defaultWellbeingIcons = [
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>',
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>',
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>'
];

// 08. Vyasa Pride Section
$pride_sec = $campusSections['pride_section'] ?? ($campusSections['pride'] ?? []);
$prideSub   = $pride_sec['subtitle'] ?? 'VYASA PRIDE';
$prideTitle = $pride_sec['title'] ?? 'Pillars of Exceptional Achievement';
$prideDesc  = $pride_sec['description'] ?? 'Celebrating our students who set higher baselines of excellence in boards, national sports competitions, and artistic showcase arenas.';
$prideCards = !empty($pride_sec['cards']) && is_array($pride_sec['cards']) ? $pride_sec['cards'] : [];

// 09. Alumni Community Section
$alumni_sec = $campusSections['alumni_section'] ?? ($campusSections['alumni'] ?? []);
$alSub   = $alumni_sec['subtitle'] ?? 'PROUD LEGACY';
$alTitle = $alumni_sec['title'] ?? 'Our Global Alumni Community';
$alDesc  = $alumni_sec['description'] ?? 'VYASA graduates carry our values of leadership and empathy into elite universities, scientific labs, and creative fields worldwide.';
$alumniList = !empty($alumni_sec['alumni']) && is_array($alumni_sec['alumni']) ? $alumni_sec['alumni'] : [];

// 10. Chronicle Gallery Section
$gal_sec = $campusSections['gallery_section'] ?? ($campusSections['gallery'] ?? []);
$galSub   = $gal_sec['subtitle'] ?? 'CAPTURED MOMENTS';
$galTitle = $gal_sec['title'] ?? 'The Vyasa Chronicle Gallery';
$galDesc  = $gal_sec['description'] ?? 'A vibrant mosaic of daily moments &mdash; creative exploration, intense sports training, and joyful collaboration in and out of classrooms.';
$galImages = !empty($gal_sec['images']) && is_array($gal_sec['images']) ? $gal_sec['images'] : [];

require_once __DIR__ . '/includes/header.php';
?>

    <!-- 01. Campus Hero Section -->
    <section class="campus-hero-section">
        <div class="campus-hero-overlay"></div>

        <div class="container hero-container">
            <!-- Navigation Bar -->
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <!-- Main Content -->
            <div class="hero-content campus-hero-content">
                <span class="campus-badge"><?php echo e($heroBadge); ?></span>
                <h1 class="campus-title"><?php echo e($heroTitle); ?></h1>
                <p class="campus-subtitle">
                    <?php echo e($heroSub); ?>
                </p>
            </div>
        </div>
    </section>

    <!-- 02. Campus Environment Section -->
    <section class="section" style="background-color: #f7f5f0;">
        <div class="container">
            <div class="campus-env-header">
                <div class="campus-env-title-wrap">
                    <span class="campus-env-label"><?php echo e($envSub); ?></span>
                    <h2 class="campus-env-title"><?php echo render_heading_with_breaks($envTitle); ?></h2>
                </div>
                <div class="campus-env-desc-wrap">
                    <p class="campus-env-desc"><?php echo e($envDesc); ?></p>
                </div>
            </div>
            
            <div class="campus-env-grid">
                <?php foreach ($envCards as $card): 
                    $cardImg = get_img($card['image'] ?? null, 'https://images.unsplash.com/photo-1568667256549-094345857637?auto=format&fit=crop&w=800&q=80', $card['alt'] ?? ($card['title'] ?? ''));
                ?>
                <div class="env-card">
                    <img src="<?php echo asset_url($cardImg['src']); ?>" alt="<?php echo e($cardImg['alt']); ?>" class="env-card-img">
                    <div class="env-card-content">
                        <h3 class="env-card-title"><?php echo e($card['title'] ?? ''); ?></h3>
                        <p class="env-card-desc"><?php echo e($card['description'] ?? ''); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 03. Co-Curricular Section -->
    <section id="co-curricular" class="section" style="background-color: #ffffff;">
        <div class="container">
            <div class="campus-env-header">
                <div class="campus-env-title-wrap">
                    <span class="campus-env-label"><?php echo e($ccSub); ?></span>
                    <h2 class="campus-env-title"><?php echo render_heading_with_breaks($ccTitle); ?></h2>
                </div>
                <div class="campus-env-desc-wrap">
                    <p class="campus-env-desc"><?php echo e($ccDesc); ?></p>
                </div>
            </div>
            
            <div class="co-curricular-list">
                <?php foreach ($ccCards as $act): 
                    $actImg = get_img($act['image'] ?? null, 'Images/Sports & Athletics.webp', $act['alt'] ?? ($act['title'] ?? ''));
                ?>
                <div class="co-curricular-card">
                    <img src="<?php echo asset_url($actImg['src']); ?>" alt="<?php echo e($actImg['alt']); ?>" class="cc-card-img">
                    <div class="cc-card-content">
                        <?php if (!empty($act['badge'])): ?>
                            <span class="cc-badge"><?php echo e($act['badge']); ?></span>
                        <?php endif; ?>
                        <h3 class="cc-card-title"><?php echo e($act['title'] ?? ''); ?></h3>
                        <p class="cc-card-desc"><?php echo e($act['description'] ?? ''); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 04. Leadership Section -->
    <section class="section bg-dark-blue">
        <div class="container">
            <div class="campus-env-header" style="border-bottom-color: rgba(255,255,255,0.1);">
                <div class="campus-env-title-wrap">
                    <span class="campus-env-label"><?php echo e($leadSub); ?></span>
                    <h2 class="campus-env-title" style="color: #fff;"><?php echo render_heading_with_breaks($leadTitle); ?></h2>
                </div>
                <div class="campus-env-desc-wrap">
                    <p class="campus-env-desc" style="color: #e0e0e0;"><?php echo e($leadDesc); ?></p>
                </div>
            </div>
            
            <div class="leadership-grid">
                <!-- Left Column: Student-Led Clubs -->
                <div class="leadership-left-card">
                    <h3 class="leadership-card-title"><?php echo e($clubsTitle); ?></h3>
                    
                    <div class="club-list">
                        <?php foreach ($clubsList as $club): ?>
                        <div class="club-item">
                            <h4 class="club-title"><?php echo e($club['title'] ?? ''); ?></h4>
                            <p class="club-desc"><?php echo e($club['description'] ?? ''); ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Right Column: Programs Stack -->
                <div class="leadership-right-stack">
                    <?php foreach ($programsList as $pIdx => $prog): 
                        $progIcon = $defaultProgramIcons[$pIdx % count($defaultProgramIcons)];
                    ?>
                    <div class="leadership-program-card">
                        <div class="program-icon">
                            <?php echo $progIcon; ?>
                        </div>
                        <div class="program-content">
                            <h4 class="program-title"><?php echo e($prog['title'] ?? ''); ?></h4>
                            <p class="program-desc"><?php echo e($prog['description'] ?? ''); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 05. Events Timeline Section -->
    <section class="section" style="background-color: #f7f5f0;">
        <div class="container">
            <div class="campus-env-header">
                <div class="campus-env-title-wrap">
                    <span class="campus-env-label"><?php echo e($evSub); ?></span>
                    <h2 class="campus-env-title"><?php echo render_heading_with_breaks($evTitle); ?></h2>
                </div>
                <div class="campus-env-desc-wrap">
                    <p class="campus-env-desc"><?php echo e($evDesc); ?></p>
                </div>
            </div>
            
            <div class="campus-env-grid">
                <?php foreach ($eventsList as $ev): 
                    $evImg = get_img($ev['image'] ?? null, 'Images/Artical 3.webp', $ev['alt'] ?? ($ev['title'] ?? ''));
                ?>
                <div class="event-card">
                    <img src="<?php echo asset_url($evImg['src']); ?>" alt="<?php echo e($evImg['alt']); ?>" class="event-card-img">
                    <div class="event-card-content">
                        <div class="event-meta">
                            <span class="event-badge"><?php echo e($ev['badge'] ?? 'MILESTONE EVENT'); ?></span>
                            <span class="event-date"><?php echo e($ev['date'] ?? ''); ?></span>
                        </div>
                        <h3 class="event-card-title"><?php echo e($ev['title'] ?? ''); ?></h3>
                        <p class="event-card-desc"><?php echo e($ev['description'] ?? ''); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 06. Global Exposures Section -->
    <section class="section" style="background-color: #ffffff;">
        <div class="container">
            <div class="global-exposure-wrapper">
                <div class="global-exposure-image">
                    <img src="<?php echo asset_url($expImg['src']); ?>" alt="<?php echo e($expImg['alt']); ?>" class="exposure-img">
                </div>
                
                <div class="global-exposure-content">
                    <span class="exposure-label"><?php echo e($expSub); ?></span>
                    <h2 class="exposure-title"><?php echo render_heading_with_breaks($expTitle); ?></h2>
                    <p class="exposure-desc"><?php echo e($expDesc); ?></p>
                    
                    <ul class="exposure-list">
                        <?php foreach ($expHighlights as $h): ?>
                        <li><?php echo e(is_array($h) ? ($h['text'] ?? '') : $h); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 07. Student Wellbeing Section -->
    <section class="section" style="background-color: #f7f5f0;">
        <div class="container">
            <div class="campus-env-header" style="margin-bottom: 30px; padding-bottom: 30px;">
                <div class="campus-env-title-wrap">
                    <span class="campus-env-label"><?php echo e($wbSub); ?></span>
                    <h2 class="campus-env-title"><?php echo render_heading_with_breaks($wbTitle); ?></h2>
                </div>
                <div class="campus-env-desc-wrap">
                    <p class="campus-env-desc"><?php echo e($wbDesc); ?></p>
                </div>
            </div>
            
            <div class="wellbeing-grid">
                <?php foreach ($wbCards as $wIdx => $wb): 
                    $wbIcon = $defaultWellbeingIcons[$wIdx % count($defaultWellbeingIcons)];
                ?>
                <div class="wellbeing-card">
                    <div class="wellbeing-icon">
                        <?php echo $wbIcon; ?>
                    </div>
                    <h3 class="wellbeing-card-title"><?php echo e($wb['title'] ?? ''); ?></h3>
                    <p class="wellbeing-card-desc"><?php echo e($wb['description'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 08. Vyasa Pride Section -->
    <section class="section" style="background-color: #ffffff;">
        <div class="container">
            <div class="campus-env-header">
                <div class="campus-env-title-wrap">
                    <span class="campus-env-label"><?php echo e($prideSub); ?></span>
                    <h2 class="campus-env-title"><?php echo render_heading_with_breaks($prideTitle); ?></h2>
                </div>
                <div class="campus-env-desc-wrap">
                    <p class="campus-env-desc"><?php echo e($prideDesc); ?></p>
                </div>
            </div>
            
            <div class="pride-grid">
                <?php foreach ($prideCards as $p): ?>
                <div class="pride-card">
                    <div class="pride-meta">
                        <span class="pride-category"><?php echo e($p['category'] ?? ''); ?></span>
                        <span class="pride-badge"><?php echo e($p['badge'] ?? ''); ?></span>
                    </div>
                    <h3 class="pride-name"><?php echo e($p['name'] ?? ''); ?></h3>
                    <p class="pride-desc"><?php echo e($p['description'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 09. Alumni Section -->
    <section id="alumni" class="section" style="background-color: #0b1120;">
        <div class="container">
            <div class="campus-env-header" style="border-bottom-color: rgba(255,255,255,0.1);">
                <div class="campus-env-title-wrap">
                    <span class="campus-env-label"><?php echo e($alSub); ?></span>
                    <h2 class="campus-env-title" style="color: #ffffff;"><?php echo render_heading_with_breaks($alTitle); ?></h2>
                </div>
                <div class="campus-env-desc-wrap">
                    <p class="campus-env-desc" style="color: #d1d5db;"><?php echo e($alDesc); ?></p>
                </div>
            </div>
            
            <div class="alumni-grid">
                <?php foreach ($alumniList as $al): ?>
                <div class="alumni-card">
                    <h3 class="alumni-name"><?php echo e($al['name'] ?? ''); ?></h3>
                    <span class="alumni-role"><?php echo e($al['role'] ?? ''); ?></span>
                    <p class="alumni-quote"><?php echo e($al['quote'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 10. Gallery Section -->
    <section class="section" style="background-color: #f7f5f0;">
        <div class="container">
            <div class="campus-env-header">
                <div class="campus-env-title-wrap">
                    <span class="campus-env-label"><?php echo e($galSub); ?></span>
                    <h2 class="campus-env-title"><?php echo render_heading_with_breaks($galTitle); ?></h2>
                </div>
                <div class="campus-env-desc-wrap">
                    <p class="campus-env-desc"><?php echo e($galDesc); ?></p>
                </div>
            </div>
            
            <div class="gallery-stack">
                <?php foreach ($galImages as $img): 
                    $src = is_array($img) ? ($img['src'] ?? '') : $img;
                    $alt = is_array($img) ? ($img['alt'] ?? 'Campus Moment') : 'Campus Moment';
                ?>
                <img src="<?php echo asset_url($src); ?>" alt="<?php echo e($alt); ?>" class="gallery-stack-img">
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
