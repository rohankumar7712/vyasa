<?php
// ========================================================
// ADMIN GLOBAL SEARCH ENDPOINT (Ctrl+K)
// Searches admin sections, CMS pages, inquiries, visits, jobs, events, resources
// ========================================================

require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../core/helpers.php';
require_once __DIR__ . '/../includes/auth-guard.php';

header('Content-Type: application/json; charset=utf-8');

$q = trim($_GET['q'] ?? '');
if (mb_strlen($q) < 1) {
    echo json_encode(['success' => true, 'results' => []]);
    exit;
}

$pdo = get_db_connection();
$like = '%' . $q . '%';
$lowerQ = mb_strtolower($q);
$results = [];

// 1. Static Admin Navigation Shortcuts (permission-aware)
$navItems = [
    ['title' => 'Dashboard',              'sub' => 'Admin Overview & Metrics',          'url' => 'admin/dashboard.php',              'icon' => 'fa-gauge-high',         'perm' => null],
    ['title' => 'Pages & Page Editor',    'sub' => 'Manage all public website pages',   'url' => 'admin/pages.php',                  'icon' => 'fa-file-lines',         'perm' => 'pages'],
    ['title' => 'Articles & Insights',    'sub' => 'Blog posts and insights',           'url' => 'admin/articles.php',               'icon' => 'fa-pen-nib',            'perm' => 'articles'],
    ['title' => 'Announcements',          'sub' => 'Circulars, banners & popups',       'url' => 'admin/announcements.php',          'icon' => 'fa-bullhorn',           'perm' => 'announcements'],
    ['title' => 'Events & Programs',      'sub' => 'Events, workshops & competitions',  'url' => 'admin/events.php',                 'icon' => 'fa-calendar-days',      'perm' => 'events'],
    ['title' => 'Event Registrations',    'sub' => 'Submitted competition/event forms', 'url' => 'admin/event-registrations.php',    'icon' => 'fa-clipboard-list',     'perm' => 'events'],
    ['title' => 'Achievements',           'sub' => 'School awards & milestones',        'url' => 'admin/achievements.php',           'icon' => 'fa-trophy',             'perm' => 'achievements'],
    ['title' => 'Testimonials',           'sub' => 'Parent & student reviews',          'url' => 'admin/testimonials.php',           'icon' => 'fa-quote-left',         'perm' => 'testimonials'],
    ['title' => 'Newsletters & Downloads','sub' => 'PDF publications & brochures',      'url' => 'admin/resources.php',              'icon' => 'fa-file-arrow-down',    'perm' => 'resources'],
    ['title' => 'Inquiries & Leads',      'sub' => 'Admissions & contact enquiries',    'url' => 'admin/inquiries.php',              'icon' => 'fa-envelope-open-text', 'perm' => 'inquiries'],
    ['title' => 'Campus Visits',          'sub' => 'Scheduled campus tour requests',    'url' => 'admin/campus-visits.php',          'icon' => 'fa-calendar-check',     'perm' => 'inquiries'],
    ['title' => 'Newsletter Subscribers', 'sub' => 'Email subscribers list',            'url' => 'admin/newsletter-subscribers.php', 'icon' => 'fa-newspaper',          'perm' => 'inquiries'],
    ['title' => 'Job Vacancies',          'sub' => 'Careers & open positions',          'url' => 'admin/jobs.php',                   'icon' => 'fa-briefcase',          'perm' => 'careers'],
    ['title' => 'Job Applicants',         'sub' => 'Resumes & career applications',     'url' => 'admin/job-applications.php',       'icon' => 'fa-users',              'perm' => 'careers'],
    ['title' => 'Role & Access Control',  'sub' => 'Admin users & permissions',         'url' => 'admin/roles.php',                  'icon' => 'fa-user-shield',        'perm' => 'roles'],
    ['title' => 'Site Settings',          'sub' => 'General, contact & SMTP settings',  'url' => 'admin/settings.php',               'icon' => 'fa-gear',               'perm' => 'settings'],
    ['title' => 'My Profile',             'sub' => 'Account & password settings',       'url' => 'admin/profile.php',                'icon' => 'fa-user-circle',        'perm' => null],
];

