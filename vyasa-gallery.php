<?php
// ========================================================
// VYASA - CAMPUS VISUAL CHRONICLES & GALLERY - VYASA
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_slug = 'vyasa-gallery';
$sections = get_page_sections($page_slug);

// Extract sections
$hero = $sections['hero_section'] ?? [];
$filters_sec = $sections['filters_section'] ?? [];
$campus_landmarks = $sections['campus_landmarks_section'] ?? [];
$classrooms = $sections['classrooms_section'] ?? [];
$laboratories = $sections['laboratories_section'] ?? [];
$sports = $sections['sports_section'] ?? [];
$events = $sections['events_section'] ?? [];
$student_life = $sections['student_life_section'] ?? [];
$alumni = $sections['alumni_section'] ?? [];
$videos = $sections['videos_section'] ?? [];
$virtual_tour = $sections['virtual_tour_section'] ?? [];

// Hero elements
$hero_title = $hero['title'] ?? 'Our Visual Chronicles';
$hero_subtitle = $hero['subtitle'] ?? 'Explore a rich archive of campus landmarks, historic moments, academic achievements, and holistic student activities.';

// Filters elements
$filters = $filters_sec['filters'] ?? [
    ['text' => 'All'],
    ['text' => 'Campus'],
    ['text' => 'Classrooms'],
    ['text' => 'Laboratories'],
    ['text' => 'Sports'],
    ['text' => 'Events'],
    ['text' => 'Annual Day'],
    ['text' => 'Independence Day'],
    ['text' => 'Competitions'],
    ['text' => 'Student Life'],
    ['text' => 'Alumni Meet'],
    ['text' => 'Videos'],
    ['text' => 'Virtual Tour']
];

// Campus Life & Landmarks
$campus_tag = $campus_landmarks['tag'] ?? 'VYASA ESTATE';
$campus_title = $campus_landmarks['title'] ?? 'Campus Life & Landmarks';
$campus_desc = $campus_landmarks['desc'] ?? ($campus_landmarks['description'] ?? 'Nurturing intellectual and physical growth within state-of-the-art heritage landscapes, botanical gardens, and world-class educational spaces in Bengaluru.');
$campus_top_cards = $campus_landmarks['top_cards'] ?? [
    [
        'image' => ['src' => 'Images/Creative Minds.webp', 'alt' => 'Academic Block'],
        'category' => 'CAMPUS',
        'title' => 'VIS Main Academic Block',
        'desc' => 'Our flagship administrative and secondary educational facility established with grand classical pillars and deep red architectural facades.'
    ],
    [
        'image' => ['src' => 'Images/Empowered Educators.webp', 'alt' => 'Botanical Gardens'],
        'category' => 'CAMPUS',
        'title' => 'Botanical Learning Gardens',
        'desc' => 'A tranquil eco-friendly environment curated for student reflection, outdoor botany lessons, and mindfulness sessions.'
    ]
];
$campus_bottom_cards = $campus_landmarks['bottom_cards'] ?? [
    [
        'image' => ['src' => 'Images/Innovation & Tech.webp', 'alt' => 'Library'],
        'category' => 'CAMPUS',
        'title' => 'Centennial Central Library'
    ],
    [
        'image' => ['src' => 'Images/Campus.webp', 'alt' => 'Amphitheater'],
        'category' => 'CAMPUS',
        'title' => 'Central Amphitheater'
    ],
    [
        'image' => ['src' => 'Images/International School.webp', 'alt' => 'Welcome Portal'],
        'category' => 'CAMPUS',
        'title' => 'The Welcome Portal'
    ]
];

