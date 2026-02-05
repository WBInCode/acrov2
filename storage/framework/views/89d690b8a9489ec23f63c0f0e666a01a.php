<?php $__env->startSection('title', 'Acro Clinic - Szkoła Mistrzów'); ?>

<?php $__env->startSection('content'); ?>
<!-- Complete Landing CSS - Self-contained, no external dependencies -->
<style>
    /* ========== ROOT VARIABLES ========== */
    .msc-landing {
        --gold: #D4AF37;
        --gold-light: #F5D76E;
        --gold-dark: #B8962E;
        --gold-glow: rgba(212, 175, 55, 0.3);
        --black: #000;
        --surface: #0a0a0a;
        --white: #fff;
        --gray-100: #eee;
        --gray-300: #aaa;
        --gray-500: #777;
        --gray-700: #444;
    }
    
    /* ========== BASE RESET ========== */
    .msc-landing,
    .msc-landing * {
        box-sizing: border-box;
    }
    
    .msc-landing {
        background: transparent;
        color: var(--gray-100);
        font-family: 'Roboto', -apple-system, BlinkMacSystemFont, sans-serif;
        line-height: 1.6;
    }
    
    /* Body styles for landing */
    .msc-landing-body {
        background: linear-gradient(to bottom, 
            #000 0%, 
            #0a0a0a 30%, 
            #050505 60%, 
            #020202 85%, 
            #000 100%
        );
        background-attachment: fixed;
        margin: 0;
        padding: 0;
        min-height: 100vh;
    }
    
    /* ========== TYPOGRAPHY ========== */
    .msc-landing h1, .msc-landing h2, .msc-landing h3,
    .msc-landing h4, .msc-landing h5, .msc-landing h6 {
        font-family: 'Roboto', sans-serif;
        font-weight: 600;
        color: var(--white);
        margin: 0;
        line-height: 1.2;
    }
    
    .msc-landing p {
        margin: 0;
        color: var(--gray-300);
    }
    
    .msc-landing a {
        text-decoration: none;
        transition: all 0.3s ease;
    }

    /* ========== NAVIGATION ========== */
    .msc-l-nav {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        background: rgba(0, 0, 0, 0.95);
        border-bottom: 1px solid rgba(212, 175, 55, 0.15);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }
    
    .msc-nav-container {
        width: 100%;
        max-width: 1200px;
        padding: 0 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .msc-l-brand {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .msc-l-brand-logo {
        height: 50px;
        width: auto;
        filter: drop-shadow(0 0 8px var(--gold-glow));
    }
    
    .msc-l-brand-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: #D4AF37;
        letter-spacing: 1px;
        text-shadow: 0 0 10px rgba(212, 175, 55, 0.3);
    }
    
    .msc-l-links {
        display: flex;
        gap: 40px;
        align-items: center;
    }
    
    .msc-l-link {
        position: relative;
        color: #bbb;
        font-weight: 500;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .msc-l-link:hover {
        color: var(--gold);
    }
    
    .msc-l-link::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 0;
        height: 2px;
        background: var(--gold);
        transition: width 0.3s;
    }
    
    .msc-l-link:hover::after {
        width: 100%;
    }
    
    .msc-nav-sep {
        width: 1px;
        height: 24px;
        background: rgba(212, 175, 55, 0.3);
        margin: 0 10px;
    }

    /* ========== BUTTONS - CRITICAL FIX ========== */
    .msc-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        font-family: 'Roboto', sans-serif;
        border: none;
        transition: all 0.3s ease;
    }
    
    /* Primary Button - Gold BG, Black Text */
    .msc-btn-primary {
        background: #D4AF37 !important;
        color: #000 !important;
        box-shadow: 0 4px 20px rgba(212, 175, 55, 0.35);
        border: 2px solid #D4AF37 !important;
    }
    
    .msc-btn-primary:hover {
        background: #E5C348 !important;
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(212, 175, 55, 0.5);
        color: #000 !important;
    }
    
    /* Outline Button - Gold Border, Gold Text */
    .msc-btn-outline {
        background: transparent !important;
        color: #D4AF37 !important;
        border: 2px solid #D4AF37 !important;
    }
    
    .msc-btn-outline:hover {
        background: #D4AF37 !important;
        color: #000 !important;
        box-shadow: 0 0 30px rgba(212, 175, 55, 0.5);
    }

    /* ========== HERO SECTION ========== */
    .msc-hero-wrap {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        position: relative;
        padding: 120px 24px 80px;
        background: transparent;
        overflow: hidden;
    }
    
    .msc-hero-content {
        max-width: 900px;
        position: relative;
        z-index: 2;
        animation: heroFadeIn 1s ease-out;
    }
    
    @keyframes heroFadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .msc-hero-logo {
        max-width: 400px;
        width: 80%;
        height: auto;
        margin-bottom: 30px;
        filter: drop-shadow(0 0 30px var(--gold-glow));
        animation: logoPulse 3s ease-in-out infinite;
    }
    
    @keyframes logoPulse {
        0%, 100% { filter: drop-shadow(0 0 30px var(--gold-glow)); }
        50% { filter: drop-shadow(0 0 50px rgba(212, 175, 55, 0.6)); }
    }
    
    .msc-hero-tagline {
        font-size: 1.1rem;
        color: #D4AF37;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 4px;
        margin-bottom: 20px;
    }
    
    .msc-hero-desc {
        font-size: clamp(1rem, 1.5vw, 1.2rem);
        color: #aaa;
        max-width: 600px;
        margin: 0 auto 50px;
        line-height: 1.8;
    }
    
    .msc-hero-buttons {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 30px;
    }
    
    .msc-hero-btn {
        height: 56px;
        min-width: 220px;
        padding: 0 40px;
        font-size: 0.9rem;
        border-radius: 50px;
        box-sizing: border-box;
    }
    
    .msc-nav-btn {
        height: 42px;
        padding: 0 28px;
        font-size: 0.75rem;
        border-radius: 8px;
    }

    /* ========== STATS SECTION - FIXED ========== */
    .msc-stats-wrap {
        position: relative;
        z-index: 5;
        margin-top: -80px;
        padding: 0 24px;
    }
    
    .msc-stats {
        max-width: 1100px;
        margin: 0 auto;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-around;
        background: rgba(10, 10, 10, 0.95) !important;
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 20px;
        box-shadow: 0 20px 60px -20px rgba(0, 0, 0, 0.8),
                    0 0 30px rgba(212, 175, 55, 0.05);
        padding: 50px 30px;
        gap: 30px;
        backdrop-filter: blur(10px);
    }
    
    .msc-stat-item {
        text-align: center;
        min-width: 150px;
    }
    
    /* FIXED: Using actual colors instead of gradient clip */
    .msc-stat-val {
        font-size: 3.5rem;
        font-weight: 700;
        color: #D4AF37;
        margin-bottom: 8px;
        text-shadow: 0 0 30px rgba(212, 175, 55, 0.4);
        line-height: 1;
    }
    
    .msc-stat-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #888;
        font-weight: 500;
    }

    /* ========== SECTIONS ========== */
    .msc-sec {
        padding: 120px 5%;
        max-width: 1200px;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }
    
    .msc-sec-head {
        text-align: center;
        margin-bottom: 70px;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .msc-sec-title {
        font-size: 2.8rem;
        font-weight: 700;
        margin: 0 0 20px;
        color: #fff;
        letter-spacing: -0.5px;
    }
    
    .msc-sec-sub {
        color: #999;
        font-size: 1.1rem;
        line-height: 1.7;
    }
    
    .msc-l-gold {
        color: #D4AF37;
        text-shadow: 0 0 10px rgba(212, 175, 55, 0.3);
    }

    /* ========== FEATURES ========== */
    .msc-feat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
    }
    
    .msc-feat-card {
        padding: 45px 35px;
        border-radius: 24px;
        background: linear-gradient(145deg, #0f0f0f 0%, #080808 100%);
        border: 1px solid rgba(212, 175, 55, 0.1);
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }
    
    .msc-feat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle at 50% 0%, rgba(212, 175, 55, 0.08) 0%, transparent 60%);
        opacity: 0;
        transition: opacity 0.4s;
    }
    
    .msc-feat-card:hover::before {
        opacity: 1;
    }
    
    .msc-feat-card:hover {
        border-color: rgba(212, 175, 55, 0.3);
        transform: translateY(-8px);
        box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.5),
                    0 0 20px rgba(212, 175, 55, 0.1);
    }
    
    .msc-feat-icon {
        font-size: 2.5rem;
        margin-bottom: 25px;
        display: inline-block;
    }
    
    .msc-feat-title {
        font-size: 1.4rem;
        color: #fff;
        margin-bottom: 15px;
        font-weight: 600;
    }
    
    .msc-feat-txt {
        color: #888;
        font-size: 0.95rem;
        line-height: 1.7;
    }

    /* ========== CLASSES GRID ========== */
    .msc-classes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
    }
    
    .msc-class-card {
        border-radius: 24px;
        padding: 45px;
        background: linear-gradient(145deg, #0f0f0f 0%, #050505 100%);
        border: 1px solid rgba(212, 175, 55, 0.1);
        display: flex;
        flex-direction: column;
        min-height: 550px;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }
    
    .msc-class-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--card-color, #D4AF37), transparent);
    }
    
    .msc-class-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px -15px rgba(0, 0, 0, 0.6),
                    0 0 30px rgba(212, 175, 55, 0.1);
        border-color: rgba(212, 175, 55, 0.25);
    }
    
    .msc-class-name {
        font-size: 1.8rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 8px;
        letter-spacing: -0.5px;
    }
    
    .msc-class-code {
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        padding: 5px 12px;
        border-radius: 6px;
        background: rgba(212, 175, 55, 0.15);
        color: #D4AF37;
        display: inline-block;
        margin-bottom: 25px;
        align-self: flex-start;
        border: 1px solid rgba(212, 175, 55, 0.2);
    }
    
    .msc-class-desc {
        color: #888;
        font-size: 0.95rem;
        line-height: 1.8;
        flex-grow: 1;
        padding-bottom: 60px;
        margin-bottom: 0;
    }
    
    /* FIXED: Class button with visible text */
    .msc-class-btn {
        display: block;
        width: 100%;
        padding: 18px;
        border-radius: 12px;
        font-weight: 600;
        text-align: center;
        background: transparent;
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.25);
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        transition: all 0.3s;
        margin-top: auto;
    }
    
    .msc-class-btn:hover {
        background: #D4AF37;
        color: #000;
        border-color: #D4AF37;
        box-shadow: 0 0 25px rgba(212, 175, 55, 0.4);
    }
    
    /* Empty state */
    .msc-classes-empty {
        grid-column: 1 / -1;
        text-align: center;
        color: #666;
        padding: 40px;
        border: 1px dashed #333;
        border-radius: 12px;
        background: rgba(10, 10, 10, 0.5);
    }

    /* ========== CTA SECTION - REDESIGNED ========== */
    .msc-cta {
        padding: 80px 5% 120px;
        position: relative;
        z-index: 2;
    }
    
    .msc-cta-card {
        width: 100%;
        max-width: 900px;
        margin: 0 auto;
        background: linear-gradient(160deg, #111 0%, #080808 100%);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 32px;
        padding: 80px 50px;
        text-align: center;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    
    /* Gold glow top accent */
    .msc-cta-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 200px;
        height: 3px;
        background: linear-gradient(90deg, transparent, #D4AF37, transparent);
        box-shadow: 0 0 40px 10px rgba(212, 175, 55, 0.3);
        border-radius: 0 0 50% 50%;
    }
    
    /* Decorative corner accents */
    .msc-cta-card::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 120px;
        height: 2px;
        background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.4), transparent);
    }
    
    .msc-cta-icon {
        font-size: 4rem;
        margin-bottom: 25px;
        display: block;
        filter: drop-shadow(0 0 20px rgba(212, 175, 55, 0.5));
    }
    
    .msc-cta-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 15px;
        text-align: center;
    }
    
    .msc-cta-desc {
        font-size: 1.1rem;
        color: #999;
        max-width: 500px;
        margin: 0 auto;
        line-height: 1.7;
        text-align: center;
        padding-bottom: 80px;
    }
    
    .msc-cta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        background: #D4AF37;
        color: #000;
        font-weight: 700;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        padding: 20px 50px;
        border-radius: 50px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 8px 30px -8px rgba(212, 175, 55, 0.5);
    }
    
    .msc-cta-btn:hover {
        background: #E5C348;
        transform: translateY(-4px);
        box-shadow: 0 12px 40px -8px rgba(212, 175, 55, 0.6);
        color: #000;
    }
    
    .msc-cta-btn svg {
        width: 20px;
        height: 20px;
        fill: currentColor;
    }

    /* ========== FOOTER ========== */
    .msc-footer-transition {
        height: 120px;
        background: linear-gradient(to bottom, 
            transparent 0%, 
            rgba(212, 175, 55, 0.02) 30%,
            rgba(212, 175, 55, 0.05) 60%, 
            rgba(2, 2, 2, 0.5) 80%,
            #020202 100%
        );
        position: relative;
        z-index: 1;
    }
    
    .msc-footer {
        background: #020202;
        border-top: 1px solid rgba(212, 175, 55, 0.1);
        padding: 90px 0 50px;
        color: #777;
        font-size: 0.9rem;
        position: relative;
        z-index: 2;
    }
    
    .msc-foot-inner {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 5%;
    }
    
    .msc-foot-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr 1fr;
        gap: 60px;
        margin-bottom: 70px;
        align-items: start;
    }
    
    .msc-foot-logo {
        height: 60px;
        width: auto;
        margin-bottom: 25px;
        filter: drop-shadow(0 0 10px rgba(212, 175, 55, 0.2));
    }
    
    .msc-foot-title {
        color: #D4AF37;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 25px;
        display: block;
    }
    
    .msc-foot-link {
        display: block;
        color: #777;
        margin-bottom: 14px;
        transition: all 0.2s;
    }
    
    .msc-foot-link:hover {
        color: #fff;
        padding-left: 8px;
    }
    
    .msc-foot-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        padding-top: 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        color: #555;
    }
    
    .msc-foot-bottom a {
        color: #D4AF37;
        font-weight: 600;
    }

    /* ========== MOBILE RESPONSIVE ========== */
    @media (max-width: 800px) {
        .msc-l-nav {
            height: 70px;
        }
        
        .msc-l-brand-logo {
            height: 40px;
        }
        
        .msc-l-brand-name {
            display: none;
        }
        
        .msc-l-links.mobile-hide {
            display: none;
        }
        
        .msc-stats-wrap {
            margin-top: 0;
            padding-top: 40px;
        }
        
        .msc-stats {
            padding: 30px 20px;
        }
        
        .msc-stat-val {
            font-size: 2.5rem;
        }
        
        .msc-foot-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }
        
        .msc-hero-logo {
            max-width: 280px;
        }
        
        .msc-hero-tagline {
            font-size: 0.9rem;
            letter-spacing: 2px;
        }
        
        .msc-sec {
            padding: 80px 5%;
        }
        
        .msc-sec-title {
            font-size: 2rem;
        }
        
        .msc-cta-card {
            padding: 60px 25px;
        }
        
        .msc-cta-title {
            font-size: 1.8rem;
        }
        
        .msc-hero-btn {
            height: 50px;
            padding: 0 30px;
            font-size: 0.85rem;
        }
    }
    
    /* ========== SCROLL ANIMATIONS ========== */
    .msc-reveal {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 0.8s ease, transform 0.8s ease;
    }
    
    .msc-reveal.msc-revealed {
        opacity: 1;
        transform: translateY(0);
    }
    
    .msc-reveal-left {
        opacity: 0;
        transform: translateX(-50px);
        transition: opacity 0.8s ease, transform 0.8s ease;
    }
    
    .msc-reveal-left.msc-revealed {
        opacity: 1;
        transform: translateX(0);
    }
    
    .msc-reveal-right {
        opacity: 0;
        transform: translateX(50px);
        transition: opacity 0.8s ease, transform 0.8s ease;
    }
    
    .msc-reveal-right.msc-revealed {
        opacity: 1;
        transform: translateX(0);
    }
    
    .msc-reveal-scale {
        opacity: 0;
        transform: scale(0.9);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }
    
    .msc-reveal-scale.msc-revealed {
        opacity: 1;
        transform: scale(1);
    }
    
    /* Staggered delays for cards */
    .msc-class-card:nth-child(1) { transition-delay: 0.1s; }
    .msc-class-card:nth-child(2) { transition-delay: 0.2s; }
    .msc-class-card:nth-child(3) { transition-delay: 0.3s; }
    .msc-class-card:nth-child(4) { transition-delay: 0.4s; }
    
    /* Smooth scroll for nav */
    html {
        scroll-behavior: smooth;
    }
    
    /* Nav link hover effect */
    .msc-l-nav-link {
        position: relative;
    }
    
    .msc-l-nav-link::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 50%;
        width: 0;
        height: 2px;
        background: var(--gold);
        transition: width 0.3s ease, left 0.3s ease;
    }
    
    .msc-l-nav-link:hover::after {
        width: 100%;
        left: 0;
    }
