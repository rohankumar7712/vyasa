<?php
// ========================================================
// VYASA - RESOURCES & KNOWLEDGE BASE - VYASA
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_sections = get_page_sections('resources');

$hero = $page_sections['hero_section'] ?? [];
$browse_subjects = $page_sections['browse_subjects_section'] ?? [];
$featured_materials = $page_sections['featured_materials_section'] ?? [];
$newsletter = $page_sections['newsletter_section'] ?? [];

// Fetch live downloadable publications/resources managed via admin/resources.php
$liveResources = [];
try {
    $pdo = get_db_connection();
    $resStmt = $pdo->query("SELECT * FROM resources WHERE status = 'published' ORDER BY created_at DESC");
    $liveResources = $resStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Exception $e) {
    $liveResources = [];
}

$page_title = "Resources & Knowledge Base - Vyasa";
$active_nav = "about";
$extra_css = ['css/pages/home.css', 'css/pages/achievements.css', 'css/pages/resources.css'];

// Subject tag SVG icon resolver
$getTagSvg = function(string $icon): ?string {
    $icon = trim($icon);
    if (empty($icon) || $icon === 'none') {
        return null;
    }
    if (str_starts_with($icon, '<svg')) {
        return $icon;
    }
    return match (strtolower($icon)) {
        'heart', 'psychology' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>',
        'pulse', 'wellness' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>',
        'chip', 'stem' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="14" x2="23" y2="14"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="14" x2="4" y2="14"></line></svg>',
        'code', 'coding' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 17 10 11 4 5"></polyline><line x1="12" y1="19" x2="20" y2="19"></line></svg>',
        'ai', 'database' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path></svg>',
        default => null
    };
};

