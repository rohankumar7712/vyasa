-- ========================================================
-- VYASA INTERNATIONAL SCHOOL & PU COLLEGE - SEED DATA
-- Default super admin, default settings, page sections, circulars
-- ========================================================

USE `vyasa`;

-- 1. SEED ROLES
INSERT INTO `roles` (`role_name`, `description`, `permissions`) VALUES
('Super Admin', 'Full unrestricted administrative access to all modules and settings', '["all"]'),
('Admissions Officer', 'Access to Inquiries, Campus Visits, and Student records', '["inquiries", "campus_visits", "students"]'),
('Content Editor', 'Access to Announcements, Articles, Testimonials, and Page Editor', '["announcements", "articles", "testimonials", "pages", "media"]');

-- 2. SEED SUPER ADMIN (Default login: admin@vyasa.com / Admin@123)
INSERT INTO `admins` (`name`, `email`, `password_hash`, `role`, `status`) VALUES
('Super Administrator', 'admin@vyasa.com', '$2y$10$CFg0vx0W5OMYWfIlhFbNMO1jhtXIUzOjv78zXjBgmZPBzS9fh0UxC', 'Super Admin', 'active');

-- 3. SEED SITE SETTINGS
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('site_name', 'Vyasa International School & PU College', 'general'),
('site_tagline', 'Inspiring Minds, Shaping Global Leaders', 'general'),
('academic_year', '2026 - 2027', 'admissions'),
('contact_email', 'info@vyasainternational.com', 'contact'),
('admissions_email', 'admissions@vyasainternational.com', 'contact'),
('contact_phone_1', '+91 - 73377 96644', 'contact'),
('contact_phone_2', '+91 - 80 4321 0000', 'contact'),
('whatsapp_number', '+91 98765 43210', 'contact'),
('school_address', 'No. 20/2, Vidyaranyapura, Bengaluru, Karnataka 560097', 'contact'),
('google_map_embed', 'https://maps.google.com/maps?q=Vyasa+International+School+Bengaluru&t=&z=13&ie=UTF8&iwloc=&output=embed', 'contact'),
('social_facebook', 'https://facebook.com/vyasainternational', 'social'),
('social_instagram', 'https://instagram.com/vyasainternational', 'social'),
('social_youtube', 'https://youtube.com/@vyasainternational', 'social'),
('social_linkedin', 'https://linkedin.com/company/vyasainternational', 'social');

-- 4. SEED PAGE SECTIONS (HOME & ABOUT US)
INSERT INTO `page_sections` (`page_slug`, `section_key`, `content_json`) VALUES
('home', 'hero', '{
    "title": "Inspiring Minds, Shaping Global Leaders",
    "subtitle": "Empowering students through holistic, future-ready CBSE, Cambridge & PU College education.",
    "btn_text": "Apply for Admissions 2026-27",
    "btn_link": "admissions.php",
    "secondary_btn_text": "Explore Curriculum",
    "secondary_btn_link": "vyasa-curriculum.php",
    "bg_image": "Images/Campus.webp"
}'),
('home', 'stats', '{
    "stat_1_number": "25+",
    "stat_1_label": "Years of Academic Excellence",
    "stat_2_number": "100%",
    "stat_2_label": "Board Examination Pass Rate",
    "stat_3_number": "3500+",
    "stat_3_label": "Thriving Students Across Cohorts",
    "stat_4_number": "18:1",
    "stat_4_label": "Student to Faculty Ratio"
}'),
('about-us', 'vision_mission', '{
    "vision": "To nurture ethical, intellectually fearless, and culturally rooted global leaders capable of thriving in an interconnected world.",
    "mission": "Delivering transformative pedagogy that bridges academic rigour with character, arts, scientific discovery, and athletic distinction.",
    "legacy_heading": "A Legacy of Trust and Academic Distinction",
    "legacy_text": "Founded on foundational principles of inquiry and holistic development, Vyasa has continually expanded horizons for learners across Bengaluru."
}');

-- 5. SEED ANNOUNCEMENTS / CIRCULARS
INSERT INTO `announcements` (`title`, `description`, `category`, `button_text`, `button_url`, `display_type`, `position`, `priority`, `start_date`, `end_date`, `status`) VALUES
('Admissions Open for Academic Year 2026-27', 'Applications are now being invited for Pre-Primary, Primary, Middle School, Cambridge IGCSE, and PU College streams.', 'All', 'Apply Online', 'admissions.php', 'floating', 'bottom-right', 1, '2026-01-01', '2026-12-31', 'published'),
('Annual Science & Innovation Expo 2026', 'Join us on campus to experience working robotic, environmental, and AI research projects prepared by our students.', 'Events', 'View Details', 'vyasa-news-and-events.php', 'circular', 'top', 2, '2026-09-01', '2026-10-30', 'published'),
('Cambridge Checkpoint & IGCSE Orientation for Parents', 'A comprehensive briefing session on subject choices, grading systems, and global collegiate pathways.', 'Cambridge', 'Register Now', 'circulars.php', 'circular', 'top', 3, '2026-08-15', '2026-11-30', 'published'),
('CBSE Grade 10 & 12 Board Exam Preparation Guidelines', 'Official preparatory circular outlining assessment schedules, mock timetables, and teacher mentorship hours.', 'CBSE', 'Download Circular', 'uploads/circulars/sample-circular.pdf', 'circular', 'top', 4, '2026-08-01', '2026-12-31', 'published');

-- 6. SEED TESTIMONIALS
INSERT INTO `testimonials` (`author_name`, `designation`, `relation`, `quote`, `rating`, `is_featured`, `status`, `sort_order`) VALUES
('Dr. Rajeshwari Sharma', 'Parent of Grade 10 Student', 'Parent', 'The balance between academic rigour and personal mentorship at Vyasa has helped my daughter become an independent, confident learner. The Cambridge faculty is truly world-class.', 5, 1, 'published', 1),
('Anand Vardhan', 'Alumnus, IIT Madras', 'Alumni', 'Vyasa gave me the freedom to think beyond textbooks. The laboratory facilities and coaching programs provided me with the ideal launchpad for competitive exams.', 5, 1, 'published', 2),
('Meera Krishnamurthy', 'Parent of Grade 4 Student', 'Parent', 'From robotics to performing arts, my son looks forward to school every single day. The teachers give genuine individual care to every student.', 5, 1, 'published', 3);

-- 7. SEED JOBS / CAREERS
INSERT INTO `jobs` (`title`, `department`, `job_type`, `experience`, `location`, `description`, `requirements`, `status`) VALUES
('PGT Mathematics (CBSE & Integrated Coaching)', 'Senior Secondary', 'Full-time', '4-7 Years', 'Bengaluru Campus', 'Seeking an experienced PGT Mathematics educator capable of teaching grades 11-12 along with JEE/KCET integrated foundations.', 'M.Sc in Mathematics with B.Ed. Proven track record in CBSE board results.', 'active'),
('Cambridge Primary Homeroom Educator', 'Cambridge Primary', 'Full-time', '2-5 Years', 'Bengaluru Campus', 'Passionate early years educator trained in Cambridge Primary inquiry-based learning framework.', 'Bachelor degree with CIDTL certification or equivalent early-years diploma.', 'active');

