<?php
// ========================================================
// VYASA - NEWS, MEDIA COVERAGE & EVENTS - VYASA
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';
require_once __DIR__ . '/core/events-helper.php';

$page_slug = 'vyasa-news-and-events';
$sections = get_page_sections($page_slug);

// Extract sections
$hero = $sections['hero_section'] ?? [];
$latest_news = $sections['latest_news_section'] ?? [];
$flagship_events = $sections['flagship_events_section'] ?? [];
$academic_seminars = $sections['academic_seminars_section'] ?? [];
$sports_tournaments = $sections['sports_tournaments_section'] ?? [];
$creative_fests = $sections['creative_fests_section'] ?? [];
$workshops_sec = $sections['workshops_section'] ?? [];
$competitions_sec = $sections['competitions_section'] ?? [];
$milestones_sec = $sections['milestones_section'] ?? [];
$media_coverage = $sections['media_coverage_section'] ?? [];
$press_releases = $sections['press_releases_section'] ?? [];

// Hero elements
$hero_tag = $hero['tag'] ?? 'VYASA CHRONICLES';
$hero_title = $hero['title'] ?? 'News & Events';
$hero_subtitle = $hero['subtitle'] ?? 'Stay closely connected with our academic updates, institutional milestones, student accomplishments, and a vibrant canvas of co-curricular activities.';

// Latest News elements
$news_tag = $latest_news['tag'] ?? 'INSTITUTIONAL PULSE';
$news_title = $latest_news['title'] ?? 'Latest News & Updates';
$news_subtitle = $latest_news['subtitle'] ?? 'Catch up with the major announcements, policy updates, and milestones from across our campuses.';
$news_cards = $latest_news['news_cards'] ?? [];

