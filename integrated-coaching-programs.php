<?php
// ========================================================
// VYASA - DYNAMIC INTEGRATED COACHING PROGRAMS
// Powered by config/page_schemas.json & MySQL page_sections
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_title = "Integrated & Coaching Programs - Vyasa";
$page_desc = "Vyasa offers integrated and dedicated coaching programs meticulously designed to prepare students for top-tier competitive exams while maintaining academic excellence.";
$active_nav = "about";
$extra_css = ['css/pages/home.css', 'css/pages/pu-style.css'];

$coachingSections = get_page_sections('integrated-coaching-programs');

// 01. Hero Section
$hero = $coachingSections['hero_section'] ?? ($coachingSections['hero'] ?? []);
$h1_p1 = $hero['main_heading_part1'] ?? 'INTEGRATED.';
$h1_p2 = $hero['main_heading_part2'] ?? 'EXCELLENCE.';
$h1_p3 = $hero['main_heading_part3'] ?? 'COACHING.';
$heroSub = $hero['sub_heading'] ?? 'Premier Coaching for IPMAT, JEE, NEET, CLAT, NIFT & More';
$heroDesc = $hero['description'] ?? 'Vyasa offers integrated and dedicated coaching programs meticulously designed to prepare students for top-tier competitive exams while maintaining academic excellence.';
$heroBtn = get_btn($hero['explore_button'] ?? null, 'Explore Programs', '#programs');
$cardTitle = $hero['card_title'] ?? 'Program Benchmarks';
$benchmarks = !empty($hero['benchmarks']) && is_array($hero['benchmarks']) ? $hero['benchmarks'] : [];

// 02. Engineering & Medical (JEE & NEET)
$eng = $coachingSections['engineering_medical_section'] ?? ($coachingSections['engineering_medical'] ?? []);
$engSub = $eng['subtitle'] ?? 'ENGINEERING & MEDICAL';
$engTitle = $eng['title'] ?? 'JEE Main, Advanced & NEET Coaching';
$engDesc = $eng['description'] ?? "Accelerated analytical tracks designed to prepare students for India's premier engineering and medical institutes.";
$coachingCards = !empty($eng['coaching_cards']) && is_array($eng['coaching_cards']) ? $eng['coaching_cards'] : [];

// 03. Management & Law (IPMAT & CLAT)
$mgmt = $coachingSections['management_law_section'] ?? ($coachingSections['management_law'] ?? []);
$mgmtSub = $mgmt['subtitle'] ?? 'MANAGEMENT & LAW';
$mgmtTitle = $mgmt['title'] ?? 'IPMAT & CLAT Coaching';
$mgmtDesc = $mgmt['description'] ?? 'Specialized coaching for integrated management programs at IIMs and premier national law universities.';
$mgmtStream = $mgmt['stream_name'] ?? 'IPMAT (IIM Indore/Rohtak) & CLAT Preparation';
$mgmtDetails = $mgmt['stream_details'] ?? 'Our curriculum for IPMAT focuses on Quantitative Ability and Verbal Ability, ensuring you are ready for the rigorous IIM standards. For CLAT, we cover Legal Aptitude, Logical Reasoning, and Current Affairs to help you secure a seat in top NLUs.';
$mgmtFeatures = !empty($mgmt['features']) && is_array($mgmt['features']) ? $mgmt['features'] : [];
$mgmtImg = get_img($mgmt['image'] ?? null, 'Images/Commerce Stream.webp', 'Management and Law Coaching');

// 04. Creative & Design (NIFT & More)
$design = $coachingSections['creative_design_section'] ?? ($coachingSections['creative_design'] ?? []);
$desSub = $design['subtitle'] ?? 'CREATIVE & DESIGN';
$desTitle = $design['title'] ?? 'NIFT & Other Coaching Programs';
$desDesc = $design['description'] ?? 'Unlock your creative potential and prepare for premier design institutes and various other competitive exams.';
$desStream = $design['stream_name'] ?? 'NIFT & Allied Exams';
$desDetails = $design['stream_details'] ?? 'Our NIFT coaching program is tailored to enhance creative thinking, sketching skills, and design aptitude. We also offer guidance for various other entrance exams, ensuring every student finds their right career path.';
$curriculumItems = !empty($design['curriculum_items']) && is_array($design['curriculum_items']) ? $design['curriculum_items'] : [];
$desImg = get_img($design['image'] ?? null, 'Images/Innovation & Tech.webp', 'Design and Creative Coaching');

// 05. Floating WhatsApp
$wa = $coachingSections['whatsapp_floating'] ?? [];
$waPhone = $wa['phone_number'] ?? '+919876543210';
$waMsg = $wa['message'] ?? 'Hello Vyasa International School, I am interested in admissions...';
$waClean = preg_replace('/[^\d]/', '', $waPhone);

