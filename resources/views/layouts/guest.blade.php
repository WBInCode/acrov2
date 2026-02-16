<!DOCTYPE html>
<html class="msc-hard-black msc-abs-black-html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Acroclinic Dziennik') }} - Logowanie</title>
    
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <script src="{{ asset('assets/bg-net.js') }}"></script>
    <script src="{{ asset('assets/bg-net-auto.js') }}"></script>

    <style>
        html.msc-abs-black-html, body.msc-abs-black { color-scheme: only dark !important }
        html.msc-hard-black, body.msc-hard-black { background: #000 !important; min-height: 100% }
    </style>
</head>
<body class="msc-hard-black msc-abs-black msc-has-net">
    <div class="msc-modern msc-auth-black msc-auth-theme-gold">
        @yield('content')
    </div>
    
    @stack('scripts')
</body>
</html>
