@extends('layouts.landing')

@section('title', 'AcroClinic - Pierwszy klub akrobatyki')

@section('content')
<style>
/* ========== ROOT VARIABLES ========== */
:root {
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

/* ========== BASE ========== */
* { box-sizing: border-box; margin: 0; padding: 0; }

body { 
    background: #000;
    color: var(--gray-100);
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    line-height: 1.6;
    overflow-x: hidden;
}

/* Lift all landing content above the bg-net canvas overlay */
.msc-landing {
    position: relative;
    z-index: 1;
}

/* ========== HEADER ========== */
.ac-header {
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
}

.ac-header-container {
    width: 100%;
    max-width: 1200px;
    padding: 0 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.ac-logo {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
}

.ac-logo img {
    height: 60px;
    width: auto;
}

.ac-logo-text {
    display: flex;
    flex-direction: column;
}

.ac-logo-name {
    font-size: 24px;
    font-weight: 400;
    color: #fff;
    line-height: 1;
}

.ac-logo-tagline {
    font-size: 11px;
    color: var(--gray-500);
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

.ac-nav {
    display: flex;
    gap: 32px;
    align-items: center;
}

.ac-nav a {
    color: var(--gray-300);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: color 0.3s;
    position: relative;
}

.ac-nav a::after {
    content: '';
    position: absolute;
    bottom: -4px;
    left: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(90deg, var(--gold), var(--gold-light));
    transition: width 0.3s;
}

.ac-nav a:hover {
    color: var(--gold);
}

.ac-nav a:hover::after {
    width: 100%;
}

/* Burger menu for mobile */
.ac-burger {
    display: none;
    flex-direction: column;
    gap: 5px;
    cursor: pointer;
    padding: 8px;
}

.ac-burger span {
    width: 26px;
    height: 2px;
    background: var(--gold);
    transition: all 0.3s;
}

@media (max-width: 768px) {
    .ac-nav {
        display: none;
        position: absolute;
        top: 80px;
        left: 0;
        width: 100%;
        background: rgba(0, 0, 0, 0.98);
        flex-direction: column;
        padding: 24px;
        border-bottom: 1px solid rgba(212, 175, 55, 0.15);
    }
    
    .ac-nav.active {
        display: flex;
    }
    
    .ac-burger {
        display: flex;
    }
}

/* ========== HERO SECTION ========== */
#top {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 120px 24px 80px;
    position: relative;
}

.ac-hero-logo {
    width: 450px;
    height: auto;
    margin-bottom: 40px;
    filter: drop-shadow(0 0 30px var(--gold-glow));
}

.ac-hero h1 {
    font-size: clamp(32px, 5vw, 56px);
    font-weight: 700;
    color: var(--white);
    margin-bottom: 16px;
    background: linear-gradient(135deg, #fff 0%, var(--gold-light) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.ac-hero-subtitle {
    font-size: clamp(16px, 2vw, 20px);
    color: var(--gray-300);
    margin-bottom: 40px;
    max-width: 700px;
}

.ac-cta-buttons {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    justify-content: center;
}

.ac-btn {
    padding: 12px 36px;
    border-radius: 50px;
    font-size: 15px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s;
    cursor: pointer;
    border: 1px solid rgba(212, 175, 55, 0.4);
    display: inline-block;
}

.ac-btn-primary {
    background: linear-gradient(to bottom, rgba(28, 24, 18, 0.98), rgba(18, 15, 12, 1));
    color: var(--white);
    border-color: rgba(212, 175, 55, 0.5);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.03);
}

.ac-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(212, 175, 55, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.05);
    background: linear-gradient(to bottom, rgba(32, 27, 20, 1), rgba(20, 17, 13, 1));
    border-color: rgba(212, 175, 55, 0.7);
}

.ac-btn-outline {
    background: linear-gradient(to bottom, rgba(22, 19, 15, 0.85), rgba(15, 12, 10, 0.95));
    border-color: rgba(212, 175, 55, 0.4);
    color: var(--white);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.02);
}

.ac-btn-outline:hover {
    background: linear-gradient(to bottom, rgba(28, 24, 18, 0.98), rgba(18, 15, 12, 1));
    color: var(--white);
    border-color: rgba(212, 175, 55, 0.6);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(212, 175, 55, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.04);
}

