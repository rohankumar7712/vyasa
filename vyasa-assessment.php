<?php
// ========================================================
// VYASA - ACADEMIC ASSESSMENTS & EVALUATION FRAMEWORK - VYASA
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_sections = get_page_sections('vyasa-assessment');

$hero = $page_sections['hero_section'] ?? $page_sections['hero'] ?? [];
$holistic = $page_sections['holistic_progress_section'] ?? $page_sections['holistic_progress'] ?? [];
$framework = $page_sections['framework_section'] ?? $page_sections['framework'] ?? [];
$grading = $page_sections['grading_scale_section'] ?? $page_sections['grading_scale'] ?? [];
$calendar = $page_sections['calendar_section'] ?? $page_sections['calendar'] ?? [];
$support = $page_sections['support_ecosystem_section'] ?? $page_sections['support_ecosystem'] ?? [];
$cta = $page_sections['cta_banner_section'] ?? $page_sections['cta_banner'] ?? $page_sections['cta'] ?? [];

// Hero elements
$hero_bg = get_img($hero['bg_image'] ?? null, 'Images/Campus.webp', 'Assessment Hero Background');
$hero_bg_src = !empty($hero_bg['src']) ? asset_url($hero_bg['src']) : asset_url('Images/Campus.webp');
$hero_badge = $hero['badge'] ?? 'OUR FRAMEWORK';
$hero_title = $hero['title'] ?? 'Assessment & Grading System';
$hero_desc = $hero['desc'] ?? 'How we measure progress and success.';

// Holistic Progress elements
$holistic_sub = $holistic['subtitle'] ?? 'EVALUATION STRATEGY';
$holistic_title = $holistic['title'] ?? 'Holistic Progress & Continuous Growth';
$holistic_desc = $holistic['desc'] ?? "We track every student's intellectual, emotional, and social development across their journey to ensure well-rounded achievement.";
$holistic_img = get_img($holistic['image'] ?? null, 'Images/Modern Laboratories.webp', 'Holistic Progress');
$holistic_img_src = !empty($holistic_img['src']) ? asset_url($holistic_img['src']) : asset_url('Images/Modern Laboratories.webp');
$holistic_img_alt = !empty($holistic_img['alt']) ? $holistic_img['alt'] : 'Holistic Progress';
$holistic_subheading = $holistic['subheading'] ?? 'Our Core Philosophies';
$holistic_subheading_desc = $holistic['subheading_desc'] ?? 'Our evaluation frameworks extend far beyond traditional testing. We believe that true learning requires active participation, creative problem solving, and consistent effort.';
$holistic_points = $holistic['points'] ?? [
    ['text' => 'Regular Formative Assessments instead of high-stakes exams'],
    ['text' => 'Emphasis on collaborative projects and oral presentations'],
    ['text' => 'Development of portfolios to showcase long-term progress'],
    ['text' => 'Continuous feedback loops involving students, parents, and teachers']
];

// Evaluation Framework elements
$fw_sub = $framework['subtitle'] ?? 'ASSESSMENT METHODS';
$fw_title = $framework['title'] ?? 'Multi-Dimensional Evaluation Framework';
$fw_desc = $framework['desc'] ?? 'Our varied assessment methods ensure every learning style is supported and evaluated accurately.';
$fw_cards = $framework['cards'] ?? [];

// Grading Scale elements
$grading_sub = $grading['subtitle'] ?? 'SCORING METRICS';
$grading_title = $grading['title'] ?? 'Transparent Grading Scale';
$grading_desc = $grading['desc'] ?? 'We use a clearly defined metric system to ensure grades are objective, transparent, and standardized.';
$grading_rows = $grading['rows'] ?? [
    ['grade' => 'A1', 'marks_range' => '91% - 100%', 'descriptor' => 'Exceptional / Outstanding', 'grade_point' => '10.0'],
    ['grade' => 'A2', 'marks_range' => '81% - 90%', 'descriptor' => 'Excellent Performance', 'grade_point' => '9.0'],
    ['grade' => 'B1', 'marks_range' => '71% - 80%', 'descriptor' => 'Very Good Conceptual Depth', 'grade_point' => '8.0'],
    ['grade' => 'B2', 'marks_range' => '61% - 70%', 'descriptor' => 'Good / Competent', 'grade_point' => '7.0'],
    ['grade' => 'C1', 'marks_range' => '51% - 60%', 'descriptor' => 'Satisfactory / Improving', 'grade_point' => '6.0'],
    ['grade' => 'C2', 'marks_range' => '33% - 50%', 'descriptor' => 'Needs Consistent Mentoring', 'grade_point' => '5.0']
];

