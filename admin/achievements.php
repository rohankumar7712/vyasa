<?php
// ========================================================
// ADMIN ACHIEVEMENTS & AWARDS DESK
// Full MySQL 'achievements' CRUD, Filter Toolbar, Right-to-Left Slide-Over Drawer
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/includes/auth-guard.php';
require_once __DIR__ . '/includes/admin-pagination.php';

$admin_page_title = "Achievements & Awards";
$breadcrumb = "Achievements";
$active_admin_page = "achievements";

$pdo = get_db_connection();

// Filters & Search Parameters
$searchQuery  = trim($_GET['q'] ?? '');
$catFilter    = trim($_GET['category'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');
$yearFilter   = trim($_GET['year'] ?? '');
$sortFilter   = trim($_GET['sort'] ?? 'priority');
$perPageRaw   = (int)($_GET['per_page'] ?? 10);
$perPage      = in_array($perPageRaw, [5, 10, 15, 25, 50], true) ? $perPageRaw : 10;

$whereClause = "WHERE 1=1";
$params = [];

if (!empty($searchQuery)) {
    $whereClause .= " AND (title LIKE :q OR description LIKE :q OR recipient LIKE :q OR badge_text LIKE :q)";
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

if (!empty($yearFilter) && $yearFilter !== 'All') {
    $whereClause .= " AND award_year = :yr";
    $params[':yr'] = $yearFilter;
}

// Sorting logic
$orderBy = "priority ASC, created_at DESC";
if ($sortFilter === 'newest') {
    $orderBy = "award_year DESC, created_at DESC";
} elseif ($sortFilter === 'oldest') {
    $orderBy = "award_year ASC, created_at ASC";
} elseif ($sortFilter === 'title_asc') {
    $orderBy = "title ASC";
}

// Fetch Filtered Achievements (Server-Side Paginated)
$pag = admin_paginate_sql($pdo, "SELECT *", "FROM achievements $whereClause", $orderBy, $params, $perPage);
$achievements = $pag['rows'];

// Overall Dashboard Metric Counts (Combined Query)
$metrics = $pdo->query("SELECT COUNT(*) AS total, SUM(status = 'published') AS published, SUM(status = 'draft') AS drafts FROM achievements")->fetch(PDO::FETCH_ASSOC);
$totalCount     = (int)($metrics['total'] ?? 0);
$publishedCount = (int)($metrics['published'] ?? 0);
$draftCount     = (int)($metrics['drafts'] ?? 0);

// Client-Side AJAX Pagination JSON Endpoint
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success'         => true,
        'rows'            => $achievements,
        'page'            => (int)$pag['page'],
        'per_page'        => (int)$pag['per_page'],
        'offset'          => (int)$pag['offset'],
        'total_filtered'  => (int)$pag['total_filtered'],
        'total_pages'     => (int)$pag['total_pages'],
        'total_count'     => $totalCount,
        'published_count' => $publishedCount,
        'draft_count'     => $draftCount,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Unique categories
$categories = [
    'All',
    'Scholastic Mastery',
    'Sports & Athletics',
    'STEM & Innovation',
    'Awards & Recognition',
    'Cultural & Arts',
    'Leadership & Laurels'
];

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 24px;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Achievements & Awards</h1>
                            <i class="fa-solid fa-award title-icon"></i>
                        </div>
                        <div class="page-stats-subtitle">
                            <span><?php echo $totalCount; ?> Achievements</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-green" style="color: #16a34a;"><?php echo $publishedCount; ?> Published</span>
                            <span class="dot-separator">•</span>
                            <span style="color: #64748b;"><?php echo $draftCount; ?> Drafts</span>
                        </div>
                    </div>
                    
                    <div class="header-actions">
                        <?php if (admin_can('achievements', 'create')): ?>
                        <button onclick="openAchievementDrawer()" type="button" 
                                style="height: 40px; padding: 0 18px; background: #002b7f; border: 1px solid #002b7f; border-radius: 8px; color: #ffffff; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-sizing: border-box; box-shadow: 0 2px 4px rgba(0,43,127,0.15); transition: all 0.2s;">
                            <i class="fa-solid fa-plus"></i> Add Achievement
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

            <!-- Main Achievements Card (Flush 100% width, strictly aligned with header) -->
            <section class="card" style="padding: 0; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; margin: 0; width: 100%; box-sizing: border-box; background: #ffffff;">
                
                <!-- Filters Toolbar (Server + Client-Side Live Filtering) -->
                <div style="padding: 16px 20px; background: #ffffff; border-bottom: 1px solid #e2e8f0;">
                    <form id="achievementsFilterForm" method="GET" action="achievements.php" onsubmit="event.preventDefault(); fetchAchievementsPage(1);" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; margin: 0;">
                        
                        <!-- Search Box -->
                        <div style="position: relative; flex: 1; min-width: 240px; max-width: 400px;">
                            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px;"></i>
                            <input type="text" id="achievementSearchInput" name="q" value="<?php echo e($searchQuery); ?>" placeholder="Search achievements, student, award..." 
                                   oninput="handleAchievementSearchInput()"
                                   style="width: 100%; height: 40px; padding: 0 14px 0 38px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #1e293b; outline: none; background: #ffffff; box-sizing: border-box; transition: border-color 0.2s;"
                                   onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                        </div>

                        <!-- Dropdown Filters Group -->
                        <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                            <!-- Category Filter -->
                            <select id="catFilterSelect" name="category" onchange="fetchAchievementsPage(1)" 
                                    style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; background: #ffffff; cursor: pointer; outline: none; box-sizing: border-box;">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $c): ?>
                                    <?php if ($c === 'All') continue; ?>
                                    <option value="<?php echo e($c); ?>" <?php echo $catFilter === $c ? 'selected' : ''; ?>>
                                        <?php echo e($c); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <!-- Status Filter -->
                            <select id="statusFilterSelect" name="status" onchange="fetchAchievementsPage(1)" 
                                    style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; background: #ffffff; cursor: pointer; outline: none; box-sizing: border-box;">
                                <option value="">All Statuses</option>
                                <option value="published" <?php echo $statusFilter === 'published' ? 'selected' : ''; ?>>Published</option>
                                <option value="draft" <?php echo $statusFilter === 'draft' ? 'selected' : ''; ?>>Drafts</option>
                            </select>

                            <!-- Sort Filter -->
                            <select id="sortFilterSelect" name="sort" onchange="fetchAchievementsPage(1)" 
                                    style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; background: #ffffff; cursor: pointer; outline: none; box-sizing: border-box;">
                                <option value="priority" <?php echo $sortFilter === 'priority' ? 'selected' : ''; ?>>Priority Order</option>
                                <option value="newest" <?php echo $sortFilter === 'newest' ? 'selected' : ''; ?>>Year (Newest First)</option>
                                <option value="oldest" <?php echo $sortFilter === 'oldest' ? 'selected' : ''; ?>>Year (Oldest First)</option>
                                <option value="title_asc" <?php echo $sortFilter === 'title_asc' ? 'selected' : ''; ?>>Title (A-Z)</option>
                            </select>

                            <!-- Rows Per Page -->
                            <select id="perPageSelect" name="per_page" onchange="fetchAchievementsPage(1)" title="Rows per page"
                                    style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; background: #ffffff; cursor: pointer; outline: none; box-sizing: border-box;">
                                <?php foreach ([5, 10, 15, 25, 50] as $ppOpt): ?>
                                    <option value="<?php echo $ppOpt; ?>" <?php echo $perPage === $ppOpt ? 'selected' : ''; ?>>
                                        <?php echo $ppOpt; ?> / page
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button type="button" id="clearAchievementsFilterBtn" onclick="resetAchievementFilters()"
                                    style="height: 40px; padding: 0 14px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; color: #64748b; font-size: 0.85rem; font-weight: 500; display: <?php echo (!empty($searchQuery) || !empty($catFilter) || !empty($statusFilter) || $sortFilter !== 'priority' || $perPage !== 10) ? 'inline-flex' : 'none'; ?>; align-items: center; gap: 6px; cursor: pointer; box-sizing: border-box;">
                                <i class="fa-solid fa-xmark"></i> Clear
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Achievements Data Table -->
                <div style="overflow-x: auto; width: 100%;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.86rem;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 38%;">ACHIEVEMENT & CITATION</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 16%;">CATEGORY & BADGE</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 16%;">RECIPIENT / STUDENT</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 8%;">YEAR</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 10%;">STATUS</th>
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 12%; text-align: center;">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="achievementsTableBody">
                            <?php if (empty($achievements)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                        <i class="fa-solid fa-award" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                        <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No achievements found</strong>
                                        <span style="font-size: 0.88rem;">Try clearing your search criteria or click "Add Achievement" above to record school honors.</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($achievements as $a): ?>
                                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                        <!-- Achievement Title & Citation -->
                                        <td style="padding: 12px 16px; vertical-align: middle;">
                                            <div style="display: flex; align-items: center; gap: 12px;">
                                                <?php if (!empty($a['image_path'])): ?>
                                                    <img src="<?php echo BASE_URL . '/' . ltrim(e($a['image_path']), '/'); ?>" alt="" 
                                                         style="width: 44px; height: 44px; border-radius: 8px; object-fit: cover; border: 1px solid #e2e8f0; flex-shrink: 0;"
                                                         onerror="this.style.display='none'">
                                                <?php else: ?>
                                                    <div style="width: 44px; height: 44px; border-radius: 8px; background: #fef3c7; color: #b45309; font-size: 18px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #fde68a;">
                                                        <i class="fa-solid fa-award"></i>
                                                    </div>
                                                <?php endif; ?>

                                                <div style="min-width: 0;">
                                                    <a href="javascript:void(0)" onclick="editAchievementDrawer(<?php echo (int)$a['id']; ?>)" 
                                                       style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block; line-height: 1.35;">
                                                        <?php echo e($a['title']); ?>
                                                    </a>
                                                    <?php if (!empty($a['description'])): ?>
                                                        <span style="display: block; font-size: 0.78rem; color: #64748b; margin-top: 3px; line-height: 1.35;">
                                                            <?php echo e(substr(strip_tags($a['description']), 0, 85)); ?><?php echo strlen(strip_tags($a['description'])) > 85 ? '...' : ''; ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Category & Badge -->
                                        <td style="padding: 12px 14px; vertical-align: middle;">
                                            <span style="display: inline-block; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;">
                                                <?php echo e($a['category'] ?? 'Scholastic'); ?>
                                            </span>
                                            <?php if (!empty($a['badge_text'])): ?>
                                                <span style="display: inline-flex; align-items: center; gap: 3px; padding: 2px 6px; border-radius: 4px; font-size: 0.68rem; font-weight: 700; background: #fef3c7; color: #92400e; border: 1px solid #fde68a; margin-top: 3px;">
                                                    <i class="fa-solid fa-medal" style="font-size: 8px;"></i> <?php echo e($a['badge_text']); ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Recipient -->
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                            <div style="display: flex; align-items: center; gap: 6px; color: #334155; font-size: 0.82rem; font-weight: 500;">
                                                <i class="fa-regular fa-user" style="font-size: 11px; color: #94a3b8;"></i>
                                                <span><?php echo e($a['recipient'] ?: 'Vyasa Students'); ?></span>
                                            </div>
                                        </td>

                                        <!-- Year -->
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap; font-size: 0.82rem; color: #475569; font-weight: 600;">
                                            <?php echo e($a['award_year'] ?: date('Y')); ?>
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

                                        <!-- Actions -->
                                        <td style="padding: 12px 16px; vertical-align: middle; text-align: center; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                <?php if (admin_can('achievements', 'edit')): ?>
                                                <!-- Edit Drawer Button -->
                                                <button type="button" onclick="editAchievementDrawer(<?php echo (int)$a['id']; ?>)" 
                                                        style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                        title="Edit Achievement">
                                                    <i class="fa-regular fa-pen-to-square" style="font-size: 13px;"></i>
                                                </button>

                                                <!-- Toggle Status -->
                                                <form method="POST" action="handlers/achievement-handler.php" style="margin: 0; display: inline;">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="toggle_status">
                                                    <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                                                    <button type="submit" 
                                                            style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: <?php echo $a['status'] === 'published' ? '#16a34a' : '#94a3b8'; ?>; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                            title="<?php echo $a['status'] === 'published' ? 'Unpublish to Draft' : 'Publish to Live Showcase'; ?>">
                                                        <i class="fa-solid <?php echo $a['status'] === 'published' ? 'fa-toggle-on' : 'fa-toggle-off'; ?>" style="font-size: 15px;"></i>
                                                    </button>
                                                </form>
                                                <?php endif; ?>

                                                <?php if (admin_can('achievements', 'delete')): ?>
                                                <!-- Delete -->
                                                <form method="POST" action="handlers/achievement-handler.php" style="margin: 0; display: inline;" onsubmit="return confirm('Permanently delete this achievement record?');">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                                                    <button type="submit" 
                                                            style="width: 32px; height: 32px; border-radius: 6px; background: #fff5f5; border: 1px solid #fed7d7; color: #e53e3e; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                            title="Delete Record">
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
                    $achCurPage     = (int)$pag['page'];
                    $achTotPages    = (int)$pag['total_pages'];
                    $achTotFiltered = (int)$pag['total_filtered'];
                    $achStartNum    = $achTotFiltered > 0 ? $pag['offset'] + 1 : 0;
                    $achEndNum      = $achTotFiltered > 0 ? $pag['offset'] + count($achievements) : 0;
                ?>
                <div id="achievementsPaginationFooter" class="table-footer" style="padding: 16px 20px; background: #ffffff; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
                    <div id="achievementsPaginationInfo" style="font-size: 0.85rem; color: #64748b;">
                        <?php if ($achTotFiltered > 0): ?>
                            Showing <strong><?php echo $achStartNum; ?>–<?php echo $achEndNum; ?></strong> of <strong><?php echo $achTotFiltered; ?></strong> achievements
                        <?php else: ?>
                            Showing <strong>0</strong> of <strong>0</strong> achievements
                        <?php endif; ?>
                        <?php if ($achTotFiltered < $totalCount): ?>
                            (filtered from <?php echo $totalCount; ?> total)
                        <?php endif; ?>
                    </div>

                    <div id="achievementsPaginationControls" style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                        <?php if ($achTotPages > 1): ?>
                            <?php if ($achCurPage > 1): ?>
                                <a href="<?php echo e(admin_pagination_url($achCurPage - 1)); ?>" onclick="event.preventDefault(); fetchAchievementsPage(<?php echo $achCurPage - 1; ?>);"
                                   style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </a>
                            <?php else: ?>
                                <span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </span>
                            <?php endif; ?>

                            <?php for ($p = max(1, $achCurPage - 2); $p <= min($achTotPages, $achCurPage + 2); $p++): ?>
                                <?php if ($p === $achCurPage): ?>
                                    <span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">
                                        <?php echo $p; ?>
                                    </span>
                                <?php else: ?>
                                    <a href="<?php echo e(admin_pagination_url($p)); ?>" onclick="event.preventDefault(); fetchAchievementsPage(<?php echo $p; ?>);"
                                       style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                        <?php echo $p; ?>
                                    </a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($achCurPage < $achTotPages): ?>
                                <a href="<?php echo e(admin_pagination_url($achCurPage + 1)); ?>" onclick="event.preventDefault(); fetchAchievementsPage(<?php echo $achCurPage + 1; ?>);"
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
            <!-- RIGHT-TO-LEFT SLIDE-OVER DRAWER (ADD / EDIT ACHIEVEMENT) -->
            <!-- ======================================================== -->
            <div id="achievementDrawerOverlay" onclick="closeAchievementDrawer()" 
                 style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(3px); z-index: 9998; opacity: 0; visibility: hidden; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);"></div>

            <div id="achievementDrawer" 
                 style="position: fixed; top: 0; right: 0; width: 600px; max-width: 95vw; height: 100vh; background: #ffffff; z-index: 9999; box-shadow: -10px 0 35px rgba(0,0,0,0.15); transform: translateX(100%); transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column;">
                
                <!-- Drawer Header -->
                <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; background: #ffffff; flex-shrink: 0;">
                    <div>
                        <span id="drawerBadge" style="display: inline-block; font-size: 0.72rem; font-weight: 700; color: #002b7f; letter-spacing: 0.05em; margin-bottom: 2px;">
                            NEW ACHIEVEMENT
                        </span>
                        <h2 id="drawerTitle" style="margin: 0; font-size: 1.25rem; font-weight: 700; color: #0f172a;">
                            Add Achievement Record
                        </h2>
                    </div>
                    <button type="button" onclick="closeAchievementDrawer()" 
                            style="width: 36px; height: 36px; border-radius: 8px; border: 1px solid #e2e8f0; background: #f8fafc; color: #64748b; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s;"
                            onmouseenter="this.style.background='#fee2e2'; this.style.color='#ef4444';" onmouseleave="this.style.background='#f8fafc'; this.style.color='#64748b';">
                        &times;
                    </button>
                </div>

                <!-- Drawer Body Form -->
                <form id="achievementForm" method="POST" action="handlers/achievement-handler.php" enctype="multipart/form-data" style="display: flex; flex-direction: column; flex: 1; overflow: hidden; margin: 0;">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" id="formAction" value="save">
                    <input type="hidden" name="id" id="achievementId" value="">

                    <div style="flex: 1; overflow-y: auto; padding: 24px; display: flex; flex-direction: column; gap: 18px;">
                        
                        <!-- Title -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Achievement Title <span style="color: #ef4444;">*</span>
                            </label>
                            <input type="text" name="title" id="achievementTitle" required placeholder="e.g. National Robotics Olympiad Gold Medal" 
                                   style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box; transition: border-color 0.2s;"
                                   onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                        </div>

                        <!-- Category & Year -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Category
                                </label>
                                <select name="category" id="categorySelect" 
                                        style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; background: #ffffff; cursor: pointer; box-sizing: border-box;">
                                    <option value="Scholastic Mastery">Scholastic Mastery</option>
                                    <option value="Sports & Athletics">Sports & Athletics</option>
                                    <option value="STEM & Innovation">STEM & Innovation</option>
                                    <option value="Awards & Recognition">Awards & Recognition</option>
                                    <option value="Cultural & Arts">Cultural & Arts</option>
                                    <option value="Leadership & Laurels">Leadership & Laurels</option>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Award Year
                                </label>
                                <input type="text" name="award_year" id="awardYearInput" placeholder="e.g. 2026" value="2026" 
                                       style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box;">
                            </div>
                        </div>

                        <!-- Recipient & Highlight Badge Text -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Recipient / Student / Team
                                </label>
                                <input type="text" name="recipient" id="recipientInput" placeholder="e.g. Aarav Sharma & Team or Class 12 Batch" 
                                       style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Highlight Badge Text (Optional)
                                </label>
                                <input type="text" name="badge_text" id="badgeTextInput" placeholder="e.g. GOLD MEDAL / AIR 1 / STATE CUP" 
                                       style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box;">
                            </div>
                        </div>

                        <!-- Citation / Details -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Citation & Achievement Details
                            </label>
                            <textarea name="description" id="descriptionText" rows="4" placeholder="Detail the competition, score, ranking, level of accomplishment, and institutional pride..." 
                                      style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; font-family: inherit; line-height: 1.5; outline: none; box-sizing: border-box; resize: vertical;"
                                      onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'"></textarea>
                        </div>

                        <!-- Trophy / Medal Photo Upload -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Medal / Trophy / Winner Photo (Optional)
                            </label>
                            <input type="file" name="achievement_image" accept="image/*" 
                                   style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.82rem; background: #ffffff; box-sizing: border-box;">
                            <span id="currentImageNotice" style="display: none; font-size: 0.74rem; color: #2563eb; margin-top: 4px;">
                                Current achievement photo on server. Upload a new image to replace it.
                            </span>
                        </div>

                        <!-- Priority & Status -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Display Priority (1 = Topmost)
                                </label>
                                <input type="number" name="priority" id="priorityInput" value="1" min="1" max="99" 
                                       style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box;">
                            </div>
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
                        </div>

                    </div>

                    <!-- Drawer Footer Actions -->
                    <div style="padding: 16px 24px; border-top: 1px solid #e2e8f0; background: #f8fafc; display: flex; align-items: center; justify-content: flex-end; gap: 12px; flex-shrink: 0;">
                        <button type="button" onclick="closeAchievementDrawer()" 
                                style="height: 40px; padding: 0 16px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #475569; font-size: 0.85rem; font-weight: 600; cursor: pointer;">
                            Cancel
                        </button>
                        <button type="submit" id="submitBtn" 
                                style="height: 40px; padding: 0 20px; border: 1px solid #002b7f; border-radius: 8px; background: #002b7f; color: #ffffff; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 4px rgba(0,43,127,0.15);">
                            <i class="fa-solid fa-paper-plane"></i> <span id="submitBtnText">Publish Achievement</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Drawer & Hybrid Server+Client Pagination Scripts -->
            <script>
                const ACH_BASE_URL   = <?php echo json_encode(BASE_URL); ?>;
                const ACH_CSRF       = <?php echo json_encode(csrf_token()); ?>;
                const ACH_CAN_EDIT   = <?php echo admin_can('achievements', 'edit') ? 'true' : 'false'; ?>;
                const ACH_CAN_DELETE = <?php echo admin_can('achievements', 'delete') ? 'true' : 'false'; ?>;
                window.ACHIEVEMENTS_MAP = {};
                (<?php echo json_encode($achievements, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>).forEach(item => {
                    window.ACHIEVEMENTS_MAP[item.id] = item;
                });

                let achievementSearchTimer = null;
                let currentAchievementPage = <?php echo (int)$pag['page']; ?>;

                function escapeAchHtml(str) {
                    if (str === null || str === undefined) return '';
                    const div = document.createElement('div');
                    div.textContent = String(str);
                    return div.innerHTML;
                }

                function stripAchTags(html) {
                    const tmp = document.createElement('div');
                    tmp.innerHTML = html || '';
                    return (tmp.textContent || tmp.innerText || '').trim();
                }

                function handleAchievementSearchInput() {
                    if (achievementSearchTimer) clearTimeout(achievementSearchTimer);
                    achievementSearchTimer = setTimeout(() => {
                        fetchAchievementsPage(1);
                    }, 260);
                }

                function resetAchievementFilters() {
                    document.getElementById('achievementSearchInput').value = '';
                    document.getElementById('catFilterSelect').value = '';
                    document.getElementById('statusFilterSelect').value = '';
                    document.getElementById('sortFilterSelect').value = 'priority';
                    document.getElementById('perPageSelect').value = '10';
                    fetchAchievementsPage(1);
                }

                async function fetchAchievementsPage(targetPage = 1) {
                    currentAchievementPage = targetPage;
                    const q       = document.getElementById('achievementSearchInput')?.value.trim() || '';
                    const cat     = document.getElementById('catFilterSelect')?.value || '';
                    const status  = document.getElementById('statusFilterSelect')?.value || '';
                    const sort    = document.getElementById('sortFilterSelect')?.value || 'priority';
                    const perPage = document.getElementById('perPageSelect')?.value || '10';

                    const params = new URLSearchParams();
                    if (q) params.set('q', q);
                    if (cat) params.set('category', cat);
                    if (status) params.set('status', status);
                    if (sort && sort !== 'priority') params.set('sort', sort);
                    if (perPage && perPage !== '10') params.set('per_page', perPage);
                    if (targetPage > 1) params.set('page', String(targetPage));

                    const clearBtn = document.getElementById('clearAchievementsFilterBtn');
                    if (clearBtn) {
                        const hasFilters = !!(q || cat || status || (sort && sort !== 'priority') || (perPage && perPage !== '10'));
                        clearBtn.style.display = hasFilters ? 'inline-flex' : 'none';
                    }

                    const browserQuery = params.toString();
                    window.history.replaceState({}, '', 'achievements.php' + (browserQuery ? '?' + browserQuery : ''));

                    params.set('ajax', '1');
                    const tbody = document.getElementById('achievementsTableBody');
                    if (tbody) tbody.style.opacity = '0.55';

                    try {
                        const resp = await fetch('achievements.php?' + params.toString(), {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        const data = await resp.json();
                        if (!data || !data.success) return;

                        window.ACHIEVEMENTS_MAP = {};
                        (data.rows || []).forEach(item => {
                            window.ACHIEVEMENTS_MAP[item.id] = item;
                        });

                        renderAchievementsRows(data.rows || []);
                        renderAchievementsFooter(data);
                    } catch (err) {
                        console.error('Achievements pagination error:', err);
                    } finally {
                        if (tbody) tbody.style.opacity = '1';
                    }
                }

                function renderAchievementsRows(rows) {
                    const tbody = document.getElementById('achievementsTableBody');
                    if (!tbody) return;

                    if (!rows.length) {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                    <i class="fa-solid fa-award" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                    <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No achievements found</strong>
                                    <span style="font-size: 0.88rem;">Try clearing your search criteria or click "Add Achievement" above to record school honors.</span>
                                </td>
                            </tr>`;
                        return;
                    }

                    const curYear = new Date().getFullYear();

                    tbody.innerHTML = rows.map(a => {
                        const imgPath = a.image_path ? ACH_BASE_URL + '/' + String(a.image_path).replace(/^\/+/, '') : '';
                        const thumbHtml = imgPath
                            ? `<img src="${escapeAchHtml(imgPath)}" alt="" style="width: 44px; height: 44px; border-radius: 8px; object-fit: cover; border: 1px solid #e2e8f0; flex-shrink: 0;" onerror="this.style.display='none'">`
                            : `<div style="width: 44px; height: 44px; border-radius: 8px; background: #fef3c7; color: #b45309; font-size: 18px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #fde68a;"><i class="fa-solid fa-award"></i></div>`;

                        const cleanDesc = stripAchTags(a.description);
                        const descHtml = cleanDesc
                            ? `<span style="display: block; font-size: 0.78rem; color: #64748b; margin-top: 3px; line-height: 1.35;">${escapeAchHtml(cleanDesc.substring(0, 85))}${cleanDesc.length > 85 ? '...' : ''}</span>`
                            : '';

                        const badgeHtml = a.badge_text
                            ? `<span style="display: inline-flex; align-items: center; gap: 3px; padding: 2px 6px; border-radius: 4px; font-size: 0.68rem; font-weight: 700; background: #fef3c7; color: #92400e; border: 1px solid #fde68a; margin-top: 3px;"><i class="fa-solid fa-medal" style="font-size: 8px;"></i> ${escapeAchHtml(a.badge_text)}</span>`
                            : '';

                        const isPub = (a.status === 'published');
                        const statusHtml = isPub
                            ? `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e;"></span> Published</span>`
                            : `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #94a3b8;"></span> Draft</span>`;

                        return `
                            <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                <td style="padding: 12px 16px; vertical-align: middle;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        ${thumbHtml}
                                        <div style="min-width: 0;">
                                            <a href="javascript:void(0)" onclick="editAchievementDrawer(${Number(a.id)})" style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block; line-height: 1.35;">
                                                ${escapeAchHtml(a.title)}
                                            </a>
                                            ${descHtml}
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle;">
                                    <span style="display: inline-block; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;">
                                        ${escapeAchHtml(a.category || 'Scholastic')}
                                    </span>
                                    ${badgeHtml}
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                    <div style="display: flex; align-items: center; gap: 6px; color: #334155; font-size: 0.82rem; font-weight: 500;">
                                        <i class="fa-regular fa-user" style="font-size: 11px; color: #94a3b8;"></i>
                                        <span>${escapeAchHtml(a.recipient || 'Vyasa Students')}</span>
                                    </div>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap; font-size: 0.82rem; color: #475569; font-weight: 600;">
                                    ${escapeAchHtml(a.award_year || curYear)}
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">${statusHtml}</td>
                                <td style="padding: 12px 16px; vertical-align: middle; text-align: center; white-space: nowrap;">
                                    <div style="display: inline-flex; align-items: center; gap: 6px;">
                                        ${ACH_CAN_EDIT ? `
                                        <button type="button" onclick="editAchievementDrawer(${Number(a.id)})" style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;" title="Edit Achievement">
                                            <i class="fa-regular fa-pen-to-square" style="font-size: 13px;"></i>
                                        </button>
                                        <form method="POST" action="handlers/achievement-handler.php" style="margin: 0; display: inline;">
                                            <input type="hidden" name="csrf_token" value="${escapeAchHtml(ACH_CSRF)}">
                                            <input type="hidden" name="action" value="toggle_status">
                                            <input type="hidden" name="id" value="${Number(a.id)}">
                                            <button type="submit" style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: ${isPub ? '#16a34a' : '#94a3b8'}; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;" title="${isPub ? 'Unpublish to Draft' : 'Publish to Live Showcase'}">
                                                <i class="fa-solid ${isPub ? 'fa-toggle-on' : 'fa-toggle-off'}" style="font-size: 15px;"></i>
                                            </button>
                                        </form>` : ''}
                                        ${ACH_CAN_DELETE ? `
                                        <form method="POST" action="handlers/achievement-handler.php" style="margin: 0; display: inline;" onsubmit="return confirm('Permanently delete this achievement record?');">
                                            <input type="hidden" name="csrf_token" value="${escapeAchHtml(ACH_CSRF)}">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="${Number(a.id)}">
                                            <button type="submit" style="width: 32px; height: 32px; border-radius: 6px; background: #fff5f5; border: 1px solid #fed7d7; color: #e53e3e; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;" title="Delete Record">
                                                <i class="fa-regular fa-trash-can" style="font-size: 13px;"></i>
                                            </button>
                                        </form>` : ''}
                                    </div>
                                </td>
                            </tr>`;
                    }).join('');
                }

                function renderAchievementsFooter(data) {
                    const infoEl = document.getElementById('achievementsPaginationInfo');
                    const ctrlEl = document.getElementById('achievementsPaginationControls');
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
                            infoEl.innerHTML = `Showing <strong>${startNum}–${endNum}</strong> of <strong>${totFiltered}</strong> achievements` +
                                (totFiltered < totCount ? ` (filtered from ${totCount} total)` : '');
                        } else {
                            infoEl.innerHTML = `Showing <strong>0</strong> of <strong>0</strong> achievements` +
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
                        html += `<button type="button" onclick="fetchAchievementsPage(${curPage - 1})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</button>`;
                    } else {
                        html += `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</span>`;
                    }

                    const startP = Math.max(1, curPage - 2);
                    const endP   = Math.min(totPages, curPage + 2);
                    for (let p = startP; p <= endP; p++) {
                        if (p === curPage) {
                            html += `<span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">${p}</span>`;
                        } else {
                            html += `<button type="button" onclick="fetchAchievementsPage(${p})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;">${p}</button>`;
                        }
                    }

                    if (curPage < totPages) {
                        html += `<button type="button" onclick="fetchAchievementsPage(${curPage + 1})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></button>`;
                    } else {
                        html += `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></span>`;
                    }
                    ctrlEl.innerHTML = html;
                }

                function openAchievementDrawer() {
                    document.getElementById('drawerBadge').innerText = 'NEW ACHIEVEMENT';
                    document.getElementById('drawerTitle').innerText = 'Add Achievement Record';
                    document.getElementById('formAction').value = 'save';
                    document.getElementById('achievementId').value = '';
                    document.getElementById('achievementTitle').value = '';
                    document.getElementById('categorySelect').value = 'Scholastic Mastery';
                    document.getElementById('recipientInput').value = '';
                    document.getElementById('awardYearInput').value = '<?php echo date("Y"); ?>';
                    document.getElementById('badgeTextInput').value = '';
                    document.getElementById('descriptionText').value = '';
                    document.getElementById('priorityInput').value = '1';
                    document.getElementById('statusSelect').value = 'published';
                    document.getElementById('currentImageNotice').style.display = 'none';
                    document.getElementById('submitBtnText').innerText = 'Publish Achievement';

                    showDrawer();
                }

                function editAchievementDrawer(idOrObj) {
                    const a = (typeof idOrObj === 'object' && idOrObj !== null) ? idOrObj : (window.ACHIEVEMENTS_MAP[idOrObj] || {});
                    if (!a.id) return;
                    document.getElementById('drawerBadge').innerText = 'EDIT ACHIEVEMENT #' + a.id;
                    document.getElementById('drawerTitle').innerText = 'Edit ' + a.title;
                    document.getElementById('formAction').value = 'save';
                    document.getElementById('achievementId').value = a.id;
                    document.getElementById('achievementTitle').value = a.title || '';
                    document.getElementById('categorySelect').value = a.category || 'Scholastic Mastery';
                    document.getElementById('recipientInput').value = a.recipient || '';
                    document.getElementById('awardYearInput').value = a.award_year || '<?php echo date("Y"); ?>';
                    document.getElementById('badgeTextInput').value = a.badge_text || '';
                    document.getElementById('descriptionText').value = a.description || '';
                    document.getElementById('priorityInput').value = a.priority || '1';
                    document.getElementById('statusSelect').value = a.status || 'published';
                    
                    if (a.image_path) {
                        document.getElementById('currentImageNotice').style.display = 'block';
                    } else {
                        document.getElementById('currentImageNotice').style.display = 'none';
                    }
                    
                    document.getElementById('submitBtnText').innerText = 'Update Achievement';

                    showDrawer();
                }

                function showDrawer() {
                    const overlay = document.getElementById('achievementDrawerOverlay');
                    const drawer = document.getElementById('achievementDrawer');
                    overlay.style.visibility = 'visible';
                    overlay.style.opacity = '1';
                    drawer.style.transform = 'translateX(0)';
                    document.body.style.overflow = 'hidden';
                }

                function closeAchievementDrawer() {
                    const overlay = document.getElementById('achievementDrawerOverlay');
                    const drawer = document.getElementById('achievementDrawer');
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
                        closeAchievementDrawer();
                    }
                });
            </script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
