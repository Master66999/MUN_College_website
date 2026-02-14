-- Contact Form Database Setup
-- Creates table for storing contact form submissions

-- Use the existing database
USE mun_registration;

-- Create contact_messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('unread', 'read', 'replied', 'archived') DEFAULT 'unread',
    replied_by INT DEFAULT NULL,
    reply_date TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_submission_date (submission_date),
    INDEX idx_status (status)
);

-- Optional: Create a view for contact message summary
CREATE VIEW contact_messages_summary AS
SELECT 
    message_id,
    name,
    email,
    subject,
    LEFT(message, 100) as message_preview,
    submission_date,
    status
FROM contact_messages
ORDER BY submission_date DESC;

-- Optional: Create stored procedure for inserting contact messages
DELIMITER //
CREATE PROCEDURE InsertContactMessage(
    IN p_name VARCHAR(100),
    IN p_email VARCHAR(150),
    IN p_subject VARCHAR(200),
    IN p_message TEXT,
    IN p_ip_address VARCHAR(45),
    IN p_user_agent TEXT
)
BEGIN
    INSERT INTO contact_messages (
        name, email, subject, message, ip_address, user_agent
    ) VALUES (
        p_name, p_email, p_subject, p_message, p_ip_address, p_user_agent
    );
    
    SELECT LAST_INSERT_ID() as new_message_id;
END //
DELIMITER ;

-- Optional: Create stored procedure for marking messages as read
DELIMITER //
CREATE PROCEDURE MarkContactMessageAsRead(
    IN p_message_id INT
)
BEGIN
    UPDATE contact_messages 
    SET status = 'read' 
    WHERE message_id = p_message_id;
END //
DELIMITER ;

-- Optional: Create stored procedure for getting unread messages count
DELIMITER //
CREATE PROCEDURE GetUnreadMessagesCount()
BEGIN
    SELECT COUNT(*) as unread_count
    FROM contact_messages
    WHERE status = 'unread';
END //
DELIMITER ;

DELIMITER ;