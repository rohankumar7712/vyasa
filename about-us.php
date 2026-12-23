<?php
// ========================================================
// VYASA - DYNAMIC ABOUT US PAGE
// Powered by config/page_schemas.json & MySQL page_sections
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_title = "About Us - Legacy, Vision & Leadership";
$page_desc = "Discover Vyasa's 20+ year legacy of academic excellence, our foundational vision, mission, and distinguished leadership.";
$active_nav = "about";
$extra_css = ['css/pages/home.css'];

$aboutSections = get_page_sections('about-us');

// 01. Hero Section
$hero = $aboutSections['hero_section'] ?? ($aboutSections['hero'] ?? []);
$heroTitle = $hero['title'] ?? 'About Vyasa International School';
$heroDesc = $hero['description'] ?? 'A distinguished K-12 learning institution committed to academic eminence, comprehensive global readiness, and grounding in true values. We nurture the standard-bearers of tomorrow.';
$heroBg = get_img($hero['bg_image'] ?? null, 'Images/Campus.webp', 'Vyasa Campus Grounds');

// 02. Milestones Section
$milestones_sec = $aboutSections['milestones_section'] ?? ($aboutSections['milestones'] ?? []);
$mSubtitle = $milestones_sec['subtitle'] ?? 'OUR MILESTONES';
$mTitle = $milestones_sec['title'] ?? 'Two Decades of Transformative Education';
$mItems = !empty($milestones_sec['timeline_items']) && is_array($milestones_sec['timeline_items']) ? $milestones_sec['timeline_items'] : [];

// 03. Vision & Mission Section
$vm = $aboutSections['vision_mission_section'] ?? ($aboutSections['vision_mission'] ?? []);
$visTitle = $vm['vision_title'] ?? 'OUR VISION';
$visQuote = $vm['vision_quote'] ?? 'To be a globally recognized institution nurturing future-ready leaders grounded in Indian values.';
$visDesc  = $vm['vision_desc'] ?? 'We aspire to design a dynamic learning environment where innovation meets heritage, enabling students to step confidently onto the world stage while respecting their roots.';
$misTitle = $vm['mission_title'] ?? 'OUR MISSION';
$misQuote = $vm['mission_quote'] ?? 'To provide transformative education through innovation, inclusivity, and excellence.';
$misDesc  = $vm['mission_desc'] ?? 'We execute this by incorporating advanced technology systems, promoting active peer collaboration, practicing deep empathetic pastoral care, and fostering creative student initiative.';

// 04. Chairman's Address Section
$chair = $aboutSections['chairmans_address_section'] ?? ($aboutSections['chairmans_address'] ?? []);
$chairSub = $chair['subtitle'] ?? 'LEADERSHIP';
$chairTitle = $chair['title'] ?? "Chairman's Address";
$chairQuote = $chair['quote'] ?? 'We believe that education must extend far beyond the limits of books. It is our duty to raise human beings who have the courage to question, innovate, and lead with empathy.';
$chairDesc = $chair['description'] ?? 'Our commitment over the last two decades has been to establish an absolute standard of educational trust. We design our curriculum to unleash the natural spark within every child, providing resources that rival top institutes internationally.';
$chairName = $chair['author_name'] ?? 'Sri. Vishwanath Hegde';
$chairRole = $chair['author_role'] ?? 'FOUNDING CHAIRMAN, VYASA GROUP';
$chairImgGroup = get_img($chair['image'] ?? null, 'Images/CHAIRPERSON.webp', 'Chairman Sri. Vishwanath Hegde');

// 05. Principal's Welcome Section
$prin = $aboutSections['principals_welcome_section'] ?? ($aboutSections['principals_welcome'] ?? []);
$prinSub = $prin['subtitle'] ?? 'PHILOSOPHY';
$prinTitle = $prin['title'] ?? "Principal's Welcome";
$prinQuote = $prin['quote'] ?? 'An active mind flourishes in a joyful, creative, and physically safe space. We invite every student to explore their dreams with confidence.';
$prinDesc = $prin['description'] ?? 'Through our custom student-centered teaching models, we empower each student to realize their distinct rhythm. At Vyasa, classical values harmonize with coding, robotics, and athletic training to craft truly complete individuals.';
$prinName = $prin['author_name'] ?? 'Ms. Revathi Raju';
$prinRole = $prin['author_role'] ?? 'PRINCIPAL & MANAGING DIRECTOR';
$prinImgGroup = get_img($prin['image'] ?? null, 'Images/Ms. Revathi Raju.webp', 'Principal Ms. Revathi Raju');

