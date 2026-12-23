<?php
// ========================================================
// ROLES & ADMIN STAFF MANAGEMENT HANDLER
// ========================================================

require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../core/validator.php';
require_once __DIR__ . '/../includes/auth-guard.php';

$pdo = get_db_connection();
$action = $_POST['action'] ?? $_GET['action'] ?? '';
$currentAdmin = get_logged_in_admin();

// 1. CREATE NEW ADMIN USER
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'create_admin') {
    require_admin_permission('roles', 'create');
    if (!csrf_validate()) {
        flash_set('error', 'Security token expired. Please try submitting again.');
        redirect('admin/roles.php?tab=staff');
    }

    $name = sanitize_text($_POST['name'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = sanitize_text($_POST['role'] ?? 'Administrator');
    $status = sanitize_text($_POST['status'] ?? 'active');

    if (empty($name)) {
        flash_set('error', 'Please provide the staff member full name.');
        redirect('admin/roles.php?tab=staff');
    }

    // Auto-generate official email if left blank
    if (empty($email)) {
        $cleaned = preg_replace('/^(dr|mr|mrs|ms|prof)\.?\s+/i', '', strtolower(trim($name)));
        $parts = preg_split('/[^a-z0-9]+/', trim($cleaned), -1, PREG_SPLIT_NO_EMPTY);
        $localBase = !empty($parts) ? implode('.', array_slice($parts, 0, 3)) : ('staff.' . bin2hex(random_bytes(2)));
        $email = $localBase . '@vyasa.com';
        $suffix = 2;
        $dupStmt = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE email = :email");
        while (true) {
            $dupStmt->execute([':email' => $email]);
            if ((int)$dupStmt->fetchColumn() === 0) {
                break;
            }
            $email = $localBase . $suffix . '@vyasa.com';
            $suffix++;
        }
    }

    // Auto-generate secure temporary password if left blank
    $wasServerPwdGenerated = false;
    if (empty($password)) {
        $charset = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789@#$%!';
        $maxIdx = strlen($charset) - 1;
        $password = '';
        for ($i = 0; $i < 10; $i++) {
            $password .= $charset[random_int(0, $maxIdx)];
        }
        $wasServerPwdGenerated = true;
    }

    if (!is_valid_email($email)) {
        flash_set('error', 'The email address provided is invalid.');
        redirect('admin/roles.php?tab=staff');
    }

    if (strlen($password) < 6) {
        flash_set('error', 'Password must be at least 6 characters in length.');
        redirect('admin/roles.php?tab=staff');
    }

    // Check if email already exists
    $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE email = :email");
    $checkStmt->execute([':email' => $email]);
    if ($checkStmt->fetchColumn() > 0) {
        flash_set('error', 'An administrator account with this email already exists.');
        redirect('admin/roles.php?tab=staff');
    }

    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT INTO admins (name, email, password_hash, role, status) VALUES (:name, :email, :hash, :role, :status)");
    $stmt->execute([
        ':name'   => $name,
        ':email'  => $email,
        ':hash'   => $passwordHash,
        ':role'   => $role,
        ':status' => $status
    ]);

    $msg = 'Staff account created successfully for ' . $name . ' (' . $email . ' - ' . $role . ').';
    if ($wasServerPwdGenerated) {
        $msg .= ' Temporary password: ' . $password;
    }
    flash_set('success', $msg);
    redirect('admin/roles.php?tab=staff');
}

// 2. UPDATE EXISTING ADMIN USER
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update_admin') {
    require_admin_permission('roles', 'edit');
    if (!csrf_validate()) {
        flash_set('error', 'Security token expired. Please try submitting again.');
        redirect('admin/roles.php?tab=staff');
    }

    $id = (int)($_POST['id'] ?? 0);
    $name = sanitize_text($_POST['name'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $role = sanitize_text($_POST['role'] ?? 'Administrator');
    $status = sanitize_text($_POST['status'] ?? 'active');
    $newPassword = $_POST['new_password'] ?? '';

    if (empty($name) || empty($email) || $id <= 0) {
        flash_set('error', 'Full name and valid email address are required.');
        redirect('admin/roles.php?tab=staff');
    }

    if (!is_valid_email($email)) {
        flash_set('error', 'The email address provided is invalid.');
        redirect('admin/roles.php?tab=staff');
    }

    // Check email uniqueness excluding self
    $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE email = :email AND id != :id");
    $checkStmt->execute([':email' => $email, ':id' => $id]);
    if ($checkStmt->fetchColumn() > 0) {
        flash_set('error', 'Another administrator account is already using this email.');
        redirect('admin/roles.php?tab=staff');
    }

    // Protect against deactivating or demoting the last active Super Admin
    if ($status !== 'active' || $role !== 'Super Admin') {
        $checkSuper = $pdo->prepare("SELECT role, status FROM admins WHERE id = :id");
        $checkSuper->execute([':id' => $id]);
        $targetAdm = $checkSuper->fetch(PDO::FETCH_ASSOC);
        if ($targetAdm && $targetAdm['role'] === 'Super Admin') {
            $countSuper = (int)$pdo->query("SELECT COUNT(*) FROM admins WHERE role = 'Super Admin' AND status = 'active'")->fetchColumn();
            if ($countSuper <= 1) {
                flash_set('error', 'Cannot demote or deactivate the only active Super Administrator account.');
                redirect('admin/roles.php?tab=staff');
            }
        }
    }

    $sql = "UPDATE admins SET name = :name, email = :email, role = :role, status = :status";
    $params = [
        ':name'   => $name,
        ':email'  => $email,
        ':role'   => $role,
        ':status' => $status,
        ':id'     => $id
    ];

    if (!empty($newPassword)) {
        if (strlen($newPassword) < 6) {
            flash_set('error', 'New password must be at least 6 characters in length.');
            redirect('admin/roles.php?tab=staff');
        }
        $sql .= ", password_hash = :hash";
        $params[':hash'] = password_hash($newPassword, PASSWORD_BCRYPT);
    }

    $sql .= " WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    flash_set('success', 'Staff account updated successfully for ' . $name . '.');
    redirect('admin/roles.php?tab=staff');
}

// 3. DELETE ADMIN USER
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete_admin') {
    require_admin_permission('roles', 'delete');
    if (!csrf_validate()) {
        flash_set('error', 'Security token expired. Please try submitting again.');
        redirect('admin/roles.php?tab=staff');
    }

    $id = (int)($_POST['admin_id'] ?? 0);

    // Prevent deleting own account
    if ($currentAdmin['id'] === $id) {
        flash_set('error', 'You cannot delete your own active administrator session account.');
        redirect('admin/roles.php?tab=staff');
    }

    // Check if target is the last Super Admin
    $checkSuper = $pdo->prepare("SELECT role FROM admins WHERE id = :id");
    $checkSuper->execute([':id' => $id]);
    $targetRole = $checkSuper->fetchColumn();
    if ($targetRole === 'Super Admin') {
        $countSuper = (int)$pdo->query("SELECT COUNT(*) FROM admins WHERE role = 'Super Admin'")->fetchColumn();
        if ($countSuper <= 1) {
            flash_set('error', 'Cannot delete the only Super Administrator account.');
            redirect('admin/roles.php?tab=staff');
        }
    }

    $stmt = $pdo->prepare("DELETE FROM admins WHERE id = :id");
    $stmt->execute([':id' => $id]);

    flash_set('success', 'Admin staff user account removed successfully.');
    redirect('admin/roles.php?tab=staff');
}

// 4. SAVE ROLE PERMISSIONS MATRIX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'save_role_permissions') {
    require_admin_permission('roles', 'edit');
    if (!csrf_validate()) {
        flash_set('error', 'Security token expired. Please try submitting again.');
        redirect('admin/roles.php?tab=matrix');
    }

    $roleId = (int)($_POST['role_id'] ?? 0);
    $submittedMatrix = $_POST['matrix'] ?? [];

    $stmtRole = $pdo->prepare("SELECT * FROM roles WHERE id = :id");
    $stmtRole->execute([':id' => $roleId]);
    $role = $stmtRole->fetch(PDO::FETCH_ASSOC);

    if (!$role) {
        flash_set('error', 'Specified role was not found.');
        redirect('admin/roles.php?tab=matrix');
    }

    // If Super Admin, system role preserves unrestricted access
    if ($role['role_name'] === 'Super Admin') {
        $cleanMatrix = ['all' => true];
    } else {
        $cleanMatrix = [];
        if (is_array($submittedMatrix)) {
            foreach ($submittedMatrix as $module => $actions) {
                if (is_array($actions)) {
                    $cleanModule = preg_replace('/[^a-zA-Z0-9_]/', '', $module);
                    $cleanActions = array_values(array_filter(array_map('sanitize_text', $actions)));
                    if (!empty($cleanActions)) {
                        $cleanMatrix[$cleanModule] = $cleanActions;
                    }
                }
            }
        }
    }

    $upStmt = $pdo->prepare("UPDATE roles SET permissions = :perm WHERE id = :id");
    $upStmt->execute([
        ':perm' => json_encode($cleanMatrix),
        ':id'   => $roleId
    ]);

    flash_set('success', 'Permissions matrix saved successfully for role: ' . $role['role_name']);
    redirect('admin/roles.php?tab=matrix&role_id=' . $roleId);
}

// 5. CREATE CUSTOM ROLE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'create_role') {
    require_admin_permission('roles', 'create');
    if (!csrf_validate()) {
        flash_set('error', 'Security token expired. Please try submitting again.');
        redirect('admin/roles.php?tab=matrix');
    }

    $roleName = sanitize_text($_POST['role_name'] ?? '');
    $description = sanitize_text($_POST['description'] ?? '');

    if (empty($roleName)) {
        flash_set('error', 'Role title is required.');
        redirect('admin/roles.php?tab=matrix');
    }

    $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM roles WHERE role_name = :n");
    $checkStmt->execute([':n' => $roleName]);
    if ($checkStmt->fetchColumn() > 0) {
        flash_set('error', 'A role with this name already exists.');
        redirect('admin/roles.php?tab=matrix');
    }

    // Default permissions: basic view access to dashboard
    $defaultPerms = json_encode(['dashboard' => ['view']]);
    $stmt = $pdo->prepare("INSERT INTO roles (role_name, description, permissions) VALUES (:n, :d, :p)");
    $stmt->execute([
        ':n' => $roleName,
        ':d' => $description,
        ':p' => $defaultPerms
    ]);

    $newId = (int)$pdo->lastInsertId();
    flash_set('success', 'Custom role "' . $roleName . '" created. You can now configure its permissions below.');
    redirect('admin/roles.php?tab=matrix&role_id=' . $newId);
}

