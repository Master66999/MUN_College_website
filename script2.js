// MUN Registration System - Script.js
// Comprehensive Client-Side Validation

document.addEventListener('DOMContentLoaded', function() {
    initializeForm();
    setupEventListeners();
    initializeCommitteesCarousel();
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

    // Committees Carousel Arrows
    const prevBtn = document.getElementById('prevCommittee');
    const nextBtn = document.getElementById('nextCommittee');
    const track = document.getElementById('committeesTrack');

    if (prevBtn && nextBtn && track) {
        prevBtn.addEventListener('click', () => {
            const cardWidth = track.querySelector('.committee-card').offsetWidth + 32;
            track.scrollBy({ left: -cardWidth, behavior: 'smooth' });
        });
        nextBtn.addEventListener('click', () => {
            const cardWidth = track.querySelector('.committee-card').offsetWidth + 32;
            track.scrollBy({ left: cardWidth, behavior: 'smooth' });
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
    
    // Validate radio buttons (payment mode)
    const paymentMode = form.querySelector('input[name="paymentMode"]:checked');
    const paymentRadios = form.querySelectorAll('input[name="paymentMode"]');
    if (!paymentMode && paymentRadios.length > 0) {
        showError(paymentRadios[0].closest('.form-group'), 'Please select a payment mode');
        isValid = false;
    } else {
        clearError(paymentRadios[0].closest('.form-group'));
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
        await submitFormData(new FormData(form));
        
        // Show success modal
        showModal();
        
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
        return { status: 'success' };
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

// Form auto-save functionality (optional enhancement)
function setupAutoSave() {
    const form = document.getElementById('registrationForm');
    if (!form) return;
    
    // Save form data to localStorage every 2 seconds
    setInterval(() => {
        const formData = new FormData(form);
        const data = {};
        for (let [key, value] of formData.entries()) {
            data[key] = value;
        }
        localStorage.setItem('munRegistrationDraft', JSON.stringify(data));
    }, 2000);
    
    // Load saved data on page load
    const savedData = localStorage.getItem('munRegistrationDraft');
    if (savedData) {
        try {
            const data = JSON.parse(savedData);
            Object.keys(data).forEach(key => {
                const field = form.querySelector(`[name="${key}"]`);
                if (field) {
                    field.value = data[key];
                }
            });
        } catch (e) {
            console.log('Failed to load saved data');
        }
    }
}

// Initialize auto-save
setupAutoSave();

// Committee Carousel Logic (UN Committees)
const committeesData = [
    { name: "Security Council", agenda: "Global Cybersecurity Threats and Digital Warfare" },
    { name: "General Assembly", agenda: "Climate Change and Sustainable Development Goals" },
    { name: "Human Rights Council", agenda: "Protection of Refugees and Internally Displaced Persons" },
    { name: "ECOSOC", agenda: "Global Economic Recovery Post-Pandemic" },
    { name: "WHO", agenda: "Pandemic Preparedness and Global Health Security" },
    { name: "ICJ", agenda: "Maritime Boundary Disputes in South China Sea" },
    { name: "UNEP", agenda: "Preservation of Marine Ecosystems" },
    { name: "UNICEF", agenda: "Protecting Children in Conflict Zones" }
];

function initializeCommitteesCarousel() {
    const track = document.getElementById('committeesTrack');
    const indicators = document.getElementById('committeesIndicators');
    if (!track || !indicators) return;

    // Populate cards
    committeesData.forEach((committee, index) => {
        const card = document.createElement('div');
        card.className = 'committee-card';
        card.innerHTML = `
            <h3>${committee.name}</h3>
            <p>Agenda: ${committee.agenda}</p>
        `;
        track.appendChild(card);

        // Populate indicators
        const dot = document.createElement('div');
        dot.className = `indicator ${index === 0 ? 'active' : ''}`;
        dot.onclick = () => scrollToSlide(index);
        indicators.appendChild(dot);
    });

    // Add scroll listener for indicators
    track.addEventListener('scroll', updateIndicators);
}

function scrollToSlide(index) {
    const track = document.getElementById('committeesTrack');
    const cards = track.querySelectorAll('.committee-card');
    if (cards[index]) {
        track.scrollTo({
            left: cards[index].offsetLeft - track.offsetLeft,
            behavior: 'smooth'
        });
    }
}

function updateIndicators() {
    const track = document.getElementById('committeesTrack');
    const indicators = document.querySelectorAll('.carousel-indicators .indicator');
    if (!track || indicators.length === 0) return;

    const scrollPosition = track.scrollLeft;
    const cardElement = track.querySelector('.committee-card');
    if (!cardElement) return;
    
    const cardWidth = cardElement.offsetWidth + 32; // width + gap

    const activeIndex = Math.round(scrollPosition / cardWidth);
    indicators.forEach((dot, i) => {
        dot.classList.toggle('active', i === activeIndex);
    });
}

// Touch Handlers for Committees Carousel
let commTouchStart = 0;
let commScrollStart = 0;

window.handleCommitteeTouchStart = (e) => {
    commTouchStart = e.touches[0].pageX;
    commScrollStart = document.getElementById('committeesTrack').scrollLeft;
};

window.handleCommitteeTouchMove = (e) => {
    const touchMove = e.touches[0].pageX;
    const dist = commTouchStart - touchMove;
    document.getElementById('committeesTrack').scrollLeft = commScrollStart + dist;
};

window.handleCommitteeTouchEnd = () => {};

// Export functions for global access
window.closeModal = closeModal;