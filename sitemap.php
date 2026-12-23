<?php
// ========================================================
// DYNAMIC XML SITEMAP GENERATOR FOR SEARCH ENGINES
// Delivers XML with real-time published articles & pages
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';

header('Content-Type: application/xml; charset=utf-8');

$base = rtrim(BASE_URL, '/');

$pages = [
    ['loc' => '/',                                    'priority' => '1.0', 'changefreq' => 'daily'],
    ['loc' => '/index.php',                           'priority' => '1.0', 'changefreq' => 'daily'],
    ['loc' => '/admissions.php',                      'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => '/academics.php',                       'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => '/about-us.php',                        'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => '/circulars.php',                       'priority' => '0.8', 'changefreq' => 'daily'],
    ['loc' => '/vyasa-curriculum.php',                'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => '/cbse-curriculum.php',                 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => '/cambridge-curriculum.php',            'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => '/vyasa-pu-college.php',                'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => '/integrated-coaching-programs.php',    'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => '/vyasa-achievements.php',              'priority' => '0.8', 'changefreq' => 'weekly'],
    ['loc' => '/vyasa-news-and-events.php',           'priority' => '0.8', 'changefreq' => 'daily'],
    ['loc' => '/campuslife.php',                      'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => '/vyasa-facilities.php',                'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => '/contact-us.php',                      'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => '/careers.php',                         'priority' => '0.6', 'changefreq' => 'monthly'],
    ['loc' => '/vyasa-faq.php',                       'priority' => '0.6', 'changefreq' => 'monthly'],
    ['loc' => '/vyasa-gallery.php',                   'priority' => '0.6', 'changefreq' => 'monthly'],
    ['loc' => '/resources.php',                       'priority' => '0.6', 'changefreq' => 'weekly'],
    ['loc' => '/results.php',                         'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => '/mun.php',                             'priority' => '0.6', 'changefreq' => 'monthly'],
    ['loc' => '/parent.php',                          'priority' => '0.6', 'changefreq' => 'monthly'],
    ['loc' => '/privacy-policy.php',                  'priority' => '0.3', 'changefreq' => 'yearly'],
    ['loc' => '/terms-of-service.php',                'priority' => '0.3', 'changefreq' => 'yearly'],
];

// Query published articles from database
$articles = [];
try {
    $pdo = get_db_connection();
    $stmt = $pdo->query("SELECT slug, updated_at, created_at FROM articles WHERE status = 'published' ORDER BY updated_at DESC");
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {}

// Generate XML Content
ob_start();
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($pages as $p): ?>
    <url>
        <loc><?php echo htmlspecialchars($base . $p['loc'], ENT_QUOTES, 'UTF-8'); ?></loc>
        <lastmod><?php echo date('Y-m-d'); ?></lastmod>
        <changefreq><?php echo $p['changefreq']; ?></changefreq>
        <priority><?php echo $p['priority']; ?></priority>
    </url>
<?php endforeach; ?>

<?php foreach ($articles as $a): 
    $lastmod = !empty($a['updated_at']) ? date('Y-m-d', strtotime($a['updated_at'])) : date('Y-m-d', strtotime($a['created_at']));
?>
    <url>
        <loc><?php echo htmlspecialchars($base . '/article.php?slug=' . urlencode($a['slug']), ENT_QUOTES, 'UTF-8'); ?></loc>
        <lastmod><?php echo $lastmod; ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
<?php endforeach; ?>
</urlset>
<?php
$xmlOutput = ob_get_clean();

// Auto-sync physical sitemap.xml on disk
@file_put_contents(__DIR__ . '/sitemap.xml', $xmlOutput);

echo $xmlOutput;

