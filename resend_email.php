<?php
// Resend Confirmation Email based on team_id
header('Content-Type: application/json');

require_once 'db_connection.php';
require_once 'email_config.php';

// Include email functions from submit.php
// We need to include submit.php but prevent its execution code from running
if (!function_exists('sendPaymentConfirmationEmails') || !function_exists('sendConfirmationEmails')) {
    // Save original REQUEST_METHOD
    $originalMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    // Temporarily change to GET to prevent submit.php execution
    $_SERVER['REQUEST_METHOD'] = 'GET';
    // Include submit.php to get function definitions
    ob_start();
    include 'submit.php';
    ob_end_clean();
    // Restore original method
    $_SERVER['REQUEST_METHOD'] = $originalMethod;
}

// Get team ID from request
$teamId = $_POST['team_id'] ?? $_GET['team_id'] ?? '';

if (empty($teamId) || !is_numeric($teamId)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid team ID'
    ]);
    exit;
}

// Get database connection
$pdo = getDbConnection();

if (!$pdo) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database connection failed'
    ]);
    exit;
}

try {
    // Fetch team information and emails from database
    $stmt = $pdo->prepare("
        SELECT t.team_name, t.college_email, t.payment_mode, t.transaction_id
        FROM teams t
        WHERE t.team_id = ?
    ");
    $stmt->execute([$teamId]);
    $teamInfo = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$teamInfo) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Team not found'
        ]);
        exit;
    }
    
    // Fetch all participant emails from database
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
    
    // Remove duplicates and empty values
    $participantEmails = array_unique(array_filter($participantEmails));
    $collegeEmail = trim($teamInfo['college_email']);
    $teamName = $teamInfo['team_name'];
    
    if (empty($participantEmails) && empty($collegeEmail)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'No email addresses found for this team'
        ]);
        exit;
    }
    
    // Verify payment status
    $paymentVerification = verifyPayment(
        $teamInfo['payment_mode'], 
        $teamInfo['transaction_id'], 
        2000
    );
    
    // Send appropriate email based on payment status
    if ($paymentVerification['verified']) {
        $paymentDetails = [
            'payment_mode' => $teamInfo['payment_mode'],
            'transaction_id' => $teamInfo['transaction_id'],
            'amount' => 2000,
            'status' => $paymentVerification['status'],
            'reference_number' => $paymentVerification['reference_number'] ?? null,
            'payment_date' => $paymentVerification['payment_date'] ?? date('Y-m-d H:i:s')
        ];
        
        $result = sendPaymentConfirmationEmails(
            $participantEmails,
            $collegeEmail,
            $teamName,
            $teamId,
            $paymentDetails
        );
    } else {
        $result = sendConfirmationEmails(
            $participantEmails,
            $collegeEmail,
            $teamName,
            $teamId
        );
    }
    
    if ($result) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Confirmation email has been resent successfully to all registered email addresses.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to send email. Please try again later.'
        ]);
    }
    
} catch (Exception $e) {
    error_log("Error resending email: " . $e->getMessage());
    echo json_encode([
        'status' => 'error',
        'message' => 'An error occurred while resending the email.'
    ]);
}

// Include verifyPayment function if not already included
if (!function_exists('verifyPayment')) {
    function verifyPayment($paymentMode, $transactionId, $amount = 2000) {
        $verificationResult = [
            'status' => 'pending',
            'verified' => false,
            'message' => 'Payment verification in progress...'
        ];
        
        if (empty($paymentMode) || empty($transactionId)) {
            $verificationResult['status'] = 'failed';
            $verificationResult['message'] = 'Missing payment information';
            return $verificationResult;
        }
        
        // Simulate payment verification
        $verificationResult['status'] = 'completed';
        $verificationResult['verified'] = true;
        $verificationResult['message'] = 'Payment verified successfully';
        $verificationResult['payment_date'] = date('Y-m-d H:i:s');
        $verificationResult['reference_number'] = 'REF_' . strtoupper(substr(md5($transactionId), 0, 10));
        
        return $verificationResult;
    }
}
?>

