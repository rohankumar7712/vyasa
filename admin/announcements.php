<?php
// ========================================================
// ADMIN ANNOUNCEMENTS & CIRCULARS MANAGEMENT
// Fully Database Integrated, Filterable, Slide-Over Drawer
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/includes/auth-guard.php';
require_once __DIR__ . '/includes/admin-pagination.php';

$admin_page_title = "Announcements";
$breadcrumb = "Announcements";
$active_admin_page = "announcements";

$pdo = get_db_connection();

// Filters & Search Parameters
$searchQuery   = trim($_GET['q'] ?? '');
$catFilter     = trim($_GET['category'] ?? '');
$statusFilter  = trim($_GET['status'] ?? '');
$typeFilter    = trim($_GET['type'] ?? '');
$sortFilter    = trim($_GET['sort'] ?? 'priority');
$perPageRaw    = (int)($_GET['per_page'] ?? 10);
$perPage       = in_array($perPageRaw, [5, 10, 15, 25, 50], true) ? $perPageRaw : 10;

$whereClause = "WHERE 1=1";
$params = [];

if (!empty($searchQuery)) {
    $whereClause .= " AND (title LIKE :q OR description LIKE :q OR category LIKE :q)";
    $params[':q'] = '%' . $searchQuery . '%';
}

if (!empty($catFilter)) {
    $whereClause .= " AND category = :cat";
    $params[':cat'] = $catFilter;
}

if (!empty($statusFilter)) {
    $whereClause .= " AND status = :status";
    $params[':status'] = $statusFilter;
}

if (!empty($typeFilter)) {
    $whereClause .= " AND display_type = :dt";
    $params[':dt'] = $typeFilter;
}

// Sorting logic
$orderBy = "priority ASC, created_at DESC";
if ($sortFilter === 'newest') {
    $orderBy = "created_at DESC";
} elseif ($sortFilter === 'oldest') {
    $orderBy = "created_at ASC";
} elseif ($sortFilter === 'title_asc') {
    $orderBy = "title ASC";
}

// Fetch Filtered Announcements (Server-Side Paginated)
$pag = admin_paginate_sql($pdo, "SELECT *", "FROM announcements $whereClause", $orderBy, $params, $perPage);
$announcements = $pag['rows'];

// Overall Dashboard Metric Counts (Single Query)
$metrics = $pdo->query("SELECT COUNT(*) AS total, SUM(status = 'published') AS published, SUM(status = 'draft') AS drafts FROM announcements")->fetch(PDO::FETCH_ASSOC);
$totalCount     = (int)($metrics['total'] ?? 0);
$publishedCount = (int)($metrics['published'] ?? 0);
$draftCount     = (int)($metrics['drafts'] ?? 0);

// Client-Side AJAX Pagination JSON Endpoint
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success'         => true,
        'rows'            => $announcements,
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

