<?php
// Fetch and display team details based on team_id
require_once 'db_connection.php';

// Get team ID from URL parameter
$teamId = $_GET['team_id'] ?? '';

if (empty($teamId) || !is_numeric($teamId)) {
    // Redirect to home page if no team ID provided or invalid
    header("Location: index.php");
    exit;
}

// Get database connection
$pdo = getDbConnection();

if (!$pdo) {
    echo "<h2>Error: Unable to connect to database</h2>";
    exit;
}

try {
    // Fetch team information
    $stmt = $pdo->prepare("
        SELECT t.*, p.participant_name, p.email, p.phone, p.year_course, p.mun_experience
        FROM teams t
        LEFT JOIN participants p ON t.team_id = p.team_id
        WHERE t.team_id = ?
    ");
    
    $stmt->execute([$teamId]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($results)) {
        // Redirect to home page if no team found
        header("Location: index.php");
        exit;
    }
    
    // Extract team info from first row
    $teamInfo = $results[0];
    
    // Collect participants
    $participants = [];
    foreach ($results as $row) {
        if (!empty($row['participant_name'])) {
            $participants[] = [
                'name' => $row['participant_name'],
                'email' => $row['email'],
                'phone' => $row['phone'],
                'course' => $row['year_course'],
                'experience' => $row['mun_experience']
            ];
        }
    }
    
} catch (PDOException $e) {
    // Log error and redirect to home page
    error_log("Error fetching team details: " . $e->getMessage());
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Details - MUN 2026</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, var(--primary-black) 0%, var(--secondary-black) 100%);
            color: var(--white);
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            padding: 20px;
        }
        
        .team-details-container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.05);
            padding: 30px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .team-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--luxury-gold);
        }
        
        .team-header h1 {
            color: var(--luxury-gold);
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .team-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-card {
            background: rgba(255, 255, 255, 0.08);
            padding: 15px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .info-card h3 {
            color: var(--luxury-gold);
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        
        .info-card p {
            margin: 5px 0;
            color: var(--light-gray);
        }
        
        .info-card strong {
            color: var(--white);
        }
        
        .participants-section {
            margin-top: 30px;
        }
        
        .participants-section h2 {
            color: var(--luxury-gold);
            font-size: 1.8rem;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .participants-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .participant-card {
            background: rgba(255, 255, 255, 0.03);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .participant-card h3 {
            color: var(--white);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(212, 175, 55, 0.3);
        }
        
        .participant-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        
        .detail-item {
            margin-bottom: 8px;
        }
        
        .detail-label {
            font-weight: 600;
            color: var(--luxury-gold);
            display: block;
            font-size: 0.9rem;
        }
        
        .detail-value {
            color: var(--light-gray);
            display: block;
            margin-top: 2px;
        }
        
        .back-button {
            display: block;
            width: 200px;
            margin: 30px auto 0;
            padding: 12px 25px;
            background: linear-gradient(90deg, var(--luxury-gold), var(--gold-light));
            color: var(--primary-black);
            text-decoration: none;
            text-align: center;
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
        }
        
        .back-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(212, 175, 55, 0.4);
        }
        
        @media (max-width: 768px) {
            .team-details-container {
                padding: 20px;
            }
            
            .team-header h1 {
                font-size: 2rem;
            }
            
            .participant-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="team-details-container">
        <div class="team-header">
            <h1>Team Registration Details</h1>
            <h2>Team ID: <?php echo htmlspecialchars($teamInfo['team_id']); ?></h2>
        </div>
        
        <div class="team-info-grid">
            <div class="info-card">
                <h3>Team Information</h3>
                <p><strong>Team Name:</strong> <?php echo htmlspecialchars($teamInfo['team_name']); ?></p>
                <p><strong>College:</strong> <?php echo htmlspecialchars($teamInfo['college_name']); ?></p>
                <p><strong>City:</strong> <?php echo htmlspecialchars($teamInfo['city']); ?></p>
            </div>
            
            <div class="info-card">
                <h3>Contact Information</h3>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($teamInfo['college_email']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($teamInfo['contact_phone']); ?></p>
            </div>
            
            <div class="info-card">
                <h3>Payment Details</h3>
                <p><strong>Mode:</strong> <?php echo htmlspecialchars($teamInfo['payment_mode']); ?></p>
                <p><strong>Transaction ID:</strong> <?php echo htmlspecialchars($teamInfo['transaction_id']); ?></p>
            </div>
            
            <div class="info-card">
                <h3>Registration Info</h3>
                <p><strong>Status:</strong> <?php echo htmlspecialchars($teamInfo['registration_status']); ?></p>
                <p><strong>Date:</strong> <?php echo htmlspecialchars($teamInfo['registration_date']); ?></p>
            </div>
        </div>
        
        <div class="participants-section">
            <h2>Team Members</h2>
            <div class="participants-grid">
                <?php if (!empty($participants)): ?>
                    <?php foreach ($participants as $index => $participant): ?>
                        <div class="participant-card">
                            <h3>Participant <?php echo $index + 1; ?> (<?php echo htmlspecialchars($participant['name']); ?>)</h3>
                            <div class="participant-details">
                                <div class="detail-item">
                                    <span class="detail-label">Email:</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($participant['email']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Phone:</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($participant['phone']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Course:</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($participant['course']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">MUN Experience:</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($participant['experience']); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="participant-card">
                        <h3>No Participants Found</h3>
                        <p>No participants are associated with this team.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <button id="resendEmailBtn" class="back-button" style="background: rgba(212, 175, 55, 0.1); border: 2px solid var(--luxury-gold); color: var(--luxury-gold); margin-right: 10px;" onclick="resendConfirmationEmail(<?php echo htmlspecialchars($teamId); ?>)">
                <i class="fas fa-envelope"></i> Resend Confirmation Email
            </button>
            <a href="index.php" class="back-button">Back to Home</a>
        </div>
        
        <div id="emailStatus" style="display: none; text-align: center; margin-top: 20px; padding: 15px; border-radius: 10px;"></div>
    </div>
    
    <script src="cookie_utils.js"></script>
    <script>
        // Save team ID to cookie when viewing team details
        if (typeof saveTeamIdCookie === 'function') {
            const currentTeamId = <?php echo htmlspecialchars($teamId); ?>;
            saveTeamIdCookie(currentTeamId, 365);
        }
        
        function resendConfirmationEmail(teamId) {
            const btn = document.getElementById('resendEmailBtn');
            const statusDiv = document.getElementById('emailStatus');
            const originalText = btn.innerHTML;
            
            // Show loading state
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            statusDiv.style.display = 'none';
            
            // Send request to resend email
            fetch('resend_email.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'team_id=' + encodeURIComponent(teamId)
            })
            .then(response => response.json())
            .then(data => {
                // Show status message
                statusDiv.style.display = 'block';
                
                if (data.status === 'success') {
                    statusDiv.style.background = 'rgba(40, 167, 69, 0.2)';
                    statusDiv.style.border = '2px solid #28a745';
                    statusDiv.style.color = '#28a745';
                    statusDiv.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.message;
                } else {
                    statusDiv.style.background = 'rgba(220, 53, 69, 0.2)';
                    statusDiv.style.border = '2px solid #dc3545';
                    statusDiv.style.color = '#dc3545';
                    statusDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + data.message;
                }
                
                // Reset button
                btn.disabled = false;
                btn.innerHTML = originalText;
                
                // Hide status after 5 seconds
                setTimeout(() => {
                    statusDiv.style.display = 'none';
                }, 5000);
            })
            .catch(error => {
                console.error('Error:', error);
                statusDiv.style.display = 'block';
                statusDiv.style.background = 'rgba(220, 53, 69, 0.2)';
                statusDiv.style.border = '2px solid #dc3545';
                statusDiv.style.color = '#dc3545';
                statusDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> An error occurred. Please try again.';
                
                btn.disabled = false;
                btn.innerHTML = originalText;
            });
        }
    </script>
</body>
</html>