<?php
// ========================================================
// VYASA - STUDENT & SCHOOL ACHIEVEMENTS - VYASA
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_sections = get_page_sections('vyasa-achievements');

$hero = $page_sections['hero_section'] ?? $page_sections['hero'] ?? [];
$stats_bar = $page_sections['stats_bar_section'] ?? $page_sections['stats_bar'] ?? [];
$scholastic = $page_sections['scholastic_mastery_section'] ?? $page_sections['scholastic_mastery'] ?? [];
$beyond = $page_sections['beyond_classroom_section'] ?? $page_sections['beyond_classroom'] ?? [];
$awards = $page_sections['awards_recognition_section'] ?? $page_sections['awards_recognition'] ?? [];
$community = $page_sections['community_growth_section'] ?? $page_sections['community_growth'] ?? [];

// Hero elements
$headline = $hero['headline'] ?? [];
$white_1 = $headline['white_text_1'] ?? 'EXCELLENCE';
$white_2 = $headline['white_text_2'] ?? 'RECOGNIZED.';
$red_1   = $headline['red_text_1'] ?? 'SUCCESS';
$red_2   = $headline['red_text_2'] ?? 'CELEBRATED.';
$hero_subtitle = $hero['subtitle'] ?? 'A Legacy of Raising Leaders, Innovators, and Global Achievers';
$hero_desc = $hero['description'] ?? 'At VYASA Group, our student-centric educational pathway guarantees milestones in CBSE boards, national olympiads, inter-school athletic championships, and creative arts. Step into our chronicle of achievements.';
$hero_btn = get_btn($hero['cta_btn'] ?? ($hero['cta_button'] ?? null), 'View Legacy Chronicles →', 'about-us.php');

// Stats
$stats = $stats_bar['stats'] ?? [
    ['number' => '500+', 'label' => 'NATIONAL AWARDS'],
    ['number' => '100+', 'label' => 'OLYMPIAD MEDALS'],
    ['number' => '50+', 'label' => 'SPORTS CHAMPIONSHIPS'],
    ['number' => '200+', 'label' => 'CULTURAL TROPHIES']
];

// Scholastic Mastery
$scholastic_badge = $scholastic['badge'] ?? 'SCHOLASTIC MASTERY';
$scholastic_title = $scholastic['title'] ?? 'Intellectual & academic Dominance';
$scholastic_subtitle = $scholastic['subtitle'] ?? 'At Vyasa, academic rigor is balanced with interactive learning, transforming potential into verified merit milestones and top-tier credentials.';
$scholastic_cards = $scholastic['cards'] ?? [];

// Beyond Classroom
$beyond_badge = $beyond['badge'] ?? 'BEYOND THE CLASSROOM';
$beyond_title = $beyond['title'] ?? 'Creative, Athletic & Tech Horizons';
$beyond_subtitle = $beyond['subtitle'] ?? 'True excellence is nurtured outside the classroom. Our dynamic clubs, athletic setups, and laboratories inspire students to lead and experiment.';
$beyond_cards = $beyond['cards'] ?? [];

// Awards & Recognition
$awards_badge = $awards['badge'] ?? 'AWARDS & RECOGNITION';
$awards_title = $awards['title'] ?? 'Celebrating Excellence at Vyasa';
$awards_subtitle = $awards['subtitle'] ?? 'Recognizing the exceptional milestones of our students, the visionary leadership of our Principals, and our features in national media.';
$awards_cards = $awards['cards'] ?? [];

// Community & Growth
$community_badge = $community['badge'] ?? 'COMMUNITY & GROWTH';
$community_title = $community['title'] ?? 'People, Legacy & Laurels';
$community_subtitle = $community['subtitle'] ?? 'The heartbeat of Vyasa lies in our human ecosystem. Read the success stories of the visionary board, inspiring teachers, and global graduates.';
$community_cards = $community['cards'] ?? [];

