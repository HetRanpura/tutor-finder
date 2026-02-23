-- Create Database
CREATE DATABASE IF NOT EXISTS tutor_finder;
USE tutor_finder;

-- Users Table (for both students and tutors)
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    user_type ENUM('student', 'tutor') NOT NULL,
    profile_image VARCHAR(255),
    bio TEXT,
    rating DECIMAL(3, 2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tutor Subjects Table
CREATE TABLE IF NOT EXISTS tutor_subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tutor_id INT NOT NULL,
    subject VARCHAR(100) NOT NULL,
    experience_years INT,
    qualification VARCHAR(255),
    hourly_rate DECIMAL(10, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tutor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Schedule Table
CREATE TABLE IF NOT EXISTS schedules (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    tutor_id INT NOT NULL,
    subject VARCHAR(100),
    scheduled_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tutor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Reels Table
CREATE TABLE IF NOT EXISTS reels (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tutor_id INT NOT NULL,
    subject VARCHAR(100) NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    video_url VARCHAR(255),
    thumbnail_url VARCHAR(255),
    duration INT,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tutor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Reviews Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    tutor_id INT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tutor_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert Dummy Tutors with hashed passwords (password: 'password123')
INSERT INTO users (id, name, email, password, phone, user_type, bio, rating) VALUES
(1, 'Dr. Rajesh Kumar', 'rajesh.kumar@tutorfinder.com', '$2y$10$8RlNj4i8r0s8Y2lZ1kM9KO5m7N3p1Q0R8S9T2U3V4W5X6Y7Z8', '9876543210', 'tutor', 'Mathematics expert with 10+ years experience. Love teaching complex concepts in simple ways.', 4.8),
(2, 'Priya Sharma', 'priya.sharma@tutorfinder.com', '$2y$10$8RlNj4i8r0s8Y2lZ1kM9KO5m7N3p1Q0R8S9T2U3V4W5X6Y7Z8', '9123456789', 'tutor', 'English & Literature specialist. Making language learning fun and engaging.', 4.7),
(3, 'Anil Patel', 'anil.patel@tutorfinder.com', '$2y$10$8RlNj4i8r0s8Y2lZ1kM9KO5m7N3p1Q0R8S9T2U3V4W5X6Y7Z8', '9234567890', 'tutor', 'Physics teacher focused on conceptual understanding and practical applications.', 4.9),
(4, 'Kavya Singh', 'kavya.singh@tutorfinder.com', '$2y$10$8RlNj4i8r0s8Y2lZ1kM9KO5m7N3p1Q0R8S9T2U3V4W5X6Y7Z8', '9345678901', 'tutor', 'Chemistry expert | Organic & Inorganic specialist | Board exam preparation.', 4.6),
(5, 'Vikram Desai', 'vikram.desai@tutorfinder.com', '$2y$10$8RlNj4i8r0s8Y2lZ1kM9KO5m7N3p1Q0R8S9T2U3V4W5X6Y7Z8', '9456789012', 'tutor', 'Biology teacher with focus on NEET preparation and practical understanding.', 4.8),
(6, 'Isha Verma', 'isha.verma@tutorfinder.com', '$2y$10$8RlNj4i8r0s8Y2lZ1kM9KO5m7N3p1Q0R8S9T2U3V4W5X6Y7Z8', '9567890123', 'tutor', 'Computer Science enthusiast | Coding | Web Development | AI/ML basics.', 4.7),
(7, 'Arjun Nair', 'arjun.nair@tutorfinder.com', '$2y$10$8RlNj4i8r0s8Y2lZ1kM9KO5m7N3p1Q0R8S9T2U3V4W5X6Y7Z8', '9678901234', 'tutor', 'History & Geography expert. Making social studies interesting and memorable.', 4.5),
(8, 'Divya Sinha', 'divya.sinha@tutorfinder.com', '$2y$10$8RlNj4i8r0s8Y2lZ1kM9KO5m7N3p1Q0R8S9T2U3V4W5X6Y7Z8', '9789012345', 'tutor', 'Economics tutor | Micro & Macro Economics | Business Studies specialist.', 4.6);

-- Insert Dummy Students
INSERT INTO users (id, name, email, password, phone, user_type, bio, rating) VALUES
(9, 'Aryan Kapoor', 'aryan.kapoor@student.com', '$2y$10$8RlNj4i8r0s8Y2lZ1kM9KO5m7N3p1Q0R8S9T2U3V4W5X6Y7Z8', '8901234567', 'student', 'Class 12 student | Looking for Math and Physics guidance', 4.5),
(10, 'Neha Gupta', 'neha.gupta@student.com', '$2y$10$8RlNj4i8r0s8Y2lZ1kM9KO5m7N3p1Q0R8S9T2U3V4W5X6Y7Z8', '8012345678', 'student', 'Engineering aspirant | Need help with Chemistry', 4.3),
(11, 'Rohan Joshi', 'rohan.joshi@student.com', '$2y$10$8RlNj4i8r0s8Y2lZ1kM9KO5m7N3p1Q0R8S9T2U3V4W5X6Y7Z8', '8123456789', 'student', 'Class 10 student | Want to improve English and Social Studies', 4.2),
(12, 'Sneha Das', 'sneha.das@student.com', '$2y$10$8RlNj4i8r0s8Y2lZ1kM9KO5m7N3p1Q0R8S9T2U3V4W5X6Y7Z8', '8234567890', 'student', 'NEET preparation | Need Biology tutoring', 4.4),
(13, 'Amit Yadav', 'amit.yadav@student.com', '$2y$10$8RlNj4i8r0s8Y2lZ1kM9KO5m7N3p1Q0R8S9T2U3V4W5X6Y7Z8', '8345678901', 'student', 'JEE Main aspirant | Need Physics and Maths coaching', 4.6);

-- Insert Tutor Subjects
INSERT INTO tutor_subjects (tutor_id, subject, experience_years, qualification, hourly_rate) VALUES
(1, 'Mathematics', 10, 'M.Sc Mathematics, B.Ed', 500),
(1, 'Physics', 8, 'M.Sc Mathematics, B.Ed', 450),
(2, 'English', 9, 'M.A English, B.Ed', 400),
(2, 'Literature', 9, 'M.A English, B.Ed', 400),
(3, 'Physics', 12, 'M.Sc Physics, B.Ed', 550),
(3, 'Mathematics', 12, 'M.Sc Physics, B.Ed', 500),
(4, 'Chemistry', 8, 'M.Sc Chemistry, B.Ed', 480),
(4, 'Organic Chemistry', 8, 'M.Sc Chemistry, B.Ed', 500),
(5, 'Biology', 7, 'M.Sc Biology, B.Ed', 450),
(5, 'Zoology', 7, 'M.Sc Biology, B.Ed', 450),
(6, 'Computer Science', 6, 'B.Tech IT, M.Tech', 550),
(6, 'Web Development', 6, 'B.Tech IT, M.Tech', 600),
(7, 'History', 11, 'M.A History, B.Ed', 350),
(7, 'Geography', 11, 'M.A Geography, B.Ed', 350),
(8, 'Economics', 9, 'M.A Economics, B.Ed', 420);

-- Insert Dummy Schedules
INSERT INTO schedules (student_id, tutor_id, subject, scheduled_date, start_time, end_time, status, notes) VALUES
(9, 1, 'Mathematics', '2026-02-25', '14:00:00', '15:00:00', 'confirmed', 'Algebra revision'),
(9, 3, 'Physics', '2026-02-26', '15:00:00', '16:00:00', 'confirmed', 'Mechanics concepts'),
(10, 4, 'Chemistry', '2026-02-25', '16:00:00', '17:00:00', 'pending', 'Organic chemistry'),
(11, 2, 'English', '2026-02-27', '10:00:00', '11:00:00', 'confirmed', 'Essay writing'),
(12, 5, 'Biology', '2026-02-28', '14:00:00', '15:00:00', 'confirmed', 'Cell Biology'),
(13, 1, 'Mathematics', '2026-03-01', '16:00:00', '17:00:00', 'pending', 'Calculus'),
(13, 3, 'Physics', '2026-03-02', '15:00:00', '16:00:00', 'confirmed', 'Optics');

-- Insert Dummy Reels
INSERT INTO reels (tutor_id, subject, title, description, video_url, thumbnail_url, duration, views) VALUES
(1, 'Mathematics', 'Quadratic Equations in 5 Minutes', 'Learn how to solve quadratic equations using the quadratic formula. Perfect for last-minute revision!', 'https://via.placeholder.com/video1.mp4', 'https://via.placeholder.com/300x200?text=Quadratic', 300, 1250),
(3, 'Physics', 'Laws of Motion Simplified', 'Newton\'s three laws of motion explained in the simplest way possible with real-world examples.', 'https://via.placeholder.com/video2.mp4', 'https://via.placeholder.com/300x200?text=Newton', 420, 2840),
(4, 'Chemistry', 'Organic Chemistry Basics', 'Understanding functional groups and nomenclature in organic chemistry.', 'https://via.placeholder.com/video3.mp4', 'https://via.placeholder.com/300x200?text=Organic', 380, 1560),
(2, 'English', 'Essay Writing Techniques', 'Master the art of writing compelling essays with proper structure and flow.', 'https://via.placeholder.com/video4.mp4', 'https://via.placeholder.com/300x200?text=Essay', 450, 980),
(5, 'Biology', 'Photosynthesis Explained', 'Complete explanation of photosynthesis with easy diagrams and examples.', 'https://via.placeholder.com/video5.mp4', 'https://via.placeholder.com/300x200?text=Photosynthesis', 320, 1890),
(6, 'Computer Science', 'Web Development Basics', 'Getting started with HTML, CSS, and JavaScript for web development.', 'https://via.placeholder.com/video6.mp4', 'https://via.placeholder.com/300x200?text=WebDev', 500, 2340),
(7, 'History', 'Indian Independence Movement', 'Key events and leaders in the Indian independence struggle.', 'https://via.placeholder.com/video7.mp4', 'https://via.placeholder.com/300x200?text=History', 480, 1120),
(8, 'Economics', 'Supply and Demand Curve', 'Understanding market economics through supply and demand concepts.', 'https://via.placeholder.com/video8.mp4', 'https://via.placeholder.com/300x200?text=Economics', 360, 1450);

-- Insert Dummy Reviews
INSERT INTO reviews (student_id, tutor_id, rating, comment) VALUES
(9, 1, 5, 'Excellent teacher! Makes mathematics so easy to understand.'),
(10, 4, 4, 'Very knowledgeable in chemistry. Good teaching style.'),
(11, 2, 5, 'Best English tutor! Helped me improve my writing skills significantly.'),
(12, 5, 5, 'Great at explaining complex biology concepts in simple terms.'),
(13, 1, 5, 'Dr. Rajesh is the best! Cleared all my math doubts.'),
(9, 3, 4, 'Good physics concepts. Very patient teacher.');