<?php
// ========================================================
// AUTHENTICATION & ACCESS CONTROL
// ========================================================

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/csrf.php';

function is_admin_logged_in(): bool {
    ensure_session_started();
    return !empty($_SESSION[SESSION_ADMIN_KEY]['id']);
}

function get_logged_in_admin(): ?array {
    ensure_session_started();
    return $_SESSION[SESSION_ADMIN_KEY] ?? null;
}

function admin_login(string $email, string $password): array {
    $pdo = get_db_connection();
    
    $stmt = $pdo->prepare("SELECT id, name, email, password_hash, role, status, avatar FROM admins WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => trim($email)]);
    $admin = $stmt->fetch();

    if (!$admin) {
        return ['success' => false, 'message' => 'Invalid email address or password.'];
    }

    if ($admin['status'] !== 'active') {
        return ['success' => false, 'message' => 'This account has been deactivated. Please contact the administrator.'];
    }

    if (!password_verify($password, $admin['password_hash'])) {
        return ['success' => false, 'message' => 'Invalid email address or password.'];
    }

    // Login successful
    ensure_session_started();
    session_regenerate_id(true);

    $_SESSION[SESSION_ADMIN_KEY] = [
        'id'     => (int)$admin['id'],
        'name'   => $admin['name'],
        'email'  => $admin['email'],
        'role'   => $admin['role'],
        'avatar' => $admin['avatar'] ?? null
    ];

    // Update last_login
    $updateStmt = $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = :id");
    $updateStmt->execute([':id' => $admin['id']]);

    return ['success' => true, 'admin' => $_SESSION[SESSION_ADMIN_KEY]];
}

function admin_logout(): void {
    ensure_session_started();
    unset($_SESSION[SESSION_ADMIN_KEY]);
    
    // Clear session entirely
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

function require_admin_login(): void {
    if (!is_admin_logged_in()) {
        header("Location: " . BASE_URL . "/admin/login.php");
        exit;
    }
}

/**
 * Shared map from admin script filename to RBAC permission module key.
 */
function get_admin_page_module_map(): array {
    return [
        'dashboard.php'           => 'dashboard',
        'pages.php'               => 'pages',
        'page-editor.php'         => 'pages',
        'articles.php'            => 'articles',
        'announcements.php'       => 'announcements',
        'events.php'              => 'events',
        'event-registrations.php' => 'events',
        'manage-announcement.php' => 'announcements',
        'achievements.php'        => 'achievements',
        'testimonials.php'        => 'testimonials',
        'manage-testimonial.php'  => 'testimonials',
        'resources.php'           => 'resources',
        'inquiries.php'           => 'inquiries',
        'campus-visits.php'       => 'campus_visits',
        'jobs.php'                => 'careers',
        'job-applications.php'    => 'careers',
        'roles.php'               => 'roles',
        'settings.php'            => 'settings',
    ];
}

/**
 * Fetch and cache live admin account status and role permissions from DB.
 * Caching lasts only for the current HTTP request so Super Admin role/permission
 * changes apply immediately on the next request without requiring re-login.
 */
function get_admin_access_context(bool $forceRefresh = false): array {
    static $cachedContext = null;
    if ($cachedContext !== null && !$forceRefresh) {
        return $cachedContext;
    }

    ensure_session_started();
    $sessionAdmin = $_SESSION[SESSION_ADMIN_KEY] ?? null;
    if (empty($sessionAdmin['id'])) {
        $cachedContext = ['active' => false, 'role' => '', 'is_super' => false, 'permissions' => []];
        return $cachedContext;
    }

    try {
        $pdo = get_db_connection();
        $stmt = $pdo->prepare("
            SELECT a.id, a.name, a.email, a.role, a.status, a.avatar, r.permissions
            FROM admins a
            LEFT JOIN roles r ON LOWER(TRIM(r.role_name)) = LOWER(TRIM(a.role))
            WHERE a.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => (int)$sessionAdmin['id']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row || ($row['status'] ?? '') !== 'active') {
            $cachedContext = ['active' => false, 'role' => $row['role'] ?? '', 'is_super' => false, 'permissions' => []];
            return $cachedContext;
        }

        // Keep session identity synced with latest DB values
        $_SESSION[SESSION_ADMIN_KEY]['name']   = $row['name'];
        $_SESSION[SESSION_ADMIN_KEY]['email']  = $row['email'];
        $_SESSION[SESSION_ADMIN_KEY]['role']   = $row['role'];
        $_SESSION[SESSION_ADMIN_KEY]['avatar'] = $row['avatar'] ?? null;

        $perms = [];
        if (!empty($row['permissions'])) {
            $decoded = json_decode($row['permissions'], true);
            if (is_array($decoded)) {
                $perms = $decoded;
            }
        }

        $isSuper = (strcasecmp(trim((string)$row['role']), 'Super Admin') === 0 || !empty($perms['all']));
        $cachedContext = [
            'active'      => true,
            'role'        => (string)$row['role'],
            'is_super'    => $isSuper,
            'permissions' => $perms,
        ];
    } catch (Throwable $e) {
        $role = (string)($sessionAdmin['role'] ?? '');
        $isSuper = (strcasecmp(trim($role), 'Super Admin') === 0);
        $cachedContext = ['active' => true, 'role' => $role, 'is_super' => $isSuper, 'permissions' => []];
    }

    return $cachedContext;
}

function is_admin_account_active(): bool {
    $ctx = get_admin_access_context();
    return !empty($ctx['active']);
}

function is_super_admin(): bool {
    $ctx = get_admin_access_context();
    return !empty($ctx['active']) && !empty($ctx['is_super']);
}

function admin_can(string $module, string $action = 'view'): bool {
    $ctx = get_admin_access_context();
    if (empty($ctx['active'])) {
        return false;
    }
    if (!empty($ctx['is_super'])) {
        return true;
    }
    $allowed = $ctx['permissions'][$module] ?? [];
    return is_array($allowed) && in_array($action, $allowed, true);
}

/**
 * Determine the first admin URL the currently logged-in user can view.
 */
function get_admin_home_url(): string {
    $orderedModules = [
        'dashboard'     => 'admin/dashboard.php',
        'pages'         => 'admin/pages.php',
        'articles'      => 'admin/articles.php',
        'announcements' => 'admin/announcements.php',
        'events'        => 'admin/events.php',
        'achievements'  => 'admin/achievements.php',
        'testimonials'  => 'admin/testimonials.php',
        'resources'     => 'admin/resources.php',
        'inquiries'     => 'admin/inquiries.php',
        'campus_visits' => 'admin/campus-visits.php',
        'careers'       => 'admin/jobs.php',
        'roles'         => 'admin/roles.php',
        'settings'      => 'admin/settings.php',
    ];

    foreach ($orderedModules as $module => $relativePath) {
        if (admin_can($module, 'view')) {
            return BASE_URL . '/' . $relativePath;
        }
    }

    return BASE_URL . '/admin/profile.php';
}

/**
 * Enforce module-level / action-level permission or abort cleanly.
 */
function require_admin_permission(string $module, string $action = 'view', ?string $redirectUrl = null): void {
    if (admin_can($module, $action)) {
        return;
    }

    $isJson = (isset($_GET['ajax']) && $_GET['ajax'] === '1')
        || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
        || strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';

    if ($isJson) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'message' => 'Access denied: your role does not have permission for this action.'
        ]);
        exit;
    }

    $ctx = get_admin_access_context();
    $roleLabel = !empty($ctx['role']) ? $ctx['role'] : 'your role';
    flash_set('error', 'Access denied: ' . $roleLabel . ' does not have "' . $action . '" permission for "' . $module . '".');

    $target = $redirectUrl ?: get_admin_home_url();
    $currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
    $targetScript = basename(parse_url($target, PHP_URL_PATH) ?: '');

    // Prevent redirect loops if target points back to the same blocked script
    if ($currentScript !== '' && $currentScript === $targetScript) {
        $target = BASE_URL . '/admin/profile.php';
    }

    header("Location: " . $target);
    exit;
}

