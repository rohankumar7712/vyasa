<?php
// ========================================================
// ADMIN EDUCATORS & FACULTY MANAGEMENT
// Exact UI from frontend/admin/educators.html
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/includes/auth-guard.php';

$admin_page_title = "Educators";
$breadcrumb = "Academics / Educators";
$active_admin_page = "educators";

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Educators & Faculty</h1>
                            <i class="fa-solid fa-users title-icon"></i>
                        </div>
                        <div class="page-stats-subtitle">
                            <span>Manage campus educators and department faculty members.</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Stats Grid -->
            <section class="educator-stat-cards-grid" style="margin: 24px 0 0 0; width: 100%; box-sizing: border-box;">
                <div class="educator-stat-card">
                    <div class="stat-icon-wrapper bg-blue-light">
                        <i class="fa-solid fa-user-group text-blue"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Total Faculty</span>
                        <span class="stat-value">45</span>
                        <span class="stat-desc">All educators</span>
                    </div>
                </div>
                
                <div class="educator-stat-card">
                    <div class="stat-icon-wrapper bg-green-light">
                        <i class="fa-solid fa-user-check text-green"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">Active</span>
                        <span class="stat-value">42</span>
                        <span class="stat-desc text-green">Teaching on campus</span>
                    </div>
                </div>
                
                <div class="educator-stat-card">
                    <div class="stat-icon-wrapper bg-yellow-light">
                        <i class="fa-solid fa-graduation-cap text-yellow"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">PU College Faculty</span>
                        <span class="stat-value">18</span>
                        <span class="stat-desc text-yellow">Science & Commerce</span>
                    </div>
                </div>
                
                <div class="educator-stat-card">
                    <div class="stat-icon-wrapper bg-red-light">
                        <i class="fa-solid fa-school text-red"></i>
                    </div>
                    <div class="stat-info">
                        <span class="stat-label">CBSE / CAIE Teachers</span>
                        <span class="stat-value">27</span>
                        <span class="stat-desc text-red">K-10 Educators</span>
                    </div>
                </div>
            </section>

            <!-- Main Educators Container -->
            <section class="pages-main-container card" style="padding: 0; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin: 24px 0 0 0; width: 100%; box-sizing: border-box;">
                
                <div class="table-toolbar">
                    <div class="toolbar-search" style="flex: 1; min-width: 260px;">
                        <i class="fa-solid fa-magnifying-glass search-icon"></i>
                        <input type="text" placeholder="Search educators by name, subject..." onkeyup="filterAdminContent(this.value)">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>EDUCATOR NAME</th>
                                <th>DEPARTMENT & SUBJECT</th>
                                <th>QUALIFICATIONS</th>
                                <th>STATUS</th>
                                <th>EMAIL</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="table-avatar" style="width: 34px; height: 34px; border-radius: 50%; background: #002b7f; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 13px;">
                                            A
                                        </div>
                                        <span class="table-user-name">Dr. Arindam Ghosh</span>
                                    </div>
                                </td>
                                <td>Academics Director &bull; Science</td>
                                <td>Ph.D., M.Sc. Physics (Gold Medalist)</td>
                                <td><span class="badge status-published"><span class="status-dot"></span> Active</span></td>
                                <td class="date-cell">director@vyasainternational.com</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="table-avatar" style="width: 34px; height: 34px; border-radius: 50%; background: #0284c7; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 13px;">
                                            M
                                        </div>
                                        <span class="table-user-name">Dr. Meera Sundaram</span>
                                    </div>
                                </td>
                                <td>Senior Principal &bull; CBSE Wing</td>
                                <td>M.A., M.Ed., Ph.D. Education</td>
                                <td><span class="badge status-published"><span class="status-dot"></span> Active</span></td>
                                <td class="date-cell">principal@vyasainternational.com</td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="table-avatar" style="width: 34px; height: 34px; border-radius: 50%; background: #16a34a; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 13px;">
                                            V
                                        </div>
                                        <span class="table-user-name">Sri. Vishwanath Hegde</span>
                                    </div>
                                </td>
                                <td>Dean &bull; Vyasa PU College</td>
                                <td>M.Sc. Mathematics, B.Ed</td>
                                <td><span class="badge status-published"><span class="status-dot"></span> Active</span></td>
                                <td class="date-cell">pu.dean@vyasainternational.com</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>

