<?php
// Test email functionality for MUN Registration System

require_once 'email_config.php';

echo "<h2>MUN Registration Email Test</h2>";

// Test basic email configuration
echo "<h3>Testing Email Configuration...</h3>";
echo "SMTP Host: " . EmailConfig::$smtp_host . "<br>";
echo "SMTP Port: " . EmailConfig::$smtp_port . "<br>";
echo "Sender Email: " . EmailConfig::$sender_email . "<br>";
echo "Enable Emails: " . (EmailConfig::$enable_emails ? 'true' : 'false') . "<br>";
echo "Test Mode: " . (EmailConfig::$test_mode ? 'true' : 'false') . "<br>";

// Test sending an email
echo "<h3>Sending Test Email...</h3>";

$test_recipients = ['test@example.com']; // Replace with actual test email
if (EmailConfig::$test_mode) {
    $test_recipients = [EmailConfig::$test_email];
}

$subject = "MUN Registration Test Email";
$message = "
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%); color: #D4AF37; padding: 30px; text-align: center; }
        .content { background: #ffffff; padding: 30px; border: 1px solid #eee; }
        .footer { background: #333; color: white; padding: 20px; text-align: center; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h1>🏆 MODEL UNITED NATIONS 2026</h1>
            <p style='font-size: 18px; margin: 10px 0 0 0;'>Email Configuration Test</p>
        </div>
        <div class='content'>
            <h2>Email Test Successful!</h2>
            <p>This is a test email from the MUN Registration System.</p>
            <p>If you received this email, the email configuration is working correctly.</p>
            <p>Timestamp: " . date('Y-m-d H:i:s') . "</p>
        </div>
        <div class='footer'>
            <p>&copy; 2026 Intercollege Model United Nations. All Rights Reserved.</p>
        </div>
    </div>
</body>
</html>
";

$teamName = "Test Team";

$result = sendMUNEmail($test_recipients, $subject, $message, $teamName);

if ($result) {
    echo "<p style='color: green; font-weight: bold;'>✅ Email sent successfully!</p>";
} else {
    echo "<p style='color: red; font-weight: bold;'>❌ Failed to send email.</p>";
    echo "<p>Check error logs for more information.</p>";
}

echo "<h3>Test Complete</h3>";
echo "<p><a href='index.php'>Back to Registration</a></p>";
?>