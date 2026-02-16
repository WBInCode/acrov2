<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regulamin - {{ config('app.name', 'Acroclinic') }}</title>
    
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
            <h1 class="msc-legal-title">📜 Regulamin Serwisu</h1>
            <p class="msc-legal-subtitle">Zasady korzystania z systemu Acroclinic</p>
        </header>

        <div class="msc-legal-content">
            <h2>1. Postanowienia ogólne</h2>
            <p>Niniejszy Regulamin określa zasady korzystania z systemu Acroclinic, prawa i obowiązki Użytkowników oraz Administratora.</p>
            <ol>
                <li>Akceptacja Regulaminu jest warunkiem korzystania z serwisu.</li>
                <li>System służy zarządzaniu uczestnictwem w zajęciach sportowych, komunikacji i rozliczeniom.</li>
                <li>Serwis jest dostępny dla zarejestrowanych użytkowników po zalogowaniu.</li>
            </ol>
            
            <div class="msc-legal-note">
                <strong>Wskazówka:</strong> Informacje o przetwarzaniu danych osobowych znajdziesz w <a href="/polityka-prywatnosci" style="color: #fbbf24; text-decoration: underline;">Polityce prywatności</a>.
            </div>

            <h2>2. Definicje</h2>
            <ol>
                <li><strong>Serwis</strong> – system informatyczny Acroclinic dostępny pod adresem określonym przez Administratora.</li>
                <li><strong>Użytkownik</strong> – osoba posiadająca konto w Serwisie (uczestnik, trener, administrator).</li>
                <li><strong>Administrator</strong> – podmiot zarządzający Serwisem (Fundacja lub podmiot upoważniony).</li>
                <li><strong>Konto</strong> – zbiór danych i uprawnień przypisanych do Użytkownika w systemie.</li>
                <li><strong>Zajęcia</strong> – treningi, kursy lub inne aktywności organizowane przez podmiot zarządzający.</li>
            </ol>

            <h2>3. Warunki korzystania</h2>
            <ol>
                <li>Użytkownik korzysta z Serwisu zgodnie z prawem, Regulaminem i dobrymi obyczajami.</li>
                <li>Zakazane jest:
                    <ul>
                        <li>Dostarczanie treści bezprawnych, obraźliwych lub naruszających prawa osób trzecich</li>
                        <li>Zakłócanie działania Serwisu lub prób nieuprawnionego dostępu</li>
                        <li>Udostępnianie danych logowania innym osobom</li>
                        <li>Wykorzystywanie Serwisu w celach innych niż przewidziane</li>
                    </ul>
                </li>
                <li>Użytkownik ponosi pełną odpowiedzialność za działania wykonywane z jego konta.</li>
            </ol>

            <h2>4. Rejestracja i konta</h2>
            <h3>4.1. Tworzenie konta</h3>
            <ol>
                <li>Konta tworzone są przez Administratora lub osoby upoważnione.</li>
                <li>Użytkownik otrzymuje dane logowania (login i hasło) drogą elektroniczną lub osobiście.</li>
                <li>Przy pierwszym logowaniu zaleca się zmianę hasła na własne.</li>
            </ol>

            <h3>4.2. Dane w koncie</h3>
            <ol>
                <li>Użytkownik zobowiązany jest do podania prawdziwych danych.</li>
                <li>W przypadku zmiany danych (adres e-mail, telefon) należy niezwłocznie zaktualizować je w profilu.</li>
                <li>Zabezpieczenie dostępu do konta (silne hasło, ochrona urządzenia) leży po stronie Użytkownika.</li>
            </ol>

            <h3>4.3. Usunięcie konta</h3>
            <p>Administrator może zablokować lub usunąć konto w przypadku:</p>
            <ul>
                <li>Naruszenia postanowień Regulaminu</li>
                <li>Działań zagrażających bezpieczeństwu systemu</li>
                <li>Żądania Użytkownika</li>
                <li>Zakończenia świadczenia usług (np. rezygnacja z zajęć)</li>
            </ul>

            <h2>5. Funkcje Serwisu</h2>
            <h3>5.1. Dla uczestników</h3>
            <ul>
                <li><strong>Grafik</strong> – przeglądanie harmonogramu zajęć</li>
                <li><strong>Dziennik obecności</strong> – sprawdzanie historii uczestnictwa</li>
                <li><strong>Wiadomości</strong> – komunikacja z trenerami i administracją</li>
                <li><strong>Płatności</strong> – podgląd sald i historii wpłat</li>
                <li><strong>Profil</strong> – zarządzanie danymi osobistymi</li>
            </ul>

            <h3>5.2. Dla trenerów i administratorów</h3>
            <ul>
                <li>Zarządzanie grupami i zajęciami</li>
                <li>Rejestracja obecności uczestników</li>
                <li>Zatwierdzanie rejestracji</li>
                <li>Wysyłanie wiadomości grupowych</li>
                <li>Podgląd raportów i statystyk</li>
            </ul>

            <h2>6. Bezpieczeństwo</h2>
            <ol>
                <li>Stosujemy środki techniczne i organizacyjne adekwatne do ryzyka.</li>
                <li>Dane przesyłane są szyfrowanym kanałem (HTTPS).</li>
                <li>Użytkownik powinien korzystać z aktualnego oprogramowania i zabezpieczeń antywirusowych.</li>
                <li>Podejrzane zachowania należy zgłaszać Administratorowi.</li>
            </ol>

            <h2>7. Prawa autorskie</h2>
            <ol>
                <li>Serwis, jego interfejs, grafiki i treści są chronione prawem autorskim.</li>
                <li>Bez zgody Administratora nie wolno kopiować, modyfikować ani rozpowszechniać elementów Serwisu.</li>
                <li>Użytkownik może korzystać z Serwisu wyłącznie w zakresie niezbędnym do realizacji usługi.</li>
            </ol>

            <h2>8. Odpowiedzialność</h2>
            <ol>
                <li>Serwis ma charakter pomocniczy w organizacji zajęć; nie stanowi gwarancji jakości świadczonych usług sportowych.</li>
                <li>Administrator nie odpowiada za:
                    <ul>
                        <li>Przerwy w dostępie spowodowane siłą wyższą lub pracami konserwacyjnymi</li>
                        <li>Utratę danych wynikającą z działań Użytkownika</li>
                        <li>Szkody wynikające z nieprawidłowego użycia Serwisu</li>
                    </ul>
                </li>
                <li>Administrator dokłada starań, aby dane w systemie były aktualne, ale nie ponosi odpowiedzialności za ewentualne rozbieżności.</li>
            </ol>

            <h2>9. Reklamacje</h2>
            <ol>
                <li>Reklamacje dotyczące działania Serwisu należy zgłaszać przez wiadomość wewnętrzną lub e-mail na adres wskazany przez Administratora.</li>
                <li>Reklamacja powinna zawierać opis problemu oraz dane kontaktowe.</li>
                <li>Administrator rozpatruje reklamacje w ciągu 14 dni roboczych.</li>
                <li>Odpowiedź zostanie przesłana na adres e-mail podany w reklamacji.</li>
            </ol>

            <h2>10. Dane osobowe</h2>
            <p>Szczegółowe informacje o przetwarzaniu danych osobowych zawiera <a href="/polityka-prywatnosci" style="color: #fbbf24; text-decoration: underline;">Polityka prywatności</a>.</p>

            <h2>11. Zmiany regulaminu</h2>
            <ol>
                <li>Regulamin może ulec zmianie z ważnych przyczyn, w tym:
                    <ul>
                        <li>Zmian przepisów prawa</li>
                        <li>Wprowadzenia nowych funkcji Serwisu</li>
                        <li>Poprawy bezpieczeństwa</li>
                    </ul>
                </li>
                <li>Informacje o zmianach publikujemy w Serwisie z 7-dniowym wyprzedzeniem.</li>
                <li>Dalsze korzystanie z Serwisu po wejściu w życie zmian oznacza akceptację nowego Regulaminu.</li>
            </ol>

            <h2>12. Postanowienia końcowe</h2>
            <ol>
                <li>W sprawach nieuregulowanych Regulaminem stosuje się przepisy prawa polskiego.</li>
                <li>Spory rozstrzygane są przez sąd właściwy dla siedziby Administratora.</li>
                <li>Regulamin wchodzi w życie z dniem publikacji.</li>
            </ol>

            <h2>13. Kontakt</h2>
            <p>Sprawy dotyczące Regulaminu:</p>
            <ul>
                <li><strong>E-mail:</strong> rzeszow@basketballclinic.eu</li>
                <li><strong>Telefon:</strong> 512 206 472 / 512 206 471</li>
                <li><strong>Adres:</strong> Fundacja Rozwoju Kultury Fizycznej i Sportu "Basketball Clinic", ul. Kolorowa 24/9, 35-235 Rzeszów</li>
            </ul>
        </div>

        <footer class="msc-legal-footer">
            <p>Ostatnia aktualizacja: 5 lutego 2026</p>
            <p>© 2026 Acroclinic - System zarządzania klubem sportowym</p>
        </footer>
    </div>

</body>
</html>
