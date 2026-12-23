<?php
// ========================================================
// VYASA - DYNAMIC CAREERS PAGE
// Powered by config/page_schemas.json & MySQL page_sections
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_title = "Careers - Vyasa Group";
$page_desc = "At VYASA Group, we believe that exceptional educational institutions are built by outstanding educators. Join our passionate community across the International School and Pre-University College.";
$active_nav = "about";
$extra_css = ['css/pages/home.css', 'css/pages/careers.css?v=2'];

$sections = get_page_sections('careers');

// Fetch Live Active Vacancies from MySQL Database
try {
    $pdo = get_db_connection();
    $activeDbJobs = $pdo->query("SELECT * FROM jobs WHERE status = 'active' ORDER BY created_at DESC")->fetchAll();
} catch (Exception $e) {
    $activeDbJobs = [];
}

// Partition Active DB Jobs into Categories
$dbFacultyJobs = [];
$dbAdminJobs = [];
$dbAthleticsJobs = [];

foreach ($activeDbJobs as $j) {
    $cat = strtolower($j['category'] ?? '');
    $combo = strtolower(($j['department'] ?? '') . ' ' . ($j['title'] ?? ''));
    if ($cat === 'athletics' || preg_match('/sport|coach|athletic|physical education|\bpe\b|fitness|aquatics|swimming|basketball|football|cricket|yoga/i', $combo)) {
        $dbAthleticsJobs[] = $j;
    } elseif ($cat === 'administrative' || preg_match('/admin|account|finance|\bit\b|hr|admission|concierge|marketing|transport|operation|coordinator|office|executive|infrastructure/i', $combo)) {
        $dbAdminJobs[] = $j;
    } else {
        $dbFacultyJobs[] = $j;
    }
}

// 01. Hero Section
$hero = $sections['hero_section'] ?? ($sections['hero'] ?? []);
$heroWhite = $hero['heading_white'] ?? 'TEACH.';
$heroRed   = $hero['heading_red'] ?? 'MENTOR.';
$heroGold  = $hero['heading_gold'] ?? 'LEAD.';
$heroSub   = $hero['sub_heading'] ?? 'Empowering Educators to Inspire Future Generations';
$heroDesc  = $hero['description'] ?? 'At VYASA Group, we believe that exceptional educational institutions are built by outstanding educators. Join our passionate community across the International School and Pre-University College.';
$heroBtn   = get_btn($hero['button'] ?? null, 'Explore Openings', '#opportunities');

// 02. Opportunities Section
$opp = $sections['opportunities_section'] ?? ($sections['opportunities'] ?? []);
$oppSubtitle = $opp['subtitle'] ?? 'OPPORTUNITIES';
$oppTitle    = $opp['title'] ?? 'Choose Your Path';
$oppDesc     = $opp['description'] ?? 'Whether you are an experienced faculty member, an administrator, or a sports professional, VYASA has a meaningful place for you.';
$oppCards    = [
    [
        'title' => 'Faculty & Teaching',
        'description' => 'Shaping academic excellence in CBSE & Pre-University classrooms.',
        'openings_text' => count($dbFacultyJobs) . ' Openings →',
        'link' => '#faculty',
        'icon_color' => 'bg-blue-light'
    ],
    [
        'title' => 'Administrative',
        'description' => 'Driving institutional operational growth, admissions, and logistics.',
        'openings_text' => count($dbAdminJobs) . ' Openings →',
        'link' => '#admin',
        'icon_color' => 'bg-yellow-light'
    ],
    [
        'title' => 'Sports & Athletics',
        'description' => 'Nurturing national champions through world-class physical training.',
        'openings_text' => count($dbAthleticsJobs) . ' Openings →',
        'link' => '#athletics',
        'icon_color' => 'bg-red-light'
    ]
];

