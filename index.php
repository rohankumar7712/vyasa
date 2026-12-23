<?php
// ========================================================
// VYASA - DYNAMIC HOMEPAGE
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

ensure_session_started();

$page_title = "Learn. Create. Lead. - Vyasa Group of Educational Institutions";
$active_nav = "home";
$extra_css = ['css/pages/home.css?v=7'];

$homeSections = get_page_sections('home');
$hero = $homeSections['hero_section'] ?? ($homeSections['hero'] ?? []);
$legacy = $homeSections['legacy_section'] ?? ($homeSections['legacy'] ?? []);
$why_vyasa = $homeSections['features_section'] ?? ($homeSections['why_vyasa'] ?? []);
$achievements_sec = $homeSections['achievements_section'] ?? ($homeSections['achievements'] ?? []);
$milestones_sec = $homeSections['milestones_section'] ?? ($homeSections['milestones'] ?? []);
$showcase_sec = $homeSections['showcase_section'] ?? ($homeSections['showcase'] ?? []);
$academic_results_sec = $homeSections['academic_results_section'] ?? ($homeSections['academic_results'] ?? []);
$mun_sec = $homeSections['mun_section'] ?? ($homeSections['mun'] ?? []);
$global_sec = $homeSections['global_exposure_section'] ?? ($homeSections['global_exposure'] ?? []);
$coaching_sec = $homeSections['coaching_section'] ?? ($homeSections['coaching'] ?? []);
$events_highlight_sec = $homeSections['events_highlight_section'] ?? ($homeSections['highlight_events_section'] ?? []);
$testimonials_sec = $homeSections['testimonials_section'] ?? ($homeSections['testimonials'] ?? []);
$resources_sec = $homeSections['resources_section'] ?? ($homeSections['resources'] ?? []);
$academics_sec = $homeSections['academics_section'] ?? ($homeSections['academics'] ?? []);
$journey_cta_sec = $homeSections['journey_cta_section'] ?? [];
$cocurricular_sec = $homeSections['cocurricular_clubs_section'] ?? ($homeSections['co_curricular_section'] ?? []);
$gov_lead_sec = $homeSections['governance_leadership_section'] ?? ($homeSections['governance_section'] ?? []);
$advisory_sec = $homeSections['advisory_panel_section'] ?? [];
$management_sec = $homeSections['management_panel_section'] ?? [];
$leadership_sec = $homeSections['leadership_section'] ?? ($homeSections['leadership'] ?? []);
$iit_sec = $homeSections['iit_faculty_section'] ?? [];
$campus_sec = $homeSections['campus_experience_section'] ?? ($homeSections['campus_experience'] ?? []);
$visionaries_cta_sec = $homeSections['visionaries_cta_section'] ?? [];
$alumni_sec = $homeSections['alumni_section'] ?? ($homeSections['alumni'] ?? []);
$admissions_sec = $homeSections['admissions_process_section'] ?? ($homeSections['admissions_process'] ?? []);
$final_cta_sec = $homeSections['final_cta_section'] ?? ($homeSections['final_cta'] ?? []);
$quick_enquiry_sec = $homeSections['quick_enquiry_section'] ?? ($homeSections['quick_enquiry'] ?? []);