// 06. Core Pillars Section
$pillars_sec = $aboutSections['core_pillars_section'] ?? ($aboutSections['core_pillars'] ?? []);
$pilSub = $pillars_sec['subtitle'] ?? 'OUR CORE PILLARS';
$pilTitle = $pillars_sec['title'] ?? 'The Foundations We Stand On';
$pilItems = !empty($pillars_sec['pillars']) && is_array($pillars_sec['pillars']) ? $pillars_sec['pillars'] : [];
$defaultPillarIcons = [
    '<svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 12l2 2 4-4"></path></svg>',
    '<svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>',
    '<svg viewBox="0 0 24 24"><path d="M9 18h6"></path><path d="M10 22h4"></path><path d="M15.09 14c.18-.98.65-1.74 1.41-2.5A6 6 0 1 0 7.5 11.5c.76.76 1.23 1.52 1.41 2.5"></path></svg>',
    '<svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
    '<svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>',
    '<svg viewBox="0 0 24 24"><path d="M2 20h20"></path><path d="M5 20V12l-2 2l3-7l4 4l2-6l2 6l4-4l3 7l-2-2v8"></path></svg>'
];

// 07. Leadership Team Section
$team_sec = $aboutSections['leadership_team_section'] ?? ($aboutSections['leadership_team'] ?? []);
$teamSub = $team_sec['subtitle'] ?? 'ACADEMIC BOARD';
$teamTitle = $team_sec['title'] ?? 'Our Leadership Team';
$teamMembers = !empty($team_sec['team_members']) && is_array($team_sec['team_members']) ? $team_sec['team_members'] : [];

// 08. Advisory Board Section
$advisory_sec = $aboutSections['advisory_board_section'] ?? ($aboutSections['advisory_board'] ?? []);
$advSub = $advisory_sec['subtitle'] ?? 'GOVERNANCE';
$advTitle = $advisory_sec['title'] ?? 'Our Advisory Board';
$advDesc = $advisory_sec['description'] ?? 'A distinguished panel of visionaries, industry leaders, and global educators shaping academic policies and strategic growth at Vyasa International School.';
$advisorsList = !empty($advisory_sec['advisors']) && is_array($advisory_sec['advisors']) ? $advisory_sec['advisors'] : [];