// 03. Faculty Roles Section
$fac = $sections['faculty_roles_section'] ?? ($sections['faculty_roles'] ?? []);
$facSubtitle = $fac['subtitle'] ?? 'FACULTY ROLES';
$facTitle    = $fac['title'] ?? 'Nurture Intellectual Brilliance';
$facDesc     = $fac['description'] ?? 'We seek educators who inspire conceptual clarity, research curiosity, and prepare students for board examinations and competitive JEE/NEET pathways.';
$facRoles    = !empty($fac['roles']) && is_array($fac['roles']) ? $fac['roles'] : [
    [
        'department' => 'HIGH SCHOOL (GRADES 9-10 & CBSE)',
        'type' => 'Full-Time',
        'title' => 'PGT English Educator',
        'location' => 'VIS Main Campus, Bengaluru',
        'experience' => 'Experience Required: 5+ Years',
        'apply_link' => '#inquiry'
    ],
    [
        'department' => 'PRE-UNIVERSITY COLLEGE (JEE/NEET PREP)',
        'type' => 'Full-Time',
        'title' => 'Lecturer in Physics',
        'location' => 'Vyasa PU College Campus',
        'experience' => 'Experience Required: 7+ Years',
        'apply_link' => '#inquiry'
    ],
    [
        'department' => 'MIDDLE SCHOOL (GRADES 6-8)',
        'type' => 'Full-Time',
        'title' => 'TGT Mathematics Teacher',
        'location' => 'VIS Main Campus, Bengaluru',
        'experience' => 'Experience Required: 3+ Years',
        'apply_link' => '#inquiry'
    ],
    [
        'department' => 'ELEMENTARY SCHOOL (GRADES 1-5)',
        'type' => 'Full-Time',
        'title' => 'Primary Years homeroom Teacher',
        'location' => 'VIS Main Campus, Bengaluru',
        'experience' => 'Experience Required: 2+ Years',
        'apply_link' => '#inquiry'
    ]
];

// 04. Operational Roles Section
$op = $sections['operational_roles_section'] ?? ($sections['operational_roles'] ?? []);
$opSubtitle = $op['subtitle'] ?? 'OPERATIONAL OPERATORS';
$opTitle    = $op['title'] ?? 'Support Our Ecosystem';
$opDesc     = $op['description'] ?? 'Our administrative teams keep VYASA functioning smoothly, offering white-glove onboarding and state-of-the-art technological backbones.';
$opRoles    = !empty($op['roles']) && is_array($op['roles']) ? $op['roles'] : [
    [
        'department' => 'ADMISSIONS & PUBLIC RELATIONS',
        'type' => 'Full-Time',
        'title' => 'Admissions Concierge Manager',
        'location' => 'Vyasa Corporate Office',
        'experience' => 'Experience Required: 5+ Years',
        'apply_link' => '#inquiry'
    ],
    [
        'department' => 'ACCOUNTS & ADMINISTRATION',
        'type' => 'Full-Time',
        'title' => 'Senior Finance Officer',
        'location' => 'VIS Main Campus, Bengaluru',
        'experience' => 'Experience Required: 6+ Years',
        'apply_link' => '#inquiry'
    ],
    [
        'department' => 'IT & DIGITAL LEARNING INFRASTRUCTURE',
        'type' => 'Full-Time',
        'title' => 'Systems & IT Administrator',
        'location' => 'VIS Main Campus, Bengaluru',
        'experience' => 'Experience Required: 4+ Years',
        'apply_link' => '#inquiry'
    ]
];

// 05. Athletics Roles Section
$ath = $sections['athletics_roles_section'] ?? ($sections['athletics_roles'] ?? []);
$athSubtitle = $ath['subtitle'] ?? 'ATHLETICS DEVELOPMENT';
$athTitle    = $ath['title'] ?? 'Nurture Championship Spirit';
$athDesc     = $ath['description'] ?? 'VYASA is recognized for athletic excellence. Join a team dedicated to teaching values of teamwork, resilience, and pure sportsmanship.';
$athRoles    = !empty($ath['roles']) && is_array($ath['roles']) ? $ath['roles'] : [
    [
        'department' => 'SPORTS ACADEMY',
        'type' => 'Contractual',
        'title' => 'Head Basketball Coach',
        'location' => 'VIS Main Sports Ground',
        'experience' => 'Experience Required: 5+ Years',
        'apply_link' => '#inquiry'
    ],
    [
        'department' => 'ATHLETICS & STUDENT WELLBEING',
        'type' => 'Full-Time',
        'title' => 'Physical Education Director',
        'location' => 'VIS Main Campus, Bengaluru',
        'experience' => 'Experience Required: 8+ Years',
        'apply_link' => '#inquiry'
    ],
    [
        'department' => 'AQUATICS CLUB',
        'type' => 'Part-Time',
        'title' => 'Swimming Instructor',
        'location' => 'VIS Indoor Pool Complex',
        'experience' => 'Experience Required: 3+ Years',
        'apply_link' => '#inquiry'
    ]
];

