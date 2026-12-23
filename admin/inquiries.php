<?php
// ========================================================
// ADMIN INQUIRIES & LEADS MANAGEMENT
// Fully Database Integrated, Filterable, Paginated & Interactive
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/includes/auth-guard.php';
require_once __DIR__ . '/includes/admin-pagination.php';

$admin_page_title = "Inquiries & Leads Desk";
$breadcrumb = "Inquiries & Leads";
$active_admin_page = "inquiries";

$pdo = get_db_connection();

// Filter & Search Parameters
$statusFilter = trim($_GET['status'] ?? '');
$sourceFilter = trim($_GET['source'] ?? '');
$sortFilter   = trim($_GET['sort'] ?? 'newest');
$searchQuery  = trim($_GET['q'] ?? '');
$perPageRaw   = (int)($_GET['per_page'] ?? 15);
$perPage      = in_array($perPageRaw, [10, 15, 25, 50], true) ? $perPageRaw : 15;

// Build Filter SQL Query
$whereClause = "WHERE 1=1";
$params = [];

if (!empty($statusFilter)) {
    $whereClause .= " AND status = :status";
    $params[':status'] = $statusFilter;
}

if (!empty($sourceFilter)) {
    $whereClause .= " AND source_page = :source";
    $params[':source'] = $sourceFilter;
}

if (!empty($searchQuery)) {
    $whereClause .= " AND (full_name LIKE :q OR email LIKE :q OR phone LIKE :q OR subject LIKE :q OR message LIKE :q)";
    $params[':q'] = '%' . $searchQuery . '%';
}

// Sorting logic
$orderBy = "created_at DESC";
if ($sortFilter === 'oldest') {
    $orderBy = "created_at ASC";
} elseif ($sortFilter === 'name_asc') {
    $orderBy = "full_name ASC";
}

// 1. Server-Side Paginated Query
$pag = admin_paginate_sql($pdo, "SELECT *", "FROM inquiries $whereClause", $orderBy, $params, $perPage);
$inquiries = $pag['rows'];

// 2. Overall Dashboard Metric Counts (Single Combined Query)
$metrics = $pdo->query("SELECT COUNT(*) AS total, SUM(status = 'new') AS new_cnt, SUM(status IN ('contacted', 'in_progress')) AS active_cnt, SUM(status IN ('enrolled', 'closed')) AS resolved_cnt FROM inquiries")->fetch(PDO::FETCH_ASSOC);
$totalInquiries   = (int)($metrics['total'] ?? 0);
$newLeadsCount    = (int)($metrics['new_cnt'] ?? 0);
$activeLeadsCount = (int)($metrics['active_cnt'] ?? 0);
$resolvedCount    = (int)($metrics['resolved_cnt'] ?? 0);

// 3. Client-Side AJAX Pagination JSON Endpoint
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success'        => true,
        'rows'           => $inquiries,
        'page'           => (int)$pag['page'],
        'per_page'       => (int)$pag['per_page'],
        'offset'         => (int)$pag['offset'],
        'total_filtered' => (int)$pag['total_filtered'],
        'total_pages'    => (int)$pag['total_pages'],
        'total_count'    => $totalInquiries,
        'new_count'      => $newLeadsCount,
        'active_count'   => $activeLeadsCount,
        'resolved_count' => $resolvedCount,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$currentQueryString = $_SERVER['QUERY_STRING'] ?? '';
