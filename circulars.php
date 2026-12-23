<?php
// ========================================================
// VYASA - DYNAMIC SCHOOL CIRCULARS PAGE
// Powered by config/page_schemas.json & MySQL page_sections
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_title = "School Circulars - Vyasa";
$page_desc = "Stay updated with the latest school announcements, holiday declarations, academic schedules, and administrative policy updates.";
$active_nav = "circulars";
$extra_css = ['css/pages/home.css', 'css/pages/circulars.css?v=' . time()];

$sections = get_page_sections('circulars');

// 01. Hero Section
$hero = $sections['hero_section'] ?? ($sections['hero'] ?? []);
$heroTag       = $hero['tag'] ?? 'OFFICIAL ANNOUNCEMENTS';
$heroTitle     = $hero['title'] ?? 'School Circulars';
$heroSub       = $hero['subtitle'] ?? 'Stay updated with the latest school announcements, holiday declarations, academic schedules, and administrative policy updates.';
$parentName    = $hero['breadcrumb_parent'] ?? 'Parents Hub';
$parentLink    = $hero['breadcrumb_parent_link'] ?? 'parent.php';
$heroBg        = get_img($hero['bg_image'] ?? null, 'Images/Campus.webp', 'Vyasa Campus Background');

// 02. Circulars List Section
$listSec = $sections['circulars_list_section'] ?? ($sections['circulars_list'] ?? []);
$searchPlaceholder = $listSec['search_placeholder'] ?? 'Search circulars by keyword, grade, or topic...';

// Fetch Live Announcements & Circulars from MySQL Database
try {
    $pdo = get_db_connection();
    $dbAnnouncements = $pdo->query("SELECT * FROM announcements WHERE status = 'published' ORDER BY priority ASC, created_at DESC")->fetchAll();
} catch (Exception $e) {
    $dbAnnouncements = [];
}

$formattedDbCirculars = [];
foreach ($dbAnnouncements as $a) {
    $rawCat = trim($a['category'] ?? 'Academic');
    $rawLower = strtolower($rawCat);
    
    // Normalize to standard category & badge label
    if (in_array($rawLower, ['academic', 'cbse', 'cambridge', 'high', 'middle', 'primary', 'pu college', 'school'], true)) {
        $canonicalCategory = 'academic';
        $catLabel = ($rawLower !== 'academic' && !empty($rawCat)) ? ('ACADEMIC (' . strtoupper($rawCat) . ')') : 'ACADEMIC';
    } elseif (in_array($rawLower, ['events', 'sports', 'cultural'], true)) {
        $canonicalCategory = 'events';
        $catLabel = ($rawLower !== 'events' && !empty($rawCat)) ? ('EVENTS (' . strtoupper($rawCat) . ')') : 'EVENTS';
    } elseif (in_array($rawLower, ['admin', 'administrative', 'policy', 'transport'], true)) {
        $canonicalCategory = 'admin';
        $catLabel = 'ADMINISTRATIVE';
    } elseif (in_array($rawLower, ['holidays', 'holiday'], true)) {
        $canonicalCategory = 'holidays';
        $catLabel = 'HOLIDAYS';
    } else {
        $canonicalCategory = 'all';
        $catLabel = (!empty($rawCat) && $rawLower !== 'all') ? strtoupper($rawCat) : 'GENERAL NOTICE';
    }

    $formattedDbCirculars[] = [
        'category'        => $canonicalCategory,
        'category_label'  => $catLabel,
        'published_date'  => 'Published on ' . date('F j, Y', strtotime($a['created_at'])),
        'has_attachment'  => !empty($a['file_path']) ? 'yes' : 'no',
        'title'           => $a['title'],
        'description'     => $a['description'],
        'full_details'    => !empty($a['full_details']) ? $a['full_details'] : $a['description'],
        'attachment_name' => !empty($a['file_path']) ? basename($a['file_path']) : '',
        'attachment_link' => !empty($a['file_path']) ? asset_url($a['file_path']) : ($a['button_url'] ?? '#'),
        'read_more_link'  => !empty($a['button_url']) ? $a['button_url'] : '#'
    ];
}