// Calendar elements
$cal_sub = $calendar['subtitle'] ?? 'IMPORTANT DATES';
$cal_title = $calendar['title'] ?? 'Upcoming Evaluation Calendar';
$cal_desc = $calendar['desc'] ?? 'Stay informed about the critical milestones, exams, and project submission deadlines for the upcoming term.';
$cal_events = $calendar['events'] ?? [];

// Support Ecosystem elements
$sup_sub = $support['subtitle'] ?? 'ACADEMIC SUPPORT';
$sup_title = $support['title'] ?? 'Support Ecosystem & Remediations';
$sup_desc = $support['desc'] ?? 'We ensure no child is left behind. Our tailored support programs assist students who need extra guidance.';
$sup_subheading = $support['subheading'] ?? 'Remedial Care & PTMA';
$sup_subheading_desc = $support['subheading_desc'] ?? 'Vyasa is built on the foundation of inclusive learning. For students facing academic hurdles, we construct personalized remediation strategies.';
$sup_quote = $support['quote'] ?? '"Our goal is not just to grade students, but to guide them. If a student struggles, it is an opportunity for us to adapt our teaching methods, not a failure of the child."';
$sup_quote_author = $support['quote_author'] ?? 'DR. MEERA SUNDARAM, HEAD OF ACADEMICS';
$sup_points = $support['points'] ?? [
    ['text' => 'After-school remedial classes with specialized tutors'],
    ['text' => 'Psychological support and academic stress counseling'],
    ['text' => 'Detailed action plans developed jointly during PTMA meetings'],
    ['text' => 'Peer-mentoring networks allowing students to learn from peers']
];
$sup_img = get_img($support['image'] ?? null, 'Images/The Fingerprint Ecosystem.webp', 'Support Ecosystem');
$sup_img_src = !empty($sup_img['src']) ? asset_url($sup_img['src']) : asset_url('Images/The Fingerprint Ecosystem.webp');
$sup_img_alt = !empty($sup_img['alt']) ? $sup_img['alt'] : 'Support Ecosystem';

// CTA Banner elements
$cta_title = $cta['title'] ?? 'Experience the Vyasa Difference';
$cta_desc = $cta['desc'] ?? 'Curious about how our assessment system can benefit your child? Reach out to our admissions team for a detailed breakdown or schedule a personalized campus walkthrough.';
$cta_primary = get_btn($cta['primary_btn'] ?? null, 'Admissions Counseling', 'contact-us.php');
$cta_secondary = get_btn($cta['secondary_btn'] ?? null, 'Download Brochure', '#');

$page_title = "Academic Assessments & Evaluation Framework - Vyasa";
$active_nav = "about";
$extra_css = ['css/pages/home.css', 'css/pages/vyasa-assessment.css'];

