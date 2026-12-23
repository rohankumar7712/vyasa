<?php
// ========================================================
// ADMIN JOBS & CAREERS MANAGEMENT
// Fully Database Integrated, Filterable, Interactive Slide-Over Drawer
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/includes/auth-guard.php';
require_once __DIR__ . '/includes/admin-pagination.php';

$admin_page_title = "Careers & Vacancies";
$breadcrumb = "Careers & Vacancies";
$active_admin_page = "careers";

$pdo = get_db_connection();

// Filters & Search
$searchQuery      = trim($_GET['q'] ?? '');
$departmentFilter = trim($_GET['dept'] ?? '');
$statusFilter     = trim($_GET['status'] ?? '');
$sortFilter       = trim($_GET['sort'] ?? 'newest');
$perPageRaw       = (int)($_GET['per_page'] ?? 10);
$perPage          = in_array($perPageRaw, [5, 10, 15, 25, 50], true) ? $perPageRaw : 10;

$whereClause = "WHERE 1=1";
$params = [];

if (!empty($searchQuery)) {
    $whereClause .= " AND (j.title LIKE :q OR j.department LIKE :q OR j.location LIKE :q OR j.description LIKE :q)";
    $params[':q'] = '%' . $searchQuery . '%';
}

if (!empty($departmentFilter)) {
    $whereClause .= " AND j.department = :dept";
    $params[':dept'] = $departmentFilter;
}

if (!empty($statusFilter)) {
    $whereClause .= " AND j.status = :status";
    $params[':status'] = $statusFilter;
}

// Sorting logic
$orderBy = "j.created_at DESC";
if ($sortFilter === 'oldest') {
    $orderBy = "j.created_at ASC";
} elseif ($sortFilter === 'title_asc') {
    $orderBy = "j.title ASC";
} elseif ($sortFilter === 'most_apps') {
    $orderBy = "applicant_count DESC, j.created_at DESC";
}

// Fetch Filtered Jobs (Server-Side Paginated)
$selectJobsSql = "SELECT j.*, (SELECT COUNT(*) FROM job_applications ja WHERE ja.job_id = j.id) AS applicant_count";
$pag = admin_paginate_sql($pdo, $selectJobsSql, "FROM jobs j $whereClause", $orderBy, $params, $perPage);
$jobs = $pag['rows'];

// Overall Metrics (Combined Query)
$jobMetrics = $pdo->query("SELECT COUNT(*) AS total, SUM(status = 'active') AS active_cnt, SUM(status = 'closed') AS closed_cnt FROM jobs")->fetch(PDO::FETCH_ASSOC);
$totalJobsCount   = (int)($jobMetrics['total'] ?? 0);
$activeJobsCount  = (int)($jobMetrics['active_cnt'] ?? 0);
$closedJobsCount  = (int)($jobMetrics['closed_cnt'] ?? 0);
$totalApplicants  = (int)$pdo->query("SELECT COUNT(*) FROM job_applications")->fetchColumn();

// Client-Side AJAX Pagination JSON Endpoint
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success'        => true,
        'rows'           => $jobs,
        'page'           => (int)$pag['page'],
        'per_page'       => (int)$pag['per_page'],
        'offset'         => (int)$pag['offset'],
        'total_filtered' => (int)$pag['total_filtered'],
        'total_pages'    => (int)$pag['total_pages'],
        'total_count'    => $totalJobsCount,
        'active_count'   => $activeJobsCount,
        'closed_count'   => $closedJobsCount,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Fetch unique departments for filter dropdown
