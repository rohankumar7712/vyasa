<?php
// ========================================================
// VYASA - FULL ARTICLE READER PAGE
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';

$pdo = get_db_connection();

$slug = trim((string)($_GET['slug'] ?? ''));
$id   = (int)($_GET['id'] ?? 0);

$article = null;
try {
    if ($slug !== '') {
        $stmt = $pdo->prepare("SELECT * FROM articles WHERE slug = :slug AND status = 'published' LIMIT 1");
        $stmt->execute([':slug' => $slug]);
        $article = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    if (!$article && $id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id AND status = 'published' LIMIT 1");
        $stmt->execute([':id' => $id]);
        $article = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
} catch (Exception $e) {
    error_log("Article detail fetch error: " . $e->getMessage());
}

if (!$article) {
    http_response_code(404);
}

$relatedArticles = [];
try {
    $excludeId = $article ? (int)$article['id'] : 0;
    $relStmt = $pdo->prepare("
        SELECT id, slug, title, category, excerpt, content, featured_image, published_at, created_at
        FROM articles
        WHERE status = 'published' AND id != :exclude_id
        ORDER BY published_at DESC, created_at DESC
        LIMIT 3
    ");
    $relStmt->execute([':exclude_id' => $excludeId]);
    $relatedArticles = $relStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Exception $e) {
    error_log("Related articles fetch error: " . $e->getMessage());
}

function render_safe_article_body(string $raw): string {
    $trimmed = trim($raw);
    if ($trimmed === '') {
        return '<p>Full article content will be updated shortly.</p>';
    }

    // If plain text (no HTML tags), render clean paragraphs
    if ($trimmed === strip_tags($trimmed)) {
        $paragraphs = preg_split('/\R{2,}/', $trimmed);
        $html = '';
        foreach ($paragraphs as $p) {
            $p = trim($p);
            if ($p !== '') {
                $html .= '<p>' . nl2br(e($p)) . '</p>';
            }
        }
        return $html ?: '<p>' . nl2br(e($trimmed)) . '</p>';
    }

    // Rich HTML: strip dangerous tags and inline event handlers
    $clean = preg_replace('/<(script|style|iframe|object|embed)\b[^>]*>.*?<\/\1>/is', '', $trimmed);
    $clean = preg_replace('/\son\w+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean);
    $clean = preg_replace('/href\s*=\s*(["\'])\s*javascript:[^"\']*\1/i', 'href="#"', $clean);
    return $clean;
}

$page_title = $article ? $article['title'] : 'Article Not Found';
$page_desc  = $article && !empty($article['excerpt'])
    ? $article['excerpt']
    : 'Read the latest news, milestones, and updates from Vyasa International School & PU College.';
$extra_css  = ['css/pages/home.css', 'css/pages/achievements.css', 'css/pages/news.css'];

require_once __DIR__ . '/includes/header.php';
?>

<style>
    .article-reader-hero {
        position: relative;
        background: linear-gradient(135deg, #0b2458 0%, #001845 100%);
        padding: 0 0 64px 0;
        color: #ffffff;
    }
    .article-reader-hero-inner {
        max-width: 880px;
        margin: 44px auto 0 auto;
    }
    .article-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.78);
        margin-bottom: 18px;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
    }
    .article-breadcrumb:hover {
        color: #ffffff;
    }
    .article-hero-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }
    .article-hero-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.28);
    }
    .article-hero-meta-item {
        font-size: 0.88rem;
        color: rgba(255, 255, 255, 0.84);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .article-hero-title {
        font-family: 'Gupter', 'Poppins', serif;
        font-size: clamp(2rem, 3.8vw, 3rem);
        line-height: 1.18;
        font-weight: 700;
        margin: 0;
        color: #ffffff;
    }
    .article-reader-section {
        padding: 56px 0 72px 0;
        background: #ffffff;
    }
    .article-reader-card {
        max-width: 880px;
        margin: 0 auto;
    }
    .article-cover-wrap {
        width: 100%;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 32px;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.1);
        border: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    .article-cover-wrap img {
        width: 100%;
        max-height: 460px;
        object-fit: cover;
        display: block;
    }
    .article-lead-excerpt {
        font-size: 1.14rem;
        line-height: 1.7;
        color: #1e293b;
        font-weight: 500;
        background: #f8fafc;
        border-left: 4px solid #002b7f;
        padding: 18px 22px;
        border-radius: 0 12px 12px 0;
        margin: 0 0 28px 0;
    }
    .article-prose {
        font-size: 1.04rem;
        line-height: 1.82;
        color: #334155;
    }
    .article-prose p {
        margin: 0 0 20px 0;
    }
    .article-prose h2,
    .article-prose h3 {
        color: #0b2458;
        margin: 28px 0 12px 0;
        line-height: 1.3;
    }
    .article-prose ul,
    .article-prose ol {
        margin: 0 0 20px 0;
        padding-left: 24px;
    }
    .article-prose li {
        margin-bottom: 8px;
    }
    .article-footer-bar {
        margin-top: 40px;
        padding-top: 24px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    .article-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 8px;
        background: #002b7f;
        color: #ffffff;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.2s;
    }
    .article-back-btn:hover {
        background: #001f5c;
    }
</style>

<section class="article-reader-hero">
    <div class="container hero-container">
        <?php require_once __DIR__ . '/includes/navbar.php'; ?>

        <div class="article-reader-hero-inner">
            <a href="<?php echo BASE_URL; ?>/vyasa-news-and-events.php" class="article-breadcrumb">
                <i class="fa-solid fa-arrow-left"></i> Back to News & Updates
            </a>

            <?php if ($article): ?>
                <?php
                    $pubDateRaw = !empty($article['published_at']) ? $article['published_at'] : $article['created_at'];
                    $pubDateFormatted = date('F d, Y', strtotime($pubDateRaw));
                    $wordCount = str_word_count(strip_tags((string)($article['content'] ?? '') . ' ' . (string)($article['excerpt'] ?? '')));
                    $readMins = max(1, (int)ceil($wordCount / 200));
                ?>
                <div class="article-hero-meta">
                    <span class="article-hero-badge"><?php echo e($article['category'] ?: 'News'); ?></span>
                    <span class="article-hero-meta-item">
                        <i class="fa-regular fa-calendar"></i> <?php echo e($pubDateFormatted); ?>
                    </span>
                    <?php if (!empty($article['author'])): ?>
                        <span class="article-hero-meta-item">
                            <i class="fa-regular fa-user"></i> <?php echo e($article['author']); ?>
                        </span>
                    <?php endif; ?>
                    <span class="article-hero-meta-item">
                        <i class="fa-regular fa-clock"></i> <?php echo $readMins; ?> min read
                    </span>
                </div>
                <h1 class="article-hero-title"><?php echo e($article['title']); ?></h1>
            <?php else: ?>
                <h1 class="article-hero-title">Article Not Found</h1>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="article-reader-section">
    <div class="container">
        <div class="article-reader-card">
            <?php if ($article): ?>
                <?php
                    $imgSrc = !empty($article['featured_image']) ? $article['featured_image'] : 'Images/Academic Excellence.webp';
                ?>
                <div class="article-cover-wrap">
                    <img src="<?php echo e(asset_url($imgSrc)); ?>" alt="<?php echo e($article['title']); ?>">
                </div>

                <?php if (!empty($article['excerpt'])): ?>
                    <p class="article-lead-excerpt"><?php echo e($article['excerpt']); ?></p>
                <?php endif; ?>

                <div class="article-prose">
                    <?php echo render_safe_article_body((string)($article['content'] ?? '')); ?>
                </div>

                <div class="article-footer-bar">
                    <a href="<?php echo BASE_URL; ?>/vyasa-news-and-events.php" class="article-back-btn">
                        <i class="fa-solid fa-arrow-left"></i> All News & Updates
                    </a>
                    <span style="font-size: 0.88rem; color: #64748b;">
                        Published by <strong><?php echo e($article['author'] ?: 'Vyasa Editorial'); ?></strong>
                    </span>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 48px 24px; border: 1px solid #e2e8f0; border-radius: 16px; background: #f8fafc;">
                    <i class="fa-regular fa-newspaper" style="font-size: 42px; color: #94a3b8; margin-bottom: 14px; display: block;"></i>
                    <h2 style="margin: 0 0 8px 0; color: #0f172a;">This article could not be found</h2>
                    <p style="margin: 0 0 24px 0; color: #64748b;">It may have been moved, unpublished, or the link may be outdated.</p>
                    <a href="<?php echo BASE_URL; ?>/vyasa-news-and-events.php" class="article-back-btn">
                        <i class="fa-solid fa-arrow-left"></i> Browse Latest News & Updates
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if (!empty($relatedArticles)): ?>
<section class="news-section news-section-beige">
    <div class="container">
        <div class="news-section-header">
            <div class="news-header-left">
                <div class="news-tag-text">KEEP READING</div>
                <h2 class="news-section-title">More News & Updates</h2>
            </div>
        </div>

        <div class="news-grid">
            <?php foreach ($relatedArticles as $rel): ?>
                <?php
                    $relCatUpper = strtoupper($rel['category'] ?: 'NEWS');
                    $relBadgeClass = 'badge-blue';
                    if (strpos($relCatUpper, 'STEM') !== false || strpos($relCatUpper, 'INNOV') !== false) {
                        $relBadgeClass = 'badge-yellow';
                    } elseif (strpos($relCatUpper, 'EVENT') !== false || strpos($relCatUpper, 'SPORT') !== false) {
                        $relBadgeClass = 'badge-green';
                    }
                    $relImg = !empty($rel['featured_image']) ? $rel['featured_image'] : 'Images/Academic Excellence.webp';
                    $relDate = !empty($rel['published_at']) ? date('F d, Y', strtotime($rel['published_at'])) : date('F d, Y', strtotime($rel['created_at']));
                    $relDesc = !empty($rel['excerpt']) ? $rel['excerpt'] : (substr(strip_tags($rel['content'] ?? ''), 0, 110) . '...');
                    $relUrl = !empty($rel['slug'])
                        ? 'article.php?slug=' . urlencode($rel['slug'])
                        : 'article.php?id=' . (int)$rel['id'];
                ?>
                <div class="news-card">
                    <div class="news-card-img">
                        <img src="<?php echo e(asset_url($relImg)); ?>" alt="<?php echo e($rel['title']); ?>">
                    </div>
                    <div class="news-card-content">
                        <div class="news-card-meta">
                            <span class="news-badge <?php echo e($relBadgeClass); ?>"><?php echo e($relCatUpper); ?></span>
                            <span class="news-date"><?php echo e($relDate); ?></span>
                        </div>
                        <h3 class="news-card-title"><?php echo e($rel['title']); ?></h3>
                        <p class="news-card-desc"><?php echo e($relDesc); ?></p>
                        <a href="<?php echo e(asset_url($relUrl)); ?>" class="news-read-more">Read Full Article →</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

