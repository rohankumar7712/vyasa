<?php
// ========================================================
// ADMIN PROFILE & ACCOUNT SETTINGS
// View & update logged-in admin profile and password
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/validator.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/includes/auth-guard.php';

$admin_page_title = "My Profile";
$breadcrumb = "My Profile";
$active_admin_page = "profile";

$pdo = get_db_connection();
$adminId = (int)($currentAdmin['id'] ?? 0);

// Handle POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validate()) {
        flash_set('error', 'Security verification failed. Please refresh the page and try again.');
        header('Location: ' . BASE_URL . '/admin/profile.php');
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($name === '' || $email === '') {
            flash_set('error', 'Full name and email address are required.');
            header('Location: ' . BASE_URL . '/admin/profile.php');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash_set('error', 'Please enter a valid email address.');
            header('Location: ' . BASE_URL . '/admin/profile.php');
            exit;
        }

        try {
            // Check duplicate email for another admin
            $dupStmt = $pdo->prepare("SELECT id FROM admins WHERE email = :email AND id != :id LIMIT 1");
            $dupStmt->execute([':email' => $email, ':id' => $adminId]);
            if ($dupStmt->fetch()) {
                flash_set('error', 'This email address is already assigned to another account.');
                header('Location: ' . BASE_URL . '/admin/profile.php');
                exit;
            }

            // Fetch previous name before updating
            $prevStmt = $pdo->prepare("SELECT name FROM admins WHERE id = :id LIMIT 1");
            $prevStmt->execute([':id' => $adminId]);
            $prevName = $prevStmt->fetchColumn();

            $updStmt = $pdo->prepare("UPDATE admins SET name = :name, email = :email WHERE id = :id");
            $updStmt->execute([
                ':name'  => $name,
                ':email' => $email,
                ':id'    => $adminId
            ]);

            if (!empty($prevName) && $prevName !== $name) {
                $syncPages = $pdo->prepare("UPDATE pages SET modified_by = :new_name WHERE modified_by = :old_name");
                $syncPages->execute([':new_name' => $name, ':old_name' => $prevName]);
            }

            // Sync session data immediately
            $_SESSION[SESSION_ADMIN_KEY]['name'] = $name;
            $_SESSION[SESSION_ADMIN_KEY]['email'] = $email;

            flash_set('success', 'Your profile details have been updated.');
        } catch (Exception $e) {
            error_log("Profile update error: " . $e->getMessage());
            flash_set('error', 'Failed to update profile details.');
        }

        header('Location: ' . BASE_URL . '/admin/profile.php');
        exit;
    }

    if ($action === 'update_avatar') {
        if (empty($_FILES['avatar']['name'])) {
            flash_set('error', 'Please select an image file to upload.');
            header('Location: ' . BASE_URL . '/admin/profile.php');
            exit;
        }

        $uploadRes = handle_file_upload($_FILES['avatar'], 'avatars', ALLOWED_IMG_EXTENSIONS);
        if (!$uploadRes['success']) {
            flash_set('error', $uploadRes['error'] ?? 'Failed to upload profile image.');
            header('Location: ' . BASE_URL . '/admin/profile.php');
            exit;
        }

        try {
            // Remove old avatar file if it exists in uploads/avatars/
            $oldStmt = $pdo->prepare("SELECT avatar FROM admins WHERE id = :id LIMIT 1");
            $oldStmt->execute([':id' => $adminId]);
            $oldAvatar = $oldStmt->fetchColumn();
            if ($oldAvatar && str_starts_with($oldAvatar, 'uploads/avatars/')) {
                $oldFullPath = __DIR__ . '/../' . $oldAvatar;
                if (is_file($oldFullPath)) {
                    @unlink($oldFullPath);
                }
            }

            $upd = $pdo->prepare("UPDATE admins SET avatar = :avatar WHERE id = :id");
            $upd->execute([':avatar' => $uploadRes['path'], ':id' => $adminId]);

            $_SESSION[SESSION_ADMIN_KEY]['avatar'] = $uploadRes['path'];
            flash_set('success', 'Your profile image has been updated.');
        } catch (Exception $e) {
            error_log("Avatar update error: " . $e->getMessage());
            flash_set('error', 'Failed to save profile image.');
        }

        header('Location: ' . BASE_URL . '/admin/profile.php');
        exit;
    }

    if ($action === 'remove_avatar') {
        try {
            $oldStmt = $pdo->prepare("SELECT avatar FROM admins WHERE id = :id LIMIT 1");
            $oldStmt->execute([':id' => $adminId]);
            $oldAvatar = $oldStmt->fetchColumn();
            if ($oldAvatar && str_starts_with($oldAvatar, 'uploads/avatars/')) {
                $oldFullPath = __DIR__ . '/../' . $oldAvatar;
                if (is_file($oldFullPath)) {
                    @unlink($oldFullPath);
                }
            }

            $upd = $pdo->prepare("UPDATE admins SET avatar = NULL WHERE id = :id");
            $upd->execute([':id' => $adminId]);

            $_SESSION[SESSION_ADMIN_KEY]['avatar'] = null;
            flash_set('success', 'Profile image reverted to default.');
        } catch (Exception $e) {
            error_log("Avatar remove error: " . $e->getMessage());
            flash_set('error', 'Failed to remove profile image.');
        }

        header('Location: ' . BASE_URL . '/admin/profile.php');
        exit;
    }

    if ($action === 'change_password') {
        $currentPass = $_POST['current_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';

        if ($currentPass === '' || $newPass === '' || $confirmPass === '') {
            flash_set('error', 'All password fields are required.');
            header('Location: ' . BASE_URL . '/admin/profile.php');
            exit;
        }

        if (strlen($newPass) < 8) {
            flash_set('error', 'New password must be at least 8 characters long.');
            header('Location: ' . BASE_URL . '/admin/profile.php');
            exit;
        }

        if ($newPass !== $confirmPass) {
            flash_set('error', 'New password and confirmation do not match.');
            header('Location: ' . BASE_URL . '/admin/profile.php');
            exit;
        }

        try {
            $stmt = $pdo->prepare("SELECT password_hash FROM admins WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $adminId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row || !password_verify($currentPass, $row['password_hash'])) {
                flash_set('error', 'The current password you entered is incorrect.');
                header('Location: ' . BASE_URL . '/admin/profile.php');
                exit;
            }

            $newHash = password_hash($newPass, PASSWORD_DEFAULT);
            $upd = $pdo->prepare("UPDATE admins SET password_hash = :hash WHERE id = :id");
            $upd->execute([':hash' => $newHash, ':id' => $adminId]);

            flash_set('success', 'Your password has been changed successfully.');
        } catch (Exception $e) {
            error_log("Password change error: " . $e->getMessage());
            flash_set('error', 'Failed to change password.');
        }

        header('Location: ' . BASE_URL . '/admin/profile.php');
        exit;
    }
}

