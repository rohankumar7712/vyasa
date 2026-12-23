<?php
// ========================================================
// VYASA - VYASA PRE-UNIVERSITY COLLEGE (SCIENCE & COMMERCE)
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_slug = 'vyasa-pu-college';
$sections = get_page_sections($page_slug);

// Extract sections
$hero = $sections['hero_section'] ?? [];
$science_stream = $sections['science_stream_section'] ?? [];
$commerce_stream = $sections['commerce_stream_section'] ?? [];
$jee_coaching = $sections['jee_coaching_section'] ?? [];
$neet_coaching = $sections['neet_coaching_section'] ?? [];
$faculty_sec = $sections['faculty_section'] ?? [];
$labs_sec = $sections['labs_section'] ?? [];
$board_results = $sections['board_results_section'] ?? [];
$admissions_sec = $sections['admissions_section'] ?? [];

// 1. Hero variables
$hero_line1 = $hero['heading_line1'] ?? 'ASPIRING.';
$hero_line2 = $hero['heading_line2'] ?? 'ACHIEVING.';
$hero_line3 = $hero['heading_line3'] ?? 'LEADING.';
$hero_sub = $hero['sub_heading'] ?? 'Providing Premier Pre-University Education & Intensive Career Coaching';
$hero_desc = $hero['description'] ?? 'Vyasa PU College prepares students for excellence in board results and high-tier entrance tests like JEE and NEET. We offer state-of-the-art facilities, certified faculty mentors, and comprehensive career roadmaps.';
$hero_btn1_text = $hero['primary_btn_text'] ?? 'Explore Streams';
$hero_btn1_url = $hero['primary_btn_url'] ?? '#';
$hero_btn2_text = $hero['outline_btn_text'] ?? 'Meet Our Toppers';
$hero_btn2_url = $hero['outline_btn_url'] ?? '#';
$hero_benchmarks_title = $hero['benchmarks_card_title'] ?? 'Vyasa PU Benchmarks';
$hero_stats = $hero['stats'] ?? [
    ['number' => '100%', 'color_class' => 'text-red', 'label' => 'PU Board Pass Rate'],
    ['number' => '92%', 'color_class' => 'text-blue', 'label' => 'First Class & Distinctions'],
    ['number' => '500+', 'color_class' => 'text-blue', 'label' => 'Elite IIT/NEET Placements'],
    ['number' => '20+', 'color_class' => 'text-red', 'label' => 'Years of Academic Legacy']
];

// 2. Science Stream variables
$sci_subtitle = $science_stream['subtitle'] ?? 'CURRICULUM PATHWAYS';
$sci_title = $science_stream['title'] ?? 'The Science Stream';
$sci_desc = $science_stream['desc'] ?? 'Fostering deep analytical intelligence and robust experimental capabilities through our state-of-the-art PCMB and PCMC courses.';
$sci_img_data = get_img($science_stream['image'] ?? null, 'Images/Hero imge.webp', 'Science Lab Students');
$sci_img_src = !empty($sci_img_data['src']) ? asset_url($sci_img_data['src']) : asset_url('Images/Hero imge.webp');
$sci_img_alt = !empty($sci_img_data['alt']) ? $sci_img_data['alt'] : 'Science Lab Students';
$sci_stream_name = $science_stream['stream_name'] ?? 'PCMB & PCMC Class Cohorts';
$sci_stream_details = $science_stream['stream_details'] ?? 'Our rigorous curriculum encompasses Physics, Chemistry, Mathematics, with Biology (PCMB) or Computer Science (PCMC) electives. We place extra emphasis on conceptual clarity to lay a strong foundation for technical board examinations and university entrance tracks.';
$sci_features = $science_stream['features'] ?? [
    ['badge' => 'Lab-Integrated Learning', 'text' => 'Dual weekly sessions in state-of-the-art individual laboratory spaces.'],
    ['badge' => 'Advanced Digital Scaffolding', 'text' => 'Simulated smart visualizers for complex molecular physics and mathematics.'],
    ['badge' => 'Regular Board Preparation', 'text' => 'Weekly chapter tests and comprehensive pre-board revision plans.']
];
$sci_btn_text = $science_stream['btn_text'] ?? 'Explore Science Syllabus →';
$sci_btn_url = $science_stream['btn_url'] ?? '#';