// Modern Classrooms
$classrooms_tag = $classrooms['tag'] ?? 'INTERACTIVE SPACES';
$classrooms_title = $classrooms['title'] ?? 'Modern Classrooms';
$classrooms_desc = $classrooms['desc'] ?? ($classrooms['description'] ?? 'Every Vyasa learning room is outfitted with intelligent smart boards, modular posture-correct student seating, and wide-span natural light windows.');
$classrooms_cards = $classrooms['cards'] ?? [
    [
        'image' => ['src' => 'Images/Creative Minds.webp', 'alt' => 'Senior Smart Classrooms'],
        'category' => 'CLASSROOMS',
        'title' => 'Senior Smart Classrooms',
        'desc' => 'Equipped with 4K touch-sensitive interactive displays and hybrid digital-le...'
    ],
    [
        'image' => ['src' => 'Images/Empowered Educators.webp', 'alt' => 'Pre-Primary Play Lab'],
        'category' => 'CLASSROOMS',
        'title' => 'Pre-Primary Play Lab',
        'desc' => 'Vibrant environments dedicated to tactile learning, motor skill play, and int...'
    ],
    [
        'image' => ['src' => 'Images/Innovation & Tech.webp', 'alt' => 'Srinivasa Lecture Theater'],
        'category' => 'CLASSROOMS',
        'title' => 'Srinivasa Lecture Theater',
        'desc' => 'Designed for larger collaborative seminars, guest speaker presentations,...'
    ],
    [
        'image' => ['src' => 'Images/Campus.webp', 'alt' => 'Creative Workrooms'],
        'category' => 'CLASSROOMS',
        'title' => 'Creative Workrooms',
        'desc' => 'Modular project-based layout spaces ideal for group research and peer-led te...'
    ]
];

// Cutting-Edge Laboratories
$labs_tag = $laboratories['tag'] ?? 'SCIENTIFIC RIGOUR';
$labs_title = $laboratories['title'] ?? 'Cutting-Edge Laboratories';
$labs_desc = $laboratories['desc'] ?? ($laboratories['description'] ?? 'Empowering Vyasa students to transition from abstract textbook theory into tactile scientific discovery through modern specialized laboratory hubs.');
$labs_cards = $laboratories['cards'] ?? [
    [
        'image' => ['src' => 'Images/Creative Minds.webp', 'alt' => 'Chemistry Research Suite'],
        'category' => 'LABORATORIES',
        'title' => 'Chemistry Research Suite',
        'desc' => 'Outfitted with individual fume hoods, modern gas-liquid apparatus, and comp...'
    ],
    [
        'image' => ['src' => 'Images/Empowered Educators.webp', 'alt' => 'Advanced Physics Lab'],
        'category' => 'LABORATORIES',
        'title' => 'Advanced Physics Lab',
        'desc' => 'Advanced setups for exploring wave optics, mechanical dynamics, and electr...'
    ],
    [
        'image' => ['src' => 'Images/Innovation & Tech.webp', 'alt' => 'Micro-Biology Workspace'],
        'category' => 'LABORATORIES',
        'title' => 'Micro-Biology Workspace',
        'desc' => 'Featuring high-grade optical microscopes, live tissue cultures, and a...'
    ],
    [
        'image' => ['src' => 'Images/Campus.webp', 'alt' => 'IT & Robotics Lab'],
        'category' => 'LABORATORIES',
        'title' => 'IT & Robotics Lab',
        'desc' => 'Equipped with robust software-engineering stations, Arduino modules,...'
    ]
];

// Sports Fields & Athletics
$sports_tag = $sports['tag'] ?? 'CHAMPIONSHIP SPIRIT';
$sports_title = $sports['title'] ?? 'Sports Fields & Athletics';
$sports_desc = $sports['desc'] ?? ($sports['description'] ?? 'Vyasa champions a vigorous physical curriculum. Our sprawling grounds host specialized arenas for football, cricket, basketball, and professional indoor games.');
$sports_cards = $sports['cards'] ?? [
    [
        'image' => ['src' => 'Images/Creative Minds.webp', 'alt' => 'The Main Athletics Arena'],
        'category' => 'SPORTS',
        'title' => 'The Main Athletics Arena',
        'desc' => 'Lush natural-turf field equipped for tournament-grade football and compre...'
    ],
    [
        'image' => ['src' => 'Images/Empowered Educators.webp', 'alt' => 'High-Bounce Basketball Court'],
        'category' => 'SPORTS',
        'title' => 'High-Bounce Basketball Court',
        'desc' => 'Professional acrylic synthetic-surfaced court with night lighting for competitive...'
    ],
    [
        'image' => ['src' => 'Images/Innovation & Tech.webp', 'alt' => 'Cricket Practice Academy'],
        'category' => 'SPORTS',
        'title' => 'Cricket Practice Academy',
        'desc' => 'Features multi-lane professional turf and concrete pitches with automated bowli...'
    ],
    [
        'image' => ['src' => 'Images/Campus.webp', 'alt' => 'Indoor Games Hall'],
        'category' => 'SPORTS',
        'title' => 'Indoor Games Hall',
        'desc' => 'A dedicated space for Table Tennis, Badminton championships, chess tourn...'
    ]
];

