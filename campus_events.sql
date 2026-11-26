CREATE DATABASE IF NOT EXISTS campus_events
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_events;

CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- Demo administrator account:
-- Email: admin@campusconnect.com
-- Password: Admin@123
-- Change this demo password before using the project beyond a classroom demo.
INSERT INTO users (full_name, email, password_hash, role)
VALUES (
    'CampusConnect Administrator',
    'admin@campusconnect.com',
    '$2y$12$d.McCoD1Oqe/9FLljFXD6.rK7bbUu/q1xjRAN6Y7sHqwQxbaujpXO',
    'admin'
)
ON DUPLICATE KEY UPDATE role = 'admin';

CREATE TABLE IF NOT EXISTS events (
    event_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(60) NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    location VARCHAR(180) NOT NULL,
    capacity INT UNSIGNED NOT NULL,
    status ENUM('published', 'draft') NOT NULL DEFAULT 'published',
    created_by INT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_events_admin FOREIGN KEY (created_by)
        REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_event_date_status (event_date, status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS registrations (
    registration_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    event_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    registered_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_registration_event FOREIGN KEY (event_id)
        REFERENCES events(event_id) ON DELETE CASCADE,
    CONSTRAINT fk_registration_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON DELETE CASCADE,
    CONSTRAINT uq_event_student UNIQUE (event_id, user_id),
    INDEX idx_registration_user (user_id)
) ENGINE=InnoDB;

-- Optional sample events. They will be visible on the website.
INSERT INTO events (event_name, description, category, event_date, event_time, location, capacity, status)
VALUES
('Tech Innovation Summit', 'Explore emerging technologies, listen to student innovators and discuss how technology can solve real-world problems.', 'Technology', DATE_ADD(CURDATE(), INTERVAL 10 DAY), '10:00:00', 'University Auditorium', 120, 'published'),
('Creative Arts & Culture Fest', 'A celebration of creativity featuring music, art displays, performances and student cultural activities.', 'Cultural', DATE_ADD(CURDATE(), INTERVAL 18 DAY), '14:30:00', 'Central Campus Ground', 200, 'published'),
('Career Readiness Workshop', 'Build your CV, improve interview skills and learn practical career planning techniques from experienced speakers.', 'Workshop', DATE_ADD(CURDATE(), INTERVAL 25 DAY), '11:00:00', 'Seminar Room 2', 60, 'published'),
('Inter-Department Programming Contest', 'Work in teams, solve programming challenges and demonstrate your problem-solving skills.', 'Competition', DATE_ADD(CURDATE(), INTERVAL 32 DAY), '09:00:00', 'Computer Lab 1', 80, 'published'),
('Campus Football Championship', 'Support your department team in an exciting campus football game. Students can register to attend and cheer for their teams.', 'Sports', DATE_ADD(CURDATE(), INTERVAL 40 DAY), '15:30:00', 'University Sports Ground', 300, 'published'),
('Inter-Department Cricket Match', 'Enjoy a friendly but competitive cricket match between university departments. Register early to reserve your place.', 'Sports', DATE_ADD(CURDATE(), INTERVAL 45 DAY), '14:00:00', 'University Cricket Ground', 250, 'published');
