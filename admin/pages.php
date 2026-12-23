<?php
// ========================================================
// ADMIN WEBSITE PAGES DIRECTORY
// Exact schema-backed page management for Vyasa CMS
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/includes/auth-guard.php';
require_once __DIR__ . '/includes/admin-pagination.php';

$admin_page_title = "Website Pages";
$breadcrumb = "Pages";
$active_admin_page = "pages";

$pdo = get_db_connection();

// Handle bulk status updates if submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk_action'])) {
    require_admin_permission('pages', 'edit');
    if (!csrf_validate()) {
        flash_set('error', 'Security token expired. Please refresh and try again.');
        redirect('admin/pages.php');
    }

    $action = sanitize_text($_POST['bulk_action']);
    $selectedSlugs = $_POST['page_slugs'] ?? [];

    if (!empty($selectedSlugs) && is_array($selectedSlugs)) {
        $targetStatus = match ($action) {
            'publish' => 'published',
            'draft'   => 'draft',
            'review'  => 'under_review',
            default   => null
        };

        if ($targetStatus) {
            $inPlaceholders = implode(',', array_fill(0, count($selectedSlugs), '?'));
            $adminName = !empty($currentAdmin['name']) ? $currentAdmin['name'] : 'Super Administrator';
            $stmtUp = $pdo->prepare("UPDATE `pages` SET `status` = ?, `modified_by` = ?, `updated_at` = NOW() WHERE `slug` IN ($inPlaceholders)");
            $stmtUp->execute(array_merge([$targetStatus, $adminName], $selectedSlugs));
            flash_set('success', count($selectedSlugs) . ' page(s) successfully updated to ' . ucfirst(str_replace('_', ' ', $targetStatus)) . '.');
            redirect('admin/pages.php');
        }
    } else {
        flash_set('error', 'Please select at least one page to perform bulk actions.');
        redirect('admin/pages.php');
    }
}

// Filters & Search Parameters (Server-Side)
$searchQuery  = trim($_GET['q'] ?? '');
$statusFilter = trim($_GET['status'] ?? 'all');
$sortFilter   = trim($_GET['sort'] ?? 'updated_desc');

$whereClause = "WHERE 1=1";
$params = [];

if ($searchQuery !== '') {
    $whereClause .= " AND (`name` LIKE :q OR `route` LIKE :q OR `slug` LIKE :q)";
    $params[':q'] = '%' . $searchQuery . '%';
}

if (in_array($statusFilter, ['published', 'draft', 'under_review'], true)) {
    $whereClause .= " AND `status` = :status";
    $params[':status'] = $statusFilter;
} else {
    $statusFilter = 'all';
}

$orderBy = "`updated_at` DESC";
if ($sortFilter === 'updated_asc') {
    $orderBy = "`updated_at` ASC";
} elseif ($sortFilter === 'name_asc') {
    $orderBy = "`name` ASC";
}

// Fetch Server-Side Paginated Pages
$pag = admin_paginate_sql(
    $pdo,
    "SELECT slug, name, route, file, editable, status, modified_by, updated_at",
    "FROM `pages` $whereClause",
    $orderBy,
    $params,
    10
);
$websitePages = $pag['rows'];

// Fetch admin profiles to display live avatar, name, and role in Modified By column
$adminProfilesMap = [];
$fallbackAdminProfile = null;
try {
    $admRows = $pdo->query("SELECT id, name, role, avatar FROM `admins` ORDER BY `id` ASC")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($admRows as $admRow) {
        $key = strtolower(trim($admRow['name'] ?? ''));
        if ($key !== '') {
            $adminProfilesMap[$key] = $admRow;
        }
        if (!$fallbackAdminProfile || ($admRow['role'] ?? '') === 'Super Admin') {
            $fallbackAdminProfile = $admRow;
        }
    }
} catch (Exception $e) {
    // Fallback to session admin if admins query fails
}
if (!$fallbackAdminProfile && !empty($currentAdmin)) {
    $fallbackAdminProfile = $currentAdmin;
}

// Real-time KPI counts (Single Combined Query)
$kpiRow = $pdo->query("SELECT COUNT(*) AS total, SUM(`status` = 'published') AS published, SUM(`status` = 'draft') AS drafts, SUM(`status` = 'under_review') AS reviews FROM `pages`")->fetch(PDO::FETCH_ASSOC);
$totalCount     = (int)($kpiRow['total'] ?? 0);
$publishedCount = (int)($kpiRow['published'] ?? 0);
$draftCount     = (int)($kpiRow['drafts'] ?? 0);
$reviewCount    = (int)($kpiRow['reviews'] ?? 0);