// 6. DELETE CUSTOM ROLE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete_role') {
    require_admin_permission('roles', 'delete');
    if (!csrf_validate()) {
        flash_set('error', 'Security token expired. Please try submitting again.');
        redirect('admin/roles.php?tab=matrix');
    }

    $roleId = (int)($_POST['role_id'] ?? 0);

    $stmtRole = $pdo->prepare("SELECT * FROM roles WHERE id = :id");
    $stmtRole->execute([':id' => $roleId]);
    $role = $stmtRole->fetch(PDO::FETCH_ASSOC);

    if (!$role) {
        flash_set('error', 'Role not found.');
        redirect('admin/roles.php?tab=matrix');
    }

    if ($role['role_name'] === 'Super Admin') {
        flash_set('error', 'The core system Super Admin role cannot be deleted.');
        redirect('admin/roles.php?tab=matrix');
    }

    // Check if any admins currently have this role
    $stmtCount = $pdo->prepare("SELECT COUNT(*) FROM admins WHERE role = :r");
    $stmtCount->execute([':r' => $role['role_name']]);
    $assignedUsers = (int)$stmtCount->fetchColumn();

    if ($assignedUsers > 0) {
        flash_set('error', 'Cannot delete role "' . $role['role_name'] . '" because ' . $assignedUsers . ' staff user(s) are assigned to it. Reassign those accounts first.');
        redirect('admin/roles.php?tab=matrix&role_id=' . $roleId);
    }

    $delStmt = $pdo->prepare("DELETE FROM roles WHERE id = :id");
    $delStmt->execute([':id' => $roleId]);

    flash_set('success', 'Role "' . $role['role_name'] . '" removed successfully.');
    redirect('admin/roles.php?tab=matrix');
}

redirect('admin/roles.php');
