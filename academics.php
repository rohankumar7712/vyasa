<?php
// ========================================================
// VYASA - DYNAMIC ACADEMICS PAGE
// Powered by config/page_schemas.json & MySQL page_sections
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_title = "Academics - Vyasa International & PU College";
$page_desc  = "Vyasa International School implements advanced learning structures designed to cultivate critical inquiry, technical proficiency, and global citizenship from Kindergarten through Higher Secondary.";
$active_nav = "academics";
$extra_css  = ['css/pages/home.css', 'css/pages/acedemics.css'];

$academicsSections = get_page_sections('academics');

// 01. Hero Section
$hero = $academicsSections['hero_section'] ?? ($academicsSections['hero'] ?? []);
$heroYellow = $hero['heading_yellow'] ?? 'ACADEMICS.';
$heroRed    = $hero['heading_red'] ?? 'NURTURING.';
$heroWhite  = $hero['heading_white'] ?? 'EXCELLING.';
$heroSub    = $hero['sub_heading'] ?? 'Rigorous Standards. Holistic Intellectual Foundations.';
$heroDesc   = $hero['description'] ?? 'Vyasa International School implements advanced learning structures designed to cultivate critical inquiry, technical proficiency, and global citizenship from Kindergarten through Higher Secondary.';
$heroBtn    = get_btn($hero['button'] ?? null, 'View Curriculum Programs', 'vyasa-curriculum.php');

// 02. Academic Framework Section
$fw_sec = $academicsSections['framework_section'] ?? ($academicsSections['framework'] ?? []);
$fwSub   = $fw_sec['subtitle'] ?? 'ACADEMIC FRAMEWORK';
$fwTitle = $fw_sec['title'] ?? 'A Seamless Continuum of CBSE Excellence';
$fwDesc  = $fw_sec['description'] ?? 'Our curriculum model values systematic discovery over simple retention. Designed to align with the CBSE National Board guidelines, we nurture deep competency in scientific, literary, and social parameters.';
$fwStages = !empty($fw_sec['stages']) && is_array($fw_sec['stages']) ? $fw_sec['stages'] : [];

// 03. Philosophy Section
$phil_sec = $academicsSections['philosophy_section'] ?? ($academicsSections['philosophy'] ?? []);
$philSub   = $phil_sec['subtitle'] ?? 'OUR PHILOSOPHY';
$philTitle = $phil_sec['title'] ?? 'Inquiry as the Compass';
$philDesc  = $phil_sec['description'] ?? 'At Vyasa, we believe that education is not the simple replication of validated data. Our philosophy posits each student as an independent investigator, equipped with analytical rigor and guided by high ethical values to shape a progressive global community.';
$philQuote = $phil_sec['quote'] ?? 'Education is not the filling of a pail, but the lighting of a fire.';
$philAuthor = $phil_sec['quote_author'] ?? 'W.B. YEATS';
$philImg   = get_img($phil_sec['image'] ?? null, 'Images/Primary School.webp', 'Students with globe');

// 04. Evaluation Systems Section
$eval_sec = $academicsSections['evaluation_section'] ?? ($academicsSections['evaluation'] ?? []);
$evalSub   = $eval_sec['subtitle'] ?? 'EVALUATION SYSTEMS';
$evalTitle = $eval_sec['title'] ?? 'Continuous, Constructive Feedback';
$evalMainTitle  = $eval_sec['main_title'] ?? 'Assessment Weightage';
$evalTotalScore = $eval_sec['total_score'] ?? '100%';
$evalCards = !empty($eval_sec['eval_cards']) && is_array($eval_sec['eval_cards']) ? $eval_sec['eval_cards'] : [];

// 05. Examination Structure Section
$exam_sec = $academicsSections['examination_section'] ?? ($academicsSections['examination'] ?? []);
$examSub   = $exam_sec['subtitle'] ?? 'EXAMINATION STRUCTURE';
$examTitle = $exam_sec['title'] ?? 'Rigorous Standards, Calm Preparation';
$examCards = !empty($exam_sec['exams']) && is_array($exam_sec['exams']) ? $exam_sec['exams'] : [];
$defaultExamIcons = [
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>',
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>',
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle></svg>'
];

// 06. Chronology Section
$chrono_sec = $academicsSections['chronology_section'] ?? ($academicsSections['chronology'] ?? []);
$chSub   = $chrono_sec['subtitle'] ?? 'CHRONOLOGY';
$chTitle = $chrono_sec['title'] ?? 'Academic Year Milestones';
$chMilestones = !empty($chrono_sec['milestones']) && is_array($chrono_sec['milestones']) ? $chrono_sec['milestones'] : [];

