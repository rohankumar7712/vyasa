<?php
// ========================================================
// ADMIN CAMPUS VISITS & TOURS MANAGEMENT
// Exact UI matching frontend/admin theme
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/includes/auth-guard.php';
require_once __DIR__ . '/includes/admin-pagination.php';

$admin_page_title = "Campus Visits";
$breadcrumb = "Campus Visits";
$active_admin_page = "campus_visits";

$pdo = get_db_connection();

$statusFilter = $_GET['status'] ?? '';
$searchQuery = trim($_GET['q'] ?? '');

$whereClause = "WHERE 1=1";
$params = [];

if (!empty($statusFilter)) {
    $whereClause .= " AND status = :status";
    $params[':status'] = $statusFilter;
}

if (!empty($searchQuery)) {
    $whereClause .= " AND (first_name LIKE :q OR last_name LIKE :q OR email LIKE :q OR phone LIKE :q OR student_name LIKE :q)";
    $params[':q'] = '%' . $searchQuery . '%';
}

$pag = admin_paginate_sql($pdo, "SELECT *", "FROM campus_visits $whereClause", "preferred_date ASC, created_at DESC", $params, 15);
$visits = $pag['rows'];

$metrics = $pdo->query("SELECT COUNT(*) AS total, SUM(status = 'pending') AS pending, SUM(status = 'confirmed') AS confirmed FROM campus_visits")->fetch(PDO::FETCH_ASSOC);
$totalVisits     = (int)($metrics['total'] ?? 0);
$pendingVisits   = (int)($metrics['pending'] ?? 0);
$confirmedVisits = (int)($metrics['confirmed'] ?? 0);

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Campus Tour Bookings</h1>
                            <i class="fa-solid fa-calendar-check title-icon"></i>
                        </div>
                        <div class="page-stats-subtitle">
                            <span><?php echo $totalVisits; ?> Total</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-yellow"><?php echo $pendingVisits; ?> Pending</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-green"><?php echo $confirmedVisits; ?> Confirmed</span>
                        </div>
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

            <!-- Main Campus Visits Container -->
            <section class="pages-main-container card" style="padding: 0; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin: 24px 0 0 0; width: 100%; box-sizing: border-box;">
                
                <!-- Filters Toolbar -->
                <div class="table-toolbar">
                    <form method="GET" action="campus-visits.php" style="display: flex; flex-wrap: wrap; gap: 12px; width: 100%; align-items: center;">
                        <div class="toolbar-search" style="flex: 1; min-width: 260px;">
                            <i class="fa-solid fa-magnifying-glass search-icon"></i>
                            <input type="text" name="q" value="<?php echo e($searchQuery); ?>" placeholder="Search by parent or student name...">
                        </div>
                        
                        <div class="toolbar-dropdowns">
                            <select name="status" onchange="this.form.submit()" style="padding: 9px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #f8fafc;">
                                <option value="">All Statuses</option>
                                <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending Confirmation</option>
                                <option value="confirmed" <?php echo $statusFilter === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="completed" <?php echo $statusFilter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo $statusFilter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>

                        <?php if (!empty($searchQuery) || !empty($statusFilter)): ?>
                            <a href="campus-visits.php" class="btn-clear-filters" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Table Area -->
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>PARENT NAME</th>
                                <th>STUDENT & GRADE</th>
                                <th>VISIT SCHEDULE</th>
                                <th>STATUS</th>
                                <th>CONTACT INFO</th>
                                <th class="text-center">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($visits)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 40px; color: #94a3b8;">
                                        <i class="fa-regular fa-calendar-xmark" style="font-size: 32px; display: block; margin-bottom: 8px;"></i>
                                        No campus tour bookings found.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($visits as $v): ?>
                                    <tr>
                                        <td>
                                            <div class="page-title-cell">
                                                <span class="page-name"><?php echo e($v['first_name'] . ' ' . $v['last_name']); ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <strong><?php echo e($v['student_name']); ?></strong>
                                            <span class="stat-desc" style="display:block; font-size:12px; color:#64748b;">Grade: <?php echo e($v['grade']); ?></span>
                                        </td>
                                        <td>
                                            <strong style="color: #0f172a;"><?php echo date('d M Y', strtotime($v['preferred_date'])); ?></strong>
                                            <span style="display:block; font-size:12px; color:#64748b;"><?php echo e($v['preferred_time']); ?></span>
                                        </td>
                                        <td>
                                            <?php if ($v['status'] === 'pending'): ?>
                                                <span class="badge status-under-review"><span class="status-dot"></span> Pending</span>
                                            <?php elseif ($v['status'] === 'confirmed'): ?>
                                                <span class="badge status-published"><span class="status-dot"></span> Confirmed</span>
                                            <?php elseif ($v['status'] === 'completed'): ?>
                                                <span class="badge" style="background: #e0f2fe; color: #0284c7;"><span class="status-dot"></span> Completed</span>
                                            <?php else: ?>
                                                <span class="badge" style="background: #f1f5f9; color: #475569;"><span class="status-dot"></span> Cancelled</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="table-user-name" style="display:block; font-size: 13px;"><?php echo e($v['email']); ?></span>
                                            <span style="font-size:12px; color:#64748b;"><?php echo e($v['phone']); ?></span>
                                        </td>
                                        <td class="actions-cell text-center" style="white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                <button type="button"
                                                        onclick='openViewVisitModal(<?php echo json_encode($v, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>)'
                                                        title="View Booking Details"
                                                        style="padding: 5px 9px; border-radius: 6px; border: 1px solid #cbd5e1; background: #ffffff; color: #0f172a; font-size: 12px; cursor: pointer;">
                                                    <i class="fa-regular fa-eye"></i>
                                                </button>
                                                <button type="button"
                                                        onclick='openEditVisitModal(<?php echo json_encode($v, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>)'
                                                        title="Edit / Reschedule Booking"
                                                        style="padding: 5px 9px; border-radius: 6px; border: 1px solid #bfdbfe; background: #eff6ff; color: #1d4ed8; font-size: 12px; cursor: pointer;">
                                                    <i class="fa-regular fa-pen-to-square"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Server-Side Pagination Footer -->
                <?php render_admin_pagination($pag, $totalVisits, 'campus tour requests'); ?>
            </section>

            <!-- RIGHT-TO-LEFT SLIDE-OVER DRAWER (VIEW & EDIT/RESCHEDULE BOOKING) -->
            <div id="visitDrawerOverlay" onclick="closeVisitModals()"
                 style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(3px); z-index: 9998; opacity: 0; visibility: hidden; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);"></div>

            <div id="visitDrawer"
                 style="position: fixed; top: 0; right: 0; width: 580px; max-width: 95vw; height: 100vh; background: #ffffff; z-index: 9999; box-shadow: -10px 0 35px rgba(0, 0, 0, 0.15); transform: translateX(100%); transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column;">

                <!-- Drawer Header -->
                <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; background: #ffffff; flex-shrink: 0;">
                    <div>
                        <span id="vdBadge" style="display: inline-block; font-size: 0.72rem; font-weight: 700; color: #0284c7; letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 2px;">BOOKING #</span>
                        <h2 id="vdTitle" style="margin: 0; font-size: 1.2rem; font-weight: 700; color: #0f172a;">Campus Tour Booking Details</h2>
                    </div>
                    <button type="button" onclick="closeVisitModals()"
                            style="width: 36px; height: 36px; border-radius: 8px; border: 1px solid #e2e8f0; background: #f8fafc; color: #64748b; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                        &times;
                    </button>
                </div>

                <!-- VIEW MODE BODY -->
                <div id="visitDrawerViewPane" style="display: none; flex-direction: column; flex: 1; overflow: hidden;">
                    <div style="flex: 1; overflow-y: auto; padding: 22px 24px; display: flex; flex-direction: column; gap: 16px; font-size: 0.88rem;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div><span style="display:block; font-size:11px; font-weight:700; color:#64748b;">PARENT NAME</span><strong id="vvParentName" style="color:#0f172a;"></strong></div>
                            <div><span style="display:block; font-size:11px; font-weight:700; color:#64748b;">CURRENT STATUS</span><strong id="vvStatus" style="color:#0f172a; text-transform:capitalize;"></strong></div>
                            <div><span style="display:block; font-size:11px; font-weight:700; color:#64748b;">STUDENT NAME</span><strong id="vvStudentName" style="color:#0f172a;"></strong></div>
                            <div><span style="display:block; font-size:11px; font-weight:700; color:#64748b;">TARGET GRADE</span><strong id="vvGrade" style="color:#0f172a;"></strong></div>
                            <div><span style="display:block; font-size:11px; font-weight:700; color:#64748b;">PREFERRED DATE</span><strong id="vvDate" style="color:#0f172a;"></strong></div>
                            <div><span style="display:block; font-size:11px; font-weight:700; color:#64748b;">PREFERRED TIME SLOT</span><strong id="vvTime" style="color:#0f172a;"></strong></div>
                            <div><span style="display:block; font-size:11px; font-weight:700; color:#64748b;">EMAIL ADDRESS</span><strong id="vvEmail" style="color:#0f172a; word-break:break-word;"></strong></div>
                            <div><span style="display:block; font-size:11px; font-weight:700; color:#64748b;">PHONE NUMBER</span><strong id="vvPhone" style="color:#0f172a;"></strong></div>
                            <div><span style="display:block; font-size:11px; font-weight:700; color:#64748b;">NUMBER OF VISITORS</span><strong id="vvVisitors" style="color:#0f172a;"></strong></div>
                            <div><span style="display:block; font-size:11px; font-weight:700; color:#64748b;">REQUESTED ON</span><strong id="vvCreatedAt" style="color:#0f172a;"></strong></div>
                        </div>

                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 14px;">
                            <span style="display:block; font-size:11px; font-weight:700; color:#64748b; margin-bottom:4px;">PARENT SPECIAL NOTES</span>
                            <div id="vvSpecialNotes" style="color:#334155; white-space: pre-wrap;"></div>
                        </div>

                        <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 12px 14px;">
                            <span style="display:block; font-size:11px; font-weight:700; color:#b45309; margin-bottom:4px;">ADMIN / RESCHEDULE NOTES</span>
                            <div id="vvAdminNotes" style="color:#78350f; white-space: pre-wrap;"></div>
                        </div>

                        <!-- Quick Status Change inside Drawer -->
                        <form method="POST" action="handlers/visit-handler.php" style="background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 10px; padding: 14px; display: flex; flex-direction: column; gap: 10px; margin: 0;">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="id" id="vvQuickId" value="">
                            <label style="font-size: 11px; font-weight: 700; color: #0369a1; text-transform: uppercase;">Change Booking Status</label>
                            <div style="display: flex; gap: 10px; align-items: center;">
                                <select name="status" id="vvQuickStatus" style="flex: 1; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; font-size: 0.88rem;">
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                                <button type="submit" style="padding: 9px 16px; border-radius: 8px; border: none; background: #0284c7; color: #fff; font-size: 0.85rem; font-weight: 600; cursor: pointer; white-space: nowrap;">
                                    Update Status
                                </button>
                            </div>
                        </form>
                    </div>

                    <div style="padding: 16px 24px; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #f8fafc; flex-shrink: 0;">
                        <button type="button" onclick="closeVisitModals()" style="padding: 9px 18px; border-radius: 8px; border: 1px solid #cbd5e1; background: #fff; color: #334155; font-weight: 600; cursor: pointer;">Close</button>
                        <button type="button" id="vvSwitchToEditBtn" style="padding: 9px 18px; border-radius: 8px; border: none; background: #002b7f; color: #fff; font-weight: 600; cursor: pointer;">
                            <i class="fa-regular fa-pen-to-square"></i> Edit / Reschedule
                        </button>
                    </div>
                </div>

                <!-- EDIT / RESCHEDULE MODE BODY -->
                <form id="visitDrawerEditPane" method="POST" action="handlers/visit-handler.php" style="display: none; flex-direction: column; flex: 1; overflow: hidden; margin: 0;">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" value="update_booking">
                    <input type="hidden" name="id" id="evId" value="">

                    <div style="flex: 1; overflow-y: auto; padding: 22px 24px; display: flex; flex-direction: column; gap: 14px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div>
                                <label style="display:block; font-size:12px; font-weight:600; color:#334155; margin-bottom:4px;">First Name *</label>
                                <input type="text" name="first_name" id="evFirstName" required style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                            </div>
                            <div>
                                <label style="display:block; font-size:12px; font-weight:600; color:#334155; margin-bottom:4px;">Last Name</label>
                                <input type="text" name="last_name" id="evLastName" style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div>
                                <label style="display:block; font-size:12px; font-weight:600; color:#334155; margin-bottom:4px;">Email Address *</label>
                                <input type="email" name="email" id="evEmail" required style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                            </div>
                            <div>
                                <label style="display:block; font-size:12px; font-weight:600; color:#334155; margin-bottom:4px;">Phone Number *</label>
                                <input type="text" name="phone" id="evPhone" required style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div>
                                <label style="display:block; font-size:12px; font-weight:600; color:#334155; margin-bottom:4px;">Student Name *</label>
                                <input type="text" name="student_name" id="evStudentName" required style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                            </div>
                            <div>
                                <label style="display:block; font-size:12px; font-weight:600; color:#334155; margin-bottom:4px;">Target Grade</label>
                                <input type="text" name="grade" id="evGrade" style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div>
                                <label style="display:block; font-size:12px; font-weight:600; color:#334155; margin-bottom:4px;">Visit Date (Reschedule) *</label>
                                <input type="date" name="preferred_date" id="evDate" required style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                            </div>
                            <div>
                                <label style="display:block; font-size:12px; font-weight:600; color:#334155; margin-bottom:4px;">Time Slot (Reschedule)</label>
                                <input type="text" name="preferred_time" id="evTime" placeholder="e.g. Morning (9:30 AM - 11:30 AM)" style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div>
                                <label style="display:block; font-size:12px; font-weight:600; color:#334155; margin-bottom:4px;">Visitors Count</label>
                                <input type="number" name="visitors_count" id="evVisitors" min="1" max="20" style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                            </div>
                            <div>
                                <label style="display:block; font-size:12px; font-weight:600; color:#334155; margin-bottom:4px;">Booking Status</label>
                                <select name="status" id="evStatus" style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; background:#fff; box-sizing:border-box;">
                                    <option value="pending">Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label style="display:block; font-size:12px; font-weight:600; color:#334155; margin-bottom:4px;">Parent Special Notes</label>
                            <textarea name="special_notes" id="evSpecialNotes" rows="2" style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; font-family:inherit; box-sizing:border-box;"></textarea>
                        </div>

                        <div>
                            <label style="display:block; font-size:12px; font-weight:600; color:#334155; margin-bottom:4px;">Admin / Reschedule Notes</label>
                            <textarea name="admin_notes" id="evAdminNotes" rows="2" placeholder="Reason for rescheduling or internal remarks..." style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:8px; font-family:inherit; box-sizing:border-box;"></textarea>
                        </div>
                    </div>

                    <div style="padding: 16px 24px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px; background: #f8fafc; flex-shrink: 0;">
                        <button type="button" onclick="closeVisitModals()" style="padding: 9px 18px; border-radius: 8px; border: 1px solid #cbd5e1; background: #fff; color: #334155; font-weight: 600; cursor: pointer;">Cancel</button>
                        <button type="submit" style="padding: 9px 20px; border-radius: 8px; border: none; background: #002b7f; color: #fff; font-weight: 600; cursor: pointer;">Save Changes</button>
                    </div>
                </form>
            </div>

            <script>
            let activeVisitRow = null;
            function openVisitDrawerShell() {
                const overlay = document.getElementById('visitDrawerOverlay');
                const drawer = document.getElementById('visitDrawer');
                overlay.style.opacity = '1';
                overlay.style.visibility = 'visible';
                drawer.style.transform = 'translateX(0)';
                document.body.style.overflow = 'hidden';
            }
            function closeVisitModals() {
                const overlay = document.getElementById('visitDrawerOverlay');
                const drawer = document.getElementById('visitDrawer');
                overlay.style.opacity = '0';
                overlay.style.visibility = 'hidden';
                drawer.style.transform = 'translateX(100%)';
                document.body.style.overflow = '';
            }
            function openViewVisitModal(v) {
                activeVisitRow = v;
                document.getElementById('vdBadge').textContent = 'BOOKING #' + v.id;
                document.getElementById('vdTitle').textContent = 'Campus Tour Booking Details';
                document.getElementById('vvParentName').textContent = ((v.first_name || '') + ' ' + (v.last_name || '')).trim();
                document.getElementById('vvStatus').textContent = v.status || 'pending';
                document.getElementById('vvStudentName').textContent = v.student_name || '-';
                document.getElementById('vvGrade').textContent = v.grade || '-';
                document.getElementById('vvDate').textContent = v.preferred_date || '-';
                document.getElementById('vvTime').textContent = v.preferred_time || '-';
                document.getElementById('vvEmail').textContent = v.email || '-';
                document.getElementById('vvPhone').textContent = v.phone || '-';
                document.getElementById('vvVisitors').textContent = v.visitors_count || '1';
                document.getElementById('vvCreatedAt').textContent = v.created_at || '-';
                document.getElementById('vvSpecialNotes').textContent = v.special_notes || 'None provided.';
                document.getElementById('vvAdminNotes').textContent = v.admin_notes || 'No admin notes yet.';
                document.getElementById('vvQuickId').value = v.id;
                document.getElementById('vvQuickStatus').value = v.status || 'pending';
                document.getElementById('vvSwitchToEditBtn').onclick = function() {
                    openEditVisitModal(activeVisitRow);
                };
                document.getElementById('visitDrawerEditPane').style.display = 'none';
                document.getElementById('visitDrawerViewPane').style.display = 'flex';
                openVisitDrawerShell();
            }
            function openEditVisitModal(v) {
                activeVisitRow = v;
                document.getElementById('vdBadge').textContent = 'EDIT BOOKING #' + v.id;
                document.getElementById('vdTitle').textContent = 'Edit / Reschedule Campus Visit';
                document.getElementById('evId').value = v.id;
                document.getElementById('evFirstName').value = v.first_name || '';
                document.getElementById('evLastName').value = v.last_name || '';
                document.getElementById('evEmail').value = v.email || '';
                document.getElementById('evPhone').value = v.phone || '';
                document.getElementById('evStudentName').value = v.student_name || '';
                document.getElementById('evGrade').value = v.grade || '';
                document.getElementById('evDate').value = v.preferred_date || '';
                document.getElementById('evTime').value = v.preferred_time || '';
                document.getElementById('evVisitors').value = v.visitors_count || 1;
                document.getElementById('evStatus').value = v.status || 'pending';
                document.getElementById('evSpecialNotes').value = v.special_notes || '';
                document.getElementById('evAdminNotes').value = v.admin_notes || '';
                document.getElementById('visitDrawerViewPane').style.display = 'none';
                document.getElementById('visitDrawerEditPane').style.display = 'flex';
                openVisitDrawerShell();
            }
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeVisitModals();
            });
            </script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
