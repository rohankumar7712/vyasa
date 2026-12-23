<?php
// ========================================================
// VYASA - HOLISTIC CURRICULUM FRAMEWORK - VYASA
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_sections = get_page_sections('vyasa-curriculum');

$hero = $page_sections['hero_section'] ?? $page_sections['hero'] ?? [];
$philosophy = $page_sections['philosophy_section'] ?? $page_sections['philosophy'] ?? [];
$streams = $page_sections['streams_section'] ?? $page_sections['streams'] ?? [];
$pedagogy = $page_sections['pedagogy_section'] ?? $page_sections['pedagogy'] ?? [];
$talents = $page_sections['talents_section'] ?? $page_sections['talents'] ?? [];
$evaluation = $page_sections['continuous_evaluation_section'] ?? $page_sections['continuous_evaluation'] ?? [];
$mentors = $page_sections['mentors_section'] ?? $page_sections['mentors'] ?? [];
$triumphs = $page_sections['triumphs_section'] ?? $page_sections['triumphs'] ?? [];
$cta = $page_sections['cta_banner_section'] ?? $page_sections['cta_banner'] ?? $page_sections['cta'] ?? [];

// Hero elements
$hero_bg = get_img($hero['bg_image'] ?? null, 'Images/Campus.webp', 'Curriculum Hero Background');
$hero_bg_src = !empty($hero_bg['src']) ? asset_url($hero_bg['src']) : asset_url('Images/Campus.webp');
$hero_badge = $hero['badge'] ?? 'VYASA ACADEMICS';
$hero_title = $hero['title'] ?? 'Our Curriculum';
$hero_desc = $hero['desc'] ?? 'Our academic blueprint is structured to inspire curiosity, foster robust analytical thinking, and champion independent exploration. Empowering the global leaders of tomorrow through rigorous intellectual foundations.';

// Educational Philosophy elements
$phil_sub = $philosophy['subtitle'] ?? 'EDUCATIONAL PHILOSOPHY';
$phil_title = $philosophy['title'] ?? 'Holistic Development & Progressive Learning';
$phil_desc = $philosophy['desc'] ?? 'At Vyasa, our syllabus transcends memorization. We fuse international standards with local cultural relevance to construct an intellectual framework that builds character alongside competence.';
$phil_subheading = $philosophy['subheading'] ?? 'The 360° Academic Compass';
$phil_subheading_desc = $philosophy['subheading_desc'] ?? 'We implement a structured multi-dimensional teaching strategy. By aligning science, visual arts, humanities, and technology streams under a cohesive learning methodology, Vyasa students achieve high-grade intellectual capacity.';
$phil_quote = $philosophy['quote'] ?? '"The core goal of education is not simply transmitting data, but equipping the mind to independently filter, synthesize, and leverage information."';
$phil_quote_author = $philosophy['quote_author'] ?? 'VYASA DEAN OF ACADEMICS';
$phil_img = get_img($philosophy['image'] ?? null, 'Images/Smart Classrooms.webp', '360 Academic Compass');
$phil_img_src = !empty($phil_img['src']) ? asset_url($phil_img['src']) : asset_url('Images/Smart Classrooms.webp');
$phil_img_alt = !empty($phil_img['alt']) ? $phil_img['alt'] : '360 Academic Compass';

// Academic Streams elements
$streams_sub = $streams['subtitle'] ?? 'ACADEMIC STREAMS';
$streams_title = $streams['title'] ?? 'Designed for Diverse Disciplines';
$streams_desc = $streams['desc'] ?? 'Tailored specializations created to support robust university preparedness and prepare learners for highly competitive future careers.';
$streams_list = $streams['streams'] ?? [];

// Innovative Pedagogy elements
$pedagogy_sub = $pedagogy['subtitle'] ?? 'INNOVATIVE PEDAGOGY';
$pedagogy_title = $pedagogy['title'] ?? 'Active Learning Beyond the Textbook';
$pedagogy_desc = $pedagogy['desc'] ?? 'We prioritize advanced instruction techniques to guide learners from basic understanding to complete cognitive mastery.';
$pedagogy_blocks = $pedagogy['blocks'] ?? [];