$fallbackCirculars = !empty($listSec['circulars']) && is_array($listSec['circulars']) ? $listSec['circulars'] : [
    [
        'category' => 'academic',
        'category_label' => 'ACADEMIC',
        'published_date' => 'Published on August 10, 2026',
        'has_attachment' => 'yes',
        'title' => 'Mid-Term Examination Schedule — Grade 6 to 10',
        'description' => 'The syllabus and date sheet for the upcoming Mid-Term examinations starting from September 14, 2026 have been finalized. Please ensure regular attendance and preparation. Practical assessment dates will be declared by respective subject mentors next week.',
        'attachment_name' => 'Mid-Term_Schedule_Grades_6_10.pdf',
        'attachment_link' => '#',
        'read_more_link' => '#'
    ],
    [
        'category' => 'events',
        'category_label' => 'EVENTS',
        'published_date' => 'Published on August 8, 2026',
        'has_attachment' => 'yes',
        'title' => 'Annual Sports Day 2026 — Student Registration Open',
        'description' => "Vyasa's grand annual sports meet is scheduled for October 10, 2026. Registrations are officially open for athletic track events, basketball, football, and yoga demonstrations. Interested students should submit consent slips to their class teachers.",
        'attachment_name' => 'Sports_Day_Consent_Form_2026.pdf',
        'attachment_link' => '#',
        'read_more_link' => '#'
    ],
    [
        'category' => 'admin',
        'category_label' => 'ADMINISTRATIVE',
        'published_date' => 'Published on August 5, 2026',
        'has_attachment' => 'no',
        'title' => 'Revised School Timings Effective September 2026',
        'description' => 'In alignment with local transport estate parameters and the cooler autumn season, morning assembly timings will shift. School operations will begin at 8:15 AM and conclude at 2:45 PM. Bus routes will adjust pickup schedules accordingly.',
        'attachment_name' => '',
        'attachment_link' => '#',
        'read_more_link' => '#'
    ],
    [
        'category' => 'holidays',
        'category_label' => 'HOLIDAYS',
        'published_date' => 'Published on August 3, 2026',
        'has_attachment' => 'yes',
        'title' => 'Independence Day Celebration & Holiday Notice',
        'description' => 'The school will host an official flag hoisting ceremony on August 15, 2026 at 8:30 AM. Attendance is mandatory for Grades 8-12. Following the ceremony, the institution will observe an official holiday. Buses will run on a half-day route plan.',
        'attachment_name' => 'Independence_Day_Route_Schedule.pdf',
        'attachment_link' => '#',
        'read_more_link' => '#'
    ],
    [
        'category' => 'academic',
        'category_label' => 'ACADEMIC',
        'published_date' => 'Published on July 28, 2026',
        'has_attachment' => 'no',
        'title' => 'Parent-Teacher Meeting Schedule — Term 1 Performance',
        'description' => 'Our first parent-teacher interaction for academic year 2026-27 is scheduled for Saturday, August 22, 2026. Interactive time-slots must be booked beforehand through the Parents Hub online portal scheduler.',
        'attachment_name' => '',
        'attachment_link' => '#',
        'read_more_link' => '#'
    ],
    [
        'category' => 'events',
        'category_label' => 'EVENTS',
        'published_date' => 'Published on July 25, 2026',
        'has_attachment' => 'yes',
        'title' => 'Inter-School Science Exhibition Registration & Guidelines',
        'description' => 'Budding inventors and young scientists are invited to register for the upcoming regional science conference hosted at our main city campus. The project themes center around sustainability, robotics, and water treatment.',
        'attachment_name' => 'Science_Exhib_Guidelines_Form.pdf',
        'attachment_link' => '#',
        'read_more_link' => '#'
    ]
];

$circulars = !empty($formattedDbCirculars) ? array_merge($formattedDbCirculars, $fallbackCirculars) : $fallbackCirculars;

$totalCirculars = count($circulars);
$perPage = 6;
$totalPages = max(1, (int)ceil($totalCirculars / $perPage));

