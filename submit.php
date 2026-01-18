<?php
// MUN Registration Submission Handler - submit.php

header('Content-Type: application/json');

// Include database connection
require_once 'db_connection.php';
// Include email configuration
require_once 'email_config.php';
// Include cookie utilities
require_once 'cookie_utils.php';

// Get database connection
$pdo = getDbConnection();

// Check if connection was established
if (!$pdo) {
    // Database connection failed - return simulated success for demo
    echo json_encode([
        'status' => 'success',
        'message' => 'Registration successful (demo mode)',
        'team_id' => 'DEMO_' . time()
    ]);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get form data
        $teamName = trim($_POST['teamName'] ?? '');
        $collegeName = trim($_POST['collegeName'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $collegeEmail = trim($_POST['collegeEmail'] ?? '');
        $contactPhone = trim($_POST['contactPhone'] ?? '');
        

        
        // Payment information
        $paymentMode = trim($_POST['paymentMode'] ?? '');
        $transactionId = trim($_POST['transactionId'] ?? '');
        
        // Server-side validation
        $errors = [];
        
        // Validate required fields
        if (empty($teamName)) $errors[] = 'Team name is required';
        if (empty($collegeName)) $errors[] = 'College name is required';
        if (empty($city)) $errors[] = 'City is required';
        if (empty($collegeEmail)) $errors[] = 'College email is required';
        if (empty($contactPhone)) $errors[] = 'Contact phone is required';

        if (empty($paymentMode)) $errors[] = 'Payment mode is required';
        if (empty($transactionId)) $errors[] = 'Transaction ID is required';
        
        // Validate email format
        if (!empty($collegeEmail) && !filter_var($collegeEmail, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid college email format';
        }
        
        // Validate phone number (10 digits)
        if (!empty($contactPhone) && (!ctype_digit($contactPhone) || strlen($contactPhone) != 10)) {
            $errors[] = 'Contact phone must be 10 digits';
        }
        
        // Validate transaction ID
        if (!empty($transactionId) && strlen($transactionId) < 8) {
            $errors[] = 'Transaction ID must be at least 8 characters';
        }
        
        // Validate participant emails
        for ($i = 1; $i <= 4; $i++) {
            $email = trim($_POST["participant{$i}Email"] ?? '');
            if (empty($email)) {
                $errors[] = "Participant {$i} email is required";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Invalid email format for Participant {$i}";
            }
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
        
        // Insert team information
        $stmt = $pdo->prepare("
            INSERT INTO teams (
                team_name, college_name, city, college_email, contact_phone,
                payment_mode, transaction_id, registration_date
            ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        
        $stmt->execute([
            $teamName, $collegeName, $city, $collegeEmail, $contactPhone,
            $paymentMode, $transactionId
        ]);
        
        $teamId = $pdo->lastInsertId();
        
        // Insert participant details
        for ($i = 1; $i <= 4; $i++) {
            $stmt = $pdo->prepare("
                INSERT INTO participants (
                    team_id, participant_name, email, phone, year_course, mun_experience
                ) VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $teamId,
                trim($_POST["participant{$i}Name"] ?? ''),
                trim($_POST["participant{$i}Email"] ?? ''),
                trim($_POST["participant{$i}Phone"] ?? ''),
                trim($_POST["participant{$i}Course"] ?? ''),
                trim($_POST["participant{$i}Experience"] ?? '')
            ]);
        }
        
        // Commit transaction
        $pdo->commit();
        
        // Fetch emails from database based on team_id (ensures data consistency)
        $emailsData = fetchTeamEmailsFromDatabase($pdo, $teamId);
        $participantEmails = $emailsData['participant_emails'];
        $collegeEmail = $emailsData['college_email'];
        $teamName = $emailsData['team_name'];
        
        // Save team ID to cookie for client-side access
        if (function_exists('saveTeamIdCookiePHP')) {
            saveTeamIdCookiePHP($teamId, 365);
        }
        
        // Log registration activity
        if (function_exists('logActivityCookiePHP')) {
            logActivityCookiePHP('registration', [
                'team_id' => $teamId,
                'team_name' => $teamName
            ]);
        }
        
        // Verify payment before sending confirmation
        $paymentVerification = verifyPayment($paymentMode, $transactionId, 2000);
        
        if ($paymentVerification['verified']) {
            // Payment successful - send payment confirmation emails
            $paymentDetails = [
                'payment_mode' => $paymentMode,
                'transaction_id' => $transactionId,
                'amount' => 2000,
                'status' => $paymentVerification['status'],
                'reference_number' => $paymentVerification['reference_number'] ?? null,
                'payment_date' => $paymentVerification['payment_date'] ?? date('Y-m-d H:i:s')
            ];
            
            $emailSent = sendPaymentConfirmationEmails(
                $participantEmails, 
                $collegeEmail, 
                $teamName, 
                $teamId,
                $paymentDetails
            );
        } else {
            // Payment failed - send registration confirmation only
            $emailSent = sendConfirmationEmails(
                $participantEmails, 
                $collegeEmail, 
                $teamName, 
                $teamId
            );
        }
        
        // Return success response
        echo json_encode([
            'status' => 'success',
            'message' => 'Registration completed successfully!' . ($emailSent ? ' Confirmation email sent.' : ' Email sending pending.'),
            'team_id' => $teamId
        ]);
        
    } catch(Exception $e) {
        // Rollback transaction on error
        if ($pdo->inTransaction()) {
            $pdo->rollback();
        }
        
        // Log error (in production, log to file)
        error_log("Registration error: " . $e->getMessage());
        
        echo json_encode([
            'status' => 'error',
            'message' => 'Registration failed. Please try again.'
        ]);
    }
} else {
    // Not a POST request
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
}

// Function to fetch team emails from database based on team_id
function fetchTeamEmailsFromDatabase($pdo, $teamId) {
    try {
        // Fetch team information
        $stmt = $pdo->prepare("
            SELECT team_name, college_email 
            FROM teams 
            WHERE team_id = ?
        ");
        $stmt->execute([$teamId]);
        $teamInfo = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$teamInfo) {
            throw new Exception("Team not found with ID: $teamId");
        }
        
        // Fetch all participant emails
        $stmt = $pdo->prepare("
            SELECT email 
            FROM participants 
            WHERE team_id = ? 
            ORDER BY participant_id
        ");
        $stmt->execute([$teamId]);
        $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Extract participant emails
        $participantEmails = [];
        foreach ($participants as $participant) {
            if (!empty($participant['email'])) {
                $participantEmails[] = trim($participant['email']);
            }
        }
        
        return [
            'team_name' => $teamInfo['team_name'],
            'college_email' => trim($teamInfo['college_email']),
            'participant_emails' => array_unique(array_filter($participantEmails))
        ];
        
    } catch (PDOException $e) {
        error_log("Error fetching team emails: " . $e->getMessage());
        // Return empty arrays on error
        return [
            'team_name' => '',
            'college_email' => '',
            'participant_emails' => []
        ];
    }
}

// Payment Confirmation and Verification Functions

// Function to verify payment details
function verifyPayment($paymentMode, $transactionId, $amount = 2000) {
    // In production, integrate with actual payment gateway APIs
    // This is a simulation for demonstration
    
    $verificationResult = [
        'status' => 'pending',
        'verified' => false,
        'message' => 'Payment verification in progress...'
    ];
    
    // Basic validation
    if (empty($paymentMode) || empty($transactionId)) {
        $verificationResult['status'] = 'failed';
        $verificationResult['message'] = 'Missing payment information';
        return $verificationResult;
    }
    
    // Simulate payment verification (in real system, call payment gateway API)
    // For demo purposes, we'll assume payment is successful
    // In production, you would integrate with Razorpay, Paytm, Stripe, etc.
    
    $verificationResult['status'] = 'completed';
    $verificationResult['verified'] = true;
    $verificationResult['message'] = 'Payment verified successfully';
    $verificationResult['payment_date'] = date('Y-m-d H:i:s');
    $verificationResult['reference_number'] = 'REF_' . strtoupper(substr(md5($transactionId), 0, 10));
    
    return $verificationResult;
}

// Function to generate payment receipt
function generatePaymentReceipt($teamName, $teamId, $paymentDetails) {
    $receiptHtml = "
    <div style='border: 2px solid #D4AF37; border-radius: 10px; padding: 20px; margin: 20px 0;'>
        <div style='text-align: center; background: #f8f9fa; padding: 15px; border-radius: 5px;'>
            <h3 style='color: #0a0a0a; margin: 0;'>💳 PAYMENT RECEIPT</h3>
        </div>
        
        <div style='margin: 15px 0;'>
            <table style='width: 100%; border-collapse: collapse;'>
                <tr>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd;'><strong>Team Name:</strong></td>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd;'>" . htmlspecialchars($teamName) . "</td>
                </tr>
                <tr>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd;'><strong>Team ID:</strong></td>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd;'>" . htmlspecialchars($teamId) . "</td>
                </tr>
                <tr>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd;'><strong>Amount Paid:</strong></td>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd;'><span style='color: #28a745; font-weight: bold;'>₹2000.00</span></td>
                </tr>
                <tr>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd;'><strong>Payment Mode:</strong></td>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd;'>" . htmlspecialchars($paymentDetails['payment_mode']) . "</td>
                </tr>
                <tr>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd;'><strong>Transaction ID:</strong></td>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd;'>" . htmlspecialchars($paymentDetails['transaction_id']) . "</td>
                </tr>
                <tr>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd;'><strong>Reference Number:</strong></td>
                    <td style='padding: 8px; border-bottom: 1px solid #ddd;'>" . htmlspecialchars($paymentDetails['reference_number'] ?? 'N/A') . "</td>
                </tr>
                <tr>
                    <td style='padding: 8px;'><strong>Payment Date:</strong></td>
                    <td style='padding: 8px;'>" . htmlspecialchars($paymentDetails['payment_date'] ?? date('Y-m-d H:i:s')) . "</td>
                </tr>
            </table>
        </div>
        
        <div style='background: #e8f5e8; padding: 15px; border-radius: 5px; border-left: 4px solid #28a745;'>
            <p style='margin: 0; color: #155724;'><strong>✅ Payment Status:</strong> COMPLETED</p>
            <p style='margin: 5px 0 0 0; font-size: 14px;'>Your payment has been successfully processed and verified.</p>
        </div>
    </div>
    ";
    
    return $receiptHtml;
}

// Enhanced function to send payment confirmation emails
function sendPaymentConfirmationEmails($participantEmails, $collegeEmail, $teamName, $teamId, $paymentDetails) {
    // Create participant list
    $participantList = '';
    foreach($participantEmails as $index => $email) {
        $participantList .= '<li>Participant ' . ($index + 1) . ': ' . htmlspecialchars($email) . '</li>';
    }
    
    // Generate payment receipt
    $paymentReceipt = generatePaymentReceipt($teamName, $teamId, $paymentDetails);
    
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
            .payment-highlight { color: #28a745; font-weight: bold; }
            .details-box { background: #f8f9fa; padding: 20px; border-left: 4px solid #D4AF37; margin: 20px 0; }
            .participant-list { background: #e9ecef; padding: 15px; border-radius: 5px; margin: 20px 0; }
            .button { display: inline-block; padding: 12px 25px; background: #D4AF37; color: #0a0a0a; text-decoration: none; border-radius: 5px; font-weight: bold; margin: 10px 0; }
            .payment-section { border: 2px solid #28a745; border-radius: 10px; padding: 20px; margin: 20px 0; background: #f8fff8; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>🏆 MODEL UNITED NATIONS 2026</h1>
                <p style='font-size: 18px; margin: 10px 0 0 0;'>Payment Confirmation</p>
            </div>
            <div class='content'>
                <h2 style='color: #0a0a0a;'>🎉 Registration & Payment Successful!</h2>
                
                <p>Dear <span class='highlight'>$teamName</span> Team,</p>
                
                <p>Congratulations! Your team registration for <strong>Intercollege Model United Nations 2026</strong> has been confirmed, and your payment has been successfully processed.</p>
                
                <div class='payment-section'>
                    <h3 style='color: #28a745; margin-top: 0;'>💰 Payment Details</h3>
                    <p><strong>Amount Paid:</strong> <span class='payment-highlight'>₹2000.00</span></p>
                    <p><strong>Payment Status:</strong> <span style='color: #28a745; font-weight: bold;'>COMPLETED</span></p>
                    <p><strong>Payment Mode:</strong> " . htmlspecialchars($paymentDetails['payment_mode']) . "</p>
                    <p><strong>Transaction ID:</strong> " . htmlspecialchars($paymentDetails['transaction_id']) . "</p>
                    " . (isset($paymentDetails['reference_number']) ? "<p><strong>Reference Number:</strong> " . htmlspecialchars($paymentDetails['reference_number']) . "</p>" : "") . "
                </div>
                
                <div class='details-box'>
                    <h3 style='color: #D4AF37; margin-top: 0;'>📋 Registration Details</h3>
                    <ul>
                        <li><strong>Team ID:</strong> <span class='highlight'>$teamId</span></li>
                        <li><strong>Event Dates:</strong> March 15-17, 2026</li>
                        <li><strong>Venue:</strong> International Convention Center, Mumbai</li>
                        <li><strong>Registration Status:</strong> <span style='color: #28a745; font-weight: bold;'>CONFIRMED & PAID</span></li>
                    </ul>
                </div>
                
                <div class='participant-list'>
                    <h3 style='color: #0a0a0a; margin-top: 0;'>👥 Registered Participants</h3>
                    <ul style='margin: 0; padding-left: 20px;'>
                        $participantList
                    </ul>
                </div>
                
                <h3 style='color: #0a0a0a;'>🚀 Next Steps</h3>
                <ol>
                    <li><strong>Save Documentation:</strong> Keep this email and payment receipt for your records</li>
                    <li><strong>Monitor Communications:</strong> Watch for important updates and schedule information</li>
                    <li><strong>Prepare Materials:</strong> Review MUN rules and prepare opening statements</li>
                    <li><strong>Team Coordination:</strong> Coordinate with teammates on strategy and research</li>
                </ol>
                
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='#' class='button'>Download Receipt</a>
                    <a href='#' class='button' style='background: #6c757d; margin-left: 10px;'>View Schedule</a>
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
    
    // Combine all emails
    $allEmails = array_merge($participantEmails, [$collegeEmail]);
    $allEmails = array_unique(array_filter($allEmails));
    
    // Send email to all recipients using the configured email function
    $result = sendMUNEmail($allEmails, "MUN 2026 Payment Confirmation - Team: $teamName", $message, $teamName);
    
    return $result;
}

// Original function - kept for backward compatibility
function sendConfirmationEmails($participantEmails, $collegeEmail, $teamName, $teamId) {
    // Create participant list for email content
    $participantList = '';
    foreach($participantEmails as $index => $email) {
        $participantList .= '<li>Participant ' . ($index + 1) . ': ' . htmlspecialchars($email) . '</li>';
    }
    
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
            .participant-list { background: #e9ecef; padding: 15px; border-radius: 5px; }
            .button { display: inline-block; padding: 12px 25px; background: #D4AF37; color: #0a0a0a; text-decoration: none; border-radius: 5px; font-weight: bold; margin: 10px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>🏆 MODEL UNITED NATIONS 2026</h1>
                <p style='font-size: 18px; margin: 10px 0 0 0;'>Registration Confirmation</p>
            </div>
            <div class='content'>
                <h2 style='color: #0a0a0a;'>🎉 Registration Successful!</h2>
                
                <p>Dear <span class='highlight'>$teamName</span> Team,</p>
                
                <p>Congratulations! Your team has been successfully registered for the <strong>Intercollege Model United Nations 2026</strong>. We're excited to have you join this prestigious diplomatic simulation.</p>
                
                <div class='details-box'>
                    <h3 style='color: #D4AF37; margin-top: 0;'>📋 Registration Details</h3>
                    <ul>
                        <li><strong>Team ID:</strong> <span class='highlight'>$teamId</span></li>
                        <li><strong>Event Dates:</strong> March 15-17, 2026</li>
                        <li><strong>Venue:</strong> International Convention Center, Mumbai</li>
                        <li><strong>Registration Status:</strong> <span style='color: #28a745; font-weight: bold;'>CONFIRMED</span></li>
                    </ul>
                </div>
                
                <div class='participant-list'>
                    <h3 style='color: #0a0a0a; margin-top: 0;'>👥 Registered Participants</h3>
                    <ul style='margin: 0; padding-left: 20px;'>
                        $participantList
                    </ul>
                </div>
                
                <h3 style='color: #0a0a0a;'>🚀 Next Steps</h3>
                <ol>
                    <li><strong>Save Your Team ID:</strong> Keep <span class='highlight'>$teamId</span> for all future communications</li>
                    <li><strong>Monitor Your Email:</strong> Watch for important updates and schedule information</li>
                    <li><strong>Prepare Materials:</strong> Review MUN rules and prepare opening statements</li>
                    <li><strong>Team Coordination:</strong> Coordinate with your teammates on strategy</li>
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
    
    // Combine all emails (participants + college email)
    $allEmails = array_merge($participantEmails, [$collegeEmail]);
    $allEmails = array_unique(array_filter($allEmails)); // Remove duplicates and empty values
    
    // Send email to all recipients using the configured email function
    $result = sendMUNEmail($allEmails, "MUN 2026 Registration Confirmation - Team: $teamName", $message, $teamName);
    
    return $result;
}

// Keep the old function for backward compatibility
function sendConfirmationEmail($email, $teamName, $teamId) {
    return sendConfirmationEmails([$email], '', $teamName, $teamId);
}
?>