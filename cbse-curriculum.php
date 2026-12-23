<?php
// ========================================================
// VYASA - DYNAMIC CBSE CURRICULUM PAGE
// Powered by config/page_schemas.json & MySQL page_sections
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_title = "CBSE Curriculum - Vyasa International";
$page_desc = "A thoughtfully structured CBSE curriculum combining academic rigour with inquiry, creativity, collaboration, experiential learning, and holistic development.";
$active_nav = "about";
$extra_css = ['css/pages/home.css', 'css/pages/cbse-curriculum.css'];

$sections = get_page_sections('cbse-curriculum');

// 01. Hero Section
$hero = $sections['hero_section'] ?? ($sections['hero'] ?? []);
$heroTitle = $hero['title'] ?? 'CBSE Curriculum';
$heroSub   = $hero['subtitle'] ?? 'Learning That Builds Knowledge, Skills & Character.';
$heroDesc  = $hero['description'] ?? 'A thoughtfully structured CBSE curriculum that combines academic rigour with inquiry, creativity, collaboration, experiential learning, and holistic development—preparing students to learn with confidence and lead with purpose.';

// 02. Curriculum Overview Section
$ov = $sections['curriculum_overview_section'] ?? ($sections['curriculum_overview'] ?? []);
$ovSubtitle = $ov['subtitle'] ?? 'CURRICULUM OVERVIEW';
$ovTitle    = $ov['title'] ?? 'A Curriculum Designed for the Whole Learner';
$ovDesc     = $ov['description'] ?? 'Our educational philosophy integrates multiple dimensions of learning to ensure that every student is prepared for both academic challenges and real-world opportunities.';
$ovFeatures = !empty($ov['features']) && is_array($ov['features']) ? $ov['features'] : [
    ['title' => 'Academic excellence'],
    ['title' => 'Holistic development'],
    ['title' => 'Inquiry-based learning'],
    ['title' => 'Skill development'],
    ['title' => 'Experiential learning'],
    ['title' => 'Values & character']
];
$ovImg = get_img($ov['image'] ?? null, 'Images/Primary School.webp', 'Curriculum Overview');

// 03. Learning Approach Section
$app = $sections['learning_approach_section'] ?? ($sections['learning_approach'] ?? []);
$appSubtitle = $app['subtitle'] ?? 'PEDAGOGY';
$appTitle    = $app['title'] ?? 'Our Learning Approach';
$appDesc     = $app['description'] ?? 'We believe in an interactive and comprehensive approach that goes beyond textbooks to nurture the complete potential of every student.';
$appCards    = !empty($app['approaches']) && is_array($app['approaches']) ? $app['approaches'] : [
    ['title' => 'Theme-Based Learning', 'description' => 'Connecting concepts across subjects to build a cohesive understanding of real-world topics.'],
    ['title' => 'Inquiry-Based Learning', 'description' => 'Encouraging curiosity and critical thinking by allowing students to ask questions and explore answers.'],
    ['title' => 'Activity-Oriented', 'description' => 'Engaging students through hands-on activities to reinforce theoretical knowledge and practical skills.'],
    ['title' => 'Experiential Learning', 'description' => 'Learning through direct experience and reflection, enabling deeper retention and understanding.'],
    ['title' => 'Collaborative Learning', 'description' => 'Fostering teamwork and communication by working together to solve problems and share perspectives.'],
    ['title' => 'Competency-Based', 'description' => 'Focusing on student mastery of skills and subjects, ensuring personalized progression and success.']
];
$appSvgs = [
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>',
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>',
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>',
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>'
];

// 04. Academics Intro Section
$intro = $sections['academics_intro_section'] ?? ($sections['academics_intro'] ?? []);
$introSubtitle = $intro['subtitle'] ?? 'VYASA INTERNATIONAL';
$introTitle    = $intro['title'] ?? "Learning.<br>\nExploring.<br>\nBecoming.";
$introDesc     = $intro['description'] ?? 'A curriculum that is theme-based, dynamic, interdisciplinary, value-based, activity-oriented, and skill-based—preparing students to become confident global citizens. At VYASA International School, learning is designed around play, discovery, inquiry, creativity, collaboration, and experiential learning.';