</style>

<!-- NAV -->
<nav class="msc-l-nav">
    <div class="msc-nav-container">
        <!-- Brand with Logo -->
        <a href="/" class="msc-l-brand">
            <img src="<?php echo e(asset('assets/logo.png')); ?>" alt="Acro Clinic" class="msc-l-brand-logo">
            <span class="msc-l-brand-name">Acro Clinic</span>
        </a>
        
        <!-- Links & Actions -->
        <div class="msc-l-links mobile-hide">
            <a href="#about" class="msc-l-link">O Nas</a>
            <a href="#offer" class="msc-l-link">Oferta</a>
            <a href="#contact" class="msc-l-link">Kontakt</a>
            
            <!-- Separator -->
            <div class="msc-nav-sep"></div>

            <!-- Login / Panel Button -->
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('dashboard')); ?>" class="msc-btn msc-btn-primary msc-nav-btn">
                   Mój Panel
                </a>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="msc-btn msc-btn-primary msc-nav-btn">
                   Mój Panel
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- HERO -->
<header class="msc-hero-wrap">
    <div class="msc-hero-content">
        <!-- Main Logo -->
        <img src="<?php echo e(asset('assets/logo.png')); ?>" alt="Acro Clinic" class="msc-hero-logo">
        
        <p class="msc-hero-tagline">Profesjonalna Akademia Sportu</p>
        
        <p class="msc-hero-desc">
            Twoje miejsce rozwoju. Akrobatyka, motoryka i balet w standardzie premium. 
            Dołącz do społeczności, która stawia na jakość i bezpieczeństwo.
        </p>
        
        <div class="msc-hero-buttons">
            <a href="<?php echo e(route('login')); ?>" class="msc-btn msc-btn-primary msc-hero-btn">
                Rozpocznij Trening
            </a>
            <a href="#offer" class="msc-btn msc-btn-outline msc-hero-btn">
                Zobacz Ofertę
            </a>
        </div>
    </div>
