<?php
// ========================================================
// ADMIN STUDENTS DIRECTORY
// Exact UI from frontend/admin/students.html
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/includes/auth-guard.php';

$admin_page_title = "Students Directory";
$breadcrumb = "Academics / Students";
$active_admin_page = "students";

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Students & Enrolments</h1>
                            <i class="fa-solid fa-user-group title-icon"></i>
                        </div>
                        <div class="page-stats-subtitle">
                            <span>School & Pre-University Student Cohorts</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Students Container -->
            <section class="pages-main-container card" style="padding: 0; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin: 24px 0 0 0; width: 100%; box-sizing: border-box;">
                
                <div class="table-toolbar">
                    <div class="toolbar-search" style="flex: 1; min-width: 260px;">
                        <i class="fa-solid fa-magnifying-glass search-icon"></i>
                        <input type="text" placeholder="Search students by name, grade..." onkeyup="filterAdminContent(this.value)">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>STUDENT NAME</th>
                                <th>STREAM / GRADE</th>
                                <th>BOARD</th>
                                <th>STATUS</th>
                                <th>PARENT CONTACT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="table-avatar" style="width: 32px; height: 32px; border-radius: 50%; background: #002b7f; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 13px;">A</div>
                                        <span class="table-user-name">Ananya Sharma</span>
                                    </div>
                                </td>
                                <td>Grade 11 &bull; Science (PCMB)</td>
                                <td>Karnataka PU Board</td>
                                <td><span class="badge status-published"><span class="status-dot"></span> Enrolled</span></td>
                                <td>ananya.parent@gmail.com</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="table-avatar" style="width: 32px; height: 32px; border-radius: 50%; background: #0284c7; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 13px;">R</div>
                                        <span class="table-user-name">Rohan Mehta</span>
                                    </div>
                                </td>
                                <td>Grade 10 &bull; High School</td>
                                <td>CBSE Board</td>
                                <td><span class="badge status-published"><span class="status-dot"></span> Enrolled</span></td>
                                <td>mehta.family@gmail.com</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="table-avatar" style="width: 32px; height: 32px; border-radius: 50%; background: #16a34a; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 13px;">K</div>
                                        <span class="table-user-name">Kavya Nambiar</span>
                                    </div>
                                </td>
                                <td>Grade 12 &bull; Commerce (CEBA)</td>
                                <td>Karnataka PU Board</td>
                                <td><span class="badge status-published"><span class="status-dot"></span> Enrolled</span></td>
                                <td>kavya.nambiar@yahoo.com</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