// 09. Awards Section
$awards_sec = $aboutSections['awards_section'] ?? ($aboutSections['awards'] ?? []);
$awSub = $awards_sec['subtitle'] ?? 'LAURELS';
$awTitle = $awards_sec['title'] ?? 'Awards & Recognition';
$awDesc = $awards_sec['description'] ?? 'Our unyielding pursuit of academic, technical, and holistic superiority has earned Vyasa prestigious accolades over the years.';
$awardsList = !empty($awards_sec['awards']) && is_array($awards_sec['awards']) ? $awards_sec['awards'] : [];
$getAwardIcon = function(array $aw, int $idx): array {
    $iconKey = strtolower(trim($aw['icon'] ?? ($aw['icon_type'] ?? '')));
    if ($iconKey === 'trophy') {
        return [
            'class' => 'bg-red-light',
            'svg' => '<svg class="icon-red" viewBox="0 0 24 24" fill="currentColor"><path d="M20 7h-2V4a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1v3H4a1 1 0 0 0-1 1c0 1.5.1 4.5 2 6.5a4.2 4.2 0 0 0 2.8 1.1h1.5c.8 1.3 2 2.3 3.7 2.8V20H11a1 1 0 0 0 0 2h2a1 1 0 0 0 0-2h-2v-2.1c1.7-.5 2.9-1.5 3.7-2.8h1.5a4.2 4.2 0 0 0 2.8-1.1c1.9-2 2-5 2-6.5a1 1 0 0 0-1-1zM5 13.1C3.8 11.8 3.8 9.6 3.8 8h2.2v4a8 8 0 0 0-.2 1.9c-.3-.2-.5-.5-.8-.8zM18.8 8c0 1.6 0 3.8-1.2 5.1-.3.3-.5.6-.8.8a8 8 0 0 0-.2-1.9V8h2.2z"/></svg>'
        ];
    }
    if ($iconKey === 'star') {
        return [
            'class' => 'bg-gold-light',
            'svg' => '<svg class="icon-gold" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>'
        ];
    }
    if ($iconKey === 'globe') {
        return [
            'class' => 'bg-blue-light',
            'svg' => '<svg class="icon-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>'
        ];
    }
    if ($iconKey === 'leaf' || $iconKey === 'green' || $iconKey === 'eco') {
        return [
            'class' => 'bg-green-light',
            'svg' => '<svg class="icon-green" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 12l2 2 4-4"></path></svg>'
        ];
    }
    if ($iconKey === 'medal' || $iconKey === 'sports') {
        return [
            'class' => 'bg-gold-light',
            'svg' => '<svg class="icon-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>'
        ];
    }
    if ($iconKey === 'heart' || $iconKey === 'care') {
        return [
            'class' => 'bg-blue-light',
            'svg' => '<svg class="icon-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>'
        ];
    }

    $title = strtolower($aw['title'] ?? '');
    if (str_contains($title, 'stem') || str_contains($title, 'robotic') || str_contains($title, 'science')) {
        return [
            'class' => 'bg-gold-light',
            'svg' => '<svg class="icon-gold" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>'
        ];
    }
    if (str_contains($title, 'global') || str_contains($title, 'pedagogy') || str_contains($title, 'cambridge')) {
        return [
            'class' => 'bg-blue-light',
            'svg' => '<svg class="icon-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>'
        ];
    }
    if (str_contains($title, 'green') || str_contains($title, 'eco') || str_contains($title, 'sustain')) {
        return [
            'class' => 'bg-green-light',
            'svg' => '<svg class="icon-green" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 12l2 2 4-4"></path></svg>'
        ];
    }
    if (str_contains($title, 'sport') || str_contains($title, 'athletic')) {
        return [
            'class' => 'bg-gold-light',
            'svg' => '<svg class="icon-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>'
        ];
    }
    if (str_contains($title, 'pastoral') || str_contains($title, 'well-being') || str_contains($title, 'mental') || str_contains($title, 'care')) {
        return [
            'class' => 'bg-blue-light',
            'svg' => '<svg class="icon-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>'
        ];
    }
    $defaults = [
        0 => [
            'class' => 'bg-red-light',
            'svg' => '<svg class="icon-red" viewBox="0 0 24 24" fill="currentColor"><path d="M20 7h-2V4a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1v3H4a1 1 0 0 0-1 1c0 1.5.1 4.5 2 6.5a4.2 4.2 0 0 0 2.8 1.1h1.5c.8 1.3 2 2.3 3.7 2.8V20H11a1 1 0 0 0 0 2h2a1 1 0 0 0 0-2h-2v-2.1c1.7-.5 2.9-1.5 3.7-2.8h1.5a4.2 4.2 0 0 0 2.8-1.1c1.9-2 2-5 2-6.5a1 1 0 0 0-1-1zM5 13.1C3.8 11.8 3.8 9.6 3.8 8h2.2v4a8 8 0 0 0-.2 1.9c-.3-.2-.5-.5-.8-.8zM18.8 8c0 1.6 0 3.8-1.2 5.1-.3.3-.5.6-.8.8a8 8 0 0 0-.2-1.9V8h2.2z"/></svg>'
        ],
        1 => [
            'class' => 'bg-gold-light',
            'svg' => '<svg class="icon-gold" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>'
        ],
        2 => [
            'class' => 'bg-blue-light',
            'svg' => '<svg class="icon-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>'
        ],
        3 => [
            'class' => 'bg-green-light',
            'svg' => '<svg class="icon-green" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 12l2 2 4-4"></path></svg>'
        ],
        4 => [
            'class' => 'bg-gold-light',
            'svg' => '<svg class="icon-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>'
        ],
        5 => [
            'class' => 'bg-blue-light',
            'svg' => '<svg class="icon-blue" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>'
        ]
    ];
    return $defaults[$idx % count($defaults)];
};