</header>



<!-- FEATURES -->
<section id="about" class="msc-sec msc-reveal">
    <div class="msc-sec-head">
        <h2 class="msc-sec-title">Dlaczego <span class="msc-l-gold">Acro Clinic</span>?</h2>
        <p class="msc-sec-sub">Tworzymy środowisko, w którym każdy, niezależnie od wieku i poziomu zaawansowania, może bezpiecznie rozwijać swoje umiejętności.</p>
    </div>
    <div class="msc-feat-grid">
        <div class="msc-feat-card">
            <div class="msc-feat-icon">👟</div>
            <h3 class="msc-feat-title">Profesjonalny Sprzęt</h3>
            <p class="msc-feat-txt">Trenujemy na pełnowymiarowych planszach akrobatycznych AirTrack. Bezpieczeństwo i komfort to u nas priorytet.</p>
        </div>
        <div class="msc-feat-card">
            <div class="msc-feat-icon">🎓</div>
            <h3 class="msc-feat-title">Wykwalifikowana Kadra</h3>
            <p class="msc-feat-txt">Nasi trenerzy to byli zawodnicy, mistrzowie i absolwenci AWF z wieloletnim doświadczeniem pedagogicznym.</p>
        </div>
        <div class="msc-feat-card">
            <div class="msc-feat-icon">🏆</div>
            <h3 class="msc-feat-title">Indywidualne Podejście</h3>
            <p class="msc-feat-txt">Małe grupy treningowe pozwalają nam skupić się na każdym uczestniku i optymalizować tempo rozwoju.</p>
        </div>
    </div>
