<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resetowanie hasła</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f4f4f7;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #333333;
            line-height: 1.6;
        }
        .email-wrapper {
            width: 100%;
            padding: 30px 0;
            background-color: #f4f4f7;
        }
        .email-content {
            max-width: 570px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .email-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            padding: 30px 40px;
            text-align: center;
        }
        .email-header h1 {
            color: #ffffff;
            font-size: 22px;
            font-weight: 600;
            margin: 0;
        }
        .email-body {
            padding: 40px;
        }
        .email-body p {
            margin: 0 0 16px;
            font-size: 15px;
            color: #51545e;
        }
        .btn-wrapper {
            text-align: center;
            margin: 30px 0;
        }
        .btn-reset {
            display: inline-block;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: #ffffff !important;
            text-decoration: none;
            padding: 14px 36px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        .link-fallback {
            word-break: break-all;
            font-size: 13px;
            color: #888;
            margin-top: 8px;
        }
        .email-footer {
            padding: 20px 40px;
            text-align: center;
            border-top: 1px solid #eaeaea;
        }
        .email-footer p {
            margin: 0;
            font-size: 12px;
            color: #aaaaaa;
        }
        .warning {
            background-color: #fff8e1;
            border-left: 4px solid #ffc107;
            padding: 12px 16px;
            margin: 20px 0;
            border-radius: 0 4px 4px 0;
            font-size: 13px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-content">
            <div class="email-header">
                <h1>Acroclinic Dziennik</h1>
            </div>
            <div class="email-body">
                <p>Cześć{{ $userName ? ' ' . $userName : '' }},</p>
                <p>Otrzymaliśmy prośbę o zresetowanie hasła do Twojego konta w systemie <strong>Acroclinic Dziennik</strong>.</p>
                <p>Kliknij poniższy przycisk, aby ustawić nowe hasło:</p>

                <div class="btn-wrapper">
                    <a href="{{ $resetLink }}" class="btn-reset">Resetuj hasło</a>
                </div>

                <p class="link-fallback">
                    Jeśli przycisk nie działa, skopiuj i wklej ten link do przeglądarki:<br>
                    {{ $resetLink }}
                </p>

                <div class="warning">
                    <strong>Ważne:</strong> Link jest ważny przez 60 minut. Jeśli nie prosiłeś/aś o reset hasła, zignoruj tę wiadomość – Twoje hasło pozostanie bez zmian.
                </div>
            </div>
            <div class="email-footer">
                <p>Ta wiadomość została wysłana automatycznie. Prosimy na nią nie odpowiadać.</p>
                <p>&copy; {{ date('Y') }} Acroclinic Dziennik</p>
            </div>
        </div>
    </div>
</body>
</html>
