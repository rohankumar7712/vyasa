<?php
// ========================================================
// VYASA - DYNAMIC CAMBRIDGE CURRICULUM PAGE
// Powered by config/page_schemas.json & MySQL page_sections
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_title = "Cambridge Curriculum - Vyasa International";
$page_desc  = "A globally recognised Cambridge Primary programme designed to nurture lifelong learning, critical thinking, creativity, character, and the essential skills students need for the 21st century.";
$active_nav = "about";
$extra_css  = ['css/pages/home.css', 'css/pages/cambridge-curriculum.css'];

$cambridgeSections = get_page_sections('cambridge-curriculum');

// 01. Hero Section
$hero = $cambridgeSections['hero_section'] ?? ($cambridgeSections['hero'] ?? []);
$heroTitle = $hero['title'] ?? 'Cambridge Curriculum';
$heroSub   = $hero['sub_heading'] ?? 'Inspiring Learners. Shaping Global Citizens.';
$heroDesc  = $hero['description'] ?? 'A globally recognised Cambridge Primary programme designed to nurture lifelong learning, critical thinking, creativity, character, and the essential skills students need for the 21st century.';

// 02. Overview Section
$overview = $cambridgeSections['overview_section'] ?? ($cambridgeSections['overview'] ?? []);
$overSub   = $overview['subtitle'] ?? 'CAMBRIDGE PRIMARY';
$overTitle = $overview['title'] ?? "A World-Class\nFoundation for\nLifelong Learning.";
$overDesc1 = $overview['desc_1'] ?? 'At Vyasa International School, our Cambridge Primary Programme provides a well-rounded and enriching educational experience. Aligned with the globally recognised Cambridge Pathway, it combines strong academic foundations with character building, creativity, critical thinking, and essential 21st-century skills.';
$overDesc2 = $overview['desc_2'] ?? 'Rooted in the ethos of our institution, the programme inspires a love for learning while preparing students to grow into confident, responsible, and globally aware individuals.';

// 03. Why Choose Cambridge Section
$why_sec = $cambridgeSections['why_choose_section'] ?? ($cambridgeSections['why_choose'] ?? []);
$whySub   = $why_sec['subtitle'] ?? 'WHY CHOOSE CAMBRIDGE';
$whyTitle = $why_sec['title'] ?? 'A Balanced Approach to Learning';
$whyDesc  = $why_sec['description'] ?? 'The Cambridge Primary curriculum provides a strong academic foundation while placing equal importance on character, creativity, critical thinking, and the development of confident learners.';
$whyFeats = !empty($why_sec['features']) && is_array($why_sec['features']) ? $why_sec['features'] : [];
$whyHighlight = $why_sec['highlight'] ?? 'Well-Rounded Learning — Students develop academically while building the confidence, creativity, character, and thinking skills needed to navigate an evolving world.';
$whyImg   = get_img($why_sec['image'] ?? null, 'Images/Our Lagacy.webp', 'Cambridge Primary Programme');

// 04. Learning Approach Section (3E's)
$appr_sec = $cambridgeSections['learning_approach_section'] ?? ($cambridgeSections['learning_approach'] ?? []);
$apprSub   = $appr_sec['subtitle'] ?? 'OUR LEARNING PHILOSOPHY';
$apprTitle = $appr_sec['title'] ?? 'Explore. Engage. Experience.';
$apprDesc  = $appr_sec['description'] ?? 'At Vyasa, education is a journey of exploring, engaging, and experiencing. The 3E approach provides the foundation for self-discovery, lifelong learning, and a student-centred educational experience.';
$apprFeats = !empty($appr_sec['features']) && is_array($appr_sec['features']) ? $appr_sec['features'] : [];
$apprHighlight = $appr_sec['highlight'] ?? "The 3E's encourage children to take an active role in their learning journey while developing curiosity, confidence, independence, and a lasting love for learning.";
$apprImg   = get_img($appr_sec['image'] ?? null, 'Images/Leadership Development.webp', 'Cambridge Learning Approach');

