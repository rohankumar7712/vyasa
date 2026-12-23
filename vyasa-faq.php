<?php
// ========================================================
// VYASA - FREQUENTLY ASKED QUESTIONS (FAQ) - VYASA
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_slug = 'vyasa-faq';
$sections = get_page_sections($page_slug);

// Extract sections
$hero = $sections['hero_section'] ?? [];
$filters_sec = $sections['filters_section'] ?? [];
$general = $sections['general_section'] ?? [];
$admissions = $sections['admissions_section'] ?? [];
$campus_life = $sections['campus_life_section'] ?? [];
$academics = $sections['academics_section'] ?? [];
$parent_services = $sections['parent_services_section'] ?? [];
$cta = $sections['cta_banner_section'] ?? [];

// Hero elements
$hero_img = get_img($hero['bg_image'] ?? ($hero['background_image'] ?? 'Images/Campus.webp'), 'Images/Campus.webp', 'FAQ Hero Background');
$hero_bg = !empty($hero_img['src']) ? asset_url($hero_img['src']) : asset_url('Images/Campus.webp');
$hero_badge = $hero['badge'] ?? 'INFORMATION PORTAL';
$hero_title = $hero['title'] ?? "Frequently Asked<br>Questions";
$hero_desc = $hero['desc'] ?? ($hero['description'] ?? 'Find answers to commonly asked questions regarding our academic structure, admissions framework, vibrant student housing, and support ecosystems.');

// Filters elements
$filters = $filters_sec['filters'] ?? [
    ['text' => 'General Questions', 'link' => '#general'],
    ['text' => 'Admissions', 'link' => '#admissions'],
    ['text' => 'Academics', 'link' => '#academics'],
    ['text' => 'Campus Life', 'link' => '#campus-life'],
    ['text' => 'Parent Services', 'link' => '#parent-services']
];

// General queries
$general_id = !empty($general['section_id']) ? $general['section_id'] : 'general';
$general_subtitle = $general['subtitle'] ?? 'PRIMARY CATEGORY';
$general_title = $general['title'] ?? 'General Campus Queries';
$general_desc = $general['desc'] ?? ($general['description'] ?? 'Understand our foundational structure, Bengaluru campus location, and primary core values.');
$general_faqs = $general['faqs'] ?? [
    [
        'question' => 'What is the Vyasa Group of Institutions?',
        'answer' => 'Vyasa Group of Institutions is a premier educational establishment dedicated to academic excellence, innovative pedagogy, and sound character development. We provide global standard pedagogy combined with specialized state-of-the-art facilities across STEM, management, and arts.'
    ],
    [
        'question' => 'Where is the campus located and how do I visit?',
        'answer' => "Our flagship campus is located in the heart of Bengaluru. You can schedule a guided campus tour by contacting our admissions office or booking a slot through our website's Admissions page."
    ],
    [
        'question' => 'Are the academic programs offered by Vyasa accredited globally?',
        'answer' => 'Yes, our curriculum is globally benchmarked and our institutions hold accreditations from leading national and international educational boards, ensuring seamless transition for higher education abroad.'
    ]
];

// Admissions
$admissions_id = !empty($admissions['section_id']) ? $admissions['section_id'] : 'admissions';
$admissions_subtitle = $admissions['subtitle'] ?? 'ACADEMICS & ENROLLMENT';
$admissions_title = $admissions['title'] ?? 'Admission Criteria & Requirements';
$admissions_desc = $admissions['desc'] ?? ($admissions['description'] ?? 'Details regarding qualification criteria, fee structures, student admissions, and application schedules.');
$admissions_faqs = $admissions['faqs'] ?? [
    [
        'question' => 'What are the primary admission requirements and selection criteria?',
        'answer' => 'We look for balanced profiles including consistent prior academic history, performance in our specialized cognitive assessment tests, and active engagement in co-curricular/sport activities. Individual requirements differ based on the selected grade levels.'
    ],
    [
        'question' => 'How do I initiate the online application process?',
        'answer' => 'You can initiate the process by clicking the "Apply Now" button at the top of our website. You will be prompted to create an applicant profile, upload required documents, and pay the application fee.'
    ],
    [
        'question' => 'What is the fee structure and do you offer financial aid?',
        'answer' => 'Our fee structure varies by grade and program. We do offer merit-based scholarships and need-based financial aid for qualifying students. Please refer to the Fee Structure section on the Admissions page for detailed breakdowns.'
    ],
    [
        'question' => 'What specialized technological resources are available to students?',
        'answer' => 'Students have access to smart classrooms, advanced robotics and AI labs, extensive digital libraries, and personalized learning tablets pre-loaded with interactive educational software.'
    ]
];

