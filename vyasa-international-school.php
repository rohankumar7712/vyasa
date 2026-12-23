<?php
// ========================================================
// VYASA - VYASA INTERNATIONAL SCHOOL (CBSE & CAMBRIDGE)
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_slug = 'vyasa-international-school';
$sections = get_page_sections($page_slug);

// Extract sections
$hero = $sections['hero_section'] ?? [];
$academic_framework = $sections['academic_framework_section'] ?? [];
$cohorts_sec = $sections['cohorts_section'] ?? [];
$leadership = $sections['leadership_section'] ?? [];
$pedagogy = $sections['pedagogy_section'] ?? [];
$care = $sections['care_section'] ?? [];
$infrastructure = $sections['infrastructure_section'] ?? [];
$cocurricular = $sections['cocurricular_section'] ?? [];
$campus_life = $sections['campus_life_section'] ?? [];
$admissions = $sections['admissions_section'] ?? [];

// Hero elements
$hero_subtitle = $hero['subtitle'] ?? 'VYASA INTERNATIONAL SCHOOL';
$hero_title = $hero['title'] ?? "Inspiring Minds.<br>Excellence<br>Always.";
$hero_desc = $hero['description'] ?? ($hero['desc'] ?? 'Ranked among the premier CBSE & International schools, Vyasa offers a seamless, values-driven pathway designed to foster creative leadership and real-world problem-solving from Grade 1 to 12.');
$hero_primary_btn = get_btn($hero['primary_btn'] ?? [], 'Explore Programs', '#');
$hero_primary_text = $hero_primary_btn['text'] ?? 'Explore Programs';
$hero_primary_link = $hero_primary_btn['link'] ?? ($hero_primary_btn['url'] ?? '#');
$hero_secondary_btn = get_btn($hero['secondary_btn'] ?? [], 'Virtual Campus Tour', '#');
$hero_secondary_text = $hero_secondary_btn['text'] ?? 'Virtual Campus Tour';
$hero_secondary_link = $hero_secondary_btn['link'] ?? ($hero_secondary_btn['url'] ?? '#');
$stats_title = $hero['stats_title'] ?? 'At a Glance';
$stats = $hero['stats'] ?? [
    ['number' => '25+', 'label' => 'YEARS EXCELLENCE', 'color' => 'red-text'],
    ['number' => '1,800+', 'label' => 'ENROLLED STUDENTS', 'color' => 'blue-text'],
    ['number' => '120+', 'label' => 'EXPERT FACULTY', 'color' => 'blue-text'],
    ['number' => '100%', 'label' => 'BOARD PASS RATE', 'color' => 'gold-text']
];

// Academic Framework elements
$af_subtitle = $academic_framework['subtitle'] ?? 'ACADEMIC STANDARDS';
$af_title = $academic_framework['title'] ?? 'Our Dual-Pathway Academic Framework';
$af_desc = $academic_framework['desc'] ?? ($academic_framework['description'] ?? 'We provide standard CBSE pathways and international options designed to balance national structural requirements with open-world creative capabilities.');
$af_differentiators_title = $academic_framework['differentiators_title'] ?? 'Our Core Differentiators';
$af_differentiators = $academic_framework['differentiators'] ?? [
    [
        'title' => 'CBSE Program',
        'desc' => 'Aligned with national directives, fostering analytical rigor and strong foundations in science, math, and humanities.',
        'is_active' => 'yes'
    ],
    [
        'title' => 'International (IGCSE/IB)',
        'desc' => 'Inquiry-based learning framework nurturing global perspective, critical thinking, and multidisciplinary exploration.',
        'is_active' => 'no'
    ],
    [
        'title' => 'Holistic Co-Curriculum',
        'desc' => 'Integrates sports, arts, tech-innovation, and leadership models directly into the core academic timetable.',
        'is_active' => 'no'
    ]
];
$af_img_data = get_img($academic_framework['image'] ?? null, 'Images/Hero imge.webp', 'Students collaborating');
$af_img_src = !empty($af_img_data['src']) ? asset_url($af_img_data['src']) : asset_url('Images/Hero imge.webp');
$af_img_alt = !empty($af_img_data['alt']) ? $af_img_data['alt'] : 'Students collaborating';

