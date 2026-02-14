<?php
// contact_handler.php - Backend for contact form processing

// Enable error reporting for development (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set content type to JSON
header('Content-Type: application/json');

// Allow cross-origin requests (for development)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Include database connection
require_once 'db_connection.php';

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed. Please use POST method.'
    ]);
    exit;
}

// Sanitize and validate input data
function sanitizeInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Check if db_connection.php exists and is readable
if (!file_exists('db_connection.php') || !is_readable('db_connection.php')) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database connection file not found. Please contact the administrator.'
    ]);
    exit();
}

// Get form data
$name = isset($_POST['name']) ? sanitizeInput($_POST['name']) : '';
$email = isset($_POST['email']) ? sanitizeInput($_POST['email']) : '';
$subject = isset($_POST['subject']) ? sanitizeInput($_POST['subject']) : '';
$message = isset($_POST['message']) ? sanitizeInput($_POST['message']) : '';

// Validation
$errors = [];

if (empty($name)) {
    $errors[] = 'Name is required';
}

if (empty($email)) {
    $errors[] = 'Email is required';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email format';
}

if (empty($message)) {
    $errors[] = 'Message is required';
}

// If validation fails
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Validation failed',
        'errors' => $errors
    ]);
    exit;
}

// Email configuration
$to = 'mun2026@organization.org'; // Change to your actual email
$from = $email;
$replyTo = $email;

// Email subject
$emailSubject = !empty($subject) ? "MUN Contact Form: " . $subject : "MUN Contact Form Submission";

// Email body
$emailBody = "
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #0a0a0a; color: #FFD700; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 20px; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #0a0a0a; }
        .value { margin-left: 10px; }
        .footer { background: #0a0a0a; color: #888; padding: 15px; text-align: center; font-size: 12px; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h2>New Contact Form Submission - MUN 2026</h2>
        </div>
        <div class='content'>
            <div class='field'>
                <span class='label'>From:</span>
                <span class='value'>" . $name . "</span>
            </div>
            <div class='field'>
                <span class='label'>Email:</span>
                <span class='value'>" . $email . "</span>
            </div>
            <div class='field'>
                <span class='label'>Subject:</span>
                <span class='value'>" . (!empty($subject) ? $subject : 'No subject provided') . "</span>
            </div>
            <div class='field'>
                <span class='label'>Message:</span>
                <div style='margin-top: 10px; padding: 15px; background: white; border-left: 4px solid #FFD700;'>
                    " . nl2br($message) . "
                </div>
            </div>
            <div class='field'>
                <span class='label'>Submitted:</span>
                <span class='value'>" . date('F j, Y \a\t g:i A T') . "</span>
            </div>
        </div>
        <div class='footer'>
            This message was sent from the MUN 2026 contact form
        </div>
    </div>
</body>
</html>
";

// Email headers
$headers = [
    'MIME-Version: 1.0',
    'Content-type: text/html; charset=UTF-8',
    'From: ' . $name . ' <' . $from . '>',
    'Reply-To: ' . $replyTo,
    'X-Mailer: PHP/' . phpversion()
];

// Store message in database
try {
    $pdo = getDbConnection();
    if ($pdo === null) {
        throw new Exception('Could not establish database connection');
    }
    
    // Check if contact_messages table exists
    $tableCheck = $pdo->query("SHOW TABLES LIKE 'contact_messages'");
    if ($tableCheck->rowCount() == 0) {
        // Table doesn't exist, create it
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS contact_messages (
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
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        );
    }
    
    $stmt = $pdo->prepare(
        "INSERT INTO contact_messages (name, email, subject, message, ip_address, user_agent) 
         VALUES (:name, :email, :subject, :message, :ip_address, :user_agent)"
    );
    
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':subject' => $subject,
        ':message' => $message,
        ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
    ]);
    
    $messageId = $pdo->lastInsertId();
    $databaseSaved = true;
} catch (Exception $e) {
    error_log('Database error saving contact message: ' . $e->getMessage());
    $databaseSaved = false;
}

// Send email
$mailSent = mail($to, $emailSubject, $emailBody, implode("\r\n", $headers));

if ($mailSent || $databaseSaved) {
    // Log successful submission (optional)
    $logData = [
        'timestamp' => date('Y-m-d H:i:s'),
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'database_saved' => $databaseSaved,
        'mail_sent' => $mailSent
    ];
    
    // Save to log file (optional)
    file_put_contents('contact_submissions.log', json_encode($logData) . "\n", FILE_APPEND | LOCK_EX);
    
    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Thank you for your message! We\'ll get back to you soon.',
        'data' => [
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message_id' => $messageId ?? null
        ]
    ]);
} else {
    // Both email and database failed
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Sorry, there was an error sending your message. Please try again later.'
    ]);
}
?>