</section>

<!-- OFFER -->
<section id="offer" class="msc-sec msc-reveal">
    <div class="msc-sec-head">
        <h2 class="msc-sec-title">Nasza Oferta</h2>
        <p class="msc-sec-sub">Sprawdź dostępne grupy i wybierz odpowiedni poziom.</p>
    </div>
    <div class="msc-classes-grid">
        <?php $__empty_1 = true; $__currentLoopData = $classTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="msc-class-card" style="--card-color: <?php echo e($type->color ?? '#D4AF37'); ?>;">
            <h3 class="msc-class-name"><?php echo e($type->name); ?></h3>
            <div class="msc-class-code">★ <?php echo e($type->icon ?? '✨'); ?> Profesjonalne treningi ★</div>
            <p class="msc-class-desc">
                <?php if($type->description): ?>
                    <?php echo e($type->description); ?>

                <?php else: ?>
                    Intensywne treningi skupione na technice, sile i precyzji ruchu. 
                    Program dostosowany do poziomu grupy.
                <?php endif; ?>
            </p>
            <a href="<?php echo e(route('login')); ?>" class="msc-class-btn">Zapisz się</a>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="msc-classes-empty">
            Aktualnie trwa aktualizacja grafiku zajęć.
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA - REDESIGNED -->
<section class="msc-cta">
    <div class="msc-cta-card">
        <span class="msc-cta-icon">🏃‍♂️</span>
        <h2 class="msc-cta-title">Gotowy na trening?</h2>
        <p class="msc-cta-desc">
            Zarejestruj się w systemie, wybierz grupę i dołącz do najlepszych. 
            Pierwszy trening to dopiero początek Twojej przygody!
        </p>
        <a href="<?php echo e(route('login')); ?>" class="msc-cta-btn">
            <span>Załóż Konto</span>
            <svg viewBox="0 0 24 24"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
        </a>
    </div>
