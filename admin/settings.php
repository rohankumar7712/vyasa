<?php
// ========================================================
// ADMIN CONFIGURATION SETTINGS
// Live MySQL database integration with site_settings table
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/includes/auth-guard.php';

$admin_page_title = "Configuration Settings";
$breadcrumb = "Settings";
$active_admin_page = "settings";

$pdo = get_db_connection();

// Fetch all settings directly from the database table (no hardcoded fallbacks)
$settingsRows = [];
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
    $settingsRows = $stmt->fetchAll(PDO::FETCH_KEY_PAIR) ?: [];
} catch (Exception $e) {
    error_log("Failed to fetch site_settings: " . $e->getMessage());
}

/**
 * Accessor for site settings strictly loaded from database.
 * No static or hardcoded defaults.
 */
function sval(string $key, array $rows): string {
    return (string)($rows[$key] ?? '');
}

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Configuration Settings</h1>
                            <i class="fa-solid fa-sliders title-icon"></i>
                        </div>
                        <p class="header-subtitle" style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">
                            Live database-backed configuration for institutional identity, admissions helplines, campus coordinates, and social media.
                        </p>
                    </div>
                    
                    <div class="header-actions" style="display: flex; gap: 12px; align-items: center;">
                        <button type="submit" form="settingsForm" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 22px; font-weight: 600; border-radius: 8px; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25); cursor: pointer; border: none; background: #2563eb; color: #fff;">
                            <i class="fa-solid fa-check"></i> Save Settings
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

            <!-- Settings Layout -->
            <form id="settingsForm" class="settings-layout" method="POST" action="<?php echo BASE_URL; ?>/admin/handlers/settings-handler.php" style="width: 100%; margin: 0; box-sizing: border-box; display: flex; gap: 24px; align-items: flex-start;">
                <?php echo csrf_field(); ?>

                <!-- Settings Navigation Sidebar -->
                <aside class="settings-sidebar" style="width: 260px; min-width: 260px; margin: 0; position: sticky; top: 96px; background: white; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 4px 15px rgba(0,0,0,0.02); overflow: hidden; align-self: flex-start;">
                    <div style="font-size: 0.72rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em; padding: 16px 20px 10px; border-bottom: 1px solid #f1f5f9;">Settings Sections</div>
                    <ul class="settings-sidebar-nav" style="list-style: none; padding: 10px; margin: 0;">
                        <li class="active">
                            <a href="#settings-general">
                                <i class="fa-solid fa-building-columns"></i> Website Identity
                            </a>
                        </li>
                        <li>
                            <a href="#settings-contact">
                                <i class="fa-solid fa-phone"></i> Contact & Desk
                            </a>
                        </li>
                        <li>
                            <a href="#settings-whatsapp">
                                <i class="fa-brands fa-whatsapp" style="color: #16a34a;"></i> WhatsApp API
                            </a>
                        </li>
                        <li>
                            <a href="#settings-location">
                                <i class="fa-solid fa-map-location-dot"></i> Map & Campus
                            </a>
                        </li>
                        <li>
                            <a href="#settings-social">
                                <i class="fa-solid fa-share-nodes"></i> Social Channels
                            </a>
                        </li>
                        <li>
                            <a href="#settings-seo">
                                <i class="fa-solid fa-magnifying-glass"></i> SEO & Meta Tags
                            </a>
                        </li>
                    </ul>
                </aside>

                <!-- Settings Cards Content Stream -->
                <div class="settings-content" style="flex: 1; min-width: 0; margin: 0; display: flex; flex-direction: column; gap: 24px;">

                    <!-- SECTION 1: Identity & Branding -->
                    <section id="settings-general" class="settings-card" style="margin: 0; background: white; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 4px 16px rgba(0,0,0,0.02); overflow: hidden;">
                        <div class="settings-card-header" style="padding: 20px 24px; border-bottom: 1px solid var(--border-color); background: #fafbfc; display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <h3 style="margin: 0 0 4px 0; font-size: 1.15rem; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-building-columns" style="color: #2563eb; font-size: 1rem;"></i> Website Identity & Branding
                                </h3>
                                <p style="margin: 0; color: #64748b; font-size: 0.85rem;">Core institution title, academic session, and tagline rendered on the public portal.</p>
                            </div>
                            <span style="font-size: 0.75rem; font-weight: 600; color: #64748b; background: #f1f5f9; padding: 4px 10px; border-radius: 6px;">Group: general</span>
                        </div>
                        <div class="settings-card-body" style="padding: 24px;">
                            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <div class="settings-form-group">
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                        Institution / Portal Name <span style="color: #ef4444;">*</span>
                                    </label>
                                    <input type="text" name="settings[site_name]" value="<?php echo e(sval('site_name', $settingsRows)); ?>" required placeholder="e.g. Vyasa International School & PU College" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box;">
                                </div>
                                <div class="settings-form-group">
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                        Active Academic Session <span style="color: #ef4444;">*</span>
                                    </label>
                                    <input type="text" name="settings[academic_year]" value="<?php echo e(sval('academic_year', $settingsRows)); ?>" required placeholder="e.g. 2026 - 2027" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box;">
                                </div>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                <div class="settings-form-group">
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Institutional Motto / Tagline</label>
                                    <input type="text" name="settings[site_tagline]" value="<?php echo e(sval('site_tagline', $settingsRows)); ?>" placeholder="e.g. Inspiring Minds, Shaping Global Leaders" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box;">
                                </div>
                                <div class="settings-form-group">
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Campus Working Hours</label>
                                    <input type="text" name="settings[office_hours]" value="<?php echo e(sval('office_hours', $settingsRows)); ?>" placeholder="e.g. Monday - Saturday: 8:30 AM - 4:30 PM" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box;">
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- SECTION 2: Contact & Admissions Desk -->
                    <section id="settings-contact" class="settings-card" style="margin: 0; background: white; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 4px 16px rgba(0,0,0,0.02); overflow: hidden;">
                        <div class="settings-card-header" style="padding: 20px 24px; border-bottom: 1px solid var(--border-color); background: #fafbfc; display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <h3 style="margin: 0 0 4px 0; font-size: 1.15rem; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-phone" style="color: #0284c7; font-size: 1rem;"></i> Contact & Admissions Desk
                                </h3>
                                <p style="margin: 0; color: #64748b; font-size: 0.85rem;">Official email addresses, contact helplines, WhatsApp desk, and campus address.</p>
                            </div>
                            <span style="font-size: 0.75rem; font-weight: 600; color: #64748b; background: #f1f5f9; padding: 4px 10px; border-radius: 6px;">Group: contact</span>
                        </div>
                        <div class="settings-card-body" style="padding: 24px;">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <div class="settings-form-group">
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                        <i class="fa-regular fa-envelope" style="color: #64748b; margin-right: 4px;"></i> General Inquiry Email
                                    </label>
                                    <input type="email" name="settings[contact_email]" value="<?php echo e(sval('contact_email', $settingsRows)); ?>" placeholder="info@vyasainternational.com" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box;">
                                </div>
                                <div class="settings-form-group">
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                        <i class="fa-solid fa-envelope-open-text" style="color: #64748b; margin-right: 4px;"></i> Admissions Desk Email
                                    </label>
                                    <input type="email" name="settings[admissions_email]" value="<?php echo e(sval('admissions_email', $settingsRows)); ?>" placeholder="admissions@vyasainternational.com" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box;">
                                </div>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <div class="settings-form-group">
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                        <i class="fa-solid fa-phone" style="color: #64748b; margin-right: 4px;"></i> Admissions Helpline (Primary)
                                    </label>
                                    <input type="text" name="settings[contact_phone_1]" value="<?php echo e(sval('contact_phone_1', $settingsRows)); ?>" placeholder="+91 - 73377 96644" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box;">
                                </div>
                                <div class="settings-form-group">
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                        <i class="fa-solid fa-phone-volume" style="color: #64748b; margin-right: 4px;"></i> Front Desk (Secondary)
                                    </label>
                                    <input type="text" name="settings[contact_phone_2]" value="<?php echo e(sval('contact_phone_2', $settingsRows)); ?>" placeholder="+91 - 80 4321 0000" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box;">
                                </div>
                            </div>

                            <div class="settings-form-group">
                                <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                    <i class="fa-solid fa-location-dot" style="color: #ef4444; margin-right: 4px;"></i> Official Campus Postal Address
                                </label>
                                <textarea name="settings[school_address]" rows="3" placeholder="Enter physical campus street address, area, city and postal pin code" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; font-family: inherit; line-height: 1.5; box-sizing: border-box;"><?php echo e(sval('school_address', $settingsRows)); ?></textarea>
                            </div>
                        </div>
                    </section>

                    <!-- SECTION 3: WhatsApp API & Floating Chat Integration -->
                    <section id="settings-whatsapp" class="settings-card" style="margin: 0; background: white; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 4px 16px rgba(0,0,0,0.02); overflow: hidden;">
                        <div class="settings-card-header" style="padding: 20px 24px; border-bottom: 1px solid var(--border-color); background: #fafbfc; display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <h3 style="margin: 0 0 4px 0; font-size: 1.15rem; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-brands fa-whatsapp" style="color: #16a34a; font-size: 1.25rem;"></i> WhatsApp API &amp; Customer Communications
                                </h3>
                                <p style="margin: 0; color: #64748b; font-size: 0.85rem;">Configure WhatsApp communication mobile number, automated greeting message, and floating click-to-chat button.</p>
                            </div>
                            <span style="font-size: 0.75rem; font-weight: 600; color: #16a34a; background: #dcfce7; padding: 4px 10px; border-radius: 6px;">Group: whatsapp</span>
                        </div>
                        <div class="settings-card-body" style="padding: 24px;">
                            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <div class="settings-form-group">
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                        <i class="fa-brands fa-whatsapp" style="color: #16a34a; margin-right: 4px;"></i> WhatsApp Communication Mobile Number <span style="color: #ef4444;">*</span>
                                    </label>
                                    <input type="text" id="waNumberInput" name="settings[whatsapp_number]" value="<?php echo e(sval('whatsapp_number', $settingsRows, '+91 98765 43210')); ?>" required placeholder="+91 98765 43210" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box; font-family: monospace;">
                                    <small style="display: block; color: #64748b; font-size: 0.78rem; margin-top: 5px;">
                                        Enter mobile number with country code (e.g. <code>+91 98765 43210</code> or <code>919876543210</code>). When a customer clicks the WhatsApp button anywhere on the website, chat will open with this number.
                                    </small>
                                </div>
                                <div class="settings-form-group">
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                        <i class="fa-solid fa-toggle-on" style="color: #2563eb; margin-right: 4px;"></i> Floating Chat Button
                                    </label>
                                    <?php $waEnabled = sval('whatsapp_enabled', $settingsRows, '1'); ?>
                                    <select name="settings[whatsapp_enabled]" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box; background: white;">
                                        <option value="1" <?php echo $waEnabled === '1' ? 'selected' : ''; ?>>Enabled (Show on website)</option>
                                        <option value="0" <?php echo $waEnabled === '0' ? 'selected' : ''; ?>>Disabled (Hide on website)</option>
                                    </select>
                                    <small style="display: block; color: #64748b; font-size: 0.78rem; margin-top: 5px;">
                                        Toggle display of the floating WhatsApp button in the corner of all pages.
                                    </small>
                                </div>
                            </div>

                            <div class="settings-form-group" style="margin-bottom: 20px;">
                                <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                    <i class="fa-solid fa-comment-dots" style="color: #64748b; margin-right: 4px;"></i> Pre-filled Customer Inquiry Message
                                </label>
                                <textarea id="waMessageInput" name="settings[whatsapp_message]" rows="2" placeholder="e.g. Hello Vyasa International School, I am interested in admissions and would like more information." style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; font-family: inherit; line-height: 1.5; box-sizing: border-box;"><?php echo e(sval('whatsapp_message', $settingsRows, 'Hello Vyasa International School, I am interested in admissions and would like more information.')); ?></textarea>
                                <small style="display: block; color: #64748b; font-size: 0.78rem; margin-top: 5px;">
                                    This text is automatically pre-filled in the visitor's WhatsApp message box when they click the WhatsApp icon.
                                </small>
                            </div>

                            <!-- Live WhatsApp Click-to-Chat Test & Verification Container -->
                            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 16px 20px; display: flex; flex-direction: column; gap: 12px;">
                                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <span style="display: inline-flex; width: 32px; height: 32px; border-radius: 50%; background: #22c55e; color: white; align-items: center; justify-content: center; font-size: 1rem;">
                                            <i class="fa-brands fa-whatsapp"></i>
                                        </span>
                                        <div>
                                            <div style="font-weight: 700; color: #166534; font-size: 0.92rem;">WhatsApp API Click-to-Chat Verification</div>
                                            <div style="color: #15803d; font-size: 0.78rem;">Click the test button to verify the customer chat opens directly with this number:</div>
                                        </div>
                                    </div>
                                    <a id="waTestLink" href="#" target="_blank" rel="noopener noreferrer" style="background: #16a34a; color: white; display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.88rem; box-shadow: 0 2px 8px rgba(22, 163, 74, 0.25); transition: background 0.15s ease;">
                                        <i class="fa-brands fa-whatsapp" style="font-size: 1.1rem;"></i> Test WhatsApp Chat (Opens WhatsApp)
                                    </a>
                                </div>
                                <div style="background: white; border: 1px solid #dcfce7; border-radius: 6px; padding: 8px 12px; font-size: 0.8rem; color: #334155; word-break: break-all;">
                                    <strong>Generated API Endpoint:</strong> <code id="waApiEndpointPreview" style="color: #047857; margin-left: 6px;">https://wa.me/...</code>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- SECTION 3: Location & Google Map -->
                    <section id="settings-location" class="settings-card" style="margin: 0; background: white; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 4px 16px rgba(0,0,0,0.02); overflow: hidden;">
                        <div class="settings-card-header" style="padding: 20px 24px; border-bottom: 1px solid var(--border-color); background: #fafbfc; display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <h3 style="margin: 0 0 4px 0; font-size: 1.15rem; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-map-location-dot" style="color: #10b981; font-size: 1rem;"></i> Location & Google Map Embed
                                </h3>
                                <p style="margin: 0; color: #64748b; font-size: 0.85rem;">Google Maps iframe embed URL used on the Contact Us and Visit Booking pages.</p>
                            </div>
                            <span style="font-size: 0.75rem; font-weight: 600; color: #64748b; background: #f1f5f9; padding: 4px 10px; border-radius: 6px;">Group: contact</span>
                        </div>
                        <div class="settings-card-body" style="padding: 24px;">
                            <div class="settings-form-group" style="margin-bottom: 18px;">
                                <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                    Google Map Embed URL (<code>&lt;iframe src="..."&gt;</code>)
                                </label>
                                <input type="url" id="googleMapInput" name="settings[google_map_embed]" value="<?php echo e(sval('google_map_embed', $settingsRows)); ?>" placeholder="https://maps.google.com/maps?q=Vyasa+International+School...&output=embed" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; font-family: monospace; box-sizing: border-box;">
                                <small style="display: block; color: #94a3b8; font-size: 0.78rem; margin-top: 4px;">Paste the Google Maps embed link (must end with <code>&output=embed</code> or contain <code>google.com/maps/embed</code>).</small>
                            </div>

                            <!-- Live Map Preview Container -->
                            <div>
                                <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 8px;">Interactive Map Preview</label>
                                <div style="position: relative; width: 100%; height: 260px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
                                    <?php $mapEmbedUrl = sval('google_map_embed', $settingsRows); ?>
                                    <iframe id="mapPreviewIframe" src="<?php echo e($mapEmbedUrl); ?>" style="width: 100%; height: 100%; border: 0; display: <?php echo !empty($mapEmbedUrl) ? 'block' : 'none'; ?>;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                    <div id="mapPlaceholder" style="display: <?php echo empty($mapEmbedUrl) ? 'flex' : 'none'; ?>; width: 100%; height: 100%; align-items: center; justify-content: center; color: #94a3b8; font-size: 0.88rem; flex-direction: column; gap: 8px;">
                                        <i class="fa-solid fa-map-location-dot" style="font-size: 2rem; color: #cbd5e1;"></i>
                                        <span>No Google Maps embed URL specified. Enter a valid embed URL above to preview.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- SECTION 4: Social Media Channels -->
                    <section id="settings-social" class="settings-card" style="margin: 0; background: white; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 4px 16px rgba(0,0,0,0.02); overflow: hidden;">
                        <div class="settings-card-header" style="padding: 20px 24px; border-bottom: 1px solid var(--border-color); background: #fafbfc; display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <h3 style="margin: 0 0 4px 0; font-size: 1.15rem; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-share-nodes" style="color: #8b5cf6; font-size: 1rem;"></i> Social Media Channels
                                </h3>
                                <p style="margin: 0; color: #64748b; font-size: 0.85rem;">Official profiles linked across the website header topbar, floating buttons, and footer.</p>
                            </div>
                            <span style="font-size: 0.75rem; font-weight: 600; color: #64748b; background: #f1f5f9; padding: 4px 10px; border-radius: 6px;">Group: social</span>
                        </div>
                        <div class="settings-card-body" style="padding: 24px;">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <div class="settings-form-group">
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                        <i class="fa-brands fa-facebook" style="color: #1877f2; margin-right: 6px;"></i> Facebook Page URL
                                    </label>
                                    <input type="url" name="settings[social_facebook]" value="<?php echo e(sval('social_facebook', $settingsRows)); ?>" placeholder="https://facebook.com/vyasainternational" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box;">
                                </div>
                                <div class="settings-form-group">
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                        <i class="fa-brands fa-instagram" style="color: #e4405f; margin-right: 6px;"></i> Instagram Profile URL
                                    </label>
                                    <input type="url" name="settings[social_instagram]" value="<?php echo e(sval('social_instagram', $settingsRows)); ?>" placeholder="https://instagram.com/vyasainternational" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box;">
                                </div>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                                <div class="settings-form-group">
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                        <i class="fa-brands fa-youtube" style="color: #ff0000; margin-right: 6px;"></i> YouTube Channel URL
                                    </label>
                                    <input type="url" name="settings[social_youtube]" value="<?php echo e(sval('social_youtube', $settingsRows)); ?>" placeholder="https://youtube.com/@vyasainternational" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box;">
                                </div>
                                <div class="settings-form-group">
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                        <i class="fa-brands fa-linkedin" style="color: #0a66c2; margin-right: 6px;"></i> LinkedIn Profile URL
                                    </label>
                                    <input type="url" name="settings[social_linkedin]" value="<?php echo e(sval('social_linkedin', $settingsRows)); ?>" placeholder="https://linkedin.com/company/vyasainternational" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box;">
                                </div>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                <div class="settings-form-group">
                                    <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                        <i class="fa-brands fa-x-twitter" style="color: #0f172a; margin-right: 6px;"></i> X (Twitter) Profile URL
                                    </label>
                                    <input type="url" name="settings[social_twitter]" value="<?php echo e(sval('social_twitter', $settingsRows)); ?>" placeholder="https://x.com/vyasainternational" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box;">
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- SECTION 5: SEO & Search Metadata -->
                    <section id="settings-seo" class="settings-card" style="margin: 0; background: white; border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 4px 16px rgba(0,0,0,0.02); overflow: hidden;">
                        <div class="settings-card-header" style="padding: 20px 24px; border-bottom: 1px solid var(--border-color); background: #fafbfc; display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <h3 style="margin: 0 0 4px 0; font-size: 1.15rem; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-magnifying-glass" style="color: #f59e0b; font-size: 1rem;"></i> Global SEO & Meta Defaults
                                </h3>
                                <p style="margin: 0; color: #64748b; font-size: 0.85rem;">Default search engine title and snippet used when individual pages do not override them.</p>
                            </div>
                            <span style="font-size: 0.75rem; font-weight: 600; color: #64748b; background: #f1f5f9; padding: 4px 10px; border-radius: 6px;">Group: seo</span>
                        </div>
                        <div class="settings-card-body" style="padding: 24px;">
                            <div class="settings-form-group" style="margin-bottom: 18px;">
                                <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Default Meta Page Title</label>
                                <input type="text" name="settings[meta_title]" value="<?php echo e(sval('meta_title', $settingsRows)); ?>" placeholder="Vyasa International School & PU College | Bengaluru" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; box-sizing: border-box;">
                            </div>
                            <div class="settings-form-group">
                                <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">Default Meta Description</label>
                                <textarea name="settings[meta_description]" rows="3" placeholder="Brief search engine snippet describing institutional values, academics, and admissions" style="width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.92rem; font-family: inherit; line-height: 1.5; box-sizing: border-box;"><?php echo e(sval('meta_description', $settingsRows)); ?></textarea>
                            </div>
                        </div>
                    </section>

                </div>
            </form>

            <script>
            // Live map preview updater
            document.addEventListener('DOMContentLoaded', () => {
                const mapInput = document.getElementById('googleMapInput');
                const mapIframe = document.getElementById('mapPreviewIframe');
                const mapPlaceholder = document.getElementById('mapPlaceholder');

                if (mapInput && mapIframe && mapPlaceholder) {
                    mapInput.addEventListener('input', () => {
                        const url = mapInput.value.trim();
                        if (url && (url.startsWith('http://') || url.startsWith('https://'))) {
                            mapIframe.src = url;
                            mapIframe.style.display = 'block';
                            mapPlaceholder.style.display = 'none';
                        } else {
                            mapIframe.src = '';
                            mapIframe.style.display = 'none';
                            mapPlaceholder.style.display = 'flex';
                        }
                    });
                }

                // Live WhatsApp click-to-chat preview updater
                const waNum = document.getElementById('waNumberInput');
                const waMsg = document.getElementById('waMessageInput');
                const waLink = document.getElementById('waTestLink');
                const waPreview = document.getElementById('waApiEndpointPreview');

                function updateWaPreview() {
                    if (!waNum || !waLink || !waPreview) return;
                    let digits = (waNum.value || '').replace(/\D/g, '');
                    if (digits.length === 10) {
                        digits = '91' + digits;
                    }
                    const msg = (waMsg ? waMsg.value : '') || '';
                    const url = digits ? ('https://wa.me/' + digits + (msg ? '?text=' + encodeURIComponent(msg) : '')) : '#';
                    waLink.href = url;
                    waPreview.textContent = url;
                }

                if (waNum) waNum.addEventListener('input', updateWaPreview);
                if (waMsg) waMsg.addEventListener('input', updateWaPreview);
                updateWaPreview();

                // Interactive sidebar navigation with active indicator & smooth scroll
                const navItems = document.querySelectorAll('.settings-sidebar-nav li');
                const navLinks = document.querySelectorAll('.settings-sidebar-nav a');
                const sections = document.querySelectorAll('.settings-card');
                const STICKY_TOP_OFFSET = 96;

                navLinks.forEach(link => {
                    link.addEventListener('click', (e) => {
                        e.preventDefault();
                        const targetId = link.getAttribute('href').substring(1);
                        const targetSection = document.getElementById(targetId);

                        if (targetSection) {
                            window.scrollTo({
                                top: targetSection.offsetTop - STICKY_TOP_OFFSET,
                                behavior: 'smooth'
                            });

                            navItems.forEach(item => item.classList.remove('active'));
                            link.closest('li').classList.add('active');
                        }
                    });
                });

                // Scrollspy to auto-highlight active nav link on scroll
                window.addEventListener('scroll', () => {
                    const scrollPos = window.scrollY + STICKY_TOP_OFFSET + 20;
                    sections.forEach(section => {
                        const top = section.offsetTop;
                        const height = section.offsetHeight;
                        const id = section.getAttribute('id');

                        if (scrollPos >= top && scrollPos < top + height) {
                            navLinks.forEach(link => {
                                const li = link.closest('li');
                                if (link.getAttribute('href') === '#' + id) {
                                    li.classList.add('active');
                                } else {
                                    li.classList.remove('active');
                                }
                            });
                        }
                    });
                });
            });
            </script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