// Campus Life
$campus_life_id = !empty($campus_life['section_id']) ? $campus_life['section_id'] : 'campus-life';
$campus_life_subtitle = $campus_life['subtitle'] ?? 'RESIDENTIAL LIFE';
$campus_life_title = $campus_life['title'] ?? 'Vyasa Hostels & Campus Ecosystem';
$campus_life_desc = $campus_life['desc'] ?? ($campus_life['description'] ?? 'Learn about our separate housing wings, nutritious meals, security networks, and medical response structures.');
$campus_life_faqs = $campus_life['faqs'] ?? [
    [
        'question' => 'What safety measures are implemented for hostel residents?',
        'answer' => 'Safety is our top priority. Our hostels feature 24/7 CCTV surveillance, biometric access control, full-time resident wardens, and a strict no-unauthorized-visitor policy to ensure a secure environment.'
    ],
    [
        'question' => 'How is medical assistance handled on campus?',
        'answer' => 'We have a fully equipped on-campus infirmary staffed by qualified nurses 24/7, along with an on-call pediatrician. For emergencies, we have tie-ups with leading multi-specialty hospitals within a 5km radius and a dedicated campus ambulance.'
    ]
];

// Academics
$academics_id = !empty($academics['section_id']) ? $academics['section_id'] : 'academics';
$academics_subtitle = $academics['subtitle'] ?? 'ACADEMICS & CURRICULUM';
$academics_title = $academics['title'] ?? 'Curriculum & Student Development';
$academics_desc = $academics['desc'] ?? ($academics['description'] ?? 'Information about curriculum frameworks, teacher ratios, and competitive coaching.');
$academics_faqs = $academics['faqs'] ?? [
    [
        'question' => 'What curriculum frameworks are available?',
        'answer' => 'Vyasa primarily offers the CBSE curriculum, enriched with global STEM methodologies and active international project options for select grades.'
    ],
    [
        'question' => 'What is the teacher-to-student ratio?',
        'answer' => 'To ensure personalized guidance, we maintain a strict 1:15 ratio in Pre-Primary levels and 1:24 in higher cohorts.'
    ],
    [
        'question' => 'What competitive exams coaching is integrated?',
        'answer' => 'Vyasa offers fully integrated classroom preparation for JEE Main/Advanced, NEET, and KCET alongside state board curricula, saving student travel time.'
    ],
    [
        'question' => 'What are the college hours for Science and Commerce streams?',
        'answer' => 'Science stream integrated timings generally run from 8:30 AM to 3:30 PM (including mock tests). Commerce batches run from 8:30 AM to 1:30 PM.'
    ]
];

// Parent Services
$parent_services_id = !empty($parent_services['section_id']) ? $parent_services['section_id'] : 'parent-services';
$parent_services_subtitle = $parent_services['subtitle'] ?? 'PARENT PORTAL';
$parent_services_title = $parent_services['title'] ?? 'Parent Services & School Policies';
$parent_services_desc = $parent_services['desc'] ?? ($parent_services['description'] ?? 'Details on PTM scheduling, portal access, transport safety, and uniform purchases.');
$parent_services_faqs = $parent_services['faqs'] ?? [
    [
        'question' => 'How do I register for the online Parent Portal?',
        'answer' => 'New parents will receive an automated activation email with credential guidelines at the start of the academic year. If you have not received your setup link, please contact our IT concierge helpdesk.'
    ],
    [
        'question' => 'What is the procedure for scheduling a PTM meeting?',
        'answer' => "Parent-Teacher Meetings are scheduled through the Parent Portal app. Go to the 'PTM Scheduler' tab, select your child's class teacher, and book from the available 15-minute consultation slots."
    ],
    [
        'question' => 'Where can I purchase the prescribed school uniforms and books?',
        'answer' => 'Prescribed textbooks and school uniforms can be purchased directly from our authorized partner store located at the VIS Main Administration Block, open Monday to Saturday from 9:30 AM to 3:30 PM.'
    ],
    [
        'question' => 'How does the school manage student transport safety?',
        'answer' => 'Every school bus is equipped with a live GPS tracking beacon accessible on the Portal, dynamic speed governors, and a verified school security steward on every route.'
    ],
    [
        'question' => 'What is the school policy on child sickness and leave?',
        'answer' => 'If your child is sick, please update an absence notification directly via the Parent Portal before 8:30 AM. A formal medical certificate must be attached for leaves exceeding three consecutive school days.'
    ]
];

