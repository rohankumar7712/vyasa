<?php
// ========================================================
// ADMIN NEWSLETTERS & DOWNLOADABLE RESOURCES DESK
// Full MySQL 'resources' CRUD, PDF Uploads, Filter Toolbar, Right-to-Left Slide-Over Drawer
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/includes/auth-guard.php';
require_once __DIR__ . '/includes/admin-pagination.php';

$admin_page_title = "Newsletters & Downloads";
$breadcrumb = "Resources";
$active_admin_page = "resources";

$pdo = get_db_connection();

// Filters & Search Parameters
$searchQuery  = trim($_GET['q'] ?? '');
$gradeFilter  = trim($_GET['grade'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');
$sortFilter   = trim($_GET['sort'] ?? 'newest');
$perPageRaw   = (int)($_GET['per_page'] ?? 10);
$perPage      = in_array($perPageRaw, [5, 10, 15, 25, 50], true) ? $perPageRaw : 10;

$whereClause = "WHERE 1=1";
$params = [];

if (!empty($searchQuery)) {
    $whereClause .= " AND (title LIKE :q OR description LIKE :q OR grade_level LIKE :q)";
    $params[':q'] = '%' . $searchQuery . '%';
}

if (!empty($gradeFilter) && $gradeFilter !== 'All') {
    $whereClause .= " AND grade_level = :grade";
    $params[':grade'] = $gradeFilter;
}

if (!empty($statusFilter) && $statusFilter !== 'All') {
    $whereClause .= " AND status = :status";
    $params[':status'] = $statusFilter;
}

// Sorting logic
$orderBy = "created_at DESC";
if ($sortFilter === 'oldest') {
    $orderBy = "created_at ASC";
} elseif ($sortFilter === 'title_asc') {
    $orderBy = "title ASC";
}

// Fetch Filtered Resources (Server-Side Paginated)
$pag = admin_paginate_sql($pdo, "SELECT *", "FROM resources $whereClause", $orderBy, $params, $perPage);
$resources = $pag['rows'];

// Overall Dashboard Metric Counts (Combined Query)
$metrics = $pdo->query("SELECT COUNT(*) AS total, SUM(status = 'published') AS published, SUM(status = 'draft') AS drafts FROM resources")->fetch(PDO::FETCH_ASSOC);
$totalCount     = (int)($metrics['total'] ?? 0);
$publishedCount = (int)($metrics['published'] ?? 0);
$draftCount     = (int)($metrics['drafts'] ?? 0);

// Client-Side AJAX Pagination JSON Endpoint
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success'         => true,
        'rows'            => $resources,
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

// Unique grades
$gradeLevels = [
    'All Grades',
    'Grade 1-5',
    'Grade 6-8',
    'Grade 9-10',
    'Grade 11-12'
];

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 24px;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Newsletters & Downloads</h1>
                            <i class="fa-solid fa-file-arrow-down title-icon"></i>
                        </div>
                        <div class="page-stats-subtitle">
                            <span><?php echo $totalCount; ?> Publications</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-green" style="color: #16a34a;"><?php echo $publishedCount; ?> Published</span>
                            <span class="dot-separator">•</span>
                            <span style="color: #64748b;"><?php echo $draftCount; ?> Drafts</span>
                        </div>
                    </div>
                    
                    <div class="header-actions">
                        <?php if (admin_can('resources', 'create')): ?>
                        <button onclick="openResourceDrawer()" type="button" 
                                style="height: 40px; padding: 0 18px; background: #002b7f; border: 1px solid #002b7f; border-radius: 8px; color: #ffffff; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-sizing: border-box; box-shadow: 0 2px 4px rgba(0,43,127,0.15); transition: all 0.2s;">
                            <i class="fa-solid fa-plus"></i> Upload New Resource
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

            <!-- Main Resources Card (Flush 100% width, strictly aligned with header) -->
            <section class="card" style="padding: 0; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; margin: 0; width: 100%; box-sizing: border-box; background: #ffffff;">
                
                <!-- Filters Toolbar (Server + Client-Side Live Filtering) -->
                <div style="padding: 16px 20px; background: #ffffff; border-bottom: 1px solid #e2e8f0;">
                    <form id="resourcesFilterForm" method="GET" action="resources.php" onsubmit="event.preventDefault(); fetchResourcesPage(1);" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; margin: 0;">
                        
                        <!-- Search Box -->
                        <div style="position: relative; flex: 1; min-width: 240px; max-width: 400px;">
                            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px;"></i>
                            <input type="text" id="resourceSearchInput" name="q" value="<?php echo e($searchQuery); ?>" placeholder="Search newsletters, bulletins, magazines..." 
                                   oninput="handleResourceSearchInput()"
                                   style="width: 100%; height: 40px; padding: 0 14px 0 38px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #1e293b; outline: none; background: #ffffff; box-sizing: border-box; transition: border-color 0.2s;"
                                   onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                        </div>

                        <!-- Dropdown Filters Group -->
                        <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                            <!-- Grade Filter -->
                            <select id="gradeFilterSelect" name="grade" onchange="fetchResourcesPage(1)" 
                                    style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; background: #ffffff; cursor: pointer; outline: none; box-sizing: border-box;">
                                <option value="">All Grade Levels</option>
                                <?php foreach ($gradeLevels as $g): ?>
                                    <option value="<?php echo e($g); ?>" <?php echo $gradeFilter === $g ? 'selected' : ''; ?>>
                                        <?php echo e($g); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <!-- Status Filter -->
                            <select id="statusFilterSelect" name="status" onchange="fetchResourcesPage(1)" 
                                    style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; background: #ffffff; cursor: pointer; outline: none; box-sizing: border-box;">
                                <option value="">All Statuses</option>
                                <option value="published" <?php echo $statusFilter === 'published' ? 'selected' : ''; ?>>Published</option>
                                <option value="draft" <?php echo $statusFilter === 'draft' ? 'selected' : ''; ?>>Drafts</option>
                            </select>

                            <!-- Sort Filter -->
                            <select id="sortFilterSelect" name="sort" onchange="fetchResourcesPage(1)" 
                                    style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; background: #ffffff; cursor: pointer; outline: none; box-sizing: border-box;">
                                <option value="newest" <?php echo $sortFilter === 'newest' ? 'selected' : ''; ?>>Newest Uploaded</option>
                                <option value="oldest" <?php echo $sortFilter === 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
                                <option value="title_asc" <?php echo $sortFilter === 'title_asc' ? 'selected' : ''; ?>>Title (A-Z)</option>
                            </select>

                            <!-- Rows Per Page -->
                            <select id="perPageSelect" name="per_page" onchange="fetchResourcesPage(1)" title="Rows per page"
                                    style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; background: #ffffff; cursor: pointer; outline: none; box-sizing: border-box;">
                                <?php foreach ([5, 10, 15, 25, 50] as $ppOpt): ?>
                                    <option value="<?php echo $ppOpt; ?>" <?php echo $perPage === $ppOpt ? 'selected' : ''; ?>>
                                        <?php echo $ppOpt; ?> / page
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button type="button" id="clearResourcesFilterBtn" onclick="resetResourceFilters()"
                                    style="height: 40px; padding: 0 14px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; color: #64748b; font-size: 0.85rem; font-weight: 500; display: <?php echo (!empty($searchQuery) || !empty($gradeFilter) || !empty($statusFilter) || $sortFilter !== 'newest' || $perPage !== 10) ? 'inline-flex' : 'none'; ?>; align-items: center; gap: 6px; cursor: pointer; box-sizing: border-box;">
                                <i class="fa-solid fa-xmark"></i> Clear
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Resources Data Table -->
                <div style="overflow-x: auto; width: 100%;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.86rem;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 38%;">PUBLICATION TITLE & COVER</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 15%;">GRADE TARGET</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 15%;">ISSUE / DATE</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 10%;">STATUS</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 10%;">FILE SIZE</th>
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 12%; text-align: center;">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="resourcesTableBody">
                            <?php if (empty($resources)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                        <i class="fa-solid fa-file-arrow-down" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                        <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No publications found</strong>
                                        <span style="font-size: 0.88rem;">Try clearing your search criteria or click "Upload New Resource" above to add downloadable content.</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($resources as $r): ?>
                                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                        <!-- Title & Cover Image -->
                                        <td style="padding: 12px 16px; vertical-align: middle;">
                                            <div style="display: flex; align-items: center; gap: 12px;">
                                                <?php if (!empty($r['thumbnail_path'])): ?>
                                                    <img src="<?php echo BASE_URL . '/' . ltrim(e($r['thumbnail_path']), '/'); ?>" alt="" 
                                                         style="width: 44px; height: 56px; border-radius: 6px; object-fit: cover; border: 1px solid #e2e8f0; flex-shrink: 0;"
                                                         onerror="this.style.display='none'">
                                                <?php else: ?>
                                                    <div style="width: 44px; height: 56px; border-radius: 6px; background: #eff6ff; color: #1d4ed8; font-size: 18px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #bfdbfe;">
                                                        <i class="fa-regular fa-file-pdf"></i>
                                                    </div>
                                                <?php endif; ?>

                                                <div style="min-width: 0;">
                                                    <a href="javascript:void(0)" onclick="editResourceDrawer(<?php echo (int)$r['id']; ?>)" 
                                                       style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block; line-height: 1.35;">
                                                        <?php echo e($r['title']); ?>
                                                    </a>
                                                    <?php if (!empty($r['description'])): ?>
                                                        <span style="display: block; font-size: 0.78rem; color: #64748b; margin-top: 3px; line-height: 1.35;">
                                                            <?php echo e(substr(strip_tags($r['description']), 0, 85)); ?><?php echo strlen(strip_tags($r['description'])) > 85 ? '...' : ''; ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Target Grade Level -->
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                            <span style="display: inline-block; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #fef3c7; color: #92400e; border: 1px solid #fde68a;">
                                                <?php echo e($r['grade_level'] ?: 'All Grades'); ?>
                                            </span>
                                        </td>

                                        <!-- Issue Date -->
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap; color: #475569; font-size: 0.82rem; font-weight: 500;">
                                            <i class="fa-regular fa-calendar" style="color: #94a3b8; margin-right: 4px;"></i>
                                            <?php echo e($r['publish_date'] ?: date('M Y', strtotime($r['created_at']))); ?>
                                        </td>

                                        <!-- Status Badge -->
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                            <?php if ($r['status'] === 'published'): ?>
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;">
                                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e;"></span> Published
                                                </span>
                                            <?php else: ?>
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;">
                                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #94a3b8;"></span> Draft
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- File Size & Download Link -->
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                            <?php if (!empty($r['file_path'])): ?>
                                                <a href="<?php echo BASE_URL . '/' . ltrim(e($r['file_path']), '/'); ?>" target="_blank" download
                                                   style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; text-decoration: none;"
                                                   title="Download / View PDF File">
                                                    <i class="fa-solid fa-download" style="font-size: 10px;"></i> <?php echo e($r['file_size'] ?: 'PDF'); ?>
                                                </a>
                                            <?php else: ?>
                                                <span style="color: #94a3b8; font-size: 0.78rem;">No file</span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Actions -->
                                        <td style="padding: 12px 16px; vertical-align: middle; text-align: center; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                <?php if (admin_can('resources', 'edit')): ?>
                                                <!-- Edit Drawer Button -->
                                                <button type="button" onclick="editResourceDrawer(<?php echo (int)$r['id']; ?>)" 
                                                        style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                        title="Edit Resource">
                                                    <i class="fa-regular fa-pen-to-square" style="font-size: 13px;"></i>
                                                </button>

                                                <!-- Toggle Status -->
                                                <form method="POST" action="handlers/resource-handler.php" style="margin: 0; display: inline;">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="toggle_status">
                                                    <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                                                    <button type="submit" 
                                                            style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: <?php echo $r['status'] === 'published' ? '#16a34a' : '#94a3b8'; ?>; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                            title="<?php echo $r['status'] === 'published' ? 'Unpublish to Draft' : 'Publish to Live Website'; ?>">
                                                        <i class="fa-solid <?php echo $r['status'] === 'published' ? 'fa-toggle-on' : 'fa-toggle-off'; ?>" style="font-size: 15px;"></i>
                                                    </button>
                                                </form>
                                                <?php endif; ?>

                                                <?php if (admin_can('resources', 'delete')): ?>
                                                <!-- Delete -->
                                                <form method="POST" action="handlers/resource-handler.php" style="margin: 0; display: inline;" onsubmit="return confirm('Permanently delete this downloadable resource?');">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                                                    <button type="submit" 
                                                            style="width: 32px; height: 32px; border-radius: 6px; background: #fff5f5; border: 1px solid #fed7d7; color: #e53e3e; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                            title="Delete Resource">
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
                    $resCurPage     = (int)$pag['page'];
                    $resTotPages    = (int)$pag['total_pages'];
                    $resTotFiltered = (int)$pag['total_filtered'];
                    $resStartNum    = $resTotFiltered > 0 ? $pag['offset'] + 1 : 0;
                    $resEndNum      = $resTotFiltered > 0 ? $pag['offset'] + count($resources) : 0;
                ?>
                <div id="resourcesPaginationFooter" class="table-footer" style="padding: 16px 20px; background: #ffffff; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
                    <div id="resourcesPaginationInfo" style="font-size: 0.85rem; color: #64748b;">
                        <?php if ($resTotFiltered > 0): ?>
                            Showing <strong><?php echo $resStartNum; ?>–<?php echo $resEndNum; ?></strong> of <strong><?php echo $resTotFiltered; ?></strong> publications
                        <?php else: ?>
                            Showing <strong>0</strong> of <strong>0</strong> publications
                        <?php endif; ?>
                        <?php if ($resTotFiltered < $totalCount): ?>
                            (filtered from <?php echo $totalCount; ?> total)
                        <?php endif; ?>
                    </div>

                    <div id="resourcesPaginationControls" style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                        <?php if ($resTotPages > 1): ?>
                            <?php if ($resCurPage > 1): ?>
                                <a href="<?php echo e(admin_pagination_url($resCurPage - 1)); ?>" onclick="event.preventDefault(); fetchResourcesPage(<?php echo $resCurPage - 1; ?>);"
                                   style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </a>
                            <?php else: ?>
                                <span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </span>
                            <?php endif; ?>

                            <?php for ($p = max(1, $resCurPage - 2); $p <= min($resTotPages, $resCurPage + 2); $p++): ?>
                                <?php if ($p === $resCurPage): ?>
                                    <span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">
                                        <?php echo $p; ?>
                                    </span>
                                <?php else: ?>
                                    <a href="<?php echo e(admin_pagination_url($p)); ?>" onclick="event.preventDefault(); fetchResourcesPage(<?php echo $p; ?>);"
                                       style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                        <?php echo $p; ?>
                                    </a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($resCurPage < $resTotPages): ?>
                                <a href="<?php echo e(admin_pagination_url($resCurPage + 1)); ?>" onclick="event.preventDefault(); fetchResourcesPage(<?php echo $resCurPage + 1; ?>);"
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
            <!-- RIGHT-TO-LEFT SLIDE-OVER DRAWER (ADD / EDIT RESOURCE) -->
            <!-- ======================================================== -->
            <div id="resourceDrawerOverlay" onclick="closeResourceDrawer()" 
                 style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(3px); z-index: 9998; opacity: 0; visibility: hidden; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);"></div>

            <div id="resourceDrawer" 
                 style="position: fixed; top: 0; right: 0; width: 600px; max-width: 95vw; height: 100vh; background: #ffffff; z-index: 9999; box-shadow: -10px 0 35px rgba(0,0,0,0.15); transform: translateX(100%); transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column;">
                
                <!-- Drawer Header -->
                <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; background: #ffffff; flex-shrink: 0;">
                    <div>
                        <span id="drawerBadge" style="display: inline-block; font-size: 0.72rem; font-weight: 700; color: #002b7f; letter-spacing: 0.05em; margin-bottom: 2px;">
                            NEW PUBLICATION
                        </span>
                        <h2 id="drawerTitle" style="margin: 0; font-size: 1.25rem; font-weight: 700; color: #0f172a;">
                            Upload Downloadable Resource
                        </h2>
                    </div>
                    <button type="button" onclick="closeResourceDrawer()" 
                            style="width: 36px; height: 36px; border-radius: 8px; border: 1px solid #e2e8f0; background: #f8fafc; color: #64748b; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s;"
                            onmouseenter="this.style.background='#fee2e2'; this.style.color='#ef4444';" onmouseleave="this.style.background='#f8fafc'; this.style.color='#64748b';">
                        &times;
                    </button>
                </div>

                <!-- Drawer Body Form -->
                <form id="resourceForm" method="POST" action="handlers/resource-handler.php" enctype="multipart/form-data" style="display: flex; flex-direction: column; flex: 1; overflow: hidden; margin: 0;">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" id="formAction" value="save">
                    <input type="hidden" name="id" id="resourceId" value="">

                    <div style="flex: 1; overflow-y: auto; padding: 24px; display: flex; flex-direction: column; gap: 18px;">
                        
                        <!-- Title -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Publication / Newsletter Title <span style="color: #ef4444;">*</span>
                            </label>
                            <input type="text" name="title" id="resourceTitle" required placeholder="e.g. The Pragnya Bulletin - Edition 12" 
                                   style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box; transition: border-color 0.2s;"
                                   onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                        </div>

                        <!-- Grade Level & Issue Date -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Target Grade Level
                                </label>
                                <select name="grade_level" id="gradeSelect" 
                                        style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; background: #ffffff; cursor: pointer; box-sizing: border-box;">
                                    <option value="All Grades">All Grades</option>
                                    <option value="Prospectus & Brochures">Prospectus &amp; Brochures</option>
                                    <option value="Grade 1-5">Grade 1-5</option>
                                    <option value="Grade 6-8">Grade 6-8</option>
                                    <option value="Grade 9-10">Grade 9-10</option>
                                    <option value="Grade 11-12">Grade 11-12</option>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Issue / Publish Month
                                </label>
                                <input type="text" name="publish_date" id="publishDateInput" placeholder="e.g. February 2026" 
                                       style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box;">
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Description / Topics Covered
                            </label>
                            <textarea name="description" id="descriptionText" rows="3" placeholder="Brief summary of highlights, articles, or student works included in this edition..." 
                                      style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; font-family: inherit; line-height: 1.5; outline: none; box-sizing: border-box; resize: vertical;"
                                      onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'"></textarea>
                        </div>

                        <!-- Downloadable PDF File Upload or External / Drive URL -->
                        <div style="padding: 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; display: flex; flex-direction: column; gap: 10px;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #002b7f; margin-bottom: 6px;">
                                    <i class="fa-solid fa-file-pdf" style="margin-right: 4px;"></i> Upload PDF Document (Max 5 MB)
                                </label>
                                <input type="file" name="resource_file" accept=".pdf,.doc,.docx" 
                                       style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.82rem; background: #ffffff; box-sizing: border-box;">
                                <span id="currentFileNotice" style="display: none; font-size: 0.74rem; color: #2563eb; margin-top: 4px;">
                                    Current PDF document present on server. Upload a new file to replace it.
                                </span>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.78rem; font-weight: 600; color: #475569; margin-bottom: 4px;">
                                    Or Paste Google Drive / External URL (for large PDFs / videos)
                                </label>
                                <input type="url" name="file_url" id="resourceFileUrl" placeholder="https://drive.google.com/..."
                                       style="width: 100%; height: 38px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.84rem; color: #1e293b; background: #ffffff; box-sizing: border-box;">
                            </div>
                        </div>

                        <!-- Cover Thumbnail Upload -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Magazine Cover Thumbnail (Optional)
                            </label>
                            <input type="file" name="thumbnail_file" accept="image/*" 
                                   style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.82rem; background: #ffffff; box-sizing: border-box;">
                            <span id="currentThumbNotice" style="display: none; font-size: 0.74rem; color: #2563eb; margin-top: 4px;">
                                Current cover thumbnail on server. Upload a new image to replace it.
                            </span>
                        </div>

                        <!-- Publishing Status -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Publishing Status
                            </label>
                            <select name="status" id="statusSelect" 
                                    style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; background: #ffffff; cursor: pointer; box-sizing: border-box;">
                                <option value="published">Published (Live & Downloadable)</option>
                                <option value="draft">Draft (Hidden)</option>
                            </select>
                        </div>

                    </div>

                    <!-- Drawer Footer Actions -->
                    <div style="padding: 16px 24px; border-top: 1px solid #e2e8f0; background: #f8fafc; display: flex; align-items: center; justify-content: flex-end; gap: 12px; flex-shrink: 0;">
                        <button type="button" onclick="closeResourceDrawer()" 
                                style="height: 40px; padding: 0 16px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #475569; font-size: 0.85rem; font-weight: 600; cursor: pointer;">
                            Cancel
                        </button>
                        <button type="submit" id="submitBtn" 
                                style="height: 40px; padding: 0 20px; border: 1px solid #002b7f; border-radius: 8px; background: #002b7f; color: #ffffff; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 4px rgba(0,43,127,0.15);">
                            <i class="fa-solid fa-paper-plane"></i> <span id="submitBtnText">Publish Resource</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Drawer & Hybrid Server+Client Pagination Scripts -->
            <script>
                const RES_BASE_URL   = <?php echo json_encode(BASE_URL); ?>;
                const RES_CSRF       = <?php echo json_encode(csrf_token()); ?>;
                const RES_CAN_EDIT   = <?php echo admin_can('resources', 'edit') ? 'true' : 'false'; ?>;
                const RES_CAN_DELETE = <?php echo admin_can('resources', 'delete') ? 'true' : 'false'; ?>;
                window.RESOURCES_MAP = {};
                (<?php echo json_encode($resources, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>).forEach(item => {
                    window.RESOURCES_MAP[item.id] = item;
                });

                let resourceSearchTimer = null;
                let currentResourcePage = <?php echo (int)$pag['page']; ?>;

                function escapeResHtml(str) {
                    if (str === null || str === undefined) return '';
                    const div = document.createElement('div');
                    div.textContent = String(str);
                    return div.innerHTML;
                }

                function stripResTags(html) {
                    const tmp = document.createElement('div');
                    tmp.innerHTML = html || '';
                    return (tmp.textContent || tmp.innerText || '').trim();
                }

                function formatMonthYear(dateStr) {
                    if (!dateStr) return '-';
                    const d = new Date(dateStr.replace(' ', 'T'));
                    if (isNaN(d.getTime())) return dateStr;
                    return d.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
                }

                function handleResourceSearchInput() {
                    if (resourceSearchTimer) clearTimeout(resourceSearchTimer);
                    resourceSearchTimer = setTimeout(() => {
                        fetchResourcesPage(1);
                    }, 260);
                }

                function resetResourceFilters() {
                    document.getElementById('resourceSearchInput').value = '';
                    document.getElementById('gradeFilterSelect').value = '';
                    document.getElementById('statusFilterSelect').value = '';
                    document.getElementById('sortFilterSelect').value = 'newest';
                    document.getElementById('perPageSelect').value = '10';
                    fetchResourcesPage(1);
                }

                async function fetchResourcesPage(targetPage = 1) {
                    currentResourcePage = targetPage;
                    const q       = document.getElementById('resourceSearchInput')?.value.trim() || '';
                    const grade   = document.getElementById('gradeFilterSelect')?.value || '';
                    const status  = document.getElementById('statusFilterSelect')?.value || '';
                    const sort    = document.getElementById('sortFilterSelect')?.value || 'newest';
                    const perPage = document.getElementById('perPageSelect')?.value || '10';

                    const params = new URLSearchParams();
                    if (q) params.set('q', q);
                    if (grade) params.set('grade', grade);
                    if (status) params.set('status', status);
                    if (sort && sort !== 'newest') params.set('sort', sort);
                    if (perPage && perPage !== '10') params.set('per_page', perPage);
                    if (targetPage > 1) params.set('page', String(targetPage));

                    const clearBtn = document.getElementById('clearResourcesFilterBtn');
                    if (clearBtn) {
                        const hasFilters = !!(q || grade || status || (sort && sort !== 'newest') || (perPage && perPage !== '10'));
                        clearBtn.style.display = hasFilters ? 'inline-flex' : 'none';
                    }

                    const browserQuery = params.toString();
                    window.history.replaceState({}, '', 'resources.php' + (browserQuery ? '?' + browserQuery : ''));

                    params.set('ajax', '1');
                    const tbody = document.getElementById('resourcesTableBody');
                    if (tbody) tbody.style.opacity = '0.55';

                    try {
                        const resp = await fetch('resources.php?' + params.toString(), {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        const data = await resp.json();
                        if (!data || !data.success) return;

                        window.RESOURCES_MAP = {};
                        (data.rows || []).forEach(item => {
                            window.RESOURCES_MAP[item.id] = item;
                        });

                        renderResourcesRows(data.rows || []);
                        renderResourcesFooter(data);
                    } catch (err) {
                        console.error('Resources pagination error:', err);
                    } finally {
                        if (tbody) tbody.style.opacity = '1';
                    }
                }

                function renderResourcesRows(rows) {
                    const tbody = document.getElementById('resourcesTableBody');
                    if (!tbody) return;

                    if (!rows.length) {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                    <i class="fa-solid fa-file-arrow-down" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                    <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No publications found</strong>
                                    <span style="font-size: 0.88rem;">Try clearing your search criteria or click "Upload New Resource" above to add downloadable content.</span>
                                </td>
                            </tr>`;
                        return;
                    }

                    tbody.innerHTML = rows.map(r => {
                        const thumbPath = r.thumbnail_path ? RES_BASE_URL + '/' + String(r.thumbnail_path).replace(/^\/+/, '') : '';
                        const thumbHtml = thumbPath
                            ? `<img src="${escapeResHtml(thumbPath)}" alt="" style="width: 44px; height: 56px; border-radius: 6px; object-fit: cover; border: 1px solid #e2e8f0; flex-shrink: 0;" onerror="this.style.display='none'">`
                            : `<div style="width: 44px; height: 56px; border-radius: 6px; background: #eff6ff; color: #1d4ed8; font-size: 18px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #bfdbfe;"><i class="fa-regular fa-file-pdf"></i></div>`;

                        const cleanDesc = stripResTags(r.description);
                        const descHtml = cleanDesc
                            ? `<span style="display: block; font-size: 0.78rem; color: #64748b; margin-top: 3px; line-height: 1.35;">${escapeResHtml(cleanDesc.substring(0, 85))}${cleanDesc.length > 85 ? '...' : ''}</span>`
                            : '';

                        const isPub = (r.status === 'published');
                        const statusHtml = isPub
                            ? `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e;"></span> Published</span>`
                            : `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #94a3b8;"></span> Draft</span>`;

                        const fileHtml = r.file_path
                            ? `<a href="${escapeResHtml(RES_BASE_URL + '/' + String(r.file_path).replace(/^\/+/, ''))}" target="_blank" download style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; text-decoration: none;" title="Download / View PDF File"><i class="fa-solid fa-download" style="font-size: 10px;"></i> ${escapeResHtml(r.file_size || 'PDF')}</a>`
                            : `<span style="color: #94a3b8; font-size: 0.78rem;">No file</span>`;

                        const issueDate = r.publish_date || formatMonthYear(r.created_at);

                        return `
                            <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                <td style="padding: 12px 16px; vertical-align: middle;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        ${thumbHtml}
                                        <div style="min-width: 0;">
                                            <a href="javascript:void(0)" onclick="editResourceDrawer(${Number(r.id)})" style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block; line-height: 1.35;">
                                                ${escapeResHtml(r.title)}
                                            </a>
                                            ${descHtml}
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                    <span style="display: inline-block; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #fef3c7; color: #92400e; border: 1px solid #fde68a;">
                                        ${escapeResHtml(r.grade_level || 'All Grades')}
                                    </span>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap; color: #475569; font-size: 0.82rem; font-weight: 500;">
                                    <i class="fa-regular fa-calendar" style="color: #94a3b8; margin-right: 4px;"></i>
                                    ${escapeResHtml(issueDate)}
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">${statusHtml}</td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">${fileHtml}</td>
                                <td style="padding: 12px 16px; vertical-align: middle; text-align: center; white-space: nowrap;">
                                    <div style="display: inline-flex; align-items: center; gap: 6px;">
                                        ${RES_CAN_EDIT ? `
                                        <button type="button" onclick="editResourceDrawer(${Number(r.id)})" style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;" title="Edit Resource">
                                            <i class="fa-regular fa-pen-to-square" style="font-size: 13px;"></i>
                                        </button>
                                        <form method="POST" action="handlers/resource-handler.php" style="margin: 0; display: inline;">
                                            <input type="hidden" name="csrf_token" value="${escapeResHtml(RES_CSRF)}">
                                            <input type="hidden" name="action" value="toggle_status">
                                            <input type="hidden" name="id" value="${Number(r.id)}">
                                            <button type="submit" style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: ${isPub ? '#16a34a' : '#94a3b8'}; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;" title="${isPub ? 'Unpublish to Draft' : 'Publish to Live Website'}">
                                                <i class="fa-solid ${isPub ? 'fa-toggle-on' : 'fa-toggle-off'}" style="font-size: 15px;"></i>
                                            </button>
                                        </form>` : ''}
                                        ${RES_CAN_DELETE ? `
                                        <form method="POST" action="handlers/resource-handler.php" style="margin: 0; display: inline;" onsubmit="return confirm('Permanently delete this downloadable resource?');">
                                            <input type="hidden" name="csrf_token" value="${escapeResHtml(RES_CSRF)}">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="${Number(r.id)}">
                                            <button type="submit" style="width: 32px; height: 32px; border-radius: 6px; background: #fff5f5; border: 1px solid #fed7d7; color: #e53e3e; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;" title="Delete Resource">
                                                <i class="fa-regular fa-trash-can" style="font-size: 13px;"></i>
                                            </button>
                                        </form>` : ''}
                                    </div>
                                </td>
                            </tr>`;
                    }).join('');
                }

                function renderResourcesFooter(data) {
                    const infoEl = document.getElementById('resourcesPaginationInfo');
                    const ctrlEl = document.getElementById('resourcesPaginationControls');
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
                            infoEl.innerHTML = `Showing <strong>${startNum}–${endNum}</strong> of <strong>${totFiltered}</strong> publications` +
                                (totFiltered < totCount ? ` (filtered from ${totCount} total)` : '');
                        } else {
                            infoEl.innerHTML = `Showing <strong>0</strong> of <strong>0</strong> publications` +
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
                        html += `<button type="button" onclick="fetchResourcesPage(${curPage - 1})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</button>`;
                    } else {
                        html += `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</span>`;
                    }

                    const startP = Math.max(1, curPage - 2);
                    const endP   = Math.min(totPages, curPage + 2);
                    for (let p = startP; p <= endP; p++) {
                        if (p === curPage) {
                            html += `<span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">${p}</span>`;
                        } else {
                            html += `<button type="button" onclick="fetchResourcesPage(${p})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;">${p}</button>`;
                        }
                    }

                    if (curPage < totPages) {
                        html += `<button type="button" onclick="fetchResourcesPage(${curPage + 1})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></button>`;
                    } else {
                        html += `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></span>`;
                    }
                    ctrlEl.innerHTML = html;
                }

                function openResourceDrawer() {
                    document.getElementById('drawerBadge').innerText = 'NEW PUBLICATION';
                    document.getElementById('drawerTitle').innerText = 'Upload Downloadable Resource';
                    document.getElementById('formAction').value = 'save';
                    document.getElementById('resourceId').value = '';
                    document.getElementById('resourceTitle').value = '';
                    document.getElementById('gradeSelect').value = 'All Grades';
                    document.getElementById('publishDateInput').value = '<?php echo date("F Y"); ?>';
                    document.getElementById('descriptionText').value = '';
                    document.getElementById('statusSelect').value = 'published';
                    document.getElementById('currentFileNotice').style.display = 'none';
                    document.getElementById('currentThumbNotice').style.display = 'none';
                    document.getElementById('submitBtnText').innerText = 'Publish Resource';

                    showDrawer();
                }

                function editResourceDrawer(idOrObj) {
                    const r = (typeof idOrObj === 'object' && idOrObj !== null) ? idOrObj : (window.RESOURCES_MAP[idOrObj] || {});
                    if (!r.id) return;
                    document.getElementById('drawerBadge').innerText = 'EDIT PUBLICATION #' + r.id;
                    document.getElementById('drawerTitle').innerText = 'Edit ' + r.title;
                    document.getElementById('formAction').value = 'save';
                    document.getElementById('resourceId').value = r.id;
                    document.getElementById('resourceTitle').value = r.title || '';
                    document.getElementById('gradeSelect').value = r.grade_level || 'All Grades';
                    document.getElementById('publishDateInput').value = r.publish_date || '';
                    document.getElementById('descriptionText').value = r.description || '';
                    document.getElementById('statusSelect').value = r.status || 'published';
                    
                    if (r.file_path) {
                        document.getElementById('currentFileNotice').style.display = 'block';
                    } else {
                        document.getElementById('currentFileNotice').style.display = 'none';
                    }

                    if (r.thumbnail_path) {
                        document.getElementById('currentThumbNotice').style.display = 'block';
                    } else {
                        document.getElementById('currentThumbNotice').style.display = 'none';
                    }
                    
                    document.getElementById('submitBtnText').innerText = 'Update Resource';

                    showDrawer();
                }

                function showDrawer() {
                    const overlay = document.getElementById('resourceDrawerOverlay');
                    const drawer = document.getElementById('resourceDrawer');
                    overlay.style.visibility = 'visible';
                    overlay.style.opacity = '1';
                    drawer.style.transform = 'translateX(0)';
                    document.body.style.overflow = 'hidden';
                }

                function closeResourceDrawer() {
                    const overlay = document.getElementById('resourceDrawerOverlay');
                    const drawer = document.getElementById('resourceDrawer');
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
                        closeResourceDrawer();
                    }
                });
            </script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

