-- Create users table for user authentication
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add programs_offered column to colleges table if it doesn't exist
ALTER TABLE `colleges` ADD COLUMN IF NOT EXISTS `programs_offered` TEXT DEFAULT NULL;

-- Create college_courses junction table if it doesn't exist
CREATE TABLE IF NOT EXISTS `college_courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `college_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `college_course_unique` (`college_id`, `course_id`),
  KEY `college_id` (`college_id`),
  KEY `course_id` (`course_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Update syllabus table structure to match the provided schema
CREATE TABLE IF NOT EXISTS `syllabus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `course_id` int(11) NOT NULL,
  `semester` int(11) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `term_name` varchar(50) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `credit_hours` int(11) NOT NULL,
  `total_marks` int(11) NOT NULL,
  `subject_marks` int(11) NOT NULL,
  `is_elective` tinyint(1) NOT NULL DEFAULT 0,
  `is_core` tinyint(1) NOT NULL DEFAULT 1,
  `elective_group` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `course_id` (`course_id`),
  KEY `semester` (`semester`),
  KEY `year` (`year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert sample data for college_courses (if tables exist)
INSERT IGNORE INTO `college_courses` (`college_id`, `course_id`) 
SELECT c.id, co.id 
FROM `colleges` c 
CROSS JOIN `courses` co 
WHERE c.university_id = co.university_id 
LIMIT 20;

-- Add role column to users table for admin functionality
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `role` ENUM('user', 'admin') DEFAULT 'user';

-- Add sample user for testing
INSERT IGNORE INTO `users` (`name`, `email`, `password`, `phone`, `role`, `created_at`) VALUES 
('Test User', 'test@edupool.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1234567890', 'user', NOW());

-- Add admin user for testing (password: admin123)
INSERT IGNORE INTO `users` (`name`, `email`, `password`, `role`, `created_at`) VALUES 
('Admin User', 'admin@edupool.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW());

-- Insert sample syllabus data
INSERT IGNORE INTO `syllabus` (`course_id`, `semester`, `year`, `term_name`, `subject`, `course_code`, `credit_hours`, `total_marks`, `subject_marks`, `is_elective`, `is_core`, `elective_group`) VALUES
(1, 1, 1, 'First Semester', 'Mathematics I', 'MATH101', 3, 100, 100, 0, 1, NULL),
(1, 1, 1, 'First Semester', 'Physics I', 'PHYS101', 3, 100, 100, 0, 1, NULL),
(1, 1, 1, 'First Semester', 'Chemistry I', 'CHEM101', 3, 100, 100, 0, 1, NULL),
(1, 2, 1, 'Second Semester', 'Mathematics II', 'MATH102', 3, 100, 100, 0, 1, NULL),
(1, 2, 1, 'Second Semester', 'Physics II', 'PHYS102', 3, 100, 100, 0, 1, NULL),
(1, 2, 1, 'Second Semester', 'Programming Fundamentals', 'CS101', 4, 100, 100, 1, 0, 'Group A');
