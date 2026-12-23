<?php
// ========================================================
// VYASA - DYNAMIC ADMISSIONS PAGE
// Powered by config/page_schemas.json & MySQL page_sections
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_title = "Admissions - Vyasa International School";
$page_desc  = "Admissions are now open for the 2026–27 academic session at Vyasa International School. Begin a journey centered around character, critical thinking, and holistic future preparation.";
$active_nav = "admissions";
$extra_css  = ['css/pages/home.css', 'css/pages/admissions.css'];

$admissionsSections = get_page_sections('admissions');

// 01. Hero Section
$hero = $admissionsSections['hero_section'] ?? ($admissionsSections['hero'] ?? []);
$heroTitle = $hero['title'] ?? 'A Pathway to Excellence';
$heroDesc  = $hero['description'] ?? 'Admissions are now open for the 2026–27 academic session at Vyasa International School. We invite you to begin a journey centered around character, critical thinking, and holistic future preparation.';
$heroBtn1  = get_btn($hero['primary_button'] ?? null, 'Apply Online Now', '#apply');
$heroBtn2  = get_btn($hero['secondary_button'] ?? null, 'Book a Slot / Campus Visit', '#campus-visit');

// 02. Admissions Philosophy Section
$phil_sec = $admissionsSections['philosophy_section'] ?? ($admissionsSections['philosophy'] ?? []);
$philTag   = $phil_sec['tag'] ?? 'ADMISSIONS PHILOSOPHY';
$philTitle = $phil_sec['title'] ?? 'Cultivating Curious Minds & Honest Hearts';
$philDesc  = $phil_sec['description'] ?? 'We believe a child’s school is a second home. Our admissions process is designed to be gentle, welcoming, and transparent—focusing on understanding your child’s unique capabilities rather than rigid competitive testing.';
$philStats = !empty($phil_sec['stats']) && is_array($phil_sec['stats']) ? $phil_sec['stats'] : [];

// 03. Enrollment Roadmap Section
$road_sec = $admissionsSections['roadmap_section'] ?? ($admissionsSections['roadmap'] ?? []);
$roadTag   = $road_sec['tag'] ?? 'STEP-BY-STEP FLOW';
$roadTitle = $road_sec['title'] ?? 'Our Enrollment Roadmap';
$roadDesc  = $road_sec['description'] ?? 'We have streamlined our intake journey into six simple milestones to ensure clarity and support at each checkpoint.';
$roadSteps = !empty($road_sec['steps']) && is_array($road_sec['steps']) ? $road_sec['steps'] : [];

// 04. Grade-Wise Eligibility Guidelines Section
$elig_sec = $admissionsSections['eligibility_section'] ?? ($admissionsSections['eligibility'] ?? []);
$eligTag   = $elig_sec['tag'] ?? 'AGE & CRITERIA';
$eligTitle = $elig_sec['title'] ?? 'Grade-Wise Eligibility Guidelines';
$eligDesc  = $elig_sec['description'] ?? 'Please review our standard age limits calculated as of June 1st of the entry academic year, aligned with central board mandates.';
$eligRows  = !empty($elig_sec['guidelines']) && is_array($elig_sec['guidelines']) ? $elig_sec['guidelines'] : [];

// 05. Fee Structure Section
$fin_sec = $admissionsSections['financial_section'] ?? ($admissionsSections['financial'] ?? []);
$finTag   = $fin_sec['tag'] ?? 'FINANCIAL GUIDE';
$finTitle = $fin_sec['title'] ?? 'Transparent Fee Framework';
$finDesc  = $fin_sec['description'] ?? 'We believe in zero surprise elements. Below is our complete primary and higher secondary fee structure for the 2026–27 period.';
$finRows  = !empty($fin_sec['fee_rows']) && is_array($fin_sec['fee_rows']) ? $fin_sec['fee_rows'] : [];
$finNote  = $fin_sec['note'] ?? 'Please Note: Uniform, transport, cafeteria, and boarding facilities are billed separately. Standard fees can be split into three terminal payments for families wishing to plan in segments.';

// 06. Financial Aid Section
$aid_sec = $admissionsSections['aid_section'] ?? ($admissionsSections['aid'] ?? []);
$aidTag   = $aid_sec['tag'] ?? 'FINANCIAL AID';
$aidTitle = $aid_sec['title'] ?? 'Nurturing Talent Through Scholarships';
$aidDesc  = $aid_sec['description'] ?? 'Vyasa supports exceptional performers across intellectual, creative, and sporting fields to guarantee financial barriers don\'t compromise growth.';
$aidCards = !empty($aid_sec['scholarships']) && is_array($aid_sec['scholarships']) ? $aid_sec['scholarships'] : [];