// 06. Onboarding Journey Section
$onb = $sections['onboarding_section'] ?? ($sections['onboarding'] ?? []);
$onbSubtitle = $onb['subtitle'] ?? 'TRANSPARENT STEPS';
$onbTitle    = $onb['title'] ?? 'Our Onboarding Journey';
$onbDesc     = $onb['description'] ?? 'We respect your time and efforts. Our streamlined, step-by-step process ensures clear expectations and supportive alignment throughout.';
$onbSteps    = !empty($onb['steps']) && is_array($onb['steps']) ? $onb['steps'] : [
    ['step_number' => '01', 'title' => 'Application', 'description' => 'Submit your online profile & academic portfolio.'],
    ['step_number' => '02', 'title' => 'Screening', 'description' => 'Initial credential evaluation by our academic board.'],
    ['step_number' => '03', 'title' => 'Interview', 'description' => 'Deeper round showcasing mock teaching and culture fit.'],
    ['step_number' => '04', 'title' => 'Formal Offer', 'description' => 'Acceptance details & mutual goal-setting.'],
    ['step_number' => '05', 'title' => 'Onboarding', 'description' => 'Rigorous orientation and mentor pairing program.']
];

// 07. Perks Section
$perkSec = $sections['perks_section'] ?? ($sections['perks'] ?? []);
$perkSubtitle = $perkSec['subtitle'] ?? 'PERKS & BENEFITS';
$perkTitle    = $perkSec['title'] ?? 'Engineered for Your Well-being';
$perkDesc     = $perkSec['description'] ?? 'We invest heavily in the people who teach our youth. Our holistic package protects your health, drives your growth, and supports your home.';
$perkList     = !empty($perkSec['perks']) && is_array($perkSec['perks']) ? $perkSec['perks'] : [
    ['title' => 'Comprehensive Health', 'description' => 'Premium medical coverage for you and your family dependents.'],
    ['title' => 'Professional Growth', 'description' => 'Annual funds for certified courses, global conferences & research.'],
    ['title' => 'Retirement Planning', 'description' => 'Highly structured provident fund matching & financial advisory.'],
    ['title' => 'Generous Leave', 'description' => 'Paid annual leaves, research sabbaticals, and family wellness days.'],
    ['title' => 'Campus Wellness', 'description' => 'Full access to indoor swimming pools, gymnasium, and library hubs.'],
    ['title' => 'Tuition Assistance', 'description' => 'Subsidized high-quality education for your children at VIS.']
];

// 08. Testimonials Section (Live from MySQL 'testimonials' table where relation = 'Faculty')
$testSec = $sections['testimonials_section'] ?? ($sections['testimonials'] ?? []);
$testSubtitle = $testSec['subtitle'] ?? 'INSIGHTS';
$testTitle    = $testSec['title'] ?? 'Voices of Vyasa Faculty';
$testDesc     = $testSec['description'] ?? 'Hear from our community of dedicated professionals about their growth, academic freedom, and institutional legacy.';

