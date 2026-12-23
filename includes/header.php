<?php
// ========================================================
// PUBLIC REUSABLE HEADER COMPONENT
// ========================================================

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../core/helpers.php';

$pageTitle = isset($page_title) ? $page_title . ' | ' . get_setting('site_name', 'Vyasa International School') : get_setting('site_name', 'Vyasa International School & PU College');
$pageDesc = $page_desc ?? get_setting('site_tagline', 'Inspiring Minds, Shaping Global Leaders');

// Compute current canonical page URL & social share image
$currentProtocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || ($_SERVER['SERVER_PORT'] ?? 80) == 443) ? 'https://' : 'http://';
$currentHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
$currentUri = $_SERVER['REQUEST_URI'] ?? '/';
$pageUrl = $currentProtocol . $currentHost . $currentUri;
$pageImage = !empty($og_image) ? asset_url($og_image) : (rtrim(BASE_URL, '/') . '/Images/Campus.webp');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <meta name="description" content="<?php echo e($pageDesc); ?>">
    <link rel="canonical" href="<?php echo e($pageUrl); ?>">

    <!-- Open Graph / Facebook / WhatsApp Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Vyasa International School">
    <meta property="og:title" content="<?php echo e($pageTitle); ?>">
    <meta property="og:description" content="<?php echo e($pageDesc); ?>">
    <meta property="og:url" content="<?php echo e($pageUrl); ?>">
    <meta property="og:image" content="<?php echo e($pageImage); ?>">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo e($pageTitle); ?>">
    <meta name="twitter:description" content="<?php echo e($pageDesc); ?>">
    <meta name="twitter:image" content="<?php echo e($pageImage); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo BASE_URL; ?>/Images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo BASE_URL; ?>/Images/favicon-16x16.png">
    <link rel="shortcut icon" href="<?php echo BASE_URL; ?>/favicon.ico">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo BASE_URL; ?>/Images/apple-touch-icon.png">
    
    <!-- Base Stylesheets -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/base.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/layout.css?v=5">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/components.css?v=2">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Gupter:wght@400;500;700&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php if (!empty($extra_css)): ?>
        <?php foreach ((array)$extra_css as $cssFile): 
            $cleanFile = ltrim($cssFile, '/');
            $versionedFile = strpos($cleanFile, '?') !== false ? $cleanFile : ($cleanFile . '?v=7');
        ?>
            <link rel="stylesheet" href="<?php echo BASE_URL; ?>/<?php echo $versionedFile; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>