// 05. Kindergarten Section
$kg = $sections['kindergarten_section'] ?? ($sections['kindergarten'] ?? []);
$kgSubtitle = $kg['subtitle'] ?? 'LEARNING THROUGH PLAY & DISCOVERY';
$kgTitle    = $kg['title'] ?? 'Kindergarten';
$kgDesc     = $kg['description'] ?? 'A joyful, multilevel, activity- and inquiry-based programme built around themes introduces young learners to a comprehensive range of hands-on experiences. Children progress naturally from the known to the unknown and from the concrete to the abstract, building confidence and curiosity along the way.';
$kgFeatures = !empty($kg['features']) && is_array($kg['features']) ? $kg['features'] : [
    ['title' => 'Play'], ['title' => 'Discovery'], ['title' => 'Early Literacy'], ['title' => 'Numeracy']
];
$kgHighlight = $kg['highlight_text'] ?? 'Holistic Foundations — Visual and performing arts, sports, shloka chanting, sand play, storytelling through puppetry, logical thinking puzzles, and experiential learning are integrated into the learning process.';
$kgBtn       = get_btn($kg['button'] ?? null, 'Explore Kindergarten', 'academics.php');
$kgImg       = get_img($kg['image'] ?? null, 'Images/Kindergarden.webp', 'VYASA International School Kindergarten');

// 06. Primary School Section (Grades 1 - 5)
$pri = $sections['primary_school_section'] ?? ($sections['primary_school'] ?? []);
$priSubtitle = $pri['subtitle'] ?? 'BUILDING COMPREHENSIVE SKILLS';
$priTitle    = $pri['title'] ?? 'Grades 1 - 5';
$priDesc     = $pri['description'] ?? 'At the primary level, the pedagogy transitions towards building comprehensive skill sets through thematic learning, varied activities, course materials, and experiential experiences. Students develop strong foundations in communication, numeracy, environmental awareness, arts, and sports.';
$priFeatures = !empty($pri['features']) && is_array($pri['features']) ? $pri['features'] : [
    ['title' => 'Language'], ['title' => 'CPA Mathematics'], ['title' => 'EVS'], ['title' => 'Art & Sports Integration']
];
$priHighlight = $pri['highlight_text'] ?? 'Experiential Learning — Students explore real situations around them, connect concepts across subjects, and develop communication, reasoning, analytical, creative, and collaborative skills.';
$priBtn       = get_btn($pri['button'] ?? null, 'Explore Grades 1 - 5', '#');
$priImg       = get_img($pri['image'] ?? null, 'Images/Primary School.webp', 'VYASA International School Grades 1 to 5');

// 07. Middle School Section (Grades 6 - 10)
$mid = $sections['middle_school_section'] ?? ($sections['middle_school'] ?? []);
$midSubtitle = $mid['subtitle'] ?? 'DISCOVERING, APPLYING & THINKING';
$midTitle    = $mid['title'] ?? 'Grades 6 - 10';
$midDesc     = $mid['description'] ?? 'At this stage, students are introduced to formal instruction through the prescribed CBSE curriculum. The programme strengthens academic capabilities through hands-on learning, project-based activities, assessments, and a cross-curricular approach that encourages students to connect knowledge across different subjects.';
$midFeatures = !empty($mid['features']) && is_array($mid['features']) ? $mid['features'] : [
    ['title' => 'CBSE Curriculum'], ['title' => 'Projects'], ['title' => 'Cross-Curricular Learning'], ['title' => 'Career Counselling']
];
$midHighlight = $mid['highlight_text'] ?? 'Learning Through Integration — Languages, Mathematics, Science, art, and other disciplines are connected through cross-curricular and multiple-intelligence approaches, making learning meaningful and enjoyable.';
$midBtn       = get_btn($mid['button'] ?? null, 'Explore Grades 6 - 10', '#');
$midImg       = get_img($mid['image'] ?? null, 'Images/Middle School.webp', 'VYASA International School Grades 6 to 10');