/* ========== SECTION COMMON ========== */
.ac-section {
    max-width: 1200px;
    margin: 80px auto;
    padding: 0 24px;
}

.ac-section-title {
    font-size: clamp(28px, 4vw, 42px);
    font-weight: 700;
    text-align: center;
    margin-bottom: 48px;
    position: relative;
    display: block;
    width: 100%;
    padding-bottom: 16px;
}

.ac-section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, var(--gold), var(--gold-light));
    border-radius: 2px;
}

/* ========== O NAS ========== */
.ac-about-card {
    background: transparent;
    padding: 48px 24px;
    text-align: center;
}

.ac-about-lead {
    font-size: 18px;
    line-height: 1.8;
    color: var(--gray-100);
    margin-bottom: 32px;
    font-style: italic;
}

.ac-checklist {
    text-align: left;
    max-width: 900px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px 32px;
}

.ac-checklist-item {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 12px;
    border-radius: 8px;
    transition: background 0.3s;
}

.ac-checklist-item:hover {
    background: rgba(212, 175, 55, 0.05);
}

.ac-check-icon {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: var(--black);
    font-weight: 700;
    font-size: 18px;
}

.ac-checklist-text strong {
    color: var(--gold-light);
    display: block;
    margin-bottom: 4px;
}

/* ========== PROGRAMY ========== */
.ac-programs-header {
    text-align: center;
    margin-bottom: 32px;
}

.ac-programs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 24px;
    margin-bottom: 32px;
}

.ac-program-card {
    background: linear-gradient(135deg, rgba(10, 10, 10, 0.8), rgba(20, 20, 20, 0.6));
    border: 1px solid rgba(212, 175, 55, 0.2);
    border-radius: 12px;
    padding: 32px;
    min-height: 160px;
    transition: all 0.3s;
    cursor: pointer;
}

.ac-program-card:hover {
    transform: translateY(-4px);
    border-color: var(--gold);
    box-shadow: 0 8px 30px rgba(212, 175, 55, 0.2);
}

.ac-program-card h3 {
    font-size: 20px;
    color: var(--gold-light);
    margin-bottom: 12px;
}

.ac-program-card p {
    font-size: 15px;
    line-height: 1.7;
    color: var(--gray-300);
}

/* ========== SKLEP ========== */
.ac-shop {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.ac-shop .ac-section-title {
    margin-bottom: 32px;
}

.ac-shop-link {
    display: inline-flex;
    align-items: center;
    gap: 20px;
    padding: 16px 32px;
    background: linear-gradient(to bottom, rgba(28, 24, 18, 0.98), rgba(18, 15, 12, 1));
    border: 1px solid rgba(212, 175, 55, 0.5);
    border-radius: 50px;
    text-decoration: none;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.03);
}

.ac-shop-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
    transition: left 0.5s;
}

.ac-shop-link:hover::before {
    left: 100%;
}

.ac-shop-link:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(212, 175, 55, 0.25), inset 0 1px 0 rgba(255, 255, 255, 0.05);
    border-color: rgba(212, 175, 55, 0.7);
    background: linear-gradient(to bottom, rgba(32, 27, 20, 1), rgba(20, 17, 13, 1));
}

.ac-shop-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: var(--black);
}

.ac-shop-text {
    text-align: left;
}

.ac-shop-title {
    font-size: 18px;
    font-weight: 600;
    color: var(--white);
    display: block;
}

.ac-shop-subtitle {
    font-size: 14px;
    color: var(--gray-500);
}

.ac-shop-arrow {
    font-size: 28px;
    color: var(--gold);
    transition: transform 0.3s;
}

.ac-shop-link:hover .ac-shop-arrow {
    transform: translateX(4px);
}

