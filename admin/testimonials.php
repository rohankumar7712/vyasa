<?php
// ========================================================
// ADMIN TESTIMONIALS LISTING & MANAGEMENT
// Fully Database Integrated, Filterable, Slide-Over Drawer
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/includes/auth-guard.php';
require_once __DIR__ . '/includes/admin-pagination.php';

$admin_page_title = "Testimonials";
$breadcrumb = "Testimonials";
$active_admin_page = "testimonials";

$pdo = get_db_connection();

// Filters & Search Parameters
$searchQuery    = trim($_GET['q'] ?? '');
$relationFilter = trim($_GET['relation'] ?? '');
$statusFilter   = trim($_GET['status'] ?? '');
$ratingFilter   = !empty($_GET['rating']) ? (int)$_GET['rating'] : null;
$sortFilter     = trim($_GET['sort'] ?? 'featured');
$perPageRaw     = (int)($_GET['per_page'] ?? 10);
$perPage        = in_array($perPageRaw, [5, 10, 15, 25, 50], true) ? $perPageRaw : 10;

$whereClause = "WHERE 1=1";
$params = [];

if (!empty($searchQuery)) {
    $whereClause .= " AND (author_name LIKE :q OR designation LIKE :q OR quote LIKE :q)";
    $params[':q'] = '%' . $searchQuery . '%';
}

if (!empty($relationFilter)) {
    $whereClause .= " AND relation = :relation";
    $params[':relation'] = $relationFilter;
}

if (!empty($statusFilter)) {
    $whereClause .= " AND status = :status";
    $params[':status'] = $statusFilter;
}

if ($ratingFilter) {
    $whereClause .= " AND rating = :rating";
    $params[':rating'] = $ratingFilter;
}

// Sorting logic
$orderBy = "is_featured DESC, sort_order ASC, created_at DESC";
if ($sortFilter === 'newest') {
    $orderBy = "created_at DESC";
} elseif ($sortFilter === 'oldest') {
    $orderBy = "created_at ASC";
} elseif ($sortFilter === 'author_asc') {
    $orderBy = "author_name ASC";
} elseif ($sortFilter === 'rating_desc') {
    $orderBy = "rating DESC, is_featured DESC";
}

// Fetch Filtered Testimonials (Server-Side Paginated)
$pag = admin_paginate_sql($pdo, "SELECT *", "FROM testimonials $whereClause", $orderBy, $params, $perPage);
$testimonials = $pag['rows'];

// Overall Dashboard Metric Counts (Combined Query)
$metrics = $pdo->query("SELECT COUNT(*) AS total, SUM(status = 'published') AS published, SUM(status = 'draft') AS drafts, SUM(is_featured = 1) AS featured FROM testimonials")->fetch(PDO::FETCH_ASSOC);
$totalCount     = (int)($metrics['total'] ?? 0);
$publishedCount = (int)($metrics['published'] ?? 0);
$draftCount     = (int)($metrics['drafts'] ?? 0);
$featuredCount  = (int)($metrics['featured'] ?? 0);

// Client-Side AJAX Pagination JSON Endpoint
if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success'         => true,
        'rows'            => $testimonials,
        'page'            => (int)$pag['page'],
        'per_page'        => (int)$pag['per_page'],
        'offset'          => (int)$pag['offset'],
        'total_filtered'  => (int)$pag['total_filtered'],
        'total_pages'     => (int)$pag['total_pages'],
        'total_count'     => $totalCount,
        'published_count' => $publishedCount,
        'draft_count'     => $draftCount,
        'featured_count'  => $featuredCount,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Unique relations for filter dropdown
$relations = $pdo->query("SELECT DISTINCT relation FROM testimonials WHERE relation IS NOT NULL AND relation != '' ORDER BY relation ASC")->fetchAll(PDO::FETCH_COLUMN);

