<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Model United Nations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-yellow: #FFD700;
            --dark-yellow: #E6C200;
            --primary-black: #1a1a1a;
            --secondary-black: #1a1a1a;
            --dark-black: #0d0d0d;
            --luxury-gold: #D4AF37;
            --gold-light: #FFD700;
            --white: #ffffff;
            --light-gray: #f5f5f5;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            overflow-x: hidden;
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--primary-black);
            color: #fff;
            overflow-x: hidden;
            padding-top: 80px; /* Account for fixed navbar */
            min-width: 100%;
        }
        
        /* Navbar Styles */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            padding: 1rem 0;
            transition: var(--transition);
        }
        
        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            padding: 0 15px;
            max-width: 100% !important;
        }
        
        .nav-logo h2 {
            color: var(--luxury-gold);
            font-size: 1.8rem;
            letter-spacing: 1px;
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
            margin: 0;
            padding: 0;
        }
        
        .nav-menu a {
            color: var(--white);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            position: relative;
            padding: 0.5rem 0;
        }
        
        .nav-menu a:hover,
        .nav-menu a.active {
            color: var(--luxury-gold);
        }
        
        .nav-menu a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--luxury-gold);
            transition: var(--transition);
        }
        
        .nav-menu a:hover::after,
        .nav-menu a.active::after {
            width: 100%;
        }
        
        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            padding: 5px;
        }
        
        .hamburger span {
            width: 25px;
            height: 3px;
            background: var(--white);
            margin: 3px 0;
            transition: 0.3s;
            border-radius: 2px;
        }
        
        .hamburger.active span:nth-child(1) {
            transform: rotate(-45deg) translate(-5px, 6px);
        }
        
        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }
        
        .hamburger.active span:nth-child(3) {
            transform: rotate(45deg) translate(-5px, -6px);
        }
        
        /* Page Header */
        .page-header {
            padding: 180px 0 80px;
            background: linear-gradient(135deg, var(--secondary-black) 0%, var(--primary-black) 50%, #1a1a00 100%);
            text-align: center;
            position: relative;
            overflow: visible;
            width: 100%;
        }

        .floating-keywords {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }
        
        .keyword {
            position: absolute;
            font-size: clamp(1rem, 2vw, 3rem);
            font-weight: 800;
            text-transform: uppercase;
            color: #FFD700;
            opacity: 0.05;
            white-space: nowrap;
            animation: floatVertical 25s linear infinite;
            animation-delay: calc(var(--delay) * 1s);
            z-index: 0;
        }
        
        .keyword:nth-child(2n) {
            opacity: 0.07;
        }
        
        .keyword:nth-child(3n) {
            opacity: 0.09;
        }
        
        .keyword:nth-child(5n) {
            opacity: 0.11;
        }
        
        @keyframes floatVertical {
            0% {
                transform: translateY(100vh);
                opacity: 0.05;
            }
            50% {
                opacity: 0.10;
            }
            100% {
                transform: translateY(-100px);
                opacity: 0.05;
            }
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="none" stroke="%23FFD700" stroke-width="0.3" opacity="0.1"/></svg>') repeat;
            background-size: 80px 80px;
            animation: bgMove 25s linear infinite;
            z-index: 1;
        }

        @keyframes bgMove {
            0% { background-position: 0 0; }
            100% { background-position: 80px 80px; }
        }

        .page-header h1 {
            font-size: 3.5rem;
            font-weight: 800;
            position: relative;
            z-index: 2;
        }

        .page-header h1 span {
            color: var(--gold-light);
        }

        .page-header p {
            color: #888;
            font-size: 1.2rem;
            margin-top: 15px;
            position: relative;
            z-index: 2;
        }

        .yellow-line {
            width: 80px;
            height: 4px;
            background: var(--gold-light);
            margin: 25px auto 0;
            border-radius: 2px;
            position: relative;
            z-index: 2;
        }

        /* About Intro */
        .about-intro {
            padding: 80px 0;
            background: var(--secondary-black);
            width: 100%;
        }

        .about-intro-text {
            font-size: 1.15rem;
            color: #bbb;
            line-height: 1.9;
            text-align: center;
            max-width: 100%;
            width: 100%;
            margin: 0 auto;
            padding: 0 15px;
        }

        .about-intro-text strong {
            color: var(--gold-light);
        }

        /* Stats Section */
        .stats-section {
            padding: 80px 0;
            background: var(--primary-black);
            position: relative;
            width: 100%;
        }

        .stat-card {
            text-align: center;
            padding: 35px 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            border-color: var(--luxury-gold);
            box-shadow: 0 15px 35px rgba(212, 175, 55, 0.2);
        }

        .stat-icon {
            font-size: 2.5rem;
            color: var(--gold-light);
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: var(--luxury-gold);
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #777;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        /* Vision & Mission Section */
        .vision-mission-section {
            padding: 80px 0;
            background: var(--secondary-black);
            width: 100%;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.8rem;
            text-align: center;
        }

        .section-title span {
            color: var(--gold-light);
        }

        .section-subtitle {
            color: #777;
            text-align: center;
            margin-bottom: 50px;
            font-size: 1rem;
        }

        .vm-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 40px 30px;
            height: 100%;
            border: 1px solid rgba(212, 175, 55, 0.2);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .vm-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .vm-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--gold-light), var(--luxury-gold));
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            font-size: 1.8rem;
            color: var(--primary-black);
        }

        .vm-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: #fff;
        }

        .vm-text {
            color: #999;
            line-height: 1.8;
            font-size: 0.95rem;
        }

        /* Timeline Section */
        .timeline-section {
            padding: 80px 0;
            background: var(--primary-black);
            width: 100%;
        }
        
        .timeline-container {
            max-width: 100%;
            width: 100%;
            padding: 0 15px;
            margin: 0 auto;
        }
        
        .timeline-item {
            padding: 15px 0;
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.5s ease;
            position: relative;
        }

        .timeline-item.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .timeline-content {
            background: rgba(255, 255, 255, 0.05);
            padding: 25px;
            border-radius: 12px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            transition: all 0.3s ease;
        }

        .timeline-content:hover {
            border-color: var(--luxury-gold);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.2);
        }
        
        .timeline-year {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--luxury-gold);
            margin-bottom: 8px;
        }
        
        .timeline-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 8px;
        }
        
        .timeline-text {
            color: #777;
            font-size: 0.9rem;
            line-height: 1.6;
        }
        
        /* Vertical timeline for larger screens */
        @media (min-width: 992px) {
            .timeline-container {
                max-width: 100%;
            }
            
            .timeline-item {
                position: relative;
            }
            
            .timeline-item::before {
                content: '';
                position: absolute;
                top: 40px;
                left: 50%;
                transform: translateX(-50%);
                width: 3px;
                height: calc(100% - 40px);
                background: linear-gradient(180deg, var(--gold-light), var(--luxury-gold));
                z-index: 1;
            }
            
            .timeline-item:last-child::after {
                content: '';
                position: absolute;
                bottom: -40px;
                left: 50%;
                transform: translateX(-50%);
                width: 3px;
                height: 40px;
                background: linear-gradient(180deg, var(--luxury-gold), var(--gold-light));
            }
            
            .timeline-item .timeline-content {
                position: relative;
                z-index: 2;
            }
        }
        
        /* Horizontal alignment for larger screens */
        @media (min-width: 992px) {
            .timeline-item:nth-child(odd) {
                text-align: right;
            }
            
            .timeline-item:nth-child(odd) .timeline-content {
                margin-right: calc(50% + 25px);
                text-align: right;
            }
            
            .timeline-item:nth-child(even) {
                text-align: left;
            }
            
            .timeline-item:nth-child(even) .timeline-content {
                margin-left: calc(50% + 25px);
                text-align: left;
            }
            
            .timeline-item .timeline-dot {
                position: absolute;
                width: 18px;
                height: 18px;
                background: var(--gold-light);
                border-radius: 50%;
                top: 35px;
                z-index: 3;
                box-shadow: 0 0 15px rgba(255, 215, 0, 0.5);
            }
            
            .timeline-item:nth-child(odd) .timeline-dot {
                left: calc(50% - 9px);
            }
            
            .timeline-item:nth-child(even) .timeline-dot {
                left: calc(50% - 9px);
            }
        }
        
        /* Thought-like Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(15px);
            transition: all 0.8s ease-out;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .thought-text {
            opacity: 0;
            transform: scale(0.98);
            transition: all 1s ease-out;
        }

        .thought-text.visible {
            opacity: 1;
            transform: scale(1);
        }

        .subtle-fade {
            opacity: 0;
            transition: opacity 1.2s ease-out;
        }

        .subtle-fade.visible {
            opacity: 1;
        }

        .slide-left {
            opacity: 0;
            transform: translateX(-10px);
            transition: all 0.8s ease-out;
        }

        .slide-left.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .slide-right {
            opacity: 0;
            transform: translateX(10px);
            transition: all 0.8s ease-out;
        }

        .slide-right.visible {
            opacity: 1;
            transform: translateX(0);
        }

        /* Responsive adjustments for mobile menu */
        @media (max-width: 992px) {
            .hamburger {
                display: flex;
            }
            
            .nav-menu {
                position: fixed;
                left: -100%;
                top: 70px;
                flex-direction: column;
                background: rgba(10, 10, 10, 0.98);
                width: 100%;
                text-align: center;
                transition: 0.3s;
                box-shadow: 0 10px 27px rgba(0, 0, 0, 0.05);
                padding: 2rem 0;
            }
            
            .nav-menu.active {
                left: 0;
            }
            
            .nav-menu li {
                margin: 1rem 0;
            }
            
            .nav-container {
                padding: 0 1rem;
            }
            
            .page-header h1 {
                font-size: 2.5rem;
            }

            .timeline-container {
                max-width: 100%;
                padding: 0 15px;
            }
            
            .timeline-item {
                position: relative;
            }
            
            .timeline-item::before {
                content: '';
                position: absolute;
                top: 40px;
                left: 20px;
                width: 3px;
                height: calc(100% - 40px);
                background: linear-gradient(180deg, var(--gold-light), var(--luxury-gold));
            }
            
            .timeline-item .timeline-content {
                margin-left: 60px;
            }
            
            .timeline-item .timeline-dot {
                position: absolute;
                width: 18px;
                height: 18px;
                background: var(--gold-light);
                border-radius: 50%;
                left: 11px;
                top: 35px;
                z-index: 3;
                box-shadow: 0 0 15px rgba(255, 215, 0, 0.5);
            }
        }

        @media (max-width: 576px) {
            .page-header h1 {
                font-size: 2rem;
            }

            .section-title {
                font-size: 1.8rem;
            }

            .stat-number {
                font-size: 2.2rem;
            }

            .vm-card {
                padding: 30px 20px;
            }
            
            .nav-logo h2 {
                font-size: 1.5rem;
            }
            
            .page-header {
                padding: 120px 0 40px;
            }
            
            /* Extra small devices adjustment for timeline */
            .timeline-container {
                padding: 0 10px;
            }
            
            .timeline-item .timeline-content {
                margin-left: 50px;
                padding: 15px;
            }
            
            .timeline-item .timeline-dot {
                left: 6px;
                width: 16px;
                height: 16px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <h2>MUN 2026</h2>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php" class="active">About</a></li>
                <li><a href="index.php#committees">Committees</a></li>
                <li><a href="index.php#committee-carousel">Our Team</a></li>
                <li><a href="register.php">Register</a></li>
                <li><a href="index.php#sponsors">Sponsors</a></li>
                <li><a href="index.php#contact">Contact</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>
    
    <!-- Page Header -->
    <section class="page-header">
        <div class="floating-keywords" id="floatingKeywords">
            <!-- Floating keywords will be added dynamically by JavaScript -->
        </div>
        <div class="container-fluid px-3">
            <h1 class="thought-text">About <span>MUN</span></h1>
            <p class="subtle-fade">A New Beginning in Shaping Future Global Leaders</p>
            <div class="yellow-line subtle-fade"></div>
        </div>
    </section>

    <!-- About Intro -->
    <section class="about-intro">
        <div class="container-fluid px-3">
            <p class="about-intro-text thought-text">
                <strong>Model United Nations (MUN)</strong> is an educational simulation where students learn about diplomacy, international relations, and the United Nations. We are a <strong>newly founded club</strong> with a passionate team of students eager to develop <strong>leadership</strong>, <strong>critical thinking</strong>, and <strong>public speaking skills</strong>. Join us as we embark on this exciting journey to shape future global leaders.
            </p>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container-fluid px-3">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="stat-card thought-text">
                        <i class="bi bi-people-fill stat-icon"></i>
                        <div class="stat-number" data-target="50">0</div>
                        <div class="stat-label">Founding Members</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="stat-card thought-text">
                        <i class="bi bi-flag stat-icon"></i>
                        <div class="stat-number" data-target="10">0</div>
                        <div class="stat-label">Committees</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="stat-card thought-text">
                        <i class="bi bi-star-fill stat-icon"></i>
                        <div class="stat-number" data-target="1">0</div>
                        <div class="stat-label">Big Vision</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission Section -->
    <section class="vision-mission-section">
        <div class="container-fluid px-3">
            <h2 class="section-title thought-text">Our <span>Vision</span> & <span>Mission</span></h2>
            <p class="section-subtitle subtle-fade">Empowering the next generation of global citizens</p>
            
            <div class="row g-4">
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="vm-card slide-left">
                        <div class="vm-icon">
                            <i class="bi bi-eye"></i>
                        </div>
                        <h3 class="vm-title">Our Vision</h3>
                        <p class="vm-text">
                            To create a world where young leaders are equipped with the knowledge, skills, and global perspective necessary to address the most pressing challenges of our time. We envision a community of informed, engaged, and compassionate global citizens who drive positive change.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="vm-card slide-right">
                        <div class="vm-icon">
                            <i class="bi bi-rocket-takeoff"></i>
                        </div>
                        <h3 class="vm-title">Our Mission</h3>
                        <p class="vm-text">
                            To provide transformative educational experiences through Model United Nations simulations that develop critical thinking, public speaking, negotiation, and leadership skills. We foster understanding of international relations and inspire active participation in global governance.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section class="timeline-section">
        <div class="container-fluid px-3">
            <h2 class="section-title thought-text">Our <span>Roadmap</span></h2>
            <p class="section-subtitle subtle-fade">The beginning of something great</p>
            
            <div class="timeline-container">
                <div class="row g-4">
                    <div class="col-12 timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div class="timeline-year">2025</div>
                            <h4 class="timeline-title">Club Founded</h4>
                            <p class="timeline-text">Our MUN club is born with a passionate group of students eager to learn diplomacy and global affairs.</p>
                        </div>
                    </div>
                    
                    <div class="col-12 timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div class="timeline-year">Phase 1</div>
                            <h4 class="timeline-title">Building the Team</h4>
                            <p class="timeline-text">Recruiting dedicated members, conducting training sessions, and establishing our core committees.</p>
                        </div>
                    </div>
                    
                    <div class="col-12 timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div class="timeline-year">Phase 2</div>
                            <h4 class="timeline-title">First Internal Conference</h4>
                            <p class="timeline-text">Hosting our inaugural in-house MUN conference to sharpen skills and build confidence.</p>
                        </div>
                    </div>
                    
                    <div class="col-12 timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div class="timeline-year">Phase 3</div>
                            <h4 class="timeline-title">External Participation</h4>
                            <p class="timeline-text">Representing our club at regional and national MUN conferences, competing with the best.</p>
                        </div>
                    </div>
                    
                    <div class="col-12 timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div class="timeline-year">Future</div>
                            <h4 class="timeline-title">Host Our Own Conference</h4>
                            <p class="timeline-text">Our ultimate goal - organizing a large-scale MUN conference and inviting delegates from across the region.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mobile menu functionality
        document.addEventListener('DOMContentLoaded', function() {
            const hamburger = document.querySelector('.hamburger');
            const navMenu = document.querySelector('.nav-menu');
            
            if (hamburger && navMenu) {
                hamburger.addEventListener('click', function() {
                    hamburger.classList.toggle('active');
                    navMenu.classList.toggle('active');
                });
                
                // Close menu when clicking on a link
                document.querySelectorAll('.nav-menu a').forEach(link => {
                    link.addEventListener('click', () => {
                        hamburger.classList.remove('active');
                        navMenu.classList.remove('active');
                    });
                });
            }
        });
    </script>
    <script>
        // Counter Animation
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 80;
            const duration = 1800;
            const stepTime = duration / 80;

            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target.toLocaleString() + '+';
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current).toLocaleString();
                }
            }, stepTime);
        }

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -30px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Add a slight delay to create a more thoughtful appearance
                    setTimeout(() => {
                        entry.target.classList.add('visible');

                        if (entry.target.classList.contains('stat-card')) {
                            const counter = entry.target.querySelector('.stat-number');
                            const target = parseInt(counter.getAttribute('data-target'));
                            animateCounter(counter, target);
                        }
                    }, 150);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in, .slide-left, .slide-right, .stat-card, .timeline-item, .thought-text, .subtle-fade').forEach(el => {
            observer.observe(el);
        });
        
        // Function to generate floating keywords
        function generateFloatingKeywords() {
            const container = document.getElementById('floatingKeywords');
            const keywords = [
                "DIPLOMACY", "LEADERSHIP", "GLOBAL POLICY", 
                "INTERNATIONAL RELATIONS", "DEBATE", "PEACE", "PUBLIC SPEAKING"
            ];
            
            // Clear existing keywords
            container.innerHTML = '';
            
            // Create 30 floating keywords for better density
            for (let i = 0; i < 30; i++) {
                const keyword = document.createElement('div');
                keyword.className = 'keyword';
                keyword.textContent = keywords[Math.floor(Math.random() * keywords.length)];
                
                // Random position
                const leftPos = Math.random() * 100;
                const topPos = Math.random() * 100;
                keyword.style.left = `${leftPos}%`;
                keyword.style.top = `${topPos}%`;
                
                // Random size
                const fontSize = 1.2 + Math.random() * 2.5; // Between 1.2rem and 3.7rem
                keyword.style.fontSize = `${fontSize}rem`;
                
                // Random animation delay
                const delay = Math.random() * 30;
                keyword.style.setProperty('--delay', delay);
                
                // Add slight rotation for visual interest
                const rotation = (Math.random() * 20) - 10; // -10 to 10 degrees
                keyword.style.transform = `rotate(${rotation}deg)`;
                
                container.appendChild(keyword);
            }
        }
        
        // Generate floating keywords when page loads
        generateFloatingKeywords();
        
        // Regenerate floating keywords on window resize to maintain distribution
        window.addEventListener('resize', generateFloatingKeywords);
    </script>
</body>
</html>