// Events & Campus Culture
$events_tag = $events['tag'] ?? 'FLAGSHIP CHRONICLES';
$events_title = $events['title'] ?? 'Events & Campus Culture';
$events_desc = $events['desc'] ?? ($events['description'] ?? 'Step into our vibrant student showcase. From grand theatrical stage performances to patriotic observances and intellectually rigorous inter-school tournaments.');

$annual_day_badge = $events['annual_day_badge'] ?? 'FEATURED';
$annual_day_title = $events['annual_day_title'] ?? 'Annual Day Celebrations';
$annual_day_cards = $events['annual_day_cards'] ?? [
    [
        'image' => ['src' => 'Images/Creative Minds.webp', 'alt' => 'Classical Dance Showcase'],
        'category' => 'ANNUAL DAY',
        'title' => 'Classical Dance Showcase',
        'desc' => 'Our annual stage festival featuring elaborate classical choreographies and narrative student orchestras.'
    ],
    [
        'image' => ['src' => 'Images/Empowered Educators.webp', 'alt' => 'Sanskrit Drama Enactment'],
        'category' => 'ANNUAL DAY',
        'title' => 'Sanskrit Drama Enactment',
        'desc' => 'Reviving historical epics with meticulous classical dialogue, costume design, and student theatrical direction.'
    ],
    [
        'image' => ['src' => 'Images/Innovation & Tech.webp', 'alt' => 'The VIS Youth Orchestra'],
        'category' => 'ANNUAL DAY',
        'title' => 'The VIS Youth Orchestra',
        'desc' => 'A grand assembly of woodwind, brass, and traditional string musicians performing a classical-modern fusio...'
    ]
];

$independence_day_badge = $events['independence_day_badge'] ?? 'OBSERVANCE';
$independence_day_title = $events['independence_day_title'] ?? 'Independence Day Observance';
$independence_day_cards = $events['independence_day_cards'] ?? [
    [
        'image' => ['src' => 'Images/Campus.webp', 'alt' => 'Flag Hoisting Ceremony'],
        'category' => 'INDEPENDENCE DAY',
        'title' => 'Flag Hoisting Ceremony',
        'desc' => 'Honoring national heritage with patriotic songs, marching bands, and disciplined student salutes.'
    ],
    [
        'image' => ['src' => 'Images/Creative Minds.webp', 'alt' => 'Freedom Patriotic Art'],
        'category' => 'INDEPENDENCE DAY',
        'title' => 'Freedom Patriotic Art',
        'desc' => 'A beautiful tri-color mosaic crafted using natural dyes and sustainable sand-art mediums by Grade 9 artisans.'
    ],
    [
        'image' => ['src' => 'Images/Empowered Educators.webp', 'alt' => 'National Anthem Chorus'],
        'category' => 'INDEPENDENCE DAY',
        'title' => 'National Anthem Chorus',
        'desc' => 'A heart-warming choral performance from our pre-primary batch celebrating diversity and national unity.'
    ]
];

$competitions_badge = $events['competitions_badge'] ?? 'ACADEMICS';
$competitions_title = $events['competitions_title'] ?? 'Inter-School Tournaments';
$competitions_cards = $events['competitions_cards'] ?? [
    [
        'image' => ['src' => 'Images/Innovation & Tech.webp', 'alt' => 'Vidyasagar National Debate'],
        'category' => 'COMPETITIONS',
        'title' => 'Vidyasagar National Debate',
        'desc' => 'A prestigious assembly of young minds evaluating contemporary tech and societal topics.'
    ],
    [
        'image' => ['src' => 'Images/Campus.webp', 'alt' => 'Vyasa Innovation Science Fair'],
        'category' => 'COMPETITIONS',
        'title' => 'Vyasa Innovation Science Fair',
        'desc' => 'Interactive student-designed automation modules, eco-solutions, and live robotics demonstrations.'
    ],
    [
        'image' => ['src' => 'Images/Creative Minds.webp', 'alt' => 'The Annual General Quiz Bowl'],
        'category' => 'COMPETITIONS',
        'title' => 'The Annual General Quiz Bowl',
        'desc' => 'A thrilling test of encyclopedic knowledge spanning science, world history, and contemporary affairs.'
    ]
];

