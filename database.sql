-- ====================================================================
-- College Leave Application Management System
-- Database Schema & Sample Data
-- Configured for: Vignan's Foundation for Science, Technology & Research (Deemed to be University)
-- Database Name: college_leave_management
-- Suitable for: XAMPP / phpMyAdmin / MySQL 5.7+ / MariaDB / MySQL 8.0+
-- ====================================================================
-- Tables Schema Definition

-- --------------------------------------------------------
-- Table structure for table `leave_applications`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `leave_applications`;
CREATE TABLE `leave_applications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `application_id` VARCHAR(50) NOT NULL UNIQUE,
  `student_name` VARCHAR(100) NOT NULL,
  `roll_number` VARCHAR(50) NOT NULL,
  `department` VARCHAR(100) NOT NULL,
  `leave_type` VARCHAR(50) NOT NULL,
  `from_date` DATE NOT NULL,
  `to_date` DATE NOT NULL,
  `total_days` INT NOT NULL,
  `reason` TEXT NOT NULL,
  `status` ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
  `admin_remarks` TEXT NULL,
  `action_date` DATETIME NULL,
  `submitted_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_roll_number` (`roll_number`),
  INDEX `idx_status` (`status`),
  INDEX `idx_application_id` (`application_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `admin_users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `admin_users`;
CREATE TABLE `admin_users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `role` VARCHAR(50) NOT NULL DEFAULT 'Head of Department (HOD)',
  `department` VARCHAR(100) NOT NULL DEFAULT 'All Departments',
  `email` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `notifications`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `application_id` VARCHAR(50) NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_notif_app_id` (`application_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Seed Data for `admin_users` (Counselor & Department HOD Accounts)
-- Default Password for all accounts: admin123
-- --------------------------------------------------------
INSERT INTO `admin_users` (`id`, `username`, `password`, `full_name`, `role`, `department`, `email`) VALUES
(1, 'admin', '$2y$10$wT8m9Z1g8yJ5H/9vG4qUHezHkJ8yK1pL6c5eO2vI9e4rG8t3w2x1y', 'Dr. K. Venkateswarlu', 'Dean of Student Affairs', 'All Departments', 'dean_students@vignan.ac.in'),
(2, 'hod_cse', '$2y$10$wT8m9Z1g8yJ5H/9vG4qUHezHkJ8yK1pL6c5eO2vI9e4rG8t3w2x1y', 'Dr. M. Sridhar', 'Head of Department (HOD)', 'Computer Science & Engineering (CSE)', 'hod_cse@vignan.ac.in'),
(3, 'hod_it', '$2y$10$wT8m9Z1g8yJ5H/9vG4qUHezHkJ8yK1pL6c5eO2vI9e4rG8t3w2x1y', 'Dr. N. Veeranjaneyulu', 'Head of Department (HOD)', 'Information Technology (IT)', 'hod_it@vignan.ac.in'),
(4, 'hod_ece', '$2y$10$wT8m9Z1g8yJ5H/9vG4qUHezHkJ8yK1pL6c5eO2vI9e4rG8t3w2x1y', 'Dr. T. Pitchaiah', 'Head of Department (HOD)', 'Electronics & Communication Engineering (ECE)', 'hod_ece@vignan.ac.in'),
(5, 'hod_mech', '$2y$10$wT8m9Z1g8yJ5H/9vG4qUHezHkJ8yK1pL6c5eO2vI9e4rG8t3w2x1y', 'Dr. L. Suvarna Raju', 'Head of Department (HOD)', 'Mechanical Engineering (MECH)', 'hod_mech@vignan.ac.in'),
(6, 'counselor_cse', '$2y$10$wT8m9Z1g8yJ5H/9vG4qUHezHkJ8yK1pL6c5eO2vI9e4rG8t3w2x1y', 'Mrs. K. Ananya', 'Student Counselor / Mentor', 'Computer Science & Engineering (CSE)', 'counselor_cse@vignan.ac.in'),
(7, 'counselor_it', '$2y$10$wT8m9Z1g8yJ5H/9vG4qUHezHkJ8yK1pL6c5eO2vI9e4rG8t3w2x1y', 'Mr. P. Rajesh', 'Student Counselor / Mentor', 'Information Technology (IT)', 'counselor_it@vignan.ac.in');

-- --------------------------------------------------------
-- Sample Seed Data for `leave_applications` for instant demonstration
-- --------------------------------------------------------
INSERT INTO `leave_applications` (`id`, `application_id`, `student_name`, `roll_number`, `department`, `leave_type`, `from_date`, `to_date`, `total_days`, `reason`, `status`, `admin_remarks`, `action_date`, `submitted_at`) VALUES
(1, 'LA-2026-0001', 'Rahul Sharma', '231FA04001', 'Computer Science & Engineering (CSE)', 'Sick Leave', '2026-08-27', '2026-08-29', 3, 'Suffering from viral fever and advised doctor rest for 3 days.', 'Approved', 'Approved by Class Counselor & HOD. Please submit medical certificate upon return.', '2026-08-27 10:30:00', '2026-08-26 18:30:00'),
(2, 'LA-2026-0002', 'K. Sai Priya', '231FA05042', 'Information Technology (IT)', 'Academic / Duty Leave (Hackathon / Seminars)', '2026-09-02', '2026-09-04', 3, 'Participating in the National Smart India Hackathon representing VFSTR team.', 'Approved', 'Approved. Best of luck representing Vignan University!', '2026-08-27 11:15:00', '2026-08-26 19:10:00'),
(3, 'LA-2026-0003', 'M. Aman Varma', '231FA08055', 'Mechanical Engineering (MECH)', 'Casual Leave', '2026-09-05', '2026-09-06', 2, 'Attending elder sister marriage ceremony in hometown.', 'Pending', NULL, NULL, '2026-08-27 00:01:00');

-- --------------------------------------------------------
-- Sample Notifications
-- --------------------------------------------------------
INSERT INTO `notifications` (`id`, `application_id`, `title`, `message`, `is_read`, `created_at`) VALUES
(1, 'LA-2026-0001', 'New Leave Application Received', 'Rahul Sharma (Roll: 231FA04001, Dept: CSE) submitted a Sick Leave application for 3 days.', 1, '2026-08-26 18:30:00'),
(2, 'LA-2026-0002', 'New Leave Application Received', 'K. Sai Priya (Roll: 231FA05042, Dept: IT) submitted an Academic / Duty Leave application for 3 days.', 1, '2026-08-26 19:10:00'),
(3, 'LA-2026-0003', 'New Leave Application Received', 'M. Aman Varma (Roll: 231FA08055, Dept: MECH) submitted a Casual Leave application for 2 days.', 0, '2026-08-27 00:01:00');