// 07. Required Documentation Section
$doc_sec = $admissionsSections['documentation_section'] ?? ($admissionsSections['documentation'] ?? []);
$docTag   = $doc_sec['tag'] ?? 'SUBMISSION CHECKLIST';
$docTitle = $doc_sec['title'] ?? 'Required Documentation';
$docDesc  = $doc_sec['description'] ?? 'Please prepare certified digital or physical copies of the following checklist items to attach with your formal admission request.';
$docItems = !empty($doc_sec['documents']) && is_array($doc_sec['documents']) ? $doc_sec['documents'] : [];
$docImg   = get_img($doc_sec['image'] ?? null, 'Images/Academic Excellence.webp', 'Required Documentation');

// 08. Admission Calendar Section
$cal_sec = $admissionsSections['calendar_section'] ?? ($admissionsSections['calendar'] ?? []);
$calTag   = $cal_sec['tag'] ?? 'ADMISSION CALENDAR';
$calTitle = $cal_sec['title'] ?? 'Key Entry Milestones (2026 Intake)';
$calDesc  = $cal_sec['description'] ?? 'Mark your planner with the critical entry windows below. Late cycle registrations will depend heavily on dynamic space availability.';
$calItems = !empty($cal_sec['milestones']) && is_array($cal_sec['milestones']) ? $cal_sec['milestones'] : [];

// 09. Prospectus Section
$pro_sec = $admissionsSections['prospectus_section'] ?? ($admissionsSections['prospectus'] ?? []);
$proTitle = $pro_sec['title'] ?? 'Admissions Prospectus 2026-27';
$proDesc  = $pro_sec['description'] ?? 'Download our complete course guide, detailing curriculum boards, fee segmentation rules, and co-curricular programs.';
$proBtn   = get_btn($pro_sec['button'] ?? null, 'Download PDF (4.8 MB)', 'assets/docs/Vyasa-Admissions-Prospectus.pdf');

// 10. Final CTA Section
$cta_sec = $admissionsSections['final_cta_section'] ?? ($admissionsSections['final_cta'] ?? []);
$ctaTitle = $cta_sec['title'] ?? 'Ready to Begin Your Vyasa Journey?';
$ctaDesc  = $cta_sec['description'] ?? 'Ensure your child gains admission to an institution built completely around active potential. Simple, secure digital applications can be initialized in 5 minutes.';
$ctaBtn   = get_btn($cta_sec['button'] ?? null, 'Apply For Admission Now', '#apply');

// 11. Daily Commute Section
$com_sec = $admissionsSections['commute_section'] ?? ($admissionsSections['commute'] ?? []);
$comTag   = $com_sec['tag'] ?? 'DAILY COMMUTE';
$comTitle = $com_sec['title'] ?? 'Safe, Connected School Bus Routes';
$comDesc  = $com_sec['description'] ?? 'Vyasa maintains extensive secure transport networks covering all major residential corridors in North Bengaluru.';
$comRoutes = !empty($com_sec['routes']) && is_array($com_sec['routes']) ? $com_sec['routes'] : [];
$comImg   = get_img($com_sec['image'] ?? null, 'Images/Community Service.webp', 'Vyasa Bus Routes Map');

// 12. On-Campus Boarding Section
$brd_sec = $admissionsSections['boarding_section'] ?? ($admissionsSections['boarding'] ?? []);
$brdTag   = $brd_sec['tag'] ?? 'ON-CAMPUS BOARDING';
$brdTitle = $brd_sec['title'] ?? 'Your Child\'s Secure Home Away From Home';
$brdDesc  = $brd_sec['description'] ?? 'For out-of-town learners, Vyasa offers elite living configurations with round-the-clock wardens and nutrition-designed meal plans.';
$brdFeatures = !empty($brd_sec['features']) && is_array($brd_sec['features']) ? $brd_sec['features'] : [];
$brdImg   = get_img($brd_sec['image'] ?? null, 'Images/Innovation & Tech.webp', 'On-Campus Boarding');