// Student Life & Friendships
$student_life_tag = $student_life['tag'] ?? 'EVERYDAY JOY';
$student_life_title = $student_life['title'] ?? 'Student Life & Friendships';
$student_life_desc = $student_life['desc'] ?? ($student_life['description'] ?? 'Behind outstanding board results lies a balanced student lifestyle. Explore our library sessions, group projects, and social interactions in green outdoor courtyards.');
$student_life_cards = $student_life['cards'] ?? [
    [
        'image' => ['src' => 'Images/Creative Minds.webp', 'alt' => 'Central Library Studies'],
        'category' => 'STUDENT LIFE',
        'title' => 'Central Library Studies'
    ],
    [
        'image' => ['src' => 'Images/Empowered Educators.webp', 'alt' => 'The Green cafeteria'],
        'category' => 'STUDENT LIFE',
        'title' => 'The Green cafeteria'
    ],
    [
        'image' => ['src' => 'Images/Innovation & Tech.webp', 'alt' => 'Co-Curricular Art Lab'],
        'category' => 'STUDENT LIFE',
        'title' => 'Co-Curricular Art Lab'
    ],
    [
        'image' => ['src' => 'Images/Campus.webp', 'alt' => 'Peer-Mentorship Hours'],
        'category' => 'STUDENT LIFE',
        'title' => 'Peer-Mentorship Hours'
    ]
];

// Alumni Reunion Meets
$alumni_tag = $alumni['tag'] ?? 'VYASA LEGACY';
$alumni_title = $alumni['title'] ?? 'Alumni Reunion Meets';
$alumni_desc = $alumni['desc'] ?? ($alumni['description'] ?? 'Our proud graduates return to inspire the next generation, sharing global milestones from MIT, Cambridge, and deep-tech innovation ventures.');
$alumni_cards = $alumni['cards'] ?? [
    [
        'image' => ['src' => 'Images/Creative Minds.webp', 'alt' => 'Decadal Homecoming Gala'],
        'category' => 'ALUMNI MEET',
        'title' => 'Decadal Homecoming Gala',
        'desc' => 'Our primary annual gathering celebrating the heritage of our founding batches.'
    ],
    [
        'image' => ['src' => 'Images/Empowered Educators.webp', 'alt' => 'Distinguished Alumnus Lecture'],
        'category' => 'ALUMNI MEET',
        'title' => 'Distinguished Alumnus Lecture',
        'desc' => 'Dr. Vikram Aditya (Class of 2008) guiding high-schoolers on medical-tech research frontiers.'
    ],
    [
        'image' => ['src' => 'Images/Innovation & Tech.webp', 'alt' => 'Mentor Tribute Sessions'],
        'category' => 'ALUMNI MEET',
        'title' => 'Mentor Tribute Sessions',
        'desc' => 'Honoring our founding educators through dedicated student-endowed foundation funds.'
    ]
];

// Featured Video Highlights
$videos_tag = $videos['tag'] ?? 'CINEMATIC TOUR';
$videos_title = $videos['title'] ?? 'Featured Video Highlights';
$videos_desc = $videos['desc'] ?? ($videos['description'] ?? 'Experience the sights, sounds, and vibrant sporting energy of our campus through carefully crafted digital stories.');
$videos_cards = $videos['cards'] ?? [
    [
        'image' => ['src' => 'Images/Campus.webp', 'alt' => 'Campus Tour Walkthrough'],
        'title' => 'Campus Tour Walkthrough',
        'desc' => 'A 3-minute professional cinematic tour highlighting our modern classrooms, athletic areas, and gardens.'
    ],
    [
        'image' => ['src' => 'Images/Creative Minds.webp', 'alt' => 'Annual Day 2024 Highlights'],
        'title' => 'Annual Day 2024 Highlights',
        'desc' => 'Relive the theatrical plays, fusion orchestral symphonies, and student prize declarations.'
    ],
    [
        'image' => ['src' => 'Images/Empowered Educators.webp', 'alt' => 'Sports Day Recap Reel'],
        'title' => 'Sports Day Recap Reel',
        'desc' => 'An energetic recap of the track races, basketball tournaments, and victory-lap celebrations.'
    ]
];

