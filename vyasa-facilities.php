<?php
// ========================================================
// VYASA - CAMPUS FACILITIES & INFRASTRUCTURE - VYASA
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_sections = get_page_sections('vyasa-facilities');

$hero = $page_sections['hero_section'] ?? $page_sections['hero'] ?? [];
$academic = $page_sections['academic_foundations_section'] ?? $page_sections['academic_foundations'] ?? [];
$scientific = $page_sections['scientific_innovation_section'] ?? $page_sections['scientific_innovation'] ?? [];
$sports = $page_sections['sports_facilities_section'] ?? $page_sections['sports_facilities'] ?? [];
$community = $page_sections['community_housing_section'] ?? $page_sections['community_housing'] ?? [];
$safety = $page_sections['safety_operations_section'] ?? $page_sections['safety_operations'] ?? [];

// Hero elements
$hero_badge = $hero['badge'] ?? 'INSPIRING SPACES';
$hero_heading = $hero['heading'] ?? 'Our World-Class Facilities';
$hero_description = $hero['description'] ?? "At VYASA, we believe that exceptional architecture and thoughtfully designed environments are critical catalysts for learning. Our campus blends state-of-the-art academic resources, sports arenas, and creative zones to nurture every student's absolute potential.";

// Academic Foundations elements
$acad_tag = $academic['tag'] ?? 'ACADEMIC FOUNDATIONS';
$acad_title = $academic['title'] ?? 'Designed for Deep Focus & Collaboration';
$acad_subtitle = $academic['subtitle'] ?? 'Where progressive pedagogy meets ergonomic, technology-driven physical environments designed to encourage active student participation.';

$smart_classrooms = $academic['smart_classrooms'] ?? [];
$smart_img = get_img($smart_classrooms['image'] ?? null, 'Images/Smart Classrooms.webp', 'Smart Classrooms');
$smart_img_src = !empty($smart_img['src']) ? asset_url($smart_img['src']) : asset_url('Images/Smart Classrooms.webp');
$smart_img_alt = !empty($smart_img['alt']) ? $smart_img['alt'] : 'Smart Classrooms';
$smart_title = $smart_classrooms['title'] ?? 'Smart Classrooms';
$smart_desc = $smart_classrooms['desc'] ?? 'Our classrooms are designed as dynamic learning labs. Equipped with interactive digital smart-boards and high-definition multimedia projection tools, they enable our educators to turn complex theoretical concepts into engaging visual stories.';
$smart_features = $smart_classrooms['features'] ?? [
    ['text' => 'Interactive digital smart-boards in every room'],
    ['text' => 'Climate-controlled, well-ventilated spaces'],
    ['text' => 'Ergonomic seating arrangements facilitating collaborative layouts'],
    ['text' => 'Acoustically optimized design to minimize distraction']
];

$knowledge_oasis = $academic['knowledge_oasis'] ?? [];
$lib_img = get_img($knowledge_oasis['image'] ?? null, 'Images/FEATURED LANDMARK.webp', 'The Knowledge Oasis Library');
$lib_img_src = !empty($lib_img['src']) ? asset_url($lib_img['src']) : asset_url('Images/FEATURED LANDMARK.webp');
$lib_img_alt = !empty($lib_img['alt']) ? $lib_img['alt'] : 'The Knowledge Oasis Library';
$lib_title = $knowledge_oasis['title'] ?? 'The Knowledge Oasis';
$lib_desc = $knowledge_oasis['desc'] ?? 'With a monumental inventory of print resources and robust digital archives, the Vyasa Library is a modern sanctuary for intellectual exploration. Thoughtfully divided into quiet research zones and collaborative group discussion lounges.';
$lib_quote = $knowledge_oasis['quote'] ?? '"The library remains the intellectual heartbeat of our campus, encouraging students to journey from basic literacy to advanced, independent research."';
$lib_quote_author = $knowledge_oasis['quote_author'] ?? 'VYASA CHIEF LIBRARIAN';
$lib_features = $knowledge_oasis['features'] ?? [
    ['text' => 'Over 50,000 reference titles, journals, and fiction works'],
    ['text' => 'High-speed digital library terminals for research and database access'],
    ['text' => 'Curated reading lounges with quiet, high-back ergonomic seating'],
    ['text' => 'Integrated academic counseling and research desk assistance']
];

