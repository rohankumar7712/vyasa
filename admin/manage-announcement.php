<?php
// ========================================================
// CREATE / EDIT ANNOUNCEMENT
// Exact UI from frontend/admin/create-announcement.html
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/includes/auth-guard.php';

$pdo = get_db_connection();
$id = !empty($_GET['id']) ? (int)$_GET['id'] : null;

$item = [
    'id'          => '',
    'title'       => '',
    'description' => '',
    'category'    => 'General',
    'display_type'=> 'circular',
    'button_text' => '',
    'button_url'  => '',
    'priority'    => 1,
    'file_path'   => '',
    'status'      => 'published'
];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM announcements WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $found = $stmt->fetch();
    if ($found) {
        $item = $found;
    }
}

$admin_page_title = $id ? "Edit Announcement" : "Create Announcement";
$breadcrumb = "Announcements / " . ($id ? "Edit" : "Create");
$active_admin_page = "announcements";

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 24px;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1><?php echo $id ? 'Edit Announcement' : 'Create Announcement'; ?></h1>
                            <i class="fa-solid fa-pen-nib title-icon"></i>
                        </div>
                        <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">Publish official circulars and notices across the website.</p>
                    </div>
                    
                    <div style="display: flex; gap: 12px; align-items: center;">
                        <a href="<?php echo BASE_URL; ?>/admin/announcements.php" class="btn btn-outline" style="text-decoration: none; height: 40px; display: inline-flex; align-items: center;">Cancel</a>
                        <button type="submit" form="announcementForm" class="btn btn-primary" style="height: 40px; display: inline-flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-paper-plane"></i> <?php echo $id ? 'Update Announcement' : 'Publish Announcement'; ?>
                        </button>
                    </div>
                </div>
            </header>

            <?php if ($errorMsg = flash_get('error')): ?>
                <div class="flash-toast flash-error">
                    <div><i class="fa-solid fa-circle-exclamation" style="margin-right: 8px;"></i> <?php echo e($errorMsg); ?></div>
                    <button onclick="this.parentElement.remove()" style="background: none; border: none; cursor: pointer;">&times;</button>
                </div>
            <?php endif; ?>

            <!-- Editor Layout -->
            <form id="announcementForm" method="POST" action="<?php echo BASE_URL; ?>/admin/handlers/announcement-handler.php" enctype="multipart/form-data" style="margin: 0; width: 100%; box-sizing: border-box;">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="<?php echo $id ? 'update' : 'create'; ?>">
                <?php if ($id): ?>
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                <?php endif; ?>

                <div class="card" style="display: flex; flex-direction: column; gap: 24px; background: white; padding: 28px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(0,0,0,0.02); max-width: 800px; margin: 0; box-sizing: border-box;">
                    
                    <!-- Title -->
                    <div class="form-group">
                        <label style="font-weight: 600; color: #1e293b; margin-bottom: 8px; display: block;">Announcement Title <span style="color: #ef4444;">*</span></label>
                        <input type="text" name="title" value="<?php echo e($item['title']); ?>" required placeholder="e.g. Admissions Open for Academic Year 2026-27" style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 1rem; outline: none; box-sizing: border-box;">
                    </div>

                    <!-- Category & Status -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label style="font-weight: 600; color: #1e293b; margin-bottom: 8px; display: block;">Category</label>
                            <select name="category" style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; background: white; outline: none; box-sizing: border-box;">
                                <option value="All" <?php echo ($item['category'] ?? '') === 'All' ? 'selected' : ''; ?>>All Portals / General</option>
                                <option value="CBSE" <?php echo ($item['category'] ?? '') === 'CBSE' ? 'selected' : ''; ?>>CBSE Board</option>
                                <option value="Cambridge" <?php echo ($item['category'] ?? '') === 'Cambridge' ? 'selected' : ''; ?>>Cambridge International</option>
                                <option value="PU College" <?php echo ($item['category'] ?? '') === 'PU College' ? 'selected' : ''; ?>>PU College</option>
                                <option value="Events" <?php echo ($item['category'] ?? '') === 'Events' ? 'selected' : ''; ?>>Events & Sports</option>
                                <option value="General" <?php echo ($item['category'] ?? '') === 'General' ? 'selected' : ''; ?>>General Notice</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-weight: 600; color: #1e293b; margin-bottom: 8px; display: block;">Publishing Status</label>
                            <select name="status" style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; background: white; outline: none; box-sizing: border-box;">
                                <option value="published" <?php echo ($item['status'] ?? '') === 'published' ? 'selected' : ''; ?>>Published (Live on Website)</option>
                                <option value="draft" <?php echo ($item['status'] ?? '') === 'draft' ? 'selected' : ''; ?>>Draft (Hidden)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Description / Summary -->
                    <div class="form-group">
                        <label style="font-weight: 600; color: #1e293b; margin-bottom: 8px; display: block;">Short Summary / Card Description</label>
                        <textarea name="description" rows="2" placeholder="Brief summary displayed on the card..." style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; resize: vertical; min-height: 70px; font-family: inherit; font-size: 0.95rem; line-height: 1.5; outline: none; box-sizing: border-box;"><?php echo e($item['description'] ?? ''); ?></textarea>
                    </div>

                    <!-- Full Details -->
                    <div class="form-group">
                        <label style="font-weight: 600; color: #1e293b; margin-bottom: 8px; display: block;">Full Announcement Details / Detailed Notice <span style="font-weight: 400; color: #0284c7;">(Shown when visitor clicks "Read Full Announcement")</span></label>
                        <textarea name="full_details" rows="6" placeholder="Enter comprehensive notice instructions, eligibility, schedule breakdown, or guidelines..." style="width: 100%; padding: 14px; border: 1px solid #cbd5e1; border-radius: 8px; resize: vertical; min-height: 130px; font-family: inherit; font-size: 0.95rem; line-height: 1.5; outline: none; box-sizing: border-box;"><?php echo e($item['full_details'] ?? ''); ?></textarea>
                    </div>

                    <!-- Display Type & Priority -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label style="font-weight: 600; color: #1e293b; margin-bottom: 8px; display: block;">Display Format</label>
                            <select name="display_type" style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; background: white; outline: none; box-sizing: border-box;">
                                <option value="circular" <?php echo ($item['display_type'] ?? '') === 'circular' ? 'selected' : ''; ?>>Circular</option>
                                <option value="floating" <?php echo ($item['display_type'] ?? '') === 'floating' ? 'selected' : ''; ?>>Floating Badge</option>
                                <option value="banner" <?php echo ($item['display_type'] ?? '') === 'banner' ? 'selected' : ''; ?>>Banner</option>
                                <option value="popup" <?php echo ($item['display_type'] ?? '') === 'popup' ? 'selected' : ''; ?>>Popup</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-weight: 600; color: #1e293b; margin-bottom: 8px; display: block;">Priority (1 = Highest)</label>
                            <input type="number" name="priority" value="<?php echo e($item['priority'] ?? 1); ?>" min="1" max="99" style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; box-sizing: border-box;">
                        </div>
                    </div>

                    <!-- Button Text & URL -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label style="font-weight: 600; color: #1e293b; margin-bottom: 8px; display: block;">Action Button Text (Optional)</label>
                            <input type="text" name="button_text" value="<?php echo e($item['button_text'] ?? ''); ?>" placeholder="e.g. Apply Online" style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; box-sizing: border-box;">
                        </div>
                        <div>
                            <label style="font-weight: 600; color: #1e293b; margin-bottom: 8px; display: block;">Button Link URL (Optional)</label>
                            <input type="text" name="button_url" value="<?php echo e($item['button_url'] ?? ''); ?>" placeholder="e.g. admissions.php" style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; box-sizing: border-box;">
                        </div>
                    </div>

                    <!-- PDF / File Upload -->
                    <div class="form-group">
                        <label style="font-weight: 600; color: #1e293b; margin-bottom: 8px; display: block;">PDF / Document Attachment <span style="font-weight: 400; color: #64748b;">(Optional)</span></label>
                        <input type="file" name="circular_file" accept=".pdf,.doc,.docx" style="padding: 10px; border: 1px dashed #cbd5e1; border-radius: 8px; width: 100%; background: #f8fafc; box-sizing: border-box;">
                        <?php if (!empty($item['file_path'])): ?>
                            <div style="margin-top: 8px; font-size: 13px; color: #166534;">
                                <i class="fa-solid fa-paperclip"></i> Current File: <a href="<?php echo BASE_URL . '/' . e($item['file_path']); ?>" target="_blank" style="color: #2563eb;"><?php echo basename($item['file_path']); ?></a>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </form>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