// CTA Banner
$cta_title = $cta['title'] ?? 'Still Have Unanswered Questions?';
$cta_desc = $cta['desc'] ?? ($cta['description'] ?? 'Our admissions concierge is standing by to clarify any technical questions regarding admission schedules, fee segments, transport routes, or hostel amenities.');
$cta_email = $cta['email'] ?? 'admissions@vyasagroup.edu.in';
$cta_phone = $cta['phone'] ?? '+91 (80) 4567 8900 / 8901';

$cta_primary_btn = get_btn($cta['primary_btn'] ?? [], 'Contact Us', 'contact-us.php');
$cta_primary_text = $cta_primary_btn['text'] ?? ($cta['primary_button_text'] ?? 'Contact Us');
$cta_primary_url = $cta_primary_btn['url'] ?? ($cta['primary_button_url'] ?? 'contact-us.php');

$cta_secondary_btn = get_btn($cta['secondary_btn'] ?? [], 'Admissions Guide', 'admissions.php');
$cta_secondary_text = $cta_secondary_btn['text'] ?? ($cta['secondary_button_text'] ?? 'Admissions Guide');
$cta_secondary_url = $cta_secondary_btn['url'] ?? ($cta['secondary_button_url'] ?? 'admissions.php');

$page_title = "Frequently Asked Questions (FAQ) - Vyasa";
$active_nav = "about";
$extra_css = ['css/pages/home.css', 'css/pages/faq.css'];

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero-section faq-hero" style="background: url('<?php echo e($hero_bg); ?>') no-repeat center center/cover;">
    <div class="hero-overlay"></div>
    <div class="container hero-container">
        <!-- Navigation Bar -->
        <?php require_once __DIR__ . '/includes/navbar.php'; ?>

        <!-- Main Content -->
        <div class="faq-hero-content">
            <span class="faq-badge"><?php echo e($hero_badge); ?></span>
            <h1 class="faq-hero-title"><?php echo render_heading_with_breaks($hero_title); ?></h1>
            <p class="faq-hero-desc">
                <?php echo e($hero_desc); ?>
            </p>
        </div>
    </div>
</section>