// 13. Speak To An Advisor Section
$adv_sec = $admissionsSections['advisor_section'] ?? ($admissionsSections['advisor'] ?? []);
$advTag   = $adv_sec['tag'] ?? 'PERSONAL SUPPORT';
$advTitle = $adv_sec['title'] ?? 'Speak To An Admissions Advisor';
$phoneTag = $adv_sec['phone_tag'] ?? 'DIRECT INQUIRY HELPLINE';
$phoneVal = $adv_sec['phone'] ?? '+91 - 73377 96644';
$emailTag = $adv_sec['email_tag'] ?? 'EMAIL ADMISSIONS DESK';
$emailVal = $adv_sec['email'] ?? 'admissions@vyasainternationalschool.org';
$formTitle = $adv_sec['form_title'] ?? 'Quick Inquiry Dispatch';

// 14. Campus Visit Section
$vis_sec = $admissionsSections['campus_visit_section'] ?? ($admissionsSections['campus_visit'] ?? []);
$visTag   = $vis_sec['tag'] ?? 'EXPERIENCE VYASA';
$visTitle = $vis_sec['title'] ?? 'Visit Our World-Class Campus';
$visDesc  = $vis_sec['description'] ?? 'The best way to understand the Vyasa advantage is by walking our science blocks, performing arts studios, and sprawling athletic grounds.';
$visBtn   = get_btn($vis_sec['button'] ?? null, 'Book a Slot / Campus Visit', 'contact-us.php#tour');
$visImg   = get_img($vis_sec['image'] ?? null, 'Images/Campus.webp', 'Vyasa Campus Atrium');

