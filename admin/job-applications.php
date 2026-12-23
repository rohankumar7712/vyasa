<?php
// ========================================================
// ADMIN JOB APPLICANTS DESK
// Fully Database Integrated, Filterable, Slide-Over Drawer for Review
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/../core/newsletter-helper.php';
require_once __DIR__ . '/includes/auth-guard.php';
require_once __DIR__ . '/includes/admin-pagination.php';

$admin_page_title = "Candidate Job Applications";
$breadcrumb = "Careers / Applicants";
$active_admin_page = "job_applications";

$pdo = get_db_connection();
ensure_job_applications_desired_role($pdo);

// Filter & Search Parameters
$searchQuery  = trim($_GET['q'] ?? '');
$jobFilter    = !empty($_GET['job_id']) ? (int)$_GET['job_id'] : null;
$statusFilter = trim($_GET['status'] ?? '');
$sortFilter   = trim($_GET['sort'] ?? 'newest');
$perPageRaw   = (int)($_GET['per_page'] ?? 10);
$perPage      = in_array($perPageRaw, [5, 10, 15, 25, 50], true) ? $perPageRaw : 10;

// Build Filter SQL Query
$whereClause = "WHERE 1=1";
$params = [];

if (!empty($searchQuery)) {
    $whereClause .= " AND (ja.full_name LIKE :q OR ja.email LIKE :q OR ja.phone LIKE :q OR j.title LIKE :q OR ja.desired_role LIKE :q OR ja.cover_letter LIKE :q)";
    $params[':q'] = '%' . $searchQuery . '%';
}

if ($jobFilter) {
    $whereClause .= " AND ja.job_id = :jid";
    $params[':jid'] = $jobFilter;
}

if (!empty($statusFilter)) {
    $whereClause .= " AND ja.status = :status";
    $params[':status'] = $statusFilter;
}

// Sorting logic
$orderBy = "ja.applied_at DESC";
if ($sortFilter === 'oldest') {
    $orderBy = "ja.applied_at ASC";
} elseif ($sortFilter === 'name_asc') {
    $orderBy = "ja.full_name ASC";
}

// 1. Fetch Paginated Records (Server-Side SQL LIMIT/OFFSET)
$selectAppsSql = "SELECT ja.*, COALESCE(j.title, NULLIF(ja.desired_role, '')) as job_title, COALESCE(j.department, NULLIF(ja.desired_role, '')) as department, j.location as job_location";
$fromWhereSql  = "FROM job_applications ja LEFT JOIN jobs j ON ja.job_id = j.id $whereClause";
$pag           = admin_paginate_sql($pdo, $selectAppsSql, $fromWhereSql, $orderBy, $params, $perPage);
$applications  = $pag['rows'];
$page          = (int)$pag['page'];
$totalFiltered = (int)$pag['total_filtered'];
$totalPages    = (int)$pag['total_pages'];
$offset        = (int)$pag['offset'];