// Scientific Innovation elements
$sci_tag = $scientific['tag'] ?? 'SCIENTIFIC INNOVATION';
$sci_title = $scientific['title'] ?? 'State-of-the-Art Labs & Maker Spaces';
$sci_subtitle = $scientific['subtitle'] ?? 'Empowering students to shift from theoretical models to hands-on testing, software engineering, and robotic design.';
$sci_labs = $scientific['labs'] ?? [];

// Sports Facilities elements
$sports_tag = $sports['tag'] ?? 'PHYSICAL EDUCATION & HEALTH';
$sports_title = $sports['title'] ?? 'Championship Sports Facilities';
$sports_subtitle = $sports['subtitle'] ?? 'Promoting teamwork, physical resilience, and leadership through top-tier outdoor arenas and professional athletic complexes.';
$featured_arena = $sports['featured_arena'] ?? [];
$sports_cards = $sports['sports_cards'] ?? [];

// Community & Housing elements
$comm_tag = $community['tag'] ?? 'CAMPUS LIFE';
$comm_title = $community['title'] ?? 'Vibrant Community & Student Housing';
$comm_subtitle = $community['subtitle'] ?? 'Creating a warm, supportive, and hygienic space for cultural performances, wholesome dining, and safe residential housing.';
$comm_cards = $community['cards'] ?? [];

// Safety & Operations elements
$safety_tag = $safety['tag'] ?? 'SAFETY & OPERATIONS';
$safety_title = $safety['title'] ?? 'Rigorous Care & Protection Services';
$safety_subtitle = $safety['subtitle'] ?? 'Operating behind the scenes to keep our students safe, healthy, and seamlessly connected across Bengaluru.';
$safety_cards = $safety['cards'] ?? [];
$cta_block = $safety['cta_block'] ?? [];
$cta_primary = get_btn($cta_block['primary_btn'] ?? null, 'Schedule Campus Visit', '#visit');
$secondary_btn = get_btn($cta_block['secondary_btn'] ?? null, '360° Virtual Tour', '#');

$page_title = "Campus Facilities & Infrastructure - Vyasa";
$active_nav = "about";
$extra_css = ['css/pages/home.css', 'css/pages/facilities.css'];