<!-- FAQ Page Wrapper -->
<div class="faq-page-wrapper">
    
    <!-- Filter Pills Section -->
    <section class="faq-filters-section">
        <div class="container faq-filters-container">
            <?php foreach ($filters as $filter): ?>
                <?php
                $f_text = $filter['text'] ?? ($filter['label'] ?? '');
                $f_link = $filter['link'] ?? ($filter['url'] ?? '#');
                if (empty($f_text)) continue;
                ?>
                <a href="<?php echo e($f_link); ?>" class="faq-filter-btn"><?php echo e($f_text); ?></a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Section 1: General Campus Queries -->
    <section id="<?php echo e($general_id); ?>" class="container faq-section">
        <div class="faq-header">
            <h4 class="faq-subtitle">
                <span class="red-dash"></span> <?php echo e($general_subtitle); ?>
            </h4>
            <h2 class="faq-title"><?php echo e($general_title); ?></h2>
            <p class="faq-desc"><?php echo e($general_desc); ?></p>
        </div>
        
        <div class="faq-accordion">
            <?php foreach ($general_faqs as $item): ?>
                <details class="faq-item">
                    <summary><?php echo e($item['question'] ?? ''); ?></summary>
                    <div class="faq-answer">
                        <?php echo nl2br(e($item['answer'] ?? '')); ?>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Section 2: Admission Criteria & Requirements -->
    <section id="<?php echo e($admissions_id); ?>" class="container faq-section">
        <div class="faq-header">
            <h4 class="faq-subtitle">
                <span class="red-dash"></span> <?php echo e($admissions_subtitle); ?>
            </h4>
            <h2 class="faq-title"><?php echo e($admissions_title); ?></h2>
            <p class="faq-desc"><?php echo e($admissions_desc); ?></p>
        </div>
        
        <div class="faq-accordion">
            <?php foreach ($admissions_faqs as $item): ?>
                <details class="faq-item">
                    <summary><?php echo e($item['question'] ?? ''); ?></summary>
                    <div class="faq-answer">
                        <?php echo nl2br(e($item['answer'] ?? '')); ?>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Section 3: Vyasa Hostels & Campus Ecosystem -->
    <section id="<?php echo e($campus_life_id); ?>" class="container faq-section">
        <div class="faq-header">
            <h4 class="faq-subtitle">
                <span class="red-dash"></span> <?php echo e($campus_life_subtitle); ?>
            </h4>
            <h2 class="faq-title"><?php echo e($campus_life_title); ?></h2>
            <p class="faq-desc"><?php echo e($campus_life_desc); ?></p>
        </div>
        
        <div class="faq-accordion">
            <?php foreach ($campus_life_faqs as $item): ?>
                <details class="faq-item">
                    <summary><?php echo e($item['question'] ?? ''); ?></summary>
                    <div class="faq-answer">
                        <?php echo nl2br(e($item['answer'] ?? '')); ?>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Section 4: Academics & Curriculum -->
    <section id="<?php echo e($academics_id); ?>" class="container faq-section">
        <div class="faq-header">
            <h4 class="faq-subtitle">
                <span class="red-dash"></span> <?php echo e($academics_subtitle); ?>
            </h4>
            <h2 class="faq-title"><?php echo e($academics_title); ?></h2>
            <p class="faq-desc"><?php echo e($academics_desc); ?></p>
        </div>
        
        <div class="faq-accordion">
            <?php foreach ($academics_faqs as $item): ?>
                <details class="faq-item">
                    <summary><?php echo e($item['question'] ?? ''); ?></summary>
                    <div class="faq-answer">
                        <?php echo nl2br(e($item['answer'] ?? '')); ?>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Section 5: Parent Portal & Operations -->
    <section id="<?php echo e($parent_services_id); ?>" class="container faq-section">
        <div class="faq-header">
            <h4 class="faq-subtitle">
                <span class="red-dash"></span> <?php echo e($parent_services_subtitle); ?>
            </h4>
            <h2 class="faq-title"><?php echo e($parent_services_title); ?></h2>
            <p class="faq-desc"><?php echo e($parent_services_desc); ?></p>
        </div>
        
        <div class="faq-accordion">
            <?php foreach ($parent_services_faqs as $item): ?>
                <details class="faq-item">
                    <summary><?php echo e($item['question'] ?? ''); ?></summary>
                    <div class="faq-answer">
                        <?php echo nl2br(e($item['answer'] ?? '')); ?>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- CTA Banner Section -->
    <section class="container faq-cta-section">
        <div class="faq-cta-banner">
            <div class="faq-cta-text">
                <h2 class="faq-cta-title"><?php echo e($cta_title); ?></h2>
                <p class="faq-cta-desc"><?php echo e($cta_desc); ?></p>
                <div class="faq-contact-list">
                    <?php if (!empty($cta_email)): ?>
                    <div class="faq-contact-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        <?php echo e($cta_email); ?>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($cta_phone)): ?>
                    <div class="faq-contact-item">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        <?php echo e($cta_phone); ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="faq-cta-actions">
                <?php if (!empty($cta_primary_text)): ?>
                <a href="<?php echo e(asset_url($cta_primary_url)); ?>" class="cta-btn-primary"><?php echo e($cta_primary_text); ?></a>
                <?php endif; ?>
                <?php if (!empty($cta_secondary_text)): ?>
                <a href="<?php echo e(asset_url($cta_secondary_url)); ?>" class="cta-btn-outline"><?php echo e($cta_secondary_text); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </section>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
