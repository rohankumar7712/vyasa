<?php
// ========================================================
// ADMIN NEWSLETTER SUBSCRIBERS
// Displays all newsletter subscriptions from Footer & Resources page
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/../core/newsletter-helper.php';
require_once __DIR__ . '/includes/auth-guard.php';
require_once __DIR__ . '/includes/admin-pagination.php';

$admin_page_title = "Newsletter Subscribers";
$breadcrumb = "Communications / Newsletter Subscribers";
$active_admin_page = "newsletter_subscribers";

$pdo = get_db_connection();
ensure_newsletter_table($pdo);

// Handle POST Actions (Toggle Status / Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf_token'] ?? '';
    if (!csrf_validate($csrf)) {
        flash_set('error', 'Security token expired. Please try again.');
        redirect('admin/newsletter-subscribers.php');
    }

    $action = $_POST['action'] ?? '';
    $subId  = (int)($_POST['id'] ?? 0);

    if ($subId > 0 && $action === 'toggle_status') {
        $newStatus = ($_POST['new_status'] ?? '') === 'unsubscribed' ? 'unsubscribed' : 'active';
        $stmt = $pdo->prepare("UPDATE newsletter_subscribers SET status = :st, updated_at = NOW() WHERE id = :id");
        $stmt->execute([':st' => $newStatus, ':id' => $subId]);
        flash_set('success', 'Subscriber status updated.');
    } elseif ($subId > 0 && $action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM newsletter_subscribers WHERE id = :id");
        $stmt->execute([':id' => $subId]);
        flash_set('success', 'Subscriber removed.');
    }

    redirect('admin/newsletter-subscribers.php');
}

$statusFilter = trim($_GET['status'] ?? '');
$searchQuery  = trim($_GET['q'] ?? '');

$whereClause = "WHERE 1=1";
$params = [];

if (!empty($statusFilter)) {
    $whereClause .= " AND status = :status";
    $params[':status'] = $statusFilter;
}

if (!empty($searchQuery)) {
    $whereClause .= " AND (email LIKE :q OR source_page LIKE :q)";
    $params[':q'] = '%' . $searchQuery . '%';
}

$pag = admin_paginate_sql($pdo, "SELECT *", "FROM newsletter_subscribers $whereClause", "created_at DESC", $params, 15);
$subscribers = $pag['rows'];

