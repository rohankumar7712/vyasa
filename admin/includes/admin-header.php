<?php
// ========================================================
// ADMIN TOP HEADER & SHELL
// Exact UI from frontend/admin/dashboard.html
// ========================================================

require_once __DIR__ . '/auth-guard.php';

$adminTitle = isset($admin_page_title) ? $admin_page_title . ' - Vyasa CMS' : 'Vyasa - Admin CMS';
$currentAdmin = get_logged_in_admin();

// Fetch Live Header Notifications & Sync Avatar
$headerPdo = get_db_connection();
if (!empty($currentAdmin['id']) && !array_key_exists('avatar', $currentAdmin)) {
    try {
        $avStmt = $headerPdo->prepare("SELECT avatar FROM admins WHERE id = :id LIMIT 1");
        $avStmt->execute([':id' => (int)$currentAdmin['id']]);
        $avRow = $avStmt->fetch(PDO::FETCH_ASSOC);
        $_SESSION[SESSION_ADMIN_KEY]['avatar'] = $avRow['avatar'] ?? null;
        $currentAdmin['avatar'] = $_SESSION[SESSION_ADMIN_KEY]['avatar'];
    } catch (Exception $e) {}
}

$headerAdminAvatarUrl = !empty($currentAdmin['avatar'])
    ? BASE_URL . '/' . ltrim($currentAdmin['avatar'], '/')
    : null;

require_once __DIR__ . '/notifications-helper.php';

$headerNotifData     = [
    'can_see'      => false,
    'unread_count' => 0,
    'items'        => [],
];
$canNotifInquiries   = admin_can('inquiries', 'view');
$canNotifVisits      = admin_can('campus_visits', 'view');
$canNotifCareers     = admin_can('careers', 'view');

try {
    $headerNotifData = fetch_admin_notifications($headerPdo, (int)($currentAdmin['id'] ?? 0), 12);
} catch (Exception $e) {
    // Fail silently to prevent interrupting header render
}

