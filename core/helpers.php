<?php
// ========================================================
// CORE UTILITY HELPERS
// ========================================================

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/csrf.php';

/**
 * HTML Escaping helper to prevent XSS. Safe for strings, nulls, and array values.
 * Automatically decodes named HTML entities (like &rarr;, &mdash;, &ndash;) before escaping
 * to ensure symbols and arrows render cleanly as true characters without double-encoding.
 */
function e(mixed $string): string {
    if (is_array($string)) {
        $val = $string['src'] ?? ($string['text'] ?? ($string['title'] ?? reset($string)));
        $str = (string)$val;
    } else {
        $str = (string)$string;
    }
    // Decode named and numeric HTML entities, including double-encoded entities (e.g. &amp;rarr; -> &rarr; -> →)
    $decoded = html_entity_decode($str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    if (str_contains($decoded, '&')) {
        $decoded = html_entity_decode($decoded, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
    // Normalize any lingering raw entity markers to standard Unicode symbols
    $decoded = str_replace(['&rarr;', '&larr;', '&mdash;', '&ndash;', '&bull;'], ['→', '←', '—', '–', '•'], $decoded);
    return htmlspecialchars($decoded, ENT_QUOTES, 'UTF-8');
}

/**
 * Retrieve a site setting from the `site_settings` table.
 */
function get_setting(string $key, string $default = ''): string {
    static $settingsCache = null;

    if ($settingsCache === null) {
        $pdo = get_db_connection();
        try {
            $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
            $settingsCache = $stmt->fetchAll(PDO::FETCH_KEY_PAIR) ?: [];
        } catch (Exception $e) {
            $settingsCache = [];
        }
    }

    return $settingsCache[$key] ?? $default;
}

/**
 * Retrieve all sections for a page as decoded PHP associative arrays.
 * Example: $sections = get_page_sections('home');
 *          $hero = $sections['hero'] ?? [];
 */
function get_page_sections(string $pageSlug): array {
    static $pageCache = [];

    if (!isset($pageCache[$pageSlug])) {
        $pdo = get_db_connection();
        try {
            $stmt = $pdo->prepare("SELECT section_key, content_json FROM page_sections WHERE page_slug = :page");
            $stmt->execute([':page' => $pageSlug]);
            $rawRows = $stmt->fetchAll(PDO::FETCH_KEY_PAIR) ?: [];

            $decoded = [];
            foreach ($rawRows as $key => $json) {
                $decoded[$key] = json_decode($json, true) ?: [];
            }
            $pageCache[$pageSlug] = $decoded;
        } catch (Exception $e) {
            $pageCache[$pageSlug] = [];
        }
    }

    return $pageCache[$pageSlug];
}

/**
 * Output a standard JSON response and terminate.
 */
function json_response(array $data, int $statusCode = 200): void {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * HTTP Redirect helper.
 */
function redirect(string $path): void {
    if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
        header("Location: " . $path);
    } else {
        header("Location: " . BASE_URL . '/' . ltrim($path, '/'));
    }
    exit;
}

/**
 * Flash message helpers for user feedback.
 */
/**
 * Return human-readable relative time (e.g. "5m ago", "2h ago", "3d ago").
 */
function time_ago(string $datetime): string {
    $timestamp = strtotime($datetime);
    if (!$timestamp) return 'Just now';
    $diff = time() - $timestamp;
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . 'm ago';
    if ($diff < 86400) return floor($diff / 3600) . 'h ago';
    if ($diff < 604800) return floor($diff / 86400) . 'd ago';
    return date('d M Y', $timestamp);
}

function flash_set(string $type, string $message): void {
    ensure_session_started();
    $_SESSION['flash'][$type] = $message;
}

function flash_get(string $type): ?string {
    ensure_session_started();
    if (!empty($_SESSION['flash'][$type])) {
        $msg = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $msg;
    }
    return null;
}

/**
 * Load all page schemas from single config/page_schemas.json
 */
function get_all_page_schemas(): array {
    $file = __DIR__ . '/../config/page_schemas.json';
    if (!file_exists($file)) {
        return [];
    }
    $data = json_decode(file_get_contents($file), true) ?: [];
    // If it's a single page definition with page_slug (e.g. page_slug => 'home')
    if (isset($data['page_slug'])) {
        return [$data['page_slug'] => $data];
    }
    // If it's a numeric list of page objects
    if (isset($data[0]['page_slug'])) {
        $assoc = [];
        foreach ($data as $p) {
            $assoc[$p['page_slug']] = $p;
        }
        return $assoc;
    }
    return $data;
}

/**
 * Get schema definition for a specific page slug
 */
function get_page_schema(string $pageSlug): ?array {
    $all = get_all_page_schemas();
    return $all[$pageSlug] ?? null;
}

/**
 * Resolve an image/asset path ensuring correct root or frontend prefix
 */
function asset_url(mixed $path, string $default = ''): string {
    if (is_array($path)) {
        $path = $path['src'] ?? ($path['url'] ?? reset($path));
    }
    $p = !empty($path) && is_string($path) ? trim($path) : $default;
    if (empty($p)) return '';
    if (str_starts_with($p, 'http://') || str_starts_with($p, 'https://') || str_starts_with($p, '//')) {
        return $p;
    }
    if (str_starts_with($p, 'frontend/')) {
        $p = substr($p, strlen('frontend/'));
    }
    return BASE_URL . '/' . ltrim($p, '/');
}

/**
 * Helper to safely get button text and link whether stored as group array or flat keys
 */
function get_btn(mixed $btnGroup, ?string $fallbackText = '', ?string $fallbackLink = '#'): array {
    $cleanBtnText = function(mixed $t): string {
        $str = html_entity_decode((string)$t, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return str_replace(['&rarr;', '&larr;', '&mdash;', '&ndash;'], ['→', '←', '—', '–'], $str);
    };
    $cleanBtnLink = function(?string $l): ?string {
        if (!empty($l) && is_string($l) && preg_match('/\.html(#|\?|$)/i', $l)) {
            return preg_replace('/\.html(#|\?|$)/i', '.php$1', $l);
        }
        return $l;
    };
    if (is_array($btnGroup)) {
        $txt = !empty($btnGroup['text']) ? $btnGroup['text'] : $fallbackText;
        $rawLink = !empty($btnGroup['link']) ? $btnGroup['link'] : (!empty($btnGroup['url']) ? $btnGroup['url'] : $fallbackLink);
        return [
            'text' => $cleanBtnText($txt),
            'link' => $cleanBtnLink($rawLink)
        ];
    }
    $txt = is_string($btnGroup) && !empty($btnGroup) ? $btnGroup : $fallbackText;
    return [
        'text' => $cleanBtnText($txt),
        'link' => $cleanBtnLink($fallbackLink)
    ];
}

/**
 * Helper to safely get image src and alt whether stored as group array or flat keys
 */
function get_img(mixed $imgGroup, ?string $fallbackSrc = '', ?string $fallbackAlt = ''): array {
    if (is_array($imgGroup)) {
        return [
            'src' => !empty($imgGroup['src']) ? $imgGroup['src'] : $fallbackSrc,
            'alt' => !empty($imgGroup['alt']) ? $imgGroup['alt'] : $fallbackAlt
        ];
    }
    return [
        'src' => is_string($imgGroup) && !empty($imgGroup) ? $imgGroup : $fallbackSrc,
        'alt' => $fallbackAlt
    ];
}



/**
 * Render heading text allowing safe line breaks (<br> or newlines) without raw unescaped HTML.
 */
function render_heading_with_breaks(mixed $text): string {
    if (is_array($text)) {
        $text = reset($text);
    }
    $str = (string)$text;
    // Normalize <br>, <br/>, <br /> to \n
    $str = preg_replace('/<br\s*\/?>/i', "\n", $str);
    // Escape special characters safely
    $escaped = htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    // Convert newlines back to <br>
    return nl2br($escaped);
}

/**
 * Format and retrieve the sanitized numeric WhatsApp number suitable for the wa.me API.
 * Strips all non-digit characters and automatically prepends country code 91 if a 10-digit mobile is provided.
 */
function get_whatsapp_number_digits(): string {
    $raw = get_setting('whatsapp_number', '+91 98765 43210');
    $digits = preg_replace('/[^\d]/', '', (string)$raw);
    if (strlen($digits) === 10) {
        $digits = '91' . $digits;
    }
    return $digits;
}

/**
 * Generate a complete, ready-to-click WhatsApp Click-to-Chat API URL (https://wa.me/...)
 * using the configured admin mobile number and default/custom inquiry message.
 */
function get_whatsapp_url(?string $customMessage = null): string {
    $digits = get_whatsapp_number_digits();
    if (empty($digits)) {
        return '#';
    }
    $message = $customMessage !== null 
        ? $customMessage 
        : get_setting('whatsapp_message', 'Hello Vyasa International School, I am interested in admissions and would like more information.');

    return 'https://wa.me/' . $digits . '?text=' . urlencode($message);
}
