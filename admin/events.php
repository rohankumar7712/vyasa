<?php
// ========================================================
// ADMIN EVENTS & PROGRAMS MANAGEMENT
// Database Integrated, Hybrid Pagination, Slide-Over Drawer
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/../core/events-helper.php';
require_once __DIR__ . '/includes/auth-guard.php';
require_once __DIR__ . '/includes/admin-pagination.php';

$admin_page_title = "Events & Programs";
$breadcrumb = "Events & Programs";
$active_admin_page = "events";

$pdo = get_db_connection();
ensure_events_table($pdo);
ensure_event_registrations_table($pdo);

$eventTypeLabels = [
    'flagship'    => 'Flagship Event',
    'seminar'     => 'Academic Seminar',
    'sports'      => 'Sports & Tournament',
    'fest'        => 'Fest & Exhibition',
    'workshop'    => 'Workshop',
    'webinar'     => 'Webinar',
    'competition' => 'Competition',
];

// Filters & Search Parameters
$searchQuery = trim($_GET['q'] ?? '');
$typeFilter  = trim($_GET['type'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');
$sortFilter  = trim($_GET['sort'] ?? 'newest');
$perPageRaw  = (int)($_GET['per_page'] ?? 10);
$perPage     = in_array($perPageRaw, [5, 10, 15, 25, 50], true) ? $perPageRaw : 10;

$whereClause = "WHERE 1=1";
$params = [];

if ($searchQuery !== '') {
    $whereClause .= " AND (title LIKE :q OR short_desc LIKE :q OR venue LIKE :q OR speaker_or_host LIKE :q)";
    $params[':q'] = '%' . $searchQuery . '%';
}

if ($typeFilter !== '' && isset($eventTypeLabels[$typeFilter])) {
    $whereClause .= " AND event_type = :etype";
    $params[':etype'] = $typeFilter;
}

if ($statusFilter !== '') {
    $whereClause .= " AND status = :status";
    $params[':status'] = $statusFilter;
}

$orderBy = "created_at DESC";
if ($sortFilter === 'event_date_asc') {
    $orderBy = "COALESCE(event_date, '9999-12-31') ASC, created_at DESC";
} elseif ($sortFilter === 'event_date_desc') {
    $orderBy = "COALESCE(event_date, '1970-01-01') DESC, created_at DESC";
} elseif ($sortFilter === 'title_asc') {
    $orderBy = "title ASC";
}

// Fetch Filtered Events (Server-Side Paginated)
$selectEventsSql = "SELECT e.*, (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.id) AS registration_count";
$pag = admin_paginate_sql($pdo, $selectEventsSql, "FROM events e $whereClause", $orderBy, $params, $perPage);
$events = $pag['rows'];

// Overall Metrics (Combined Query)
$eventMetrics = $pdo->query("
    SELECT COUNT(*) AS total,
           SUM(status = 'published') AS pub_cnt,
           SUM(status = 'draft') AS draft_cnt,
           SUM(is_featured = 1) AS feat_cnt
    FROM events
")->fetch(PDO::FETCH_ASSOC);

$totalRegistrations = (int)$pdo->query("SELECT COUNT(*) FROM event_registrations")->fetchColumn();

$totalCount     = (int)($eventMetrics['total'] ?? 0);
$publishedCount = (int)($eventMetrics['pub_cnt'] ?? 0);
$draftCount     = (int)($eventMetrics['draft_cnt'] ?? 0);
$featuredCount  = (int)($eventMetrics['feat_cnt'] ?? 0);

// Client-Side AJAX Pagination JSON Endpoint
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success'         => true,
        'rows'            => $events,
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

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 24px;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Events & Programs</h1>
                            <i class="fa-regular fa-calendar-days title-icon"></i>
                        </div>
                        <div class="page-stats-subtitle">
                            <span><?php echo $totalCount; ?> Total Events</span>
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

                    <div class="header-actions" style="display: flex; gap: 10px; align-items: center;">
                        <a href="<?php echo BASE_URL; ?>/admin/event-registrations.php"
                           style="height: 40px; padding: 0 16px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; color: #334155; font-size: 0.85rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-sizing: border-box;">
                            <i class="fa-solid fa-clipboard-list" style="color: #0284c7;"></i> Registrations (<?php echo $totalRegistrations; ?>)
                        </a>
                        <?php if (admin_can('events', 'create')): ?>
                        <button onclick="openEventDrawer()" type="button"
                                style="height: 40px; padding: 0 18px; background: #002b7f; border: 1px solid #002b7f; border-radius: 8px; color: #ffffff; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-sizing: border-box; box-shadow: 0 2px 4px rgba(0,43,127,0.15); transition: all 0.2s;">
                            <i class="fa-solid fa-plus"></i> Add Event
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

            <section class="card" style="padding: 0; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; margin: 0; width: 100%; box-sizing: border-box; background: #ffffff;">

                <!-- Filters Toolbar -->
                <div style="padding: 16px 20px; background: #ffffff; border-bottom: 1px solid #e2e8f0;">
                    <form id="eventsFilterForm" method="GET" action="events.php" onsubmit="event.preventDefault(); fetchEventsPage(1);" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; margin: 0;">

                        <!-- Search -->
                        <div style="position: relative; flex: 1; min-width: 240px; max-width: 360px;">
                            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.85rem; pointer-events: none;"></i>
                            <input type="text" id="eventSearchInput" name="q" value="<?php echo e($searchQuery); ?>" placeholder="Search event title, venue, speaker..."
                                   oninput="handleEventSearchInput()"
                                   style="width: 100%; height: 40px; padding: 0 14px 0 38px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #1e293b; outline: none; background: #ffffff; box-sizing: border-box; transition: border-color 0.2s;"
                                   onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                        </div>

                        <!-- Filter Dropdowns -->
                        <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                            <select id="eventTypeFilter" name="type" onchange="fetchEventsPage(1)"
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="">All Event Types</option>
                                <?php foreach ($eventTypeLabels as $tk => $tl): ?>
                                    <option value="<?php echo e($tk); ?>" <?php echo $typeFilter === $tk ? 'selected' : ''; ?>>
                                        <?php echo e($tl); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <select id="eventStatusFilter" name="status" onchange="fetchEventsPage(1)"
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="">All Statuses</option>
                                <option value="published" <?php echo $statusFilter === 'published' ? 'selected' : ''; ?>>Published</option>
                                <option value="draft" <?php echo $statusFilter === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                <option value="archived" <?php echo $statusFilter === 'archived' ? 'selected' : ''; ?>>Archived</option>
                            </select>

                            <select id="eventSortFilter" name="sort" onchange="fetchEventsPage(1)"
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="newest" <?php echo $sortFilter === 'newest' ? 'selected' : ''; ?>>Newest Added</option>
                                <option value="event_date_asc" <?php echo $sortFilter === 'event_date_asc' ? 'selected' : ''; ?>>Event Date (Earliest)</option>
                                <option value="event_date_desc" <?php echo $sortFilter === 'event_date_desc' ? 'selected' : ''; ?>>Event Date (Latest)</option>
                                <option value="title_asc" <?php echo $sortFilter === 'title_asc' ? 'selected' : ''; ?>>Title (A-Z)</option>
                            </select>

                            <select id="eventPerPageFilter" name="per_page" onchange="fetchEventsPage(1)" title="Rows per page"
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <?php foreach ([5, 10, 15, 25, 50] as $pp): ?>
                                    <option value="<?php echo $pp; ?>" <?php echo $perPage === $pp ? 'selected' : ''; ?>><?php echo $pp; ?> / page</option>
                                <?php endforeach; ?>
                            </select>

                            <?php $hasActiveFilters = ($searchQuery !== '' || $typeFilter !== '' || $statusFilter !== '' || $sortFilter !== 'newest' || $perPage !== 10); ?>
                            <a id="clearEventsFilterBtn" href="events.php" onclick="event.preventDefault(); resetEventFilters();"
                               style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #475569; font-size: 0.85rem; font-weight: 600; text-decoration: none; display: <?php echo $hasActiveFilters ? 'inline-flex' : 'none'; ?>; align-items: center; gap: 6px; box-sizing: border-box;">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Table -->
                <div class="events-table-container" style="width: 100%; overflow-x: auto;">
                    <table style="width: 100%; min-width: 900px; border-collapse: collapse; text-align: left; margin: 0;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 40%;">EVENT TITLE & VENUE</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 18%;">TYPE</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 18%;">DATE & TIME</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 12%;">STATUS</th>
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 12%; text-align: center;">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="eventsTableBody">
                            <?php if (empty($events)): ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                        <i class="fa-regular fa-calendar-xmark" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                        <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No events found</strong>
                                        <span style="font-size: 0.88rem;">Try adjusting your filters or click "Add Event" to create one.</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($events as $ev): ?>
                                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                        <td style="padding: 12px 16px; vertical-align: middle;">
                                            <div style="display: flex; align-items: center; gap: 12px;">
                                                <?php if (!empty($ev['image_path'])): ?>
                                                    <img src="<?php echo e(asset_url($ev['image_path'])); ?>" alt="" style="width: 46px; height: 46px; border-radius: 8px; object-fit: cover; flex-shrink: 0; border: 1px solid #e2e8f0;">
                                                <?php else: ?>
                                                    <div style="width: 46px; height: 46px; border-radius: 8px; background: #eff6ff; color: #1d4ed8; font-size: 16px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #bfdbfe;">
                                                        <i class="fa-regular fa-calendar-days"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <div style="min-width: 0;">
                                                    <a href="javascript:void(0)" onclick="editEventDrawer(<?php echo (int)$ev['id']; ?>)"
                                                       style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block; line-height: 1.35;">
                                                        <?php echo e($ev['title']); ?>
                                                    </a>
                                                    <div style="font-size: 0.76rem; color: #64748b; margin-top: 3px;">
                                                        <?php if (!empty($ev['venue'])): ?>
                                                            <span><i class="fa-solid fa-location-dot" style="font-size: 11px; color: #94a3b8; margin-right: 4px;"></i><?php echo e($ev['venue']); ?></span>
                                                        <?php elseif (!empty($ev['speaker_or_host'])): ?>
                                                            <span><i class="fa-regular fa-user" style="font-size: 11px; color: #94a3b8; margin-right: 4px;"></i><?php echo e($ev['speaker_or_host']); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                            <span style="display: inline-block; padding: 3px 9px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;">
                                                <?php echo e($eventTypeLabels[$ev['event_type']] ?? ucfirst($ev['event_type'])); ?>
                                            </span>
                                        </td>

                                        <td style="padding: 12px 14px; vertical-align: middle;">
                                            <span style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155;">
                                                <?php echo e($ev['date_label'] ?: (!empty($ev['event_date']) ? strtoupper(date('M d, Y', strtotime($ev['event_date']))) : '—')); ?>
                                            </span>
                                            <?php if (!empty($ev['time_text'])): ?>
                                                <span style="display: block; font-size: 0.74rem; color: #64748b; margin-top: 2px;">
                                                    <?php echo e($ev['time_text']); ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                            <?php if ($ev['status'] === 'published'): ?>
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;">
                                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e;"></span> Published
                                                </span>
                                            <?php elseif ($ev['status'] === 'draft'): ?>
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #fef3c7; color: #92400e; border: 1px solid #fde68a;">
                                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #d97706;"></span> Draft
                                                </span>
                                            <?php else: ?>
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;">
                                                    Archived
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <td style="padding: 12px 16px; vertical-align: middle; text-align: center; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                <?php if (admin_can('events', 'edit')): ?>
                                                <button type="button" onclick="editEventDrawer(<?php echo (int)$ev['id']; ?>)"
                                                        style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;"
                                                        title="Edit Event">
                                                    <i class="fa-regular fa-pen-to-square" style="font-size: 13px;"></i>
                                                </button>
                                                <form method="POST" action="handlers/event-handler.php" style="margin: 0; display: inline;">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="toggle_status">
                                                    <input type="hidden" name="id" value="<?php echo (int)$ev['id']; ?>">
                                                    <button type="submit"
                                                            style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: <?php echo $ev['status'] === 'published' ? '#16a34a' : '#94a3b8'; ?>; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;"
                                                            title="<?php echo $ev['status'] === 'published' ? 'Set as Draft' : 'Publish Event'; ?>">
                                                        <i class="fa-solid <?php echo $ev['status'] === 'published' ? 'fa-toggle-on' : 'fa-toggle-off'; ?>" style="font-size: 15px;"></i>
                                                    </button>
                                                </form>
                                                <?php endif; ?>

                                                <?php if (admin_can('events', 'delete')): ?>
                                                <form method="POST" action="handlers/event-handler.php" style="margin: 0; display: inline;" onsubmit="return confirm('Permanently delete this event?');">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo (int)$ev['id']; ?>">
                                                    <button type="submit"
                                                            style="width: 32px; height: 32px; border-radius: 6px; background: #fff5f5; border: 1px solid #fed7d7; color: #e53e3e; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;"
                                                            title="Delete Event">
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

                <!-- Pagination Footer -->
                <?php
                    $startNum = $pag['total_filtered'] > 0 ? $pag['offset'] + 1 : 0;
                    $endNum   = $pag['total_filtered'] > 0 ? $pag['offset'] + count($events) : 0;
                ?>
                <div id="eventsPaginationFooter" class="table-footer" style="padding: 16px 20px; background: #ffffff; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
                    <div id="eventsPaginationInfo" class="footer-pagination-info" style="font-size: 0.85rem; color: #64748b;">
                        <?php if ($pag['total_filtered'] > 0): ?>
                            Showing <strong><?php echo $startNum; ?>–<?php echo $endNum; ?></strong> of <strong><?php echo (int)$pag['total_filtered']; ?></strong> events
                        <?php else: ?>
                            Showing <strong>0</strong> of <strong>0</strong> events
                        <?php endif; ?>
                        <?php if ($pag['total_filtered'] < $totalCount): ?>
                            (filtered from <?php echo $totalCount; ?> total)
                        <?php endif; ?>
                    </div>

                    <div id="eventsPaginationControls" class="pagination-controls" style="display: <?php echo $pag['total_pages'] > 1 ? 'flex' : 'none'; ?>; gap: 6px; align-items: center; flex-wrap: wrap;">
                        <?php if ($pag['total_pages'] > 1): ?>
                            <?php if ($pag['page'] > 1): ?>
                                <a href="<?php echo e(admin_pagination_url($pag['page'] - 1)); ?>" onclick="event.preventDefault(); fetchEventsPage(<?php echo $pag['page'] - 1; ?>);"
                                   style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </a>
                            <?php else: ?>
                                <span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </span>
                            <?php endif; ?>

                            <?php for ($p = max(1, $pag['page'] - 2); $p <= min($pag['total_pages'], $pag['page'] + 2); $p++): ?>
                                <?php if ($p === $pag['page']): ?>
                                    <span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;"><?php echo $p; ?></span>
                                <?php else: ?>
                                    <a href="<?php echo e(admin_pagination_url($p)); ?>" onclick="event.preventDefault(); fetchEventsPage(<?php echo $p; ?>);"
                                       style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;"><?php echo $p; ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($pag['page'] < $pag['total_pages']): ?>
                                <a href="<?php echo e(admin_pagination_url($pag['page'] + 1)); ?>" onclick="event.preventDefault(); fetchEventsPage(<?php echo $pag['page'] + 1; ?>);"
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

            <!-- SLIDE-OVER DRAWER FOR CREATE / EDIT EVENT -->
            <div id="eventDrawerOverlay" onclick="closeEventDrawer()"
                 style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); z-index: 1050; opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease; backdrop-filter: blur(2px);">
            </div>

            <div id="eventDrawer"
                 style="position: fixed; top: 0; right: 0; bottom: 0; width: 100%; max-width: 620px; background: #ffffff; z-index: 1051; box-shadow: -8px 0 32px rgba(0,0,0,0.15); transform: translateX(100%); transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column; box-sizing: border-box;">

                <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; background: #f8fafc; flex-shrink: 0;">
                    <div>
                        <span id="eventDrawerBadge" style="display: inline-block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 2px 8px; border-radius: 4px; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; margin-bottom: 4px;">
                            NEW EVENT
                        </span>
                        <h2 id="eventDrawerTitle" style="margin: 0; font-size: 1.15rem; color: #0f172a; font-weight: 700;">
                            Create Event / Program
                        </h2>
                    </div>
                    <button type="button" onclick="closeEventDrawer()"
                            style="width: 36px; height: 36px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #64748b; font-size: 16px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <form id="eventForm" method="POST" action="handlers/event-handler.php" enctype="multipart/form-data" style="display: flex; flex-direction: column; flex: 1; overflow: hidden; margin: 0;">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" id="eventId" value="">
                    <input type="hidden" name="event_type" id="eventType" value="seminar">
                    <input type="hidden" name="action_label" id="eventActionLabel" value="">

                    <!-- STEP 1: CHOOSE EVENT TYPE -->
                    <div id="eventTypeChooserStep1" style="padding: 24px; overflow-y: auto; flex: 1; display: none; flex-direction: column; gap: 14px;">
                        <div style="margin-bottom: 4px;">
                            <h3 style="margin: 0 0 4px 0; font-size: 1rem; color: #0f172a; font-weight: 700;">Step 1: Select Event Category</h3>
                            <p style="margin: 0; font-size: 0.84rem; color: #64748b;">Choose what kind of event or program you want to publish. Only the relevant fields will be shown next.</p>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <?php
                                $typeCardMeta = [
                                    'flagship'    => ['icon' => 'fa-star',             'color' => '#d97706', 'bg' => '#fef3c7', 'desc' => 'Annual Day, VMUN & major campus highlights'],
                                    'seminar'     => ['icon' => 'fa-chalkboard-user',  'color' => '#1d4ed8', 'bg' => '#eff6ff', 'desc' => 'Symposia, board prep & academic lectures'],
                                    'sports'      => ['icon' => 'fa-trophy',           'color' => '#16a34a', 'bg' => '#f0fdf4', 'desc' => 'Tournaments, leagues & athletics fixtures'],
                                    'fest'        => ['icon' => 'fa-masks-theater',    'color' => '#9333ea', 'bg' => '#faf5ff', 'desc' => 'Open mic, theater & creative exhibitions'],
                                    'workshop'    => ['icon' => 'fa-screwdriver-wrench','color' => '#dc2626', 'bg' => '#fef2f2', 'desc' => 'Hands-on on-campus skill workshops'],
                                    'webinar'     => ['icon' => 'fa-video',            'color' => '#0284c7', 'bg' => '#f0f9ff', 'desc' => 'Online live expert talks & sessions'],
                                    'competition' => ['icon' => 'fa-medal',            'color' => '#002b7f', 'bg' => '#eff6ff', 'desc' => 'Olympiads & contests with registration form'],
                                ];
                                foreach ($eventTypeLabels as $tk => $tl):
                                    $meta = $typeCardMeta[$tk] ?? ['icon' => 'fa-calendar-days', 'color' => '#002b7f', 'bg' => '#eff6ff', 'desc' => ''];
                            ?>
                                <button type="button" onclick="selectEventTypeForForm('<?php echo e($tk); ?>')"
                                        style="text-align: left; padding: 14px; border: 1.5px solid #e2e8f0; border-radius: 10px; background: #ffffff; cursor: pointer; display: flex; align-items: flex-start; gap: 12px; transition: all 0.15s;"
                                        onmouseenter="this.style.borderColor='#002b7f'; this.style.background='#f8fafc';"
                                        onmouseleave="this.style.borderColor='#e2e8f0'; this.style.background='#ffffff';">
                                    <div style="width: 38px; height: 38px; border-radius: 8px; background: <?php echo e($meta['bg']); ?>; color: <?php echo e($meta['color']); ?>; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 15px;">
                                        <i class="fa-solid <?php echo e($meta['icon']); ?>"></i>
                                    </div>
                                    <div style="min-width: 0;">
                                        <div style="font-size: 0.9rem; font-weight: 700; color: #0f172a; margin-bottom: 3px;"><?php echo e($tl); ?></div>
                                        <div style="font-size: 0.76rem; color: #64748b; line-height: 1.35;"><?php echo e($meta['desc']); ?></div>
                                    </div>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- STEP 2: TAILORED EVENT DETAILS FORM -->
                    <div id="eventFormStep2" style="padding: 24px; overflow-y: auto; flex: 1; display: flex; flex-direction: column; gap: 16px;">
                        <div id="eventSelectedTypeBar" style="display: flex; align-items: center; justify-content: space-between; padding: 10px 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                            <div style="font-size: 0.84rem; color: #334155;">
                                Category: <strong id="selectedTypeLabelText" style="color: #002b7f;">Academic Seminar</strong>
                            </div>
                            <button type="button" id="changeEventTypeBtn" onclick="backToEventTypeChooser()"
                                    style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px 10px; font-size: 0.76rem; font-weight: 600; color: #334155; cursor: pointer;">
                                <i class="fa-solid fa-arrow-left"></i> Change Type
                            </button>
                        </div>

                        <div>
                            <label id="lblEventTitle" style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Event Title *</label>
                            <input type="text" name="title" id="eventTitle" required placeholder="e.g. AI & Ethic Symposium"
                                   style="width: 100%; height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; box-sizing: border-box;">
                        </div>

                        <div id="fieldWrapDateBadgeGrid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div id="fieldWrapBadge">
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Category Tag / Badge</label>
                                <input type="text" name="badge_text" id="eventBadge" placeholder="e.g. SEMINAR, SPORTS"
                                       style="width: 100%; height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.86rem; box-sizing: border-box;">
                            </div>
                            <div>
                                <label id="lblEventDate" style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Event Date</label>
                                <input type="date" name="event_date" id="eventDate"
                                       style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; box-sizing: border-box;">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div>
                                <label id="lblEventDateLabel" style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Display Date Label</label>
                                <input type="text" name="date_label" id="eventDateLabel" placeholder="e.g. MARCH 22"
                                       style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Time</label>
                                <input type="text" name="time_text" id="eventTime" placeholder="e.g. 10:00 AM - 1:00 PM"
                                       style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; box-sizing: border-box;">
                            </div>
                        </div>

                        <div id="fieldWrapVenueSpeakerGrid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div id="fieldWrapVenue">
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Venue / Campus</label>
                                <input type="text" name="venue" id="eventVenue" placeholder="e.g. Main Auditorium"
                                       style="width: 100%; height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.86rem; box-sizing: border-box;">
                            </div>
                            <div id="fieldWrapSpeaker">
                                <label id="lblEventSpeaker" style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Speaker / Facilitator</label>
                                <input type="text" name="speaker_or_host" id="eventSpeaker" placeholder="e.g. Dr. Ramesh S."
                                       style="width: 100%; height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.86rem; box-sizing: border-box;">
                            </div>
                        </div>

                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Short Summary (Card Description)</label>
                            <textarea name="short_desc" id="eventShortDesc" rows="2" placeholder="Brief summary shown on the event card..."
                                      style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.86rem; font-family: inherit; box-sizing: border-box; resize: vertical;"></textarea>
                        </div>

                        <div id="fieldWrapFullDetails">
                            <label id="lblFullDetails" style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Full Agenda / Schedule</label>
                            <textarea name="full_details" id="eventFullDetails" rows="4" placeholder="Shown when visitors click to view full details..."
                                      style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.86rem; font-family: inherit; box-sizing: border-box; resize: vertical;"></textarea>
                        </div>

                        <div id="fieldWrapActionUrl" style="display: none;">
                            <label id="lblActionUrl" style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Link URL (Optional)</label>
                            <input type="text" name="action_url" id="eventActionUrl" placeholder=""
                                   style="width: 100%; height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.86rem; box-sizing: border-box;">
                        </div>

                        <div id="fieldWrapUploadsGrid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div id="fieldWrapImage">
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Cover Image (Optional)</label>
                                <input type="file" name="event_image" accept="image/*" style="font-size: 0.8rem; width: 100%;">
                                <div id="currentEventImageInfo" style="font-size: 0.74rem; color: #64748b; margin-top: 4px;"></div>
                            </div>
                            <div id="fieldWrapPdf">
                                <label id="lblPdfUpload" style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Agenda / Fixtures PDF (Optional)</label>
                                <input type="file" name="attachment_pdf" accept=".pdf,.doc,.docx" style="font-size: 0.8rem; width: 100%;">
                                <div id="currentEventPdfInfo" style="font-size: 0.74rem; color: #64748b; margin-top: 4px;"></div>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; align-items: center;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Status</label>
                                <select name="status" id="eventStatus" style="width: 100%; height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.86rem; background: #ffffff; box-sizing: border-box;">
                                    <option value="published">Published</option>
                                    <option value="draft">Draft</option>
                                    <option value="archived">Archived</option>
                                </select>
                            </div>
                            <label id="fieldWrapFeatured" style="display: flex; align-items: center; gap: 8px; font-size: 0.84rem; font-weight: 600; color: #334155; padding-top: 20px; cursor: pointer;">
                                <input type="checkbox" name="is_featured" id="eventIsFeatured" value="1"> Featured Flagship Highlight
                            </label>
                        </div>
                    </div>

                    <div id="eventDrawerFooter" style="padding: 16px 24px; border-top: 1px solid #e2e8f0; background: #f8fafc; display: flex; justify-content: flex-end; gap: 12px;">
                        <button type="button" onclick="closeEventDrawer()" style="height: 40px; padding: 0 18px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #475569; font-weight: 600; cursor: pointer;">Cancel</button>
                        <button type="submit" style="height: 40px; padding: 0 22px; border: 1px solid #002b7f; border-radius: 8px; background: #002b7f; color: #ffffff; font-weight: 600; cursor: pointer;">
                            <i class="fa-solid fa-check"></i> <span id="eventSubmitBtnText">Save Event</span>
                        </button>
                    </div>
                </form>
            </div>

            <script>
                const EV_BASE_URL   = <?php echo json_encode(BASE_URL); ?>;
                const EV_CSRF       = <?php echo json_encode(csrf_token()); ?>;
                const EV_CAN_EDIT   = <?php echo admin_can('events', 'edit') ? 'true' : 'false'; ?>;
                const EV_CAN_DELETE = <?php echo admin_can('events', 'delete') ? 'true' : 'false'; ?>;
                const EV_TYPE_LABELS = <?php echo json_encode($eventTypeLabels); ?>;
                window.EVENTS_MAP = {};
                (<?php echo json_encode($events, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>).forEach(item => {
                    window.EVENTS_MAP[Number(item.id)] = item;
                });

                let eventSearchTimer = null;
                let eventAbortCtrl = null;
                let currentEventPage = <?php echo (int)$pag['page']; ?>;

                function escapeEvHtml(str) {
                    return String(str ?? '')
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#39;');
                }

                function getEventFilterParams(targetPage) {
                    const params = new URLSearchParams();
                    const q       = (document.getElementById('eventSearchInput')?.value || '').trim();
                    const type    = document.getElementById('eventTypeFilter')?.value || '';
                    const status  = document.getElementById('eventStatusFilter')?.value || '';
                    const sort    = document.getElementById('eventSortFilter')?.value || 'newest';
                    const perPage = document.getElementById('eventPerPageFilter')?.value || '10';

                    if (q) params.set('q', q);
                    if (type) params.set('type', type);
                    if (status) params.set('status', status);
                    if (sort && sort !== 'newest') params.set('sort', sort);
                    if (perPage && perPage !== '10') params.set('per_page', perPage);
                    if (targetPage && targetPage > 1) params.set('page', String(targetPage));
                    return params;
                }

                function updateClearEventsBtn() {
                    const btn = document.getElementById('clearEventsFilterBtn');
                    if (!btn) return;
                    const q       = (document.getElementById('eventSearchInput')?.value || '').trim();
                    const type    = document.getElementById('eventTypeFilter')?.value || '';
                    const status  = document.getElementById('eventStatusFilter')?.value || '';
                    const sort    = document.getElementById('eventSortFilter')?.value || 'newest';
                    const perPage = document.getElementById('eventPerPageFilter')?.value || '10';
                    btn.style.display = (q || type || status || sort !== 'newest' || perPage !== '10') ? 'inline-flex' : 'none';
                }

                function handleEventSearchInput() {
                    updateClearEventsBtn();
                    clearTimeout(eventSearchTimer);
                    eventSearchTimer = setTimeout(() => fetchEventsPage(1), 260);
                }

                function resetEventFilters() {
                    document.getElementById('eventSearchInput').value = '';
                    document.getElementById('eventTypeFilter').value = '';
                    document.getElementById('eventStatusFilter').value = '';
                    document.getElementById('eventSortFilter').value = 'newest';
                    document.getElementById('eventPerPageFilter').value = '10';
                    updateClearEventsBtn();
                    fetchEventsPage(1);
                }

                function renderEventsRows(rows) {
                    const tbody = document.getElementById('eventsTableBody');
                    if (!tbody) return;
                    window.EVENTS_MAP = {};

                    if (!Array.isArray(rows) || rows.length === 0) {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                    <i class="fa-regular fa-calendar-xmark" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                    <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No events found</strong>
                                    <span style="font-size: 0.88rem;">Try adjusting your filters or click "Add Event" to create one.</span>
                                </td>
                            </tr>`;
                        return;
                    }

                    tbody.innerHTML = rows.map(ev => {
                        const id = Number(ev.id);
                        window.EVENTS_MAP[id] = ev;
                        const isPub = ev.status === 'published';
                        const imgSrc = ev.image_path
                            ? (ev.image_path.startsWith('Images/') ? `${EV_BASE_URL}/${ev.image_path}` : `${EV_BASE_URL}/${ev.image_path.replace(/^\/+/, '')}`)
                            : '';
                        const thumbHtml = imgSrc
                            ? `<img src="${escapeEvHtml(imgSrc)}" alt="" style="width: 46px; height: 46px; border-radius: 8px; object-fit: cover; flex-shrink: 0; border: 1px solid #e2e8f0;">`
                            : `<div style="width: 46px; height: 46px; border-radius: 8px; background: #eff6ff; color: #1d4ed8; font-size: 16px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #bfdbfe;"><i class="fa-regular fa-calendar-days"></i></div>`;

                        const statusHtml = isPub
                            ? `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e;"></span> Published</span>`
                            : (ev.status === 'draft'
                                ? `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #fef3c7; color: #92400e; border: 1px solid #fde68a;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #d97706;"></span> Draft</span>`
                                : `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;">Archived</span>`);

                        const subInfo = ev.venue
                            ? `<span><i class="fa-solid fa-location-dot" style="font-size: 11px; color: #94a3b8; margin-right: 4px;"></i>${escapeEvHtml(ev.venue)}</span>`
                            : (ev.speaker_or_host ? `<span><i class="fa-regular fa-user" style="font-size: 11px; color: #94a3b8; margin-right: 4px;"></i>${escapeEvHtml(ev.speaker_or_host)}</span>` : '');

                        const actionSub = ev.attachment_pdf
                            ? `<span style="display: block; font-size: 0.7rem; color: #16a34a; margin-top: 3px;"><i class="fa-solid fa-file-pdf"></i> PDF attached</span>`
                            : (ev.action_url
                                ? `<span style="display: block; font-size: 0.7rem; color: #64748b; margin-top: 3px; max-width: 140px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${escapeEvHtml(ev.action_url)}</span>`
                                : `<span style="display: block; font-size: 0.7rem; color: #64748b; margin-top: 3px;">Opens Details Modal</span>`);

                        return `
                            <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                <td style="padding: 12px 16px; vertical-align: middle;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        ${thumbHtml}
                                        <div style="min-width: 0;">
                                            <a href="javascript:void(0)" onclick="editEventDrawer(${id})" style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block; line-height: 1.35;">${escapeEvHtml(ev.title)}</a>
                                            <div style="font-size: 0.76rem; color: #64748b; margin-top: 3px;">${subInfo}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                    <span style="display: inline-block; padding: 3px 9px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;">${escapeEvHtml(EV_TYPE_LABELS[ev.event_type] || ev.event_type)}</span>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle;">
                                    <span style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155;">${escapeEvHtml(ev.date_label || ev.event_date || '—')}</span>
                                    ${ev.time_text ? `<span style="display: block; font-size: 0.74rem; color: #64748b; margin-top: 2px;">${escapeEvHtml(ev.time_text)}</span>` : ''}
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">${statusHtml}</td>
                                <td style="padding: 12px 16px; vertical-align: middle; text-align: center; white-space: nowrap;">
                                    <div style="display: inline-flex; align-items: center; gap: 6px;">
                                        ${EV_CAN_EDIT ? `
                                        <button type="button" onclick="editEventDrawer(${id})" style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;" title="Edit Event">
                                            <i class="fa-regular fa-pen-to-square" style="font-size: 13px;"></i>
                                        </button>
                                        <form method="POST" action="handlers/event-handler.php" style="margin: 0; display: inline;">
                                            <input type="hidden" name="csrf_token" value="${escapeEvHtml(EV_CSRF)}">
                                            <input type="hidden" name="action" value="toggle_status">
                                            <input type="hidden" name="id" value="${id}">
                                            <button type="submit" style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: ${isPub ? '#16a34a' : '#94a3b8'}; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;" title="${isPub ? 'Set as Draft' : 'Publish Event'}">
                                                <i class="fa-solid ${isPub ? 'fa-toggle-on' : 'fa-toggle-off'}" style="font-size: 15px;"></i>
                                            </button>
                                        </form>` : ''}
                                        ${EV_CAN_DELETE ? `
                                        <form method="POST" action="handlers/event-handler.php" style="margin: 0; display: inline;" onsubmit="return confirm('Permanently delete this event?');">
                                            <input type="hidden" name="csrf_token" value="${escapeEvHtml(EV_CSRF)}">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="${id}">
                                            <button type="submit" style="width: 32px; height: 32px; border-radius: 6px; background: #fff5f5; border: 1px solid #fed7d7; color: #e53e3e; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;" title="Delete Event">
                                                <i class="fa-regular fa-trash-can" style="font-size: 13px;"></i>
                                            </button>
                                        </form>` : ''}
                                    </div>
                                </td>
                            </tr>`;
                    }).join('');
                }

                function renderEventsFooter(data) {
                    const infoEl = document.getElementById('eventsPaginationInfo');
                    const ctrlEl = document.getElementById('eventsPaginationControls');
                    const rowCount = Array.isArray(data.rows) ? data.rows.length : 0;
                    const totFiltered = Number(data.total_filtered || 0);
                    const totCount = Number(data.total_count || 0);
                    const page = Number(data.page || 1);
                    const totPages = Number(data.total_pages || 1);
                    const offset = Number(data.offset || 0);
                    const startNum = totFiltered > 0 ? offset + 1 : 0;
                    const endNum = totFiltered > 0 ? offset + rowCount : 0;

                    if (infoEl) {
                        let html = totFiltered > 0
                            ? `Showing <strong>${startNum}–${endNum}</strong> of <strong>${totFiltered}</strong> events`
                            : `Showing <strong>0</strong> of <strong>0</strong> events`;
                        if (totFiltered < totCount) html += ` (filtered from ${totCount} total)`;
                        infoEl.innerHTML = html;
                    }

                    if (!ctrlEl) return;
                    if (totPages <= 1) {
                        ctrlEl.style.display = 'none';
                        ctrlEl.innerHTML = '';
                        return;
                    }

                    const pageHref = (p) => {
                        const qs = getEventFilterParams(p).toString();
                        return 'events.php' + (qs ? '?' + qs : '');
                    };

                    let html = page > 1
                        ? `<a href="${escapeEvHtml(pageHref(page - 1))}" onclick="event.preventDefault(); fetchEventsPage(${page - 1});" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</a>`
                        : `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</span>`;

                    for (let p = Math.max(1, page - 2); p <= Math.min(totPages, page + 2); p++) {
                        html += (p === page)
                            ? `<span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">${p}</span>`
                            : `<a href="${escapeEvHtml(pageHref(p))}" onclick="event.preventDefault(); fetchEventsPage(${p});" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">${p}</a>`;
                    }

                    html += page < totPages
                        ? `<a href="${escapeEvHtml(pageHref(page + 1))}" onclick="event.preventDefault(); fetchEventsPage(${page + 1});" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></a>`
                        : `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></span>`;

                    ctrlEl.innerHTML = html;
                    ctrlEl.style.display = 'flex';
                }

                async function fetchEventsPage(targetPage = 1) {
                    currentEventPage = targetPage;
                    updateClearEventsBtn();
                    if (eventAbortCtrl) eventAbortCtrl.abort();
                    eventAbortCtrl = new AbortController();

                    const urlParams = getEventFilterParams(targetPage);
                    const historyQs = urlParams.toString();
                    const fetchParams = new URLSearchParams(urlParams);
                    fetchParams.set('ajax', '1');

                    const tbody = document.getElementById('eventsTableBody');
                    if (tbody) tbody.style.opacity = '0.55';

                    try {
                        const res = await fetch('events.php?' + fetchParams.toString(), {
                            headers: { 'Accept': 'application/json' },
                            signal: eventAbortCtrl.signal
                        });
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        const data = await res.json();
                        if (!data || !data.success) throw new Error('Invalid JSON');

                        currentEventPage = Number(data.page || 1);
                        renderEventsRows(data.rows);
                        renderEventsFooter(data);
                        window.history.replaceState({ page: currentEventPage }, '', 'events.php' + (historyQs ? '?' + historyQs : ''));
                    } catch (err) {
                        if (err.name === 'AbortError') return;
                        window.location.href = 'events.php' + (historyQs ? '?' + historyQs : '');
                    } finally {
                        if (tbody) tbody.style.opacity = '1';
                    }
                }

                const EVENT_TYPE_FIELD_CONFIG = {
                    flagship: {
                        actionLabel: 'View Schedule',
                        titlePh: 'e.g. 25th Annual Day Celebration',
                        badgePh: 'e.g. CULTURAL, GLOBAL, SPORTS',
                        dateLbl: 'Event Date',
                        dateLabelLbl: 'Display Date',
                        dateLabelPh: 'e.g. APRIL 15',
                        speakerLbl: 'Organizing Committee',
                        detailsLbl: 'Program Schedule & Highlights',
                        showBadge: true, showVenue: true, showSpeaker: false, showDetails: true,
                        showUrl: false, showImage: true, showPdf: false, showFeatured: true
                    },
                    seminar: {
                        actionLabel: 'Event Agenda →',
                        titlePh: 'e.g. AI & Ethic Symposium',
                        badgePh: 'e.g. SEMINAR',
                        dateLbl: 'Seminar Date',
                        dateLabelLbl: 'Display Date',
                        dateLabelPh: 'e.g. MARCH 22',
                        speakerLbl: 'Speaker / Panel',
                        detailsLbl: 'Full Event Agenda',
                        pdfLbl: 'Agenda PDF (Optional)',
                        showBadge: false, showVenue: true, showSpeaker: true, showDetails: true,
                        showUrl: false, showImage: false, showPdf: true, showFeatured: false
                    },
                    sports: {
                        actionLabel: 'View Fixtures →',
                        titlePh: 'e.g. Inter-House Cricket League',
                        badgePh: 'e.g. SPORTS',
                        dateLbl: 'Tournament Date',
                        dateLabelLbl: 'Display Date',
                        dateLabelPh: 'e.g. MARCH 25',
                        speakerLbl: 'Coordinator / Referee',
                        detailsLbl: 'Match Fixtures & Schedule',
                        pdfLbl: 'Fixtures PDF (Optional)',
                        showBadge: false, showVenue: true, showSpeaker: true, showDetails: true,
                        showUrl: false, showImage: false, showPdf: true, showFeatured: false
                    },
                    fest: {
                        actionLabel: 'Explore Gallery →',
                        titlePh: 'e.g. Symphony Open Mic Day',
                        badgePh: 'e.g. MUSIC, DRAMA, ART',
                        dateLbl: 'Event Date',
                        dateLabelLbl: 'Display Date',
                        dateLabelPh: 'e.g. APRIL 01',
                        speakerLbl: 'Host Club / Dept',
                        detailsLbl: 'Showcase Details',
                        urlLbl: 'Gallery Page Link',
                        urlPh: 'e.g. vyasa-gallery.php',
                        defaultUrl: 'vyasa-gallery.php',
                        showBadge: false, showVenue: true, showSpeaker: true, showDetails: true,
                        showUrl: true, showImage: false, showPdf: false, showFeatured: false
                    },
                    workshop: {
                        actionLabel: 'REGISTER',
                        titlePh: 'e.g. Robotics & Arduino Programming',
                        dateLbl: 'Workshop Date',
                        dateLabelLbl: 'Display Date',
                        dateLabelPh: 'e.g. MARCH 15',
                        speakerLbl: 'Facilitator',
                        detailsLbl: 'Workshop Curriculum & Details',
                        urlLbl: 'Registration Link (Optional)',
                        urlPh: 'Leave empty to open details popup',
                        showBadge: false, showVenue: true, showSpeaker: true, showDetails: true,
                        showUrl: true, showImage: false, showPdf: false, showFeatured: false
                    },
                    webinar: {
                        actionLabel: 'JOIN LIVE',
                        titlePh: 'e.g. AI-Ready: Careers of the Next Decade',
                        dateLbl: 'Webinar Date',
                        dateLabelLbl: 'Display Date',
                        dateLabelPh: 'e.g. MARCH 18',
                        speakerLbl: 'Speaker',
                        detailsLbl: 'Session Topics & Details',
                        urlLbl: 'Live Meeting / Join URL (Optional)',
                        urlPh: 'e.g. https://meet.google.com/...',
                        showBadge: false, showVenue: false, showSpeaker: true, showDetails: true,
                        showUrl: true, showImage: false, showPdf: false, showFeatured: false
                    },
                    competition: {
                        actionLabel: 'Submit Registration →',
                        titlePh: 'e.g. Annual Inter-School Science Olympiad',
                        badgePh: 'e.g. ACADEMIC, TECHNOLOGY, LITERATURE, SPORTS',
                        dateLbl: 'Registration Deadline',
                        dateLabelLbl: 'Deadline Badge Text',
                        dateLabelPh: 'e.g. DEADLINE: MAR 25',
                        speakerLbl: 'Host Department',
                        detailsLbl: 'Rules, Eligibility & Prizes',
                        pdfLbl: 'Rulebook PDF (Optional)',
                        showBadge: true, showVenue: true, showSpeaker: true, showDetails: true,
                        showUrl: false, showImage: false, showPdf: true, showFeatured: false
                    }
                };

                function applyEventTypeFormFields(type, isNew) {
                    const cfg = EVENT_TYPE_FIELD_CONFIG[type] || EVENT_TYPE_FIELD_CONFIG.seminar;
                    document.getElementById('eventType').value = type;
                    document.getElementById('selectedTypeLabelText').textContent = EV_TYPE_LABELS[type] || type;
                    document.getElementById('eventActionLabel').value = cfg.actionLabel;

                    document.getElementById('eventTitle').placeholder = cfg.titlePh || '';
                    document.getElementById('eventBadge').placeholder = cfg.badgePh || '';
                    document.getElementById('lblEventDate').textContent = cfg.dateLbl || 'Event Date';
                    document.getElementById('lblEventDateLabel').textContent = cfg.dateLabelLbl || 'Display Date Label';
                    document.getElementById('eventDateLabel').placeholder = cfg.dateLabelPh || '';
                    document.getElementById('lblEventSpeaker').textContent = cfg.speakerLbl || 'Speaker / Facilitator';
                    document.getElementById('lblFullDetails').textContent = cfg.detailsLbl || 'Full Details';

                    document.getElementById('fieldWrapBadge').style.display = cfg.showBadge ? 'block' : 'none';
                    document.getElementById('fieldWrapVenue').style.display = cfg.showVenue ? 'block' : 'none';
                    document.getElementById('fieldWrapSpeaker').style.display = cfg.showSpeaker ? 'block' : 'none';
                    document.getElementById('fieldWrapFullDetails').style.display = cfg.showDetails ? 'block' : 'none';
                    document.getElementById('fieldWrapActionUrl').style.display = cfg.showUrl ? 'block' : 'none';
                    document.getElementById('fieldWrapImage').style.display = cfg.showImage ? 'block' : 'none';
                    document.getElementById('fieldWrapPdf').style.display = cfg.showPdf ? 'block' : 'none';
                    document.getElementById('fieldWrapFeatured').style.display = cfg.showFeatured ? 'flex' : 'none';

                    if (cfg.showUrl) {
                        document.getElementById('lblActionUrl').textContent = cfg.urlLbl || 'Link URL (Optional)';
                        document.getElementById('eventActionUrl').placeholder = cfg.urlPh || '';
                        if (isNew && cfg.defaultUrl && !document.getElementById('eventActionUrl').value) {
                            document.getElementById('eventActionUrl').value = cfg.defaultUrl;
                        }
                    }
                    if (cfg.showPdf && cfg.pdfLbl) {
                        document.getElementById('lblPdfUpload').textContent = cfg.pdfLbl;
                    }
                }

                function selectEventTypeForForm(type) {
                    applyEventTypeFormFields(type, true);
                    document.getElementById('eventTypeChooserStep1').style.display = 'none';
                    document.getElementById('eventFormStep2').style.display = 'flex';
                    document.getElementById('eventDrawerFooter').style.display = 'flex';
                    document.getElementById('eventDrawerTitle').innerText = 'New ' + (EV_TYPE_LABELS[type] || 'Event');
                    document.getElementById('eventTitle').focus();
                }

                function backToEventTypeChooser() {
                    document.getElementById('eventFormStep2').style.display = 'none';
                    document.getElementById('eventDrawerFooter').style.display = 'none';
                    document.getElementById('eventTypeChooserStep1').style.display = 'flex';
                    document.getElementById('eventDrawerTitle').innerText = 'Choose Event Type';
                }

                function openEventDrawer() {
                    document.getElementById('eventForm').reset();
                    document.getElementById('eventDrawerBadge').innerText = 'NEW EVENT';
                    document.getElementById('eventDrawerTitle').innerText = 'Choose Event Type';
                    document.getElementById('eventId').value = '';
                    document.getElementById('eventStatus').value = 'published';
                    document.getElementById('currentEventImageInfo').innerText = '';
                    document.getElementById('currentEventPdfInfo').innerText = '';
                    document.getElementById('eventSubmitBtnText').innerText = 'Publish Event';
                    document.getElementById('changeEventTypeBtn').style.display = 'inline-block';

                    // Step 1 first: ask Event Type before rendering form fields
                    document.getElementById('eventTypeChooserStep1').style.display = 'flex';
                    document.getElementById('eventFormStep2').style.display = 'none';
                    document.getElementById('eventDrawerFooter').style.display = 'none';
                    showEventDrawer();
                }

                function editEventDrawer(idOrObj) {
                    const ev = (typeof idOrObj === 'object' && idOrObj !== null)
                        ? idOrObj
                        : (window.EVENTS_MAP[Number(idOrObj)] || null);
                    if (!ev) return;

                    document.getElementById('eventDrawerBadge').innerText = 'EDIT EVENT #' + ev.id;
                    document.getElementById('eventDrawerTitle').innerText = ev.title || 'Edit Event';
                    document.getElementById('eventId').value = ev.id;
                    document.getElementById('eventTitle').value = ev.title || '';
                    document.getElementById('eventBadge').value = ev.badge_text || '';
                    document.getElementById('eventDate').value = ev.event_date || '';
                    document.getElementById('eventDateLabel').value = ev.date_label || '';
                    document.getElementById('eventTime').value = ev.time_text || '';
                    document.getElementById('eventVenue').value = ev.venue || '';
                    document.getElementById('eventSpeaker').value = ev.speaker_or_host || '';
                    document.getElementById('eventShortDesc').value = ev.short_desc || '';
                    document.getElementById('eventFullDetails').value = ev.full_details || '';
                    document.getElementById('eventActionUrl').value = ev.action_url || '';
                    document.getElementById('eventStatus').value = ev.status || 'published';
                    document.getElementById('eventIsFeatured').checked = Number(ev.is_featured) === 1;
                    document.getElementById('currentEventImageInfo').innerText = ev.image_path ? ('Current: ' + ev.image_path) : 'No image uploaded';
                    document.getElementById('currentEventPdfInfo').innerText = ev.attachment_pdf ? ('Current PDF: ' + ev.attachment_pdf) : 'No PDF attached';
                    document.getElementById('eventSubmitBtnText').innerText = 'Update Event';
                    document.getElementById('changeEventTypeBtn').style.display = 'inline-block';

                    applyEventTypeFormFields(ev.event_type || 'seminar', false);
                    document.getElementById('eventActionLabel').value = ev.action_label || document.getElementById('eventActionLabel').value;
                    document.getElementById('eventTypeChooserStep1').style.display = 'none';
                    document.getElementById('eventFormStep2').style.display = 'flex';
                    document.getElementById('eventDrawerFooter').style.display = 'flex';
                    showEventDrawer();
                }

                function showEventDrawer() {
                    const overlay = document.getElementById('eventDrawerOverlay');
                    const drawer = document.getElementById('eventDrawer');
                    overlay.style.visibility = 'visible';
                    overlay.style.opacity = '1';
                    drawer.style.transform = 'translateX(0)';
                    document.body.style.overflow = 'hidden';
                }

                function closeEventDrawer() {
                    const overlay = document.getElementById('eventDrawerOverlay');
                    const drawer = document.getElementById('eventDrawer');
                    overlay.style.opacity = '0';
                    drawer.style.transform = 'translateX(100%)';
                    setTimeout(() => {
                        overlay.style.visibility = 'hidden';
                        document.body.style.overflow = '';
                    }, 300);
                }

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') closeEventDrawer();
                });
            </script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