require_once __DIR__ . '/includes/admin-header.php';
?>

<style>
    /* Scoped UI Polish for Website Pages */
    .pages-header-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-top: 10px;
    }
    .pages-title-area h1 {
        margin: 0;
        font-size: 1.65rem;
        font-weight: 700;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    .pages-title-area .title-icon {
        color: #002b7f;
        font-size: 1.35rem;
    }
    .pages-title-area p {
        margin: 4px 0 0 0;
        color: #64748b;
        font-size: 0.88rem;
    }

    /* KPI Filter Stat Group */
    .pages-kpi-group {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .kpi-pill {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 7px 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        font-family: inherit;
    }
    .kpi-pill:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.06);
    }
    .kpi-pill.active {
        background: #002b7f;
        border-color: #002b7f;
        box-shadow: 0 4px 12px rgba(0, 43, 127, 0.2);
    }
    .kpi-pill.active .kpi-pill-count {
        color: #ffffff !important;
    }
    .kpi-pill.active .kpi-pill-label {
        color: rgba(255, 255, 255, 0.85) !important;
    }
    .kpi-pill-icon {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.82rem;
        flex-shrink: 0;
    }
    .kpi-pill-icon.total { background: #eff6ff; color: #2563eb; }
    .kpi-pill-icon.published { background: #ecfdf5; color: #059669; }
    .kpi-pill-icon.draft { background: #fffbeb; color: #d97706; }
    .kpi-pill-icon.review { background: #f5f3ff; color: #7c3aed; }
    .kpi-pill.active .kpi-pill-icon { background: rgba(255, 255, 255, 0.22); color: #ffffff; }

    .kpi-pill-info {
        display: flex;
        flex-direction: column;
        text-align: left;
        line-height: 1.15;
    }
    .kpi-pill-count {
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
    }
    .kpi-pill-label {
        font-size: 0.72rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    /* Container & Toolbar */
    .pages-card {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        margin: 24px 0 0 0;
        width: 100%;
        box-sizing: border-box;
        overflow: hidden;
    }
    .table-toolbar-refined {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
        flex-wrap: wrap;
    }
    .toolbar-search-box {
        position: relative;
        flex: 1;
        min-width: 280px;
        max-width: 440px;
    }
    .toolbar-search-box i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.9rem;
    }
    .toolbar-search-box input {
        width: 100%;
        padding: 9px 14px 9px 38px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        font-size: 0.88rem;
        outline: none;
        transition: all 0.2s;
        box-sizing: border-box;
    }
    .toolbar-search-box input:focus {
        border-color: #002b7f;
        box-shadow: 0 0 0 3px rgba(0, 43, 127, 0.1);
    }
    .toolbar-controls {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .custom-select-refined {
        padding: 9px 14px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        font-size: 0.86rem;
        color: #1e293b;
        font-weight: 500;
        outline: none;
        cursor: pointer;
        transition: border-color 0.2s;
    }
    .custom-select-refined:focus {
        border-color: #002b7f;
    }
    .btn-reset-filters {
        padding: 9px 14px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #64748b;
        font-size: 0.86rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }
    .btn-reset-filters:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    /* Table & Alignment Styles */
    .pages-data-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .pages-data-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        padding: 14px 20px;
        border-bottom: 1px solid #e2e8f0;
        border-top: none;
        text-align: left;
        white-space: nowrap;
    }
    .pages-data-table thead th.text-center {
        text-align: center;
    }
    .pages-data-table tbody tr {
        transition: background 0.15s ease;
    }
    .pages-data-table tbody tr:hover {
        background: #f8fafc;
    }
    .pages-data-table tbody td {
        padding: 14px 20px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 0.88rem;
    }
    .pages-data-table tbody td.text-center {
        text-align: center;
    }

    /* Column Specific Styles */
    .col-checkbox {
        width: 48px;
        min-width: 48px;
        max-width: 48px;
        text-align: center;
        padding: 14px 10px !important;
    }
    .col-checkbox input[type="checkbox"] {
        margin: 0 auto;
        display: block;
        cursor: pointer;
    }
    .col-actions {
        width: 120px;
        text-align: center;
    }
    .page-title-block {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .page-name-link {
        color: #002b7f;
        font-weight: 600;
        font-size: 0.94rem;
        text-decoration: none;
        transition: color 0.15s ease;
    }
    .page-name-link:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }
    .page-route-pill {
        display: inline-block;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.74rem;
        color: #64748b;
        background: #f1f5f9;
        padding: 2px 7px;
        border-radius: 4px;
        border: 1px solid #e2e8f0;
        width: fit-content;
    }

    /* Date & Time display */
    .datetime-wrapper {
        display: flex;
        flex-direction: column;
        gap: 3px;
        line-height: 1.3;
    }
    .datetime-date {
        font-size: 0.86rem;
        font-weight: 600;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .datetime-time {
        font-size: 0.76rem;
        font-weight: 500;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Modified By display */
    .user-cell-box {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .user-avatar-initial {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, #002b7f, #3b82f6);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.78rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 4px rgba(0, 43, 127, 0.15);
    }
    .user-avatar-img {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
        border: 1.5px solid #e2e8f0;
        box-shadow: 0 2px 4px rgba(0, 43, 127, 0.12);
    }
    .user-text-info {
        display: flex;
        flex-direction: column;
        line-height: 1.25;
    }
    .user-name-text {
        font-weight: 600;
        color: #0f172a;
        font-size: 0.85rem;
    }
    .user-role-text {
        font-size: 0.72rem;
        color: #94a3b8;
    }

    /* Two Action Buttons */
    .action-buttons-wrap {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .action-btn-pill {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        font-size: 0.88rem;
    }
    .action-btn-pill:hover {
        background: #f8fafc;
        border-color: #002b7f;
        color: #002b7f;
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(0, 43, 127, 0.12);
    }

    /* Footer & Bulk Controls */
    .pages-table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        flex-wrap: wrap;
        gap: 16px;
    }
    .bulk-action-bar {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .btn-bulk-action {
        padding: 7px 13px;
        border-radius: 7px;
        font-size: 0.8rem;
        font-weight: 600;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s;
    }
    .btn-bulk-action:hover {
        background: #f8fafc;
        border-color: #94a3b8;
    }
    .btn-bulk-action.publish:hover {
        background: #ecfdf5;
        color: #059669;
        border-color: #a7f3d0;
    }
    .btn-bulk-action.draft:hover {
        background: #fffbeb;
        color: #d97706;
        border-color: #fde68a;
    }
    .btn-bulk-action.review:hover {
        background: #eff6ff;
        color: #2563eb;
        border-color: #bfdbfe;
    }
</style>

                <div class="pages-header-row">
                    <div class="pages-title-area">
                        <h1>
                            Website Pages
                            <i class="fa-regular fa-file-lines title-icon"></i>
                        </h1>
                        <p>Real-time schema-backed registry of all institutional website pages. Click Edit to customize section content.</p>
                    </div>

                    <!-- Modern Interactive KPI Filter Group -->
                    <div class="pages-kpi-group">
                        <a href="<?php echo BASE_URL; ?>/admin/pages.php?status=all<?php echo $searchQuery !== '' ? '&q=' . urlencode($searchQuery) : ''; ?><?php echo $sortFilter !== 'updated_desc' ? '&sort=' . urlencode($sortFilter) : ''; ?>"
                           class="kpi-pill <?php echo $statusFilter === 'all' ? 'active' : ''; ?>" style="text-decoration: none;" title="Show all pages">
                            <span class="kpi-pill-icon total"><i class="fa-solid fa-layer-group"></i></span>
                            <span class="kpi-pill-info">
                                <span class="kpi-pill-count" id="countTotal"><?php echo $totalCount; ?></span>
                                <span class="kpi-pill-label">Total Pages</span>
                            </span>
                        </a>

                        <a href="<?php echo BASE_URL; ?>/admin/pages.php?status=published<?php echo $searchQuery !== '' ? '&q=' . urlencode($searchQuery) : ''; ?><?php echo $sortFilter !== 'updated_desc' ? '&sort=' . urlencode($sortFilter) : ''; ?>"
                           class="kpi-pill <?php echo $statusFilter === 'published' ? 'active' : ''; ?>" style="text-decoration: none;" title="Filter published pages">
                            <span class="kpi-pill-icon published"><i class="fa-solid fa-circle-check"></i></span>
                            <span class="kpi-pill-info">
                                <span class="kpi-pill-count" id="countPublished"><?php echo $publishedCount; ?></span>
                                <span class="kpi-pill-label">Published</span>
                            </span>
                        </a>

                        <a href="<?php echo BASE_URL; ?>/admin/pages.php?status=draft<?php echo $searchQuery !== '' ? '&q=' . urlencode($searchQuery) : ''; ?><?php echo $sortFilter !== 'updated_desc' ? '&sort=' . urlencode($sortFilter) : ''; ?>"
                           class="kpi-pill <?php echo $statusFilter === 'draft' ? 'active' : ''; ?>" style="text-decoration: none;" title="Filter drafts">
                            <span class="kpi-pill-icon draft"><i class="fa-solid fa-file-pen"></i></span>
                            <span class="kpi-pill-info">
                                <span class="kpi-pill-count" id="countDraft"><?php echo $draftCount; ?></span>
                                <span class="kpi-pill-label">Drafts</span>
                            </span>
                        </a>

                        <a href="<?php echo BASE_URL; ?>/admin/pages.php?status=under_review<?php echo $searchQuery !== '' ? '&q=' . urlencode($searchQuery) : ''; ?><?php echo $sortFilter !== 'updated_desc' ? '&sort=' . urlencode($sortFilter) : ''; ?>"
                           class="kpi-pill <?php echo $statusFilter === 'under_review' ? 'active' : ''; ?>" style="text-decoration: none;" title="Filter under review">
                            <span class="kpi-pill-icon review"><i class="fa-solid fa-clock-rotate-left"></i></span>
                            <span class="kpi-pill-info">
                                <span class="kpi-pill-count" id="countReview"><?php echo $reviewCount; ?></span>
                                <span class="kpi-pill-label">Under Review</span>
                            </span>
                        </a>
                    </div>
                </div>
            </header>

            <?php if ($successMsg = flash_get('success')): ?>
                <div class="flash-toast flash-success" style="margin: 16px 0 0 0;">
                    <div><i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i> <?php echo e($successMsg); ?></div>
                    <button onclick="this.parentElement.remove()" style="background: none; border: none; cursor: pointer; color: inherit;">&times;</button>
                </div>
            <?php endif; ?>

            <?php if ($errorMsg = flash_get('error')): ?>
                <div class="flash-toast flash-error" style="margin: 16px 0 0 0;">
                    <div><i class="fa-solid fa-triangle-exclamation" style="margin-right: 8px;"></i> <?php echo e($errorMsg); ?></div>
                    <button onclick="this.parentElement.remove()" style="background: none; border: none; cursor: pointer; color: inherit;">&times;</button>
                </div>
            <?php endif; ?>

            <!-- Main Pages Container -->
            <section class="pages-card">
                
                <!-- Refined Table Toolbar (Server-Side Filter & Search) -->
                <form method="GET" action="<?php echo BASE_URL; ?>/admin/pages.php" class="table-toolbar-refined" style="margin: 0;">
                    <div class="toolbar-search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="pageSearchInput" name="q" value="<?php echo e($searchQuery); ?>" placeholder="Search pages by name or route (press Enter)...">
                    </div>
                    
                    <div class="toolbar-controls">
                        <select id="statusFilterSelect" name="status" class="custom-select-refined" onchange="this.form.submit()">
                            <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>All Statuses</option>
                            <option value="published" <?php echo $statusFilter === 'published' ? 'selected' : ''; ?>>Published</option>
                            <option value="draft" <?php echo $statusFilter === 'draft' ? 'selected' : ''; ?>>Draft</option>
                            <option value="under_review" <?php echo $statusFilter === 'under_review' ? 'selected' : ''; ?>>Under Review</option>
                        </select>

                        <select id="sortSelect" name="sort" class="custom-select-refined" onchange="this.form.submit()">
                            <option value="updated_desc" <?php echo $sortFilter === 'updated_desc' ? 'selected' : ''; ?>>Recently Updated</option>
                            <option value="updated_asc" <?php echo $sortFilter === 'updated_asc' ? 'selected' : ''; ?>>Oldest Updated</option>
                            <option value="name_asc" <?php echo $sortFilter === 'name_asc' ? 'selected' : ''; ?>>Page Name (A-Z)</option>
                        </select>

                        <a href="<?php echo BASE_URL; ?>/admin/pages.php" class="btn-reset-filters" style="text-decoration: none;">
                            <i class="fa-solid fa-rotate-right"></i> Reset
                        </a>
                    </div>
                </form>

                <!-- Bulk Actions Form & Data Table -->
                <form id="bulkForm" method="POST" action="<?php echo BASE_URL; ?>/admin/pages.php<?php echo !empty($_GET) ? '?' . e(http_build_query($_GET)) : ''; ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="bulk_action" id="bulkActionInput" value="">

                    <div class="table-responsive" style="overflow-x: auto;">
                        <table class="pages-data-table" id="pagesTable">
                            <thead>
                                <tr>
                                    <th class="col-checkbox">
                                        <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this.checked)" title="Select all visible">
                                    </th>
                                    <th>PAGE NAME & ROUTE</th>
                                    <th class="text-center" style="width: 140px;">STATUS</th>
                                    <th style="min-width: 190px;">LAST MODIFIED</th>
                                    <th style="min-width: 190px;">MODIFIED BY</th>
                                    <th class="col-actions">ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody id="pagesTableBody">
                                <?php if (empty($websitePages)): ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center; padding: 48px 20px; color: #64748b;">
                                            <i class="fa-regular fa-file-lines" style="font-size: 34px; color: #cbd5e1; display: block; margin-bottom: 10px;"></i>
                                            <strong style="display: block; color: #0f172a; margin-bottom: 4px;">No pages found</strong>
                                            <span style="font-size: 0.85rem;">Try clearing your search or status filter.</span>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                <?php foreach ($websitePages as $p): 
                                    $ts = !empty($p['updated_at']) ? strtotime($p['updated_at']) : time();
                                    $dateFormatted = date('d M Y', $ts);
                                    $timeFormatted = date('h:i A', $ts);
                                    $rawModBy = trim((string)($p['modified_by'] ?? ''));
                                    $lookupKey = strtolower($rawModBy);
                                    $matchedProfile = $adminProfilesMap[$lookupKey] ?? $fallbackAdminProfile;
                                    $modifiedBy = !empty($matchedProfile['name']) ? $matchedProfile['name'] : ($rawModBy !== '' ? $rawModBy : 'Super Administrator');
                                    $modifiedRole = !empty($matchedProfile['role']) ? $matchedProfile['role'] : 'Super Admin';
                                    $modifiedAvatar = !empty($matchedProfile['avatar']) ? BASE_URL . '/' . ltrim($matchedProfile['avatar'], '/') : null;
                                    $initial = strtoupper(substr($modifiedBy, 0, 1));
                                    $statusKey = $p['status'] ?? 'published';
                                ?>
                                    <tr class="page-row">
                                        <td class="col-checkbox">
                                            <input type="checkbox" class="page-checkbox" name="page_slugs[]" value="<?php echo e($p['slug']); ?>" onchange="updateSelectedCount()">
                                        </td>
                                        <td>
                                            <div class="page-title-block">
                                                <a href="<?php echo BASE_URL . '/admin/' . $p['editable']; ?>" class="page-name-link" title="Edit content for <?php echo e($p['name']); ?>">
                                                    <?php echo e($p['name']); ?>
                                                </a>
                                                <span class="page-route-pill"><?php echo e($p['route']); ?></span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($statusKey === 'published'): ?>
                                                <span class="badge status-published"><span class="status-dot"></span> Published</span>
                                            <?php elseif ($statusKey === 'draft'): ?>
                                                <span class="badge status-draft"><span class="status-dot"></span> Draft</span>
                                            <?php else: ?>
                                                <span class="badge status-under-review"><span class="status-dot"></span> Under Review</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="datetime-wrapper">
                                                <span class="datetime-date">
                                                    <i class="fa-regular fa-calendar-days" style="color: #64748b; font-size: 0.8rem;"></i>
                                                    <?php echo $dateFormatted; ?>
                                                </span>
                                                <span class="datetime-time">
                                                    <i class="fa-regular fa-clock" style="color: #94a3b8; font-size: 0.74rem;"></i>
                                                    <?php echo $timeFormatted; ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="user-cell-box">
                                                <?php if ($modifiedAvatar): ?>
                                                    <img src="<?php echo e($modifiedAvatar); ?>" alt="<?php echo e($modifiedBy); ?>" class="user-avatar-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                    <div class="user-avatar-initial" style="display: none;">
                                                        <?php echo $initial; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="user-avatar-initial">
                                                        <?php echo $initial; ?>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="user-text-info">
                                                    <span class="user-name-text"><?php echo e($modifiedBy); ?></span>
                                                    <span class="user-role-text"><?php echo e($modifiedRole); ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="col-actions">
                                            <div class="action-buttons-wrap">
                                                <a href="<?php echo BASE_URL . '/' . $p['file']; ?>" target="_blank" class="action-btn-pill" title="View Public Live Page">
                                                    <i class="fa-regular fa-eye"></i>
                                                </a>
                                                <a href="<?php echo BASE_URL . '/admin/' . $p['editable']; ?>" class="action-btn-pill" title="Edit Page Schema">
                                                    <i class="fa-solid fa-pen"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer / Bulk Actions & Server-Side Pagination -->
                    <?php
                        $curPage     = (int)$pag['page'];
                        $totPages    = (int)$pag['total_pages'];
                        $totFiltered = (int)$pag['total_filtered'];
                        $startNum    = $totFiltered > 0 ? $pag['offset'] + 1 : 0;
                        $endNum      = $totFiltered > 0 ? $pag['offset'] + count($websitePages) : 0;
                    ?>
                    <div class="pages-table-footer">
                        <div class="bulk-action-bar">
                            <span style="font-size: 0.82rem; font-weight: 600; color: #64748b; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-list-check" style="color: #002b7f;"></i>
                                <span id="selectedCountText">0 selected</span>
                            </span>
                            <div style="height: 18px; width: 1px; background: #cbd5e1; margin: 0 4px;"></div>
                            <button class="btn-bulk-action publish" type="button" onclick="submitBulkAction('publish')">
                                <i class="fa-solid fa-check"></i> Mark Published
                            </button>
                            <button class="btn-bulk-action draft" type="button" onclick="submitBulkAction('draft')">
                                <i class="fa-solid fa-file-pen"></i> Move to Draft
                            </button>
                            <button class="btn-bulk-action review" type="button" onclick="submitBulkAction('review')">
                                <i class="fa-solid fa-clock-rotate-left"></i> Under Review
                            </button>
                        </div>
                        
                        <div class="footer-pagination">
                            <span class="pagination-info">
                                Showing <?php echo $startNum; ?> to <?php echo $endNum; ?> of <?php echo $totFiltered; ?> pages
                                <?php if ($totFiltered < $totalCount): ?>
                                    (filtered from <?php echo $totalCount; ?>)
                                <?php endif; ?>
                            </span>
                            <?php if ($totPages > 1): ?>
                                <div class="pagination-controls">
                                    <?php if ($curPage > 1): ?>
                                        <a href="<?php echo e(admin_pagination_url($curPage - 1)); ?>" class="page-btn" style="text-decoration: none;">
                                            <i class="fa-solid fa-chevron-left"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="page-btn disabled"><i class="fa-solid fa-chevron-left"></i></span>
                                    <?php endif; ?>

                                    <?php for ($p = 1; $p <= $totPages; $p++): ?>
                                        <?php if ($p === $curPage): ?>
                                            <span class="page-btn active"><?php echo $p; ?></span>
                                        <?php else: ?>
                                            <a href="<?php echo e(admin_pagination_url($p)); ?>" class="page-btn" style="text-decoration: none;">
                                                <?php echo $p; ?>
                                            </a>
                                        <?php endif; ?>
                                    <?php endfor; ?>

                                    <?php if ($curPage < $totPages): ?>
                                        <a href="<?php echo e(admin_pagination_url($curPage + 1)); ?>" class="page-btn" style="text-decoration: none;">
                                            <i class="fa-solid fa-chevron-right"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="page-btn disabled"><i class="fa-solid fa-chevron-right"></i></span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </section>

            <script>
                // Checkbox Bulk Selectors
                function toggleSelectAll(checked) {
                    document.querySelectorAll('.page-checkbox').forEach(cb => cb.checked = checked);
                    updateSelectedCount();
                }

                function updateSelectedCount() {
                    const count = document.querySelectorAll('.page-checkbox:checked').length;
                    document.getElementById('selectedCountText').textContent = count + ' selected';
                }

                function submitBulkAction(action) {
                    const count = document.querySelectorAll('.page-checkbox:checked').length;
                    if (count === 0) {
                        alert('Please select at least one page using the checkboxes.');
                        return;
                    }

                    const actionName = action === 'publish' ? 'Published' : (action === 'draft' ? 'Draft' : 'Under Review');
                    if (!confirm(`Mark ${count} selected page(s) as ${actionName}?`)) {
                        return;
                    }

                    document.getElementById('bulkActionInput').value = action;
                    document.getElementById('bulkForm').submit();
                }
            </script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
