<?php
// ========================================================
// VYASA SECURE FILE DOWNLOAD HANDLER
// Forces direct file download for resources and circulars
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';

$file = $_GET['file'] ?? '';
$type = $_GET['type'] ?? 'resource';
$id   = (int)($_GET['id'] ?? 0);
$downloadTitle = '';

$pdo = get_db_connection();

// 1. Resolve file via ID if provided
if ($id > 0) {
    if ($type === 'circular') {
        $stmt = $pdo->prepare("SELECT file_path, title FROM announcements WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && !empty($row['file_path'])) {
            $file = $row['file_path'];
            $downloadTitle = $row['title'];
        }
    } else {
        $stmt = $pdo->prepare("SELECT file_path, title FROM resources WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && !empty($row['file_path'])) {
            $file = $row['file_path'];
            $downloadTitle = $row['title'];
            // Increment download counter
            try {
                $pdo->prepare("UPDATE resources SET downloads_count = downloads_count + 1 WHERE id = ?")->execute([$id]);
            } catch (Exception $e) {
                // Ignore counter update failure
            }
        }
    }
}

// 2. Prevent directory traversal security exploits
$file = str_replace(['../', '..\\'], '', trim($file));
$file = ltrim($file, '/\\');

// Fallback search in uploads/resources or uploads/circulars
$fullPath = ROOT_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $file);

if (empty($file) || !file_exists($fullPath) || !is_file($fullPath)) {
    // Check if filename only was passed
    $candidate1 = ROOT_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . basename($file);
    $candidate2 = ROOT_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'circulars' . DIRECTORY_SEPARATOR . basename($file);
    if (file_exists($candidate1) && is_file($candidate1)) {
        $fullPath = $candidate1;
    } elseif (file_exists($candidate2) && is_file($candidate2)) {
        $fullPath = $candidate2;
    }
}

if (!empty($fullPath) && file_exists($fullPath) && is_file($fullPath)) {
    $fileName = basename($fullPath);
    if (!empty($downloadTitle)) {
        $cleanTitle = preg_replace('/[^a-zA-Z0-9_-]+/', '-', $downloadTitle);
        $ext = pathinfo($fullPath, PATHINFO_EXTENSION);
        $fileName = trim($cleanTitle, '-') . '.' . $ext;
    }

    // Determine MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $fullPath) ?: 'application/octet-stream';
    finfo_close($finfo);

    // Clean output buffer before sending headers
    if (ob_get_level()) {
        ob_end_clean();
    }

    header('Content-Description: File Transfer');
    header('Content-Type: ' . $mimeType);
    header('Content-Disposition: attachment; filename="' . $fileName . '"');
    header('Content-Transfer-Encoding: binary');
    header('Expires: 0');
    header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
    header('Pragma: public');
    header('Content-Length: ' . filesize($fullPath));

    readfile($fullPath);
    exit;
} else {
    http_response_code(404);
    echo "<h3>Requested document not found.</h3><p>The file may have been moved or updated. Please contact administration.</p>";
    exit;
}

