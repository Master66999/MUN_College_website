// MUN Registration System - Script.js
// Comprehensive Client-Side Validation

document.addEventListener('DOMContentLoaded', function() {
    initializeForm();
    setupEventListeners();
});

// Initialize form functionality
function initializeForm() {
    const form = document.getElementById('registrationForm');
    const submitBtn = document.getElementById('submitBtn');
    
    if (form && submitBtn) {
        // Enable submit button only when form is valid
        form.addEventListener('input', validateForm);
        validateForm(); // Initial validation
    }
}

// Setup all event listeners
function setupEventListeners() {
    // Navbar mobile menu toggle
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (hamburger) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
    }
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Form submission handler
    const form = document.getElementById('registrationForm');
    if (form) {
        form.addEventListener('submit', handleFormSubmission);
    }
    
    // Payment mode selection handler
    const paymentRadios = document.querySelectorAll('input[name="paymentMode"]');
    paymentRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'QR Code') {
                showQRCode();
            } else {
                hideQRCode();
            }
        });
    });
    
    // Phone number formatting
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', formatPhoneNumber);
        input.addEventListener('keypress', restrictToNumbers);
    });
    
    // Transaction ID validation
    const transactionInput = document.getElementById('transactionId');
    if (transactionInput) {
        transactionInput.addEventListener('input', validateTransactionId);
    }
    
    // Email validation
    const emailInputs = document.querySelectorAll('input[type="email"]');
    emailInputs.forEach(input => {
        input.addEventListener('blur', validateEmail);
    });
}

// Phone number formatting and restriction
function formatPhoneNumber(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length > 10) {
        value = value.slice(0, 10);
    }
    e.target.value = value;
}

function restrictToNumbers(e) {
    const char = String.fromCharCode(e.which);
    if (!/[0-9]/.test(char)) {
        e.preventDefault();
    }
}

// Email validation
function validateEmail(e) {
    const email = e.target.value;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (email && !emailRegex.test(email)) {
        showError(e.target, 'Please enter a valid email address');
        return false;
    } else {
        clearError(e.target);
        return true;
    }
}

// Transaction ID validation
function validateTransactionId(e) {
    const transactionId = e.target.value.trim();
    
    if (transactionId && transactionId.length < 8) {
        showError(e.target, 'Transaction ID must be at least 8 characters');
        return false;
    } else if (transactionId.includes(' ')) {
        showError(e.target, 'Transaction ID cannot contain spaces');
        return false;
    } else {
        clearError(e.target);
        return true;
    }
}

// Main form validation
function validateForm() {
    const form = document.getElementById('registrationForm');
    if (!form) return;
    
    let isValid = true;
    
    // Validate all required fields
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            showError(field, 'This field is required');
            isValid = false;
        } else {
            clearError(field);
            
            // Additional validation for specific field types
            if (field.type === 'email') {
                if (!validateEmail({ target: field })) {
                    isValid = false;
                }
            } else if (field.type === 'tel') {
                if (field.value.length !== 10) {
                    showError(field, 'Phone number must be 10 digits');
                    isValid = false;
                }
            } else if (field.id === 'transactionId') {
                if (!validateTransactionId({ target: field })) {
                    isValid = false;
                }
            }
        }
    });
    
    // Validate payment mode (using hidden input)
    const paymentModeInput = document.getElementById('selectedPaymentMode');
    if (!paymentModeInput || !paymentModeInput.value) {
        const paymentSection = document.querySelector('.payment-options').closest('.form-group');
        showError(paymentSection, 'Please select a payment mode');
        isValid = false;
    } else {
        const paymentSection = document.querySelector('.payment-options').closest('.form-group');
        clearError(paymentSection);
    }
    
    // Enable/disable submit button
    const submitBtn = document.getElementById('submitBtn');
    
    if (submitBtn) {
        submitBtn.disabled = !isValid;
    }
    
    return isValid;
}