</section>

<!-- Footer Transition -->
<div class="msc-footer-transition"></div>

<!-- FOOTER -->
<footer id="contact" class="msc-footer">
    <div class="msc-foot-inner">
        <div class="msc-foot-grid">
            <div>
                <img src="<?php echo e(asset('assets/logo.png')); ?>" alt="Acro Clinic" class="msc-foot-logo">
                <h3 style="color: #D4AF37; font-size: 1.4rem; font-weight: 700; margin: 15px 0 12px;">Acro Clinic</h3>
                <p style="line-height: 1.7; max-width: 320px; color: #777;">
                    Tworzymy przestrzeń do rozwoju pasji sportowej na najwyższym poziomie. Bezpieczeństwo, profesjonalizm i atmosfera, która motywuje.
                </p>
            </div>
            <div>
                <span class="msc-foot-title">Kontakt</span>
                <p style="line-height: 1.7; margin-bottom: 12px; color: #777;">
                    ul. Kolorowa 24/9<br>
                    35-235 Rzeszów
                </p>
                <a href="mailto:rzeszow@basketballclinic.eu" style="color: #D4AF37; font-weight: 500;">rzeszow@basketballclinic.eu</a>
            </div>
            <div>
                <span class="msc-foot-title">Informacje</span>
                <a href="<?php echo e(route('login')); ?>" class="msc-foot-link">Panel Klienta</a>
                <a href="<?php echo e(route('login')); ?>" class="msc-foot-link">Logowanie</a>
                <a href="<?php echo e(route('login')); ?>#register" class="msc-foot-link">Rejestracja</a>
            </div>
            <div>
                <span class="msc-foot-title">Dokumenty</span>
                <a href="<?php echo e(route('terms')); ?>" class="msc-foot-link">Regulamin</a>
                <a href="<?php echo e(route('privacy')); ?>" class="msc-foot-link">Polityka Prywatności</a>
            </div>
        </div>
        
        <div class="msc-foot-bottom">
            <div>&copy; <?php echo e(date('Y')); ?> Acro Clinic. Wszelkie prawa zastrzeżone.</div>
            <div>
                Designed by <a href="#">WB-Incode</a>
            </div>
        </div>
    </div>