// 10. The Vyasa Advantage Section
$adv_sec = $aboutSections['advantage_section'] ?? ($aboutSections['advantage'] ?? []);
$vySub = $adv_sec['subtitle'] ?? 'THE VYASA ADVANTAGE';
$vyTitle = $adv_sec['title'] ?? 'Why Families Choose Vyasa';
$advList = !empty($adv_sec['advantages']) && is_array($adv_sec['advantages']) ? $adv_sec['advantages'] : [];
$defaultAdvIcons = [
    '<svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>',
    '<svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>',
    '<svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>',
    '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>',
    '<svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>',
    '<svg viewBox="0 0 24 24"><circle cx="13.5" cy="5.5" r="2.5"></circle><circle cx="6" cy="12" r="3"></circle><circle cx="18" cy="12" r="3"></circle><circle cx="13.5" cy="18.5" r="2.5"></circle><path d="M6 12h12"></path></svg>',
    '<svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>',
    '<svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 12l2 2 4-4"></path></svg>'
];

// 11. CTA Section
$cta_sec = $aboutSections['cta_section'] ?? ($aboutSections['cta'] ?? []);
$ctaTitle = $cta_sec['title'] ?? 'Begin Your Journey with Us';
$ctaDesc  = $cta_sec['description'] ?? 'Explore our academic programmes and see how our educators bring the curriculum to life.';
$ctaBtn1  = get_btn($cta_sec['primary_button'] ?? null, 'Apply Online', 'admissions.php');
$ctaBtn2  = get_btn($cta_sec['secondary_button'] ?? null, 'Schedule a Visit', 'contact-us.php#tour');

// 12. Chronology Section
$chrono_sec = $aboutSections['chronology_section'] ?? ($aboutSections['chronology'] ?? []);
$chSub = $chrono_sec['subtitle'] ?? 'OUR CHRONOLOGY';
$chTitle = $chrono_sec['title'] ?? 'Timeline of Milestones';
$chDesc = $chrono_sec['description'] ?? 'Reflecting on twenty years of visionary K-12 learning, standard-setting board results, and community leadership.';
$chMilestones = !empty($chrono_sec['milestones']) && is_array($chrono_sec['milestones']) ? $chrono_sec['milestones'] : [];

// 13. Social Responsibility Section
$sr_sec = $aboutSections['social_responsibility_section'] ?? ($aboutSections['social_responsibility'] ?? []);
$srSub = $sr_sec['subtitle'] ?? 'CITIZENSHIP';
$srTitle = $sr_sec['title'] ?? 'Social Responsibility';
$srDesc = $sr_sec['description'] ?? 'True education breeds deep empathetic awareness. At Vyasa, we actively model and participate in community building, ecological initiatives, and rural academic outreach.';
$srCardTitle = $sr_sec['card_title'] ?? 'Green Campus, Clean Earth';
$srCardDesc = $sr_sec['card_desc'] ?? 'Through active recycling audits, full solar energy harvesting, and student-driven organic gardening, we foster a deep connection with nature.';
$srBullets = !empty($sr_sec['bullets']) && is_array($sr_sec['bullets']) ? $sr_sec['bullets'] : [];
$srImgGroup = get_img($sr_sec['image'] ?? null, 'Images/organic gardening.webp', 'Students and teachers gardening');

// 14. Careers Section
$careers_sec = $aboutSections['careers_section'] ?? ($aboutSections['careers'] ?? []);
$carSub = $careers_sec['subtitle'] ?? 'CAREERS';
$carTitle = $careers_sec['title'] ?? 'Join the Vyasa Family';
$carDesc = $careers_sec['description'] ?? "We are constantly seeking passionate, certified, and empathetic educators who wish to redefine K-12 learning pathways. Explore our active openings and contribute to raising tomorrow's standard-bearers.";
$inqTitle = $careers_sec['inquiry_title'] ?? 'General Inquiry';
$inqDesc = $careers_sec['inquiry_desc'] ?? "Don't see your specific role? Send your CV directly to our HR team for future pipeline updates.";
$inqBtn = get_btn($careers_sec['inquiry_button'] ?? null, 'Upload Resume / CV', 'careers.php#inquiry');
$openings = !empty($careers_sec['openings']) && is_array($careers_sec['openings']) ? $careers_sec['openings'] : [];

// 15. Contact Section
$contact_sec = $aboutSections['contact_section'] ?? ($aboutSections['contact'] ?? []);
$conSub = $contact_sec['subtitle'] ?? 'GET IN TOUCH';
$conTitle = $contact_sec['title'] ?? 'Contact Leadership & Administration';
$conDesc = $contact_sec['description'] ?? 'Direct, immediate lines of communication with our admissions team, dean of studies, or student-wellbeing desk.';
$formTitle = $contact_sec['form_title'] ?? 'Send an Enquiry';
$infoBlocks = !empty($contact_sec['info_blocks']) && is_array($contact_sec['info_blocks']) ? $contact_sec['info_blocks'] : [];
$mapImg = get_img($contact_sec['map_image'] ?? null, 'Images/campusmap.webp', 'Map Location');

