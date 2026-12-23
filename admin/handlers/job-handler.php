<?php
// ========================================================
// JOB & APPLICATION HANDLER
// Handles CRUD for Jobs and Candidate Job Applications
// ========================================================

require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../core/validator.php';
require_once __DIR__ . '/../includes/auth-guard.php';

$pdo = get_db_connection();
$action = $_POST['action'] ?? $_GET['action'] ?? '';
$returnUrl = sanitize_text($_POST['return_url'] ?? $_GET['return_url'] ?? 'admin/jobs.php');

// Helper to respond either JSON (for AJAX) or redirect
function respond_action($success, $message, $fallbackUrl = 'admin/jobs.php', $data = []) {
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    if ($isAjax || isset($_POST['ajax']) || isset($_GET['ajax'])) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array_merge([
            'success' => $success,
            'message' => $message
        ], $data));
        exit;
    }
    flash_set($success ? 'success' : 'error', $message);
    redirect($fallbackUrl);
}

// 1. Save / Update Job (Create or Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['save_job', 'create', 'update'])) {
    if (!csrf_validate()) {
        respond_action(false, 'Security token expired. Please reload and try again.', 'admin/jobs.php');
    }

    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
    require_admin_permission('careers', $id ? 'edit' : 'create');
    $title = sanitize_text($_POST['title'] ?? '');
    $department = sanitize_text($_POST['department'] ?? 'Academic Faculty');
    $category = sanitize_text($_POST['category'] ?? '');
    if (empty($category) || !in_array($category, ['Faculty', 'Administrative', 'Athletics'])) {
        // Auto-categorize based on department and title
        $combo = strtolower($department . ' ' . $title);
        if (preg_match('/sport|coach|athletic|physical education|\bpe\b|fitness|aquatics|swimming|basketball|football|cricket|yoga/i', $combo)) {
            $category = 'Athletics';
        } elseif (preg_match('/admin|account|finance|\bit\b|hr|admission|concierge|marketing|transport|operation|coordinator|office|executive|infrastructure/i', $combo)) {
            $category = 'Administrative';
        } else {
            $category = 'Faculty';
        }
    }
    $jobType = sanitize_text($_POST['job_type'] ?? ($_POST['employment_type'] ?? 'Full-time'));
    $experience = sanitize_text($_POST['experience'] ?? ($_POST['experience_required'] ?? '2+ Years'));
    $location = sanitize_text($_POST['location'] ?? 'Bengaluru Campus');
    $description = sanitize_text($_POST['description'] ?? '');
    $requirements = sanitize_text($_POST['requirements'] ?? '');
    $deadline = !empty($_POST['deadline']) ? sanitize_text($_POST['deadline']) : null;
    $status = in_array($_POST['status'] ?? '', ['active', 'closed']) ? $_POST['status'] : 'active';

    if (empty($title)) {
        respond_action(false, 'Job title is required.', 'admin/jobs.php');
    }

    try {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE jobs SET 
                title = :title, 
                department = :dept, 
                category = :cat,
                job_type = :type, 
                experience = :exp, 
                location = :loc, 
                description = :desc, 
                requirements = :req,
                deadline = :deadline,
                status = :status,
                updated_at = NOW() 
                WHERE id = :id");
            $stmt->execute([
                ':title'    => $title,
                ':dept'     => $department,
                ':cat'      => $category,
                ':type'     => $jobType,
                ':exp'      => $experience,
                ':loc'      => $location,
                ':desc'     => $description,
                ':req'      => $requirements,
                ':deadline' => $deadline,
                ':status'   => $status,
                ':id'       => $id
            ]);
            respond_action(true, "Job vacancy '{$title}' updated successfully.", 'admin/jobs.php');
        } else {
            $stmt = $pdo->prepare("INSERT INTO jobs 
                (title, department, category, job_type, experience, location, description, requirements, deadline, status, created_at, updated_at) 
                VALUES (:title, :dept, :cat, :type, :exp, :loc, :desc, :req, :deadline, :status, NOW(), NOW())");
            $stmt->execute([
                ':title'    => $title,
                ':dept'     => $department,
                ':cat'      => $category,
                ':type'     => $jobType,
                ':exp'      => $experience,
                ':loc'      => $location,
                ':desc'     => $description,
                ':req'      => $requirements,
                ':deadline' => $deadline,
                ':status'   => $status
            ]);
            respond_action(true, "New job opportunity '{$title}' published successfully.", 'admin/jobs.php');
        }
    } catch (Exception $e) {
        error_log("Job save error: " . $e->getMessage());
        respond_action(false, "Database error saving job: " . $e->getMessage(), 'admin/jobs.php');
    }
}

