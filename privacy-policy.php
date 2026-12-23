<?php
// ========================================================
// VYASA - PRIVACY POLICY - VYASA INTERNATIONAL SCHOOL
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_sections = get_page_sections('privacy-policy');

$hero = $page_sections['hero_section'] ?? [];
$policy_content = $page_sections['policy_content_section'] ?? [];

$page_title = "Privacy Policy - Vyasa International School";
$active_nav = "about";
$extra_css = ['css/pages/home.css', 'css/pages/privacy-policy.css'];

require_once __DIR__ . '/includes/header.php';
?>

    <section class="privacy-hero-section">
        <div class="container hero-container">
            <!-- Navigation Bar -->
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <div class="privacy-hero-content">
                <span class="privacy-tag"><?php echo e($hero['tag'] ?? 'CONFIDENTIALITY & TRUST'); ?></span>
                <h1 class="privacy-title"><?php echo e($hero['title'] ?? 'Privacy Policy'); ?></h1>
                <span class="privacy-date"><?php echo e($hero['last_updated'] ?? 'Last updated: March 15, 2026'); ?></span>
            </div>
        </div>
    </section>

    <section class="privacy-layout-section">
        <div class="privacy-grid">
            <?php 
            $tocTitle = $policy_content['toc_title'] ?? 'Table of Contents';
            $articles = $policy_content['articles'] ?? [];
            ?>
            <!-- Table of Contents Sidebar -->
            <aside class="privacy-sidebar">
                <h3 class="toc-title"><?php echo e($tocTitle); ?></h3>
                <nav class="toc-nav">
                    <?php foreach ($articles as $index => $article): 
                        $secId = !empty($article['section_id']) ? $article['section_id'] : ('section-' . ($index + 1));
                        $activeClass = ($index === 0) ? ' active' : '';
                    ?>
                    <a href="#<?php echo e($secId); ?>" class="toc-link<?php echo $activeClass; ?>"><?php echo e($article['title'] ?? ''); ?></a>
                    <?php endforeach; ?>
                </nav>
            </aside>

            <!-- Main Privacy Content -->
            <main class="privacy-content">
                <?php foreach ($articles as $index => $article): 
                    $secId = !empty($article['section_id']) ? $article['section_id'] : ('section-' . ($index + 1));
                    $listItemsText = trim($article['list_items'] ?? '');
                    $contactBox = $article['contact_box'] ?? [];
                    $hasContactBox = !empty($contactBox['title']) || !empty($contactBox['contact_info']) || !empty($contactBox['address']);
                ?>
                <div id="<?php echo e($secId); ?>" class="policy-section">
                    <h2><?php echo e($article['title'] ?? ''); ?></h2>
                    <?php if (!empty($article['content'])): ?>
                    <p><?php echo nl2br(e($article['content'])); ?></p>
                    <?php endif; ?>

                    <?php if (!empty($listItemsText)): 
                        $lines = array_filter(array_map('trim', explode("\n", $listItemsText)));
                        if (!empty($lines)):
                    ?>
                    <ul>
                        <?php foreach ($lines as $line): ?>
                        <li><?php echo e($line); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; endif; ?>

                    <?php if ($hasContactBox): ?>
                    <div class="contact-box">
                        <?php if (!empty($contactBox['title'])): ?>
                        <h4><?php echo e($contactBox['title']); ?></h4>
                        <?php endif; ?>
                        <?php if (!empty($contactBox['contact_info'])): ?>
                        <p><?php echo e($contactBox['contact_info']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($contactBox['address'])): ?>
                        <p><?php echo e($contactBox['address']); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </main>
        </div>
    </section>

    <script src="<?php echo BASE_URL; ?>/js/privacy-policy.js"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