$testimonials = [];
try {
    $dbFaculty = $pdo->query("SELECT * FROM testimonials WHERE status = 'published' AND relation IN ('Faculty', 'Staff', 'Educator') ORDER BY sort_order ASC, created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
    if (!empty($dbFaculty)) {
        foreach ($dbFaculty as $fItem) {
            $testimonials[] = [
                'quote'       => $fItem['quote'],
                'author_name' => $fItem['author_name'],
                'author_role' => strtoupper($fItem['designation'] ?: $fItem['relation']),
                'image'       => ['src' => !empty($fItem['image_path']) ? $fItem['image_path'] : 'Images/Dr. Meera Sundaram.webp', 'alt' => $fItem['author_name']]
            ];
        }
    }
} catch (Exception $e) {
    error_log("Failed to load faculty testimonials from DB: " . $e->getMessage());
}

if (empty($testimonials)) {
    $testimonials = !empty($testSec['testimonials']) && is_array($testSec['testimonials']) ? $testSec['testimonials'] : [
        [
            'quote' => "At VYASA, we aren't just delivering curriculum; we're empowered to design experiences. The administrative trust given to educators is unparalleled.",
            'author_name' => 'Dr. Meera Sundaram',
            'author_role' => 'ACADEMIC DIRECTOR',
            'image' => ['src' => 'Images/Dr. Meera Sundaram.webp', 'alt' => 'Dr. Meera Sundaram']
        ],
        [
            'quote' => 'The inter-school debate and research focus here has forced me to scale my mentorship beyond textbook scope. Truly a space for continuous growth.',
            'author_name' => 'Sri. Vishwanath Hegde',
            'author_role' => 'FOUNDING TRUSTEE',
            'image' => ['src' => 'Images/VICE PRINCIPAL.webp', 'alt' => 'Sri. Vishwanath Hegde']
        ]
    ];
}

// 09. Inquiry Section
$inqSec = $sections['inquiry_section'] ?? ($sections['inquiry'] ?? []);
$inqSubtitle  = $inqSec['subtitle'] ?? 'START YOUR ONBOARDING';
$inqTitle     = $inqSec['title'] ?? 'Every Great Legacy Begins With One Decision.';
$inqDesc      = $inqSec['description'] ?? "Join a community where excellence meets purpose. If you don't see a role that matches your specific skill set, send us an enquiry. We are always seeking visionary talent.";
$inqPhone     = $inqSec['phone'] ?? '+91 - 73377 96644';
$inqEmail     = $inqSec['email'] ?? 'careers@vyasa.edu.in';
$inqFormTitle = $inqSec['form_title'] ?? 'Quick Career Inquiry';
$inqFormButton = $inqSec['form_button'] ?? 'Submit Expression of Interest';

require_once __DIR__ . '/includes/header.php';
?>

    <!-- 01. Hero Section -->
    <section class="hero-section careers-hero">
        <div class="hero-overlay careers-overlay"></div>

        <div class="container hero-container">
            <!-- Navigation Bar -->
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <!-- Main Content -->
            <div class="hero-content">
                <h1 class="main-heading">
                    <span class="white-text"><?php echo e($heroWhite); ?></span><br>
                    <span class="red-text"><?php echo e($heroRed); ?></span><br>
                    <span class="gold-text"><?php echo e($heroGold); ?></span>
                </h1>
                
                <h2 class="sub-heading"><?php echo e($heroSub); ?></h2>
                
                <p class="description careers-description">
                    <?php echo e($heroDesc); ?>
                </p>

                <a href="<?php echo e($heroBtn['link'] ?? '#opportunities'); ?>" class="explore-btn careers-explore-btn">
                    <?php echo e($heroBtn['text'] ?? 'Explore Openings'); ?> 
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- 02. Opportunities Section -->
    <section id="opportunities" class="opportunities-section section">
        <div class="container">
            <div class="opportunities-header">
                <div class="opportunities-title-wrap">
                    <span class="opportunities-label"><?php echo e($oppSubtitle); ?></span>
                    <h2 class="opportunities-title"><?php echo render_heading_with_breaks($oppTitle); ?></h2>
                </div>
                <div class="opportunities-desc-wrap">
                    <p class="opportunities-desc"><?php echo e($oppDesc); ?></p>
                </div>
            </div>
            
            <div class="opportunities-divider"></div>
            
            <div class="opportunities-cards">
                <?php 
                $oppSvgs = [
                    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#164e87" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>',
                    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#b08d57" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>',
                    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ea3636" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>'
                ];
                foreach ($oppCards as $idx => $card): 
                    $iconClass = !empty($card['icon_color']) ? $card['icon_color'] : 'bg-blue-light';
                    $svg = $oppSvgs[$idx % count($oppSvgs)];
                ?>
                <!-- Card <?php echo ($idx + 1); ?> -->
                <div class="opp-card">
                    <div class="opp-icon <?php echo e($iconClass); ?>">
                        <?php echo $svg; ?>
                    </div>
                    <h3 class="opp-card-title"><?php echo e($card['title'] ?? ''); ?></h3>
                    <p class="opp-card-desc"><?php echo e($card['description'] ?? ''); ?></p>
                    <a href="<?php echo e($card['link'] ?? '#faculty'); ?>" class="opp-openings"><?php echo e($card['openings_text'] ?? ''); ?></a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 03. Faculty Roles Section -->
    <section id="faculty" class="faculty-roles-section section">
        <div class="container">
            <div class="faculty-roles-header">
                <div class="faculty-roles-title-wrap">
                    <span class="faculty-roles-label"><?php echo e($facSubtitle); ?></span>
                    <h2 class="faculty-roles-title"><?php echo render_heading_with_breaks($facTitle); ?></h2>
                </div>
                <div class="faculty-roles-desc-wrap">
                    <p class="faculty-roles-desc"><?php echo e($facDesc); ?></p>
                </div>
            </div>
            
            <div class="faculty-roles-divider"></div>
            
            <div class="faculty-roles-grid">
                <?php 
                $facultyToDisplay = !empty($dbFacultyJobs) ? $dbFacultyJobs : $facRoles;
                foreach ($facultyToDisplay as $idx => $role): 
                    $dept = $role['department'] ?? 'Academic Faculty';
                    $type = $role['job_type'] ?? ($role['type'] ?? 'Full-Time');
                    $title = $role['title'] ?? '';
                    $loc = $role['location'] ?? 'VIS Main Campus, Bengaluru';
                    $exp = $role['experience'] ?? '2+ Years';
                    if (stripos($exp, 'experience') === false) {
                        $exp = 'Experience Required: ' . $exp;
                    }
                ?>
                <!-- Faculty Job Card <?php echo ($idx + 1); ?> -->
                <div class="job-card">
                    <div class="job-meta-top">
                        <span class="job-department"><?php echo e($dept); ?></span>
                        <span class="job-type-tag"><?php echo e($type); ?></span>
                    </div>
                    <h3 class="job-title"><?php echo e($title); ?></h3>
                    <ul class="job-details-list">
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <?php echo e($loc); ?>
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                            <?php echo e($exp); ?>
                        </li>
                    </ul>
                    <a href="#inquiry" class="job-apply-btn" data-role="<?php echo e($title); ?>" onclick="openCareerApply(event, '<?php echo addslashes(e($title)); ?>'); return false;">Apply for Role →</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 04. Operational Operators Section -->
    <section id="admin" class="bg-light-beige section">
        <div class="container">
            <div class="faculty-roles-header">
                <div class="faculty-roles-title-wrap">
                    <span class="faculty-roles-label"><?php echo e($opSubtitle); ?></span>
                    <h2 class="faculty-roles-title"><?php echo render_heading_with_breaks($opTitle); ?></h2>
                </div>
                <div class="faculty-roles-desc-wrap">
                    <p class="faculty-roles-desc"><?php echo e($opDesc); ?></p>
                </div>
            </div>
            
            <div class="faculty-roles-divider"></div>
            
            <div class="faculty-roles-grid">
                <?php 
                $adminToDisplay = !empty($dbAdminJobs) ? $dbAdminJobs : $opRoles;
                foreach ($adminToDisplay as $idx => $role): 
                    $dept = $role['department'] ?? 'Operations & Administration';
                    $type = $role['job_type'] ?? ($role['type'] ?? 'Full-Time');
                    $title = $role['title'] ?? '';
                    $loc = $role['location'] ?? 'VIS Main Campus, Bengaluru';
                    $exp = $role['experience'] ?? '3+ Years';
                    if (stripos($exp, 'experience') === false) {
                        $exp = 'Experience Required: ' . $exp;
                    }
                ?>
                <!-- Operational Job Card <?php echo ($idx + 1); ?> -->
                <div class="job-card">
                    <div class="job-meta-top">
                        <span class="job-department job-department-gold"><?php echo e($dept); ?></span>
                        <span class="job-type-tag"><?php echo e($type); ?></span>
                    </div>
                    <h3 class="job-title"><?php echo e($title); ?></h3>
                    <ul class="job-details-list">
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <?php echo e($loc); ?>
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                            <?php echo e($exp); ?>
                        </li>
                    </ul>
                    <a href="#inquiry" class="job-apply-btn" data-role="<?php echo e($title); ?>" onclick="openCareerApply(event, '<?php echo addslashes(e($title)); ?>'); return false;">Apply for Role →</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 05. Athletics Development Section -->
    <section id="athletics" class="section" style="background-color: #fbfbfc; padding: 80px 0;">
        <div class="container">
            <div class="faculty-roles-header">
                <div class="faculty-roles-title-wrap">
                    <span class="faculty-roles-label"><?php echo e($athSubtitle); ?></span>
                    <h2 class="faculty-roles-title"><?php echo render_heading_with_breaks($athTitle); ?></h2>
                </div>
                <div class="faculty-roles-desc-wrap">
                    <p class="faculty-roles-desc"><?php echo e($athDesc); ?></p>
                </div>
            </div>
            
            <div class="faculty-roles-divider"></div>
            
            <div class="faculty-roles-grid">
                <?php 
                $athleticsToDisplay = !empty($dbAthleticsJobs) ? $dbAthleticsJobs : $athRoles;
                foreach ($athleticsToDisplay as $idx => $role): 
                    $dept = $role['department'] ?? 'Sports Academy';
                    $type = $role['job_type'] ?? ($role['type'] ?? 'Full-Time');
                    $title = $role['title'] ?? '';
                    $loc = $role['location'] ?? 'VIS Main Campus, Bengaluru';
                    $exp = $role['experience'] ?? '3+ Years';
                    if (stripos($exp, 'experience') === false) {
                        $exp = 'Experience Required: ' . $exp;
                    }
                ?>
                <!-- Athletics Job Card <?php echo ($idx + 1); ?> -->
                <div class="job-card">
                    <div class="job-meta-top">
                        <span class="job-department" style="color: #185a8a;"><?php echo e($dept); ?></span>
                        <span class="job-type-tag"><?php echo e($type); ?></span>
                    </div>
                    <h3 class="job-title"><?php echo e($title); ?></h3>
                    <ul class="job-details-list">
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <?php echo e($loc); ?>
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                            <?php echo e($exp); ?>
                        </li>
                    </ul>
                    <a href="#inquiry" class="job-apply-btn" data-role="<?php echo e($title); ?>" onclick="openCareerApply(event, '<?php echo addslashes(e($title)); ?>'); return false;">Apply for Role →</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 06. Onboarding Journey Section -->
    <section class="bg-light-beige section">
        <div class="container">
            <div class="faculty-roles-header">
                <div class="faculty-roles-title-wrap">
                    <span class="faculty-roles-label"><?php echo e($onbSubtitle); ?></span>
                    <h2 class="faculty-roles-title"><?php echo render_heading_with_breaks($onbTitle); ?></h2>
                </div>
                <div class="faculty-roles-desc-wrap">
                    <p class="faculty-roles-desc"><?php echo e($onbDesc); ?></p>
                </div>
            </div>
            
            <div class="faculty-roles-divider"></div>
            
            <div class="onboarding-steps">
                <?php foreach ($onbSteps as $st): ?>
                <!-- Step <?php echo e($st['step_number'] ?? ''); ?> -->
                <div class="step-item">
                    <div class="step-number"><?php echo e($st['step_number'] ?? ''); ?></div>
                    <h3 class="step-title"><?php echo e($st['title'] ?? ''); ?></h3>
                    <p class="step-desc"><?php echo e($st['description'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 07. Perks & Benefits Section -->
    <section class="perks-section section">
        <div class="container">
            <div class="faculty-roles-header">
                <div class="faculty-roles-title-wrap">
                    <span class="faculty-roles-label"><?php echo e($perkSubtitle); ?></span>
                    <h2 class="faculty-roles-title"><?php echo render_heading_with_breaks($perkTitle); ?></h2>
                </div>
                <div class="faculty-roles-desc-wrap">
                    <p class="faculty-roles-desc"><?php echo e($perkDesc); ?></p>
                </div>
            </div>
            
            <div class="faculty-roles-divider"></div>
            
            <div class="perks-grid">
                <?php 
                $perkSvgs = [
                    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d2a138" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>',
                    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d2a138" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>',
                    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d2a138" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>',
                    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d2a138" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>',
                    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d2a138" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>',
                    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d2a138" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>'
                ];
                foreach ($perkList as $idx => $perk): 
                    $svg = $perkSvgs[$idx % count($perkSvgs)];
                ?>
                <!-- Card <?php echo ($idx + 1); ?> -->
                <div class="perk-card">
                    <div class="perk-icon-wrapper">
                        <?php echo $svg; ?>
                    </div>
                    <h3 class="perk-card-title"><?php echo e($perk['title'] ?? ''); ?></h3>
                    <p class="perk-card-desc"><?php echo e($perk['description'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 08. Voices of Vyasa Faculty Section -->
    <section class="bg-warm-beige section">
        <div class="container">
            <div class="faculty-roles-header">
                <div class="faculty-roles-title-wrap">
                    <span class="faculty-roles-label"><?php echo e($testSubtitle); ?></span>
                    <h2 class="faculty-roles-title"><?php echo render_heading_with_breaks($testTitle); ?></h2>
                </div>
                <div class="faculty-roles-desc-wrap">
                    <p class="faculty-roles-desc"><?php echo e($testDesc); ?></p>
                </div>
            </div>
            
            <div class="faculty-roles-divider"></div>
            
            <div class="testimonials-grid">
                <?php foreach ($testimonials as $idx => $t): 
                    $tImg = get_img($t['image'] ?? null, 'Images/Dr. Meera Sundaram.webp', $t['author_name'] ?? 'Faculty');
                ?>
                <!-- Testimonial <?php echo ($idx + 1); ?> -->
                <div class="testimonial-card">
                    <p class="testimonial-quote">"<?php echo e(trim($t['quote'] ?? '', '"')); ?>"</p>
                    <div class="testimonial-author-wrapper">
                        <img src="<?php echo asset_url($tImg['src']); ?>" alt="<?php echo e($tImg['alt']); ?>" class="testimonial-avatar" onerror="this.src='https://placehold.co/52x52?text=VYASA'">
                        <div class="testimonial-author-info">
                            <span class="testimonial-author-name"><?php echo e($t['author_name'] ?? ''); ?></span>
                            <span class="testimonial-author-role"><?php echo e($t['author_role'] ?? ''); ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 09. Quick Career Inquiry Section -->
    <section id="inquiry" class="inquiry-section section">
        <div class="container">
            <div class="inquiry-wrapper">
                <div class="inquiry-content-left">
                    <span class="inquiry-label"><?php echo e($inqSubtitle); ?></span>
                    <h2 class="inquiry-title"><?php echo render_heading_with_breaks($inqTitle); ?></h2>
                    <p class="inquiry-desc"><?php echo e($inqDesc); ?></p>
                    
                    <div class="inquiry-contact-info">
                        <a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $inqPhone)); ?>" class="inquiry-contact-item">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            <?php echo e($inqPhone); ?>
                        </a>
                        <a href="mailto:<?php echo e($inqEmail); ?>" class="inquiry-contact-item">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            <?php echo e($inqEmail); ?>
                        </a>
                    </div>
                </div>

                <div class="inquiry-form-card">
                    <h3 class="inquiry-form-title"><?php echo e($inqFormTitle); ?></h3>

                    <?php if ($successMsg = flash_get('success')): ?>
                        <div style="padding: 12px 16px; border-radius: 8px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.88rem; margin-bottom: 16px; font-weight: 500;">
                            ✓ <?php echo e($successMsg); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($errorMsg = flash_get('error')): ?>
                        <div style="padding: 12px 16px; border-radius: 8px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 0.88rem; margin-bottom: 16px; font-weight: 500;">
                            ⚠ <?php echo e($errorMsg); ?>
                        </div>
                    <?php endif; ?>

                    <form id="careerInquiryForm" action="api/career-apply.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                        <input type="hidden" name="department" id="careerDepartmentInput" value="">
                        
                        <div class="inquiry-form-group">
                            <label for="fullName">Full Name *</label>
                            <input type="text" id="fullName" name="full_name" class="inquiry-form-control" placeholder="e.g., John Smith" required>
                        </div>
                        
                        <div class="inquiry-form-group">
                            <label for="emailAddress">Email Address *</label>
                            <input type="email" id="emailAddress" name="email" class="inquiry-form-control" placeholder="john.smith@example.com" required>
                        </div>

                        <div class="inquiry-form-group">
                            <label for="phoneNumber">Contact Phone *</label>
                            <input type="tel" id="phoneNumber" name="phone" class="inquiry-form-control" placeholder="+91 98765 43210" required>
                        </div>

                        <div class="inquiry-form-group">
                            <label for="jobId">Target Position / Vacancy *</label>
                            <select id="jobId" name="job_id" class="inquiry-form-control" required>
                                <option value="" disabled selected>Select Position</option>
                                <?php if (!empty($activeDbJobs)): ?>
                                    <optgroup label="Active Vacancies">
                                        <?php foreach ($activeDbJobs as $j): ?>
                                            <option value="<?php echo $j['id']; ?>">
                                                <?php echo e($j['title']); ?> (<?php echo e($j['department']); ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endif; ?>
                                <optgroup label="General Applications">
                                    <option value="0">High School Faculty (CBSE / Grades 9-12)</option>
                                    <option value="0">Middle School Faculty (Grades 6-8)</option>
                                    <option value="0">Elementary & Early Years Homeroom</option>
                                    <option value="0">Administration & School Operations</option>
                                    <option value="0">Sports & Athletics Coaching</option>
                                    <option value="0">IT & Digital Infrastructure</option>
                                </optgroup>
                            </select>
                        </div>

                        <div class="inquiry-form-group">
                            <label for="resumeFile">Upload Resume / CV (PDF or DOC) *</label>
                            <input type="file" id="resumeFile" name="resume" accept=".pdf,.doc,.docx" class="inquiry-form-control" required style="padding: 8px;">
                        </div>

                        <div class="inquiry-form-group">
                            <label for="coverLetter">Statement / Experience (Optional)</label>
                            <textarea id="coverLetter" name="cover_letter" class="inquiry-form-control" rows="3" placeholder="Briefly introduce your qualifications, teaching philosophy, or notable achievements..."></textarea>
                        </div>

                        <button type="submit" class="inquiry-submit-btn"><?php echo e($inqFormButton); ?></button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script>
    function openCareerApply(e, roleTitle, jobId) {
        if (e && e.preventDefault) e.preventDefault();
        if (e && e.stopPropagation) e.stopPropagation();
        if (e && e.stopImmediatePropagation) e.stopImmediatePropagation();

        var jobSelect = document.getElementById('jobId');
        if (jobSelect) {
            if (jobId) {
                jobSelect.value = jobId;
            } else if (roleTitle) {
                var lower = roleTitle.toLowerCase();
                for (var i = 0; i < jobSelect.options.length; i++) {
                    if (jobSelect.options[i].text.toLowerCase().indexOf(lower) !== -1) {
                        jobSelect.selectedIndex = i;
                        break;
                    }
                }
            }
            var deptInput = document.getElementById('careerDepartmentInput');
            if (deptInput && jobSelect.selectedIndex >= 0) {
                deptInput.value = jobSelect.options[jobSelect.selectedIndex].text.trim();
            }
        }
        var targetSection = document.getElementById('inquiry');
        if (targetSection) {
            targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        setTimeout(function() {
            var nameInput = document.getElementById('fullName');
            if (nameInput) nameInput.focus();
        }, 500);
        return false;
    }

    (function() {
        var jobSelect = document.getElementById('jobId');
        var deptInput = document.getElementById('careerDepartmentInput');
        if (!jobSelect || !deptInput) return;
        function syncCareerDepartment() {
            var opt = jobSelect.options[jobSelect.selectedIndex];
            deptInput.value = (opt && opt.value !== '') ? opt.text.trim() : '';
        }
        jobSelect.addEventListener('change', syncCareerDepartment);
        var form = document.getElementById('careerInquiryForm');
        if (form) form.addEventListener('submit', syncCareerDepartment);
    })();
    </script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