require_once __DIR__ . '/includes/header.php';
?>

    <!-- 01. Hero Section -->
    <section class="hero-section circulars-hero-section" style="background: url('<?php echo asset_url($heroBg['src']); ?>') no-repeat center center/cover;">
        <div class="hero-overlay" style="background: linear-gradient(to right, rgba(15, 58, 97, 0.95) 0%, rgba(15, 58, 97, 0.8) 50%, rgba(15, 58, 97, 0.5) 100%);"></div>
        <div class="container hero-container">
            <!-- Navigation Bar -->
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <!-- Header Content -->
            <div class="circulars-hero-content" style="margin-top: 60px; padding-bottom: 60px;">
                <div class="circulars-breadcrumb" style="margin-bottom: 20px; font-size: 14px; color: #e5e7eb;">
                    <a href="<?php echo BASE_URL; ?>/index.php" style="color: #e5e7eb; text-decoration: none; transition: color 0.3s ease;">Home</a> &gt; 
                    <a href="<?php echo BASE_URL . '/' . ltrim(e($parentLink), '/'); ?>" style="color: #e5e7eb; text-decoration: none; transition: color 0.3s ease;"><?php echo e($parentName); ?></a> &gt; 
                    <span style="color: #fbbf24; font-weight: 500;"><?php echo e($heroTitle); ?></span>
                </div>
                <div class="circulars-tag" style="font-size: 12px; font-weight: 800; color: #fbbf24; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; display: inline-block;">
                    <?php echo e($heroTag); ?>
                </div>
                <h1 class="circulars-title" style="font-size: 48px; font-weight: 800; color: #ffffff; margin-bottom: 15px; line-height: 1.2;">
                    <?php echo e($heroTitle); ?>
                </h1>
                <p class="circulars-subtitle" style="font-size: 16px; color: #f3f4f6; max-width: 700px; line-height: 1.6;">
                    <?php echo e($heroSub); ?>
                </p>
            </div>
        </div>
    </section>

    <!-- 02. List Section -->
    <section class="circulars-list-section">
        <div class="container">
            <!-- Filter Row -->
            <div class="circulars-filter-row">
                <div class="circulars-search-box">
                    <svg class="circulars-search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    <input type="text" id="circular-search-input" placeholder="<?php echo e($searchPlaceholder); ?>">
                </div>
                <div class="circulars-select-box">
                    <select id="circular-category-select">
                        <option value="">All Categories</option>
                        <option value="academic">Academic</option>
                        <option value="events">Events</option>
                        <option value="administrative">Administrative</option>
                        <option value="holidays">Holidays</option>
                    </select>
                    <svg class="circulars-select-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <div class="circulars-select-box">
                    <select id="circular-sort-select">
                        <option value="latest">Latest First</option>
                        <option value="oldest">Oldest First</option>
                    </select>
                    <svg class="circulars-select-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
                <button class="circulars-filter-btn" id="circular-filter-btn">Filter</button>
            </div>

            <!-- Circular Cards Container -->
            <div class="circular-cards" id="circular-cards-container">
                <?php foreach ($circulars as $idx => $item): 
                    $catClass = strtolower(trim($item['category'] ?? 'academic'));
                    if ($catClass === 'administrative') {
                        $catClass = 'admin';
                    }
                    $catLabel = !empty($item['category_label']) ? $item['category_label'] : strtoupper($item['category'] ?? 'ACADEMIC');
                    $dateStr  = $item['published_date'] ?? '';
                    $hasAttach = strtolower(trim((string)($item['has_attachment'] ?? 'no'))) === 'yes' || !empty($item['attachment_name']);
                    $attachName = $item['attachment_name'] ?? '';
                    $attachLink = !empty($item['attachment_link']) ? $item['attachment_link'] : '#';
                    $readLink   = !empty($item['read_more_link']) ? $item['read_more_link'] : '#';
                ?>
                <!-- Card <?php echo ($idx + 1); ?> -->
                <div class="circular-card" 
                     data-category="<?php echo e($catClass); ?>"
                     data-title="<?php echo e($item['title'] ?? ''); ?>"
                     data-date="<?php echo e($dateStr); ?>"
                     data-badge="<?php echo e($catLabel); ?>"
                     data-badge-class="<?php echo e($catClass); ?>"
                     data-desc="<?php echo e($item['description'] ?? ''); ?>"
                     data-full-details="<?php echo e(!empty($item['full_details']) ? $item['full_details'] : ($item['description'] ?? '')); ?>"
                     data-attach-name="<?php echo e($attachName); ?>"
                     data-attach-link="<?php echo e($attachLink); ?>"
                     data-read-link="<?php echo e($readLink); ?>">
                    <div class="circular-card-top">
                        <div class="circular-card-meta">
                            <span class="circular-badge <?php echo e($catClass); ?>"><?php echo e($catLabel); ?></span>
                            <span class="circular-date">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.75;"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                <?php echo e($dateStr); ?>
                            </span>
                        </div>
                        <?php if ($hasAttach): ?>
                        <div class="circular-attachment-badge">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path></svg>
                            Attachment Included
                        </div>
                        <?php endif; ?>
                    </div>
                    <h3><?php echo e($item['title'] ?? ''); ?></h3>
                    <p class="circular-desc"><?php echo e($item['description'] ?? ''); ?></p>
                    
                    <?php if (!empty($attachName)): ?>
                    <div class="circular-attachment-box">
                        <div class="circular-attachment-info">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ea3636" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                            <span><?php echo e($attachName); ?></span>
                        </div>
                        <a href="<?php echo e($attachLink); ?>" target="_blank" class="circular-download-link">Download PDF</a>
                    </div>
                    <?php endif; ?>
                    
                    <button type="button" class="circular-read-more" 
                            data-title="<?php echo e($item['title'] ?? ''); ?>"
                            data-date="<?php echo e($dateStr); ?>"
                            data-badge="<?php echo e($catLabel); ?>"
                            data-badge-class="<?php echo e($catClass); ?>"
                            data-desc="<?php echo e($item['description'] ?? ''); ?>"
                            data-full-details="<?php echo e(!empty($item['full_details']) ? $item['full_details'] : ($item['description'] ?? '')); ?>"
                            data-attach-name="<?php echo e($attachName); ?>"
                            data-attach-link="<?php echo e($attachLink); ?>"
                            data-ext-link="<?php echo (!empty($item['read_more_link']) && !in_array($item['read_more_link'], ['#', '', 'circulars.php'], true)) ? e($item['read_more_link']) : ''; ?>">
                        <span>Read Full Announcement</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Dynamic Pagination Container -->
            <div class="circulars-pagination" id="circularsPagination" data-per-page="<?php echo $perPage; ?>">
                <!-- Generated dynamically by js/circulars.js based on live card count and active filters -->
            </div>
        </div>
    </section>

    <!-- Announcement Reader Modal (Standalone body-level element for proper viewport centering) -->
    <div class="circular-modal-overlay" id="announcementReaderModal" aria-hidden="true">
        <div class="circular-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="modalAnnTitle">
            <!-- Brand Top Accent Line -->
            <div style="width: 100%; height: 5px; background: linear-gradient(90deg, #ea3636, #fca311, #0b3a62); flex-shrink: 0;"></div>

            <!-- Close Button (Fixed Top-Right) -->
            <button type="button" id="closeAnnouncementModalBtn" aria-label="Close modal" 
                    style="position: absolute; top: 18px; right: 20px; width: 34px; height: 34px; border-radius: 50%; background: #f1f5f9; border: 1px solid #e2e8f0; color: #475569; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 20px; line-height: 1; transition: all 0.2s ease; z-index: 10;">
                &times;
            </button>

            <!-- Scrollable Modal Content -->
            <div class="circular-modal-scrollable">
                <!-- Meta Top (Badge & Date) -->
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 14px; flex-wrap: wrap; padding-right: 40px;">
                    <span id="modalAnnBadge" class="circular-badge academic" style="margin: 0;">ACADEMIC</span>
                    <span id="modalAnnDate" class="circular-date" style="margin: 0; font-size: 13.5px; color: #64748b;"></span>
                </div>

                <!-- Title -->
                <h2 id="modalAnnTitle" style="font-size: 22px; font-weight: 700; color: #0f3a61; margin: 0 0 16px 0; line-height: 1.35; font-family: 'Poppins', sans-serif;"></h2>

                <!-- Divider -->
                <div style="height: 1px; background: #e2e8f0; margin-bottom: 18px;"></div>

                <!-- Short Summary / Scope (if any) -->
                <div id="modalAnnSummary" style="font-size: 13.5px; font-weight: 600; color: #475569; margin-bottom: 16px; padding: 10px 14px; background: #f8fafc; border-left: 3px solid #002b7f; border-radius: 4px; display: none;"></div>

                <!-- Full Body Description -->
                <div id="modalAnnDesc" style="font-size: 15px; line-height: 1.75; color: #334155; white-space: pre-wrap; word-break: break-word; margin-bottom: 24px; font-family: 'Geist', sans-serif;"></div>

                <!-- Attachment Box -->
                <div id="modalAnnAttachment" style="display: none; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 12px; font-weight: 600; color: #1e293b; font-size: 14px; min-width: 0;">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ea3636" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        <span id="modalAnnAttachName" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 320px;"></span>
                    </div>
                    <a id="modalAnnAttachBtn" href="#" target="_blank" style="display: inline-flex; align-items: center; gap: 8px; padding: 9px 18px; border-radius: 20px; font-size: 13px; font-weight: 600; background: #002b7f; color: #fff; text-decoration: none; transition: background 0.2s;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                        Download Official Document
                    </a>
                </div>

                <!-- External Link Box -->
                <div id="modalAnnExtBox" style="display: none; margin-bottom: 20px;">
                    <a id="modalAnnExtBtn" href="#" target="_blank" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 20px; font-size: 13.5px; font-weight: 600; background: #ea3636; color: #fff; text-decoration: none;">
                        <span>Visit Official Portal / Page</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                    </a>
                </div>

                <!-- Footer Action -->
                <div style="display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #f1f5f9; padding-top: 18px; margin-top: 12px;">
                    <button type="button" id="modalDismissBtn" style="padding: 9px 24px; border-radius: 20px; background: #f1f5f9; border: 1px solid #cbd5e1; color: #475569; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.2s ease;">Close Notice</button>
                </div>
            </div>
        </div>
    </div>
        </div>
    </section>

    <!-- Client-Side Circular Filter & Search Script -->
    <script src="<?php echo BASE_URL; ?>/js/circulars.js?v=<?php echo time(); ?>"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