/* ========== PARTNERZY ========== */
.ac-partners {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.ac-partners .ac-section-title {
    margin-bottom: 32px;
}

.ac-partner-logo {
    display: inline-block;
    padding: 32px;
    border: 2px dashed var(--gold);
    border-radius: 12px;
    transition: all 0.3s;
}

.ac-partner-logo:hover {
    transform: translateY(-4px);
    border-style: solid;
    box-shadow: 0 8px 30px var(--gold-glow);
}

.ac-partner-logo img {
    max-height: 56px;
    width: auto;
    display: block;
}

/* ========== FOOTER ========== */
.ac-footer {
    border-top: 1px solid rgba(212, 175, 55, 0.15);
    background: linear-gradient(to bottom, transparent, rgba(212, 175, 55, 0.03));
    padding: 40px 24px;
    margin-top: 120px;
}

.ac-footer-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 24px;
}

.ac-footer-copy {
    color: var(--gray-500);
    font-size: 14px;
}

.ac-footer-copy .gold {
    color: var(--gold);
    font-weight: 600;
}

.ac-footer-nav {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
}

.ac-footer-nav a {
    color: var(--gray-400);
    text-decoration: none;
    font-size: 14px;
    transition: color 0.3s;
}

.ac-footer-nav a:hover {
    color: var(--gold);
}

.ac-footer-nav span {
    color: var(--gray-700);
}

.ac-footer-social {
    display: flex;
    gap: 12px;
}

.ac-social-btn {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 2px solid var(--gold);
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    color: var(--gold);
    transition: all 0.3s;
    font-size: 20px;
}

.ac-social-btn:hover {
    background: var(--gold);
    color: var(--black);
    transform: translateY(-2px) rotate(5deg);
}

/* ========== SCROLL TO TOP ========== */
.ac-scroll-top {
    position: fixed;
    right: 16px;
    bottom: 16px;
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: radial-gradient(circle, var(--gold), var(--gold-dark));
    border: none;
    cursor: pointer;
    opacity: 0;
    pointer-events: none;
    transform: scale(0.8);
    transition: opacity 0.3s, transform 0.3s;
    z-index: 999;
    align-items: center;
    justify-content: center;
    color: var(--black);
    font-size: 24px;
    font-weight: 700;
    box-shadow: 0 4px 20px var(--gold-glow);
}

.ac-scroll-top.visible {
    opacity: 1;
    pointer-events: all;
    transform: scale(1);
}

.ac-scroll-top:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 30px rgba(212, 175, 55, 0.5);
}

.ac-scroll-top:focus {
    outline: 2px solid var(--gold-light);
    outline-offset: 2px;
}

/* ========== KALENDARZ ZAJĘĆ ========== */
.ac-calendar-week {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 8px;
    max-width: 1000px;
    margin: 0 auto;
}

.ac-cal-day {
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 12px;
    padding: 12px 8px;
    min-height: 120px;
}

.ac-cal-day.today {
    border-color: var(--gold);
    background: rgba(212,175,55,0.06);
}

.ac-cal-day-name {
    font-size: 11px;
    text-transform: uppercase;
    color: var(--gray-500);
    letter-spacing: 0.5px;
    text-align: center;
    margin-bottom: 4px;
}

.ac-cal-day-num {
    font-size: 18px;
    font-weight: 600;
    text-align: center;
    margin-bottom: 8px;
    color: var(--gray-100);
}

.ac-cal-day.today .ac-cal-day-num {
    color: var(--gold);
}

.ac-cal-event {
    font-size: 11px;
    padding: 4px 6px;
    border-radius: 6px;
    margin-bottom: 4px;
    line-height: 1.3;
    color: #fff;
    background: rgba(212,175,55,0.2);
    border-left: 3px solid var(--gold);
}

.ac-cal-event-time {
    font-weight: 600;
    display: block;
}

.ac-cal-event-title {
    opacity: 0.85;
}

.ac-cal-empty {
    font-size: 11px;
    color: var(--gray-700);
    text-align: center;
    padding-top: 16px;
}