// 2. Toggle Job Status (active <-> closed)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'toggle_status') {
    require_admin_permission('careers', 'edit');
    if (!csrf_validate()) {
        respond_action(false, 'Security token expired.', 'admin/jobs.php');
    }

    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("SELECT status, title FROM jobs WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $job = $stmt->fetch();

    if ($job) {
        $newStatus = ($job['status'] === 'active') ? 'closed' : 'active';
        $update = $pdo->prepare("UPDATE jobs SET status = :status, updated_at = NOW() WHERE id = :id");
        $update->execute([':status' => $newStatus, ':id' => $id]);
        respond_action(true, "Job '{$job['title']}' is now {$newStatus}.", 'admin/jobs.php', ['new_status' => $newStatus]);
    } else {
        respond_action(false, 'Job not found.', 'admin/jobs.php');
    }
}

// 3. Delete Job Posting
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['delete', 'delete_job'])) {
    require_admin_permission('careers', 'delete');
    if (!csrf_validate()) {
        respond_action(false, 'Security token expired.', 'admin/jobs.php');
    }

    $id = (int)($_POST['id'] ?? 0);
    try {
        $stmt = $pdo->prepare("DELETE FROM jobs WHERE id = :id");
        $stmt->execute([':id' => $id]);
        respond_action(true, 'Job posting deleted successfully.', 'admin/jobs.php');
    } catch (Exception $e) {
        error_log("Job delete error: " . $e->getMessage());
        respond_action(false, 'Cannot delete job with active dependencies.', 'admin/jobs.php');
    }
}

// 4. Update Candidate Application Status & Admin Notes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['update_application_status', 'update_app_status'])) {
    require_admin_permission('careers', 'edit');
    if (!csrf_validate()) {
        respond_action(false, 'Security token expired.', $returnUrl);
    }

    $id = (int)($_POST['id'] ?? $_POST['application_id'] ?? 0);
    $status = sanitize_text($_POST['status'] ?? 'new');
    $adminNotes = isset($_POST['admin_notes']) ? trim($_POST['admin_notes']) : null;

    $allowedStatuses = ['new', 'reviewed', 'shortlisted', 'rejected'];
    if (!in_array($status, $allowedStatuses)) {
        $status = 'new';
    }

    try {
        $stmt = $pdo->prepare("UPDATE job_applications SET status = :status, admin_notes = :notes WHERE id = :id");
        $stmt->execute([
            ':status' => $status,
            ':notes'  => $adminNotes,
            ':id'     => $id
        ]);
        respond_action(true, 'Applicant status updated successfully.', $returnUrl, [
            'id' => $id,
            'status' => $status,
            'admin_notes' => $adminNotes
        ]);
    } catch (Exception $e) {
        error_log("Application status error: " . $e->getMessage());
        respond_action(false, 'Failed to update applicant: ' . $e->getMessage(), $returnUrl);
    }
}

// 5. Delete Candidate Application
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['delete_application', 'delete_app'])) {
    require_admin_permission('careers', 'delete');
    if (!csrf_validate()) {
        respond_action(false, 'Security token expired.', $returnUrl);
    }

    $id = (int)($_POST['id'] ?? 0);
    try {
        // Find resume to delete file safely
        $stmt = $pdo->prepare("SELECT resume_path FROM job_applications WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $app = $stmt->fetch();
        if ($app && !empty($app['resume_path'])) {
            $filePath = __DIR__ . '/../../' . ltrim($app['resume_path'], '/\\');
            if (file_exists($filePath) && is_file($filePath)) {
                @unlink($filePath);
            }
        }

        $delStmt = $pdo->prepare("DELETE FROM job_applications WHERE id = :id");
        $delStmt->execute([':id' => $id]);
        respond_action(true, 'Candidate application removed.', $returnUrl);
    } catch (Exception $e) {
        error_log("Delete application error: " . $e->getMessage());
        respond_action(false, 'Failed to delete application.', $returnUrl);
    }
}

redirect('admin/jobs.php');
