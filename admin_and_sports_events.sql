USE campus_events;

-- Demo administrator: admin@campusconnect.com / Admin@123
INSERT INTO users (full_name, email, password_hash, role)
VALUES (
    'CampusConnect Administrator',
    'admin@campusconnect.com',
    '$2y$12$d.McCoD1Oqe/9FLljFXD6.rK7bbUu/q1xjRAN6Y7sHqwQxbaujpXO',
    'admin'
)
ON DUPLICATE KEY UPDATE role = 'admin';

-- Add the sports events only if they are not already present.
INSERT INTO events
(event_name, description, category, event_date, event_time, location, capacity, status)
SELECT
    'Campus Football Championship',
    'Support your department team in an exciting campus football game. Students can register to attend and cheer for their teams.',
    'Sports', DATE_ADD(CURDATE(), INTERVAL 40 DAY), '15:30:00',
    'University Sports Ground', 300, 'published'
WHERE NOT EXISTS (
    SELECT 1 FROM events WHERE event_name = 'Campus Football Championship'
);

INSERT INTO events
(event_name, description, category, event_date, event_time, location, capacity, status)
SELECT
    'Inter-Department Cricket Match',
    'Enjoy a friendly but competitive cricket match between university departments. Register early to reserve your place.',
    'Sports', DATE_ADD(CURDATE(), INTERVAL 45 DAY), '14:00:00',
    'University Cricket Ground', 250, 'published'
WHERE NOT EXISTS (
    SELECT 1 FROM events WHERE event_name = 'Inter-Department Cricket Match'
);
