-- Chin-su Clinic | COS10026 Project Part 2 Database Schema & Seed Data
-- Database: `job_website`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `job_website` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `job_website`;

-- --------------------------------------------------------
-- Table structure for `jobs`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `jobs` (
  `job_id` int(11) NOT NULL AUTO_INCREMENT,
  `job_reference` char(5) NOT NULL,
  `job_title` varchar(150) NOT NULL,
  `category` varchar(100) NOT NULL,
  `location` varchar(100) NOT NULL,
  `employment_type` varchar(50) NOT NULL,
  `short_description` text NOT NULL,
  `description` text NOT NULL,
  `salary_min` decimal(12,2) NOT NULL,
  `salary_max` decimal(12,2) NOT NULL,
  `currency` char(3) NOT NULL DEFAULT 'AUD',
  `reporting_line` varchar(150) NOT NULL,
  `image_filename` varchar(255) NOT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`job_id`),
  UNIQUE KEY `job_reference` (`job_reference`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `jobs` (`job_id`, `job_reference`, `job_title`, `category`, `location`, `employment_type`, `short_description`, `description`, `salary_min`, `salary_max`, `currency`, `reporting_line`, `image_filename`, `image_alt`, `is_active`) VALUES
(1, 'FE102', 'Frontend Developer', 'Engineering', 'Hybrid', 'Full-time', 'Build accessible, high-performance, and user-friendly healthcare web platforms and patient portals.', 'We are seeking a dedicated Frontend Developer to design and deliver high-performance web applications, patient management portals, and responsive digital health interfaces.', 85000.00, 105000.00, 'AUD', 'Reports directly to the Lead Frontend Engineer', 'Frontend.jpg', 'Frontend Developer workspace', 1),
(2, 'UX204', 'UI/UX Designer', 'Design', 'Remote / On-site', 'Full-time', 'Design intuitive digital experiences, clinical workflows, and seamless interfaces for patients and healthcare staff.', 'Join our design team to research, prototype, and build empathetic digital healthcare experiences for both patients and healthcare providers.', 80000.00, 98000.00, 'AUD', 'Reports directly to the Head of Product Design', 'UIUX Designer.jpg', 'UI/UX Designer working on interface', 1),
(3, 'BE306', 'Backend Developer', 'Engineering', 'On-site', 'Full-time', 'Develop reliable systems for appointments, secure database architecture, and patient platforms.', 'Develop robust server architecture, secure database infrastructures, and reliable APIs supporting appointments and patient record platforms.', 90000.00, 120000.00, 'AUD', 'Reports directly to the Engineering Director', 'Backend Developer.jpg', 'Backend Developer coding', 1),
(4, 'IT408', 'IT Support Specialist', 'Support', 'On-site', 'Full-time', 'Provide technical support and maintain reliable IT systems for hospital and healthcare staff.', 'Provide responsive technical assistance, resolve hardware and software issues, and maintain reliable IT infrastructure for our internal healthcare staff.', 65000.00, 80000.00, 'AUD', 'Reports directly to the IT Operations Manager', 'IT Support Specialist.jpg', 'IT Support Specialist helping team', 1),
(5, 'HC510', 'Digital Health Content Specialist', 'Content', 'Hybrid', 'Full-time', 'Create clear, accurate, and accessible health information and medical articles for digital platforms.', 'Create clear, medically accurate, and accessible health information and digital content to educate patients and improve health literacy.', 70000.00, 88000.00, 'AUD', 'Reports directly to the Head of Content & Communications', 'Digital Health Content Specialist.jpg', 'Digital Health Content Specialist writing', 1),
(6, 'QA612', 'QA Tester', 'Quality Assurance', 'Hybrid', 'Full-time', 'Test digital healthcare applications to identify bugs, verify features, and ensure software quality.', 'Perform rigorous functional, integration, and security testing across our digital healthcare applications to ensure uncompromised quality and reliability.', 75000.00, 92000.00, 'AUD', 'Reports directly to the QA Lead / Test Manager', 'QA Tester.jpg', 'QA Tester reviewing code and errors', 1);

-- --------------------------------------------------------
-- Table structure for `job_requirements`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `job_requirements` (
  `requirement_id` int(11) NOT NULL AUTO_INCREMENT,
  `job_id` int(11) NOT NULL,
  `requirement_type` enum('Essential','Preferable') NOT NULL,
  `requirement` text NOT NULL,
  PRIMARY KEY (`requirement_id`),
  KEY `job_id` (`job_id`),
  CONSTRAINT `job_requirements_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`job_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `job_requirements` (`requirement_id`, `job_id`, `requirement_type`, `requirement`) VALUES
(1, 1, 'Essential', 'Bachelor''s degree in Computer Science, Software Engineering, or equivalent practical experience.'),
(2, 1, 'Essential', 'Minimum 3 years of hands-on experience in modern frontend web development.'),
(3, 1, 'Essential', 'Strong competency in HTML5, CSS3, semantic web design, and responsive layouts.'),
(4, 1, 'Preferable', 'Experience building web applications within the healthcare or medical industry.'),
(5, 1, 'Preferable', 'Familiarity with web accessibility compliance (WCAG 2.1 AA guidelines).'),
(6, 2, 'Essential', 'Degree in Design, Human-Computer Interaction (HCI), or equivalent experience.'),
(7, 2, 'Essential', 'Proven portfolio demonstrating end-to-end UX research and UI visual design.'),
(8, 2, 'Essential', 'Proficiency in standard UI design tools such as Figma, Adobe XD, or Sketch.'),
(9, 2, 'Preferable', 'Understanding of frontend web development constraints (HTML/CSS).'),
(10, 2, 'Preferable', 'Prior experience designing patient portals or clinical dashboard tools.'),
(11, 3, 'Essential', 'Degree in Software Engineering, Computer Science, or related technical field.'),
(12, 3, 'Essential', 'Minimum 3+ years backend engineering experience with Node.js, Python, or Java.'),
(13, 3, 'Essential', 'Extensive experience working with relational databases (PostgreSQL, MySQL) and NoSQL stores.'),
(14, 3, 'Preferable', 'Experience with HIPAA, GDPR, or Australian healthcare data security compliance.'),
(15, 3, 'Preferable', 'Familiarity with cloud deployment platforms like AWS, Azure, or Google Cloud.'),
(16, 4, 'Essential', 'Diploma or Degree in Information Technology, Computer Science, or equivalent experience.'),
(17, 4, 'Essential', 'Strong working knowledge of Windows and macOS operating systems support.'),
(18, 4, 'Essential', 'Excellent communication skills and customer-service mindset.'),
(19, 4, 'Preferable', 'CompTIA Network+, Security+, or Microsoft certified professional qualifications.'),
(20, 4, 'Preferable', 'Experience working in a hospital or medical office IT support setting.'),
(21, 5, 'Essential', 'Degree in Communications, Journalism, Health Science, Nursing, or related discipline.'),
(22, 5, 'Essential', 'Minimum 2 years of professional writing or digital content creation experience.'),
(23, 5, 'Essential', 'Exceptional editing skills with a sharp eye for detail and grammar.'),
(24, 5, 'Preferable', 'Background or education in medical science, nursing, or public health.'),
(25, 5, 'Preferable', 'Experience using content management systems (CMS) and basic SEO tools.'),
(26, 6, 'Essential', 'Degree in Software Engineering, IT, or equivalent professional QA testing experience.'),
(27, 6, 'Essential', 'Familiarity with software QA methodologies, test case design, and bug lifecycle tracking.'),
(28, 6, 'Essential', 'Strong analytical mindset with keen attention to detail.'),
(29, 6, 'Preferable', 'Experience with automated testing frameworks (Selenium, Cypress, or Jest).'),
(30, 6, 'Preferable', 'ISTQB Foundation Level certification in Software Testing.');

-- --------------------------------------------------------
-- Table structure for `job_responsibilities`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `job_responsibilities` (
  `responsibility_id` int(11) NOT NULL AUTO_INCREMENT,
  `job_id` int(11) NOT NULL,
  `responsibility` text NOT NULL,
  PRIMARY KEY (`responsibility_id`),
  KEY `job_id` (`job_id`),
  CONSTRAINT `job_responsibilities_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`job_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `job_responsibilities` (`responsibility_id`, `job_id`, `responsibility`) VALUES
(1, 1, 'Develop responsive, cross-browser web components using HTML5, CSS3, and JavaScript.'),
(2, 1, 'Collaborate closely with UI/UX designers to translate wireframes into clean, functional interfaces.'),
(3, 1, 'Optimize applications for maximum speed, performance, and WCAG accessibility standards.'),
(4, 1, 'Integrate secure RESTful APIs to communicate with backend appointment and health data systems.'),
(5, 2, 'Conduct user research, interviews, and usability tests with medical staff and patients.'),
(6, 2, 'Produce wireframes, user flows, site maps, and high-fidelity interactive prototypes.'),
(7, 2, 'Maintain and expand our design system components across multi-platform web applications.'),
(8, 2, 'Advocate for user-centered design principles across all software product initiatives.'),
(9, 3, 'Design, build, and maintain scalable server-side applications and microservices.'),
(10, 3, 'Ensure data security, regulatory compliance, and encryption standards for patient health records.'),
(11, 3, 'Build and optimize RESTful or GraphQL APIs for frontend application integration.'),
(12, 3, 'Monitor system uptime, handle database tuning, and troubleshoot server performance bottlenecks.'),
(13, 4, 'Provide Tier 1 and Tier 2 IT helpdesk support for office and remote healthcare staff.'),
(14, 4, 'Install, configure, and maintain hardware workstations, laptops, peripherals, and networking equipment.'),
(15, 4, 'Maintain user accounts, access permissions, and cybersecurity protocols across corporate software suites.'),
(16, 4, 'Document technical troubleshooting guides, inventory logs, and IT asset management procedures.'),
(17, 5, 'Research, write, and edit clear medical articles, patient FAQs, and wellness guides for digital portals.'),
(18, 5, 'Collaborate with medical advisors and clinicians to fact-check health claims and editorial materials.'),
(19, 5, 'Optimize web content for search engines (SEO) and readability across mobile and desktop devices.'),
(20, 5, 'Manage content publishing schedules and review cycles in line with digital communication strategies.'),
(21, 6, 'Review product requirements and technical specs to formulate comprehensive test plans and cases.'),
(22, 6, 'Execute manual and automated test scripts across web and mobile health applications.'),
(23, 6, 'Identify, log, and track software bugs and usability defects using issue tracking platforms (e.g., Jira).'),
(24, 6, 'Perform regression testing following new code deployments and feature releases.');

-- --------------------------------------------------------
-- Table structure for `eoi`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `eoi` (
  `EOInumber` int(11) NOT NULL AUTO_INCREMENT,
  `job_reference` char(5) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` enum('male','female','other') NOT NULL,
  `street_address` varchar(40) NOT NULL,
  `suburb_town` varchar(40) NOT NULL,
  `state` enum('VIC','NSW','QLD','NT','WA','SA','TAS','ACT') NOT NULL,
  `postcode` char(4) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone_number` varchar(12) NOT NULL,
  `skills` varchar(255) DEFAULT '',
  `other_skills` varchar(500) DEFAULT '',
  `status` enum('New','Current','Final','Accepted','Rejected') NOT NULL DEFAULT 'New',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`EOInumber`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `users`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','manager','employee','candidate') NOT NULL DEFAULT 'manager',
  `job_reference` char(5) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `about`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `about` (
  `member_id` int(11) NOT NULL AUTO_INCREMENT,
  `member_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `role_title` varchar(150) NOT NULL,
  `image_filename` varchar(255) NOT NULL,
  `hometown` varchar(100) NOT NULL,
  `fun_fact` varchar(255) NOT NULL,
  `favorite_snack` varchar(100) NOT NULL,
  `part1_contribution` text NOT NULL,
  `part2_contribution` text NOT NULL,
  `quote` text NOT NULL,
  `quote_translation` text NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`member_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `about` (`member_id`, `member_name`, `email`, `role_title`, `image_filename`, `hometown`, `fun_fact`, `favorite_snack`, `part1_contribution`, `part2_contribution`, `quote`, `quote_translation`, `display_order`) VALUES
(1, 'Tran Truong Hieu', '106919610@student.swin.edu.au', 'Position Descriptions & Job Specs', 'truong-hieu.png', 'Hanoi, Vietnam', 'GOAT in competitive shooter', 'Red Bull', 'Designed and built the Position Descriptions page (jobs.php), job reference codes, detailed job specifications, salary ranges, benefits, application links, and the Contact directory page.', 'Implemented dynamic jobs rendering from MySQL (jobs, job_requirements, job_responsibilities tables), built database-powered job search on jobs.php and search.php, and updated responsive styles.', '"Học hỏi không bao giờ là muộn, quan trọng là sự kiên trì."', 'Translation: "It''s never too late to learn; perseverance is what matters most."', 1),
(2, 'Truong Viet Dung', '106376354@student.swin.edu.au', 'Homepage, Global Header & Footer', 'dung-truong.png', 'Hanoi, Vietnam', 'is Batman', 'Potato Chips', 'Built the homepage layout (index.php), core architecture, global header/navigation bar, global footer structure, and responsive base styling.', 'Modularised shared UI into header.inc, nav.inc, and footer.inc, configured settings.php and the MySQL schema (job_website.sql), and integrated relative path routing across all PHP pages.', '"Làm việc nhóm tốt là chìa khóa dẫn đến thành công."', 'Translation: "Good teamwork is the key that leads to success."', 2),
(3, 'Nguyen Hoang An', '106377328@student.swin.edu.au', 'Job Application Form & Validation', 'hoang-an.png', 'Hanoi, Vietnam', 'Forgot his charger', 'Chocolate Cookies', 'Created the Job Application Form (apply.php) including text input fields, selection dropdowns, radio buttons, checkboxes, text areas, and form layout styling.', 'Disabled client-side HTML validation, built the EOI database table creation and insertion logic in process_eoi.php, implemented full server-side validation and sanitisation, and added EOInumber confirmation.', '"Chi tiết nhỏ tạo nên sự hoàn hảo lớn."', 'Translation: "Small details create great perfection."', 3),
(4, 'Nguyen Tran Anh Minh', 'anhminh2606080@gmail.com', 'Company Background & Core Values', 'anh-minh.png', 'Hanoi, Vietnam', 'Plays guitar while in call', 'Mixed Nuts', 'Authored the company background narrative, team member profile sections, fun facts table, and core values layout on the About page (about.php).', 'Built the HR Manager Portal (manage.php) with EOI filtering, sorting, status updates, and deletion, implemented secure authentication (login.php and users table), and loaded member contributions dynamically from the about table.', '"Sáng tạo là khi bạn thấy những gì người khác không thấy."', 'Translation: "Creativity is seeing what others do not see."', 4);

COMMIT;