require_once __DIR__ . '/includes/header.php';
?>

    <!-- 01. Hero Section -->
    <header class="pu-hero">
        <div class="pu-hero-overlay"></div>
        
        <div class="container hero-container" style="padding-bottom: 0; z-index: 100; position: relative;">
            <!-- Navigation Bar -->
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>
        </div>

        <!-- Hero Content -->
        <div class="pu-hero-container">
            <!-- Left Side -->
            <div class="pu-hero-text">
                <h1 class="pu-main-heading">
                    <span class="yellow-text"><?php echo e($h1_p1); ?></span><br>
                    <span class="text-red"><?php echo e($h1_p2); ?></span><br>
                    <span class="yellow-text"><?php echo e($h1_p3); ?></span>
                </h1>
                <h2 class="pu-sub-heading"><?php echo e($heroSub); ?></h2>
                <p class="pu-hero-desc"><?php echo e($heroDesc); ?></p>
                <div class="pu-hero-actions">
                    <a href="<?php echo e($heroBtn['link']); ?>" class="pu-btn-primary"><?php echo e($heroBtn['text']); ?></a>
                </div>
            </div>

            <!-- Right Side -->
            <div class="pu-hero-card">
                <h3 class="pu-card-title"><?php echo e($cardTitle); ?></h3>
                <hr class="pu-card-divider">
                <div class="pu-stats-grid">
                    <?php foreach ($benchmarks as $bm): ?>
                    <div class="pu-stat-item">
                        <div class="pu-stat-number <?php echo e($bm['number_color'] ?? 'text-red'); ?>"><?php echo e($bm['number'] ?? ''); ?></div>
                        <div class="pu-stat-label"><?php echo e($bm['label'] ?? ''); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- 02. Engineering & Medical (JEE & NEET) -->
    <section id="programs" class="pu-curriculum section">
        <div class="pu-container">
            <div class="pu-section-header">
                <div class="pu-header-left">
                    <span class="pu-section-subtitle text-red"><?php echo e($engSub); ?></span>
                    <h2 class="pu-section-title"><?php echo render_heading_with_breaks($engTitle); ?></h2>
                </div>
                <div class="pu-header-right">
                    <p class="pu-section-desc"><?php echo e($engDesc); ?></p>
                </div>
            </div>
            
            <hr class="pu-section-divider">
            
            <div class="pu-coaching-split">
                <?php foreach ($coachingCards as $idx => $card): 
                    $theme = $card['card_theme'] ?? ($idx === 1 ? 'blue-dark' : 'blue-standard');
                    $customStyle = ($theme === 'blue-dark') ? 'style="background-color: #2b3954; color: white;"' : '';
                    $rawBullets = $card['bullets'] ?? '';
                    $bulletLines = is_array($rawBullets) ? $rawBullets : array_filter(array_map('trim', explode("\n", (string)$rawBullets)));
                ?>
                <div class="pu-coaching-blue-card" <?php echo $customStyle; ?>>
                    <h3><?php echo e($card['title'] ?? ''); ?></h3>
                    <p><?php echo e($card['description'] ?? ''); ?></p>
                    <?php if (!empty($bulletLines)): ?>
                    <ul class="pu-prep-list">
                        <?php foreach ($bulletLines as $line): ?>
                            <li><?php echo e($line); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 03. Management & Law (IPMAT & CLAT) -->
    <section class="pu-curriculum section" style="background-color: rgba(245, 243, 240, 1);">
        <div class="pu-container">
            <div class="pu-section-header">
                <div class="pu-header-left">
                    <span class="pu-section-subtitle text-red"><?php echo e($mgmtSub); ?></span>
                    <h2 class="pu-section-title"><?php echo render_heading_with_breaks($mgmtTitle); ?></h2>
                </div>
                <div class="pu-header-right">
                    <p class="pu-section-desc"><?php echo e($mgmtDesc); ?></p>
                </div>
            </div>
            
            <hr class="pu-section-divider">
            
            <div class="pu-stream-content">
                <!-- Info Side -->
                <div class="pu-stream-info">
                    <h3 class="pu-stream-name"><?php echo e($mgmtStream); ?></h3>
                    <p class="pu-stream-details"><?php echo e($mgmtDetails); ?></p>
                    
                    <div class="pu-feature-list">
                        <?php foreach ($mgmtFeatures as $feat): ?>
                        <div class="pu-feature-item">
                            <span class="pu-feature-badge"><?php echo e($feat['badge'] ?? ''); ?></span>
                            <span class="pu-feature-text"><?php echo e($feat['text'] ?? ''); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Image Side -->
                <div class="pu-stream-image">
                    <img src="<?php echo asset_url($mgmtImg['src']); ?>" alt="<?php echo e($mgmtImg['alt']); ?>">
                </div>
            </div>
        </div>
    </section>

    <!-- 04. Creative & Design (NIFT & More) -->
    <section class="pu-curriculum section">
        <div class="pu-container">
            <div class="pu-section-header">
                <div class="pu-header-left">
                    <span class="pu-section-subtitle text-red"><?php echo e($desSub); ?></span>
                    <h2 class="pu-section-title"><?php echo render_heading_with_breaks($desTitle); ?></h2>
                </div>
                <div class="pu-header-right">
                    <p class="pu-section-desc"><?php echo e($desDesc); ?></p>
                </div>
            </div>
            
            <hr class="pu-section-divider">
            
            <div class="pu-stream-content">
                <!-- Image Side -->
                <div class="pu-stream-image">
                    <img src="<?php echo asset_url($desImg['src']); ?>" alt="<?php echo e($desImg['alt']); ?>">
                </div>

                <!-- Info Side -->
                <div class="pu-stream-info">
                    <h3 class="pu-stream-name"><?php echo e($desStream); ?></h3>
                    <p class="pu-stream-details"><?php echo e($desDetails); ?></p>
                    
                    <ul class="pu-dark-list">
                        <?php foreach ($curriculumItems as $item): ?>
                        <li>
                            <?php if (!empty($item['title'])): ?><strong><?php echo e($item['title']); ?></strong> <?php endif; ?>
                            <?php echo e($item['desc'] ?? ''); ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>



<?php require_once __DIR__ . '/includes/footer.php'; ?>