</footer>

<script>
// Scroll reveal animations
(function() {
    const revealElements = document.querySelectorAll('.msc-reveal, .msc-reveal-left, .msc-reveal-right, .msc-reveal-scale, .msc-class-card, .msc-section');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('msc-revealed');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    revealElements.forEach(el => {
        if (!el.classList.contains('msc-revealed')) {
            observer.observe(el);
        }
    });
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
    
    // Navbar background on scroll
    const nav = document.querySelector('.msc-l-nav');
    if (nav) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                nav.style.background = 'rgba(0,0,0,0.95)';
                nav.style.backdropFilter = 'blur(10px)';
            } else {
                nav.style.background = 'rgba(10,10,10,0.95)';
                nav.style.backdropFilter = 'blur(5px)';
            }
        });
    }
    
    // Cookie Consent
    const cookieConsent = document.getElementById('msc-cookie-consent');
    const cookieAccept = document.getElementById('msc-cookie-accept');
    const cookieClose = document.getElementById('msc-cookie-close');
    
    // Sprawdź czy użytkownik już zaakceptował cookies (localStorage) lub czy był pokazany w tej sesji (sessionStorage)
    const hasAccepted = localStorage.getItem('cookieConsent');
    const shownInSession = sessionStorage.getItem('cookieConsentShown');
    
    if (cookieConsent && !hasAccepted && !shownInSession) {
        setTimeout(() => {
            cookieConsent.classList.add('msc-cookie-show');
            // Oznacz że został pokazany w tej sesji
            sessionStorage.setItem('cookieConsentShown', 'true');
        }, 1000); // Pokazuje się po 1s
    }
    
    function hideCookieConsent() {
        cookieConsent.classList.remove('msc-cookie-show');
        // Zapisz trwałą zgodę w localStorage
        localStorage.setItem('cookieConsent', 'true');
    }
    
    if (cookieAccept) cookieAccept.addEventListener('click', hideCookieConsent);
    if (cookieClose) cookieClose.addEventListener('click', hideCookieConsent);
})();
</script>

