<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - MUN 2026</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style2.css">
    <link rel="stylesheet" href="navbar.css">
    <style>
        :root {
            --primary-yellow: #FFD700;
            --dark-yellow: #E6C200;
            --primary-black: #0a0a0a;
            --secondary-black: #121212;
            --luxury-gold: #D4AF37;
            --gold-light: #FFD700;
            --white: #ffffff;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--primary-black);
            color: var(--white);
            line-height: 1.6;
            padding-top: 120px; /* Increased padding to account for fixed navbar */
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }

            .scroll-effect {
                transform: none !important;
            }

            .hero-network-bg {
                display: none;
            }
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-black) 0%, #1a1a00 100%);
            padding: 4rem 2rem;
            text-align: center;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            color: var(--gold-light);
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: -2px;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            color: #888;
            max-width: 700px;
            margin: 0 auto 2rem;
        }

        /* Sarcastic Introduction */
        .sarcastic-intro {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem auto;
            max-width: 800px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            text-align: center;
        }

        .intro-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }

        .intro-title {
            font-size: 1.8rem;
            color: var(--gold-light);
            margin-bottom: 1rem;
        }

        .intro-text {
            color: #bbb;
            font-size: 1.1rem;
        }

        /* Humorous Contact Cards */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 3rem auto;
            padding: 0 2rem;
        }

        .humor-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 2rem;
            border: 1px solid rgba(212, 175, 55, 0.2);
            transition: var(--transition);
            text-align: center;
            position: relative;
            overflow: hidden;
            transform-style: preserve-3d;
            perspective: 1000px;
            cursor: pointer;
        }

        .humor-card:hover {
            transform: translateY(-10px) scale(1.03);
            border-color: var(--luxury-gold);
            box-shadow: 
                0 25px 50px -12px rgba(212, 175, 55, 0.25),
                0 0 0 1px rgba(212, 175, 55, 0.1),
                inset 0 0 0 1px rgba(255, 255, 255, 0.05);
        }
        
        /* Magic Bento Box Effect */
        .humor-card {
            transform: translateZ(0);
            transition: transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1), 
                      box-shadow 0.3s ease, 
                      border-color 0.3s ease;
        }
        
        .humor-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at center, rgba(255, 215, 0, 0.15) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
            z-index: -1;
        }
        
        .humor-card:hover::after {
            opacity: 1;
        }
        
        .humor-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--luxury-gold), var(--gold-light));
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .humor-card:hover::before {
            transform: scaleX(1);
        }

        .card-icon {
            font-size: 2.5rem;
            color: var(--gold-light);
            margin-bottom: 1rem;
            display: block;
        }

        .card-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--gold-light);
        }

        .card-detail {
            color: #aaa;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .card-action {
            color: var(--gold-light);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            background: rgba(255, 215, 0, 0.1);
            transition: var(--transition);
        }

        .card-action:hover {
            background: rgba(255, 215, 0, 0.2);
            padding-right: 1.5rem;
        }

        /* Sarcastic FAQ Section */
        .faq-section {
            background: linear-gradient(135deg, var(--secondary-black) 0%, var(--primary-black) 100%);
            padding: 4rem 2rem;
            margin: 3rem 0;
        }

        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--gold-light);
            margin-bottom: 3rem;
        }

        .faq-item {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 2.5rem;
            border: 1px solid rgba(212, 175, 55, 0.1);
            position: relative;
            overflow: hidden;
            isolation: isolate;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .faq-item::before {
            content: '';
            position: absolute;
            inset: 0;
            margin: auto;
            aspect-ratio: 1;
            background: radial-gradient(circle, #09090b, transparent 85%);
            opacity: 0;
            transition: opacity 800ms cubic-bezier(0.5, 1, 0.89, 1);
            pointer-events: none;
        }
        
        .faq-item:hover::before,
        .faq-item:focus-within::before {
            opacity: 0.3;
        }
        
        /* Crazy Hover Effect for FAQ Items */
        .faq-item::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent 30%, rgba(212, 175, 55, 0.1) 50%, transparent 70%);
            background-size: 200% 200%;
            opacity: 0;
            transition: opacity 0.3s ease, transform 0.3s ease;
            z-index: 1;
            animation: shine 3s infinite;
        }
        
        .faq-item:hover::after {
            opacity: 1;
            transform: scale(1.05);
        }
        
        .faq-item:hover {
            transform: translateY(-5px) rotate(1deg);
            box-shadow: 
                0 10px 30px rgba(212, 175, 55, 0.3),
                0 0 0 2px rgba(212, 175, 55, 0.2),
                inset 0 0 15px rgba(255, 255, 255, 0.1);
            border-color: rgba(212, 175, 55, 0.4);
        }
        
        @keyframes shine {
            0% { background-position: 200% 0%; }
            100% { background-position: -200% 0%; }
        }
        
        /* Ensure content stays on top */
        .faq-item > * {
            position: relative;
            z-index: 2;
        }

        .faq-question {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--gold-light);
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .faq-answer {
            color: #bbb;
            line-height: 1.7;
        }

        /* Contact Form */
        .form-section {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 15px;
            padding: 3rem;
            margin: 3rem auto;
            max-width: 800px;
            border: 1px solid rgba(212, 175, 55, 0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--gold-light);
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 8px;
            color: var(--white);
            font-family: 'Montserrat', sans-serif;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--luxury-gold);
            background: rgba(255, 255, 255, 0.12);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--luxury-gold), var(--gold-light));
            color: var(--primary-black);
            border: none;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            transition: var(--transition);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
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
            color: var(--gold-light);
            text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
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
        
        /* Noticeable Scrolling Effect */
        .scroll-effect {
            transform: translateZ(0);
            will-change: transform;
        }

        @media (max-width: 768px) {
            .scroll-effect {
                transform: none;
                will-change: auto;
            }
        }
        
        /* Footer */
        .footer {
            background: rgba(5, 5, 5, 0.9);
            padding: 2rem 0;
            text-align: center;
            border-top: 1px solid rgba(212, 175, 55, 0.2);
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .footer-section h3,
        .footer-section h4 {
            color: var(--gold-light);
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        .footer-section p {
            color: #aaa;
            margin-bottom: 1rem;
            line-height: 1.6;
        }
        
        .footer-section ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .footer-section ul li {
            margin-bottom: 0.5rem;
        }
        
        .footer-section ul li a {
            color: #aaa;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-section ul li a:hover {
            color: var(--gold-light);
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
            justify-content: flex-start;
            margin-top: 1rem;
        }
        
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: var(--gold-light);
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background: var(--gold-light);
            color: var(--primary-black);
            transform: translateY(-2px);
        }
        
        .footer-bottom {
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }
        
        .footer-bottom p {
            margin: 0;
            color: #777;
            font-size: 0.9rem;
        }
        
        .footer-credits {
            color: #aaa !important;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: #aaa;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--gold-light);
        }

        .copyright {
            color: #777;
            font-size: 0.9rem;
        }

        /* Hamburger Menu */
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
            transition: var(--transition);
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

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 2.8rem;
            }
        }

        @media (max-width: 768px) {
            .nav-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: rgba(10, 10, 10, 0.98);
                flex-direction: column;
                padding: 1rem 0;
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
                z-index: 999;
            }
            
            .nav-menu li {
                margin: 0;
                text-align: center;
            }
            
            .nav-menu a {
                display: block;
                padding: 1rem;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }
            
            .nav-menu li:last-child a {
                border-bottom: none;
            }
            
            .hamburger {
                display: flex;
            }
            
            .nav-menu.active {
                display: flex;
            }
            
            .hero-title {
                font-size: 2.5rem;
                line-height: 1.3;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .contact-grid {
                grid-template-columns: 1fr;
                padding: 0 1rem;
                gap: 1.5rem;
            }
            
            .humor-card {
                padding: 1.5rem;
            }
            
            .card-icon {
                font-size: 2rem;
            }
            
            .card-title {
                font-size: 1.2rem;
            }
            
            .form-section {
                padding: 2rem;
            }
            
            .faq-section {
                padding: 3rem 1rem;
            }
            
            .faq-item {
                padding: 1rem;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 2.2rem;
                line-height: 1.4;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .humor-card {
                padding: 1rem;
            }
            
            .form-section {
                padding: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 1.8rem;
                line-height: 1.4;
                text-align: center;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .contact-grid {
                grid-template-columns: 1fr;
            }
            
            .humor-card {
                padding: 1rem;
            }
            
            .card-icon {
                font-size: 1.8rem;
            }
            
            .faq-section {
                padding: 2rem 0.5rem;
            }
        }
        
        /* Network Background Animation */
        .hero-network-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }
        
        #networkCanvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #0a0a0a;
        }
        
        .network-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(ellipse at center, transparent 0%, rgba(10, 10, 10, 0.7) 70%, rgba(10, 10, 10, 0.9) 100%);
            z-index: 2;
        }
        
        /* Ensure hero content stays on top */
        .hero-section {
            position: relative;
        }
        
        .hero-title, .hero-subtitle {
            position: relative;
            z-index: 3;
        }
        
        /* Animated Text Effects */
        .animated-fade-up {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s ease-out forwards;
        }
        
        .animated-fade-up-delayed {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s ease-out 0.3s forwards;
        }
        
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Gold underline animation */
        .hero-title {
            position: relative;
            display: inline-block;
        }
        
        .hero-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, #d4af37, transparent);
            animation: goldUnderline 1.5s ease-out 0.8s forwards;
        }
        
        @keyframes goldUnderline {
            to {
                width: 100%;
            }
        }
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
                    color: var(--gold-light);
                    text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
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

    <!-- Hero Section -->
    <section class="hero-section">
        <!-- Network Background Animation -->
        <div class="hero-network-bg">
            <canvas id="networkCanvas"></canvas>
            <div class="network-overlay"></div>
        </div>
        
        <h1 class="hero-title animated-fade-up">Contact Us</h1>
        <p class="hero-subtitle animated-fade-up-delayed">Connecting with the future of diplomacy</p>
    </section>

    <!-- Sarcastic Introduction -->
    <div class="sarcastic-intro scroll-effect" data-scroll-speed="0.15">
        <div class="intro-icon">🙄</div>
        <h2 class="intro-title">Why This Page Exists</h2>
        <p class="intro-text">
            Honestly, we're not sure either. But here we are, maintaining this digital monument to human redundancy. 
            Feel free to use it if you must, though we suspect you'll figure it out without our "help."
        </p>
    </div>

    <!-- Humorous Contact Methods -->
    <div class="contact-grid">
        <div class="humor-card scroll-effect" data-scroll-speed="0.1">
            <div class="card-icon">📧</div>
            <h3 class="card-title">Email (If You Must)</h3>
            <p class="card-detail">mun2026@organization.org</p>
            <p class="card-detail">We'll pretend to be surprised when you finally email us</p>
            <a href="mailto:mun2026@organization.org" class="card-action">
                <span>Send Email</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
        <div class="humor-card scroll-effect" data-scroll-speed="0.15">
            <div class="card-icon">📞</div>
            <h3 class="card-title">Phone (Ancient Technology)</h3>
            <p class="card-detail">+91 98765 43210</p>
            <p class="card-detail">Voice communication? How delightfully retro of you</p>
            <a href="tel:+919876543210" class="card-action">
                <span>Call Now</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
        <div class="humor-card scroll-effect" data-scroll-speed="0.2">
            <div class="card-icon">📍</div>
            <h3 class="card-title">Physical Location</h3>
            <p class="card-detail">International Convention Center<br>Mumbai, Maharashtra 400001</p>
            <p class="card-detail">Yes, we still exist in the physical realm too</p>
            <a href="#" class="card-action">
                <span>View Map</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <!-- Sarcastic FAQ Section -->
    <section class="faq-section">
        <div class="faq-container">
            <h2 class="section-title">FAQ (Because You Asked)</h2>
            
            <div class="faq-item scroll-effect" data-scroll-speed="0.05">
                <div class="faq-question">
                    <i class="fas fa-question-circle"></i>
                    Why do you need our contact info?
                </div>
                <div class="faq-answer">
                    Excellent question! We're honestly not sure. But since you're here anyway, 
                    might as well make use of this page that probably cost someone actual money to create.
                </div>
            </div>
            
            <div class="faq-item scroll-effect" data-scroll-speed="0.08">
                <div class="faq-question">
                    <i class="fas fa-question-circle"></i>
                    Will anyone actually respond to my message?
                </div>
                <div class="faq-answer">
                    Shockingly, yes! We have actual humans monitoring these channels. 
                    Though we can't promise they'll be thrilled about it.
                </div>
            </div>
            
            <div class="faq-item scroll-effect" data-scroll-speed="0.1">
                <div class="faq-question">
                    <i class="fas fa-question-circle"></i>
                    Is this really necessary in the age of social media?
                </div>
                <div class="faq-answer">
                    Technically no, but apparently someone's boss insisted on having a "professional" 
                    contact page. Don't blame us for corporate bureaucracy.
                </div>
            </div>
            
            <div class="faq-item scroll-effect" data-scroll-speed="0.12">
                <div class="faq-question">
                    <i class="fas fa-question-circle"></i>
                    What's the response time?
                </div>
                <div class="faq-answer">
                    Faster than you'd expect, slower than you'd hope. We're volunteers, not customer service robots. 
                    But we do care (somewhat) about our reputation.
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form -->
    <div class="form-section">
        <h2 class="section-title">Send Us a Message</h2>
        <p style="text-align: center; color: #aaa; margin-bottom: 2rem;">
            Because apparently typing is easier than figuring things out yourself
        </p>
        
        <form id="contactForm">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Name (We'll Pretend We Care)</label>
                        <input type="text" class="form-control" name="name" placeholder="Enter your name" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Email (Digital Calling Card)</label>
                        <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Subject (Make It Sound Important)</label>
                <input type="text" class="form-control" name="subject" placeholder="What's this about?">
            </div>
            
            <div class="form-group">
                <label class="form-label">Message (The Part Where You Actually Type)</label>
                <textarea class="form-control" name="message" rows="5" placeholder="Type your message here..." required></textarea>
            </div>
            
            <!-- Error display area -->
            <div id="formErrors" class="alert alert-danger" style="display: none; margin-bottom: 1rem;"></div>
            
            <!-- Success message area -->
            <div id="formSuccess" class="alert alert-success" style="display: none; margin-bottom: 1rem;"></div>
            
            <button type="submit" class="btn-submit">
                Submit (Because You Have To)
            </button>
        </form>
    </div>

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
                        <li><a href="index.php#committee-carousel">Committees</a></li>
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

    <script>
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const isSmallScreen = window.matchMedia('(max-width: 768px)').matches;
        const allowMotion = !prefersReducedMotion;

        // Handle contact form submission with AJAX
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const formData = new FormData(form);
            const btn = form.querySelector('.btn-submit');
            const originalBtnText = btn.textContent;
            const errorDiv = document.getElementById('formErrors');
            const successDiv = document.getElementById('formSuccess');
            
            // Hide previous messages
            errorDiv.style.display = 'none';
            successDiv.style.display = 'none';
            
            // Show loading state
            btn.textContent = 'Processing your inevitable inquiry...';
            btn.disabled = true;
            
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 10000); // 10 second timeout
            
            // Send AJAX request
            fetch('contact_handler.php', {
                method: 'POST',
                body: formData,
                signal: controller.signal
            })
            .finally(() => {
                clearTimeout(timeoutId);
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Success case
                    successDiv.textContent = data.message;
                    successDiv.style.display = 'block';
                    
                    btn.textContent = 'Message Sent Successfully!';
                    btn.style.background = 'linear-gradient(135deg, #4CAF50, #45a049)';
                    
                    // Reset form
                    form.reset();
                    
                    // Reset button after delay
                    setTimeout(() => {
                        btn.textContent = originalBtnText;
                        btn.style.background = '';
                        btn.disabled = false;
                        successDiv.style.display = 'none';
                    }, 3000);
                } else {
                    // Error case
                    let errorMessage = data.message || 'An error occurred';
                    
                    if (data.errors && Array.isArray(data.errors)) {
                        errorMessage += '\n\n' + data.errors.join('\n');
                    }
                    
                    errorDiv.innerHTML = errorMessage.replace(/\n/g, '<br>');
                    errorDiv.style.display = 'block';
                    
                    btn.textContent = 'Try Again';
                    btn.style.background = 'linear-gradient(135deg, #f44336, #d32f2f)';
                    btn.disabled = false;
                    
                    // Reset error button after delay
                    setTimeout(() => {
                        btn.textContent = originalBtnText;
                        btn.style.background = '';
                    }, 3000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                
                // More detailed error message
                let errorMessage = 'Network error. Please check your connection and try again.';
                
                // Check if it's a network error vs server error
                if (error.name === 'TypeError' && error.message.includes('fetch')) {
                    errorMessage = 'Unable to connect to the server. Please check your internet connection.';
                } else if (error.status === 0) {
                    errorMessage = 'Server connection failed. Please make sure the server is running.';
                }
                
                errorDiv.textContent = errorMessage;
                errorDiv.style.display = 'block';
                
                btn.textContent = 'Network Error';
                btn.style.background = 'linear-gradient(135deg, #f44336, #d32f2f)';
                btn.disabled = false;
                
                setTimeout(() => {
                    btn.textContent = originalBtnText;
                    btn.style.background = '';
                }, 3000);
            });
        });
        // Network Background Animation (optimized)
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('networkCanvas');
            if (!canvas) return;

            if (!allowMotion) {
                return;
            }

            const ctx = canvas.getContext('2d');
            let viewWidth = 0;
            let viewHeight = 0;
            let dpr = 1;
            let lastFrame = 0;
            const targetFps = isSmallScreen ? 24 : 40;
            const frameInterval = 1000 / targetFps;
            let isInView = true;
            let animationId = null;

            function resizeCanvas() {
                const rect = canvas.getBoundingClientRect();
                viewWidth = rect.width;
                viewHeight = rect.height;
                dpr = Math.min(window.devicePixelRatio || 1, 1.25);
                canvas.width = Math.floor(viewWidth * dpr);
                canvas.height = Math.floor(viewHeight * dpr);
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            }

            const config = {
                nodeCount: isSmallScreen ? 24 : 36,
                connectionDistance: isSmallScreen ? 120 : 160,
                nodeSpeed: isSmallScreen ? 0.18 : 0.25,
                lineWidth: 0.7,
                nodeSize: isSmallScreen ? 2 : 2.5,
                parallaxStrength: 10
            };

            const goldColors = {
                primary: '#d4af37',
                light: 'rgba(255, 215, 0, 0.9)',
                line: 'rgba(212, 175, 55, 0.55)'
            };

            const mouse = { x: null, y: null, active: false };

            canvas.addEventListener('pointermove', (event) => {
                if (!window.matchMedia('(pointer: fine)').matches) return;
                const rect = canvas.getBoundingClientRect();
                mouse.x = event.clientX - rect.left;
                mouse.y = event.clientY - rect.top;
                mouse.active = true;
            }, { passive: true });

            canvas.addEventListener('pointerleave', () => {
                mouse.active = false;
            });

            class Node {
                constructor() {
                    this.reset();
                    this.pulse = Math.random() * Math.PI * 2;
                }

                reset() {
                    this.x = Math.random() * viewWidth;
                    this.y = Math.random() * viewHeight;
                    this.vx = (Math.random() - 0.5) * config.nodeSpeed;
                    this.vy = (Math.random() - 0.5) * config.nodeSpeed;
                    this.size = Math.random() * config.nodeSize + 1;
                    this.opacity = Math.random() * 0.5 + 0.3;
                }

                update() {
                    this.x += this.vx;
                    this.y += this.vy;

                    if (this.x < -20 || this.x > viewWidth + 20 ||
                        this.y < -20 || this.y > viewHeight + 20) {
                        this.reset();
                    }

                    this.pulse += 0.015;
                    this.currentSize = this.size + Math.sin(this.pulse) * 0.5;

                    if (mouse.active) {
                        const dx = (mouse.x - this.x) / Math.max(1, viewWidth);
                        const dy = (mouse.y - this.y) / Math.max(1, viewHeight);
                        this.x += dx * (config.parallaxStrength * 0.02);
                        this.y += dy * (config.parallaxStrength * 0.02);
                    }
                }

                draw() {
                    const gradient = ctx.createRadialGradient(
                        this.x, this.y, 0,
                        this.x, this.y, this.currentSize * 3
                    );
                    gradient.addColorStop(0, goldColors.light);
                    gradient.addColorStop(1, 'rgba(0, 0, 0, 0)');

                    ctx.beginPath();
                    ctx.fillStyle = gradient;
                    ctx.globalAlpha = this.opacity;
                    ctx.arc(this.x, this.y, this.currentSize, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.globalAlpha = 1;
                }
            }

            let nodes = [];

            function createNodes() {
                nodes = [];
                for (let i = 0; i < config.nodeCount; i++) {
                    nodes.push(new Node());
                }
            }

            function drawConnections() {
                for (let i = 0; i < nodes.length; i++) {
                    for (let j = i + 1; j < nodes.length; j++) {
                        const a = nodes[i];
                        const b = nodes[j];
                        const dx = a.x - b.x;
                        const dy = a.y - b.y;
                        const dist = Math.sqrt(dx * dx + dy * dy);

                        if (dist < config.connectionDistance) {
                            const alpha = 1 - dist / config.connectionDistance;
                            ctx.beginPath();
                            ctx.moveTo(a.x, a.y);
                            ctx.lineTo(b.x, b.y);
                            ctx.strokeStyle = goldColors.line;
                            ctx.globalAlpha = alpha * 0.35;
                            ctx.lineWidth = config.lineWidth;
                            ctx.stroke();
                            ctx.globalAlpha = 1;
                        }
                    }
                }
            }

            function animate(timestamp) {
                if (document.hidden || !isInView) {
                    animationId = null;
                    return;
                }

                if (timestamp - lastFrame < frameInterval) {
                    animationId = requestAnimationFrame(animate);
                    return;
                }
                lastFrame = timestamp;

                ctx.fillStyle = 'rgba(10, 10, 10, 0.18)';
                ctx.fillRect(0, 0, viewWidth, viewHeight);

                drawConnections();
                nodes.forEach(node => {
                    node.update();
                    node.draw();
                });

                animationId = requestAnimationFrame(animate);
            }

            function startAnimation() {
                if (!animationId) {
                    lastFrame = 0;
                    animationId = requestAnimationFrame(animate);
                }
            }

            resizeCanvas();
            createNodes();
            startAnimation();

            window.addEventListener('resize', () => {
                resizeCanvas();
                createNodes();
            });

            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) {
                    startAnimation();
                }
            });

            const heroSection = document.querySelector('.hero-section');
            if ('IntersectionObserver' in window && heroSection) {
                const observer = new IntersectionObserver((entries) => {
                    isInView = entries[0]?.isIntersecting ?? true;
                    if (isInView) {
                        startAnimation();
                    }
                }, { threshold: 0.1 });
                observer.observe(heroSection);
            }
        });

        /* Loader Styles */
                
                
                /* Magic Bento Box Tilt Effect for Contact Cards */
                document.addEventListener('DOMContentLoaded', function() {
                    if (!allowMotion || !window.matchMedia('(pointer: fine)').matches) return;
            const cards = document.querySelectorAll('.humor-card');
            
            cards.forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const cardRect = card.getBoundingClientRect();
                    const x = e.clientX - cardRect.left;
                    const y = e.clientY - cardRect.top;
                    
                    const centerX = cardRect.width / 2;
                    const centerY = cardRect.height / 2;
                    
                    const rotateY = (x - centerX) / 25; // Reduced sensitivity
                    const rotateX = (centerY - y) / 25; // Inverted for natural feel
                    
                    card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.03, 1.03, 1.03)`;
                });
                
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
                });
            });
        });
        
        /* Mobile menu toggle functionality */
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
        
        // Noticeable Scrolling Effect (throttled)
        document.addEventListener('DOMContentLoaded', function() {
            if (!allowMotion || isSmallScreen) return;
            const elements = document.querySelectorAll('.scroll-effect, .humor-card, .faq-item, .sarcastic-intro');
            let ticking = false;

            function updateScrollEffect() {
                const scrolled = window.pageYOffset;

                elements.forEach((element) => {
                    const speed = parseFloat(element.getAttribute('data-scroll-speed')) || 0.15;
                    const yPos = -(scrolled * speed);
                    element.style.transform = `translateY(${yPos}px)`;
                });
            }

            function onScroll() {
                if (ticking) return;
                ticking = true;
                requestAnimationFrame(() => {
                    updateScrollEffect();
                    ticking = false;
                });
            }

            window.addEventListener('scroll', onScroll, { passive: true });
            updateScrollEffect();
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