require_once __DIR__ . '/includes/admin-header.php';
?>

                <div class="header-bottom-row" style="align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 24px;">
                    <div class="header-left">
                        <div class="title-with-icon">
                            <h1>Testimonials</h1>
                            <i class="fa-regular fa-comment-dots title-icon"></i>
                        </div>
                        <div class="page-stats-subtitle">
                            <span><?php echo $totalCount; ?> Testimonials</span>
                            <span class="dot-separator">•</span>
                            <span class="stat-green" style="color: #16a34a;"><?php echo $publishedCount; ?> Published</span>
                            <span class="dot-separator">•</span>
                            <span style="color: #64748b;"><?php echo $draftCount; ?> Drafts</span>
                            <span class="dot-separator">•</span>
                            <span style="color: #d97706; font-weight: 600;"><i class="fa-solid fa-star" style="font-size: 11px; margin-right: 2px;"></i> <?php echo $featuredCount; ?> Featured</span>
                        </div>
                    </div>
                    
                    <div class="header-actions">
                        <?php if (admin_can('testimonials', 'create')): ?>
                        <button onclick="openTestimonialDrawer()" type="button" 
                                style="height: 40px; padding: 0 18px; background: #002b7f; border: 1px solid #002b7f; border-radius: 8px; color: #ffffff; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-sizing: border-box; box-shadow: 0 2px 4px rgba(0,43,127,0.15); transition: all 0.2s;">
                            <i class="fa-solid fa-plus"></i> Add Testimonial
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </header>

            <?php if ($successMsg = flash_get('success')): ?>
                <div class="flash-toast flash-success">
                    <div><i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i> <?php echo e($successMsg); ?></div>
                    <button onclick="this.parentElement.remove()" style="background: none; border: none; cursor: pointer;">&times;</button>
                </div>
            <?php endif; ?>

            <?php if ($errorMsg = flash_get('error')): ?>
                <div class="flash-toast flash-error">
                    <div><i class="fa-solid fa-circle-exclamation" style="margin-right: 8px;"></i> <?php echo e($errorMsg); ?></div>
                    <button onclick="this.parentElement.remove()" style="background: none; border: none; cursor: pointer;">&times;</button>
                </div>
            <?php endif; ?>

            <!-- Main Testimonials Card (Flush 100% width, perfectly aligned with header) -->
            <section class="card" style="padding: 0; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; margin: 0; width: 100%; box-sizing: border-box; background: #ffffff;">
                
                <!-- Filters Toolbar (Server + Client-Side Live Filtering) -->
                <div style="padding: 16px 20px; background: #ffffff; border-bottom: 1px solid #e2e8f0;">
                    <form id="testimonialsFilterForm" method="GET" action="testimonials.php" onsubmit="event.preventDefault(); fetchTestimonialsPage(1);" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; margin: 0;">
                        
                        <!-- Search Box -->
                        <div style="position: relative; flex: 1; min-width: 240px; max-width: 360px;">
                            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.85rem; pointer-events: none;"></i>
                            <input type="text" id="testimonialSearchInput" name="q" value="<?php echo e($searchQuery); ?>" placeholder="Search author, role, quote..." 
                                   oninput="handleTestimonialSearchInput()"
                                   style="width: 100%; height: 40px; padding: 0 14px 0 38px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #1e293b; outline: none; background: #ffffff; box-sizing: border-box; transition: border-color 0.2s;"
                                   onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                        </div>

                        <!-- Dropdown Filters Group -->
                        <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                            <!-- Category / Relation Filter -->
                            <select id="relationFilterSelect" name="relation" onchange="fetchTestimonialsPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="">All Categories</option>
                                <?php foreach ($relations as $rel): ?>
                                    <option value="<?php echo e($rel); ?>" <?php echo $relationFilter === $rel ? 'selected' : ''; ?>>
                                        <?php echo e($rel); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <!-- Status Filter -->
                            <select id="statusFilterSelect" name="status" onchange="fetchTestimonialsPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="">All Statuses</option>
                                <option value="published" <?php echo $statusFilter === 'published' ? 'selected' : ''; ?>>Published</option>
                                <option value="draft" <?php echo $statusFilter === 'draft' ? 'selected' : ''; ?>>Drafts</option>
                            </select>

                            <!-- Rating Filter -->
                            <select id="ratingFilterSelect" name="rating" onchange="fetchTestimonialsPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="">All Ratings</option>
                                <option value="5" <?php echo $ratingFilter === 5 ? 'selected' : ''; ?>>★★★★★ (5 Stars)</option>
                                <option value="4" <?php echo $ratingFilter === 4 ? 'selected' : ''; ?>>★★★★☆ (4 Stars)</option>
                                <option value="3" <?php echo $ratingFilter === 3 ? 'selected' : ''; ?>>★★★☆☆ (3 Stars)</option>
                            </select>

                            <!-- Sort Filter -->
                            <select id="sortFilterSelect" name="sort" onchange="fetchTestimonialsPage(1)" 
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <option value="featured" <?php echo $sortFilter === 'featured' ? 'selected' : ''; ?>>Featured & Priority</option>
                                <option value="newest" <?php echo $sortFilter === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="oldest" <?php echo $sortFilter === 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
                                <option value="author_asc" <?php echo $sortFilter === 'author_asc' ? 'selected' : ''; ?>>Author (A-Z)</option>
                                <option value="rating_desc" <?php echo $sortFilter === 'rating_desc' ? 'selected' : ''; ?>>Highest Rating</option>
                            </select>

                            <!-- Rows Per Page -->
                            <select id="perPageSelect" name="per_page" onchange="fetchTestimonialsPage(1)" title="Rows per page"
                                    style="height: 40px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem; color: #334155; outline: none; background: #ffffff; cursor: pointer; font-weight: 500; box-sizing: border-box;">
                                <?php foreach ([5, 10, 15, 25, 50] as $ppOpt): ?>
                                    <option value="<?php echo $ppOpt; ?>" <?php echo $perPage === $ppOpt ? 'selected' : ''; ?>>
                                        <?php echo $ppOpt; ?> / page
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button type="button" id="clearTestimonialsFilterBtn" onclick="resetTestimonialFilters()"
                                    style="height: 40px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #475569; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: <?php echo (!empty($searchQuery) || !empty($relationFilter) || !empty($statusFilter) || !empty($ratingFilter) || $sortFilter !== 'featured' || $perPage !== 10) ? 'inline-flex' : 'none'; ?>; align-items: center; gap: 6px; box-sizing: border-box;">
                                <i class="fa-solid fa-rotate-right"></i> Reset
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Table Area (Optimized to guarantee full visibility without horizontal scroll on desktop) -->
                <div class="testimonials-table-container" style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <style>
                        .testimonials-table-container::-webkit-scrollbar {
                            height: 6px;
                        }
                        .testimonials-table-container::-webkit-scrollbar-track {
                            background: #f8fafc;
                        }
                        .testimonials-table-container::-webkit-scrollbar-thumb {
                            background: #cbd5e1;
                            border-radius: 4px;
                        }
                        .testimonials-table-container::-webkit-scrollbar-thumb:hover {
                            background: #94a3b8;
                        }
                    </style>
                    <table style="width: 100%; min-width: 880px; border-collapse: collapse; text-align: left; margin: 0;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 26%;">AUTHOR & RELATION</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 20%;">ROLE / DESIGNATION</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 30%;">TESTIMONIAL FEEDBACK</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 10%;">RATING</th>
                                <th style="padding: 12px 14px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 8%;">STATUS</th>
                                <th style="padding: 12px 16px; font-size: 0.75rem; font-weight: 700; color: #475569; letter-spacing: 0.04em; width: 6%; text-align: center;">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="testimonialsTableBody">
                            <?php if (empty($testimonials)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                        <i class="fa-regular fa-comment-dots" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                        <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No testimonials found</strong>
                                        <span style="font-size: 0.88rem;">Try clearing your search criteria or click "Add Testimonial" above.</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($testimonials as $t): ?>
                                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                        <!-- Author & Relation -->
                                        <td style="padding: 12px 16px; vertical-align: middle;">
                                            <div style="display: flex; align-items: center; gap: 12px;">
                                                <?php if (!empty($t['image_path'])): ?>
                                                    <img src="<?php echo BASE_URL . '/' . e($t['image_path']); ?>" alt="<?php echo e($t['author_name']); ?>" 
                                                         style="width: 38px; height: 38px; border-radius: 8px; object-fit: cover; border: 1px solid #bfdbfe; flex-shrink: 0;"
                                                         onerror="this.src='https://placehold.co/38x38/002b7f/white?text=<?php echo strtoupper(substr($t['author_name'], 0, 1)); ?>'">
                                                <?php else: ?>
                                                    <div style="width: 38px; height: 38px; border-radius: 8px; background: #eff6ff; color: #1d4ed8; font-weight: 700; font-size: 0.85rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #bfdbfe;">
                                                        <?php echo strtoupper(substr($t['author_name'] ?? 'P', 0, 1)); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <div style="min-width: 0;">
                                                    <a href="javascript:void(0)" onclick="editTestimonialDrawer(<?php echo (int)$t['id']; ?>)" 
                                                       style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block; line-height: 1.35;">
                                                        <?php echo e($t['author_name']); ?>
                                                    </a>
                                                    <div style="display: flex; align-items: center; gap: 6px; margin-top: 3px; flex-wrap: wrap;">
                                                        <span style="display: inline-block; font-size: 0.72rem; color: #475569; background: #f1f5f9; padding: 1px 6px; border-radius: 4px; border: 1px solid #e2e8f0;">
                                                            <?php echo e($t['relation'] ?: 'Parent'); ?>
                                                        </span>
                                                        <?php if (!empty($t['is_featured'])): ?>
                                                            <span style="display: inline-flex; align-items: center; gap: 3px; font-size: 0.7rem; color: #b45309; background: #fef3c7; padding: 1px 6px; border-radius: 4px; border: 1px solid #fde68a;" title="Featured on Homepage">
                                                                <i class="fa-solid fa-star" style="font-size: 9px;"></i> Featured
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Role / Designation -->
                                        <td style="padding: 12px 14px; vertical-align: middle;">
                                            <span style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155; line-height: 1.35;">
                                                <?php echo e($t['designation'] ?: ($t['relation'] ?? 'Parent')); ?>
                                            </span>
                                        </td>

                                        <!-- Testimonial Feedback -->
                                        <td style="padding: 12px 14px; vertical-align: middle;">
                                            <div style="font-size: 0.84rem; color: #475569; line-height: 1.5; max-width: 480px; position: relative;">
                                                <span style="color: #cbd5e1; font-weight: bold; margin-right: 2px;">“</span><?php echo e($t['quote']); ?><span style="color: #cbd5e1; font-weight: bold; margin-left: 2px;">”</span>
                                            </div>
                                        </td>

                                        <!-- Rating -->
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 2px; color: #f59e0b; font-size: 0.78rem;">
                                                <?php 
                                                    $r = (int)($t['rating'] ?? 5);
                                                    for ($i = 1; $i <= 5; $i++): 
                                                ?>
                                                    <i class="fa-<?php echo $i <= $r ? 'solid' : 'regular'; ?> fa-star"></i>
                                                <?php endfor; ?>
                                            </div>
                                        </td>

                                        <!-- Status Badge -->
                                        <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                            <?php if ($t['status'] === 'published'): ?>
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;">
                                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e;"></span> Published
                                                </span>
                                            <?php else: ?>
                                                <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;">
                                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #94a3b8;"></span> Draft
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Actions -->
                                        <td style="padding: 12px 16px; vertical-align: middle; text-align: center; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                <?php if (admin_can('testimonials', 'edit')): ?>
                                                <!-- Edit Drawer Button -->
                                                <button type="button" onclick="editTestimonialDrawer(<?php echo (int)$t['id']; ?>)" 
                                                        style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                        title="Edit Testimonial">
                                                    <i class="fa-regular fa-pen-to-square" style="font-size: 13px;"></i>
                                                </button>

                                                <!-- Toggle Status -->
                                                <form method="POST" action="handlers/testimonial-handler.php" style="margin: 0; display: inline;">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="toggle_status">
                                                    <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                                                    <button type="submit" 
                                                            style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: <?php echo $t['status'] === 'published' ? '#16a34a' : '#94a3b8'; ?>; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                            title="<?php echo $t['status'] === 'published' ? 'Unpublish to Draft' : 'Publish to Live Site'; ?>">
                                                        <i class="fa-solid <?php echo $t['status'] === 'published' ? 'fa-toggle-on' : 'fa-toggle-off'; ?>" style="font-size: 15px;"></i>
                                                    </button>
                                                </form>
                                                <?php endif; ?>

                                                <?php if (admin_can('testimonials', 'delete')): ?>
                                                <!-- Delete -->
                                                <form method="POST" action="handlers/testimonial-handler.php" style="margin: 0; display: inline;" onsubmit="return confirm('Permanently delete this testimonial?');">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                                                    <button type="submit" 
                                                            style="width: 32px; height: 32px; border-radius: 6px; background: #fff5f5; border: 1px solid #fed7d7; color: #e53e3e; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;"
                                                            title="Delete Testimonial">
                                                        <i class="fa-regular fa-trash-can" style="font-size: 13px;"></i>
                                                    </button>
                                                </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Hybrid Server + Client Pagination Footer -->
                <?php
                    $tesCurPage     = (int)$pag['page'];
                    $tesTotPages    = (int)$pag['total_pages'];
                    $tesTotFiltered = (int)$pag['total_filtered'];
                    $tesStartNum    = $tesTotFiltered > 0 ? $pag['offset'] + 1 : 0;
                    $tesEndNum      = $tesTotFiltered > 0 ? $pag['offset'] + count($testimonials) : 0;
                ?>
                <div id="testimonialsPaginationFooter" class="table-footer" style="padding: 16px 20px; background: #ffffff; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
                    <div id="testimonialsPaginationInfo" style="font-size: 0.85rem; color: #64748b;">
                        <?php if ($tesTotFiltered > 0): ?>
                            Showing <strong><?php echo $tesStartNum; ?>–<?php echo $tesEndNum; ?></strong> of <strong><?php echo $tesTotFiltered; ?></strong> testimonials
                        <?php else: ?>
                            Showing <strong>0</strong> of <strong>0</strong> testimonials
                        <?php endif; ?>
                        <?php if ($tesTotFiltered < $totalCount): ?>
                            (filtered from <?php echo $totalCount; ?> total)
                        <?php endif; ?>
                    </div>

                    <div id="testimonialsPaginationControls" style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                        <?php if ($tesTotPages > 1): ?>
                            <?php if ($tesCurPage > 1): ?>
                                <a href="<?php echo e(admin_pagination_url($tesCurPage - 1)); ?>" onclick="event.preventDefault(); fetchTestimonialsPage(<?php echo $tesCurPage - 1; ?>);"
                                   style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </a>
                            <?php else: ?>
                                <span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">
                                    <i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev
                                </span>
                            <?php endif; ?>

                            <?php for ($p = max(1, $tesCurPage - 2); $p <= min($tesTotPages, $tesCurPage + 2); $p++): ?>
                                <?php if ($p === $tesCurPage): ?>
                                    <span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">
                                        <?php echo $p; ?>
                                    </span>
                                <?php else: ?>
                                    <a href="<?php echo e(admin_pagination_url($p)); ?>" onclick="event.preventDefault(); fetchTestimonialsPage(<?php echo $p; ?>);"
                                       style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                        <?php echo $p; ?>
                                    </a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($tesCurPage < $tesTotPages): ?>
                                <a href="<?php echo e(admin_pagination_url($tesCurPage + 1)); ?>" onclick="event.preventDefault(); fetchTestimonialsPage(<?php echo $tesCurPage + 1; ?>);"
                                   style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; text-decoration: none; font-size: 0.82rem; font-weight: 500;">
                                    Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i>
                                </a>
                            <?php else: ?>
                                <span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">
                                    Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i>
                                </span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <!-- ======================================================= -->
            <!-- SLIDE-OVER DRAWER (RIGHT TO LEFT) FOR TESTIMONIALS     -->
            <!-- ======================================================= -->
            <div id="testimonialDrawerOverlay" onclick="closeTestimonialDrawer()" 
                 style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); z-index: 1050; opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease; backdrop-filter: blur(2px);">
            </div>

            <div id="testimonialDrawer" 
                 style="position: fixed; top: 0; right: 0; bottom: 0; width: 100%; max-width: 580px; background: #ffffff; z-index: 1051; box-shadow: -8px 0 32px rgba(0,0,0,0.15); transform: translateX(100%); transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1); display: flex; flex-direction: column; box-sizing: border-box;">
                
                <!-- Drawer Header -->
                <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; background: #f8fafc; flex-shrink: 0;">
                    <div>
                        <span id="drawerBadge" style="display: inline-block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 2px 8px; border-radius: 4px; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; margin-bottom: 4px;">
                            NEW TESTIMONIAL
                        </span>
                        <h2 id="drawerTitle" style="margin: 0; font-size: 1.15rem; color: #0f172a; font-weight: 700; line-height: 1.3;">
                            Add Community Testimonial
                        </h2>
                    </div>
                    <button type="button" onclick="closeTestimonialDrawer()" 
                            style="width: 36px; height: 36px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #64748b; font-size: 16px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s;"
                            aria-label="Close drawer">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <!-- Drawer Form Body -->
                <form id="testimonialForm" method="POST" action="handlers/testimonial-handler.php" enctype="multipart/form-data" style="display: flex; flex-direction: column; flex: 1; overflow: hidden; margin: 0;">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="action" id="formAction" value="save">
                    <input type="hidden" name="id" id="testimonialId" value="">

                    <div style="padding: 24px; overflow-y: auto; flex: 1; display: flex; flex-direction: column; gap: 18px;">
                        
                        <!-- Author Name -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Author / Reviewer Name <span style="color: #ef4444;">*</span>
                            </label>
                            <input type="text" name="author_name" id="authorName" required placeholder="e.g. Dr. Rajeshwari Sharma" 
                                   style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box; transition: border-color 0.2s;"
                                   onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                        </div>

                        <!-- Relation & Designation -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Category / Relation
                                </label>
                                <select name="relation" id="relationSelect" 
                                        style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; background: #ffffff; cursor: pointer; box-sizing: border-box;">
                                    <option value="Parent">Parent</option>
                                    <option value="Alumni">Alumni</option>
                                    <option value="Student">Student</option>
                                    <option value="Faculty">Faculty</option>
                                    <option value="Distinguished Guest">Distinguished Guest</option>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Role / Subtitle
                                </label>
                                <input type="text" name="designation" id="designationInput" placeholder="e.g. Parent of Grade 10 Student" 
                                       style="width: 100%; height: 42px; padding: 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; box-sizing: border-box; transition: border-color 0.2s;"
                                       onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'">
                            </div>
                        </div>

                        <!-- Star Rating & Status -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Star Rating
                                </label>
                                <select name="rating" id="ratingSelect" 
                                        style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; background: #ffffff; cursor: pointer; box-sizing: border-box;">
                                    <option value="5">★★★★★ (5 Stars - Outstanding)</option>
                                    <option value="4">★★★★☆ (4 Stars - Very Good)</option>
                                    <option value="3">★★★☆☆ (3 Stars - Good)</option>
                                </select>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                    Status
                                </label>
                                <select name="status" id="statusSelect" 
                                        style="width: 100%; height: 42px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; outline: none; background: #ffffff; cursor: pointer; box-sizing: border-box;">
                                    <option value="published">Published (Visible on Website)</option>
                                    <option value="draft">Draft (Hidden)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Quote / Content -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Testimonial Quote / Review <span style="color: #ef4444;">*</span>
                            </label>
                            <textarea name="quote" id="quoteText" required rows="5" placeholder="Enter what the parent, student or alumni said about their experience with Vyasa..." 
                                      style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; color: #1e293b; font-family: inherit; line-height: 1.5; outline: none; box-sizing: border-box; resize: vertical;"
                                      onfocus="this.style.borderColor='#002b7f'" onblur="this.style.borderColor='#cbd5e1'"></textarea>
                        </div>

                        <!-- Featured & Sort Order -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; align-items: center; background: #f8fafc; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                            <div>
                                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.84rem; font-weight: 600; color: #1e293b; cursor: pointer;">
                                    <input type="checkbox" name="is_featured" id="isFeaturedCheck" value="1" style="width: 16px; height: 16px; cursor: pointer;">
                                    <span>Feature on Homepage</span>
                                </label>
                                <span style="display: block; font-size: 0.74rem; color: #64748b; margin-top: 2px;">
                                    Highlights this testimonial on the homepage slider.
                                </span>
                            </div>
                            <div>
                                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #334155; margin-bottom: 4px;">
                                    Display Priority Order
                                </label>
                                <input type="number" name="sort_order" id="sortOrderInput" value="1" min="0" max="999" 
                                       style="width: 100%; height: 38px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.88rem; color: #1e293b; outline: none; background: #ffffff; box-sizing: border-box;">
                            </div>
                        </div>

                        <!-- Photo Upload (Optional) -->
                        <div>
                            <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                                Author Avatar / Photo (Optional)
                            </label>
                            <input type="file" name="photo" accept="image/*" 
                                   style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.82rem; background: #ffffff; box-sizing: border-box;">
                            <span style="display: block; font-size: 0.74rem; color: #64748b; margin-top: 3px;">
                                Accepted: JPG, PNG, WebP. Recommended square 120x120px.
                            </span>
                        </div>

                    </div>

                    <!-- Drawer Footer Actions -->
                    <div style="padding: 16px 24px; border-top: 1px solid #e2e8f0; background: #f8fafc; display: flex; align-items: center; justify-content: flex-end; gap: 12px; flex-shrink: 0;">
                        <button type="button" onclick="closeTestimonialDrawer()" 
                                style="height: 40px; padding: 0 16px; border: 1px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #475569; font-size: 0.85rem; font-weight: 600; cursor: pointer;">
                            Cancel
                        </button>
                        <button type="submit" id="submitBtn" 
                                style="height: 40px; padding: 0 20px; border: 1px solid #002b7f; border-radius: 8px; background: #002b7f; color: #ffffff; font-size: 0.85rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 4px rgba(0,43,127,0.15);">
                            <i class="fa-solid fa-check"></i> <span id="submitBtnText">Publish Testimonial</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Drawer & Hybrid Server+Client Pagination Scripts -->
            <script>
                const TES_BASE_URL   = <?php echo json_encode(BASE_URL); ?>;
                const TES_CSRF       = <?php echo json_encode(csrf_token()); ?>;
                const TES_CAN_EDIT   = <?php echo admin_can('testimonials', 'edit') ? 'true' : 'false'; ?>;
                const TES_CAN_DELETE = <?php echo admin_can('testimonials', 'delete') ? 'true' : 'false'; ?>;
                window.TESTIMONIALS_MAP = {};
                (<?php echo json_encode($testimonials, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>).forEach(item => {
                    window.TESTIMONIALS_MAP[item.id] = item;
                });

                let testimonialSearchTimer = null;
                let currentTestimonialPage = <?php echo (int)$pag['page']; ?>;

                function escapeTesHtml(str) {
                    if (str === null || str === undefined) return '';
                    const div = document.createElement('div');
                    div.textContent = String(str);
                    return div.innerHTML;
                }

                function handleTestimonialSearchInput() {
                    if (testimonialSearchTimer) clearTimeout(testimonialSearchTimer);
                    testimonialSearchTimer = setTimeout(() => {
                        fetchTestimonialsPage(1);
                    }, 260);
                }

                function resetTestimonialFilters() {
                    document.getElementById('testimonialSearchInput').value = '';
                    document.getElementById('relationFilterSelect').value = '';
                    document.getElementById('statusFilterSelect').value = '';
                    document.getElementById('ratingFilterSelect').value = '';
                    document.getElementById('sortFilterSelect').value = 'featured';
                    document.getElementById('perPageSelect').value = '10';
                    fetchTestimonialsPage(1);
                }

                async function fetchTestimonialsPage(targetPage = 1) {
                    currentTestimonialPage = targetPage;
                    const q        = document.getElementById('testimonialSearchInput')?.value.trim() || '';
                    const relation = document.getElementById('relationFilterSelect')?.value || '';
                    const status   = document.getElementById('statusFilterSelect')?.value || '';
                    const rating   = document.getElementById('ratingFilterSelect')?.value || '';
                    const sort     = document.getElementById('sortFilterSelect')?.value || 'featured';
                    const perPage  = document.getElementById('perPageSelect')?.value || '10';

                    const params = new URLSearchParams();
                    if (q) params.set('q', q);
                    if (relation) params.set('relation', relation);
                    if (status) params.set('status', status);
                    if (rating) params.set('rating', rating);
                    if (sort && sort !== 'featured') params.set('sort', sort);
                    if (perPage && perPage !== '10') params.set('per_page', perPage);
                    if (targetPage > 1) params.set('page', String(targetPage));

                    const clearBtn = document.getElementById('clearTestimonialsFilterBtn');
                    if (clearBtn) {
                        const hasFilters = !!(q || relation || status || rating || (sort && sort !== 'featured') || (perPage && perPage !== '10'));
                        clearBtn.style.display = hasFilters ? 'inline-flex' : 'none';
                    }

                    const browserQuery = params.toString();
                    window.history.replaceState({}, '', 'testimonials.php' + (browserQuery ? '?' + browserQuery : ''));

                    params.set('ajax', '1');
                    const tbody = document.getElementById('testimonialsTableBody');
                    if (tbody) tbody.style.opacity = '0.55';

                    try {
                        const resp = await fetch('testimonials.php?' + params.toString(), {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        const data = await resp.json();
                        if (!data || !data.success) return;

                        window.TESTIMONIALS_MAP = {};
                        (data.rows || []).forEach(item => {
                            window.TESTIMONIALS_MAP[item.id] = item;
                        });

                        renderTestimonialsRows(data.rows || []);
                        renderTestimonialsFooter(data);
                    } catch (err) {
                        console.error('Testimonials pagination error:', err);
                    } finally {
                        if (tbody) tbody.style.opacity = '1';
                    }
                }

                function renderTestimonialsRows(rows) {
                    const tbody = document.getElementById('testimonialsTableBody');
                    if (!tbody) return;

                    if (!rows.length) {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 50px 20px; color: #64748b;">
                                    <i class="fa-regular fa-comment-dots" style="font-size: 38px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                                    <strong style="font-size: 1rem; color: #1e293b; display: block; margin-bottom: 4px;">No testimonials found</strong>
                                    <span style="font-size: 0.88rem;">Try clearing your search criteria or click "Add Testimonial" above.</span>
                                </td>
                            </tr>`;
                        return;
                    }

                    tbody.innerHTML = rows.map(t => {
                        const nameStr = String(t.author_name || 'P');
                        const initial = escapeTesHtml(nameStr.charAt(0).toUpperCase());
                        const imgPath = t.image_path ? TES_BASE_URL + '/' + String(t.image_path).replace(/^\/+/, '') : '';
                        const avatarHtml = imgPath
                            ? `<img src="${escapeTesHtml(imgPath)}" alt="${escapeTesHtml(t.author_name)}" style="width: 38px; height: 38px; border-radius: 8px; object-fit: cover; border: 1px solid #bfdbfe; flex-shrink: 0;" onerror="this.src='https://placehold.co/38x38/002b7f/white?text=${initial}'">`
                            : `<div style="width: 38px; height: 38px; border-radius: 8px; background: #eff6ff; color: #1d4ed8; font-weight: 700; font-size: 0.85rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border: 1px solid #bfdbfe;">${initial}</div>`;

                        const featBadge = (t.is_featured == 1)
                            ? `<span style="display: inline-flex; align-items: center; gap: 3px; font-size: 0.7rem; color: #b45309; background: #fef3c7; padding: 1px 6px; border-radius: 4px; border: 1px solid #fde68a;" title="Featured on Homepage"><i class="fa-solid fa-star" style="font-size: 9px;"></i> Featured</span>`
                            : '';

                        const ratingNum = parseInt(t.rating || 5, 10);
                        let starsHtml = '';
                        for (let i = 1; i <= 5; i++) {
                            starsHtml += `<i class="fa-${i <= ratingNum ? 'solid' : 'regular'} fa-star"></i>`;
                        }

                        const isPub = (t.status === 'published');
                        const statusHtml = isPub
                            ? `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e;"></span> Published</span>`
                            : `<span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;"><span style="width: 6px; height: 6px; border-radius: 50%; background: #94a3b8;"></span> Draft</span>`;

                        return `
                            <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.15s;" onmouseenter="this.style.background='#fafbfc'" onmouseleave="this.style.background='white'">
                                <td style="padding: 12px 16px; vertical-align: middle;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        ${avatarHtml}
                                        <div style="min-width: 0;">
                                            <a href="javascript:void(0)" onclick="editTestimonialDrawer(${Number(t.id)})" style="font-weight: 600; color: #002b7f; text-decoration: none; font-size: 0.88rem; display: block; line-height: 1.35;">
                                                ${escapeTesHtml(t.author_name)}
                                            </a>
                                            <div style="display: flex; align-items: center; gap: 6px; margin-top: 3px; flex-wrap: wrap;">
                                                <span style="display: inline-block; font-size: 0.72rem; color: #475569; background: #f1f5f9; padding: 1px 6px; border-radius: 4px; border: 1px solid #e2e8f0;">
                                                    ${escapeTesHtml(t.relation || 'Parent')}
                                                </span>
                                                ${featBadge}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle;">
                                    <span style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155; line-height: 1.35;">
                                        ${escapeTesHtml(t.designation || t.relation || 'Parent')}
                                    </span>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle;">
                                    <div style="font-size: 0.84rem; color: #475569; line-height: 1.5; max-width: 480px; position: relative;">
                                        <span style="color: #cbd5e1; font-weight: bold; margin-right: 2px;">“</span>${escapeTesHtml(t.quote)}<span style="color: #cbd5e1; font-weight: bold; margin-left: 2px;">”</span>
                                    </div>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">
                                    <div style="display: inline-flex; align-items: center; gap: 2px; color: #f59e0b; font-size: 0.78rem;">
                                        ${starsHtml}
                                    </div>
                                </td>
                                <td style="padding: 12px 14px; vertical-align: middle; white-space: nowrap;">${statusHtml}</td>
                                <td style="padding: 12px 16px; vertical-align: middle; text-align: center; white-space: nowrap;">
                                    <div style="display: inline-flex; align-items: center; gap: 6px;">
                                        ${TES_CAN_EDIT ? `
                                        <button type="button" onclick="editTestimonialDrawer(${Number(t.id)})" style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #002b7f; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;" title="Edit Testimonial">
                                            <i class="fa-regular fa-pen-to-square" style="font-size: 13px;"></i>
                                        </button>
                                        <form method="POST" action="handlers/testimonial-handler.php" style="margin: 0; display: inline;">
                                            <input type="hidden" name="csrf_token" value="${escapeTesHtml(TES_CSRF)}">
                                            <input type="hidden" name="action" value="toggle_status">
                                            <input type="hidden" name="id" value="${Number(t.id)}">
                                            <button type="submit" style="width: 32px; height: 32px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: ${isPub ? '#16a34a' : '#94a3b8'}; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;" title="${isPub ? 'Unpublish to Draft' : 'Publish to Live Site'}">
                                                <i class="fa-solid ${isPub ? 'fa-toggle-on' : 'fa-toggle-off'}" style="font-size: 15px;"></i>
                                            </button>
                                        </form>` : ''}
                                        ${TES_CAN_DELETE ? `
                                        <form method="POST" action="handlers/testimonial-handler.php" style="margin: 0; display: inline;" onsubmit="return confirm('Permanently delete this testimonial?');">
                                            <input type="hidden" name="csrf_token" value="${escapeTesHtml(TES_CSRF)}">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="${Number(t.id)}">
                                            <button type="submit" style="width: 32px; height: 32px; border-radius: 6px; background: #fff5f5; border: 1px solid #fed7d7; color: #e53e3e; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: all 0.15s;" title="Delete Testimonial">
                                                <i class="fa-regular fa-trash-can" style="font-size: 13px;"></i>
                                            </button>
                                        </form>` : ''}
                                    </div>
                                </td>
                            </tr>`;
                    }).join('');
                }

                function renderTestimonialsFooter(data) {
                    const infoEl = document.getElementById('testimonialsPaginationInfo');
                    const ctrlEl = document.getElementById('testimonialsPaginationControls');
                    const rowLen = (data.rows || []).length;
                    const totFiltered = Number(data.total_filtered || 0);
                    const totCount = Number(data.total_count || 0);
                    const curPage = Number(data.page || 1);
                    const totPages = Number(data.total_pages || 1);
                    const offset = Number(data.offset || 0);

                    if (infoEl) {
                        if (totFiltered > 0) {
                            const startNum = offset + 1;
                            const endNum = offset + rowLen;
                            infoEl.innerHTML = `Showing <strong>${startNum}–${endNum}</strong> of <strong>${totFiltered}</strong> testimonials` +
                                (totFiltered < totCount ? ` (filtered from ${totCount} total)` : '');
                        } else {
                            infoEl.innerHTML = `Showing <strong>0</strong> of <strong>0</strong> testimonials` +
                                (totCount > 0 ? ` (filtered from ${totCount} total)` : '');
                        }
                    }

                    if (!ctrlEl) return;
                    if (totPages <= 1) {
                        ctrlEl.innerHTML = '';
                        return;
                    }

                    let html = '';
                    if (curPage > 1) {
                        html += `<button type="button" onclick="fetchTestimonialsPage(${curPage - 1})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</button>`;
                    } else {
                        html += `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;"><i class="fa-solid fa-chevron-left" style="font-size: 0.75rem;"></i> Prev</span>`;
                    }

                    const startP = Math.max(1, curPage - 2);
                    const endP   = Math.min(totPages, curPage + 2);
                    for (let p = startP; p <= endP; p++) {
                        if (p === curPage) {
                            html += `<span style="padding: 6px 12px; border: 1px solid #002b7f; border-radius: 6px; background: #002b7f; color: #ffffff; font-size: 0.82rem; font-weight: 700;">${p}</span>`;
                        } else {
                            html += `<button type="button" onclick="fetchTestimonialsPage(${p})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;">${p}</button>`;
                        }
                    }

                    if (curPage < totPages) {
                        html += `<button type="button" onclick="fetchTestimonialsPage(${curPage + 1})" style="padding: 6px 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #ffffff; color: #334155; cursor: pointer; font-size: 0.82rem; font-weight: 500;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></button>`;
                    } else {
                        html += `<span style="padding: 6px 12px; border: 1px solid #f1f5f9; border-radius: 6px; background: #f8fafc; color: #cbd5e1; font-size: 0.82rem; cursor: not-allowed;">Next <i class="fa-solid fa-chevron-right" style="font-size: 0.75rem;"></i></span>`;
                    }
                    ctrlEl.innerHTML = html;
                }

                function openTestimonialDrawer() {
                    document.getElementById('drawerBadge').innerText = 'NEW TESTIMONIAL';
                    document.getElementById('drawerTitle').innerText = 'Add Community Testimonial';
                    document.getElementById('formAction').value = 'save';
                    document.getElementById('testimonialId').value = '';
                    document.getElementById('authorName').value = '';
                    document.getElementById('relationSelect').value = 'Parent';
                    document.getElementById('designationInput').value = '';
                    document.getElementById('ratingSelect').value = '5';
                    document.getElementById('statusSelect').value = 'published';
                    document.getElementById('quoteText').value = '';
                    document.getElementById('isFeaturedCheck').checked = true;
                    document.getElementById('sortOrderInput').value = '1';
                    document.getElementById('submitBtnText').innerText = 'Publish Testimonial';

                    showDrawer();
                }

                function editTestimonialDrawer(idOrObj) {
                    const t = (typeof idOrObj === 'object' && idOrObj !== null) ? idOrObj : (window.TESTIMONIALS_MAP[idOrObj] || {});
                    if (!t.id) return;
                    document.getElementById('drawerBadge').innerText = 'EDIT TESTIMONIAL #' + t.id;
                    document.getElementById('drawerTitle').innerText = 'Edit ' + t.author_name;
                    document.getElementById('formAction').value = 'save';
                    document.getElementById('testimonialId').value = t.id;
                    document.getElementById('authorName').value = t.author_name || '';
                    document.getElementById('relationSelect').value = t.relation || 'Parent';
                    document.getElementById('designationInput').value = t.designation || '';
                    document.getElementById('ratingSelect').value = t.rating || '5';
                    document.getElementById('statusSelect').value = t.status || 'published';
                    document.getElementById('quoteText').value = t.quote || '';
                    document.getElementById('isFeaturedCheck').checked = (t.is_featured == 1);
                    document.getElementById('sortOrderInput').value = t.sort_order || '1';
                    document.getElementById('submitBtnText').innerText = 'Update Testimonial';

                    showDrawer();
                }

                function showDrawer() {
                    const overlay = document.getElementById('testimonialDrawerOverlay');
                    const drawer = document.getElementById('testimonialDrawer');
                    overlay.style.visibility = 'visible';
                    overlay.style.opacity = '1';
                    drawer.style.transform = 'translateX(0)';
                    document.body.style.overflow = 'hidden';
                }

                function closeTestimonialDrawer() {
                    const overlay = document.getElementById('testimonialDrawerOverlay');
                    const drawer = document.getElementById('testimonialDrawer');
                    overlay.style.opacity = '0';
                    drawer.style.transform = 'translateX(100%)';
                    setTimeout(() => {
                        overlay.style.visibility = 'hidden';
                        document.body.style.overflow = '';
                    }, 300);
                }

                // Close on Escape Key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        closeTestimonialDrawer();
                    }
                });
            </script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