require_once __DIR__ . '/includes/header.php';
?>

    <!-- 01. Hero Section -->
    <section class="about-hero-section section" style="background: url('<?php echo asset_url($heroBg['src']); ?>') no-repeat center center/cover;">
        <div class="hero-overlay"></div>
        <div class="container hero-container">
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <div class="about-hero-content">
                <h1 class="about-main-heading"><?php echo e($heroTitle); ?></h1>
                <p class="about-description">
                    <?php echo e($heroDesc); ?>
                </p>
            </div>
        </div>
    </section>
    
    <!-- 02. Milestones Section -->
    <section id="milestones" class="about-milestones-section section">
        <div class="container">
            <span class="section-subtitle"><?php echo e($mSubtitle); ?></span>
            <h2 class="section-title text-white"><?php echo render_heading_with_breaks($mTitle); ?></h2>
            <div class="v-timeline-container">
                <div class="v-timeline-line"></div>
                
                <?php foreach ($mItems as $idx => $item): 
                    $pos = !empty($item['position']) ? $item['position'] : ($idx % 2 === 0 ? 'left' : 'right');
                ?>
                <div class="v-timeline-item <?php echo e($pos); ?>">
                    <div class="v-timeline-content">
                        <h3 class="v-timeline-year"><?php echo e($item['year'] ?? ''); ?></h3>
                        <h4 class="v-timeline-title"><?php echo e($item['title'] ?? ''); ?></h4>
                        <p class="v-timeline-desc"><?php echo e($item['desc'] ?? ''); ?></p>
                    </div>
                    <div class="v-timeline-node"></div>
                </div>
                <?php endforeach; ?>
                
            </div>
        </div>
    </section>

    <!-- 03. Vision & Mission Section -->
    <section class="about-vision-mission-section section">
        <div class="container">
            <div class="vm-grid">
                <!-- Vision Card -->
                <div class="vm-card light-card">
                    <div class="vm-header">
                        <span class="vm-dot red-dot"></span>
                        <h3 class="vm-title"><?php echo e($visTitle); ?></h3>
                    </div>
                    <p class="vm-quote">"<?php echo e(trim($visQuote, '"')); ?>"</p>
                    <p class="vm-desc"><?php echo e($visDesc); ?></p>
                </div>
                
                <!-- Mission Card -->
                <div class="vm-card dark-card">
                    <div class="vm-header">
                        <span class="vm-dot gold-dot"></span>
                        <h3 class="vm-title text-white"><?php echo e($misTitle); ?></h3>
                    </div>
                    <p class="vm-quote text-gold">"<?php echo e(trim($misQuote, '"')); ?>"</p>
                    <p class="vm-desc text-light"><?php echo e($misDesc); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- 04. Leadership Section 1 (Chairman) -->
    <section class="leadership-section bg-light section">
        <div class="container">
            <div class="about-leadership-grid">
                <div class="leadership-image">
                    <img src="<?php echo asset_url($chairImgGroup['src']); ?>" alt="<?php echo e($chairImgGroup['alt']); ?>">
                </div>
                <div class="leadership-content">
                    <span class="badge-red"><?php echo e($chairSub); ?></span>
                    <h2 class="leadership-title"><?php echo render_heading_with_breaks($chairTitle); ?></h2>
                    <blockquote class="leadership-quote">
                        "<?php echo e(trim($chairQuote, '"')); ?>"
                    </blockquote>
                    <p class="leadership-desc">
                        <?php echo e($chairDesc); ?>
                    </p>
                    <div class="leadership-author">
                        <h4 class="author-name" style="color: #1a2b4c !important;"><?php echo e($chairName); ?></h4>
                        <p class="author-role text-gold"><?php echo e($chairRole); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 05. Leadership Section 2 (Principal) -->
    <section class="leadership-section bg-white section">
        <div class="container">
            <div class="about-leadership-grid reverse">
                <div class="leadership-content">
                    <span class="badge-red"><?php echo e($prinSub); ?></span>
                    <h2 class="leadership-title"><?php echo render_heading_with_breaks($prinTitle); ?></h2>
                    <blockquote class="leadership-quote">
                        "<?php echo e(trim($prinQuote, '"')); ?>"
                    </blockquote>
                    <p class="leadership-desc">
                        <?php echo e($prinDesc); ?>
                    </p>
                    <div class="leadership-author">
                        <h4 class="author-name" style="color: #1a2b4c !important;"><?php echo e($prinName); ?></h4>
                        <p class="author-role text-gold"><?php echo e($prinRole); ?></p>
                    </div>
                </div>
                <div class="leadership-image">
                    <img src="<?php echo asset_url($prinImgGroup['src']); ?>" alt="<?php echo e($prinImgGroup['alt']); ?>">
                </div>
            </div>
        </div>
    </section>

    <!-- 06. Core Pillars Section -->
    <section id="values" class="core-pillars-section bg-light section">
        <div class="container">
            <div class="section-header text-center">
                <span class="badge-red"><?php echo e($pilSub); ?></span>
                <h2 class="section-title"><?php echo render_heading_with_breaks($pilTitle); ?></h2>
            </div>
            
            <div class="pillars-grid">
                <?php foreach ($pilItems as $idx => $p): 
                    $iconSvg = $defaultPillarIcons[$idx % count($defaultPillarIcons)];
                ?>
                <div class="pillar-card">
                    <div class="pillar-icon">
                        <?php echo $iconSvg; ?>
                    </div>
                    <h3 class="pillar-title"><?php echo e($p['title'] ?? ''); ?></h3>
                    <p class="pillar-desc"><?php echo e($p['desc'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 07. Leadership Team Section -->
    <section id="management" class="team-section bg-light section">
        <div class="container">
            <div class="section-header text-center">
                <span class="badge-red"><?php echo e($teamSub); ?></span>
                <h2 class="section-title"><?php echo render_heading_with_breaks($teamTitle); ?></h2>
            </div>
            
            <div class="team-grid">
                <?php foreach ($teamMembers as $m): 
                    $mImg = get_img($m['image'] ?? null, 'Images/Dr. Meera Sundaram.webp', $m['name'] ?? 'Team Member');
                ?>
                <div class="team-card">
                    <img src="<?php echo asset_url($mImg['src']); ?>" alt="<?php echo e($mImg['alt']); ?>" class="team-img">
                    <div class="team-info">
                        <h3 class="team-name"><?php echo e($m['name'] ?? ''); ?></h3>
                        <p class="team-role"><?php echo e($m['role'] ?? ''); ?></p>
                        <p class="team-desc"><?php echo e($m['desc'] ?? ''); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 08. Advisory Board Section -->
    <section id="advisory-board" class="advisory-section bg-light section">
        <div class="container">
            <div class="section-header text-center">
                <span class="badge-red"><?php echo e($advSub); ?></span>
                <h2 class="section-title"><?php echo render_heading_with_breaks($advTitle); ?></h2>
                <p class="section-desc"><?php echo e($advDesc); ?></p>
            </div>
            
            <div class="advisory-grid">
                <?php foreach ($advisorsList as $a): 
                    $aImg = get_img($a['image'] ?? null, 'Images/Dr. Arindam Ghosh.webp', $a['name'] ?? 'Advisor');
                ?>
                <div class="team-card">
                    <img src="<?php echo asset_url($aImg['src']); ?>" alt="<?php echo e($aImg['alt']); ?>" class="team-img">
                    <div class="team-info">
                        <h3 class="team-name"><?php echo e($a['name'] ?? ''); ?></h3>
                        <p class="team-role text-gold"><?php echo e($a['role'] ?? ''); ?></p>
                        <p class="team-desc"><?php echo e($a['desc'] ?? ''); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 09. Awards Section -->
    <section class="awards-section bg-white section">
        <div class="container">
            <div class="section-header text-center">
                <span class="badge-red"><?php echo e($awSub); ?></span>
                <h2 class="section-title"><?php echo render_heading_with_breaks($awTitle); ?></h2>
                <p class="section-desc"><?php echo e($awDesc); ?></p>
            </div>
            
            <div class="awards-grid">
                <?php foreach ($awardsList as $idx => $aw): 
                    $awIcon = $getAwardIcon($aw, $idx);
                ?>
                <div class="advantage-card">
                    <div class="award-icon <?php echo $awIcon['class']; ?>">
                        <?php echo $awIcon['svg']; ?>
                    </div>
                    <h3 class="advantage-title"><?php echo e($aw['title'] ?? ''); ?></h3>
                    <p class="advantage-desc"><?php echo e($aw['desc'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 10. Why Families Choose Vyasa Section -->
    <section class="advantage-section bg-white section">
        <div class="container">
            <div class="section-header text-center">
                <span class="badge-red"><?php echo e($vySub); ?></span>
                <h2 class="section-title"><?php echo render_heading_with_breaks($vyTitle); ?></h2>
            </div>
            
            <div class="advantage-grid">
                <?php foreach ($advList as $idx => $adv): 
                    $iconSvg = $defaultAdvIcons[$idx % count($defaultAdvIcons)];
                ?>
                <div class="advantage-card">
                    <div class="advantage-icon">
                        <?php echo $iconSvg; ?>
                    </div>
                    <h3 class="advantage-title"><?php echo e($adv['title'] ?? ''); ?></h3>
                    <p class="advantage-desc"><?php echo e($adv['desc'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 11. CTA Section -->
    <section class="cta-section bg-light section">
        <div class="container">
            <div class="cta-box">
                <div class="cta-content">
                    <h2 class="cta-title"><?php echo render_heading_with_breaks($ctaTitle); ?></h2>
                    <p class="cta-desc"><?php echo e($ctaDesc); ?></p>
                </div>
                <div class="cta-buttons">
                    <a href="<?php echo e($ctaBtn1['link']); ?>" class="btn-primary open-enquiry-modal"><?php echo e($ctaBtn1['text']); ?></a>
                    <a href="<?php echo e($ctaBtn2['link']); ?>" class="btn-outline open-visit-modal"><?php echo e($ctaBtn2['text']); ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- 12. Chronology Section -->
    <section id="history" class="chronology-section bg-light section">
        <div class="container">
            <div class="section-header text-center">
                <span class="badge-red"><?php echo e($chSub); ?></span>
                <h2 class="section-title"><?php echo render_heading_with_breaks($chTitle); ?></h2>
                <p class="section-desc"><?php echo e($chDesc); ?></p>
            </div>
            
            <div class="chronology-timeline">
                <div class="c-line"></div>
                
                <?php foreach ($chMilestones as $c): ?>
                <div class="c-item">
                    <div class="c-year"><?php echo e($c['year'] ?? ''); ?></div>
                    <div class="c-node node-blue"></div>
                    <div class="c-content">
                        <h3 class="c-title"><?php echo e($c['title'] ?? ''); ?></h3>
                        <p class="c-desc"><?php echo e($c['desc'] ?? ''); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
                
            </div>
        </div>
    </section>

    <!-- 13. Social Responsibility Section -->
    <section class="social-responsibility bg-light section">
        <div class="container">
            <div class="section-header text-center">
                <span class="badge-red"><?php echo e($srSub); ?></span>
                <h2 class="section-title"><?php echo render_heading_with_breaks($srTitle); ?></h2>
                <p class="section-desc"><?php echo e($srDesc); ?></p>
            </div>
            
            <div class="sr-grid">
                <div class="sr-image">
                    <img src="<?php echo asset_url($srImgGroup['src']); ?>" alt="<?php echo e($srImgGroup['alt']); ?>">
                </div>
                <div class="sr-content">
                    <h3 class="sr-title"><?php echo e($srCardTitle); ?></h3>
                    <p class="sr-desc"><?php echo e($srCardDesc); ?></p>
                    <ul class="sr-list">
                        <?php foreach ($srBullets as $b): ?>
                        <li>
                            <svg viewBox="0 0 24 24" class="check-icon"><path d="M20 6L9 17l-5-5"></path></svg>
                            <?php echo e(is_array($b) ? ($b['text'] ?? '') : $b); ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 14. Careers Section -->
    <section class="careers-section bg-light section">
        <div class="container">
            <div class="careers-top">
                <div class="careers-intro">
                    <span class="badge-red"><?php echo e($carSub); ?></span>
                    <h2 class="section-title text-left"><?php echo render_heading_with_breaks($carTitle); ?></h2>
                    <p class="section-desc text-left"><?php echo e($carDesc); ?></p>
                </div>
                <div class="careers-inquiry">
                    <h3 class="inquiry-title"><?php echo e($inqTitle); ?></h3>
                    <p class="inquiry-desc"><?php echo e($inqDesc); ?></p>
                    <a href="<?php echo e($inqBtn['link']); ?>" class="btn-outline-dark open-resume-modal"><?php echo e($inqBtn['text']); ?></a>
                </div>
            </div>
            
            <div class="careers-list">
                <?php foreach ($openings as $job): 
                    $jobBtnText = !empty($job['button_text']) ? $job['button_text'] : 'Apply Now';
                    $jobBtnLink = !empty($job['button_link']) ? $job['button_link'] : 'careers.php';
                ?>
                <div class="job-card">
                    <div class="job-info">
                        <h4 class="job-title"><?php echo e($job['title'] ?? ''); ?></h4>
                        <p class="job-meta"><?php echo e($job['meta'] ?? ''); ?></p>
                    </div>
                    <div class="job-action">
                        <a href="<?php echo e($jobBtnLink); ?>" class="btn-primary"><?php echo e($jobBtnText); ?></a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 15. Contact Section -->
    <section class="contact-section bg-white section">
        <div class="container">
            <div class="section-header text-center">
                <span class="badge-red"><?php echo e($conSub); ?></span>
                <h2 class="section-title"><?php echo render_heading_with_breaks($conTitle); ?></h2>
                <p class="section-desc"><?php echo e($conDesc); ?></p>
            </div>
            
            <div class="contact-grid">
                <!-- Enquiry Form -->
                <div class="contact-form-wrapper">
                    <h3 class="form-title"><?php echo e($formTitle); ?></h3>
                    <form class="contact-form" id="aboutEnquiryForm">
                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                        <input type="hidden" name="source_page" value="School">
                        <div class="form-group">
                            <label>FULL NAME <span class="text-red">*</span></label>
                            <input type="text" name="FullName" placeholder="John Doe" required>
                        </div>
                        <div class="form-group">
                            <label>EMAIL ADDRESS <span class="text-red">*</span></label>
                            <input type="email" name="EmailAddress" placeholder="johndoe@example.com" required>
                        </div>
                        <div class="form-group">
                            <label>SUBJECT <span class="text-red">*</span></label>
                            <input type="text" name="Subject" placeholder="Select Subject / Department" required>
                        </div>
                        <div class="form-group">
                            <label>MESSAGE / ENQUIRY DETAILS</label>
                            <textarea name="Message" placeholder="Type your detailed enquiry here.." rows="4" required></textarea>
                        </div>
                        <button type="submit" id="aboutSubmitBtn" class="btn-primary">Submit Enquiry Form</button>
                    </form>
                </div>
                
                <!-- Contact Info -->
                <div class="contact-info">
                    <?php foreach ($infoBlocks as $ib): ?>
                    <div class="info-block">
                        <h4 class="info-title"><?php echo e($ib['title'] ?? ''); ?></h4>
                        <p class="info-desc"><?php echo e($ib['desc'] ?? ($ib['details'] ?? '')); ?></p>
                        <?php if (!empty($ib['contact'])): ?>
                        <p class="info-contact text-red"><?php echo e($ib['contact']); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                    
                    <div class="info-block">
                        <h4 class="info-title">School Campus Location</h4>
                        <div class="map-wrapper">
                            <img src="<?php echo asset_url($mapImg['src']); ?>" alt="<?php echo e($mapImg['alt']); ?>" class="map-img">
                        </div>
                        <p class="info-address">BEL North Gate, Vidyaranyapura, Bangalore &ndash; 560097</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const abForm = document.getElementById('aboutEnquiryForm');
        if (abForm) {
            abForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('aboutSubmitBtn');
                const orig = btn ? btn.innerHTML : '';
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = 'Submitting...';
                }
                const data = new FormData(this);
                fetch('<?php echo BASE_URL; ?>/api/submit-enquiry.php', {
                    method: 'POST',
                    body: data
                })
                .then(r => r.json())
                .then(res => {
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = orig;
                    }
                    if (res.success) {
                        alert(res.message || 'Thank you! Your enquiry has been submitted.');
                        abForm.reset();
                    } else {
                        alert(res.message || 'Submission error. Please try again.');
                    }
                })
                .catch(() => {
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = orig;
                    }
                    alert('An error occurred. Please try again.');
                });
            });
        }
    });
    </script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