foreach ($navItems as $item) {
    if ($item['perm'] !== null && !admin_can($item['perm'], 'view')) {
        continue;
    }
    if (str_contains(mb_strtolower($item['title'] . ' ' . $item['sub']), $lowerQ)) {
        $results[] = [
            'group'    => 'Navigation',
            'title'    => $item['title'],
            'subtitle' => $item['sub'],
            'url'      => BASE_URL . '/' . $item['url'],
            'icon'     => $item['icon'],
        ];
    }
}

// 2. Database Searches (for queries >= 2 chars)
if (mb_strlen($q) >= 2) {
    // Website Pages -> Page Editor
    if (admin_can('pages', 'view')) {
        try {
            $stmt = $pdo->prepare("SELECT slug, name, route FROM pages WHERE name LIKE :q1 OR slug LIKE :q2 OR route LIKE :q3 ORDER BY name ASC LIMIT 4");
            $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like]);
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
                $results[] = [
                    'group'    => 'Page Editor',
                    'title'    => $r['name'],
                    'subtitle' => 'Edit page (' . $r['route'] . ')',
                    'url'      => BASE_URL . '/admin/page-editor.php?page=' . urlencode($r['slug']),
                    'icon'     => 'fa-pen-to-square',
                ];
            }
        } catch (Exception $e) {}
    }

    // Inquiries
    if (admin_can('inquiries', 'view')) {
        try {
            $stmt = $pdo->prepare("SELECT id, full_name, email, subject FROM inquiries WHERE full_name LIKE :q1 OR email LIKE :q2 OR phone LIKE :q3 OR subject LIKE :q4 ORDER BY created_at DESC LIMIT 4");
            $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like]);
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
                $results[] = [
                    'group'    => 'Inquiries',
                    'title'    => $r['full_name'],
                    'subtitle' => ($r['subject'] ?: 'Enquiry') . ' • ' . $r['email'],
                    'url'      => BASE_URL . '/admin/inquiries.php?q=' . urlencode($r['full_name']),
                    'icon'     => 'fa-envelope',
                ];
            }
        } catch (Exception $e) {}

        // Campus Visits
        try {
            $stmt = $pdo->prepare("SELECT first_name, last_name, student_name, preferred_date FROM campus_visits WHERE first_name LIKE :q1 OR last_name LIKE :q2 OR student_name LIKE :q3 OR email LIKE :q4 ORDER BY created_at DESC LIMIT 3");
            $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like]);
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
                $parent = trim($r['first_name'] . ' ' . $r['last_name']);
                $results[] = [
                    'group'    => 'Campus Visits',
                    'title'    => $parent . ' (' . $r['student_name'] . ')',
                    'subtitle' => 'Visit on ' . $r['preferred_date'],
                    'url'      => BASE_URL . '/admin/campus-visits.php?q=' . urlencode($parent),
                    'icon'     => 'fa-calendar-check',
                ];
            }
        } catch (Exception $e) {}
    }

    // Job Applications
    if (admin_can('careers', 'view')) {
        try {
            $stmt = $pdo->prepare("SELECT full_name, email FROM job_applications WHERE full_name LIKE :q1 OR email LIKE :q2 OR phone LIKE :q3 ORDER BY applied_at DESC LIMIT 3");
            $stmt->execute([':q1' => $like, ':q2' => $like, ':q3' => $like]);
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
                $results[] = [
                    'group'    => 'Job Applicants',
                    'title'    => $r['full_name'],
                    'subtitle' => $r['email'],
                    'url'      => BASE_URL . '/admin/job-applications.php?q=' . urlencode($r['full_name']),
                    'icon'     => 'fa-user-tie',
                ];
            }
        } catch (Exception $e) {}
    }

    // Resources
    if (admin_can('resources', 'view')) {
        try {
            $stmt = $pdo->prepare("SELECT title, grade_level FROM resources WHERE title LIKE :q1 OR description LIKE :q2 ORDER BY created_at DESC LIMIT 3");
            $stmt->execute([':q1' => $like, ':q2' => $like]);
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
                $results[] = [
                    'group'    => 'Resources',
                    'title'    => $r['title'],
                    'subtitle' => $r['grade_level'] ?: 'Publication',
                    'url'      => BASE_URL . '/admin/resources.php?q=' . urlencode($r['title']),
                    'icon'     => 'fa-file-pdf',
                ];
            }
        } catch (Exception $e) {}
    }
}

echo json_encode([
    'success' => true,
    'results' => array_slice($results, 0, 15),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