// Load Live Articles from MySQL database if available
try {
    $pdo = get_db_connection();
    $dbArticles = $pdo->query("SELECT * FROM articles WHERE status = 'published' ORDER BY published_at DESC, created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
    if (!empty($dbArticles)) {
        $news_cards = [];
        foreach ($dbArticles as $art) {
            $catUpper = strtoupper($art['category'] ?: 'NEWS');
            $badgeClass = 'badge-blue';
            if (strpos($catUpper, 'STEM') !== false || strpos($catUpper, 'INNOV') !== false) {
                $badgeClass = 'badge-yellow';
            } elseif (strpos($catUpper, 'EVENT') !== false || strpos($catUpper, 'SPORT') !== false) {
                $badgeClass = 'badge-green';
            }
            
            $imgSrc = !empty($art['featured_image']) ? $art['featured_image'] : 'Images/Academic Excellence.webp';
            $news_cards[] = [
                'image' => ['src' => $imgSrc, 'alt' => $art['title']],
                'badge' => $catUpper,
                'badge_class' => $badgeClass,
                'date' => !empty($art['published_at']) ? date('F d, Y', strtotime($art['published_at'])) : date('F d, Y', strtotime($art['created_at'])),
                'title' => $art['title'],
                'desc' => !empty($art['excerpt']) ? $art['excerpt'] : (substr(strip_tags($art['content'] ?? ''), 0, 110) . '...'),
                'link_text' => 'Read Full Article →',
                'link_url' => !empty($art['slug'])
                    ? 'article.php?slug=' . urlencode($art['slug'])
                    : 'article.php?id=' . (int)$art['id']
            ];
        }
    }
} catch (Exception $e) {
    error_log("Failed to load articles from DB in news-and-events: " . $e->getMessage());
}

if (empty($news_cards)) {
    $news_cards = [
        [
            'image' => ['src' => 'Images/Academic Excellence.webp', 'alt' => 'Academic News'],
            'badge' => 'ACADEMIC',
            'badge_class' => 'badge-blue',
            'date' => 'March 10, 2026',
            'title' => 'Vyasa Group Announces Comprehensive Scholarship...',
            'desc' => 'Our new merit-cum-means scholarship initiative aims to support brilliant minds across the state...',
            'link_text' => 'Read Full Article →',
            'link_url' => '#'
        ],
        [
            'image' => ['src' => 'Images/Maker Space & STEM Lab.webp', 'alt' => 'Milestone News'],
            'badge' => 'MILESTONE',
            'badge_class' => 'badge-yellow',
            'date' => 'March 02, 2026',
            'title' => 'VIS Robotics Team Wins National Championship',
            'desc' => 'Competing against 40 top-tier schools, our automation model secured the first prize...',
            'link_text' => 'Read Full Article →',
            'link_url' => '#'
        ],
        [
            'image' => ['src' => 'Images/Smart Classrooms.webp', 'alt' => 'Admissions News'],
            'badge' => 'ADMISSIONS',
            'badge_class' => 'badge-blue',
            'date' => 'Feb 25, 2026',
            'title' => 'VIS Admissions Open for Academic Session...',
            'desc' => 'Admissions are officially open for Kindergarten through High School. Register early to secure...',
            'link_text' => 'Read Full Article →',
            'link_url' => '#'
        ]
    ];
}

// Featured Flagship Events elements
$events_tag = $flagship_events['tag'] ?? "WHAT'S COMING UP";
$events_title = $flagship_events['title'] ?? 'Featured Flagship Events';
$events_subtitle = $flagship_events['subtitle'] ?? 'Mark your calendars for key community gatherings and institutional events scheduled for this term.';
$large_event = $flagship_events['large_event'] ?? [];
$large_img_data = get_img($large_event['image'] ?? null, 'Images/Performing Arts.webp', 'Annual Day');
$large_img_src = !empty($large_img_data['src']) ? asset_url($large_img_data['src']) : asset_url('Images/Performing Arts.webp');
$large_img_alt = !empty($large_img_data['alt']) ? $large_img_data['alt'] : 'Annual Day';
$large_badge = $large_event['badge'] ?? 'CULTURAL';
$large_date = $large_event['date'] ?? 'APRIL 15';
$large_title = $large_event['title'] ?? '25th Annual Day Celebration & Cultural Extravaganza';
$large_desc = $large_event['desc'] ?? 'Celebrate a silver jubilee legacy of excellence at VYASA. The grand evening features a live classical fusion orchestra, theatrical performances, and the prestigious annual student achievement awards.';
$large_time = $large_event['time'] ?? '5:00 PM onwards';
$large_venue = $large_event['venue'] ?? 'Main Campus Amphitheater';

$small_events = $flagship_events['small_events'] ?? [
    [
        'month' => 'MAR',
        'day' => '20',
        'badge' => 'ACADEMIC',
        'badge_class' => 'badge-blue',
        'title' => 'Parent-Teacher Interactive Symposium',
        'meta' => 'Time: 9:00 AM | Venue: Seminar Hall'
    ],
    [
        'month' => 'MAR',
        'day' => '28',
        'badge' => 'SPORTS',
        'badge_class' => 'badge-green',
        'title' => 'Annual Inter-House Athletics Meet',
        'meta' => 'Time: 8:00 AM | Venue: Main Playgrounds'
    ],
    [
        'month' => 'APR',
        'day' => '05',
        'badge' => 'CULTURAL',
        'badge_class' => 'badge-red',
        'title' => 'Inter-School Literature Debate Fest',
        'meta' => 'Time: 10:00 AM | Venue: Conference Hall'
    ]
];

// Academic Seminars elements
$seminars_tag = $academic_seminars['tag'] ?? 'INTELLECTUAL FOCUS';
$seminars_title = $academic_seminars['title'] ?? 'Academic Seminars & Lectures';
$seminars_cards = $academic_seminars['cards'] ?? [
    [
        'date' => 'MARCH 22',
        'title' => 'AI & Ethic Symposium',
        'desc' => 'A detailed seminar inviting leading tech professionals to deliberate on the moral dimensions of AI in modern education frameworks.',
        'link_text' => 'Event Agenda →',
        'link_url' => '#'
    ],
    [
        'date' => 'APRIL 02',
        'title' => 'CBSE Board Prep Boot Camp',
        'desc' => 'Focused revision, blueprint breakdown, and time management coaching led by seasoned internal board examiners.',
        'link_text' => 'Event Agenda →',
        'link_url' => '#'
    ],
    [
        'date' => 'APRIL 10',
        'title' => 'STEM Research Showcase',
        'desc' => 'High School students exhibit innovative models addressing climate change and local bio-sustainability targets.',
        'link_text' => 'Event Agenda →',
        'link_url' => '#'
    ]
];

// Tournaments & Sports Meets elements
$sports_tag = $sports_tournaments['tag'] ?? 'ATHLETIC PROWESS';
$sports_title = $sports_tournaments['title'] ?? 'Tournaments & Sports Meets';
$sports_cards = $sports_tournaments['cards'] ?? [
    [
        'date' => 'MARCH 25',
        'title' => 'Inter-House Cricket League',
        'desc' => 'The signature annual tournament that brings our four houses together in cricket championships on the main turf.',
        'link_text' => 'View Fixtures →',
        'link_url' => '#'
    ],
    [
        'date' => 'APRIL 06',
        'title' => 'Interschool Chess Masters',
        'desc' => 'Vyasa hosts top mind-sports athletes from 15 regional institutions in a 5-round Swiss tournament.',
        'link_text' => 'View Fixtures →',
        'link_url' => '#'
    ],
    [
        'date' => 'APRIL 18',
        'title' => 'Classical Yoga Exhibition',
        'desc' => 'Showcasing the physical posture mastery and mindfulness achievements of our physical wellness classes.',
        'link_text' => 'View Fixtures →',
        'link_url' => '#'
    ]
];

// Fests, Drama & Creative Exhibitions elements
$fests_tag = $creative_fests['tag'] ?? 'ARTISTIC EXPRESSION';
$fests_title = $creative_fests['title'] ?? 'Fests, Drama & Creative Exhibitions';
$fests_cards = $creative_fests['cards'] ?? [
    [
        'date' => 'APRIL 01',
        'title' => 'Symphony Open Mic Day',
        'desc' => 'An acoustic-themed evening celebrating student classical instrumentalists and contemporary vocalists.',
        'link_text' => 'Explore Gallery →',
        'link_url' => '#'
    ],
    [
        'date' => 'APRIL 12',
        'title' => 'Annual Theater Production',
        'desc' => "Vyasa's dramatic society presents a premium local staging of Rabindranath Tagore's classical masterpieces.",
        'link_text' => 'Explore Gallery →',
        'link_url' => '#'
    ],
    [
        'date' => 'APRIL 20',
        'title' => 'Canvas & Clay Expo',
        'desc' => 'A curation of paintings, pottery, and mixed-media sculptures built entirely by middle school students.',
        'link_text' => 'Explore Gallery →',
        'link_url' => '#'
    ]
];

// Interactive Workshops & Webinars elements
$workshops_tag = $workshops_sec['tag'] ?? 'SKILL AUGMENTATION';
$workshops_title = $workshops_sec['title'] ?? 'Interactive Workshops & Webinars';
$workshops_subtitle = $workshops_sec['subtitle'] ?? 'Bridging physical classrooms with industry leadership through targeted skill sessions.';
$workshops_heading = $workshops_sec['workshops_heading'] ?? 'Hands-On Workshops (On-Campus)';
$workshops_list = $workshops_sec['workshops'] ?? [
    [
        'title' => 'Robotics & Arduino Programming',
        'meta' => 'Date: March 15 | Facilitator: Dr. Ramesh S.',
        'btn_text' => 'REGISTER',
        'btn_link' => '#'
    ],
    [
        'title' => 'Creative Writing & Journalism 101',
        'meta' => 'Date: March 24 | Facilitator: Mrs. Lakshmi N.',
        'btn_text' => 'REGISTER',
        'btn_link' => '#'
    ]
];
$webinars_heading = $workshops_sec['webinars_heading'] ?? 'Expert Webinars (Online)';
$webinars_list = $workshops_sec['webinars'] ?? [
    [
        'title' => 'AI-Ready: Careers of the Next Decade',
        'meta' => 'Date: March 18 | Speaker: Dr. Kumar (Managing Director)',
        'btn_text' => 'JOIN LIVE',
        'btn_link' => '#'
    ],
    [
        'title' => 'Wellness & Focus in High Pressure Exams',
        'meta' => 'Date: April 04 | Speaker: Sri. Vishwanath Hegde',
        'btn_text' => 'JOIN LIVE',
        'btn_link' => '#'
    ]
];

// Load Live Published Events from MySQL `events` table
$publicEventsById = [];
try {
    $pdo = get_db_connection();
    ensure_events_table($pdo);
    $dbEvents = $pdo->query("
        SELECT * FROM events
        WHERE status = 'published'
        ORDER BY is_featured DESC, COALESCE(event_date, '9999-12-31') ASC, id ASC
    ")->fetchAll(PDO::FETCH_ASSOC);

    if (!empty($dbEvents)) {
        $byType = [];
        foreach ($dbEvents as $evRow) {
            $evId = (int)$evRow['id'];
            $publicEventsById[$evId] = $evRow;
            $byType[$evRow['event_type']][] = $evRow;
        }

        if (!empty($byType['flagship'])) {
            $firstFlag = $byType['flagship'][0];
            $large_img_src = !empty($firstFlag['image_path']) ? asset_url($firstFlag['image_path']) : asset_url('Images/Performing Arts.webp');
            $large_img_alt = $firstFlag['title'];
            $large_badge   = !empty($firstFlag['badge_text']) ? $firstFlag['badge_text'] : 'CULTURAL';
            $large_date    = !empty($firstFlag['date_label']) ? $firstFlag['date_label'] : (!empty($firstFlag['event_date']) ? strtoupper(date('F d', strtotime($firstFlag['event_date']))) : '');
            $large_title   = $firstFlag['title'];
            $large_desc    = $firstFlag['short_desc'] ?? '';
            $large_time    = $firstFlag['time_text'] ?? '';
            $large_venue   = $firstFlag['venue'] ?? '';

            $restFlags = array_slice($byType['flagship'], 1);
            if (!empty($restFlags)) {
                $small_events = [];
                foreach ($restFlags as $sf) {
                    $dtTs = !empty($sf['event_date']) ? strtotime($sf['event_date']) : false;
                    $bText = strtoupper($sf['badge_text'] ?: 'EVENT');
                    $bCls = 'badge-blue';
                    if (strpos($bText, 'SPORT') !== false) $bCls = 'badge-green';
                    elseif (strpos($bText, 'CULTUR') !== false) $bCls = 'badge-red';
                    $metaParts = [];
                    if (!empty($sf['time_text'])) $metaParts[] = 'Time: ' . $sf['time_text'];
                    if (!empty($sf['venue'])) $metaParts[] = 'Venue: ' . $sf['venue'];
                    $small_events[] = [
                        'id'          => (int)$sf['id'],
                        'month'       => $dtTs ? strtoupper(date('M', $dtTs)) : strtoupper(substr((string)$sf['date_label'], 0, 3)),
                        'day'         => $dtTs ? date('d', $dtTs) : preg_replace('/\D+/', '', (string)$sf['date_label']),
                        'badge'       => $bText,
                        'badge_class' => $bCls,
                        'title'       => $sf['title'],
                        'meta'        => implode(' | ', $metaParts),
                    ];
                }
            }
        }

        $mapSimpleCards = static function (array $rows, string $defaultBtn): array {
            $out = [];
            foreach ($rows as $r) {
                $out[] = [
                    'id'             => (int)$r['id'],
                    'date'           => $r['date_label'] ?: (!empty($r['event_date']) ? strtoupper(date('F d', strtotime($r['event_date']))) : ''),
                    'title'          => $r['title'],
                    'desc'           => $r['short_desc'] ?? '',
                    'link_text'      => $r['action_label'] ?: $defaultBtn,
                    'link_url'       => $r['action_url'] ?? '',
                    'attachment_pdf' => $r['attachment_pdf'] ?? '',
                ];
            }
            return $out;
        };

        if (!empty($byType['seminar'])) $seminars_cards = $mapSimpleCards($byType['seminar'], 'Event Agenda →');
        if (!empty($byType['sports']))  $sports_cards   = $mapSimpleCards($byType['sports'], 'View Fixtures →');
        if (!empty($byType['fest']))    $fests_cards    = $mapSimpleCards($byType['fest'], 'Explore Gallery →');

        $mapWorkList = static function (array $rows, string $defaultBtn): array {
            $out = [];
            foreach ($rows as $r) {
                $metaParts = [];
                $dLbl = $r['date_label'] ?: (!empty($r['event_date']) ? date('F d', strtotime($r['event_date'])) : '');
                if ($dLbl !== '') $metaParts[] = 'Date: ' . $dLbl;
                if (!empty($r['speaker_or_host'])) $metaParts[] = ($r['event_type'] === 'webinar' ? 'Speaker: ' : 'Facilitator: ') . $r['speaker_or_host'];
                $out[] = [
                    'id'                => (int)$r['id'],
                    'title'             => $r['title'],
                    'meta'              => implode(' | ', $metaParts),
                    'btn_text'          => $r['action_label'] ?: $defaultBtn,
                    'btn_link'          => $r['action_url'] ?? '',
                    'attachment_pdf'    => $r['attachment_pdf'] ?? '',
                    'open_registration' => true,
                    'open_new_tab'      => ($r['event_type'] === 'webinar'),
                ];
            }
            return $out;
        };

        if (!empty($byType['workshop'])) $workshops_list = $mapWorkList($byType['workshop'], 'REGISTER');
        if (!empty($byType['webinar']))  $webinars_list  = $mapWorkList($byType['webinar'], 'JOIN LIVE');

        if (!empty($byType['competition'])) {
            $competitions_cards = [];
            foreach ($byType['competition'] as $c) {
                $bText = strtoupper($c['badge_text'] ?: 'COMPETITION');
                $bCls = 'badge-blue';
                if (strpos($bText, 'LIT') !== false) {
                    $bCls = 'badge-yellow';
                } elseif (strpos($bText, 'SPORT') !== false) {
                    $bCls = 'badge-green';
                }
                $competitions_cards[] = [
                    'id'                => (int)$c['id'],
                    'badge'             => $bText,
                    'badge_class'       => $bCls,
                    'deadline'          => $c['date_label'] ?: (!empty($c['event_date']) ? 'DEADLINE: ' . strtoupper(date('M d', strtotime($c['event_date']))) : ''),
                    'title'             => $c['title'],
                    'desc'              => $c['short_desc'] ?? '',
                    'link_text'         => $c['action_label'] ?: 'Submit Registration →',
                    'link_url'          => $c['action_url'] ?? '',
                    'attachment_pdf'    => $c['attachment_pdf'] ?? '',
                    'open_registration' => true,
                ];
            }
        }
    }
} catch (Exception $e) {
    error_log("Failed to load events from DB in news-and-events: " . $e->getMessage());
}

/**
 * Shared renderer for Event card / workshop action triggers (URL, PDF, Registration Form, or Details Modal).
 */
function render_event_action_control(array $item, string $cssClass, string $defaultLabel, string $urlKey = 'link_url', string $labelKey = 'link_text'): void {
    $label = !empty($item[$labelKey]) ? $item[$labelKey] : $defaultLabel;
    $url   = trim((string)($item[$urlKey] ?? ''));
    $pdf   = trim((string)($item['attachment_pdf'] ?? ''));
    $evId  = (int)($item['id'] ?? 0);

    if ($url !== '' && $url !== '#') {
        $targetAttr = !empty($item['open_new_tab']) ? ' target="_blank" rel="noopener noreferrer"' : '';
        echo '<a href="' . e(asset_url($url)) . '"' . $targetAttr . ' class="' . e($cssClass) . '">' . e($label) . '</a>';
        return;
    }
    if ($pdf !== '') {
        echo '<a href="' . e(asset_url($pdf)) . '" target="_blank" class="' . e($cssClass) . '">' . e($label) . '</a>';
        return;
    }
    if ($evId > 0) {
        $fn = !empty($item['open_registration']) ? 'openEventRegistrationModal' : 'openPublicEventModal';
        echo '<a href="#" onclick="event.preventDefault(); ' . $fn . '(' . $evId . ');" class="' . e($cssClass) . '">' . e($label) . '</a>';
        return;
    }
    echo '<a href="#" class="' . e($cssClass) . '">' . e($label) . '</a>';
}

// Upcoming Competitions elements
$competitions_tag = $competitions_sec['tag'] ?? 'TEST YOUR LIMITS';
$competitions_title = $competitions_sec['title'] ?? 'Upcoming Competitions';
$competitions_subtitle = $competitions_sec['subtitle'] ?? 'Excel, innovate and pit your skills against regional peers in our major student-led competitive meets.';
if (empty($competitions_cards)) {
    $competitions_cards = $competitions_sec['cards'] ?? [
    [
        'badge' => 'ACADEMIC',
        'badge_class' => 'badge-blue',
        'deadline' => 'DEADLINE: MAR 25',
        'title' => 'Annual Inter-School Science Olympiad',
        'desc' => 'Prizes worth ₹50,000 for top science modules, interactive chemistry demonstrations, and hardware design hacks.',
        'link_text' => 'Submit Registration →',
        'link_url' => '#'
    ],
    [
        'badge' => 'TECHNOLOGY',
        'badge_class' => 'badge-blue',
        'deadline' => 'DEADLINE: APR 05',
        'title' => 'Vyasa Senior Tech Hackathon',
        'desc' => 'A 24-hour coding sprint challenging high school students to code sustainable local environment automation modules.',
        'link_text' => 'Submit Registration →',
        'link_url' => '#'
    ],
    [
        'badge' => 'LITERATURE',
        'badge_class' => 'badge-yellow',
        'deadline' => 'DEADLINE: APR 10',
        'title' => 'State-level Poetry & Debate Championship',
        'desc' => 'Vyasa hosts the regional championship evaluated by award-winning local literary journalists and authors.',
        'link_text' => 'Submit Registration →',
        'link_url' => '#'
    ],
    [
        'badge' => 'SPORTS',
        'badge_class' => 'badge-green',
        'deadline' => 'DEADLINE: APR 15',
        'title' => 'Annual Inter-School Badminton Cup',
        'desc' => 'Welcoming boys and girls singles/doubles tournaments across under-14 and under-16 regional school divisions.',
        'link_text' => 'Submit Registration →',
        'link_url' => '#'
    ]
    ];
}

// Flagship Annual Milestones elements
$milestones_tag = $milestones_sec['tag'] ?? 'FLAGSHIP SHOWCASES';
$milestones_title = $milestones_sec['title'] ?? 'Flagship Annual Milestones';
$milestones_subtitle = $milestones_sec['subtitle'] ?? 'Deep-diving into our twin pillars of community pride — Annual Day and Sports Day celebrations.';
$milestones_cards = $milestones_sec['cards'] ?? [
    [
        'image' => ['src' => 'Images/Performing Arts.webp', 'alt' => 'Annual Day'],
        'title' => 'Silver Jubilee Annual Day',
        'desc' => 'This year\'s Silver Jubilee celebration focuses on "Vyasa\'s Legacy of Innovation." A brilliant evening of classical fusion orchestra, historical drama, and national award-winning student showcases.',
        'date' => 'DATE: APRIL 15, 2026',
        'venue' => 'Main Campus Ground'
    ],
    [
        'image' => ['src' => 'Images/Sports & Athletics.webp', 'alt' => 'Sports Championship'],
        'title' => 'Annual Sports Championship',
        'desc' => 'Compete, build resilience and foster unmatched team spirit. Track athletic championships, inter-house relays, and physical yoga demonstrations evaluated by state-level sports personalities.',
        'date' => 'DATE: MAY 02, 2026',
        'venue' => 'Athletics Stadium'
    ]
];

// Media & Public Coverage elements
$media_tag = $media_coverage['tag'] ?? 'IN THE PRESS';
$media_title = $media_coverage['title'] ?? 'Media & Public Coverage';
$media_subtitle = $media_coverage['subtitle'] ?? "See how Vyasa's milestones, educational achievements and board results are reported in state and national publications.";
$media_cards = $media_coverage['cards'] ?? [
    [
        'image' => ['src' => 'Images/Creative Minds.webp', 'alt' => 'The Hindu Coverage'],
        'publisher' => 'THE HINDU',
        'title' => 'Vyasa International School Honored with Acad...',
        'date' => 'Published: Jan 12, 2026'
    ],
    [
        'image' => ['src' => 'Images/Innovation & Tech.webp', 'alt' => 'Deccan Herald Coverage'],
        'publisher' => 'DECCAN HERALD',
        'title' => 'How Vyasa Group\'s Robotics Club is Revamping...',
        'date' => 'Published: Feb 18, 2026'
    ],
    [
        'image' => ['src' => 'Images/Ms. Revathi Raju.webp', 'alt' => 'Times of India Coverage'],
        'publisher' => 'TIMES OF INDIA',
        'title' => 'Board Exam Mastery: Ms. Revathi Raju Explains...',
        'date' => 'Published: Feb 28, 2026'
    ]
];

// Vyasa Press Releases elements
$press_tag = $press_releases['tag'] ?? 'OFFICIAL COMMS';
$press_title = $press_releases['title'] ?? 'Vyasa Press Releases';
$press_subtitle = $press_releases['subtitle'] ?? 'Access and download verified press notifications and corporate releases from Vyasa Administration.';
$press_list = $press_releases['releases'] ?? [
    [
        'date' => 'MARCH 05, 2026',
        'status' => 'FOR IMMEDIATE RELEASE',
        'title' => 'Statement on Revised CBSE Secondary Board Examination Blueprints and Mentorship',
        'desc' => 'Official directive and guidelines from Dr. Meera Sundaram (Academic Director) addressing curriculum revisions.',
        'btn_text' => 'DOWNLOAD PDF',
        'btn_link' => '#'
    ],
    [
        'date' => 'FEB 20, 2026',
        'status' => 'FOR IMMEDIATE RELEASE',
        'title' => 'Admissions Policy Updates and Customized Campus Tours for 2026 Sessions',
        'desc' => 'Announcing safety guidelines, schedule flexibilities, and admission timelines across all PU College and VIS departments.',
        'btn_text' => 'DOWNLOAD PDF',
        'btn_link' => '#'
    ],
    [
        'date' => 'JAN 15, 2026',
        'status' => 'FOR IMMEDIATE RELEASE',
        'title' => 'Collaboration with National STEM Council to Launch High School Robotics Labs',
        'desc' => 'Announcement of state-of-the-art laboratory deployment and specialized hardware resources at VIS.',
        'btn_text' => 'DOWNLOAD PDF',
        'btn_link' => '#'
    ]
];

$page_title = "News, Media Coverage & Events - Vyasa";
$active_nav = "about";
$extra_css = ['css/pages/home.css', 'css/pages/achievements.css', 'css/pages/news.css'];

require_once __DIR__ . '/includes/header.php';
?>

<section class="news-hero-section">
    <div class="news-overlay"></div>

    <div class="container hero-container">
        <!-- Navigation Bar -->
        <?php require_once __DIR__ . '/includes/navbar.php'; ?>

        <!-- Main Content -->
        <div class="news-hero-content">
            <div class="news-tag">
                <span class="news-tag-line"></span> <?php echo e($hero_tag); ?>
            </div>
            
            <h1 class="news-title"><?php echo render_heading_with_breaks($hero_title); ?></h1>
            
            <p class="news-subtitle">
                <?php echo e($hero_subtitle); ?>
            </p>
        </div>
    </div>
</section>

<!-- Latest News Section -->
<section class="news-section">
    <div class="container">
        <!-- Section Header -->
        <div class="news-section-header">
            <div class="news-header-left">
                <div class="news-tag-text"><?php echo e($news_tag); ?></div>
                <h2 class="news-section-title"><?php echo e($news_title); ?></h2>
            </div>
            <div class="news-header-right">
                <p class="news-section-subtitle">
                    <?php echo e($news_subtitle); ?>
                </p>
            </div>
        </div>

        <!-- News Grid -->
        <div class="news-grid">
            <?php foreach ($news_cards as $card): ?>
                <?php
                $img = get_img($card['image'] ?? null, 'Images/Academic Excellence.webp', 'Academic News');
                $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Academic Excellence.webp');
                $alt = !empty($img['alt']) ? $img['alt'] : 'Academic News';
                $badge_class = !empty($card['badge_class']) ? $card['badge_class'] : 'badge-blue';
                $link_text = !empty($card['link_text']) ? $card['link_text'] : 'Read Full Article →';
                $link_url = !empty($card['link_url']) ? $card['link_url'] : '#';
                ?>
                <div class="news-card">
                    <div class="news-card-img">
                        <img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>">
                    </div>
                    <div class="news-card-content">
                        <div class="news-card-meta">
                            <span class="news-badge <?php echo e($badge_class); ?>"><?php echo e($card['badge'] ?? 'ACADEMIC'); ?></span>
                            <span class="news-date"><?php echo e($card['date'] ?? ''); ?></span>
                        </div>
                        <h3 class="news-card-title"><?php echo e($card['title'] ?? ''); ?></h3>
                        <p class="news-card-desc">
                            <?php echo e($card['desc'] ?? ''); ?>
                        </p>
                        <a href="<?php echo e(asset_url($link_url)); ?>" class="news-read-more"><?php echo e($link_text); ?></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Flagship Events Section -->
<section class="news-section news-section-beige">
    <div class="container">
        <!-- Section Header -->
        <div class="events-section-header">
            <div class="news-header-left">
                <div class="news-tag-text"><?php echo e($events_tag); ?></div>
                <h2 class="news-section-title"><?php echo e($events_title); ?></h2>
            </div>
            <div class="news-header-right">
                <p class="news-section-subtitle">
                    <?php echo e($events_subtitle); ?>
                </p>
            </div>
        </div>

        <!-- Events Grid Layout -->
        <div class="events-grid">
            <!-- Large Event Card -->
            <div class="event-card-large">
                <div class="event-large-img">
                    <img src="<?php echo e($large_img_src); ?>" alt="<?php echo e($large_img_alt); ?>">
                </div>
                <div class="event-large-content">
                    <div class="news-card-meta mb-20">
                        <span class="news-badge badge-red"><?php echo e($large_badge); ?></span>
                        <span class="event-date-red"><?php echo e($large_date); ?></span>
                    </div>
                    <h3 class="event-large-title"><?php echo e($large_title); ?></h3>
                    <p class="event-large-desc">
                        <?php echo e($large_desc); ?>
                    </p>
                    <div class="event-large-footer">
                        <?php if (!empty($large_time)): ?>
                        <div class="event-footer-item">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            <?php echo e($large_time); ?>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($large_venue)): ?>
                        <div class="event-footer-item">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <?php echo e($large_venue); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Small Events List -->
            <div class="events-list">
                <?php foreach ($small_events as $se): ?>
                    <?php
                    $se_badge_class = !empty($se['badge_class']) ? $se['badge_class'] : 'badge-blue';
                    ?>
                    <div class="event-card-small">
                        <div class="event-date-box">
                            <span class="event-month"><?php echo e($se['month'] ?? ''); ?></span>
                            <span class="event-day"><?php echo e($se['day'] ?? ''); ?></span>
                        </div>
                        <div class="event-small-content">
                            <span class="news-badge <?php echo e($se_badge_class); ?>"><?php echo e($se['badge'] ?? ''); ?></span>
                            <h4 class="event-small-title"><?php echo e($se['title'] ?? ''); ?></h4>
                            <p class="event-small-meta"><?php echo e($se['meta'] ?? ''); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Academic Seminars Section -->
<section class="news-section section-white">
    <div class="container">
        <div class="events-section-header no-desc">
            <div class="news-header-left w-100">
                <div class="news-tag-text"><?php echo e($seminars_tag); ?></div>
                <h2 class="news-section-title"><?php echo e($seminars_title); ?></h2>
            </div>
        </div>
        
        <div class="list-grid">
            <?php foreach ($seminars_cards as $card): ?>
                <div class="list-card">
                    <div class="list-date"><?php echo e($card['date'] ?? ''); ?></div>
                    <h3 class="list-title"><?php echo e($card['title'] ?? ''); ?></h3>
                    <p class="list-desc"><?php echo e($card['desc'] ?? ''); ?></p>
                    <?php render_event_action_control($card, 'list-link', 'Event Agenda →'); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Tournaments & Sports Meets Section -->
<section class="news-section news-section-beige">
    <div class="container">
        <div class="events-section-header no-desc">
            <div class="news-header-left w-100">
                <div class="news-tag-text"><?php echo e($sports_tag); ?></div>
                <h2 class="news-section-title"><?php echo e($sports_title); ?></h2>
            </div>
        </div>
        
        <div class="list-grid">
            <?php foreach ($sports_cards as $card): ?>
                <div class="list-card">
                    <div class="list-date"><?php echo e($card['date'] ?? ''); ?></div>
                    <h3 class="list-title"><?php echo e($card['title'] ?? ''); ?></h3>
                    <p class="list-desc"><?php echo e($card['desc'] ?? ''); ?></p>
                    <?php render_event_action_control($card, 'list-link', 'View Fixtures →'); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Fests, Drama & Creative Exhibitions Section -->
<section class="news-section section-white">
    <div class="container">
        <div class="events-section-header no-desc">
            <div class="news-header-left w-100">
                <div class="news-tag-text"><?php echo e($fests_tag); ?></div>
                <h2 class="news-section-title"><?php echo e($fests_title); ?></h2>
            </div>
        </div>
        
        <div class="list-grid">
            <?php foreach ($fests_cards as $card): ?>
                <div class="list-card">
                    <div class="list-date"><?php echo e($card['date'] ?? ''); ?></div>
                    <h3 class="list-title"><?php echo e($card['title'] ?? ''); ?></h3>
                    <p class="list-desc"><?php echo e($card['desc'] ?? ''); ?></p>
                    <?php render_event_action_control($card, 'list-link', 'Explore Gallery →'); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Interactive Workshops Section -->
<section class="news-section news-section-beige">
    <div class="container">
        <div class="events-section-header no-desc">
            <div class="news-header-left w-100">
                <div class="news-tag-text"><?php echo e($workshops_tag); ?></div>
                <h2 class="news-section-title"><?php echo e($workshops_title); ?></h2>
                <p class="news-section-subtitle mt-15"><?php echo e($workshops_subtitle); ?></p>
            </div>
        </div>
        
        <div class="workshops-grid">
            <!-- Workshops Column -->
            <div class="workshops-col">
                <h3 class="workshops-col-title"><?php echo e($workshops_heading); ?></h3>
                
                <?php foreach ($workshops_list as $ws): ?>
                    <div class="workshop-card">
                        <div class="workshop-info">
                            <h4 class="workshop-title"><?php echo e($ws['title'] ?? ''); ?></h4>
                            <p class="workshop-meta"><?php echo e($ws['meta'] ?? ''); ?></p>
                        </div>
                        <?php render_event_action_control($ws, 'workshop-btn btn-red', 'REGISTER', 'btn_link', 'btn_text'); ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Webinars Column -->
            <div class="workshops-col">
                <h3 class="workshops-col-title"><?php echo e($webinars_heading); ?></h3>
                
                <?php foreach ($webinars_list as $wb): ?>
                    <div class="workshop-card">
                        <div class="workshop-info">
                            <h4 class="workshop-title"><?php echo e($wb['title'] ?? ''); ?></h4>
                            <p class="workshop-meta"><?php echo e($wb['meta'] ?? ''); ?></p>
                        </div>
                        <?php render_event_action_control($wb, 'workshop-btn btn-outline', 'JOIN LIVE', 'btn_link', 'btn_text'); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Upcoming Competitions Section -->
<section class="news-section section-white">
    <div class="container">
        <div class="events-section-header no-desc">
            <div class="news-header-left w-100">
                <div class="news-tag-text"><?php echo e($competitions_tag); ?></div>
                <h2 class="news-section-title"><?php echo e($competitions_title); ?></h2>
                <p class="news-section-subtitle mt-15"><?php echo e($competitions_subtitle); ?></p>
            </div>
        </div>
        
        <div class="competitions-grid">
            <?php foreach ($competitions_cards as $card): ?>
                <?php
                $comp_badge_class = !empty($card['badge_class']) ? $card['badge_class'] : 'badge-blue';
                ?>
                <div class="comp-card">
                    <div class="comp-meta">
                        <span class="news-badge <?php echo e($comp_badge_class); ?>"><?php echo e($card['badge'] ?? ''); ?></span>
                        <span class="comp-deadline"><?php echo e($card['deadline'] ?? ''); ?></span>
                    </div>
                    <h3 class="comp-title"><?php echo e($card['title'] ?? ''); ?></h3>
                    <p class="comp-desc"><?php echo e($card['desc'] ?? ''); ?></p>
                    <?php render_event_action_control($card, 'list-link', 'Submit Registration →'); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Flagship Milestones Section -->
<section class="news-section news-section-beige">
    <div class="container">
        <div class="events-section-header no-desc">
            <div class="news-header-left w-100">
                <div class="news-tag-text"><?php echo e($milestones_tag); ?></div>
                <h2 class="news-section-title"><?php echo e($milestones_title); ?></h2>
                <p class="news-section-subtitle mt-15"><?php echo e($milestones_subtitle); ?></p>
            </div>
        </div>
        
        <div class="milestones-grid">
            <?php foreach ($milestones_cards as $card): ?>
                <?php
                $img = get_img($card['image'] ?? null, 'Images/Performing Arts.webp', $card['title'] ?? 'Milestone');
                $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Performing Arts.webp');
                $alt = !empty($img['alt']) ? $img['alt'] : 'Milestone';
                ?>
                <div class="milestone-card">
                    <div class="milestone-img">
                        <img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>">
                    </div>
                    <div class="milestone-content">
                        <h3 class="milestone-title"><?php echo e($card['title'] ?? ''); ?></h3>
                        <p class="milestone-desc"><?php echo e($card['desc'] ?? ''); ?></p>
                        <div class="milestone-footer">
                            <span class="milestone-date"><?php echo e($card['date'] ?? ''); ?></span>
                            <?php if (!empty($card['venue'])): ?>
                                <span class="milestone-divider">|</span>
                                <span class="milestone-venue"><?php echo e($card['venue']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Media Coverage Section -->
<section id="media-coverage" class="news-section section-white">
    <div class="container">
        <div class="events-section-header no-desc">
            <div class="news-header-left w-100">
                <div class="news-tag-text"><?php echo e($media_tag); ?></div>
                <h2 class="news-section-title"><?php echo e($media_title); ?></h2>
                <p class="news-section-subtitle mt-15"><?php echo e($media_subtitle); ?></p>
            </div>
        </div>
        
        <div class="media-grid">
            <?php foreach ($media_cards as $card): ?>
                <?php
                $img = get_img($card['image'] ?? null, 'Images/Creative Minds.webp', $card['publisher'] ?? 'Media Coverage');
                if (($img['src'] ?? '') === 'Images/Empowered Educators.webp') {
                    $img['src'] = 'Images/Ms. Revathi Raju.webp';
                }
                $src = !empty($img['src']) ? asset_url($img['src']) : asset_url('Images/Creative Minds.webp');
                $alt = !empty($img['alt']) ? $img['alt'] : 'Media Coverage';
                ?>
                <div class="media-card">
                    <div class="media-img">
                        <img src="<?php echo e($src); ?>" alt="<?php echo e($alt); ?>" onerror="this.onerror=null;this.src='<?php echo e(asset_url('Images/Creative Minds.webp')); ?>';">
                    </div>
                    <div class="media-content">
                        <span class="media-publisher"><?php echo e($card['publisher'] ?? ''); ?></span>
                        <h3 class="media-title"><?php echo e($card['title'] ?? ''); ?></h3>
                        <p class="media-date"><?php echo e($card['date'] ?? ''); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Press Releases Section -->
<section class="news-section news-section-beige">
    <div class="container">
        <div class="events-section-header">
            <div class="news-header-left">
                <div class="news-tag-text"><?php echo e($press_tag); ?></div>
                <h2 class="news-section-title"><?php echo e($press_title); ?></h2>
            </div>
            <div class="news-header-right">
                <p class="news-section-subtitle">
                    <?php echo e($press_subtitle); ?>
                </p>
            </div>
        </div>
        
        <div class="press-list">
            <?php foreach ($press_list as $pr): ?>
                <div class="press-row">
                    <div class="press-meta">
                        <span class="press-date"><?php echo e($pr['date'] ?? ''); ?></span>
                        <span class="press-status"><?php echo e($pr['status'] ?? ''); ?></span>
                    </div>
                    <div class="press-content">
                        <h3 class="press-title"><?php echo e($pr['title'] ?? ''); ?></h3>
                        <p class="press-desc"><?php echo e($pr['desc'] ?? ''); ?></p>
                    </div>
                    <div class="press-action">
                        <a href="<?php echo e(asset_url($pr['btn_link'] ?? '#')); ?>" class="workshop-btn btn-outline"><?php echo e($pr['btn_text'] ?? 'DOWNLOAD PDF'); ?></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Public Event Agenda / Fixtures Details Modal -->
<div id="publicEventModalOverlay" onclick="closePublicEventModal()"
     style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(4px); z-index: 99999; align-items: center; justify-content: center; padding: 20px;">
    <div onclick="event.stopPropagation()"
         style="background: #ffffff; border-radius: 16px; width: 100%; max-width: 620px; max-height: 90vh; overflow-y: auto; box-shadow: 0 24px 48px rgba(0,0,0,0.25); position: relative;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; background: #f8fafc;">
            <div>
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                    <span id="pubEvBadge" style="font-size: 0.72rem; font-weight: 700; padding: 2px 9px; border-radius: 999px; background: #eff6ff; color: #1d4ed8; text-transform: uppercase;">EVENT</span>
                    <span id="pubEvDate" style="font-size: 0.8rem; font-weight: 700; color: #b45309;"></span>
                </div>
                <h3 id="pubEvTitle" style="margin: 0; font-size: 1.3rem; color: #0b2458; line-height: 1.3;">Event Title</h3>
            </div>
            <button type="button" onclick="closePublicEventModal()" aria-label="Close"
                    style="width: 34px; height: 34px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #475569; font-size: 18px; cursor: pointer; flex-shrink: 0;">&times;</button>
        </div>

        <div style="padding: 24px;">
            <div id="pubEvMetaRow" style="display: flex; flex-wrap: wrap; gap: 14px; font-size: 0.86rem; color: #475569; margin-bottom: 16px;"></div>
            <p id="pubEvShortDesc" style="font-size: 0.96rem; line-height: 1.65; color: #334155; margin: 0 0 18px 0;"></p>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px;">
                <div style="font-size: 0.76rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #002b7f; margin-bottom: 8px;">
                    Agenda / Schedule & Details
                </div>
                <div id="pubEvFullDetails" style="font-size: 0.92rem; line-height: 1.75; color: #1e293b; white-space: pre-line;"></div>
            </div>
        </div>

        <div style="padding: 16px 24px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px; background: #ffffff;">
            <button type="button" onclick="closePublicEventModal()" style="padding: 9px 18px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #334155; font-weight: 600; cursor: pointer;">Close</button>
            <a href="<?php echo BASE_URL; ?>/contact-us.php" style="padding: 9px 18px; border-radius: 8px; background: #002b7f; color: #ffffff; font-weight: 600; text-decoration: none;">Contact Admissions / Events Desk</a>
        </div>
    </div>
</div>

<!-- Competition / Event Registration Modal -->
<div id="eventRegModalOverlay" onclick="closeEventRegistrationModal()"
     style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(4px); z-index: 99999; align-items: center; justify-content: center; padding: 20px;">
    <div onclick="event.stopPropagation()"
         style="background: #ffffff; border-radius: 16px; width: 100%; max-width: 560px; max-height: 92vh; overflow-y: auto; box-shadow: 0 24px 48px rgba(0,0,0,0.25); position: relative;">
        <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; background: #f8fafc;">
            <div>
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                    <span id="regModalBadge" style="font-size: 0.72rem; font-weight: 700; padding: 2px 9px; border-radius: 999px; background: #eff6ff; color: #1d4ed8; text-transform: uppercase;">COMPETITION</span>
                    <span id="regModalDeadline" style="font-size: 0.78rem; font-weight: 700; color: #dc2626;"></span>
                </div>
                <h3 id="regModalTitle" style="margin: 0; font-size: 1.25rem; color: #0b2458; line-height: 1.3;">Competition Registration</h3>
            </div>
            <button type="button" onclick="closeEventRegistrationModal()" aria-label="Close"
                    style="width: 34px; height: 34px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #475569; font-size: 18px; cursor: pointer; flex-shrink: 0;">&times;</button>
        </div>

        <form id="eventRegistrationForm" onsubmit="submitEventRegistrationForm(event)" style="padding: 24px; margin: 0; display: flex; flex-direction: column; gap: 14px;">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="event_id" id="regEventId" value="">

            <div id="regModalMeta" style="font-size: 0.84rem; color: #475569; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; line-height: 1.55;"></div>

            <div id="regFormFeedback" style="display: none; padding: 11px 14px; border-radius: 8px; font-size: 0.88rem; font-weight: 600;"></div>

            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 5px;">Participant Full Name *</label>
                <input type="text" name="student_name" id="regStudentName" required placeholder="e.g. Aarav Sharma"
                       style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
            </div>

            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 5px;">School Name & Grade / Class *</label>
                <input type="text" name="school_or_grade" id="regSchoolGrade" required placeholder="e.g. Vyasa International School - Grade 10"
                       style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 5px;">Email Address *</label>
                    <input type="email" name="email" id="regEmail" required placeholder="student@example.com"
                           style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 5px;">Phone / WhatsApp *</label>
                    <input type="tel" name="phone" id="regPhone" required placeholder="+91 98765 43210"
                           style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;">
                </div>
            </div>

            <div>
                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 5px;">Team Members / Project Topic / Notes (Optional)</label>
                <textarea name="team_or_notes" id="regTeamNotes" rows="3" placeholder="Enter teammate names, category (Singles/Doubles), or project title..."
                          style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; font-family: inherit; box-sizing: border-box; resize: vertical;"></textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 8px; border-top: 1px solid #e2e8f0;">
                <button type="button" onclick="closeEventRegistrationModal()" style="height: 42px; padding: 0 18px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #334155; font-weight: 600; cursor: pointer;">Cancel</button>
                <button type="submit" id="regSubmitBtn" style="height: 42px; padding: 0 22px; border: none; border-radius: 8px; background: #002b7f; color: #ffffff; font-weight: 600; cursor: pointer;">Submit Registration</button>
            </div>
        </form>
    </div>
</div>

<script>
    window.PUBLIC_EVENTS_MAP = <?php echo json_encode($publicEventsById, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?> || {};

    function openPublicEventModal(id) {
        const ev = window.PUBLIC_EVENTS_MAP[Number(id)];
        if (!ev) return;

        document.getElementById('pubEvBadge').textContent = (ev.badge_text || ev.event_type || 'EVENT').toUpperCase();
        document.getElementById('pubEvDate').textContent = ev.date_label || ev.event_date || '';
        document.getElementById('pubEvTitle').textContent = ev.title || '';
        document.getElementById('pubEvShortDesc').textContent = ev.short_desc || '';
        document.getElementById('pubEvFullDetails').textContent = ev.full_details || ev.short_desc || 'Schedule details will be shared shortly.';

        const metaParts = [];
        if (ev.time_text) metaParts.push(`<span><i class="fa-regular fa-clock" style="color:#002b7f; margin-right:5px;"></i>${ev.time_text}</span>`);
        if (ev.venue) metaParts.push(`<span><i class="fa-solid fa-location-dot" style="color:#002b7f; margin-right:5px;"></i>${ev.venue}</span>`);
        if (ev.speaker_or_host) metaParts.push(`<span><i class="fa-regular fa-user" style="color:#002b7f; margin-right:5px;"></i>${ev.speaker_or_host}</span>`);
        document.getElementById('pubEvMetaRow').innerHTML = metaParts.join('');

        const overlay = document.getElementById('publicEventModalOverlay');
        overlay.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closePublicEventModal() {
        const overlay = document.getElementById('publicEventModalOverlay');
        if (overlay) overlay.style.display = 'none';
        document.body.style.overflow = '';
    }

    function openEventRegistrationModal(id) {
        const ev = window.PUBLIC_EVENTS_MAP[Number(id)];
        if (!ev) return;

        document.getElementById('eventRegistrationForm').reset();
        document.getElementById('regEventId').value = ev.id;
        document.getElementById('regModalBadge').textContent = (ev.badge_text || ev.event_type || 'EVENT').toUpperCase();
        document.getElementById('regModalDeadline').textContent = ev.date_label || '';
        document.getElementById('regModalTitle').textContent = ev.title || 'Competition Registration';

        const info = [];
        if (ev.venue) info.push('<strong>Venue:</strong> ' + ev.venue);
        if (ev.time_text) info.push('<strong>Schedule:</strong> ' + ev.time_text);
        if (ev.full_details) info.push('<div style="margin-top:4px; white-space:pre-line;">' + ev.full_details + '</div>');
        const metaBox = document.getElementById('regModalMeta');
        metaBox.innerHTML = info.join(' &nbsp;•&nbsp; ');
        metaBox.style.display = info.length ? 'block' : 'none';

        const fb = document.getElementById('regFormFeedback');
        fb.style.display = 'none';
        fb.textContent = '';

        const btn = document.getElementById('regSubmitBtn');
        btn.disabled = false;
        btn.textContent = 'Submit Registration';

        document.getElementById('eventRegModalOverlay').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeEventRegistrationModal() {
        const overlay = document.getElementById('eventRegModalOverlay');
        if (overlay) overlay.style.display = 'none';
        document.body.style.overflow = '';
    }

    async function submitEventRegistrationForm(e) {
        e.preventDefault();
        const form = e.target;
        const btn = document.getElementById('regSubmitBtn');
        const fb = document.getElementById('regFormFeedback');

        btn.disabled = true;
        btn.textContent = 'Submitting...';
        fb.style.display = 'none';

        try {
            const res = await fetch('<?php echo BASE_URL; ?>/api/submit-event-registration.php', {
                method: 'POST',
                body: new FormData(form)
            });
            const data = await res.json();
            fb.style.display = 'block';
            if (data && data.success) {
                fb.style.background = '#dcfce7';
                fb.style.color = '#166534';
                fb.style.border = '1px solid #bbf7d0';
                fb.textContent = data.message || 'Registration submitted successfully!';
                form.reset();
                document.getElementById('regEventId').value = '';
            } else {
                fb.style.background = '#fee2e2';
                fb.style.color = '#991b1b';
                fb.style.border = '1px solid #fecaca';
                fb.textContent = (data && data.message) ? data.message : 'Unable to submit registration.';
            }
        } catch (err) {
            fb.style.display = 'block';
            fb.style.background = '#fee2e2';
            fb.style.color = '#991b1b';
            fb.style.border = '1px solid #fecaca';
            fb.textContent = 'Network error. Please try again.';
        } finally {
            btn.disabled = false;
            btn.textContent = 'Submit Registration';
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePublicEventModal();
            closeEventRegistrationModal();
        }
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