// 07. Subject Catalogue Section
$cat_sec = $academicsSections['subject_catalogue_section'] ?? ($academicsSections['subject_catalogue'] ?? []);
$catSub   = $cat_sec['subtitle'] ?? 'SUBJECT CATALOGUE';
$catTitle = $cat_sec['title'] ?? 'Core Disciplinary Tracks';
$catTracks = !empty($cat_sec['tracks']) && is_array($cat_sec['tracks']) ? $cat_sec['tracks'] : [];

// 08. STEM Initiatives Section
$stem_sec = $academicsSections['stem_section'] ?? ($academicsSections['stem'] ?? []);
$stemSub   = $stem_sec['subtitle'] ?? 'STEM INITIATIVES';
$stemTitle = $stem_sec['title'] ?? 'Science, Technology, Engineering & Math';
$stemCardTitle = $stem_sec['card_title'] ?? 'Fostering Quantitative Inquiry';
$stemCardDesc  = $stem_sec['card_desc'] ?? 'Our STEM framework integrates complex theory with active, hands-on applications. Rather than teaching mathematics and sciences as compartmentalized silos, we merge them into unified problem-solving challenges that reflect real-world engineering paradigms.';
$stemBtn   = get_btn($stem_sec['button'] ?? null, 'Download STEM Prospectus →', 'assets/docs/STEM-Prospectus.pdf');
$stemImg   = get_img($stem_sec['image'] ?? null, 'Images/Modern Laboratories.webp', 'STEM Laboratory');

// 09. Computational Labs Section
$comp_sec = $academicsSections['computational_section'] ?? ($academicsSections['computational'] ?? []);
$compSub   = $comp_sec['subtitle'] ?? 'COMPUTATIONAL LABS';
$compTitle = $comp_sec['title'] ?? 'Building the Builders of Tomorrow';
$compCardTitle = $comp_sec['card_title'] ?? 'Vyasa Robotics Lab';
$compCardDesc  = $comp_sec['card_desc'] ?? 'Equipped with modern engineering kits, 3D printing workspaces, and computational logic systems, our Robotics Lab introduces students to algorithmic design, spatial mechanics, and Python-driven logic starting in the middle school grades.';
$compFeatures  = !empty($comp_sec['features']) && is_array($comp_sec['features']) ? $comp_sec['features'] : [];
$compImg   = get_img($comp_sec['image'] ?? null, 'Images/Innovation & Tech.webp', 'Robotics Lab');

// 10. AI Curriculum Section
$ai_sec = $academicsSections['ai_curriculum_section'] ?? ($academicsSections['ai_curriculum'] ?? []);
$aiSub   = $ai_sec['subtitle'] ?? 'FUTURISTIC SKILLS';
$aiTitle = $ai_sec['title'] ?? 'Artificial Intelligence Curriculum';
$aiBadge = $ai_sec['badge_label'] ?? 'APPLIED ML & NEURAL NETS';
$aiCardTitle = $ai_sec['card_title'] ?? 'Empowering Minds in the Age of Intelligent Systems';
$aiCardDesc  = $ai_sec['card_desc'] ?? 'We teach the conceptual math, statistical probabilities, and moral frameworks behind AI systems. High school students write foundational machine learning algorithms, validating the theories that drive modern data structures.';
$aiMetrics   = !empty($ai_sec['hud_metrics']) && is_array($ai_sec['hud_metrics']) ? $ai_sec['hud_metrics'] : [];
$aiImg   = get_img($ai_sec['image'] ?? null, 'Images/Innovation & Tech.webp', 'AI Lab');

// 11. Language Studies Section
$lang_sec = $academicsSections['language_section'] ?? ($academicsSections['language'] ?? []);
$langSub   = $lang_sec['subtitle'] ?? 'LANGUAGE STUDIES';
$langTitle = $lang_sec['title'] ?? 'A Multilingual Lens on a Global World';
$langItems = !empty($lang_sec['languages']) && is_array($lang_sec['languages']) ? $lang_sec['languages'] : [];

