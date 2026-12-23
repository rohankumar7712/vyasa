<?php
// ========================================================
// INPUT VALIDATION & FILE UPLOAD HANDLER
// ========================================================

require_once __DIR__ . '/../config/constants.php';

function sanitize_text(?string $input): string {
    return trim(strip_tags((string)$input));
}

function sanitize_email(?string $email): string {
    return filter_var(trim((string)$email), FILTER_SANITIZE_EMAIL);
}

function is_valid_email(?string $email): bool {
    return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
}

function sanitize_phone(?string $phone): string {
    return preg_replace('/[^\d\+\-\(\)\s]/', '', (string)$phone);
}

/**
 * Handle secure file upload.
 *
 * @param array $file $_FILES['input_name']
 * @param string $subFolder Folder inside uploads/ (e.g. 'circulars', 'resumes', 'pages')
 * @param array $allowedExtensions List of allowed extensions (e.g. ['pdf'])
 * @return array ['success' => bool, 'path' => string|null, 'error' => string|null]
 */
function handle_file_upload(array $file, string $subFolder, array $allowedExtensions, ?int $maxSizeBytes = null): array {
    if (empty($file['name'])) {
        return ['success' => false, 'path' => null, 'error' => 'File upload failed or no file provided.'];
    }

    if ($maxSizeBytes === null) {
        if ($allowedExtensions === ALLOWED_IMG_EXTENSIONS && defined('MAX_IMG_UPLOAD_SIZE')) {
            $maxSizeBytes = MAX_IMG_UPLOAD_SIZE;
        } elseif ($allowedExtensions === ALLOWED_DOC_EXTENSIONS && defined('MAX_DOC_UPLOAD_SIZE')) {
            $maxSizeBytes = MAX_DOC_UPLOAD_SIZE;
        } else {
            $maxSizeBytes = MAX_UPLOAD_SIZE;
        }
    }

    $maxMb = round($maxSizeBytes / (1024 * 1024), 1);
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
        return ['success' => false, 'path' => null, 'error' => "File size exceeds maximum allowed limit ({$maxMb} MB). For larger files, paste a Google Drive or external URL instead."];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'path' => null, 'error' => 'File upload failed (error code ' . (int)$file['error'] . ').'];
    }

    if ($file['size'] > $maxSizeBytes) {
        return ['success' => false, 'path' => null, 'error' => "File size exceeds maximum allowed limit ({$maxMb} MB). For larger files, paste a Google Drive or external URL instead."];
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowedExtensions, true)) {
        return ['success' => false, 'path' => null, 'error' => 'Invalid file type. Allowed: ' . implode(', ', $allowedExtensions)];
    }

    // MIME type content sniffing using Fileinfo
    if (function_exists('finfo_open') && !empty($file['tmp_name']) && file_exists($file['tmp_name'])) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowedMimes = [
            'pdf'  => ['application/pdf', 'application/x-pdf', 'application/acrobat'],
            'doc'  => ['application/msword', 'application/vnd.ms-office'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
            'jpg'  => ['image/jpeg', 'image/pjpeg'],
            'jpeg' => ['image/jpeg', 'image/pjpeg'],
            'png'  => ['image/png', 'image/x-png'],
            'webp' => ['image/webp'],
            'gif'  => ['image/gif'],
            'svg'  => ['image/svg+xml', 'text/plain', 'text/xml']
        ];

        if (isset($allowedMimes[$extension]) && !in_array($mime, $allowedMimes[$extension], true)) {
            return ['success' => false, 'path' => null, 'error' => 'File content does not match its claimed file extension.'];
        }
    }

    $targetDir = UPLOAD_PATH . DIRECTORY_SEPARATOR . trim($subFolder, '/\\');
    if (!is_dir($targetDir)) {
        if (!@mkdir($targetDir, 0755, true)) {
            return ['success' => false, 'path' => null, 'error' => 'Failed to create upload directory.'];
        }
    }

    // Generate safe unique filename
    $safeBaseName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', pathinfo($file['name'], PATHINFO_FILENAME));
    $newFileName = time() . '_' . bin2hex(random_bytes(4)) . '_' . substr($safeBaseName, 0, 30) . '.' . $extension;
    $targetFilePath = $targetDir . DIRECTORY_SEPARATOR . $newFileName;

    if (!move_uploaded_file($file['tmp_name'], $targetFilePath)) {
        return ['success' => false, 'path' => null, 'error' => 'Failed to save uploaded file.'];
    }

    // Relative web path for storing in database
    $webPath = 'uploads/' . trim($subFolder, '/') . '/' . $newFileName;
    return ['success' => true, 'path' => $webPath, 'error' => null];
}