<!-- Cookie Consent Popup -->
<div id="msc-cookie-consent" class="msc-cookie-popup">
    <button type="button" class="msc-cookie-close" id="msc-cookie-close" aria-label="Zamknij">&times;</button>
    <div class="msc-cookie-icon">🍪</div>
    <div class="msc-cookie-content">
        <h4 class="msc-cookie-title">Ciasteczka</h4>
        <p class="msc-cookie-text">
            Ta strona używa plików cookies do zapewnienia prawidłowego działania serwisu oraz analizy ruchu. 
            Kontynuując przeglądanie, akceptujesz ich użycie.
        </p>
        <div class="msc-cookie-actions">
            <a href="<?php echo e(route('privacy')); ?>" class="msc-cookie-link">Dowiedz się więcej</a>
            <button type="button" class="msc-cookie-btn" id="msc-cookie-accept">Akceptuję</button>
        </div>
    </div>
</div>

<style>
/* Cookie Consent Popup */
.msc-cookie-popup {
    position: fixed;
    bottom: 20px;
    left: 20px;
    max-width: 380px;
    background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%);
    border: 1px solid rgba(212, 175, 55, 0.3);
    border-radius: 16px;
    padding: 20px;
    z-index: 9999;
    display: flex;
    gap: 16px;
    align-items: flex-start;
    box-shadow: 0 10px 40px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.05);
    opacity: 0;
    transform: translateY(100px);
    visibility: hidden;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.msc-cookie-popup.msc-cookie-show {
    opacity: 1;
    transform: translateY(0);
    visibility: visible;
}

.msc-cookie-close {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 28px;
    height: 28px;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 6px;
    color: #888;
    font-size: 1.2rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    line-height: 1;
}

.msc-cookie-close:hover {
    background: rgba(255,255,255,0.1);
    color: #fff;
}

.msc-cookie-icon {
    font-size: 2rem;
    flex-shrink: 0;
    animation: msc-cookie-bounce 1s ease-in-out infinite;
}

@keyframes msc-cookie-bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}

.msc-cookie-content {
    flex: 1;
    min-width: 0;
}

.msc-cookie-title {
    font-size: 1rem;
    font-weight: 600;
    color: #fff;
    margin: 0 0 8px;
}

.msc-cookie-text {
    font-size: 0.85rem;
    color: #888;
    line-height: 1.5;
    margin: 0 0 14px;
}

.msc-cookie-actions {
    display: flex;
    align-items: center;
    gap: 16px;
}

.msc-cookie-link {
    font-size: 0.8rem;
    color: #D4AF37;
    text-decoration: none;
    transition: color 0.2s ease;
}

.msc-cookie-link:hover {
    color: #F5D76E;
    text-decoration: underline;
}

.msc-cookie-btn {
    padding: 8px 20px;
    background: linear-gradient(135deg, #D4AF37 0%, #B8962E 100%);
    border: none;
    border-radius: 8px;
    color: #000;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.msc-cookie-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);
}

@media (max-width: 480px) {
    .msc-cookie-popup {
        left: 10px;
        right: 10px;
        bottom: 10px;
        max-width: none;
        flex-direction: column;
        text-align: center;
        gap: 12px;
    }
    
    .msc-cookie-actions {
        justify-content: center;
        flex-wrap: wrap;
    }
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.landing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\dev\acro\Acroclinic-pl\resources\views/landing.blade.php ENDPATH**/ ?>