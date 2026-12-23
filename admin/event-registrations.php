<?php
// ========================================================
// ADMIN EVENT & COMPETITION REGISTRATIONS DESK
// Database Integrated, Hybrid Pagination, Slide-Over Drawer
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/../core/events-helper.php';
require_once __DIR__ . '/includes/auth-guard.php';
require_once __DIR__ . '/includes/admin-pagination.php';

$admin_page_title = "Event & Competition Registrations";
$breadcrumb = "Events / Registrations";
$active_admin_page = "events";

$pdo = get_db_connection();
ensure_events_table($pdo);
ensure_event_registrations_table($pdo);

// Filter & Search Parameters
$searchQuery  = trim($_GET['q'] ?? '');
$eventFilter  = !empty($_GET['event_id']) ? (int)$_GET['event_id'] : null;
$statusFilter = trim($_GET['status'] ?? '');
$sortFilter   = trim($_GET['sort'] ?? 'newest');
$perPageRaw   = (int)($_GET['per_page'] ?? 10);
$perPage      = in_array($perPageRaw, [5, 10, 15, 25, 50], true) ? $perPageRaw : 10;

$whereClause = "WHERE 1=1";
$params = [];

if ($searchQuery !== '') {
    $whereClause .= " AND (er.student_name LIKE :q OR er.school_or_grade LIKE :q OR er.email LIKE :q OR er.phone LIKE :q OR e.title LIKE :q)";
    $params[':q'] = '%' . $searchQuery . '%';
}

if ($eventFilter) {
    $whereClause .= " AND er.event_id = :eid";
    $params[':eid'] = $eventFilter;
}

if ($statusFilter !== '') {
    $whereClause .= " AND er.status = :status";
    $params[':status'] = $statusFilter;
}

$orderBy = "er.created_at DESC";
if ($sortFilter === 'oldest') {
    $orderBy = "er.created_at ASC";
} elseif ($sortFilter === 'name_asc') {
    $orderBy = "er.student_name ASC";
}

$selectRegSql = "SELECT er.*, e.title AS event_title, e.event_type, e.date_label";
$fromWhereSql = "FROM event_registrations er LEFT JOIN events e ON er.event_id = e.id $whereClause";
$pag = admin_paginate_sql($pdo, $selectRegSql, $fromWhereSql, $orderBy, $params, $perPage);
$registrations = $pag['rows'];
$page          = (int)$pag['page'];
$totalFiltered = (int)$pag['total_filtered'];
$totalPages    = (int)$pag['total_pages'];
$offset        = (int)$pag['offset'];