// Cohorts elements
$cohorts_subtitle = $cohorts_sec['subtitle'] ?? 'NURTURING DEVELOPMENT';
$cohorts_title = $cohorts_sec['title'] ?? 'Comprehensive Cohorts from Foundation to University';
$cohorts_desc = $cohorts_sec['desc'] ?? ($cohorts_sec['description'] ?? "Vyasa's structured levels ensure that physical, intellectual, and creative guidance matches the student's developmental age.");
$cohorts_list = $cohorts_sec['cohorts'] ?? [
    [
        'range' => 'NURSERY - UKG',
        'name' => 'Pre-Primary',
        'desc' => 'Joyful sensory learning focusing on foundational language, motor skills, and social development.',
        'link_text' => 'Explore Syllabus',
        'link_url' => '#'
    ],
    [
        'range' => 'GRADES 1 - 5',
        'name' => 'Primary School',
        'desc' => 'CBSE aligned focus building strong basic science, mathematics, and communication capabilities.',
        'link_text' => 'Explore Syllabus',
        'link_url' => '#'
    ],
    [
        'range' => 'GRADES 6 - 8',
        'name' => 'Middle School',
        'desc' => 'Inquiry driven curriculum introducing robotics, advanced sciences, and structured humanities.',
        'link_text' => 'Explore Syllabus',
        'link_url' => '#'
    ],
    [
        'range' => 'GRADES 9 - 12',
        'name' => 'High School',
        'desc' => 'Rigorous stream-focused curriculum preparing students for competitive boards and universities.',
        'link_text' => 'Explore Syllabus',
        'link_url' => '#'
    ]
];

// Leadership elements
$lead_subtitle = $leadership['subtitle'] ?? 'EXPERT EDUCATORS';
$lead_title = $leadership['title'] ?? 'Our Academic Leadership & Mentors';
$lead_desc = $leadership['desc'] ?? ($leadership['description'] ?? 'Every educator at Vyasa brings rich subject expertise paired with verified counseling credentials to guide student pathways safely.');
$leaders_list = $leadership['leaders'] ?? [
    [
        'image' => ['src' => 'Images/Hero imge.webp', 'alt' => 'Dr. Revathi Raju'],
        'name' => 'Dr. Revathi Raju',
        'role' => 'MANAGING DIRECTOR',
        'desc' => '25+ Yrs Educational Leadership'
    ],
    [
        'image' => ['src' => 'Images/Hero imge.webp', 'alt' => 'Dr. Meera Sundaram'],
        'name' => 'Dr. Meera Sundaram',
        'role' => 'ACADEMIC DIRECTOR',
        'desc' => 'Curriculum Design Specialist'
    ],
    [
        'image' => ['src' => 'Images/Hero imge.webp', 'alt' => 'Mrs. Lakshmi Narayan'],
        'name' => 'Mrs. Lakshmi Narayan',
        'role' => 'VICE PRINCIPAL',
        'desc' => 'Teacher Mentorship Specialist'
    ],
    [
        'image' => ['src' => 'Images/Hero imge.webp', 'alt' => 'Sri. Vishwanath Hegde'],
        'name' => 'Sri. Vishwanath Hegde',
        'role' => 'ACADEMIC COORDINATOR',
        'desc' => 'STEM Pedagogy Expert'
    ]
];

// Pedagogy elements
$ped_subtitle = $pedagogy['subtitle'] ?? 'PEDAGOGICAL APPROACH';
$ped_title = $pedagogy['title'] ?? "Rigorous Foundations.<br>Creative Realization.";
$ped_intro = $pedagogy['intro_desc'] ?? 'How we teach is as critical as what we teach. Our methodology ensures analytical skills transition cleanly to real-world capability.';
$ped_quote = $pedagogy['quote'] ?? '"Education is not the learning of facts, but the training of the mind to think."';
$ped_main_desc = $pedagogy['main_desc'] ?? 'We focus on constructing robust conceptual scaffolding early, enabling our students to confidently handle competitive state levels, national entrance tracks, and global research standards.';
$ped_btn = get_btn($pedagogy['prospectus_btn'] ?? [], 'Download Prospectus', '#');
$ped_btn_text = $ped_btn['text'] ?? 'Download Prospectus';
$ped_btn_link = $ped_btn['link'] ?? ($ped_btn['url'] ?? '#');
$ped_features = $pedagogy['features'] ?? [
    [
        'icon' => 'compass',
        'title' => 'Experiential Learning',
        'desc' => 'Moving away from rote memorization, our students engage with real-world problems through hands-on experiments and field studies.'
    ],
    [
        'icon' => 'folder',
        'title' => 'Project-Based Pedagogy',
        'desc' => 'Collaborative, term-long research programs culminating in student-led science, business, and art exhibitions.'
    ],
    [
        'icon' => 'monitor',
        'title' => 'Tech-Integrated Design',
        'desc' => 'Using advanced smart interfaces and dedicated STEM labs to seamlessly bridge computer logic and physical execution.'
    ]
];

