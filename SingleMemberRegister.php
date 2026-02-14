<?php
// Single Member Registration Form Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Single Member Registration - MUN 2026</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="navbar.css">
    <!-- Custom Styling -->
    <style>
        :root {
            --primary-black: #0a0a0a;
            --secondary-black: #1a1a1a;
            --luxury-gold: #D4AF37;
            --gold-light: #FFD700;
            --white: #ffffff;
            --light-gray: #f5f5f5;
            --dark-gray: #333333;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background-image: 
                linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.85)),
                url('./Background_img.png'),
                url('../Background_img.png'),
                url('/Background_img.png'),
                url('./Background_img.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-color: var(--primary-black);
            color: var(--white);
            line-height: 1.6;
            min-height: 100vh;
            padding-top: 20px;
            overflow-x: hidden;
        }

        .form-control, .form-select {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(212, 175, 55, 0.3);
            color: var(--white);
            padding: 0.75rem 1rem;
            border-radius: 8px;
            transition: var(--transition);
        }

        .form-control:focus, .form-select:focus {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: var(--luxury-gold);
            color: var(--white);
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .form-label {
            color: var(--luxury-gold);
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: block;
        }

        .btn-primary {
            background: linear-gradient(90deg, var(--luxury-gold), var(--gold-light));
            border: none;
            color: var(--primary-black);
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: 50px;
            transition: var(--transition);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 30px rgba(212, 175, 55, 0.6);
            color: var(--primary-black);
        }

        .card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: var(--transition);
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: var(--luxury-gold);
            box-shadow: 0 15px 35px rgba(212, 175, 55, 0.3);
        }

        .card-header {
            background: rgba(212, 175, 55, 0.1);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            color: var(--luxury-gold);
            font-weight: 600;
            border-radius: 20px 20px 0 0 !important;
        }

        .registration-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-header h1 {
            font-family: 'Cinzel', serif;
            font-size: 2.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(90deg, var(--white), var(--luxury-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
        }

        .form-header p {
            color: var(--light-gray);
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .pcu-email-note {
            background: rgba(212, 175, 55, 0.1);
            border: 1px solid var(--luxury-gold);
            border-radius: 10px;
            padding: 15px;
            margin: 1rem 0;
            color: var(--luxury-gold);
            font-size: 0.9rem;
        }

        .form-section {
            background: rgba(255, 255, 255, 0.03);
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }

        .form-section h2 {
            color: var(--luxury-gold);
            margin-top: 0;
            margin-bottom: 1.5rem;
            font-family: 'Cinzel', serif;
            font-size: 1.8rem;
        }

        .error-message {
            color: #ff6b6b;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: block;
        }

        .success-message {
            color: #28a745;
            background: rgba(40, 167, 69, 0.1);
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            border-left: 4px solid #28a745;
        }

        .navbar-brand img {
            width: 30px;
            height: 30px;
        }

        /* Footer Styles */
        .footer {
            background: rgba(10, 10, 10, 0.95) !important;
            border-top: 1px solid rgba(212, 175, 55, 0.2);
            margin-top: 50px;
        }

        .footer h5 {
            color: var(--luxury-gold);
            font-family: 'Cinzel', serif;
            margin-bottom: 1rem;
        }

        .footer a {
            transition: var(--transition);
            text-decoration: none;
        }

        .footer a:hover {
            color: var(--luxury-gold) !important;
        }

        .footer .social-links a {
            font-size: 1.2rem;
            transition: var(--transition);
            color: var(--white);
        }

        .footer .social-links a:hover {
            color: var(--luxury-gold) !important;
            transform: translateY(-3px);
        }

        /* Additional responsive improvements */
        @media (max-width: 768px) {
            .form-header h1 {
                font-size: 2rem;
            }
            
            .card {
                margin: 10px;
            }
            
            .footer .row > div {
                text-align: center;
                margin-bottom: 20px;
            }
        }

        /* Loading animation for submit button */
        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
        }

        /* Enhanced form styling */
        .form-control:-webkit-autofill,
        .form-control:-webkit-autofill:hover,
        .form-control:-webkit-autofill:focus {
            -webkit-text-fill-color: white;
            -webkit-box-shadow: 0 0 0px 1000px rgba(255, 255, 255, 0.05) inset;
            transition: background-color 5000s ease-in-out 0s;
        }
        
        /* Loader Styles */
        .loader {
            width: fit-content;
            font-weight: bold;
            font-family: monospace;
            white-space: pre;
            font-size: 30px;
            line-height: 1.2em;
            height: 1.2em;
            overflow: hidden;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 3000;
            color: var(--luxury-gold);
            text-shadow: 0 0 10px rgba(212, 175, 55, 0.5);
            display: none;
        }

        .loader.show {
            display: block;
        }

        .loader:before {
            content:
            "PCU MUN...\A\23DA CU...\A P\235C U...\A P\235C \23A1...\A P\235C \23A1\2385...\A PC\23A1\2385\275F...\A PC\23A1\2385\275F\22CF...\A PCU\2385\275F\22CF\2296..\A PCU MUN\2385\22CF\2296\23B7.\A \235C\23A1\2385\22CF\2296\23B7\2359";
            white-space: pre;
            display: inline-block;
            animation: l39 1s infinite steps(11) alternate;
        }

        @keyframes l39 {
            100% {
                transform: translateY(-100%);
            }
        }
    </style>
</head>
<body>
    <!-- Global Loader -->
    <div class="loader">
        PCU MUN...
    </div>

    <!-- Navigation -->
    <?php include 'navbar.php'; ?>

    <!-- Single Member Registration Form -->
    <div class="container my-5">
        <div class="registration-container">
            <div class="form-header">
                <h1>Individual Registration</h1>
                <p>Complete all fields to register as an individual delegate for MUN 2026</p>
                <div class="pcu-email-note">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Important:</strong> Email address must be from PCU domain (must end with @pcu.edu.in)
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="mb-0">Personal Information</h2>
                </div>
                <div class="card-body">
                    <form id="singleMemberRegistrationForm" class="needs-validation" novalidate>
                        <div class="form-section">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label for="fullName" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="fullName" name="fullName" required>
                                    <div class="invalid-feedback">Please enter your full name</div>
                                </div>
                            </div>
                            
                            <div class="row g-3 mt-3">
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email ID * (Must be @pcu.edu.in)</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                    <div class="invalid-feedback">Please enter a valid PCU email address (ending with @pcu.edu.in)</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" maxlength="10" required>
                                    <div class="invalid-feedback">Please enter a valid 10-digit phone number</div>
                                </div>
                            </div>
                            
                            <div class="row g-3 mt-3">
                                <div class="col-md-6">
                                    <label for="institutionName" class="form-label">Institution Name *</label>
                                    <input type="text" class="form-control" id="institutionName" name="institutionName" value="Pune City University" readonly>
                                    <div class="invalid-feedback">Please enter your institution name</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="yearCourse" class="form-label">Year & Course *</label>
                                    <input type="text" class="form-control" id="yearCourse" name="yearCourse" placeholder="e.g., 2nd Year B.Com" required>
                                    <div class="invalid-feedback">Please enter your year and course</div>
                                </div>
                            </div>
                            
                            <div class="row g-3 mt-3">
                                <div class="col-md-12">
                                    <label for="munExperience" class="form-label">MUN Experience *</label>
                                    <select class="form-select" id="munExperience" name="munExperience" required>
                                        <option value="">Select Experience</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                    <div class="invalid-feedback">Please select your MUN experience</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button class="btn btn-primary" type="submit" id="submitBtn" disabled>
                                <i class="fas fa-paper-plane me-2"></i>Submit Individual Registration
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer bg-dark text-white mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5><img src="./MUN_LOGO-removebg-preview.png" alt="MUN Logo" style="width: 30px; height: 30px;" class="me-2">MUN 2026</h5>
                    <p class="text-muted">Shaping tomorrow's leaders through diplomatic excellence and global dialogue.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php#home" class="text-decoration-none text-muted">Home</a></li>
                        <li><a href="about.php" class="text-decoration-none text-muted">About</a></li>
                        <li><a href="register.php" class="text-decoration-none text-muted">Team Registration</a></li>
                        <li><a href="Clubregister.php" class="text-decoration-none text-muted">Club Registration</a></li>
                        <li><a href="SingleMemberRegister.php" class="text-decoration-none text-muted">Individual Registration</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Contact Info</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-envelope me-2 text-warning"></i> mun2026@organization.org</li>
                        <li><i class="fas fa-phone me-2 text-warning"></i> +91 98765 43210</li>
                        <li><i class="fas fa-map-marker-alt me-2 text-warning"></i> International Convention Center, Mumbai</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p>&copy; 2026 Intercollege Model United Nations. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="social-links">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Font Awesome JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"></script>
    
    <!-- Custom Validation JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('singleMemberRegistrationForm');
            const submitBtn = document.getElementById('submitBtn');
            const emailInput = document.getElementById('email');
            
            // Add event listeners
            form.addEventListener('submit', handleFormSubmit);
            
            // Email validation for PCU domain
            emailInput.addEventListener('input', validateEmailDomain);
            emailInput.addEventListener('blur', validateEmailDomain);
            
            // Initialize form validation
            initializeValidation();
            
            // Set institution name to PCU by default
            document.getElementById('institutionName').value = 'Pune City University';
        });

        // Validate email domain for PCU
        function validateEmailDomain(e) {
            const email = e.target.value.toLowerCase().trim();
            const field = e.target;
            const feedback = field.parentNode.querySelector('.invalid-feedback');
            
            // Clear previous error state
            field.classList.remove('is-invalid');
            if (feedback) {
                feedback.textContent = 'Please enter a valid PCU email address (ending with @pcu.edu.in)';
                feedback.style.display = 'none';
            }
            
            if (email && !email.endsWith('@pcu.edu.in')) {
                field.classList.add('is-invalid');
                if (feedback) {
                    feedback.style.display = 'block';
                }
                validateForm();
                return false;
            }
            
            validateForm();
            return true;
        }

        // Initialize validation for form fields
        function initializeValidation() {
            const form = document.getElementById('singleMemberRegistrationForm');
            const inputs = form.querySelectorAll('input, select');
            inputs.forEach(input => {
                input.addEventListener('blur', validateField);
                input.addEventListener('input', clearFieldError);
            });
        }

        // Validate individual field
        function validateField(e) {
            const field = e.target;
            let isValid = true;
            let errorMessage = '';
            
            // Clear previous error state
            field.classList.remove('is-invalid');
            const feedback = field.parentNode.querySelector('.invalid-feedback');
            if (feedback) {
                feedback.style.display = 'none';
            }
            
            // Perform validation based on field type
            switch(field.name) {
                case 'fullName':
                    if (!field.value.trim()) {
                        isValid = false;
                        errorMessage = 'Full name is required';
                    }
                    break;
                    
                case 'email':
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!field.value.trim()) {
                        isValid = false;
                        errorMessage = 'Email is required';
                    } else if (!emailRegex.test(field.value)) {
                        isValid = false;
                        errorMessage = 'Please enter a valid email address';
                    } else if (!field.value.toLowerCase().endsWith('@pcu.edu.in')) {
                        isValid = false;
                        errorMessage = 'Email must be from PCU domain (@pcu.edu.in)';
                    }
                    break;
                    
                case 'phone':
                    const phoneRegex = /^\d{10}$/;
                    if (!field.value.trim()) {
                        isValid = false;
                        errorMessage = 'Phone number is required';
                    } else if (!phoneRegex.test(field.value)) {
                        isValid = false;
                        errorMessage = 'Phone number must be 10 digits';
                    }
                    break;
                    
                case 'institutionName':
                    if (!field.value.trim()) {
                        isValid = false;
                        errorMessage = 'Institution name is required';
                    }
                    break;
                    
                case 'yearCourse':
                    if (!field.value.trim()) {
                        isValid = false;
                        errorMessage = 'Year and course are required';
                    }
                    break;
                    
                case 'munExperience':
                    if (!field.value) {
                        isValid = false;
                        errorMessage = 'Please select MUN experience';
                    }
                    break;
                    
                default:
                    break;
            }
            
            // Show error if validation failed
            if (!isValid && feedback) {
                field.classList.add('is-invalid');
                feedback.textContent = errorMessage;
                feedback.style.display = 'block';
            }
            
            // Enable/disable submit button based on form validity
            validateForm();
            
            return isValid;
        }

        // Clear field error state
        function clearFieldError(e) {
            const field = e.target;
            field.classList.remove('is-invalid');
            const feedback = field.parentNode.querySelector('.invalid-feedback');
            if (feedback) {
                feedback.style.display = 'none';
            }
            
            // Re-validate form
            validateForm();
        }

        // Validate entire form
        function validateForm() {
            const form = document.getElementById('singleMemberRegistrationForm');
            const inputs = form.querySelectorAll('input[required], select[required]');
            let isFormValid = true;
            
            inputs.forEach(input => {
                if (!validateFieldSilent(input)) {
                    isFormValid = false;
                }
            });
            
            // Additional check for PCU email domain
            const email = document.getElementById('email').value.toLowerCase().trim();
            if (email && !email.endsWith('@pcu.edu.in')) {
                isFormValid = false;
            }
            
            // Enable/disable submit button
            const submitBtn = document.getElementById('submitBtn');
            if (submitBtn) {
                submitBtn.disabled = !isFormValid;
            }
            
            return isFormValid;
        }

        // Validate field without showing error (silent validation)
        function validateFieldSilent(field) {
            let isValid = true;
            
            switch(field.name) {
                case 'fullName':
                case 'institutionName':
                case 'yearCourse':
                    if (!field.value.trim()) isValid = false;
                    break;
                    
                case 'email':
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!field.value.trim() || !emailRegex.test(field.value)) {
                        isValid = false;
                    } else if (!field.value.toLowerCase().endsWith('@pcu.edu.in')) {
                        isValid = false;
                    }
                    break;
                    
                case 'phone':
                    const phoneRegex = /^\d{10}$/;
                    if (!field.value.trim() || !phoneRegex.test(field.value)) {
                        isValid = false;
                    }
                    break;
                    
                case 'munExperience':
                    if (!field.value) isValid = false;
                    break;
                    
                default:
                    break;
            }
            
            return isValid;
        }

        // Handle form submission
        async function handleFormSubmit(e) {
            e.preventDefault();
            
            const form = e.target;
            const submitBtn = document.getElementById('submitBtn');
            const originalButtonText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...';
            
            try {
                // Validate form again before submission
                if (!validateForm()) {
                    throw new Error('Form validation failed');
                }
                
                // Prepare form data
                const formData = new FormData(form);
                
                // Send form data to server
                const response = await fetch('single_member_submit.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.status === 'success') {
                    // Show success message
                    showSuccessMessage(result.message);
                    
                    // Reset form after successful submission
                    setTimeout(() => {
                        form.reset();
                        document.getElementById('institutionName').value = 'Pune City University';
                        
                        // Reset button
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalButtonText;
                    }, 2000);
                } else {
                    // Show error message
                    showErrorMessage(result.message);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalButtonText;
                }
            } catch (error) {
                console.error('Form submission error:', error);
                showErrorMessage('An error occurred while submitting the form. Please try again.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalButtonText;
            }
        }

        // Show success message
        function showSuccessMessage(message) {
            // Remove any existing messages
            const existingMsg = document.querySelector('.alert');
            if (existingMsg) {
                existingMsg.remove();
            }
            
            const successDiv = document.createElement('div');
            successDiv.className = 'alert alert-success alert-dismissible fade show mt-3';
            successDiv.role = 'alert';
            successDiv.innerHTML = `
                <i class="fas fa-check-circle me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            
            const formContainer = document.querySelector('.registration-container');
            formContainer.insertBefore(successDiv, formContainer.firstChild);
            
            // Auto-hide after 5 seconds
            setTimeout(() => {
                if (successDiv) {
                    successDiv.remove();
                }
            }, 5000);
        }

        // Show error message
        function showErrorMessage(message) {
            // Remove any existing messages
            const existingMsg = document.querySelector('.alert');
            if (existingMsg) {
                existingMsg.remove();
            }
            
            const errorDiv = document.createElement('div');
            errorDiv.className = 'alert alert-danger alert-dismissible fade show mt-3';
            errorDiv.role = 'alert';
            errorDiv.innerHTML = `
                <i class="fas fa-exclamation-triangle me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            
            const formContainer = document.querySelector('.registration-container');
            formContainer.insertBefore(errorDiv, formContainer.firstChild);
            
            // Auto-hide after 5 seconds
            setTimeout(() => {
                if (errorDiv) {
                    errorDiv.remove();
                }
            }, 5000);
        }

        // Phone number input validation (numbers only)
        document.addEventListener('input', function(e) {
            if (e.target.matches('input[type="tel"]')) {
                e.target.value = e.target.value.replace(/[^0-9]/g, '');
            }
        });
        
        // Show loader initially and hide after page loads
        document.addEventListener('DOMContentLoaded', function() {
            const loader = document.querySelector('.loader');
            if (loader) {
                loader.classList.add('show');
                
                // Hide loader after page has loaded
                window.addEventListener('load', function() {
                    setTimeout(function() {
                        loader.classList.remove('show');
                    }, 1000); // Hide after 1 second
                });
            }
        });
    </script>
    <script src="navbar.js"></script>
</body>
</html>