$metrics = $pdo->query("
    SELECT COUNT(*) AS total,
           SUM(status = 'active') AS active_cnt,
           SUM(status = 'unsubscribed') AS unsub_cnt
    FROM newsletter_subscribers
")->fetch(PDO::FETCH_ASSOC);

$totalSubs  = (int)($metrics['total'] ?? 0);
$activeSubs = (int)($metrics['active_cnt'] ?? 0);
$unsubSubs  = (int)($metrics['unsub_cnt'] ?? 0);

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Newsletter Subscribers</h1>
                            <i class="fa-solid fa-newspaper title-icon"></i>
                        </div>
                        <div class="page-stats-subtitle">
                            <span><?php echo $totalSubs; ?> Total</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-green"><?php echo $activeSubs; ?> Active</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-yellow"><?php echo $unsubSubs; ?> Unsubscribed</span>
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

            <section class="pages-main-container card" style="padding: 0; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin: 24px 0 0 0; width: 100%; box-sizing: border-box;">
                <div class="table-toolbar">
                    <form method="GET" action="newsletter-subscribers.php" style="display: flex; flex-wrap: wrap; gap: 12px; width: 100%; align-items: center;">
                        <div class="toolbar-search" style="flex: 1; min-width: 260px;">
                            <i class="fa-solid fa-magnifying-glass search-icon"></i>
                            <input type="text" name="q" value="<?php echo e($searchQuery); ?>" placeholder="Search by email or source...">
                        </div>

                        <div class="toolbar-dropdowns">
                            <select name="status" onchange="this.form.submit()" style="padding: 9px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #f8fafc;">
                                <option value="">All Statuses</option>
                                <option value="active" <?php echo $statusFilter === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="unsubscribed" <?php echo $statusFilter === 'unsubscribed' ? 'selected' : ''; ?>>Unsubscribed</option>
                            </select>
                        </div>

                        <?php if (!empty($searchQuery) || !empty($statusFilter)): ?>
                            <a href="newsletter-subscribers.php" class="btn-clear-filters" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="table-responsive" style="width: 100%; overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left;">
                                <th style="padding: 12px 16px; font-size: 0.74rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Email Address</th>
                                <th style="padding: 12px 16px; font-size: 0.74rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Source Form</th>
                                <th style="padding: 12px 16px; font-size: 0.74rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Status</th>
                                <th style="padding: 12px 16px; font-size: 0.74rem; font-weight: 700; color: #64748b; text-transform: uppercase;">Subscribed On</th>
                                <th style="padding: 12px 16px; font-size: 0.74rem; font-weight: 700; color: #64748b; text-transform: uppercase; text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($subscribers)): ?>
                                <tr>
                                    <td colspan="5" style="padding: 36px 20px; text-align: center; color: #64748b; font-size: 0.9rem;">
                                        No newsletter subscribers found yet.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($subscribers as $sub): ?>
                                    <tr style="border-bottom: 1px solid #f1f5f9;">
                                        <td style="padding: 13px 16px; font-weight: 600; color: #0f172a; font-size: 0.88rem;">
                                            <i class="fa-regular fa-envelope" style="color: #64748b; margin-right: 8px;"></i>
                                            <?php echo e($sub['email']); ?>
                                        </td>
                                        <td style="padding: 13px 16px; font-size: 0.82rem; color: #475569;">
                                            <?php
                                                $srcLabel = $sub['source_page'] === 'footer_newsletter' ? 'Website Footer' : ($sub['source_page'] === 'resources_newsletter' ? 'Resources Page' : $sub['source_page']);
                                                echo e($srcLabel);
                                            ?>
                                        </td>
                                        <td style="padding: 13px 16px;">
                                            <?php if ($sub['status'] === 'active'): ?>
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 600; background: #ecfdf5; color: #16a34a; border: 1px solid #bbf7d0;">
                                                    Active
                                                </span>
                                            <?php else: ?>
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 600; background: #fef3c7; color: #b45309; border: 1px solid #fde68a;">
                                                    Unsubscribed
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="padding: 13px 16px; font-size: 0.82rem; color: #64748b;">
                                            <?php echo date('d M Y, h:i A', strtotime($sub['created_at'])); ?>
                                        </td>
                                        <td style="padding: 13px 16px; text-align: right; white-space: nowrap;">
                                            <form method="POST" action="newsletter-subscribers.php" style="display: inline;">
                                                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                                                <input type="hidden" name="action" value="toggle_status">
                                                <input type="hidden" name="id" value="<?php echo (int)$sub['id']; ?>">
                                                <input type="hidden" name="new_status" value="<?php echo $sub['status'] === 'active' ? 'unsubscribed' : 'active'; ?>">
                                                <button type="submit" title="<?php echo $sub['status'] === 'active' ? 'Mark Unsubscribed' : 'Reactivate'; ?>" style="padding: 6px 10px; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; color: #334155; font-size: 0.78rem; font-weight: 600; cursor: pointer; margin-right: 6px;">
                                                    <?php echo $sub['status'] === 'active' ? 'Unsubscribe' : 'Reactivate'; ?>
                                                </button>
                                            </form>
                                            <form method="POST" action="newsletter-subscribers.php" style="display: inline;" onsubmit="return confirm('Remove this subscriber?');">
                                                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo (int)$sub['id']; ?>">
                                                <button type="submit" title="Delete" style="padding: 6px 10px; border-radius: 6px; border: 1px solid #fecaca; background: #fef2f2; color: #dc2626; font-size: 0.78rem; cursor: pointer;">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php render_admin_pagination($pag, $totalSubs, 'subscribers'); ?>
            </section>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