// Care & Guidance elements
$care_subtitle = $care['subtitle'] ?? 'NURTURING THE WHOLE CHILD';
$care_title = $care['title'] ?? 'Comprehensive Care & Guidance Systems';
$care_desc = $care['desc'] ?? ($care['description'] ?? 'Our student support network guarantees no child falls behind academically, emotionally, or physically.');
$care_cards = $care['cards'] ?? [
    [
        'icon' => 'heart',
        'title' => 'Personal Counseling',
        'desc' => 'Dedicated student psychologists providing safe spaces to discuss stress, peer dynamics, and emotional growth.'
    ],
    [
        'icon' => 'user',
        'title' => 'Academic Mentorship',
        'desc' => '1-on-1 advisory hours ensuring students struggling with particular concepts find personalized support.'
    ],
    [
        'icon' => 'shield',
        'title' => 'Special Needs Support',
        'desc' => 'Comprehensive, structured assistance designed to ensure diverse learners access full curriculum paths.'
    ],
    [
        'icon' => 'graduation',
        'title' => 'University Guidance',
        'desc' => 'Active college counseling aligning student profiles with state, national, and foreign university entries.'
    ]
];

// Infrastructure elements
$infra_subtitle = $infrastructure['subtitle'] ?? 'CAMPUS EXPERIENCE';
$infra_title = $infrastructure['title'] ?? 'State-of-the-Art Academic Infrastructure';
$infra_desc = $infrastructure['desc'] ?? ($infrastructure['description'] ?? 'We invest heavily in safe, modern spaces designed to optimize learning flow and foster physical health.');
$infra_cards = $infrastructure['cards'] ?? [
    [
        'image' => ['src' => 'Images/Hero imge.webp', 'alt' => 'Advanced Laboratories'],
        'title' => 'Advanced Laboratories',
        'desc' => 'Physics, Chemistry, Biology, and Computer modules.'
    ],
    [
        'image' => ['src' => 'Images/Hero imge.webp', 'alt' => 'Rich Resource Library'],
        'title' => 'Rich Resource Library',
        'desc' => 'Vast repository of physical texts and digital databases.'
    ],
    [
        'image' => ['src' => 'Images/Hero imge.webp', 'alt' => 'Sports Complex'],
        'title' => 'Sports Complex',
        'desc' => 'Indoor courts and premium tracking turf.'
    ],
    [
        'image' => ['src' => 'Images/Hero imge.webp', 'alt' => 'Central Auditorium'],
        'title' => 'Central Auditorium',
        'desc' => 'Acoustically sound space hosting arts and panel fests.'
    ]
];

// Co-Curricular elements
$cocurricular_subtitle = $cocurricular['subtitle'] ?? 'CO-CURRICULAR LIFE';
$cocurricular_title = $cocurricular['title'] ?? 'Discovering Potential Beyond Academics';
$cocurricular_desc = $cocurricular['desc'] ?? ($cocurricular['description'] ?? 'Our after-school and elective clubs enable students to explore passions and build lasting team skills.');
$cocurricular_cards = $cocurricular['cards'] ?? [
    [
        'icon' => 'cpu',
        'title' => 'Robotics Club',
        'desc' => 'Coding, assembly, and regional tech exhibitions.'
    ],
    [
        'icon' => 'activity',
        'title' => 'Sports Academy',
        'desc' => 'Basketball, cricket tournaments, and yoga.'
    ],
    [
        'icon' => 'music',
        'title' => 'Performing Arts',
        'desc' => 'Classical vocal music, violin fusions, and drama.'
    ],
    [
        'icon' => 'globe',
        'title' => 'Eco Initiatives',
        'desc' => 'Active carbon-offset audits and solar drives.'
    ]
];

