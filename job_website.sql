-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 27, 2026 lúc 05:13 AM
-- Phiên bản máy phục vụ: 10.11.16-MariaDB
-- Phiên bản PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `job_website`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `applications`
--

CREATE TABLE `applications` (
  `application_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `job_id` int(11) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` varchar(20) NOT NULL,
  `street_address` varchar(40) NOT NULL,
  `suburb_town` varchar(40) NOT NULL,
  `state` varchar(3) NOT NULL,
  `postcode` char(4) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone_number` varchar(12) NOT NULL,
  `other_skills` varchar(500) DEFAULT NULL,
  `status` varchar(30) DEFAULT 'Pending',
  `applied_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `application_skills`
--

CREATE TABLE `application_skills` (
  `skill_id` int(11) NOT NULL,
  `application_id` int(11) NOT NULL,
  `skill_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `jobs`
--

CREATE TABLE `jobs` (
  `job_id` int(11) NOT NULL,
  `job_reference` char(5) NOT NULL,
  `job_title` varchar(150) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `employment_type` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `salary_min` decimal(12,2) DEFAULT NULL,
  `salary_max` decimal(12,2) DEFAULT NULL,
  `currency` char(3) DEFAULT 'AUD',
  `reporting_line` varchar(150) DEFAULT NULL,
  `image_filename` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `jobs`
--

INSERT INTO `jobs` (`job_id`, `job_reference`, `job_title`, `category`, `location`, `employment_type`, `description`, `salary_min`, `salary_max`, `currency`, `reporting_line`, `image_filename`, `is_active`, `created_at`) VALUES
(1, 'FE102', 'Frontend Developer', 'Engineering', 'Hybrid', 'Full-time', 'Build accessible, high-performance healthcare web platforms and patient portals.', 85000.00, 105000.00, 'AUD', 'Lead Frontend Engineer', 'Frontend.jpg', 1, '2026-11-27 03:54:20'),
(2, 'UX204', 'UI/UX Designer', 'Design', 'Remote / On-site', 'Full-time', 'Design intuitive digital experiences, clinical workflows and seamless interfaces.', 80000.00, 98000.00, 'AUD', 'Head of Product Design', 'UIUX Designer.jpg', 1, '2026-11-27 03:54:20'),
(3, 'BE306', 'Backend Developer', 'Engineering', 'On-site', 'Full-time', 'Develop reliable systems for appointments, secure database architecture and patient platforms.', 90000.00, 120000.00, 'AUD', 'Engineering Director', 'Backend Developer.jpg', 1, '2026-11-27 03:54:20'),
(4, 'IT408', 'IT Support Specialist', 'Support', 'On-site', 'Full-time', 'Provide technical support and maintain reliable IT systems.', 65000.00, 80000.00, 'AUD', 'IT Operations Manager', 'IT Support Specialist.jpg', 1, '2026-11-27 03:54:20'),
(5, 'HC510', 'Digital Health Content Specialist', 'Content', 'Hybrid', 'Full-time', 'Create clear, accurate and accessible health information for digital platforms.', 70000.00, 88000.00, 'AUD', 'Head of Content & Communications', 'Digital Health Content Specialist.jpg', 1, '2026-11-27 03:54:20'),
(6, 'QA612', 'QA Tester', 'Engineering', 'Hybrid', 'Full-time', 'Test digital healthcare applications to identify bugs and ensure software quality.', 75000.00, 92000.00, 'AUD', 'QA Lead / Test Manager', 'QA Tester.jpg', 1, '2026-11-27 03:54:20');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `job_requirements`
--

CREATE TABLE `job_requirements` (
  `requirement_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `requirement_type` enum('Essential','Preferable') NOT NULL,
  `requirement` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `job_requirements`
--

INSERT INTO `job_requirements` (`requirement_id`, `job_id`, `requirement_type`, `requirement`) VALUES
(1, 1, 'Essential', 'Bachelor degree in Computer Science, Software Engineering, or equivalent practical experience.'),
(2, 1, 'Essential', 'Minimum 3 years of hands-on frontend development experience.'),
(3, 1, 'Essential', 'Strong competency in HTML5, CSS3, and responsive layouts.'),
(4, 1, 'Preferable', 'Experience building web applications within healthcare or medical industries.'),
(5, 1, 'Preferable', 'Familiarity with WCAG 2.1 AA accessibility guidelines.'),
(6, 2, 'Essential', 'Degree in Design, Human-Computer Interaction, or equivalent experience.'),
(7, 2, 'Essential', 'Portfolio demonstrating UX research and UI visual design.'),
(8, 2, 'Essential', 'Proficiency in Figma, Adobe XD, or Sketch.'),
(9, 2, 'Preferable', 'Understanding of frontend development constraints (HTML/CSS).'),
(10, 2, 'Preferable', 'Experience designing patient portals or clinical dashboards.'),
(11, 3, 'Essential', 'Degree in Software Engineering, Computer Science, or related field.'),
(12, 3, 'Essential', 'Minimum 3 years backend experience with Node.js, Python, or Java.'),
(13, 3, 'Essential', 'Experience with relational databases such as PostgreSQL and MySQL.'),
(14, 3, 'Preferable', 'Experience with HIPAA, GDPR, or Australian healthcare security compliance.'),
(15, 3, 'Preferable', 'Familiarity with AWS, Azure, or Google Cloud.'),
(16, 4, 'Essential', 'Diploma or Degree in Information Technology or equivalent experience.'),
(17, 4, 'Essential', 'Knowledge of Windows and macOS operating systems.'),
(18, 4, 'Essential', 'Excellent communication and customer-service skills.'),
(19, 4, 'Preferable', 'CompTIA Network+, Security+, or Microsoft certifications.'),
(20, 4, 'Preferable', 'Experience in hospital or medical office IT support.'),
(21, 5, 'Essential', 'Degree in Communications, Journalism, Health Science, Nursing, or related discipline.'),
(22, 5, 'Essential', 'Minimum 2 years of professional writing or digital content experience.'),
(23, 5, 'Essential', 'Excellent editing and grammar skills.'),
(24, 5, 'Preferable', 'Background in medical science, nursing, or public health.'),
(25, 5, 'Preferable', 'Experience using CMS and basic SEO tools.'),
(26, 6, 'Essential', 'Degree in Software Engineering, IT, or equivalent QA experience.'),
(27, 6, 'Essential', 'Knowledge of QA methodologies, test case design, and bug tracking.'),
(28, 6, 'Essential', 'Strong analytical mindset and attention to detail.'),
(29, 6, 'Preferable', 'Experience with Selenium, Cypress, or Jest.'),
(30, 6, 'Preferable', 'ISTQB Foundation Level certification.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `job_responsibilities`
--

CREATE TABLE `job_responsibilities` (
  `responsibility_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `responsibility` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `job_responsibilities`
--

INSERT INTO `job_responsibilities` (`responsibility_id`, `job_id`, `responsibility`) VALUES
(1, 1, 'Develop responsive, cross-browser web components using HTML5, CSS3, and JavaScript.'),
(2, 1, 'Collaborate closely with UI/UX designers to translate wireframes into functional interfaces.'),
(3, 1, 'Optimize applications for speed, performance, and WCAG accessibility standards.'),
(4, 1, 'Integrate secure RESTful APIs with backend systems.'),
(5, 2, 'Conduct user research, interviews, and usability tests.'),
(6, 2, 'Produce wireframes, user flows, site maps, and interactive prototypes.'),
(7, 2, 'Maintain and expand design system components.'),
(8, 2, 'Advocate user-centered design principles.'),
(9, 3, 'Design, build, and maintain scalable server-side applications and microservices.'),
(10, 3, 'Ensure data security, regulatory compliance, and encryption standards.'),
(11, 3, 'Build and optimize RESTful or GraphQL APIs.'),
(12, 3, 'Monitor system uptime and troubleshoot database performance.'),
(13, 4, 'Provide Tier 1 and Tier 2 IT helpdesk support.'),
(14, 4, 'Install and maintain hardware and networking equipment.'),
(15, 4, 'Maintain user accounts and access permissions.'),
(16, 4, 'Document troubleshooting guides and IT asset records.'),
(17, 5, 'Research, write, and edit medical articles, patient FAQs, and wellness guides.'),
(18, 5, 'Collaborate with medical advisors to fact-check health information.'),
(19, 5, 'Optimize web content for SEO and readability.'),
(20, 5, 'Manage content publishing schedules and review cycles.'),
(21, 6, 'Review requirements and formulate test plans and cases.'),
(22, 6, 'Execute manual and automated test scripts.'),
(23, 6, 'Identify and track software bugs using issue tracking platforms.'),
(24, 6, 'Perform regression testing following code deployments.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`application_id`),
  ADD UNIQUE KEY `job_id` (`job_id`,`email`),
  ADD UNIQUE KEY `user_id` (`user_id`,`job_id`);

--
-- Chỉ mục cho bảng `application_skills`
--
ALTER TABLE `application_skills`
  ADD PRIMARY KEY (`skill_id`),
  ADD KEY `application_id` (`application_id`);

--
-- Chỉ mục cho bảng `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`job_id`),
  ADD UNIQUE KEY `job_reference` (`job_reference`);

--
-- Chỉ mục cho bảng `job_requirements`
--
ALTER TABLE `job_requirements`
  ADD PRIMARY KEY (`requirement_id`),
  ADD KEY `job_id` (`job_id`);

--
-- Chỉ mục cho bảng `job_responsibilities`
--
ALTER TABLE `job_responsibilities`
  ADD PRIMARY KEY (`responsibility_id`),
  ADD KEY `job_id` (`job_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `applications`
--
ALTER TABLE `applications`
  MODIFY `application_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `application_skills`
--
ALTER TABLE `application_skills`
  MODIFY `skill_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `jobs`
--
ALTER TABLE `jobs`
  MODIFY `job_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `job_requirements`
--
ALTER TABLE `job_requirements`
  MODIFY `requirement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT cho bảng `job_responsibilities`
--
ALTER TABLE `job_responsibilities`
  MODIFY `responsibility_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`job_id`);

--
-- Ràng buộc cho bảng `application_skills`
--
ALTER TABLE `application_skills`
  ADD CONSTRAINT `application_skills_ibfk_1` FOREIGN KEY (`application_id`) REFERENCES `applications` (`application_id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `job_requirements`
--
ALTER TABLE `job_requirements`
  ADD CONSTRAINT `job_requirements_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`job_id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `job_responsibilities`
--
ALTER TABLE `job_responsibilities`
  ADD CONSTRAINT `job_responsibilities_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`job_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
