<?php
// ========================================================
// ADMIN ROLES & STAFF ACCESS MANAGEMENT
// Full MySQL database-backed role matrix & staff account management
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/includes/auth-guard.php';

$admin_page_title = "Role & Access Management";
$breadcrumb = "Role & Access Management";
$active_admin_page = "roles";

$pdo = get_db_connection();

// 1. Fetch all defined roles from database
$rolesStmt = $pdo->query("SELECT * FROM roles ORDER BY id ASC");
$roles = $rolesStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

// 2. Fetch all admin staff users with assigned role info
$adminsStmt = $pdo->query("SELECT id, name, email, role, status, last_login, created_at FROM admins ORDER BY created_at DESC");
$admins = $adminsStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

// Calculate user count per role
$userCountByRole = [];
foreach ($admins as $adm) {
    $rName = $adm['role'] ?? 'Unassigned';
    $userCountByRole[$rName] = ($userCountByRole[$rName] ?? 0) + 1;
}

// 3. Determine active tab and selected role for matrix
$activeTab = isset($_GET['tab']) && $_GET['tab'] === 'staff' ? 'staff' : 'matrix';
$selectedRoleId = isset($_GET['role_id']) ? (int)$_GET['role_id'] : ($roles[0]['id'] ?? 1);

// Find active role data
$selectedRole = null;
foreach ($roles as $r) {
    if ((int)$r['id'] === $selectedRoleId) {
        $selectedRole = $r;
        break;
    }
}
if (!$selectedRole && !empty($roles)) {
    $selectedRole = $roles[0];
    $selectedRoleId = (int)$selectedRole['id'];
}

// Parse permissions JSON for the active role
$rolePerms = [];
if (!empty($selectedRole['permissions'])) {
    $rolePerms = json_decode($selectedRole['permissions'], true) ?: [];
}
$isSuperAdminRole = ($selectedRole['role_name'] === 'Super Admin' || !empty($rolePerms['all']));

// Helper to check if a specific action is permitted
function has_perm(string $module, string $action, array $perms, bool $isSuper): bool {
    if ($isSuper) return true;
    return in_array($action, $perms[$module] ?? [], true);
}