// 3. Commerce Stream variables
$comm_subtitle = $commerce_stream['subtitle'] ?? 'BUSINESS & FINANCE FOUNDATIONS';
$comm_title = $commerce_stream['title'] ?? 'The Commerce Stream';
$comm_desc = $commerce_stream['desc'] ?? 'Developing commercial acumen, economic analytical skills, and entrepreneurial leadership through Accountancy, Business Studies, and Economics.';
$comm_stream_name = $commerce_stream['stream_name'] ?? 'CEBA & MEBA Class Cohorts';
$comm_stream_details = $commerce_stream['stream_details'] ?? 'Vyasa\'s Commerce syllabus bridges theoretical concepts with actual industry practices. We train students in accounting principles, global micro/macroeconomics, statistical applications, and advanced computer applications.';
$comm_features = $commerce_stream['features'] ?? [
    ['badge' => 'Industry Partnerships', 'text' => 'Collaborative webinars and guest masterclasses with chartered accountants.'],
    ['badge' => 'Practical Finance Simulations', 'text' => 'Interactive mock stock markets and foundational startup model reviews.'],
    ['badge' => 'Analytical Skill Training', 'text' => 'Heavy emphasis on business mathematics and analytical case studies.']
];
$comm_btn_text = $commerce_stream['btn_text'] ?? 'Explore Commerce Syllabus →';
$comm_btn_url = $commerce_stream['btn_url'] ?? '#';
$comm_img_data = get_img($commerce_stream['image'] ?? null, 'Images/Commerce Stream.webp', 'Commerce Stream Class');
$comm_img_src = !empty($comm_img_data['src']) ? asset_url($comm_img_data['src']) : asset_url('Images/Commerce Stream.webp');
$comm_img_alt = !empty($comm_img_data['alt']) ? $comm_img_data['alt'] : 'Commerce Stream Class';

// 4. JEE Coaching variables
$jee_subtitle = $jee_coaching['subtitle'] ?? 'COMPETITIVE CAREER TRACKS';
$jee_title = $jee_coaching['title'] ?? 'JEE Main & Advanced Coaching';
$jee_desc = $jee_coaching['desc'] ?? 'Accelerated analytical tracks designed to prepare students for India\'s premier engineering institutes — the IITs and NITs.';
$jee_prep_title = $jee_coaching['prep_card_title'] ?? 'Intensive Engineering Prep';
$jee_prep_desc = $jee_coaching['prep_card_desc'] ?? 'We run integrated daily modules spanning Physics, Chemistry, and Advanced Mathematics. Students undergo timed test-series matching the real online testing platform of NTA.';
$jee_prep_points = $jee_coaching['prep_points'] ?? [
    ['point' => 'Chapter-wise high-yielding question banks (30,000+ items).'],
    ['point' => 'Bi-weekly simulated JEE computer-based mock tests.'],
    ['point' => 'Dedicated daily doubt clearing sessions with senior professors.']
];
$jee_toppers_title = $jee_coaching['toppers_card_title'] ?? 'Our Elite JEE Toppers';
$jee_toppers = $jee_coaching['toppers'] ?? [
    ['image' => ['src' => 'Images/Rahul Menon.webp', 'alt' => 'Rohan Kamath'], 'name' => 'Rohan Kamath', 'score' => '99.87 Percentile'],
    ['image' => ['src' => 'Images/Priya Nair.webp', 'alt' => 'Aisha Rao'], 'name' => 'Aisha Rao', 'score' => '99.65 Percentile']
];
$jee_topper_footer = $jee_coaching['topper_footer'] ?? '* Over 45 Vyasa PU students qualified for JEE Advanced in the 2024-25 session.';