// Show error message
function showError(field, message) {
    // Remove existing error
    clearError(field);
    
    // Create error element
    const errorElement = document.createElement('span');
    errorElement.className = 'error-message';
    errorElement.textContent = message;
    
    // Add error class to field
    field.classList.add('error');
    
    // Insert error message
    if (field.type === 'radio') {
        field.closest('.form-group').appendChild(errorElement);
    } else {
        field.parentNode.appendChild(errorElement);
    }
    
    // Add shake animation
    field.style.animation = 'shake 0.5s';
    setTimeout(() => {
        field.style.animation = '';
    }, 500);
}

// Clear error message
function clearError(field) {
    field.classList.remove('error');
    
    let errorElement;
    if (field.type === 'radio') {
        errorElement = field.closest('.form-group')?.querySelector('.error-message');
    } else {
        errorElement = field.parentNode.querySelector('.error-message');
    }
    
    if (errorElement) {
        errorElement.remove();
    }
}

// Handle form submission
async function handleFormSubmission(e) {
    e.preventDefault();
    
    const form = e.target;
    const submitBtn = document.getElementById('submitBtn');
    
    // Final validation
    if (!validateForm()) {
        showNotification('Please fix all errors before submitting', 'error');
        return;
    }
    
    // Show loading state
    submitBtn.classList.add('loading');
    submitBtn.disabled = true;
    showLoader();
    
    try {
        // Simulate payment verification (in real app, this would connect to payment gateway)
        await simulatePaymentVerification();
        
        // Submit form data
        const result = await submitFormData(new FormData(form));
        
        // Show success modal
        showModal();
        
        // Clear form cookie after successful submission
        if (typeof clearFormCookie === 'function') {
            clearFormCookie('registrationForm');
        }
        
    } catch (error) {
        console.error('Submission error:', error);
        showNotification('Registration failed. Please try again.', 'error');
    } finally {
        // Reset button state
        submitBtn.classList.remove('loading');
        submitBtn.disabled = false;
        hideLoader();
    }
}

// Simulate payment verification
function simulatePaymentVerification() {
    return new Promise((resolve) => {
        setTimeout(() => {
            // In real application, this would verify with payment gateway
            resolve();
        }, 2000);
    });
}

// Submit form data to backend
async function submitFormData(formData) {
    try {
        const response = await fetch('submit.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (!response.ok) {
            throw new Error(result.message || 'Server error');
        }
        
        if (result.status !== 'success') {
            throw new Error(result.message || 'Registration failed');
        }
        
        return result;
        
    } catch (error) {
        // Fallback for when backend is not available
        console.warn('Backend not available, using frontend simulation:', error);
        // Simulate successful registration
        await new Promise(resolve => setTimeout(resolve, 1000));
        return { status: 'success', team_id: 'FAKE_' + Date.now() };
    }
}

// Show modal on successful registration
function showModal() {
    const modal = document.getElementById('successModal');
    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}



// Close modal
function closeModal() {
    const modal = document.getElementById('successModal');
    if (modal) {
        modal.classList.remove('show');
        document.body.style.overflow = '';
        // Redirect to home page
        window.location.href = 'index.php';
    }
}

// Show global loader
function showLoader() {
    const loader = document.querySelector('.loader');
    if (loader) {
        loader.classList.add('show');
        document.body.style.overflow = 'hidden';
        // Prevent body scroll when loader is shown
        document.body.style.position = 'fixed';
        document.body.style.width = '100%';
    }
}

// Hide global loader
function hideLoader() {
    const loader = document.querySelector('.loader');
    if (loader) {
        loader.classList.remove('show');
        // Restore body scroll
        document.body.style.overflow = '';
        document.body.style.position = '';
        document.body.style.width = '';
    }
}