// Virtual Tour CTA
$tour_title = $virtual_tour['title'] ?? 'Take a Virtual Tour';
$tour_desc = $virtual_tour['desc'] ?? ($virtual_tour['description'] ?? 'Cannot make it to Bengaluru for an in-person campus visit? Immerse yourself in our interactive 360-degree virtual walkthrough of modern laboratories, Central Library, and central gardens right from your home.');
$tour_btn = get_btn($virtual_tour['button'] ?? [], 'Start Virtual Tour →', '#');
$tour_btn_text = $tour_btn['text'] ?? 'Start Virtual Tour →';
$tour_btn_link = $tour_btn['link'] ?? ($tour_btn['url'] ?? '#');

$page_title = "Campus Visual Chronicles & Gallery - Vyasa";
$active_nav = "about";
$extra_css = ['css/pages/home.css', 'css/pages/gallery.css'];

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero-section">
    <div class="hero-overlay"></div>

    <div class="container hero-container">
        <!-- Navigation Bar -->
        <?php require_once __DIR__ . '/includes/navbar.php'; ?>

        <!-- Main Content -->
        <div class="gallery-hero-content">
            <h1 class="gallery-title"><?php echo render_heading_with_breaks($hero_title); ?></h1>
            <p class="gallery-subtitle">
                <?php echo e($hero_subtitle); ?>
            </p>
        </div>
    </div>
</section>

<!-- Gallery Filters Section -->
<section class="gallery-filters-section">
    <div class="container">
        <div class="gallery-filters-wrapper">
            <?php foreach ($filters as $idx => $f): ?>
                <?php 
                $f_text = $f['text'] ?? ($f['label'] ?? '');
                if (empty($f_text)) continue;
                $is_active = ($idx === 0) ? ' active' : '';
                ?>
                <button class="gallery-filter-btn<?php echo $is_active; ?>"><?php echo e($f_text); ?></button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Gallery Grid Section: Campus Life & Landmarks -->