.ac-cal-loading {
    grid-column: 1 / -1;
    text-align: center;
    color: var(--gray-500);
    padding: 40px;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 768px) {
    .ac-calendar-week {
        grid-template-columns: 1fr;
        gap: 6px;
    }

    .ac-cal-day {
        display: grid;
        grid-template-columns: 80px 1fr;
        min-height: auto;
        padding: 10px 12px;
        gap: 8px;
        align-items: start;
    }

    .ac-cal-day-name, .ac-cal-day-num {
        text-align: left;
        margin-bottom: 0;
    }

    .ac-hero-logo {
        width: 280px;
        height: auto;
    }
    
    .ac-about-card {
        padding: 32px 24px;
    }
    
    .ac-programs-grid {
        grid-template-columns: 1fr;
    }
    
    .ac-checklist {
        grid-template-columns: 1fr;
    }
    
    .ac-shop-link {
        flex-direction: column;
        text-align: center;
    }
    
    .ac-shop-text {
        text-align: center;
    }
    
    .ac-footer-container {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<!-- HEADER -->
<header class="ac-header" id="header">
    <div class="ac-header-container">
        <a href="{{ url('/') }}" class="ac-logo" aria-label="AcroClinic Strona Główna">
            <img src="{{ asset('10/acroclinic-1.png') }}" alt="AcroClinic Logo">
            <div class="ac-logo-text">
                <span class="ac-logo-name">AcroClinic</span>
                <span class="ac-logo-tagline">Pierwszy klub akrobatyki</span>
            </div>
        </a>
        
        <div class="ac-burger" id="burger" onclick="document.getElementById('nav').classList.toggle('active')">
            <span></span>
            <span></span>
            <span></span>
        </div>
        
        <nav class="ac-nav" id="nav">
            <a href="#kalendarz" aria-label="Kalendarz zajęć">Kalendarz</a>
            <a href="{{ url('/dashboard') }}" aria-label="Dziennik">Dziennik</a>
            <a href="{{ url('/polityka-prywatnosci') }}" aria-label="Polityka prywatności">Polityka prywatności</a>
            <a href="{{ url('/regulamin') }}" aria-label="Regulamin">Regulamin</a>
            <a href="#kontakt" aria-label="Kontakt">Kontakt</a>
        </nav>
    </div>
</header>

<!-- HERO -->
<section id="top" class="ac-hero">
    <img src="{{ asset('10/acroclinic-1-1024x834.png') }}" alt="AcroClinic Logo" class="ac-hero-logo">
    <h1>Rozumiemy, czujemy, trenujemy.</h1>
    <p class="ac-hero-subtitle">AcroClinic — pierwszy klub akrobatyki w strukturze IMOPEKSIS.</p>
    <div class="ac-cta-buttons">
        <a href="#programy" class="ac-btn ac-btn-primary">Zobacz programy</a>
        <a href="{{ url('/dashboard') }}" class="ac-btn ac-btn-outline">Dołącz</a>
    </div>
</section>

<!-- O NAS -->
<section class="ac-section" id="o-nas">
    <h2 class="ac-section-title">Kim jesteśmy</h2>
    <div class="ac-about-card">
        <p class="ac-about-lead">
            Każda z nas ma własną historię — pełną sukcesów, wyzwań i powrotów — i dziś chcemy dzielić się tym doświadczeniem z Waszymi dziećmi, aby mogły wzrastać nie tylko jako sportowcy, ale i jako młodzi, świadomi ludzie.
        </p>
        
        <div class="ac-checklist">
            <div class="ac-checklist-item">
                <div class="ac-check-icon">✓</div>
                <div class="ac-checklist-text">
                    <strong>Precyzja i doskonałość ruchu</strong>
                    <span>Metodologia IMOPEKSIS.</span>
                </div>
            </div>
            
            <div class="ac-checklist-item">
                <div class="ac-check-icon">✓</div>
                <div class="ac-checklist-text">
                    <strong>Psychorozwój i charakter</strong>
                    <span>Pewność siebie, praca z emocjami.</span>
                </div>
            </div>
            
            <div class="ac-checklist-item">
                <div class="ac-check-icon">✓</div>
                <div class="ac-checklist-text">
                    <strong>Akrobatyka i taniec na najwyższym poziomie</strong>
                    <span>Profesjonalne podejście do rozwoju sportowego.</span>
                </div>
            </div>
            
            <div class="ac-checklist-item">
                <div class="ac-check-icon">✓</div>
                <div class="ac-checklist-text">
                    <strong>Warsztaty i szkolenia</strong>
                    <span>Stały rozwój i poszerzanie umiejętności.</span>
                </div>
            </div>
            
            <div class="ac-checklist-item">
                <div class="ac-check-icon">✓</div>
                <div class="ac-checklist-text">
                    <strong>Wsparcie ekspertów</strong>
                    <span>Psycholodzy, fizjoterapeuci i specjaliści.</span>
                </div>
            </div>
            
            <div class="ac-checklist-item">
                <div class="ac-check-icon">✓</div>
                <div class="ac-checklist-text">
                    <strong>Pokazy i zawody bez presji wyniku</strong>
                    <span>Radość z procesu i rozwoju.</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PROGRAMY -->
<section class="ac-section" id="programy">
    <h2 class="ac-section-title">Programy</h2>
    <div class="ac-programs-header">
        <a href="#kontakt" class="ac-btn ac-btn-primary">Zgłoś udział</a>
    </div>
    
    <div class="ac-programs-grid">
        <article class="ac-program-card">
            <h3>🤸 Acro</h3>
            <p>Akrobatyka – precyzja, siła i kontrola ciała. Uczymy krok po kroku, budując pewność siebie i bezpieczeństwo.</p>
        </article>
        
        <article class="ac-program-card">
            <h3>🧒 Fit Kid</h3>
            <p>Akrobatyka, taniec i ekspresja sceniczna. Rozwój kondycji, kreatywności i charakteru dla najmłodszych.</p>
        </article>
        
        <article class="ac-program-card">
            <h3>💃 Taniec</h3>
            <p>Od technik podstawowych po choreografie sceniczne. Taniec jako narzędzie rozwoju emocji i wrażliwości.</p>
        </article>
        
        <article class="ac-program-card">
            <h3>📋 Warsztaty szkoleniowe</h3>
            <p>Specjalistyczne zajęcia rozwijające technikę, świadomość ruchu i umiejętność pracy z emocjami. Prowadzone w duchu IMOPEKSIS — z troską o proces i rozwój.</p>
        </article>
        
        <article class="ac-program-card">
            <h3>🧘 Zajęcia wspierające</h3>
            <p>Fizjoterapia, psychologia, teatr — dbamy o ciało, emocje i ekspresję artystyczną.</p>
        </article>
    </div>
</section>

<!-- SKLEP -->
<section class="ac-section ac-shop">
    <h2 class="ac-section-title">Sklep AcroClinic</h2>
    <a href="https://acroclinicshop.wb-trade.pl/" target="_blank" rel="noopener" class="ac-shop-link" aria-label="Odwiedź sklep AcroClinic">
        <div class="ac-shop-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <path d="M16 10a4 4 0 0 1-8 0"></path>
            </svg>
        </div>
        <div class="ac-shop-text">
            <span class="ac-shop-title">Sklep AcroClinic</span>
            <span class="ac-shop-subtitle">Profesjonalny sprzęt treningowy</span>
        </div>
        <div class="ac-shop-arrow">→</div>
    </a>
</section>

<!-- PARTNERZY -->
<section class="ac-section ac-partners">
    <h2 class="ac-section-title">Partnerzy</h2>
    <a href="https://wb-partners.pl/" target="_blank" rel="noopener" class="ac-partner-logo" aria-label="WB Partners - Nasz Partner">
        <img src="{{ asset('10/WB-Partners-Logo.png') }}" alt="WB Partners Logo">
    </a>
</section>

<!-- KALENDARZ ZAJĘĆ -->
<section class="ac-section" id="kalendarz">
    <h2 class="ac-section-title">Kalendarz zajęć</h2>
    <p style="text-align:center; color:var(--gray-500); margin-bottom:32px;">Plan zajęć na bieżący tydzień</p>
    <div class="ac-calendar-week" id="ac-calendar">
        <div class="ac-cal-loading">Ładowanie planu zajęć…</div>
    </div>
    <div style="text-align:center; margin-top:24px;">
        <a href="{{ url('/dashboard') }}" class="ac-btn ac-btn-outline">Zobacz pełny kalendarz</a>
    </div>
</section>

<!-- FOOTER -->
<footer class="ac-footer" id="kontakt">
    <div class="ac-footer-container">
        <div class="ac-footer-copy">
            © <span class="gold">AcroClinic</span> — Wszystkie prawa zastrzeżone
        </div>
        
        <nav class="ac-footer-nav" aria-label="Footer Navigation">
            <a href="{{ url('/') }}">Start</a>
            <span>·</span>
            <a href="{{ url('/dashboard') }}">Dziennik</a>
            <span>·</span>
            <a href="{{ url('/polityka-prywatnosci') }}">Polityka prywatności</a>
            <span>·</span>
            <a href="{{ url('/regulamin') }}">Regulamin</a>
            <span>·</span>
            <a href="#kontakt">Kontakt</a>
        </nav>
        
        <div class="ac-footer-social">
            <a href="https://www.instagram.com/acro_clinic?igsh=dnAxaGJ6bW9qY3pt&utm_source=qr" target="_blank" rel="noopener" class="ac-social-btn" aria-label="Instagram AcroClinic">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            </a>
            <a href="https://www.facebook.com/share/1BNXxaviUe/?mibextid=wwXIfr" target="_blank" rel="noopener" class="ac-social-btn" aria-label="Facebook AcroClinic">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </a>
        </div>
    </div>
</footer>

<!-- SCROLL TO TOP BUTTON -->
<button class="ac-scroll-top" id="scrollTop" onclick="document.getElementById('top').scrollIntoView({behavior: 'smooth'})" aria-label="Przewiń do góry">
    ↑
</button>

<script>
// Scroll to top button visibility
window.addEventListener('scroll', function() {
    const scrollTop = document.getElementById('scrollTop');
    if (window.scrollY > 500) {
        scrollTop.classList.add('visible');
    } else {
        scrollTop.classList.remove('visible');
    }
});

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#') {
            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
                // Close mobile menu if open
                document.getElementById('nav').classList.remove('active');
            }
        }
    });
});