// 5. NEET Coaching variables
$neet_subtitle = $neet_coaching['subtitle'] ?? 'MEDICAL ASPIRATIONS';
$neet_title = $neet_coaching['title'] ?? 'NEET Focus & Medical Entrance';
$neet_desc = $neet_coaching['desc'] ?? 'Comprehensive preparation pathways meticulously designed for securing top placements in elite medical and dental institutions across India.';
$neet_stream_name = $neet_coaching['stream_name'] ?? 'Rigorous Biological & Clinical Scaffolding';
$neet_stream_details = $neet_coaching['stream_details'] ?? 'The Vyasa NEET curriculum builds unparalleled conceptual depth in Botany and Zoology, paired with fast-solving numerical strategies in Physics and Chemistry.';
$neet_features = $neet_coaching['features'] ?? [
    ['bold_label' => 'NCERT Mastery Modules:', 'text' => 'In-depth analysis of every line and diagram of current syllabi.'],
    ['bold_label' => 'Hospital Mentorship & Tie-Ups:', 'text' => 'Educational excursions to leading regional diagnostic units to build early vocational insight.'],
    ['bold_label' => 'Simulated NEET Series:', 'text' => 'Multiple full-syllabus OMR-based test sessions under exact exam conditions.']
];
$neet_img_data = get_img($neet_coaching['image'] ?? null, 'Images/Modern Laboratories.webp', 'Medical Student in Lab');
$neet_img_src = !empty($neet_img_data['src']) ? asset_url($neet_img_data['src']) : asset_url('Images/Modern Laboratories.webp');
$neet_img_alt = !empty($neet_img_data['alt']) ? $neet_img_data['alt'] : 'Medical Student in Lab';

// 6. PU Faculty variables
$fac_subtitle = $faculty_sec['subtitle'] ?? 'EXCEPTIONAL MENTORS';
$fac_title = $faculty_sec['title'] ?? 'Our PU College Faculty';
$fac_desc = $faculty_sec['desc'] ?? 'Guided by a team of distinguished educators, including renowned IIT Alumni and ex-Kota faculty, bringing years of elite competitive coaching expertise.';
$faculty_members = $faculty_sec['faculty_members'] ?? [
    ['image' => ['src' => 'Images/Ms. Revathi Raju.webp', 'alt' => 'Dr. Revathi Raju'], 'name' => 'Dr. Revathi Raju', 'role' => 'MANAGING DIRECTOR & BIOLOGY MENTOR', 'desc' => 'Ph.D. in Botany, 25+ Yrs Exp.'],
    ['image' => ['src' => 'Images/Priya Nair.webp', 'alt' => 'Dr. Meera Sundaram'], 'name' => 'Dr. Meera Sundaram', 'role' => 'ACADEMIC DIRECTOR & PHYSICS LEAD', 'desc' => 'M.Tech, IIT Bombay | 20+ Yrs Exp.'],
    ['image' => ['src' => 'Images/Dr. Vikram Aditya.webp', 'alt' => 'Sri. Vishwanath Hegde'], 'name' => 'Sri. Vishwanath Hegde', 'role' => 'STEM PEDAGOGY & MATHEMATICS DEAN', 'desc' => 'B.Tech, IIT Madras | JEE Lead Trainer'],
    ['image' => ['src' => 'Images/Sanjana Sridhar.webp', 'alt' => 'Mrs. Lakshmi Narayan'], 'name' => 'Mrs. Lakshmi Narayan', 'role' => 'VICE PRINCIPAL & CHEMISTRY HEAD', 'desc' => 'M.Sc. in Chemistry, Board Examiner']
];

// 7. Labs variables
$labs_subtitle = $labs_sec['subtitle'] ?? 'ADVANCED INFRASTRUCTURE';
$labs_title = $labs_sec['title'] ?? 'State-of-the-Art Labs';
$labs_desc = $labs_sec['desc'] ?? 'Providing safe, sophisticated, and highly functional laboratories where science and technology pathways come alive.';
$labs_list = $labs_sec['labs'] ?? [
    ['image' => ['src' => 'Images/Modern Laboratories.webp', 'alt' => 'Advanced Physics Lab'], 'title' => 'Advanced Physics Lab', 'desc' => 'Equipped with advanced optical benches, electromagnetic devices, and modern digital wave measurement units.'],
    ['image' => ['src' => 'Images/Science Stream.webp', 'alt' => 'Chemistry Workspace'], 'title' => 'Chemistry Workspace', 'desc' => 'Meticulously ventilated workspace with individualized reagent zones, fume hoods, and digital titrating apparatus.'],
    ['image' => ['src' => 'Images/Innovation & Tech.webp', 'alt' => 'Research Biology Lab'], 'title' => 'Research Biology Lab', 'desc' => 'Home to modern compound microscopes, anatomical human study models, and botanical physiology tracking modules.']
];

