<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - {{ config('app.name', 'Acroclinic') }}</title>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        html, body { 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #0a0a0a;
            color: #eee;
            line-height: 1.6;
            min-height: 100vh;
        }
        
        .msc-legal-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 60px 30px;
        }
        
        .msc-legal-header {
            text-align: center;
            margin-bottom: 50px;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .msc-legal-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 12px;
        }
        
        .msc-legal-subtitle {
            color: #888;
            font-size: 0.95rem;
        }
        
        .msc-legal-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: rgba(245,158,11,0.1);
            color: #f59e0b;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-bottom: 30px;
            transition: all 0.2s;
        }
        
        .msc-legal-back:hover {
            background: rgba(245,158,11,0.2);
            transform: translateX(-5px);
        }
        
        .msc-legal-content {
            line-height: 1.8;
        }
        
        .msc-legal-content h2 {
            color: #f59e0b;
            font-size: 1.8rem;
            font-weight: 700;
            margin-top: 50px;
            margin-bottom: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        
        .msc-legal-content h3 {
            color: #fbbf24;
            font-size: 1.3rem;
            font-weight: 600;
            margin-top: 30px;
            margin-bottom: 15px;
        }
        
        .msc-legal-content p {
            margin-bottom: 15px;
            color: #ccc;
        }
        
        .msc-legal-content ol, .msc-legal-content ul {
            margin-left: 25px;
            margin-bottom: 20px;
        }
        
        .msc-legal-content li {
            margin-bottom: 10px;
            color: #ccc;
        }
        
        .msc-legal-content strong {
            color: #fff;
            font-weight: 600;
        }
        
        .msc-legal-content a {
            color: #fbbf24;
            text-decoration: underline;
        }
        
        .msc-legal-note {
            background: rgba(245,158,11,0.1);
            border-left: 3px solid #f59e0b;
            padding: 15px 20px;
            margin: 25px 0;
            border-radius: 8px;
        }
        
        .msc-legal-note strong {
            color: #f59e0b;
        }
        
        .msc-legal-footer {
            margin-top: 60px;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.1);
            text-align: center;
            color: #666;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <div class="msc-legal-container">
        <a href="/" class="msc-legal-back">
            ← Powrót do strony głównej
        </a>
        
        <header class="msc-legal-header">
            <h1 class="msc-legal-title">{{ $pageType === 'terms' ? '📜' : '🔒' }} {{ $title }}</h1>
            <p class="msc-legal-subtitle">
                @if($pageType === 'terms')
                    Zasady korzystania z systemu Acroclinic
                @else
                    Informacje o przetwarzaniu danych osobowych
                @endif
            </p>
        </header>

        <div class="msc-legal-content">
            {!! $content !!}
        </div>

        <footer class="msc-legal-footer">
            <p>© {{ date('Y') }} Acroclinic - System zarządzania klubem sportowym</p>
        </footer>
    </div>

</body>
</html>