require_once __DIR__ . '/includes/header.php';
?>

    <!-- 01. Hero Section -->
    <section class="admissions-hero-section">
        <div class="admissions-hero-overlay"></div>
        
        <div class="admissions-hero-container">
            <!-- Navigation Bar -->
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <!-- Main Hero Content -->
            <div class="admissions-hero-content">
                <h1 class="admissions-hero-title"><?php echo render_heading_with_breaks($heroTitle); ?></h1>
                <p class="admissions-hero-desc">
                    <?php echo e($heroDesc); ?>
                </p>
                <div class="admissions-hero-buttons">
                    <a href="<?php echo e($heroBtn1['link']); ?>" class="btn-apply-online"><?php echo e($heroBtn1['text']); ?></a>
                    <a href="<?php echo e($heroBtn2['link']); ?>" class="btn-enquire"><?php echo e($heroBtn2['text']); ?></a>
                </div>
            </div>
        </div>
    </section>

    <!-- 02. Admissions Philosophy Section -->
    <section class="admissions-philosophy-section">
        <div class="admissions-container">
            <div class="philosophy-header">
                <span class="philosophy-tag"><?php echo e($philTag); ?></span>
                <h2 class="philosophy-title"><?php echo render_heading_with_breaks($philTitle); ?></h2>
                <p class="philosophy-desc">
                    <?php echo e($philDesc); ?>
                </p>
            </div>
            
            <hr class="philosophy-divider">
            
            <div class="philosophy-stats-grid">
                <?php foreach ($philStats as $stat): ?>
                <div class="philosophy-stat-card">
                    <div class="stat-number"><?php echo e($stat['number'] ?? ''); ?></div>
                    <div class="stat-title"><?php echo e($stat['title'] ?? ''); ?></div>
                    <div class="stat-desc"><?php echo e($stat['desc'] ?? ''); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 03. Enrollment Roadmap Section -->
    <section class="admissions-roadmap-section">
        <div class="admissions-container">
            <div class="roadmap-header">
                <div class="roadmap-header-left">
                    <span class="roadmap-tag"><?php echo e($roadTag); ?></span>
                    <h2 class="roadmap-title"><?php echo render_heading_with_breaks($roadTitle); ?></h2>
                </div>
                <div class="roadmap-header-right">
                    <p class="roadmap-desc">
                        <?php echo e($roadDesc); ?>
                    </p>
                </div>
            </div>
            
            <hr class="roadmap-divider">
            
            <div class="roadmap-grid">
                <?php foreach ($roadSteps as $step): ?>
                <div class="roadmap-card">
                    <div class="roadmap-card-header">
                        <span class="roadmap-stage"><?php echo e($step['stage'] ?? ''); ?></span>
                        <span class="roadmap-num"><?php echo e($step['num'] ?? ''); ?></span>
                    </div>
                    <h4 class="roadmap-card-title"><?php echo e($step['title'] ?? ''); ?></h4>
                    <p class="roadmap-card-desc"><?php echo e($step['desc'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 04. Grade-Wise Eligibility Guidelines Section -->
    <section class="admissions-eligibility-section">
        <div class="admissions-container">
            <div class="roadmap-header">
                <div class="roadmap-header-left">
                    <span class="roadmap-tag"><?php echo e($eligTag); ?></span>
                    <h2 class="roadmap-title"><?php echo render_heading_with_breaks($eligTitle); ?></h2>
                </div>
                <div class="roadmap-header-right">
                    <p class="roadmap-desc">
                        <?php echo e($eligDesc); ?>
                    </p>
                </div>
            </div>
            
            <hr class="roadmap-divider">
            
            <div class="eligibility-table-container">
                <table class="eligibility-table">
                    <thead>
                        <tr>
                            <th>Grade Level</th>
                            <th>Min Age Requirement</th>
                            <th>Prerequisites &amp; Prior Qualifications</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($eligRows as $row): ?>
                        <tr>
                            <td class="grade-col" data-label="Grade Level"><?php echo e($row['grade'] ?? ''); ?></td>
                            <td data-label="Min Age Requirement"><?php echo e($row['min_age'] ?? ''); ?></td>
                            <td data-label="Prerequisites & Prior Qualifications"><?php echo e($row['prerequisites'] ?? ''); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- 05. Financial Guide Section -->
    <section id="fee-structure" class="admissions-financial-section">
        <div class="admissions-container">
            <div class="roadmap-header">
                <div class="roadmap-header-left">
                    <span class="roadmap-tag"><?php echo e($finTag); ?></span>
                    <h2 class="roadmap-title"><?php echo render_heading_with_breaks($finTitle); ?></h2>
                </div>
                <div class="roadmap-header-right">
                    <p class="roadmap-desc">
                        <?php echo e($finDesc); ?>
                    </p>
                </div>
            </div>
            
            <hr class="roadmap-divider">
            
            <div class="eligibility-table-container">
                <table class="financial-table">
                    <thead>
                        <tr>
                            <th>Grade Block</th>
                            <th>Tuition Fee</th>
                            <th>Development Fund</th>
                            <th>Activity/Lab Fee</th>
                            <th class="text-right">Annual Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($finRows as $frow): ?>
                        <tr>
                            <td class="grade-col" data-label="Grade Block"><?php echo e($frow['grade_block'] ?? ''); ?></td>
                            <td data-label="Tuition Fee"><?php echo e($frow['tuition'] ?? ''); ?></td>
                            <td data-label="Development Fund"><?php echo e($frow['development'] ?? ''); ?></td>
                            <td data-label="Activity/Lab Fee"><?php echo e($frow['activity'] ?? ''); ?></td>
                            <td class="total-col" data-label="Annual Total"><?php echo e($frow['total'] ?? ''); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="financial-note">
                <p><?php echo e($finNote); ?></p>
            </div>
        </div>
    </section>

    <!-- 06. Financial Aid Section -->
    <section class="admissions-aid-section">
        <div class="admissions-container">
            <div class="roadmap-header">
                <div class="roadmap-header-left">
                    <span class="roadmap-tag"><?php echo e($aidTag); ?></span>
                    <h2 class="roadmap-title"><?php echo render_heading_with_breaks($aidTitle); ?></h2>
                </div>
                <div class="roadmap-header-right">
                    <p class="roadmap-desc">
                        <?php echo e($aidDesc); ?>
                    </p>
                </div>
            </div>
            
            <hr class="roadmap-divider">
            
            <div class="aid-grid">
                <?php foreach ($aidCards as $aid): ?>
                <div class="aid-card">
                    <h4 class="aid-card-title"><?php echo e($aid['title'] ?? ''); ?></h4>
                    <p class="aid-card-desc"><?php echo e($aid['desc'] ?? ''); ?></p>
                    <div class="aid-badge"><?php echo e($aid['badge'] ?? ''); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 07. Required Documentation Section -->
    <section class="admissions-documentation-section">
        <div class="admissions-container">
            <div class="roadmap-header">
                <div class="roadmap-header-left">
                    <span class="roadmap-tag"><?php echo e($docTag); ?></span>
                    <h2 class="roadmap-title"><?php echo render_heading_with_breaks($docTitle); ?></h2>
                </div>
                <div class="roadmap-header-right">
                    <p class="roadmap-desc">
                        <?php echo e($docDesc); ?>
                    </p>
                </div>
            </div>
            
            <hr class="roadmap-divider">
            
            <div class="documentation-content">
                <div class="documentation-list">
                    <?php foreach ($docItems as $ditem): ?>
                    <div class="doc-item">
                        <span class="doc-bullet"></span>
                        <span class="doc-text"><?php echo e(is_array($ditem) ? ($ditem['text'] ?? '') : $ditem); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="documentation-image">
                    <img src="<?php echo asset_url($docImg['src']); ?>" alt="<?php echo e($docImg['alt']); ?>">
                </div>
            </div>
        </div>
    </section>

    <!-- 08. Admission Calendar Section -->
    <section class="admissions-calendar-section">
        <div class="admissions-container">
            <div class="roadmap-header">
                <div class="roadmap-header-left">
                    <span class="roadmap-tag"><?php echo e($calTag); ?></span>
                    <h2 class="roadmap-title"><?php echo render_heading_with_breaks($calTitle); ?></h2>
                </div>
                <div class="roadmap-header-right">
                    <p class="roadmap-desc">
                        <?php echo e($calDesc); ?>
                    </p>
                </div>
            </div>
            
            <hr class="roadmap-divider">
            
            <div class="calendar-grid">
                <?php foreach ($calItems as $cal): ?>
                <div class="calendar-card">
                    <h5 class="calendar-date"><?php echo e($cal['date'] ?? ''); ?></h5>
                    <h4 class="calendar-card-title"><?php echo e($cal['title'] ?? ''); ?></h4>
                    <p class="calendar-card-desc"><?php echo e($cal['desc'] ?? ''); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 09. Prospectus Banner Section -->
    <section class="admissions-prospectus-section">
        <div class="admissions-container prospectus-container">
            <div class="prospectus-text">
                <h3 class="prospectus-title"><?php echo render_heading_with_breaks($proTitle); ?></h3>
                <p class="prospectus-desc"><?php echo e($proDesc); ?></p>
            </div>
            <div class="prospectus-action">
                <a href="<?php echo e($proBtn['link']); ?>" class="prospectus-btn"><?php echo e($proBtn['text']); ?></a>
            </div>
        </div>
    </section>

    <!-- 10. Final CTA Section -->
    <section class="admissions-final-cta-section">
        <div class="admissions-container">
            <h2 class="final-cta-title"><?php echo render_heading_with_breaks($ctaTitle); ?></h2>
            <p class="final-cta-desc"><?php echo e($ctaDesc); ?></p>
            <a href="<?php echo e($ctaBtn['link']); ?>" class="final-cta-btn"><?php echo e($ctaBtn['text']); ?></a>
        </div>
    </section>

    <!-- 11. Daily Commute Section -->
    <section class="admissions-commute-section">
        <div class="admissions-container">
            <div class="roadmap-header" style="margin-bottom: 20px;">
                <div class="roadmap-header-left">
                    <span class="roadmap-tag"><?php echo e($comTag); ?></span>
                    <h2 class="roadmap-title"><?php echo render_heading_with_breaks($comTitle); ?></h2>
                </div>
                <div class="roadmap-header-right">
                    <p class="roadmap-desc" style="font-size: 13px;">
                        <?php echo e($comDesc); ?>
                    </p>
                </div>
            </div>
            
            <hr class="roadmap-divider" style="margin-bottom: 25px;">
            
            <div class="commute-content">
                <div class="commute-text-side">
                    <div class="commute-routes">
                        <?php foreach ($comRoutes as $route): ?>
                        <div class="commute-route-card">
                            <div class="commute-route-info">
                                <h4 class="commute-route-title"><?php echo e($route['title'] ?? ''); ?></h4>
                                <p class="commute-route-stops"><?php echo e($route['stops'] ?? ''); ?></p>
                            </div>
                            <div class="commute-route-time"><?php echo e($route['time'] ?? ''); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="commute-img-side">
                    <img src="<?php echo asset_url($comImg['src']); ?>" alt="<?php echo e($comImg['alt']); ?>" style="border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); width: 100%; object-fit: cover;">
                </div>
            </div>
        </div>
    </section>
    
    <!-- 12. On-Campus Boarding Section -->
    <section class="admissions-boarding-section">
        <div class="admissions-container">
            <div class="boarding-content">
                <div class="boarding-img-side">
                    <img src="<?php echo asset_url($brdImg['src']); ?>" alt="<?php echo e($brdImg['alt']); ?>" style="border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); width: 100%; object-fit: cover;">
                </div>
                <div class="boarding-text-side">
                    <div class="roadmap-header" style="margin-bottom: 20px;">
                        <div class="roadmap-header-left" style="flex: auto;">
                            <span class="roadmap-tag"><?php echo e($brdTag); ?></span>
                            <h2 class="roadmap-title" style="font-size: 36px;"><?php echo render_heading_with_breaks($brdTitle); ?></h2>
                        </div>
                    </div>
                    <p class="roadmap-desc" style="font-size: 13px; margin-bottom: 30px;">
                        <?php echo e($brdDesc); ?>
                    </p>
                    <div class="documentation-list">
                        <?php foreach ($brdFeatures as $feat): ?>
                        <div class="doc-item">
                            <span class="doc-bullet"></span>
                            <div>
                                <h4 class="commute-route-title" style="margin:0; font-size: 14px;"><?php echo e($feat['title'] ?? ''); ?></h4>
                                <p class="commute-route-stops" style="font-size: 11px;"><?php echo e($feat['desc'] ?? ''); ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 13. Speak To An Advisor Section -->
    <section class="admissions-advisor-section">
        <div class="admissions-container">
            <div class="advisor-content">
                <div class="advisor-text-side">
                    <span class="roadmap-tag"><?php echo e($advTag); ?></span>
                    <h2 class="roadmap-title" style="font-size: 36px; margin-bottom: 30px;"><?php echo render_heading_with_breaks($advTitle); ?></h2>
                    
                    <hr class="campus-divider">
                    
                    <div style="margin-bottom: 20px;">
                        <span class="roadmap-tag" style="font-size: 9px; margin-bottom: 5px;"><?php echo e($phoneTag); ?></span>
                        <h4 style="color: #034b72; margin: 0; font-size: 18px; font-weight: 800;"><?php echo e($phoneVal); ?></h4>
                    </div>
                    <div>
                        <span class="roadmap-tag" style="font-size: 9px; margin-bottom: 5px;"><?php echo e($emailTag); ?></span>
                        <h4 style="color: #034b72; margin: 0; font-size: 16px; font-weight: 800; word-break: break-all;"><?php echo e($emailVal); ?></h4>
                    </div>
                </div>
                
                <div class="advisor-form-side">
                    <div class="inquiry-card">
                        <h3 style="color: #111a3b; margin-top: 0; margin-bottom: 20px; font-weight: 800; font-size: 18px;"><?php echo e($formTitle); ?></h3>
                        <form id="admissionsInquiryForm">
                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                            <input type="hidden" name="source_page" value="School">
                            <input type="text" name="ParentName" class="inquiry-input" placeholder="Full Parent Name" required>
                            <input type="tel" name="ContactNumber" class="inquiry-input" placeholder="Contact Number" required>
                            <select name="GradeInterested" class="inquiry-input" required style="color: #777;">
                                <option value="" disabled selected>Grade Interested In</option>
                                <option value="Kindergarten">Kindergarten</option>
                                <option value="Primary">Primary (1-5)</option>
                                <option value="Middle">Middle (6-8)</option>
                                <option value="High">High School (9-10)</option>
                                <option value="PU College">PU College (11-12)</option>
                            </select>
                            <button type="submit" id="admCallbackBtn" class="inquiry-submit-btn">Submit Callback Request</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const admForm = document.getElementById('admissionsInquiryForm');
        if (admForm) {
            admForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('admCallbackBtn');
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
                        alert(res.message || 'Thank you! Your callback request has been logged.');
                        admForm.reset();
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

    <!-- 14. Campus Visit Section -->
    <section id="campus-visit" class="admissions-campus-section">
        <div class="admissions-container">
            <div class="campus-content">
                <div class="campus-text-side">
                    <span class="roadmap-tag"><?php echo e($visTag); ?></span>
                    <h2 class="roadmap-title"><?php echo render_heading_with_breaks($visTitle); ?></h2>
                    <hr class="campus-divider">
                    <p class="campus-desc">
                        <?php echo e($visDesc); ?>
                    </p>
                    <a href="<?php echo e($visBtn['link']); ?>" class="campus-btn"><?php echo e($visBtn['text']); ?></a>
                </div>
                <div class="campus-img-side">
                    <img src="<?php echo asset_url($visImg['src']); ?>" alt="<?php echo e($visImg['alt']); ?>">
                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