// 12. Future Pathways Section
$path_sec = $academicsSections['future_pathways_section'] ?? ($academicsSections['future_pathways'] ?? []);
$pathSub   = $path_sec['subtitle'] ?? 'FUTURE PATHWAYS';
$pathTitle = $path_sec['title'] ?? 'Strategic Counselling & Placements';
$roadTitle = $path_sec['roadmap_title'] ?? 'Career Guidance Roadmap';
$roadItems = !empty($path_sec['roadmap_items']) && is_array($path_sec['roadmap_items']) ? $path_sec['roadmap_items'] : [];
$pathImg   = get_img($path_sec['image'] ?? null, 'Images/Smart Classrooms.webp', 'Counseling Session');
$pathBadge = $path_sec['image_badge'] ?? 'ON-CAMPUS FAIRS';

// 13. Academic Laurels Section
$laur_sec = $academicsSections['laurels_section'] ?? ($academicsSections['laurels'] ?? []);
$laurSub   = $laur_sec['subtitle'] ?? 'ACADEMIC LAURELS';
$laurTitle = $laur_sec['title'] ?? 'Olympiad Specialized Coaching';
$laurItems = !empty($laur_sec['laurels']) && is_array($laur_sec['laurels']) ? $laur_sec['laurels'] : [];

// 14. Knowledge Commons Section
$know_sec = $academicsSections['knowledge_section'] ?? ($academicsSections['knowledge'] ?? []);
$knowSub   = $know_sec['subtitle'] ?? 'KNOWLEDGE SANCTUARY';
$knowTitle = $know_sec['title'] ?? 'The Vyasa Knowledge Commons';
$knowCardTitle = $know_sec['card_title'] ?? 'Digital & Physical Literature Collections';
$knowCardDesc  = $know_sec['card_desc'] ?? 'More than just physical shelves, our library is an integrated information commons. With over 25,000 research volumes, full subscriptions to digital learning databases, and comfortable silent study alcoves.';
$knowBtn   = get_btn($know_sec['button'] ?? null, 'Browse Reading Program →', 'resources.php');
$knowImg   = get_img($know_sec['image'] ?? null, 'Images/Library.webp', 'Library');

// 15. Digital Classrooms Section
$dig_sec = $academicsSections['digital_section'] ?? ($academicsSections['digital'] ?? []);
$digSub   = $dig_sec['subtitle'] ?? 'DIGITAL CLASSROOMS';
$digTitle = $dig_sec['title'] ?? 'Virtual Systems & Smart Classrooms';
$digCardTitle = $dig_sec['card_title'] ?? 'Integrating Technology & Learning';
$digCardDesc  = $dig_sec['card_desc'] ?? 'Every academic studio on our campus is equipped with highly responsive smartboards, digital audio pathways, and high-speed internet links. Our students use consolidated learning management systems to submit academic deliverables and receive deep qualitative feedback.';
$digBadges = !empty($dig_sec['badges']) && is_array($dig_sec['badges']) ? $dig_sec['badges'] : [];
$digImg   = get_img($dig_sec['image'] ?? null, 'Images/Smart Classrooms.webp', 'Smart Classroom');

