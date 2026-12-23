<?php
// ========================================================
// ADMIN NOTIFICATIONS HELPER
// Unified, RBAC-aware, per-admin read-tracked feed for:
// - New Inquiries
// - Pending Campus Visits
// - New Job Applications
// ========================================================

function ensure_admin_notification_reads_table(PDO $pdo): void {
    static $ensured = false;
    if ($ensured) {
        return;
    }
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admin_notification_reads (
            id INT AUTO_INCREMENT PRIMARY KEY,
            admin_id INT NOT NULL,
            source_type VARCHAR(30) NOT NULL,
            source_id INT NOT NULL,
            read_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_admin_notif (admin_id, source_type, source_id),
            INDEX idx_admin_read (admin_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    $ensured = true;
}

function fetch_admin_notifications(PDO $pdo, int $adminId, int $limit = 12): array {
    $canInquiries = admin_can('inquiries', 'view');
    $canVisits    = admin_can('campus_visits', 'view');
    $canCareers   = admin_can('careers', 'view');

    if (!$canInquiries && !$canVisits && !$canCareers) {
        return [
            'can_see'      => false,
            'unread_count' => 0,
            'items'        => [],
        ];
    }

    ensure_admin_notification_reads_table($pdo);

    $unreadCount = 0;
    $items = [];

    if ($canInquiries) {
        $cntStmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM inquiries i
            LEFT JOIN admin_notification_reads r
                ON r.admin_id = :aid AND r.source_type = 'inquiry' AND r.source_id = i.id
            WHERE i.status = 'new' AND r.id IS NULL
        ");
        $cntStmt->execute([':aid' => $adminId]);
        $unreadCount += (int)$cntStmt->fetchColumn();

        $stmt = $pdo->prepare("
            SELECT i.id, i.full_name, i.subject, i.created_at
            FROM inquiries i
            LEFT JOIN admin_notification_reads r
                ON r.admin_id = :aid AND r.source_type = 'inquiry' AND r.source_id = i.id
            WHERE i.status = 'new' AND r.id IS NULL
            ORDER BY i.created_at DESC
            LIMIT :lim
        ");
        $stmt->bindValue(':aid', $adminId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $items[] = [
                'type'       => 'inquiry',
                'source_id'  => (int)$row['id'],
                'icon'       => 'fa-envelope',
                'bg'         => 'bg-blue-light text-blue',
                'title'      => 'New Lead: ' . (string)$row['full_name'],
                'desc'       => (string)($row['subject'] ?: 'Admission Inquiry'),
                'time'       => time_ago($row['created_at']),
                'created_at' => (string)$row['created_at'],
                'timestamp'  => strtotime((string)$row['created_at']) ?: 0,
                'url'        => BASE_URL . '/admin/inquiries.php?status=new&open_id=' . (int)$row['id'],
            ];
        }
    }

    if ($canVisits) {
        $cntStmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM campus_visits v
            LEFT JOIN admin_notification_reads r
                ON r.admin_id = :aid AND r.source_type = 'visit' AND r.source_id = v.id
            WHERE v.status = 'pending' AND r.id IS NULL
        ");
        $cntStmt->execute([':aid' => $adminId]);
        $unreadCount += (int)$cntStmt->fetchColumn();

        $stmt = $pdo->prepare("
            SELECT v.id, v.first_name, v.last_name, v.preferred_date, v.created_at
            FROM campus_visits v
            LEFT JOIN admin_notification_reads r
                ON r.admin_id = :aid AND r.source_type = 'visit' AND r.source_id = v.id
            WHERE v.status = 'pending' AND r.id IS NULL
            ORDER BY v.created_at DESC
            LIMIT :lim
        ");
        $stmt->bindValue(':aid', $adminId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $dateText = !empty($row['preferred_date']) ? date('d M Y', strtotime($row['preferred_date'])) : 'TBD';
            $items[] = [
                'type'       => 'visit',
                'source_id'  => (int)$row['id'],
                'icon'       => 'fa-calendar-check',
                'bg'         => 'bg-yellow-light text-yellow',
                'title'      => 'Visit: ' . trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')),
                'desc'       => 'Preferred Date: ' . $dateText,
                'time'       => time_ago($row['created_at']),
                'created_at' => (string)$row['created_at'],
                'timestamp'  => strtotime((string)$row['created_at']) ?: 0,
                'url'        => BASE_URL . '/admin/campus-visits.php?status=pending',
            ];
        }
    }

    if ($canCareers) {
        $cntStmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM job_applications ja
            LEFT JOIN admin_notification_reads r
                ON r.admin_id = :aid AND r.source_type = 'job_app' AND r.source_id = ja.id
            WHERE ja.status = 'new' AND r.id IS NULL
        ");
        $cntStmt->execute([':aid' => $adminId]);
        $unreadCount += (int)$cntStmt->fetchColumn();

        $stmt = $pdo->prepare("
            SELECT ja.id, ja.full_name, ja.applied_at, j.title AS job_title
            FROM job_applications ja
            LEFT JOIN jobs j ON ja.job_id = j.id
            LEFT JOIN admin_notification_reads r
                ON r.admin_id = :aid AND r.source_type = 'job_app' AND r.source_id = ja.id
            WHERE ja.status = 'new' AND r.id IS NULL
            ORDER BY ja.applied_at DESC
            LIMIT :lim
        ");
        $stmt->bindValue(':aid', $adminId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $items[] = [
                'type'       => 'job_app',
                'source_id'  => (int)$row['id'],
                'icon'       => 'fa-user-tie',
                'bg'         => 'bg-green-light text-green',
                'title'      => 'Applicant: ' . (string)$row['full_name'],
                'desc'       => (string)($row['job_title'] ?: 'Career Application'),
                'time'       => time_ago($row['applied_at']),
                'created_at' => (string)$row['applied_at'],
                'timestamp'  => strtotime((string)$row['applied_at']) ?: 0,
                'url'        => BASE_URL . '/admin/job-applications.php?status=new&open_id=' . (int)$row['id'],
            ];
        }
    }

    usort($items, static function (array $a, array $b): int {
        return ($b['timestamp'] ?? 0) <=> ($a['timestamp'] ?? 0);
    });

    if (count($items) > $limit) {
        $items = array_slice($items, 0, $limit);
    }

    return [
        'can_see'      => true,
        'unread_count' => $unreadCount,
        'items'        => $items,
    ];
}