// 8. Board Results variables
$board_subtitle = $board_results['subtitle'] ?? 'ACADEMIC LANDMARKS';
$board_title = $board_results['title'] ?? 'PU Board Examination Results';
$board_desc = $board_results['desc'] ?? 'Year after year, Vyasa PU College students consistently achieve stellar landmarks in state PU board exams and competitive registries.';
$board_standing_title = $board_results['board_standing_title'] ?? 'Board Standing';
$board_stats = $board_results['stats'] ?? [
    ['value' => '594 / 600', 'label' => 'Our top academic score in the Science Stream.'],
    ['value' => '589 / 600', 'label' => 'Our top academic score in the Commerce Stream.'],
    ['value' => '94.5%', 'label' => 'Average score achieved by our top 100 students.']
];
$board_toppers_title = $board_results['toppers_title'] ?? 'Our 2025 PU Board Toppers';
$board_toppers = $board_results['toppers'] ?? [
    [
        'image' => ['src' => 'Images/Ankit Kulkarni.webp', 'alt' => 'Vikram Sen'],
        'name' => 'Vikram Sen',
        'score' => '594/600',
        'stream' => 'Science (PCMC)',
        'percentile' => '99.0%',
        'quote' => '"Vyasa\'s rigorous doubt clearing and pre-boards made actual board exams simple."'
    ],
    [
        'image' => ['src' => 'Images/Sanjana Sridhar.webp', 'alt' => 'Priya Nair'],
        'name' => 'Priya Nair',
        'score' => '589/600',
        'stream' => 'Commerce (CEBA)',
        'percentile' => '98.1%',
        'quote' => '"Empathetic mentoring and excellent study materials guided my accounting scores."'
    ]
];

// 9. Admissions variables
$adm_subtitle = $admissions_sec['subtitle'] ?? 'BEGIN YOUR ROADMAP';
$adm_title = $admissions_sec['title'] ?? 'Admissions Process & Eligibility';
$adm_desc = $admissions_sec['desc'] ?? 'Joining the Vyasa family is structured, personal, and clear. Learn how our simplified pre-university enrollment path works.';
$adm_desk_tag = $admissions_sec['guidelines_tag'] ?? 'ADMISSIONS DESK';
$adm_guidelines_title = $admissions_sec['guidelines_title'] ?? 'PU Admission Guidelines';
$adm_guidelines = $admissions_sec['guidelines'] ?? [
    ['title' => 'Science Eligibility', 'desc' => 'Minimum 75% in Science & Math subjects in Grade 10 or equivalent board.', 'desc_class' => ''],
    ['title' => 'Commerce Eligibility', 'desc' => 'Minimum 65% in Grade 10 or equivalent board. Business maths requires general math interest.', 'desc_class' => ''],
    ['title' => 'Important Dates', 'desc' => 'Admissions open for 2026-27 cohort. Early registrations secure priority boarding options.', 'desc_class' => 'text-red']
];
$adm_steps = $admissions_sec['steps'] ?? [
    ['num' => '01', 'title' => 'Online Enquiry / Registration', 'desc' => 'Fill out our simple digital registration form to begin.'],
    ['num' => '02', 'title' => 'Aptitude & Merit Interview', 'desc' => 'Conceptual check in Science / Commerce to align target pathways.'],
    ['num' => '03', 'title' => 'Document Validation & Onboarding', 'desc' => 'Review of past board metrics, safe seat allotment, and hostel briefings.']
];
$adm_cta_title = $admissions_sec['cta_title'] ?? 'Join the Next Generation of Vyasa Leaders';
$adm_cta_desc = $admissions_sec['cta_desc'] ?? 'Admissions for the 2026-27 Pre-University session are actively being processed. Connect with our admissions counselors today.';
$adm_cta_btn1_text = $admissions_sec['cta_primary_btn_text'] ?? 'Apply for PU College';
$adm_cta_btn1_url = $admissions_sec['cta_primary_btn_url'] ?? '#';
$adm_cta_btn2_text = $admissions_sec['cta_outline_btn_text'] ?? 'Schedule Campus Walkthrough';
$adm_cta_btn2_url = $admissions_sec['cta_outline_btn_url'] ?? '#';