$pdo = get_db_connection();
// Fetch latest announcements for live ticker and notice board
$liveAnnouncements = $pdo->query("SELECT * FROM announcements WHERE status = 'published' ORDER BY priority ASC, created_at DESC LIMIT 5")->fetchAll();
// Fetch published testimonials from MySQL database (all handled via admin/testimonials.php)
$allTestimonials = $pdo->query("SELECT * FROM testimonials WHERE status = 'published' ORDER BY sort_order ASC, created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$parentTestimonials  = array_values(array_filter($allTestimonials, fn($t) => strcasecmp($t['relation'] ?? '', 'Parent') === 0));
$studentTestimonials = array_values(array_filter($allTestimonials, fn($t) => strcasecmp($t['relation'] ?? '', 'Student') === 0));
$otherTestimonials   = array_values(array_filter($allTestimonials, fn($t) => !in_array(strtolower($t['relation'] ?? ''), ['parent', 'student'])));

// Fetch live downloadable resources & newsletters (all handled via admin/resources.php)
$liveResources = $pdo->query("SELECT * FROM resources WHERE status = 'published' ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch live circular announcements with downloads for Notice Board
$recentCirculars = $pdo->query("SELECT * FROM announcements WHERE status = 'published' AND display_type = 'circular' ORDER BY start_date DESC, created_at DESC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);

// Fetch top 8 live articles for Insights section (handled via admin/articles.php)
$topArticles = $pdo->query("SELECT * FROM articles WHERE status = 'published' ORDER BY published_at DESC, created_at DESC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/includes/header.php';
?>

<?php
$heroBg = get_img($hero['bg_image'] ?? null, 'Images/Campus.webp', 'VYASA Campus Grounds');
$headlineLine1 = $hero['headline']['line_1'] ?? ($hero['title_line_1'] ?? 'LEARN.');
$headlineLine2 = $hero['headline']['line_2'] ?? ($hero['title_line_2'] ?? 'CREATE.');
$headlineLine3 = $hero['headline']['line_3'] ?? ($hero['title_line_3'] ?? 'LEAD.');

if (!empty($hero['title']) && empty($hero['headline']['line_1'])) {
    $parts = preg_split('/[\r\n\.]+/u', trim($hero['title']), -1, PREG_SPLIT_NO_EMPTY);
    if (count($parts) >= 3) {
        $headlineLine1 = trim($parts[0]) . '.';
        $headlineLine2 = trim($parts[1]) . '.';
        $headlineLine3 = trim($parts[2]) . '.';
    }
}

$heroBtnText = $hero['button']['text'] ?? ($hero['primary_button']['text'] ?? ($hero['btn_text'] ?? ($hero['cta_text'] ?? 'Explore Programs')));
$heroBtnUrl  = $hero['button']['link'] ?? ($hero['primary_button']['link'] ?? ($hero['btn_link'] ?? ($hero['cta_link'] ?? 'academics.php')));
if (!str_starts_with($heroBtnUrl, 'http') && !str_starts_with($heroBtnUrl, '#')) {
    $heroBtnUrl = BASE_URL . '/' . ltrim($heroBtnUrl, '/');
}

$heroCards = !empty($hero['cards']) && is_array($hero['cards']) ? $hero['cards'] : (
    !empty($hero['institution_cards']) && is_array($hero['institution_cards']) ? $hero['institution_cards'] : [
        ['title' => 'Vyasa International School', 'subtitle' => 'CBSE curriculum with international exposure for Grades 1-10.', 'url' => 'vyasa-international-school.php'],
        ['title' => 'Vyasa PU College', 'subtitle' => 'Science & Commerce streams preparing students for competitive excellence.', 'url' => 'vyasa-pu-college.php']
    ]
);
?>
    <section class="hero-section" style="<?php if (!empty($heroBg['src'])) echo "background-image: url('" . asset_url($heroBg['src']) . "');"; ?>" role="img" aria-label="<?php echo e($heroBg['alt']); ?>">
        <div class="hero-overlay"></div>

        <div class="container hero-container">
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <!-- Main Content -->
            <div class="hero-content">

                <h1 class="main-heading">
                    <span class="yellow-text"><?php echo e($headlineLine1); ?></span><br>
                    <span class="red-text"><?php echo e($headlineLine2); ?></span><br>
                    <span class="yellow-text"><?php echo e($headlineLine3); ?></span>
                </h1>
                
                <h2 class="sub-heading"><?php echo e($hero['subtitle'] ?? "Shaping Tomorrow's Leaders Through Excellence in Education"); ?></h2>
                
                <p class="description">
                    <?php echo e($hero['description'] ?? 'VYASA Group nurtures young minds with world-class academics, holistic development, and values-driven learning across our International School and PU College.'); ?>
                </p>

                <a href="<?php echo e($heroBtnUrl); ?>" class="explore-btn">
                    <?php echo e($heroBtnText); ?> 
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>

            <div class="cards-container">
            <?php 
            foreach ($heroCards as $hIdx => $hCard):
                $cUrl = !empty($hCard['url']) ? $hCard['url'] : ($hIdx === 0 ? 'vyasa-international-school.php' : 'vyasa-pu-college.php');
                if (!str_starts_with($cUrl, 'http') && !str_starts_with($cUrl, '#')) {
                    $cUrl = BASE_URL . '/' . ltrim($cUrl, '/');
                }
            ?>
            <div class="card" onclick="window.location.href='<?php echo e($cUrl); ?>'" style="cursor: pointer;">
                <div class="card-content">
                    <h3><?php echo e($hCard['title']); ?></h3>
                    <p><?php echo e($hCard['subtitle'] ?? ''); ?></p>
                </div>
                <div class="card-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 5L16 12L9 19" stroke="#333" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>
            <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Live Updates Banner -->
    <div class="live-updates-banner">
        <div class="updates-wrapper">
            <div class="live-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="white" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="10" stroke="white" stroke-width="2"/>
                    <circle cx="12" cy="12" r="4" fill="white"/>
                </svg>
                LIVE UPDATES
            </div>
            <div class="ticker-content">
                <?php if (!empty($liveAnnouncements)): ?>
                    <?php foreach ($liveAnnouncements as $ann): ?>
                        <span class="highlight">[<?php echo e($ann['category']); ?>]</span> <?php echo e($ann['title']); ?> &nbsp;&nbsp;&bull;&nbsp;&nbsp;
                    <?php endforeach; ?>
                <?php else: ?>
                    <span class="highlight">[Admissions <?php echo e(get_setting('academic_year', '2026-27')); ?>]</span> Online Registrations Open for VIS and Vyasa PU College.
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Legacy Section -->
    <section class="legacy-section">
        <div class="container legacy-container">
            <div class="legacy-content">
                <span class="section-subtitle"><?php echo e($legacy['subtitle'] ?? 'OUR LEGACY'); ?></span>
                <h2 class="section-title"><?php echo render_heading_with_breaks($legacy['title'] ?? 'Shaping Minds.<br>Building Futures.'); ?></h2>
                <p class="legacy-description">
                    <?php echo e($legacy['description'] ?? 'VYASA Group of Educational Institutions has been a beacon of academic excellence for over two decades. With a commitment to holistic education, we nurture young minds through world-class academics, values-driven learning, and innovation across our International School and PU College.'); ?>
                </p>
                
                <div class="vision-quote">
                    <p>"<?php echo e($legacy['vision_quote'] ?? 'To be a globally recognized institution that shapes responsible citizens and future leaders through excellence in education.'); ?>"</p>
                    <span class="quote-author"><span class="quote-line"></span> INSTITUTIONAL VISION</span>
                </div>
                
                <h3 class="mission-title">Our Mission</h3>
                <p class="mission-description">
                    <?php echo e($legacy['mission_description'] ?? 'Empowering students with knowledge, skills, and values to excel in a dynamic world through innovative teaching, inclusive learning, and character development.'); ?>
                </p>
            </div>
            
            <div class="legacy-image-wrapper">
                <?php $legacyImg = get_img($legacy['image'] ?? null, 'Images/Our Lagacy.webp', 'Students studying at VYASA Campus'); ?>
                <img src="<?php echo asset_url($legacyImg['src']); ?>" alt="<?php echo e($legacyImg['alt']); ?>">
                <div class="estd-badge"><?php echo e($legacy['estd_year'] ?? 'ESTD. 2001'); ?></div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="features-header">
                <span class="section-subtitle"><?php echo e($why_vyasa['subtitle'] ?? 'WHY VYASA'); ?></span>
                <h2 class="section-title"><?php echo render_heading_with_breaks($why_vyasa['title'] ?? 'More Than Education.<br>A Foundation for Life.'); ?></h2>
                <p class="features-description">
                    <?php echo e($why_vyasa['description'] ?? 'VYASA Group nurtures young minds with world-class academics, holistic development, and values-driven learning across our International School and PU College. Every student is empowered to discover their potential and build a foundation for lifelong success.'); ?>
                </p>
            </div>
            
            <div class="features-gallery">
                <?php
                $featureCardsRaw = !empty($why_vyasa['gallery_cards']) && is_array($why_vyasa['gallery_cards']) 
                    ? $why_vyasa['gallery_cards'] 
                    : (!empty($why_vyasa['cards']) && is_array($why_vyasa['cards']) ? $why_vyasa['cards'] : [
                        ['title' => 'Academic Excellence', 'desc' => 'Rigorous CBSE and State curriculum with consistently outstanding board results.', 'image' => 'Images/Academic Excellence.webp', 'image_alt' => 'Academic Excellence at Vyasa'],
                        ['title' => 'Experienced Faculty', 'desc' => 'Dedicated educators with decades of expertise nurturing every student\'s potential.', 'image' => 'Images/Experienced Faculty.webp', 'image_alt' => 'Experienced Educators at Vyasa'],
                        ['title' => 'Smart Classrooms', 'desc' => 'Technology-integrated learning environments with interactive boards and digital resources.', 'image' => 'Images/Smart Classrooms.webp', 'image_alt' => 'Smart Classrooms and Digital Learning'],
                        ['title' => 'Modern Laboratories', 'desc' => 'State-of-the-art science and computer labs fostering hands-on experimentation.', 'image' => 'Images/Modern Laboratories.webp', 'image_alt' => 'Modern Laboratories'],
                        ['title' => 'Sports & Athletics', 'desc' => 'Comprehensive sports programs building physical fitness, teamwork, and competitive spirit.', 'image' => 'Images/Sports & Athletics.webp', 'image_alt' => 'Sports & Athletics Programs'],
                        ['title' => 'Performing Arts', 'desc' => 'Music, dance, and drama programs that celebrate creativity.', 'image' => 'Images/Performing Arts.webp', 'image_alt' => 'Performing Arts and Cultural Expression'],
                        ['title' => 'Leadership Development', 'desc' => 'Student councils and mentorship programs shaping tomorrow\'s leaders.', 'image' => 'Images/Leadership Development.webp', 'image_alt' => 'Leadership Development Initiatives'],
                        ['title' => 'Innovation & Tech', 'desc' => 'Robotics labs and STEM initiatives preparing students for the future.', 'image' => 'Images/Innovation & Tech.webp', 'image_alt' => 'Robotics and STEM Innovation'],
                        ['title' => 'Community Service', 'desc' => 'Instilling empathy and social responsibility.', 'image' => 'Images/Community Service.webp', 'image_alt' => 'Community Outreach and Social Responsibility'],
                        ['title' => 'Student Wellbeing', 'desc' => 'Counseling and mindfulness in a safe campus environment.', 'image' => 'Images/Student Wellbeing.webp', 'image_alt' => 'Student Wellbeing and Mental Health']
                    ]);

                $featureCards = array_map(function($c) {
                    $img = get_img($c['image'] ?? null, 'Images/Academic Excellence.webp', $c['image_alt'] ?? ($c['title'] ?? 'Feature'));
                    return [
                        'title' => $c['title'] ?? '',
                        'desc' => $c['desc'] ?? ($c['subtitle'] ?? ''),
                        'image' => asset_url($img['src']),
                        'image_alt' => $img['alt']
                    ];
                }, $featureCardsRaw);
                ?>
                <!-- Row 1 -->
                <div class="gallery-row row-2-cols">
                    <?php if (isset($featureCards[0])): ?>
                    <div class="feature-card tall-card">
                        <img src="<?php echo e($featureCards[0]['image']); ?>" alt="<?php echo e($featureCards[0]['image_alt'] ?? $featureCards[0]['title']); ?>">
                        <div class="card-overlay">
                            <h3><?php echo e($featureCards[0]['title']); ?></h3>
                            <p><?php echo e($featureCards[0]['desc']); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="gallery-col">
                        <?php if (isset($featureCards[1])): ?>
                        <div class="feature-card">
                            <img src="<?php echo e($featureCards[1]['image']); ?>" alt="<?php echo e($featureCards[1]['image_alt'] ?? $featureCards[1]['title']); ?>">
                            <div class="card-overlay">
                                <h3><?php echo e($featureCards[1]['title']); ?></h3>
                                <p><?php echo e($featureCards[1]['desc']); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if (isset($featureCards[2])): ?>
                        <div class="feature-card">
                            <img src="<?php echo e($featureCards[2]['image']); ?>" alt="<?php echo e($featureCards[2]['image_alt'] ?? $featureCards[2]['title']); ?>">
                            <div class="card-overlay">
                                <h3><?php echo e($featureCards[2]['title']); ?></h3>
                                <p><?php echo e($featureCards[2]['desc']); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Row 2 -->
                <div class="gallery-row row-2-cols-equal">
                    <?php if (isset($featureCards[3])): ?>
                    <div class="feature-card">
                        <img src="<?php echo e($featureCards[3]['image']); ?>" alt="<?php echo e($featureCards[3]['image_alt'] ?? $featureCards[3]['title']); ?>">
                        <div class="card-overlay">
                            <h3><?php echo e($featureCards[3]['title']); ?></h3>
                            <p><?php echo e($featureCards[3]['desc']); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if (isset($featureCards[4])): ?>
                    <div class="feature-card">
                        <img src="<?php echo e($featureCards[4]['image']); ?>" alt="<?php echo e($featureCards[4]['image_alt'] ?? $featureCards[4]['title']); ?>">
                        <div class="card-overlay">
                            <h3><?php echo e($featureCards[4]['title']); ?></h3>
                            <p><?php echo e($featureCards[4]['desc']); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Row 3 -->
                <div class="gallery-row row-3-cols">
                    <?php for ($i = 5; $i <= 7; $i++): if (isset($featureCards[$i])): ?>
                    <div class="feature-card">
                        <img src="<?php echo e($featureCards[$i]['image']); ?>" alt="<?php echo e($featureCards[$i]['image_alt'] ?? $featureCards[$i]['title']); ?>">
                        <div class="card-overlay">
                            <h3><?php echo e($featureCards[$i]['title']); ?></h3>
                            <p><?php echo e($featureCards[$i]['desc']); ?></p>
                        </div>
                    </div>
                    <?php endif; endfor; ?>
                </div>

                <!-- Row 4 -->
                <div class="gallery-row row-2-cols-equal">
                    <?php for ($i = 8; $i <= 9; $i++): if (isset($featureCards[$i])): ?>
                    <div class="feature-card">
                        <img src="<?php echo e($featureCards[$i]['image']); ?>" alt="<?php echo e($featureCards[$i]['image_alt'] ?? $featureCards[$i]['title']); ?>">
                        <div class="card-overlay">
                            <h3><?php echo e($featureCards[$i]['title']); ?></h3>
                            <p><?php echo e($featureCards[$i]['desc']); ?></p>
                        </div>
                    </div>
                    <?php endif; endfor; ?>
                </div>

                <!-- Additional Gallery Cards (dynamically appended if added via admin) -->
                <?php if (count($featureCards) > 10): 
                    $extraCards = array_slice($featureCards, 10);
                    $extraChunks = array_chunk($extraCards, 3);
                    foreach ($extraChunks as $chunk):
                        $colClass = count($chunk) === 2 ? 'row-2-cols-equal' : (count($chunk) === 1 ? 'row-2-cols-equal' : 'row-3-cols');
                ?>
                    <div class="gallery-row <?php echo $colClass; ?>">
                        <?php foreach ($chunk as $ec): ?>
                        <div class="feature-card">
                            <img src="<?php echo e($ec['image']); ?>" alt="<?php echo e($ec['image_alt'] ?? $ec['title']); ?>">
                            <div class="card-overlay">
                                <h3><?php echo e($ec['title']); ?></h3>
                                <p><?php echo e($ec['desc']); ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </section>

    <!-- Achievements Section -->
    <section class="achievements-section">
        <div class="container">
            <div class="achievements-header">
                <div class="achievements-title-col">
                    <span class="section-subtitle"><?php echo e($achievements_sec['subtitle'] ?? 'ACHIEVEMENTS'); ?></span>
                    <h2 class="section-title"><?php echo render_heading_with_breaks($achievements_sec['title'] ?? 'Excellence Recognised.<br>Success Celebrated.'); ?></h2>
                </div>
                <div class="achievements-desc-col">
                    <p class="section-description"><?php echo e($achievements_sec['description'] ?? 'At VYASA Group of Educational Institutions, we empower students to achieve academic success while excelling in sports, leadership, cultural activities, and competitive examinations. Our students consistently set benchmarks of excellence across every discipline.'); ?></p>
                </div>
            </div>

            <div class="achievements-featured">
                <?php $landmarkImg = get_img($achievements_sec['landmark_image'] ?? ($achievements_sec['featured_landmark_image'] ?? null), 'Images/FEATURED LANDMARK.webp', 'VYASA Campus Landmark'); ?>
                <img src="<?php echo asset_url($landmarkImg['src']); ?>" alt="<?php echo e($landmarkImg['alt']); ?>">
                <div class="featured-overlay">
                    <span class="featured-subtitle"><?php echo e($achievements_sec['featured_landmark_tag'] ?? 'FEATURED LANDMARK'); ?></span>
                    <h3 class="featured-title"><?php echo e($achievements_sec['featured_landmark_title'] ?? 'Setting State & National Benchmarks in CBSE Board Exams'); ?></h3>
                    <p class="featured-desc"><?php echo e($achievements_sec['featured_landmark_desc'] ?? 'From classroom curiosity to national recognition — VYASA students secured top ranks in CBSE Board Examinations, with multiple students achieving above 95% across Science, Commerce, and Humanities streams.'); ?></p>
                </div>
            </div>

            <div class="achievements-grid">
                <?php
                $achCards = !empty($achievements_sec['cards']) && is_array($achievements_sec['cards']) ? $achievements_sec['cards'] : [
                    ['tag' => 'BOARD RESULTS', 'title' => '95%+ CBSE Accomplishments', 'desc' => 'Consistently producing CBSE toppers with 95%+ scores across streams. Our students have been recognized at state and national levels for their board examination performance.'],
                    ['tag' => 'UNIVERSITY ADMISSIONS', 'title' => 'Elite Institutional Placements', 'desc' => 'Graduates placed in premier universities and professional colleges across India. Strong track record in engineering, medicine, and liberal arts admissions.'],
                    ['tag' => 'COMPETITIVE EXAMINATIONS', 'title' => 'JEE, NEET & CLAT Success', 'desc' => 'Students excel in JEE, NEET, CLAT, and other national-level entrance examinations, reflecting rigorous academic preparation and mentorship.'],
                    ['tag' => 'OLYMPIADS & SCIENCE', 'title' => 'National Academic Triumphs', 'desc' => 'Achievements in National Science Olympiad, Mathematics Olympiad, and various inter-school science competitions at district, state, and national levels.'],
                    ['tag' => 'SPORTS EXCELLENCE', 'title' => 'Championship Sporting Spirit', 'desc' => 'State and national level achievements in athletics, cricket, basketball, and other sports. VYASA nurtures sporting talent alongside academic rigour.'],
                    ['tag' => 'CULTURAL ACHIEVEMENTS', 'title' => 'MUN & Creative Distinctions', 'desc' => 'Awards in inter-school cultural festivals, debate competitions, Model United Nations, and performing arts — building confident, well-rounded individuals.']
                ];
                foreach ($achCards as $ac):
                ?>
                <div class="achievement-card">
                    <span class="card-subtitle"><?php echo e($ac['tag']); ?></span>
                    <h4 class="card-title"><?php echo e($ac['title']); ?></h4>
                    <p class="card-desc"><?php echo e($ac['desc']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <?php
            $achBtnGroup = get_btn($achievements_sec['button'] ?? null, $achievements_sec['btn_text'] ?? 'View Full Results', $achievements_sec['btn_url'] ?? 'vyasa-achievements.php');
            $achBtnText = $achBtnGroup['text'];
            $achBtnUrl = $achBtnGroup['link'];
            if (!empty($achBtnText)):
                if (!str_starts_with($achBtnUrl, 'http') && !str_starts_with($achBtnUrl, '#')) {
                    $achBtnUrl = BASE_URL . '/' . ltrim($achBtnUrl, '/');
                }
            ?>
            <div class="section-cta-wrap">
                <a href="<?php echo e($achBtnUrl); ?>" class="btn-cta">
                    <span><?php echo e($achBtnText); ?></span> &rarr;
                </a>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Milestones Section -->
    <section class="milestones-section" style="background-color: #f7f6f3; padding: 80px 0; text-align: center; overflow: hidden;">
        <div class="container">
            <div class="milestones-header" style="margin-bottom: 60px;">
                <span class="section-subtitle" style="color: #e11d48; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 10px;"><?php echo e($milestones_sec['subtitle'] ?? 'CHRONICLES OF PROGRESS'); ?></span>
                <h2 class="section-title" style="color: #0f3a61; font-family: 'Gupter', serif; font-size: 36px; margin: 0;"><?php echo e($milestones_sec['title'] ?? 'Our Milestone Journey'); ?></h2>
            </div>
            
            <div class="timeline-container">
                <div class="timeline-line"></div>
                
                <div class="timeline-items">
                    <?php
                    $milestoneItems = !empty($milestones_sec['items']) && is_array($milestones_sec['items']) ? $milestones_sec['items'] : [
                        ['year' => $milestones_sec['year_1'] ?? '2008', 'desc' => $milestones_sec['desc_1'] ?? 'CBSE Curriculum Launched'],
                        ['year' => $milestones_sec['year_2'] ?? '2016', 'desc' => $milestones_sec['desc_2'] ?? 'PU College & Tech Integration'],
                        ['year' => $milestones_sec['year_3'] ?? '2017', 'desc' => $milestones_sec['desc_3'] ?? "Int'l Student Exchange"],
                        ['year' => $milestones_sec['year_4'] ?? '2018', 'desc' => $milestones_sec['desc_4'] ?? 'Integrated Program'],
                        ['year' => $milestones_sec['year_5'] ?? '2023', 'desc' => $milestones_sec['desc_5'] ?? 'Cambridge Program'],
                        ['year' => $milestones_sec['year_6'] ?? '2025', 'desc' => $milestones_sec['desc_6'] ?? 'Expanding Horizons']
                    ];
                    foreach ($milestoneItems as $mItem):
                    ?>
                    <div class="timeline-item">
                        <div class="timeline-marker">
                            <div class="timeline-dot"></div>
                        </div>
                        <div class="timeline-content-wrapper">
                            <h4 class="timeline-year"><?php echo e($mItem['year']); ?></h4>
                            <p class="timeline-desc"><?php echo e($mItem['desc']); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Showcase Section -->
    <section class="showcase-section">
        <div class="container">
            <div class="showcase-header">
                <span class="section-subtitle"><?php echo e($showcase_sec['subtitle'] ?? 'STUDENT SHOWCASE'); ?></span>
                <h2 class="section-title"><?php echo e($showcase_sec['title'] ?? 'Voices of Accomplishment'); ?></h2>
            </div>
            
            <div class="showcase-grid">
                <?php
                $showcaseStudents = !empty($showcase_sec['students']) && is_array($showcase_sec['students']) ? $showcase_sec['students'] : [
                    ['name' => 'Ananya Sharma', 'role' => 'CBSE SCIENCE TOPPER, 98.4%', 'quote' => 'VYASA gave me the foundation to dream big and achieve bigger.', 'image' => 'Images/Ananya Sharma.webp', 'image_alt' => 'Ananya Sharma - CBSE Science Topper'],
                    ['name' => 'Rahul Menon', 'role' => 'JEE ADVANCED QUALIFIER', 'quote' => 'The mentorship and discipline at VYASA prepared me for every challenge.', 'image' => 'Images/Rahul Menon.webp', 'image_alt' => 'Rahul Menon - JEE Advanced Qualifier'],
                    ['name' => 'Priya Nair', 'role' => 'NATIONAL BASKETBALL CHAMPION', 'quote' => 'At VYASA, I learned that excellence has no boundaries — academics or sports.', 'image' => 'Images/Priya Nair.webp', 'image_alt' => 'Priya Nair - National Basketball Champion']
                ];
                $studentImgs = ['Ananya Sharma.webp', 'Rahul Menon.webp', 'Priya Nair.webp'];
                foreach ($showcaseStudents as $sIdx => $sItem):
                    $fallbackImg = $studentImgs[$sIdx % count($studentImgs)];
                    $sImg = get_img($sItem['image'] ?? null, 'Images/' . $fallbackImg, $sItem['name'] ?? 'Student');
                    $imgPath = asset_url($sImg['src']);
                    $altText = !empty($sImg['alt']) ? $sImg['alt'] : ($sItem['name'] . ' - ' . ($sItem['role'] ?? ($sItem['batch'] ?? '')));
                ?>
                <div class="showcase-card">
                    <img src="<?php echo $imgPath; ?>" alt="<?php echo e($altText); ?>" class="showcase-img" onerror="this.src='https://placehold.co/80x80?text=Student'">
                    <div class="showcase-content">
                        <h4 class="showcase-name"><?php echo e($sItem['name']); ?></h4>
                        <span class="showcase-role"><?php echo e($sItem['role']); ?></span>
                        <p class="showcase-quote">"<?php echo e($sItem['quote']); ?>"</p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Academic Results Section -->
    <section class="academic-results-section reveal reveal-section reveal-up">
        <div class="container">
            <!-- Header Row -->
            <div class="results-header-row">
                <div class="results-title-col reveal reveal-heading reveal-up">
                    <span class="section-subtitle"><?php echo e($academic_results_sec['subtitle'] ?? 'ACADEMIC RESULTS'); ?></span>
                    <h2 class="section-title"><?php echo render_heading_with_breaks($academic_results_sec['title'] ?? 'Board Results.<br>Recognised Excellence.'); ?></h2>
                </div>
                <div class="results-desc-col reveal reveal-heading reveal-up" style="--reveal-delay: 100ms;">
                    <p><?php echo e($academic_results_sec['description'] ?? 'Year after year, VYASA students consistently achieve outstanding results in CBSE Board Examinations, with multiple students scoring above 95% across Science, Commerce, and Humanities streams.'); ?></p>
                </div>
            </div>
            
            <!-- Main Image with Alt Tag -->
            <div class="results-image-wrapper reveal reveal-card reveal-up" style="--reveal-delay: 200ms;">
                <?php $academicResultsImg = get_img($academic_results_sec['image'] ?? null, 'Images/Campus.webp', 'Vyasa Campus and Examination Center'); ?>
                <img src="<?php echo asset_url($academicResultsImg['src']); ?>" alt="<?php echo e($academicResultsImg['alt']); ?>">
            </div>
            
            <!-- Stats Cards Grid -->
            <div class="results-cards-grid">
                <?php
                $resCards = !empty($academic_results_sec['cards']) && is_array($academic_results_sec['cards']) ? $academic_results_sec['cards'] : [
                    ['tag' => 'CBSE BOARD', 'title' => '95%+ Consistent Scores', 'desc' => 'Students at VYASA International School and PU College regularly secure above 95% in CBSE board examinations across Science, Commerce, and Humanities streams, with recognition at state and national levels.'],
                    ['tag' => 'OLYMPIADS & SCIENCE', 'title' => 'National Academic Triumphs', 'desc' => 'Achievements in National Science Olympiad, Mathematics Olympiad, and inter-school science competitions at district, state, and national levels.'],
                    ['tag' => 'SPORTS EXCELLENCE', 'title' => 'Championship Sporting Spirit', 'desc' => 'State and national level achievements in athletics, cricket, basketball, and other sports — nurturing sporting talent alongside academic rigour.']
                ];
                foreach ($resCards as $rIdx => $rc):
                ?>
                <div class="result-stat-card reveal reveal-card reveal-up" style="--reveal-delay: <?php echo (300 + ($rIdx * 100)); ?>ms;">
                    <span class="stat-tag"><?php echo e($rc['tag']); ?></span>
                    <h4 class="stat-title"><?php echo e($rc['title']); ?></h4>
                    <p class="stat-desc"><?php echo e($rc['desc']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <?php
            $resBtnGroup = get_btn($academic_results_sec['button'] ?? null, $academic_results_sec['btn_text'] ?? 'View Full Results', $academic_results_sec['btn_url'] ?? 'results.php');
            $resBtnText = $resBtnGroup['text'];
            $resBtnUrl = $resBtnGroup['link'];
            if (!empty($resBtnText)):
                if (!str_starts_with($resBtnUrl, 'http') && !str_starts_with($resBtnUrl, '#')) {
                    $resBtnUrl = BASE_URL . '/' . ltrim($resBtnUrl, '/');
                }
            ?>
            <div class="section-cta-wrap">
                <a href="<?php echo e($resBtnUrl); ?>" class="btn-cta">
                    <span><?php echo e($resBtnText); ?></span> &rarr;
                </a>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Model United Nations Section -->
    <section class="mun-section reveal reveal-section reveal-up">
        <div class="container">
            <!-- Header Row -->
            <div class="mun-header-row">
                <div class="mun-title-col reveal reveal-heading reveal-up">
                    <span class="section-subtitle"><?php echo e($mun_sec['subtitle'] ?? 'MODEL UNITED NATIONS'); ?></span>
                    <h2 class="section-title"><?php echo render_heading_with_breaks($mun_sec['title'] ?? "Diplomacy.<br>Debate. Leadership."); ?></h2>
                </div>
                <div class="mun-desc-col reveal reveal-heading reveal-up" style="--reveal-delay: 100ms;">
                    <p><?php echo e($mun_sec['description'] ?? 'The VYASA MUN programme cultivates diplomacy, public speaking, and geopolitical awareness in students through structured debate forums and Model United Nations conferences.'); ?></p>
                </div>
            </div>
            
            <!-- Stats Cards Grid -->
            <div class="mun-cards-grid">
                <?php
                $munPillars = !empty($mun_sec['pillars']) && is_array($mun_sec['pillars']) ? $mun_sec['pillars'] : [
                    ['title' => 'Debate & Public Speaking', 'desc' => 'Students develop confident communication, structured argumentation, and the ability to represent diverse global perspectives in structured debate forums.'],
                    ['title' => 'Geopolitical Awareness', 'desc' => 'Through Model United Nations, students engage with international issues, study diplomacy frameworks, and develop an informed global outlook.'],
                    ['title' => 'Model United Nations', 'desc' => "VYASA's MUN chapter gives students the platform to practise diplomacy, negotiate resolutions, and engage with real-world policy challenges at inter-school MUN events."]
                ];
                foreach ($munPillars as $pIdx => $pillar):
                ?>
                <div class="mun-card reveal reveal-card reveal-up" style="--reveal-delay: <?php echo (200 + ($pIdx * 100)); ?>ms;">
                    <div class="mun-card-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                    </div>
                    <h4 class="mun-card-title"><?php echo e($pillar['title']); ?></h4>
                    <p class="mun-card-desc"><?php echo e($pillar['desc']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <?php
            $munBtnGroup = get_btn($mun_sec['button'] ?? null, $mun_sec['btn_text'] ?? 'Explore MUN Program', $mun_sec['btn_url'] ?? 'mun.php');
            $munBtnText = $munBtnGroup['text'];
            $munBtnUrl = $munBtnGroup['link'];
            if (!empty($munBtnText)):
                if (!str_starts_with($munBtnUrl, 'http') && !str_starts_with($munBtnUrl, '#')) {
                    $munBtnUrl = BASE_URL . '/' . ltrim($munBtnUrl, '/');
                }
            ?>
            <div class="section-cta-wrap">
                <a href="<?php echo e($munBtnUrl); ?>" class="btn-cta">
                    <span><?php echo e($munBtnText); ?></span> &rarr;
                </a>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Global Exposure Section -->
    <section class="global-exposure-section reveal reveal-section reveal-up">
        <div class="container">
            <!-- Header Row -->
            <div class="global-header-row">
                <div class="global-title-col reveal reveal-heading reveal-up">
                    <span class="section-subtitle"><?php echo e($global_sec['subtitle'] ?? 'INTERNATIONAL COLLABORATION'); ?></span>
                    <h2 class="section-title"><?php echo render_heading_with_breaks($global_sec['title'] ?? "Global Exposure.<br>Local Roots."); ?></h2>
                </div>
                <div class="global-desc-col reveal reveal-heading reveal-up" style="--reveal-delay: 100ms;">
                    <p><?php echo e($global_sec['description'] ?? "Since 2017, VYASA has facilitated an International Student Exchange Program that broadens students' horizons through cross-cultural academic experiences."); ?></p>
                </div>
            </div>
            
            <!-- Grid Layout -->
            <div class="global-grid">
                <!-- Left Column (Large Card) -->
                <div class="global-card global-card-large reveal reveal-card reveal-left" style="--reveal-delay: 200ms;">
                    <span class="global-tag global-tag-red"><?php echo e($global_sec['large_card_tag'] ?? 'SINCE 2017'); ?></span>
                    <h4 class="global-card-title"><?php echo e($global_sec['large_card_title'] ?? 'International Student Exchange Program'); ?></h4>
                    <p class="global-card-desc"><?php echo e($global_sec['large_card_desc'] ?? 'Launched in 2017, the VYASA International Student Exchange Program connects our students with peers across the globe, fostering cross-cultural understanding, collaborative learning, and global citizenship.'); ?></p>
                    <div class="global-bullets">
                        <?php 
                        $gBullets = !empty($global_sec['bullets']) && is_array($global_sec['bullets']) ? $global_sec['bullets'] : [
                            ['text' => 'Cross-Cultural Learning'],
                            ['text' => 'Global Peer Collaboration'],
                            ['text' => 'Language & Cultural Immersion'],
                            ['text' => 'International Perspectives']
                        ];
                        foreach ($gBullets as $gb):
                        ?>
                        <div class="global-bullet-item"><?php echo e($gb['text']); ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Right Column (Two Stacked Cards) -->
                <div class="global-right-col">
                    <?php 
                    $stackedCards = !empty($global_sec['stacked_cards']) && is_array($global_sec['stacked_cards']) ? $global_sec['stacked_cards'] : [
                        ['tag' => 'CURRICULUM', 'title' => 'Cambridge Program — 2023', 'desc' => 'In 2023, VYASA introduced the Cambridge curriculum framework alongside its established CBSE offerings, giving students access to internationally recognised standards of education and broader global opportunities.'],
                        ['tag' => 'TECHNOLOGY INTEGRATION', 'title' => '5,000 sq. ft. Innovation Lab', 'desc' => 'Introduced in 2016, technology integration at VYASA is anchored by a dedicated 5,000 sq. ft. laboratory space equipped for hands-on STEM exploration, robotics, and digital learning.']
                    ];
                    foreach ($stackedCards as $scIdx => $sc):
                        $cardClass = $scIdx % 2 === 0 ? 'global-card-dark' : 'global-card-light';
                        $tagClass = $scIdx % 2 === 0 ? 'global-tag-gold' : 'global-tag-red';
                    ?>
                    <div class="global-card <?php echo $cardClass; ?> reveal reveal-card reveal-right" style="--reveal-delay: <?php echo (300 + ($scIdx * 100)); ?>ms;">
                        <span class="global-tag <?php echo $tagClass; ?>"><?php echo e($sc['tag']); ?></span>
                        <h4 class="global-card-title"><?php echo e($sc['title']); ?></h4>
                        <p class="global-card-desc"><?php echo e($sc['desc']); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php
            $gBtnGroup = get_btn($global_sec['button'] ?? null, $global_sec['btn_text'] ?? 'Explore Cambridge', $global_sec['btn_url'] ?? 'cambridge-curriculum.php');
            $gBtnText = $gBtnGroup['text'];
            $gBtnUrl = $gBtnGroup['link'];
            if (!empty($gBtnText)):
                if (!str_starts_with($gBtnUrl, 'http') && !str_starts_with($gBtnUrl, '#')) {
                    $gBtnUrl = BASE_URL . '/' . ltrim($gBtnUrl, '/');
                }
            ?>
            <div class="section-cta-wrap">
                <a href="<?php echo e($gBtnUrl); ?>" class="btn-cta">
                    <span><?php echo e($gBtnText); ?></span> &rarr;
                </a>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Coaching Programs Section -->
    <section class="coaching-section reveal reveal-section reveal-up">
        <div class="container">
            <!-- Header Row -->
            <div class="coaching-header-row">
                <div class="coaching-title-col reveal reveal-heading reveal-up">
                    <span class="section-subtitle"><?php echo e($coaching_sec['subtitle'] ?? 'INTEGRATED & COACHING PROGRAMS'); ?></span>
                    <h2 class="section-title"><?php echo render_heading_with_breaks($coaching_sec['title'] ?? "Prepare to Excel.<br>Aim for the Top."); ?></h2>
                </div>
                <div class="coaching-desc-col reveal reveal-heading reveal-up" style="--reveal-delay: 100ms;">
                    <p><?php echo e($coaching_sec['description'] ?? 'VYASA offers structured integrated coaching programs that run alongside the regular curriculum, giving students a decisive edge in major national competitive examinations.'); ?></p>
                </div>
            </div>
            
            <!-- Cards Grid -->
            <div class="coaching-cards-grid">
                <?php
                $coachingPrograms = !empty($coaching_sec['programs']) && is_array($coaching_sec['programs']) ? $coaching_sec['programs'] : [
                    ['title' => 'JEE Main & Advanced', 'desc' => "Comprehensive integrated coaching for Joint Entrance Examination — Main and Advanced — preparing students for India's premier engineering institutions."],
                    ['title' => 'NEET', 'desc' => 'Focused preparation for the National Eligibility cum Entrance Test for aspiring medical and healthcare professionals.'],
                    ['title' => 'CLAT', 'desc' => "Common Law Admission Test preparation for students aspiring to join India's National Law Universities and leading law schools."],
                    ['title' => 'IPMAT', 'desc' => 'Integrated Program in Management Aptitude Test — preparing students for IIM five-year integrated management programs.']
                ];
                $coachingColors = ['icon-blue', 'icon-red', 'icon-gold', 'icon-darkblue', 'icon-orange', 'icon-green'];
                foreach ($coachingPrograms as $cIdx => $prog):
                    $cColor = $coachingColors[$cIdx % count($coachingColors)];
                ?>
                <div class="coaching-card reveal reveal-card reveal-up" style="--reveal-delay: <?php echo (200 + (($cIdx % 3) * 100)); ?>ms;">
                    <div class="coaching-icon-wrapper <?php echo $cColor; ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"></path></svg>
                    </div>
                    <h4 class="coaching-card-title"><?php echo e($prog['title']); ?></h4>
                    <p class="coaching-card-desc"><?php echo e($prog['desc']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <?php
            $coachBtnGroup = get_btn($coaching_sec['button'] ?? null, $coaching_sec['btn_text'] ?? 'Explore Integrated Programs', $coaching_sec['btn_url'] ?? 'integrated-coaching-programs.php');
            $coachBtnText = $coachBtnGroup['text'];
            $coachBtnUrl = $coachBtnGroup['link'];
            if (!empty($coachBtnText)):
                if (!str_starts_with($coachBtnUrl, 'http') && !str_starts_with($coachBtnUrl, '#')) {
                    $coachBtnUrl = BASE_URL . '/' . ltrim($coachBtnUrl, '/');
                }
            ?>
            <div class="section-cta-wrap">
                <a href="<?php echo e($coachBtnUrl); ?>" class="btn-cta">
                    <span><?php echo e($coachBtnText); ?></span> &rarr;
                </a>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Testimonials Section (What Parents & Students Say - Managed via admin/testimonials.php) -->
    <section class="testimonials-home-section">
        <div class="container">
            <div class="testimonials-home-header">
                <h2 class="section-title" style="color: #ffffff;">What Parents & Students Say</h2>
                <p class="section-description" style="color: rgba(255, 255, 255, 0.9);">Real stories from our community about the impact of Vyasa International School.</p>
            </div>
            
            <?php if (!empty($parentTestimonials)): ?>
                <!-- Parent Testimonials -->
                <div class="testimonials-category">
                    <h3 class="category-title">Parent Testimonials</h3>
                    <div class="testimonials-grid">
                        <?php foreach ($parentTestimonials as $t): ?>
                            <div class="testimonial-red-card">
                                <div class="quote-icon">
                                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                                </div>
                                <p class="testimonial-text">"<?php echo e(trim($t['quote'], '"')); ?>"</p>
                                <div class="testimonial-author">
                                    <img src="<?php echo !empty($t['image_path']) ? asset_url($t['image_path']) : BASE_URL . '/Images/vyasa logo.webp'; ?>" alt="<?php echo e($t['author_name']); ?>" class="author-avatar" onerror="this.src='https://placehold.co/50x50/white/002b7f?text=V'">
                                    <div class="author-info">
                                        <span class="author-name"><?php echo e($t['author_name']); ?></span>
                                        <span class="author-subtext"><?php echo e($t['designation'] ?: ($t['relation'] ?? 'Parent')); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($studentTestimonials)): ?>
                <!-- Student Testimonials -->
                <div class="testimonials-category" style="margin-top: 48px;">
                    <h3 class="category-title">Student Testimonials</h3>
                    <div class="testimonials-grid">
                        <?php foreach ($studentTestimonials as $t): ?>
                            <div class="testimonial-red-card">
                                <div class="quote-icon">
                                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                                </div>
                                <p class="testimonial-text">"<?php echo e(trim($t['quote'], '"')); ?>"</p>
                                <div class="testimonial-author">
                                    <img src="<?php echo !empty($t['image_path']) ? asset_url($t['image_path']) : BASE_URL . '/Images/vyasa logo.webp'; ?>" alt="<?php echo e($t['author_name']); ?>" class="author-avatar" onerror="this.src='https://placehold.co/50x50/white/002b7f?text=V'">
                                    <div class="author-info">
                                        <span class="author-name"><?php echo e($t['author_name']); ?></span>
                                        <span class="author-subtext"><?php echo e($t['designation'] ?: ($t['relation'] ?? 'Student')); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($otherTestimonials)): ?>
                <!-- Community / Alumni Testimonials -->
                <div class="testimonials-category" style="margin-top: 48px;">
                    <h3 class="category-title">Community & Alumni Voices</h3>
                    <div class="testimonials-grid">
                        <?php foreach ($otherTestimonials as $t): ?>
                            <div class="testimonial-red-card">
                                <div class="quote-icon">
                                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                                </div>
                                <p class="testimonial-text">"<?php echo e(trim($t['quote'], '"')); ?>"</p>
                                <div class="testimonial-author">
                                    <img src="<?php echo !empty($t['image_path']) ? asset_url($t['image_path']) : BASE_URL . '/Images/vyasa logo.webp'; ?>" alt="<?php echo e($t['author_name']); ?>" class="author-avatar" onerror="this.src='https://placehold.co/50x50/white/002b7f?text=V'">
                                    <div class="author-info">
                                        <span class="author-name"><?php echo e($t['author_name']); ?></span>
                                        <span class="author-subtext"><?php echo e($t['designation'] ?: ($t['relation'] ?? 'Community')); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Resources Section -->
    <section class="resources-section">
        <div class="container">
            <div class="resources-header">
                <span class="section-subtitle"><?php echo e($resources_sec['subtitle'] ?? 'PUBLICATIONS'); ?></span>
                <h2 class="section-title"><?php echo e($resources_sec['title'] ?? 'Monthly Newsletters & Publications'); ?></h2>
                <p class="section-description"><?php echo e($resources_sec['description'] ?? ($resources_sec['desc'] ?? 'Stay updated with monthly student accomplishments, creative portfolios, and curriculum milestones compiled by our academic departments.')); ?></p>
            </div>
            
            <div class="resources-divider"></div>
            
            <div class="resources-controls">
                <div class="resources-filters" id="newsletterFilters">
                    <button class="filter-btn active" data-grade="all">All Grades</button>
                    <button class="filter-btn" data-grade="Grade 1-5">Grade 1-5</button>
                    <button class="filter-btn" data-grade="Grade 6-8">Grade 6-8</button>
                    <button class="filter-btn" data-grade="Grade 9-10">Grade 9-10</button>
                    <button class="filter-btn" data-grade="Grade 11-12">Grade 11-12</button>
                </div>
                <div class="resources-search">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" id="newsletterSearchInput" placeholder="Search newsletters..." autocomplete="off">
                </div>
            </div>
            
            <div class="resources-grid" id="newsletterGrid">
                <?php 
                // Prioritize live database resources uploaded via admin panel
                $displayResources = !empty($liveResources) ? $liveResources : [
                    [
                        'title' => 'The Pragnya Bulletin',
                        'grade_level' => 'Grade 11-12',
                        'publish_date' => '2026-02-01',
                        'description' => 'Focusing on senior research highlights, prep schedules, and career-counselling symposiums.',
                        'thumbnail_path' => 'Images/The Pragnya Bulletin.webp',
                        'file_path' => 'uploads/resources/the-pragnya-bulletin.pdf'
                    ],
                    [
                        'title' => 'Vyasa Chronicles',
                        'grade_level' => 'Grade 9-10',
                        'publish_date' => '2026-01-01',
                        'description' => 'A special edition dedicated to district sports accolades and science exhibition projects.',
                        'thumbnail_path' => 'Images/Vyasa Chronicles.webp',
                        'file_path' => 'uploads/resources/vyasa-chronicles.pdf'
                    ],
                    [
                        'title' => 'Creative Minds',
                        'grade_level' => 'Grade 6-8',
                        'publish_date' => '2025-12-01',
                        'description' => 'Discover our middle school\'s winter theater festival highlights and modern math labs overview.',
                        'thumbnail_path' => 'Images/Creative Minds.webp',
                        'file_path' => 'uploads/resources/creative-minds.pdf'
                    ],
                    [
                        'title' => 'The Little Vyasan',
                        'grade_level' => 'Grade 1-5',
                        'publish_date' => '2025-11-01',
                        'description' => 'Visual storytelling, early literacy achievements, and field trips to the Nehru Planetarium.',
                        'thumbnail_path' => 'Images/The Little Vyasan.webp',
                        'file_path' => 'uploads/resources/the-little-vyasan.pdf'
                    ]
                ];

                $peDownloadsByTitle = [];
                $peDownloadsList = !empty($resources_sec['downloads']) && is_array($resources_sec['downloads']) ? array_values($resources_sec['downloads']) : [];
                foreach ($peDownloadsList as $peItem) {
                    if (!empty($peItem['title'])) {
                        $peDownloadsByTitle[strtolower(trim($peItem['title']))] = $peItem;
                    }
                }

                foreach ($displayResources as $dIdx => $dItem):
                    $dThumbSrc = !empty($dItem['thumbnail_path']) ? $dItem['thumbnail_path'] : 'Images/The Pragnya Bulletin.webp';
                    $dGrade = $dItem['grade_level'] ?: 'All Grades';
                    $dDateStr = !empty($dItem['publish_date']) ? date('F Y', strtotime($dItem['publish_date'])) : '';
                    $dId = !empty($dItem['id']) ? (int)$dItem['id'] : 0;
                    $dFile = !empty($dItem['file_path']) ? $dItem['file_path'] : '';

                    // Allow Page Editor document upload or Drive URL override for matching card
                    $peMatch = $peDownloadsByTitle[strtolower(trim($dItem['title'] ?? ''))] ?? ($peDownloadsList[$dIdx] ?? null);
                    $peLink = trim((string)($peMatch['button']['link'] ?? ''));
                    if ($peLink !== '' && $peLink !== '#' && $peLink !== 'resources.php') {
                        if (preg_match('#^https?://#i', $peLink)) {
                            $downloadUrl = $peLink;
                        } else {
                            $downloadUrl = BASE_URL . '/download.php?file=' . urlencode($peLink);
                        }
                    } elseif ($dFile !== '' && preg_match('#^https?://#i', $dFile)) {
                        $downloadUrl = $dFile;
                    } else {
                        $downloadUrl = $dId > 0 ? (BASE_URL . '/download.php?id=' . $dId . '&type=resource') : (!empty($dFile) ? (BASE_URL . '/download.php?file=' . urlencode($dFile) . '&type=resource') : '#');
                    }
                ?>
                <div class="resource-card" data-grade="<?php echo e($dGrade); ?>" data-title="<?php echo e(strtolower($dItem['title'])); ?>" data-desc="<?php echo e(strtolower($dItem['description'] ?? '')); ?>">
                    <div class="resource-img-wrapper">
                        <img src="<?php echo asset_url($dThumbSrc); ?>" alt="<?php echo e($dItem['title']); ?>" class="resource-img">
                    </div>
                    <div class="resource-content">
                        <div class="resource-meta">
                            <span class="grade-badge"><?php echo e(strtoupper($dGrade)); ?></span>
                            <?php if ($dDateStr): ?>
                                <span class="resource-date"><?php echo e($dDateStr); ?></span>
                            <?php endif; ?>
                        </div>
                        <h4 class="resource-title"><?php echo e($dItem['title']); ?></h4>
                        <?php if (!empty($dItem['description'])): ?>
                            <p class="resource-desc"><?php echo e($dItem['description']); ?></p>
                        <?php endif; ?>
                        <a href="<?php echo e($downloadUrl); ?>" class="btn-download" download title="Download <?php echo e($dItem['title']); ?>">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                            Download PDF
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
                <div id="noNewslettersMsg" style="display:none; text-align:center; padding:40px 20px; grid-column:1/-1; color:#64748b; font-size:15px; font-weight:500;">
                    No publications found matching your search.
                </div>
            </div>
        </div>
    </section>

    

    <!-- Notice Board Section -->
    <section class="notice-section">
        <div class="container">
            <div class="notice-header">
                <span class="section-subtitle">NOTICE BOARD</span>
                <h2 class="section-title">Circulars & Calendar</h2>
                <p class="section-description">Access vital daily directives, examinations guidelines, uniform revisions, and the interactive school activities planner.</p>
            </div>
            
            <div class="notice-grid">
                <!-- Left Column -->
                <div class="announcements-col">
                    <div class="announcements-header">
                        <h3 class="col-title">Recent Announcements</h3>
                        <div class="notice-filters" id="circularFilters">
                            <button class="filter-btn active" data-cat="all">All</button>
                            <button class="filter-btn" data-cat="primary">Primary</button>
                            <button class="filter-btn" data-cat="middle">Middle</button>
                            <button class="filter-btn" data-cat="high">High</button>
                        </div>
                    </div>
                    
                    <div class="announcements-list" id="circularsList">
                        <?php 
                        $displayCirculars = !empty($recentCirculars) ? $recentCirculars : [];
                        $circColors = ['bg-red', 'bg-blue'];
                        $circIdx = 0;
                        foreach ($displayCirculars as $c): 
                            $cDate = !empty($c['start_date']) ? strtotime($c['start_date']) : strtotime($c['created_at']);
                            $day = date('d', $cDate);
                            $month = strtoupper(date('M', $cDate));
                            $colorClass = $circColors[$circIdx % 2];
                            $circIdx++;
                            $cat = strtolower(trim($c['category'] ?? 'all'));
                            $cId = !empty($c['id']) ? (int)$c['id'] : 0;
                            $cFile = !empty($c['file_path']) ? $c['file_path'] : '';
                            $circDownloadUrl = $cId > 0 ? (BASE_URL . '/download.php?id=' . $cId . '&type=circular') : (!empty($cFile) ? (BASE_URL . '/download.php?file=' . urlencode($cFile) . '&type=circular') : (!empty($c['button_url']) ? $c['button_url'] : '#'));
                            $targetText = !empty($c['description']) ? $c['description'] : ('Target: ' . ($c['category'] === 'All' ? 'All Classes' : ($c['category'] ?: 'All Classes')));
                            if (!str_starts_with(strtolower($targetText), 'target:')) {
                                $targetText = 'Target: ' . $targetText;
                            }
                        ?>
                        <div class="announcement-item" data-cat="<?php echo e($cat); ?>" data-title="<?php echo e(strtolower($c['title'])); ?>">
                            <div class="date-box <?php echo $colorClass; ?>">
                                <span class="date-day"><?php echo e($day); ?></span>
                                <span class="date-month"><?php echo e($month); ?></span>
                            </div>
                            <div class="announcement-content">
                                <h4 class="announcement-title"><?php echo e($c['title']); ?></h4>
                                <span class="announcement-target"><?php echo e($targetText); ?></span>
                            </div>
                            <a href="<?php echo e($circDownloadUrl); ?>" class="download-icon" download title="Download Circular / PDF">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                            </a>
                        </div>
                        <?php endforeach; ?>
                        <div id="noCircularsMsg" style="display:none; text-align:center; padding:30px 15px; color:#64748b; font-size:14px; font-weight:500;">
                            No circulars found in this category.
                        </div>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="calendar-col">
                    <div class="calendar-box">
                        <div class="calendar-header">
                            <h3 class="col-title">Academic Calendar</h3>
                            <span class="calendar-month">March 2026</span>
                        </div>
                        
                        <div class="calendar-list">
                            <!-- Event 1 -->
                            <div class="calendar-item">
                                <div class="cal-date">
                                    <span class="cal-day color-blue">05</span>
                                    <span class="cal-month">MAR</span>
                                </div>
                                <div class="cal-content">
                                    <h4 class="cal-title">National Science Day Exhibit</h4>
                                    <p class="cal-desc">A creative science fair featuring working prototypes and model displays in the Central Atrium.</p>
                                </div>
                            </div>
                            
                            <!-- Event 2 -->
                            <div class="calendar-item highlighted">
                                <div class="cal-date">
                                    <span class="cal-day color-red">15</span>
                                    <span class="cal-month">MAR</span>
                                </div>
                                <div class="cal-content">
                                    <h4 class="cal-title">Vyasa Annual Day Celebration</h4>
                                    <p class="cal-desc">Our premium annual drama, vocal performances and achievements recognition awards.</p>
                                </div>
                            </div>
                            
                            <!-- Event 3 -->
                            <div class="calendar-item">
                                <div class="cal-date">
                                    <span class="cal-day color-blue">20</span>
                                    <span class="cal-month">MAR</span>
                                </div>
                                <div class="cal-content">
                                    <h4 class="cal-title">Pre-Board Mock Examinations</h4>
                                    <p class="cal-desc">Full-scale CBSE format evaluation practice for secondary classes.</p>
                                </div>
                            </div>
                            
                            <!-- Event 4 -->
                            <div class="calendar-item">
                                <div class="cal-date">
                                    <span class="cal-day color-blue">28</span>
                                    <span class="cal-month">MAR</span>
                                </div>
                                <div class="cal-content">
                                    <h4 class="cal-title">Parent-Teacher Conference (PTC)</h4>
                                    <p class="cal-desc">Individual feedback session and academic mapping report reviews.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section class="events-section">
        <div class="container">
            <div class="events-header">
                <div class="events-title-col">
                    <span class="section-subtitle"><?php echo e($events_highlight_sec['subtitle'] ?? 'CHRONICLE TIMELINE'); ?></span>
                    <h2 class="section-title"><?php echo e($events_highlight_sec['title'] ?? 'Highlight Events'); ?></h2>
                </div>
                <div class="events-desc-col">
                    <p class="section-description"><?php echo e($events_highlight_sec['description'] ?? 'Nurturing expression and competitive brilliance. Participate in our diverse lineup of flagship campus events.'); ?></p>
                </div>
            </div>
            
            <div class="events-grid">
                <?php
                $eventsList = !empty($events_highlight_sec['events']) && is_array($events_highlight_sec['events']) ? $events_highlight_sec['events'] : [
                    ['category' => 'Creative Arts', 'date' => 'April 08', 'title' => 'Grand Cultural Fest', 'desc' => 'A premium annual showcasing of classical dance, multi-voice orchestral performances, and drama.', 'location' => 'Central Amphitheater'],
                    ['category' => 'Science & STEM', 'date' => 'April 18', 'title' => 'Science Exhibition', 'desc' => 'Interactive student-designed automation modules, environment solutions, and live robotics demonstrations.', 'location' => 'State-of-the-Art Labs'],
                    ['category' => 'Sports & Health', 'date' => 'May 02', 'title' => 'Annual Sports Meet', 'desc' => 'Championship track events, inter-house relay selections, and classical yoga demonstrations.', 'location' => 'VIG Main Sports Ground'],
                    ['category' => 'Intellectual', 'date' => 'May 12', 'title' => 'Inter-School Debate', 'desc' => 'A prestigious assembly of young minds evaluating contemporary tech and societal topics.', 'location' => 'Vyasa Conference Hall']
                ];
                foreach ($eventsList as $ev):
                ?>
                <div class="event-card">
                    <div class="event-card-top">
                        <span class="event-category"><?php echo e($ev['category'] ?? 'Event'); ?></span>
                        <span class="event-date"><?php echo e($ev['date'] ?? ''); ?></span>
                    </div>
                    
                    <div class="event-timeline-container">
                        <div class="event-card-divider"></div>
                        <div class="event-timeline-marker">
                            <div class="event-timeline-dot"></div>
                        </div>
                    </div>
                    
                    <h4 class="event-title"><?php echo e($ev['title'] ?? ''); ?></h4>
                    <p class="event-desc"><?php echo e($ev['desc'] ?? ''); ?></p>
                    
                    <div class="event-footer-divider"></div>
                    
                    <div class="event-location">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#d4a373" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span><?php echo e($ev['location'] ?? 'Campus Venue'); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Academics Section -->
    <section class="academics-section">
        <div class="container">
            <div class="academics-header">
                <div class="academics-title-col">
                    <span class="section-subtitle"><?php echo e($academics_sec['subtitle'] ?? 'ACADEMICS'); ?></span>
                    <h2 class="academics-title"><?php echo render_heading_with_breaks($academics_sec['title'] ?? 'Every Learner.<br>Every Stage.<br>Every Future.'); ?></h2>
                </div>
                <div class="academics-desc-col">
                    <p class="academics-description"><?php echo e($academics_sec['description'] ?? 'VYASA provides a seamless academic journey from foundational education to higher secondary, focusing on excellence, innovation, and holistic development. Our carefully designed curriculum nurtures intellectual curiosity while building the skills students need for a rapidly evolving world.'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- OLD SECTIONS HIDDEN -->
    <div style="display: none;">
    <!-- Kindergarden Section -->
    <section class="academic-stage section-white">
        <div class="container">
            <div class="stage-grid">
                <!-- Image Column -->
                <div class="stage-img-col">
                    <div class="stage-img-wrapper">
                        <img src="<?php echo BASE_URL; ?>/Images/Kindergarden.webp" alt="Kindergarden" class="stage-img">
                    </div>
                </div>
                <!-- Content Column -->
                <div class="stage-content-col">
                    <span class="stage-subtitle">CURIOSITY BEGINS HERE</span>
                    <h3 class="stage-title">Kindergarden</h3>
                    <p class="stage-desc">Our Kindergarten programme creates a joyful learning environment where young minds explore, discover, and grow. Through play-based learning, creative activities, and gentle academic foundations, we nurture each child's natural curiosity and love for learning.</p>
                    
                    <div class="stage-features">
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Play-Based Learning</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Creative Expression</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Social &amp; Emotional Development</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Early Literacy &amp; Numeracy</span>
                        </div>
                    </div>
                    
                    <div class="stage-highlight">
                        <p>Student-Centred Learning — Every child learns at their own pace with personalised attention from trained educators.</p>
                    </div>
                    
                    <a href="#" class="btn-outline">
                        Explore Curriculum
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Primary School Section -->
    <section class="academic-stage section-beige">
        <div class="container">
            <div class="stage-grid stage-reverse">
                <!-- Content Column -->
                <div class="stage-content-col">
                    <span class="stage-subtitle">BUILDING STRONG FOUNDATIONS</span>
                    <h3 class="stage-title">Primary School</h3>
                    <p class="stage-desc">The Primary School at VYASA builds strong academic foundations through a CBSE-aligned curriculum that balances rigour with creativity. Students develop critical thinking, communication skills, and a deep understanding of core subjects.</p>
                    
                    <div class="stage-features">
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">CBSE Curriculum Excellence</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Integrated Technology Learning</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Activity-Based Pedagogy</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Language &amp; Communication Skills</span>
                        </div>
                    </div>
                    
                    <div class="stage-highlight">
                        <p>Experienced Faculty — Our dedicated teachers bring decades of expertise and a passion for nurturing young learners.</p>
                    </div>
                    
                    <a href="#" class="btn-outline">
                        Explore Curriculum
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>
                <!-- Image Column -->
                <div class="stage-img-col">
                    <div class="stage-img-wrapper">
                        <img src="<?php echo BASE_URL; ?>/Images/Primary School.webp" alt="Primary School" class="stage-img">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Middle School Section -->
    <section class="academic-stage section-white">
        <div class="container">
            <div class="stage-grid">
                <!-- Image Column -->
                <div class="stage-img-col">
                    <div class="stage-img-wrapper">
                        <img src="<?php echo BASE_URL; ?>/Images/Middle School.webp" alt="Middle School" class="stage-img">
                    </div>
                </div>
                <!-- Content Column -->
                <div class="stage-content-col">
                    <span class="stage-subtitle">DISCOVERING POTENTIAL</span>
                    <h3 class="stage-title">Middle School</h3>
                    <p class="stage-desc">Middle School at VYASA is where academic exploration deepens. Students engage with advanced concepts in Science, Mathematics, Social Studies, and Languages while developing research skills, teamwork, and leadership qualities.</p>
                    
                    <div class="stage-features">
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Advanced Science &amp; Mathematics</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Research &amp; Project-Based Learning</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Leadership Development</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Inter-School Competitions</span>
                        </div>
                    </div>
                    
                    <div class="stage-highlight">
                        <p>Future-Ready Curriculum — Our curriculum integrates 21st-century skills including digital literacy, critical analysis, and collaborative problem-solving.</p>
                    </div>
                    
                    <a href="#" class="btn-outline">
                        Explore Curriculum
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- High School Section -->
    <section class="academic-stage section-beige">
        <div class="container">
            <div class="stage-grid stage-reverse">
                <!-- Content Column -->
                <div class="stage-content-col">
                    <span class="stage-subtitle">PREPARING FUTURE LEADERS</span>
                    <h3 class="stage-title">High School</h3>
                    <p class="stage-desc">VYASA High School prepares students for Board Examinations and beyond. With focused academic preparation, personalised mentoring, and a strong emphasis on conceptual clarity, students consistently achieve outstanding CBSE results.</p>
                    
                    <div class="stage-features">
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">CBSE Board Exam Excellence</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Personalised Academic Mentoring</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Competitive Exam Foundation</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Holistic Skill Development</span>
                        </div>
                    </div>
                    
                    <div class="stage-highlight">
                        <p>Personalised Guidance — Dedicated academic counsellors help each student identify strengths and plan their path to success.</p>
                    </div>
                    
                    <a href="#" class="btn-outline">
                        Explore Curriculum
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>
                <!-- Image Column -->
                <div class="stage-img-col">
                    <div class="stage-img-wrapper">
                        <img src="<?php echo BASE_URL; ?>/Images/High School.webp" alt="High School" class="stage-img">
                    </div>
                </div>
            </div>
        </div>
    </section>

    </div>
    <!-- END OF HIDDEN OLD SECTIONS -->

    <!-- Academic Stages (Dynamic Repeater) -->
    <?php
    $stagesList = !empty($academics_sec['stages']) && is_array($academics_sec['stages']) ? $academics_sec['stages'] : [
        [
            'stage_subtitle' => 'NATIONAL EXCELLENCE',
            'stage_title' => 'CBSE Curriculum',
            'stage_desc' => 'Our CBSE curriculum provides a robust educational foundation tailored to national standards. Emphasizing conceptual clarity, holistic development, and competitive readiness, we prepare students for academic excellence and future success.',
            'stage_highlight' => 'Fostering Global Citizens — Empowering students to excel anywhere in the world.',
            'image' => 'Images/CBSE.webp',
            'button' => ['text' => 'Explore CBSE', 'link' => 'cbse-curriculum.php']
        ],
        [
            'stage_subtitle' => 'INTERNATIONAL BACCALAUREATE',
            'stage_title' => 'Cambridge Curriculum',
            'stage_desc' => 'Following the prestigious Cambridge Assessment International Education curriculum, this section focuses on deep subject knowledge, conceptual understanding, and higher-order thinking skills to prepare students for top universities worldwide.',
            'stage_highlight' => 'International Standards — Nurturing inquiring, knowledgeable, and caring young people.',
            'image' => 'Images/Cambridge.webp',
            'button' => ['text' => 'Explore Cambridge', 'link' => 'cambridge-curriculum.php']
        ]
    ];

    foreach ($stagesList as $stIdx => $stage):
        $stImgRaw = $stage['image'] ?? null;
        $fallbackStageImg = ($stIdx % 2 === 0 ? 'Images/CBSE.webp' : 'Images/Cambridge.webp');
        $stImg = get_img($stImgRaw, $fallbackStageImg, $stage['stage_title'] ?? 'Curriculum Stage');
        $stBtn = get_btn($stage['button'] ?? null, 'Explore Curriculum', 'cbse-curriculum.php');
        $isReverse = ($stIdx % 2 === 1);
        $bgClass = ($stIdx % 2 === 0 ? 'section-white' : 'section-beige');
        $stBtnUrl = str_ireplace('.html', '.php', $stBtn['link']);
        if (!str_starts_with($stBtnUrl, 'http') && !str_starts_with($stBtnUrl, '#')) {
            $stBtnUrl = BASE_URL . '/' . ltrim($stBtnUrl, '/');
        }
    ?>
    <section class="academic-stage <?php echo $bgClass; ?>">
        <div class="container">
            <div class="stage-grid <?php echo $isReverse ? 'stage-reverse' : ''; ?>">
                <div class="stage-img-col">
                    <div class="stage-img-wrapper">
                        <img src="<?php echo asset_url($stImg['src']); ?>" alt="<?php echo e($stImg['alt']); ?>" class="stage-img" onerror="this.onerror=null; this.src='<?php echo asset_url('Images/Primary School.webp'); ?>';">
                    </div>
                </div>
                <div class="stage-content-col">
                    <span class="stage-subtitle"><?php echo e($stage['stage_subtitle'] ?? ''); ?></span>
                    <h3 class="stage-title"><?php echo e($stage['stage_title'] ?? ''); ?></h3>
                    <p class="stage-desc"><?php echo e($stage['stage_desc'] ?? ''); ?></p>
                    
                    <?php if (!empty($stage['stage_highlight'])): ?>
                    <div class="stage-highlight">
                        <p><?php echo e($stage['stage_highlight']); ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($stBtn['text'])): ?>
                    <a href="<?php echo e($stBtnUrl); ?>" class="btn-outline">
                        <?php echo e($stBtn['text']); ?>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endforeach; ?>

    <!-- CTA Banner Section
    <section class="cta-banner-section">
        <div class="container">
            <div class="cta-banner">
                <div class="cta-content">
                    <h2 class="cta-title">Join the VYASA Legacy</h2>
                    <p class="cta-desc">Admissions for the 2026-27 academic session are now open across all institutions.</p>
                </div>
                <div class="cta-action">
                    <a href="#" class="btn-cta">Enquire Now</a>
                </div>
            </div>
        </div>
    </section> -->

    <!-- Science Stream Section
    <section class="academic-stage section-white">
        <div class="container">
            <div class="stage-grid">
               
                <div class="stage-img-col">
                    <div class="stage-img-wrapper">
                        <img src="<?php echo BASE_URL; ?>/Images/Science Stream.webp" alt="Science Stream" class="stage-img">
                    </div>
                </div>
                
                <div class="stage-content-col">
                    <span class="stage-subtitle">INNOVATION MEETS EXCELLENCE</span>
                    <h3 class="stage-title">Science Stream</h3>
                    <p class="stage-desc">The Science Stream at VYASA PU College offers rigorous preparation in Physics, Chemistry, Mathematics, and Biology. With state-of-the-art laboratories, experienced faculty, and a curriculum designed for competitive exam success, students are prepared for engineering, medicine, and pure sciences.</p>
                    
                    <div class="stage-features">
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Physics, Chemistry, Mathematics &amp; Biology</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">State-of-the-Art Laboratories</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">JEE &amp; NEET Preparation</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Research &amp; Innovation Projects</span>
                        </div>
                    </div>
                    
                    <div class="stage-highlight">
                        <p>Innovation &amp; Technology — Advanced laboratory infrastructure and hands-on experimental learning prepare students for careers in science and technology.</p>
                    </div>
                    
                    <a href="#" class="btn-outline">
                        Explore Curriculum
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>
            </div>
        </div>
    </section> -->

    <!-- Commerce Stream Section
    <section class="academic-stage section-beige">
        <div class="container">
            <div class="stage-grid stage-reverse">
                
                <div class="stage-content-col">
                    <span class="stage-subtitle">SHAPING TOMORROW'S ENTREPRENEURS</span>
                    <h3 class="stage-title">Commerce Stream</h3>
                    <p class="stage-desc">The Commerce Stream develops business acumen, financial literacy, and entrepreneurial thinking. Students study Accountancy, Business Studies, Economics, and elective subjects with practical exposure to real-world business scenarios and professional skill development.</p>
                    
                    <div class="stage-features">
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Accountancy &amp; Business Studies</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Economics &amp; Financial Literacy</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">Entrepreneurship Development</span>
                        </div>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">CA &amp; Management Entrance Prep</span>
                        </div>
                    </div>
                    
                    <div class="stage-highlight">
                        <p>Industry Exposure — Guest lectures from industry professionals, business case studies, and entrepreneurship workshops connect classroom learning to real-world business.</p>
                    </div>
                    
                    <a href="#" class="btn-outline">
                        Explore Curriculum
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>
                
                <div class="stage-img-col">
                    <div class="stage-img-wrapper">
                        <img src="<?php echo BASE_URL; ?>/Images/Commerce Stream.webp" alt="Commerce Stream" class="stage-img">
                    </div>
                </div>
            </div>
        </div>
    </section>
     -->
    <!-- CTA Banner Section -->
    <?php
    $journeyTitle = $journey_cta_sec['title'] ?? 'Begin Your Academic Journey at VYASA';
    $journeyDesc = $journey_cta_sec['description'] ?? 'Admissions for the 2025-26 academic session are now open across all programmes.';
    $journeyBtn1 = get_btn($journey_cta_sec['primary_button'] ?? null, 'Apply Now', 'admissions.php');
    $journeyBtn2 = get_btn($journey_cta_sec['secondary_button'] ?? null, 'Download Prospectus', 'download.php?id=1&type=resource');
    ?>
    <section class="cta-banner-section">
        <div class="container">
            <div class="cta-banner">
                <div class="cta-content">
                    <h2 class="cta-title"><?php echo e($journeyTitle); ?></h2>
                    <p class="cta-desc"><?php echo e($journeyDesc); ?></p>
                </div>
                <div class="cta-actions">
                    <a href="<?php echo asset_url($journeyBtn1['link']); ?>" class="btn-cta"><?php echo e($journeyBtn1['text']); ?></a>
                    <a href="<?php echo asset_url($journeyBtn2['link']); ?>" class="btn-cta-outline" download><?php echo e($journeyBtn2['text']); ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Co-Curricular Section -->
    <?php
    $getClubIconSvg = function(string $icon): string {
        return match (strtolower(trim($icon))) {
            'robotics', 'robot', 'chip' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d4a373" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="14" x2="23" y2="14"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="14" x2="4" y2="14"></line></svg>',
            'debate', 'mun', 'users' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d4a373" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
            'art', 'craft', 'palette' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d4a373" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>',
            'music', 'dance' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d4a373" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"></path><circle cx="6" cy="18" r="3"></circle><circle cx="18" cy="16" r="3"></circle></svg>',
            'sports', 'athletics', 'medal' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d4a373" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>',
            'eco', 'nature', 'leaf' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d4a373" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path></svg>',
            'literary', 'book', 'reading' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d4a373" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>',
            default => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d4a373" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>'
        };
    };
    $clubsList = !empty($cocurricular_sec['clubs']) && is_array($cocurricular_sec['clubs']) ? $cocurricular_sec['clubs'] : [
        ['title' => 'Robotics Club', 'stats' => '120+ Active', 'desc' => 'Building, programming, and competing with global robotic kits.', 'icon' => 'robotics'],
        ['title' => 'Debate & MUN', 'stats' => '85+ Active', 'desc' => 'Cultivating diplomacy, public speaking, and geopolitical awareness.', 'icon' => 'debate'],
        ['title' => 'Art & Craft', 'stats' => '140+ Active', 'desc' => 'Exploring pottery, clay sculpting, classical canvas painting.', 'icon' => 'art'],
        ['title' => 'Music & Dance', 'stats' => '200+ Active', 'desc' => 'Orchestrating classical fusion bands and theatrical choreography.', 'icon' => 'music'],
        ['title' => 'Sports Academy', 'stats' => '180+ Active', 'desc' => 'Rigorous physical regimen in basketball, tennis, and athletics.', 'icon' => 'sports'],
        ['title' => 'Eco Club', 'stats' => '60+ Active', 'desc' => 'Leading campus sustainability, gardening, and solar drives.', 'icon' => 'eco'],
        ['title' => 'Literary Club', 'stats' => '75+ Active', 'desc' => 'Fostering journalism, anthology writing, and creative essays.', 'icon' => 'literary'],
        ['title' => 'Science Club', 'stats' => '110+ Active', 'desc' => 'Hands-on chemical models, weather charting, and STEM fests.', 'icon' => 'science']
    ];
    ?>
    <section class="co-curricular-section">
        <div class="container">
            <div class="co-curricular-header">
                <span class="section-subtitle"><?php echo e($cocurricular_sec['subtitle'] ?? 'CO-CURRICULAR LIFE'); ?></span>
                <h2 class="section-title"><?php echo e($cocurricular_sec['title'] ?? 'Clubs & Beyond Academics'); ?></h2>
                <p class="section-description"><?php echo e($cocurricular_sec['description'] ?? 'True excellence is nurtured outside the classroom. Our dynamic clubs and communities enable students to experiment with emerging technology, participate in international debates, and champion environmental change.'); ?></p>
            </div>
            
            <div class="clubs-grid">
                <?php foreach ($clubsList as $cl): ?>
                <div class="club-card">
                    <div class="club-card-top">
                        <div class="club-icon">
                            <?php echo $getClubIconSvg($cl['icon'] ?? 'robotics'); ?>
                        </div>
                        <span class="club-stats"><?php echo e($cl['stats'] ?? ''); ?></span>
                    </div>
                    <h4 class="club-title"><?php echo e($cl['title'] ?? ''); ?></h4>
                    <p class="club-desc"><?php echo e($cl['desc'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Educators Section -->
    <section class="educators-section section-white">
        <div class="container">
            <div class="educators-header">
                <span class="section-subtitle">MEET OUR EDUCATORS</span>
                <h2 class="section-title">The People Who Shape Every Success Story.</h2>
                <p class="section-description">Behind every achievement at VYASA stands a dedicated team of educators — experienced mentors committed to academic excellence, innovation, student wellbeing, and holistic development.</p>
            </div>
            
            <div class="educator-grid">
                <!-- Image Column -->
                <div class="educator-img-col">
                    <img src="<?php echo BASE_URL; ?>/Images/Ms. Revathi Raju.webp" alt="Ms. Revathi Raju" class="educator-img">
                </div>
                <!-- Content Column -->
                <div class="educator-content-col">
                    <h3 class="educator-name">Ms. Revathi Raju</h3>
                    <span class="educator-role">MANAGING DIRECTOR, VYASA GROUP OF INSTITUTIONS</span>
                    
                    <blockquote class="educator-quote">
                        "Education is not merely about imparting knowledge — it is about inspiring a lifelong love for learning and empowering every student to realise their unique potential."
                    </blockquote>
                    
                    <p class="educator-bio">
                        With over 25 years of experience in educational leadership, Dr. Kumar has been instrumental in establishing VYASA as a centre of academic excellence. His vision for holistic education integrates rigorous academics with character development, ensuring every student graduates as a confident, compassionate, and capable individual.
                    </p>
                    
                    <a href="<?php echo BASE_URL; ?>/about-us.php#management" class="btn-outline">
                        Meet Our Faculty
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Academic Leadership Section -->
    <section class="leadership-section section-beige">
        <div class="container">
            <div class="leadership-header">
                <span class="section-subtitle"><?php echo e($gov_lead_sec['subtitle'] ?? 'GOVERNANCE & STRATEGY'); ?></span>
                <h2 class="section-title"><?php echo e($gov_lead_sec['title'] ?? 'Academic Leadership'); ?></h2>
            </div>
            
            <div class="leadership-grid">
                <?php
                $govMembers = !empty($gov_lead_sec['members']) && is_array($gov_lead_sec['members']) ? $gov_lead_sec['members'] : [
                    ['name' => 'Dr. Meera Sundaram', 'role' => 'ACADEMIC DIRECTOR', 'desc' => 'Curriculum design specialist with 20 years of experience shaping innovative learning programmes across CBSE and international frameworks.', 'image' => ['src' => 'Images/ACADEMIC DIRECTOR.webp', 'alt' => 'Dr. Meera Sundaram']],
                    ['name' => 'Sri. Vishwanath Hegde', 'role' => 'CHAIRPERSON, VYASA TRUST', 'desc' => "Founding visionary whose commitment to accessible, quality education has guided VYASA's growth from a single school to a comprehensive educational group.", 'image' => ['src' => 'Images/CHAIRPERSON.webp', 'alt' => 'Sri. Vishwanath Hegde']],
                    ['name' => 'Mrs. Lakshmi Narayan', 'role' => 'VICE PRINCIPAL', 'desc' => 'Passionate educator driving academic innovation, teacher development, and student mentoring programmes across all VYASA institutions.', 'image' => ['src' => 'Images/VICE PRINCIPAL.webp', 'alt' => 'Mrs. Lakshmi Narayan']]
                ];
                foreach ($govMembers as $m):
                    $mImgGroup = get_img($m['image'] ?? null, 'Images/ACADEMIC DIRECTOR.webp', $m['name'] ?? 'Leader');
                    $mImg = asset_url($mImgGroup['src']);
                    $mAlt = !empty($mImgGroup['alt']) ? $mImgGroup['alt'] : ($m['name'] ?? 'Leader');
                ?>
                <div class="leadership-card">
                    <img src="<?php echo $mImg; ?>" alt="<?php echo e($mAlt); ?>" class="leadership-img" onerror="this.src='https://placehold.co/400x480?text=Leader'">
                    <h3 class="leadership-name"><?php echo e($m['name'] ?? ''); ?></h3>
                    <span class="leadership-role"><?php echo e($m['role'] ?? ''); ?></span>
                    <p class="leadership-desc"><?php echo e($m['desc'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
   
    <!-- Draft Leadership & Faculty Panels Wrapper / Advisory Panel -->
    <section class="leadership-panels-wrapper section-beige" style="background-color: #f9fafb; padding-top: 80px; padding-bottom: 40px;">
        <div class="container">
            <div class="panels-main-header" style="text-align: left; margin-bottom: 60px; border-bottom: 1px solid #e5e7eb; padding-bottom: 40px;">
                <span class="section-subtitle" style="color: #e11d48; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 10px;"><?php echo e($advisory_sec['wrapper_subtitle'] ?? 'DRAFT LEADERSHIP PANELS'); ?></span>
                <h2 class="section-title" style="font-size: 42px; margin-bottom: 15px;"><?php echo e($advisory_sec['wrapper_title'] ?? 'Draft Leadership & Faculty Panels'); ?></h2>
                <p class="section-description" style="text-align: left; max-width: 100%; margin: 0;"><?php echo e($advisory_sec['wrapper_description'] ?? 'Placeholder content for Advisory Panel members, Management Panel members, principals and their achievements, and IIT Faculty details. Replace all names, roles, bios, and achievements with final approved content.'); ?></p>
            </div>
            
            <!-- Advisory Panel Section -->
            <div class="leadership-header" style="text-align: left; max-width: 100%; margin-bottom: 40px;">
                <h2 class="section-title" style="font-size: 28px;"><?php echo e($advisory_sec['title'] ?? 'Advisory Panel'); ?></h2>
                <p class="section-description" style="text-align: left; max-width: 100%;"><?php echo e($advisory_sec['description'] ?? 'Draft placeholder members for the Advisory Panel. Use this section to feature external experts guiding curriculum, innovation, and industry partnerships.'); ?></p>
            </div>
            
            <div class="leadership-grid" style="margin-bottom: 80px;">
                <?php
                $advisoryMembers = !empty($advisory_sec['members']) && is_array($advisory_sec['members']) ? $advisory_sec['members'] : [
                    ['name' => 'Dr. Priya Nair', 'role' => 'CHIEF ACADEMIC ADVISOR', 'desc' => 'Draft bio: Former Director of Curriculum at a leading international school group, advising on future-ready learning frameworks and assessment models.', 'image' => ['src' => 'Images/Priya Nair.webp', 'alt' => 'Dr. Priya Nair']],
                    ['name' => 'Mr. Rohan Mehta', 'role' => 'INNOVATION ADVISOR', 'desc' => 'Draft bio: Founder of a prominent ed-tech venture, guiding the integration of AI, robotics, and coding into the K-12 curriculum.', 'image' => ['src' => 'Images/Dr. Arindam Ghosh.webp', 'alt' => 'Mr. Rohan Mehta']],
                    ['name' => 'Dr. Aarav Sharma', 'role' => 'RESEARCH ADVISOR', 'desc' => 'Draft bio: Senior researcher at a national science institute, helping design project-based learning pathways for STEM and humanities.', 'image' => ['src' => 'Images/Dr. Vikram Aditya.webp', 'alt' => 'Dr. Aarav Sharma']]
                ];
                foreach ($advisoryMembers as $m):
                    $mImgGroup = get_img($m['image'] ?? null, 'Images/Priya Nair.webp', $m['name'] ?? 'Advisor');
                    $mImg = asset_url($mImgGroup['src']);
                    $mAlt = !empty($mImgGroup['alt']) ? $mImgGroup['alt'] : ($m['name'] ?? 'Advisor');
                ?>
                <div class="leadership-card">
                    <img src="<?php echo $mImg; ?>" alt="<?php echo e($mAlt); ?>" class="leadership-img" onerror="this.src='https://placehold.co/400x480?text=Advisor'">
                    <h3 class="leadership-name"><?php echo e($m['name'] ?? ''); ?></h3>
                    <span class="leadership-role"><?php echo e($m['role'] ?? ''); ?></span>
                    <p class="leadership-desc"><?php echo e($m['desc'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Management Panel Section -->
    <section class="leadership-section section-white">
        <div class="container">
            <div class="leadership-header" style="text-align: left; max-width: 100%;">
                <h2 class="section-title"><?php echo e($management_sec['title'] ?? 'Management Panel'); ?></h2>
                <p class="section-description" style="text-align: left; max-width: 100%;"><?php echo e($management_sec['description'] ?? 'Draft placeholder members for the Management Panel. Use this section to feature operational leaders responsible for campus operations, admissions, and parent engagement.'); ?></p>
            </div>
            
            <div class="leadership-grid">
                <?php
                $mgmtMembers = !empty($management_sec['members']) && is_array($management_sec['members']) ? $management_sec['members'] : [
                    ['name' => 'Ms. Nalini Rao', 'role' => 'HEAD OF OPERATIONS', 'desc' => 'Draft bio: Oversees campus infrastructure, safety protocols, and daily logistics across all VYASA campuses.', 'image' => ['src' => 'Images/Ms. Revathi Raju.webp', 'alt' => 'Ms. Nalini Rao']],
                    ['name' => 'Mr. Saurabh Gupta', 'role' => 'ADMISSIONS DIRECTOR', 'desc' => 'Draft bio: Leads the admissions and outreach strategy, ensuring every family receives a seamless, transparent onboarding experience.', 'image' => ['src' => 'Images/Mr. Ritesh Deshmukh.webp', 'alt' => 'Mr. Saurabh Gupta']],
                    ['name' => 'Ms. Maya Iyer', 'role' => 'PARENT RELATIONS LEAD', 'desc' => 'Draft bio: Builds parent partnerships, coordinates community events, and ensures open communication between families and faculty.', 'image' => ['src' => 'Images/Dr. Meera Sundaram.webp', 'alt' => 'Ms. Maya Iyer']]
                ];
                foreach ($mgmtMembers as $m):
                    $mImgGroup = get_img($m['image'] ?? null, 'Images/Ms. Revathi Raju.webp', $m['name'] ?? 'Management');
                    $mImg = asset_url($mImgGroup['src']);
                    $mAlt = !empty($mImgGroup['alt']) ? $mImgGroup['alt'] : ($m['name'] ?? 'Management');
                ?>
                <div class="leadership-card">
                    <img src="<?php echo $mImg; ?>" alt="<?php echo e($mAlt); ?>" class="leadership-img" onerror="this.src='https://placehold.co/400x480?text=Management'">
                    <h3 class="leadership-name"><?php echo e($m['name'] ?? ''); ?></h3>
                    <span class="leadership-role"><?php echo e($m['role'] ?? ''); ?></span>
                    <p class="leadership-desc"><?php echo e($m['desc'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Principals & Achievements Section -->
    <section class="principals-section">
        <div class="container">
            <div class="principals-header" style="text-align: left; max-width: 100%; margin-bottom: 40px;">
                <h2 class="section-title"><?php echo e($leadership_sec['title'] ?? 'Academic Leadership'); ?></h2>
                <p class="section-description" style="text-align: left; max-width: 100%;"><?php echo e($leadership_sec['description'] ?? "Guiding with vision, compassion, and educational expertise across every stage of your child's learning journey."); ?></p>
            </div>
            
            <div class="principals-grid">
                <?php
                $leadersList = !empty($leadership_sec['leaders']) && is_array($leadership_sec['leaders']) ? $leadership_sec['leaders'] : [
                    ['name' => 'Principal Rukmini Menon', 'role' => 'SENIOR SCHOOL PRINCIPAL', 'quote' => 'At Vyasa, our vision is to empower young minds not just for exams, but to thrive with ethical clarity, intellectual courage, and global consciousness.', 'image' => 'Images/VICE PRINCIPAL.webp', 'image_alt' => 'Principal Rukmini Menon - Senior School Principal'],
                    ['name' => 'Principal Karan Singh', 'role' => 'JUNIOR SCHOOL PRINCIPAL', 'quote' => 'Curiosity must be protected at all costs during primary years. Our goal is to make learning joyful, relevant, and rooted in real-world application from the very first day.', 'image' => 'Images/Mr. Ayden Peterson.webp', 'image_alt' => 'Principal Karan Singh - Junior School Principal'],
                    ['name' => 'Principal Aisha Khan', 'role' => 'IB & CAMBRIDGE CAMPUS PRINCIPAL', 'quote' => 'We are preparing global citizens who are not just academically strong, but also empathetic, resilient, and ready to solve complex problems.', 'image' => 'Images/Prof. Sunita Krishnan.webp', 'image_alt' => 'Principal Aisha Khan - IB and Cambridge Principal']
                ];
                $leaderImgs = ['VICE PRINCIPAL.webp', 'Mr. Ayden Peterson.webp', 'Prof. Sunita Krishnan.webp'];
                foreach ($leadersList as $lIdx => $leader):
                    $fallbackImg = $leaderImgs[$lIdx % count($leaderImgs)];
                    $lImgGroup = get_img($leader['image'] ?? null, 'Images/' . $fallbackImg, $leader['name'] ?? 'Leader');
                    $lImg = asset_url($lImgGroup['src']);
                    $lAlt = !empty($lImgGroup['alt']) ? $lImgGroup['alt'] : ($leader['name'] . ' - ' . ($leader['role'] ?? ''));
                ?>
                <div class="principal-card">
                    <img src="<?php echo $lImg; ?>" alt="<?php echo e($lAlt); ?>" class="principal-img" onerror="this.src='https://placehold.co/120x120?text=Leader'">
                    <div class="principal-content">
                        <h3 class="principal-name"><?php echo e($leader['name']); ?></h3>
                        <span class="principal-role"><?php echo e($leader['role']); ?></span>
                        <p class="principal-quote">"<?php echo e($leader['quote']); ?>"</p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- IIT Faculty Details Section -->
    <section class="leadership-section section-white">
        <div class="container">
            <div class="leadership-header" style="text-align: left; max-width: 100%;">
                <h2 class="section-title"><?php echo e($iit_sec['title'] ?? 'IIT Faculty Details'); ?></h2>
                <p class="section-description" style="text-align: left; max-width: 100%;"><?php echo e($iit_sec['description'] ?? 'Draft placeholder faculty members from IIT. Use this section to feature visiting professors, guest lecturers, and research collaborators.'); ?></p>
            </div>
            
            <div class="leadership-grid">
                <?php
                $iitFaculty = !empty($iit_sec['faculty']) && is_array($iit_sec['faculty']) ? $iit_sec['faculty'] : [
                    ['name' => 'Prof. Arjun Verma', 'role' => 'IIT DELHI — COMPUTER SCIENCE', 'desc' => 'Draft bio: Visiting professor teaching advanced algorithms and machine learning. Leads the VYASA Robotics Research Lab.', 'image' => ['src' => 'Images/Mr. Cameron Bright.webp', 'alt' => 'Prof. Arjun Verma']],
                    ['name' => 'Prof. Leela Nair', 'role' => 'IIT BOMBAY — PHYSICS', 'desc' => 'Draft bio: Collaborates on the Science Olympiad programme and mentors students for national and international physics competitions.', 'image' => ['src' => 'Images/Wg Cdr (Retd.) S. Rao.webp', 'alt' => 'Prof. Leela Nair']],
                    ['name' => 'Prof. Rahul Jain', 'role' => 'IIT KANPUR — MATHEMATICS', 'desc' => 'Draft bio: Guest lecturer for advanced mathematics and cryptography. Guides students preparing for the IMO and other math Olympiads.', 'image' => ['src' => 'Images/Mr. Jin Aoki.webp', 'alt' => 'Prof. Rahul Jain']]
                ];
                foreach ($iitFaculty as $m):
                    $mImgGroup = get_img($m['image'] ?? null, 'Images/Mr. Cameron Bright.webp', $m['name'] ?? 'Faculty');
                    $mImg = asset_url($mImgGroup['src']);
                    $mAlt = !empty($mImgGroup['alt']) ? $mImgGroup['alt'] : ($m['name'] ?? 'Faculty');
                ?>
                <div class="leadership-card">
                    <img src="<?php echo $mImg; ?>" alt="<?php echo e($mAlt); ?>" class="leadership-img" onerror="this.src='https://placehold.co/400x480?text=Faculty'">
                    <h3 class="leadership-name"><?php echo e($m['name'] ?? ''); ?></h3>
                    <span class="leadership-role"><?php echo e($m['role'] ?? ''); ?></span>
                    <p class="leadership-desc"><?php echo e($m['desc'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Campus Experience Section -->
    <section class="campus-experience-section section-white">
        <div class="container">
            <div class="campus-banner">
                <?php
                $campusImgGroup = get_img($campus_sec['image'] ?? ($campus_sec['bg_image'] ?? null), 'Images/Campus.webp', 'VYASA Campus Virtual Tour Panorama');
                $campusBg = asset_url($campusImgGroup['src']);
                $campusAlt = !empty($campusImgGroup['alt']) ? $campusImgGroup['alt'] : 'VYASA Campus Virtual Tour Panorama';
                $tourBtn = get_btn($campus_sec['virtual_tour_button'] ?? ($campus_sec['tour_btn_text'] ?? null), 'Virtual Tour', '#virtual-tour');
                $tourBtnText = $tourBtn['text'];
                $tourUrl = $tourBtn['link'];
                ?>
                <div class="campus-banner-bg" style="background-image: url('<?php echo $campusBg; ?>');" role="img" aria-label="<?php echo e($campusAlt); ?>">
                    <div class="campus-overlay"></div>
                    
                    <div class="campus-center-content">
                        <a href="<?php echo e($tourUrl); ?>" class="play-btn-circle" target="_blank" aria-label="Start 360 Walkthrough">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                        </a>
                        <span class="play-text">360&deg; WALKTHROUGH</span>
                    </div>
                    
                    <div class="campus-bottom-content">
                        <div class="campus-bottom-left">
                            <span class="campus-subtitle"><?php echo e($campus_sec['subtitle'] ?? 'CAMPUS EXPERIENCE'); ?></span>
                            <h3 class="campus-title"><?php echo e($campus_sec['title'] ?? 'Explore Our Campus'); ?></h3>
                        </div>
                        <div class="campus-bottom-right">
                            <a href="<?php echo e($tourUrl); ?>" class="btn-virtual-tour" target="_blank">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                                <?php echo e($tourBtnText); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Visionaries CTA Banner -->
    <?php
    $visCtaTitle = $visionaries_cta_sec['title'] ?? 'Inspired by Our Visionaries?';
    $visCtaDesc = $visionaries_cta_sec['description'] ?? 'Explore our academic programmes and see how our educators bring the curriculum to life.';
    $visBtn1 = get_btn($visionaries_cta_sec['primary_button'] ?? null, 'Academic Programmes', 'academics.php');
    $visBtn2 = get_btn($visionaries_cta_sec['secondary_button'] ?? null, 'Join the Faculty', 'careers.php');
    ?>
    <section class="cta-banner-section">
        <div class="container">
            <div class="cta-banner">
                <div class="cta-content">
                    <h2 class="cta-title"><?php echo e($visCtaTitle); ?></h2>
                    <p class="cta-desc"><?php echo e($visCtaDesc); ?></p>
                </div>
                <div class="cta-actions">
                    <a href="<?php echo asset_url($visBtn1['link']); ?>" class="btn-cta-outline"><?php echo e($visBtn1['text']); ?></a>
                    <a href="<?php echo asset_url($visBtn2['link']); ?>" class="btn-cta-alt"><?php echo e($visBtn2['text']); ?></a>
                </div>
            </div>
        </div>
    </section>


     <!-- Alumni Section -->
    <section class="alumni-section section-beige">
        <div class="container">
            <div class="alumni-header">
                <span class="section-subtitle"><?php echo e($alumni_sec['subtitle'] ?? 'VYASA CHRONICLES'); ?></span>
                <h2 class="section-title"><?php echo e($alumni_sec['title'] ?? 'Our Proud Alumni Network'); ?></h2>
                <p class="section-description"><?php echo e($alumni_sec['description'] ?? ($alumni_sec['desc'] ?? ($alumni_sec['subtitle_desc'] ?? 'Our graduates continue the legacy of leadership across elite global institutions, tech ventures, and creative fields. They remain an active beacon of inspiration for our current student batch.'))); ?></p>
            </div>
            
            <div class="alumni-grid">
                <?php
                $alumniList = !empty($alumni_sec['alumni']) && is_array($alumni_sec['alumni']) ? $alumni_sec['alumni'] : [
                    [
                        'name' => 'Ankit Kulkarni',
                        'batch' => 'CLASS OF 2012',
                        'role' => 'Lead AI Researcher at DeepMind, London. Former MIT Scholar.',
                        'quote' => 'The rigorous research culture and dedicated mentoring at Vyasa opened my eyes to scientific discovery when I was just in Grade 8.',
                        'image' => ['src' => 'Images/Ankit Kulkarni.webp', 'alt' => 'Ankit Kulkarni']
                    ],
                    [
                        'name' => 'Sanjana Sridhar',
                        'batch' => 'CLASS OF 2015',
                        'role' => 'Renowned Classical Vocalist & National Art Awardee.',
                        'quote' => 'Performing arts weren\'t treated as a side activity at Vyasa; it was co-equal to math, helping me build poise, character, and my true calling.',
                        'image' => ['src' => 'Images/Sanjana Sridhar.webp', 'alt' => 'Sanjana Sridhar']
                    ],
                    [
                        'name' => 'Dr. Vikram Aditya',
                        'batch' => 'CLASS OF 2008',
                        'role' => 'Cardiac Surgeon & Humanitarian at AIIMS. Social wellbeing pioneer.',
                        'quote' => 'The values-driven leadership classes instill an early sense of empathy that now guides every high-pressure surgical decision I make.',
                        'image' => ['src' => 'Images/Dr. Vikram Aditya.webp', 'alt' => 'Dr. Vikram Aditya']
                    ]
                ];

                foreach ($alumniList as $alItem):
                    $aImg = get_img($alItem['image'] ?? null, 'Images/Ankit Kulkarni.webp', $alItem['name'] ?? 'Alumnus');
                ?>
                <div class="alumni-card">
                    <img src="<?php echo asset_url($aImg['src']); ?>" alt="<?php echo e($aImg['alt']); ?>" class="alumni-img">
                    <div class="alumni-card-body">
                        <h4 class="alumni-name"><?php echo e($alItem['name']); ?></h4>
                        <span class="alumni-batch"><?php echo e($alItem['batch']); ?></span>
                        <?php if (!empty($alItem['role'])): ?>
                            <p class="alumni-role"><?php echo e($alItem['role']); ?></p>
                        <?php endif; ?>
                        <blockquote class="alumni-quote">
                            "<?php echo e($alItem['quote']); ?>"
                        </blockquote>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Insights Section -->
    <section class="insights-section section-white">
        <div class="container">
            <div class="alumni-header">
                <span class="section-subtitle">INSIGHTS</span>
                <h2 class="section-title">Latest Articles &amp; Insights</h2>
                <p class="section-description">Read the latest perspectives from our educators, researchers, and wellbeing experts on learning, growth, and academic excellence.</p>
            </div>
            
            <div class="insights-grid">
                <?php 
                $displayArticles = !empty($topArticles) ? $topArticles : [
                    [
                        'title' => 'How Project-Based Learning Prepares Students for Real-World Challenges',
                        'category' => 'ACADEMIC LIFE',
                        'author' => 'By Dr. Meera Sundaram',
                        'excerpt' => 'By integrating practical projects into the curriculum, students build critical thinking, collaboration, and problem-solving skills from an early age.',
                        'featured_image' => 'Images/Artical 1.webp',
                        'published_at' => '2025-10-12'
                    ],
                    [
                        'title' => 'Mindfulness in the Classroom: A Path to Better Focus and Wellbeing',
                        'category' => 'WELLNESS',
                        'author' => 'By Ms. Lakshmi Narayan',
                        'excerpt' => 'Simple mindfulness practices can help students manage stress, improve concentration, and cultivate a positive relationship with learning.',
                        'featured_image' => 'Images/Artical 2.webp',
                        'published_at' => '2025-10-08'
                    ],
                    [
                        'title' => 'The Power of Breathwork: Building Resilience in Young Minds',
                        'category' => 'YOGA PHILOSOPHY',
                        'author' => 'By Sri. Vishwanath Hegde',
                        'excerpt' => 'Conscious breathing techniques can help students regulate emotions, improve self-awareness, and develop a stronger sense of self.',
                        'featured_image' => 'Images/Artical 3.webp',
                        'published_at' => '2025-10-02'
                    ],
                    [
                        'title' => 'STEM Education: Why Hands-on Experimentation Matters',
                        'category' => 'RESEARCH',
                        'author' => 'By VYASA Research Team',
                        'excerpt' => 'Hands-on experimentation helps students connect theoretical concepts to real-world outcomes, fostering curiosity and deeper understanding.',
                        'featured_image' => 'Images/Artical 4.webp',
                        'published_at' => '2025-09-28'
                    ],
                    [
                        'title' => 'Navigating Board Exams with Confidence and Clarity',
                        'category' => 'ACADEMIC LIFE',
                        'author' => 'By Ms. Revathi Raju',
                        'excerpt' => 'A structured approach to revision, time management, and self-care can significantly reduce exam stress and improve performance.',
                        'featured_image' => 'Images/Artical 5.webp',
                        'published_at' => '2025-09-24'
                    ],
                    [
                        'title' => 'The Role of Physical Activity in Supporting Academic Performance',
                        'category' => 'WELLNESS',
                        'author' => 'By VYASA Sports Faculty',
                        'excerpt' => 'Regular physical activity improves cognitive function, boosts mood, and enhances overall academic resilience for students of all ages.',
                        'featured_image' => 'Images/Artical 6.webp',
                        'published_at' => '2025-09-16'
                    ]
                ];

                foreach ($displayArticles as $art):
                    $artImg = !empty($art['featured_image']) ? asset_url($art['featured_image']) : asset_url('Images/Artical 1.webp');
                    $artCat = !empty($art['category']) ? strtoupper($art['category']) : 'INSIGHTS';
                    $artDate = !empty($art['published_at']) ? date('d M Y', strtotime($art['published_at'])) : date('d M Y', strtotime($art['created_at']));
                    $artAuthor = !empty($art['author']) ? $art['author'] : 'VYASA Editorial';
                    if (!str_starts_with(strtolower($artAuthor), 'by ')) {
                        $artAuthor = 'By ' . $artAuthor;
                    }
                ?>
                <div class="article-card">
                    <img src="<?php echo $artImg; ?>" alt="<?php echo e($art['title']); ?>" class="article-img">
                    <div class="article-card-body">
                        <div class="article-meta">
                            <span class="article-category"><?php echo e($artCat); ?></span>
                            <span class="article-date"><?php echo e($artDate); ?></span>
                        </div>
                        <h4 class="article-title"><?php echo e($art['title']); ?></h4>
                        <?php if (!empty($art['excerpt'])): ?>
                            <p class="article-desc"><?php echo e($art['excerpt']); ?></p>
                        <?php endif; ?>
                        <span class="article-author"><?php echo e($artAuthor); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="insights-footer">
                <a href="<?php echo BASE_URL; ?>/vyasa-news-and-events.php" class="btn-outline">
                    View All Articles
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Admissions Process Section -->
    <section class="admissions-process-section section-white">
        <div class="container">
            <!-- Header (Split Layout) -->
            <div class="admissions-header-split">
                <div class="admissions-header-left">
                    <span class="section-subtitle"><?php echo e($admissions_sec['subtitle'] ?? 'ADMISSIONS'); ?></span>
                    <h2 class="section-title"><?php echo e($admissions_sec['title'] ?? 'Your Journey Begins Here.'); ?></h2>
                </div>
                <div class="admissions-header-right">
                    <p class="section-description"><?php echo e($admissions_sec['description'] ?? 'At VYASA, we believe the admissions process should be as welcoming as the education that follows. Our dedicated admissions team guides you through every step — from your first enquiry to the moment your child joins the VYASA family.'); ?></p>
                </div>
            </div>

            <!-- Path for Families (Steps) -->
            <div class="admissions-path">
                <div class="path-header">
                    <span class="path-subtitle"><?php echo e($admissions_sec['path_subtitle'] ?? 'A STREAMLINED PATH FOR FAMILIES'); ?></span>
                    <div class="path-line"></div>
                </div>
                
                <div class="path-steps-container">
                    <!-- Dotted connector line -->
                    <div class="path-connector"></div>
                    
                    <div class="path-steps-grid">
                        <?php
                        $admSteps = !empty($admissions_sec['steps']) && is_array($admissions_sec['steps']) ? $admissions_sec['steps'] : [
                            ['num' => 'STAGE 01', 'title' => 'Enquiry', 'desc' => 'Reach out to us with your questions — online, by phone, or in person at our beautiful campus.'],
                            ['num' => 'STAGE 02', 'title' => 'Campus Visit', 'desc' => 'Experience our world-class facilities, meet educators, and discover the VYASA environment firsthand.'],
                            ['num' => 'STAGE 03', 'title' => 'Interaction & Counselling', 'desc' => "A personal session with our academic team to understand your child's strengths and learning needs."],
                            ['num' => 'STAGE 04', 'title' => 'Application Submission', 'desc' => 'Complete the application form with required documents through our streamlined process.']
                        ];
                        foreach ($admSteps as $step):
                        ?>
                        <div class="path-step-card">
                            <div class="step-top">
                                <div class="step-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#c5a365" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M12 8v4l3 3"></path></svg>
                                </div>
                                <span class="step-number"><?php echo e($step['num'] ?? 'STAGE'); ?></span>
                            </div>
                            <h4 class="step-title"><?php echo e($step['title']); ?></h4>
                            <p class="step-desc"><?php echo e($step['desc']); ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Two Column Admissions Info -->
            <div class="admissions-info-grid">
                <!-- Left: Campus Visit -->
                <div class="visit-card">
                    <?php
                    $visitImgGroup = get_img($admissions_sec['image'] ?? ($admissions_sec['visit_image'] ?? null), 'Images/Campus.webp', 'Parents and students visiting Vyasa campus');
                    $visitImg = asset_url($visitImgGroup['src']);
                    $visitAlt = !empty($visitImgGroup['alt']) ? $visitImgGroup['alt'] : 'Parents and students visiting Vyasa campus';
                    $visitBtn = get_btn($admissions_sec['button'] ?? ($admissions_sec['visit_btn_text'] ?? null), 'Book a Campus Visit →', 'contact-us.php#tour');
                    $visitBtnText = $visitBtn['text'];
                    $visitBtnUrl = $visitBtn['link'];
                    if (!str_starts_with($visitBtnUrl, 'http') && !str_starts_with($visitBtnUrl, '#')) {
                        $visitBtnUrl = BASE_URL . '/' . ltrim($visitBtnUrl, '/');
                    }
                    ?>
                    <img src="<?php echo $visitImg; ?>" alt="<?php echo e($visitAlt); ?>" class="visit-img">
                    <div class="visit-content">
                        <h3 class="visit-title"><?php echo e($admissions_sec['visit_title'] ?? 'Why Visit Our Campus?'); ?></h3>
                        <p class="visit-desc"><?php echo e($admissions_sec['visit_desc'] ?? 'A campus visit is the best way to experience the VYASA difference. Walk through our modern classrooms, state-of-the-art laboratories, expansive sports facilities, and nurturing learning spaces. Meet our faculty, interact with students, and see firsthand why families choose VYASA for their children\'s future.'); ?></p>
                        
                        <div class="visit-features">
                            <ul class="feature-list">
                                <li>World-Class Infrastructure</li>
                                <li>Sports &amp; Recreation Facilities</li>
                            </ul>
                            <ul class="feature-list">
                                <li>Interactive Learning Spaces</li>
                                <li>Safe &amp; Nurturing Environment</li>
                            </ul>
                        </div>
                        
                        <a href="<?php echo e($visitBtnUrl); ?>" class="btn-cta">
                            <?php echo e($visitBtnText); ?>
                        </a>
                    </div>
                </div>

                <!-- Right: Concierge -->
                <div class="concierge-card">
                    <span class="concierge-subtitle">PERSONALISED SUPPORT</span>
                    <h3 class="concierge-title"><?php echo e($admissions_sec['concierge_title'] ?? 'Admissions Concierge'); ?></h3>
                    <p class="concierge-desc">Our concierge desk acts as your personal guide. We are committed to making your onboarding journey smooth, private, and reassuring.</p>
                    
                    <div class="contact-details">
                        <div class="contact-item">
                            <span class="contact-label">ADMISSIONS OFFICE</span>
                            <span class="contact-value">VYASA Campus, Bengaluru</span>
                        </div>
                        <div class="contact-item">
                            <span class="contact-label">OFFICE HOURS</span>
                            <span class="contact-value">Monday &ndash; Saturday, 9:00 AM &ndash; 4:00 PM</span>
                        </div>
                        <div class="contact-item">
                            <span class="contact-label">CONTACT HOTLINE</span>
                            <span class="contact-value"><?php echo e($admissions_sec['contact_hotline'] ?? '+91 80 4321 0000'); ?></span>
                        </div>
                        <div class="contact-item">
                            <span class="contact-label">EMAIL CONCIERGE</span>
                            <span class="contact-value"><?php echo e($admissions_sec['contact_email'] ?? 'admissions@vyasaced.in'); ?></span>
                        </div>
                        <div class="contact-item">
                            <span class="contact-label">QUICK ASSISTANCE</span>
                            <span class="contact-value">Our admissions team is available for walk-in consultations and virtual meetings.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA Banner -->
    <section class="final-cta-section section-white">
        <div class="container">
            <div class="final-cta-banner">
                <h2 class="final-cta-title"><?php echo e($final_cta_sec['title'] ?? "Ready to Begin Your Child's Journey?"); ?></h2>
                <p class="final-cta-desc"><?php echo e($final_cta_sec['description'] ?? 'Admissions for the upcoming academic session are now open. Take the first step toward a nurturing, excellence-focused future today.'); ?></p>
                <div class="final-cta-actions">
                    <?php
                    $fBtnGroup1 = get_btn($final_cta_sec['primary_button'] ?? ($final_cta_sec['btn_link'] ?? null), 'Apply Now', 'admissions.php');
                    $fBtn1 = $fBtnGroup1['link'];
                    if (!str_starts_with($fBtn1, '#') && !str_starts_with($fBtn1, 'http')) {
                        $fBtn1 = BASE_URL . '/' . ltrim($fBtn1, '/');
                    }
                    $fBtnGroup2 = get_btn($final_cta_sec['secondary_button'] ?? ($final_cta_sec['secondary_btn_link'] ?? null), 'Schedule a Campus Visit', 'contact-us.php#tour');
                    $fBtn2 = $fBtnGroup2['link'];
                    if (!str_starts_with($fBtn2, '#') && !str_starts_with($fBtn2, 'http')) {
                        $fBtn2 = BASE_URL . '/' . ltrim($fBtn2, '/');
                    }
                    ?>
                    <a href="<?php echo e($fBtn1); ?>" class="btn-cta open-enquiry-modal"><?php echo e($fBtnGroup1['text']); ?></a>
                    <a href="<?php echo e($fBtn2); ?>" class="btn-outline-white open-visit-modal"><?php echo e($fBtnGroup2['text']); ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Journey Hero Section -->
    <section class="journey-hero-section">
        <div class="journey-hero-banner" style="background-image: url('Images/Campus.webp');">
            <div class="journey-overlay"></div>
            <div class="container">
                <div class="journey-content">
                    <span class="journey-subtitle">BEGIN YOUR JOURNEY</span>
                    <h1 class="journey-title">Every Great Journey Begins With<br>One Decision.</h1>
                    <p class="journey-desc">Join a community where excellence meets purpose. At VYASA, we nurture curious minds, build strong character, and inspire lifelong learning. Your family's educational journey starts here.</p>
                    
                    <div class="journey-actions">
                        <div class="journey-action-primary">
                            <a href="#" class="btn-cta-large">Apply for Admission &rarr;</a>
                        </div>
                        <div class="journey-action-secondary">
                            <a href="#" class="btn-outline-white">Book a Campus Visit</a>
                            <a href="<?php echo BASE_URL; ?>/resources.php" class="btn-outline-white">Download Prospectus</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Floating Info Card -->
        <div class="container">
            <div class="floating-info-card">
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">ADMISSIONS OFFICE</span>
                        <span class="info-value"><?php echo e($quick_enquiry_sec['phone'] ?? '+91 – 73377 96644'); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">EMAIL ENQUIRIES</span>
                        <span class="info-value"><?php echo e($quick_enquiry_sec['email'] ?? 'admissioncounsellor@vyasainternationalschool.org'); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">CAMPUS LOCATION</span>
                        <span class="info-value"><?php echo nl2br(e($quick_enquiry_sec['address'] ?? "Vyasa International School\nSy.101/2, BEL North Gate,\nVidyaranyapura, Bangalore – 560097")); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">OFFICE HOURS</span>
                        <span class="info-value"><?php echo e($quick_enquiry_sec['hours'] ?? 'Mon-Sat 9AM-5PM'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Enquiry Section -->
    <section class="quick-enquiry-section section-beige">
        <div class="container">
            <div class="enquiry-header">
                <h2 class="enquiry-title"><?php echo e($quick_enquiry_sec['title'] ?? 'Quick Enquiry'); ?></h2>
                <div class="enquiry-divider"></div>
            </div>
            
            <form id="homepageEnquiryForm" class="enquiry-form">
                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                <input type="hidden" name="source_page" value="School">
                <div class="form-row">
                    <div class="form-group">
                        <label for="studentName">Student Name</label>
                        <input type="text" id="studentName" name="FullName" placeholder="Enter student's full name" required>
                    </div>
                    <div class="form-group">
                        <label for="parentContact">Parent Contact Number</label>
                        <input type="tel" id="parentContact" name="PhoneNumber" placeholder="+91 Mobile number" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="emailAddress">Email Address</label>
                        <input type="email" id="emailAddress" name="EmailAddress" placeholder="example@domain.com" required>
                    </div>
                    <div class="form-group">
                        <label for="programInterest">Program Interested In</label>
                        <select id="programInterest" name="Subject" required>
                            <option value="" disabled selected>Select educational stream</option>
                            <option value="Kindergarten">Kindergarten</option>
                            <option value="Primary School">Primary School</option>
                            <option value="Middle School">Middle School</option>
                            <option value="High School">High School</option>
                            <option value="PU College">PU College</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" id="homeEnquirySubmitBtn" class="btn-submit">Submit Enquiry</button>
                    <p class="form-disclaimer">By submitting, you agree to receive official correspondence regarding the admissions timeline.</p>
                </div>
            </form>
        </div>
    </section>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const homeForm = document.getElementById('homepageEnquiryForm');
        if (homeForm) {
            homeForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('homeEnquirySubmitBtn');
                const orig = btn ? btn.innerHTML : '';
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = 'Submitting...';
                }
                const data = new FormData(this);
                fetch('<?php echo BASE_URL; ?>/api/submit-enquiry.php', {
                    method: 'POST',
                    body: data
                })
                .then(r => r.json())
                .then(res => {
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = orig;
                    }
                    if (res.success) {
                        alert(res.message || 'Thank you! Your enquiry has been received.');
                        homeForm.reset();
                    } else {
                        alert(res.message || 'Submission error. Please try again.');
                    }
                })
                .catch(() => {
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = orig;
                    }
                    alert('An error occurred. Please try again.');
                });
            });
        }
    });

    // --- Dynamic Monthly Newsletters Filter & Search & Circulars Engine ---
    (function() {
        function filterNewsletters() {
            var activeBtn = document.querySelector('#newsletterFilters .filter-btn.active');
            var selectedGrade = activeBtn ? (activeBtn.getAttribute('data-grade') || 'all').toLowerCase().trim() : 'all';
            var searchInput = document.getElementById('newsletterSearchInput');
            var query = searchInput ? searchInput.value.toLowerCase().trim() : '';

            var cards = document.querySelectorAll('#newsletterGrid .resource-card');
            var visibleCount = 0;

            cards.forEach(function(card) {
                var cardGrade = (card.getAttribute('data-grade') || '').toLowerCase().trim();
                var cardTitle = (card.getAttribute('data-title') || '').toLowerCase().trim();
                var cardDesc = (card.getAttribute('data-desc') || '').toLowerCase().trim();

                var gradeMatch = false;
                if (selectedGrade === 'all') {
                    gradeMatch = true;
                } else {
                    var sClean = selectedGrade.replace(/grade/i, '').replace(/\s+/g, '');
                    var cClean = cardGrade.replace(/grade/i, '').replace(/\s+/g, '');
                    gradeMatch = (cardGrade === selectedGrade) || (cClean === sClean) || (cardGrade.indexOf(selectedGrade) !== -1);
                }

                var searchMatch = !query || (cardTitle.indexOf(query) !== -1) || (cardDesc.indexOf(query) !== -1) || (cardGrade.indexOf(query) !== -1);

                if (gradeMatch && searchMatch) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            var emptyMsg = document.getElementById('noNewslettersMsg');
            if (emptyMsg) {
                emptyMsg.style.display = (visibleCount === 0) ? 'block' : 'none';
            }
        }

        function filterCirculars() {
            var activeBtn = document.querySelector('#circularFilters .filter-btn.active');
            var selectedCat = activeBtn ? (activeBtn.getAttribute('data-cat') || 'all').toLowerCase().trim() : 'all';

            var items = document.querySelectorAll('#circularsList .announcement-item');
            var visibleCount = 0;

            items.forEach(function(item) {
                var itemCat = (item.getAttribute('data-cat') || '').toLowerCase().trim();
                var isMatch = (selectedCat === 'all') || (itemCat === selectedCat) || (itemCat === 'all');

                if (isMatch) {
                    item.style.display = 'flex';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            var emptyMsg = document.getElementById('noCircularsMsg');
            if (emptyMsg) {
                emptyMsg.style.display = (visibleCount === 0) ? 'block' : 'none';
            }
        }

        // Global Event Delegation for Clicks (tabs)
        document.addEventListener('click', function(e) {
            // Newsletter tabs
            var nBtn = e.target.closest('#newsletterFilters .filter-btn');
            if (nBtn) {
                e.preventDefault();
                var allBtns = document.querySelectorAll('#newsletterFilters .filter-btn');
                allBtns.forEach(function(b) { b.classList.remove('active'); });
                nBtn.classList.add('active');
                filterNewsletters();
                return;
            }

            // Circular tabs
            var cBtn = e.target.closest('#circularFilters .filter-btn');
            if (cBtn) {
                e.preventDefault();
                var allCBtns = document.querySelectorAll('#circularFilters .filter-btn');
                allCBtns.forEach(function(b) { b.classList.remove('active'); });
                cBtn.classList.add('active');
                filterCirculars();
                return;
            }
        });

        // Global Event Delegation for Search Input
        document.addEventListener('input', function(e) {
            if (e.target && e.target.id === 'newsletterSearchInput') {
                filterNewsletters();
            }
        });

        // Run immediately and on DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                filterNewsletters();
                filterCirculars();
            });
        } else {
            filterNewsletters();
            filterCirculars();
        }
    })();
    </script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
