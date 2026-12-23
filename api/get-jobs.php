<?php
// ========================================================
// API: GET ACTIVE JOBS & OPENINGS BY CATEGORY
// Serves dynamic job vacancies for Careers page & cards
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/helpers.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');

// Helper to sanitize & auto-detect category if missing
function resolve_job_category($category, $department, $title) {
    $cat = trim($category ?? '');
    if (in_array(strtolower($cat), ['faculty', 'teaching', 'academic'])) {
        return 'faculty';
    }
    if (in_array(strtolower($cat), ['administrative', 'admin', 'operations', 'operational'])) {
        return 'administrative';
    }
    if (in_array(strtolower($cat), ['athletics', 'sports', 'athletic'])) {
        return 'athletics';
    }

    // Auto-detect based on department & title combo
    $combo = strtolower(($department ?? '') . ' ' . ($title ?? ''));
    if (preg_match('/sport|coach|athletic|physical education|\bpe\b|fitness|aquatics|swimming|basketball|football|cricket|yoga/i', $combo)) {
        return 'athletics';
    }
    if (preg_match('/admin|account|finance|\bit\b|hr|admission|concierge|marketing|transport|operation|coordinator|office|executive|infrastructure/i', $combo)) {
        return 'administrative';
    }

    return 'faculty';
}

try {
    $pdo = get_db_connection();

    // Query active vacancies
    $stmt = $pdo->query("SELECT id, title, department, category, job_type, experience, location, description, requirements, deadline, status, created_at FROM jobs WHERE status = 'active' ORDER BY created_at DESC");
    $rawJobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $faculty = [];
    $administrative = [];
    $athletics = [];
    $allJobs = [];

    foreach ($rawJobs as $j) {
        $catKey = resolve_job_category($j['category'] ?? '', $j['department'] ?? '', $j['title'] ?? '');
        
        $item = [
            'id'           => (int)$j['id'],
            'title'        => $j['title'] ?: 'Academic Opportunity',
            'department'   => $j['department'] ?: 'General Department',
            'category'     => $catKey,
            'categoryName' => $catKey === 'athletics' ? 'Sports & Athletics' : ($catKey === 'administrative' ? 'Administrative & Operations' : 'Faculty & Teaching'),
            'type'         => $j['job_type'] ?: 'Full-Time',
            'experience'   => $j['experience'] ?: 'Experience Required: 2+ Years',
            'location'     => $j['location'] ?: 'VIS Main Campus, Bengaluru',
            'description'  => $j['description'] ?: '',
            'requirements' => $j['requirements'] ?: '',
            'deadline'     => $j['deadline'] ?: '',
            'applyLink'    => '#resume'
        ];

        if ($catKey === 'administrative') {
            $administrative[] = $item;
        } elseif ($catKey === 'athletics') {
            $athletics[] = $item;
        } else {
            $faculty[] = $item;
        }

        $allJobs[] = $item;
    }

    $response = [
        'success' => true,
        'counts'  => [
            'faculty'        => count($faculty),
            'administrative' => count($administrative),
            'athletics'      => count($athletics),
            'total'          => count($allJobs)
        ],
        'categories' => [
            'faculty'        => $faculty,
            'administrative' => $administrative,
            'athletics'      => $athletics
        ],
        'jobs' => $allJobs
    ];

    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error'   => 'Database query error: ' . $e->getMessage()
    ]);
}

