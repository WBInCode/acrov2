<!DOCTYPE html>
<html class="msc-hard-black msc-abs-black-html" lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Acroclinic') }}</title>
    
    <!-- Preload critical assets -->
    <link rel="preload" href="{{ asset('assets/style.min.css') }}" as="style">
    <link rel="preload" href="{{ asset('assets/dashboard.css') }}" as="style">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Assets -->
    <link rel="stylesheet" href="{{ asset('assets/style.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/notifications.css') }}">
    
    <!-- Neural Bg - deferred for performance -->
    <script src="{{ asset('assets/bg-net.js') }}" defer></script>
    <script src="{{ asset('assets/bg-net-auto.js') }}" defer></script>
    <script src="{{ asset('assets/notifications.js') }}" defer></script>
</head>
<body class="msc-hard-black msc-abs-black msc-has-net">

    <div class="msc-theme msc-theme-gold" data-admin="1">
        <div class="msc-dashboard">
            <!-- Hamburger Menu Button -->
            <button class="msc-hamburger" id="msc-hamburger-btn" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <!-- Sidebar Overlay -->
            <div class="msc-sidebar-overlay" id="msc-sidebar-overlay"></div>
            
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
    
    <!-- Mobile Sidebar Toggle -->
    <script>
    (function() {
        const hamburger = document.getElementById('msc-hamburger-btn');
        const sidebar = document.querySelector('.msc-d-sidebar');
        const overlay = document.getElementById('msc-sidebar-overlay');
        
        if (!hamburger || !sidebar || !overlay) return;
        
        function toggleSidebar() {
            sidebar.classList.toggle('msc-sidebar-open');
            overlay.classList.toggle('msc-overlay-visible');
        }
        
        hamburger.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);
        
        // Close sidebar when clicking navigation link on mobile
        const navLinks = sidebar.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    toggleSidebar();
                }
            });
        });
    })();
    </script>
</body>
</html>
