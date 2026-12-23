<?php
// ========================================================
// ADMIN ACADEMIC PROGRAMS
// Exact UI from frontend/admin/programs.html
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/includes/auth-guard.php';

$admin_page_title = "Academic Programs";
$breadcrumb = "Academics / Programs";
$active_admin_page = "programs";

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Academic Programs</h1>
                            <i class="fa-solid fa-book title-icon"></i>
                        </div>
                        <div class="page-stats-subtitle">
                            <span>School Curriculum, PU College Streams, and Integrated Coaching</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Programs Container -->
            <section class="pages-main-container card" style="padding: 0; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin: 24px 0 0 0; width: 100%; box-sizing: border-box;">
                
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>PROGRAM NAME</th>
                                <th>STREAM / WING</th>
                                <th>AFFILIATION</th>
                                <th>STATUS</th>
                                <th class="text-center">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="page-title-cell">
                                        <span class="page-name">CBSE Curriculum (Grades 1 - 10)</span>
                                        <span class="stat-desc" style="display:block; font-size:12px; color:#64748b;">Holistic CBSE board schooling with labs & sports</span>
                                    </div>
                                </td>
                                <td>Primary & High School</td>
                                <td>CBSE, New Delhi</td>
                                <td><span class="badge status-published"><span class="status-dot"></span> Active</span></td>
                                <td class="actions-cell text-center">
                                    <a href="<?php echo BASE_URL; ?>/cbse-curriculum.php" target="_blank" class="icon-btn" title="View Public Page"><i class="fa-regular fa-eye"></i></a>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="page-title-cell">
                                        <span class="page-name">Cambridge International (CAIE)</span>
                                        <span class="stat-desc" style="display:block; font-size:12px; color:#64748b;">IGCSE & Cambridge Lower Secondary</span>
                                    </div>
                                </td>
                                <td>International Wing</td>
                                <td>Cambridge Assessment International</td>
                                <td><span class="badge status-published"><span class="status-dot"></span> Active</span></td>
                                <td class="actions-cell text-center">
                                    <a href="<?php echo BASE_URL; ?>/cambridge-curriculum.php" target="_blank" class="icon-btn" title="View Public Page"><i class="fa-regular fa-eye"></i></a>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="page-title-cell">
                                        <span class="page-name">Pre-University College (Science & Commerce)</span>
                                        <span class="stat-desc" style="display:block; font-size:12px; color:#64748b;">PCMB, PCMC, CEBA with JEE/NEET/CA-Foundation Coaching</span>
                                    </div>
                                </td>
                                <td>PU College (Grades 11-12)</td>
                                <td>Karnataka State PU Board</td>
                                <td><span class="badge status-published"><span class="status-dot"></span> Active</span></td>
                                <td class="actions-cell text-center">
                                    <a href="<?php echo BASE_URL; ?>/vyasa-pu-college.php" target="_blank" class="icon-btn" title="View Public Page"><i class="fa-regular fa-eye"></i></a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