// Campus Life elements
$campus_subtitle = $campus_life['subtitle'] ?? 'VYASA CHRONICLES';
$campus_title = $campus_life['title'] ?? 'A Glimpse into Vibrant Campus Life';
$campus_desc = $campus_life['desc'] ?? ($campus_life['description'] ?? 'Capturing daily moments of focus, athletic celebration, and artistic realization.');
$row_1_images = $campus_life['row_1_images'] ?? [
    ['image' => ['src' => 'Images/Hero imge.webp', 'alt' => 'Campus Life 1']],
    ['image' => ['src' => 'Images/Hero imge.webp', 'alt' => 'Campus Life 2']]
];
$row_2_images = $campus_life['row_2_images'] ?? [
    ['image' => ['src' => 'Images/Hero imge.webp', 'alt' => 'Campus Life 3']],
    ['image' => ['src' => 'Images/Hero imge.webp', 'alt' => 'Campus Life 4']],
    ['image' => ['src' => 'Images/Hero imge.webp', 'alt' => 'Campus Life 5']]
];

// Admissions elements
$adm_subtitle = $admissions['subtitle'] ?? 'JOIN THE LEGACY';
$adm_title = $admissions['title'] ?? 'Our Simplified Pathway to Admissions';
$adm_desc = $admissions['desc'] ?? ($admissions['description'] ?? 'We keep the onboarding journey clear and direct, ensuring your family feels supported at every stage.');

$cta_card = $admissions['cta_card'] ?? [];
$cta_title = $cta_card['title'] ?? 'Admissions 2026–27 Now Open';
$cta_desc = $cta_card['desc'] ?? 'Registrations across Kindergarten, Primary, and High School cohorts are actively being reviewed. Standard registration closes soon.';
$cta_deadline = $cta_card['deadline'] ?? 'Registration Deadline: April 30, 2026';
$cta_commence = $cta_card['commence'] ?? 'Session Commences: June 01, 2026';
$cta_btn_text = $cta_card['btn_text'] ?? 'Apply for Admission';
$cta_btn_link = $cta_card['btn_link'] ?? '#';

$adm_steps = $admissions['steps'] ?? [
    [
        'number' => '01',
        'title' => 'Enquiry & Form',
        'desc' => 'Submit the quick digital inquiry form or visit our Campus.'
    ],
    [
        'number' => '02',
        'title' => 'Interactions',
        'desc' => 'A gentle advisory session with our student coordinators.'
    ],
    [
        'number' => '03',
        'title' => 'Registration',
        'desc' => 'Provide basic developmental and academic records.'
    ],
    [
        'number' => '04',
        'title' => 'Onboarding',
        'desc' => 'Join our vibrant global community of lifelong learners.'
    ]
];

$page_title = "Vyasa International School (CBSE & Cambridge)";
$active_nav = "about";
$extra_css = ['css/pages/home.css', 'css/pages/vis-style.css'];

require_once __DIR__ . '/includes/header.php';
?>

<section class="vis-hero-section section">
    <div class="vis-hero-overlay"></div>

    <div class="container hero-container">
        <!-- Navigation Bar -->
        <?php require_once __DIR__ . '/includes/navbar.php'; ?>

        <!-- Main Content -->
        <div class="vis-hero-content-wrapper">
            <div class="vis-hero-text">
                <span class="section-subtitle vis-subtitle"><?php echo e($hero_subtitle); ?></span>
                <h1 class="main-heading vis-heading">
                    <?php
                    $title_lines = preg_split('/<br\s*\/?>|\r\n|\r|\n/i', (string)$hero_title);
                    $first = true;
                    foreach ($title_lines as $line):
                        $line = trim($line);
                        if ($line === '') continue;
                        if (!$first) echo "<br>\n";
                        echo '<span class="blue-text">' . e($line) . '</span>';
                        $first = false;
                    endforeach;
                    ?>
                </h1>
                
                <p class="description vis-description">
                    <?php echo e($hero_desc); ?>
                </p>

                <div class="vis-hero-buttons">
                    <?php if (!empty($hero_primary_text)): ?>
                    <a href="<?php echo e(asset_url($hero_primary_link)); ?>" class="explore-btn vis-primary-btn">
                        <?php echo e($hero_primary_text); ?> 
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($hero_secondary_text)): ?>
                    <a href="<?php echo e(asset_url($hero_secondary_link)); ?>" class="vis-secondary-btn">
                        <?php echo e($hero_secondary_text); ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="vis-hero-stats">
                <div class="stats-card">
                    <h3 class="stats-title"><?php echo e($stats_title); ?></h3>
                    <div class="stats-grid">
                        <?php foreach ($stats as $st): ?>
                            <?php 
                            $color_class = !empty($st['color']) ? $st['color'] : 'blue-text';
                            ?>
                            <div class="stat-item">
                                <h4 class="stat-number <?php echo e($color_class); ?>"><?php echo e($st['number'] ?? ''); ?></h4>
                                <span class="stat-label"><?php echo e($st['label'] ?? ''); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Academic Framework Section -->