$page_title = "Vyasa PU College";
$active_nav = "about";
$extra_css = ['css/pages/home.css', 'css/pages/pu-style.css'];

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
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
                    <span class="yellow-text"><?php echo e($hero_line1); ?></span><br>
                    <span class="text-red"><?php echo e($hero_line2); ?></span><br>
                    <span class="yellow-text"><?php echo e($hero_line3); ?></span>
                </h1>
                <h2 class="pu-sub-heading"><?php echo e($hero_sub); ?></h2>
                <p class="pu-hero-desc"><?php echo e($hero_desc); ?></p>
                <div class="pu-hero-actions">
                    <a href="<?php echo e($hero_btn1_url); ?>" class="pu-btn-primary"><?php echo e($hero_btn1_text); ?></a>
                    <a href="<?php echo e($hero_btn2_url); ?>" class="pu-btn-outline"><?php echo e($hero_btn2_text); ?></a>
                </div>
            </div>

            <!-- Right Side -->
            <div class="pu-hero-card">
                <h3 class="pu-card-title"><?php echo e($hero_benchmarks_title); ?></h3>
                <hr class="pu-card-divider">
                <div class="pu-stats-grid">
                    <?php foreach ($hero_stats as $st): ?>
                    <div class="pu-stat-item">
                        <div class="pu-stat-number <?php echo e($st['color_class'] ?? 'text-red'); ?>"><?php echo e($st['number'] ?? ''); ?></div>
                        <div class="pu-stat-label"><?php echo e($st['label'] ?? ''); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Curriculum Pathways Section -->
    <section class="pu-curriculum section">
        <div class="pu-container">
            <div class="pu-section-header">
                <div class="pu-header-left">
                    <span class="pu-section-subtitle"><?php echo e($sci_subtitle); ?></span>
                    <h2 class="pu-section-title"><?php echo e($sci_title); ?></h2>
                </div>
                <div class="pu-header-right">
                    <p class="pu-section-desc"><?php echo e($sci_desc); ?></p>
                </div>
            </div>
            
            <hr class="pu-section-divider">
            
            <div class="pu-stream-content">
                <!-- Image Side -->
                <div class="pu-stream-image">
                    <img src="<?php echo e($sci_img_src); ?>" alt="<?php echo e($sci_img_alt); ?>">
                </div>
                
                <!-- Info Side -->
                <div class="pu-stream-info">
                    <h3 class="pu-stream-name"><?php echo e($sci_stream_name); ?></h3>
                    <p class="pu-stream-details"><?php echo e($sci_stream_details); ?></p>
                    
                    <div class="pu-feature-list">
                        <?php foreach ($sci_features as $f): ?>
                        <div class="pu-feature-item">
                            <span class="pu-feature-badge"><?php echo e($f['badge'] ?? ''); ?></span>
                            <span class="pu-feature-text"><?php echo e($f['text'] ?? ''); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <a href="<?php echo e($sci_btn_url); ?>" class="pu-btn-outline-blue"><?php echo e($sci_btn_text); ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Commerce Stream Section -->
    <section class="pu-curriculum section" style="background-color: rgba(245, 243, 240, 1);">
        <div class="pu-container">
            <div class="pu-section-header">
                <div class="pu-header-left">
                    <span class="pu-section-subtitle"><?php echo e($comm_subtitle); ?></span>
                    <h2 class="pu-section-title"><?php echo e($comm_title); ?></h2>
                </div>
                <div class="pu-header-right">
                    <p class="pu-section-desc"><?php echo e($comm_desc); ?></p>
                </div>
            </div>
            
            <hr class="pu-section-divider">
            
            <div class="pu-stream-content">
                <!-- Info Side -->
                <div class="pu-stream-info">
                    <h3 class="pu-stream-name"><?php echo e($comm_stream_name); ?></h3>
                    <p class="pu-stream-details"><?php echo e($comm_stream_details); ?></p>
                    
                    <div class="pu-feature-list">
                        <?php foreach ($comm_features as $f): ?>
                        <div class="pu-feature-item">
                            <span class="pu-feature-badge"><?php echo e($f['badge'] ?? ''); ?></span>
                            <span class="pu-feature-text"><?php echo e($f['text'] ?? ''); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <a href="<?php echo e($comm_btn_url); ?>" class="pu-btn-outline-blue"><?php echo e($comm_btn_text); ?></a>
                </div>

                <!-- Image Side -->
                <div class="pu-stream-image">
                    <img src="<?php echo e($comm_img_src); ?>" alt="<?php echo e($comm_img_alt); ?>">
                </div>
            </div>
        </div>
    </section>

    <!-- JEE Coaching Section -->
    <section class="pu-curriculum section">
        <div class="pu-container">
            <div class="pu-section-header">
                <div class="pu-header-left">
                    <span class="pu-section-subtitle text-red"><?php echo e($jee_subtitle); ?></span>
                    <h2 class="pu-section-title"><?php echo e($jee_title); ?></h2>
                </div>
                <div class="pu-header-right">
                    <p class="pu-section-desc"><?php echo e($jee_desc); ?></p>
                </div>
            </div>
            
            <hr class="pu-section-divider">
            
            <div class="pu-coaching-split">
                <!-- Blue Card -->
                <div class="pu-coaching-blue-card">
                    <h3><?php echo e($jee_prep_title); ?></h3>
                    <p><?php echo e($jee_prep_desc); ?></p>
                    
                    <ul class="pu-prep-list">
                        <?php foreach ($jee_prep_points as $pt): ?>
                        <li><?php echo e(is_array($pt) ? ($pt['point'] ?? '') : $pt); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <!-- Light Card with Toppers -->
                <div class="pu-coaching-light-card">
                    <h3><?php echo e($jee_toppers_title); ?></h3>
                    <hr class="pu-topper-divider">
                    
                    <div class="pu-topper-grid">
                        <?php foreach ($jee_toppers as $top):
                            $top_img_data = get_img($top['image'] ?? null, 'Images/Rahul Menon.webp', $top['name'] ?? 'Topper');
                            $top_img_src = !empty($top_img_data['src']) ? asset_url($top_img_data['src']) : asset_url('Images/Rahul Menon.webp');
                            $top_img_alt = !empty($top_img_data['alt']) ? $top_img_data['alt'] : ($top['name'] ?? 'Topper');
                        ?>
                        <div class="pu-topper-card">
                            <img src="<?php echo e($top_img_src); ?>" alt="<?php echo e($top_img_alt); ?>" class="pu-topper-img">
                            <div class="pu-topper-name"><?php echo e($top['name'] ?? ''); ?></div>
                            <div class="pu-topper-score"><?php echo e($top['score'] ?? ''); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <p class="pu-topper-footer"><?php echo e($jee_topper_footer); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- NEET Coaching Section -->
    <section class="pu-curriculum section" style="background-color: rgba(245, 243, 240, 1);">
        <div class="pu-container">
            <div class="pu-section-header">
                <div class="pu-header-left">
                    <span class="pu-section-subtitle text-red"><?php echo e($neet_subtitle); ?></span>
                    <h2 class="pu-section-title"><?php echo e($neet_title); ?></h2>
                </div>
                <div class="pu-header-right">
                    <p class="pu-section-desc"><?php echo e($neet_desc); ?></p>
                </div>
            </div>
            
            <hr class="pu-section-divider">
            
            <div class="pu-stream-content">
                <!-- Info Side -->
                <div class="pu-stream-info">
                    <h3 class="pu-stream-name"><?php echo e($neet_stream_name); ?></h3>
                    <p class="pu-stream-details"><?php echo e($neet_stream_details); ?></p>
                    
                    <ul class="pu-dark-list">
                        <?php foreach ($neet_features as $nf): ?>
                        <li><strong><?php echo e($nf['bold_label'] ?? ''); ?></strong> <?php echo e($nf['text'] ?? ''); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Image Side -->
                <div class="pu-stream-image">
                    <img src="<?php echo e($neet_img_src); ?>" alt="<?php echo e($neet_img_alt); ?>">
                </div>
            </div>
        </div>
    </section>

    <!-- PU Faculty Section -->
    <section class="pu-curriculum section">
        <div class="pu-container">
            <div class="pu-section-header">
                <div class="pu-header-left">
                    <span class="pu-section-subtitle text-red"><?php echo e($fac_subtitle); ?></span>
                    <h2 class="pu-section-title"><?php echo e($fac_title); ?></h2>
                </div>
                <div class="pu-header-right">
                    <p class="pu-section-desc"><?php echo e($fac_desc); ?></p>
                </div>
            </div>
            
            <hr class="pu-section-divider">
            
            <div class="pu-faculty-grid">
                <?php foreach ($faculty_members as $fm):
                    $fm_img_data = get_img($fm['image'] ?? null, 'Images/Ms. Revathi Raju.webp', $fm['name'] ?? 'Faculty');
                    $fm_img_src = !empty($fm_img_data['src']) ? asset_url($fm_img_data['src']) : asset_url('Images/Ms. Revathi Raju.webp');
                    $fm_img_alt = !empty($fm_img_data['alt']) ? $fm_img_data['alt'] : ($fm['name'] ?? 'Faculty');
                ?>
                <div class="pu-faculty-card">
                    <img src="<?php echo e($fm_img_src); ?>" alt="<?php echo e($fm_img_alt); ?>" class="pu-faculty-img">
                    <div class="pu-faculty-info">
                        <h3 class="pu-faculty-name"><?php echo e($fm['name'] ?? ''); ?></h3>
                        <div class="pu-faculty-role"><?php echo e($fm['role'] ?? ''); ?></div>
                        <p class="pu-faculty-desc"><?php echo e($fm['desc'] ?? ''); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Labs Section -->
    <section class="pu-curriculum section" style="background-color: rgba(245, 243, 240, 1);">
        <div class="pu-container">
            <div class="pu-section-header">
                <div class="pu-header-left">
                    <span class="pu-section-subtitle text-red"><?php echo e($labs_subtitle); ?></span>
                    <h2 class="pu-section-title"><?php echo e($labs_title); ?></h2>
                </div>
                <div class="pu-header-right">
                    <p class="pu-section-desc"><?php echo e($labs_desc); ?></p>
                </div>
            </div>
            
            <hr class="pu-section-divider">
            
            <div class="pu-labs-grid">
                <?php foreach ($labs_list as $lab):
                    $lab_img_data = get_img($lab['image'] ?? null, 'Images/Modern Laboratories.webp', $lab['title'] ?? 'Laboratory');
                    $lab_img_src = !empty($lab_img_data['src']) ? asset_url($lab_img_data['src']) : asset_url('Images/Modern Laboratories.webp');
                    $lab_img_alt = !empty($lab_img_data['alt']) ? $lab_img_data['alt'] : ($lab['title'] ?? 'Laboratory');
                ?>
                <div class="pu-lab-card">
                    <img src="<?php echo e($lab_img_src); ?>" alt="<?php echo e($lab_img_alt); ?>" class="pu-lab-img">
                    <div class="pu-lab-overlay">
                        <div class="pu-lab-title"><?php echo e($lab['title'] ?? ''); ?></div>
                        <div class="pu-lab-desc"><?php echo e($lab['desc'] ?? ''); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Board Results Section -->
    <section class="pu-curriculum section">
        <div class="pu-container">
            <div class="pu-section-header">
                <div class="pu-header-left">
                    <span class="pu-section-subtitle text-red"><?php echo e($board_subtitle); ?></span>
                    <h2 class="pu-section-title"><?php echo e($board_title); ?></h2>
                </div>
                <div class="pu-header-right">
                    <p class="pu-section-desc"><?php echo e($board_desc); ?></p>
                </div>
            </div>
            
            <hr class="pu-section-divider">
            
            <div class="pu-results-split">
                <!-- Left: Board Standing Stats -->
                <div class="pu-stats-blue-card">
                    <h3><?php echo e($board_standing_title); ?></h3>
                    
                    <?php foreach ($board_stats as $bs): ?>
                    <div class="pu-stat-block">
                        <div class="pu-stat-value"><?php echo e($bs['value'] ?? ''); ?></div>
                        <div class="pu-stat-label"><?php echo e($bs['label'] ?? ''); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Right: Board Toppers -->
                <div class="pu-board-toppers-wrapper">
                    <h3><?php echo e($board_toppers_title); ?></h3>
                    
                    <div class="pu-board-topper-grid">
                        <?php foreach ($board_toppers as $bt):
                            $bt_img_data = get_img($bt['image'] ?? null, 'Images/Ankit Kulkarni.webp', $bt['name'] ?? 'Board Topper');
                            $bt_img_src = !empty($bt_img_data['src']) ? asset_url($bt_img_data['src']) : asset_url('Images/Ankit Kulkarni.webp');
                            $bt_img_alt = !empty($bt_img_data['alt']) ? $bt_img_data['alt'] : ($bt['name'] ?? 'Board Topper');
                        ?>
                        <div class="pu-board-topper-card">
                            <div class="pu-board-topper-header">
                                <img src="<?php echo e($bt_img_src); ?>" alt="<?php echo e($bt_img_alt); ?>" class="pu-board-topper-img">
                                <div class="pu-board-topper-info">
                                    <div class="pu-board-topper-name-row">
                                        <span class="pu-board-topper-name"><?php echo e($bt['name'] ?? ''); ?></span>
                                        <span class="pu-board-topper-score"><?php echo e($bt['score'] ?? ''); ?></span>
                                    </div>
                                    <div class="pu-board-topper-stream-row">
                                        <span class="pu-board-topper-stream"><?php echo e($bt['stream'] ?? ''); ?></span>
                                        <span class="pu-board-topper-percentile"><?php echo e($bt['percentile'] ?? ''); ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="pu-board-topper-quote"><?php echo e($bt['quote'] ?? ''); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Admissions Section -->
    <section class="pu-curriculum section">
        <div class="pu-container">
            <div class="pu-section-header">
                <div class="pu-header-left">
                    <span class="pu-section-subtitle text-red"><?php echo e($adm_subtitle); ?></span>
                    <h2 class="pu-section-title"><?php echo e($adm_title); ?></h2>
                </div>
                <div class="pu-header-right">
                    <p class="pu-section-desc"><?php echo e($adm_desc); ?></p>
                </div>
            </div>
            
            <hr class="pu-section-divider">
            
            <div class="pu-admissions-split">
                <!-- Guidelines -->
                <div class="pu-admissions-guidelines">
                    <div class="pu-admissions-desk-tag"><?php echo e($adm_desk_tag); ?></div>
                    <h3><?php echo e($adm_guidelines_title); ?></h3>
                    
                    <?php foreach ($adm_guidelines as $gl): ?>
                    <div class="pu-admissions-block">
                        <h4><?php echo e($gl['title'] ?? ''); ?></h4>
                        <p class="<?php echo e($gl['desc_class'] ?? ''); ?>"><?php echo e($gl['desc'] ?? ''); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Steps -->
                <div class="pu-admissions-steps">
                    <?php foreach ($adm_steps as $step): ?>
                    <div class="pu-step-card">
                        <div class="pu-step-num"><?php echo e($step['num'] ?? ''); ?></div>
                        <div class="pu-step-info">
                            <h4><?php echo e($step['title'] ?? ''); ?></h4>
                            <p><?php echo e($step['desc'] ?? ''); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- CTA Card -->
            <div class="pu-cta-card">
                <h2><?php echo e($adm_cta_title); ?></h2>
                <p><?php echo e($adm_cta_desc); ?></p>
                <div class="pu-cta-buttons">
                    <a href="<?php echo e($adm_cta_btn1_url); ?>" class="pu-btn-red"><?php echo e($adm_cta_btn1_text); ?></a>
                    <a href="<?php echo e($adm_cta_btn2_url); ?>" class="pu-btn-outline-white"><?php echo e($adm_cta_btn2_text); ?></a>
                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