<section class="gallery-grid-section">
    <div class="container">
        <div class="gallery-section-header">
            <div class="gallery-header-left">
                <span class="gallery-tag"><?php echo e($campus_tag); ?></span>
                <h2 class="gallery-h2"><?php echo e($campus_title); ?></h2>
            </div>
            <div class="gallery-header-right">
                <p><?php echo e($campus_desc); ?></p>
            </div>
        </div>

        <div class="gallery-layout">
            <!-- Top Row: 2 Cards -->
            <div class="gallery-row-2">
                <?php foreach ($campus_top_cards as $card): ?>
                    <?php 
                    $img = get_img($card['image'] ?? null, 'Images/Creative Minds.webp', $card['title'] ?? 'Academic Block');
                    $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Creative Minds.webp');
                    $alt = !empty($img['alt']) ? $img['alt'] : ($card['title'] ?? '');
                    ?>
                    <div class="gallery-card">
                        <div class="gallery-img-wrap"><img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>"></div>
                        <div class="gallery-content">
                            <span class="gallery-cat"><?php echo e($card['category'] ?? 'CAMPUS'); ?></span>
                            <h3><?php echo e($card['title'] ?? ''); ?></h3>
                            <?php if (!empty($card['desc'])): ?>
                                <p><?php echo e($card['desc']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Bottom Row: 3 Cards -->
            <div class="gallery-row-3">
                <?php foreach ($campus_bottom_cards as $card): ?>
                    <?php 
                    $img = get_img($card['image'] ?? null, 'Images/Innovation & Tech.webp', $card['title'] ?? 'Centennial Central Library');
                    $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Innovation & Tech.webp');
                    $alt = !empty($img['alt']) ? $img['alt'] : ($card['title'] ?? '');
                    ?>
                    <div class="gallery-card">
                        <div class="gallery-img-wrap"><img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>"></div>
                        <div class="gallery-content">
                            <span class="gallery-cat"><?php echo e($card['category'] ?? 'CAMPUS'); ?></span>
                            <h3><?php echo e($card['title'] ?? ''); ?></h3>
                            <?php if (!empty($card['desc'])): ?>
                                <p><?php echo e($card['desc']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Interactive Spaces Section: Modern Classrooms -->
<section class="gallery-grid-section">
    <div class="container">
        <div class="gallery-section-header">
            <div class="gallery-header-left">
                <span class="gallery-tag"><?php echo e($classrooms_tag); ?></span>
                <h2 class="gallery-h2"><?php echo e($classrooms_title); ?></h2>
            </div>
            <div class="gallery-header-right">
                <p><?php echo e($classrooms_desc); ?></p>
            </div>
        </div>

        <div class="gallery-layout">
            <div class="gallery-row-4">
                <?php foreach ($classrooms_cards as $card): ?>
                    <?php 
                    $img = get_img($card['image'] ?? null, 'Images/Creative Minds.webp', $card['title'] ?? 'Senior Smart Classrooms');
                    $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Creative Minds.webp');
                    $alt = !empty($img['alt']) ? $img['alt'] : ($card['title'] ?? '');
                    ?>
                    <div class="gallery-card">
                        <div class="gallery-img-wrap"><img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>"></div>
                        <div class="gallery-content">
                            <span class="gallery-cat"><?php echo e($card['category'] ?? 'CLASSROOMS'); ?></span>
                            <h3><?php echo e($card['title'] ?? ''); ?></h3>
                            <?php if (!empty($card['desc'])): ?>
                                <p><?php echo e($card['desc']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Laboratories Section: Cutting-Edge Laboratories -->
<section class="gallery-grid-section bg-grey">
    <div class="container">
        <div class="gallery-section-header">
            <div class="gallery-header-left">
                <span class="gallery-tag"><?php echo e($labs_tag); ?></span>
                <h2 class="gallery-h2"><?php echo e($labs_title); ?></h2>
            </div>
            <div class="gallery-header-right">
                <p><?php echo e($labs_desc); ?></p>
            </div>
        </div>

        <div class="gallery-layout">
            <div class="gallery-row-4">
                <?php foreach ($labs_cards as $card): ?>
                    <?php 
                    $img = get_img($card['image'] ?? null, 'Images/Creative Minds.webp', $card['title'] ?? 'Chemistry Research Suite');
                    $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Creative Minds.webp');
                    $alt = !empty($img['alt']) ? $img['alt'] : ($card['title'] ?? '');
                    ?>
                    <div class="gallery-card">
                        <div class="gallery-img-wrap"><img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>"></div>
                        <div class="gallery-content">
                            <span class="gallery-cat"><?php echo e($card['category'] ?? 'LABORATORIES'); ?></span>
                            <h3><?php echo e($card['title'] ?? ''); ?></h3>
                            <?php if (!empty($card['desc'])): ?>
                                <p><?php echo e($card['desc']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Sports Section: Sports Fields & Athletics -->
<section class="gallery-grid-section bg-white">
    <div class="container">
        <div class="gallery-section-header">
            <div class="gallery-header-left">
                <span class="gallery-tag"><?php echo e($sports_tag); ?></span>
                <h2 class="gallery-h2"><?php echo e($sports_title); ?></h2>
            </div>
            <div class="gallery-header-right">
                <p><?php echo e($sports_desc); ?></p>
            </div>
        </div>

        <div class="gallery-layout">
            <div class="gallery-row-4">
                <?php foreach ($sports_cards as $card): ?>
                    <?php 
                    $img = get_img($card['image'] ?? null, 'Images/Creative Minds.webp', $card['title'] ?? 'The Main Athletics Arena');
                    $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Creative Minds.webp');
                    $alt = !empty($img['alt']) ? $img['alt'] : ($card['title'] ?? '');
                    ?>
                    <div class="gallery-card">
                        <div class="gallery-img-wrap"><img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>"></div>
                        <div class="gallery-content">
                            <span class="gallery-cat"><?php echo e($card['category'] ?? 'SPORTS'); ?></span>
                            <h3><?php echo e($card['title'] ?? ''); ?></h3>
                            <?php if (!empty($card['desc'])): ?>
                                <p><?php echo e($card['desc']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Events & Campus Culture Section -->
<section class="gallery-grid-section bg-grey">
    <div class="container">
        <div class="gallery-section-header">
            <div class="gallery-header-left">
                <span class="gallery-tag"><?php echo e($events_tag); ?></span>
                <h2 class="gallery-h2"><?php echo e($events_title); ?></h2>
            </div>
            <div class="gallery-header-right">
                <p><?php echo e($events_desc); ?></p>
            </div>
        </div>

        <div class="gallery-layout events-layout">
            
            <!-- Sub Section 1: Annual Day Celebrations -->
            <div class="events-subsection">
                <div class="events-subheader">
                    <span class="events-badge"><?php echo e($annual_day_badge); ?></span>
                    <h3 class="events-h3"><?php echo e($annual_day_title); ?></h3>
                </div>
                <div class="gallery-row-3">
                    <?php foreach ($annual_day_cards as $card): ?>
                        <?php 
                        $img = get_img($card['image'] ?? null, 'Images/Creative Minds.webp', $card['title'] ?? 'Classical Dance Showcase');
                        $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Creative Minds.webp');
                        $alt = !empty($img['alt']) ? $img['alt'] : ($card['title'] ?? '');
                        ?>
                        <div class="gallery-card">
                            <div class="gallery-img-wrap"><img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>"></div>
                            <div class="gallery-content">
                                <span class="gallery-cat"><?php echo e($card['category'] ?? 'ANNUAL DAY'); ?></span>
                                <h3><?php echo e($card['title'] ?? ''); ?></h3>
                                <?php if (!empty($card['desc'])): ?>
                                    <p><?php echo e($card['desc']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Sub Section 2: Independence Day Observance -->
            <div class="events-subsection">
                <div class="events-subheader">
                    <span class="events-badge"><?php echo e($independence_day_badge); ?></span>
                    <h3 class="events-h3"><?php echo e($independence_day_title); ?></h3>
                </div>
                <div class="gallery-row-3">
                    <?php foreach ($independence_day_cards as $card): ?>
                        <?php 
                        $img = get_img($card['image'] ?? null, 'Images/Campus.webp', $card['title'] ?? 'Flag Hoisting Ceremony');
                        $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Campus.webp');
                        $alt = !empty($img['alt']) ? $img['alt'] : ($card['title'] ?? '');
                        ?>
                        <div class="gallery-card">
                            <div class="gallery-img-wrap"><img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>"></div>
                            <div class="gallery-content">
                                <span class="gallery-cat"><?php echo e($card['category'] ?? 'INDEPENDENCE DAY'); ?></span>
                                <h3><?php echo e($card['title'] ?? ''); ?></h3>
                                <?php if (!empty($card['desc'])): ?>
                                    <p><?php echo e($card['desc']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Sub Section 3: Inter-School Tournaments -->
            <div class="events-subsection">
                <div class="events-subheader">
                    <span class="events-badge"><?php echo e($competitions_badge); ?></span>
                    <h3 class="events-h3"><?php echo e($competitions_title); ?></h3>
                </div>
                <div class="gallery-row-3">
                    <?php foreach ($competitions_cards as $card): ?>
                        <?php 
                        $img = get_img($card['image'] ?? null, 'Images/Innovation & Tech.webp', $card['title'] ?? 'Vidyasagar National Debate');
                        $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Innovation & Tech.webp');
                        $alt = !empty($img['alt']) ? $img['alt'] : ($card['title'] ?? '');
                        ?>
                        <div class="gallery-card">
                            <div class="gallery-img-wrap"><img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>"></div>
                            <div class="gallery-content">
                                <span class="gallery-cat"><?php echo e($card['category'] ?? 'COMPETITIONS'); ?></span>
                                <h3><?php echo e($card['title'] ?? ''); ?></h3>
                                <?php if (!empty($card['desc'])): ?>
                                    <p><?php echo e($card['desc']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Student Life & Friendships Section -->
<section class="gallery-grid-section bg-white">
    <div class="container">
        <div class="gallery-section-header">
            <div class="gallery-header-left">
                <span class="gallery-tag"><?php echo e($student_life_tag); ?></span>
                <h2 class="gallery-h2"><?php echo e($student_life_title); ?></h2>
            </div>
            <div class="gallery-header-right">
                <p><?php echo e($student_life_desc); ?></p>
            </div>
        </div>

        <div class="gallery-layout">
            <div class="gallery-row-4">
                <?php foreach ($student_life_cards as $card): ?>
                    <?php 
                    $img = get_img($card['image'] ?? null, 'Images/Creative Minds.webp', $card['title'] ?? 'Central Library Studies');
                    $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Creative Minds.webp');
                    $alt = !empty($img['alt']) ? $img['alt'] : ($card['title'] ?? '');
                    ?>
                    <div class="gallery-card">
                        <div class="gallery-img-wrap"><img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>"></div>
                        <div class="gallery-content">
                            <span class="gallery-cat"><?php echo e($card['category'] ?? 'STUDENT LIFE'); ?></span>
                            <h3><?php echo e($card['title'] ?? ''); ?></h3>
                            <?php if (!empty($card['desc'])): ?>
                                <p><?php echo e($card['desc']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Alumni Reunion Meets Section -->
<section class="gallery-grid-section bg-grey">
    <div class="container">
        <div class="gallery-section-header">
            <div class="gallery-header-left">
                <span class="gallery-tag"><?php echo e($alumni_tag); ?></span>
                <h2 class="gallery-h2"><?php echo e($alumni_title); ?></h2>
            </div>
            <div class="gallery-header-right">
                <p><?php echo e($alumni_desc); ?></p>
            </div>
        </div>

        <div class="gallery-layout">
            <div class="gallery-row-3">
                <?php foreach ($alumni_cards as $card): ?>
                    <?php 
                    $img = get_img($card['image'] ?? null, 'Images/Creative Minds.webp', $card['title'] ?? 'Decadal Homecoming Gala');
                    $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Creative Minds.webp');
                    $alt = !empty($img['alt']) ? $img['alt'] : ($card['title'] ?? '');
                    ?>
                    <div class="gallery-card">
                        <div class="gallery-img-wrap"><img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>"></div>
                        <div class="gallery-content">
                            <span class="gallery-cat"><?php echo e($card['category'] ?? 'ALUMNI MEET'); ?></span>
                            <h3><?php echo e($card['title'] ?? ''); ?></h3>
                            <?php if (!empty($card['desc'])): ?>
                                <p><?php echo e($card['desc']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Featured Video Highlights Section -->
<section class="gallery-grid-section bg-white">
    <div class="container">
        <div class="gallery-section-header">
            <div class="gallery-header-left">
                <span class="gallery-tag"><?php echo e($videos_tag); ?></span>
                <h2 class="gallery-h2"><?php echo e($videos_title); ?></h2>
            </div>
            <div class="gallery-header-right">
                <p><?php echo e($videos_desc); ?></p>
            </div>
        </div>

        <div class="gallery-layout">
            <div class="gallery-row-3">
                <?php foreach ($videos_cards as $card): ?>
                    <?php 
                    $img = get_img($card['image'] ?? null, 'Images/Campus.webp', $card['title'] ?? 'Video');
                    $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Campus.webp');
                    $alt = !empty($img['alt']) ? $img['alt'] : ($card['title'] ?? '');
                    ?>
                    <div class="gallery-card">
                        <div class="gallery-img-wrap">
                            <img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>">
                            <div class="play-btn-overlay"></div>
                        </div>
                        <div class="gallery-content">
                            <h3><?php echo e($card['title'] ?? ''); ?></h3>
                            <?php if (!empty($card['desc'])): ?>
                                <p><?php echo e($card['desc']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Virtual Tour CTA Section -->
<section class="virtual-tour-cta-section">
    <div class="container">
        <div class="virtual-tour-banner">
            <div class="virtual-tour-content">
                <h2><?php echo e($tour_title); ?></h2>
                <p><?php echo e($tour_desc); ?></p>
                <a href="<?php echo e(asset_url($tour_btn_link)); ?>" class="btn-virtual-tour"><?php echo e($tour_btn_text); ?></a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