// Unique categories for filter dropdown
$categories = ['All', 'CBSE', 'Cambridge', 'PU College', 'Events', 'General'];

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 24px;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Announcements</h1>
                            <i class="fa-solid fa-bullhorn title-icon"></i>
                        </div>
                        <div class="page-stats-subtitle">
                            <span><?php echo $totalCount; ?> Announcements</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-green" style="color: #16a34a;"><?php echo $publishedCount; ?> Published</span>
                            <span class="dot-separator">•</span>
                            <span style="color: #64748b;"><?php echo $draftCount; ?> Drafts</span>
                        </div>
                    </div>
                    
                    <div class="header-actions">
                        <?php if (admin_can('announcements', 'create')): ?>
                        <button onclick="openAnnouncementDrawer()" type="button" 
                                style="height: 40px; padding: 0 18px; background: #002b7f; border: 1px solid #002b7f; border-radius: 8px; color: #ffffff; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-sizing: border-box; box-shadow: 0 2px 4px rgba(0,43,127,0.15); transition: all 0.2s;">
                            <i class="fa-solid fa-plus"></i> Create Announcement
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

            <!-- Main Announcements Card (Flush 100% width, perfectly aligned with header) -->
            <section class="card" style="padding: 0; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; margin: 0; width: 100%; box-sizing: border-box; background: #ffffff;">
                
                <!-- Filters Toolbar (Server + Client-Side Live Filtering) -->
                <div style="padding: 16px 20px; background: #ffffff; border-bottom: 1px solid #e2e8f0;">
                    <form id="announcementsFilterForm" method="GET" action="announcements.php" onsubmit="event.preventDefault(); fetchAnnouncementsPage(1);" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; margin: 0;">
                        
                        <!-- Search Box -->
                        <div style="position: relative; flex: 1; min-width: 240px; max-width: 360px;">
                            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.85rem; pointer-events: none;"></i>
                            <input type="text" id="announcementSearchInput" name="q" value="<?php echo e($searchQuery); ?>" placeholder="Search announcements by title, keyword..." 
                                   oninput="handleAnnouncementSearchInput()"
                                   style="width: 100%; height: 40px; padding: 0 14px 0 38px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #1e293b; outline: none; background: #ffffff; box-sizing: border-box; transition: border-color 0.2s;"
                                   onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                        </div>

                        <!-- Dropdown Filters Group -->
                        <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                            <!-- Category Filter -->
                            <select id="catFilterSelect" name="category" onchange="fetchAnnouncementsPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo e($cat); ?>" <?php echo $catFilter === $cat ? 'selected' : ''; ?>>
                                        <?php echo e($cat); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <!-- Status Filter -->
                            <select id="statusFilterSelect" name="status" onchange="fetchAnnouncementsPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="">All Statuses</option>
                                <option value="published" <?php echo $statusFilter === 'published' ? 'selected' : ''; ?>>Published</option>
                                <option value="draft" <?php echo $statusFilter === 'draft' ? 'selected' : ''; ?>>Drafts</option>
                            </select>

                            <!-- Display Type Filter -->
                            <select id="typeFilterSelect" name="type" onchange="fetchAnnouncementsPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="">All Display Types</option>
                                <option value="circular" <?php echo $typeFilter === 'circular' ? 'selected' : ''; ?>>Circular</option>
                                <option value="floating" <?php echo $typeFilter === 'floating' ? 'selected' : ''; ?>>Floating Badge</option>
                                <option value="banner" <?php echo $typeFilter === 'banner' ? 'selected' : ''; ?>>Header Banner</option>
                                <option value="popup" <?php echo $typeFilter === 'popup' ? 'selected' : ''; ?>>Modal Popup</option>
                            </select>

                            <!-- Sort Filter -->
                            <select id="sortFilterSelect" name="sort" onchange="fetchAnnouncementsPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="priority" <?php echo $sortFilter === 'priority' ? 'selected' : ''; ?>>Priority Order</option>
                                <option value="newest" <?php echo $sortFilter === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="oldest" <?php echo $sortFilter === 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
                                <option value="title_asc" <?php echo $sortFilter === 'title_asc' ? 'selected' : ''; ?>>Title (A-Z)</option>
                            </select>

                            <!-- Rows Per Page -->
                            <select id="perPageSelect" name="per_page" onchange="fetchAnnouncementsPage(1)" title="Rows per page"
                                    style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <?php foreach ([5, 10, 15, 25, 50] as $ppOpt): ?>
                                    <option value="<?php echo $ppOpt; ?>" <?php echo $perPage === $ppOpt ? 'selected' : ''; ?>>
                                        <?php echo $ppOpt; ?> / page
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button type="button" id="clearAnnouncementsFilterBtn" onclick="resetAnnouncementFilters()"
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #475569; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: <?php echo (!empty($searchQuery) || !empty($catFilter) || !empty($statusFilter) || !empty($typeFilter) || $sortFilter !== 'priority' || $perPage !== 10) ? 'inline-flex' : 'none'; ?>; align-items: center; gap: 6px; box-sizing: border-box;">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Table Area (Optimized to guarantee full visibility without horizontal scroll on desktop) -->
                <div class="announcements-table-container" style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <style>
                        .announcements-table-container::-webkit-scrollbar {
                            height: 6px;
                        }
                        .announcements-table-container::-webkit-scrollbar-track {
                            background: #f8fafc;
                        }
                        .announcements-table-container::-webkit-scrollbar-thumb {
                            background: #cbd5e1;
                            border-radius: 4px;
                        }
                        .announcements-table-container::-webkit-scrollbar-thumb:hover {
                            background: #94a3b8;
                        }
                    </style>
                    <table style="width: 100%; min-width: 900px; border-collapse: collapse; text-align: left; margin: 0;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 34%;">ANNOUNCEMENT & DETAILS</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 14%;">CATEGORY</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 18%;">ATTACHMENT / LINK</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 10%;">DISPLAY TYPE</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 10%;">STATUS</th>
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 14%; text-align: center;">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="announcementsTableBody">
                            <?php if (empty($announcements)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                        <i class="fa-solid fa-bullhorn" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                        <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No announcements found</strong>
                                        <span style="font-size: 0.88rem;">Try clearing your search criteria or click "Create Announcement" above.</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($announcements as $a): ?>
                                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                        <!-- Announcement & Details -->
                                        <td style="padding: 12px 16px; vertical-align: middle;">
                                            <div style="display: flex; align-items: center; gap: 12px;">
                                                <div style="width: 38px; height: 38px; border-radius: 8px; background: #eff6ff; color: #1d4ed8; font-size: 16px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #bfdbfe;">
                                                    <i class="fa-solid fa-bullhorn"></i>
                                                </div>
                                                <div style="min-width: 0;">
                                                    <a href="javascript:void(0)" onclick="editAnnouncementDrawer(<?php echo (int)$a['id']; ?>)" 
                                                       style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block; line-height: 1.35;">
                                                        <?php echo e($a['title']); ?>
                                                    </a>
                                                    <?php if (!empty($a['description'])): ?>
                                                        <span style="display: block; font-size: 0.78rem; color: #64748b; margin-top: 2px; line-height: 1.35;">
                                                            <?php echo e(substr(strip_tags($a['description']), 0, 75)); ?><?php echo strlen(strip_tags($a['description'])) > 75 ? '...' : ''; ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Category -->
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                            <span style="display: inline-block; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;">
                                                <?php echo e($a['category'] ?? 'General'); ?>
                                            </span>
                                        </td>

                                        <!-- Attachment / Link -->
                                        <td style="padding: 12px 14px; vertical-align: middle;">
                                            <?php if (!empty($a['file_path'])): ?>
                                                <a href="<?php echo BASE_URL . '/' . e($a['file_path']); ?>" target="_blank" 
                                                   style="display: inline-flex; align-items: center; gap: 6px; padding: 3px 8px; border-radius: 6px; font-size: 0.76rem; font-weight: 600; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; text-decoration: none;"
                                                   title="Download Attached Document">
                                                    <i class="fa-solid fa-file-pdf"></i> Download PDF
                                                </a>
                                            <?php elseif (!empty($a['button_url'])): ?>
                                                <a href="<?php echo e($a['button_url']); ?>" target="_blank" 
                                                   style="display: inline-flex; align-items: center; gap: 6px; padding: 3px 8px; border-radius: 6px; font-size: 0.76rem; font-weight: 600; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; text-decoration: none;"
                                                   title="<?php echo e($a['button_text'] ?: 'Visit Link'); ?>">
                                                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 11px;"></i> <?php echo e($a['button_text'] ?: 'Action Link'); ?>
                                                </a>
                                            <?php else: ?>
                                                <span style="color: #94a3b8; font-size: 0.78rem; font-style: italic;">None</span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Display Type -->
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                            <?php if ($a['display_type'] === 'floating'): ?>
                                                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 9px; border-radius: 6px; font-size: 0.74rem; font-weight: 600; background: #fef3c7; color: #92400e; border: 1px solid #fde68a;">
                                                    <i class="fa-solid fa-window-restore" style="font-size: 11px;"></i> Floating Popup
                                                </span>
                                                <span style="display: block; font-size: 0.72rem; color: #78350f; margin-top: 2px;">
                                                    <i class="fa-solid fa-location-arrow" style="font-size: 9px;"></i> <?php echo e($a['position'] ?: 'bottom-right'); ?>
                                                </span>
                                            <?php elseif ($a['display_type'] === 'banner'): ?>
                                                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 9px; border-radius: 6px; font-size: 0.74rem; font-weight: 600; background: #f3e8ff; color: #7e22ce; border: 1px solid #e9d5ff;">
                                                    <i class="fa-solid fa-bullhorn" style="font-size: 11px;"></i> Header Banner
                                                </span>
                                            <?php elseif ($a['display_type'] === 'popup'): ?>
                                                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 9px; border-radius: 6px; font-size: 0.74rem; font-weight: 600; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">
                                                    <i class="fa-solid fa-layer-group" style="font-size: 11px;"></i> Modal Popup
                                                </span>
                                            <?php else: ?>
                                                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 9px; border-radius: 6px; font-size: 0.74rem; font-weight: 600; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;">
                                                    <i class="fa-regular fa-file-lines" style="font-size: 11px;"></i> Circular Notice
                                                </span>
                                            <?php endif; ?>

                                            <?php if (!empty($a['start_date']) || !empty($a['end_date'])): ?>
                                                <span style="display: block; font-size: 0.7rem; color: #94a3b8; margin-top: 3px;">
                                                    <?php echo !empty($a['start_date']) ? date('d M', strtotime($a['start_date'])) : 'Any'; ?> - 
                                                    <?php echo !empty($a['end_date']) ? date('d M Y', strtotime($a['end_date'])) : 'Ongoing'; ?>
                                                </span>
                                            <?php endif; ?>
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
                                                <?php if (admin_can('announcements', 'edit')): ?>
                                                <!-- Edit Drawer Button -->
                                                <button type="button" onclick="editAnnouncementDrawer(<?php echo (int)$a['id']; ?>)" 
                                                        style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                        title="Edit Circular">
                                                    <i class="fa-regular fa-pen-to-square" style="font-size: 13px;"></i>
                                                </button>

                                                <!-- Toggle Status -->
                                                <form method="POST" action="handlers/announcement-handler.php" style="margin: 0; display: inline;">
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

                                                <?php if (admin_can('announcements', 'delete')): ?>
                                                <!-- Delete -->
                                                <form method="POST" action="handlers/announcement-handler.php" style="margin: 0; display: inline;" onsubmit="return confirm('Permanently delete this circular notice?');">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $a['id']; ?>">
                                                    <button type="submit" 
                                                            style="width: 32px; height: 32px; border-radius: 6px; background: #fff5f5; border: 1px solid #fed7d7; color: #e53e3e; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                            title="Delete Notice">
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
                    $annCurPage     = (int)$pag['page'];
                    $annTotPages    = (int)$pag['total_pages'];
                    $annTotFiltered = (int)$pag['total_filtered'];
                    $annStartNum    = $annTotFiltered > 0 ? $pag['offset'] + 1 : 0;
                    $annEndNum      = $annTotFiltered > 0 ? $pag['offset'] + count($announcements) : 0;
                ?>
                <div id="announcementsPaginationFooter" class="table-footer" style="padding: 16px 20px; background: #ffffff; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
                    <div id="announcementsPaginationInfo" style="font-size: 0.85rem; color: #64748b;">
                        <?php if ($annTotFiltered > 0): ?>
                            Showing <strong><?php echo $annStartNum; ?>–<?php echo $annEndNum; ?></strong> of <strong><?php echo $annTotFiltered; ?></strong> notices
                        <?php else: ?>
                            Showing <strong>0</strong> of <strong>0</strong> notices
                        <?php endif; ?>
                        <?php if ($annTotFiltered < $totalCount): ?>
                            (filtered from <?php echo $totalCount; ?> total)
                        <?php endif; ?>
                    </div>

                    <div id="announcementsPaginationControls" style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                        <?php if ($annTotPages > 1): ?>
                            <?php if ($annCurPage > 1): ?>
                                <a href="<?php echo e(admin_pagination_url($annCurPage - 1)); ?>" onclick="event.preventDefault(); fetchAnnouncementsPage(<?php echo $annCurPage - 1; ?>);"
                                   style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </a>
                            <?php else: ?>
                                <span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </span>
                            <?php endif; ?>

                            <?php for ($p = max(1, $annCurPage - 2); $p <= min($annTotPages, $annCurPage + 2); $p++): ?>
                                <?php if ($p === $annCurPage): ?>
                                    <span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">
                                        <?php echo $p; ?>
                                    </span>
                                <?php else: ?>
                                    <a href="<?php echo e(admin_pagination_url($p)); ?>" onclick="event.preventDefault(); fetchAnnouncementsPage(<?php echo $p; ?>);"
                                       style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                        <?php echo $p; ?>
                                    </a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($annCurPage < $annTotPages): ?>
                                <a href="<?php echo e(admin_pagination_url($annCurPage + 1)); ?>" onclick="event.preventDefault(); fetchAnnouncementsPage(<?php echo $annCurPage + 1; ?>);"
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
            <!-- SLIDE-OVER DRAWER (RIGHT TO LEFT) FOR ANNOUNCEMENTS     -->
            <!-- ======================================================== -->
            <div id="announcementDrawerOverlay" onclick="closeAnnouncementDrawer()" 
                 style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); z-index: 1050; opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease; backdrop-filter: blur(2px);">
            </div>

            <div id="announcementDrawer" 
                 style="position: fixed; top: 0; right: 0; bottom: 0; width: 100%; max-width: 580px; background: #ffffff; z-index: 1051; box-shadow: -8px 0 32px rgba(0,0,0,0.15); transform: translateX(100%); transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column; box-sizing: border-box;">
                
                <!-- Drawer Header -->
                <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; background: #f8fafc; flex-shrink: 0;">
                    <div>
                        <span id="drawerBadge" style="display: inline-block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 2px 8px; border-radius: 4px; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; margin-bottom: 4px;">
                            NEW ANNOUNCEMENT
                        </span>
                        <h2 id="drawerTitle" style="margin: 0; font-size: 1.15rem; color: #0f172a; font-weight: 700; line-height: 1.3;">
                            Create Circular Announcement
                        </h2>
                    </div>
                    <button type="button" onclick="closeAnnouncementDrawer()" 
                            style="width: 36px; height: 36px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #64748b; font-size: 16px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s;"
                            aria-label="Close drawer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <!-- Drawer Form Body -->
                <form id="announcementForm" method="POST" action="handlers/announcement-handler.php" enctype="multipart/form-data" style="display: flex; flex-direction: column; flex: 1; overflow: hidden; margin: 0;">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" id="formAction" value="save">
                    <input type="hidden" name="id" id="announcementId" value="">

                    <div style="padding: 24px; overflow-y: auto; flex: 1; display: flex; flex-direction: column; gap: 18px;">
                        
                        <!-- Title -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Circular Title <span style="color: #ef4444;">*</span>
                            </label>
                            <input type="text" name="title" id="announcementTitle" required placeholder="e.g. Mid-Term Examination Schedule & Date Sheet" 
                                   style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box; transition: border-color 0.2s;"
                                   onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                        </div>

                        <!-- Category & Display Type -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Category
                                </label>
                                <select name="category" id="categorySelect" 
                                        style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; background: #ffffff; cursor: pointer; box-sizing: border-box;">
                                    <option value="All">All Portals / General</option>
                                    <option value="Primary">Primary School</option>
                                    <option value="Middle">Middle School</option>
                                    <option value="High">High School</option>
                                    <option value="CBSE">CBSE Board</option>
                                    <option value="Cambridge">Cambridge International</option>
                                    <option value="PU College">PU College</option>
                                    <option value="Events">Events & Sports</option>
                                    <option value="General">General Administrative</option>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Display Format
                                </label>
                                <select name="display_type" id="displayTypeSelect" 
                                        style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; background: #ffffff; cursor: pointer; box-sizing: border-box;">
                                    <option value="floating">Floating Popup Widget (Website Corner)</option>
                                    <option value="circular">Standard Circular (PDF / Notice)</option>
                                    <option value="banner">Header Alert Banner</option>
                                    <option value="popup">Modal Popup</option>
                                </select>
                            </div>
                        </div>

                        <!-- Floating Widget Position & Priority -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Widget Screen Position
                                </label>
                                <select name="position" id="positionSelect" 
                                        style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; background: #ffffff; cursor: pointer; box-sizing: border-box;">
                                    <option value="bottom-right">Bottom-Right Corner (Recommended)</option>
                                    <option value="bottom-left">Bottom-Left Corner</option>
                                    <option value="top-right">Top-Right Corner</option>
                                    <option value="top-left">Top-Left Corner</option>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Priority Order (1 = Highest)
                                </label>
                                <input type="number" name="priority" id="priorityInput" value="1" min="1" max="99" 
                                       style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box;">
                            </div>
                        </div>

                        <!-- Schedule Dates (Start Date & End Date) -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Start Date (Optional)
                                </label>
                                <input type="date" name="start_date" id="startDateInput" 
                                       style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    End Date / Expiry (Optional)
                                </label>
                                <input type="date" name="end_date" id="endDateInput" 
                                       style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box;">
                            </div>
                        </div>

                        <!-- Description / Content -->
                        <!-- Short Summary & Full Details -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Short Summary / Card Brief
                            </label>
                            <textarea name="description" id="descriptionText" rows="2" placeholder="Brief summary displayed directly on the card (e.g. Target: Grades 10 & 12)..." 
                                      style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; font-family: inherit; line-height: 1.5; outline: none; box-sizing: border-box; resize: vertical;"
                                      onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'"></textarea>
                        </div>

                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Full Announcement Details / Body <span style="font-weight: 400; color: #0284c7;">(Shown when visitor clicks "Read Full Announcement")</span>
                            </label>
                            <textarea name="full_details" id="fullDetailsText" rows="6" placeholder="Enter complete notice details, guidelines, instructions, timing breakdown, or full text here..." 
                                      style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; font-family: inherit; line-height: 1.5; outline: none; box-sizing: border-box; resize: vertical;"
                                      onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'"></textarea>
                        </div>

                        <!-- Button Text & URL -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Action Button Label (Optional)
                                </label>
                                <input type="text" name="button_text" id="buttonTextInput" placeholder="e.g. Explore Summer Camp / Apply Now" 
                                       style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Button Destination URL
                                </label>
                                <input type="text" name="button_url" id="buttonUrlInput" placeholder="e.g. admissions.php or https://..." 
                                       style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box;">
                            </div>
                        </div>

                        <!-- Publishing Status -->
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

                        <!-- Circular PDF Document Upload -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Attach PDF / Word Circular (Optional)
                            </label>
                            <input type="file" name="circular_file" accept=".pdf,.doc,.docx" 
                                   style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.82rem; background: #ffffff; box-sizing: border-box;">
                            <span id="currentAttachmentNotice" style="display: none; font-size: 0.74rem; color: #2563eb; margin-top: 4px;">
                                Current attachment present on server. Upload a new file to replace it.
                            </span>
                        </div>

                    </div>

                    <!-- Drawer Footer Actions -->
                    <div style="padding: 16px 24px; border-top: 1px solid #e2e8f0; background: #f8fafc; display: flex; align-items: center; justify-content: flex-end; gap: 12px; flex-shrink: 0;">
                        <button type="button" onclick="closeAnnouncementDrawer()" 
                                style="height: 40px; padding: 0 16px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #475569; font-size: 0.85rem; font-weight: 600; cursor: pointer;">
                            Cancel
                        </button>
                        <button type="submit" id="submitBtn" 
                                style="height: 40px; padding: 0 20px; border: 1px solid #002b7f; border-radius: 8px; background: #002b7f; color: #ffffff; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 4px rgba(0,43,127,0.15);">
                            <i class="fa-solid fa-paper-plane"></i> <span id="submitBtnText">Publish Announcement</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Drawer & Hybrid Server+Client Pagination Scripts -->
            <script>
                const ANN_BASE_URL   = <?php echo json_encode(BASE_URL); ?>;
                const ANN_CSRF       = <?php echo json_encode(csrf_token()); ?>;
                const ANN_CAN_EDIT   = <?php echo admin_can('announcements', 'edit') ? 'true' : 'false'; ?>;
                const ANN_CAN_DELETE = <?php echo admin_can('announcements', 'delete') ? 'true' : 'false'; ?>;
                window.ANNOUNCEMENTS_MAP = {};
                (<?php echo json_encode($announcements, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>).forEach(item => {
                    window.ANNOUNCEMENTS_MAP[item.id] = item;
                });

                let announcementSearchTimer = null;
                let currentAnnouncementPage = <?php echo (int)$pag['page']; ?>;

                function escapeAnnHtml(str) {
                    if (str === null || str === undefined) return '';
                    const div = document.createElement('div');
                    div.textContent = String(str);
                    return div.innerHTML;
                }

                function stripAnnTags(html) {
                    const tmp = document.createElement('div');
                    tmp.innerHTML = html || '';
                    return (tmp.textContent || tmp.innerText || '').trim();
                }

                function formatShortDate(dateStr, includeYear) {
                    if (!dateStr) return '';
                    const d = new Date(dateStr.replace(' ', 'T'));
                    if (isNaN(d.getTime())) return dateStr;
                    return d.toLocaleDateString('en-GB', includeYear ? { day: '2-digit', month: 'short', year: 'numeric' } : { day: '2-digit', month: 'short' });
                }

                function handleAnnouncementSearchInput() {
                    if (announcementSearchTimer) clearTimeout(announcementSearchTimer);
                    announcementSearchTimer = setTimeout(() => {
                        fetchAnnouncementsPage(1);
                    }, 260);
                }

                function resetAnnouncementFilters() {
                    document.getElementById('announcementSearchInput').value = '';
                    document.getElementById('catFilterSelect').value = '';
                    document.getElementById('statusFilterSelect').value = '';
                    document.getElementById('typeFilterSelect').value = '';
                    document.getElementById('sortFilterSelect').value = 'priority';
                    document.getElementById('perPageSelect').value = '10';
                    fetchAnnouncementsPage(1);
                }

                async function fetchAnnouncementsPage(targetPage = 1) {
                    currentAnnouncementPage = targetPage;
                    const q       = document.getElementById('announcementSearchInput')?.value.trim() || '';
                    const cat     = document.getElementById('catFilterSelect')?.value || '';
                    const status  = document.getElementById('statusFilterSelect')?.value || '';
                    const type    = document.getElementById('typeFilterSelect')?.value || '';
                    const sort    = document.getElementById('sortFilterSelect')?.value || 'priority';
                    const perPage = document.getElementById('perPageSelect')?.value || '10';

                    const params = new URLSearchParams();
                    if (q) params.set('q', q);
                    if (cat) params.set('category', cat);
                    if (status) params.set('status', status);
                    if (type) params.set('type', type);
                    if (sort && sort !== 'priority') params.set('sort', sort);
                    if (perPage && perPage !== '10') params.set('per_page', perPage);
                    if (targetPage > 1) params.set('page', String(targetPage));

                    const clearBtn = document.getElementById('clearAnnouncementsFilterBtn');
                    if (clearBtn) {
                        const hasFilters = !!(q || cat || status || type || (sort && sort !== 'priority') || (perPage && perPage !== '10'));
                        clearBtn.style.display = hasFilters ? 'inline-flex' : 'none';
                    }

                    const browserQuery = params.toString();
                    window.history.replaceState({}, '', 'announcements.php' + (browserQuery ? '?' + browserQuery : ''));

                    params.set('ajax', '1');
                    const tbody = document.getElementById('announcementsTableBody');
                    if (tbody) tbody.style.opacity = '0.55';

                    try {
                        const resp = await fetch('announcements.php?' + params.toString(), {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        const data = await resp.json();
                        if (!data || !data.success) return;

                        window.ANNOUNCEMENTS_MAP = {};
                        (data.rows || []).forEach(item => {
                            window.ANNOUNCEMENTS_MAP[item.id] = item;
                        });

                        renderAnnouncementsRows(data.rows || []);
                        renderAnnouncementsFooter(data);
                    } catch (err) {
                        console.error('Announcements pagination error:', err);
                    } finally {
                        if (tbody) tbody.style.opacity = '1';
                    }
                }

                function renderAnnouncementsRows(rows) {
                    const tbody = document.getElementById('announcementsTableBody');
                    if (!tbody) return;

                    if (!rows.length) {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                    <i class="fa-solid fa-bullhorn" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                    <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No announcements found</strong>
                                    <span style="font-size: 0.88rem;">Try clearing your search criteria or click "Create Announcement" above.</span>
                                </td>
                            </tr>`;
                        return;
                    }

                    tbody.innerHTML = rows.map(a => {
                        const cleanDesc = stripAnnTags(a.description);
                        const descHtml = cleanDesc
                            ? `<span style="display: block; font-size: 0.78rem; color: #64748b; margin-top: 2px; line-height: 1.35;">${escapeAnnHtml(cleanDesc.substring(0, 75))}${cleanDesc.length > 75 ? '...' : ''}</span>`
                            : '';

                        let attachHtml = `<span style="color: #94a3b8; font-size: 0.78rem; font-style: italic;">None</span>`;
                        if (a.file_path) {
                            attachHtml = `<a href="${escapeAnnHtml(ANN_BASE_URL + '/' + String(a.file_path).replace(/^\/+/, ''))}" target="_blank" style="display: inline-flex; align-items: center; gap: 6px; padding: 3px 8px; border-radius: 6px; font-size: 0.76rem; font-weight: 600; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; text-decoration: none;" title="Download Attached Document"><i class="fa-solid fa-file-pdf"></i> Download PDF</a>`;
                        } else if (a.button_url) {
                            attachHtml = `<a href="${escapeAnnHtml(a.button_url)}" target="_blank" style="display: inline-flex; align-items: center; gap: 6px; padding: 3px 8px; border-radius: 6px; font-size: 0.76rem; font-weight: 600; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; text-decoration: none;" title="${escapeAnnHtml(a.button_text || 'Visit Link')}"><i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 11px;"></i> ${escapeAnnHtml(a.button_text || 'Action Link')}</a>`;
                        }

                        let displayHtml = '';
                        if (a.display_type === 'floating') {
                            displayHtml = `<span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 9px; border-radius: 6px; font-size: 0.74rem; font-weight: 600; background: #fef3c7; color: #92400e; border: 1px solid #fde68a;"><i class="fa-solid fa-window-restore" style="font-size: 11px;"></i> Floating Popup</span><span style="display: block; font-size: 0.72rem; color: #78350f; margin-top: 2px;"><i class="fa-solid fa-location-arrow" style="font-size: 9px;"></i> ${escapeAnnHtml(a.position || 'bottom-right')}</span>`;
                        } else if (a.display_type === 'banner') {
                            displayHtml = `<span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 9px; border-radius: 6px; font-size: 0.74rem; font-weight: 600; background: #f3e8ff; color: #7e22ce; border: 1px solid #e9d5ff;"><i class="fa-solid fa-bullhorn" style="font-size: 11px;"></i> Header Banner</span>`;
                        } else if (a.display_type === 'popup') {
                            displayHtml = `<span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 9px; border-radius: 6px; font-size: 0.74rem; font-weight: 600; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;"><i class="fa-solid fa-layer-group" style="font-size: 11px;"></i> Modal Popup</span>`;
                        } else {
                            displayHtml = `<span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 9px; border-radius: 6px; font-size: 0.74rem; font-weight: 600; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;"><i class="fa-regular fa-file-lines" style="font-size: 11px;"></i> Circular Notice</span>`;
                        }

                        if (a.start_date || a.end_date) {
                            const sd = a.start_date ? formatShortDate(a.start_date, false) : 'Any';
                            const ed = a.end_date ? formatShortDate(a.end_date, true) : 'Ongoing';
                            displayHtml += `<span style="display: block; font-size: 0.7rem; color: #94a3b8; margin-top: 3px;">${escapeAnnHtml(sd)} - ${escapeAnnHtml(ed)}</span>`;
                        }

                        const isPub = (a.status === 'published');
                        const statusHtml = isPub
                            ? `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e;"></span> Published</span>`
                            : `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #94a3b8;"></span> Draft</span>`;

                        return `
                            <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                <td style="padding: 12px 16px; vertical-align: middle;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 38px; height: 38px; border-radius: 8px; background: #eff6ff; color: #1d4ed8; font-size: 16px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #bfdbfe;">
                                            <i class="fa-solid fa-bullhorn"></i>
                                        </div>
                                        <div style="min-width: 0;">
                                            <a href="javascript:void(0)" onclick="editAnnouncementDrawer(${Number(a.id)})" style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block; line-height: 1.35;">
                                                ${escapeAnnHtml(a.title)}
                                            </a>
                                            ${descHtml}
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                    <span style="display: inline-block; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;">
                                        ${escapeAnnHtml(a.category || 'General')}
                                    </span>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle;">${attachHtml}</td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">${displayHtml}</td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">${statusHtml}</td>
                                <td style="padding: 12px 16px; vertical-align: middle; text-align: center; white-space: nowrap;">
                                    <div style="display: inline-flex; align-items: center; gap: 6px;">
                                        ${ANN_CAN_EDIT ? `
                                        <button type="button" onclick="editAnnouncementDrawer(${Number(a.id)})" style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;" title="Edit Circular">
                                            <i class="fa-regular fa-pen-to-square" style="font-size: 13px;"></i>
                                        </button>
                                        <form method="POST" action="handlers/announcement-handler.php" style="margin: 0; display: inline;">
                                            <input type="hidden" name="csrf_token" value="${escapeAnnHtml(ANN_CSRF)}">
                                            <input type="hidden" name="action" value="toggle_status">
                                            <input type="hidden" name="id" value="${Number(a.id)}">
                                            <button type="submit" style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: ${isPub ? '#16a34a' : '#94a3b8'}; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;" title="${isPub ? 'Unpublish to Draft' : 'Publish to Live Site'}">
                                                <i class="fa-solid ${isPub ? 'fa-toggle-on' : 'fa-toggle-off'}" style="font-size: 15px;"></i>
                                            </button>
                                        </form>` : ''}
                                        ${ANN_CAN_DELETE ? `
                                        <form method="POST" action="handlers/announcement-handler.php" style="margin: 0; display: inline;" onsubmit="return confirm('Permanently delete this circular notice?');">
                                            <input type="hidden" name="csrf_token" value="${escapeAnnHtml(ANN_CSRF)}">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="${Number(a.id)}">
                                            <button type="submit" style="width: 32px; height: 32px; border-radius: 6px; background: #fff5f5; border: 1px solid #fed7d7; color: #e53e3e; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;" title="Delete Notice">
                                                <i class="fa-regular fa-trash-can" style="font-size: 13px;"></i>
                                            </button>
                                        </form>` : ''}
                                    </div>
                                </td>
                            </tr>`;
                    }).join('');
                }

                function renderAnnouncementsFooter(data) {
                    const infoEl = document.getElementById('announcementsPaginationInfo');
                    const ctrlEl = document.getElementById('announcementsPaginationControls');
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
                            infoEl.innerHTML = `Showing <strong>${startNum}–${endNum}</strong> of <strong>${totFiltered}</strong> notices` +
                                (totFiltered < totCount ? ` (filtered from ${totCount} total)` : '');
                        } else {
                            infoEl.innerHTML = `Showing <strong>0</strong> of <strong>0</strong> notices` +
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
                        html += `<button type="button" onclick="fetchAnnouncementsPage(${curPage - 1})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</button>`;
                    } else {
                        html += `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</span>`;
                    }

                    const startP = Math.max(1, curPage - 2);
                    const endP   = Math.min(totPages, curPage + 2);
                    for (let p = startP; p <= endP; p++) {
                        if (p === curPage) {
                            html += `<span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">${p}</span>`;
                        } else {
                            html += `<button type="button" onclick="fetchAnnouncementsPage(${p})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;">${p}</button>`;
                        }
                    }

                    if (curPage < totPages) {
                        html += `<button type="button" onclick="fetchAnnouncementsPage(${curPage + 1})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></button>`;
                    } else {
                        html += `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></span>`;
                    }
                    ctrlEl.innerHTML = html;
                }

                function openAnnouncementDrawer() {
                    document.getElementById('drawerBadge').innerText = 'NEW ANNOUNCEMENT';
                    document.getElementById('drawerTitle').innerText = 'Create Announcement / Floating Popup';
                    document.getElementById('formAction').value = 'save';
                    document.getElementById('announcementId').value = '';
                    document.getElementById('announcementTitle').value = '';
                    document.getElementById('categorySelect').value = 'General';
                    document.getElementById('displayTypeSelect').value = 'floating';
                    document.getElementById('positionSelect').value = 'bottom-right';
                    document.getElementById('startDateInput').value = '';
                    document.getElementById('endDateInput').value = '';
                    document.getElementById('descriptionText').value = '';
                    document.getElementById('fullDetailsText').value = '';
                    document.getElementById('buttonTextInput').value = '';
                    document.getElementById('buttonUrlInput').value = '';
                    document.getElementById('priorityInput').value = '1';
                    document.getElementById('statusSelect').value = 'published';
                    document.getElementById('currentAttachmentNotice').style.display = 'none';
                    document.getElementById('submitBtnText').innerText = 'Publish Announcement';

                    showDrawer();
                }

                function editAnnouncementDrawer(idOrObj) {
                    const a = (typeof idOrObj === 'object' && idOrObj !== null) ? idOrObj : (window.ANNOUNCEMENTS_MAP[idOrObj] || {});
                    if (!a.id) return;
                    const isFloating = (a.display_type === 'floating');
                    document.getElementById('drawerBadge').innerText = (isFloating ? 'EDIT FLOATING POPUP #' : 'EDIT ANNOUNCEMENT #') + a.id;
                    document.getElementById('drawerTitle').innerText = 'Edit ' + a.title;
                    document.getElementById('formAction').value = 'save';
                    document.getElementById('announcementId').value = a.id;
                    document.getElementById('announcementTitle').value = a.title || '';
                    document.getElementById('categorySelect').value = a.category || 'General';
                    document.getElementById('displayTypeSelect').value = a.display_type || 'floating';
                    document.getElementById('positionSelect').value = a.position || 'bottom-right';
                    document.getElementById('startDateInput').value = a.start_date || '';
                    document.getElementById('endDateInput').value = a.end_date || '';
                    document.getElementById('descriptionText').value = a.description || '';
                    document.getElementById('fullDetailsText').value = a.full_details || '';
                    document.getElementById('buttonTextInput').value = a.button_text || '';
                    document.getElementById('buttonUrlInput').value = a.button_url || '';
                    document.getElementById('priorityInput').value = a.priority || '1';
                    document.getElementById('statusSelect').value = a.status || 'published';
                    
                    if (a.file_path) {
                        document.getElementById('currentAttachmentNotice').style.display = 'block';
                    } else {
                        document.getElementById('currentAttachmentNotice').style.display = 'none';
                    }
                    
                    document.getElementById('submitBtnText').innerText = 'Update Announcement';

                    showDrawer();
                }

                function showDrawer() {
                    const overlay = document.getElementById('announcementDrawerOverlay');
                    const drawer = document.getElementById('announcementDrawer');
                    overlay.style.visibility = 'visible';
                    overlay.style.opacity = '1';
                    drawer.style.transform = 'translateX(0)';
                    document.body.style.overflow = 'hidden';
                }

                function closeAnnouncementDrawer() {
                    const overlay = document.getElementById('announcementDrawerOverlay');
                    const drawer = document.getElementById('announcementDrawer');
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
                        closeAnnouncementDrawer();
                    }
                });
            </script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
