<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Acroclinic') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Design System (v3) -->
    <link rel="stylesheet" href="{{ asset('assets/design-system.css') }}?v={{ filemtime(public_path('assets/design-system.css')) }}">
    <!-- Legacy compat -->
    <link rel="stylesheet" href="{{ asset('assets/dashboard-v2.css') }}?v={{ filemtime(public_path('assets/dashboard-v2.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/schedule-new.css') }}?v={{ filemtime(public_path('assets/schedule-new.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/notifications.css') }}">
    @stack('styles')
</head>
<body>
    <div class="app">
        <!-- Mobile Header -->
        <button class="mobile-menu-btn" id="msc-hamburger-btn" aria-label="Toggle menu">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        
        <!-- Sidebar Overlay -->
        <div class="sidebar-overlay" id="msc-sidebar-overlay"></div>
        
        @include('components.sidebar')

        <main class="main">
            <header class="topbar">
                <div class="topbar-left">
                    <nav class="topbar-breadcrumb">
                        @hasSection('breadcrumb-parent')
                            <a href="@yield('breadcrumb-parent-url', '/dashboard')" class="tb-parent">@yield('breadcrumb-parent')</a>
                            <span class="tb-sep">›</span>
                        @endif
                        <span class="tb-current">@yield('header', 'Pulpit')</span>
                    </nav>
                </div>
                <div class="topbar-actions">
                    @yield('topbar-actions')
                    <div class="topbar-user">
                        <div class="avatar">{{ substr(Auth::user()->first_name, 0, 1) }}{{ substr(Auth::user()->last_name, 0, 1) }}</div>
                        <span class="topbar-name">{{ Auth::user()->first_name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-logout" title="Wyloguj się">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        </button>
                    </form>
                </div>
            </header>

            <div class="content">
                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
    
    <script>
    (function() {
        const hamburger = document.getElementById('msc-hamburger-btn');
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('msc-sidebar-overlay');
        if (!hamburger || !sidebar || !overlay) return;
        function toggle() {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('visible');
        }
        hamburger.addEventListener('click', toggle);
        overlay.addEventListener('click', toggle);
        sidebar.querySelectorAll('a').forEach(l => l.addEventListener('click', () => {
            if (window.innerWidth <= 860) toggle();
        }));
    })();
    </script>
</body>
</html>
