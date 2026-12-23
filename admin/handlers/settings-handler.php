<?php
// ========================================================
// SITE SETTINGS SAVE HANDLER
// ========================================================

require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../../core/validator.php';
require_once __DIR__ . '/../includes/auth-guard.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/settings.php');
}

require_admin_permission('settings', 'edit');

if (!csrf_validate()) {
    flash_set('error', 'Security token expired. Please try submitting again.');
    redirect('admin/settings.php');
}

$settings = $_POST['settings'] ?? [];
$pdo = get_db_connection();

if (is_array($settings) && !empty($settings)) {
    // Map of recognized keys to their respective database groups
    $groupMap = [
        'site_name'        => 'general',
        'site_tagline'     => 'general',
        'academic_year'    => 'admissions',
        'office_hours'     => 'general',
        'meta_title'       => 'seo',
        'meta_description' => 'seo',
        'meta_keywords'    => 'seo',
        'contact_email'    => 'contact',
        'admissions_email' => 'contact',
        'contact_phone_1'  => 'contact',
        'contact_phone_2'  => 'contact',
        'whatsapp_number'  => 'whatsapp',
        'whatsapp_message' => 'whatsapp',
        'whatsapp_enabled' => 'whatsapp',
        'school_address'   => 'contact',
        'google_map_embed' => 'contact',
        'social_facebook'  => 'social',
        'social_instagram' => 'social',
        'social_youtube'   => 'social',
        'social_linkedin'  => 'social',
        'social_twitter'   => 'social',
    ];

    $sql = "INSERT INTO site_settings (setting_key, setting_value, setting_group) 
            VALUES (:k, :v, :g) 
            ON DUPLICATE KEY UPDATE setting_value = :v_up, setting_group = :g_up, updated_at = CURRENT_TIMESTAMP";
    $stmt = $pdo->prepare($sql);

    foreach ($settings as $key => $val) {
        $cleanKey = sanitize_text($key);
        $cleanVal = trim((string)$val);
        $group    = $groupMap[$cleanKey] ?? 'general';

        $stmt->execute([
            ':k'    => $cleanKey,
            ':v'    => $cleanVal,
            ':g'    => $group,
            ':v_up' => $cleanVal,
            ':g_up' => $group
        ]);
    }

    flash_set('success', 'Site configuration and contact settings updated successfully in database.');
} else {
    flash_set('error', 'No valid configuration data was submitted.');
}

redirect('admin/settings.php');
