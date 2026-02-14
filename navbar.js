// Performance-optimized navbar initialization with proper navigation
(function() {
    'use strict';
    
    // Early element references
    const navbar = document.getElementById('floatingNavbar');
    const hamburger = document.getElementById('hamburgerMenu');
    const mobileMenu = document.getElementById('mobileMenu');
    const closeMobileMenu = document.getElementById('closeMobileMenu');
    const navLinks = document.querySelectorAll('.nav-link-container');
    
    // Early return if essential elements are missing
    if (!navbar || !hamburger || !mobileMenu) return;
    
    // Get current page name for active state detection
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    
    // Debounced scroll handler for better performance
    let ticking = false;
    const scrollHandler = () => {
        if (!ticking) {
            requestAnimationFrame(() => {
                navbar.classList.toggle('scrolled', window.scrollY > 50);
                ticking = false;
            });
            ticking = true;
        }
    };
    
    // Set active state based on current page
    function setActiveState() {
        // Reset all active states
        navLinks.forEach(container => {
            const link = container.querySelector('.nav-link');
            link.classList.remove('text-white');
            container.querySelector('.nav-pill').style.opacity = '0';
        });
        
        // Set active state based on current page
        let activeLink = null;
        
        if (currentPage === 'index.php' || currentPage === '') {
            activeLink = document.querySelector('[data-link="Home"]');
        } else if (currentPage === 'about.php') {
            activeLink = document.querySelector('[data-link="About"]');
        } else if (currentPage === 'contact.php') {
            activeLink = document.querySelector('[data-link="Contact"]');
        } else if (currentPage === 'register.php') {
            // For register page, highlight the register button instead
            const registerBtn = document.querySelector('.register-nav-link');
            if (registerBtn) {
                registerBtn.style.background = 'linear-gradient(90deg, #D4AF37, #FFD700)';
                registerBtn.style.color = 'black';
            }
            return;
        }
        
        if (activeLink) {
            const pill = activeLink.querySelector('.nav-pill');
            const link = activeLink.querySelector('.nav-link');
            if (pill && link) {
                pill.style.opacity = '1';
                link.classList.add('text-white');
            }
        }
    }
    
    // Optimized pill animation for hover effects only
    function hoverPillEffect(container, isHover) {
        const pill = container.querySelector('.nav-pill');
        const link = container.querySelector('.nav-link');
        
        if (isHover) {
            pill.style.opacity = '1';
            link.classList.add('text-white');
        } else {
            // Only reset if not the active link
            const isActive = container.classList.contains('active') || 
                           (currentPage === 'index.php' && container.dataset.link === 'Home') ||
                           (currentPage === 'about.php' && container.dataset.link === 'About') ||
                           (currentPage === 'contact.php' && container.dataset.link === 'Contact');
            
            if (!isActive) {
                pill.style.opacity = '0';
                link.classList.remove('text-white');
            }
        }
    }
    
    // Set initial active state
    setActiveState();
    
    // Event delegation for better performance (hover effects only)
    const navbarGrid = document.querySelector('.navbar-grid');
    if (navbarGrid) {
        navbarGrid.addEventListener('mouseover', (e) => {
            const container = e.target.closest('.nav-link-container');
            if (container) {
                hoverPillEffect(container, true);
            }
        }, { passive: true });
        
        navbarGrid.addEventListener('mouseout', (e) => {
            const container = e.target.closest('.nav-link-container');
            if (container) {
                hoverPillEffect(container, false);
            }
        }, { passive: true });
    }
    
    // Mobile menu handlers
    hamburger.addEventListener('click', () => {
        mobileMenu.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }, { passive: true });
    
    closeMobileMenu.addEventListener('click', () => {
        mobileMenu.style.display = 'none';
        document.body.style.overflow = '';
    }, { passive: true });
    
    // Mobile link handlers with event delegation
    mobileMenu.addEventListener('click', (e) => {
        if (e.target === mobileMenu) {
            mobileMenu.style.display = 'none';
            document.body.style.overflow = '';
            return;
        }
        
        const link = e.target.closest('.mobile-nav-link, .register-btn');
        if (link) {
            // Allow natural navigation for mobile links
            mobileMenu.style.display = 'none';
            document.body.style.overflow = '';
        }
    }, { passive: false });
    
    // Optimized scroll listener
    window.addEventListener('scroll', scrollHandler, { passive: true });
    
    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && mobileMenu.style.display === 'flex') {
            mobileMenu.style.display = 'none';
            document.body.style.overflow = '';
        }
    }, { passive: true });
    
    // Handle page changes
    window.addEventListener('popstate', setActiveState);
    
    // Cleanup function for memory management
    window.addEventListener('beforeunload', () => {
        window.removeEventListener('scroll', scrollHandler);
        window.removeEventListener('popstate', setActiveState);
    });
})();