// Comprehensive registry of system modules and their valid actions
$matrixModules = [
    'dashboard'     => ['label' => 'Dashboard Overview',         'icon' => 'fa-solid fa-border-all',      'actions' => ['view' => true, 'create' => false, 'edit' => false, 'delete' => false, 'approve' => false, 'export' => true]],
    'pages'         => ['label' => 'Website Pages & Content',    'icon' => 'fa-regular fa-file-lines',     'actions' => ['view' => true, 'create' => true,  'edit' => true,  'delete' => true,  'approve' => true,  'export' => false]],
    'articles'      => ['label' => 'Articles & News Posts',      'icon' => 'fa-regular fa-newspaper',      'actions' => ['view' => true, 'create' => true,  'edit' => true,  'delete' => true,  'approve' => true,  'export' => true]],
    'announcements' => ['label' => 'Announcements & Circulars',  'icon' => 'fa-solid fa-bullhorn',        'actions' => ['view' => true, 'create' => true,  'edit' => true,  'delete' => true,  'approve' => true,  'export' => false]],
    'events'        => ['label' => 'Events & Programs',          'icon' => 'fa-regular fa-calendar-days', 'actions' => ['view' => true, 'create' => true,  'edit' => true,  'delete' => true,  'approve' => false, 'export' => false]],
    'achievements'  => ['label' => 'Achievements & Awards',      'icon' => 'fa-solid fa-award',           'actions' => ['view' => true, 'create' => true,  'edit' => true,  'delete' => true,  'approve' => true,  'export' => false]],
    'testimonials'  => ['label' => 'Parent & Alumni Reviews',    'icon' => 'fa-regular fa-comment-dots',   'actions' => ['view' => true, 'create' => true,  'edit' => true,  'delete' => true,  'approve' => true,  'export' => false]],
    'resources'     => ['label' => 'Newsletters & Downloads',    'icon' => 'fa-solid fa-file-arrow-down', 'actions' => ['view' => true, 'create' => true,  'edit' => true,  'delete' => true,  'approve' => false, 'export' => false]],
    'inquiries'     => ['label' => 'Admissions Inquiries Desk',  'icon' => 'fa-solid fa-envelope-open-text', 'actions' => ['view' => true, 'create' => false, 'edit' => true,  'delete' => true,  'approve' => false, 'export' => true]],
    'campus_visits' => ['label' => 'Campus Visit Bookings',      'icon' => 'fa-regular fa-calendar-check', 'actions' => ['view' => true, 'create' => false, 'edit' => true,  'delete' => true,  'approve' => false, 'export' => true]],
    'careers'       => ['label' => 'Careers & Job Postings',     'icon' => 'fa-solid fa-briefcase',        'actions' => ['view' => true, 'create' => true,  'edit' => true,  'delete' => true,  'approve' => false, 'export' => true]],
    'settings'      => ['label' => 'Configuration Settings',     'icon' => 'fa-solid fa-sliders',          'actions' => ['view' => true, 'create' => false, 'edit' => true,  'delete' => false, 'approve' => false, 'export' => false]],
    'roles'         => ['label' => 'Roles & Staff Access',       'icon' => 'fa-solid fa-user-shield',      'actions' => ['view' => true, 'create' => true,  'edit' => true,  'delete' => true,  'approve' => false, 'export' => false]]
];

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Role & Access Management</h1>
                            <i class="fa-solid fa-user-shield title-icon"></i>
                        </div>
                        <p class="header-subtitle" style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">
                            Define granular permissions matrix, create custom institutional roles, and manage administrator staff credentials.
                        </p>
                    </div>
                    
                    <div class="header-actions" style="display: flex; gap: 12px; align-items: center;">
                        <button type="button" onclick="openNewAdminModal()" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; font-weight: 600; border-radius: 8px; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25); cursor: pointer; border: none; background: #2563eb; color: #fff;">
                            <i class="fa-solid fa-user-plus"></i> Add Admin Account
                        </button>
                        <button type="button" onclick="openNewRoleModal()" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; font-weight: 600; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #334155; cursor: pointer;">
                            <i class="fa-solid fa-plus"></i> Create Custom Role
                        </button>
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

            <!-- Main Roles Container -->
            <div style="width: 100%; margin: 0; box-sizing: border-box;">
                
                <!-- Navigation Tabs Bar -->
                <div class="roles-tabs-nav" style="margin-bottom: 24px; border-bottom: 1px solid var(--border-color); display: flex; gap: 32px; align-items: center;">
                    <button type="button" id="tabBtnMatrix" onclick="switchRolesTab('matrix')" class="tab-btn <?php echo $activeTab === 'matrix' ? 'active' : ''; ?>" style="background: none; border: none; border-bottom: 2px solid <?php echo $activeTab === 'matrix' ? '#2563eb' : 'transparent'; ?>; padding: 12px 4px; font-weight: 600; color: <?php echo $activeTab === 'matrix' ? '#1e40af' : '#64748b'; ?>; cursor: pointer; font-size: 0.96rem; display: inline-flex; align-items: center; gap: 8px; transition: all 0.15s ease;">
                        <i class="fa-solid fa-table-cells-large"></i> Roles & Permissions Matrix
                        <span style="background: #eff6ff; color: #2563eb; font-size: 0.75rem; padding: 2px 8px; border-radius: 12px; font-weight: 700;"><?php echo count($roles); ?> Roles</span>
                    </button>
                    <button type="button" id="tabBtnStaff" onclick="switchRolesTab('staff')" class="tab-btn <?php echo $activeTab === 'staff' ? 'active' : ''; ?>" style="background: none; border: none; border-bottom: 2px solid <?php echo $activeTab === 'staff' ? '#2563eb' : 'transparent'; ?>; padding: 12px 4px; font-weight: 600; color: <?php echo $activeTab === 'staff' ? '#1e40af' : '#64748b'; ?>; cursor: pointer; font-size: 0.96rem; display: inline-flex; align-items: center; gap: 8px; transition: all 0.15s ease;">
                        <i class="fa-solid fa-users"></i> Admin Accounts & Staff
                        <span style="background: #f1f5f9; color: #475569; font-size: 0.75rem; padding: 2px 8px; border-radius: 12px; font-weight: 700;"><?php echo count($admins); ?> Accounts</span>
                    </button>
                </div>

                <!-- ======================================================== -->
                <!-- TAB 1: ROLES & PERMISSIONS MATRIX -->
                <!-- ======================================================== -->
                <div id="tabContentMatrix" style="display: <?php echo $activeTab === 'matrix' ? 'flex' : 'none'; ?>; gap: 24px; align-items: flex-start; width: 100%;">
                    
                    <!-- Left Sidebar: Defined Roles List -->
                    <aside style="width: 310px; min-width: 310px; background: white; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 4px 15px rgba(0,0,0,0.02); overflow: hidden; align-self: flex-start;">
                        <div style="padding: 16px 20px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 0.74rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em;">Defined Roles</span>
                            <span style="font-size: 0.74rem; font-weight: 600; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 10px;"><?php echo count($roles); ?> Total</span>
                        </div>
                        <div style="display: flex; flex-direction: column;">
                            <?php foreach ($roles as $r): 
                                $isThisRoleSelected = ((int)$r['id'] === $selectedRoleId);
                                $isSystem = ($r['role_name'] === 'Super Admin');
                                $userCount = $userCountByRole[$r['role_name']] ?? 0;
                            ?>
                                <a href="<?php echo BASE_URL; ?>/admin/roles.php?tab=matrix&role_id=<?php echo $r['id']; ?>" style="text-decoration: none; padding: 12px 16px; margin: 6px 10px; border-radius: 8px; border: 1px solid <?php echo $isThisRoleSelected ? '#bfdbfe' : '#f1f5f9'; ?>; background: <?php echo $isThisRoleSelected ? '#eff6ff' : '#ffffff'; ?>; display: block; transition: all 0.15s ease;">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 4px;">
                                        <h4 style="margin: 0; font-size: 0.95rem; font-weight: 700; color: <?php echo $isThisRoleSelected ? '#1e40af' : '#0f172a'; ?>;">
                                            <?php echo e($r['role_name']); ?>
                                        </h4>
                                        <?php if ($isSystem): ?>
                                            <span style="background: #dbeafe; color: #1e40af; font-size: 0.7rem; padding: 2px 7px; border-radius: 10px; font-weight: 700;">System</span>
                                        <?php else: ?>
                                            <span style="background: #f1f5f9; color: #475569; font-size: 0.7rem; padding: 2px 7px; border-radius: 10px; font-weight: 600;">Custom</span>
                                        <?php endif; ?>
                                    </div>
                                    <p style="margin: 0 0 8px 0; font-size: 0.8rem; color: #64748b; line-height: 1.4;">
                                        <?php echo e($r['description']); ?>
                                    </p>
                                    <div style="font-size: 0.76rem; color: #94a3b8; display: flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-users" style="color: <?php echo $userCount > 0 ? '#10b981' : '#cbd5e1'; ?>;"></i>
                                        <strong><?php echo $userCount; ?></strong> user<?php echo $userCount === 1 ? '' : 's'; ?> assigned
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </aside>

                    <!-- Right Column: Interactive Permissions Matrix Form -->
                    <div style="flex: 1; min-width: 0;">
                        <form id="permissionsMatrixForm" method="POST" action="<?php echo BASE_URL; ?>/admin/handlers/role-handler.php">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="save_role_permissions">
                            <input type="hidden" name="role_id" value="<?php echo $selectedRole['id']; ?>">

                            <div class="settings-card" style="margin: 0; background: white; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 4px 16px rgba(0,0,0,0.02); overflow: hidden;">
                                
                                <!-- Role Header Toolbar -->
                                <div style="padding: 20px 24px; border-bottom: 1px solid var(--border-color); background: #fafbfc; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
                                    <div>
                                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                                            <h3 style="margin: 0; font-size: 1.25rem; font-weight: 700; color: #0f172a;">
                                                <?php echo e($selectedRole['role_name']); ?>
                                            </h3>
                                            <?php if ($isSuperAdminRole): ?>
                                                <span style="background: #fef3c7; color: #92400e; border: 1px solid #fde68a; padding: 2px 8px; border-radius: 12px; font-size: 0.72rem; font-weight: 700;">
                                                    <i class="fa-solid fa-lock" style="margin-right: 4px;"></i> Core System Role (Unrestricted)
                                                </span>
                                            <?php else: ?>
                                                <span style="background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; padding: 2px 8px; border-radius: 12px; font-size: 0.72rem; font-weight: 600;">
                                                    <i class="fa-solid fa-sliders" style="margin-right: 4px;"></i> Granular Matrix
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <p style="margin: 0; color: #64748b; font-size: 0.85rem;">
                                            <?php echo e($selectedRole['description']); ?>
                                        </p>
                                    </div>

                                    <div style="display: flex; gap: 10px; align-items: center;">
                                        <?php if (!$isSuperAdminRole): ?>
                                            <button type="button" onclick="toggleAllMatrixCheckboxes(true)" class="btn btn-outline" style="padding: 7px 12px; font-size: 0.8rem; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; cursor: pointer;">
                                                <i class="fa-solid fa-check-double"></i> Select All
                                            </button>
                                            <button type="button" onclick="toggleAllMatrixCheckboxes(false)" class="btn btn-outline" style="padding: 7px 12px; font-size: 0.8rem; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; cursor: pointer;">
                                                <i class="fa-regular fa-square"></i> Clear
                                            </button>
                                            <button type="submit" class="btn btn-primary" style="padding: 8px 18px; font-size: 0.86rem; font-weight: 600; border-radius: 6px; background: #2563eb; color: #fff; border: none; cursor: pointer; box-shadow: 0 2px 6px rgba(37, 99, 235, 0.2);">
                                                <i class="fa-solid fa-check"></i> Save Permissions
                                            </button>
                                            
                                            <?php if (($userCountByRole[$selectedRole['role_name']] ?? 0) === 0): ?>
                                                <button type="button" onclick="confirmDeleteRole(<?php echo $selectedRole['id']; ?>, '<?php echo addslashes($selectedRole['role_name']); ?>')" class="btn btn-outline" style="padding: 8px 12px; font-size: 0.86rem; color: #ef4444; border-color: #fca5a5; border-radius: 6px; cursor: pointer;" title="Delete this custom role">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span style="font-size: 0.82rem; color: #64748b; font-style: italic;">
                                                <i class="fa-solid fa-circle-info" style="color: #3b82f6; margin-right: 4px;"></i> All permissions are permanent for Super Admin
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Permissions Matrix Table -->
                                <div style="overflow-x: auto; width: 100%;">
                                    <table style="width: 100%; border-collapse: collapse; text-align: center; font-size: 0.88rem;">
                                        <thead>
                                            <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                                                <th style="padding: 14px 20px; text-align: left; color: #475569; font-weight: 700; font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.05em; width: 280px;">Module Permission</th>
                                                <th style="padding: 14px 10px; color: #475569; font-weight: 700; font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.05em; width: 90px;">View</th>
                                                <th style="padding: 14px 10px; color: #475569; font-weight: 700; font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.05em; width: 90px;">Create</th>
                                                <th style="padding: 14px 10px; color: #475569; font-weight: 700; font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.05em; width: 90px;">Edit</th>
                                                <th style="padding: 14px 10px; color: #475569; font-weight: 700; font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.05em; width: 90px;">Delete</th>
                                                <th style="padding: 14px 10px; color: #475569; font-weight: 700; font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.05em; width: 90px;">Approve</th>
                                                <th style="padding: 14px 10px; color: #475569; font-weight: 700; font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.05em; width: 90px;">Export</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($matrixModules as $modKey => $modInfo): ?>
                                                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s ease;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                                    <td style="padding: 14px 20px; text-align: left; font-weight: 600; color: #1e293b;">
                                                        <div style="display: flex; align-items: center; gap: 10px;">
                                                            <i class="<?php echo $modInfo['icon']; ?>" style="color: #64748b; width: 18px; text-align: center;"></i>
                                                            <span><?php echo e($modInfo['label']); ?></span>
                                                        </div>
                                                    </td>

                                                    <?php foreach (['view', 'create', 'edit', 'delete', 'approve', 'export'] as $action): ?>
                                                        <td style="padding: 12px 10px; vertical-align: middle;">
                                                            <?php if (!empty($modInfo['actions'][$action])): 
                                                                $isChecked = has_perm($modKey, $action, $rolePerms, $isSuperAdminRole);
                                                            ?>
                                                                <input type="checkbox" 
                                                                       class="matrix-perm-checkbox"
                                                                       name="matrix[<?php echo $modKey; ?>][]" 
                                                                       value="<?php echo $action; ?>"
                                                                       <?php echo $isChecked ? 'checked' : ''; ?>
                                                                       <?php echo $isSuperAdminRole ? 'disabled' : ''; ?>
                                                                       style="width: 17px; height: 17px; cursor: <?php echo $isSuperAdminRole ? 'not-allowed' : 'pointer'; ?>; accent-color: #2563eb;">
                                                            <?php else: ?>
                                                                <span style="color: #cbd5e1; font-weight: 600;">&mdash;</span>
                                                            <?php endif; ?>
                                                        </td>
                                                    <?php endforeach; ?>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>

                <!-- ======================================================== -->
                <!-- TAB 2: ADMIN ACCOUNTS & STAFF -->
                <!-- ======================================================== -->
                <div id="tabContentStaff" style="display: <?php echo $activeTab === 'staff' ? 'block' : 'none'; ?>; width: 100%;">
                    <div class="settings-card" style="margin: 0; background: white; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 4px 16px rgba(0,0,0,0.02); overflow: hidden;">
                        
                        <!-- Table Filter Toolbar -->
                        <div style="padding: 16px 20px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; background: #fafbfc;">
                            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                                <div style="position: relative; width: 280px;">
                                    <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.85rem;"></i>
                                    <input type="text" id="adminSearchInput" onkeyup="filterAdminStaffTable()" placeholder="Search staff name or email..." style="width: 100%; padding: 8px 12px 8px 34px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.86rem; box-sizing: border-box;">
                                </div>

                                <select id="adminRoleFilter" onchange="filterAdminStaffTable()" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.86rem; color: #334155; background: white; cursor: pointer;">
                                    <option value="">All Assigned Roles</option>
                                    <?php foreach ($roles as $r): ?>
                                        <option value="<?php echo e($r['role_name']); ?>"><?php echo e($r['role_name']); ?></option>
                                    <?php endforeach; ?>
                                </select>

                                <select id="adminStatusFilter" onchange="filterAdminStaffTable()" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.86rem; color: #334155; background: white; cursor: pointer;">
                                    <option value="">All Statuses</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>

                            <button type="button" onclick="openNewAdminModal()" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; font-size: 0.86rem; font-weight: 600; border-radius: 6px; background: #2563eb; color: #fff; border: none; cursor: pointer;">
                                <i class="fa-solid fa-user-plus"></i> Add Account
                            </button>
                        </div>

                        <!-- Data Table -->
                        <div style="overflow-x: auto; width: 100%;">
                            <table id="adminStaffTable" class="pages-data-table" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.88rem;">
                                <thead>
                                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                                        <th style="padding: 14px 20px; color: #475569; font-weight: 700; font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.05em;">Staff Member</th>
                                        <th style="padding: 14px 16px; color: #475569; font-weight: 700; font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.05em;">Role Assignment</th>
                                        <th style="padding: 14px 16px; color: #475569; font-weight: 700; font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.05em;">Access Status</th>
                                        <th style="padding: 14px 16px; color: #475569; font-weight: 700; font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.05em;">Last Session</th>
                                        <th style="padding: 14px 16px; color: #475569; font-weight: 700; font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.05em;">Created</th>
                                        <th style="padding: 14px 20px; text-align: center; color: #475569; font-weight: 700; font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.05em; width: 110px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($admins as $adm): 
                                        $isSelf = ((int)$adm['id'] === (int)($currentAdmin['id'] ?? 0));
                                        $initial = strtoupper(substr($adm['name'], 0, 1));
                                    ?>
                                        <tr class="staff-row" data-role="<?php echo strtolower(e($adm['role'])); ?>" data-status="<?php echo strtolower(e($adm['status'])); ?>" style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s ease;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                            <td style="padding: 14px 20px;">
                                                <div style="display: flex; align-items: center; gap: 12px;">
                                                    <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #1e40af, #3b82f6); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.88rem; flex-shrink: 0; box-shadow: 0 2px 6px rgba(30, 64, 175, 0.2);">
                                                        <?php echo $initial; ?>
                                                    </div>
                                                    <div>
                                                        <div style="font-weight: 600; color: #0f172a; font-size: 0.9rem;">
                                                            <?php echo e($adm['name']); ?>
                                                            <?php if ($isSelf): ?>
                                                                <span style="font-size: 0.68rem; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; padding: 1px 6px; border-radius: 8px; font-weight: 700; margin-left: 4px;">You</span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div style="font-size: 0.78rem; color: #64748b;"><?php echo e($adm['email']); ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="padding: 14px 16px;">
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 6px; font-size: 0.78rem; font-weight: 700; <?php echo $adm['role'] === 'Super Admin' ? 'background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe;' : 'background: #f1f5f9; color: #334155; border: 1px solid #e2e8f0;'; ?>">
                                                    <i class="fa-solid fa-shield-halved" style="font-size: 0.7rem;"></i>
                                                    <?php echo e($adm['role']); ?>
                                                </span>
                                            </td>
                                            <td style="padding: 14px 16px;">
                                                <?php if ($adm['status'] === 'active'): ?>
                                                    <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; background: #ecfdf5; color: #059669;">
                                                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #10b981;"></span> Active
                                                    </span>
                                                <?php else: ?>
                                                    <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; background: #fef2f2; color: #b91c1c;">
                                                        <span style="width: 6px; height: 6px; border-radius: 50%; background: #ef4444;"></span> Inactive
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="padding: 14px 16px; color: #475569; font-size: 0.82rem;">
                                                <?php echo !empty($adm['last_login']) ? date('d M Y, h:i A', strtotime($adm['last_login'])) : '<span style="color: #94a3b8; font-style: italic;">Never logged in</span>'; ?>
                                            </td>
                                            <td style="padding: 14px 16px; color: #64748b; font-size: 0.82rem;">
                                                <?php echo date('d M Y', strtotime($adm['created_at'])); ?>
                                            </td>
                                            <td style="padding: 14px 20px; text-align: center;">
                                                <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                    <!-- Edit Action Button -->
                                                    <button type="button" 
                                                            onclick='openEditAdminModal(<?php echo json_encode($adm); ?>)' 
                                                            class="action-btn-pill" 
                                                            title="Edit staff details" 
                                                            style="width: 32px; height: 32px; border-radius: 50%; border: 1px solid #cbd5e1; background: #ffffff; color: #002b7f; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;">
                                                        <i class="fa-solid fa-pen-to-square" style="font-size: 0.82rem;"></i>
                                                    </button>

                                                    <!-- Delete Action Button -->
                                                    <?php if (!$isSelf): ?>
                                                        <button type="button" 
                                                                onclick="confirmDeleteAdmin(<?php echo $adm['id']; ?>, '<?php echo addslashes($adm['name']); ?>')" 
                                                                class="action-btn-pill" 
                                                                title="Remove staff account" 
                                                                style="width: 32px; height: 32px; border-radius: 50%; border: 1px solid #fecaca; background: #ffffff; color: #ef4444; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s ease;">
                                                            <i class="fa-regular fa-trash-can" style="font-size: 0.82rem;"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>

            <!-- ======================================================== -->
            <!-- MODAL: ADD NEW ADMIN -->
            <!-- ======================================================== -->
            <div id="addAdminModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 99999; align-items: center; justify-content: center; padding: 20px;">
                <div style="background: white; border-radius: 14px; width: 100%; max-width: 480px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); overflow: hidden; animation: toastSlideIn 0.25s ease;">
                    <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #fafbfc;">
                        <h3 style="margin: 0; font-size: 1.15rem; color: #0f172a; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-user-plus" style="color: #2563eb;"></i> Add Admin Staff Account
                        </h3>
                        <button type="button" onclick="closeModal('addAdminModal')" style="background: none; border: none; font-size: 20px; cursor: pointer; color: #94a3b8;">&times;</button>
                    </div>

                    <form id="addAdminForm" method="POST" action="<?php echo BASE_URL; ?>/admin/handlers/role-handler.php" style="padding: 24px;">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="create_admin">

                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Staff Full Name <span style="color: #ef4444;">*</span></label>
                            <input type="text" id="addAdminName" name="name" required placeholder="e.g. Dr. Ramesh Kumar"
                                   oninput="handleAddAdminNameInput()" onchange="handleAddAdminNameInput()"
                                   style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                        </div>

                        <div style="margin-bottom: 16px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; gap: 8px;">
                                <label for="addAdminEmail" style="font-weight: 600; font-size: 0.85rem; color: #334155;">Official Email Address <span style="color: #ef4444;">*</span></label>
                                <span id="addEmailAutoTag" style="font-size: 0.72rem; font-weight: 600; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; padding: 2px 8px; border-radius: 999px;">
                                    <i class="fa-solid fa-wand-magic-sparkles" style="font-size: 0.68rem;"></i> Auto-Generated
                                </span>
                            </div>
                            <div style="display: flex; gap: 8px; align-items: stretch;">
                                <input type="email" id="addAdminEmail" name="email" required placeholder="name@vyasa.com"
                                       oninput="handleAddAdminEmailManualInput()"
                                       style="flex: 1; min-width: 0; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                                <button type="button" onclick="generateAdminEmail(true)" title="Auto-generate official email from name"
                                        style="padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: #f8fafc; color: #334155; font-size: 0.8rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;">
                                    <i class="fa-solid fa-arrows-rotate" style="color: #2563eb;"></i> Generate
                                </button>
                            </div>
                        </div>

                        <div style="margin-bottom: 16px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; gap: 8px;">
                                <label for="addAdminPassword" style="font-weight: 600; font-size: 0.85rem; color: #334155;">Temporary Password <span style="color: #ef4444;">*</span></label>
                                <span style="font-size: 0.72rem; font-weight: 600; color: #16a34a; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 2px 8px; border-radius: 999px;">
                                    <i class="fa-solid fa-shield-halved" style="font-size: 0.68rem;"></i> Auto-Generated
                                </span>
                            </div>
                            <div style="display: flex; gap: 8px; align-items: stretch;">
                                <div style="position: relative; flex: 1; min-width: 0;">
                                    <input type="text" id="addAdminPassword" name="password" required minlength="6" autocomplete="new-password" placeholder="Min. 6 characters"
                                           style="width: 100%; padding: 10px 36px 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; box-sizing: border-box;">
                                    <button type="button" id="toggleAddPwdBtn" onclick="toggleAddPasswordVisibility()" title="Show or hide password"
                                            style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #64748b; cursor: pointer; padding: 4px;">
                                        <i class="fa-regular fa-eye-slash"></i>
                                    </button>
                                </div>
                                <button type="button" id="copyAddPwdBtn" onclick="copyAddAdminPassword()" title="Copy temporary password"
                                        style="padding: 0 11px; border: 1px solid #cbd5e1; border-radius: 8px; background: #f8fafc; color: #334155; font-size: 0.8rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;">
                                    <i class="fa-regular fa-copy"></i> Copy
                                </button>
                                <button type="button" onclick="generateAdminPassword()" title="Generate new temporary password"
                                        style="padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: #f8fafc; color: #334155; font-size: 0.8rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;">
                                    <i class="fa-solid fa-arrows-rotate" style="color: #2563eb;"></i> Generate
                                </button>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
                            <div>
                                <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Assigned Role <span style="color: #ef4444;">*</span></label>
                                <select name="role" required style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: white; font-size: 0.9rem; box-sizing: border-box;">
                                    <?php foreach ($roles as $r): ?>
                                        <option value="<?php echo e($r['role_name']); ?>" <?php echo $r['role_name'] === 'Administrator' ? 'selected' : ''; ?>>
                                            <?php echo e($r['role_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Account Status <span style="color: #ef4444;">*</span></label>
                                <select name="status" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: white; font-size: 0.9rem; box-sizing: border-box;">
                                    <option value="active" selected>Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #f1f5f9; padding-top: 18px;">
                            <button type="button" onclick="closeModal('addAdminModal')" class="btn btn-secondary" style="padding: 9px 18px; border-radius: 8px; border: 1px solid #cbd5e1; background: white; color: #475569; font-weight: 500; cursor: pointer;">Cancel</button>
                            <button type="submit" class="btn btn-primary" style="padding: 9px 22px; border-radius: 8px; background: #2563eb; color: white; font-weight: 600; border: none; cursor: pointer; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);">Create Account</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- MODAL: EDIT ADMIN -->
            <!-- ======================================================== -->
            <div id="editAdminModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 99999; align-items: center; justify-content: center; padding: 20px;">
                <div style="background: white; border-radius: 14px; width: 100%; max-width: 480px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); overflow: hidden; animation: toastSlideIn 0.25s ease;">
                    <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #fafbfc;">
                        <h3 style="margin: 0; font-size: 1.15rem; color: #0f172a; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-user-pen" style="color: #2563eb;"></i> Edit Admin Staff Details
                        </h3>
                        <button type="button" onclick="closeModal('editAdminModal')" style="background: none; border: none; font-size: 20px; cursor: pointer; color: #94a3b8;">&times;</button>
                    </div>

                    <form method="POST" action="<?php echo BASE_URL; ?>/admin/handlers/role-handler.php" style="padding: 24px;">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="update_admin">
                        <input type="hidden" id="editAdminId" name="id" value="">

                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Staff Full Name <span style="color: #ef4444;">*</span></label>
                            <input type="text" id="editAdminName" name="name" required style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                        </div>

                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Email Address <span style="color: #ef4444;">*</span></label>
                            <input type="email" id="editAdminEmail" name="email" required style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                            <div>
                                <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Role <span style="color: #ef4444;">*</span></label>
                                <select id="editAdminRole" name="role" required style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: white; font-size: 0.9rem; box-sizing: border-box;">
                                    <?php foreach ($roles as $r): ?>
                                        <option value="<?php echo e($r['role_name']); ?>"><?php echo e($r['role_name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Status <span style="color: #ef4444;">*</span></label>
                                <select id="editAdminStatus" name="status" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; background: white; font-size: 0.9rem; box-sizing: border-box;">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div style="margin-bottom: 24px;">
                            <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 4px;">Reset Password</label>
                            <small style="display: block; color: #94a3b8; font-size: 0.78rem; margin-bottom: 6px;">Leave blank to keep the current password unchanged.</small>
                            <input type="password" name="new_password" minlength="6" placeholder="Enter new password (optional)" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                        </div>

                        <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #f1f5f9; padding-top: 18px;">
                            <button type="button" onclick="closeModal('editAdminModal')" class="btn btn-secondary" style="padding: 9px 18px; border-radius: 8px; border: 1px solid #cbd5e1; background: white; color: #475569; font-weight: 500; cursor: pointer;">Cancel</button>
                            <button type="submit" class="btn btn-primary" style="padding: 9px 22px; border-radius: 8px; background: #2563eb; color: white; font-weight: 600; border: none; cursor: pointer; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- MODAL: CREATE CUSTOM ROLE -->
            <!-- ======================================================== -->
            <div id="createRoleModal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 99999; align-items: center; justify-content: center; padding: 20px;">
                <div style="background: white; border-radius: 14px; width: 100%; max-width: 480px; box-shadow: 0 20px 40px rgba(0,0,0,0.2); overflow: hidden; animation: toastSlideIn 0.25s ease;">
                    <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #fafbfc;">
                        <h3 style="margin: 0; font-size: 1.15rem; color: #0f172a; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-shield-plus" style="color: #2563eb;"></i> Create Custom Role
                        </h3>
                        <button type="button" onclick="closeModal('createRoleModal')" style="background: none; border: none; font-size: 20px; cursor: pointer; color: #94a3b8;">&times;</button>
                    </div>

                    <form method="POST" action="<?php echo BASE_URL; ?>/admin/handlers/role-handler.php" style="padding: 24px;">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="create_role">

                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Role Name <span style="color: #ef4444;">*</span></label>
                            <input type="text" name="role_name" required placeholder="e.g. Media Coordinator" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                        </div>

                        <div style="margin-bottom: 24px;">
                            <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Role Description</label>
                            <textarea name="description" rows="3" placeholder="Brief summary of duties and target modules for this staff role..." style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; font-family: inherit; line-height: 1.4; box-sizing: border-box;"></textarea>
                        </div>

                        <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #f1f5f9; padding-top: 18px;">
                            <button type="button" onclick="closeModal('createRoleModal')" class="btn btn-secondary" style="padding: 9px 18px; border-radius: 8px; border: 1px solid #cbd5e1; background: white; color: #475569; font-weight: 500; cursor: pointer;">Cancel</button>
                            <button type="submit" class="btn btn-primary" style="padding: 9px 22px; border-radius: 8px; background: #2563eb; color: white; font-weight: 600; border: none; cursor: pointer; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);">Create Role</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Hidden Form for Deleting Admin -->
            <form id="deleteAdminForm" method="POST" action="<?php echo BASE_URL; ?>/admin/handlers/role-handler.php" style="display: none;">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_admin">
                <input type="hidden" id="deleteAdminId" name="admin_id" value="">
            </form>

            <!-- Hidden Form for Deleting Custom Role -->
            <form id="deleteRoleForm" method="POST" action="<?php echo BASE_URL; ?>/admin/handlers/role-handler.php" style="display: none;">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="action" value="delete_role">
                <input type="hidden" id="deleteRoleId" name="role_id" value="">
            </form>

            <script>
            // Tab switching helper
            function switchRolesTab(tab) {
                const matrixContent = document.getElementById('tabContentMatrix');
                const staffContent = document.getElementById('tabContentStaff');
                const btnMatrix = document.getElementById('tabBtnMatrix');
                const btnStaff = document.getElementById('tabBtnStaff');

                if (tab === 'matrix') {
                    matrixContent.style.display = 'flex';
                    staffContent.style.display = 'none';

                    btnMatrix.style.borderBottomColor = '#2563eb';
                    btnMatrix.style.color = '#1e40af';
                    btnStaff.style.borderBottomColor = 'transparent';
                    btnStaff.style.color = '#64748b';
                } else {
                    matrixContent.style.display = 'none';
                    staffContent.style.display = 'block';

                    btnStaff.style.borderBottomColor = '#2563eb';
                    btnStaff.style.color = '#1e40af';
                    btnMatrix.style.borderBottomColor = 'transparent';
                    btnMatrix.style.color = '#64748b';
                }

                // Update URL parameter without reload
                const url = new URL(window.location);
                url.searchParams.set('tab', tab);
                window.history.replaceState({}, '', url);
            }

            const EXISTING_ADMIN_EMAILS = new Set(<?php
                echo json_encode(array_values(array_filter(array_map(function($a) {
                    return strtolower(trim($a['email'] ?? ''));
                }, $admins))), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            ?>);

            let addAdminEmailManuallyEdited = false;

            function buildUniqueAdminEmail(rawName) {
                let cleaned = String(rawName || '')
                    .toLowerCase()
                    .trim()
                    .replace(/^(dr|mr|mrs|ms|prof)\.?\s+/i, '');

                const tokens = cleaned
                    .replace(/[^a-z0-9\s]+/g, ' ')
                    .trim()
                    .split(/\s+/)
                    .filter(Boolean);

                let localBase = '';
                if (tokens.length > 0) {
                    localBase = tokens.slice(0, 3).join('.');
                } else {
                    const rand = Math.random().toString(36).substring(2, 6);
                    localBase = 'staff.' + rand;
                }

                let candidate = localBase + '@vyasa.com';
                let suffix = 2;
                while (EXISTING_ADMIN_EMAILS.has(candidate.toLowerCase())) {
                    candidate = localBase + suffix + '@vyasa.com';
                    suffix++;
                }
                return candidate;
            }

            function setEmailAutoTag(isAuto) {
                const tag = document.getElementById('addEmailAutoTag');
                if (!tag) return;
                if (isAuto) {
                    tag.style.color = '#2563eb';
                    tag.style.background = '#eff6ff';
                    tag.style.borderColor = '#bfdbfe';
                    tag.innerHTML = '<i class="fa-solid fa-wand-magic-sparkles" style="font-size: 0.68rem;"></i> Auto-Generated';
                } else {
                    tag.style.color = '#475569';
                    tag.style.background = '#f8fafc';
                    tag.style.borderColor = '#cbd5e1';
                    tag.innerHTML = 'Custom Email';
                }
            }

            function generateAdminEmail(force = false) {
                if (addAdminEmailManuallyEdited && !force) return;
                const nameInput = document.getElementById('addAdminName');
                const emailInput = document.getElementById('addAdminEmail');
                if (!emailInput) return;

                const nameVal = (nameInput?.value || '').trim();
                if (!nameVal && !force) {
                    emailInput.value = '';
                    setEmailAutoTag(true);
                    return;
                }

                if (force) {
                    addAdminEmailManuallyEdited = false;
                }
                emailInput.value = buildUniqueAdminEmail(nameVal);
                setEmailAutoTag(true);
            }

            function handleAddAdminNameInput() {
                if (!addAdminEmailManuallyEdited) {
                    generateAdminEmail(false);
                }
            }

            function handleAddAdminEmailManualInput() {
                const emailInput = document.getElementById('addAdminEmail');
                const val = (emailInput?.value || '').trim();
                addAdminEmailManuallyEdited = val.length > 0;
                setEmailAutoTag(!addAdminEmailManuallyEdited);
            }

            function generateAdminPassword() {
                const pwdInput = document.getElementById('addAdminPassword');
                if (!pwdInput) return;

                const upper = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
                const lower = 'abcdefghijkmnopqrstuvwxyz';
                const digits = '23456789';
                const symbols = '@#$%!';
                const allChars = upper + lower + digits + symbols;

                const pick = (charset) => {
                    if (window.crypto && window.crypto.getRandomValues) {
                        const arr = new Uint32Array(1);
                        window.crypto.getRandomValues(arr);
                        return charset[arr[0] % charset.length];
                    }
                    return charset[Math.floor(Math.random() * charset.length)];
                };

                const chars = [pick(upper), pick(upper), pick(lower), pick(lower), pick(digits), pick(digits), pick(symbols)];
                while (chars.length < 10) {
                    chars.push(pick(allChars));
                }
                for (let i = chars.length - 1; i > 0; i--) {
                    const j = window.crypto && window.crypto.getRandomValues
                        ? window.crypto.getRandomValues(new Uint32Array(1))[0] % (i + 1)
                        : Math.floor(Math.random() * (i + 1));
                    [chars[i], chars[j]] = [chars[j], chars[i]];
                }

                pwdInput.value = chars.join('');
            }

            function toggleAddPasswordVisibility() {
                const pwdInput = document.getElementById('addAdminPassword');
                const btn = document.getElementById('toggleAddPwdBtn');
                if (!pwdInput || !btn) return;
                if (pwdInput.type === 'password') {
                    pwdInput.type = 'text';
                    btn.innerHTML = '<i class="fa-regular fa-eye-slash"></i>';
                } else {
                    pwdInput.type = 'password';
                    btn.innerHTML = '<i class="fa-regular fa-eye"></i>';
                }
            }

            function copyAddAdminPassword() {
                const pwdInput = document.getElementById('addAdminPassword');
                const btn = document.getElementById('copyAddPwdBtn');
                if (!pwdInput || !btn || !pwdInput.value) return;

                const markCopied = () => {
                    const origHtml = '<i class="fa-regular fa-copy"></i> Copy';
                    btn.innerHTML = '<i class="fa-solid fa-check" style="color: #16a34a;"></i> Copied';
                    btn.style.borderColor = '#86efac';
                    btn.style.color = '#15803d';
                    setTimeout(() => {
                        btn.innerHTML = origHtml;
                        btn.style.borderColor = '#cbd5e1';
                        btn.style.color = '#334155';
                    }, 1800);
                };

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(pwdInput.value).then(markCopied).catch(() => {
                        pwdInput.select();
                        document.execCommand('copy');
                        markCopied();
                    });
                } else {
                    pwdInput.select();
                    document.execCommand('copy');
                    markCopied();
                }
            }

            // Modal openers
            function openNewAdminModal() {
                const form = document.getElementById('addAdminForm');
                if (form) form.reset();

                addAdminEmailManuallyEdited = false;
                setEmailAutoTag(true);

                const pwdInput = document.getElementById('addAdminPassword');
                const toggleBtn = document.getElementById('toggleAddPwdBtn');
                if (pwdInput) pwdInput.type = 'text';
                if (toggleBtn) toggleBtn.innerHTML = '<i class="fa-regular fa-eye-slash"></i>';
                generateAdminPassword();

                document.getElementById('addAdminModal').style.display = 'flex';
                setTimeout(() => {
                    const nameInput = document.getElementById('addAdminName');
                    if (nameInput) {
                        nameInput.focus();
                        if (nameInput.value.trim()) {
                            handleAddAdminNameInput();
                        }
                    }
                }, 40);
            }
            function openNewRoleModal() {
                document.getElementById('createRoleModal').style.display = 'flex';
            }
            function openEditAdminModal(adm) {
                document.getElementById('editAdminId').value = adm.id;
                document.getElementById('editAdminName').value = adm.name || '';
                document.getElementById('editAdminEmail').value = adm.email || '';
                document.getElementById('editAdminRole').value = adm.role || 'Administrator';
                document.getElementById('editAdminStatus').value = adm.status || 'active';
                document.getElementById('editAdminModal').style.display = 'flex';
            }
            function closeModal(modalId) {
                document.getElementById(modalId).style.display = 'none';
            }

            // Matrix Checkbox Select/Clear All
            function toggleAllMatrixCheckboxes(checked) {
                const checkboxes = document.querySelectorAll('.matrix-perm-checkbox');
                checkboxes.forEach(cb => {
                    if (!cb.disabled) {
                        cb.checked = checked;
                    }
                });
            }

            // Delete Confirmations
            function confirmDeleteAdmin(adminId, adminName) {
                if (confirm('Are you sure you want to remove administrator access for "' + adminName + '"?')) {
                    document.getElementById('deleteAdminId').value = adminId;
                    document.getElementById('deleteAdminForm').submit();
                }
            }

            function confirmDeleteRole(roleId, roleName) {
                if (confirm('Are you sure you want to permanently delete custom role "' + roleName + '"?')) {
                    document.getElementById('deleteRoleId').value = roleId;
                    document.getElementById('deleteRoleForm').submit();
                }
            }

            // Admin staff client-side search & filtering
            function filterAdminStaffTable() {
                const query = document.getElementById('adminSearchInput').value.toLowerCase().trim();
                const roleFilter = document.getElementById('adminRoleFilter').value.toLowerCase().trim();
                const statusFilter = document.getElementById('adminStatusFilter').value.toLowerCase().trim();
                const rows = document.querySelectorAll('.staff-row');

                rows.forEach(row => {
                    const rowText = row.innerText.toLowerCase();
                    const rowRole = row.getAttribute('data-role') || '';
                    const rowStatus = row.getAttribute('data-status') || '';

                    const matchesQuery = !query || rowText.includes(query);
                    const matchesRole = !roleFilter || rowRole === roleFilter;
                    const matchesStatus = !statusFilter || rowStatus === statusFilter;

                    row.style.display = (matchesQuery && matchesRole && matchesStatus) ? '' : 'none';
                });
            }

            // Close modals when clicking backdrop
            window.addEventListener('click', (e) => {
                ['addAdminModal', 'editAdminModal', 'createRoleModal'].forEach(id => {
                    const modal = document.getElementById(id);
                    if (e.target === modal) {
                        modal.style.display = 'none';
                    }
                });
            });
            </script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