// 08. Senior Secondary Section (Grades 11 - 12)
$sr = $sections['senior_secondary_section'] ?? ($sections['senior_secondary'] ?? []);
$srSubtitle = $sr['subtitle'] ?? 'PREPARING FOR THE FUTURE';
$srTitle    = $sr['title'] ?? 'Grades 11 - 12';
$srDesc     = $sr['description'] ?? 'Senior Secondary education plays a pivotal role in preparing students for higher education and future careers. Students can choose from Science, Commerce, and Arts streams with a range of subject combinations aligned with their interests, capabilities, and career aspirations.';
$srFeatures = !empty($sr['features']) && is_array($sr['features']) ? $sr['features'] : [
    ['title' => 'Science'], ['title' => 'Commerce'], ['title' => 'Arts'], ['title' => 'Career & Higher-Education Preparation']
];
$srHighlight = $sr['highlight_text'] ?? 'Future-Ready Preparation — Systematic teaching, established infrastructure, well-equipped laboratories, and career counselling enable students to achieve their potential and make informed choices for higher education.';
$srBtn       = get_btn($sr['button'] ?? null, 'Explore Grades 11 - 12', '#');
$srImg       = get_img($sr['image'] ?? null, 'Images/High School.webp', 'VYASA International School Grades 11 to 12');

// 09. Skills We Build Section
$sk = $sections['skills_section'] ?? ($sections['skills'] ?? []);
$skSubtitle = $sk['subtitle'] ?? 'OUTCOMES';
$skTitle    = $sk['title'] ?? 'Skills We Build';
$skDesc     = $sk['description'] ?? 'Our curriculum focuses on developing essential life skills, ensuring that students are prepared for the challenges and opportunities of the future.';
$skList     = !empty($sk['skills']) && is_array($sk['skills']) ? $sk['skills'] : [
    ['title' => 'Critical Thinking'],
    ['title' => 'Communication'],
    ['title' => 'Creativity'],
    ['title' => 'Collaboration'],
    ['title' => 'Problem Solving'],
    ['title' => 'Research & Exploration'],
    ['title' => 'Digital Literacy'],
    ['title' => 'Self-Learning']
];

// 10. CTA Banner Section
$cta = $sections['cta_section'] ?? ($sections['cta'] ?? []);
$ctaTitle = $cta['title'] ?? 'Join the VYASA Legacy';
$ctaDesc  = $cta['description'] ?? 'Admissions for the 2026-27 academic session are now open across all institutions.';
$ctaBtn   = get_btn($cta['button'] ?? null, 'Enquire Now', 'admissions.php');

