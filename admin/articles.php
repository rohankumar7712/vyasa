<?php
// ========================================================
// ADMIN ARTICLES / BLOG EDITORIAL DESK
// Full MySQL 'articles' CRUD, Filter Toolbar, Right-to-Left Slide-Over Drawer
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/includes/auth-guard.php';
require_once __DIR__ . '/includes/admin-pagination.php';

$admin_page_title = "Articles / Blog";
$breadcrumb = "Articles";
$active_admin_page = "articles";

$pdo = get_db_connection();

// Filters & Search Parameters
$searchQuery  = trim($_GET['q'] ?? '');
$catFilter    = trim($_GET['category'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');
$sortFilter   = trim($_GET['sort'] ?? 'newest');
$perPageRaw   = (int)($_GET['per_page'] ?? 10);
$perPage      = in_array($perPageRaw, [5, 10, 15, 25, 50], true) ? $perPageRaw : 10;

$whereClause = "WHERE 1=1";
$params = [];

if (!empty($searchQuery)) {
    $whereClause .= " AND (title LIKE :q OR excerpt LIKE :q OR author LIKE :q OR content LIKE :q)";
    $params[':q'] = '%' . $searchQuery . '%';
}

if (!empty($catFilter) && $catFilter !== 'All') {
    $whereClause .= " AND category = :cat";
    $params[':cat'] = $catFilter;
}

if (!empty($statusFilter) && $statusFilter !== 'All') {
    $whereClause .= " AND status = :status";
    $params[':status'] = $statusFilter;
}

// Sorting logic
$orderBy = "published_at DESC, created_at DESC";
if ($sortFilter === 'oldest') {
    $orderBy = "published_at ASC, created_at ASC";
} elseif ($sortFilter === 'title_asc') {
    $orderBy = "title ASC";
} elseif ($sortFilter === 'popular') {
    $orderBy = "views_count DESC, published_at DESC";
}

// Fetch Filtered Articles (Server-Side Paginated)
$pag = admin_paginate_sql($pdo, "SELECT *", "FROM articles $whereClause", $orderBy, $params, $perPage);
$articles = $pag['rows'];

// Overall Dashboard Metric Counts (Single Query)
$metrics = $pdo->query("SELECT COUNT(*) AS total, SUM(status = 'published') AS published, SUM(status = 'draft') AS drafts, SUM(is_featured = 1) AS featured FROM articles")->fetch(PDO::FETCH_ASSOC);
$totalCount     = (int)($metrics['total'] ?? 0);
$publishedCount = (int)($metrics['published'] ?? 0);
$draftCount     = (int)($metrics['drafts'] ?? 0);
$featuredCount  = (int)($metrics['featured'] ?? 0);

// Client-Side AJAX Pagination JSON Endpoint
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success'         => true,
        'rows'            => $articles,
        'page'            => (int)$pag['page'],
        'per_page'        => (int)$pag['per_page'],
        'offset'          => (int)$pag['offset'],
        'total_filtered'  => (int)$pag['total_filtered'],
        'total_pages'     => (int)$pag['total_pages'],
        'total_count'     => $totalCount,
        'published_count' => $publishedCount,
        'draft_count'     => $draftCount,
        'featured_count'  => $featuredCount,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Unique categories for filter dropdown
$availableCategories = [
    'All',
    'Academic Life',
    'Wellness',
    'Yoga Philosophy',
    'Research',
    'Academic',
    'Campus News',
    'STEM & Innovation',
    'Campus Events',
    'Admissions',
    'Sports & Athletics',
    'Student Life'
];

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 24px;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Articles / Blog</h1>
                            <i class="fa-regular fa-newspaper title-icon"></i>
                        </div>
                        <div class="page-stats-subtitle">
                            <span><?php echo $totalCount; ?> Articles</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-green" style="color: #16a34a;"><?php echo $publishedCount; ?> Published</span>
                            <span class="dot-separator">•</span>
                            <span style="color: #64748b;"><?php echo $draftCount; ?> Drafts</span>
                            <?php if ($featuredCount > 0): ?>
                                <span class="dot-separator">•</span>
                                <span style="color: #d97706;"><?php echo $featuredCount; ?> Featured</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="header-actions">
                        <?php if (admin_can('articles', 'create')): ?>
                        <button onclick="openArticleDrawer()" type="button" 
                                style="height: 40px; padding: 0 18px; background: #002b7f; border: 1px solid #002b7f; border-radius: 8px; color: #ffffff; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-sizing: border-box; box-shadow: 0 2px 4px rgba(0,43,127,0.15); transition: all 0.2s;">
                            <i class="fa-solid fa-plus"></i> Write New Article
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </header>

            <?php if ($successMsg = flash_get('success')): ?>
                <div class="flash-toast flash-success">
                    <div><i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i> <?php echo e($successMsg); ?></div>
                    <button onclick="this.parentElement.remove()" style="background: none; border: none; cursor: pointer;">&times;</button>
                </div>
            <?php endif; ?>

            <?php if ($errorMsg = flash_get('error')): ?>
                <div class="flash-toast flash-error">
                    <div><i class="fa-solid fa-circle-exclamation" style="margin-right: 8px;"></i> <?php echo e($errorMsg); ?></div>
                    <button onclick="this.parentElement.remove()" style="background: none; border: none; cursor: pointer;">&times;</button>
                </div>
            <?php endif; ?>

            <!-- Main Articles Card (Flush 100% width, strictly aligned with header) -->
            <section class="card" style="padding: 0; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; margin: 0; width: 100%; box-sizing: border-box; background: #ffffff;">
                
                <!-- Filters Toolbar (Server + Client-Side Live Filtering) -->
                <div style="padding: 16px 20px; background: #ffffff; border-bottom: 1px solid #e2e8f0;">
                    <form id="articlesFilterForm" method="GET" action="articles.php" onsubmit="event.preventDefault(); fetchArticlesPage(1);" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; margin: 0;">
                        
                        <!-- Search Box -->
                        <div style="position: relative; flex: 1; min-width: 240px; max-width: 400px;">
                            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px;"></i>
                            <input type="text" id="articleSearchInput" name="q" value="<?php echo e($searchQuery); ?>" placeholder="Search articles by title, author, keyword..." 
                                   oninput="handleArticleSearchInput()"
                                   style="width: 100%; height: 40px; padding: 0 14px 0 38px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #1e293b; outline: none; background: #ffffff; box-sizing: border-box; transition: border-color 0.2s;"
                                   onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                        </div>

                        <!-- Dropdown Filters Group -->
                        <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                            <!-- Category Filter -->
                            <select id="catFilterSelect" name="category" onchange="fetchArticlesPage(1)" 
                                    style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; background: #ffffff; cursor: pointer; outline: none; box-sizing: border-box;">
                                <option value="">All Categories</option>
                                <?php foreach ($availableCategories as $c): ?>
                                    <?php if ($c === 'All') continue; ?>
                                    <option value="<?php echo e($c); ?>" <?php echo $catFilter === $c ? 'selected' : ''; ?>>
                                        <?php echo e($c); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <!-- Status Filter -->
                            <select id="statusFilterSelect" name="status" onchange="fetchArticlesPage(1)" 
                                    style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; background: #ffffff; cursor: pointer; outline: none; box-sizing: border-box;">
                                <option value="">All Statuses</option>
                                <option value="published" <?php echo $statusFilter === 'published' ? 'selected' : ''; ?>>Published</option>
                                <option value="draft" <?php echo $statusFilter === 'draft' ? 'selected' : ''; ?>>Drafts</option>
                            </select>

                            <!-- Sort Filter -->
                            <select id="sortFilterSelect" name="sort" onchange="fetchArticlesPage(1)" 
                                    style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; background: #ffffff; cursor: pointer; outline: none; box-sizing: border-box;">
                                <option value="newest" <?php echo $sortFilter === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="oldest" <?php echo $sortFilter === 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
                                <option value="title_asc" <?php echo $sortFilter === 'title_asc' ? 'selected' : ''; ?>>Title (A-Z)</option>
                                <option value="popular" <?php echo $sortFilter === 'popular' ? 'selected' : ''; ?>>Most Viewed</option>
                            </select>

                            <!-- Rows Per Page -->
                            <select id="perPageSelect" name="per_page" onchange="fetchArticlesPage(1)" title="Rows per page"
                                    style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; background: #ffffff; cursor: pointer; outline: none; box-sizing: border-box;">
                                <?php foreach ([5, 10, 15, 25, 50] as $ppOpt): ?>
                                    <option value="<?php echo $ppOpt; ?>" <?php echo $perPage === $ppOpt ? 'selected' : ''; ?>>
                                        <?php echo $ppOpt; ?> / page
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button type="button" id="clearArticlesFilterBtn" onclick="resetArticleFilters()"
                                    style="height: 40px; padding: 0 14px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; color: #64748b; font-size: 0.85rem; font-weight: 500; display: <?php echo (!empty($searchQuery) || !empty($catFilter) || !empty($statusFilter) || $sortFilter !== 'newest' || $perPage !== 10) ? 'inline-flex' : 'none'; ?>; align-items: center; gap: 6px; cursor: pointer; box-sizing: border-box;">
                                <i class="fa-solid fa-xmark"></i> Clear
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Articles Data Table -->
                <div style="overflow-x: auto; width: 100%;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.86rem;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 38%;">ARTICLE & EXCERPT</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 15%;">CATEGORY</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 15%;">AUTHOR</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 10%;">STATUS</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 12%;">PUBLISHED</th>
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 10%; text-align: center;">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="articlesTableBody">
                            <?php if (empty($articles)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                        <i class="fa-regular fa-newspaper" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                        <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No articles found</strong>
                                        <span style="font-size: 0.88rem;">Try clearing your search criteria or click "Write New Article" above to post news & stories.</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($articles as $a): ?>
                                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                        <!-- Article Title & Excerpt -->
                                        <td style="padding: 12px 16px; vertical-align: middle;">
                                            <div style="display: flex; align-items: center; gap: 12px;">
                                                <?php if (!empty($a['featured_image'])): ?>
                                                    <img src="<?php echo BASE_URL . '/' . ltrim(e($a['featured_image']), '/'); ?>" alt="" 
                                                         style="width: 44px; height: 44px; border-radius: 8px; object-fit: cover; border: 1px solid #e2e8f0; flex-shrink: 0;"
                                                         onerror="this.style.display='none'">
                                                <?php else: ?>
                                                    <div style="width: 44px; height: 44px; border-radius: 8px; background: #eff6ff; color: #1d4ed8; font-size: 18px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #bfdbfe;">
                                                        <i class="fa-regular fa-newspaper"></i>
                                                    </div>
                                                <?php endif; ?>

                                                <div style="min-width: 0;">
                                                    <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                                        <a href="javascript:void(0)" onclick="editArticleDrawer(<?php echo (int)$a['id']; ?>)" 
                                                           style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; line-height: 1.35;">
                                                            <?php echo e($a['title']); ?>
                                                        </a>
                                                        <?php if (!empty($a['is_featured'])): ?>
                                                            <span style="display: inline-flex; align-items: center; gap: 3px; padding: 2px 6px; border-radius: 4px; font-size: 0.68rem; font-weight: 700; background: #fef3c7; color: #b45309; border: 1px solid #fde68a;">
                                                                <i class="fa-solid fa-star" style="font-size: 8px;"></i> FEATURED
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>

                                                    <?php if (!empty($a['excerpt'])): ?>
                                                        <span style="display: block; font-size: 0.78rem; color: #64748b; margin-top: 3px; line-height: 1.35;">
                                                            <?php echo e(substr(strip_tags($a['excerpt']), 0, 85)); ?><?php echo strlen(strip_tags($a['excerpt'])) > 85 ? '...' : ''; ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Category -->
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                            <span style="display: inline-block; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;">
                                                <?php echo e($a['category'] ?? 'Campus News'); ?>
                                            </span>
                                        </td>

                                        <!-- Author -->
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                            <div style="display: flex; align-items: center; gap: 6px; color: #334155; font-size: 0.82rem; font-weight: 500;">
                                                <i class="fa-regular fa-user" style="font-size: 11px; color: #94a3b8;"></i>
                                                <span><?php echo e($a['author'] ?: 'Vyasa Editorial'); ?></span>
                                            </div>
                                        </td>

                                        <!-- Status Badge -->
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                            <?php if ($a['status'] === 'published'): ?>
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;">
                                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e;"></span> Published
                                                </span>
                                            <?php else: ?>
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;">
                                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #94a3b8;"></span> Draft
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Published Date -->
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap; color: #64748b; font-size: 0.82rem;">
                                            <?php echo !empty($a['published_at']) ? date('d M Y', strtotime($a['published_at'])) : date('d M Y', strtotime($a['created_at'])); ?>
                                        </td>

                                        <!-- Actions -->
                                        <td style="padding: 12px 16px; vertical-align: middle; text-align: center; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                <?php if (admin_can('articles', 'edit')): ?>
                                                <!-- Edit Drawer Button -->
                                                <button type="button" onclick="editArticleDrawer(<?php echo (int)$a['id']; ?>)" 
                                                        style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                        title="Edit Article">
                                                    <i class="fa-regular fa-pen-to-square" style="font-size: 13px;"></i>
                                                </button>

                                                <!-- Toggle Status -->
                                                <form method="POST" action="handlers/article-handler.php" style="margin: 0; display: inline;">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="toggle_status">
                                                    <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                                                    <button type="submit" 
                                                            style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: <?php echo $a['status'] === 'published' ? '#16a34a' : '#94a3b8'; ?>; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                            title="<?php echo $a['status'] === 'published' ? 'Unpublish to Draft' : 'Publish to Live Site'; ?>">
                                                        <i class="fa-solid <?php echo $a['status'] === 'published' ? 'fa-toggle-on' : 'fa-toggle-off'; ?>" style="font-size: 15px;"></i>
                                                    </button>
                                                </form>
                                                <?php endif; ?>

                                                <?php if (admin_can('articles', 'delete')): ?>
                                                <!-- Delete -->
                                                <form method="POST" action="handlers/article-handler.php" style="margin: 0; display: inline;" onsubmit="return confirm('Permanently delete this article?');">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                                                    <button type="submit" 
                                                            style="width: 32px; height: 32px; border-radius: 6px; background: #fff5f5; border: 1px solid #fed7d7; color: #e53e3e; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                            title="Delete Article">
                                                        <i class="fa-regular fa-trash-can" style="font-size: 13px;"></i>
                                                    </button>
                                                </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Hybrid Server + Client Pagination Footer -->
                <?php
                    $artCurPage     = (int)$pag['page'];
                    $artTotPages    = (int)$pag['total_pages'];
                    $artTotFiltered = (int)$pag['total_filtered'];
                    $artStartNum    = $artTotFiltered > 0 ? $pag['offset'] + 1 : 0;
                    $artEndNum      = $artTotFiltered > 0 ? $pag['offset'] + count($articles) : 0;
                ?>
                <div id="articlesPaginationFooter" class="table-footer" style="padding: 16px 20px; background: #ffffff; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
                    <div id="articlesPaginationInfo" style="font-size: 0.85rem; color: #64748b;">
                        <?php if ($artTotFiltered > 0): ?>
                            Showing <strong><?php echo $artStartNum; ?>–<?php echo $artEndNum; ?></strong> of <strong><?php echo $artTotFiltered; ?></strong> articles
                        <?php else: ?>
                            Showing <strong>0</strong> of <strong>0</strong> articles
                        <?php endif; ?>
                        <?php if ($artTotFiltered < $totalCount): ?>
                            (filtered from <?php echo $totalCount; ?> total)
                        <?php endif; ?>
                    </div>

                    <div id="articlesPaginationControls" style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                        <?php if ($artTotPages > 1): ?>
                            <?php if ($artCurPage > 1): ?>
                                <a href="<?php echo e(admin_pagination_url($artCurPage - 1)); ?>" onclick="event.preventDefault(); fetchArticlesPage(<?php echo $artCurPage - 1; ?>);"
                                   style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </a>
                            <?php else: ?>
                                <span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </span>
                            <?php endif; ?>

                            <?php for ($p = max(1, $artCurPage - 2); $p <= min($artTotPages, $artCurPage + 2); $p++): ?>
                                <?php if ($p === $artCurPage): ?>
                                    <span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">
                                        <?php echo $p; ?>
                                    </span>
                                <?php else: ?>
                                    <a href="<?php echo e(admin_pagination_url($p)); ?>" onclick="event.preventDefault(); fetchArticlesPage(<?php echo $p; ?>);"
                                       style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                        <?php echo $p; ?>
                                    </a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($artCurPage < $artTotPages): ?>
                                <a href="<?php echo e(admin_pagination_url($artCurPage + 1)); ?>" onclick="event.preventDefault(); fetchArticlesPage(<?php echo $artCurPage + 1; ?>);"
                                   style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                    Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i>
                                </a>
                            <?php else: ?>
                                <span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">
                                    Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i>
                                </span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <!-- ======================================================== -->
            <!-- RIGHT-TO-LEFT SLIDE-OVER DRAWER (ADD / EDIT ARTICLE) -->
            <!-- ======================================================== -->
            <div id="articleDrawerOverlay" onclick="closeArticleDrawer()" 
                 style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(3px); z-index: 9998; opacity: 0; visibility: hidden; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);"></div>

            <div id="articleDrawer" 
                 style="position: fixed; top: 0; right: 0; width: 620px; max-width: 95vw; height: 100vh; background: #ffffff; z-index: 9999; box-shadow: -10px 0 35px rgba(0,0,0,0.15); transform: translateX(100%); transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column;">
                
                <!-- Drawer Header -->
                <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; background: #ffffff; flex-shrink: 0;">
                    <div>
                        <span id="drawerBadge" style="display: inline-block; font-size: 0.72rem; font-weight: 700; color: #002b7f; letter-spacing: 0.05em; margin-bottom: 2px;">
                            NEW ARTICLE
                        </span>
                        <h2 id="drawerTitle" style="margin: 0; font-size: 1.25rem; font-weight: 700; color: #0f172a;">
                            Write New Article
                        </h2>
                    </div>
                    <button type="button" onclick="closeArticleDrawer()" 
                            style="width: 36px; height: 36px; border-radius: 8px; border: 1px solid #e2e8f0; background: #f8fafc; color: #64748b; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s;"
                            onmouseenter="this.style.background='#fee2e2'; this.style.color='#ef4444';" onmouseleave="this.style.background='#f8fafc'; this.style.color='#64748b';">
                        &times;
                    </button>
                </div>

                <!-- Drawer Body Form -->
                <form id="articleForm" method="POST" action="handlers/article-handler.php" enctype="multipart/form-data" style="display: flex; flex-direction: column; flex: 1; overflow: hidden; margin: 0;">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" id="formAction" value="save">
                    <input type="hidden" name="id" id="articleId" value="">

                    <div style="flex: 1; overflow-y: auto; padding: 24px; display: flex; flex-direction: column; gap: 18px;">
                        
                        <!-- Title -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Article Title <span style="color: #ef4444;">*</span>
                            </label>
                            <input type="text" name="title" id="articleTitle" required placeholder="e.g. VIS Robotics Team Wins National Championship 2026" 
                                   style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box; transition: border-color 0.2s;"
                                   onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                        </div>

                        <!-- Slug & Category -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Category
                                </label>
                                <select name="category" id="categorySelect" 
                                        style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; background: #ffffff; cursor: pointer; box-sizing: border-box;">
                                    <option value="Academic Life">Academic Life</option>
                                    <option value="Wellness">Wellness</option>
                                    <option value="Yoga Philosophy">Yoga Philosophy</option>
                                    <option value="Research">Research & STEM</option>
                                    <option value="Campus News">Campus News</option>
                                    <option value="Academic">Academic Excellence</option>
                                    <option value="STEM & Innovation">STEM & Innovation</option>
                                    <option value="Campus Events">Campus Events</option>
                                    <option value="Admissions">Admissions</option>
                                    <option value="Sports & Athletics">Sports & Athletics</option>
                                    <option value="Student Life">Student Life</option>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Author Attribution
                                </label>
                                <input type="text" name="author" id="authorInput" placeholder="e.g. Vyasa Editorial Board" 
                                       style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box;">
                            </div>
                        </div>

                        <!-- Excerpt / Short Summary -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Article Excerpt (Lead Summary)
                            </label>
                            <textarea name="excerpt" id="excerptText" rows="2" placeholder="Brief 1-2 sentence teaser shown on cards and overview feeds..." 
                                      style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; font-family: inherit; line-height: 1.5; outline: none; box-sizing: border-box; resize: vertical;"
                                      onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'"></textarea>
                        </div>

                        <!-- Full Content -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Full Article Story & Body
                            </label>
                            <textarea name="content" id="contentText" rows="7" placeholder="Write the complete article content, details, quotes, and narrative..." 
                                      style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; font-family: inherit; line-height: 1.5; outline: none; box-sizing: border-box; resize: vertical;"
                                      onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'"></textarea>
                        </div>

                        <!-- Featured Cover Image Upload -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Featured Cover Image (Optional)
                            </label>
                            <input type="file" name="featured_image" accept="image/*" 
                                   style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.82rem; background: #ffffff; box-sizing: border-box;">
                            <span id="currentImageNotice" style="display: none; font-size: 0.74rem; color: #2563eb; margin-top: 4px;">
                                Current cover image present on server. Upload a new image to replace it.
                            </span>
                        </div>

                        <!-- Publishing Status & Schedule -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Publishing Status
                                </label>
                                <select name="status" id="statusSelect" 
                                        style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; background: #ffffff; cursor: pointer; box-sizing: border-box;">
                                    <option value="published">Published (Live on Website)</option>
                                    <option value="draft">Draft (Hidden)</option>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Publication Date
                                </label>
                                <input type="date" name="published_at" id="publishedAtInput" 
                                       style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box;">
                            </div>
                        </div>

                        <!-- Featured Checkbox -->
                        <div style="display: flex; align-items: center; gap: 8px; padding: 12px 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                            <input type="checkbox" name="is_featured" id="isFeaturedCheck" value="1" style="width: 16px; height: 16px; cursor: pointer; accent-color: #002b7f;">
                            <label for="isFeaturedCheck" style="font-size: 0.84rem; font-weight: 600; color: #334155; cursor: pointer; margin: 0;">
                                Highlight as Featured Article on homepage and hero banners
                            </label>
                        </div>

                    </div>

                    <!-- Drawer Footer Actions -->
                    <div style="padding: 16px 24px; border-top: 1px solid #e2e8f0; background: #f8fafc; display: flex; align-items: center; justify-content: flex-end; gap: 12px; flex-shrink: 0;">
                        <button type="button" onclick="closeArticleDrawer()" 
                                style="height: 40px; padding: 0 16px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #475569; font-size: 0.85rem; font-weight: 600; cursor: pointer;">
                            Cancel
                        </button>
                        <button type="submit" id="submitBtn" 
                                style="height: 40px; padding: 0 20px; border: 1px solid #002b7f; border-radius: 8px; background: #002b7f; color: #ffffff; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 4px rgba(0,43,127,0.15);">
                            <i class="fa-solid fa-paper-plane"></i> <span id="submitBtnText">Publish Article</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Drawer JavaScript Interactions -->
            <script>
                const ARTICLES_BASE_URL   = <?php echo json_encode(BASE_URL); ?>;
                const ARTICLES_CSRF       = <?php echo json_encode(csrf_token()); ?>;
                const ARTICLES_CAN_EDIT   = <?php echo admin_can('articles', 'edit') ? 'true' : 'false'; ?>;
                const ARTICLES_CAN_DELETE = <?php echo admin_can('articles', 'delete') ? 'true' : 'false'; ?>;
                window.ARTICLES_MAP = {};
                (<?php echo json_encode($articles, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>).forEach(item => {
                    window.ARTICLES_MAP[item.id] = item;
                });

                let articleSearchTimer = null;
                let currentArticlePage = <?php echo (int)$pag['page']; ?>;

                function escapeArtHtml(str) {
                    if (str === null || str === undefined) return '';
                    const div = document.createElement('div');
                    div.textContent = String(str);
                    return div.innerHTML;
                }

                function formatArticleDate(dateStr) {
                    if (!dateStr) return '-';
                    const d = new Date(dateStr.replace(' ', 'T'));
                    if (isNaN(d.getTime())) return dateStr.substring(0, 10);
                    return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
                }

                function stripTags(html) {
                    const tmp = document.createElement('div');
                    tmp.innerHTML = html || '';
                    return (tmp.textContent || tmp.innerText || '').trim();
                }

                function handleArticleSearchInput() {
                    if (articleSearchTimer) clearTimeout(articleSearchTimer);
                    articleSearchTimer = setTimeout(() => {
                        fetchArticlesPage(1);
                    }, 260);
                }

                function resetArticleFilters() {
                    document.getElementById('articleSearchInput').value = '';
                    document.getElementById('catFilterSelect').value = '';
                    document.getElementById('statusFilterSelect').value = '';
                    document.getElementById('sortFilterSelect').value = 'newest';
                    document.getElementById('perPageSelect').value = '10';
                    fetchArticlesPage(1);
                }

                async function fetchArticlesPage(targetPage = 1) {
                    currentArticlePage = targetPage;
                    const q       = document.getElementById('articleSearchInput')?.value.trim() || '';
                    const cat     = document.getElementById('catFilterSelect')?.value || '';
                    const status  = document.getElementById('statusFilterSelect')?.value || '';
                    const sort    = document.getElementById('sortFilterSelect')?.value || 'newest';
                    const perPage = document.getElementById('perPageSelect')?.value || '10';

                    const params = new URLSearchParams();
                    if (q) params.set('q', q);
                    if (cat) params.set('category', cat);
                    if (status) params.set('status', status);
                    if (sort && sort !== 'newest') params.set('sort', sort);
                    if (perPage && perPage !== '10') params.set('per_page', perPage);
                    if (targetPage > 1) params.set('page', String(targetPage));

                    const clearBtn = document.getElementById('clearArticlesFilterBtn');
                    if (clearBtn) {
                        const hasFilters = !!(q || cat || status || (sort && sort !== 'newest') || (perPage && perPage !== '10'));
                        clearBtn.style.display = hasFilters ? 'inline-flex' : 'none';
                    }

                    const browserQuery = params.toString();
                    window.history.replaceState({}, '', 'articles.php' + (browserQuery ? '?' + browserQuery : ''));

                    params.set('ajax', '1');
                    const tbody = document.getElementById('articlesTableBody');
                    if (tbody) tbody.style.opacity = '0.55';

                    try {
                        const resp = await fetch('articles.php?' + params.toString(), {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        const data = await resp.json();
                        if (!data || !data.success) return;

                        window.ARTICLES_MAP = {};
                        (data.rows || []).forEach(item => {
                            window.ARTICLES_MAP[item.id] = item;
                        });

                        renderArticlesRows(data.rows || []);
                        renderArticlesFooter(data);
                    } catch (err) {
                        console.error('Articles pagination error:', err);
                    } finally {
                        if (tbody) tbody.style.opacity = '1';
                    }
                }

                function renderArticlesRows(rows) {
                    const tbody = document.getElementById('articlesTableBody');
                    if (!tbody) return;

                    if (!rows.length) {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                    <i class="fa-regular fa-newspaper" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                    <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No articles found</strong>
                                    <span style="font-size: 0.88rem;">Try clearing your search criteria or click "Write New Article" above to post news &amp; stories.</span>
                                </td>
                            </tr>`;
                        return;
                    }

                    tbody.innerHTML = rows.map(a => {
                        const imgPath = a.featured_image ? ARTICLES_BASE_URL + '/' + String(a.featured_image).replace(/^\/+/, '') : '';
                        const thumbHtml = imgPath
                            ? `<img src="${escapeArtHtml(imgPath)}" alt="" style="width: 44px; height: 44px; border-radius: 8px; object-fit: cover; border: 1px solid #e2e8f0; flex-shrink: 0;" onerror="this.style.display='none'">`
                            : `<div style="width: 44px; height: 44px; border-radius: 8px; background: #eff6ff; color: #1d4ed8; font-size: 18px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #bfdbfe;"><i class="fa-regular fa-newspaper"></i></div>`;

                        const featBadge = (a.is_featured == 1)
                            ? `<span style="display: inline-flex; align-items: center; gap: 3px; padding: 2px 6px; border-radius: 4px; font-size: 0.68rem; font-weight: 700; background: #fef3c7; color: #b45309; border: 1px solid #fde68a;"><i class="fa-solid fa-star" style="font-size: 8px;"></i> FEATURED</span>`
                            : '';

                        const cleanExcerpt = stripTags(a.excerpt);
                        const excerptHtml = cleanExcerpt
                            ? `<span style="display: block; font-size: 0.78rem; color: #64748b; margin-top: 3px; line-height: 1.35;">${escapeArtHtml(cleanExcerpt.substring(0, 85))}${cleanExcerpt.length > 85 ? '...' : ''}</span>`
                            : '';

                        const isPub = (a.status === 'published');
                        const statusHtml = isPub
                            ? `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e;"></span> Published</span>`
                            : `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #94a3b8;"></span> Draft</span>`;

                        const pubDate = formatArticleDate(a.published_at || a.created_at);

                        return `
                            <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                <td style="padding: 12px 16px; vertical-align: middle;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        ${thumbHtml}
                                        <div style="min-width: 0;">
                                            <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                                <a href="javascript:void(0)" onclick="editArticleDrawer(${Number(a.id)})" style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; line-height: 1.35;">
                                                    ${escapeArtHtml(a.title)}
                                                </a>
                                                ${featBadge}
                                            </div>
                                            ${excerptHtml}
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                    <span style="display: inline-block; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;">
                                        ${escapeArtHtml(a.category || 'Campus News')}
                                    </span>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                    <div style="display: flex; align-items: center; gap: 6px; color: #334155; font-size: 0.82rem; font-weight: 500;">
                                        <i class="fa-regular fa-user" style="font-size: 11px; color: #94a3b8;"></i>
                                        <span>${escapeArtHtml(a.author || 'Vyasa Editorial')}</span>
                                    </div>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">${statusHtml}</td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap; color: #64748b; font-size: 0.82rem;">${escapeArtHtml(pubDate)}</td>
                                <td style="padding: 12px 16px; vertical-align: middle; text-align: center; white-space: nowrap;">
                                    <div style="display: inline-flex; align-items: center; gap: 6px;">
                                        ${ARTICLES_CAN_EDIT ? `
                                        <button type="button" onclick="editArticleDrawer(${Number(a.id)})" style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;" title="Edit Article">
                                            <i class="fa-regular fa-pen-to-square" style="font-size: 13px;"></i>
                                        </button>
                                        <form method="POST" action="handlers/article-handler.php" style="margin: 0; display: inline;">
                                            <input type="hidden" name="csrf_token" value="${escapeArtHtml(ARTICLES_CSRF)}">
                                            <input type="hidden" name="action" value="toggle_status">
                                            <input type="hidden" name="id" value="${Number(a.id)}">
                                            <button type="submit" style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: ${isPub ? '#16a34a' : '#94a3b8'}; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;" title="${isPub ? 'Unpublish to Draft' : 'Publish to Live Site'}">
                                                <i class="fa-solid ${isPub ? 'fa-toggle-on' : 'fa-toggle-off'}" style="font-size: 15px;"></i>
                                            </button>
                                        </form>` : ''}
                                        ${ARTICLES_CAN_DELETE ? `
                                        <form method="POST" action="handlers/article-handler.php" style="margin: 0; display: inline;" onsubmit="return confirm('Permanently delete this article?');">
                                            <input type="hidden" name="csrf_token" value="${escapeArtHtml(ARTICLES_CSRF)}">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="${Number(a.id)}">
                                            <button type="submit" style="width: 32px; height: 32px; border-radius: 6px; background: #fff5f5; border: 1px solid #fed7d7; color: #e53e3e; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;" title="Delete Article">
                                                <i class="fa-regular fa-trash-can" style="font-size: 13px;"></i>
                                            </button>
                                        </form>` : ''}
                                    </div>
                                </td>
                            </tr>`;
                    }).join('');
                }

                function renderArticlesFooter(data) {
                    const infoEl = document.getElementById('articlesPaginationInfo');
                    const ctrlEl = document.getElementById('articlesPaginationControls');
                    const rowLen = (data.rows || []).length;
                    const totFiltered = Number(data.total_filtered || 0);
                    const totCount = Number(data.total_count || 0);
                    const curPage = Number(data.page || 1);
                    const totPages = Number(data.total_pages || 1);
                    const offset = Number(data.offset || 0);

                    if (infoEl) {
                        if (totFiltered > 0) {
                            const startNum = offset + 1;
                            const endNum = offset + rowLen;
                            infoEl.innerHTML = `Showing <strong>${startNum}–${endNum}</strong> of <strong>${totFiltered}</strong> articles` +
                                (totFiltered < totCount ? ` (filtered from ${totCount} total)` : '');
                        } else {
                            infoEl.innerHTML = `Showing <strong>0</strong> of <strong>0</strong> articles` +
                                (totCount > 0 ? ` (filtered from ${totCount} total)` : '');
                        }
                    }

                    if (!ctrlEl) return;
                    if (totPages <= 1) {
                        ctrlEl.innerHTML = '';
                        return;
                    }

                    let html = '';
                    if (curPage > 1) {
                        html += `<button type="button" onclick="fetchArticlesPage(${curPage - 1})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</button>`;
                    } else {
                        html += `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</span>`;
                    }

                    const startP = Math.max(1, curPage - 2);
                    const endP   = Math.min(totPages, curPage + 2);
                    for (let p = startP; p <= endP; p++) {
                        if (p === curPage) {
                            html += `<span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">${p}</span>`;
                        } else {
                            html += `<button type="button" onclick="fetchArticlesPage(${p})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;">${p}</button>`;
                        }
                    }

                    if (curPage < totPages) {
                        html += `<button type="button" onclick="fetchArticlesPage(${curPage + 1})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></button>`;
                    } else {
                        html += `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></span>`;
                    }
                    ctrlEl.innerHTML = html;
                }

                function openArticleDrawer() {
                    document.getElementById('drawerBadge').innerText = 'NEW ARTICLE';
                    document.getElementById('drawerTitle').innerText = 'Write New Article';
                    document.getElementById('formAction').value = 'save';
                    document.getElementById('articleId').value = '';
                    document.getElementById('articleTitle').value = '';
                    document.getElementById('categorySelect').value = 'Campus News';
                    document.getElementById('authorInput').value = 'Vyasa Editorial';
                    document.getElementById('excerptText').value = '';
                    document.getElementById('contentText').value = '';
                    document.getElementById('statusSelect').value = 'published';
                    document.getElementById('publishedAtInput').value = new Date().toISOString().split('T')[0];
                    document.getElementById('isFeaturedCheck').checked = false;
                    document.getElementById('currentImageNotice').style.display = 'none';
                    document.getElementById('submitBtnText').innerText = 'Publish Article';

                    showDrawer();
                }

                function editArticleDrawer(idOrObj) {
                    const a = (typeof idOrObj === 'object' && idOrObj !== null) ? idOrObj : (window.ARTICLES_MAP[idOrObj] || {});
                    if (!a.id) return;
                    document.getElementById('drawerBadge').innerText = 'EDIT ARTICLE #' + a.id;
                    document.getElementById('drawerTitle').innerText = 'Edit ' + a.title;
                    document.getElementById('formAction').value = 'save';
                    document.getElementById('articleId').value = a.id;
                    document.getElementById('articleTitle').value = a.title || '';
                    document.getElementById('categorySelect').value = a.category || 'Campus News';
                    document.getElementById('authorInput').value = a.author || 'Vyasa Editorial';
                    document.getElementById('excerptText').value = a.excerpt || '';
                    document.getElementById('contentText').value = a.content || '';
                    document.getElementById('statusSelect').value = a.status || 'published';
                    
                    if (a.published_at) {
                        document.getElementById('publishedAtInput').value = a.published_at.substring(0, 10);
                    } else if (a.created_at) {
                        document.getElementById('publishedAtInput').value = a.created_at.substring(0, 10);
                    } else {
                        document.getElementById('publishedAtInput').value = '';
                    }

                    document.getElementById('isFeaturedCheck').checked = (a.is_featured == 1);
                    
                    if (a.featured_image) {
                        document.getElementById('currentImageNotice').style.display = 'block';
                    } else {
                        document.getElementById('currentImageNotice').style.display = 'none';
                    }
                    
                    document.getElementById('submitBtnText').innerText = 'Update Article';

                    showDrawer();
                }

                function showDrawer() {
                    const overlay = document.getElementById('articleDrawerOverlay');
                    const drawer = document.getElementById('articleDrawer');
                    overlay.style.visibility = 'visible';
                    overlay.style.opacity = '1';
                    drawer.style.transform = 'translateX(0)';
                    document.body.style.overflow = 'hidden';
                }

                function closeArticleDrawer() {
                    const overlay = document.getElementById('articleDrawerOverlay');
                    const drawer = document.getElementById('articleDrawer');
                    overlay.style.opacity = '0';
                    drawer.style.transform = 'translateX(100%)';
                    setTimeout(() => {
                        overlay.style.visibility = 'hidden';
                        document.body.style.overflow = '';
                    }, 300);
                }

                // Close on Escape Key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        closeArticleDrawer();
                    }
                });
            </script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