<section class="academic-framework-section section">
    <div class="container">
        <div class="af-header">
            <span class="af-subtitle"><?php echo e($af_subtitle); ?></span>
            <h2 class="af-title"><?php echo e($af_title); ?></h2>
            <p class="af-description">
                <?php echo e($af_desc); ?>
            </p>
        </div>
        
        <div class="af-content-block">
            <div class="af-left-col">
                <h3 class="af-differentiators-title"><?php echo e($af_differentiators_title); ?></h3>
                
                <?php foreach ($af_differentiators as $diff): ?>
                    <?php 
                    $is_act = (!empty($diff['is_active']) && in_array(strtolower((string)$diff['is_active']), ['yes', '1', 'true'])) ? ' af-card-active' : '';
                    ?>
                    <div class="af-card<?php echo $is_act; ?>">
                        <h4 class="af-card-title"><?php echo e($diff['title'] ?? ''); ?></h4>
                        <p class="af-card-desc"><?php echo e($diff['desc'] ?? ''); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="af-right-col">
                <img src="<?php echo e($af_img_src); ?>" alt="<?php echo e($af_img_alt); ?>">
            </div>
        </div>
    </div>
</section>

<!-- Cohorts Section -->
<section class="cohorts-section section">
    <div class="container">
        <div class="cohorts-header">
            <span class="cohorts-subtitle"><?php echo e($cohorts_subtitle); ?></span>
            <h2 class="cohorts-title"><?php echo e($cohorts_title); ?></h2>
            <p class="cohorts-description">
                <?php echo e($cohorts_desc); ?>
            </p>
        </div>
        
        <div class="cohorts-grid">
            <?php foreach ($cohorts_list as $cohort): ?>
                <div class="cohort-card">
                    <span class="cohort-range"><?php echo e($cohort['range'] ?? ''); ?></span>
                    <h3 class="cohort-name"><?php echo e($cohort['name'] ?? ''); ?></h3>
                    <p class="cohort-desc"><?php echo e($cohort['desc'] ?? ''); ?></p>
                    <a href="<?php echo e(asset_url($cohort['link_url'] ?? '#')); ?>" class="cohort-link">
                        <?php echo e($cohort['link_text'] ?? 'Explore Syllabus'); ?> 
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Leadership Section -->
<section class="leadership-section section">
    <div class="container">
        <div class="leadership-header">
            <span class="leadership-subtitle"><?php echo e($lead_subtitle); ?></span>
            <h2 class="leadership-title"><?php echo e($lead_title); ?></h2>
            <p class="leadership-description">
                <?php echo e($lead_desc); ?>
            </p>
            <hr class="leadership-divider">
        </div>
        
        <div class="leadership-grid">
            <?php foreach ($leaders_list as $ldr): ?>
                <?php
                $img = get_img($ldr['image'] ?? null, 'Images/Hero imge.webp', $ldr['name'] ?? 'Leader');
                $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Hero imge.webp');
                $alt = !empty($img['alt']) ? $img['alt'] : ($ldr['name'] ?? '');
                ?>
                <div class="leader-card">
                    <img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>" class="leader-img">
                    <div class="leader-info">
                        <h3 class="leader-name"><?php echo e($ldr['name'] ?? ''); ?></h3>
                        <span class="leader-role"><?php echo e($ldr['role'] ?? ''); ?></span>
                        <p class="leader-desc"><?php echo e($ldr['desc'] ?? ''); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Pedagogical Approach Section -->
