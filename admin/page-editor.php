<?php
// ========================================================
// ADMIN VISUAL SECTION PAGE EDITOR (CENTRAL JSON SCHEMA POWERED)
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/../core/validator.php';
require_once __DIR__ . '/includes/auth-guard.php';
require_once __DIR__ . '/includes/schema-renderer.php';

// Load all page schemas from single central JSON file: config/page_schemas.json
$allSchemas = get_all_page_schemas();

$pageSlug  = sanitize_text($_GET['page'] ?? 'home');
if ($pageSlug === 'acedemics') {
    $pageSlug = 'academics';
}
$pageData  = $allSchemas[$pageSlug] ?? null;

// If the requested slug is not found in schemas, fallback to home or first page
if (!$pageData) {
    if (isset($allSchemas['home'])) {
        $pageSlug = 'home';
        $pageData = $allSchemas['home'];
    } elseif (!empty($allSchemas)) {
        $pageSlug = array_key_first($allSchemas);
        $pageData = $allSchemas[$pageSlug];
    } else {
        $pageData = ['page_title' => ucfirst($pageSlug) . ' Page', 'sections' => []];
    }
}

$rawTitle  = $pageData['page_title'] ?? (ucfirst(str_replace('-', ' ', $pageSlug)) . ' Page');
$pageTitle = preg_replace('/(\s*[-–—:]*\s*Section Editor)+/i', '', $rawTitle);
$pageTitle = trim($pageTitle);
if (empty($pageTitle)) {
    $pageTitle = ucfirst(str_replace('-', ' ', $pageSlug)) . ' Page';
}
$schema    = $pageData['sections'] ?? [];

$admin_page_title  = $pageTitle . " - Section Editor";
$breadcrumb        = "Pages / " . htmlspecialchars($pageTitle);
$active_admin_page = "pages";

// Load existing saved section data from database for the current page slug
$savedSections = get_page_sections($pageSlug);

// Fetch page metadata (name, route/url, status, file, modified_by, updated_at) from pages table
$pdo = get_db_connection();
$pageRecord = [];
try {
    $pStmt = $pdo->prepare("SELECT id, slug, name, route, file, status, modified_by, updated_at FROM pages WHERE slug = :slug LIMIT 1");
    $pStmt->execute([':slug' => $pageSlug]);
    $pageRecord = $pStmt->fetch(PDO::FETCH_ASSOC) ?: [];
} catch (Exception $e) {
    error_log("Failed to fetch page metadata: " . $e->getMessage());
}

$currentPageName   = !empty($pageRecord['name']) ? $pageRecord['name'] : $pageTitle;
$currentPageRoute  = !empty($pageRecord['route']) ? $pageRecord['route'] : ($pageSlug === 'home' ? '/' : '/' . ltrim($pageSlug, '/') . '.php');
$currentPageStatus = $pageRecord['status'] ?? 'published';

// Determine the live view URL for this page
$livePageUrl = !empty($pageRecord['file'])
    ? BASE_URL . '/' . ltrim($pageRecord['file'], '/')
    : ($pageSlug === 'home' ? BASE_URL . '/index.php' : BASE_URL . '/' . ltrim($pageSlug, '/') . '.php');

require_once __DIR__ . '/includes/admin-header.php';
?>