require_once __DIR__ . '/includes/header.php';
?>

    <section class="hero-section facilities-hero">
        <div class="hero-overlay"></div>

        <div class="container hero-container">
            <!-- Navigation Bar -->
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <!-- Main Content -->
            <div class="facilities-hero-content">
                <?php if (!empty($hero_badge)): ?>
                    <span class="facilities-badge"><?php echo e($hero_badge); ?></span>
                <?php endif; ?>
                <?php if (!empty($hero_heading)): ?>
                    <h1 class="facilities-heading"><?php echo e($hero_heading); ?></h1>
                <?php endif; ?>
                <?php if (!empty($hero_description)): ?>
                    <p class="facilities-description">
                        <?php echo nl2br(e($hero_description)); ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Academic Foundations Section -->
    <section class="facilities-section section-white">
        <div class="container">
            <!-- Section Header -->
            <div class="fac-section-header">
                <div class="fac-header-left">
                    <?php if (!empty($acad_tag)): ?>
                        <div class="fac-tag"><?php echo e($acad_tag); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($acad_title)): ?>
                        <h2 class="fac-title"><?php echo e($acad_title); ?></h2>
                    <?php endif; ?>
                </div>
                <?php if (!empty($acad_subtitle)): ?>
                    <div class="fac-header-right">
                        <p class="fac-subtitle">
                            <?php echo nl2br(e($acad_subtitle)); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Smart Classrooms Block -->
            <div class="fac-stage-grid">
                <div class="fac-stage-img-wrapper">
                    <img src="<?php echo e($smart_img_src); ?>" alt="<?php echo e($smart_img_alt); ?>" class="fac-stage-img" onerror="this.src='<?php echo asset_url('Images/Campus.webp'); ?>'">
                </div>
                <div class="fac-stage-content">
                    <?php if (!empty($smart_title)): ?>
                        <h3 class="fac-stage-title"><?php echo e($smart_title); ?></h3>
                    <?php endif; ?>
                    <?php if (!empty($smart_desc)): ?>
                        <p class="fac-stage-desc">
                            <?php echo nl2br(e($smart_desc)); ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($smart_features)): ?>
                        <ul class="fac-list">
                            <?php foreach ($smart_features as $f): 
                                $fText = is_array($f) ? ($f['text'] ?? ($f['title'] ?? '')) : (string)$f;
                                if (empty($fText)) continue;
                            ?>
                                <li><?php echo e($fText); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>

            <!-- The Knowledge Oasis Block -->
            <div class="fac-stage-grid fac-stage-reverse mt-100">
                <div class="fac-stage-content">
                    <?php if (!empty($lib_title)): ?>
                        <h3 class="fac-stage-title"><?php echo e($lib_title); ?></h3>
                    <?php endif; ?>
                    <?php if (!empty($lib_desc)): ?>
                        <p class="fac-stage-desc mb-20">
                            <?php echo nl2br(e($lib_desc)); ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($lib_quote)): ?>
                        <div class="fac-quote-box">
                            <p class="fac-quote-text"><?php echo e($lib_quote); ?></p>
                            <?php if (!empty($lib_quote_author)): ?>
                                <span class="fac-quote-author">&mdash; <?php echo e($lib_quote_author); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($lib_features)): ?>
                        <ul class="fac-list">
                            <?php foreach ($lib_features as $f): 
                                $fText = is_array($f) ? ($f['text'] ?? ($f['title'] ?? '')) : (string)$f;
                                if (empty($fText)) continue;
                            ?>
                                <li><?php echo e($fText); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
                <div class="fac-stage-img-wrapper">
                    <img src="<?php echo e($lib_img_src); ?>" alt="<?php echo e($lib_img_alt); ?>" class="fac-stage-img" onerror="this.src='<?php echo asset_url('Images/Campus.webp'); ?>'">
                </div>
            </div>
        </div>
    </section>

    <!-- Scientific Innovation Section -->
    <section class="facilities-section section-beige">
        <div class="container">
            <!-- Section Header -->
            <div class="fac-section-header">
                <div class="fac-header-left">
                    <?php if (!empty($sci_tag)): ?>
                        <div class="fac-tag"><?php echo e($sci_tag); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($sci_title)): ?>
                        <h2 class="fac-title"><?php echo e($sci_title); ?></h2>
                    <?php endif; ?>
                </div>
                <?php if (!empty($sci_subtitle)): ?>
                    <div class="fac-header-right">
                        <p class="fac-subtitle">
                            <?php echo nl2br(e($sci_subtitle)); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Labs Stack -->
            <div class="fac-labs-stack">
                <?php foreach ($sci_labs as $lab): 
                    $lImg = get_img($lab['image'] ?? null, 'Images/Modern Laboratories.webp', $lab['title'] ?? 'Lab');
                    $imgSrc = !empty($lImg['src']) ? asset_url($lImg['src']) : asset_url('Images/Modern Laboratories.webp');
                    $imgAlt = !empty($lImg['alt']) ? $lImg['alt'] : ($lab['title'] ?? 'Lab');
                    $lTitle = $lab['title'] ?? '';
                    $lBadge = $lab['badge'] ?? '';
                    $lDesc = $lab['desc'] ?? '';
                ?>
                    <div class="fac-lab-card">
                        <div class="fac-lab-img">
                            <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($imgAlt); ?>" onerror="this.src='<?php echo asset_url('Images/Campus.webp'); ?>'">
                        </div>
                        <div class="fac-lab-content">
                            <div class="fac-lab-header">
                                <h3 class="fac-lab-title"><?php echo e($lTitle); ?></h3>
                                <?php if (!empty($lBadge)): ?>
                                    <span class="fac-lab-badge"><?php echo e($lBadge); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($lDesc)): ?>
                                <p class="fac-lab-desc"><?php echo nl2br(e($lDesc)); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Sports Facilities Section -->
    <section class="facilities-section section-dark-blue">
        <div class="container">
            <!-- Section Header (Dark) -->
            <div class="fac-section-header fac-header-dark">
                <div class="fac-header-left">
                    <?php if (!empty($sports_tag)): ?>
                        <div class="fac-tag"><?php echo e($sports_tag); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($sports_title)): ?>
                        <h2 class="fac-title"><?php echo e($sports_title); ?></h2>
                    <?php endif; ?>
                </div>
                <?php if (!empty($sports_subtitle)): ?>
                    <div class="fac-header-right">
                        <p class="fac-subtitle">
                            <?php echo nl2br(e($sports_subtitle)); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sports Grid -->
            <div class="fac-sports-grid">
                <!-- Large Top Card -->
                <?php if (!empty($featured_arena)): 
                    $fImg = get_img($featured_arena['image'] ?? null, 'Images/Sports & Athletics.webp', $featured_arena['title'] ?? 'Elite Sports Complex');
                    $fImgSrc = !empty($fImg['src']) ? asset_url($fImg['src']) : asset_url('Images/Sports & Athletics.webp');
                    $fImgAlt = !empty($fImg['alt']) ? $fImg['alt'] : ($featured_arena['title'] ?? 'Elite Sports Complex');
                ?>
                    <div class="fac-sports-card-large">
                        <div class="fac-sports-img-large">
                            <img src="<?php echo e($fImgSrc); ?>" alt="<?php echo e($fImgAlt); ?>" onerror="this.src='<?php echo asset_url('Images/Campus.webp'); ?>'">
                            <div class="fac-sports-overlay">
                                <?php if (!empty($featured_arena['tag'])): ?>
                                    <span class="fac-sports-tag-overlay"><?php echo e($featured_arena['tag']); ?></span>
                                <?php endif; ?>
                                <?php if (!empty($featured_arena['title'])): ?>
                                    <h3 class="fac-sports-title-overlay"><?php echo e($featured_arena['title']); ?></h3>
                                <?php endif; ?>
                                <?php if (!empty($featured_arena['desc'])): ?>
                                    <p class="fac-sports-desc-overlay"><?php echo nl2br(e($featured_arena['desc'])); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Bottom Row: 2 Cards -->
                <div class="fac-sports-row">
                    <?php foreach ($sports_cards as $sc): 
                        $scImg = get_img($sc['image'] ?? null, 'Images/Sports & Athletics.webp', $sc['title'] ?? 'Sports Facility');
                        $scImgSrc = !empty($scImg['src']) ? asset_url($scImg['src']) : asset_url('Images/Sports & Athletics.webp');
                        $scImgAlt = !empty($scImg['alt']) ? $scImg['alt'] : ($sc['title'] ?? 'Sports Facility');
                    ?>
                        <div class="fac-sports-card-small">
                            <div class="fac-sports-img-small">
                                <img src="<?php echo e($scImgSrc); ?>" alt="<?php echo e($scImgAlt); ?>" onerror="this.src='<?php echo asset_url('Images/Campus.webp'); ?>'">
                            </div>
                            <div class="fac-sports-content-small">
                                <?php if (!empty($sc['tag'])): ?>
                                    <span class="fac-sports-tag-red"><?php echo e($sc['tag']); ?></span>
                                <?php endif; ?>
                                <?php if (!empty($sc['title'])): ?>
                                    <h3 class="fac-sports-title-dark"><?php echo e($sc['title']); ?></h3>
                                <?php endif; ?>
                                <?php if (!empty($sc['desc'])): ?>
                                    <p class="fac-sports-desc-dark"><?php echo nl2br(e($sc['desc'])); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Community & Housing Section -->
    <section class="facilities-section section-white">
        <div class="container">
            <!-- Section Header -->
            <div class="fac-section-header">
                <div class="fac-header-left">
                    <?php if (!empty($comm_tag)): ?>
                        <div class="fac-tag"><?php echo e($comm_tag); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($comm_title)): ?>
                        <h2 class="fac-title"><?php echo e($comm_title); ?></h2>
                    <?php endif; ?>
                </div>
                <?php if (!empty($comm_subtitle)): ?>
                    <div class="fac-header-right">
                        <p class="fac-subtitle">
                            <?php echo nl2br(e($comm_subtitle)); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Cards Stack -->
            <div class="fac-labs-stack">
                <?php foreach ($comm_cards as $card): 
                    $cImg = get_img($card['image'] ?? null, 'Images/Performing Arts.webp', $card['title'] ?? 'Community Facility');
                    $imgSrc = !empty($cImg['src']) ? asset_url($cImg['src']) : asset_url('Images/Performing Arts.webp');
                    $imgAlt = !empty($cImg['alt']) ? $cImg['alt'] : ($card['title'] ?? 'Community Facility');
                    $cTitle = $card['title'] ?? '';
                    $cBadge = $card['badge'] ?? '';
                    $cDesc = $card['desc'] ?? '';
                ?>
                    <div class="fac-lab-card">
                        <div class="fac-lab-img">
                            <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($imgAlt); ?>" onerror="this.src='<?php echo asset_url('Images/Campus.webp'); ?>'">
                        </div>
                        <div class="fac-lab-content">
                            <div class="fac-lab-header">
                                <h3 class="fac-lab-title"><?php echo e($cTitle); ?></h3>
                                <?php if (!empty($cBadge)): ?>
                                    <span class="fac-lab-badge"><?php echo e($cBadge); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($cDesc)): ?>
                                <p class="fac-lab-desc"><?php echo nl2br(e($cDesc)); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Safety & Operations Section -->
    <section class="facilities-section section-beige">
        <div class="container">
            <!-- Section Header -->
            <div class="fac-section-header">
                <div class="fac-header-left">
                    <?php if (!empty($safety_tag)): ?>
                        <div class="fac-tag"><?php echo e($safety_tag); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($safety_title)): ?>
                        <h2 class="fac-title"><?php echo e($safety_title); ?></h2>
                    <?php endif; ?>
                </div>
                <?php if (!empty($safety_subtitle)): ?>
                    <div class="fac-header-right">
                        <p class="fac-subtitle">
                            <?php echo nl2br(e($safety_subtitle)); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Cards Stack -->
            <div class="fac-labs-stack">
                <?php foreach ($safety_cards as $card): 
                    $sImg = get_img($card['image'] ?? null, 'Images/Student Wellbeing.webp', $card['title'] ?? 'Safety Service');
                    $imgSrc = !empty($sImg['src']) ? asset_url($sImg['src']) : asset_url('Images/Student Wellbeing.webp');
                    $imgAlt = !empty($sImg['alt']) ? $sImg['alt'] : ($card['title'] ?? 'Safety Service');
                    $sTitle = $card['title'] ?? '';
                    $sBadge = $card['badge'] ?? '';
                    $sDesc = $card['desc'] ?? '';
                ?>
                    <div class="fac-lab-card">
                        <div class="fac-lab-img">
                            <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($imgAlt); ?>" onerror="this.src='<?php echo asset_url('Images/Campus.webp'); ?>'">
                        </div>
                        <div class="fac-lab-content">
                            <div class="fac-lab-header">
                                <h3 class="fac-lab-title"><?php echo e($sTitle); ?></h3>
                                <?php if (!empty($sBadge)): ?>
                                    <span class="fac-lab-badge"><?php echo e($sBadge); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($sDesc)): ?>
                                <p class="fac-lab-desc"><?php echo nl2br(e($sDesc)); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- CTA Block -->
            <?php if (!empty($cta_block)): ?>
                <div class="fac-cta-block mt-100">
                    <div class="fac-cta-content">
                        <?php if (!empty($cta_block['title'])): ?>
                            <h2 class="fac-cta-title"><?php echo e($cta_block['title']); ?></h2>
                        <?php endif; ?>
                        <?php if (!empty($cta_block['desc'])): ?>
                            <p class="fac-cta-desc">
                                <?php echo nl2br(e($cta_block['desc'])); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="fac-cta-actions">
                        <?php if (!empty($cta_primary['text'])): ?>
                            <a href="<?php echo e($cta_primary['link'] ?? ($cta_primary['url'] ?? '#visit')); ?>" class="fac-cta-btn-primary"><?php echo e($cta_primary['text']); ?></a>
                        <?php endif; ?>
                        <?php if (!empty($secondary_btn['text'])): ?>
                            <a href="<?php echo e($secondary_btn['link'] ?? ($secondary_btn['url'] ?? '#')); ?>" class="fac-cta-btn-outline"><?php echo e($secondary_btn['text']); ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