<section class="pedagogy-section section">
    <div class="container">
        <div class="pedagogy-header-split">
            <div class="pedagogy-header-left">
                <span class="pedagogy-subtitle"><?php echo e($ped_subtitle); ?></span>
                <h2 class="pedagogy-title"><?php echo render_heading_with_breaks($ped_title); ?></h2>
            </div>
            <div class="pedagogy-header-right">
                <p class="pedagogy-intro-desc"><?php echo e($ped_intro); ?></p>
            </div>
        </div>
        
        <hr class="pedagogy-divider">
        
        <div class="pedagogy-content-split">
            <div class="pedagogy-quote-col">
                <blockquote class="pedagogy-quote">
                    <?php echo e($ped_quote); ?>
                </blockquote>
                <p class="pedagogy-main-desc">
                    <?php echo e($ped_main_desc); ?>
                </p>
                <?php if (!empty($ped_btn_text)): ?>
                <a href="<?php echo e(asset_url($ped_btn_link)); ?>" class="explore-btn">
                    <?php echo e($ped_btn_text); ?> 
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <?php endif; ?>
            </div>
            
            <div class="pedagogy-cards-col">
                <?php foreach ($ped_features as $feat): ?>
                    <div class="pedagogy-feature-card">
                        <div class="feature-icon-wrapper">
                            <?php 
                            $icon = $feat['icon'] ?? 'compass';
                            if ($icon === 'folder'): ?>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                            <?php elseif ($icon === 'monitor'): ?>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                            <?php else: ?>
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M16.2 7.8l-2 6.3-6.4 2.1 2-6.3z"/></svg>
                            <?php endif; ?>
                        </div>
                        <div class="feature-content">
                            <h4 class="feature-title"><?php echo e($feat['title'] ?? ''); ?></h4>
                            <p class="feature-desc"><?php echo e($feat['desc'] ?? ''); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Care & Guidance Section -->
<section class="care-section section">
    <div class="container">
        <div class="care-header-split">
            <div class="care-header-left">
                <span class="care-subtitle"><?php echo e($care_subtitle); ?></span>
                <h2 class="care-title"><?php echo e($care_title); ?></h2>
            </div>
            <div class="care-header-right">
                <p class="care-description"><?php echo e($care_desc); ?></p>
            </div>
        </div>
        
        <hr class="care-divider">
        
        <div class="care-grid">
            <?php foreach ($care_cards as $card): ?>
                <div class="care-card">
                    <div class="care-icon">
                        <?php 
                        $c_icon = $card['icon'] ?? 'heart';
                        if ($c_icon === 'user'): ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <?php elseif ($c_icon === 'shield'): ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                        <?php elseif ($c_icon === 'graduation'): ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                        <?php else: ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        <?php endif; ?>
                    </div>
                    <h4 class="care-card-title"><?php echo e($card['title'] ?? ''); ?></h4>
                    <p class="care-card-desc"><?php echo e($card['desc'] ?? ''); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Infrastructure Section -->
<section class="infra-section section">
    <div class="container">
        <div class="infra-header-split">
            <div class="infra-header-left">
                <span class="infra-subtitle"><?php echo e($infra_subtitle); ?></span>
                <h2 class="infra-title"><?php echo e($infra_title); ?></h2>
            </div>
            <div class="infra-header-right">
                <p class="infra-description"><?php echo e($infra_desc); ?></p>
            </div>
        </div>
        
        <hr class="infra-divider">
        
        <div class="infra-grid">
            <?php foreach ($infra_cards as $card): ?>
                <?php
                $img = get_img($card['image'] ?? null, 'Images/Hero imge.webp', $card['title'] ?? 'Infrastructure');
                $bg_src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Hero imge.webp');
                ?>
                <div class="infra-card" style="background-image: url('<?php echo e($bg_src); ?>');">
                    <div class="infra-card-overlay"></div>
                    <div class="infra-card-content">
                        <h4 class="infra-card-title"><?php echo e($card['title'] ?? ''); ?></h4>
                        <p class="infra-card-desc"><?php echo e($card['desc'] ?? ''); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Co-curricular Section -->