// 2. Overall Dashboard Metric Counts (Combined Query)
$appMetrics = $pdo->query("
    SELECT COUNT(*) AS total,
           SUM(status = 'new') AS new_cnt,
           SUM(status = 'reviewed') AS reviewed_cnt,
           SUM(status = 'shortlisted') AS shortlist_cnt,
           SUM(status = 'rejected') AS rejected_cnt
    FROM job_applications
")->fetch(PDO::FETCH_ASSOC);

$totalApplications = (int)($appMetrics['total'] ?? 0);
$newAppsCount      = (int)($appMetrics['new_cnt'] ?? 0);
$reviewedAppsCount = (int)($appMetrics['reviewed_cnt'] ?? 0);
$shortlistCount    = (int)($appMetrics['shortlist_cnt'] ?? 0);
$rejectedCount     = (int)($appMetrics['rejected_cnt'] ?? 0);

// Client-Side AJAX Pagination JSON Endpoint
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success'           => true,
        'rows'              => $applications,
        'page'              => $page,
        'per_page'          => (int)$pag['per_page'],
        'offset'            => $offset,
        'total_filtered'    => $totalFiltered,
        'total_pages'       => $totalPages,
        'total_count'       => $totalApplications,
        'new_count'         => $newAppsCount,
        'reviewed_count'    => $reviewedAppsCount,
        'shortlisted_count' => $shortlistCount,
        'rejected_count'    => $rejectedCount,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Fetch all available job postings for filter dropdown
$allJobs = $pdo->query("SELECT id, title, department FROM jobs ORDER BY title ASC")->fetchAll();

$currentQueryString = $_SERVER['QUERY_STRING'] ?? '';
$currentReturnUrl = 'admin/job-applications.php' . (!empty($currentQueryString) ? '?' . $currentQueryString : '');

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 24px;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Candidate Job Applications</h1>
                            <i class="fa-solid fa-users title-icon"></i>
                        </div>
                        <div class="page-stats-subtitle">
                            <span><?php echo $totalApplications; ?> Total Applications</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-yellow" style="color: #d97706;"><?php echo $newAppsCount; ?> New</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-blue" style="color: #2563eb;"><?php echo $reviewedAppsCount; ?> In Review</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-green" style="color: #16a34a;"><?php echo $shortlistCount; ?> Shortlisted</span>
                            <span class="dot-separator">•</span>
                            <span style="color: #94a3b8;"><?php echo $rejectedCount; ?> Rejected</span>
                        </div>
                    </div>
                    <div class="header-actions">
                        <a href="<?php echo BASE_URL; ?>/admin/jobs.php" 
                           style="height: 40px; padding: 0 16px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; color: #334155; font-size: 0.85rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-sizing: border-box; transition: all 0.2s;">
                            <i class="fa-solid fa-arrow-left"></i> Manage Job Openings
                        </a>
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

            <!-- Main Applications Card (Flush 100% width, perfectly aligned with header) -->
            <section class="card" style="padding: 0; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; margin: 0; width: 100%; box-sizing: border-box; background: #ffffff;">
                
                <!-- Filters Toolbar (Unified 40px height, single 4-sided border, zero double borders) -->
                <div style="padding: 16px 20px; background: #ffffff; border-bottom: 1px solid #e2e8f0;">
                    <form id="appsFilterForm" method="GET" action="job-applications.php" onsubmit="event.preventDefault(); fetchAppsPage(1);" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; margin: 0;">
                        
                        <!-- Search Box -->
                        <div style="position: relative; flex: 1; min-width: 240px; max-width: 360px;">
                            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.85rem; pointer-events: none;"></i>
                            <input type="text" id="appSearchInput" name="q" value="<?php echo e($searchQuery); ?>" placeholder="Search candidate name, email, phone, role..." 
                                   oninput="handleAppSearchInput()"
                                   style="width: 100%; height: 40px; padding: 0 14px 0 38px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #1e293b; outline: none; background: #ffffff; box-sizing: border-box; transition: border-color 0.2s;"
                                   onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                        </div>

                        <!-- Dropdown Filters Group -->
                        <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                            <!-- Job Position Filter -->
                            <select id="jobFilterSelect" name="job_id" onchange="fetchAppsPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box; max-width: 220px;">
                                <option value="">All Job Positions</option>
                                <?php foreach ($allJobs as $jb): ?>
                                    <option value="<?php echo (int)$jb['id']; ?>" <?php echo $jobFilter === (int)$jb['id'] ? 'selected' : ''; ?>>
                                        <?php echo e($jb['title']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <!-- Status Filter -->
                            <select id="statusFilterSelect" name="status" onchange="fetchAppsPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="">All Statuses</option>
                                <option value="new" <?php echo $statusFilter === 'new' ? 'selected' : ''; ?>>New Candidates</option>
                                <option value="reviewed" <?php echo $statusFilter === 'reviewed' ? 'selected' : ''; ?>>Under Review</option>
                                <option value="shortlisted" <?php echo $statusFilter === 'shortlisted' ? 'selected' : ''; ?>>Shortlisted</option>
                                <option value="rejected" <?php echo $statusFilter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                            </select>

                            <!-- Sort Filter -->
                            <select id="sortFilterSelect" name="sort" onchange="fetchAppsPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="newest" <?php echo $sortFilter === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="oldest" <?php echo $sortFilter === 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
                                <option value="name_asc" <?php echo $sortFilter === 'name_asc' ? 'selected' : ''; ?>>Candidate Name (A-Z)</option>
                            </select>

                            <!-- Per Page Selector -->
                            <select id="perPageSelect" name="per_page" onchange="fetchAppsPage(1)" title="Rows per page"
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <?php foreach ([5, 10, 15, 25, 50] as $ppOpt): ?>
                                    <option value="<?php echo $ppOpt; ?>" <?php echo $perPage === $ppOpt ? 'selected' : ''; ?>>
                                        <?php echo $ppOpt; ?> / page
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <?php $hasActiveAppFilters = !empty($searchQuery) || !empty($jobFilter) || !empty($statusFilter) || $sortFilter !== 'newest' || $perPage !== 10; ?>
                            <a id="clearAppsFilterBtn" href="job-applications.php" onclick="event.preventDefault(); resetAppFilters();"
                               style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #475569; font-size: 0.85rem; font-weight: 600; text-decoration: none; display: <?php echo $hasActiveAppFilters ? 'inline-flex' : 'none'; ?>; align-items: center; gap: 6px; box-sizing: border-box;">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Table Area (Optimized to guarantee full visibility without horizontal scroll on desktop) -->
                <div class="applications-table-container" style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <style>
                        .applications-table-container::-webkit-scrollbar {
                            height: 6px;
                        }
                        .applications-table-container::-webkit-scrollbar-track {
                            background: #f8fafc;
                        }
                        .applications-table-container::-webkit-scrollbar-thumb {
                            background: #cbd5e1;
                            border-radius: 4px;
                        }
                        .applications-table-container::-webkit-scrollbar-thumb:hover {
                            background: #94a3b8;
                        }
                    </style>
                    <table style="width: 100%; min-width: 900px; border-collapse: collapse; text-align: left; margin: 0;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 30%;">CANDIDATE & CONTACT</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 24%;">APPLIED POSITION</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 14%;">RESUME DOCUMENT</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 14%;">DATE APPLIED</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 10%;">STATUS</th>
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 8%; text-align: center;">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="appsTableBody">
                            <?php if (empty($applications)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                        <i class="fa-regular fa-folder-open" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                        <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No job applications found</strong>
                                        <span style="font-size: 0.88rem;">Try clearing your filters or search keywords.</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($applications as $app): ?>
                                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                        <!-- Candidate & Contact -->
                                        <td style="padding: 12px 16px; vertical-align: middle;">
                                            <div style="display: flex; align-items: center; gap: 12px;">
                                                <div style="width: 38px; height: 38px; border-radius: 8px; background: #eff6ff; color: #1d4ed8; font-weight: 700; font-size: 0.82rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #bfdbfe;">
                                                    <?php 
                                                        $parts = preg_split('/\s+/', trim($app['full_name']));
                                                        $initials = strtoupper(substr($parts[0] ?? '', 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                                                        echo e($initials ?: 'C');
                                                    ?>
                                                </div>
                                                <div style="min-width: 0;">
                                                    <a href="javascript:void(0)" onclick="openApplicationDrawer(<?php echo (int)$app['id']; ?>)" 
                                                       style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block; line-height: 1.3;">
                                                        <?php echo e($app['full_name']); ?>
                                                    </a>
                                                    <div style="display: flex; align-items: center; gap: 8px; margin-top: 3px; font-size: 0.78rem; color: #64748b; flex-wrap: wrap;">
                                                        <span><i class="fa-regular fa-envelope" style="font-size: 11px; margin-right: 3px;"></i><?php echo e($app['email']); ?></span>
                                                        <span>•</span>
                                                        <span><i class="fa-solid fa-phone" style="font-size: 11px; margin-right: 3px;"></i><?php echo e($app['phone']); ?></span>
                                                    </div>
                                                    <?php if (!empty($app['admin_notes'])): ?>
                                                        <span style="display: inline-flex; align-items: center; gap: 4px; font-size: 0.7rem; color: #0284c7; background: #f0f9ff; padding: 1px 6px; border-radius: 4px; border: 1px solid #bae6fd; margin-top: 4px;" title="HR notes present">
                                                            <i class="fa-solid fa-note-sticky"></i> Note Added
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Applied Position -->
                                        <td style="padding: 12px 14px; vertical-align: middle;">
                                            <span style="display: block; font-size: 0.86rem; font-weight: 600; color: #1e293b; line-height: 1.35;">
                                                <?php echo e($app['job_title'] ?? 'General Application'); ?>
                                            </span>
                                            <?php if (!empty($app['department'])): ?>
                                                <span style="display: inline-block; font-size: 0.74rem; color: #64748b; background: #f8fafc; padding: 1px 6px; border-radius: 4px; border: 1px solid #e2e8f0; margin-top: 3px;">
                                                    <?php echo e($app['department']); ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Resume Document -->
                                        <td style="padding: 12px 14px; vertical-align: middle;">
                                            <?php if (!empty($app['resume_path'])): ?>
                                                <a href="<?php echo BASE_URL . '/' . e(ltrim($app['resume_path'], '/')); ?>" target="_blank" 
                                                   style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 6px; font-size: 0.78rem; font-weight: 600; background: #f0f9ff; color: #0284c7; border: 1px solid #bae6fd; text-decoration: none; transition: all 0.2s;"
                                                   title="View candidate's resume">
                                                    <i class="fa-solid fa-file-pdf" style="color: #ef4444; font-size: 13px;"></i> View Resume
                                                </a>
                                            <?php else: ?>
                                                <span style="color: #94a3b8; font-size: 0.78rem; font-style: italic;">Not Attached</span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Date Applied -->
                                        <td style="padding: 12px 14px; vertical-align: middle;">
                                            <span style="display: block; font-size: 0.82rem; color: #334155; font-weight: 500;">
                                                <?php echo date('d M Y', strtotime($app['applied_at'])); ?>
                                            </span>
                                            <span style="display: block; font-size: 0.74rem; color: #94a3b8;">
                                                <?php echo date('h:i A', strtotime($app['applied_at'])); ?>
                                            </span>
                                        </td>

                                        <!-- Status Badge (Clean badge - NOT inline select) -->
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                            <?php 
                                                $st = $app['status'];
                                                if ($st === 'new'): ?>
                                                    <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #fef3c7; color: #92400e; border: 1px solid #fde68a;">
                                                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #d97706;"></span> New
                                                    </span>
                                            <?php elseif ($st === 'reviewed'): ?>
                                                    <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe;">
                                                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #2563eb;"></span> In Review
                                                    </span>
                                            <?php elseif ($st === 'shortlisted'): ?>
                                                    <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;">
                                                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e;"></span> Shortlisted
                                                    </span>
                                            <?php else: ?>
                                                    <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #fee2e2; color: #991b1b; border: 1px solid #fecaca;">
                                                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #ef4444;"></span> Rejected
                                                    </span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Actions (View opens slide-over drawer to review & change status) -->
                                        <td style="padding: 12px 16px; vertical-align: middle; text-align: center; white-space: nowrap;">
                                            <button type="button" onclick="openApplicationDrawer(<?php echo (int)$app['id']; ?>)" 
                                                    style="height: 32px; padding: 0 12px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; font-size: 0.8rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s;"
                                                    title="View Full Profile & Change Status">
                                                <i class="fa-regular fa-eye" style="font-size: 13px;"></i> View
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Hybrid Server-Side & Client-Side Pagination Footer -->
                <?php
                    $startNum = $totalFiltered > 0 ? $offset + 1 : 0;
                    $endNum   = $totalFiltered > 0 ? $offset + count($applications) : 0;
                ?>
                <div id="appsPaginationFooter" class="table-footer" style="padding: 16px 20px; background: #ffffff; border-top: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; font-size: 0.85rem; color: #64748b;">
                    <div id="appsPaginationInfo" class="footer-pagination-info">
                        <?php if ($totalFiltered > 0): ?>
                            Showing <strong><?php echo $startNum; ?>–<?php echo $endNum; ?></strong> of <strong><?php echo $totalFiltered; ?></strong> candidates
                        <?php else: ?>
                            Showing <strong>0</strong> of <strong>0</strong> candidates
                        <?php endif; ?>
                        <?php if ($totalFiltered < $totalApplications): ?>
                            (filtered from <?php echo $totalApplications; ?> total)
                        <?php endif; ?>
                    </div>

                    <div id="appsPaginationControls" class="pagination-controls" style="display: <?php echo $totalPages > 1 ? 'flex' : 'none'; ?>; gap: 6px; align-items: center; flex-wrap: wrap;">
                        <?php if ($totalPages > 1): ?>
                            <?php if ($page > 1): ?>
                                <a href="<?php echo e(admin_pagination_url($page - 1)); ?>"
                                   onclick="event.preventDefault(); fetchAppsPage(<?php echo $page - 1; ?>);"
                                   style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; font-size: 0.82rem; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </a>
                            <?php else: ?>
                                <span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </span>
                            <?php endif; ?>

                            <?php for ($p = max(1, $page - 2); $p <= min($totalPages, $page + 2); $p++): ?>
                                <?php if ($p === $page): ?>
                                    <span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">
                                        <?php echo $p; ?>
                                    </span>
                                <?php else: ?>
                                    <a href="<?php echo e(admin_pagination_url($p)); ?>"
                                       onclick="event.preventDefault(); fetchAppsPage(<?php echo $p; ?>);"
                                       style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; font-size: 0.82rem; font-weight: 500; text-decoration: none;">
                                        <?php echo $p; ?>
                                    </a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <a href="<?php echo e(admin_pagination_url($page + 1)); ?>"
                                   onclick="event.preventDefault(); fetchAppsPage(<?php echo $page + 1; ?>);"
                                   style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; font-size: 0.82rem; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                    Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i>
                                </a>
                            <?php else: ?>
                                <span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed; display: inline-flex; align-items: center; gap: 4px;">
                                    Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i>
                                </span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <!-- ==================================================== -->
            <!-- SLIDE-OVER DRAWER (RIGHT TO LEFT) FOR APPLICANTS    -->
            <!-- ==================================================== -->
            <div id="applicantDrawerOverlay" onclick="closeApplicantDrawer()" 
                 style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); z-index: 1050; opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease; backdrop-filter: blur(2px);">
            </div>

            <div id="applicantDrawer" 
                 style="position: fixed; top: 0; right: 0; bottom: 0; width: 100%; max-width: 580px; background: #ffffff; z-index: 1051; box-shadow: -8px 0 32px rgba(0,0,0,0.15); transform: translateX(100%); transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column; box-sizing: border-box;">
                
                <!-- Drawer Header -->
                <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; background: #f8fafc; flex-shrink: 0;">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div id="drawerAvatar" style="width: 44px; height: 44px; border-radius: 10px; background: #002b7f; color: #ffffff; font-weight: 700; font-size: 1rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 2px 6px rgba(0,43,127,0.2);">
                            CA
                        </div>
                        <div>
                            <span id="drawerAppIdBadge" style="display: inline-block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 2px 8px; border-radius: 4px; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; margin-bottom: 3px;">
                                APPLICATION #0
                            </span>
                            <h2 id="drawerCandidateName" style="margin: 0; font-size: 1.15rem; color: #0f172a; font-weight: 700; line-height: 1.3;">
                                Candidate Name
                            </h2>
                        </div>
                    </div>
                    <button type="button" onclick="closeApplicantDrawer()" 
                            style="width: 36px; height: 36px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #64748b; font-size: 16px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s;"
                            aria-label="Close drawer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <!-- Drawer Scrollable Content -->
                <div style="padding: 24px; overflow-y: auto; flex: 1; display: flex; flex-direction: column; gap: 20px;">
                    
                    <!-- Quick Contact Actions -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <a id="drawerEmailBtn" href="#" 
                           style="height: 38px; padding: 0 14px; border-radius: 8px; background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; font-size: 0.82rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
                            <i class="fa-regular fa-envelope"></i> Email Candidate
                        </a>
                        <a id="drawerPhoneBtn" href="#" 
                           style="height: 38px; padding: 0 14px; border-radius: 8px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.82rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
                            <i class="fa-solid fa-phone"></i> Call Candidate
                        </a>
                    </div>

                    <!-- Applied Vacancy Card -->
                    <div style="border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; background: #f8fafc;">
                        <div style="font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;">
                            Target Vacancy
                        </div>
                        <div id="drawerJobTitle" style="font-size: 0.95rem; font-weight: 700; color: #002b7f; margin-bottom: 4px;">
                            Job Title
                        </div>
                        <div style="display: flex; align-items: center; gap: 12px; font-size: 0.8rem; color: #475569; flex-wrap: wrap;">
                            <span id="drawerJobDept"><i class="fa-solid fa-building" style="font-size: 11px; margin-right: 4px;"></i> Academic Faculty</span>
                            <span>•</span>
                            <span id="drawerAppliedDate"><i class="fa-regular fa-calendar" style="font-size: 11px; margin-right: 4px;"></i> Date</span>
                        </div>
                    </div>

                    <!-- Resume Document Card -->
                    <div style="border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; background: #ffffff;">
                        <div style="font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 10px;">
                            Resume / Curriculum Vitae
                        </div>
                        <div id="resumeContainer">
                            <!-- Dynamic via JavaScript -->
                        </div>
                    </div>

                    <!-- Candidate Cover Letter / Note -->
                    <div style="border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; background: #ffffff;">
                        <div style="font-size: 0.75rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;">
                            Cover Letter & Statement
                        </div>
                        <div id="drawerCoverLetter" style="font-size: 0.85rem; color: #334155; line-height: 1.6; white-space: pre-wrap; background: #f8fafc; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0;">
                            No statement provided.
                        </div>
                    </div>

                    <!-- Status & HR Evaluation Notes Form -->
                    <div style="border: 1px solid #cbd5e1; border-radius: 10px; padding: 18px; background: #f8fafc;">
                        <div style="font-size: 0.78rem; font-weight: 700; color: #002b7f; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-sliders"></i> Candidate Evaluation & Status Workflow
                        </div>
                        <form method="POST" action="handlers/job-handler.php" style="margin: 0; display: flex; flex-direction: column; gap: 14px;">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="update_application_status">
                            <input type="hidden" name="id" id="statusFormAppId" value="">
                            <input type="hidden" name="return_url" id="statusFormReturnUrl" value="<?php echo htmlspecialchars($currentReturnUrl); ?>">

                            <div>
                                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Application Review Status
                                </label>
                                <select name="status" id="drawerStatusSelect" 
                                        style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.86rem; color: #1e293b; outline: none; background: #ffffff; cursor: pointer; box-sizing: border-box;">
                                    <option value="new">🟡 New Candidate (Unreviewed)</option>
                                    <option value="reviewed">🔵 Under Screening / In Review</option>
                                    <option value="shortlisted">🟢 Shortlisted for Interview</option>
                                    <option value="rejected">🔴 Not Selected / Rejected</option>
                                </select>
                            </div>

                            <div>
                                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    HR & Recruiter Notes
                                </label>
                                <textarea name="admin_notes" id="drawerAdminNotes" rows="3" placeholder="Enter interview notes, qualification scores, feedback, or follow-up dates..." 
                                          style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #1e293b; font-family: inherit; line-height: 1.5; outline: none; box-sizing: border-box; resize: vertical;"></textarea>
                            </div>

                            <?php if (admin_can('careers', 'edit')): ?>
                            <button type="submit" 
                                    style="height: 40px; padding: 0 18px; border: 1px solid #002b7f; border-radius: 8px; background: #002b7f; color: #ffffff; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 2px 4px rgba(0,43,127,0.15);">
                                <i class="fa-solid fa-floppy-disk"></i> Save Evaluation & Status
                            </button>
                            <?php endif; ?>
                        </form>
                    </div>

                    <?php if (admin_can('careers', 'delete')): ?>
                    <!-- Delete Candidate Option -->
                    <div style="display: flex; justify-content: flex-end; padding-top: 8px;">
                        <form method="POST" action="handlers/job-handler.php" style="margin: 0;" onsubmit="return confirm('Permanently remove this candidate application and resume file?');">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="delete_application">
                            <input type="hidden" name="id" id="deleteFormAppId" value="">
                            <input type="hidden" name="return_url" id="deleteFormReturnUrl" value="<?php echo htmlspecialchars($currentReturnUrl); ?>">
                            <button type="submit" 
                                    style="background: none; border: none; color: #ef4444; font-size: 0.8rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-regular fa-trash-can"></i> Delete Candidate Record
                            </button>
                        </form>
                    </div>
                    <?php endif; ?>

                </div>
            </div>

            <!-- Drawer & Hybrid Pagination JavaScript Interactions -->
            <script>
                const APP_BASE_URL = <?php echo json_encode(BASE_URL); ?>;
                window.APPS_MAP = <?php
                    $appsMap = [];
                    foreach ($applications as $appRow) {
                        $appsMap[(int)$appRow['id']] = $appRow;
                    }
                    echo json_encode($appsMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                ?> || {};

                let appsCurrentPage = <?php echo (int)$page; ?>;
                let appsSearchTimer = null;
                let appsAbortController = null;

                function escapeAppHtml(str) {
                    return String(str ?? '')
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#39;');
                }

                function getAppInitials(fullName) {
                    const parts = String(fullName || '').trim().split(/\s+/).filter(Boolean);
                    if (parts.length === 0) return 'C';
                    const first = parts[0].charAt(0) || '';
                    const second = parts[1] ? (parts[1].charAt(0) || '') : '';
                    return (first + second).toUpperCase() || 'C';
                }

                function formatAppDateParts(dateStr) {
                    if (!dateStr) return { date: '—', time: '' };
                    const d = new Date(String(dateStr).replace(' ', 'T'));
                    if (isNaN(d.getTime())) return { date: String(dateStr), time: '' };
                    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    const day = String(d.getDate()).padStart(2, '0');
                    const dateFormatted = `${day} ${months[d.getMonth()]} ${d.getFullYear()}`;
                    let hours = d.getHours();
                    const mins = String(d.getMinutes()).padStart(2, '0');
                    const ampm = hours >= 12 ? 'PM' : 'AM';
                    hours = hours % 12 || 12;
                    const timeFormatted = `${String(hours).padStart(2, '0')}:${mins} ${ampm}`;
                    return { date: dateFormatted, time: timeFormatted };
                }

                function getAppFilterParams(targetPage) {
                    const params = new URLSearchParams();
                    const q       = (document.getElementById('appSearchInput')?.value || '').trim();
                    const jobId   = document.getElementById('jobFilterSelect')?.value || '';
                    const status  = document.getElementById('statusFilterSelect')?.value || '';
                    const sort    = document.getElementById('sortFilterSelect')?.value || 'newest';
                    const perPage = document.getElementById('perPageSelect')?.value || '10';

                    if (q) params.set('q', q);
                    if (jobId) params.set('job_id', jobId);
                    if (status) params.set('status', status);
                    if (sort && sort !== 'newest') params.set('sort', sort);
                    if (perPage && perPage !== '10') params.set('per_page', perPage);
                    if (targetPage && targetPage > 1) params.set('page', String(targetPage));
                    return params;
                }

                function syncReturnUrls(queryString) {
                    const returnVal = 'admin/job-applications.php' + (queryString ? '?' + queryString : '');
                    const statusRet = document.getElementById('statusFormReturnUrl');
                    const delRet = document.getElementById('deleteFormReturnUrl');
                    if (statusRet) statusRet.value = returnVal;
                    if (delRet) delRet.value = returnVal;
                }

                function updateClearAppsButton() {
                    const btn = document.getElementById('clearAppsFilterBtn');
                    if (!btn) return;
                    const q       = (document.getElementById('appSearchInput')?.value || '').trim();
                    const jobId   = document.getElementById('jobFilterSelect')?.value || '';
                    const status  = document.getElementById('statusFilterSelect')?.value || '';
                    const sort    = document.getElementById('sortFilterSelect')?.value || 'newest';
                    const perPage = document.getElementById('perPageSelect')?.value || '10';
                    const hasFilters = Boolean(q || jobId || status || sort !== 'newest' || perPage !== '10');
                    btn.style.display = hasFilters ? 'inline-flex' : 'none';
                }

                function handleAppSearchInput() {
                    updateClearAppsButton();
                    clearTimeout(appsSearchTimer);
                    appsSearchTimer = setTimeout(() => {
                        fetchAppsPage(1);
                    }, 260);
                }

                function resetAppFilters() {
                    const qEl = document.getElementById('appSearchInput');
                    const jEl = document.getElementById('jobFilterSelect');
                    const sEl = document.getElementById('statusFilterSelect');
                    const oEl = document.getElementById('sortFilterSelect');
                    const pEl = document.getElementById('perPageSelect');
                    if (qEl) qEl.value = '';
                    if (jEl) jEl.value = '';
                    if (sEl) sEl.value = '';
                    if (oEl) oEl.value = 'newest';
                    if (pEl) pEl.value = '10';
                    updateClearAppsButton();
                    fetchAppsPage(1);
                }

                function renderAppStatusBadge(st) {
                    if (st === 'new') {
                        return `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #fef3c7; color: #92400e; border: 1px solid #fde68a;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #d97706;"></span> New</span>`;
                    }
                    if (st === 'reviewed') {
                        return `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #2563eb;"></span> In Review</span>`;
                    }
                    if (st === 'shortlisted') {
                        return `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e;"></span> Shortlisted</span>`;
                    }
                    return `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #fee2e2; color: #991b1b; border: 1px solid #fecaca;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #ef4444;"></span> Rejected</span>`;
                }

                function renderAppsRows(rows) {
                    const tbody = document.getElementById('appsTableBody');
                    if (!tbody) return;

                    window.APPS_MAP = {};
                    if (!Array.isArray(rows) || rows.length === 0) {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                    <i class="fa-regular fa-folder-open" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                    <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No job applications found</strong>
                                    <span style="font-size: 0.88rem;">Try clearing your filters or search keywords.</span>
                                </td>
                            </tr>
                        `;
                        return;
                    }

                    tbody.innerHTML = rows.map(app => {
                        const id = Number(app.id);
                        window.APPS_MAP[id] = app;
                        const initials = getAppInitials(app.full_name);
                        const dt = formatAppDateParts(app.applied_at);
                        const cleanResumePath = app.resume_path ? String(app.resume_path).replace(/^\/+/, '') : '';
                        const resumeHtml = cleanResumePath
                            ? `<a href="${escapeAppHtml(APP_BASE_URL + '/' + cleanResumePath)}" target="_blank" style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 6px; font-size: 0.78rem; font-weight: 600; background: #f0f9ff; color: #0284c7; border: 1px solid #bae6fd; text-decoration: none; transition: all 0.2s;" title="View candidate's resume"><i class="fa-solid fa-file-pdf" style="color: #ef4444; font-size: 13px;"></i> View Resume</a>`
                            : `<span style="color: #94a3b8; font-size: 0.78rem; font-style: italic;">Not Attached</span>`;
                        const noteHtml = app.admin_notes
                            ? `<span style="display: inline-flex; align-items: center; gap: 4px; font-size: 0.7rem; color: #0284c7; background: #f0f9ff; padding: 1px 6px; border-radius: 4px; border: 1px solid #bae6fd; margin-top: 4px;" title="HR notes present"><i class="fa-solid fa-note-sticky"></i> Note Added</span>`
                            : '';
                        const deptHtml = app.department
                            ? `<span style="display: inline-block; font-size: 0.74rem; color: #64748b; background: #f8fafc; padding: 1px 6px; border-radius: 4px; border: 1px solid #e2e8f0; margin-top: 3px;">${escapeAppHtml(app.department)}</span>`
                            : '';

                        return `
                            <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                <td style="padding: 12px 16px; vertical-align: middle;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 38px; height: 38px; border-radius: 8px; background: #eff6ff; color: #1d4ed8; font-weight: 700; font-size: 0.82rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #bfdbfe;">
                                            ${escapeAppHtml(initials)}
                                        </div>
                                        <div style="min-width: 0;">
                                            <a href="javascript:void(0)" onclick="openApplicationDrawer(${id})"
                                               style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block; line-height: 1.3;">
                                                ${escapeAppHtml(app.full_name)}
                                            </a>
                                            <div style="display: flex; align-items: center; gap: 8px; margin-top: 3px; font-size: 0.78rem; color: #64748b; flex-wrap: wrap;">
                                                <span><i class="fa-regular fa-envelope" style="font-size: 11px; margin-right: 3px;"></i>${escapeAppHtml(app.email)}</span>
                                                <span>•</span>
                                                <span><i class="fa-solid fa-phone" style="font-size: 11px; margin-right: 3px;"></i>${escapeAppHtml(app.phone)}</span>
                                            </div>
                                            ${noteHtml}
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle;">
                                    <span style="display: block; font-size: 0.86rem; font-weight: 600; color: #1e293b; line-height: 1.35;">
                                        ${escapeAppHtml(app.job_title || 'General Application')}
                                    </span>
                                    ${deptHtml}
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle;">
                                    ${resumeHtml}
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle;">
                                    <span style="display: block; font-size: 0.82rem; color: #334155; font-weight: 500;">${escapeAppHtml(dt.date)}</span>
                                    <span style="display: block; font-size: 0.74rem; color: #94a3b8;">${escapeAppHtml(dt.time)}</span>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                    ${renderAppStatusBadge(app.status)}
                                </td>
                                <td style="padding: 12px 16px; vertical-align: middle; text-align: center; white-space: nowrap;">
                                    <button type="button" onclick="openApplicationDrawer(${id})"
                                            style="height: 32px; padding: 0 12px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; font-size: 0.8rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s;"
                                            title="View Full Profile & Change Status">
                                        <i class="fa-regular fa-eye" style="font-size: 13px;"></i> View
                                    </button>
                                </td>
                            </tr>
                        `;
                    }).join('');
                }

                function renderAppsFooter(data) {
                    const infoEl = document.getElementById('appsPaginationInfo');
                    const ctrlEl = document.getElementById('appsPaginationControls');
                    const rowCount = Array.isArray(data.rows) ? data.rows.length : 0;
                    const totalFiltered = Number(data.total_filtered || 0);
                    const totalCount = Number(data.total_count || 0);
                    const page = Number(data.page || 1);
                    const totalPages = Number(data.total_pages || 1);
                    const offset = Number(data.offset || 0);
                    const startNum = totalFiltered > 0 ? offset + 1 : 0;
                    const endNum = totalFiltered > 0 ? offset + rowCount : 0;

                    if (infoEl) {
                        let html = totalFiltered > 0
                            ? `Showing <strong>${startNum}–${endNum}</strong> of <strong>${totalFiltered}</strong> candidates`
                            : `Showing <strong>0</strong> of <strong>0</strong> candidates`;
                        if (totalFiltered < totalCount) {
                            html += ` (filtered from ${totalCount} total)`;
                        }
                        infoEl.innerHTML = html;
                    }

                    if (!ctrlEl) return;
                    if (totalPages <= 1) {
                        ctrlEl.style.display = 'none';
                        ctrlEl.innerHTML = '';
                        return;
                    }

                    const pageHref = (p) => {
                        const qs = getAppFilterParams(p).toString();
                        return 'job-applications.php' + (qs ? '?' + qs : '');
                    };

                    let controlsHtml = '';
                    if (page > 1) {
                        controlsHtml += `<a href="${escapeAppHtml(pageHref(page - 1))}" onclick="event.preventDefault(); fetchAppsPage(${page - 1});" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; font-size: 0.82rem; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</a>`;
                    } else {
                        controlsHtml += `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</span>`;
                    }

                    const startPage = Math.max(1, page - 2);
                    const endPage = Math.min(totalPages, page + 2);
                    for (let p = startPage; p <= endPage; p++) {
                        if (p === page) {
                            controlsHtml += `<span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">${p}</span>`;
                        } else {
                            controlsHtml += `<a href="${escapeAppHtml(pageHref(p))}" onclick="event.preventDefault(); fetchAppsPage(${p});" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; font-size: 0.82rem; font-weight: 500; text-decoration: none;">${p}</a>`;
                        }
                    }

                    if (page < totalPages) {
                        controlsHtml += `<a href="${escapeAppHtml(pageHref(page + 1))}" onclick="event.preventDefault(); fetchAppsPage(${page + 1});" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; font-size: 0.82rem; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></a>`;
                    } else {
                        controlsHtml += `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed; display: inline-flex; align-items: center; gap: 4px;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></span>`;
                    }

                    ctrlEl.innerHTML = controlsHtml;
                    ctrlEl.style.display = 'flex';
                }

                async function fetchAppsPage(targetPage = 1) {
                    appsCurrentPage = targetPage;
                    updateClearAppsButton();

                    if (appsAbortController) {
                        appsAbortController.abort();
                    }
                    appsAbortController = new AbortController();

                    const urlParams = getAppFilterParams(targetPage);
                    const historyQs = urlParams.toString();
                    const fetchParams = new URLSearchParams(urlParams);
                    fetchParams.set('ajax', '1');

                    const tbody = document.getElementById('appsTableBody');
                    if (tbody) tbody.style.opacity = '0.55';

                    try {
                        const res = await fetch('job-applications.php?' + fetchParams.toString(), {
                            headers: { 'Accept': 'application/json' },
                            signal: appsAbortController.signal
                        });
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        const data = await res.json();
                        if (!data || !data.success) throw new Error('Invalid JSON payload');

                        appsCurrentPage = Number(data.page || 1);
                        renderAppsRows(data.rows);
                        renderAppsFooter(data);

                        const cleanUrl = 'job-applications.php' + (historyQs ? '?' + historyQs : '');
                        window.history.replaceState({ page: appsCurrentPage }, '', cleanUrl);
                        syncReturnUrls(historyQs);
                    } catch (err) {
                        if (err.name === 'AbortError') return;
                        window.location.href = 'job-applications.php' + (historyQs ? '?' + historyQs : '');
                    } finally {
                        if (tbody) tbody.style.opacity = '1';
                    }
                }

                function openApplicationDrawer(idOrObj) {
                    const app = (typeof idOrObj === 'object' && idOrObj !== null)
                        ? idOrObj
                        : (window.APPS_MAP[Number(idOrObj)] || null);
                    if (!app) return;

                    document.getElementById('drawerAvatar').innerText = getAppInitials(app.full_name);
                    document.getElementById('drawerAppIdBadge').innerText = 'APPLICATION #' + app.id;
                    document.getElementById('drawerCandidateName').innerText = app.full_name || 'Candidate';

                    document.getElementById('drawerEmailBtn').href = 'mailto:' + encodeURIComponent(app.email || '');
                    document.getElementById('drawerPhoneBtn').href = 'tel:' + (app.phone ? String(app.phone).replace(/[^0-9+]/g, '') : '');

                    document.getElementById('drawerJobTitle').innerText = app.job_title || 'General Career Application';
                    document.getElementById('drawerJobDept').innerHTML = '<i class="fa-solid fa-building" style="font-size: 11px; margin-right: 4px;"></i> ' + escapeAppHtml(app.department || 'Academic Faculty');

                    const dtParts = formatAppDateParts(app.applied_at);
                    document.getElementById('drawerAppliedDate').innerHTML = '<i class="fa-regular fa-calendar" style="font-size: 11px; margin-right: 4px;"></i> ' + escapeAppHtml(dtParts.date);

                    // Resume
                    const resumeBox = document.getElementById('resumeContainer');
                    if (app.resume_path) {
                        const fileUrl = APP_BASE_URL + '/' + String(app.resume_path).replace(/^\/+/, '');
                        resumeBox.innerHTML = `
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; border: 1px solid #bfdbfe; border-radius: 8px; background: #eff6ff;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <i class="fa-solid fa-file-pdf" style="font-size: 24px; color: #ef4444;"></i>
                                    <div>
                                        <div style="font-size: 0.85rem; font-weight: 600; color: #1e3a8a;">Resume File Attached</div>
                                        <div style="font-size: 0.74rem; color: #64748b;">PDF / Word Document</div>
                                    </div>
                                </div>
                                <div style="display: flex; gap: 8px;">
                                    <a href="${escapeAppHtml(fileUrl)}" target="_blank"
                                       style="height: 32px; padding: 0 12px; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.78rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Open
                                    </a>
                                </div>
                            </div>
                        `;
                    } else {
                        resumeBox.innerHTML = `
                            <div style="padding: 12px; border: 1px dashed #cbd5e1; border-radius: 8px; color: #94a3b8; font-size: 0.82rem; text-align: center;">
                                <i class="fa-regular fa-file-excel" style="margin-right: 6px;"></i> No resume document was uploaded with this application.
                            </div>
                        `;
                    }

                    // Cover letter
                    document.getElementById('drawerCoverLetter').innerText = app.cover_letter || 'No statement provided by candidate.';

                    // Status & Form IDs
                    document.getElementById('statusFormAppId').value = app.id;
                    document.getElementById('deleteFormAppId').value = app.id;
                    document.getElementById('drawerStatusSelect').value = app.status || 'new';
                    document.getElementById('drawerAdminNotes').value = app.admin_notes || '';

                    showDrawer();
                }

                function showDrawer() {
                    const overlay = document.getElementById('applicantDrawerOverlay');
                    const drawer = document.getElementById('applicantDrawer');
                    overlay.style.visibility = 'visible';
                    overlay.style.opacity = '1';
                    drawer.style.transform = 'translateX(0)';
                    document.body.style.overflow = 'hidden';
                }

                function closeApplicantDrawer() {
                    const overlay = document.getElementById('applicantDrawerOverlay');
                    const drawer = document.getElementById('applicantDrawer');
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
                        closeApplicantDrawer();
                    }
                });

                // Auto-open drawer when navigated from a notification (?open_id=...)
                document.addEventListener('DOMContentLoaded', function() {
                    const openId = new URLSearchParams(window.location.search).get('open_id');
                    if (openId && window.APPS_MAP && window.APPS_MAP[Number(openId)]) {
                        openApplicationDrawer(Number(openId));
                    }
                });
            </script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