// Dynamic Database Integration for Achievements
try {
    $pdo = get_db_connection();
    $dbAchievements = $pdo->query("SELECT * FROM achievements WHERE status = 'published' ORDER BY priority ASC, created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
    if (!empty($dbAchievements)) {
        $dbScholastic = [];
        $dbBeyond = [];
        $dbAwards = [];
        $dbCommunity = [];

        foreach ($dbAchievements as $ach) {
            $cat = $ach['category'] ?? '';
            $catLower = strtolower(trim($cat));
            $card = [
                'title' => $ach['title'],
                'desc'  => $ach['description'],
                'image' => [
                    'src' => !empty($ach['image_path']) ? $ach['image_path'] : 'Images/Academic Excellence.webp',
                    'alt' => $ach['title']
                ]
            ];

            if (strpos($catLower, 'scholastic') !== false || strpos($catLower, 'academic') !== false) {
                $dbScholastic[] = $card;
            } elseif (strpos($catLower, 'sport') !== false || strpos($catLower, 'stem') !== false || strpos($catLower, 'robot') !== false || strpos($catLower, 'cultur') !== false || strpos($catLower, 'beyond') !== false) {
                $dbBeyond[] = $card;
            } elseif (strpos($catLower, 'leader') !== false || strpos($catLower, 'communit') !== false || strpos($catLower, 'laurel') !== false || strpos($catLower, 'people') !== false) {
                $dbCommunity[] = $card;
            } else {
                $dbAwards[] = $card;
            }
        }

        // Respect the Page Editor's exact cards as configured by admin (no extra phantom cards).
        // Only fallback to the achievements table if a section has no cards configured in page_sections.
        if (empty($scholastic_cards) && !empty($dbScholastic)) {
            $scholastic_cards = $dbScholastic;
        }
        if (empty($beyond_cards) && !empty($dbBeyond)) {
            $beyond_cards = $dbBeyond;
        }
        if (empty($awards_cards) && !empty($dbAwards)) {
            $awards_cards = $dbAwards;
        }
        if (empty($community_cards) && !empty($dbCommunity)) {
            $community_cards = $dbCommunity;
        }
    }
} catch (Exception $e) {
    error_log("Failed to load achievements from DB in vyasa-achievements: " . $e->getMessage());
}

// Community & Growth CTA
$cta_block = $community['cta_block'] ?? [];
$cta_title = $cta_block['title'] ?? 'Inspired by Our Visionaries?';
$cta_desc = $cta_block['desc'] ?? ($cta_block['description'] ?? 'Explore our academic programmes and see how our educators bring our excellence-focused curriculum to life.');
$primary_btn = get_btn($cta_block['primary_btn'] ?? ($cta_block['primary_button'] ?? null), 'Apply Online', '#enquiry');
$secondary_btn = get_btn($cta_block['secondary_btn'] ?? ($cta_block['secondary_button'] ?? null), 'Schedule a Visit', '#visit');

$page_title = "Student & School Achievements - Vyasa";
$active_nav = "about";
$extra_css = ['css/pages/home.css', 'css/pages/achievements.css'];

require_once __DIR__ . '/includes/header.php';
?>

    <section class="achievements-hero-section">
        <div class="hero-overlay-dark"></div>

        <div class="container hero-container">
            <!-- Navigation Bar -->
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <!-- Main Content -->
            <div class="achievements-hero-content">
                <h1 class="main-heading">
                    <?php if (!empty($white_1)): ?><span class="white-text"><?php echo e($white_1); ?></span><br><?php endif; ?>
                    <?php if (!empty($white_2)): ?><span class="white-text"><?php echo e($white_2); ?></span><br><?php endif; ?>
                    <?php if (!empty($red_1)): ?><span class="red-text"><?php echo e($red_1); ?></span><br><?php endif; ?>
                    <?php if (!empty($red_2)): ?><span class="red-text"><?php echo e($red_2); ?></span><br><?php endif; ?>
                </h1>
                
                <?php if (!empty($hero_subtitle)): ?>
                    <h2 class="sub-heading white-text"><?php echo e($hero_subtitle); ?></h2>
                <?php endif; ?>
                
                <?php if (!empty($hero_desc)): ?>
                    <p class="description light-text">
                        <?php echo nl2br(e($hero_desc)); ?>
                    </p>
                <?php endif; ?>

                <?php if (!empty($hero_btn['text'])): ?>
                    <div class="hero-cta">
                        <a href="<?php echo e($hero_btn['link'] ?? ($hero_btn['url'] ?? '#')); ?>" class="btn-primary"><?php echo e($hero_btn['text']); ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Stats Bar Section -->
    <section class="achievements-stats-bar">
        <div class="container">
            <div class="stats-grid">
                <?php foreach ($stats as $st): ?>
                    <div class="stat-item">
                        <h3 class="stat-number"><?php echo e($st['number'] ?? ''); ?></h3>
                        <p class="stat-label"><?php echo e($st['label'] ?? ''); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Scholastic Mastery Section -->
    <section class="achievements-section section-white">
        <div class="container">
            <!-- Section Header -->
            <div class="ach-section-header">
                <div class="ach-header-left">
                    <?php if (!empty($scholastic_badge)): ?>
                        <div class="ach-tag"><?php echo e($scholastic_badge); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($scholastic_title)): ?>
                        <h2 class="ach-title"><?php echo e($scholastic_title); ?></h2>
                    <?php endif; ?>
                </div>
                <?php if (!empty($scholastic_subtitle)): ?>
                    <div class="ach-header-right">
                        <p class="ach-subtitle">
                            <?php echo nl2br(e($scholastic_subtitle)); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Cards Grid -->
            <div class="ach-grid">
                <?php foreach ($scholastic_cards as $card): 
                    $cardImg = get_img($card['image'] ?? null, 'Images/Academic Excellence.webp', $card['title'] ?? 'Card');
                    $imgSrc = !empty($cardImg['src']) ? asset_url($cardImg['src']) : '';
                    $imgAlt = !empty($cardImg['alt']) ? $cardImg['alt'] : ($card['title'] ?? 'Achievement');
                    $cardTitle = $card['title'] ?? '';
                    $cardDesc = $card['desc'] ?? ($card['description'] ?? '');
                ?>
                    <div class="ach-card">
                        <?php if (!empty($imgSrc)): ?>
                            <div class="ach-card-img">
                                <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($imgAlt); ?>">
                            </div>
                        <?php endif; ?>
                        <div class="ach-card-content">
                            <?php if (!empty($cardTitle)): ?>
                                <h3 class="ach-card-title"><?php echo e($cardTitle); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($cardDesc)): ?>
                                <p class="ach-card-desc">
                                    <?php echo nl2br(e($cardDesc)); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Beyond the Classroom Section -->
    <section class="achievements-section ach-section-beige">
        <div class="container">
            <!-- Section Header -->
            <div class="ach-section-header">
                <div class="ach-header-left">
                    <?php if (!empty($beyond_badge)): ?>
                        <div class="ach-tag"><?php echo e($beyond_badge); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($beyond_title)): ?>
                        <h2 class="ach-title"><?php echo e($beyond_title); ?></h2>
                    <?php endif; ?>
                </div>
                <?php if (!empty($beyond_subtitle)): ?>
                    <div class="ach-header-right">
                        <p class="ach-subtitle">
                            <?php echo nl2br(e($beyond_subtitle)); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Cards Grid -->
            <div class="ach-grid">
                <?php foreach ($beyond_cards as $card): 
                    $cardImg = get_img($card['image'] ?? null, 'Images/Sports & Athletics.webp', $card['title'] ?? 'Card');
                    $imgSrc = !empty($cardImg['src']) ? asset_url($cardImg['src']) : '';
                    $imgAlt = !empty($cardImg['alt']) ? $cardImg['alt'] : ($card['title'] ?? 'Beyond the Classroom');
                    $cardTitle = $card['title'] ?? '';
                    $cardDesc = $card['desc'] ?? ($card['description'] ?? '');
                ?>
                    <div class="ach-card">
                        <?php if (!empty($imgSrc)): ?>
                            <div class="ach-card-img">
                                <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($imgAlt); ?>">
                            </div>
                        <?php endif; ?>
                        <div class="ach-card-content">
                            <?php if (!empty($cardTitle)): ?>
                                <h3 class="ach-card-title"><?php echo e($cardTitle); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($cardDesc)): ?>
                                <p class="ach-card-desc">
                                    <?php echo nl2br(e($cardDesc)); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Awards & Recognition Section -->
    <section class="achievements-section section-white">
        <div class="container">
            <!-- Section Header -->
            <div class="ach-section-header">
                <div class="ach-header-left">
                    <?php if (!empty($awards_badge)): ?>
                        <div class="ach-tag"><?php echo e($awards_badge); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($awards_title)): ?>
                        <h2 class="ach-title"><?php echo e($awards_title); ?></h2>
                    <?php endif; ?>
                </div>
                <?php if (!empty($awards_subtitle)): ?>
                    <div class="ach-header-right">
                        <p class="ach-subtitle">
                            <?php echo nl2br(e($awards_subtitle)); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Cards Grid -->
            <div class="ach-grid">
                <?php foreach ($awards_cards as $card): 
                    $cardImg = get_img($card['image'] ?? null, 'Images/FEATURED LANDMARK.webp', $card['title'] ?? 'Card');
                    $imgSrc = !empty($cardImg['src']) ? asset_url($cardImg['src']) : '';
                    $imgAlt = !empty($cardImg['alt']) ? $cardImg['alt'] : ($card['title'] ?? 'Awards & Recognition');
                    $cardTitle = $card['title'] ?? '';
                    $cardDesc = $card['desc'] ?? ($card['description'] ?? '');
                ?>
                    <div class="ach-card">
                        <?php if (!empty($imgSrc)): ?>
                            <div class="ach-card-img">
                                <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($imgAlt); ?>">
                            </div>
                        <?php endif; ?>
                        <div class="ach-card-content">
                            <?php if (!empty($cardTitle)): ?>
                                <h3 class="ach-card-title"><?php echo e($cardTitle); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($cardDesc)): ?>
                                <p class="ach-card-desc">
                                    <?php echo nl2br(e($cardDesc)); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- People, Legacy & Laurels Section -->
    <section class="achievements-section ach-section-beige">
        <div class="container">
            <!-- Section Header -->
            <div class="ach-section-header">
                <div class="ach-header-left">
                    <?php if (!empty($community_badge)): ?>
                        <div class="ach-tag"><?php echo e($community_badge); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($community_title)): ?>
                        <h2 class="ach-title"><?php echo e($community_title); ?></h2>
                    <?php endif; ?>
                </div>
                <?php if (!empty($community_subtitle)): ?>
                    <div class="ach-header-right">
                        <p class="ach-subtitle">
                            <?php echo nl2br(e($community_subtitle)); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Cards Grid -->
            <div class="ach-grid">
                <?php foreach ($community_cards as $card): 
                    $cardImg = get_img($card['image'] ?? null, 'Images/FEATURED LANDMARK.webp', $card['title'] ?? 'Card');
                    $imgSrc = !empty($cardImg['src']) ? asset_url($cardImg['src']) : '';
                    $imgAlt = !empty($cardImg['alt']) ? $cardImg['alt'] : ($card['title'] ?? 'Community & Growth');
                    $cardTitle = $card['title'] ?? '';
                    $cardDesc = $card['desc'] ?? ($card['description'] ?? '');
                ?>
                    <div class="ach-card">
                        <?php if (!empty($imgSrc)): ?>
                            <div class="ach-card-img">
                                <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($imgAlt); ?>">
                            </div>
                        <?php endif; ?>
                        <div class="ach-card-content">
                            <?php if (!empty($cardTitle)): ?>
                                <h3 class="ach-card-title"><?php echo e($cardTitle); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($cardDesc)): ?>
                                <p class="ach-card-desc">
                                    <?php echo nl2br(e($cardDesc)); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- CTA Block -->
            <div class="ach-cta-block mt-100 ">
                <div class="ach-cta-content">
                    <?php if (!empty($cta_title)): ?>
                        <h2 class="ach-cta-title"><?php echo e($cta_title); ?></h2>
                    <?php endif; ?>
                    <?php if (!empty($cta_desc)): ?>
                        <p class="ach-cta-desc">
                            <?php echo nl2br(e($cta_desc)); ?>
                        </p>
                    <?php endif; ?>
                </div>
                <div class="ach-cta-actions">
                    <?php if (!empty($primary_btn['text'])): 
                        $isVisit = stripos($primary_btn['text'], 'visit') !== false;
                        $btnStyle = $isVisit ? 'ach-cta-btn-outline' : 'ach-cta-btn-primary';
                        $modalClass = $isVisit ? 'open-visit-modal' : 'open-enquiry-modal';
                        $href = (!empty($primary_btn['link']) && !in_array($primary_btn['link'], ['#', '#enquiry', '#visit'], true)) 
                            ? $primary_btn['link'] 
                            : ($isVisit ? '#visit' : '#enquiry');
                    ?>
                        <a href="<?php echo e($href); ?>" class="<?php echo $btnStyle . ' ' . $modalClass; ?>">
                            <?php echo e($primary_btn['text']); ?>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($secondary_btn['text'])): 
                        $isVisit = stripos($secondary_btn['text'], 'visit') !== false;
                        $btnStyle = $isVisit ? 'ach-cta-btn-outline' : 'ach-cta-btn-primary';
                        $modalClass = $isVisit ? 'open-visit-modal' : 'open-enquiry-modal';
                        $href = (!empty($secondary_btn['link']) && !in_array($secondary_btn['link'], ['#', '#enquiry', '#visit'], true)) 
                            ? $secondary_btn['link'] 
                            : ($isVisit ? '#visit' : '#enquiry');
                    ?>
                        <a href="<?php echo e($href); ?>" class="<?php echo $btnStyle . ' ' . $modalClass; ?>">
                            <?php echo e($secondary_btn['text']); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