<section class="cocurricular-section section">
    <div class="container">
        <div class="cocurricular-header-split">
            <div class="cocurricular-header-left">
                <span class="cocurricular-subtitle"><?php echo e($cocurricular_subtitle); ?></span>
                <h2 class="cocurricular-title"><?php echo e($cocurricular_title); ?></h2>
            </div>
            <div class="cocurricular-header-right">
                <p class="cocurricular-description"><?php echo e($cocurricular_desc); ?></p>
            </div>
        </div>
        
        <hr class="cocurricular-divider">
        
        <div class="cocurricular-grid">
            <?php foreach ($cocurricular_cards as $card): ?>
                <div class="cocurricular-card">
                    <div class="cocurricular-icon">
                        <?php 
                        $coc_icon = $card['icon'] ?? 'cpu';
                        if ($coc_icon === 'activity'): ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                        <?php elseif ($coc_icon === 'music'): ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
                        <?php elseif ($coc_icon === 'globe'): ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                        <?php else: ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/></svg>
                        <?php endif; ?>
                    </div>
                    <h4 class="cocurricular-card-title"><?php echo e($card['title'] ?? ''); ?></h4>
                    <p class="cocurricular-card-desc"><?php echo e($card['desc'] ?? ''); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Campus Life Gallery Section -->
<section class="campus-life-section section">
    <div class="container">
        <div class="campus-header-split">
            <div class="campus-header-left">
                <span class="campus-subtitle"><?php echo e($campus_subtitle); ?></span>
                <h2 class="campus-title"><?php echo e($campus_title); ?></h2>
            </div>
            <div class="campus-header-right">
                <p class="campus-description"><?php echo e($campus_desc); ?></p>
            </div>
        </div>
        
        <hr class="campus-divider">
        
        <div class="campus-gallery">
            <div class="gallery-row-1">
                <?php foreach ($row_1_images as $idx => $item): ?>
                    <?php
                    $img = get_img($item['image'] ?? null, 'Images/Hero imge.webp', 'Campus Life');
                    $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Hero imge.webp');
                    $alt = !empty($img['alt']) ? $img['alt'] : 'Campus Life';
                    $cls = ($idx === 0) ? 'gallery-img-large' : 'gallery-img-medium';
                    ?>
                    <img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>" class="<?php echo $cls; ?>">
                <?php endforeach; ?>
            </div>
            <div class="gallery-row-2">
                <?php foreach ($row_2_images as $item): ?>
                    <?php
                    $img = get_img($item['image'] ?? null, 'Images/Hero imge.webp', 'Campus Life');
                    $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Hero imge.webp');
                    $alt = !empty($img['alt']) ? $img['alt'] : 'Campus Life';
                    ?>
                    <img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>" class="gallery-img-small">
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Admissions Section -->
<section class="admissions-section section">
    <div class="container">
        <div class="admissions-header-split">
            <div class="admissions-header-left">
                <span class="admissions-subtitle"><?php echo e($adm_subtitle); ?></span>
                <h2 class="admissions-title"><?php echo e($adm_title); ?></h2>
            </div>
            <div class="admissions-header-right">
                <p class="admissions-description"><?php echo e($adm_desc); ?></p>
            </div>
        </div>
        
        <hr class="admissions-divider">
        
        <div class="admissions-content-split">
            <!-- Left Column: CTA Card -->
            <div class="admissions-cta-card">
                <h3 class="admissions-cta-title"><?php echo e($cta_title); ?></h3>
                <p class="admissions-cta-desc"><?php echo e($cta_desc); ?></p>
                <ul class="admissions-cta-list">
                    <?php if (!empty($cta_deadline)): ?>
                        <li><?php echo e($cta_deadline); ?></li>
                    <?php endif; ?>
                    <?php if (!empty($cta_commence)): ?>
                        <li><?php echo e($cta_commence); ?></li>
                    <?php endif; ?>
                </ul>
                <a href="<?php echo e(asset_url($cta_btn_link)); ?>" class="apply-btn">
                    <?php echo e($cta_btn_text); ?>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
            
            <!-- Right Column: Steps -->
            <div class="admissions-steps">
                <?php foreach ($adm_steps as $step): ?>
                    <div class="step-card">
                        <div class="step-number"><?php echo e($step['number'] ?? ''); ?></div>
                        <div class="step-content">
                            <h4 class="step-title"><?php echo e($step['title'] ?? ''); ?></h4>
                            <p class="step-desc"><?php echo e($step['desc'] ?? ''); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