<style>
    .page-editor-layout {
        display: flex;
        gap: 24px;
        align-items: flex-start;
        width: 100%;
        box-sizing: border-box;
        margin: 24px 0 40px 0;
    }
    .page-editor-main {
        flex: 1;
        min-width: 0;
    }
    .page-editor-sidebar {
        width: 330px;
        min-width: 330px;
        position: sticky;
        top: 24px;
        align-self: flex-start;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .publish-panel-card {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        overflow: hidden;
    }
    .publish-panel-header {
        padding: 16px 20px;
        background: #fafbfc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .publish-panel-header h3 {
        margin: 0;
        font-size: 0.98rem;
        font-weight: 700;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .publish-panel-body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .publish-field-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .publish-input,
    .publish-select {
        width: 100%;
        height: 40px;
        padding: 0 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 0.86rem;
        color: #0f172a;
        background: #ffffff;
        box-sizing: border-box;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .publish-input:focus,
    .publish-select:focus {
        border-color: #002b7f;
        box-shadow: 0 0 0 3px rgba(0, 43, 127, 0.08);
    }
    .publish-panel-footer {
        padding: 16px 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    @media (max-width: 1100px) {
        .page-editor-layout {
            flex-direction: column;
        }
        .page-editor-sidebar {
            width: 100%;
            min-width: 0;
            position: static;
            order: -1;
        }
    }
</style>

                <div class="header-bottom-row" style="display: flex; align-items: center; justify-content: space-between; gap: 24px; flex-wrap: wrap; margin-top: 18px;">
                    <div class="header-left" style="flex: 1; min-width: 280px;">
                        <div class="title-with-icon" style="display: flex; align-items: center; gap: 10px;">
                            <h1 style="margin: 0; font-size: 1.65rem; font-weight: 700; color: #0f172a;"><?php echo e($currentPageName); ?></h1>
                            <span style="font-size: 0.82rem; font-weight: 600; color: #002b7f; background: #e0e7ff; padding: 4px 10px; border-radius: 6px; letter-spacing: 0.5px; text-transform: uppercase;">
                                Section Editor
                            </span>
                        </div>
                        <p class="header-subtitle" style="color: var(--text-muted); font-size: 0.9rem; margin: 6px 0 0 0;">
                            Schema-driven visual section editor for <?php echo e($currentPageName); ?>. Customize copy, media, cards, and buttons.
                        </p>
                    </div>
                    
                    <div class="header-actions" style="display: flex; gap: 12px; align-items: center; flex-shrink: 0;">
                        <a href="<?php echo BASE_URL; ?>/admin/pages.php" class="btn btn-outline" style="text-decoration: none; white-space: nowrap; display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; font-size: 0.88rem; font-weight: 600; border-radius: 8px;">
                            <i class="fa-solid fa-arrow-left"></i> Back to Pages
                        </a>
                        <a href="<?php echo e($livePageUrl); ?>" target="_blank" class="btn btn-outline" style="text-decoration: none; white-space: nowrap; display: inline-flex; align-items: center; gap: 8px; padding: 9px 18px; font-size: 0.88rem; font-weight: 600; border-radius: 8px;">
                            <i class="fa-regular fa-eye"></i> View Live Page
                        </a>
                    </div>
                </div>
            </header>

            <?php if ($successMsg = flash_get('success')): ?>
                <div class="flash-toast flash-success" style="margin: 16px 0 0 0;">
                    <div><i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i> <?php echo e($successMsg); ?></div>
                    <button onclick="this.parentElement.remove()" style="background: none; border: none; cursor: pointer;">&times;</button>
                </div>
            <?php endif; ?>

            <?php if ($errorMsg = flash_get('error')): ?>
                <div class="flash-toast flash-error" style="margin: 16px 0 0 0;">
                    <div><i class="fa-solid fa-circle-exclamation" style="margin-right: 8px;"></i> <?php echo e($errorMsg); ?></div>
                    <button onclick="this.parentElement.remove()" style="background: none; border: none; cursor: pointer;">&times;</button>
                </div>
            <?php endif; ?>

            <form id="pageEditorForm" action="<?php echo BASE_URL; ?>/admin/handlers/save-page-sections.php" method="POST" enctype="multipart/form-data" style="width: 100%; box-sizing: border-box;">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="page_slug" value="<?php echo e($pageSlug); ?>">

                <div class="page-editor-layout">
                    <!-- LEFT COLUMN: Editor Form -->
                    <div class="page-editor-main">
                        <?php render_schema_form($schema, $savedSections, $pageSlug); ?>
                    </div>

                    <!-- RIGHT COLUMN (STICKY): Page Metadata & Publish Controls -->
                    <aside class="page-editor-sidebar">
                        <div class="publish-panel-card">
                            <div class="publish-panel-header">
                                <h3><i class="fa-solid fa-sliders" style="color: #002b7f;"></i> Page Settings</h3>
                                <span id="editorStatusPill" style="font-size: 0.72rem; font-weight: 700; padding: 3px 9px; border-radius: 999px; <?php echo $currentPageStatus === 'published' ? 'background: #dcfce7; color: #15803d;' : 'background: #f1f5f9; color: #475569;'; ?>">
                                    <?php echo $currentPageStatus === 'published' ? 'Published' : 'Draft'; ?>
                                </span>
                            </div>

                            <div class="publish-panel-body">
                                <!-- Page Name -->
                                <div>
                                    <label for="pageNameInput" class="publish-field-label">Page Name</label>
                                    <input type="text" id="pageNameInput" name="page_name" class="publish-input" value="<?php echo e($currentPageName); ?>" required placeholder="e.g. Home">
                                </div>

                                <!-- Page URL / Route -->
                                <div>
                                    <label for="pageRouteInput" class="publish-field-label">URL</label>
                                    <input type="text" id="pageRouteInput" name="page_route" class="publish-input" value="<?php echo e($currentPageRoute); ?>" required placeholder="e.g. /about-us.php" style="font-family: monospace; font-size: 0.82rem;">
                                    <div style="margin-top: 6px; font-size: 0.75rem; color: #64748b; display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                        <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo e($livePageUrl); ?>">
                                            File: <code><?php echo e($pageRecord['file'] ?? ($pageSlug === 'home' ? 'index.php' : $pageSlug . '.php')); ?></code>
                                        </span>
                                        <a href="<?php echo e($livePageUrl); ?>" target="_blank" style="color: #002b7f; font-weight: 600; text-decoration: none; white-space: nowrap;">
                                            Open <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px;"></i>
                                        </a>
                                    </div>
                                </div>

                                <!-- Draft / Published Dropdown -->
                                <div>
                                    <label for="pageStatusSelect" class="publish-field-label">Status</label>
                                    <select id="pageStatusSelect" name="page_status" class="publish-select" onchange="updateStatusPill(this.value)">
                                        <option value="published" <?php echo $currentPageStatus === 'published' ? 'selected' : ''; ?>>Published</option>
                                        <option value="draft" <?php echo $currentPageStatus === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                    </select>
                                </div>

                                <?php if (!empty($pageRecord['updated_at'])): ?>
                                    <div style="padding-top: 10px; border-top: 1px solid #f1f5f9; font-size: 0.76rem; color: #64748b; display: flex; flex-direction: column; gap: 4px;">
                                        <div><i class="fa-regular fa-clock" style="margin-right: 5px;"></i> Last updated: <strong><?php echo date('d M Y, h:i A', strtotime($pageRecord['updated_at'])); ?></strong></div>
                                        <?php if (!empty($pageRecord['modified_by'])): ?>
                                            <div><i class="fa-regular fa-user" style="margin-right: 5px;"></i> By: <strong><?php echo e($pageRecord['modified_by']); ?></strong></div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="publish-panel-footer">
                                <?php if (admin_can('pages', 'edit')): ?>
                                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 11px 18px; font-size: 0.92rem; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; gap: 8px; border-radius: 8px; cursor: pointer;">
                                        <i class="fa-solid fa-check"></i> Save Changes
                                    </button>
                                <?php else: ?>
                                    <div style="padding: 10px 12px; border-radius: 8px; background: #f8fafc; border: 1px solid #cbd5e1; color: #64748b; font-size: 0.82rem; font-weight: 600; text-align: center;">
                                        <i class="fa-solid fa-lock" style="margin-right: 6px;"></i> View-Only Access (Edit disabled)
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </aside>
                </div>
            </form>

            <script>
                function updateStatusPill(val) {
                    const pill = document.getElementById('editorStatusPill');
                    if (!pill) return;
                    if (val === 'published') {
                        pill.textContent = 'Published';
                        pill.style.background = '#dcfce7';
                        pill.style.color = '#15803d';
                    } else {
                        pill.textContent = 'Draft';
                        pill.style.background = '#f1f5f9';
                        pill.style.color = '#475569';
                    }
                }
            </script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
