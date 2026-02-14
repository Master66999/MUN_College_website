-- MUN Registration System - Consolidated Database Setup
-- Complete database schema with all tables, views, procedures, and triggers

-- Drop database if exists (optional)
DROP DATABASE IF EXISTS mun_registration;

-- Create database
CREATE DATABASE IF NOT EXISTS mun_registration CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use database
USE mun_registration;

-- Teams table
CREATE TABLE IF NOT EXISTS teams (
    team_id INT AUTO_INCREMENT PRIMARY KEY,
    team_name VARCHAR(100) NOT NULL,
    college_name VARCHAR(150) NOT NULL,
    city VARCHAR(100) NOT NULL,
    college_email VARCHAR(150) NOT NULL,
    contact_phone VARCHAR(15) NOT NULL,
    payment_mode VARCHAR(50) NOT NULL,
    transaction_id VARCHAR(100) NOT NULL,
    registration_status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_team_name (team_name),
    INDEX idx_college_email (college_email),
    INDEX idx_registration_date (registration_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Participants table
CREATE TABLE IF NOT EXISTS participants (
    participant_id INT AUTO_INCREMENT PRIMARY KEY,
    team_id INT NOT NULL,
    participant_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    year_course VARCHAR(100) NOT NULL,
    mun_experience ENUM('Yes', 'No') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (team_id) REFERENCES teams(team_id) ON DELETE CASCADE,
    INDEX idx_email (email),
    INDEX idx_team_id (team_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Single members table
CREATE TABLE IF NOT EXISTS single_members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    institution_name VARCHAR(200) NOT NULL,
    year_course VARCHAR(100) NOT NULL,
    mun_experience ENUM('Yes', 'No') NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    registration_status ENUM('pending', 'confirmed', 'rejected') DEFAULT 'pending',
    INDEX idx_email (email),
    INDEX idx_institution (institution_name),
    INDEX idx_registration_date (registration_date)
);

-- Payments table (for payment tracking)
CREATE TABLE IF NOT EXISTS payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    team_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_mode VARCHAR(50) NOT NULL,
    transaction_id VARCHAR(100) NOT NULL UNIQUE,
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (team_id) REFERENCES teams(team_id) ON DELETE CASCADE,
    INDEX idx_transaction_id (transaction_id),
    INDEX idx_payment_status (payment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Committee assignments table
CREATE TABLE IF NOT EXISTS committee_assignments (
    assignment_id INT AUTO_INCREMENT PRIMARY KEY,
    participant_id INT NOT NULL,
    committee_name VARCHAR(100) NOT NULL,
    country_assigned VARCHAR(100) NOT NULL,
    assignment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (participant_id) REFERENCES participants(participant_id) ON DELETE CASCADE,
    INDEX idx_participant_id (participant_id),
    INDEX idx_committee (committee_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Organizing committee members table
CREATE TABLE IF NOT EXISTS organizing_committee (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(15),
    bio TEXT,
    photo_url VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    join_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_position (position),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sponsors table
CREATE TABLE IF NOT EXISTS sponsors (
    sponsor_id INT AUTO_INCREMENT PRIMARY KEY,
    sponsor_name VARCHAR(150) NOT NULL,
    sponsor_type ENUM('Title Sponsor', 'Gold Sponsor', 'Silver Sponsor', 'Bronze Sponsor', 'Media Partner') NOT NULL,
    logo_url VARCHAR(255),
    website_url VARCHAR(255),
    sponsorship_amount DECIMAL(10,2),
    contract_start_date DATE,
    contract_end_date DATE,
    is_active BOOLEAN DEFAULT TRUE,
    INDEX idx_sponsor_type (sponsor_type),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Event schedule table
CREATE TABLE IF NOT EXISTS event_schedule (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    event_title VARCHAR(200) NOT NULL,
    event_description TEXT,
    event_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    venue VARCHAR(200),
    committee_id VARCHAR(100),
    is_public BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_event_date (event_date),
    INDEX idx_committee_id (committee_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Feedback table
CREATE TABLE IF NOT EXISTS feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,
    participant_id INT,
    team_id INT,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    feedback_text TEXT,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (participant_id) REFERENCES participants(participant_id) ON DELETE SET NULL,
    FOREIGN KEY (team_id) REFERENCES teams(team_id) ON DELETE SET NULL,
    INDEX idx_rating (rating),
    INDEX idx_submitted_at (submitted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Session evaluations table
CREATE TABLE IF NOT EXISTS session_evaluations (
    evaluation_id INT AUTO_INCREMENT PRIMARY KEY,
    participant_id INT NOT NULL,
    committee_name VARCHAR(100) NOT NULL,
    session_date DATE NOT NULL,
    participation_score DECIMAL(3,2) CHECK (participation_score >= 0 AND participation_score <= 10),
    resolution_quality DECIMAL(3,2) CHECK (resolution_quality >= 0 AND resolution_quality <= 10),
    diplomatic_skills DECIMAL(3,2) CHECK (diplomatic_skills >= 0 AND diplomatic_skills <= 10),
    evaluator_notes TEXT,
    evaluated_by VARCHAR(100),
    evaluated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (participant_id) REFERENCES participants(participant_id) ON DELETE CASCADE,
    INDEX idx_participant_id (participant_id),
    INDEX idx_committee_name (committee_name),
    INDEX idx_session_date (session_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- View for team registration summary
CREATE VIEW team_registration_summary AS
SELECT 
    t.team_id,
    t.team_name,
    t.college_name,
    t.city,
    t.college_email,
    t.contact_phone,
    t.payment_mode,
    t.transaction_id,
    t.registration_status,
    t.registration_date,
    COUNT(p.participant_id) as participant_count,
    GROUP_CONCAT(p.participant_name SEPARATOR ', ') as participant_names
FROM teams t
LEFT JOIN participants p ON t.team_id = p.team_id
GROUP BY t.team_id;

-- Single member registration summary view
CREATE VIEW single_member_registration_summary AS
SELECT 
    sm.member_id,
    sm.full_name,
    sm.email,
    sm.phone,
    sm.institution_name,
    sm.year_course,
    sm.mun_experience,
    sm.registration_status,
    sm.registration_date
FROM single_members sm;

-- Committee assignments summary view
CREATE VIEW committee_assignments_summary AS
SELECT 
    ca.assignment_id,
    p.participant_name,
    t.team_name,
    ca.committee_name,
    ca.country_assigned,
    ca.assignment_date
FROM committee_assignments ca
JOIN participants p ON ca.participant_id = p.participant_id
JOIN teams t ON p.team_id = t.team_id;

-- Complete event registration summary view
CREATE VIEW complete_registration_summary AS
SELECT 
    'Team Registration' as registration_type,
    t.team_id as id,
    t.team_name as name,
    t.college_name as organization,
    t.college_email as contact_email,
    t.registration_date,
    t.registration_status
FROM teams t
UNION ALL
SELECT 
    'Single Member Registration' as registration_type,
    sm.member_id as id,
    sm.full_name as name,
    sm.institution_name as organization,
    sm.email as contact_email,
    sm.registration_date,
    sm.registration_status
FROM single_members sm;

-- Stored procedure for team registration
DELIMITER //
CREATE PROCEDURE RegisterTeam(
    IN p_team_name VARCHAR(100),
    IN p_college_name VARCHAR(150),
    IN p_city VARCHAR(100),
    IN p_college_email VARCHAR(150),
    IN p_contact_phone VARCHAR(15),
    IN p_payment_mode VARCHAR(50),
    IN p_transaction_id VARCHAR(100)
)
BEGIN
    DECLARE team_id_var INT;
    
    -- Insert team
    INSERT INTO teams (
        team_name, college_name, city, college_email, contact_phone,
        payment_mode, transaction_id
    ) VALUES (
        p_team_name, p_college_name, p_city, p_college_email, p_contact_phone,
        p_payment_mode, p_transaction_id
    );
    
    SET team_id_var = LAST_INSERT_ID();
    
    -- Insert initial payment record
    INSERT INTO payments (team_id, amount, payment_mode, transaction_id, payment_status)
    VALUES (team_id_var, 2000.00, p_payment_mode, p_transaction_id, 'pending');
    
    SELECT team_id_var as new_team_id;
END //

-- Stored procedure for single member registration
CREATE PROCEDURE RegisterSingleMember(
    IN p_full_name VARCHAR(100),
    IN p_email VARCHAR(150),
    IN p_phone VARCHAR(15),
    IN p_institution_name VARCHAR(200),
    IN p_year_course VARCHAR(100),
    IN p_mun_experience ENUM('Yes', 'No')
)
BEGIN
    DECLARE member_id_var INT;
    
    -- Insert member
    INSERT INTO single_members (
        full_name, email, phone, institution_name, year_course, mun_experience
    ) VALUES (
        p_full_name, p_email, p_phone, p_institution_name, p_year_course, p_mun_experience
    );
    
    SET member_id_var = LAST_INSERT_ID();
    
    SELECT member_id_var as new_member_id;
END //

-- Stored procedure for adding participant to team
CREATE PROCEDURE AddParticipantToTeam(
    IN p_team_id INT,
    IN p_participant_name VARCHAR(100),
    IN p_email VARCHAR(150),
    IN p_phone VARCHAR(15),
    IN p_year_course VARCHAR(100),
    IN p_mun_experience ENUM('Yes', 'No')
)
BEGIN
    DECLARE participant_id_var INT;
    
    INSERT INTO participants (
        team_id, participant_name, email, phone, year_course, mun_experience
    ) VALUES (
        p_team_id, p_participant_name, p_email, p_phone, p_year_course, p_mun_experience
    );
    
    SET participant_id_var = LAST_INSERT_ID();
    
    SELECT participant_id_var as new_participant_id;
END //

-- Trigger to update payment status when team registration is confirmed
CREATE TRIGGER after_team_update 
AFTER UPDATE ON teams
FOR EACH ROW
BEGIN
    IF NEW.registration_status = 'confirmed' AND OLD.registration_status != 'confirmed' THEN
        UPDATE payments 
        SET payment_status = 'completed' 
        WHERE team_id = NEW.team_id AND payment_status = 'pending';
    END IF;
END //

DELIMITER ;

-- Sample data for testing (optional)
-- Uncomment the lines below to insert sample data
/*
INSERT INTO teams (team_name, college_name, city, college_email, contact_phone, payment_mode, transaction_id) VALUES
('Diplomatic Eagles', 'St. Xavier\'s College', 'Mumbai', 'contact@stxaviers.edu', '9876543210', 'QR Code', 'TXN123456789'),
('Global Voices', 'Lady Shri Ram College', 'Delhi', 'info@lsr.edu.in', '9876543211', 'QR Code', 'TXN123456790');

INSERT INTO participants (team_id, participant_name, email, phone, year_course, mun_experience) VALUES
(1, 'John Smith', 'john.smith@student.edu', '9876543212', 'Political Science, 3rd Year', 'Yes'),
(1, 'Emily Johnson', 'emily.johnson@student.edu', '9876543213', 'International Relations, 2nd Year', 'No'),
(1, 'Michael Brown', 'michael.brown@student.edu', '9876543214', 'Law, 4th Year', 'Yes'),
(1, 'Sarah Davis', 'sarah.davis@student.edu', '9876543215', 'Economics, 3rd Year', 'Yes'),
(2, 'David Wilson', 'david.wilson@student.edu', '9876543216', 'History, 2nd Year', 'No'),
(2, 'Lisa Anderson', 'lisa.anderson@student.edu', '9876543217', 'Political Science, 3rd Year', 'Yes'),
(2, 'Robert Taylor', 'robert.taylor@student.edu', '9876543218', 'Sociology, 4th Year', 'No'),
(2, 'Jennifer Martinez', 'jennifer.martinez@student.edu', '9876543219', 'Public Policy, 2nd Year', 'Yes');

INSERT INTO single_members (full_name, email, phone, institution_name, year_course, mun_experience) VALUES
('Alex Thompson', 'alex.thompson@uni.edu', '9876543220', 'University of Mumbai', 'Political Science, 4th Year', 'Yes'),
('Sophia Garcia', 'sophia.garcia@uni.edu', '9876543221', 'University of Delhi', 'International Relations, 3rd Year', 'No');

INSERT INTO organizing_committee (full_name, position, email, phone, bio) VALUES
('Dr. Rajesh Kumar', 'Secretary General', 'sg@mun.org', '9876543230', 'PhD in International Relations with 15 years of MUN experience'),
('Priya Sharma', 'Deputy Secretary General', 'dsg@mun.org', '9876543231', 'Masters in Political Science with expertise in diplomatic protocols');

INSERT INTO sponsors (sponsor_name, sponsor_type, website_url, sponsorship_amount) VALUES
('Goldman Sachs', 'Title Sponsor', 'https://www.goldmansachs.com', 50000.00),
('Deloitte', 'Gold Sponsor', 'https://www.deloitte.com', 25000.00);
*/