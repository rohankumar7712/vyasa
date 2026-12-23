<?php
// ========================================================
// VYASA - ACADEMIC BOARD EXAMINATION RESULTS - VYASA
// ========================================================

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/csrf.php';

$page_sections = get_page_sections('results');

$hero = $page_sections['hero_section'] ?? [];
$filters = $page_sections['filters_section'] ?? [];
$highlights = $page_sections['highlights_section'] ?? [];
$honour_roll = $page_sections['honour_roll_section'] ?? [];
$centum_scorers = $page_sections['centum_scorers_section'] ?? [];
$downloads = $page_sections['downloads_section'] ?? [];
$cta = $page_sections['cta_section'] ?? [];

$page_title = "Academic Board Examination Results - Vyasa";
$active_nav = "about";
$extra_css = ['css/pages/home.css', 'css/pages/results.css'];

require_once __DIR__ . '/includes/header.php';
?>

    <section class="results-hero-section">
        <div class="container hero-container">
            <!-- Navigation Bar -->
            <?php require_once __DIR__ . '/includes/navbar.php'; ?>

            <!-- Hero Content -->
            <div class="results-hero-content">
                <span class="results-tag"><?php echo e($hero['tag'] ?? 'VYASA INTERNATIONAL SCHOOL RESULTS'); ?></span>
                <h1 class="results-title"><?php echo e($hero['title'] ?? 'Legacy of Distinction. Celebrating Academic Laurels.'); ?></h1>
                <p class="results-subtitle">
                    <?php echo nl2br(e($hero['subtitle'] ?? 'Our students continue to perform outstandingly in national board evaluations, university entrance exams, and comprehensive assessments. Here is our detailed report of achievements across curricula and academic cohorts.')); ?>
                </p>
            </div>
        </div>
    </section>

    <!-- Tabs and Filters Section -->
    <section class="results-filter-section">
        <div class="container">
            <div class="results-tabs">
                <?php 
                $tabs = $filters['curriculum_tabs'] ?? [];
                foreach ($tabs as $index => $tab): 
                    $activeClass = ($index === 0) ? ' active' : '';
                ?>
                <div class="results-tab<?php echo $activeClass; ?>"><?php echo e($tab['name'] ?? ''); ?></div>
                <?php endforeach; ?>
            </div>
            <div class="results-pills">
                <span class="results-pill-label"><?php echo e($filters['pills_label'] ?? 'SELECT ACADEMIC YEAR:'); ?></span>
                <?php 
                $years = $filters['academic_years'] ?? [];
                foreach ($years as $index => $yr): 
                    $activeClass = ($index === 0) ? ' active' : '';
                ?>
                <div class="results-pill<?php echo $activeClass; ?>"><?php echo e($yr['year'] ?? ''); ?></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Highlights Section -->
    <section class="results-highlights-section">
        <div class="container">
            <h2 class="section-title"><?php echo e($highlights['title'] ?? 'Result Highlights (2024-2025)'); ?></h2>
            <div class="highlights-grid">
                <?php 
                $cards = $highlights['cards'] ?? [];
                foreach ($cards as $card): 
                ?>
                <div class="highlight-card">
                    <div class="highlight-number"><?php echo e($card['number'] ?? ''); ?></div>
                    <div class="highlight-title"><?php echo e($card['title'] ?? ''); ?></div>
                    <p class="highlight-desc"><?php echo nl2br(e($card['desc'] ?? '')); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Honour Roll Section -->
    <section class="honour-roll-section">
        <div class="container">
            <span class="honour-tag"><?php echo e($honour_roll['badge'] ?? 'HONOUR ROLL'); ?></span>
            <h2 class="section-title" style="margin-bottom: 0;"><?php echo e($honour_roll['title'] ?? 'Class of 2025 Toppers'); ?></h2>
            <div class="honour-roll-grid">
                <?php 
                $students = $honour_roll['students'] ?? [];
                foreach ($students as $stu): 
                    $stuImg = get_img($stu['image'] ?? [], 'Images/Student Wellbeing.webp', $stu['name'] ?? 'Topper Student');
                ?>
                <div class="student-card">
                    <div class="student-img-box">
                        <img src="<?php echo e(asset_url($stuImg['src'])); ?>" alt="<?php echo e($stuImg['alt']); ?>">
                    </div>
                    <div class="student-info">
                        <div class="student-header">
                            <h3 class="student-name"><?php echo e($stu['name'] ?? ''); ?></h3>
                            <span class="student-badge"><?php echo e($stu['badge'] ?? ''); ?></span>
                        </div>
                        <span class="student-category"><?php echo e($stu['category'] ?? ''); ?></span>
                        <p class="student-quote"><?php echo e($stu['quote'] ?? ''); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Table Section -->
    <section class="results-table-section">
        <div class="container">
            <span class="honour-tag"><?php echo e($centum_scorers['badge'] ?? 'SUBJECT-WISE TRIUMPHS'); ?></span>
            <h2 class="section-title"><?php echo e($centum_scorers['title'] ?? 'Perfect 100 Centum Scorers'); ?></h2>
            <div class="table-wrapper">
                <table class="results-table">
                    <thead>
                        <tr>
                            <th>SUBJECT</th>
                            <th>STUDENT NAME</th>
                            <th>SCORE SECURED</th>
                            <th>STREAM / CURRICULUM</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $scorers = $centum_scorers['scorers'] ?? [];
                        foreach ($scorers as $scorer): 
                        ?>
                        <tr>
                            <td data-label="SUBJECT"><strong><?php echo e($scorer['subject'] ?? ''); ?></strong></td>
                            <td data-label="STUDENT NAME"><?php echo e($scorer['student_name'] ?? ''); ?></td>
                            <td data-label="SCORE SECURED" class="score-red"><?php echo e($scorer['score'] ?? ''); ?></td>
                            <td data-label="STREAM / CURRICULUM"><?php echo e($scorer['stream'] ?? ''); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Downloads Section -->
    <section class="results-downloads-section">
        <div class="container">
            <span class="honour-tag"><?php echo e($downloads['badge'] ?? 'OFFICIAL RELEASES'); ?></span>
            <h2 class="section-title"><?php echo e($downloads['title'] ?? 'Downloadable Result Documentation'); ?></h2>
            <div class="downloads-list">
                <?php 
                $items = $downloads['items'] ?? [];
                foreach ($items as $item): 
                    $rawUrl = $item['file_url'] ?? '#';
                    $fileUrl = (!empty($rawUrl) && $rawUrl !== '#') 
                        ? (str_starts_with($rawUrl, 'http://') || str_starts_with($rawUrl, 'https://') || str_starts_with($rawUrl, '#') ? $rawUrl : BASE_URL . '/' . ltrim($rawUrl, '/'))
                        : '#';
                ?>
                <div class="download-item">
                    <div class="download-info">
                        <div class="download-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        </div>
                        <div class="download-text">
                            <h4><?php echo e($item['title'] ?? ''); ?></h4>
                            <p><?php echo e($item['desc'] ?? ''); ?></p>
                        </div>
                    </div>
                    <a href="<?php echo e($fileUrl); ?>" class="download-btn"><?php echo e($item['btn_text'] ?? 'Download'); ?></a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="results-cta-section">
        <div class="container">
            <div class="results-cta-box">
                <h2 class="cta-title"><?php echo e($cta['title'] ?? "Secure Your Child's Journey of Excellence"); ?></h2>
                <p class="cta-desc"><?php echo nl2br(e($cta['desc'] ?? 'Join thousands of families who trust Vyasa for a holistic, values-based and outstanding academic roadmap. Admissions are open for Kindergarten through Class 12 standard.')); ?></p>
                <div class="cta-actions">
                    <?php 
                    $primaryBtn = get_btn($cta['primary_btn'] ?? [], 'Schedule a Campus Tour', '#');
                    $secondaryBtn = get_btn($cta['secondary_btn'] ?? [], 'Download Admissions Prospectus', '#');
                    ?>
                    <a href="<?php echo e($primaryBtn['link'] ?? '#'); ?>" class="cta-btn-primary"><?php echo e($primaryBtn['text']); ?></a>
                    <a href="<?php echo e($secondaryBtn['link'] ?? '#'); ?>" class="cta-btn-outline"><?php echo e($secondaryBtn['text']); ?></a>
                </div>
            </div>
        </div>
    </section>

    <script src="<?php echo BASE_URL; ?>/js/results.js"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