require_once __DIR__ . '/includes/header.php';
?>

    <section class="resources-hero-section">
        <div class="container hero-container">
            <!-- Navigation Bar -->
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <!-- Main Content -->
            <div class="resources-hero-content">
                <div class="resources-tag">
                    <span class="resources-tag-line"></span> <?php echo e($hero['tag'] ?? 'VYASA KNOWLEDGE BASE'); ?>

                </div>
                
                <h1 class="resources-title"><?php echo e($hero['title'] ?? 'Resources & Insights'); ?></h1>
                
                <p class="resources-subtitle">
                    <?php echo nl2br(e($hero['subtitle'] ?? 'Explore our comprehensive collection of educational materials, expert parenting guides, academic journals, and tools engineered to support learning at every milestone.')); ?>

                </p>

                <!-- Search Bar -->
                <div class="resources-search-wrapper">
                    <div class="resources-search-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </div>
                    <input type="text" id="resourcesSearchInput" class="resources-search-input" placeholder="<?php echo e($hero['search_placeholder'] ?? 'Search academic guides, newsletters, tools...'); ?>" autocomplete="off">
                    <button type="button" id="resourcesSearchBtn" class="resources-search-btn"><?php echo e($hero['search_btn_text'] ?? 'Search'); ?></button>
                </div>
            </div>
        </div>
    </section>

    <!-- Browse Subjects Section -->
    <section class="resources-section">
        <div class="container">
            <div class="res-section-header">
                <div class="res-header-left">
                    <div class="res-tag-text"><?php echo e($browse_subjects['badge'] ?? 'MATERIAL DIRECTORY'); ?></div>
                    <h2 class="res-section-title"><?php echo e($browse_subjects['title'] ?? 'Browse by Subject Matter'); ?></h2>
                </div>
                <div class="res-header-right">
                    <p class="res-section-subtitle">
                        <?php echo nl2br(e($browse_subjects['subtitle'] ?? 'Access tailored assets built to provide clear support for students, parents, and educators.')); ?>

                    </p>
                </div>
            </div>
            
            <div class="tags-container">
                <?php 
                $tags = $browse_subjects['tags'] ?? [];
                $rows = array_chunk($tags, 4);
                foreach ($rows as $row):
                ?>
                <div class="tag-row row-left">
                    <?php foreach ($row as $tag): 
                        $rawTagUrl = $tag['link_url'] ?? '#';
                        $tagUrl = (!empty($rawTagUrl) && $rawTagUrl !== '#') 
                            ? (str_starts_with($rawTagUrl, 'http://') || str_starts_with($rawTagUrl, 'https://') || str_starts_with($rawTagUrl, '#') ? $rawTagUrl : BASE_URL . '/' . ltrim($rawTagUrl, '/'))
                            : '#';
                        $iconSvg = $getTagSvg($tag['icon'] ?? 'none');
                        if ($iconSvg !== null):
                    ?>
                        <a href="<?php echo e($tagUrl); ?>" class="subject-tag tag-with-icon">
                            <div class="subj-icon">
                                <?php echo $iconSvg; ?>
                            </div>
                            <div class="subj-content">
                                <span class="subj-title"><?php echo e($tag['title'] ?? ''); ?></span>
                                <span class="subj-desc"><?php echo e($tag['desc'] ?? ''); ?></span>
                            </div>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e($tagUrl); ?>" class="subject-tag">
                            <span class="subj-title"><?php echo e($tag['title'] ?? ''); ?></span>
                            <span class="subj-desc"><?php echo e($tag['desc'] ?? ''); ?></span>
                        </a>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Materials Section -->
    <section class="resources-section featured-materials-section" id="featured-materials">
        <div class="container">
            <div class="res-section-header">
                <div class="res-header-left w-100">
                    <div class="res-tag-text"><?php echo e($featured_materials['badge'] ?? 'FEATURED MATERIALS'); ?></div>
                    <h2 class="res-section-title"><?php echo e($featured_materials['title'] ?? 'Popular in Our Community This Month'); ?></h2>
                </div>
            </div>
            
            <div class="featured-grid">
                <?php 
                $mainCard = $featured_materials['main_card'] ?? [];
                $mainCardImg = get_img($mainCard['image'] ?? [], 'Images/Creative Minds.webp', 'Parenting Guide');
                $rawMainUrl = $mainCard['link_url'] ?? '#';
                $mainCardUrl = (!empty($rawMainUrl) && $rawMainUrl !== '#') 
                    ? (str_starts_with($rawMainUrl, 'http://') || str_starts_with($rawMainUrl, 'https://') || str_starts_with($rawMainUrl, '#') ? $rawMainUrl : BASE_URL . '/' . ltrim($rawMainUrl, '/'))
                    : '#';
                ?>
                <!-- Large Card (Left) -->
                <div class="feat-card-large">
                    <div class="feat-img-wrapper large-img">
                        <img src="<?php echo e(asset_url($mainCardImg['src'])); ?>" alt="<?php echo e($mainCardImg['alt']); ?>">
                    </div>
                    <div class="feat-meta">
                        <span class="feat-category"><?php echo e($mainCard['category'] ?? 'PARENTING GUIDE'); ?></span>
                        <span class="feat-date"><?php echo e($mainCard['date'] ?? '14 Feb 2026'); ?></span>
                    </div>
                    <h3 class="feat-title-large"><?php echo e($mainCard['title'] ?? 'Nurturing 21st-Century Resilience'); ?></h3>
                    <p class="feat-desc-large"><?php echo nl2br(e($mainCard['desc'] ?? 'A comprehensive guide for parents on balancing academic performance with mental wellness and mindfulness practices at home.')); ?></p>
                    <div class="feat-footer">
                        <span class="feat-author"><?php echo e($mainCard['author'] ?? 'By Ms. Revathi Raju'); ?></span>
                        <a href="<?php echo e($mainCardUrl); ?>" class="feat-arrow">&rarr;</a>
                    </div>
                </div>

                <!-- Small Cards (Right) -->
                <div class="feat-col-small">
                    <?php 
                    $sideCards = $featured_materials['side_cards'] ?? [];
                    foreach ($sideCards as $sc): 
                        $scImg = get_img($sc['image'] ?? [], 'Images/Innovation & Tech.webp', 'STEM Learning');
                        $rawScUrl = $sc['link_url'] ?? '#';
                        $scUrl = (!empty($rawScUrl) && $rawScUrl !== '#') 
                            ? (str_starts_with($rawScUrl, 'http://') || str_starts_with($rawScUrl, 'https://') || str_starts_with($rawScUrl, '#') ? $rawScUrl : BASE_URL . '/' . ltrim($rawScUrl, '/'))
                            : '#';
                    ?>
                    <div class="feat-card-small">
                        <div class="feat-img-wrapper small-img">
                            <img src="<?php echo e(asset_url($scImg['src'])); ?>" alt="<?php echo e($scImg['alt']); ?>">
                        </div>
                        <div class="feat-meta">
                            <span class="feat-category"><?php echo e($sc['category'] ?? ''); ?></span>
                            <span class="feat-date"><?php echo e($sc['date'] ?? ''); ?></span>
                        </div>
                        <h4 class="feat-title-small"><?php echo e($sc['title'] ?? ''); ?></h4>
                        <p class="feat-desc-small"><?php echo nl2br(e($sc['desc'] ?? '')); ?></p>
                        <div class="feat-footer">
                            <span class="feat-author"><?php echo e($sc['author'] ?? ''); ?></span>
                            <a href="<?php echo e($scUrl); ?>" class="feat-arrow">&rarr;</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Live Downloadable Publications & Newsletters -->
    <?php if (!empty($liveResources)): ?>
    <section class="resources-section" id="downloads-directory" style="padding-top: 20px;">
        <div class="container">
            <div class="res-section-header">
                <div class="res-header-left">
                    <div class="res-tag-text">PUBLICATIONS &amp; DOWNLOADS</div>
                    <h2 class="res-section-title">Downloadable Newsletters &amp; Brochures</h2>
                </div>
                <div class="res-header-right">
                    <p class="res-section-subtitle">
                        Access official school publications, bulletins, and curriculum documents directly.
                    </p>
                </div>
            </div>

            <div class="resources-grid" id="liveDownloadsGrid">
                <?php foreach ($liveResources as $dItem):
                    $dThumbSrc = !empty($dItem['thumbnail_path']) ? $dItem['thumbnail_path'] : 'Images/The Pragnya Bulletin.webp';
                    $dGrade = $dItem['grade_level'] ?: ($dItem['category'] ?: 'All Grades');
                    $dDateStr = !empty($dItem['publish_date']) ? date('F Y', strtotime($dItem['publish_date'])) : '';
                    $dId = (int)($dItem['id'] ?? 0);
                    $dFile = (string)($dItem['file_path'] ?? '');
                    if ($dFile !== '' && preg_match('#^https?://#i', $dFile)) {
                        $downloadUrl = $dFile;
                    } else {
                        $downloadUrl = $dId > 0
                            ? (BASE_URL . '/download.php?id=' . $dId . '&type=resource')
                            : (!empty($dFile) ? (BASE_URL . '/download.php?file=' . urlencode($dFile) . '&type=resource') : '#');
                    }
                ?>
                <div class="resource-card" data-search="<?php echo e(strtolower(($dItem['title'] ?? '') . ' ' . ($dItem['description'] ?? '') . ' ' . $dGrade)); ?>">
                    <div class="resource-img-wrapper">
                        <img src="<?php echo asset_url($dThumbSrc); ?>" alt="<?php echo e($dItem['title'] ?? 'Publication'); ?>" class="resource-img">
                    </div>
                    <div class="resource-content">
                        <div class="resource-meta">
                            <span class="grade-badge"><?php echo e(strtoupper($dGrade)); ?></span>
                            <?php if ($dDateStr): ?>
                                <span class="resource-date"><?php echo e($dDateStr); ?></span>
                            <?php endif; ?>
                        </div>
                        <h4 class="resource-title"><?php echo e($dItem['title'] ?? ''); ?></h4>
                        <?php if (!empty($dItem['description'])): ?>
                            <p class="resource-desc"><?php echo e($dItem['description']); ?></p>
                        <?php endif; ?>
                        <a href="<?php echo e($downloadUrl); ?>" class="btn-download" download title="Download <?php echo e($dItem['title'] ?? ''); ?>">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                            Download PDF
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
                <div id="noDownloadsMatchMsg" style="display:none; text-align:center; padding:32px 20px; grid-column:1/-1; color:#64748b; font-size:15px; font-weight:500;">
                    No downloadable resources found matching your search.
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Newsletter Section -->
    <section class="resources-newsletter-section">
        <div class="container">
            <div class="newsletter-box">
                <h2 class="newsletter-title"><?php echo e($newsletter['title'] ?? 'Stay Informed with Vyasa Insights'); ?></h2>
                <p class="newsletter-subtitle">
                    <?php echo nl2br(e($newsletter['subtitle'] ?? 'Subscribe to our monthly resource newsletter. Get curated educational materials, parenting strategies, and critical curriculum schedules sent straight to your inbox.')); ?>

                </p>
                <form class="newsletter-form" method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                    <input type="hidden" name="source_page" value="resources_newsletter">
                    <input type="email" name="EmailAddress" class="newsletter-input" placeholder="<?php echo e($newsletter['input_placeholder'] ?? 'Enter your email address...'); ?>" required>
                    <button type="submit" class="newsletter-btn"><?php echo e($newsletter['btn_text'] ?? 'Subscribe'); ?></button>
                </form>
            </div>
        </div>
    </section>

    <script>
    (function() {
        const searchInput = document.getElementById('resourcesSearchInput');
        const searchBtn = document.getElementById('resourcesSearchBtn');
        if (!searchInput) return;

        function applyResourceSearch(shouldScroll) {
            const q = searchInput.value.trim().toLowerCase();

            // Filter live downloadable cards
            const downloadCards = document.querySelectorAll('#liveDownloadsGrid .resource-card');
            let visibleDownloads = 0;
            downloadCards.forEach(function(card) {
                const text = (card.getAttribute('data-search') || card.textContent || '').toLowerCase();
                const match = !q || text.includes(q);
                card.style.display = match ? '' : 'none';
                if (match) visibleDownloads++;
            });
            const noDlMsg = document.getElementById('noDownloadsMatchMsg');
            if (noDlMsg) {
                noDlMsg.style.display = (downloadCards.length > 0 && visibleDownloads === 0) ? 'block' : 'none';
            }

            // Filter subject tags
            document.querySelectorAll('.subject-tag').forEach(function(tag) {
                const match = !q || tag.textContent.toLowerCase().includes(q);
                tag.style.display = match ? '' : 'none';
            });

            // Filter featured material cards
            document.querySelectorAll('.feat-card-large, .feat-card-small').forEach(function(card) {
                const match = !q || card.textContent.toLowerCase().includes(q);
                card.style.display = match ? '' : 'none';
            });

            if (shouldScroll && q) {
                const target = document.getElementById('downloads-directory') || document.querySelector('.resources-section');
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        searchInput.addEventListener('input', function() { applyResourceSearch(false); });
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyResourceSearch(true);
            }
        });
        if (searchBtn) {
            searchBtn.addEventListener('click', function() { applyResourceSearch(true); });
        }

        // Interactive same-page subject tags (scroll & filter instead of reloading resources.php)
        document.querySelectorAll('.subject-tag').forEach(function(tag) {
            tag.addEventListener('click', function(e) {
                const href = (tag.getAttribute('href') || '').trim();
                const isSamePage = href === '#' || href.endsWith('resources.php') || href.includes('resources.php#');
                if (!isSamePage) return; // Let external / other-page links navigate normally

                e.preventDefault();
                const titleEl = tag.querySelector('.subj-title');
                const tagTitle = (titleEl ? titleEl.textContent : tag.textContent).trim();
                const lower = tagTitle.toLowerCase();

                // Reset search if clicking general directory/downloads tags; otherwise filter by topic keyword
                const showAllKeywords = ['downloads', 'newsletter', 'school magazine', 'prospectus', 'annual report', 'e-books'];
                const isGeneralDownloads = showAllKeywords.some(k => lower.includes(k));

                if (isGeneralDownloads) {
                    searchInput.value = '';
                    applyResourceSearch(false);
                } else {
                    const kw = lower.split('&')[0].trim().split(' ')[0];
                    searchInput.value = kw;
                    applyResourceSearch(false);
                    // Ensure subject tags themselves remain visible after clicking one
                    document.querySelectorAll('.subject-tag').forEach(t => t.style.display = '');
                }

                const anchorId = href.includes('#') ? href.split('#')[1] : '';
                const target = (anchorId && document.getElementById(anchorId))
                    || (isGeneralDownloads ? document.getElementById('downloads-directory') : document.getElementById('featured-materials'))
                    || document.getElementById('downloads-directory');
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    })();
    </script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