// 05. Co-Curricular Section
$co_sec = $cambridgeSections['co_curricular_section'] ?? ($cambridgeSections['co_curricular'] ?? []);
$coSub   = $co_sec['subtitle'] ?? 'BEYOND ACADEMICS';
$coTitle = $co_sec['title'] ?? 'Learning Beyond the Classroom';
$coDesc  = $co_sec['description'] ?? 'We believe that true education extends beyond academics. The Cambridge Primary Programme at VIS integrates co-curricular activities that encourage students to explore their interests while developing creativity, teamwork, leadership, and social responsibility.';
$coFeats = !empty($co_sec['features']) && is_array($co_sec['features']) ? $co_sec['features'] : [];
$coHighlight = $co_sec['highlight'] ?? 'Holistic Development — Co-curricular experiences help students discover their interests, express themselves, collaborate with others, and grow with confidence.';
$coImg   = get_img($co_sec['image'] ?? null, 'Images/Community Service.webp', 'Cambridge Co-Curricular Activities');

// 06. Commitment Section
$com_sec = $cambridgeSections['commitment_section'] ?? ($cambridgeSections['commitment'] ?? []);
$comSub   = $com_sec['subtitle'] ?? 'OUR COMMITMENT';
$comTitle = $com_sec['title'] ?? 'Fostering Excellence & Global Citizenship';
$comDesc  = $com_sec['description'] ?? 'Our commitment extends beyond academic proficiency. We aim to nurture individuals who are socially responsible, globally aware, ethical, and equipped with the skills required to contribute meaningfully to society.';
$comFeats = !empty($com_sec['features']) && is_array($com_sec['features']) ? $com_sec['features'] : [];
$comHighlight = $com_sec['highlight'] ?? 'Global Citizens — Students are encouraged to respect different cultures and perspectives while developing the responsibility, integrity, and confidence to make a positive contribution to society.';
$comImg   = get_img($com_sec['image'] ?? null, 'Images/Commerce Stream.webp', 'Global Citizenship at Vyasa International School');