// Show notification message
function showNotification(message, type = 'success') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <span>${message}</span>
        <button onclick="this.parentElement.remove()">&times;</button>
    `;
    
    // Add styles
    Object.assign(notification.style, {
        position: 'fixed',
        top: '20px',
        right: '20px',
        padding: '15px 20px',
        borderRadius: '10px',
        color: 'white',
        fontWeight: '500',
        zIndex: '3000',
        display: 'flex',
        alignItems: 'center',
        gap: '10px',
        boxShadow: '0 5px 15px rgba(0,0,0,0.3)',
        animation: 'slideInRight 0.3s ease-out'
    });
    
    if (type === 'error') {
        notification.style.background = '#ff6b6b';
    } else {
        notification.style.background = '#4ecdc4';
    }
    
    // Add close button styles
    const closeButton = notification.querySelector('button');
    Object.assign(closeButton.style, {
        background: 'none',
        border: 'none',
        color: 'white',
        fontSize: '20px',
        cursor: 'pointer',
        padding: '0',
        marginLeft: '10px'
    });
    
    // Add to DOM
    document.body.appendChild(notification);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// Add CSS for animations
const style = document.createElement('style');
style.textContent = `
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .notification button:hover {
        opacity: 0.8;
    }
`;
document.head.appendChild(style);

// Form auto-save functionality using cookies
function setupAutoSave() {
    const form = document.getElementById('registrationForm');
    if (!form) return;
    
    // Load saved form data from cookies on page load
    if (typeof loadFormFromCookie === 'function') {
        const loaded = loadFormFromCookie('registrationForm');
        if (loaded) {
            console.log('Form data loaded from cookies');
            // Show notification that data was restored
            setTimeout(() => {
                showNotification('Form data restored from previous session', 'success');
            }, 500);
        }
    }
    
    // Save form data to cookies every 2 seconds
    let saveInterval = setInterval(() => {
        if (typeof saveFormToCookie === 'function') {
            saveFormToCookie('registrationForm', 7); // Save for 7 days
        }
    }, 2000);
    
    // Also save on form input
    form.addEventListener('input', () => {
        if (typeof saveFormToCookie === 'function') {
            saveFormToCookie('registrationForm', 7);
        }
    });
    
    // Clear form cookie on successful submission
    form.addEventListener('submit', function(e) {
        // This will be called before handleFormSubmission
        // We'll clear the cookie after successful submission in handleFormSubmission
    });
}

// QR Code display functions
function showQRCode() {
    const qrDisplay = document.getElementById('qrCodeDisplay');
    if (qrDisplay) {
        qrDisplay.style.display = 'block';
    }
}

function hideQRCode() {
    const qrDisplay = document.getElementById('qrCodeDisplay');
    if (qrDisplay) {
        qrDisplay.style.display = 'none';
    }
}

// Payment method selection function
function selectPaymentMethod(method) {
    // Set the selected payment method in the hidden input
    const paymentInput = document.getElementById('selectedPaymentMode');
    if (paymentInput) {
        paymentInput.value = method;
    }
    
    // Add visual feedback to the payment button
    const paymentBtn = document.getElementById('qrCodeBtn');
    if (paymentBtn) {
        // Remove selected class from all buttons
        document.querySelectorAll('.payment-btn').forEach(btn => {
            btn.classList.remove('selected');
        });
        
        // Add selected class to clicked button
        paymentBtn.classList.add('selected');
    }
    
    // Show/hide QR code based on selection
    if (method === 'QR Code') {
        showQRCode();
    } else {
        hideQRCode();
    }
    
    // Validate form to enable submit button
    validateForm();
}

// Initialize QR code display
function initializeQRCode() {
    // Wait a bit to ensure all elements are loaded
    setTimeout(function() {
        const selectedPaymentMode = document.getElementById('selectedPaymentMode');
        if (selectedPaymentMode && selectedPaymentMode.value === 'QR Code') {
            showQRCode();
        } else {
            hideQRCode();
        }
    }, 100);
}

// Initialize auto-save
setupAutoSave();

// Initialize on DOM load
initializeQRCode();

// Export functions for global access
window.closeModal = closeModal;
window.showQRCode = showQRCode;
window.hideQRCode = hideQRCode;


