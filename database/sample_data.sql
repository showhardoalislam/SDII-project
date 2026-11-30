USE student_councile;

-- Users demo data (Students: id 1..5)
-- Note: Password hash below corresponds to 'password'
INSERT IGNORE INTO users (id, student_id, department, name, email, phone, picture, password, role, status, created_at)
VALUES
(1, 'S001', 'CSE', 'Rahim',  'rahim@student.com',  '01711111111', 'uploads/rahim.jpg',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'approved', NOW()),
(2, 'S002', 'EEE', 'Karim',  'karim@student.com',  '01722222222', 'uploads/karim.jpg',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'approved', NOW()),
(3, 'S003', 'BBA', 'Nusrat', 'nusrat@student.com', '01733333333', 'uploads/nusrat.jpg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'approved', NOW()),
(4, 'S004', 'CSE', 'Sajib',  'sajib@student.com',  '01744444444', 'uploads/sajib.jpg',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'approved', NOW()),
(5, 'S005', 'LLB', 'Mitu',   'mitu@student.com',   '01755555555', 'uploads/mitu.jpg',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'approved', NOW());

-- Users demo data (Counselors: id 6..10)
INSERT IGNORE INTO users (id, counselor_id, department, name, email, phone, picture, password, role, status, created_at)
VALUES
(6,  'C001', 'CSE', 'Nafi',  'nafi@counselor.com',  '01811111111', 'uploads/nafi.jpg',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'counselor', 'approved', NOW()),
(7,  'C002', 'EEE', 'Tania', 'tania@counselor.com', '01822222222', 'uploads/tania.jpg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'counselor', 'approved', NOW()),
(8,  'C003', 'BBA', 'Rafiq', 'rafiq@counselor.com', '01833333333', 'uploads/rafiq.jpg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'counselor', 'approved', NOW()),
(9,  'C004', 'LLB', 'Shila', 'shila@counselor.com', '01844444444', 'uploads/shila.jpg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'counselor', 'approved', NOW()),
(10, 'C005', 'CSE', 'Hasan', 'hasan@counselor.com', '01855555555', 'uploads/hasan.jpg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'counselor', 'approved', NOW());

-- Users demo data (Admins: id 11..15)
INSERT IGNORE INTO users (id, name, email, phone, picture, password, role, status, created_at)
VALUES
(11, 'Admin1', 'admin1@system.com', '01911111111', 'uploads/admin1.jpg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'approved', NOW()),
(12, 'Admin2', 'admin2@system.com', '01922222222', 'uploads/admin2.jpg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'approved', NOW()),
(13, 'Admin3', 'admin3@system.com', '01933333333', 'uploads/admin3.jpg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'approved', NOW()),
(14, 'Admin4', 'admin4@system.com', '01944444444', 'uploads/admin4.jpg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'approved', NOW()),
(15, 'Admin5', 'admin5@system.com', '01955555555', 'uploads/admin5.jpg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'approved', NOW());

-- FAQs demo data
INSERT IGNORE INTO faqs (id, question, answer, created_at)
VALUES
(1, 'How to reset password?', 'Go to profile and click reset.', NOW()),
(2, 'How to request meeting?', 'Use Request Meeting option in dashboard.', NOW()),
(3, 'How to submit query?', 'Click Submit Query and fill form.', NOW()),
(4, 'How to update profile?', 'Go to Profile page and edit.', NOW()),
(5, 'How to contact admin?', 'Use helpline or admin email.', NOW());

-- Queries demo data (assigned to counselors)
INSERT IGNORE INTO queries (id, student_id, assigned_counselor_user_id, title, message, status, created_at)
VALUES
(1, 1, 6, 'Payment', 'Where can I pay fees?', 'pending', NOW()),
(2, 2, 6, 'ID Card', 'I lost my ID card.', 'in_progress', NOW()),
(3, 3, 7, 'Library', 'How to access library?', 'answered', NOW()),
(4, 4, 8, 'Exam', 'When is midterm exam?', 'pending', NOW()),
(5, 5, 9, 'Result', 'How to check result?', 'answered', NOW());

-- Meetings demo data
INSERT IGNORE INTO meetings (id, student_id, counselor_id, requested_date, status, created_at)
VALUES
(1, 1, 6, '2026-08-25 10:00:00', 'pending', NOW()),
(2, 2, 6, '2026-08-26 11:00:00', 'approved', NOW()),
(3, 3, 7, '2026-08-27 12:00:00', 'rejected', NOW()),
(4, 4, 8, '2026-08-28 14:00:00', 'pending', NOW()),
(5, 5, 9, '2026-08-29 15:00:00', 'approved', NOW());