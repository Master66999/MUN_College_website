<?php
// Single Member Registration Submission Handler - single_member_submit.php

header('Content-Type: application/json');

// Include database connection
require_once 'db_connection.php';

// Get database connection
$pdo = getDbConnection();

// Check if connection was established
if (!$pdo) {
    // Database connection failed
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed. Please try again later.'
    ]);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get form data
        $fullName = trim($_POST['fullName'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $institutionName = trim($_POST['institutionName'] ?? '');
        $yearCourse = trim($_POST['yearCourse'] ?? '');
        $munExperience = trim($_POST['munExperience'] ?? '');
        
        // Server-side validation
        $errors = [];
        
        // Validate required fields
        if (empty($fullName)) $errors[] = 'Full name is required';
        if (empty($email)) $errors[] = 'Email is required';
        if (empty($phone)) $errors[] = 'Phone number is required';
        if (empty($institutionName)) $errors[] = 'Institution name is required';
        if (empty($yearCourse)) $errors[] = 'Year and course are required';
        if (empty($munExperience)) $errors[] = 'MUN experience selection is required';

        // Validate email format and domain
        if (!empty($email)) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email format';
            } else if (!preg_match('/@pcu\.edu\.in$/', strtolower($email))) {
                $errors[] = 'Email must be from PCU domain (@pcu.edu.in)';
            }
        }
        
        // Validate phone number (10 digits)
        if (!empty($phone) && (!ctype_digit($phone) || strlen($phone) != 10)) {
            $errors[] = 'Phone number must be 10 digits';
        }
        
        // Validate MUN experience
        $validExperience = ['Yes', 'No'];
        if (!in_array($munExperience, $validExperience)) {
            $errors[] = 'Invalid MUN experience selection';
        }
        
        // Return validation errors
        if (!empty($errors)) {
            echo json_encode([
                'status' => 'error',
                'message' => implode(', ', $errors)
            ]);
            exit;
        }
        
        // Start transaction
        $pdo->beginTransaction();
        
        // Insert member information
        $stmt = $pdo->prepare("
            INSERT INTO single_members (
                full_name, email, phone, institution_name, year_course, mun_experience
            ) VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $fullName, $email, $phone, $institutionName, $yearCourse, $munExperience
        ]);
        
        $memberId = $pdo->lastInsertId();
        
        // Commit transaction
        $pdo->commit();
        
        // Send confirmation email to the registered member
        $confirmationEmailSent = sendSingleMemberConfirmationEmail($email, $fullName, $memberId);
        
        // Return success response
        echo json_encode([
            'status' => 'success',
            'message' => 'Individual registration completed successfully!' . ($confirmationEmailSent ? ' A confirmation email has been sent to ' . $email : ' Email sending is pending.')
        ]);
        
    } catch(Exception $e) {
        // Rollback transaction on error
        if ($pdo->inTransaction()) {
            $pdo->rollback();
        }
        
        // Log error (in production, log to file)
        error_log("Single member registration error: " . $e->getMessage());
        
        echo json_encode([
            'status' => 'error',
            'message' => 'Individual registration failed. Please try again.'
        ]);
    }
} else {
    // Not a POST request
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
}

// Function to send single member registration confirmation email
function sendSingleMemberConfirmationEmail($email, $fullName, $memberId) {
    // Include email configuration
    require_once 'email_config.php';
    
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
            .highlight { color: #D4AF37; font-weight: bold; }
            .details-box { background: #f8f9fa; padding: 20px; border-left: 4px solid #D4AF37; margin: 20px 0; }
            .button { display: inline-block; padding: 12px 25px; background: #D4AF37; color: #0a0a0a; text-decoration: none; border-radius: 5px; font-weight: bold; margin: 10px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>🏆 INDIVIDUAL REGISTRATION SUCCESSFUL</h1>
                <p style='font-size: 18px; margin: 10px 0 0 0;'>MUN 2026 Confirmation</p>
            </div>
            <div class='content'>
                <h2 style='color: #0a0a0a;'>🎉 Registration Confirmed!</h2>
                
                <p>Dear <span class='highlight'>$fullName</span>,</p>
                
                <p>Congratulations! You have been successfully registered as an individual delegate for the <strong>Intercollege Model United Nations 2026</strong>. We're excited to have you participate in this prestigious event.</p>
                
                <div class='details-box'>
                    <h3 style='color: #D4AF37; margin-top: 0;'>📋 Registration Details</h3>
                    <ul>
                        <li><strong>Member ID:</strong> <span class='highlight'>$memberId</span></li>
                        <li><strong>Name:</strong> <span class='highlight'>$fullName</span></li>
                        <li><strong>Email:</strong> <span class='highlight'>$email</span></li>
                        <li><strong>Institution:</strong> <span class='highlight'>$institutionName</span></li>
                        <li><strong>Event Dates:</strong> March 15-17, 2026</li>
                        <li><strong>Venue:</strong> International Convention Center, Mumbai</li>
                        <li><strong>Registration Status:</strong> <span style='color: #28a745; font-weight: bold;'>CONFIRMED</span></li>
                    </ul>
                </div>
                
                <h3 style='color: #0a0a0a;'>🚀 Next Steps</h3>
                <ol>
                    <li><strong>Save Your Member ID:</strong> Keep <span class='highlight'>$memberId</span> for all future communications</li>
                    <li><strong>Monitor Your Email:</strong> Watch for important updates and schedule information</li>
                    <li><strong>Prepare Materials:</strong> Review MUN rules and prepare opening statements</li>
                    <li><strong>Stay Connected:</strong> Join our delegate group for updates and networking</li>
                </ol>
                
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='#' class='button'>View Registration Details</a>
                </div>
                
                <p style='background: #e7f3ff; padding: 15px; border-radius: 5px; border-left: 4px solid #007bff;'>
                    <strong>Need Help?</strong> Contact our support team at <a href='mailto:mun2026@organization.org' style='color: #007bff;'>mun2026@organization.org</a> or call +91 98765 43210
                </p>
                
                <p>We look forward to welcoming you to this transformative diplomatic experience!</p>
                
                <p>Best regards,<br>
                <strong style='color: #D4AF37;'>MUN 2026 Organizing Committee</strong></p>
            </div>
            <div class='footer'>
                <p>&copy; 2026 Intercollege Model United Nations. All Rights Reserved.</p>
                <p style='font-size: 12px; margin-top: 10px;'>This is an automated message. Please do not reply to this email.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Send email to the registered member using the configured email function
    $result = sendMUNEmail([$email], "MUN 2026 Individual Registration Confirmation - $fullName", $message, $fullName);
    
    return $result;
}
?>