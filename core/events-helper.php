<?php
// ========================================================
// EVENTS MODULE SCHEMA & SEED HELPER
// ========================================================

function ensure_events_table(PDO $pdo): void {
    static $ensured = false;
    if ($ensured) {
        return;
    }

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS events (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            event_type ENUM('flagship','seminar','sports','fest','workshop','webinar','competition') NOT NULL DEFAULT 'seminar',
            badge_text VARCHAR(80) DEFAULT NULL,
            event_date DATE DEFAULT NULL,
            date_label VARCHAR(60) DEFAULT NULL,
            time_text VARCHAR(100) DEFAULT NULL,
            venue VARCHAR(180) DEFAULT NULL,
            speaker_or_host VARCHAR(180) DEFAULT NULL,
            short_desc TEXT DEFAULT NULL,
            full_details MEDIUMTEXT DEFAULT NULL,
            image_path VARCHAR(255) DEFAULT NULL,
            attachment_pdf VARCHAR(255) DEFAULT NULL,
            action_label VARCHAR(80) DEFAULT NULL,
            action_url VARCHAR(255) DEFAULT NULL,
            is_featured TINYINT(1) NOT NULL DEFAULT 0,
            status ENUM('published','draft','archived') NOT NULL DEFAULT 'published',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_events_type_status (event_type, status),
            INDEX idx_events_date (event_date)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $count = (int)$pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
    // Ensure 'competition' is present in existing installations' ENUM
    $colInfo = $pdo->query("SHOW COLUMNS FROM events LIKE 'event_type'")->fetch(PDO::FETCH_ASSOC);
    if ($colInfo && strpos((string)($colInfo['Type'] ?? ''), "'competition'") === false) {
        $pdo->exec("ALTER TABLE events MODIFY COLUMN event_type ENUM('flagship','seminar','sports','fest','workshop','webinar','competition') NOT NULL DEFAULT 'seminar'");
    }

    if ($count === 0) {
        $seedRows = [
            // Flagship Events
            [
                'title' => '25th Annual Day Celebration & Cultural Extravaganza',
                'event_type' => 'flagship',
                'badge_text' => 'CULTURAL',
                'event_date' => '2026-04-15',
                'date_label' => 'APRIL 15',
                'time_text' => '4:00 PM - 8:30 PM',
                'venue' => 'Main Auditorium, Bengaluru',
                'speaker_or_host' => 'Vyasa Cultural Committee',
                'short_desc' => 'Join parents, alumni, and students for an evening of classical dance, theatrical dramas, and the prestigious Annual Excellence Awards.',
                'full_details' => "4:00 PM – Welcome Address & Lighting of the Lamp\n4:30 PM – Classical Dance & Choir Recital\n5:30 PM – Annual Excellence Awards Ceremony\n6:30 PM – Theatrical Showcase & Grand Finale",
                'image_path' => 'Images/Performing Arts.webp',
                'action_label' => 'View Schedule',
                'action_url' => '',
                'is_featured' => 1,
            ],
            [
                'title' => 'Parent-Teacher Interactive Symposium',
                'event_type' => 'flagship',
                'badge_text' => 'MEET',
                'event_date' => '2026-04-22',
                'date_label' => 'APRIL 22',
                'time_text' => '9:00 AM - 1:30 PM',
                'venue' => 'Academic Block A',
                'speaker_or_host' => 'Faculty & Academic Heads',
                'short_desc' => 'One-on-one academic review and holistic progress discussions between parents and class mentors.',
                'full_details' => "9:00 AM – Check-in & Portfolio Review\n9:30 AM – 1:30 PM – Individual Mentor Consultations",
                'image_path' => null,
                'action_label' => 'View Schedule',
                'action_url' => '',
                'is_featured' => 0,
            ],
            [
                'title' => 'Vyasa Model United Nations (VMUN) 2026',
                'event_type' => 'flagship',
                'badge_text' => 'GLOBAL',
                'event_date' => '2026-05-08',
                'date_label' => 'MAY 08',
                'time_text' => '8:30 AM - 5:00 PM',
                'venue' => 'Conference Hall & MUN Chambers',
                'speaker_or_host' => 'VMUN Secretariat',
                'short_desc' => 'Three-day inter-school diplomatic conference featuring UNHRC, UNSC, and Economic Council committees.',
                'full_details' => "Day 1 – Opening Ceremony & Committee Session I\nDay 2 – Crisis Simulation & Moderated Caucuses\nDay 3 – Draft Resolutions & Closing Awards",
                'image_path' => null,
                'action_label' => 'View Schedule',
                'action_url' => 'mun.php',
                'is_featured' => 0,
            ],
            [
                'title' => 'Inter-House Annual Athletics Meet',
                'event_type' => 'flagship',
                'badge_text' => 'SPORTS',
                'event_date' => '2026-05-19',
                'date_label' => 'MAY 19',
                'time_text' => '7:30 AM - 2:00 PM',
                'venue' => 'Main Athletics Track',
                'speaker_or_host' => 'Department of Physical Education',
                'short_desc' => 'Track and field championships across Junior, Intermediate, and Senior divisions.',
                'full_details' => "7:30 AM – March Past & Oath Ceremony\n8:30 AM – 100m, 200m, 400m & Relay Heats\n11:30 AM – Long Jump & Shot Put Finals\n1:00 PM – House Championship Trophy Presentation",
                'image_path' => null,
                'action_label' => 'View Schedule',
                'action_url' => '',
                'is_featured' => 0,
            ],
            // Academic Seminars
            [
                'title' => 'AI & Ethic Symposium',
                'event_type' => 'seminar',
                'badge_text' => 'SEMINAR',
                'event_date' => '2026-03-22',
                'date_label' => 'MARCH 22',
                'time_text' => '10:00 AM - 1:00 PM',
                'venue' => 'Vyasa Auditorium',
                'speaker_or_host' => 'Dr. Vikram Sethi & Tech Panel',
                'short_desc' => 'A detailed seminar inviting leading tech professionals to deliberate on the moral dimensions of AI in modern education frameworks.',
                'full_details' => "10:00 AM – Keynote: Responsible AI in Classrooms\n11:00 AM – Panel Discussion: Academic Integrity & AI Tools\n12:15 PM – Student Q&A & Case Study Workshop",
                'image_path' => null,
                'action_label' => 'Event Agenda →',
                'action_url' => '',
                'is_featured' => 0,
            ],
            [
                'title' => 'CBSE Board Prep Boot Camp',
                'event_type' => 'seminar',
                'badge_text' => 'SEMINAR',
                'event_date' => '2026-04-02',
                'date_label' => 'APRIL 02',
                'time_text' => '9:30 AM - 3:00 PM',
                'venue' => 'Senior Wing Lecture Hall',
                'speaker_or_host' => 'Senior CBSE Board Examiners',
                'short_desc' => 'Focused revision, blueprint breakdown, and time management coaching led by seasoned internal board examiners.',
                'full_details' => "9:30 AM – Question Paper Blueprint & Marking Scheme\n11:00 AM – Subject-Wise High-Yield Revision\n1:30 PM – Timed Mock Strategy & Answer Presentation",
                'image_path' => null,
                'action_label' => 'Event Agenda →',
                'action_url' => '',
                'is_featured' => 0,
            ],
            [
                'title' => 'STEM Research Showcase',
                'event_type' => 'seminar',
                'badge_text' => 'SHOWCASE',
                'event_date' => '2026-04-10',
                'date_label' => 'APRIL 10',
                'time_text' => '10:00 AM - 4:00 PM',
                'venue' => 'Innovation & STEM Center',
                'speaker_or_host' => 'High School STEM Department',
                'short_desc' => 'High School students exhibit innovative models addressing climate change and local bio-sustainability targets.',
                'full_details' => "10:00 AM – Prototype Exhibition Walkthrough\n12:00 PM – Jury Evaluation & Live Demonstrations\n3:00 PM – Innovation Awards & Recognition",
                'image_path' => null,
                'action_label' => 'Event Agenda →',
                'action_url' => '',
                'is_featured' => 0,
            ],
            // Sports & Tournaments
            [
                'title' => 'Inter-House Cricket League',
                'event_type' => 'sports',
                'badge_text' => 'SPORTS',
                'event_date' => '2026-03-25',
                'date_label' => 'MARCH 25',
                'time_text' => '8:00 AM - 4:30 PM',
                'venue' => 'Vyasa Main Cricket Turf',
                'speaker_or_host' => 'Athletics & Cricket Academy',
                'short_desc' => 'The signature annual tournament that brings our four houses together in cricket championships on the main turf.',
                'full_details' => "Match 1 (8:00 AM) – Agni House vs Prithvi House (15 Overs)\nMatch 2 (11:00 AM) – Vayu House vs Akash House (15 Overs)\nFinal (2:00 PM) – Championship Decider & Trophy Ceremony",
                'image_path' => null,
                'action_label' => 'View Fixtures →',
                'action_url' => '',
                'is_featured' => 0,
            ],
            [
                'title' => 'Interschool Chess Masters',
                'event_type' => 'sports',
                'badge_text' => 'SPORTS',
                'event_date' => '2026-04-06',
                'date_label' => 'APRIL 06',
                'time_text' => '9:00 AM - 5:00 PM',
                'venue' => 'Indoor Sports Complex',
                'speaker_or_host' => 'FIDE Arbiter Panel',
                'short_desc' => 'Vyasa hosts top mind-sports athletes from 15 regional institutions in a 5-round Swiss tournament.',
                'full_details' => "Round 1 – 9:30 AM | Round 2 – 11:00 AM\nRound 3 – 12:30 PM | Round 4 – 2:30 PM\nRound 5 – 4:00 PM | Prize Distribution – 5:00 PM",
                'image_path' => null,
                'action_label' => 'View Fixtures →',
                'action_url' => '',
                'is_featured' => 0,
            ],
            [
                'title' => 'Classical Yoga Exhibition',
                'event_type' => 'sports',
                'badge_text' => 'WELLNESS',
                'event_date' => '2026-04-18',
                'date_label' => 'APRIL 18',
                'time_text' => '7:30 AM - 10:30 AM',
                'venue' => 'Open Amphitheater',
                'speaker_or_host' => 'Yoga & Mindfulness Faculty',
                'short_desc' => 'Showcasing the physical posture mastery and mindfulness achievements of our physical wellness classes.',
                'full_details' => "7:30 AM – Surya Namaskar Collective Flow\n8:15 AM – Synchronized Asana & Balance Showcase\n9:30 AM – Pranayama & Guided Mindfulness Session",
                'image_path' => null,
                'action_label' => 'View Fixtures →',
                'action_url' => '',
                'is_featured' => 0,
            ],
            // Fests & Exhibitions
            [
                'title' => 'Symphony Open Mic Day',
                'event_type' => 'fest',
                'badge_text' => 'MUSIC',
                'event_date' => '2026-04-01',
                'date_label' => 'APRIL 01',
                'time_text' => '3:00 PM - 6:00 PM',
                'venue' => 'Courtyard Amphitheater',
                'speaker_or_host' => 'Performing Arts Club',
                'short_desc' => 'An acoustic-themed evening celebrating student classical instrumentalists and contemporary vocalists.',
                'full_details' => "Acoustic instrumental solos, classical carnatic fusion ensembles, and student vocal showcases.",
                'image_path' => null,
                'action_label' => 'Explore Gallery →',
                'action_url' => 'vyasa-gallery.php',
                'is_featured' => 0,
            ],
            [
                'title' => 'Annual Theater Production',
                'event_type' => 'fest',
                'badge_text' => 'DRAMA',
                'event_date' => '2026-04-12',
                'date_label' => 'APRIL 12',
                'time_text' => '5:00 PM - 7:30 PM',
                'venue' => 'Main Auditorium',
                'speaker_or_host' => 'Vyasa Dramatic Society',
                'short_desc' => "Vyasa's dramatic society presents a premium local staging of Rabindranath Tagore's classical masterpieces.",
                'full_details' => "Stage adaptation featuring live orchestral accompaniment, period costumes, and student-directed lighting.",
                'image_path' => null,
                'action_label' => 'Explore Gallery →',
                'action_url' => 'vyasa-gallery.php',
                'is_featured' => 0,
            ],
            [
                'title' => 'Canvas & Clay Expo',
                'event_type' => 'fest',
                'badge_text' => 'ART',
                'event_date' => '2026-04-20',
                'date_label' => 'APRIL 20',
                'time_text' => '10:00 AM - 4:00 PM',
                'venue' => 'Visual Arts Studio',
                'speaker_or_host' => 'Fine Arts Department',
                'short_desc' => 'A curation of paintings, pottery, and mixed-media sculptures built entirely by middle school students.',
                'full_details' => "Open studio walkthrough featuring watercolor landscapes, terracotta pottery, and recycled mixed-media installations.",
                'image_path' => null,
                'action_label' => 'Explore Gallery →',
                'action_url' => 'vyasa-gallery.php',
                'is_featured' => 0,
            ],
            // Workshops & Webinars
            [
                'title' => 'Robotics & Arduino Programming',
                'event_type' => 'workshop',
                'badge_text' => 'WORKSHOP',
                'event_date' => '2026-03-15',
                'date_label' => 'MARCH 15',
                'time_text' => '10:00 AM - 1:00 PM',
                'venue' => 'STEM Robotics Lab',
                'speaker_or_host' => 'Dr. Ramesh S.',
                'short_desc' => 'Hands-on microcontroller, sensor integration, and autonomous rover prototyping workshop.',
                'full_details' => "Hands-on lab session covering Arduino C++, ultrasonic sensors, motor drivers, and live robot testing.",
                'image_path' => null,
                'action_label' => 'REGISTER',
                'action_url' => '',
                'is_featured' => 0,
            ],
            [
                'title' => 'Creative Writing & Journalism 101',
                'event_type' => 'workshop',
                'badge_text' => 'WORKSHOP',
                'event_date' => '2026-03-24',
                'date_label' => 'MARCH 24',
                'time_text' => '11:00 AM - 1:30 PM',
                'venue' => 'Media & Humanities Room',
                'speaker_or_host' => 'Mrs. Lakshmi N.',
                'short_desc' => 'Storytelling, editorial structure, and campus newsletter reporting techniques.',
                'full_details' => "Interactive writing lab focused on feature reporting, interviewing skills, and editing.",
                'image_path' => null,
                'action_label' => 'REGISTER',
                'action_url' => '',
                'is_featured' => 0,
            ],
            [
                'title' => 'AI-Ready: Careers of the Next Decade',
                'event_type' => 'webinar',
                'badge_text' => 'WEBINAR',
                'event_date' => '2026-03-18',
                'date_label' => 'MARCH 18',
                'time_text' => '6:00 PM - 7:15 PM',
                'venue' => 'Online (Live Stream)',
                'speaker_or_host' => 'Dr. Kumar (Managing Director)',
                'short_desc' => 'Live career guidance webinar exploring emerging interdisciplinary careers in AI, biotech, and design.',
                'full_details' => "Online keynote and Q&A for high school & PU College students and parents.",
                'image_path' => null,
                'action_label' => 'JOIN LIVE',
                'action_url' => '',
                'is_featured' => 0,
            ],
            [
                'title' => 'Wellness & Focus in High Pressure Exams',
                'event_type' => 'webinar',
                'badge_text' => 'WEBINAR',
                'event_date' => '2026-04-04',
                'date_label' => 'APRIL 04',
                'time_text' => '5:30 PM - 6:45 PM',
                'venue' => 'Online (Live Stream)',
                'speaker_or_host' => 'Sri. Vishwanath Hegde',
                'short_desc' => 'Practical focus, sleep hygiene, and stress-resilience techniques for board and competitive exam aspirants.',
                'full_details' => "Guided mindfulness exercises, study pacing frameworks, and parent support tips.",
                'image_path' => null,
                'action_label' => 'JOIN LIVE',
                'action_url' => '',
                'is_featured' => 0,
            ],
        ];

        $ins = $pdo->prepare("
            INSERT INTO events
                (title, event_type, badge_text, event_date, date_label, time_text, venue, speaker_or_host, short_desc, full_details, image_path, action_label, action_url, is_featured, status)
            VALUES
                (:title, :event_type, :badge_text, :event_date, :date_label, :time_text, :venue, :speaker_or_host, :short_desc, :full_details, :image_path, :action_label, :action_url, :is_featured, 'published')
        ");

        foreach ($seedRows as $row) {
            $ins->execute([
                ':title'           => $row['title'],
                ':event_type'      => $row['event_type'],
                ':badge_text'      => $row['badge_text'],
                ':event_date'      => $row['event_date'],
                ':date_label'      => $row['date_label'],
                ':time_text'       => $row['time_text'],
                ':venue'           => $row['venue'],
                ':speaker_or_host' => $row['speaker_or_host'],
                ':short_desc'      => $row['short_desc'],
                ':full_details'    => $row['full_details'],
                ':image_path'      => $row['image_path'],
                ':action_label'    => $row['action_label'],
                ':action_url'      => $row['action_url'],
                ':is_featured'     => $row['is_featured'],
            ]);
        }
    }

    $compCount = (int)$pdo->query("SELECT COUNT(*) FROM events WHERE event_type = 'competition'")->fetchColumn();
    if ($compCount === 0) {
        $compSeeds = [
            [
                'title' => 'Annual Inter-School Science Olympiad',
                'badge_text' => 'ACADEMIC',
                'event_date' => '2026-03-25',
                'date_label' => 'DEADLINE: MAR 25',
                'time_text' => '9:00 AM - 3:00 PM',
                'venue' => 'Vyasa Science Block & Labs',
                'speaker_or_host' => 'Science & Innovation Faculty',
                'short_desc' => 'Prizes worth ₹50,000 for top science modules, interactive chemistry demonstrations, and hardware design hacks.',
                'full_details' => "Registration Deadline: March 25, 2026\nEligibility: Grades 6 to 12 (Teams of 2–3 students)\nCategories: Physics Modeling, Live Chemistry Demos, Hardware Design\nPrizes: ₹50,000 Scholarship & Merit Pool",
                'action_label' => 'Submit Registration →',
                'action_url' => '',
            ],
            [
                'title' => 'Vyasa Senior Tech Hackathon',
                'badge_text' => 'TECHNOLOGY',
                'event_date' => '2026-04-05',
                'date_label' => 'DEADLINE: APR 05',
                'time_text' => '24-Hour Sprint (Starts 9:00 AM)',
                'venue' => 'Innovation & CS Hub',
                'speaker_or_host' => 'Department of Computer Science',
                'short_desc' => 'A 24-hour coding sprint challenging high school students to code sustainable local environment automation modules.',
                'full_details' => "Registration Deadline: April 05, 2026\nEligibility: Grades 9 to 12 & PU College\nTheme: Sustainable Campus & Local Environment Automation\nMentors: Industry Engineers & Alumni Developers",
                'action_label' => 'Submit Registration →',
                'action_url' => '',
            ],
            [
                'title' => 'State-level Poetry & Debate Championship',
                'badge_text' => 'LITERATURE',
                'event_date' => '2026-04-10',
                'date_label' => 'DEADLINE: APR 10',
                'time_text' => '10:00 AM - 4:30 PM',
                'venue' => 'Main Auditorium',
                'speaker_or_host' => 'Literary & Oratory Society',
                'short_desc' => 'Vyasa hosts the regional championship evaluated by award-winning local literary journalists and authors.',
                'full_details' => "Registration Deadline: April 10, 2026\nFormats: Parliamentary Debate (2-person teams) & Original Spoken Word Poetry\nJury: Award-winning regional authors and journalists",
                'action_label' => 'Submit Registration →',
                'action_url' => '',
            ],
            [
                'title' => 'Annual Inter-School Badminton Cup',
                'badge_text' => 'SPORTS',
                'event_date' => '2026-04-15',
                'date_label' => 'DEADLINE: APR 15',
                'time_text' => '8:00 AM - 5:00 PM',
                'venue' => 'Indoor Badminton Arena',
                'speaker_or_host' => 'Vyasa Sports Academy',
                'short_desc' => 'Welcoming boys and girls singles/doubles tournaments across under-14 and under-16 regional school divisions.',
                'full_details' => "Registration Deadline: April 15, 2026\nDivisions: Under-14 & Under-16 (Boys & Girls Singles / Doubles)\nFormat: Knockout & Best-of-3 Sets (BAI Rules)",
                'action_label' => 'Submit Registration →',
                'action_url' => '',
            ],
        ];

        $insComp = $pdo->prepare("
            INSERT INTO events
                (title, event_type, badge_text, event_date, date_label, time_text, venue, speaker_or_host, short_desc, full_details, action_label, action_url, is_featured, status)
            VALUES
                (:title, 'competition', :badge_text, :event_date, :date_label, :time_text, :venue, :speaker_or_host, :short_desc, :full_details, :action_label, :action_url, 0, 'published')
        ");

        foreach ($compSeeds as $c) {
            $insComp->execute([
                ':title'           => $c['title'],
                ':badge_text'      => $c['badge_text'],
                ':event_date'      => $c['event_date'],
                ':date_label'      => $c['date_label'],
                ':time_text'       => $c['time_text'],
                ':venue'           => $c['venue'],
                ':speaker_or_host' => $c['speaker_or_host'],
                ':short_desc'      => $c['short_desc'],
                ':full_details'    => $c['full_details'],
                ':action_label'    => $c['action_label'],
                ':action_url'      => $c['action_url'],
            ]);
        }
    }

    $ensured = true;
}

function ensure_event_registrations_table(PDO $pdo): void {
    static $ensuredReg = false;
    if ($ensuredReg) {
        return;
    }

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS event_registrations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            event_id INT NOT NULL,
            student_name VARCHAR(180) NOT NULL,
            school_or_grade VARCHAR(180) NOT NULL,
            email VARCHAR(180) NOT NULL,
            phone VARCHAR(40) NOT NULL,
            team_or_notes TEXT DEFAULT NULL,
            status ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
            admin_notes TEXT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_reg_event (event_id),
            INDEX idx_reg_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $ensuredReg = true;
}

