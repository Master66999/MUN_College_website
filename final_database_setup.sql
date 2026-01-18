-- MUN Registration System - Complete Database Setup
-- Database: mun_registration
-- Connection Config: localhost, root, no password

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
    DECLARE team_id INT;
    
    -- Insert team
    INSERT INTO teams (
        team_name, college_name, city, college_email, contact_phone,
        payment_mode, transaction_id
    ) VALUES (
        p_team_name, p_college_name, p_city, p_college_email, p_contact_phone,
        p_payment_mode, p_transaction_id
    );
    
    SET team_id = LAST_INSERT_ID();
    
    SELECT team_id as new_team_id;
END //
DELIMITER ;

-- Trigger to automatically insert payment record
DELIMITER //
CREATE TRIGGER after_team_insert 
AFTER INSERT ON teams
FOR EACH ROW
BEGIN
    INSERT INTO payments (team_id, amount, payment_mode, transaction_id)
    VALUES (NEW.team_id, 2000.00, NEW.payment_mode, NEW.transaction_id);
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
*/

-- Grant permissions (adjust as needed)
-- Uncomment the line below to grant permissions to the database user
-- GRANT SELECT, INSERT, UPDATE, DELETE ON mun_registration.* TO 'root'@'localhost';
-- FLUSH PRIVILEGES;

-- Instructions for setting up the database:
/*
1. Execute this SQL file using a MySQL client or command line:
   mysql -u root -p < final_database_setup.sql
   
2. Or execute it using phpMyAdmin or similar tool
   
3. Make sure the database configuration in db_connection.php matches:
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'mun_registration');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   
4. After setup, you can run test_database.php to verify the connection
*/