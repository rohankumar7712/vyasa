<?php
// ========================================================
// API: GET ACTIVE ANNOUNCEMENTS / FLOATING POPUPS
// Directly queried from MySQL announcements table
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');

try {
    $pdo = get_db_connection();
    
    // Optional display_type filter from query string (e.g. ?type=floating)
    $type = trim($_GET['type'] ?? '');
    
    $sql = "SELECT id, title, description, category, file_path as banner, 
                   button_text as buttonText, button_url as buttonUrl, 
                   display_type as displayType, position, priority, 
                   start_date as startDate, end_date as endDate, status 
            FROM announcements 
            WHERE status = 'published'";
    
    $params = [];
    if (!empty($type)) {
        $sql .= " AND display_type = :type";
        $params[':type'] = $type;
    }
    
    $sql .= " ORDER BY priority ASC, created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Format fields for frontend JS compatibility
    $formatted = array_map(function($a) {
        return [
            'id'          => (int)$a['id'],
            'title'       => $a['title'],
            'description' => $a['description'],
            'category'    => $a['category'],
            'banner'      => !empty($a['banner']) ? (strpos($a['banner'], 'http') === 0 ? $a['banner'] : BASE_URL . '/' . ltrim($a['banner'], '/')) : '',
            'buttonText'  => $a['buttonText'] ?: 'Learn More',
            'buttonUrl'   => $a['buttonUrl'] ?: '#',
            'displayType' => $a['displayType'] ?: 'floating',
            'position'    => $a['position'] ?: 'bottom-right',
            'priority'    => (int)$a['priority'],
            'startDate'   => $a['startDate'],
            'endDate'     => $a['endDate'],
            'status'      => $a['status']
        ];
    }, $announcements);

    echo json_encode($formatted, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

} catch (Exception $e) {
    error_log("API announcements error: " . $e->getMessage());
    echo json_encode([]);
}