require_once __DIR__ . '/includes/header.php';
?>

    <section class="hero-section assessment-hero" style="background: url('<?php echo e($hero_bg_src); ?>') no-repeat center center/cover;">
        <div class="hero-overlay"></div>
        <div class="container hero-container">
            <!-- Navigation Bar -->
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <!-- Main Content -->
            <div class="assessment-hero-content">
                <?php if (!empty($hero_badge)): ?>
                    <span class="assessment-badge"><?php echo e($hero_badge); ?></span>
                <?php endif; ?>
                <?php if (!empty($hero_title)): ?>
                    <h1 class="assessment-hero-title"><?php echo e($hero_title); ?></h1>
                <?php endif; ?>
                <?php if (!empty($hero_desc)): ?>
                    <p class="assessment-hero-desc">
                        <?php echo nl2br(e($hero_desc)); ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Section 1: Holistic Progress -->
    <section class="assessment-section">
        <div class="container assessment-container">
            <div class="assessment-header">
                <h4 class="assessment-subtitle">
                    <span class="red-dash"></span> <?php echo e($holistic_sub); ?>
                </h4>
                <h2 class="assessment-title"><?php echo e($holistic_title); ?></h2>
                <p class="assessment-desc"><?php echo nl2br(e($holistic_desc)); ?></p>
                <hr class="assessment-divider">
            </div>

            <div class="assessment-row">
                <div class="assessment-col">
                    <img src="<?php echo e($holistic_img_src); ?>" alt="<?php echo e($holistic_img_alt); ?>" onerror="this.src='<?php echo asset_url('Images/Campus.webp'); ?>'">
                </div>
                <div class="assessment-col">
                    <h3 class="assessment-subheading"><?php echo e($holistic_subheading); ?></h3>
                    <p class="assessment-desc" style="margin-bottom: 25px;"><?php echo nl2br(e($holistic_subheading_desc)); ?></p>
                    <ul class="assessment-list">
                        <?php foreach ($holistic_points as $pt): 
                            $text = is_array($pt) ? ($pt['text'] ?? ($pt['title'] ?? '')) : (string)$pt;
                            if (empty($text)) continue;
                        ?>
                            <li><?php echo e($text); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Multi-Dimensional Evaluation Framework -->
    <section class="assessment-section bg-light">
        <div class="container assessment-container">
            <div class="assessment-header">
                <h4 class="assessment-subtitle">
                    <span class="red-dash"></span> <?php echo e($fw_sub); ?>
                </h4>
                <h2 class="assessment-title"><?php echo e($fw_title); ?></h2>
                <p class="assessment-desc"><?php echo nl2br(e($fw_desc)); ?></p>
                <hr class="assessment-divider">
            </div>

            <div class="framework-grid">
                <?php foreach ($fw_cards as $card): 
                    $cardImg = get_img($card['image'] ?? null, 'Images/Science Stream.webp', $card['title'] ?? 'Assessment Card');
                    $imgSrc = !empty($cardImg['src']) ? asset_url($cardImg['src']) : asset_url('Images/Science Stream.webp');
                    $imgAlt = !empty($cardImg['alt']) ? $cardImg['alt'] : ($card['title'] ?? 'Assessment Card');
                    $cardTitle = $card['title'] ?? '';
                    $cardBadge = $card['badge'] ?? '';
                    $cardDesc = $card['desc'] ?? ($card['description'] ?? '');
                ?>
                    <div class="framework-card">
                        <img src="<?php echo e($imgSrc); ?>" alt="<?php echo e($imgAlt); ?>" class="framework-img" onerror="this.src='<?php echo asset_url('Images/Campus.webp'); ?>'">
                        <div class="framework-content">
                            <div class="framework-header-row">
                                <h3 class="framework-title"><?php echo e($cardTitle); ?></h3>
                                <?php if (!empty($cardBadge)): ?>
                                    <span class="framework-badge"><?php echo e($cardBadge); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($cardDesc)): ?>
                                <p class="framework-desc"><?php echo nl2br(e($cardDesc)); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Section 3: Transparent Grading Scale -->
    <section class="assessment-section">
        <div class="container assessment-container">
            <div class="assessment-header">
                <h4 class="assessment-subtitle">
                    <span class="red-dash"></span> <?php echo e($grading_sub); ?>
                </h4>
                <h2 class="assessment-title"><?php echo e($grading_title); ?></h2>
                <p class="assessment-desc"><?php echo nl2br(e($grading_desc)); ?></p>
                <hr class="assessment-divider">
            </div>

            <div class="grading-table-wrapper">
                <table class="grading-table">
                    <thead>
                        <tr>
                            <th>Grade</th>
                            <th>Marks Range</th>
                            <th>Descriptor</th>
                            <th>Grade Point</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($grading_rows as $row): ?>
                            <tr>
                                <td data-label="Grade"><?php echo e($row['grade'] ?? ''); ?></td>
                                <td data-label="Marks Range"><?php echo e($row['marks_range'] ?? ''); ?></td>
                                <td data-label="Descriptor"><?php echo e($row['descriptor'] ?? ''); ?></td>
                                <td data-label="Grade Point"><?php echo e($row['grade_point'] ?? ''); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Section 4: Upcoming Evaluation Calendar -->
    <section class="assessment-section bg-light">
        <div class="container assessment-container">
            <div class="assessment-header">
                <h4 class="assessment-subtitle">
                    <span class="red-dash"></span> <?php echo e($cal_sub); ?>
                </h4>
                <h2 class="assessment-title"><?php echo e($cal_title); ?></h2>
                <p class="assessment-desc"><?php echo nl2br(e($cal_desc)); ?></p>
                <hr class="assessment-divider">
            </div>

            <div class="calendar-list">
                <?php foreach ($cal_events as $event): ?>
                    <div class="calendar-card">
                        <div class="calendar-left">
                            <div class="calendar-title"><?php echo e($event['title'] ?? ''); ?></div>
                            <div class="calendar-date"><?php echo e($event['date'] ?? ''); ?></div>
                        </div>
                        <div class="calendar-right">
                            <div class="calendar-desc-title"><?php echo e($event['headline'] ?? ''); ?></div>
                            <p class="calendar-desc"><?php echo nl2br(e($event['desc'] ?? '')); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Section 5: Support Ecosystem & Remediations -->
    <section class="assessment-section">
        <div class="container assessment-container">
            <div class="assessment-header text-center">
                <h4 class="assessment-subtitle">
                    <span class="red-dash"></span> <?php echo e($sup_sub); ?>
                </h4>
                <h2 class="assessment-title"><?php echo e($sup_title); ?></h2>
                <p class="assessment-desc"><?php echo nl2br(e($sup_desc)); ?></p>
                <hr class="assessment-divider">
            </div>

            <div class="assessment-row">
                <div class="assessment-col">
                    <h3 class="assessment-subheading"><?php echo e($sup_subheading); ?></h3>
                    <p class="assessment-desc"><?php echo nl2br(e($sup_subheading_desc)); ?></p>
                    
                    <?php if (!empty($sup_quote)): ?>
                        <div class="quote-box">
                            <p class="quote-text"><?php echo e($sup_quote); ?></p>
                            <?php if (!empty($sup_quote_author)): ?>
                                <div class="quote-author">
                                    <span class="red-dash"></span> <?php echo e($sup_quote_author); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <ul class="assessment-list">
                        <?php foreach ($sup_points as $pt): 
                            $text = is_array($pt) ? ($pt['text'] ?? ($pt['title'] ?? '')) : (string)$pt;
                            if (empty($text)) continue;
                        ?>
                            <li><?php echo e($text); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="assessment-col">
                    <img src="<?php echo e($sup_img_src); ?>" alt="<?php echo e($sup_img_alt); ?>" onerror="this.src='<?php echo asset_url('Images/Campus.webp'); ?>'">
                </div>
            </div>
        </div>
    </section>

    <!-- Section 6: CTA Banner -->
    <section class="assessment-section bg-light">
        <div class="container assessment-container">
            <div class="assessment-cta-banner">
                <div class="cta-banner-text">
                    <?php if (!empty($cta_title)): ?>
                        <h2 class="cta-banner-title"><?php echo e($cta_title); ?></h2>
                    <?php endif; ?>
                    <?php if (!empty($cta_desc)): ?>
                        <p class="cta-banner-desc"><?php echo nl2br(e($cta_desc)); ?></p>
                    <?php endif; ?>
                </div>
                <div class="cta-actions">
                    <?php if (!empty($cta_primary['text'])): ?>
                        <a href="<?php echo e($cta_primary['link'] ?? ($cta_primary['url'] ?? 'contact-us.php')); ?>" class="cta-btn-primary"><?php echo e($cta_primary['text']); ?></a>
                    <?php endif; ?>
                    <?php if (!empty($cta_secondary['text'])): ?>
                        <a href="<?php echo e($cta_secondary['link'] ?? ($cta_secondary['url'] ?? '#')); ?>" class="cta-btn-outline"><?php echo e($cta_secondary['text']); ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
