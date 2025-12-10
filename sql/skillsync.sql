-- SkillSync Database Structure
-- Database untuk Platform Kolaborasi Proyek Mahasiswa

-- Create Database
CREATE DATABASE skillsync;
USE skillsync;

-- ============================================
-- 1. TABEL USERS (Registrasi & Autentikasi)
-- ============================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('mahasiswa', 'admin') DEFAULT 'mahasiswa',
    faculty VARCHAR(100),
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_status (status)
);

-- ============================================
-- 2. TABEL USER PROFILES (Manajemen Profil)
-- ============================================
CREATE TABLE user_profiles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    profile_photo VARCHAR(255),
    bio TEXT,
    phone VARCHAR(15),
    address TEXT,
    city VARCHAR(100),
    date_of_birth DATE,
    gender ENUM('male', 'female', 'other'),
    availability_status ENUM('available', 'busy', 'unavailable') DEFAULT 'available',
    availability_hours INT COMMENT 'Jam kerja per minggu',
    academic_year INT,
    gpa DECIMAL(3,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user (user_id)
);

-- ============================================
-- 3. TABEL SKILLS (Keahlian/Keterampilan)
-- ============================================
CREATE TABLE skills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    skill_name VARCHAR(100) NOT NULL,
    proficiency_level ENUM('beginner', 'intermediate', 'advanced', 'expert') DEFAULT 'beginner',
    years_of_experience DECIMAL(3,1),
    verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_skill_name (skill_name)
);

-- ============================================
-- 4. TABEL INTERESTS (Minat Proyek)
-- ============================================
CREATE TABLE interests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    interest_name VARCHAR(100) NOT NULL,
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
);

-- ============================================
-- 5. TABEL TEAMS (Tim Proyek)
-- ============================================
CREATE TABLE teams (
    id INT PRIMARY KEY AUTO_INCREMENT,
    team_name VARCHAR(150) NOT NULL,
    team_leader_id INT NOT NULL,
    project_id INT,
    description TEXT,
    max_members INT DEFAULT 5,
    current_members INT DEFAULT 1,
    status ENUM('forming', 'active', 'completed', 'cancelled') DEFAULT 'forming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (team_leader_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_leader (team_leader_id)
);

-- ============================================
-- 6. TABEL TEAM MEMBERS (Anggota Tim)
-- ============================================
CREATE TABLE team_members (
    id INT PRIMARY KEY AUTO_INCREMENT,
    team_id INT NOT NULL,
    user_id INT NOT NULL,
    role VARCHAR(50),
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive', 'left') DEFAULT 'active',
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_member (team_id, user_id),
    INDEX idx_user_id (user_id)
);

-- ============================================
-- 7. TABEL TEAM RECOMMENDATIONS (Rekomendasi Tim)
-- ============================================
CREATE TABLE team_recommendations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    recommended_user_id INT NOT NULL,
    team_id INT,
    match_score DECIMAL(5,2) COMMENT 'Persentase kecocokan 0-100',
    matching_criteria JSON COMMENT 'Detail kriteria pencocokan',
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    response_date TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (recommended_user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE SET NULL,
    INDEX idx_user_status (user_id, status),
    INDEX idx_created (created_at)
);

-- ============================================
-- 8. TABEL PROJECTS (Portofolio/Proyek)
-- ============================================
CREATE TABLE projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    team_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    subject VARCHAR(100),
    course_code VARCHAR(20),
    start_date DATE,
    end_date DATE,
    status ENUM('planning', 'in_progress', 'review', 'completed') DEFAULT 'planning',
    progress_percentage INT DEFAULT 0,
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE,
    INDEX idx_status (status)
);

-- ============================================
-- 9. TABEL TASKS (Manajemen Tugas)
-- ============================================
CREATE TABLE tasks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    project_id INT NOT NULL,
    assigned_to INT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    status ENUM('todo', 'in_progress', 'review', 'completed', 'cancelled') DEFAULT 'todo',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    deadline DATE,
    estimated_hours INT,
    actual_hours INT,
    progress_percentage INT DEFAULT 0,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_project (project_id),
    INDEX idx_assigned (assigned_to),
    INDEX idx_status (status)
);