// 07. CTA Section
$cta_sec = $cambridgeSections['cta_section'] ?? ($cambridgeSections['cta'] ?? []);
$ctaTitle = $cta_sec['title'] ?? 'Begin the Cambridge Journey';
$ctaDesc  = $cta_sec['description'] ?? 'Discover an education that empowers students to excel academically, grow personally, contribute to society, and become confident global citizens.';
$ctaBtn   = get_btn($cta_sec['button'] ?? null, 'Explore Admissions', 'admissions.php');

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

    <!-- 02. Cambridge Overview Section -->
    <section class="academics-section" id="cambridge-overview">
        <div class="container">
            <div class="academics-header">
                <div class="academics-title-col">
                    <span class="section-subtitle">
                        <?php echo e($overSub); ?>
                    </span>

                    <h2 class="academics-title">
                        <?php echo render_heading_with_breaks($overTitle); ?>
                    </h2>
                </div>

                <div class="academics-desc-col">
                    <p class="academics-description">
                        <?php echo e($overDesc1); ?>
                    </p>

                    <p class="academics-description">
                        <?php echo e($overDesc2); ?>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 03. Why Choose Cambridge Section -->
    <section class="academic-stage section-white">
        <div class="container">
            <div class="stage-grid">
                <!-- Image -->
                <div class="stage-img-col">
                    <div class="stage-img-wrapper">
                        <img
                            src="<?php echo asset_url($whyImg['src']); ?>"
                            alt="<?php echo e($whyImg['alt']); ?>"
                            class="stage-img"
                        >
                    </div>
                </div>

                <!-- Content -->
                <div class="stage-content-col">
                    <span class="stage-subtitle">
                        <?php echo e($whySub); ?>
                    </span>

                    <h3 class="stage-title">
                        <?php echo render_heading_with_breaks($whyTitle); ?>
                    </h3>

                    <p class="stage-desc">
                        <?php echo e($whyDesc); ?>
                    </p>

                    <div class="stage-features">
                        <?php foreach ($whyFeats as $f): ?>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">
                                <?php echo e(is_array($f) ? ($f['text'] ?? '') : $f); ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="stage-highlight">
                        <p>
                            <?php echo e($whyHighlight); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 04. Learning Philosophy Section (3E's) -->
    <section class="academic-stage section-beige" id="learning-approach">
        <div class="container">
            <div class="stage-grid stage-reverse">
                <!-- Content -->
                <div class="stage-content-col">
                    <span class="stage-subtitle">
                        <?php echo e($apprSub); ?>
                    </span>

                    <h3 class="stage-title">
                        <?php echo render_heading_with_breaks($apprTitle); ?>
                    </h3>

                    <p class="stage-desc">
                        <?php echo e($apprDesc); ?>
                    </p>

                    <div class="stage-features">
                        <?php foreach ($apprFeats as $f): ?>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">
                                <?php echo e(is_array($f) ? ($f['text'] ?? '') : $f); ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="stage-highlight">
                        <p>
                            <?php echo e($apprHighlight); ?>
                        </p>
                    </div>
                </div>

                <!-- Image -->
                <div class="stage-img-col">
                    <div class="stage-img-wrapper">
                        <img
                            src="<?php echo asset_url($apprImg['src']); ?>"
                            alt="<?php echo e($apprImg['alt']); ?>"
                            class="stage-img"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 05. Co-Curricular Activities Section -->
    <section class="academic-stage section-white">
        <div class="container">
            <div class="stage-grid">
                <!-- Image -->
                <div class="stage-img-col">
                    <div class="stage-img-wrapper">
                        <img
                            src="<?php echo asset_url($coImg['src']); ?>"
                            alt="<?php echo e($coImg['alt']); ?>"
                            class="stage-img"
                        >
                    </div>
                </div>

                <!-- Content -->
                <div class="stage-content-col">
                    <span class="stage-subtitle">
                        <?php echo e($coSub); ?>
                    </span>

                    <h3 class="stage-title">
                        <?php echo render_heading_with_breaks($coTitle); ?>
                    </h3>

                    <p class="stage-desc">
                        <?php echo e($coDesc); ?>
                    </p>

                    <div class="stage-features">
                        <?php foreach ($coFeats as $f): ?>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">
                                <?php echo e(is_array($f) ? ($f['text'] ?? '') : $f); ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="stage-highlight">
                        <p>
                            <?php echo e($coHighlight); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 06. Our Commitment Section -->
    <section class="academic-stage section-beige">
        <div class="container">
            <div class="stage-grid stage-reverse">
                <!-- Content -->
                <div class="stage-content-col">
                    <span class="stage-subtitle">
                        <?php echo e($comSub); ?>
                    </span>

                    <h3 class="stage-title">
                        <?php echo render_heading_with_breaks($comTitle); ?>
                    </h3>

                    <p class="stage-desc">
                        <?php echo e($comDesc); ?>
                    </p>

                    <div class="stage-features">
                        <?php foreach ($comFeats as $f): ?>
                        <div class="feature-item">
                            <span class="feature-icon"></span>
                            <span class="feature-text">
                                <?php echo e(is_array($f) ? ($f['text'] ?? '') : $f); ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="stage-highlight">
                        <p>
                            <?php echo e($comHighlight); ?>
                        </p>
                    </div>
                </div>

                <!-- Image -->
                <div class="stage-img-col">
                    <div class="stage-img-wrapper">
                        <img
                            src="<?php echo asset_url($comImg['src']); ?>"
                            alt="<?php echo e($comImg['alt']); ?>"
                            class="stage-img"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 07. Final CTA Section -->
    <section class="cta-banner-section">
        <div class="container">
            <div class="cta-banner">
                <div class="cta-content">
                    <h2 class="cta-title">
                        <?php echo render_heading_with_breaks($ctaTitle); ?>
                    </h2>

                    <p class="cta-desc">
                        <?php echo e($ctaDesc); ?>
                    </p>
                </div>

                <div class="cta-action">
                    <a href="<?php echo e($ctaBtn['link']); ?>" class="btn-cta">
                        <?php echo e($ctaBtn['text']); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