$regMetrics = $pdo->query("
    SELECT COUNT(*) AS total,
           SUM(status = 'pending') AS pending_cnt,
           SUM(status = 'confirmed') AS confirmed_cnt,
           SUM(status = 'cancelled') AS cancelled_cnt
    FROM event_registrations
")->fetch(PDO::FETCH_ASSOC);

$totalRegs     = (int)($regMetrics['total'] ?? 0);
$pendingRegs   = (int)($regMetrics['pending_cnt'] ?? 0);
$confirmedRegs = (int)($regMetrics['confirmed_cnt'] ?? 0);
$cancelledRegs = (int)($regMetrics['cancelled_cnt'] ?? 0);

// Client-Side AJAX Pagination JSON Endpoint
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success'         => true,
        'rows'            => $registrations,
        'page'            => $page,
        'per_page'        => (int)$pag['per_page'],
        'offset'          => $offset,
        'total_filtered'  => $totalFiltered,
        'total_pages'     => $totalPages,
        'total_count'     => $totalRegs,
        'pending_count'   => $pendingRegs,
        'confirmed_count' => $confirmedRegs,
        'cancelled_count' => $cancelledRegs,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$allEvents = $pdo->query("SELECT id, title, event_type FROM events ORDER BY title ASC")->fetchAll(PDO::FETCH_ASSOC);
$currentQueryString = $_SERVER['QUERY_STRING'] ?? '';
$currentReturnUrl = 'admin/event-registrations.php' . ($currentQueryString !== '' ? '?' . $currentQueryString : '');

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 24px;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Event & Competition Registrations</h1>
                            <i class="fa-solid fa-clipboard-list title-icon"></i>
                        </div>
                        <div class="page-stats-subtitle">
                            <span><?php echo $totalRegs; ?> Total Registrations</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-yellow" style="color: #d97706;"><?php echo $pendingRegs; ?> Pending</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-green" style="color: #16a34a;"><?php echo $confirmedRegs; ?> Confirmed</span>
                            <span class="dot-separator">•</span>
                            <span style="color: #94a3b8;"><?php echo $cancelledRegs; ?> Cancelled</span>
                        </div>
                    </div>
                    <div class="header-actions">
                        <a href="<?php echo BASE_URL; ?>/admin/events.php"
                           style="height: 40px; padding: 0 16px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; color: #334155; font-size: 0.85rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-sizing: border-box;">
                            <i class="fa-solid fa-arrow-left"></i> Back to Events & Programs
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

            <section class="card" style="padding: 0; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; margin: 0; width: 100%; box-sizing: border-box; background: #ffffff;">

                <!-- Filters Toolbar -->
                <div style="padding: 16px 20px; background: #ffffff; border-bottom: 1px solid #e2e8f0;">
                    <form id="regsFilterForm" method="GET" action="event-registrations.php" onsubmit="event.preventDefault(); fetchRegsPage(1);" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; margin: 0;">

                        <div style="position: relative; flex: 1; min-width: 240px; max-width: 360px;">
                            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.85rem; pointer-events: none;"></i>
                            <input type="text" id="regSearchInput" name="q" value="<?php echo e($searchQuery); ?>" placeholder="Search participant, school, email, event..."
                                   oninput="handleRegSearchInput()"
                                   style="width: 100%; height: 40px; padding: 0 14px 0 38px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #1e293b; outline: none; background: #ffffff; box-sizing: border-box;">
                        </div>

                        <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                            <select id="regEventFilter" name="event_id" onchange="fetchRegsPage(1)"
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box; max-width: 220px;">
                                <option value="">All Events & Competitions</option>
                                <?php foreach ($allEvents as $evItem): ?>
                                    <option value="<?php echo (int)$evItem['id']; ?>" <?php echo $eventFilter === (int)$evItem['id'] ? 'selected' : ''; ?>>
                                        <?php echo e($evItem['title']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <select id="regStatusFilter" name="status" onchange="fetchRegsPage(1)"
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="">All Statuses</option>
                                <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo $statusFilter === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="cancelled" <?php echo $statusFilter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>

                            <select id="regSortFilter" name="sort" onchange="fetchRegsPage(1)"
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="newest" <?php echo $sortFilter === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="oldest" <?php echo $sortFilter === 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
                                <option value="name_asc" <?php echo $sortFilter === 'name_asc' ? 'selected' : ''; ?>>Participant (A-Z)</option>
                            </select>

                            <select id="regPerPageFilter" name="per_page" onchange="fetchRegsPage(1)" title="Rows per page"
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <?php foreach ([5, 10, 15, 25, 50] as $ppOpt): ?>
                                    <option value="<?php echo $ppOpt; ?>" <?php echo $perPage === $ppOpt ? 'selected' : ''; ?>><?php echo $ppOpt; ?> / page</option>
                                <?php endforeach; ?>
                            </select>

                            <?php $hasActiveRegFilters = ($searchQuery !== '' || !empty($eventFilter) || $statusFilter !== '' || $sortFilter !== 'newest' || $perPage !== 10); ?>
                            <a id="clearRegsFilterBtn" href="event-registrations.php" onclick="event.preventDefault(); resetRegFilters();"
                               style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #475569; font-size: 0.85rem; font-weight: 600; text-decoration: none; display: <?php echo $hasActiveRegFilters ? 'inline-flex' : 'none'; ?>; align-items: center; gap: 6px; box-sizing: border-box;">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Table -->
                <div style="width: 100%; overflow-x: auto;">
                    <table style="width: 100%; min-width: 880px; border-collapse: collapse; text-align: left; margin: 0;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 28%;">PARTICIPANT & CONTACT</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 24%;">EVENT / COMPETITION</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 18%;">SCHOOL & GRADE</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 12%;">SUBMITTED</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 10%;">STATUS</th>
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 8%; text-align: center;">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="regsTableBody">
                            <?php if (empty($registrations)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                        <i class="fa-solid fa-clipboard-list" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                        <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No registrations yet</strong>
                                        <span style="font-size: 0.88rem;">Participant submissions from "Submit Registration →" will appear here.</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($registrations as $r): ?>
                                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                        <td style="padding: 12px 16px; vertical-align: middle;">
                                            <a href="javascript:void(0)" onclick="openRegDrawer(<?php echo (int)$r['id']; ?>)"
                                               style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block;">
                                                <?php echo e($r['student_name']); ?>
                                            </a>
                                            <div style="font-size: 0.76rem; color: #64748b; margin-top: 3px;">
                                                <span><i class="fa-regular fa-envelope" style="margin-right: 3px;"></i><?php echo e($r['email']); ?></span>
                                                <span style="margin: 0 5px;">•</span>
                                                <span><i class="fa-solid fa-phone" style="margin-right: 3px;"></i><?php echo e($r['phone']); ?></span>
                                            </div>
                                        </td>
                                        <td style="padding: 12px 14px; vertical-align: middle;">
                                            <span style="display: block; font-size: 0.85rem; font-weight: 600; color: #1e293b;">
                                                <?php echo e($r['event_title'] ?? 'Event #' . $r['event_id']); ?>
                                            </span>
                                            <?php if (!empty($r['date_label'])): ?>
                                                <span style="display: inline-block; font-size: 0.72rem; color: #64748b; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 1px 6px; margin-top: 3px;">
                                                    <?php echo e($r['date_label']); ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="padding: 12px 14px; vertical-align: middle; font-size: 0.84rem; color: #334155;">
                                            <?php echo e($r['school_or_grade']); ?>
                                        </td>
                                        <td style="padding: 12px 14px; vertical-align: middle; font-size: 0.8rem; color: #475569;">
                                            <?php echo date('d M Y', strtotime($r['created_at'])); ?>
                                            <span style="display: block; font-size: 0.72rem; color: #94a3b8;"><?php echo date('h:i A', strtotime($r['created_at'])); ?></span>
                                        </td>
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                            <?php if ($r['status'] === 'confirmed'): ?>
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;">Confirmed</span>
                                            <?php elseif ($r['status'] === 'cancelled'): ?>
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #fee2e2; color: #991b1b; border: 1px solid #fecaca;">Cancelled</span>
                                            <?php else: ?>
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #fef3c7; color: #92400e; border: 1px solid #fde68a;">Pending</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="padding: 12px 16px; vertical-align: middle; text-align: center; white-space: nowrap;">
                                            <button type="button" onclick="openRegDrawer(<?php echo (int)$r['id']; ?>)"
                                                    style="height: 32px; padding: 0 12px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; font-size: 0.8rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                                <i class="fa-regular fa-eye"></i> View
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <?php
                    $startNum = $totalFiltered > 0 ? $offset + 1 : 0;
                    $endNum   = $totalFiltered > 0 ? $offset + count($registrations) : 0;
                ?>
                <div id="regsPaginationFooter" class="table-footer" style="padding: 16px 20px; background: #ffffff; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; font-size: 0.85rem; color: #64748b;">
                    <div id="regsPaginationInfo">
                        <?php if ($totalFiltered > 0): ?>
                            Showing <strong><?php echo $startNum; ?>–<?php echo $endNum; ?></strong> of <strong><?php echo $totalFiltered; ?></strong> registrations
                        <?php else: ?>
                            Showing <strong>0</strong> of <strong>0</strong> registrations
                        <?php endif; ?>
                        <?php if ($totalFiltered < $totalRegs): ?>
                            (filtered from <?php echo $totalRegs; ?> total)
                        <?php endif; ?>
                    </div>
                    <div id="regsPaginationControls" style="display: <?php echo $totalPages > 1 ? 'flex' : 'none'; ?>; gap: 6px; align-items: center; flex-wrap: wrap;">
                        <?php if ($totalPages > 1): ?>
                            <?php if ($page > 1): ?>
                                <a href="<?php echo e(admin_pagination_url($page - 1)); ?>" onclick="event.preventDefault(); fetchRegsPage(<?php echo $page - 1; ?>);" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">Prev</a>
                            <?php endif; ?>
                            <?php for ($p = max(1, $page - 2); $p <= min($totalPages, $page + 2); $p++): ?>
                                <?php if ($p === $page): ?>
                                    <span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;"><?php echo $p; ?></span>
                                <?php else: ?>
                                    <a href="<?php echo e(admin_pagination_url($p)); ?>" onclick="event.preventDefault(); fetchRegsPage(<?php echo $p; ?>);" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;"><?php echo $p; ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>
                            <?php if ($page < $totalPages): ?>
                                <a href="<?php echo e(admin_pagination_url($page + 1)); ?>" onclick="event.preventDefault(); fetchRegsPage(<?php echo $page + 1; ?>);" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">Next</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <!-- SLIDE-OVER DRAWER FOR REGISTRATION REVIEW -->
            <div id="regDrawerOverlay" onclick="closeRegDrawer()"
                 style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); z-index: 1050; opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease; backdrop-filter: blur(2px);"></div>

            <div id="regDrawer"
                 style="position: fixed; top: 0; right: 0; bottom: 0; width: 100%; max-width: 540px; background: #ffffff; z-index: 1051; box-shadow: -8px 0 32px rgba(0,0,0,0.15); transform: translateX(100%); transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column; box-sizing: border-box;">
                <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; background: #f8fafc;">
                    <div>
                        <span id="regDrawerBadge" style="display: inline-block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; padding: 2px 8px; border-radius: 4px; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; margin-bottom: 4px;">REGISTRATION #0</span>
                        <h2 id="regDrawerName" style="margin: 0; font-size: 1.15rem; color: #0f172a; font-weight: 700;">Participant</h2>
                    </div>
                    <button type="button" onclick="closeRegDrawer()" style="width: 36px; height: 36px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #64748b; font-size: 16px; cursor: pointer;">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div style="padding: 24px; overflow-y: auto; flex: 1; display: flex; flex-direction: column; gap: 18px;">
                    <div style="border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; background: #f8fafc;">
                        <div style="font-size: 0.74rem; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">Event / Competition</div>
                        <div id="regDrawerEvent" style="font-size: 0.96rem; font-weight: 700; color: #002b7f; margin-bottom: 6px;"></div>
                        <div style="font-size: 0.84rem; color: #334155;"><strong>School / Grade:</strong> <span id="regDrawerSchool"></span></div>
                        <div style="font-size: 0.84rem; color: #334155; margin-top: 4px;"><strong>Email:</strong> <span id="regDrawerEmail"></span></div>
                        <div style="font-size: 0.84rem; color: #334155; margin-top: 4px;"><strong>Phone:</strong> <span id="regDrawerPhone"></span></div>
                    </div>

                    <div style="border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; background: #ffffff;">
                        <div style="font-size: 0.74rem; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">Team Members / Project Notes</div>
                        <div id="regDrawerNotes" style="font-size: 0.86rem; color: #334155; line-height: 1.6; white-space: pre-wrap;"></div>
                    </div>

                    <div style="border: 1px solid #cbd5e1; border-radius: 10px; padding: 18px; background: #f8fafc;">
                        <form method="POST" action="handlers/event-handler.php" style="margin: 0; display: flex; flex-direction: column; gap: 12px;">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="update_registration_status">
                            <input type="hidden" name="id" id="regStatusFormId" value="">
                            <input type="hidden" name="return_url" id="regStatusReturnUrl" value="<?php echo e($currentReturnUrl); ?>">

                            <div>
                                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Registration Status</label>
                                <select name="status" id="regStatusSelect" style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.86rem; background: #ffffff; box-sizing: border-box;">
                                    <option value="pending">Pending Review</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>

                            <div>
                                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Admin / Coordinator Notes</label>
                                <textarea name="admin_notes" id="regAdminNotes" rows="3" placeholder="Internal notes, team verification, slot allocation..."
                                          style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; font-family: inherit; box-sizing: border-box;"></textarea>
                            </div>

                            <?php if (admin_can('events', 'edit')): ?>
                            <button type="submit" style="height: 40px; padding: 0 18px; border: 1px solid #002b7f; border-radius: 8px; background: #002b7f; color: #ffffff; font-size: 0.85rem; font-weight: 600; cursor: pointer;">
                                <i class="fa-solid fa-floppy-disk"></i> Save Status & Notes
                            </button>
                            <?php endif; ?>
                        </form>
                    </div>

                    <?php if (admin_can('events', 'delete')): ?>
                    <div style="display: flex; justify-content: flex-end;">
                        <form method="POST" action="handlers/event-handler.php" style="margin: 0;" onsubmit="return confirm('Permanently delete this registration?');">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="delete_registration">
                            <input type="hidden" name="id" id="regDeleteFormId" value="">
                            <input type="hidden" name="return_url" id="regDeleteReturnUrl" value="<?php echo e($currentReturnUrl); ?>">
                            <button type="submit" style="background: none; border: none; color: #ef4444; font-size: 0.82rem; font-weight: 600; cursor: pointer;">
                                <i class="fa-regular fa-trash-can"></i> Delete Registration
                            </button>
                        </form>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <script>
                window.REGS_MAP = {};
                (<?php echo json_encode($registrations, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>).forEach(r => {
                    window.REGS_MAP[Number(r.id)] = r;
                });

                let regsSearchTimer = null;
                let regsAbortCtrl = null;
                let currentRegsPage = <?php echo (int)$page; ?>;

                function escapeRegHtml(str) {
                    return String(str ?? '')
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#39;');
                }

                function getRegFilterParams(targetPage) {
                    const params = new URLSearchParams();
                    const q       = (document.getElementById('regSearchInput')?.value || '').trim();
                    const evId    = document.getElementById('regEventFilter')?.value || '';
                    const status  = document.getElementById('regStatusFilter')?.value || '';
                    const sort    = document.getElementById('regSortFilter')?.value || 'newest';
                    const perPage = document.getElementById('regPerPageFilter')?.value || '10';
                    if (q) params.set('q', q);
                    if (evId) params.set('event_id', evId);
                    if (status) params.set('status', status);
                    if (sort && sort !== 'newest') params.set('sort', sort);
                    if (perPage && perPage !== '10') params.set('per_page', perPage);
                    if (targetPage && targetPage > 1) params.set('page', String(targetPage));
                    return params;
                }

                function updateClearRegsBtn() {
                    const btn = document.getElementById('clearRegsFilterBtn');
                    if (!btn) return;
                    const q       = (document.getElementById('regSearchInput')?.value || '').trim();
                    const evId    = document.getElementById('regEventFilter')?.value || '';
                    const status  = document.getElementById('regStatusFilter')?.value || '';
                    const sort    = document.getElementById('regSortFilter')?.value || 'newest';
                    const perPage = document.getElementById('regPerPageFilter')?.value || '10';
                    btn.style.display = (q || evId || status || sort !== 'newest' || perPage !== '10') ? 'inline-flex' : 'none';
                }

                function handleRegSearchInput() {
                    updateClearRegsBtn();
                    clearTimeout(regsSearchTimer);
                    regsSearchTimer = setTimeout(() => fetchRegsPage(1), 260);
                }

                function resetRegFilters() {
                    document.getElementById('regSearchInput').value = '';
                    document.getElementById('regEventFilter').value = '';
                    document.getElementById('regStatusFilter').value = '';
                    document.getElementById('regSortFilter').value = 'newest';
                    document.getElementById('regPerPageFilter').value = '10';
                    updateClearRegsBtn();
                    fetchRegsPage(1);
                }

                function renderRegsRows(rows) {
                    const tbody = document.getElementById('regsTableBody');
                    if (!tbody) return;
                    window.REGS_MAP = {};

                    if (!Array.isArray(rows) || rows.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding:50px 20px; color:#64748b;"><i class="fa-solid fa-clipboard-list" style="font-size:38px; color:#cbd5e1; display:block; margin-bottom:12px;"></i><strong style="font-size:1rem; color:#1e293b; display:block; margin-bottom:4px;">No registrations yet</strong><span style="font-size:0.88rem;">Participant submissions from "Submit Registration →" will appear here.</span></td></tr>`;
                        return;
                    }

                    tbody.innerHTML = rows.map(r => {
                        const id = Number(r.id);
                        window.REGS_MAP[id] = r;
                        const statusHtml = r.status === 'confirmed'
                            ? `<span style="display:inline-flex;align-items:center;padding:3px 8px;border-radius:6px;font-size:0.75rem;font-weight:600;background:#dcfce7;color:#15803d;border:1px solid #bbf7d0;">Confirmed</span>`
                            : (r.status === 'cancelled'
                                ? `<span style="display:inline-flex;align-items:center;padding:3px 8px;border-radius:6px;font-size:0.75rem;font-weight:600;background:#fee2e2;color:#991b1b;border:1px solid #fecaca;">Cancelled</span>`
                                : `<span style="display:inline-flex;align-items:center;padding:3px 8px;border-radius:6px;font-size:0.75rem;font-weight:600;background:#fef3c7;color:#92400e;border:1px solid #fde68a;">Pending</span>`);

                        return `
                            <tr style="border-bottom: 1px solid #f1f5f9;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                <td style="padding: 12px 16px; vertical-align: middle;">
                                    <a href="javascript:void(0)" onclick="openRegDrawer(${id})" style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block;">${escapeRegHtml(r.student_name)}</a>
                                    <div style="font-size: 0.76rem; color: #64748b; margin-top: 3px;">
                                        <span>${escapeRegHtml(r.email)}</span> • <span>${escapeRegHtml(r.phone)}</span>
                                    </div>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle;">
                                    <span style="display: block; font-size: 0.85rem; font-weight: 600; color: #1e293b;">${escapeRegHtml(r.event_title || ('Event #' + r.event_id))}</span>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; font-size: 0.84rem; color: #334155;">${escapeRegHtml(r.school_or_grade)}</td>
                                <td style="padding: 12px 14px; vertical-align: middle; font-size: 0.8rem; color: #475569;">${escapeRegHtml(r.created_at || '')}</td>
                                <td style="padding: 12px 14px; vertical-align: middle;">${statusHtml}</td>
                                <td style="padding: 12px 16px; vertical-align: middle; text-align: center;">
                                    <button type="button" onclick="openRegDrawer(${id})" style="height:32px;padding:0 12px;border-radius:6px;background:#f8fafc;border:1px solid #e2e8f0;color:#002b7f;font-size:0.8rem;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;"><i class="fa-regular fa-eye"></i> View</button>
                                </td>
                            </tr>`;
                    }).join('');
                }

                function renderRegsFooter(data) {
                    const infoEl = document.getElementById('regsPaginationInfo');
                    const ctrlEl = document.getElementById('regsPaginationControls');
                    const rowCount = Array.isArray(data.rows) ? data.rows.length : 0;
                    const totFiltered = Number(data.total_filtered || 0);
                    const totCount = Number(data.total_count || 0);
                    const page = Number(data.page || 1);
                    const totPages = Number(data.total_pages || 1);
                    const offset = Number(data.offset || 0);

                    if (infoEl) {
                        let html = totFiltered > 0
                            ? `Showing <strong>${offset + 1}–${offset + rowCount}</strong> of <strong>${totFiltered}</strong> registrations`
                            : `Showing <strong>0</strong> of <strong>0</strong> registrations`;
                        if (totFiltered < totCount) html += ` (filtered from ${totCount} total)`;
                        infoEl.innerHTML = html;
                    }
                    if (!ctrlEl) return;
                    if (totPages <= 1) {
                        ctrlEl.style.display = 'none';
                        ctrlEl.innerHTML = '';
                        return;
                    }
                    const pageHref = (p) => 'event-registrations.php' + (getRegFilterParams(p).toString() ? '?' + getRegFilterParams(p).toString() : '');
                    let html = page > 1 ? `<a href="${escapeRegHtml(pageHref(page - 1))}" onclick="event.preventDefault(); fetchRegsPage(${page - 1});" style="padding:6px 12px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;color:#334155;text-decoration:none;font-size:0.82rem;">Prev</a>` : '';
                    for (let p = Math.max(1, page - 2); p <= Math.min(totPages, page + 2); p++) {
                        html += (p === page)
                            ? `<span style="padding:6px 12px;border:1px solid #002b7f;border-radius:6px;background:#002b7f;color:#fff;font-size:0.82rem;font-weight:700;">${p}</span>`
                            : `<a href="${escapeRegHtml(pageHref(p))}" onclick="event.preventDefault(); fetchRegsPage(${p});" style="padding:6px 12px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;color:#334155;text-decoration:none;font-size:0.82rem;">${p}</a>`;
                    }
                    html += page < totPages ? `<a href="${escapeRegHtml(pageHref(page + 1))}" onclick="event.preventDefault(); fetchRegsPage(${page + 1});" style="padding:6px 12px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;color:#334155;text-decoration:none;font-size:0.82rem;">Next</a>` : '';
                    ctrlEl.innerHTML = html;
                    ctrlEl.style.display = 'flex';
                }

                async function fetchRegsPage(targetPage = 1) {
                    currentRegsPage = targetPage;
                    updateClearRegsBtn();
                    if (regsAbortCtrl) regsAbortCtrl.abort();
                    regsAbortCtrl = new AbortController();

                    const urlParams = getRegFilterParams(targetPage);
                    const historyQs = urlParams.toString();
                    const fetchParams = new URLSearchParams(urlParams);
                    fetchParams.set('ajax', '1');

                    try {
                        const res = await fetch('event-registrations.php?' + fetchParams.toString(), { headers: { 'Accept': 'application/json' }, signal: regsAbortCtrl.signal });
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        const data = await res.json();
                        if (!data || !data.success) throw new Error('Invalid JSON');

                        currentRegsPage = Number(data.page || 1);
                        renderRegsRows(data.rows);
                        renderRegsFooter(data);
                        window.history.replaceState({ page: currentRegsPage }, '', 'event-registrations.php' + (historyQs ? '?' + historyQs : ''));

                        const retVal = 'admin/event-registrations.php' + (historyQs ? '?' + historyQs : '');
                        const sr = document.getElementById('regStatusReturnUrl');
                        const dr = document.getElementById('regDeleteReturnUrl');
                        if (sr) sr.value = retVal;
                        if (dr) dr.value = retVal;
                    } catch (err) {
                        if (err.name === 'AbortError') return;
                        window.location.href = 'event-registrations.php' + (historyQs ? '?' + historyQs : '');
                    }
                }

                function openRegDrawer(id) {
                    const r = window.REGS_MAP[Number(id)];
                    if (!r) return;

                    document.getElementById('regDrawerBadge').textContent = 'REGISTRATION #' + r.id;
                    document.getElementById('regDrawerName').textContent = r.student_name || '';
                    document.getElementById('regDrawerEvent').textContent = r.event_title || ('Event #' + r.event_id);
                    document.getElementById('regDrawerSchool').textContent = r.school_or_grade || '';
                    document.getElementById('regDrawerEmail').textContent = r.email || '';
                    document.getElementById('regDrawerPhone').textContent = r.phone || '';
                    document.getElementById('regDrawerNotes').textContent = r.team_or_notes || 'No additional notes provided.';

                    document.getElementById('regStatusFormId').value = r.id;
                    const delIdEl = document.getElementById('regDeleteFormId');
                    if (delIdEl) delIdEl.value = r.id;
                    document.getElementById('regStatusSelect').value = r.status || 'pending';
                    document.getElementById('regAdminNotes').value = r.admin_notes || '';

                    const overlay = document.getElementById('regDrawerOverlay');
                    const drawer = document.getElementById('regDrawer');
                    overlay.style.visibility = 'visible';
                    overlay.style.opacity = '1';
                    drawer.style.transform = 'translateX(0)';
                    document.body.style.overflow = 'hidden';
                }

                function closeRegDrawer() {
                    const overlay = document.getElementById('regDrawerOverlay');
                    const drawer = document.getElementById('regDrawer');
                    overlay.style.opacity = '0';
                    drawer.style.transform = 'translateX(100%)';
                    setTimeout(() => {
                        overlay.style.visibility = 'hidden';
                        document.body.style.overflow = '';
                    }, 300);
                }

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') closeRegDrawer();
                });
            </script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