-- ============================================
-- 10. TABEL TASK ATTACHMENTS (File Tugas)
-- ============================================
CREATE TABLE task_attachments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    task_id INT NOT NULL,
    file_name VARCHAR(255),
    file_path VARCHAR(255),
    file_size INT,
    uploaded_by INT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_task (task_id)
);

-- ============================================
-- 11. TABEL CHAT MESSAGES (Chat Internal)
-- ============================================
CREATE TABLE chat_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    team_id INT NOT NULL,
    sender_id INT NOT NULL,
    message TEXT NOT NULL,
    message_type ENUM('text', 'file', 'image') DEFAULT 'text',
    file_path VARCHAR(255),
    is_edited BOOLEAN DEFAULT FALSE,
    edited_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_team (team_id),
    INDEX idx_created (created_at)
);

-- ============================================
-- 12. TABEL CHAT READ STATUS
-- ============================================
CREATE TABLE chat_read_status (
    id INT PRIMARY KEY AUTO_INCREMENT,
    message_id INT NOT NULL,
    user_id INT NOT NULL,
    read_at TIMESTAMP NULL,
    FOREIGN KEY (message_id) REFERENCES chat_messages(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_read (message_id, user_id),
    INDEX idx_user (user_id)
);

-- ============================================
-- 13. TABEL EVALUATIONS (Peer Assessment)
-- ============================================
CREATE TABLE evaluations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    project_id INT NOT NULL,
    evaluator_id INT NOT NULL,
    evaluatee_id INT NOT NULL,
    rating DECIMAL(3,2) COMMENT 'Rating 1-5',
    collaboration_score INT,
    communication_score INT,
    quality_score INT,
    reliability_score INT,
    comments TEXT,
    is_anonymous BOOLEAN DEFAULT FALSE,
    status ENUM('pending', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    submitted_at TIMESTAMP NULL,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (evaluator_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (evaluatee_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_evaluation (project_id, evaluator_id, evaluatee_id),
    INDEX idx_evaluatee (evaluatee_id)
);

-- ============================================
-- 14. TABEL ACTIVITY LOG (Audit Trail)
-- ============================================
CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100),
    description TEXT,
    entity_type VARCHAR(50),
    entity_id INT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_created (created_at)
);

-- ============================================
-- 15. TABEL NOTIFICATIONS
-- ============================================
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    type VARCHAR(50),
    title VARCHAR(200),
    message TEXT,
    related_entity_type VARCHAR(50),
    related_entity_id INT,
    is_read BOOLEAN DEFAULT FALSE,
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_read (user_id, is_read),
    INDEX idx_created (created_at)
);

-- ============================================
-- DATA AWAL (Sample Data)
-- ============================================

-- Insert Admin User
INSERT INTO users (name, email, password, role, faculty, status) VALUES
('Admin SkillSync', 'admin@skillsync.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/KFm', 'admin', 'IT', 'active');

-- Insert Mahasiswa Sample
INSERT INTO users (name, email, password, role, faculty, status) VALUES
('Ahmad Rizki', 'ahmad@student.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/KFm', 'mahasiswa', 'Teknik Informatika', 'active'),
('Sinta Dewi', 'sinta@student.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/KFm', 'mahasiswa', 'Teknik Informatika', 'active'),
('Rafi Pratama', 'rafi@student.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/KFm', 'mahasiswa', 'Teknik Informatika', 'active'),
('Eka Putri', 'eka@student.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/KFm', 'mahasiswa', 'Teknik Informatika', 'active');

-- Insert User Profiles
INSERT INTO user_profiles (user_id, bio, availability_status, availability_hours, academic_year, gpa) VALUES
(2, 'Passionate about web development', 'available', 20, 3, 3.50),
(3, 'UI/UX Designer enthusiast', 'available', 18, 3, 3.65),
(4, 'Backend developer and database expert', 'available', 22, 3, 3.40),
(5, 'Data analyst and problem solver', 'busy', 15, 3, 3.75);