require_once __DIR__ . '/includes/header.php';
?>

    <!-- 01. Hero Section -->
    <section class="hero-section">
        <div class="hero-overlay"></div>

        <div class="container hero-container">
            <!-- Navigation Bar -->
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <!-- Main Content -->
            <div class="hero-content" style="margin-top: 80px;">
                <h1 class="hero-title" style="color: #ea3636; font-size: clamp(3rem, 6vw, 4.5rem); margin-bottom: 0; line-height: 1.1; text-transform: uppercase;">
                    <?php echo e($heroTitle); ?>
                </h1>
                <h2 style="color: #ffffff; font-size: clamp(1.5rem, 3vw, 2.2rem); margin-bottom: 15px; font-weight: 600;">
                    <?php echo e($heroSub); ?>
                </h2>
                <p class="hero-description" style="font-size: 1.1rem; line-height: 1.6; max-width: 800px;">
                    <?php echo e($heroDesc); ?>
                </p>
            </div>
        </div>
    </section>

    <!-- 02. Curriculum Overview Section -->
    <section class="academic-stage section-beige">
        <div class="container">
            <div class="stage-grid stage-reverse">
                <!-- Content Column -->
                <div class="stage-content-col">
                    <span class="stage-subtitle"><?php echo e($ovSubtitle); ?></span>
                    <h3 class="stage-title"><?php echo render_heading_with_breaks($ovTitle); ?></h3>
                    <p class="stage-desc"><?php echo e($ovDesc); ?></p>
                    
                    <div class="stage-features" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 25px;">
                        <?php foreach ($ovFeatures as $feat): ?>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text"><?php echo e($feat['title'] ?? ''); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <!-- Image Column -->
                <div class="stage-img-col">
                    <div class="stage-img-wrapper" style="height: 100%;">
                        <img src="<?php echo asset_url($ovImg['src']); ?>" alt="<?php echo e($ovImg['alt']); ?>" class="stage-img" onerror="this.src='https://placehold.co/600x450?text=Curriculum'" style="height: 100%; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- 03. Our Learning Approach Section -->
    <section class="learning-approach-section section-white" style="padding: 80px 0;">
        <div class="container">
            <div class="section-header" style="text-align: center; margin-bottom: 50px;">
                <span class="section-subtitle"><?php echo e($appSubtitle); ?></span>
                <h2 class="section-title"><?php echo render_heading_with_breaks($appTitle); ?></h2>
                <p style="max-width: 650px; margin: 15px auto 0; color: #555; line-height: 1.6;"><?php echo e($appDesc); ?></p>
            </div>
            
            <div class="approach-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <?php foreach ($appCards as $idx => $card): 
                    $svg = $appSvgs[$idx % count($appSvgs)];
                ?>
                <!-- Card <?php echo ($idx + 1); ?> -->
                <div class="approach-card" style="background: #ffffff; padding: 40px 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(17, 29, 74, 0.05); border: 1px solid rgba(0,0,0,0.03); transition: transform 0.3s ease;">
                    <div class="icon-wrapper" style="width: 55px; height: 55px; background: #fdf5f2; color: #e07a5f; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 25px;">
                        <?php echo $svg; ?>
                    </div>
                    <h4 style="margin-bottom: 15px; font-size: 1.25rem; color: #111d4a; font-weight: 600;"><?php echo e($card['title'] ?? ''); ?></h4>
                    <p style="color: #666; font-size: 0.95rem; line-height: 1.6;"><?php echo e($card['description'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 04. Academics Introduction Section -->
    <section class="academics-section">
        <div class="container">
            <div class="academics-header">
                <div class="academics-title-col">
                    <span class="section-subtitle"><?php echo e($introSubtitle); ?></span>
                    <h2 class="academics-title">
                        <?php echo render_heading_with_breaks($introTitle); ?>
                    </h2>
                </div>

                <div class="academics-desc-col">
                    <p class="academics-description">
                        <?php echo e($introDesc); ?>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 05. Kindergarten Section -->
    <section class="academic-stage section-white">
        <div class="container">
            <div class="stage-grid">
                <!-- Image Column -->
                <div class="stage-img-col">
                    <div class="stage-img-wrapper">
                        <img src="<?php echo asset_url($kgImg['src']); ?>" alt="<?php echo e($kgImg['alt']); ?>" class="stage-img" onerror="this.src='https://placehold.co/600x450?text=Kindergarten'">
                    </div>
                </div>

                <!-- Content Column -->
                <div class="stage-content-col">
                    <span class="stage-subtitle"><?php echo e($kgSubtitle); ?></span>
                    <h3 class="stage-title"><?php echo render_heading_with_breaks($kgTitle); ?></h3>
                    <p class="stage-desc"><?php echo e($kgDesc); ?></p>

                    <div class="stage-features">
                        <?php foreach ($kgFeatures as $kf): ?>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text"><?php echo e($kf['title'] ?? ''); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (!empty($kgHighlight)): ?>
                    <div class="stage-highlight">
                        <p><?php echo e($kgHighlight); ?></p>
                    </div>
                    <?php endif; ?>

                    <a href="<?php echo e($kgBtn['link'] ?? '#'); ?>" class="btn-outline">
                        <?php echo e($kgBtn['text'] ?? 'Explore Kindergarten'); ?>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 06. Grades 1 - 5 Section -->
    <section class="academic-stage section-beige">
        <div class="container">
            <div class="stage-grid stage-reverse">
                <!-- Content Column -->
                <div class="stage-content-col">
                    <span class="stage-subtitle"><?php echo e($priSubtitle); ?></span>
                    <h3 class="stage-title"><?php echo render_heading_with_breaks($priTitle); ?></h3>
                    <p class="stage-desc"><?php echo e($priDesc); ?></p>

                    <div class="stage-features">
                        <?php foreach ($priFeatures as $pf): ?>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text"><?php echo e($pf['title'] ?? ''); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (!empty($priHighlight)): ?>
                    <div class="stage-highlight">
                        <p><?php echo e($priHighlight); ?></p>
                    </div>
                    <?php endif; ?>

                    <a href="<?php echo e($priBtn['link'] ?? '#'); ?>" class="btn-outline">
                        <?php echo e($priBtn['text'] ?? 'Explore Grades 1 - 5'); ?>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>

                <!-- Image Column -->
                <div class="stage-img-col">
                    <div class="stage-img-wrapper">
                        <img src="<?php echo asset_url($priImg['src']); ?>" alt="<?php echo e($priImg['alt']); ?>" class="stage-img" onerror="this.src='https://placehold.co/600x450?text=Primary+School'">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 07. Grades 6 - 10 Section -->
    <section class="academic-stage section-white">
        <div class="container">
            <div class="stage-grid">
                <!-- Image Column -->
                <div class="stage-img-col">
                    <div class="stage-img-wrapper">
                        <img src="<?php echo asset_url($midImg['src']); ?>" alt="<?php echo e($midImg['alt']); ?>" class="stage-img" onerror="this.src='https://placehold.co/600x450?text=Middle+School'">
                    </div>
                </div>

                <!-- Content Column -->
                <div class="stage-content-col">
                    <span class="stage-subtitle"><?php echo e($midSubtitle); ?></span>
                    <h3 class="stage-title"><?php echo render_heading_with_breaks($midTitle); ?></h3>
                    <p class="stage-desc"><?php echo e($midDesc); ?></p>

                    <div class="stage-features">
                        <?php foreach ($midFeatures as $mf): ?>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text"><?php echo e($mf['title'] ?? ''); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (!empty($midHighlight)): ?>
                    <div class="stage-highlight">
                        <p><?php echo e($midHighlight); ?></p>
                    </div>
                    <?php endif; ?>

                    <a href="<?php echo e($midBtn['link'] ?? '#'); ?>" class="btn-outline">
                        <?php echo e($midBtn['text'] ?? 'Explore Grades 6 - 10'); ?>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 08. Grades 11 - 12 Section -->
    <section class="academic-stage section-beige">
        <div class="container">
            <div class="stage-grid stage-reverse">
                <!-- Content Column -->
                <div class="stage-content-col">
                    <span class="stage-subtitle"><?php echo e($srSubtitle); ?></span>
                    <h3 class="stage-title"><?php echo render_heading_with_breaks($srTitle); ?></h3>
                    <p class="stage-desc"><?php echo e($srDesc); ?></p>

                    <div class="stage-features">
                        <?php foreach ($srFeatures as $sf): ?>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text"><?php echo e($sf['title'] ?? ''); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (!empty($srHighlight)): ?>
                    <div class="stage-highlight">
                        <p><?php echo e($srHighlight); ?></p>
                    </div>
                    <?php endif; ?>

                    <a href="<?php echo e($srBtn['link'] ?? '#'); ?>" class="btn-outline">
                        <?php echo e($srBtn['text'] ?? 'Explore Grades 11 - 12'); ?>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>

                <!-- Image Column -->
                <div class="stage-img-col">
                    <div class="stage-img-wrapper">
                        <img src="<?php echo asset_url($srImg['src']); ?>" alt="<?php echo e($srImg['alt']); ?>" class="stage-img" onerror="this.src='https://placehold.co/600x450?text=High+School'">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 09. Skills We Build Section -->
    <section class="skills-we-build-section section-beige" style="padding: 80px 0;">
        <div class="container">
            <div class="section-header" style="text-align: center; margin-bottom: 50px;">
                <span class="section-subtitle"><?php echo e($skSubtitle); ?></span>
                <h2 class="section-title"><?php echo render_heading_with_breaks($skTitle); ?></h2>
                <p style="max-width: 650px; margin: 15px auto 0; color: #555; line-height: 1.6;"><?php echo e($skDesc); ?></p>
            </div>
            
            <div class="approach-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <?php foreach ($skList as $skItem): ?>
                <div class="approach-card" style="background: #ffffff; padding: 30px 20px; border-radius: 12px; box-shadow: 0 10px 30px rgba(17, 29, 74, 0.05); text-align: center; border: 1px solid rgba(0,0,0,0.03);">
                    <h4 style="margin-bottom: 10px; font-size: 1.1rem; color: #111d4a; font-weight: 600;"><?php echo e($skItem['title'] ?? ''); ?></h4>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 10. CTA Banner Section -->
    <section class="cta-banner-section">
        <div class="container">
            <div class="cta-banner">
                <div class="cta-content">
                    <h2 class="cta-title"><?php echo render_heading_with_breaks($ctaTitle); ?></h2>
                    <p class="cta-desc"><?php echo e($ctaDesc); ?></p>
                </div>
                <div class="cta-action">
                    <a href="<?php echo e($ctaBtn['link'] ?? 'admissions.php'); ?>" class="btn-cta"><?php echo e($ctaBtn['text'] ?? 'Enquire Now'); ?></a>
                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
