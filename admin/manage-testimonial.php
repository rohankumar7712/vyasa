<?php
// ========================================================
// CREATE / EDIT TESTIMONIAL
// Exact UI matching frontend/admin theme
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
    'author_name' => '',
    'relation'    => 'Parent',
    'designation' => '',
    'quote'       => '',
    'rating'      => 5,
    'is_featured' => 1,
    'sort_order'  => 1,
    'status'      => 'published'
];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $found = $stmt->fetch();
    if ($found) {
        $item = $found;
    }
}

$admin_page_title = $id ? "Edit Testimonial" : "Add Testimonial";
$breadcrumb = "Testimonials / " . ($id ? "Edit" : "New");
$active_admin_page = "testimonials";

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 24px;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1><?php echo $id ? 'Edit Testimonial' : 'Add Testimonial'; ?></h1>
                            <i class="fa-regular fa-comment-dots title-icon"></i>
                        </div>
                        <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">Manage parent, alumni, and student testimonials displayed on the homepage.</p>
                    </div>
                    
                    <div style="display: flex; gap: 12px; align-items: center;">
                        <a href="<?php echo BASE_URL; ?>/admin/testimonials.php" class="btn btn-outline" style="text-decoration: none; height: 40px; display: inline-flex; align-items: center;">Cancel</a>
                        <button type="submit" form="testimonialForm" class="btn btn-primary" style="height: 40px; display: inline-flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-check"></i> <?php echo $id ? 'Update Testimonial' : 'Save Testimonial'; ?>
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

            <form id="testimonialForm" method="POST" action="<?php echo BASE_URL; ?>/admin/handlers/testimonial-handler.php" enctype="multipart/form-data" style="margin: 0; width: 100%; box-sizing: border-box;">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="<?php echo $id ? 'update' : 'create'; ?>">
                <input type="hidden" name="id" value="<?php echo e($item['id']); ?>">

                <div class="card" style="display: flex; flex-direction: column; gap: 24px; background: white; padding: 28px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(0,0,0,0.02); max-width: 800px; margin: 0; box-sizing: border-box;">
                    
                    <div class="form-group">
                        <label style="font-weight: 600; color: #1e293b; margin-bottom: 8px; display: block;">Author / Parent Name *</label>
                        <input type="text" name="author_name" value="<?php echo e($item['author_name']); ?>" required placeholder="e.g. Dr. Rajeshwari Sharma" style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; outline: none; box-sizing: border-box;">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label style="font-weight: 600; color: #1e293b; margin-bottom: 8px; display: block;">Category / Relation</label>
                            <select name="relation" style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; background: white; outline: none; box-sizing: border-box;">
                                <option value="Parent" <?php echo ($item['relation'] ?? '') === 'Parent' ? 'selected' : ''; ?>>Parent</option>
                                <option value="Alumni" <?php echo ($item['relation'] ?? '') === 'Alumni' ? 'selected' : ''; ?>>Alumni</option>
                                <option value="Student" <?php echo ($item['relation'] ?? '') === 'Student' ? 'selected' : ''; ?>>Student</option>
                                <option value="Faculty" <?php echo ($item['relation'] ?? '') === 'Faculty' ? 'selected' : ''; ?>>Faculty</option>
                                <option value="Distinguished Guest" <?php echo ($item['relation'] ?? '') === 'Distinguished Guest' ? 'selected' : ''; ?>>Distinguished Guest</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-weight: 600; color: #1e293b; margin-bottom: 8px; display: block;">Role / Subtitle</label>
                            <input type="text" name="designation" value="<?php echo e($item['designation']); ?>" placeholder="e.g. Parent of Grade 10 Student" style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; box-sizing: border-box;">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label style="font-weight: 600; color: #1e293b; margin-bottom: 8px; display: block;">Star Rating (1 - 5)</label>
                            <select name="rating" style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; background: white; outline: none; box-sizing: border-box;">
                                <option value="5" <?php echo (int)($item['rating'] ?? 5) === 5 ? 'selected' : ''; ?>>★★★★★ (5 Stars - Excellent)</option>
                                <option value="4" <?php echo (int)($item['rating'] ?? 5) === 4 ? 'selected' : ''; ?>>★★★★☆ (4 Stars - Very Good)</option>
                                <option value="3" <?php echo (int)($item['rating'] ?? 5) === 3 ? 'selected' : ''; ?>>★★★☆☆ (3 Stars - Good)</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-weight: 600; color: #1e293b; margin-bottom: 8px; display: block;">Status</label>
                            <select name="status" style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; background: white; outline: none; box-sizing: border-box;">
                                <option value="published" <?php echo ($item['status'] ?? '') === 'published' ? 'selected' : ''; ?>>Published</option>
                                <option value="draft" <?php echo ($item['status'] ?? '') === 'draft' ? 'selected' : ''; ?>>Draft</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label style="font-weight: 600; color: #1e293b; margin-bottom: 8px; display: block;">Testimonial Quote / Feedback *</label>
                        <textarea name="quote" required rows="4" placeholder="Enter what the parent or student said about Vyasa..." style="width: 100%; padding: 14px; border: 1px solid #cbd5e1; border-radius: 8px; resize: vertical; min-height: 120px; font-family: inherit; font-size: 0.95rem; line-height: 1.5; outline: none; box-sizing: border-box;"><?php echo e($item['quote']); ?></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; align-items: center; background: #f8fafc; padding: 16px; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <div>
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 0.88rem; font-weight: 600; color: #1e293b; cursor: pointer;">
                                <input type="checkbox" name="is_featured" value="1" <?php echo !empty($item['is_featured']) ? 'checked' : ''; ?> style="width: 16px; height: 16px; cursor: pointer;">
                                <span>Feature on Homepage</span>
                            </label>
                            <span style="display: block; font-size: 0.74rem; color: #64748b; margin-top: 3px;">
                                Displays in the featured testimonials carousel.
                            </span>
                        </div>
                        <div>
                            <label style="font-weight: 600; color: #1e293b; margin-bottom: 4px; display: block; font-size: 0.84rem;">Display Order</label>
                            <input type="number" name="sort_order" value="<?php echo e($item['sort_order'] ?? 1); ?>" min="0" max="999" style="width: 100%; height: 38px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.9rem; box-sizing: border-box;">
                        </div>
                    </div>

                    <div>
                        <label style="font-weight: 600; color: #1e293b; margin-bottom: 6px; display: block; font-size: 0.85rem;">Author Photo (Optional)</label>
                        <input type="file" name="photo" accept="image/*" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; box-sizing: border-box;">
                    </div>

                </div>
            </form>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
