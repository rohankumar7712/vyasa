<?php
// ========================================================
// VYASA - DYNAMIC MODEL UNITED NATIONS (MUN)
// Powered by config/page_schemas.json & MySQL page_sections
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_title = "Model United Nations (MUN) - Vyasa";
$page_desc = "Vyasa Model United Nations conference details, diplomatic committees, debate skills, and global leadership building.";
$active_nav = "campuslife";
$extra_css = ['css/pages/home.css', 'css/pages/campuslife.css'];

$munSections = get_page_sections('mun');

// 01. Hero Section
$hero = $munSections['hero_section'] ?? ($munSections['hero'] ?? []);
$heroBadge = $hero['badge_text'] ?? 'GLOBAL LEADERSHIP';
$heroTitle = $hero['title'] ?? 'Vyasa Model United Nations';
$heroSub = $hero['subtitle'] ?? 'Empowering the leaders of tomorrow through diplomacy, debate, and global awareness. Join the most prestigious MUN conference in the region.';
$heroBg = get_img($hero['bg_image'] ?? null, 'https://images.unsplash.com/photo-1573164713988-8665fc963095?auto=format&fit=crop&w=1600&q=80', 'Vyasa MUN Conference');

// 02. About Section
$about = $munSections['about_section'] ?? ($munSections['about'] ?? []);
$abtSub = $about['subtitle'] ?? 'ABOUT VYASA MUN';
$abtTitle = $about['title'] ?? 'Shaping Future Diplomats';
$abtDesc = $about['description'] ?? 'Vyasa MUN is an academic simulation of the United Nations where students play the role of delegates from different countries and attempt to solve real-world issues.';
$cards = !empty($about['cards']) && is_array($about['cards']) ? $about['cards'] : [];

require_once __DIR__ . '/includes/header.php';
?>

    <style>
        .mun-hero-section {
            background-size: cover;
            background-position: center;
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .mun-hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(10, 45, 82, 0.9) 0%, rgba(22, 90, 160, 0.7) 100%);
            z-index: 1;
        }
        .mun-hero-content {
            text-align: left;
            padding-top: 100px;
            max-width: 800px;
            padding-bottom: 80px;
            position: relative;
            z-index: 2;
        }
        .mun-badge {
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 20px;
            color: white;
        }
        .mun-title {
            font-size: clamp(40px, 5vw, 64px);
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.1;
            color: white;
        }
        .mun-subtitle {
            font-size: 18px;
            line-height: 1.6;
            opacity: 0.9;
            color: white;
        }
    </style>

    <!-- 01. Hero Section -->
    <section class="mun-hero-section" style="background-image: url('<?php echo asset_url($heroBg['src']); ?>');">
        <div class="mun-hero-overlay"></div>

        <div class="container hero-container" style="position: relative; z-index: 2;">
            <!-- Navigation Bar -->
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <div class="mun-hero-content">
                <span class="mun-badge"><?php echo e($heroBadge); ?></span>
                <h1 class="mun-title"><?php echo render_heading_with_breaks($heroTitle); ?></h1>
                <p class="mun-subtitle">
                    <?php echo e($heroSub); ?>
                </p>
            </div>
        </div>
    </section>

    <!-- 02. About Section -->
    <section class="section">
        <div class="container">
            <div class="campus-env-header">
                <div class="campus-env-title-wrap">
                    <span class="campus-env-label"><?php echo e($abtSub); ?></span>
                    <h2 class="campus-env-title"><?php echo render_heading_with_breaks($abtTitle); ?></h2>
                </div>
                <div class="campus-env-desc-wrap">
                    <p class="campus-env-desc"><?php echo e($abtDesc); ?></p>
                </div>
            </div>
            
            <div class="campus-env-grid">
                <?php foreach ($cards as $c): 
                    $cImg = get_img($c['image'] ?? null, 'https://images.unsplash.com/photo-1541829070764-84a7d30dd3f3?auto=format&fit=crop&w=800&q=80', $c['title'] ?? 'Pillar Card');
                ?>
                <div class="env-card">
                    <img src="<?php echo asset_url($cImg['src']); ?>" alt="<?php echo e($cImg['alt']); ?>" class="env-card-img">
                    <div class="env-card-content">
                        <h3 class="env-card-title"><?php echo e($c['title'] ?? ''); ?></h3>
                        <p class="env-card-desc"><?php echo e($c['desc'] ?? ''); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