// Fetch live admin record
$adminData = [];
try {
    $stmt = $pdo->prepare("SELECT id, name, email, role, status, avatar, last_login, created_at FROM admins WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $adminId]);
    $adminData = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
} catch (Exception $e) {
    error_log("Failed to fetch admin profile: " . $e->getMessage());
}

$hasCustomAvatar = !empty($adminData['avatar']);
$profileAvatarUrl = $hasCustomAvatar
    ? BASE_URL . '/' . ltrim($adminData['avatar'], '/')
    : null;

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>My Profile</h1>
                            <i class="fa-regular fa-user title-icon"></i>
                        </div>
                        <p class="header-subtitle" style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">
                            Manage your administrator account details and security credentials.
                        </p>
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

            <div style="display: grid; grid-template-columns: 320px 1fr; gap: 24px; align-items: start;">
                <!-- Profile Overview Card -->
                <div style="background: #fff; border-radius: 14px; border: 1px solid var(--border-color); box-shadow: 0 4px 16px rgba(0,0,0,0.02); overflow: hidden; padding: 28px 24px; text-align: center;">
                    <div style="position: relative; width: 104px; height: 104px; margin: 0 auto 14px;">
                        <?php if ($profileAvatarUrl): ?>
                            <img id="profileAvatarPreview" src="<?php echo e($profileAvatarUrl); ?>" alt="<?php echo e($adminData['name'] ?? 'Admin'); ?>" style="width: 104px; height: 104px; border-radius: 50%; object-fit: cover; border: 3px solid #eff6ff; box-shadow: 0 4px 12px rgba(0,43,127,0.12);" onerror="this.style.display='none'; document.getElementById('profileAvatarInitialsFallback').style.display='flex';">
                            <div id="profileAvatarInitialsFallback" style="display: none; width: 104px; height: 104px; border-radius: 50%; background: #eff6ff; color: #002b7f; border: 3px solid #bfdbfe; align-items: center; justify-content: center; font-size: 2.3rem; box-shadow: 0 4px 12px rgba(0,43,127,0.08); box-sizing: border-box;">
                                <i class="fa-solid fa-user"></i>
                            </div>
                        <?php else: ?>
                            <img id="profileAvatarPreview" src="" alt="<?php echo e($adminData['name'] ?? 'Admin'); ?>" style="display: none; width: 104px; height: 104px; border-radius: 50%; object-fit: cover; border: 3px solid #eff6ff; box-shadow: 0 4px 12px rgba(0,43,127,0.12);">
                            <div id="profileAvatarInitialsFallback" style="display: flex; width: 104px; height: 104px; border-radius: 50%; background: #eff6ff; color: #002b7f; border: 3px solid #bfdbfe; align-items: center; justify-content: center; font-size: 2.3rem; box-shadow: 0 4px 12px rgba(0,43,127,0.08); box-sizing: border-box;">
                                <i class="fa-solid fa-user"></i>
                            </div>
                        <?php endif; ?>
                        <button type="button" onclick="document.getElementById('avatarFileInput').click()" title="Change Profile Photo" style="position: absolute; bottom: 0; right: 0; width: 32px; height: 32px; border-radius: 50%; background: #2563eb; color: #fff; border: 2px solid #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 8px rgba(37,99,235,0.35); transition: transform 0.2s;">
                            <i class="fa-solid fa-camera" style="font-size: 0.8rem;"></i>
                        </button>
                    </div>

                    <form id="avatarUploadForm" method="POST" action="<?php echo BASE_URL; ?>/admin/profile.php" enctype="multipart/form-data" style="margin-bottom: 16px;">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="update_avatar">
                        <input type="file" id="avatarFileInput" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" style="display: none;">
                        <div style="display: flex; justify-content: center; gap: 8px; flex-wrap: wrap;">
                            <button type="button" onclick="document.getElementById('avatarFileInput').click()" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; font-size: 0.78rem; font-weight: 600; color: #1d4ed8; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; cursor: pointer;">
                                <i class="fa-solid fa-upload"></i> <?php echo $hasCustomAvatar ? 'Change Photo' : 'Upload Photo'; ?>
                            </button>
                            <?php if ($hasCustomAvatar): ?>
                                <button type="button" onclick="if(confirm('Remove your profile photo?')) document.getElementById('removeAvatarForm').submit();" style="display: inline-flex; align-items: center; gap: 5px; padding: 6px 10px; font-size: 0.78rem; font-weight: 600; color: #dc2626; background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; cursor: pointer;">
                                    <i class="fa-regular fa-trash-can"></i> Remove
                                </button>
                            <?php endif; ?>
                        </div>
                    </form>

                    <?php if ($hasCustomAvatar): ?>
                        <form id="removeAvatarForm" method="POST" action="<?php echo BASE_URL; ?>/admin/profile.php" style="display: none;">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="remove_avatar">
                        </form>
                    <?php endif; ?>

                    <h2 style="margin: 0 0 4px; font-size: 1.15rem; font-weight: 700; color: #0f172a;">
                        <?php echo e($adminData['name'] ?? $currentAdmin['name'] ?? 'Administrator'); ?>
                    </h2>
                    <p style="margin: 0 0 14px; font-size: 0.85rem; color: #64748b;">
                        <?php echo e($adminData['email'] ?? $currentAdmin['email'] ?? ''); ?>
                    </p>

                    <div style="display: inline-flex; align-items: center; gap: 6px; padding: 5px 12px; border-radius: 999px; background: #eff6ff; color: #1d4ed8; font-size: 0.78rem; font-weight: 600;">
                        <i class="fa-solid fa-shield-halved"></i>
                        <?php echo e($adminData['role'] ?? $currentAdmin['role'] ?? 'Super Admin'); ?>
                    </div>

                    <div style="margin-top: 24px; padding-top: 18px; border-top: 1px solid #f1f5f9; text-align: left; display: flex; flex-direction: column; gap: 10px; font-size: 0.82rem;">
                        <div style="display: flex; justify-content: space-between; color: #475569;">
                            <span>Account Status</span>
                            <span style="color: #15803d; font-weight: 600; text-transform: capitalize;">
                                <?php echo e($adminData['status'] ?? 'active'); ?>
                            </span>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: #475569;">
                            <span>Last Sign In</span>
                            <span style="font-weight: 600; color: #0f172a;">
                                <?php echo !empty($adminData['last_login']) ? date('d M Y, h:i A', strtotime($adminData['last_login'])) : 'Just now'; ?>
                            </span>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: #475569;">
                            <span>Member Since</span>
                            <span style="font-weight: 600; color: #0f172a;">
                                <?php echo !empty($adminData['created_at']) ? date('d M Y', strtotime($adminData['created_at'])) : '-'; ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Edit Forms -->
                <div style="display: flex; flex-direction: column; gap: 24px;">
                    <!-- Account Information Form -->
                    <div style="background: #fff; border-radius: 14px; border: 1px solid var(--border-color); box-shadow: 0 4px 16px rgba(0,0,0,0.02); overflow: hidden;">
                        <div style="padding: 18px 24px; border-bottom: 1px solid var(--border-color); background: #fafbfc;">
                            <h3 style="margin: 0 0 4px; font-size: 1.05rem; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                                <i class="fa-regular fa-id-card" style="color: #2563eb;"></i> Account Information
                            </h3>
                            <p style="margin: 0; font-size: 0.84rem; color: #64748b;">Update your display name and login email address.</p>
                        </div>

                        <form method="POST" action="<?php echo BASE_URL; ?>/admin/profile.php" style="padding: 24px;">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="update_profile">

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <div>
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Full Name</label>
                                    <input type="text" name="name" value="<?php echo e($adminData['name'] ?? $currentAdmin['name'] ?? ''); ?>" required style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; color: #0f172a; box-sizing: border-box;">
                                </div>
                                <div>
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Email Address</label>
                                    <input type="email" name="email" value="<?php echo e($adminData['email'] ?? $currentAdmin['email'] ?? ''); ?>" required style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; color: #0f172a; box-sizing: border-box;">
                                </div>
                            </div>

                            <div style="display: flex; justify-content: flex-end;">
                                <button type="submit" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; font-weight: 600; font-size: 0.88rem; border-radius: 8px; border: none; background: #2563eb; color: #fff; cursor: pointer; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);">
                                    <i class="fa-solid fa-check"></i> Save Changes
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Change Password Form -->
                    <div style="background: #fff; border-radius: 14px; border: 1px solid var(--border-color); box-shadow: 0 4px 16px rgba(0,0,0,0.02); overflow: hidden;">
                        <div style="padding: 18px 24px; border-bottom: 1px solid var(--border-color); background: #fafbfc;">
                            <h3 style="margin: 0 0 4px; font-size: 1.05rem; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-lock" style="color: #2563eb;"></i> Change Password
                            </h3>
                            <p style="margin: 0; font-size: 0.84rem; color: #64748b;">Ensure your account uses a strong password (minimum 8 characters).</p>
                        </div>

                        <form method="POST" action="<?php echo BASE_URL; ?>/admin/profile.php" style="padding: 24px;">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="change_password">

                            <div style="margin-bottom: 18px;">
                                <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Current Password</label>
                                <input type="password" name="current_password" required autocomplete="current-password" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; color: #0f172a; box-sizing: border-box;">
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <div>
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">New Password</label>
                                    <input type="password" name="new_password" required minlength="8" autocomplete="new-password" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; color: #0f172a; box-sizing: border-box;">
                                </div>
                                <div>
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Confirm New Password</label>
                                    <input type="password" name="confirm_password" required minlength="8" autocomplete="new-password" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; color: #0f172a; box-sizing: border-box;">
                                </div>
                            </div>

                            <div style="display: flex; justify-content: flex-end;">
                                <button type="submit" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; font-weight: 600; font-size: 0.88rem; border-radius: 8px; border: none; background: #0f172a; color: #fff; cursor: pointer;">
                                    <i class="fa-solid fa-key"></i> Update Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <script>
                document.getElementById('avatarFileInput')?.addEventListener('change', function () {
                    const file = this.files && this.files[0];
                    if (!file) return;

                    if (file.size > 10 * 1024 * 1024) {
                        alert('Image file size must be less than 10MB.');
                        this.value = '';
                        return;
                    }

                    const preview = document.getElementById('profileAvatarPreview');
                    const fallback = document.getElementById('profileAvatarInitialsFallback');
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        if (preview && e.target?.result) {
                            preview.src = e.target.result;
                            preview.style.display = 'block';
                        }
                        if (fallback) {
                            fallback.style.display = 'none';
                        }
                        document.getElementById('avatarUploadForm')?.submit();
                    };
                    reader.readAsDataURL(file);
                });
            </script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

