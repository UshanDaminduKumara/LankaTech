-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 26, 2026 at 08:56 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lankatech_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `application_id` int(11) NOT NULL,
  `app_code` varchar(20) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `course_id` int(11) NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `applied_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`application_id`, `app_code`, `first_name`, `last_name`, `email`, `mobile`, `course_id`, `status`, `applied_on`) VALUES
(1, 'APP-501', 'Kasun', 'Perera', 'kasun@gmail.com', '0771234567', 1, 'Rejected', '2026-08-24 04:34:12'),
(3, 'APP-503', 'Raveen', 'De Alwis', 'raveen@gmail.com', '0751112233', 3, 'Pending', '2026-08-24 04:34:12'),
(4, 'APP-504', 'Nadeesha', 'Gunathilake', 'nadeesha@gmail.com', '0779998877', 4, 'Approved', '2026-08-24 04:34:12'),
(5, 'APP-505', 'Praveen', 'Jayasinghe', 'praveen@gmail.com', '0724445566', 1, 'Pending', '2026-08-24 04:34:12'),
(6, 'APP-506', 'Janith', 'Liyanage', 'janith@gmail.com', '0712223344', 3, 'Approved', '2026-08-24 04:34:12'),
(7, 'APP-1341', 'USHAN D', 'DISSANAYANSELAGE', 'ushanara1@gmail.com', '070059', 2, 'Approved', '2026-08-24 09:30:53'),
(9, 'APP-7489', 'attendance_db', 'SADSA', 'damialgmail.com', '0719', 4, 'Approved', '2026-08-25 06:06:48'),IYANSELAGE', 'uukumail.com', '0709', 3, 'Approved', '2026-08-26 06:36:48');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `title` varchar(150) NOT NULL,
  `category_id` int(11) NOT NULL,
  `duration_months` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `thumbnail_path` varchar(255) DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `course_code`, `title`, `category_id`, `duration_months`, `description`, `thumbnail_path`, `status`, `created_at`) VALUES
(1, 'CRS-101', 'Full Stack Web Development', 1, 6, 'Master HTML, CSS, JS, React, and Node.js.', NULL, 'Inactive', '2026-08-24 04:34:12'),
(2, 'CRS-102', 'Cyber Security & Ethical Hacking', 2, 8, 'Learn network security and ethical hacking.', NULL, 'Active', '2026-08-24 04:34:12'),
(3, 'CRS-103', 'Data Science & Machine Learning', 3, 6, 'Python, Pandas, and Machine Learning algorithms.', NULL, 'Active', '2026-08-24 04:34:12'),
(4, 'CRS-104', 'Cloud DevOps with AWS & Docker', 4, 4, 'Modern cloud architecture and deployment.', NULL, 'Active', '2026-08-24 04:34:12'),
(5, 'CRS-105', 'Mobile App Dev with Flutter', 5, 5, 'Build cross-platform mobile apps.', NULL, 'Active', '2026-08-24 04:34:12'),
(6, 'CRS-9309', 'cc', 2, 8, 'dafdsaf', 'assets/img/courses/1787634262_unnamed.jpg', 'Inactive', '2026-08-25 05:04:22'),
(7, 'CRS-8964', 'sdf', 1, 5, 'eada', 'assets/img/courses/1787726700_unnamed.jpg', 'Active', '2026-08-26 06:45:00'),
(8, 'CRS-5489', 'afda', 1, 5, 'da', 'assets/img/courses/1787726929_Untitled.png', 'Active', '2026-08-26 06:48:49');

-- --------------------------------------------------------

--
-- Table structure for table `course_categories`
--

CREATE TABLE `course_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_categories`
--

INSERT INTO `course_categories` (`category_id`, `category_name`) VALUES
(4, 'Cloud Computing'),
(2, 'Cyber Security'),
(3, 'Data Science'),
(6, 'Design'),
(5, 'Mobile Apps'),
(1, 'Web Development');

-- --------------------------------------------------------

--
-- Table structure for table `instructors`
--

CREATE TABLE `instructors` (
  `instructor_id` int(11) NOT NULL,
  `instructor_code` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `expertise` varchar(255) NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instructors`
--

