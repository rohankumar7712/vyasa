<?php
// ========================================================
// PAGE SECTIONS BLOCK SAVE HANDLER (SCHEMA & REPEATER COMPATIBLE)
// Supports nested groups, images, and repeaters
// ========================================================

require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../core/validator.php';
require_once __DIR__ . '/../includes/auth-guard.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/page-editor.php');
}

require_admin_permission('pages', 'edit');

if (!csrf_validate()) {
    flash_set('error', 'Security token expired.');
    redirect('admin/page-editor.php');
}

$pageSlug = sanitize_text($_POST['page_slug'] ?? 'home');
$sections = $_POST['sections'] ?? [];

$pdo = get_db_connection();

/**
 * Recursively clean and sanitize input, re-indexing repeater lists
 */
function clean_section_payload(mixed $input): mixed
{
    if (!is_array($input)) {
        return is_string($input) ? sanitize_text(trim($input)) : $input;
    }

    $result = [];
    $isRepeaterList = false;

    // Check if the keys look like repeater row indices (numeric or starting with 'idx_')
    foreach (array_keys($input) as $key) {
        if (is_numeric($key) || str_starts_with((string)$key, 'idx_')) {
            $isRepeaterList = true;
            break;
        }
    }

    foreach ($input as $k => $v) {
        $cleaned = clean_section_payload($v);
        // If this is a row in a repeater and all its values are empty, ignore it
        if (is_array($cleaned)) {
            $nonEmpty = array_filter($cleaned, function ($val) {
                if (is_array($val)) {
                    return !empty(array_filter($val));
                }
                return !empty($val) || $val === '0';
            });
            if (empty($nonEmpty)) {
                continue;
            }
        }
        $result[$k] = $cleaned;
    }

    // Re-index repeater rows to clean 0, 1, 2... array
    if ($isRepeaterList) {
        return array_values($result);
    }

    return $result;
}

// Handle dynamic schema image (sections_file__) and document (sections_doc__) uploads
$uploadErrors = [];
foreach ($_FILES as $fileKey => $fileData) {
    $isImageUpload = str_starts_with($fileKey, 'sections_file_');
    $isDocUpload   = str_starts_with($fileKey, 'sections_doc_');
    if ((!$isImageUpload && !$isDocUpload) || empty($fileData['name'])) {
        continue;
    }

    $raw = str_replace(['sections_file__', 'sections_file_', 'sections_doc__', 'sections_doc_'], '', $fileKey);
    $parts = (str_contains($fileKey, 'sections_file__') || str_contains($fileKey, 'sections_doc__'))
        ? explode('__', $raw)
        : explode('_', $raw);

    if ($isDocUpload) {
        $upload = handle_file_upload($fileData, 'documents', ALLOWED_DOC_EXTENSIONS, MAX_DOC_UPLOAD_SIZE);
    } else {
        $upload = handle_file_upload($fileData, 'pages', ALLOWED_IMG_EXTENSIONS, MAX_IMG_UPLOAD_SIZE);
    }

    if ($upload['success']) {
        $target = &$sections;
        $totalParts = count($parts);
        for ($i = 0; $i < $totalParts - 1; $i++) {
            $p = $parts[$i];
            if (!isset($target[$p]) || !is_array($target[$p])) {
                $target[$p] = [];
            }
            $target = &$target[$p];
        }
        $target[$parts[$totalParts - 1]] = $upload['path'];
        unset($target);
    } else {
        $uploadErrors[] = ($fileData['name'] ?? 'File') . ': ' . ($upload['error'] ?? 'Upload failed.');
    }
}

if (!empty($uploadErrors)) {
    $errMessage = implode(' | ', $uploadErrors);
    if ($isAjaxRequest) {
        json_response(['success' => false, 'message' => $errMessage], 422);
    }
    flash_set('error', $errMessage);
    redirect('admin/page-editor.php?page=' . urlencode($pageSlug));
}

// Save each section
foreach ($sections as $sectionKey => $data) {
    $sanitized = clean_section_payload($data);

    // Preserve existing image if new image was not uploaded
    $stmtOld = $pdo->prepare("SELECT content_json FROM page_sections WHERE page_slug = :page AND section_key = :sec");
    $stmtOld->execute([':page' => $pageSlug, ':sec' => $sectionKey]);
    $oldRaw = $stmtOld->fetchColumn();
    if ($oldRaw) {
        $oldJson = json_decode($oldRaw, true) ?: [];
        foreach ($oldJson as $oldK => $oldV) {
            if (is_array($oldV) && isset($oldV['src']) && empty($sanitized[$oldK]['src'])) {
                $sanitized[$oldK]['src'] = $oldV['src'];
            } elseif (is_string($oldV) && empty($sanitized[$oldK]) && (str_contains($oldK, 'image') || str_contains($oldK, 'img'))) {
                $sanitized[$oldK] = $oldV;
            }
        }
    }

    $jsonStr = json_encode($sanitized, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    $sql = "INSERT INTO page_sections (page_slug, section_key, content_json) 
            VALUES (:page, :sec, :json) 
            ON DUPLICATE KEY UPDATE content_json = :json_up";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':page'    => $pageSlug,
        ':sec'     => $sectionKey,
        ':json'    => $jsonStr,
        ':json_up' => $jsonStr
    ]);

    // Also update shortened key if ending in _section for backwards compatibility with existing frontend code
    $shortKey = str_replace('_section', '', $sectionKey);
    if ($shortKey !== $sectionKey) {
        $stmt->execute([
            ':page'    => $pageSlug,
            ':sec'     => $shortKey,
            ':json'    => $jsonStr,
            ':json_up' => $jsonStr
        ]);
    }
}

// Update live page metadata in pages table (name, route, status, modified_by, updated_at)
$adminName  = !empty($currentAdmin['name']) ? $currentAdmin['name'] : 'Super Administrator';
$pageName   = sanitize_text($_POST['page_name'] ?? '');
$pageRoute  = sanitize_text($_POST['page_route'] ?? '');
$pageStatus = in_array($_POST['page_status'] ?? '', ['published', 'draft'], true) ? $_POST['page_status'] : 'published';

$setParts = ['`updated_at` = NOW()', '`modified_by` = :admin', '`status` = :status'];
$pageParams = [
    ':admin'  => $adminName,
    ':status' => $pageStatus,
    ':slug'   => $pageSlug
];

if ($pageName !== '') {
    $setParts[] = '`name` = :name';
    $pageParams[':name'] = $pageName;
}
if ($pageRoute !== '') {
    $setParts[] = '`route` = :route';
    $pageParams[':route'] = $pageRoute;
}

$stmtPage = $pdo->prepare("UPDATE `pages` SET " . implode(', ', $setParts) . " WHERE `slug` = :slug");
$stmtPage->execute($pageParams);

$statusMsg = $pageStatus === 'published'
    ? 'Page content updated successfully and published live!'
    : 'Page content saved as Draft!';
flash_set('success', $statusMsg);
redirect('admin/page-editor.php?page=' . urlencode($pageSlug));