$departments = $pdo->query("SELECT DISTINCT department FROM jobs WHERE department IS NOT NULL AND department != '' ORDER BY department ASC")->fetchAll(PDO::FETCH_COLUMN);

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 24px;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Careers & Vacancies</h1>
                            <i class="fa-solid fa-briefcase title-icon"></i>
                        </div>
                        <div class="page-stats-subtitle">
                            <span><?php echo $totalJobsCount; ?> Total Vacancies</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-green"><?php echo $activeJobsCount; ?> Active Postings</span>
                            <span class="dot-separator">•</span>
                            <span style="color: #64748b;"><?php echo $closedJobsCount; ?> Closed</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-blue"><?php echo $totalApplicants; ?> Total Applicants</span>
                        </div>
                    </div>
                    <div class="header-actions" style="display: flex; gap: 10px; align-items: center;">
                        <a href="<?php echo BASE_URL; ?>/admin/job-applications.php" 
                           style="height: 40px; padding: 0 16px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; color: #334155; font-size: 0.85rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-sizing: border-box; transition: all 0.2s;">
                            <i class="fa-solid fa-users" style="color: #0284c7;"></i> Candidate Applicants (<?php echo $totalApplicants; ?>)
                        </a>
                        <?php if (admin_can('careers', 'create')): ?>
                        <button onclick="openJobDrawer()" type="button"
                                style="height: 40px; padding: 0 18px; background: #002b7f; border: 1px solid #002b7f; border-radius: 8px; color: #ffffff; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-sizing: border-box; box-shadow: 0 2px 4px rgba(0,43,127,0.15); transition: all 0.2s;">
                            <i class="fa-solid fa-plus"></i> Post a Job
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

            <!-- Main Vacancies Card (Flush 100% width, perfectly aligned with header) -->
            <section class="card" style="padding: 0; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; margin: 0; width: 100%; box-sizing: border-box; background: #ffffff;">
                
                <!-- Filters Toolbar (Single uniform 4-sided borders, zero nested double borders) -->
                <div style="padding: 16px 20px; background: #ffffff; border-bottom: 1px solid #e2e8f0;">
                    <form id="jobsFilterForm" method="GET" action="jobs.php" onsubmit="event.preventDefault(); fetchJobsPage(1);" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; margin: 0;">
                        
                        <!-- Search Box -->
                        <div style="position: relative; flex: 1; min-width: 240px; max-width: 380px;">
                            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.85rem; pointer-events: none;"></i>
                            <input type="text" id="jobSearchInput" name="q" value="<?php echo e($searchQuery); ?>" placeholder="Search job title, department, location..." 
                                   oninput="handleJobSearchInput()"
                                   style="width: 100%; height: 40px; padding: 0 14px 0 38px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #1e293b; outline: none; background: #ffffff; box-sizing: border-box; transition: border-color 0.2s;"
                                   onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                        </div>

                        <!-- Dropdown Filters Group -->
                        <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                            <!-- Department Filter -->
                            <select id="deptFilterSelect" name="dept" onchange="fetchJobsPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?php echo e($dept); ?>" <?php echo $departmentFilter === $dept ? 'selected' : ''; ?>>
                                        <?php echo e($dept); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <!-- Status Filter -->
                            <select id="statusFilterSelect" name="status" onchange="fetchJobsPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="">All Statuses</option>
                                <option value="active" <?php echo $statusFilter === 'active' ? 'selected' : ''; ?>>Active Only</option>
                                <option value="closed" <?php echo $statusFilter === 'closed' ? 'selected' : ''; ?>>Closed / Archived</option>
                            </select>

                            <!-- Sort Filter -->
                            <select id="sortFilterSelect" name="sort" onchange="fetchJobsPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="newest" <?php echo $sortFilter === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="oldest" <?php echo $sortFilter === 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
                                <option value="title_asc" <?php echo $sortFilter === 'title_asc' ? 'selected' : ''; ?>>Role Title (A-Z)</option>
                                <option value="most_apps" <?php echo $sortFilter === 'most_apps' ? 'selected' : ''; ?>>Most Applicants</option>
                            </select>

                            <!-- Per Page Selector -->
                            <select id="perPageSelect" name="per_page" onchange="fetchJobsPage(1)" title="Rows per page"
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <?php foreach ([5, 10, 15, 25, 50] as $ppOpt): ?>
                                    <option value="<?php echo $ppOpt; ?>" <?php echo $perPage === $ppOpt ? 'selected' : ''; ?>>
                                        <?php echo $ppOpt; ?> / page
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <?php $hasActiveJobFilters = !empty($searchQuery) || !empty($departmentFilter) || !empty($statusFilter) || $sortFilter !== 'newest' || $perPage !== 10; ?>
                            <a id="clearJobsFilterBtn" href="jobs.php" onclick="event.preventDefault(); resetJobFilters();"
                               style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #475569; font-size: 0.85rem; font-weight: 600; text-decoration: none; display: <?php echo $hasActiveJobFilters ? 'inline-flex' : 'none'; ?>; align-items: center; gap: 6px; box-sizing: border-box;">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Table Area (Optimized to guarantee full visibility without horizontal scroll on desktop) -->
                <div class="jobs-table-container" style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <style>
                        .jobs-table-container::-webkit-scrollbar {
                            height: 6px;
                        }
                        .jobs-table-container::-webkit-scrollbar-track {
                            background: #f8fafc;
                        }
                        .jobs-table-container::-webkit-scrollbar-thumb {
                            background: #cbd5e1;
                            border-radius: 4px;
                        }
                        .jobs-table-container::-webkit-scrollbar-thumb:hover {
                            background: #94a3b8;
                        }
                    </style>
                    <table style="width: 100%; min-width: 880px; border-collapse: collapse; text-align: left; margin: 0;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 30%;">ROLE TITLE & DEPARTMENT</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 20%;">TYPE & LOCATION</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 14%;">EXPERIENCE</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 14%;">APPLICANTS</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 10%;">STATUS</th>
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 12%; text-align: center;">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="jobsTableBody">
                            <?php if (empty($jobs)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                        <i class="fa-solid fa-briefcase" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                        <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No job postings found</strong>
                                        <span style="font-size: 0.88rem;">Try adjusting your filters or click "Post a Job" to publish a new opening.</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($jobs as $j): ?>
                                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                        <!-- Role Title & Department -->
                                        <td style="padding: 12px 16px; vertical-align: middle;">
                                            <div style="display: flex; align-items: center; gap: 12px;">
                                                <div style="width: 38px; height: 38px; border-radius: 8px; background: #eff6ff; color: #1d4ed8; font-size: 16px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #bfdbfe;">
                                                    <i class="fa-solid fa-graduation-cap"></i>
                                                </div>
                                                <div style="min-width: 0;">
                                                    <a href="javascript:void(0)" onclick="editJobDrawer(<?php echo (int)$j['id']; ?>)" 
                                                       style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block; line-height: 1.35;">
                                                        <?php echo e($j['title']); ?>
                                                    </a>
                                                    <div style="display: flex; align-items: center; gap: 6px; margin-top: 3px; flex-wrap: wrap;">
                                                        <span style="display: inline-block; font-size: 0.74rem; color: #64748b; background: #f1f5f9; padding: 1px 7px; border-radius: 4px; border: 1px solid #e2e8f0;">
                                                            <?php echo e($j['department'] ?? 'Academic Faculty'); ?>
                                                        </span>
                                                        <span style="font-size: 0.72rem; color: #94a3b8;">
                                                            Posted <?php echo date('d M Y', strtotime($j['created_at'])); ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Type & Location -->
                                        <td style="padding: 12px 14px; vertical-align: middle;">
                                            <span style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155;">
                                                <?php echo e($j['job_type'] ?? 'Full-time'); ?>
                                            </span>
                                            <span style="display: inline-flex; align-items: center; gap: 4px; font-size: 0.76rem; color: #64748b; margin-top: 2px;">
                                                <i class="fa-solid fa-location-dot" style="font-size: 11px; color: #94a3b8;"></i> <?php echo e($j['location'] ?? 'Bengaluru Campus'); ?>
                                            </span>
                                        </td>

                                        <!-- Experience -->
                                        <td style="padding: 12px 14px; vertical-align: middle; font-size: 0.84rem; color: #334155; font-weight: 500;">
                                            <?php echo e($j['experience'] ?? '2+ Years'); ?>
                                        </td>

                                        <!-- Applicants -->
                                        <td style="padding: 12px 14px; vertical-align: middle;">
                                            <a href="<?php echo BASE_URL; ?>/admin/job-applications.php?job_id=<?php echo (int)$j['id']; ?>" 
                                               style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 6px; font-size: 0.78rem; font-weight: 600; background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; text-decoration: none; transition: all 0.2s;"
                                               title="View candidate applications for this role">
                                                <i class="fa-solid fa-users" style="font-size: 11px;"></i> <?php echo (int)$j['applicant_count']; ?> Candidates
                                            </a>
                                        </td>

                                        <!-- Status -->
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                            <?php if ($j['status'] === 'active'): ?>
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;">
                                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e;"></span> Active
                                                </span>
                                            <?php else: ?>
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;">
                                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #94a3b8;"></span> Closed
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Actions -->
                                        <td style="padding: 12px 16px; vertical-align: middle; text-align: center; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                <?php if (admin_can('careers', 'edit')): ?>
                                                <!-- Edit Drawer Button -->
                                                <button type="button" onclick="editJobDrawer(<?php echo (int)$j['id']; ?>)" 
                                                        style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                        title="Edit Job Vacancy">
                                                    <i class="fa-regular fa-pen-to-square" style="font-size: 13px;"></i>
                                                </button>

                                                <!-- Toggle Status -->
                                                <form method="POST" action="handlers/job-handler.php" style="margin: 0; display: inline;">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="toggle_status">
                                                    <input type="hidden" name="id" value="<?php echo (int)$j['id']; ?>">
                                                    <button type="submit" 
                                                            style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: <?php echo $j['status'] === 'active' ? '#16a34a' : '#94a3b8'; ?>; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                            title="<?php echo $j['status'] === 'active' ? 'Mark as Closed' : 'Mark as Active'; ?>">
                                                        <i class="fa-solid <?php echo $j['status'] === 'active' ? 'fa-toggle-on' : 'fa-toggle-off'; ?>" style="font-size: 15px;"></i>
                                                    </button>
                                                </form>
                                                <?php endif; ?>

                                                <?php if (admin_can('careers', 'delete')): ?>
                                                <!-- Delete Posting -->
                                                <form method="POST" action="handlers/job-handler.php" style="margin: 0; display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete this job opening? All applicant associations may be affected.');">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="delete_job">
                                                    <input type="hidden" name="id" value="<?php echo (int)$j['id']; ?>">
                                                    <button type="submit" 
                                                            style="width: 32px; height: 32px; border-radius: 6px; background: #fff5f5; border: 1px solid #fed7d7; color: #e53e3e; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                            title="Delete Vacancy">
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

                <!-- Hybrid Server-Side & Client-Side Pagination Footer -->
                <?php
                    $startNum = $pag['total_filtered'] > 0 ? $pag['offset'] + 1 : 0;
                    $endNum   = $pag['total_filtered'] > 0 ? $pag['offset'] + count($jobs) : 0;
                ?>
                <div id="jobsPaginationFooter" class="table-footer" style="padding: 16px 20px; background: #ffffff; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
                    <div id="jobsPaginationInfo" class="footer-pagination-info" style="font-size: 0.85rem; color: #64748b;">
                        <?php if ($pag['total_filtered'] > 0): ?>
                            Showing <strong><?php echo $startNum; ?>–<?php echo $endNum; ?></strong> of <strong><?php echo (int)$pag['total_filtered']; ?></strong> career openings
                        <?php else: ?>
                            Showing <strong>0</strong> of <strong>0</strong> career openings
                        <?php endif; ?>
                        <?php if ($pag['total_filtered'] < $totalJobsCount): ?>
                            (filtered from <?php echo $totalJobsCount; ?> total)
                        <?php endif; ?>
                    </div>

                    <div id="jobsPaginationControls" class="pagination-controls" style="display: <?php echo $pag['total_pages'] > 1 ? 'flex' : 'none'; ?>; gap: 6px; align-items: center; flex-wrap: wrap;">
                        <?php if ($pag['total_pages'] > 1): ?>
                            <?php if ($pag['page'] > 1): ?>
                                <a href="<?php echo e(admin_pagination_url($pag['page'] - 1)); ?>"
                                   onclick="event.preventDefault(); fetchJobsPage(<?php echo $pag['page'] - 1; ?>);"
                                   style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </a>
                            <?php else: ?>
                                <span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </span>
                            <?php endif; ?>

                            <?php
                                $startPage = max(1, $pag['page'] - 2);
                                $endPage   = min($pag['total_pages'], $pag['page'] + 2);
                                for ($p = $startPage; $p <= $endPage; $p++):
                            ?>
                                <?php if ($p === $pag['page']): ?>
                                    <span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">
                                        <?php echo $p; ?>
                                    </span>
                                <?php else: ?>
                                    <a href="<?php echo e(admin_pagination_url($p)); ?>"
                                       onclick="event.preventDefault(); fetchJobsPage(<?php echo $p; ?>);"
                                       style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                        <?php echo $p; ?>
                                    </a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($pag['page'] < $pag['total_pages']): ?>
                                <a href="<?php echo e(admin_pagination_url($pag['page'] + 1)); ?>"
                                   onclick="event.preventDefault(); fetchJobsPage(<?php echo $pag['page'] + 1; ?>);"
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

            <!-- ========================================== -->
            <!-- SLIDE-OVER DRAWER (RIGHT TO LEFT) FOR JOBS -->
            <!-- ========================================== -->
            <div id="jobDrawerOverlay" onclick="closeJobDrawer()" 
                 style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); z-index: 1050; opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease; backdrop-filter: blur(2px);">
            </div>

            <div id="jobDrawer" 
                 style="position: fixed; top: 0; right: 0; bottom: 0; width: 100%; max-width: 580px; background: #ffffff; z-index: 1051; box-shadow: -8px 0 32px rgba(0,0,0,0.15); transform: translateX(100%); transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column; box-sizing: border-box;">
                
                <!-- Drawer Header -->
                <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; background: #f8fafc; flex-shrink: 0;">
                    <div>
                        <span id="drawerBadge" style="display: inline-block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 2px 8px; border-radius: 4px; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; margin-bottom: 4px;">
                            NEW VACANCY
                        </span>
                        <h2 id="drawerTitle" style="margin: 0; font-size: 1.15rem; color: #0f172a; font-weight: 700; line-height: 1.3;">
                            Post New Job Opportunity
                        </h2>
                    </div>
                    <button type="button" onclick="closeJobDrawer()" 
                            style="width: 36px; height: 36px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #64748b; font-size: 16px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s;"
                            aria-label="Close drawer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <!-- Drawer Form Body -->
                <form id="jobForm" method="POST" action="handlers/job-handler.php" style="display: flex; flex-direction: column; flex: 1; overflow: hidden; margin: 0;">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" id="formAction" value="save_job">
                    <input type="hidden" name="id" id="jobId" value="">

                    <div style="padding: 24px; overflow-y: auto; flex: 1; display: flex; flex-direction: column; gap: 18px;">
                        
                        <!-- Title -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Job Title <span style="color: #ef4444;">*</span>
                            </label>
                            <input type="text" name="title" id="jobTitle" required placeholder="e.g. Senior Secondary Mathematics Educator" 
                                   style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box; transition: border-color 0.2s;"
                                   onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                        </div>

                        <!-- Category & Department -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Career Category <span style="color: #ef4444;">*</span>
                                </label>
                                <select name="category" id="jobCategory" required 
                                        style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; background: #ffffff; cursor: pointer; box-sizing: border-box;">
                                    <option value="Faculty">Faculty & Teaching (Intellectual Brilliance)</option>
                                    <option value="Administrative">Administrative & Operations (Support Ecosystem)</option>
                                    <option value="Athletics">Sports & Athletics (Championship Spirit)</option>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Department / Program
                                </label>
                                <input type="text" name="department" id="jobDepartment" placeholder="e.g. High School (Grades 9-10 & CBSE)" 
                                       style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box; transition: border-color 0.2s;"
                                       onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                            </div>
                        </div>

                        <!-- Employment Type & Experience -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Job Type
                                </label>
                                <select name="job_type" id="jobType" 
                                        style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; background: #ffffff; cursor: pointer; box-sizing: border-box;">
                                    <option value="Full-time">Full-Time</option>
                                    <option value="Part-time">Part-Time</option>
                                    <option value="Contractual">Contractual</option>
                                    <option value="Visiting Faculty">Visiting Faculty</option>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Experience Required
                                </label>
                                <input type="text" name="experience" id="jobExperience" placeholder="e.g. 5+ Years" 
                                       style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box; transition: border-color 0.2s;"
                                       onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                            </div>
                        </div>

                        <!-- Location & Status -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Campus Location
                                </label>
                                <input type="text" name="location" id="jobLocation" value="Bengaluru Campus" 
                                       style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box; transition: border-color 0.2s;"
                                       onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Posting Status
                                </label>
                                <select name="status" id="jobStatus" 
                                        style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; background: #ffffff; cursor: pointer; box-sizing: border-box;">
                                    <option value="active">Active (Published)</option>
                                    <option value="closed">Closed (Archived)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Deadline -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Application Deadline (Optional)
                            </label>
                            <input type="date" name="deadline" id="jobDeadline" 
                                   style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box;">
                        </div>

                        <!-- Description -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Role Description & Responsibilities <span style="color: #ef4444;">*</span>
                            </label>
                            <textarea name="description" id="jobDesc" required rows="4" placeholder="Detail key responsibilities, curriculum scope, classroom expectations..." 
                                      style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; font-family: inherit; line-height: 1.5; outline: none; box-sizing: border-box; resize: vertical;"
                                      onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'"></textarea>
                        </div>

                        <!-- Requirements -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Qualifications & Prerequisites
                            </label>
                            <textarea name="requirements" id="jobReq" rows="3" placeholder="e.g. Master's degree in subject area, B.Ed required, experience with board curriculum..." 
                                      style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; font-family: inherit; line-height: 1.5; outline: none; box-sizing: border-box; resize: vertical;"
                                      onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'"></textarea>
                        </div>

                    </div>

                    <!-- Drawer Footer Actions -->
                    <div style="padding: 16px 24px; border-top: 1px solid #e2e8f0; background: #f8fafc; display: flex; align-items: center; justify-content: flex-end; gap: 12px; flex-shrink: 0;">
                        <button type="button" onclick="closeJobDrawer()" 
                                style="height: 40px; padding: 0 16px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #475569; font-size: 0.85rem; font-weight: 600; cursor: pointer;">
                            Cancel
                        </button>
                        <button type="submit" id="submitBtn" 
                                style="height: 40px; padding: 0 20px; border: 1px solid #002b7f; border-radius: 8px; background: #002b7f; color: #ffffff; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 4px rgba(0,43,127,0.15);">
                            <i class="fa-solid fa-check"></i> <span id="submitBtnText">Publish Vacancy</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Drawer & Hybrid Pagination JavaScript Interactions -->
            <script>
                const JOB_BASE_URL = <?php echo json_encode(BASE_URL); ?>;
                const JOB_CSRF = <?php echo json_encode(csrf_token()); ?>;
                const JOB_CAN_EDIT = <?php echo admin_can('careers', 'edit') ? 'true' : 'false'; ?>;
                const JOB_CAN_DELETE = <?php echo admin_can('careers', 'delete') ? 'true' : 'false'; ?>;
                window.JOBS_MAP = <?php
                    $jobsMap = [];
                    foreach ($jobs as $jobRow) {
                        $jobsMap[(int)$jobRow['id']] = $jobRow;
                    }
                    echo json_encode($jobsMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                ?> || {};

                let jobsCurrentPage = <?php echo (int)$pag['page']; ?>;
                let jobsSearchTimer = null;
                let jobsAbortController = null;

                function escapeJobHtml(str) {
                    return String(str ?? '')
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#39;');
                }

                function formatJobDate(dateStr) {
                    if (!dateStr) return '—';
                    const d = new Date(String(dateStr).replace(' ', 'T'));
                    if (isNaN(d.getTime())) return String(dateStr);
                    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    const day = String(d.getDate()).padStart(2, '0');
                    return `${day} ${months[d.getMonth()]} ${d.getFullYear()}`;
                }

                function getJobFilterParams(targetPage) {
                    const params = new URLSearchParams();
                    const q        = (document.getElementById('jobSearchInput')?.value || '').trim();
                    const dept     = document.getElementById('deptFilterSelect')?.value || '';
                    const status   = document.getElementById('statusFilterSelect')?.value || '';
                    const sort     = document.getElementById('sortFilterSelect')?.value || 'newest';
                    const perPage  = document.getElementById('perPageSelect')?.value || '10';

                    if (q) params.set('q', q);
                    if (dept) params.set('dept', dept);
                    if (status) params.set('status', status);
                    if (sort && sort !== 'newest') params.set('sort', sort);
                    if (perPage && perPage !== '10') params.set('per_page', perPage);
                    if (targetPage && targetPage > 1) params.set('page', String(targetPage));
                    return params;
                }

                function updateClearJobsButton() {
                    const btn = document.getElementById('clearJobsFilterBtn');
                    if (!btn) return;
                    const q       = (document.getElementById('jobSearchInput')?.value || '').trim();
                    const dept    = document.getElementById('deptFilterSelect')?.value || '';
                    const status  = document.getElementById('statusFilterSelect')?.value || '';
                    const sort    = document.getElementById('sortFilterSelect')?.value || 'newest';
                    const perPage = document.getElementById('perPageSelect')?.value || '10';
                    const hasFilters = Boolean(q || dept || status || sort !== 'newest' || perPage !== '10');
                    btn.style.display = hasFilters ? 'inline-flex' : 'none';
                }

                function handleJobSearchInput() {
                    updateClearJobsButton();
                    clearTimeout(jobsSearchTimer);
                    jobsSearchTimer = setTimeout(() => {
                        fetchJobsPage(1);
                    }, 260);
                }

                function resetJobFilters() {
                    const qEl = document.getElementById('jobSearchInput');
                    const dEl = document.getElementById('deptFilterSelect');
                    const sEl = document.getElementById('statusFilterSelect');
                    const oEl = document.getElementById('sortFilterSelect');
                    const pEl = document.getElementById('perPageSelect');
                    if (qEl) qEl.value = '';
                    if (dEl) dEl.value = '';
                    if (sEl) sEl.value = '';
                    if (oEl) oEl.value = 'newest';
                    if (pEl) pEl.value = '10';
                    updateClearJobsButton();
                    fetchJobsPage(1);
                }

                function renderJobsRows(rows) {
                    const tbody = document.getElementById('jobsTableBody');
                    if (!tbody) return;

                    window.JOBS_MAP = {};
                    if (!Array.isArray(rows) || rows.length === 0) {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                    <i class="fa-solid fa-briefcase" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                    <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No job postings found</strong>
                                    <span style="font-size: 0.88rem;">Try adjusting your filters or click "Post a Job" to publish a new opening.</span>
                                </td>
                            </tr>
                        `;
                        return;
                    }

                    tbody.innerHTML = rows.map(j => {
                        const id = Number(j.id);
                        window.JOBS_MAP[id] = j;
                        const isActive = j.status === 'active';
                        const statusHtml = isActive
                            ? `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e;"></span> Active</span>`
                            : `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #94a3b8;"></span> Closed</span>`;

                        return `
                            <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                <td style="padding: 12px 16px; vertical-align: middle;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 38px; height: 38px; border-radius: 8px; background: #eff6ff; color: #1d4ed8; font-size: 16px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #bfdbfe;">
                                            <i class="fa-solid fa-graduation-cap"></i>
                                        </div>
                                        <div style="min-width: 0;">
                                            <a href="javascript:void(0)" onclick="editJobDrawer(${id})"
                                               style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block; line-height: 1.35;">
                                                ${escapeJobHtml(j.title)}
                                            </a>
                                            <div style="display: flex; align-items: center; gap: 6px; margin-top: 3px; flex-wrap: wrap;">
                                                <span style="display: inline-block; font-size: 0.74rem; color: #64748b; background: #f1f5f9; padding: 1px 7px; border-radius: 4px; border: 1px solid #e2e8f0;">
                                                    ${escapeJobHtml(j.department || 'Academic Faculty')}
                                                </span>
                                                <span style="font-size: 0.72rem; color: #94a3b8;">
                                                    Posted ${escapeJobHtml(formatJobDate(j.created_at))}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle;">
                                    <span style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155;">
                                        ${escapeJobHtml(j.job_type || 'Full-time')}
                                    </span>
                                    <span style="display: inline-flex; align-items: center; gap: 4px; font-size: 0.76rem; color: #64748b; margin-top: 2px;">
                                        <i class="fa-solid fa-location-dot" style="font-size: 11px; color: #94a3b8;"></i> ${escapeJobHtml(j.location || 'Bengaluru Campus')}
                                    </span>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; font-size: 0.84rem; color: #334155; font-weight: 500;">
                                    ${escapeJobHtml(j.experience || '2+ Years')}
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle;">
                                    <a href="${escapeJobHtml(JOB_BASE_URL)}/admin/job-applications.php?job_id=${id}"
                                       style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 6px; font-size: 0.78rem; font-weight: 600; background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; text-decoration: none; transition: all 0.2s;"
                                       title="View candidate applications for this role">
                                        <i class="fa-solid fa-users" style="font-size: 11px;"></i> ${Number(j.applicant_count || 0)} Candidates
                                    </a>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                    ${statusHtml}
                                </td>
                                <td style="padding: 12px 16px; vertical-align: middle; text-align: center; white-space: nowrap;">
                                    <div style="display: inline-flex; align-items: center; gap: 6px;">
                                        ${JOB_CAN_EDIT ? `
                                        <button type="button" onclick="editJobDrawer(${id})"
                                                style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                title="Edit Job Vacancy">
                                            <i class="fa-regular fa-pen-to-square" style="font-size: 13px;"></i>
                                        </button>
                                        <form method="POST" action="handlers/job-handler.php" style="margin: 0; display: inline;">
                                            <input type="hidden" name="csrf_token" value="${escapeJobHtml(JOB_CSRF)}">
                                            <input type="hidden" name="action" value="toggle_status">
                                            <input type="hidden" name="id" value="${id}">
                                            <button type="submit"
                                                    style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: ${isActive ? '#16a34a' : '#94a3b8'}; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                    title="${isActive ? 'Mark as Closed' : 'Mark as Active'}">
                                                <i class="fa-solid ${isActive ? 'fa-toggle-on' : 'fa-toggle-off'}" style="font-size: 15px;"></i>
                                            </button>
                                        </form>` : ''}
                                        ${JOB_CAN_DELETE ? `
                                        <form method="POST" action="handlers/job-handler.php" style="margin: 0; display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete this job opening? All applicant associations may be affected.');">
                                            <input type="hidden" name="csrf_token" value="${escapeJobHtml(JOB_CSRF)}">
                                            <input type="hidden" name="action" value="delete_job">
                                            <input type="hidden" name="id" value="${id}">
                                            <button type="submit"
                                                    style="width: 32px; height: 32px; border-radius: 6px; background: #fff5f5; border: 1px solid #fed7d7; color: #e53e3e; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                    title="Delete Vacancy">
                                                <i class="fa-regular fa-trash-can" style="font-size: 13px;"></i>
                                            </button>
                                        </form>` : ''}
                                    </div>
                                </td>
                            </tr>
                        `;
                    }).join('');
                }

                function renderJobsFooter(data) {
                    const infoEl = document.getElementById('jobsPaginationInfo');
                    const ctrlEl = document.getElementById('jobsPaginationControls');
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
                            ? `Showing <strong>${startNum}–${endNum}</strong> of <strong>${totalFiltered}</strong> career openings`
                            : `Showing <strong>0</strong> of <strong>0</strong> career openings`;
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
                        const qs = getJobFilterParams(p).toString();
                        return 'jobs.php' + (qs ? '?' + qs : '');
                    };

                    let controlsHtml = '';
                    if (page > 1) {
                        controlsHtml += `<a href="${escapeJobHtml(pageHref(page - 1))}" onclick="event.preventDefault(); fetchJobsPage(${page - 1});" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</a>`;
                    } else {
                        controlsHtml += `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</span>`;
                    }

                    const startPage = Math.max(1, page - 2);
                    const endPage = Math.min(totalPages, page + 2);
                    for (let p = startPage; p <= endPage; p++) {
                        if (p === page) {
                            controlsHtml += `<span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">${p}</span>`;
                        } else {
                            controlsHtml += `<a href="${escapeJobHtml(pageHref(p))}" onclick="event.preventDefault(); fetchJobsPage(${p});" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">${p}</a>`;
                        }
                    }

                    if (page < totalPages) {
                        controlsHtml += `<a href="${escapeJobHtml(pageHref(page + 1))}" onclick="event.preventDefault(); fetchJobsPage(${page + 1});" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></a>`;
                    } else {
                        controlsHtml += `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></span>`;
                    }

                    ctrlEl.innerHTML = controlsHtml;
                    ctrlEl.style.display = 'flex';
                }

                async function fetchJobsPage(targetPage = 1) {
                    jobsCurrentPage = targetPage;
                    updateClearJobsButton();

                    if (jobsAbortController) {
                        jobsAbortController.abort();
                    }
                    jobsAbortController = new AbortController();

                    const urlParams = getJobFilterParams(targetPage);
                    const historyQs = urlParams.toString();
                    const fetchParams = new URLSearchParams(urlParams);
                    fetchParams.set('ajax', '1');

                    const tbody = document.getElementById('jobsTableBody');
                    if (tbody) tbody.style.opacity = '0.55';

                    try {
                        const res = await fetch('jobs.php?' + fetchParams.toString(), {
                            headers: { 'Accept': 'application/json' },
                            signal: jobsAbortController.signal
                        });
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        const data = await res.json();
                        if (!data || !data.success) throw new Error('Invalid JSON payload');

                        jobsCurrentPage = Number(data.page || 1);
                        renderJobsRows(data.rows);
                        renderJobsFooter(data);

                        const cleanUrl = 'jobs.php' + (historyQs ? '?' + historyQs : '');
                        window.history.replaceState({ page: jobsCurrentPage }, '', cleanUrl);
                    } catch (err) {
                        if (err.name === 'AbortError') return;
                        window.location.href = 'jobs.php' + (historyQs ? '?' + historyQs : '');
                    } finally {
                        if (tbody) tbody.style.opacity = '1';
                    }
                }

                function openJobDrawer() {
                    document.getElementById('drawerBadge').innerText = 'NEW VACANCY';
                    document.getElementById('drawerTitle').innerText = 'Post New Job Opportunity';
                    document.getElementById('formAction').value = 'save_job';
                    document.getElementById('jobId').value = '';
                    document.getElementById('jobTitle').value = '';
                    document.getElementById('jobCategory').value = 'Faculty';
                    document.getElementById('jobDepartment').value = 'High School (Grades 9-10 & CBSE)';
                    document.getElementById('jobType').value = 'Full-time';
                    document.getElementById('jobExperience').value = '5+ Years';
                    document.getElementById('jobLocation').value = 'VIS Main Campus, Bengaluru';
                    document.getElementById('jobStatus').value = 'active';
                    document.getElementById('jobDeadline').value = '';
                    document.getElementById('jobDesc').value = '';
                    document.getElementById('jobReq').value = '';
                    document.getElementById('submitBtnText').innerText = 'Publish Vacancy';

                    showDrawer();
                }

                function editJobDrawer(idOrObj) {
                    const job = (typeof idOrObj === 'object' && idOrObj !== null)
                        ? idOrObj
                        : (window.JOBS_MAP[Number(idOrObj)] || null);
                    if (!job) return;

                    document.getElementById('drawerBadge').innerText = 'EDIT VACANCY #' + job.id;
                    document.getElementById('drawerTitle').innerText = 'Edit ' + job.title;
                    document.getElementById('formAction').value = 'save_job';
                    document.getElementById('jobId').value = job.id;
                    document.getElementById('jobTitle').value = job.title || '';
                    document.getElementById('jobCategory').value = job.category || 'Faculty';
                    document.getElementById('jobDepartment').value = job.department || '';
                    document.getElementById('jobType').value = job.job_type || 'Full-time';
                    document.getElementById('jobExperience').value = job.experience || '';
                    document.getElementById('jobLocation').value = job.location || 'Bengaluru Campus';
                    document.getElementById('jobStatus').value = job.status || 'active';
                    document.getElementById('jobDeadline').value = job.deadline || '';
                    document.getElementById('jobDesc').value = job.description || '';
                    document.getElementById('jobReq').value = job.requirements || '';
                    document.getElementById('submitBtnText').innerText = 'Update Vacancy';

                    showDrawer();
                }

                function showDrawer() {
                    const overlay = document.getElementById('jobDrawerOverlay');
                    const drawer = document.getElementById('jobDrawer');
                    overlay.style.visibility = 'visible';
                    overlay.style.opacity = '1';
                    drawer.style.transform = 'translateX(0)';
                    document.body.style.overflow = 'hidden';
                }

                function closeJobDrawer() {
                    const overlay = document.getElementById('jobDrawerOverlay');
                    const drawer = document.getElementById('jobDrawer');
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
                        closeJobDrawer();
                    }
                });
            </script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
