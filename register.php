<?php
// MUN Registration Form Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - MUN 2026</title>
    <link rel="stylesheet" href="style2.css">
    <link rel="stylesheet" href="navbar.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Ensure background image loads correctly */
        body {
         
            background-size: cover !important;
            background-position: center !important;
            background-attachment: fixed !important;
            background-repeat: no-repeat !important;
            padding-top: 120px; /* Account for floating navbar height */
        }
        
        /* Ensure navbar doesn't conflict with form */
        .floating-navbar {
            z-index: 1000 !important;
        }
        
        .registration-form-section {
            position: relative;
            z-index: 1;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
     <?php include 'navbar.php'; ?>


    <!-- Global Loader -->
    <div class="loader">
        PCU MUN...
    </div>

    <!-- Registration Form -->
    <section class="registration-form-section">
        <div class="container">
            <div class="form-header">
                <h1>Team Registration</h1>
                <p>Complete all fields to register your team for MUN 2026</p>
                <div class="team-size-indicator">
                    <span>Team Size: <strong>4 Participants Required</strong></span>
                </div>
            </div>

            <form id="registrationForm" class="registration-form">
                <!-- Team Information Section -->
                <div class="form-section">
                    <h2> Team Information</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="teamName">Team Name *</label>
                            <input type="text" id="teamName" name="teamName" required>
                            <span class="error-message"></span>
                        </div>
                        <div class="form-group">
                            <label for="collegeName">College Name *</label>
                            <input type="text" id="collegeName" name="collegeName" required>
                            <span class="error-message"></span>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">City *</label>
                            <input type="text" id="city" name="city" required>
                            <span class="error-message"></span>
                        </div>
                        <div class="form-group">
                            <label for="collegeEmail">College Email *</label>
                            <input type="email" id="collegeEmail" name="collegeEmail" required>
                            <span class="error-message"></span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="contactPhone">Contact Phone Number *</label>
                        <input type="tel" id="contactPhone" name="contactPhone" maxlength="10" required>
                        <span class="error-message"></span>
                    </div>
                </div>

                <!-- Participant Details Section -->
                <div class="form-section">
                    <h2> Participant Details <span>(All 4 Required)</span></h2>
                    
                    <!-- Participant 1 -->
                    <div class="participant-card">
                        <h3>Participant 1 (Team Leader)</h3>
                        <p style="color: #D4AF37; font-size: 0.9em; margin-bottom: 15px;"><em>The confirmation email will be sent to this email address and all other participants.</em></p>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Full Name *</label>
                                <input type="text" name="participant1Name" required>
                                <span class="error-message"></span>
                            </div>
                            <div class="form-group">
                                <label>Email ID *</label>
                                <input type="email" name="participant1Email" required>
                                <span class="error-message"></span>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Phone Number *</label>
                                <input type="tel" name="participant1Phone" maxlength="10" required>
                                <span class="error-message"></span>
                            </div>
                            <div class="form-group">
                                <label>Year & Course *</label>
                                <input type="text" name="participant1Course" placeholder="e.g., 2nd Year B.Com" required>
                                <span class="error-message"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>MUN Experience *</label>
                            <select name="participant1Experience" required>
                                <option value="">Select Experience</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <span class="error-message"></span>
                        </div>
                    </div>

                    <!-- Participant 2 -->
                    <div class="participant-card">
                        <h3>Participant 2</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Full Name *</label>
                                <input type="text" name="participant2Name" required>
                                <span class="error-message"></span>
                            </div>
                            <div class="form-group">
                                <label>Email ID *</label>
                                <input type="email" name="participant2Email" required>
                                <span class="error-message"></span>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Phone Number *</label>
                                <input type="tel" name="participant2Phone" maxlength="10" required>
                                <span class="error-message"></span>
                            </div>
                            <div class="form-group">
                                <label>Year & Course *</label>
                                <input type="text" name="participant2Course" placeholder="e.g., 3rd Year B.Tech" required>
                                <span class="error-message"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>MUN Experience *</label>
                            <select name="participant2Experience" required>
                                <option value="">Select Experience</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <span class="error-message"></span>
                        </div>
                    </div>

                    <!-- Participant 3 -->
                    <div class="participant-card">
                        <h3>Participant 3</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Full Name *</label>
                                <input type="text" name="participant3Name" required>
                                <span class="error-message"></span>
                            </div>
                            <div class="form-group">
                                <label>Email ID *</label>
                                <input type="email" name="participant3Email" required>
                                <span class="error-message"></span>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Phone Number *</label>
                                <input type="tel" name="participant3Phone" maxlength="10" required>
                                <span class="error-message"></span>
                            </div>
                            <div class="form-group">
                                <label>Year & Course *</label>
                                <input type="text" name="participant3Course" placeholder="e.g., 1st Year BA" required>
                                <span class="error-message"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>MUN Experience *</label>
                            <select name="participant3Experience" required>
                                <option value="">Select Experience</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <span class="error-message"></span>
                        </div>
                    </div>

                    <!-- Participant 4 -->
                    <div class="participant-card">
                        <h3>Participant 4</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Full Name *</label>
                                <input type="text" name="participant4Name" required>
                                <span class="error-message"></span>
                            </div>
                            <div class="form-group">
                                <label>Email ID *</label>
                                <input type="email" name="participant4Email" required>
                                <span class="error-message"></span>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Phone Number *</label>
                                <input type="tel" name="participant4Phone" maxlength="10" required>
                                <span class="error-message"></span>
                            </div>
                            <div class="form-group">
                                <label>Year & Course *</label>
                                <input type="text" name="participant4Course" placeholder="e.g., 4th Year LLB" required>
                                <span class="error-message"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>MUN Experience *</label>
                            <select name="participant4Experience" required>
                                <option value="">Select Experience</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <span class="error-message"></span>
                        </div>
                    </div>
                </div>


                <!-- Payment Section -->
                <div class="form-section">
                    <h2> Registration Fee</h2>
                    <div class="fee-display">
                        <h3>Registration Fee: ₹200 per team</h3>
                        <p>Payment must be completed to confirm registration</p>
                    </div>
                    

                   
                    
                    <div class="form-group">
                        <label>Payment Mode *</label>
                        <div class="payment-options">
                            <button type="button" id="qrCodeBtn" class="payment-btn" onclick="selectPaymentMethod('QR Code')">
                                <span>QR Code Payment</span>
                            </button>
                        </div>
                        <span class="error-message"></span>
                    </div>
                    
                    <div id="qrCodeDisplay" style="text-align: center; margin: 20px 0; display: none;">
                        <img id="qrImage" src="./Qrcode.jpeg" alt="QR Code for Payment" style="max-width: 250px; max-height: 250px; display: block; margin: 0 auto; border: 5px solid white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
                        <p style="color: var(--luxury-gold); margin-top: 10px; font-weight: 500;">Scan this QR code with any UPI app to pay ₹200</p>
                        <input type="hidden" name="paymentMode" id="selectedPaymentMode" value="">
                    </div>
                    
                    <div class="form-group">
                        <label for="transactionId">Transaction ID *</label>
                        <input type="text" id="transactionId" name="transactionId" minlength="8" required>
                        <span class="error-message"></span>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="form-actions">
                    <button type="submit" id="submitBtn" class="submit-button" disabled>
                        <span class="btn-text">Complete Registration</span>
                        <span class="btn-loader"></span>
                    </button>
                    
                </div>
            </form>
        </div>
    </section>

    <!-- Success Modal -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <div class="success-animation">
                <div class="checkmark-circle">
                    <div class="checkmark"></div>
                </div>
            </div>
            <h2>Registration Successful!</h2>
            <p>Your team has been registered for MUN 2026. A confirmation email has been sent to all registered participants and the college contact email.</p>
            <p>Please check your inbox (and spam folder) for the confirmation email with your registration details.</p>

            <button class="modal-close-btn" onclick="closeModal()">Back to Home</button>
        </div>
    </div>

    <script src="cookie_utils.js"></script>
    <script src="script.js"></script>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>MUN 2026</h3>
                    <p>Intercollege Modern United Nations - Where Future Leaders Shape Tomorrow's World</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php#home">Home</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="index.php#committees">Committees</a></li>
                        <li><a href="register.php">Register</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Resources</h4>
                    <ul>
                        <li><a href="index.php#committee-carousel">Our Team</a></li>
                        <li><a href="index.php#sponsors">Sponsors</a></li>
                        <li><a href="contact.php">Contact</a></li>
                        <li><a href="register.php">Registration</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <ul>
                        <li><i class="fas fa-envelope"></i> mun2026@organization.org</li>
                        <li><i class="fas fa-phone"></i> +91 98765 43210</li>
                        <li><i class="fas fa-map-marker-alt"></i> Mumbai, Maharashtra</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 Intercollege Modern United Nations. All Rights Reserved.</p>
                <p class="footer-credits">Designed with <i class="fas fa-heart"></i> for Future Leaders</p>
            </div>
        </div>
    </footer>

    <script src="navbar.js"></script>
</body>
</html>