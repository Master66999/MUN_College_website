<?php
// Email Configuration File for MUN Registration System
// Save this as email_config.php and include it in submit.php

class EmailConfig {
    // Email Settings
    public static $smtp_host = 'smtp.gmail.com';           // SMTP server
    public static $smtp_port = 587;                   // SMTP port
    public static $smtp_username = 'lawangeatharva@gmail.com';                // SMTP username
    public static $smtp_password = 'bwwa eway pirp cdes';                // SMTP password (App Password for Gmail)
    public static $smtp_encryption = 'tls';           // tls or ssl
    
    // Sender Information
    public static $sender_name = 'MUN 2026 Registration';
    public static $sender_email = 'lawangeatharva@gmail.com';
    public static $reply_to = 'mun2026@organization.org';
    public static $support_phone = '+91 9130050207';
    
    // Email Templates
    public static $registration_subject = 'MUN 2026 Registration Confirmation - Team: ';
    
    // Toggle email sending (set to true in production)
    public static $enable_emails = true; // Change to true to enable actual email sending
    
    // Test mode - sends all emails to this address instead
    public static $test_mode = false;
    public static $test_email = 'test@example.com';
}

// Enhanced Email Sending Function with XAMPP compatibility
function sendMUNEmail($recipients, $subject, $message, $teamName = '') {
    if (!is_array($recipients)) {
        $recipients = [$recipients];
    }
    
    // Remove empty emails and duplicates
    $recipients = array_unique(array_filter($recipients));
    
    if (empty($recipients)) {
        return false;
    }
    
    $sentCount = 0;
    
    foreach ($recipients as $email) {
        // Use test email if in test mode
        $sendTo = EmailConfig::$test_mode ? EmailConfig::$test_email : $email;
        
        if (EmailConfig::$enable_emails) {
            $fullSubject = $subject; // Use the subject passed in instead of regenerating
            
            // Enhanced headers for better deliverability
            $headers = [
                'MIME-Version: 1.0',
                'Content-type: text/html; charset=UTF-8',
                'From: "' . EmailConfig::$sender_name . '" <' . EmailConfig::$sender_email . '>',
                'Reply-To: ' . EmailConfig::$reply_to,
                'Return-Path: ' . EmailConfig::$sender_email,
                'X-Mailer: PHP/' . phpversion(),
                'X-Priority: 3',
                'X-MSMail-Priority: Normal',
                'X-MimeOLE: Produced By MUN Registration System'
            ];
            
            // Try sending email using mail() function
            $mail_result = @mail($sendTo, $fullSubject, $message, implode("\r\n", $headers));
            
            if ($mail_result) {
                $sentCount++;
                error_log("Email sent successfully to: $sendTo");
            } else {
                // If mail() fails, try an alternative approach
                $error_msg = error_get_last();
                error_log("Failed to send email via mail() to: $sendTo - Error: " . ($error_msg['message'] ?? 'Unknown error'));
                
                // Alternative: Use PHPMailer if available or try direct SMTP
                $alt_result = sendEmailWithAlternativeMethod($sendTo, $fullSubject, $message);
                if ($alt_result) {
                    $sentCount++;
                    error_log("Email sent successfully via alternative method to: $sendTo");
                }
            }
        } else {
            // Demo mode - just log
            error_log("EMAIL DEMO: Would send to $sendTo");
            $sentCount++; // Count as "sent" for demo purposes
        }
    }
    
    return $sentCount > 0;
}

// Alternative email sending method for XAMPP compatibility
function sendEmailWithAlternativeMethod($to, $subject, $message) {
    // For now, use sendmail method directly
    // PHPMailer would be used if installed
    return sendEmailWithSendmail($to, $subject, $message);
}

// Function to send email using sendmail (XAMPP compatible)
function sendEmailWithSendmail($to, $subject, $message) {
    $from_email = EmailConfig::$sender_email;
    $from_name = EmailConfig::$sender_name;
    $reply_to = EmailConfig::$reply_to;
    
    // Prepare the email content
    $email_content = "To: $to\r\n";
    $email_content .= "Subject: $subject\r\n";
    $email_content .= "MIME-Version: 1.0\r\n";
    $email_content .= "Content-type: text/html; charset=UTF-8\r\n";
    $email_content .= "From: \"$from_name\" <$from_email>\r\n";
    $email_content .= "Reply-To: $reply_to\r\n";
    $email_content .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $email_content .= "\r\n"; // End of headers
    $email_content .= $message;
    
    // Try to use sendmail directly
    $temp_file = tempnam(sys_get_temp_dir(), 'email_');
    file_put_contents($temp_file, $email_content);
    
    $cmd = "sendmail '$to' < '$temp_file' 2>&1";
    $output = [];
    $return_var = 0;
    
    // Execute the command
    exec($cmd, $output, $return_var);
    
    // Clean up
    unlink($temp_file);
    
    // Check if command succeeded
    $success = $return_var === 0;
    
    if (!$success) {
        error_log("Sendmail command failed for $to: " . implode('; ', $output));
    }
    
    return $success;
}



// Quick test function
function testEmailConfiguration() {
    $testRecipients = ['test@example.com'];
    $testSubject = 'MUN Registration Test';
    $testMessage = '<h1>Test Email</h1><p>This is a test email from MUN Registration System.</p>';
    
    return sendMUNEmail($testRecipients, $testSubject, $testMessage, 'TEST');
}

// Usage example:
/*
include 'email_config.php';

$participants = ['participant1@email.com', 'participant2@email.com'];
$collegeEmail = 'college@institution.edu';
$teamName = 'Diplomatic Eagles';
$teamId = 'MUN2026_12345';

// Send confirmation to all
$allRecipients = array_merge($participants, [$collegeEmail]);
$message = generateConfirmationEmail($teamName, $teamId, $participants);

sendMUNEmail($allRecipients, '', $message, $teamName);
*/
?>