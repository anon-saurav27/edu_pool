-- Comprehensive Syllabus Redesign for EduPool
-- This script creates the new structured syllabus system

-- Step 1: Create new tables for structured syllabus
CREATE TABLE IF NOT EXISTS years (
    id INT PRIMARY KEY AUTO_INCREMENT,
    year_number INT NOT NULL,
    year_name VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS semesters (
    id INT PRIMARY KEY AUTO_INCREMENT,
    year_id INT,
    semester_number INT NOT NULL,
    semester_name VARCHAR(50),
    total_credits INT DEFAULT 0,
    lecture_hours INT DEFAULT 0,
    tutorial_hours INT DEFAULT 0,
    practical_hours INT DEFAULT 0,
    FOREIGN KEY (year_id) REFERENCES years(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS syllabus_new (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT,
    year_id INT,
    semester_id INT,
    subject_code VARCHAR(20) NOT NULL,
    subject_name VARCHAR(100) NOT NULL,
    credits INT DEFAULT 3,
    lecture_hours INT DEFAULT 3,
    tutorial_hours INT DEFAULT 1,
    practical_hours INT DEFAULT 0,
    total_contact_hours INT GENERATED ALWAYS AS (lecture_hours + tutorial_hours + practical_hours) STORED,
    is_core BOOLEAN DEFAULT TRUE,
    is_elective BOOLEAN DEFAULT FALSE,
    elective_group VARCHAR(50),
    specialization_track VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (year_id) REFERENCES years(id) ON DELETE CASCADE,
    FOREIGN KEY (semester_id) REFERENCES semesters(id) ON DELETE CASCADE
);

-- Step 2: Create specialization tracks
CREATE TABLE IF NOT EXISTS specialization_tracks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS course_specializations (
    course_id INT,
    specialization_id INT,
    PRIMARY KEY (course_id, specialization_id),
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (specialization_id) REFERENCES specialization_tracks(id) ON DELETE CASCADE
);

-- Step 3: Insert standard years and semesters
INSERT INTO years (year_number, year_name) VALUES 
(1, 'Year I'),
(2, 'Year II'),
(3, 'Year III'),
(4, 'Year IV');

-- Insert semesters for each year
INSERT INTO semesters (year_id, semester_number, semester_name) VALUES
(1, 1, 'Semester I'),
(1, 2, 'Semester II'),
(2, 1, 'Semester I'),
(2, 2, 'Semester II'),
(3, 1, 'Semester I'),
(3, 2, 'Semester II'),
(4, 1, 'Semester I'),
(4, 2, 'Semester II');

-- Step 4: Insert specialization tracks
INSERT INTO specialization_tracks (name, description) VALUES
('Intelligent Systems and Business Analytics', 'Focus on AI, Machine Learning, and Data Science'),
('Digital Commerce and Mobile Application Development', 'Focus on E-commerce, Web and Mobile Development'),
('Climate Change Management', 'Focus on Environmental Technology and Sustainability');

-- Step 5: Create sample structured syllabus for BCA
-- Year I, Semester I
INSERT INTO syllabus_new (course_id, year_id, semester_id, subject_code, subject_name, credits, lecture_hours, tutorial_hours, practical_hours, is_core) VALUES
(1, 1, 1, 'BIT101CO', 'Fundamentals of Information Technology', 3, 3, 1, 2, TRUE),
(1, 1, 1, 'BIT102HS', 'Mathematics-I', 3, 3, 2, 0, TRUE),
(1, 1, 1, 'BIT103HS', 'Technical Communication', 3, 3, 1, 0, TRUE),
(1, 1, 1, 'BIT104HS', 'Society and Ethics in IT', 3, 3, 1, 0, TRUE),
(1, 1, 1, 'BIT105CO', 'Computer Programming in C', 3, 3, 1, 2, TRUE),
(1, 1, 1, 'BIT106CO', 'Project-I', 2, 0, 0, 3, TRUE);

-- Year I, Semester II
INSERT INTO syllabus_new (course_id, year_id, semester_id, subject_code, subject_name, credits, lecture_hours, tutorial_hours, practical_hours, is_core) VALUES
(1, 1, 2, 'BIT151HS', 'Mathematics-II', 3, 3, 2, 0, TRUE),
(1, 1, 2, 'BIT152CO', 'Digital Logic', 3, 3, 1, 2, TRUE),
(1, 1, 2, 'BIT153HS', 'Discrete Structure', 3, 3, 1, 0, TRUE),
(1, 1, 2, 'BIT154CO', 'Object-Oriented Programming in C++', 3, 3, 1, 2, TRUE),
(1, 1, 2, 'BIT155MS', 'Financial Management and Accounting', 3, 3, 1, 1, TRUE),
(1, 1, 2, 'BIT156CO', 'Project-II', 2, 0, 0, 3, TRUE);

-- Year II, Semester I
INSERT INTO syllabus_new (course_id, year_id, semester_id, subject_code, subject_name, credits, lecture_hours, tutorial_hours, practical_hours, is_core) VALUES
(1, 2, 3, 'BIT201HS', 'Numerical Methods', 3, 3, 1, 2, TRUE),
(1, 2, 3, 'BIT202CO', 'Microcontroller', 3, 3, 1, 2, TRUE),
(1, 2, 3, 'BIT203CO', 'Data Structure and Algorithm', 3, 3, 1, 2, TRUE),
(1, 2, 3, 'BIT204CO', 'Computer Network and Data Communication', 3, 3, 1, 2, TRUE),
(1, 2, 3, 'BIT205CO', 'System Analysis and Design', 3, 3, 1, 0, TRUE),
(1, 2, 3, 'BIT206CO', 'Project-III', 2, 0, 0, 3, TRUE);

-- Year II, Semester II
INSERT INTO syllabus_new (course_id, year_id, semester_id, subject_code, subject_name, credits, lecture_hours, tutorial_hours, practical_hours, is_core) VALUES
(1, 2, 4, 'BIT251HS', 'Probability and Statistics', 3, 3, 1, 0, TRUE),
(1, 2, 4, 'BIT252CO', 'Computer Organization and Architecture', 3, 3, 1, 0, TRUE),
(1, 2, 4, 'BIT253CO', 'Operating System', 3, 3, 1, 2, TRUE),
(1, 2, 4, 'BIT254CO', 'Database Management System', 3, 3, 1, 2, TRUE),
(1, 2, 4, 'BIT255CO', 'Programming in JAVA', 3, 3, 1, 2, TRUE),
(1, 2, 4, 'BIT256CO', 'Project-IV', 2, 0, 0, 3, TRUE);

-- Year III, Semester I
INSERT INTO syllabus_new (course_id, year_id, semester_id, subject_code, subject_name, credits, lecture_hours, tutorial_hours, practical_hours, is_core) VALUES
(1, 3, 5, 'BIT301HS', 'Research Methodology', 3, 3, 1, 0, TRUE),
(1, 3, 5, 'BIT302CO', 'Computer Graphics', 3, 3, 1, 2, TRUE),
(1, 3, 5, 'BIT303CO', 'Cryptography and Network Security', 3, 3, 1, 2, TRUE),
(1, 3, 5, 'BIT304CO', 'Web Technology', 3, 3, 1, 2, TRUE),
(1, 3, 5, 'BIT305CO', 'Internet of Things', 3, 3, 1, 2, TRUE),
(1, 3, 5, 'BIT306CO', 'Project-V', 2, 0, 0, 3, TRUE);

-- Year III, Semester II
INSERT INTO syllabus_new (course_id, year_id, semester_id, subject_code, subject_name, credits, lecture_hours, tutorial_hours, practical_hours, is_core) VALUES
(1, 3, 6, 'BIT351CO', 'Artificial Intelligence', 3, 3, 1, 2, TRUE),
(1, 3, 6, 'BIT352CO', 'Management Information System', 3, 3, 1, 0, TRUE),
(1, 3, 6, 'BIT353CO', 'Data warehousing and Data Mining', 3, 3, 1, 2, TRUE),
(1, 3, 6, 'BIT354CO', 'Simulation and Modeling', 3, 3, 1, 2, TRUE),
(1, 3, 6, 'BIT355CO', 'Software Engineering', 3, 3, 1, 0, TRUE),
(1, 3, 6, 'BIT356CO', 'Project-VI', 2, 0, 0, 3, TRUE);

-- Year IV, Semester I
INSERT INTO syllabus_new (course_id, year_id, semester_id, subject_code, subject_name, credits, lecture_hours, tutorial_hours, practical_hours, is_core) VALUES
(1, 4, 7, 'BIT401CO', 'Network Programming', 3, 3, 1, 2, TRUE),
(1, 4, 7, 'BIT402CO', 'Digital Governance', 3, 3, 1, 0, TRUE),
(1, 4, 7, 'BIT421CO', 'Machine Learning', 3, 3, 1, 2, FALSE),
(1, 4, 7, 'BIT422CO', 'Business Intelligence and Data Science', 3, 3, 1, 2, FALSE),
(1, 4, 7, 'BIT423CO', 'Deep Learning', 3, 3, 1, 2, FALSE),
(1, 4, 7, 'BIT403CO', 'Internship', 3, 0, 0, 6, TRUE);

-- Year IV, Semester II
INSERT INTO syllabus_new (course_id, year_id, semester_id, subject_code, subject_name, credits, lecture_hours, tutorial_hours, practical_hours, is_core) VALUES
(1, 4, 8, 'BIT451MS', 'Principles of Management and Entrepreneurship in IT', 3, 3, 1, 0, TRUE),
(1, 4, 8, 'BIT452CO', 'Distributed and Cloud Computing', 3, 3, 1, 2, TRUE),
(1, 4, 8, 'BIT471CO', 'Natural Language Processing', 3, 3, 1, 2, FALSE),
(1, 4, 8, 'BIT472MS', 'Supply Chain Analytics', 3, 3, 1, 0, FALSE),
(1, 4, 8, 'BIT453CO', 'Apprentice Project', 3, 0, 0, 6, TRUE);

-- Link specializations to courses
INSERT INTO course_specializations (course_id, specialization_id) VALUES
(1, 1), -- BCA with Intelligent Systems
(1, 2), -- BCA with Digital Commerce
(1, 3); -- BCA with Climate Change Management

-- Display summary
SELECT 'Syllabus redesign completed successfully!' as Status;
SELECT COUNT(*) as 'Total Years' FROM years;
SELECT COUNT(*) as 'Total Semesters' FROM semesters;
SELECT COUNT(*) as 'Total Subjects' FROM syllabus_new;
SELECT COUNT(*) as 'Total Specializations' FROM specialization_tracks;
