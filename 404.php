<?php
// ========================================================
// 404 NOT FOUND - CUSTOM BRANDED ERROR PAGE
// Delivers official HTTP 404 response header & user guidance
// ========================================================

http_response_code(404);

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/helpers.php';

$page_title = "404 - Page Not Found";
$page_desc = "The page you are looking for might have been moved, renamed, or is temporarily unavailable. Explore our academic streams or return home.";
$active_nav = "";

require_once __DIR__ . '/includes/header.php';
?>

    <!-- 01. Hero / Error Section -->
    <section class="hero-section" style="background: url('<?php echo BASE_URL; ?>/Images/Campus.webp') no-repeat center center/cover; min-height: 75vh; display: flex; flex-direction: column;">
        <div class="hero-overlay" style="background: linear-gradient(135deg, rgba(11, 58, 98, 0.96) 0%, rgba(15, 23, 42, 0.92) 100%); flex: 1; display: flex; flex-direction: column;">
            <div class="container hero-container" style="flex: 1; display: flex; flex-direction: column;">
                
                <!-- Navbar -->
                <?php require_once __DIR__ . '/includes/navbar.php'; ?>

                <!-- 404 Main Content -->
                <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 60px 20px 80px;">
                    
                    <!-- 404 Badge -->
                    <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(234, 54, 54, 0.15); border: 1px solid rgba(234, 54, 54, 0.35); padding: 6px 18px; border-radius: 30px; font-size: 13px; font-weight: 700; color: #fca5a5; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 24px;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background: #ea3636;"></span>
                        Error 404
                    </div>

                    <!-- Huge 404 Title -->
                    <h1 style="font-size: clamp(60px, 10vw, 110px); font-weight: 900; line-height: 1; color: #ffffff; margin-bottom: 15px; font-family: 'Poppins', sans-serif; letter-spacing: -2px;">
                        4<span style="color: #ea3636;">0</span>4
                    </h1>

                    <!-- Heading -->
                    <h2 style="font-size: clamp(22px, 3.5vw, 32px); font-weight: 700; color: #f8fafc; margin-bottom: 16px; font-family: 'Poppins', sans-serif;">
                        Page Not Found
                    </h2>

                    <!-- Explanatory Subtitle -->
                    <p style="font-size: 16px; color: #cbd5e1; max-width: 580px; line-height: 1.65; margin-bottom: 36px;">
                        The page or resource you requested may have been relocated, renamed, or is temporarily offline. Let us help guide you back to where you need to be.
                    </p>

                    <!-- CTA Buttons -->
                    <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; margin-bottom: 45px;">
                        <a href="<?php echo BASE_URL; ?>/index.php" style="display: inline-flex; align-items: center; gap: 10px; padding: 13px 28px; border-radius: 30px; background: #ea3636; color: #ffffff; font-weight: 700; font-size: 15px; text-decoration: none; transition: transform 0.2s, background 0.2s; box-shadow: 0 10px 25px rgba(234, 54, 54, 0.35);">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                            Back to Homepage
                        </a>
                        <a href="<?php echo BASE_URL; ?>/admissions.php" style="display: inline-flex; align-items: center; gap: 10px; padding: 13px 28px; border-radius: 30px; background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.25); color: #ffffff; font-weight: 600; font-size: 15px; text-decoration: none; backdrop-filter: blur(10px); transition: background 0.2s;">
                            Admissions Information
                        </a>
                        <a href="<?php echo BASE_URL; ?>/circulars.php" style="display: inline-flex; align-items: center; gap: 10px; padding: 13px 28px; border-radius: 30px; background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.25); color: #ffffff; font-weight: 600; font-size: 15px; text-decoration: none; backdrop-filter: blur(10px); transition: background 0.2s;">
                            School Circulars
                        </a>
                    </div>

                    <!-- Helpful Links Quick Strip -->
                    <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap; font-size: 14px; color: #94a3b8; border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 24px; max-width: 650px; width: 100%;">
                        <span>Quick Navigation:</span>
                        <a href="<?php echo BASE_URL; ?>/about-us.php" style="color: #cbd5e1; text-decoration: none;">About Us</a>
                        <span style="opacity: 0.4;">•</span>
                        <a href="<?php echo BASE_URL; ?>/academics.php" style="color: #cbd5e1; text-decoration: none;">Curriculum</a>
                        <span style="opacity: 0.4;">•</span>
                        <a href="<?php echo BASE_URL; ?>/vyasa-pu-college.php" style="color: #cbd5e1; text-decoration: none;">PU College</a>
                        <span style="opacity: 0.4;">•</span>
                        <a href="<?php echo BASE_URL; ?>/contact-us.php" style="color: #cbd5e1; text-decoration: none;">Contact Us</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

