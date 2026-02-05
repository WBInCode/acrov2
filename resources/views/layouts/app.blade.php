<!DOCTYPE html>
<html class="msc-hard-black msc-abs-black-html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'MenageSC') }}</title>
    
    <!-- Preload critical assets -->
    <link rel="preload" href="{{ asset('assets/style.min.css') }}" as="style">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Assets -->
    <link rel="stylesheet" href="{{ asset('assets/style.min.css') }}">
    
    <!-- Neural Bg - deferred for performance -->
    <script src="{{ asset('assets/bg-net.js') }}" defer></script>
    <script src="{{ asset('assets/bg-net-auto.js') }}" defer></script>



    <style>
        html.msc-abs-black-html, body.msc-abs-black { color-scheme: only dark !important }
        html.msc-hard-black, body.msc-hard-black { background: #000 !important; min-height: 100% }
        
        /* PREMIUM DASHBOARD STYLES */
        :root {
            --msc-bg: #050505;
            --msc-panel: #0e0e0e;
            --msc-border: #1f1f1f;
            --msc-gold: #D4AF37;
            --msc-gold-dim: rgba(212, 175, 55, 0.1);
            --msc-text-main: #eee;
            --msc-text-mute: #888;
        }

        body { font-family: 'Inter', sans-serif; background: var(--msc-bg); color: var(--msc-text-main); }

        /* SIDEBAR */
        .msc-d-sidebar {
            width: 260px; background: #080808; border-right: 1px solid var(--msc-border);
            display: flex; flex-direction: column; position: fixed; top: 0; bottom: 0; left: 0; z-index: 100;
        }
        .msc-d-brand {
            height: 80px; display: flex; align-items: center; padding: 0 25px;
            font-size: 1.2rem; font-weight: 800; color: #fff; letter-spacing: -0.5px;
            border-bottom: 1px solid var(--msc-border);
        }
        .msc-d-brand span { color: var(--msc-gold); margin-left: 2px; }
        
        .msc-d-nav { padding: 20px 15px; flex: 1; display: flex; flex-direction: column; gap: 5px; }
        .msc-d-nav a {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 15px; border-radius: 10px; color: var(--msc-text-mute); text-decoration: none;
            font-size: 0.9rem; font-weight: 500; transition: 0.2s;
        }
        .msc-d-nav a:hover, .msc-d-nav a.active {
            background: var(--msc-gold-dim); color: var(--msc-gold);
        }
        .msc-d-nav a.active { font-weight: 700; border-left: 3px solid var(--msc-gold); }
        
        /* Sekcja nawigacji */
        .msc-nav-section {
            font-size: 0.7rem; color: #555; text-transform: uppercase; font-weight: 700;
            padding: 18px 15px 8px; letter-spacing: 0.5px;
        }
        
        /* Kontener strony z paddingiem */
        .msc-page-content { padding: 30px 40px; }

        /* MAIN CONTENT - NUCLEAR FIX */
        body, html { width: 100%; overflow-x: hidden; }
        
        .msc-theme, .msc-theme-gold {
            width: 100% !important;
            max-width: none !important;
            display: block !important;
        }

        .msc-dashboard { 
            /* Override style.css grid - sidebar is fixed, so no grid column for it */
            display: block !important;
            grid-template-columns: 1fr !important;
            margin-left: 260px; 
            padding: 0;
            min-height: 100vh; 
            width: auto !important;
            max-width: none !important;
            box-sizing: border-box; 
        }
        .msc-d-main { 
            width: 100%; 
            max-width: none !important; 
            margin: 0; 
            padding: 0; 
            display: block;
        }
        
        .msc-d-top {
            height: 80px; display: flex; align-items: center; justify-content: space-between;
            padding: 0 40px; border-bottom: 1px solid var(--msc-border);
            background: rgba(5,5,5,0.8); backdrop-filter: blur(10px);
            position: sticky; top: 0; z-index: 90;
            width: 100%; box-sizing: border-box;
            max-width: none !important;
        }

        /* Override generic cards within dashboard to be full width */
        .msc-d-main .msc-card, 
        .msc-d-main .msc-sched-wrapper,
        .msc-d-main .msc-table-wrap,
        .msc-card {
            width: 100% !important; max-width: none !important; box-sizing: border-box;
        }

        .msc-d-heading { font-size: 1.5rem; font-weight: 700; color: #fff; }
        .msc-user-profile { display: flex; align-items: center; gap: 15px; }
        .msc-user-avatar { 
            width: 40px; height: 40px; border-radius: 50%; background: #222; 
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: var(--msc-gold); border: 1px solid #333;
        }

        /* GRID SYSTEM */
        .msc-grid-dashboard {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px;
            padding: 40px; width: 100%; box-sizing: border-box; max-width: none !important;
        }
        
        /* WIDGETS */
        .msc-widget {
            background: var(--msc-panel); border: 1px solid var(--msc-border);
            border-radius: 20px; padding: 30px; position: relative; overflow: hidden;
            transition: 0.3s; text-decoration: none; /* Removed underline */
        }
        .msc-widget:hover { transform: translateY(-5px); border-color: #333; }
        .msc-widget-icon { font-size: 2rem; margin-bottom: 15px; }
        .msc-widget-title { font-size: 1.2rem; font-weight: 700; margin-bottom: 8px; color: #fff; }
        .msc-widget-desc { font-size: 0.9rem; color: var(--msc-text-mute); line-height: 1.5; }
        
        .msc-welcome-card {
            grid-column: 1 / -1;
            background: linear-gradient(135deg, #1a1a1a 0%, #000 100%);
            border: 1px solid #333; padding: 40px; display: flex; align-items: center; justify-content: space-between;
        }
        .msc-welcome-text h2 { margin: 0 0 10px; font-size: 2rem; color: #fff; }
        .msc-welcome-text p { color: #aaa; margin: 0; }
    </style>
</head>
<body class="msc-hard-black msc-abs-black msc-has-net">

    <div class="msc-theme msc-theme-gold" data-admin="1">
        <div class="msc-dashboard">
            @include('components.sidebar')

            <main class="msc-d-main">
                <header class="msc-d-top">
                    <!-- Title Section -->
                    <h1 id="msc-d-heading">@yield('header', 'Pulpit')</h1>
                    
                    <div class="msc-d-actions">
                        <span class="msc-user-name">{{ Auth::user()->full_name }} ({{ Auth::user()->isAdmin() ? 'Admin' : (Auth::user()->isModerator() ? 'Trener' : 'Uczestnik') }})</span>
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="msc-logout-btn" title="Wyloguj się" style="background:none;border:none;cursor:pointer;">
                                <span class="msc-logout-text">Wyloguj</span>
                            </button>
                        </form>
                    </div>
                </header>

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    @stack('scripts')
</body>
</html>