$canSeeNotifications = !empty($headerNotifData['can_see']);
$headerNotifications = $headerNotifData['items'] ?? [];
$headerTotalNotifs   = (int)($headerNotifData['unread_count'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($adminTitle); ?></title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo BASE_URL; ?>/Images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo BASE_URL; ?>/Images/favicon-16x16.png">
    <link rel="shortcut icon" href="<?php echo BASE_URL; ?>/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo BASE_URL; ?>/Images/apple-touch-icon.png">
    <!-- Google Fonts: Inter & Hanken Grotesk -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/admin/assets/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/components.css">
    <!-- Modern Floating Toaster Styles -->
    <style>
        .admin-toast-container {
            position: fixed;
            top: 24px;
            right: 28px;
            z-index: 9999999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            pointer-events: none;
            max-width: 400px;
            width: calc(100% - 56px);
        }

        .flash-toast {
            display: none !important;
        }

        .admin-toast {
            position: relative;
            z-index: 9999999;
            min-width: 320px;
            max-width: 400px;
            background: #ffffff;
            border-radius: 12px;
            padding: 14px 16px 16px 16px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.14), 0 4px 12px rgba(15, 23, 42, 0.06);
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            pointer-events: auto;
            font-family: inherit;
            animation: toastSlideIn 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            overflow: hidden;
            margin: 0 !important;
        }

        .admin-toast-container .admin-toast {
            position: relative;
            top: auto;
            right: auto;
        }

        .admin-toast.toast-success {
            border: 1px solid #bbf7d0;
            box-shadow: 0 12px 32px rgba(16, 185, 129, 0.08), 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .admin-toast.toast-error {
            border: 1px solid #fecaca;
            box-shadow: 0 12px 32px rgba(239, 68, 68, 0.08), 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .toast-icon-badge {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.95rem;
        }
        .toast-success .toast-icon-badge,
        .flash-success .toast-icon-badge {
            background: #ecfdf5;
            color: #059669;
        }
        .toast-error .toast-icon-badge,
        .flash-error .toast-icon-badge {
            background: #fef2f2;
            color: #dc2626;
        }
        .toast-info .toast-icon-badge,
        .flash-info .toast-icon-badge {
            background: #eff6ff;
            color: #2563eb;
        }

        .toast-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding-top: 1px;
        }
        .toast-header-text {
            font-size: 0.88rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
        }
        .toast-message-text {
            font-size: 0.84rem;
            color: #475569;
            font-weight: 500;
            line-height: 1.35;
        }

        .toast-close-btn {
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            font-size: 1.15rem;
            line-height: 1;
            padding: 2px 4px;
            border-radius: 4px;
            transition: all 0.15s;
            flex-shrink: 0;
        }
        .toast-close-btn:hover {
            color: #0f172a;
            background: #f1f5f9;
        }

        @keyframes toastSlideIn {
            0% {
                opacity: 0;
                transform: translateX(110%) scale(0.96);
            }
            100% {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }
        @keyframes toastSlideOut {
            0% {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
            100% {
                opacity: 0;
                transform: translateX(110%) scale(0.96);
            }
        }
    </style>
</head>
<body>

    <!-- Floating Toaster Container -->
    <div id="adminToastContainer" class="admin-toast-container"></div>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <?php require_once __DIR__ . '/admin-sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="top-header">
                <div class="header-top-row" style="display: flex; justify-content: space-between; align-items: center; gap: 20px;">
                    <div class="breadcrumbs" style="white-space: nowrap; flex-shrink: 0;">CMS Console / <span><?php echo e($breadcrumb ?? 'Dashboard'); ?></span></div>
                    
                    <div class="search-bar" id="adminGlobalSearchWrap" style="flex: 1; max-width: 480px; margin: 0 16px; position: relative;">
                        <i class="fa-solid fa-magnifying-glass search-icon"></i>
                        <input type="text" id="adminGlobalSearchInput" autocomplete="off" placeholder="Search inquiries, content, settings..." onkeyup="if(typeof filterAdminContent === 'function') filterAdminContent(this.value)">
                        <span class="search-shortcut"><kbd>Ctrl</kbd> <kbd>K</kbd></span>
                        <div id="adminGlobalSearchResults" style="display: none; position: absolute; top: calc(100% + 8px); left: 0; right: 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 18px 40px rgba(15, 23, 42, 0.14); z-index: 9999; max-height: 420px; overflow-y: auto; padding: 6px;"></div>
                    </div>

                    <div class="header-right" style="flex-shrink: 0; display: flex; align-items: center; gap: 14px;">
                        <a href="<?php echo BASE_URL; ?>/index.php" target="_blank" class="live-site-btn" title="Open Public Website in new tab">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            <span>Live Site</span>
                        </a>

                        <?php if ($canSeeNotifications): ?>
                        <div class="notification-dropdown-container" style="position: relative; display: flex; align-items: center;">
                            <button id="headerNotifBtn" class="notification-btn" type="button" title="<?php echo $headerTotalNotifs; ?> unread notifications">
                                <i class="fa-regular fa-bell"></i>
                                <span id="headerNotifBellBadge" class="notification-badge" style="<?php echo $headerTotalNotifs > 0 ? '' : 'display: none;'; ?>"><?php echo $headerTotalNotifs; ?></span>
                            </button>
                            
                            <div class="notification-dropdown-menu">
                                <div class="dropdown-header" style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <h4 style="margin: 0;">Notifications</h4>
                                        <span id="headerNotifDropdownBadge" class="badge" style="<?php echo $headerTotalNotifs > 0 ? 'background: #fee2e2; color: #991b1b;' : 'background: #f1f5f9; color: #64748b;'; ?>"><?php echo $headerTotalNotifs > 0 ? $headerTotalNotifs . ' New' : 'All Clear'; ?></span>
                                    </div>
                                    <button id="headerMarkAllReadBtn" type="button" onclick="markAllNotificationsRead(event)"
                                            style="<?php echo $headerTotalNotifs > 0 ? 'display: inline-flex;' : 'display: none;'; ?> align-items: center; gap: 4px; background: none; border: none; color: #2563eb; font-size: 0.76rem; font-weight: 600; cursor: pointer; padding: 2px 4px;">
                                        <i class="fa-solid fa-check-double"></i> Mark all read
                                    </button>
                                </div>
                                <div id="headerNotifBody" class="dropdown-body">
                                    <?php if (empty($headerNotifications)): ?>
                                        <div style="padding: 20px; text-align: center; color: #94a3b8; font-size: 0.85rem;">
                                            <i class="fa-solid fa-circle-check" style="font-size: 1.6rem; color: #22c55e; margin-bottom: 8px; display: block;"></i>
                                            No pending notifications
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($headerNotifications as $notif): ?>
                                            <a href="<?php echo e($notif['url']); ?>"
                                               class="notification-item unread"
                                               data-notif-type="<?php echo e($notif['type']); ?>"
                                               data-notif-id="<?php echo (int)$notif['source_id']; ?>"
                                               onclick="markNotificationRead(this)">
                                                <div class="notification-icon <?php echo e($notif['bg']); ?>"><i class="fa-solid <?php echo e($notif['icon']); ?>"></i></div>
                                                <div class="notification-content">
                                                    <p class="notification-text"><?php echo e($notif['title']); ?></p>
                                                    <p class="notification-time"><?php echo e($notif['desc']); ?> &bull; <?php echo e($notif['time']); ?></p>
                                                </div>
                                            </a>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <?php
                                    $notifFooterUrl = '';
                                    $notifFooterText = '';
                                    if ($canNotifInquiries) {
                                        $notifFooterUrl = BASE_URL . '/admin/inquiries.php?status=new';
                                        $notifFooterText = 'View Inquiries Desk';
                                    } elseif ($canNotifVisits) {
                                        $notifFooterUrl = BASE_URL . '/admin/campus-visits.php?status=pending';
                                        $notifFooterText = 'View Campus Visits';
                                    } elseif ($canNotifCareers) {
                                        $notifFooterUrl = BASE_URL . '/admin/job-applications.php?status=new';
                                        $notifFooterText = 'View Job Applicants';
                                    }
                                ?>
                                <?php if ($notifFooterUrl !== ''): ?>
                                    <div class="dropdown-footer">
                                        <a href="<?php echo e($notifFooterUrl); ?>"><?php echo e($notifFooterText); ?></a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <script>
                            (function() {
                                const NOTIF_HANDLER_URL = <?php echo json_encode(BASE_URL . '/admin/handlers/notifications-handler.php'); ?>;
                                const NOTIF_CSRF        = <?php echo json_encode(csrf_token()); ?>;

                                function escNotif(str) {
                                    return String(str ?? '')
                                        .replace(/&/g, '&amp;')
                                        .replace(/</g, '&lt;')
                                        .replace(/>/g, '&gt;')
                                        .replace(/"/g, '&quot;')
                                        .replace(/'/g, '&#39;');
                                }

                                function renderNotifUI(data) {
                                    if (!data || !data.success) return;
                                    const count = Number(data.unread_count || 0);
                                    const items = Array.isArray(data.items) ? data.items : [];

                                    const btn = document.getElementById('headerNotifBtn');
                                    const bellBadge = document.getElementById('headerNotifBellBadge');
                                    const dropBadge = document.getElementById('headerNotifDropdownBadge');
                                    const markAllBtn = document.getElementById('headerMarkAllReadBtn');
                                    const body = document.getElementById('headerNotifBody');

                                    if (btn) btn.title = count + ' unread notifications';
                                    if (bellBadge) {
                                        bellBadge.textContent = String(count);
                                        bellBadge.style.display = count > 0 ? '' : 'none';
                                    }
                                    if (dropBadge) {
                                        dropBadge.textContent = count > 0 ? (count + ' New') : 'All Clear';
                                        dropBadge.style.background = count > 0 ? '#fee2e2' : '#f1f5f9';
                                        dropBadge.style.color = count > 0 ? '#991b1b' : '#64748b';
                                    }
                                    if (markAllBtn) {
                                        markAllBtn.style.display = count > 0 ? 'inline-flex' : 'none';
                                    }
                                    if (body) {
                                        if (items.length === 0) {
                                            body.innerHTML = `
                                                <div style="padding: 20px; text-align: center; color: #94a3b8; font-size: 0.85rem;">
                                                    <i class="fa-solid fa-circle-check" style="font-size: 1.6rem; color: #22c55e; margin-bottom: 8px; display: block;"></i>
                                                    No pending notifications
                                                </div>`;
                                        } else {
                                            body.innerHTML = items.map(n => `
                                                <a href="${escNotif(n.url)}"
                                                   class="notification-item unread"
                                                   data-notif-type="${escNotif(n.type)}"
                                                   data-notif-id="${Number(n.source_id)}"
                                                   onclick="markNotificationRead(this)">
                                                    <div class="notification-icon ${escNotif(n.bg)}"><i class="fa-solid ${escNotif(n.icon)}"></i></div>
                                                    <div class="notification-content">
                                                        <p class="notification-text">${escNotif(n.title)}</p>
                                                        <p class="notification-time">${escNotif(n.desc)} &bull; ${escNotif(n.time)}</p>
                                                    </div>
                                                </a>`).join('');
                                        }
                                    }
                                }

                                window.markNotificationRead = function(el) {
                                    const type = el?.getAttribute('data-notif-type') || '';
                                    const id   = el?.getAttribute('data-notif-id') || '';
                                    if (!type || !id) return;

                                    const fd = new FormData();
                                    fd.append('csrf_token', NOTIF_CSRF);
                                    fd.append('action', 'mark_read');
                                    fd.append('source_type', type);
                                    fd.append('source_id', id);

                                    if (navigator.sendBeacon) {
                                        navigator.sendBeacon(NOTIF_HANDLER_URL, fd);
                                    } else {
                                        fetch(NOTIF_HANDLER_URL, { method: 'POST', body: fd, keepalive: true }).catch(() => {});
                                    }
                                };

                                window.markAllNotificationsRead = async function(e) {
                                    if (e) {
                                        e.preventDefault();
                                        e.stopPropagation();
                                    }
                                    const fd = new FormData();
                                    fd.append('csrf_token', NOTIF_CSRF);
                                    fd.append('action', 'mark_all_read');
                                    try {
                                        const res = await fetch(NOTIF_HANDLER_URL, { method: 'POST', body: fd });
                                        const data = await res.json();
                                        renderNotifUI(data);
                                    } catch (err) {}
                                };

                                async function pollAdminNotifications() {
                                    if (document.visibilityState && document.visibilityState !== 'visible') return;
                                    try {
                                        const res = await fetch(NOTIF_HANDLER_URL + '?action=poll', { headers: { 'Accept': 'application/json' } });
                                        if (!res.ok) return;
                                        const data = await res.json();
                                        renderNotifUI(data);
                                    } catch (err) {}
                                }

                                setInterval(pollAdminNotifications, 30000);
                            })();
                        </script>
                        <?php endif; ?>

                        <div class="user-profile profile-dropdown-container" style="position: relative; cursor: pointer;">
                            <div class="avatar-wrapper" style="position: relative; display: inline-flex;">
                                <?php if ($headerAdminAvatarUrl): ?>
                                    <img src="<?php echo e($headerAdminAvatarUrl); ?>" alt="<?php echo e($currentAdmin['name'] ?? 'Admin'); ?>" class="avatar" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="avatar" style="display: none; align-items: center; justify-content: center; background: #eff6ff; color: #002b7f; border: 1px solid #bfdbfe; font-size: 0.95rem;"><i class="fa-solid fa-user"></i></div>
                                <?php else: ?>
                                    <div class="avatar" style="display: flex; align-items: center; justify-content: center; background: #eff6ff; color: #002b7f; border: 1px solid #bfdbfe; font-size: 0.95rem;"><i class="fa-solid fa-user"></i></div>
                                <?php endif; ?>
                                <span class="avatar-status-dot" title="Online"></span>
                            </div>
                            <div class="user-info">
                                <span class="user-name"><?php echo e($currentAdmin['name'] ?? 'Admin Director'); ?></span>
                                <span class="user-role"><?php echo e($currentAdmin['role'] ?? 'Super Admin'); ?></span>
                            </div>
                            <i class="fa-solid fa-chevron-down chevron-small"></i>
                            
                            <div class="profile-dropdown-menu">
                                <a href="<?php echo BASE_URL; ?>/admin/profile.php" class="dropdown-item">
                                    <i class="fa-regular fa-user"></i> Profile
                                </a>
                                <div class="dropdown-divider"></div>
                                <a href="<?php echo BASE_URL; ?>/admin/logout.php" class="dropdown-item text-red">
                                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