// Creative Talents elements
$talents_sub = $talents['subtitle'] ?? 'BEYOND ACADEMICS';
$talents_title = $talents['title'] ?? 'Nurturing Diverse Creative Talents';
$talents_desc = $talents['desc'] ?? 'A vibrant spectrum of physical, artistic, and leadership pursuits ensuring complete balanced growth.';
$talents_cards = $talents['cards'] ?? [];

// Continuous Evaluation elements
$eval_sub = $evaluation['subtitle'] ?? 'CONTINUOUS EVALUATION';
$eval_title = $evaluation['title'] ?? 'Skill-Based Diagnostic Assessments';
$eval_desc = $evaluation['desc'] ?? 'We utilize multiple modern diagnostics instead of simple end-of-year exams to accurately plot individual conceptual progression.';
$eval_cards = $evaluation['cards'] ?? [];

// Pedagogical Mentors elements
$mentors_sub = $mentors['subtitle'] ?? 'PEDAGOGICAL MENTORS';
$mentors_title = $mentors['title'] ?? 'World-Class Educational Custodians';
$mentors_desc = $mentors['desc'] ?? 'Our globally credentialed educators participate in structured, year-round training programs to ensure they deliver best-in-class instructional frameworks.';
$mentors_title_mentoring = $mentors['title_mentoring'] ?? 'Mentoring with Empathy & Distinction';
$mentors_desc_mentoring = $mentors['desc_mentoring'] ?? 'At Vyasa, teachers are more than classroom facilitators; they are dedicated mentors. With a 1:12 teacher-to-student ratio, we provide focused support, enabling every child to thrive.';
$mentors_points = $mentors['points'] ?? [];
$mentors_img = get_img($mentors['image'] ?? null, 'Images/Modern Laboratories.webp', 'Pedagogical Mentors');
$mentors_img_src = !empty($mentors_img['src']) ? asset_url($mentors_img['src']) : asset_url('Images/Modern Laboratories.webp');
$mentors_img_alt = !empty($mentors_img['alt']) ? $mentors_img['alt'] : 'Pedagogical Mentors';

// Triumphs elements
$triumphs_sub = $triumphs['subtitle'] ?? 'TRIUMPHS OF VYASA';
$triumphs_title = $triumphs['title'] ?? 'Excellence in Academic and Creative Arenas';
$triumphs_desc = $triumphs['desc'] ?? 'Witness the success of our learners across board exams, athletic championships, and prestigious engineering tournaments.';
$triumphs_stats = $triumphs['stats'] ?? [];

// CTA Banner elements
$cta_title = $cta['title'] ?? 'Navigate Your Academic Journey';
$cta_desc = $cta['desc'] ?? 'Join us to explore the complete curriculum map. Discover our academic streams and schedule an in-person, personalized walkthrough with our admissions concierge.';
$cta_btn = get_btn($cta['button'] ?? null, 'Connect With Admissions', 'contact-us.php');
$cta_secondary = get_btn($cta['secondary_button'] ?? ($cta['secondary_btn'] ?? null), 'Schedule a Visit', '#visit');

$page_title = "Holistic Curriculum Framework - Vyasa";
$active_nav = "about";
$extra_css = ['css/pages/home.css', 'css/pages/vyasa-curriculum.css'];