INSERT INTO `instructors` (`instructor_id`, `instructor_code`, `full_name`, `email`, `phone`, `expertise`, `status`, `created_at`) VALUES
(1, 'INS-01', 'Kusal Mendis', 'kusal.m@lankatech.lk', '+94 77 111 2222', 'Full-Stack MERN', 'Active', '2026-08-24 04:34:12'),
(2, 'INS-02', 'Tharushi Fernando', 'tharushi.f@lankatech.lk', '+94 71 333 4444', 'Data Science & PyTorch', 'Active', '2026-08-24 04:34:12'),
(3, 'INS-03', 'Roshan Mahanama', 'roshan.m@lankatech.lk', '+94 75 555 6666', 'Ethical Hacking & CISSP', 'Active', '2026-08-24 04:34:12'),
(4, 'INS-04', 'Mahela Jayawardena', 'mahela.j@lankatech.lk', '+94 77 777 8888', 'Game Development', 'Active', '2026-08-24 04:34:12');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `permissions` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`, `permissions`, `created_at`) VALUES
(1, 'Super Admin', 'ALL_PRIVILEGES, MANAGE_USERS, SYSTEM_CONFIG', '2026-08-24 04:34:12'),
(2, 'Course Manager', 'CREATE_COURSE, EDIT_COURSE, ASSIGN_INSTRUCTOR', '2026-08-24 04:34:12'),
(3, 'Admissions Officer', 'VIEW_APPLICATIONS, APPROVE_STUDENT, ENROLL_STUDENT', '2026-08-24 04:34:12'),
(4, 'Instructor', 'VIEW_ATTENDANCE, GRADE_STUDENTS, UPLOAD_MATERIALS', '2026-08-24 04:34:12'),
(5, 'Accountant', 'VIEW_PAYMENTS, GENERATE_REPORTS', '2026-08-24 04:34:12');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `student_code` varchar(20) NOT NULL,
  `application_id` int(11) DEFAULT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `enrolled_course_id` int(11) NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `enrolled_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `student_code`, `application_id`, `first_name`, `last_name`, `email`, `mobile`, `enrolled_course_id`, `status`, `enrolled_on`) VALUES
(1, 'STU-201', 4, 'Nadeesha', 'Gunathilake', 'nadeesha@gmail.com', '0779998877', 4, 'Active', '2026-08-24 04:34:12'),
(2, 'STU-202', 6, 'Janith', 'Liyanage', 'janith@gmail.com', '0712223344', 3, 'Inactive', '2026-08-24 04:34:12'),
(3, 'STU-203', NULL, 'Dinuka', 'Rajapaksha', 'dinuka@gmail.com', '0775556666', 1, 'Active', '2026-08-24 04:34:12'),
(4, 'STU-204', NULL, 'Nimesha', 'Fernando', 'nimesha@gmail.com', '0717778888', 2, 'Active', '2026-08-24 04:34:12'),
(6, 'STU-2996', 9, 'attendance_db', 'SADSA', 'damit1@gmail.com', '0702881059', 4, 'Active', '2026-08-25 06:07:06'),
(7, 'STU-8624', 13, 'US', 'DISNSELAGE', 'uuk@gmail.com', '0702881909', 3, 'Active', '2026-08-26 06:37:28');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `user_code` varchar(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_code`, `username`, `email`, `password_hash`, `role_id`, `status`, `created_at`) VALUES
(1, 'USR-01', 'admin_dinesh', 'dinesh@lankatech.lk', 'hashed_password_123', 1, 'Active', '2026-08-24 04:34:12'),
(2, 'USR-02', 'academic_amila', 'amila@lankatech.lk', 'hashed_password_123', 2, 'Active', '2026-08-24 04:34:12'),
(3, 'USR-03', 'admissions_kavita', 'kavita@lankatech.lk', 'hashed_password_123', 3, 'Active', '2026-08-24 04:34:12'),
(4, 'USR-04', 'instructor_kusal', 'kusal@lankatech.lk', 'hashed_password_123', 4, 'Active', '2026-08-24 04:34:12'),
(5, 'USR-05', 'finance_nimal', 'nimal@lankatech.lk', 'hashed_password_123', 5, 'Inactive', '2026-08-24 04:34:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`application_id`),
  ADD UNIQUE KEY `app_code` (`app_code`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD UNIQUE KEY `course_code` (`course_code`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `course_categories`
--
ALTER TABLE `course_categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `instructors`
--
ALTER TABLE `instructors`
  ADD PRIMARY KEY (`instructor_id`),
  ADD UNIQUE KEY `instructor_code` (`instructor_code`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `student_code` (`student_code`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `application_id` (`application_id`),
  ADD KEY `enrolled_course_id` (`enrolled_course_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_code` (`user_code`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `application_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `course_categories`
--
ALTER TABLE `course_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `instructors`
--
ALTER TABLE `instructors`
  MODIFY `instructor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `course_categories` (`category_id`);

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`application_id`) REFERENCES `applications` (`application_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `students_ibfk_2` FOREIGN KEY (`enrolled_course_id`) REFERENCES `courses` (`course_id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
