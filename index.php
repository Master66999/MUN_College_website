<?php
// Main MUN Website - Index Page
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MUN 2026</title>
    <link rel="stylesheet" href="style2.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- React and Tailwind for Organizing Committee Carousel -->
    <script src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    borderRadius: {
                        '20px': '20px',
                    }
                }
            }
        }
    </script>
</head>
<body>
    <!-- Global Loader -->
    <div class="loader">
        PCU MUN...
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <h2> <img src="./MUN_LOGO-removebg-preview.png" alt="MUN Logo" style="width: 50px; height: 50px;"> MUN</h2>
            </div>
            <ul class="nav-menu">
                <li><a href="#home">Home</a></li>
                <li><a href="./about.php">About</a></li>
                <li><a href="#committees">Committees</a></li>
                <li><a href="#committee-carousel">Our Team</a></li>
                <li><a href="#register">Register</a></li>
                <li><a href="#sponsors">Sponsors</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-bg-video">
            <video autoplay muted loop playsinline>
                <source src="bg video .mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
        <div class="hero-content">
            <h1 class="hero-title">Intercollege <span class="bold-highlight">Modern United Nations</span> 2026</h1>
            <p class="hero-subtitle">Where Future Leaders Shape Tomorrow's World</p>
            <div id="countdown" class="hero-countdown"></div>
            <a href="register.php" class="cta-button">Register Now</a>
        </div>
        <div class="scroll-indicator">
            <div class="mouse"></div>
            <div class="line"></div>
        </div>
        <div class="hero-glow"></div>
        <canvas id="stars-canvas"></canvas>
        <div class="hero-overlay"></div>
    </section>

    <!-- Why MUN Section -->
    <section id="why-mun" class="why-mun">
        <div class="why-mun-container">
            <div class="why-mun-content">
                <h2 class="section-title">Why MUN?</h2>
                <p>Modern United Nations is more than just a simulation - it's a transformative experience that prepares future leaders for the challenges of tomorrow.</p>
                <ul>
                    <li>Develop critical thinking and analytical skills through research and debate</li>
                    <li>Enhance public speaking and communication abilities</li>
                    <li>Foster diplomatic skills and conflict resolution techniques</li>
                    <li>Build cultural awareness and global citizenship</li>
                    <li>Network with like-minded peers from across the nation</li>
                    <li>Gain insight into international relations and geopolitics</li>
                </ul>
                <p>Join us at MUN 2026 to become part of a prestigious tradition that has shaped countless leaders and changemakers.</p>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <h2 class="section-title">About the Event</h2>
            <div class="about-content">
                <div class="about-text">
                    <p>Modern United Nations (MUN) is an educational simulation where students role-play delegates to the United Nations and simulate UN committees. This premier intercollege event brings together brilliant minds from across the nation to debate global issues, develop diplomatic skills, and foster international cooperation.</p>
                    <br>
                    <p>Participants will engage in rigorous debates, draft resolutions, negotiate with allies and adversaries, and navigate the complexities of international diplomacy - all while representing assigned countries in various UN committees.</p>
                </div>
                <div class="about-stats">
                    <div class="stat-card">
                        <h3>50+</h3>
                        <p>Colleges Participating</p>
                    </div>
                    <div class="stat-card">
                        <h3>200+</h3>
                        <p>Delegates Expected</p>
                    </div>
                    <div class="stat-card">
                        <h3>8</h3>
                        <p>Committees</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Committees Carousel Section -->
    <section id="committees" class="committees">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Committees</h2>
                <div class="title-underline"></div>
            </div>
            
            <div class="carousel-container" id="committeesCarousel">
                <!-- Navigation Arrows -->
                <button 
                    id="prevCommittee"
                    class="carousel-arrow prev-arrow"
                    aria-label="Previous committee"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                
                <button 
                    id="nextCommittee"
                    class="carousel-arrow next-arrow"
                    aria-label="Next committee"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
                
                <!-- Carousel Track -->
                <div 
                    class="carousel-track"
                    id="committeesTrack"
                    ontouchstart="handleCommitteeTouchStart(event)"
                    ontouchmove="handleCommitteeTouchMove(event)"
                    ontouchend="handleCommitteeTouchEnd()"
                >
                    <!-- Committee cards will be populated by JavaScript -->
                </div>
                
                <!-- Dot Indicators -->
                <div class="carousel-indicators" id="committeesIndicators">
                    <!-- Indicators will be populated by JavaScript -->
                </div>
            </div>
        </div>
    </section>

    <!-- Organizing Committee Carousel Section (React) -->
    <section id="committee-carousel"></section>

    <!-- Social Quick Access Bar (React) -->
    <div id="social-bar"></div>

    <!-- Registration Section -->
    <section id="register" class="registration-promo">
        <div class="container">
            <h2>Ready to Join Modern MUN 2026?</h2>
            <p>Join hundreds of delegates in this transformative diplomatic experience</p>
            <a href="register.php" class="cta-button secondary">Proceed to Registration</a>
        </div>
    </section>

    <!-- Sponsors Section -->
    <section id="sponsors" class="sponsors">
        <div class="container">
            <h2 class="section-title">Our Esteemed Sponsors</h2>
            <div class="sponsor-slider">
                <div class="sponsor-track">
                    <!-- First set of sponsors -->
                    <div class="sponsor"><img src="logos/goldman-sachs-83E106C7-logoeps.com/goldman-sachs-logo-vector.gif" alt="Goldman Sachs"></div>
                    <div class="sponsor"><img src="logos/Microsoft-brandlogos.net-OeKNE4/microsoft-logo_brandlogos.net_y0fjb.png" alt="Microsoft"></div>
                    <div class="sponsor"><img src="logos/UNICEF-brandlogos.net-OjN4eb/unicef-logo_brandlogos.net_qtnbf.png" alt="UNICEF"></div>
                    <div class="sponsor"><img src="logos/Deloitte-brandlogos.net-OuDKgf/deloitte-logo_brandlogos.net_d1uq0.png" alt="Deloitte"></div>
                    <!-- Second set of sponsors (duplicate) -->
                    <div class="sponsor"><img src="logos/goldman-sachs-83E106C7-logoeps.com/goldman-sachs-logo-vector.gif" alt="Goldman Sachs"></div>
                    <div class="sponsor"><img src="logos/Microsoft-brandlogos.net-OeKNE4/microsoft-logo_brandlogos.net_y0fjb.png" alt="Microsoft"></div>
                    <div class="sponsor"><img src="logos/UNICEF-brandlogos.net-OjN4eb/unicef-logo_brandlogos.net_qtnbf.png" alt="UNICEF"></div>
                    <div class="sponsor"><img src="logos/Deloitte-brandlogos.net-OuDKgf/deloitte-logo_brandlogos.net_d1uq0.png" alt="Deloitte"></div>
                    <!-- Third set of sponsors (duplicate) -->
                    <div class="sponsor"><img src="logos/goldman-sachs-83E106C7-logoeps.com/goldman-sachs-logo-vector.gif" alt="Goldman Sachs"></div>
                    <div class="sponsor"><img src="logos/Microsoft-brandlogos.net-OeKNE4/microsoft-logo_brandlogos.net_y0fjb.png" alt="Microsoft"></div>
                    <div class="sponsor"><img src="logos/UNICEF-brandlogos.net-OjN4eb/unicef-logo_brandlogos.net_qtnbf.png" alt="UNICEF"></div>
                    <div class="sponsor"><img src="logos/Deloitte-brandlogos.net-OuDKgf/deloitte-logo_brandlogos.net_d1uq0.png" alt="Deloitte"></div>
                    <!-- Fourth set of sponsors (duplicate) -->
                    <div class="sponsor"><img src="logos/goldman-sachs-83E106C7-logoeps.com/goldman-sachs-logo-vector.gif" alt="Goldman Sachs"></div>
                    <div class="sponsor"><img src="logos/Microsoft-brandlogos.net-OeKNE4/microsoft-logo_brandlogos.net_y0fjb.png" alt="Microsoft"></div>
                    <div class="sponsor"><img src="logos/UNICEF-brandlogos.net-OjN4eb/unicef-logo_brandlogos.net_qtnbf.png" alt="UNICEF"></div>
                    <div class="sponsor"><img src="logos/Deloitte-brandlogos.net-OuDKgf/deloitte-logo_brandlogos.net_d1uq0.png" alt="Deloitte"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Get In Touch</h2>
            <p class="contact-subtitle">We're here to help. Reach out to us through any of the following channels.</p>
            <div class="contact-content">
                <div class="contact-grid">
                    <div class="contact-card">
                        <div class="contact-card-header">
                            <div class="contact-icon-wrapper">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <h3>Email Us</h3>
                        </div>
                        <div class="contact-card-body">
                            <p class="contact-detail">mun2026@organization.org</p>
                            <a href="mailto:mun2026@organization.org" class="contact-action-btn">
                                <span>Send Email</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="contact-card">
                        <div class="contact-card-header">
                            <div class="contact-icon-wrapper">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <h3>Call Us</h3>
                        </div>
                        <div class="contact-card-body">
                            <p class="contact-detail">+91 98765 43210</p>
                            <a href="tel:+919876543210" class="contact-action-btn">
                                <span>Call Now</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="contact-card">
                        <div class="contact-card-header">
                            <div class="contact-icon-wrapper">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <h3>Visit Us</h3>
                        </div>
                        <div class="contact-card-body">
                            <p class="contact-detail">International Convention Center<br>Mumbai, Maharashtra 400001</p>
                            <a href="#" class="contact-action-btn">
                                <span>View Map</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    
                    
                </div>
                
                <div class="contact-social-section">
                    <h3>Follow Us</h3>
                    <div class="contact-social-links">
                        <a href="#" class="social-link" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                            <span>Facebook</span>
                        </a>
                        <a href="#" class="social-link" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                            <span>Twitter</span>
                        </a>
                        <a href="#" class="social-link" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                            <span>Instagram</span>
                        </a>
                        <a href="#" class="social-link" aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                            <span>LinkedIn</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#committees">Committees</a></li>
                        <li><a href="#register">Register</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Resources</h4>
                    <ul>
                        <li><a href="#committee-carousel">Our Team</a></li>
                        <li><a href="#sponsors">Sponsors</a></li>
                        <li><a href="#contact">Contact</a></li>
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

    <!-- Render Organizing Committee Carousel -->
    <script type="text/babel" src="CommitteeCarousel2.js"></script>
    <script type="text/babel" src="SocialQuickAccessBar2.js"></script>
    <script type="text/babel">
        const committeeRoot = ReactDOM.createRoot(document.getElementById('committee-carousel'));
        committeeRoot.render(<CommitteeCarousel />);

        const socialRoot = ReactDOM.createRoot(document.getElementById('social-bar'));
        socialRoot.render(<SocialQuickAccessBar />);
    </script>

    <script src="cookie_utils.js"></script>
    <script src="script2.js"></script>
    <script>
        // Star Background Animation
        const canvas = document.getElementById('stars-canvas');
        const ctx = canvas.getContext('2d');
        let stars = [];

        function initStars() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            stars = [];
            for (let i = 0; i < 150; i++) {
                stars.push({
                    x: Math.random() * canvas.width,
                    y: Math.random() * canvas.height,
                    size: Math.random() * 1.5,
                    speed: Math.random() * 0.5 + 0.1
                });
            }
        }

        function animateStars() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = '#D4AF37';
            stars.forEach(star => {
                ctx.beginPath();
                ctx.arc(star.x, star.y, star.size, 0, Math.PI * 2);
                ctx.fill();
                star.y -= star.speed;
                if (star.y < 0) star.y = canvas.height;
            });
            requestAnimationFrame(animateStars);
        }

        window.addEventListener('resize', initStars);
        initStars();
        animateStars();

        // Countdown Timer
        const targetDate = new Date('March 15, 2026 09:00:00').getTime();
        const countdownElement = document.getElementById('countdown');

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = targetDate - now;

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const mins = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));

            countdownElement.innerHTML = `
                <div class="countdown-item"><span class="countdown-number">${days}</span><span class="countdown-label">Days</span></div>
                <div class="countdown-item"><span class="countdown-number">${hours}</span><span class="countdown-label">Hours</span></div>
                <div class="countdown-item"><span class="countdown-number">${mins}</span><span class="countdown-label">Mins</span></div>
            `;
        }

        setInterval(updateCountdown, 1000);
        updateCountdown();
        
        // Cookie functionality for index page
        // Check if user has a saved team ID
        if (typeof getTeamIdCookie === 'function') {
            const savedTeamId = getTeamIdCookie();
            if (savedTeamId) {
                console.log('Saved Team ID found:', savedTeamId);
                // You can use this to show personalized content or quick access
            }
        }
        
        // Save user preferences
        if (typeof getUserPreferences === 'function') {
            const preferences = getUserPreferences();
            // Set default preferences if none exist
            if (!preferences.theme) {
                saveUserPreferences({
                    theme: 'default',
                    lastVisit: new Date().toISOString(),
                    visitCount: 1
                });
            } else {
                // Update visit count
                preferences.visitCount = (preferences.visitCount || 0) + 1;
                preferences.lastVisit = new Date().toISOString();
                saveUserPreferences(preferences);
            }
        }
        
        // Set session cookie for tracking
        if (typeof setSessionCookie === 'function') {
            setSessionCookie('mun_session', Date.now().toString());
        }
    </script>
</body>
</html>