require_once __DIR__ . '/includes/header.php';
?>

    <!-- 01. Academics Hero Section -->
    <section class="academics-hero-section">
        <div class="academics-hero-overlay"></div>

        <div class="container academics-hero-container">
            <!-- Navigation Bar -->
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <!-- Main Content -->
            <div class="academics-hero-content">
                <h1 class="academics-main-heading">
                    <span class="yellow-text"><?php echo e($heroYellow); ?></span><br>
                    <span class="red-text"><?php echo e($heroRed); ?></span><br>
                    <span class="white-text"><?php echo e($heroWhite); ?></span>
                </h1>
                
                <h2 class="academics-sub-heading"><?php echo e($heroSub); ?></h2>
                
                <p class="academics-description">
                    <?php echo e($heroDesc); ?>
                </p>

                <a href="<?php echo e($heroBtn['link']); ?>" class="view-programs-btn">
                    <?php echo e($heroBtn['text']); ?> 
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- 02. Academic Framework Section -->
    <section class="academic-framework-section">
        <div class="container framework-container">
            <span class="framework-subtitle"><?php echo e($fwSub); ?></span>
            <h2 class="framework-title"><?php echo render_heading_with_breaks($fwTitle); ?></h2>
            <p class="framework-description">
                <?php echo e($fwDesc); ?>
            </p>

            <div class="framework-stages">
                <?php foreach ($fwStages as $stage): ?>
                <div class="framework-card">
                    <div class="stage-number"><?php echo e($stage['number'] ?? ''); ?></div>
                    <div class="stage-content">
                        <h3 class="stage-title"><?php echo e($stage['title'] ?? ''); ?></h3>
                        <span class="stage-grades"><?php echo e($stage['grades'] ?? ''); ?></span>
                        <p class="stage-desc"><?php echo e($stage['desc'] ?? ''); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 03. Philosophy Section -->
    <section class="philosophy-section">
        <div class="container">
            <div class="philosophy-content">
                <span class="philosophy-subtitle"><?php echo e($philSub); ?></span>
                <h2 class="philosophy-title"><?php echo render_heading_with_breaks($philTitle); ?></h2>
                <p class="philosophy-description">
                    <?php echo e($philDesc); ?>
                </p>

                <div class="vision-quote" style="margin-bottom: 60px;">
                    <p>"<?php echo e(trim($philQuote, '"')); ?>"</p>
                    <span class="quote-author"><span class="quote-line"></span> <?php echo e($philAuthor); ?></span>
                </div>
            </div>

            <div class="philosophy-image-wrapper">
                <img src="<?php echo asset_url($philImg['src']); ?>" alt="<?php echo e($philImg['alt']); ?>" class="philosophy-img">
            </div>
        </div>
    </section>

    <!-- 04. Evaluation Systems Section -->
    <section class="evaluation-section">
        <div class="container">
            <span class="evaluation-subtitle"><?php echo e($evalSub); ?></span>
            <h2 class="evaluation-title"><?php echo render_heading_with_breaks($evalTitle); ?></h2>

            <div class="evaluation-box">
                <div class="evaluation-header">
                    <h3 class="eval-main-title"><?php echo e($evalMainTitle); ?></h3>
                    <span class="eval-total-score"><?php echo e($evalTotalScore); ?></span>
                </div>
                
                <div class="evaluation-grid">
                    <?php foreach ($evalCards as $card): ?>
                    <div class="eval-card">
                        <div class="eval-card-header">
                            <h4 class="eval-card-title"><?php echo e($card['title'] ?? ''); ?></h4>
                            <span class="eval-card-score"><?php echo e($card['score'] ?? ''); ?></span>
                        </div>
                        <p class="eval-card-desc"><?php echo e($card['desc'] ?? ''); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 05. Examination Structure Section -->
    <section class="examination-section">
        <div class="container">
            <span class="examination-subtitle"><?php echo e($examSub); ?></span>
            <h2 class="examination-title"><?php echo render_heading_with_breaks($examTitle); ?></h2>

            <div class="examination-list">
                <?php foreach ($examCards as $idx => $ex): 
                    $examSvg = $defaultExamIcons[$idx % count($defaultExamIcons)];
                ?>
                <div class="exam-card">
                    <div class="exam-icon-wrapper">
                        <?php echo $examSvg; ?>
                    </div>
                    <div class="exam-content">
                        <div class="exam-header-info">
                            <h3 class="exam-card-title"><?php echo e($ex['title'] ?? ''); ?></h3>
                            <span class="exam-card-date"><?php echo e($ex['date_badge'] ?? ''); ?></span>
                        </div>
                        <p class="exam-card-desc"><?php echo e($ex['desc'] ?? ''); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 06. Chronology Section -->
    <section class="chronology-section">
        <div class="container">
            <div class="chronology-header">
                <span class="chronology-subtitle"><?php echo e($chSub); ?></span>
                <h2 class="chronology-title"><?php echo render_heading_with_breaks($chTitle); ?></h2>
            </div>

            <div class="chronology-timeline">
                <div class="chronology-line"></div>
                
                <div class="chronology-items">
                    <?php foreach ($chMilestones as $m): ?>
                    <div class="chronology-item">
                        <div class="chronology-marker">
                            <div class="chronology-dot"></div>
                        </div>
                        <h4 class="chronology-item-title"><?php echo e($m['title'] ?? ''); ?></h4>
                        <span class="chronology-item-date"><?php echo e($m['date'] ?? ''); ?></span>
                        <span class="chronology-item-label"><?php echo e($m['label'] ?? ''); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 07. Subject Catalogue Section -->
    <section class="subject-catalogue-section">
        <div class="container">
            <span class="catalogue-subtitle"><?php echo e($catSub); ?></span>
            <h2 class="catalogue-title"><?php echo render_heading_with_breaks($catTitle); ?></h2>

            <div class="catalogue-list">
                <?php foreach ($catTracks as $tr): ?>
                <div class="track-card">
                    <div class="track-line <?php echo e($tr['color_class'] ?? 'track-line-red'); ?>"></div>
                    <div class="track-content">
                        <div class="track-info">
                            <h3 class="track-title"><?php echo e($tr['title'] ?? ''); ?></h3>
                            <p class="track-desc"><?php echo e($tr['desc'] ?? ''); ?></p>
                        </div>
                        <div class="track-topics"><?php echo e($tr['topics'] ?? ''); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 08. STEM Initiatives Section -->
    <section class="stem-section">
        <div class="container">
            <span class="stem-subtitle"><?php echo e($stemSub); ?></span>
            <h2 class="stem-title"><?php echo render_heading_with_breaks($stemTitle); ?></h2>

            <div class="stem-hero-block">
                <img src="<?php echo asset_url($stemImg['src']); ?>" alt="<?php echo e($stemImg['alt']); ?>" class="stem-bg-img">
                <div class="stem-glass-card">
                    <h3 class="stem-card-title"><?php echo e($stemCardTitle); ?></h3>
                    <p class="stem-card-desc">
                        <?php echo e($stemCardDesc); ?>
                    </p>
                    <a href="<?php echo e($stemBtn['link']); ?>" class="stem-download-btn"><?php echo e($stemBtn['text']); ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- 09. Computational Labs Section -->
    <section class="computational-section">
        <div class="container">
            <span class="comp-subtitle"><?php echo e($compSub); ?></span>
            <h2 class="comp-title"><?php echo render_heading_with_breaks($compTitle); ?></h2>

            <div class="comp-hero-block">
                <img src="<?php echo asset_url($compImg['src']); ?>" alt="<?php echo e($compImg['alt']); ?>" class="comp-bg-img">
                <div class="comp-glass-card">
                    <h3 class="comp-card-title"><?php echo e($compCardTitle); ?></h3>
                    <p class="comp-card-desc">
                        <?php echo e($compCardDesc); ?>
                    </p>
                    <?php if (!empty($compFeatures)): ?>
                    <ul class="comp-features-list">
                        <?php foreach ($compFeatures as $feat): ?>
                        <li><?php echo e(is_array($feat) ? ($feat['text'] ?? '') : $feat); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. AI Curriculum Section -->
    <section class="ai-curriculum-section">
        <div class="container">
            <span class="ai-subtitle"><?php echo e($aiSub); ?></span>
            <h2 class="ai-title"><?php echo render_heading_with_breaks($aiTitle); ?></h2>

            <div class="ai-hero-block">
                <div class="ai-bg-overlay"></div>
                <img src="<?php echo asset_url($aiImg['src']); ?>" alt="<?php echo e($aiImg['alt']); ?>" class="ai-bg-img">

                <div class="ai-content-wrapper">
                    <!-- HUD Elements -->
                    <div class="ai-hud-wrapper">
                        <?php foreach ($aiMetrics as $m): 
                            $prog = isset($m['progress']) ? intval($m['progress']) : 50;
                        ?>
                        <div class="ai-hud">
                            <span class="hud-label"><?php echo e($m['label'] ?? ''); ?></span>
                            <span class="hud-value"><?php echo e($m['value'] ?? ''); ?></span>
                            <div class="hud-progress-bar"><div class="hud-progress" style="width: <?php echo $prog; ?>%;"></div></div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Main Content -->
                    <div class="ai-main-content">
                        <span class="ai-red-label"><?php echo e($aiBadge); ?></span>
                        <h3 class="ai-card-title"><?php echo e($aiCardTitle); ?></h3>
                        <p class="ai-card-desc">
                            <?php echo e($aiCardDesc); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 11. Language Studies Section -->
    <section class="language-section">
        <div class="container">
            <span class="lang-subtitle"><?php echo e($langSub); ?></span>
            <h2 class="lang-title"><?php echo render_heading_with_breaks($langTitle); ?></h2>

            <div class="lang-list">
                <?php foreach ($langItems as $item): ?>
                <div class="lang-card <?php echo e($item['card_align'] ?? 'lang-left'); ?>">
                    <div class="lang-color-block <?php echo e($item['color_class'] ?? 'lang-color-en'); ?>">
                        <span class="lang-badge"><?php echo e($item['code'] ?? 'EN'); ?></span>
                    </div>
                    <div class="lang-content">
                        <h3 class="lang-card-title"><?php echo e($item['title'] ?? ''); ?></h3>
                        <span class="lang-card-sub"><?php echo e($item['subtitle'] ?? ''); ?></span>
                        <p class="lang-card-desc"><?php echo e($item['desc'] ?? ''); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 12. Future Pathways Section -->
    <section class="future-pathways-section">
        <div class="container">
            <span class="pathways-subtitle"><?php echo e($pathSub); ?></span>
            <h2 class="pathways-title"><?php echo render_heading_with_breaks($pathTitle); ?></h2>

            <div class="pathways-content">
                <!-- Roadmap Card -->
                <div class="roadmap-card">
                    <h3 class="roadmap-title"><?php echo e($roadTitle); ?></h3>
                    
                    <ul class="roadmap-list">
                        <?php foreach ($roadItems as $step): ?>
                        <li class="roadmap-item">
                            <div class="roadmap-num"><?php echo e($step['num'] ?? ''); ?></div>
                            <div class="roadmap-text">
                                <h4><?php echo e($step['title'] ?? ''); ?></h4>
                                <p><?php echo e($step['desc'] ?? ''); ?></p>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Image Block -->
                <div class="pathways-image-block">
                    <span class="pathways-img-badge"><?php echo e($pathBadge); ?></span>
                    <img src="<?php echo asset_url($pathImg['src']); ?>" alt="<?php echo e($pathImg['alt']); ?>" class="pathways-img">
                </div>
            </div>
        </div>
    </section>

    <!-- 13. Academic Laurels Section -->
    <section class="laurels-section">
        <div class="container">
            <span class="laurels-subtitle"><?php echo e($laurSub); ?></span>
            <h2 class="laurels-title"><?php echo render_heading_with_breaks($laurTitle); ?></h2>

            <div class="laurels-grid">
                <?php foreach ($laurItems as $laur): 
                    $isHighlight = !empty($laur['highlight']) && ($laur['highlight'] === 'true' || $laur['highlight'] === true || $laur['highlight'] === '1');
                    $highlightClass = $isHighlight ? 'laurel-card-highlight' : '';
                ?>
                <div class="laurel-card <?php echo $highlightClass; ?>">
                    <div class="laurel-icon-wrapper <?php echo e($laur['badge_type'] ?? 'laurel-bronze-icon'); ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
                    </div>
                    <span class="laurel-rank"><?php echo e($laur['rank'] ?? ''); ?></span>
                    <h3 class="laurel-card-title"><?php echo e($laur['title'] ?? ''); ?></h3>
                    <p class="laurel-card-desc"><?php echo e($laur['desc'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 14. Knowledge Commons Section -->
    <section class="knowledge-section">
        <div class="container">
            <span class="knowledge-subtitle"><?php echo e($knowSub); ?></span>
            <h2 class="knowledge-title"><?php echo render_heading_with_breaks($knowTitle); ?></h2>

            <div class="knowledge-card">
                <!-- Image Header -->
                <div class="knowledge-img-wrapper">
                    <img src="<?php echo asset_url($knowImg['src']); ?>" alt="<?php echo e($knowImg['alt']); ?>" class="knowledge-img">
                </div>
                
                <!-- Content Body -->
                <div class="knowledge-body">
                    <!-- Book placeholders -->
                    <div class="knowledge-books">
                        <div class="book-placeholder"></div>
                        <div class="book-placeholder"></div>
                        <div class="book-placeholder"></div>
                    </div>

                    <!-- Text Content -->
                    <div class="knowledge-text">
                        <h3 class="knowledge-card-title"><?php echo e($knowCardTitle); ?></h3>
                        <p class="knowledge-card-desc">
                            <?php echo e($knowCardDesc); ?>
                        </p>
                        <a href="<?php echo e($knowBtn['link']); ?>" class="knowledge-btn"><?php echo e($knowBtn['text']); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 15. Digital Classrooms Section -->
    <section class="digital-section">
        <div class="container">
            <span class="digital-subtitle"><?php echo e($digSub); ?></span>
            <h2 class="digital-title"><?php echo render_heading_with_breaks($digTitle); ?></h2>

            <div class="digital-hero-container">
                <div class="digital-img-wrapper">
                    <img src="<?php echo asset_url($digImg['src']); ?>" alt="<?php echo e($digImg['alt']); ?>" class="digital-bg-img">
                    
                    <!-- Floating Badges -->
                    <?php foreach ($digBadges as $badge): ?>
                    <span class="digital-badge <?php echo e($badge['class'] ?? 'badge-smartboards'); ?>"><?php echo e($badge['text'] ?? ''); ?></span>
                    <?php endforeach; ?>

                    <!-- Floating Glass Card -->
                    <div class="digital-glass-card">
                        <h3 class="digital-card-title"><?php echo e($digCardTitle); ?></h3>
                        <p class="digital-card-desc">
                            <?php echo e($digCardDesc); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
