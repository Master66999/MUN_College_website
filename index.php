<?php
// Gupta MUN 2026 - Main Page
$page_title = "MUN 2026 - United Nations Model Conference";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="style2.css">
    <link rel="stylesheet" href="loader.css">
    <link rel="stylesheet" href="navbar.css">
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,400;0,600;0,700;1,400&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Inter:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --bg: #0a0a0a;
            --text: #f5f5f5;
            --accent: #FFD700;
            --gold-dark: #B8860B;
            --gold-light: #FCEEAC;
            --muted: rgba(245, 245, 245, 0.6);
            --glass: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 215, 0, 0.2);
            --ocean: #0a0a0a;
            --sphere: #d4af37;
            --graticule: rgba(212, 175, 55, 0.25);
            --land: #1a1a1a;
            --arc: #f5c542;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 6rem;
        }

        body {
            
            background: var(--bg);
            color: var(--text);
            font-family: "Crimson Text", serif;
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            * { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; }
        }

        h1, h2, h3, h4, h5, h6,
        .font-header {
            font-family: "Playfair Display", serif;
        }

        ::selection {
            background: var(--accent);
            color: #0a0a0a;
        }

        /* Scrollbar */
        * {
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 215, 0, 0.3) transparent;
        }

        *::-webkit-scrollbar { width: 6px; height: 6px; }
        *::-webkit-scrollbar-track { background: transparent; }
        *::-webkit-scrollbar-thumb {
            background: rgba(255, 215, 0, 0.3);
            border-radius: 999px;
        }
        *::-webkit-scrollbar-thumb:hover { background: rgba(255, 215, 0, 0.8); }

        /* Loader (globe) */
        /* Hero */
        .mun-hero {
            position: relative;
            min-height: 100vh;
            overflow: hidden;
            background-color: var(--bg);
        }

        .mun-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 2;
            background-image:
                radial-gradient(circle, rgba(255, 255, 255, 0.55) 0 1px, rgba(0, 0, 0, 0) 2px),
                radial-gradient(circle, rgba(212, 175, 55, 0.6) 0 1px, rgba(0, 0, 0, 0) 2px),
                radial-gradient(circle, rgba(249, 226, 156, 0.45) 0 1px, rgba(0, 0, 0, 0) 2px);
            background-size: 120px 120px, 180px 180px, 240px 240px;
            background-position: 10% 100%, 50% 120%, 80% 110%;
            opacity: 0.6;
            animation: sparkleRise 12s linear infinite, sparkleBlink 6.5s ease-in-out infinite;
            filter: drop-shadow(0 0 2px rgba(212, 175, 55, 0.25));
        }

        @keyframes sparkleRise {
            0% { transform: translateY(20%); }
            100% { transform: translateY(-20%); }
        }

        @keyframes sparkleBlink {
            0%, 68% {
                opacity: 0.35;
                filter: drop-shadow(0 0 2px rgba(212, 175, 55, 0.25));
            }
            72% {
                opacity: 0.95;
                filter: drop-shadow(0 0 10px rgba(249, 226, 156, 0.75));
            }
            76% {
                opacity: 0.25;
                filter: drop-shadow(0 0 3px rgba(212, 175, 55, 0.35));
            }
            80% {
                opacity: 0.85;
                filter: drop-shadow(0 0 12px rgba(212, 175, 55, 0.85));
            }
            100% {
                opacity: 0.35;
                filter: drop-shadow(0 0 2px rgba(212, 175, 55, 0.25));
            }
        }

        .mun-globe-canvas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0.75;
            z-index: 1;
            pointer-events: auto;
            cursor: grab;
            filter: none;
            contain: layout paint;
        }

        @media (min-width: 1024px) {
            .mun-globe-canvas {
                inset: auto;
                width: 730px;
                height: 730px;
                left: 50%;
                top: 50%;
                transform: translate(-50%, -50%);
            }
        }

        .mun-hero-content {
            pointer-events: none;
        }

        .mun-hero-actions {
            pointer-events: auto;
        }

        @keyframes mun-rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .mun-date-tag {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 4px 16px;
            border-radius: 9999px;
            border: 1px solid rgba(255, 215, 0, 0.30);
            background: rgba(255, 215, 0, 0.05);
            backdrop-filter: blur(10px);
            color: var(--accent);
            letter-spacing: 0.2em;
            text-transform: uppercase;
            font-weight: 600;
            font-size: 12px;
        }

        .mun-hero-sub {
            max-width: 672px;
            margin-left: auto;
            margin-right: auto;
            font-family: "Crimson Text", serif;
            color: rgba(245, 245, 245, 0.70);
            font-weight: 300;
        }

        @media (max-width: 768px) {
            .mun-hero {
                min-height: 92vh;
            }

            .mun-globe-canvas {
                width: 120%;
                height: 120%;
                left: 50%;
                top: 50%;
                transform: translate(-50%, -50%);
                opacity: 0.6;
            }

            .mun-hero-content {
                padding-top: 3rem;
                padding-bottom: 4rem;
            }

            .mun-hero h1 span {
                font-size: clamp(2.2rem, 9vw, 3.4rem);
                line-height: 1.05;
                letter-spacing: 0.02em;
            }

            .mun-hero-sub {
                font-size: 1rem;
                line-height: 1.6;
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }

            .mun-hero-actions {
                gap: 1rem;
            }

            .mun-btn {
                width: 100%;
                max-width: 320px;
                padding: 14px 24px;
            }
        }

        .mun-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border-radius: 9999px;
            padding: 16px 32px;
            transition: transform 300ms ease, box-shadow 300ms ease, background 300ms ease, border-color 300ms ease;
            font-family: "Playfair Display", serif;
            font-size: 18px;
        }

        .mun-btn-primary {
            position: relative;
            overflow: hidden;
            background: var(--accent);
            color: #0a0a0a;
            font-weight: 700;
        }

        .mun-btn-primary::before {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 120%;
            height: 100%;
            background: rgba(255, 255, 255, 0.25);
            transform: skewX(-18deg);
            transition: left 300ms ease;
        }

        .mun-btn-primary:hover::before { left: 130%; }
        .mun-btn-primary:hover { box-shadow: 0 18px 55px rgba(255, 215, 0, 0.25); transform: translateY(-2px); }

        .mun-btn-secondary {
            background: transparent;
            border: 1px solid rgba(255, 215, 0, 0.30);
            color: var(--accent);
            font-weight: 400;
            letter-spacing: 0.02em;
        }

        .mun-btn-secondary:hover { background: rgba(255, 215, 0, 0.10); transform: translateY(-2px); }
        .mun-btn-primary:focus-visible,
        .mun-btn-secondary:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 4px;
        }

        .mun-scroll {
            position: absolute;
            left: 50%;
            bottom: 48px; /* bottom-12 */
            transform: translateX(-50%);
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            z-index: 3;
            animation: mun-scroll-bounce 2s ease-in-out infinite;
        }

        .mun-scroll-text {
            font-size: 10px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(255, 215, 0, 0.50);
        }

        body.is-scrolling .mun-hero::before,
        body.is-scrolling .mun-scroll {
            animation-play-state: paused;
        }

        body.reduced-effects .mun-hero::before {
            animation: none;
            opacity: 0.25;
            filter: none;
        }

        body.reduced-effects .mun-globe-canvas {
            filter: none;
            opacity: 0.6;
        }

        body.reduced-effects .mun-scroll {
            animation: none;
        }

        @keyframes mun-scroll-bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
            40% { transform: translateX(-50%) translateY(-10px); }
            60% { transform: translateX(-50%) translateY(-5px); }
        }

        /* Hide main content initially */
        .main-content {
            opacity: 0;
            transition: opacity 0.5s ease-in-out;
        }
        
        .main-content.show {
            opacity: 1;
        }
        
        /* Advanced Hero Section Styles */
        .hero {
            position: relative;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: linear-gradient(135deg, var(--primary-black) 0%, var(--secondary-black) 100%);
        }
        
        .hero-bg-video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }
        
        .hero-bg-video video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.3;
        }
        
        .hero-video-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at center, transparent 0%, rgba(10, 10, 10, 0.8) 70%, rgba(10, 10, 10, 0.95) 100%),
                      linear-gradient(45deg, rgba(212, 175, 55, 0.1) 0%, transparent 50%);
            z-index: 2;
        }
        
        .particles-canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 3;
            pointer-events: none;
        }
        
        .hero-glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 2;
            opacity: 0.3;
        }
        
        .hero-glow-main {
            width: 50vw;
            height: 50vw;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: radial-gradient(circle, var(--luxury-gold) 0%, transparent 70%);
            animation: glow-pulse 6s ease-in-out infinite alternate;
        }
        
        .hero-glow-secondary {
            width: 30vw;
            height: 30vw;
            top: 20%;
            right: 10%;
            background: radial-gradient(circle, var(--gold-light) 0%, transparent 70%);
            animation: glow-pulse 8s ease-in-out infinite 1s alternate;
        }
        
        .hero-glow-tertiary {
            width: 25vw;
            height: 25vw;
            bottom: 15%;
            left: 15%;
            background: radial-gradient(circle, var(--luxury-gold) 0%, transparent 70%);
            animation: glow-pulse 7s ease-in-out infinite 2s alternate;
        }
        
        @keyframes glow-pulse {
            0% { opacity: 0.1; transform: translate(-50%, -50%) scale(1); }
            100% { opacity: 0.4; transform: translate(-50%, -50%) scale(1.2); }
        }
        
        .hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
            max-width: 1000px;
            padding: 0 2rem;
            animation: fadeInUp 1s ease-out;
        }
        
        .hero-badge {
            display: inline-block;
            padding: 0.5rem 1.5rem;
            background: rgba(212, 175, 55, 0.15);
            border: 1px solid var(--luxury-gold);
            border-radius: 30px;
            margin-bottom: 2rem;
            animation: badgeFloat 3s ease-in-out infinite;
        }
        
        .badge-text {
            color: var(--luxury-gold);
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        
        .hero-title {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .title-line-1, .title-line-3 {
            font-size: 1.8rem;
            color: var(--white);
            margin-bottom: 0.5rem;
            font-weight: 400;
            letter-spacing: 1px;
        }
        
        .title-line-2 {
            font-size: 3.5rem;
            margin: 0.5rem 0;
            background: linear-gradient(90deg, var(--white), var(--luxury-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.1;
            text-shadow: 0 0 20px rgba(212, 175, 55, 0.3);
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            color: var(--light-gray);
            margin-bottom: 3rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            animation: fadeIn 1.5s ease-out 0.5s both;
        }
        
        .hero-cta-container {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-bottom: 2.5rem;
            flex-wrap: wrap;
        }
        
        .hero-cta-primary {
            background: linear-gradient(90deg, var(--luxury-gold), var(--gold-light));
            color: var(--primary-black);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1.2rem 2.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.4);
        }
        
        .hero-cta-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.6);
        }
        
        .hero-cta-secondary {
            background: transparent;
            color: var(--luxury-gold);
            border: 2px solid var(--luxury-gold);
            display: flex;
            align-items: center;
            padding: 1.2rem 2.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .hero-cta-secondary:hover {
            background: var(--luxury-gold);
            color: var(--primary-black);
            transform: translateY(-5px);
        }
        
        .cta-text {
            font-size: 1.1rem;
        }
        
        .cta-icon {
            font-size: 1.5rem;
            transition: transform 0.3s ease;
        }
        
        .hero-cta-primary:hover .cta-icon {
            transform: translateX(5px);
        }
        
        .hero-social-proof {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }
        
        .proof-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--light-gray);
            font-size: 0.9rem;
        }
        
        .proof-item i {
            color: var(--luxury-gold);
        }
        
        .scroll-indicator {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            z-index: 15;
            animation: scrollBounce 2s infinite;
        }
        
        .mouse-scroll {
            width: 30px;
            height: 50px;
            border: 2px solid var(--white);
            border-radius: 20px;
            display: flex;
            justify-content: center;
        }
        
        .mouse-wheel {
            width: 4px;
            height: 8px;
            background: var(--luxury-gold);
            border-radius: 2px;
            margin-top: 8px;
            animation: mouseScroll 2s infinite;
        }
        
        .scroll-text {
            color: var(--light-gray);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        @keyframes mouseScroll {
            0% { transform: translateY(0); opacity: 1; }
            50% { transform: translateY(10px); opacity: 0.5; }
            100% { transform: translateY(0); opacity: 1; }
        }
        
        @keyframes scrollBounce {
            0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
            40% { transform: translateX(-50%) translateY(-10px); }
            60% { transform: translateX(-50%) translateY(-5px); }
        }
        
        .floating-element {
            position: absolute;
            z-index: 5;
            font-size: 1.5rem;
            color: rgba(212, 175, 55, 0.2);
            animation: float 6s ease-in-out infinite;
            opacity: 0.5;
        }
        
        .elem-1 {
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .elem-2 {
            top: 60%;
            right: 15%;
            animation-delay: 1s;
        }
        
        .elem-3 {
            bottom: 30%;
            left: 20%;
            animation-delay: 2s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(10deg); }
        }
        
        @keyframes badgeFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    <script src="https://d3js.org/d3.v7.min.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>

</head>
<body>
    
    <?php include 'loader.php'; ?>
    <?php include 'navbar.php'; ?>
    <!-- Main Content Container -->
    <div id="mainContent" class="main-content">
        <!-- Hero (dark, formal) -->
        <section id="home" class="mun-hero pt-28 md:pt-32">
            <canvas id="globeCanvas" class="mun-globe-canvas" aria-hidden="true"></canvas>

            <div class="mx-auto max-w-7xl px-6">
                <div class="relative z-10 mx-auto max-w-5xl text-center py-20 md:py-28 mun-hero-content">
                    <div class="mb-6">
                        <span class="mun-date-tag text-xs md:text-sm">15 Mar 2026 • Mumbai, India</span>
                    </div>

                    <h1 class="mb-8">
                        <span class="block font-header font-bold leading-tight text-5xl md:text-7xl lg:text-9xl text-[var(--text)]">UNITED NATIONS</span>
                        <span class="block font-header font-bold italic leading-tight text-5xl md:text-7xl lg:text-9xl bg-gradient-to-r from-[var(--gold-dark)] via-[var(--accent)] to-[var(--gold-dark)] bg-clip-text text-transparent">Model Conference</span>
                    </h1>

                    <p class="mun-hero-sub text-lg md:text-2xl leading-relaxed mb-12">
                        Where Future Leaders Shape Tomorrow's World
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-6 mun-hero-actions">
                        <a href="register.php" class="mun-btn mun-btn-primary">
                            <span style="position: relative; z-index: 1;">Join Delegation</span>
                        </a>
                        <a href="index.php#committees" class="mun-btn mun-btn-secondary">View Committees</a>
                    </div>
                </div>
            </div>

            <a href="index.php#about" class="mun-scroll" aria-label="Scroll to Explore">
                <div class="mun-scroll-text">Scroll to Explore</div>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="rgba(255,215,0,0.5)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m6 9 6 6 6-6"></path>
                </svg>
            </a>
        </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="max-w-[1400px] mx-auto grid grid-cols-1 xl:grid-cols-12 gap-12 items-center py-20 px-4">
            
            <!-- Left Content: 4 Columns -->
            <div class="xl:col-span-4 space-y-6">
                <header>
                    <h2 class="text-3xl md:text-4xl font-header font-bold tracking-widest uppercase">
                        About The <span class="text-shine">Event</span>
                    </h2>
                    <div class="gold-line"></div>
                </header>

                <div class="space-y-4 text-gray-400 text-base md:text-lg leading-relaxed font-light">
                    <p>
                        <span class="text-gold font-semibold">Modern United Nations (MUN)</span> is a prestigious educational simulation where students role-play delegates to the United Nations.
                    </p>
                    <p>
                        This premier intercollege event brings together brilliant minds from across the nation to debate global issues and develop diplomatic skills.
                    </p>
                    <p>
                        Participants will navigate the complexities of international diplomacy while representing assigned countries in various UN committees.
                    </p>
                </div>
            </div>

            <!-- Right Content: 8 Columns (Boxes Horizontally) -->
            <div class="xl:col-span-8">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    
                    <!-- Card 1 -->
                    <div class="glass-card p-8 rounded-xl flex flex-col items-center justify-center text-center bg-gradient-to-br from-gray-900 to-black border border-yellow-700/20">
                        <i class="fas fa-university text-gold/60 text-xl mb-4"></i>
                        <div class="text-5xl mb-1 stat-number font-numbers text-white">
                            <span class="counter" data-target="50">50</span>+
                        </div>
                        <div class="text-gray-500 font-light tracking-widest uppercase text-[10px]">Colleges</div>
                    </div>

                    <!-- Card 2 -->
                    <div class="glass-card p-8 rounded-xl flex flex-col items-center justify-center text-center bg-gradient-to-br from-gray-900 to-black border border-yellow-700/20">
                        <i class="fas fa-users text-gold/60 text-xl mb-4"></i>
                        <div class="text-5xl mb-1 stat-number font-numbers text-white">
                            <span class="counter" data-target="200">200</span>+
                        </div>
                        <div class="text-gray-500 font-light tracking-widest uppercase text-[10px]">Delegates</div>
                    </div>

                    <!-- Card 3 -->
                    <div class="glass-card p-8 rounded-xl flex flex-col items-center justify-center text-center bg-gradient-to-br from-gray-900 to-black border border-yellow-700/20">
                        <i class="fas fa-gavel text-gold/60 text-xl mb-4"></i>
                        <div class="text-5xl mb-1 stat-number font-numbers text-white">
                            <span class="counter" data-target="8">8</span>
                        </div>
                        <div class="text-gray-500 font-light tracking-widest uppercase text-[10px]">Committees</div>
                    </div>

                </div>
            </div>
        </div>
        
        <style>
            .font-header {
                font-family: 'Cinzel', serif;
            }
            
            .font-numbers {
                font-family: 'Bodoni Moda', serif;
                font-weight: 700;
            }
            
            .glass-card {
                background: rgba(255, 255, 255, 0.02);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(212, 175, 55, 0.12);
                transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            }
            
            .glass-card:hover {
                transform: translateY(-5px);
                border-color: rgba(212, 175, 55, 0.4);
                background: rgba(212, 175, 55, 0.04);
            }
            
            .stat-number {
                color: #ffffff;
                transition: color 0.5s ease;
                cursor: default;
            }
            
            .stat-number:hover {
                color: #D4AF37;
                text-shadow: 0 0 15px rgba(212, 175, 55, 0.3);
            }
            
            .gold-line {
                height: 2px;
                width: 50px;
                background: #D4AF37;
                margin-top: 0.5rem;
                border-radius: 2px;
            }
            
            .text-shine {
                background: linear-gradient(to right, #D4AF37 20%, #F9E29C 40%, #F9E29C 60%, #D4AF37 80%);
                background-size: 200% auto;
                color: #000;
                background-clip: text;
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                animation: shine 5s linear infinite;
            }
            
            @keyframes shine {
                to { background-position: 200% center; }
            }
            
            .text-gold { color: #D4AF37; }
        </style>
        
        <script>
            // Initialize counters when the section comes into view
            document.addEventListener('DOMContentLoaded', function() {
                const aboutSection = document.getElementById('about');
                
                // Simple function to start counting
                const startCounter = (element) => {
                    const target = +element.getAttribute('data-target');
                    const duration = 2000; // ms
                    const step = target / (duration / 16); // approx 60fps
                    let current = 0;
                    
                    const timer = setInterval(() => {
                        current += step;
                        if (current >= target) {
                            element.textContent = target + '+';
                            clearInterval(timer);
                        } else {
                            element.textContent = Math.floor(current) + (element.textContent.includes('+') ? '+' : '');
                        }
                    }, 16);
                };
                
                // Start counters when the section is in view
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const counters = entry.target.querySelectorAll('.counter');
                            counters.forEach(counter => {
                                // Only start if it hasn't started already
                                if (!counter.dataset.started) {
                                    counter.dataset.started = 'true';
                                    startCounter(counter);
                                }
                            });
                            observer.disconnect(); // Only run once
                        }
                    });
                }, { threshold: 0.5 });
                
                observer.observe(aboutSection);
            });
        </script>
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

    <script src="cookie_utils.js" defer></script>
    <script src="globe.js" defer></script>
    <script src="script2.js" defer></script>
    <script>
        // Smooth scroll to section when anchor links are used (e.g. from other pages)
        document.addEventListener('DOMContentLoaded', function () {
            if (window.location.hash) {
                var target = document.querySelector(window.location.hash);
                if (target) setTimeout(function () { target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 100);
            }
        });
        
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
        
        // Show loader initially
        document.addEventListener('DOMContentLoaded', function() {
            const loader = document.querySelector('.loader');
            if (loader) {
                loader.classList.add('show');
                
                // Hide loader after a short delay to show content
                setTimeout(() => {
                    loader.classList.remove('show');
                    
                    // Show main content
                    const mainContent = document.getElementById('mainContent');
                    if (mainContent) {
                        mainContent.classList.add('show');
                    }
                }, 1000); // 1 second delay
            }
        });
        
    </script>
    </div> <!-- End of main-content -->
</body>
</html>