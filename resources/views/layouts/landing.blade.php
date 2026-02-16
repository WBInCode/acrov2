<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="msc-abs-black-html">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/logo.png') }}">
    
    <!-- Google Fonts - Roboto & Roboto Slab -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Roboto:wght@400;500;600;700&family=Roboto+Slab:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    
    <!-- Neural Background -->
    <script src="{{ asset('assets/bg-net.js') }}"></script>
    <script src="{{ asset('assets/bg-net-auto.js') }}"></script>
</head>
<body class="msc-landing-body msc-has-net">
    
    <!-- Landing Page - NO msc-theme classes to avoid conflicts -->
    <div class="msc-landing">
        @yield('content')
    </div>
    
    @include('components.cookie-consent')
    
    <script>
        // Optional refined interactions can go here
    </script>
</body>
</html>