require_once __DIR__ . '/includes/header.php';
?>

    <section class="hero-section curriculum-hero-override" style="background: url('<?php echo e($hero_bg_src); ?>') no-repeat center center/cover;">
        <div class="hero-overlay"></div>
        <div class="container hero-container">
            <!-- Navigation Bar -->
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <!-- Main Content -->
            <div class="curriculum-hero-content">
                <?php if (!empty($hero_badge)): ?>
                    <span class="curriculum-badge"><?php echo e($hero_badge); ?></span>
                <?php endif; ?>
                <?php if (!empty($hero_title)): ?>
                    <h1 class="curriculum-hero-title"><?php echo e($hero_title); ?></h1>
                <?php endif; ?>
                <?php if (!empty($hero_desc)): ?>
                    <p class="curriculum-hero-desc">
                        <?php echo nl2br(e($hero_desc)); ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Educational Philosophy Section -->
    <section class="curriculum-philosophy-section">
        <div class="container philosophy-container">
            <div class="philosophy-header">
                <?php if (!empty($phil_sub)): ?>
                    <h4 class="philosophy-subtitle">
                        <span class="red-dash"></span> <?php echo e($phil_sub); ?>
                    </h4>
                <?php endif; ?>
                <?php if (!empty($phil_title)): ?>
                    <h2 class="philosophy-title"><?php echo e($phil_title); ?></h2>
                <?php endif; ?>
                <?php if (!empty($phil_desc)): ?>
                    <p class="philosophy-desc">
                        <?php echo nl2br(e($phil_desc)); ?>
                    </p>
                <?php endif; ?>
            </div>
            
            <hr class="philosophy-divider">

            <div class="philosophy-content">
                <div class="philosophy-text-col">
                    <?php if (!empty($phil_subheading)): ?>
                        <h3 class="philosophy-subheading"><?php echo e($phil_subheading); ?></h3>
                    <?php endif; ?>
                    <?php if (!empty($phil_subheading_desc)): ?>
                        <p class="philosophy-subdesc">
                            <?php echo nl2br(e($phil_subheading_desc)); ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($phil_quote)): ?>
                        <div class="philosophy-quote">
                            <p class="quote-text"><?php echo e($phil_quote); ?></p>
                            <?php if (!empty($phil_quote_author)): ?>
                                <span class="quote-author"><span class="red-dash"></span> <?php echo e($phil_quote_author); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="philosophy-img-col">
                    <img src="<?php echo e($phil_img_src); ?>" alt="<?php echo e($phil_img_alt); ?>" onerror="this.src='<?php echo asset_url('Images/Campus.webp'); ?>'">
                </div>
            </div>
        </div>
    </section>

    <!-- Academic Streams Section -->
    <section class="curriculum-streams-section">
        <div class="container philosophy-container">
            <div class="philosophy-header" style="text-align: left; margin-bottom: 20px;">
                <?php if (!empty($streams_sub)): ?>
                    <h4 class="philosophy-subtitle">
                        <span class="red-dash"></span> <?php echo e($streams_sub); ?>
                    </h4>
                <?php endif; ?>
                <?php if (!empty($streams_title)): ?>
                    <h2 class="philosophy-title" style="margin-bottom: 15px;"><?php echo e($streams_title); ?></h2>
                <?php endif; ?>
                <?php if (!empty($streams_desc)): ?>
                    <p class="philosophy-desc">
                        <?php echo nl2br(e($streams_desc)); ?>
                    </p>
                <?php endif; ?>
                <hr class="philosophy-divider" style="margin-top: 30px; margin-bottom: 0;">
            </div>

            <div class="streams-grid">
                <?php foreach ($streams_list as $stream): 
                    $streamImg = get_img($stream['image'] ?? null, 'Images/Science Stream.webp', $stream['title'] ?? 'Stream');
                    $imgSrc = !empty($streamImg['src']) ? asset_url($streamImg['src']) : asset_url('Images/Science Stream.webp');
                    $imgAlt = !empty($streamImg['alt']) ? $streamImg['alt'] : ($stream['title'] ?? 'Stream');
                    $sTitle = $stream['title'] ?? '';
                    $sBadge = $stream['badge'] ?? '';
                    $sDesc = $stream['desc'] ?? '';
                    $sHighlights = $stream['highlights'] ?? [];
                ?>
                    <div class="stream-card">
                        <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($imgAlt); ?>" class="stream-img" onerror="this.src='<?php echo asset_url('Images/Campus.webp'); ?>'">
                        <div class="stream-content">
                            <div class="stream-header-row">
                                <h3 class="stream-title"><?php echo e($sTitle); ?></h3>
                                <?php if (!empty($sBadge)): ?>
                                    <span class="stream-badge"><?php echo e($sBadge); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($sDesc)): ?>
                                <p class="stream-desc"><?php echo nl2br(e($sDesc)); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($sHighlights)): ?>
                                <ul class="stream-list">
                                    <?php foreach ($sHighlights as $hl): 
                                        $hlText = is_array($hl) ? ($hl['text'] ?? ($hl['title'] ?? '')) : (string)$hl;
                                        if (empty($hlText)) continue;
                                    ?>
                                        <li><?php echo e($hlText); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Innovative Pedagogy Section -->
    <section class="curriculum-pedagogy-section">
        <div class="container philosophy-container">
            <div class="philosophy-header">
                <?php if (!empty($pedagogy_sub)): ?>
                    <h4 class="philosophy-subtitle">
                        <span class="red-dash"></span> <?php echo e($pedagogy_sub); ?>
                    </h4>
                <?php endif; ?>
                <?php if (!empty($pedagogy_title)): ?>
                    <h2 class="philosophy-title" style="margin-bottom: 15px;"><?php echo e($pedagogy_title); ?></h2>
                <?php endif; ?>
                <?php if (!empty($pedagogy_desc)): ?>
                    <p class="philosophy-desc">
                        <?php echo nl2br(e($pedagogy_desc)); ?>
                    </p>
                <?php endif; ?>
                <hr class="philosophy-divider" style="margin-top: 30px; margin-bottom: 60px;">
            </div>

            <?php foreach ($pedagogy_blocks as $idx => $block): 
                $isReverse = ($idx % 2 === 1);
                $bImg = get_img($block['image'] ?? null, 'Images/Innovation & Tech.webp', $block['title'] ?? 'Pedagogy');
                $imgSrc = !empty($bImg['src']) ? asset_url($bImg['src']) : asset_url('Images/Innovation & Tech.webp');
                $imgAlt = !empty($bImg['alt']) ? $bImg['alt'] : ($block['title'] ?? 'Pedagogy');
                $bTitle = $block['title'] ?? '';
                $bDesc = $block['desc'] ?? '';
                $bPoints = $block['points'] ?? [];
            ?>
                <div class="pedagogy-row<?php echo $isReverse ? ' reverse' : ''; ?>">
                    <?php if (!$isReverse): ?>
                        <div class="pedagogy-img-col">
                            <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($imgAlt); ?>" onerror="this.src='<?php echo asset_url('Images/Campus.webp'); ?>'">
                        </div>
                    <?php endif; ?>

                    <div class="pedagogy-text-col">
                        <?php if (!empty($bTitle)): ?>
                            <h3 class="pedagogy-title"><?php echo e($bTitle); ?></h3>
                        <?php endif; ?>
                        <?php if (!empty($bDesc)): ?>
                            <p class="pedagogy-desc"><?php echo nl2br(e($bDesc)); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($bPoints)): ?>
                            <ul class="stream-list">
                                <?php foreach ($bPoints as $pt): 
                                    $pText = is_array($pt) ? ($pt['text'] ?? ($pt['title'] ?? '')) : (string)$pt;
                                    if (empty($pText)) continue;
                                ?>
                                    <li><?php echo e($pText); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <?php if ($isReverse): ?>
                        <div class="pedagogy-img-col">
                            <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($imgAlt); ?>" onerror="this.src='<?php echo asset_url('Images/Campus.webp'); ?>'">
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Creative Talents Section -->
    <section class="curriculum-talents-section">
        <div class="container philosophy-container">
            <div class="philosophy-header">
                <?php if (!empty($talents_sub)): ?>
                    <h4 class="philosophy-subtitle">
                        <span class="red-dash"></span> <?php echo e($talents_sub); ?>
                    </h4>
                <?php endif; ?>
                <?php if (!empty($talents_title)): ?>
                    <h2 class="philosophy-title" style="margin-bottom: 15px;"><?php echo e($talents_title); ?></h2>
                <?php endif; ?>
                <?php if (!empty($talents_desc)): ?>
                    <p class="philosophy-desc">
                        <?php echo nl2br(e($talents_desc)); ?>
                    </p>
                <?php endif; ?>
                <hr class="philosophy-divider" style="margin-top: 30px; margin-bottom: 0;">
            </div>

            <div class="talents-grid">
                <?php foreach ($talents_cards as $card): 
                    $cImg = get_img($card['image'] ?? null, 'Images/Sports & Athletics.webp', $card['title'] ?? 'Talent');
                    $imgSrc = !empty($cImg['src']) ? asset_url($cImg['src']) : asset_url('Images/Sports & Athletics.webp');
                    $imgAlt = !empty($cImg['alt']) ? $cImg['alt'] : ($card['title'] ?? 'Talent');
                    $cTitle = $card['title'] ?? '';
                    $cDesc = $card['desc'] ?? '';
                ?>
                    <div class="stream-card">
                        <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($imgAlt); ?>" class="stream-img" onerror="this.src='<?php echo asset_url('Images/Campus.webp'); ?>'">
                        <div class="stream-content">
                            <?php if (!empty($cTitle)): ?>
                                <h3 class="stream-title" style="margin-bottom: 15px;"><?php echo e($cTitle); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($cDesc)): ?>
                                <p class="stream-desc" style="margin-bottom: 0;"><?php echo nl2br(e($cDesc)); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Continuous Evaluation Section -->
    <section class="curriculum-evaluation-section">
        <div class="container philosophy-container">
            <div class="evaluation-header">
                <?php if (!empty($eval_sub)): ?>
                    <h4 class="evaluation-subtitle">
                        <span class="red-dash"></span> <?php echo e($eval_sub); ?>
                    </h4>
                <?php endif; ?>
                <?php if (!empty($eval_title)): ?>
                    <h2 class="evaluation-title"><?php echo e($eval_title); ?></h2>
                <?php endif; ?>
                <?php if (!empty($eval_desc)): ?>
                    <p class="evaluation-desc">
                        <?php echo nl2br(e($eval_desc)); ?>
                    </p>
                <?php endif; ?>
                <hr class="evaluation-divider">
            </div>

            <div class="evaluation-grid">
                <?php foreach ($eval_cards as $card): ?>
                    <div class="evaluation-card">
                        <span class="evaluation-num"><?php echo e($card['num'] ?? ''); ?></span>
                        <h3 class="evaluation-card-title"><?php echo e($card['title'] ?? ''); ?></h3>
                        <p class="evaluation-card-desc"><?php echo nl2br(e($card['desc'] ?? '')); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Pedagogical Mentors Section -->
    <section class="curriculum-mentors-section">
        <div class="container philosophy-container">
            <div class="philosophy-header">
                <?php if (!empty($mentors_sub)): ?>
                    <h4 class="philosophy-subtitle">
                        <span class="red-dash"></span> <?php echo e($mentors_sub); ?>
                    </h4>
                <?php endif; ?>
                <?php if (!empty($mentors_title)): ?>
                    <h2 class="philosophy-title" style="margin-bottom: 15px;"><?php echo e($mentors_title); ?></h2>
                <?php endif; ?>
                <?php if (!empty($mentors_desc)): ?>
                    <p class="philosophy-desc">
                        <?php echo nl2br(e($mentors_desc)); ?>
                    </p>
                <?php endif; ?>
                <hr class="philosophy-divider" style="margin-top: 30px; margin-bottom: 60px;">
            </div>

            <!-- Content Row (Text Left, Image Right) -->
            <div class="pedagogy-row reverse">
                <div class="pedagogy-text-col">
                    <?php if (!empty($mentors_title_mentoring)): ?>
                        <h3 class="pedagogy-title"><?php echo e($mentors_title_mentoring); ?></h3>
                    <?php endif; ?>
                    <?php if (!empty($mentors_desc_mentoring)): ?>
                        <p class="pedagogy-desc">
                            <?php echo nl2br(e($mentors_desc_mentoring)); ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($mentors_points)): ?>
                        <ul class="stream-list">
                            <?php foreach ($mentors_points as $pt): 
                                $pText = is_array($pt) ? ($pt['text'] ?? ($pt['title'] ?? '')) : (string)$pt;
                                if (empty($pText)) continue;
                            ?>
                                <li><?php echo e($pText); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
                <div class="pedagogy-img-col">
                    <img src="<?php echo e($mentors_img_src); ?>" alt="<?php echo e($mentors_img_alt); ?>" onerror="this.src='<?php echo asset_url('Images/Campus.webp'); ?>'">
                </div>
            </div>
        </div>
    </section>

    <!-- Triumphs Section -->
    <section class="curriculum-triumphs-section">
        <div class="container philosophy-container">
            <div class="philosophy-header">
                <?php if (!empty($triumphs_sub)): ?>
                    <h4 class="philosophy-subtitle">
                        <span class="red-dash"></span> <?php echo e($triumphs_sub); ?>
                    </h4>
                <?php endif; ?>
                <?php if (!empty($triumphs_title)): ?>
                    <h2 class="philosophy-title" style="margin-bottom: 15px;"><?php echo e($triumphs_title); ?></h2>
                <?php endif; ?>
                <?php if (!empty($triumphs_desc)): ?>
                    <p class="philosophy-desc">
                        <?php echo nl2br(e($triumphs_desc)); ?>
                    </p>
                <?php endif; ?>
                <hr class="philosophy-divider" style="margin-top: 30px; margin-bottom: 60px;">
            </div>

            <div class="triumphs-grid">
                <?php foreach ($triumphs_stats as $stat): ?>
                    <div class="triumph-card">
                        <h2 class="triumph-stat"><?php echo e($stat['stat'] ?? ''); ?></h2>
                        <h3 class="triumph-title"><?php echo e($stat['title'] ?? ''); ?></h3>
                        <p class="triumph-desc"><?php echo nl2br(e($stat['desc'] ?? '')); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA Banner Section -->
    <section class="curriculum-cta-section">
        <div class="container">
            <div class="curriculum-cta-banner">
                <div class="cta-banner-text">
                    <span class="cta-banner-badge">ADMISSIONS &amp; ACADEMICS</span>
                    <?php if (!empty($cta_title)): ?>
                        <h2 class="cta-banner-title"><?php echo e($cta_title); ?></h2>
                    <?php endif; ?>
                    <?php if (!empty($cta_desc)): ?>
                        <p class="cta-banner-desc"><?php echo nl2br(e($cta_desc)); ?></p>
                    <?php endif; ?>
                </div>
                <div class="cta-banner-actions">
                    <?php if (!empty($cta_btn['text'])): ?>
                        <a href="<?php echo e($cta_btn['link'] ?? ($cta_btn['url'] ?? 'contact-us.php')); ?>" class="cta-banner-btn-primary">
                            <span><?php echo e($cta_btn['text']); ?></span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($cta_secondary['text'])): 
                        $isVisit = stripos($cta_secondary['text'], 'visit') !== false;
                        $modalClass = $isVisit ? 'open-visit-modal' : 'open-enquiry-modal';
                        $secLink = (!empty($cta_secondary['link']) && !in_array($cta_secondary['link'], ['#', '#visit', '#enquiry'], true)) ? $cta_secondary['link'] : ($isVisit ? '#visit' : '#enquiry');
                    ?>
                        <a href="<?php echo e($secLink); ?>" class="cta-banner-btn-outline <?php echo $modalClass; ?>">
                            <span><?php echo e($cta_secondary['text']); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