// Public Calendar
(function() {
    const cal = document.getElementById('ac-calendar');
    if (!cal) return;

    const DAYS_PL = ['Poniedziałek','Wtorek','Środa','Czwartek','Piątek','Sobota','Niedziela'];
    const DAYS_SHORT = ['Pon','Wt','Śr','Czw','Pt','Sob','Nd'];

    function getWeekDates() {
        const now = new Date();
        const day = now.getDay();
        const mon = new Date(now);
        mon.setDate(now.getDate() - ((day + 6) % 7));
        const dates = [];
        for (let i = 0; i < 7; i++) {
            const d = new Date(mon);
            d.setDate(mon.getDate() + i);
            dates.push(d);
        }
        return dates;
    }

    function isToday(d) {
        const t = new Date();
        return d.getFullYear() === t.getFullYear() && d.getMonth() === t.getMonth() && d.getDate() === t.getDate();
    }

    function fmt(d) { return d.toISOString().slice(0, 10); }

    fetch('/public/schedule')
        .then(r => r.json())
        .then(sessions => {
            const byDay = {};
            sessions.forEach(s => {
                const day = s.start.slice(0, 10);
                if (!byDay[day]) byDay[day] = [];
                byDay[day].push(s);
            });

            const dates = getWeekDates();
            cal.innerHTML = '';
            dates.forEach((d, i) => {
                const key = fmt(d);
                const events = byDay[key] || [];
                const col = document.createElement('div');
                col.className = 'ac-cal-day' + (isToday(d) ? ' today' : '');
                col.innerHTML = `
                    <div class="ac-cal-day-name">${DAYS_SHORT[i]}</div>
                    <div class="ac-cal-day-num">${d.getDate()}</div>
                    <div class="ac-cal-events">
                        ${events.length ? events.map(e => `
                            <div class="ac-cal-event" style="border-left-color:${e.color}">
                                <span class="ac-cal-event-time">${e.start.slice(11,16)}-${e.end.slice(11,16)}</span>
                                <span class="ac-cal-event-title">${e.title}</span>
                            </div>
                        `).join('') : '<div class="ac-cal-empty">—</div>'}
                    </div>
                `;
                cal.appendChild(col);
            });
        })
        .catch(() => {
            cal.innerHTML = '<div class="ac-cal-loading" style="color:var(--gray-700)">Brak planu zajęć na ten tydzień</div>';
        });
})();
</script>
@endsection