-- Insert Skills
INSERT INTO skills (user_id, skill_name, proficiency_level, years_of_experience) VALUES
(2, 'PHP', 'intermediate', 1.5),
(2, 'JavaScript', 'advanced', 2),
(2, 'HTML/CSS', 'advanced', 2.5),
(3, 'UI Design', 'advanced', 1.5),
(3, 'Figma', 'expert', 2),
(3, 'JavaScript', 'intermediate', 1),
(4, 'MySQL', 'expert', 2.5),
(4, 'PHP', 'advanced', 2),
(4, 'API Development', 'advanced', 1.5),
(5, 'Python', 'advanced', 2),
(5, 'Data Analysis', 'advanced', 1.5),
(5, 'SQL', 'intermediate', 2);

-- Insert Interests
INSERT INTO interests (user_id, interest_name, category) VALUES
(2, 'Web Development', 'technology'),
(2, 'Open Source', 'technology'),
(3, 'Digital Design', 'design'),
(3, 'Mobile App Design', 'design'),
(4, 'Database Design', 'technology'),
(4, 'System Architecture', 'technology'),
(5, 'Data Science', 'technology'),
(5, 'Analytics', 'business');

-- Insert Sample Team
INSERT INTO teams (team_name, team_leader_id, description, max_members, current_members, status) VALUES
('Web App Development Team', 2, 'Tim untuk mengembangkan aplikasi web modern', 5, 3, 'active');

-- Insert Team Members
INSERT INTO team_members (team_id, user_id, role, status) VALUES
(1, 2, 'Team Leader', 'active'),
(1, 3, 'UI/UX Designer', 'active'),
(1, 4, 'Backend Developer', 'active');

-- Insert Sample Project
INSERT INTO projects (team_id, title, description, subject, course_code, start_date, end_date, status, priority) VALUES
(1, 'E-Commerce Platform', 'Membangun platform e-commerce dengan fitur lengkap', 'Web Application Development', 'CS301', '2024-01-15', '2024-03-30', 'in_progress', 'high');

-- Insert Sample Tasks
-- Insert Sample Tasks
INSERT INTO tasks (project_id, assigned_to, title, description, status, priority, deadline, estimated_hours, created_by) VALUES
(1, 4, 'Setup Database Schema', 'Membuat struktur database untuk e-commerce', 'in_progress', 'high', '2024-01-25', 16, 2),
(1, 2, 'Create Frontend Layout', 'Membuat layout halaman utama dengan Figma', 'in_progress', 'high', '2024-01-28', 20, 2),
(1, 3, 'Design UI Components', 'Mendesain semua UI component yang diperlukan', 'in_progress', 'medium', '2024-02-01', 24, 2),
(1, 4, 'Implement API Endpoints', 'Membuat API untuk semua fitur utama', 'todo', 'high', '2024-02-15', 32, 2);

INSERT INTO tasks (project_id, assigned_to, title, description, status, priority, deadline, estimated_hours, created_by) VALUES
(1, 4, 'Setup Database Schema', 'Membuat struktur database untuk e-commerce', 'in_progress', 'high', '2024-01-25', 16, 2),
(1, 2, 'Create Frontend Layout', 'Membuat layout halaman utama dengan Figma', 'in_progress', 'high', '2024-01-28', 20, 2),
(1, 3, 'Design UI Components', 'Mendesain semua UI component yang diperlukan', 'in_progress', 'medium', '2024-02-01', 24, 2),
(1, 4, 'Implement API Endpoints', 'Membuat API untuk semua fitur utama', 'todo', 'high', '2024-02-15', 32, 2);

-- Note: Password untuk semua sample user adalah 'password' (hashed dengan bcrypt)
-- Untuk testing purposes saja

INSERT INTO users (name, email, password, role, faculty, status) VALUES
('Sarah Aulia', 'sarah@example.com', 
'$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/KFm',
'mahasiswa', 'Teknik Informatika', 'active');

SELECT id, email, role, status FROM users;
UPDATE users 
SET password = '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/KFm';
ALTER TABLE users MODIFY password VARCHAR(255);

SELECT u.*, up.bio 
FROM users u 
LEFT JOIN user_profiles up ON u.id = up.user_id 
WHERE u.email='ahmad@student.com';

UPDATE users SET password = '123456' WHERE email = 'ahmad@student.com';
SELECT id, email, password FROM users;

UPDATE users SET password='admin123' WHERE email='admin@skillsync.com';
UPDATE users SET password='sinta123' WHERE email='sinta@student.com';
UPDATE users SET password='rafi123' WHERE email='rafi@student.com';