$currentReturnUrl = 'admin/inquiries.php' . (!empty($currentQueryString) ? '?' . $currentQueryString : '');

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Inquiries & Leads</h1>
                            <i class="fa-solid fa-envelope-open-text title-icon"></i>
                        </div>
                        <div class="page-stats-subtitle">
                            <span><?php echo $totalInquiries; ?> Total Leads</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-yellow" style="color: #b45309; font-weight: 600;"><?php echo $newLeadsCount; ?> New</span>
                            <span class="dot-separator">•</span>
                            <span style="color: #2563eb; font-weight: 600;"><?php echo $activeLeadsCount; ?> In Pipeline</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-green" style="color: #059669; font-weight: 600;"><?php echo $resolvedCount; ?> Enrolled / Resolved</span>
                        </div>
                    </div>
                    
                    <div class="header-actions" style="display: flex; gap: 10px; align-items: center;">
                        <?php if (admin_can('inquiries', 'export')): ?>
                        <a id="exportCsvBtn" href="<?php echo BASE_URL; ?>/admin/handlers/inquiry-handler.php?action=export_csv<?php echo !empty($statusFilter) ? '&status=' . urlencode($statusFilter) : ''; ?><?php echo !empty($sourceFilter) ? '&source=' . urlencode($sourceFilter) : ''; ?><?php echo !empty($searchQuery) ? '&q=' . urlencode($searchQuery) : ''; ?>" 
                           class="btn" 
                           style="background: #002b7f; color: #ffffff; padding: 9px 18px; border-radius: 8px; font-weight: 600; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; border: 1px solid #002b7f; box-shadow: 0 2px 6px rgba(0,43,127,0.18);">
                            <i class="fa-solid fa-download"></i> Export Data (CSV)
                        </a>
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

            <!-- Main Inquiries Table Container -->
            <section class="card" style="padding: 0; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin: 0; width: 100%; box-sizing: border-box; border: 1px solid #e2e8f0; background: #ffffff;">
                
                <!-- Filters Toolbar (Server + Client-Side Live Filtering) -->
                <div style="padding: 16px 20px; background: #ffffff; border-bottom: 1px solid #e2e8f0;">
                    <form id="inquiriesFilterForm" method="GET" action="inquiries.php" onsubmit="event.preventDefault(); fetchInquiriesPage(1);" style="display: flex; flex-wrap: wrap; gap: 12px; width: 100%; align-items: center; justify-content: space-between; margin: 0;">
                        
                        <!-- Search Bar -->
                        <div style="position: relative; flex: 1; min-width: 240px; max-width: 380px;">
                            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.88rem; pointer-events: none;"></i>
                            <input type="text" id="inquirySearchInput" name="q" value="<?php echo e($searchQuery); ?>" placeholder="Search by name, email, phone, subject..." 
                                   oninput="handleInquirySearchInput()"
                                   style="width: 100%; height: 40px; padding: 0 14px 0 38px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.86rem; color: #1e293b; outline: none; background: #ffffff; box-sizing: border-box; transition: all 0.2s;">
                        </div>
                        
                        <!-- Dropdowns & Reset Group -->
                        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                            <!-- Source Portal Filter -->
                            <select id="sourceFilterSelect" name="source" onchange="fetchInquiriesPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="">All Portals (School & PU)</option>
                                <option value="School" <?php echo $sourceFilter === 'School' ? 'selected' : ''; ?>>Vyasa School</option>
                                <option value="PU College" <?php echo $sourceFilter === 'PU College' ? 'selected' : ''; ?>>Vyasa PU College</option>
                            </select>

                            <!-- Status Filter -->
                            <select id="statusFilterSelect" name="status" onchange="fetchInquiriesPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="">All Statuses</option>
                                <option value="new" <?php echo $statusFilter === 'new' ? 'selected' : ''; ?>>New Leads</option>
                                <option value="contacted" <?php echo $statusFilter === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                                <option value="in_progress" <?php echo $statusFilter === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                <option value="enrolled" <?php echo $statusFilter === 'enrolled' ? 'selected' : ''; ?>>Enrolled</option>
                                <option value="closed" <?php echo $statusFilter === 'closed' ? 'selected' : ''; ?>>Closed / Resolved</option>
                            </select>

                            <!-- Sort Filter -->
                            <select id="sortFilterSelect" name="sort" onchange="fetchInquiriesPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="newest" <?php echo $sortFilter === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="oldest" <?php echo $sortFilter === 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
                                <option value="name_asc" <?php echo $sortFilter === 'name_asc' ? 'selected' : ''; ?>>Applicant Name (A-Z)</option>
                            </select>

                            <!-- Rows Per Page -->
                            <select id="perPageSelect" name="per_page" onchange="fetchInquiriesPage(1)" title="Rows per page"
                                    style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <?php foreach ([10, 15, 25, 50] as $ppOpt): ?>
                                    <option value="<?php echo $ppOpt; ?>" <?php echo $perPage === $ppOpt ? 'selected' : ''; ?>>
                                        <?php echo $ppOpt; ?> / page
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button type="button" id="clearInquiriesFilterBtn" onclick="resetInquiryFilters()"
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #475569; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: <?php echo (!empty($searchQuery) || !empty($statusFilter) || !empty($sourceFilter) || $sortFilter !== 'newest' || $perPage !== 15) ? 'inline-flex' : 'none'; ?>; align-items: center; gap: 6px; box-sizing: border-box;">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Table Area (Optimized to guarantee full Contact Info visibility) -->
                <div class="inquiries-table-container" style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <style>
                        .inquiries-table-container::-webkit-scrollbar {
                            height: 6px;
                        }
                        .inquiries-table-container::-webkit-scrollbar-track {
                            background: #f8fafc;
                        }
                        .inquiries-table-container::-webkit-scrollbar-thumb {
                            background: #cbd5e1;
                            border-radius: 4px;
                        }
                        .inquiries-table-container::-webkit-scrollbar-thumb:hover {
                            background: #94a3b8;
                        }
                    </style>
                    <table style="width: 100%; min-width: 900px; border-collapse: collapse; text-align: left; margin: 0;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 26%;">APPLICANT & SUBJECT</th>
                                <th style="padding: 12px 10px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 10%;">PORTAL</th>
                                <th style="padding: 12px 10px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 12%;">LEAD STATUS</th>
                                <th style="padding: 12px 12px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 13%;">DATE SUBMITTED</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #002b7f; letter-spacing: 0.04em; width: 25%;">CONTACT INFO</th>
                                <th class="text-center" style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 14%; text-align: center;">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="inquiriesTableBody">
                            <?php if (empty($inquiries)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                        <i class="fa-regular fa-folder-open" style="font-size: 40px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                        <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No inquiries found</strong>
                                        <span style="font-size: 0.88rem;">Try adjusting your search criteria or resetting filters.</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($inquiries as $inq): ?>
                                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                        <!-- Applicant & Subject -->
                                        <td style="padding: 12px 14px; vertical-align: middle;">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <div style="width: 36px; height: 36px; border-radius: 8px; background: #eff6ff; color: #1d4ed8; font-weight: 700; font-size: 0.82rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #bfdbfe;">
                                                    <?php 
                                                        $parts = explode(' ', trim($inq['full_name']));
                                                        $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                                                        echo e($initials ?: 'L');
                                                    ?>
                                                </div>
                                                <div style="min-width: 0;">
                                                    <a href="javascript:void(0)" onclick="openInquiryDrawer(<?php echo (int)$inq['id']; ?>)" 
                                                       style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block; line-height: 1.3;">
                                                        <?php echo e($inq['full_name']); ?>
                                                    </a>
                                                    <span style="display: block; font-size: 0.78rem; color: #64748b; margin-top: 2px; line-height: 1.3;" title="<?php echo e($inq['subject'] ?: 'Admission Inquiry'); ?>">
                                                        <?php echo e($inq['subject'] ?: 'Admission Inquiry'); ?>
                                                    </span>
                                                    <?php if (!empty($inq['admin_notes'])): ?>
                                                        <span style="display: inline-flex; align-items: center; gap: 4px; font-size: 0.7rem; color: #0284c7; background: #f0f9ff; padding: 1px 6px; border-radius: 4px; border: 1px solid #bae6fd; margin-top: 3px;" title="Counselor notes present">
                                                            <i class="fa-solid fa-note-sticky"></i> Note
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Portal Source -->
                                        <td style="padding: 12px 10px; vertical-align: middle; white-space: nowrap;">
                                            <?php if ($inq['source_page'] === 'PU College'): ?>
                                                <span style="display: inline-block; padding: 4px 8px; border-radius: 6px; font-size: 0.74rem; font-weight: 600; background: #faf5ff; color: #7e22ce; border: 1px solid #f3e8ff;">
                                                    PU College
                                                </span>
                                            <?php else: ?>
                                                <span style="display: inline-block; padding: 4px 8px; border-radius: 6px; font-size: 0.74rem; font-weight: 600; background: #eff6ff; color: #1e40af; border: 1px solid #dbeafe;">
                                                    School
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Lead Status -->
                                        <td style="padding: 12px 10px; vertical-align: middle; white-space: nowrap;">
                                            <?php 
                                                $st = $inq['status'];
                                                if ($st === 'new'): ?>
                                                    <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #fef3c7; color: #92400e; border: 1px solid #fde68a;">
                                                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #d97706;"></span> New
                                                    </span>
                                            <?php elseif ($st === 'contacted'): ?>
                                                    <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #e0e7ff; color: #3730a3; border: 1px solid #c7d2fe;">
                                                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #4f46e5;"></span> Contacted
                                                    </span>
                                            <?php elseif ($st === 'in_progress'): ?>
                                                    <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe;">
                                                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #2563eb;"></span> In Progress
                                                    </span>
                                            <?php elseif ($st === 'enrolled'): ?>
                                                    <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0;">
                                                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #10b981;"></span> Enrolled
                                                    </span>
                                            <?php else: ?>
                                                    <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;">
                                                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #64748b;"></span> Closed
                                                    </span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Date Submitted -->
                                        <td style="padding: 12px 12px; vertical-align: middle; white-space: nowrap;">
                                            <span style="display: block; font-size: 0.82rem; color: #1e293b; font-weight: 500;">
                                                <?php echo date('d M Y', strtotime($inq['created_at'])); ?>
                                            </span>
                                            <span style="display: block; font-size: 0.74rem; color: #94a3b8; margin-top: 1px;">
                                                <?php echo date('h:i A', strtotime($inq['created_at'])); ?>
                                            </span>
                                        </td>

                                        <!-- Contact Info (Clearly Styled & Always Visible) -->
                                        <td style="padding: 12px 14px; vertical-align: middle;">
                                            <div style="display: flex; flex-direction: column; gap: 3px;">
                                                <a href="mailto:<?php echo e($inq['email']); ?>" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.84rem; color: #002b7f; text-decoration: none; font-weight: 600;" title="Send email to <?php echo e($inq['email']); ?>">
                                                    <i class="fa-regular fa-envelope" style="color: #2563eb; font-size: 0.8rem; flex-shrink: 0;"></i>
                                                    <span style="word-break: break-all;"><?php echo e($inq['email']); ?></span>
                                                </a>
                                                <a href="tel:<?php echo e($inq['phone']); ?>" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.8rem; color: #475569; text-decoration: none; font-weight: 500;" title="Call <?php echo e($inq['phone']); ?>">
                                                    <i class="fa-solid fa-phone" style="color: #059669; font-size: 0.75rem; flex-shrink: 0;"></i>
                                                    <span><?php echo e($inq['phone']); ?></span>
                                                </a>
                                            </div>
                                        </td>

                                        <!-- Actions -->
                                        <td class="text-center" style="padding: 12px 14px; vertical-align: middle; white-space: nowrap; text-align: center;">
                                            <div style="display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                                <!-- View / Edit Drawer Trigger -->
                                                <button type="button" class="btn" title="View Details & Change Status" 
                                                        onclick="openInquiryDrawer(<?php echo (int)$inq['id']; ?>)"
                                                        style="padding: 5px 11px; border-radius: 6px; border: 1px solid #cbd5e1; background: #ffffff; color: #002b7f; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; font-size: 0.78rem; font-weight: 600; transition: all 0.15s;">
                                                    <i class="fa-regular fa-eye"></i> View
                                                </button>

                                                <?php if (admin_can('inquiries', 'delete')): ?>
                                                <!-- Delete Button -->
                                                <form method="POST" action="handlers/inquiry-handler.php" style="display: inline-block; margin: 0;" onsubmit="return confirm('Are you sure you want to permanently delete this inquiry?');">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $inq['id']; ?>">
                                                    <input type="hidden" name="return_url" value="<?php echo e($currentReturnUrl); ?>">
                                                    <button type="submit" class="icon-btn" title="Delete Inquiry"
                                                            style="width: 30px; height: 30px; border-radius: 6px; border: 1px solid #fee2e2; background: #fff5f5; color: #dc2626; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;">
                                                        <i class="fa-regular fa-trash-can" style="font-size: 0.8rem;"></i>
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
                    $inqCurPage     = (int)$pag['page'];
                    $inqTotPages    = (int)$pag['total_pages'];
                    $inqTotFiltered = (int)$pag['total_filtered'];
                    $inqStartNum    = $inqTotFiltered > 0 ? $pag['offset'] + 1 : 0;
                    $inqEndNum      = $inqTotFiltered > 0 ? $pag['offset'] + count($inquiries) : 0;
                ?>
                <div id="inquiriesPaginationFooter" class="table-footer" style="padding: 16px 20px; background: #ffffff; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
                    <div id="inquiriesPaginationInfo" class="footer-pagination-info" style="font-size: 0.85rem; color: #64748b;">
                        <?php if ($inqTotFiltered > 0): ?>
                            Showing <strong><?php echo $inqStartNum; ?>–<?php echo $inqEndNum; ?></strong> of <strong><?php echo $inqTotFiltered; ?></strong> leads
                        <?php else: ?>
                            Showing <strong>0</strong> of <strong>0</strong> leads
                        <?php endif; ?>
                        <?php if ($inqTotFiltered < $totalInquiries): ?>
                            (filtered from <?php echo $totalInquiries; ?> total)
                        <?php endif; ?>
                    </div>

                    <div id="inquiriesPaginationControls" class="pagination-controls" style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                        <?php if ($inqTotPages > 1): ?>
                            <?php if ($inqCurPage > 1): ?>
                                <a href="<?php echo e(admin_pagination_url($inqCurPage - 1)); ?>" onclick="event.preventDefault(); fetchInquiriesPage(<?php echo $inqCurPage - 1; ?>);"
                                   style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </a>
                            <?php else: ?>
                                <span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </span>
                            <?php endif; ?>

                            <?php for ($p = max(1, $inqCurPage - 2); $p <= min($inqTotPages, $inqCurPage + 2); $p++): ?>
                                <?php if ($p === $inqCurPage): ?>
                                    <span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">
                                        <?php echo $p; ?>
                                    </span>
                                <?php else: ?>
                                    <a href="<?php echo e(admin_pagination_url($p)); ?>" onclick="event.preventDefault(); fetchInquiriesPage(<?php echo $p; ?>);"
                                       style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                        <?php echo $p; ?>
                                    </a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($inqCurPage < $inqTotPages): ?>
                                <a href="<?php echo e(admin_pagination_url($inqCurPage + 1)); ?>" onclick="event.preventDefault(); fetchInquiriesPage(<?php echo $inqCurPage + 1; ?>);"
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
            <!-- SLIDE-OVER DRAWER (RIGHT TO LEFT) FOR LEAD DETAILS & ACTION -->
            <!-- ======================================================== -->
            
            <!-- Backdrop Overlay -->
            <div id="inquiryDrawerOverlay" onclick="closeInquiryDrawer()" 
                 style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(2px); z-index: 999998; opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease; pointer-events: none;"></div>

            <!-- Slide-Over Drawer Panel -->
            <div id="inquiryDrawerPanel" 
                 style="position: fixed; top: 0; right: 0; bottom: 0; width: 100%; max-width: 540px; height: 100vh; background: #ffffff; z-index: 999999; box-shadow: -10px 0 36px rgba(15, 23, 42, 0.16); display: flex; flex-direction: column; transform: translateX(100%); transition: transform 0.34s cubic-bezier(0.16, 1, 0.3, 1); box-sizing: border-box;">
                
                <!-- Drawer Header -->
                <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #ffffff; flex-shrink: 0;">
                    <div style="min-width: 0; flex: 1;">
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <h3 id="drawerName" style="margin: 0; font-size: 1.15rem; color: #0f172a; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Inquiry Details</h3>
                            <span id="drawerSourceBadge" style="padding: 2px 8px; border-radius: 4px; font-size: 0.72rem; font-weight: 600; background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe;">Portal</span>
                        </div>
                        <span id="drawerDate" style="display: block; font-size: 0.8rem; color: #64748b; margin-top: 3px;">Submitted on ...</span>
                    </div>
                    <button type="button" onclick="closeInquiryDrawer()" title="Close Drawer (Esc)"
                            style="background: #f8fafc; border: 1px solid #cbd5e1; font-size: 16px; cursor: pointer; color: #64748b; width: 34px; height: 34px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; line-height: 1; transition: all 0.15s; margin-left: 12px; flex-shrink: 0;">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <!-- Drawer Form & Scrollable Body -->
                <form method="POST" action="handlers/inquiry-handler.php" style="margin: 0; display: flex; flex-direction: column; flex: 1; min-height: 0;">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" id="drawerInquiryId" name="id" value="">
                    <input type="hidden" name="return_url" value="<?php echo e($currentReturnUrl); ?>">

                    <div style="padding: 24px; overflow-y: auto; flex: 1; display: flex; flex-direction: column; gap: 18px;">
                        
                        <!-- Contact Channels Card -->
                        <div style="padding: 14px 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; display: flex; flex-direction: column; gap: 12px;">
                            <div>
                                <span style="font-size: 0.72rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 4px;">Applicant Contact Channels</span>
                                <div style="display: flex; flex-direction: column; gap: 4px; font-size: 0.88rem; color: #1e293b;">
                                    <span id="drawerEmailText" style="font-weight: 600; color: #002b7f; word-break: break-all;"></span>
                                    <span id="drawerPhoneText" style="font-weight: 500; color: #334155;"></span>
                                </div>
                            </div>
                            <div style="display: flex; gap: 8px; pt-2">
                                <a id="drawerMailBtn" href="#" class="btn" style="flex: 1; justify-content: center; padding: 7px 12px; border-radius: 6px; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 0.8rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                    <i class="fa-regular fa-envelope"></i> Send Email
                                </a>
                                <a id="drawerCallBtn" href="#" class="btn" style="flex: 1; justify-content: center; padding: 7px 12px; border-radius: 6px; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 0.8rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                    <i class="fa-solid fa-phone"></i> Call
                                </a>
                            </div>
                        </div>

                        <!-- Inquiry Subject -->
                        <div>
                            <label style="display: block; font-size: 0.76rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 6px;">Subject / Academic Query</label>
                            <div id="drawerSubject" style="padding: 10px 14px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.88rem; color: #0f172a; font-weight: 600; line-height: 1.4;"></div>
                        </div>

                        <!-- Inquiry Message Content -->
                        <div>
                            <label style="display: block; font-size: 0.76rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 6px;">Submitted Message</label>
                            <div id="drawerMessage" style="padding: 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.88rem; line-height: 1.6; color: #334155; max-height: 160px; overflow-y: auto; white-space: pre-wrap;"></div>
                        </div>

                        <!-- Status & Counselor Notes -->
                        <div style="border-top: 1px solid #e2e8f0; padding-top: 16px;">
                            <div style="display: flex; flex-direction: column; gap: 14px;">
                                <div>
                                    <label style="display: block; font-size: 0.76rem; font-weight: 700; color: #002b7f; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 6px;">
                                        Update Lead Status <span style="color: #dc2626;">*</span>
                                    </label>
                                    <select id="drawerStatusSelect" name="status" style="width: 100%; padding: 10px 14px; border: 1.5px solid #93c5fd; border-radius: 8px; font-size: 0.88rem; font-weight: 600; color: #002b7f; background: #f8fafc; outline: none; cursor: pointer; box-sizing: border-box;">
                                        <option value="new">🟡 New Lead</option>
                                        <option value="contacted">🟣 Contacted (Call / Email Attempted)</option>
                                        <option value="in_progress">🔵 In Progress (Counseling / Visit Scheduled)</option>
                                        <option value="enrolled">🟢 Enrolled (Admission Confirmed)</option>
                                        <option value="closed">⚪ Closed / Not Interested</option>
                                    </select>
                                </div>

                                <div>
                                    <label style="display: block; font-size: 0.76rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 6px;">
                                        Admissions Counselor / Internal Notes
                                    </label>
                                    <textarea id="drawerAdminNotes" name="admin_notes" rows="4" placeholder="Record internal remarks, parent visit dates, scholarship discussions, or follow-up timelines..." 
                                              style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.86rem; color: #1e293b; font-family: inherit; line-height: 1.5; resize: vertical; box-sizing: border-box; outline: none;"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Drawer Sticky Footer -->
                    <div style="padding: 16px 24px; border-top: 1px solid #e2e8f0; background: #ffffff; display: flex; justify-content: space-between; align-items: center; flex-shrink: 0;">
                        <?php if (admin_can('inquiries', 'delete')): ?>
                        <button type="button" onclick="deleteCurrentDrawerInquiry()" style="background: none; border: 1px solid #fee2e2; color: #dc2626; padding: 9px 14px; border-radius: 8px; font-size: 0.84rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fa-regular fa-trash-can"></i> Delete
                        </button>
                        <?php else: ?>
                        <span></span>
                        <?php endif; ?>

                        <div style="display: flex; gap: 10px;">
                            <button type="button" onclick="closeInquiryDrawer()" style="padding: 9px 16px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #475569; font-size: 0.86rem; font-weight: 600; cursor: pointer;">
                                Close
                            </button>
                            <?php if (admin_can('inquiries', 'edit')): ?>
                            <button type="submit" style="padding: 9px 20px; border: 1px solid #002b7f; border-radius: 8px; background: #002b7f; color: #ffffff; font-size: 0.86rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 6px rgba(0,43,127,0.2);">
                                <i class="fa-solid fa-check"></i> Update Status & Notes
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>

                <!-- Hidden Delete Form triggered by drawer delete button -->
                <form id="drawerDeleteForm" method="POST" action="handlers/inquiry-handler.php" style="display: none;">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" id="drawerDeleteId" name="id" value="">
                    <input type="hidden" name="return_url" value="<?php echo e($currentReturnUrl); ?>">
                </form>
            </div>

            <!-- Hybrid Server+Client Pagination & Slide-Over Drawer Scripts -->
            <script>
                const INQ_BASE_URL   = <?php echo json_encode(BASE_URL); ?>;
                const INQ_CSRF       = <?php echo json_encode(csrf_token()); ?>;
                const INQ_CAN_DELETE = <?php echo admin_can('inquiries', 'delete') ? 'true' : 'false'; ?>;
                window.INQUIRIES_MAP = {};
                (<?php echo json_encode($inquiries, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>).forEach(item => {
                    window.INQUIRIES_MAP[item.id] = item;
                });

                let inquirySearchTimer = null;
                let currentInquiryPage = <?php echo (int)$pag['page']; ?>;
                let currentReturnUrl   = <?php echo json_encode($currentReturnUrl); ?>;

                function escapeInqHtml(str) {
                    if (str === null || str === undefined) return '';
                    const div = document.createElement('div');
                    div.textContent = String(str);
                    return div.innerHTML;
                }

                function formatInqDate(dateStr) {
                    if (!dateStr) return { date: '-', time: '' };
                    const d = new Date(dateStr.replace(' ', 'T'));
                    if (isNaN(d.getTime())) return { date: dateStr.substring(0, 10), time: '' };
                    return {
                        date: d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }),
                        time: d.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true })
                    };
                }

                function getInitials(fullName) {
                    const parts = String(fullName || '').trim().split(/\s+/).filter(Boolean);
                    if (!parts.length) return 'L';
                    return (parts[0].charAt(0) + (parts[1] ? parts[1].charAt(0) : '')).toUpperCase();
                }

                function handleInquirySearchInput() {
                    if (inquirySearchTimer) clearTimeout(inquirySearchTimer);
                    inquirySearchTimer = setTimeout(() => {
                        fetchInquiriesPage(1);
                    }, 260);
                }

                function resetInquiryFilters() {
                    document.getElementById('inquirySearchInput').value = '';
                    document.getElementById('sourceFilterSelect').value = '';
                    document.getElementById('statusFilterSelect').value = '';
                    document.getElementById('sortFilterSelect').value = 'newest';
                    document.getElementById('perPageSelect').value = '15';
                    fetchInquiriesPage(1);
                }

                async function fetchInquiriesPage(targetPage = 1) {
                    currentInquiryPage = targetPage;
                    const q       = document.getElementById('inquirySearchInput')?.value.trim() || '';
                    const source  = document.getElementById('sourceFilterSelect')?.value || '';
                    const status  = document.getElementById('statusFilterSelect')?.value || '';
                    const sort    = document.getElementById('sortFilterSelect')?.value || 'newest';
                    const perPage = document.getElementById('perPageSelect')?.value || '15';

                    const params = new URLSearchParams();
                    if (q) params.set('q', q);
                    if (source) params.set('source', source);
                    if (status) params.set('status', status);
                    if (sort && sort !== 'newest') params.set('sort', sort);
                    if (perPage && perPage !== '15') params.set('per_page', perPage);
                    if (targetPage > 1) params.set('page', String(targetPage));

                    const clearBtn = document.getElementById('clearInquiriesFilterBtn');
                    if (clearBtn) {
                        const hasFilters = !!(q || source || status || (sort && sort !== 'newest') || (perPage && perPage !== '15'));
                        clearBtn.style.display = hasFilters ? 'inline-flex' : 'none';
                    }

                    const browserQuery = params.toString();
                    window.history.replaceState({}, '', 'inquiries.php' + (browserQuery ? '?' + browserQuery : ''));
                    currentReturnUrl = 'admin/inquiries.php' + (browserQuery ? '?' + browserQuery : '');

                    // Sync CSV Export URL and drawer return_url inputs
                    const exportBtn = document.getElementById('exportCsvBtn');
                    if (exportBtn) {
                        const csvParams = new URLSearchParams();
                        csvParams.set('action', 'export_csv');
                        if (status) csvParams.set('status', status);
                        if (source) csvParams.set('source', source);
                        if (q) csvParams.set('q', q);
                        exportBtn.href = INQ_BASE_URL + '/admin/handlers/inquiry-handler.php?' + csvParams.toString();
                    }
                    document.querySelectorAll('input[name="return_url"]').forEach(inp => {
                        inp.value = currentReturnUrl;
                    });

                    params.set('ajax', '1');
                    const tbody = document.getElementById('inquiriesTableBody');
                    if (tbody) tbody.style.opacity = '0.55';

                    try {
                        const resp = await fetch('inquiries.php?' + params.toString(), {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        const data = await resp.json();
                        if (!data || !data.success) return;

                        window.INQUIRIES_MAP = {};
                        (data.rows || []).forEach(item => {
                            window.INQUIRIES_MAP[item.id] = item;
                        });

                        renderInquiriesRows(data.rows || []);
                        renderInquiriesFooter(data);
                    } catch (err) {
                        console.error('Inquiries pagination error:', err);
                    } finally {
                        if (tbody) tbody.style.opacity = '1';
                    }
                }

                function renderInquiriesRows(rows) {
                    const tbody = document.getElementById('inquiriesTableBody');
                    if (!tbody) return;

                    if (!rows.length) {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                    <i class="fa-regular fa-folder-open" style="font-size: 40px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                    <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No inquiries found</strong>
                                    <span style="font-size: 0.88rem;">Try adjusting your search criteria or resetting filters.</span>
                                </td>
                            </tr>`;
                        return;
                    }

                    tbody.innerHTML = rows.map(inq => {
                        const initials = escapeInqHtml(getInitials(inq.full_name));
                        const subj = inq.subject || 'Admission Inquiry';
                        const notesHtml = inq.admin_notes
                            ? `<span style="display: inline-flex; align-items: center; gap: 4px; font-size: 0.7rem; color: #0284c7; background: #f0f9ff; padding: 1px 6px; border-radius: 4px; border: 1px solid #bae6fd; margin-top: 3px;" title="Counselor notes present"><i class="fa-solid fa-note-sticky"></i> Note</span>`
                            : '';

                        const portalHtml = (inq.source_page === 'PU College')
                            ? `<span style="display: inline-block; padding: 4px 8px; border-radius: 6px; font-size: 0.74rem; font-weight: 600; background: #faf5ff; color: #7e22ce; border: 1px solid #f3e8ff;">PU College</span>`
                            : `<span style="display: inline-block; padding: 4px 8px; border-radius: 6px; font-size: 0.74rem; font-weight: 600; background: #eff6ff; color: #1e40af; border: 1px solid #dbeafe;">School</span>`;

                        let statusHtml = '';
                        const st = inq.status;
                        if (st === 'new') {
                            statusHtml = `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #fef3c7; color: #92400e; border: 1px solid #fde68a;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #d97706;"></span> New</span>`;
                        } else if (st === 'contacted') {
                            statusHtml = `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #e0e7ff; color: #3730a3; border: 1px solid #c7d2fe;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #4f46e5;"></span> Contacted</span>`;
                        } else if (st === 'in_progress') {
                            statusHtml = `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #2563eb;"></span> In Progress</span>`;
                        } else if (st === 'enrolled') {
                            statusHtml = `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #10b981;"></span> Enrolled</span>`;
                        } else {
                            statusHtml = `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #64748b;"></span> Closed</span>`;
                        }

                        const dt = formatInqDate(inq.created_at);

                        return `
                            <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                <td style="padding: 12px 14px; vertical-align: middle;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 36px; height: 36px; border-radius: 8px; background: #eff6ff; color: #1d4ed8; font-weight: 700; font-size: 0.82rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #bfdbfe;">
                                            ${initials}
                                        </div>
                                        <div style="min-width: 0;">
                                            <a href="javascript:void(0)" onclick="openInquiryDrawer(${Number(inq.id)})" style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block; line-height: 1.3;">
                                                ${escapeInqHtml(inq.full_name)}
                                            </a>
                                            <span style="display: block; font-size: 0.78rem; color: #64748b; margin-top: 2px; line-height: 1.3;" title="${escapeInqHtml(subj)}">
                                                ${escapeInqHtml(subj)}
                                            </span>
                                            ${notesHtml}
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 12px 10px; vertical-align: middle; white-space: nowrap;">${portalHtml}</td>
                                <td style="padding: 12px 10px; vertical-align: middle; white-space: nowrap;">${statusHtml}</td>
                                <td style="padding: 12px 12px; vertical-align: middle; white-space: nowrap;">
                                    <span style="display: block; font-size: 0.82rem; color: #1e293b; font-weight: 500;">${escapeInqHtml(dt.date)}</span>
                                    <span style="display: block; font-size: 0.74rem; color: #94a3b8; margin-top: 1px;">${escapeInqHtml(dt.time)}</span>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle;">
                                    <div style="display: flex; flex-direction: column; gap: 3px;">
                                        <a href="mailto:${escapeInqHtml(inq.email)}" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.84rem; color: #002b7f; text-decoration: none; font-weight: 600;" title="Send email to ${escapeInqHtml(inq.email)}">
                                            <i class="fa-regular fa-envelope" style="color: #2563eb; font-size: 0.8rem; flex-shrink: 0;"></i>
                                            <span style="word-break: break-all;">${escapeInqHtml(inq.email)}</span>
                                        </a>
                                        <a href="tel:${escapeInqHtml(inq.phone)}" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.8rem; color: #475569; text-decoration: none; font-weight: 500;" title="Call ${escapeInqHtml(inq.phone)}">
                                            <i class="fa-solid fa-phone" style="color: #059669; font-size: 0.75rem; flex-shrink: 0;"></i>
                                            <span>${escapeInqHtml(inq.phone)}</span>
                                        </a>
                                    </div>
                                </td>
                                <td class="text-center" style="padding: 12px 14px; vertical-align: middle; white-space: nowrap; text-align: center;">
                                    <div style="display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                        <button type="button" class="btn" title="View Details & Change Status" onclick="openInquiryDrawer(${Number(inq.id)})" style="padding: 5px 11px; border-radius: 6px; border: 1px solid #cbd5e1; background: #ffffff; color: #002b7f; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; font-size: 0.78rem; font-weight: 600; transition: all 0.15s;">
                                            <i class="fa-regular fa-eye"></i> View
                                        </button>
                                        ${INQ_CAN_DELETE ? `
                                        <form method="POST" action="handlers/inquiry-handler.php" style="display: inline-block; margin: 0;" onsubmit="return confirm('Are you sure you want to permanently delete this inquiry?');">
                                            <input type="hidden" name="csrf_token" value="${escapeInqHtml(INQ_CSRF)}">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="${Number(inq.id)}">
                                            <input type="hidden" name="return_url" value="${escapeInqHtml(currentReturnUrl)}">
                                            <button type="submit" class="icon-btn" title="Delete Inquiry" style="width: 30px; height: 30px; border-radius: 6px; border: 1px solid #fee2e2; background: #fff5f5; color: #dc2626; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;">
                                                <i class="fa-regular fa-trash-can" style="font-size: 0.8rem;"></i>
                                            </button>
                                        </form>` : ''}
                                    </div>
                                </td>
                            </tr>`;
                    }).join('');
                }

                function renderInquiriesFooter(data) {
                    const infoEl = document.getElementById('inquiriesPaginationInfo');
                    const ctrlEl = document.getElementById('inquiriesPaginationControls');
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
                            infoEl.innerHTML = `Showing <strong>${startNum}–${endNum}</strong> of <strong>${totFiltered}</strong> leads` +
                                (totFiltered < totCount ? ` (filtered from ${totCount} total)` : '');
                        } else {
                            infoEl.innerHTML = `Showing <strong>0</strong> of <strong>0</strong> leads` +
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
                        html += `<button type="button" onclick="fetchInquiriesPage(${curPage - 1})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</button>`;
                    } else {
                        html += `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</span>`;
                    }

                    const startP = Math.max(1, curPage - 2);
                    const endP   = Math.min(totPages, curPage + 2);
                    for (let p = startP; p <= endP; p++) {
                        if (p === curPage) {
                            html += `<span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">${p}</span>`;
                        } else {
                            html += `<button type="button" onclick="fetchInquiriesPage(${p})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;">${p}</button>`;
                        }
                    }

                    if (curPage < totPages) {
                        html += `<button type="button" onclick="fetchInquiriesPage(${curPage + 1})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></button>`;
                    } else {
                        html += `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></span>`;
                    }
                    ctrlEl.innerHTML = html;
                }

                function openInquiryDrawer(idOrObj) {
                    const inq = (typeof idOrObj === 'object' && idOrObj !== null) ? idOrObj : (window.INQUIRIES_MAP[idOrObj] || null);
                    if (!inq) return;

                    document.getElementById('drawerInquiryId').value = inq.id || '';
                    document.getElementById('drawerDeleteId').value = inq.id || '';
                    document.getElementById('drawerName').textContent = inq.full_name || 'Inquiry Details';
                    
                    const sourceText = inq.source_page || 'Website';
                    const sourceBadge = document.getElementById('drawerSourceBadge');
                    sourceBadge.textContent = sourceText;
                    if (sourceText === 'PU College') {
                        sourceBadge.style.background = '#faf5ff';
                        sourceBadge.style.color = '#7e22ce';
                        sourceBadge.style.borderColor = '#f3e8ff';
                    } else {
                        sourceBadge.style.background = '#eff6ff';
                        sourceBadge.style.color = '#1e40af';
                        sourceBadge.style.borderColor = '#bfdbfe';
                    }

                    document.getElementById('drawerDate').textContent = 'Submitted on ' + (inq.created_at || 'Recent');
                    document.getElementById('drawerEmailText').textContent = inq.email || 'No email provided';
                    document.getElementById('drawerPhoneText').textContent = inq.phone || 'No phone provided';

                    const mailBtn = document.getElementById('drawerMailBtn');
                    if (inq.email) {
                        mailBtn.href = 'mailto:' + encodeURIComponent(inq.email) + '?subject=' + encodeURIComponent('Regarding your inquiry at Vyasa: ' + (inq.subject || 'Admissions'));
                        mailBtn.style.display = 'inline-flex';
                    } else {
                        mailBtn.style.display = 'none';
                    }

                    const callBtn = document.getElementById('drawerCallBtn');
                    if (inq.phone) {
                        callBtn.href = 'tel:' + encodeURIComponent(inq.phone);
                        callBtn.style.display = 'inline-flex';
                    } else {
                        callBtn.style.display = 'none';
                    }

                    document.getElementById('drawerSubject').textContent = inq.subject || 'General Admissions Inquiry';
                    document.getElementById('drawerMessage').textContent = inq.message || 'No additional message details provided.';
                    
                    const statusSelect = document.getElementById('drawerStatusSelect');
                    if (statusSelect && inq.status) {
                        statusSelect.value = inq.status;
                    }

                    document.getElementById('drawerAdminNotes').value = inq.admin_notes || '';

                    // Open Slide-Over Drawer from right to left
                    const overlay = document.getElementById('inquiryDrawerOverlay');
                    const panel   = document.getElementById('inquiryDrawerPanel');
                    
                    overlay.style.opacity = '1';
                    overlay.style.visibility = 'visible';
                    overlay.style.pointerEvents = 'auto';

                    panel.style.transform = 'translateX(0)';

                    // Lock background body scroll
                    document.body.style.overflow = 'hidden';
                }

                function closeInquiryDrawer() {
                    const overlay = document.getElementById('inquiryDrawerOverlay');
                    const panel   = document.getElementById('inquiryDrawerPanel');

                    if (panel) {
                        panel.style.transform = 'translateX(100%)';
                    }
                    if (overlay) {
                        overlay.style.opacity = '0';
                        overlay.style.pointerEvents = 'none';
                        setTimeout(() => {
                            overlay.style.visibility = 'hidden';
                        }, 300);
                    }

                    // Restore background body scroll
                    document.body.style.overflow = '';
                }

                // Backwards compatibility aliases
                window.openInquiryModal = openInquiryDrawer;
                window.closeInquiryModal = closeInquiryDrawer;

                function deleteCurrentDrawerInquiry() {
                    if (confirm('Are you sure you want to permanently delete this inquiry? This action cannot be undone.')) {
                        document.getElementById('drawerDeleteForm').submit();
                    }
                }

                // Close drawer on Escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        closeInquiryDrawer();
                    }
                });

                // Auto-open drawer when navigated from a notification (?open_id=...)
                document.addEventListener('DOMContentLoaded', function() {
                    const openId = new URLSearchParams(window.location.search).get('open_id');
                    if (openId && window.INQUIRIES_MAP && window.INQUIRIES_MAP[Number(openId)]) {
                        openInquiryDrawer(Number(openId));
                    }
                });
            </script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
