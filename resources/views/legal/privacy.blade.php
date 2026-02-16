<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Polityka Prywatności - {{ config('app.name', 'Acroclinic') }}</title>
    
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
        
        .msc-legal-content h4 {
            color: #fcd34d;
            font-size: 1.1rem;
            font-weight: 600;
            margin-top: 25px;
            margin-bottom: 12px;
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
        
        .msc-legal-table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
            background: rgba(20,20,20,0.8);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .msc-legal-table th {
            background: rgba(245,158,11,0.15);
            color: #f59e0b;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .msc-legal-table td {
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            color: #ccc;
        }
        
        .msc-legal-table tr:last-child td {
            border-bottom: none;
        }
        
        .msc-legal-highlight {
            background: rgba(34,197,94,0.1);
            border-left: 3px solid #22c55e;
            padding: 15px 20px;
            margin: 25px 0;
            border-radius: 8px;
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
            <h1 class="msc-legal-title">🔒 Polityka Prywatności</h1>
            <p class="msc-legal-subtitle">Informacje o przetwarzaniu danych osobowych zgodnie z RODO/GDPR</p>
        </header>

        <div class="msc-legal-content">
            <h2>Administrator danych</h2>
            <div class="msc-legal-highlight">
                <p><strong>Fundacja Rozwoju Kultury Fizycznej i Sportu "Basketball Clinic"</strong></p>
                <ul style="list-style: none; margin: 0; padding: 0;">
                    <li>📍 <strong>Adres:</strong> 35-235 Rzeszów, ul. Kolorowa 24/9</li>
                    <li>🏢 <strong>NIP:</strong> 5170440723</li>
                    <li>✉️ <strong>E-mail:</strong> rzeszow@basketballclinic.eu</li>
                    <li>📞 <strong>Telefon:</strong> 512 206 472 / 512 206 471</li>
                </ul>
            </div>

            <h2>Cel dokumentu</h2>
            <p>Niniejsza Polityka Prywatności wyjaśnia zasady przetwarzania danych osobowych w systemie Acroclinic zgodnie z Rozporządzeniem Parlamentu Europejskiego i Rady (UE) 2016/679 z dnia 27 kwietnia 2016 r. (RODO/GDPR).</p>

            <h2>Jakie dane przetwarzamy</h2>
            <ol>
                <li><strong>Dane identyfikacyjne i kontaktowe</strong> uczestnika oraz rodzica/opiekuna prawnego (w przypadku osób poniżej 18. roku życia):
                    <ul>
                        <li>Imię i nazwisko</li>
                        <li>Adres e-mail</li>
                        <li>Numer telefonu</li>
                        <li>Data urodzenia</li>
                    </ul>
                </li>
                <li><strong>Dane rozliczeniowe i płatnicze</strong>:
                    <ul>
                        <li>Informacje o wpłatach i zobowiązaniach</li>
                        <li>Historia transakcji</li>
                        <li>Stan konta (bez przechowywania pełnych numerów kart płatniczych)</li>
                    </ul>
                </li>
                <li><strong>Dane udziału w zajęciach</strong>:
                    <ul>
                        <li>Dziennik obecności</li>
                        <li>Przynależność do grupy</li>
                        <li>Poziom zaawansowania</li>
                        <li>Postępy i notatki trenerskie</li>
                    </ul>
                </li>
                <li><strong>Informacje o zdrowiu</strong> niezbędne dla bezpieczeństwa zajęć – <strong>wyłącznie za wyraźną zgodą</strong>:
                    <ul>
                        <li>Przeciwwskazania medyczne</li>
                        <li>Alergie</li>
                        <li>Ograniczenia fizyczne</li>
                    </ul>
                </li>
                <li><strong>Wizerunek</strong> (zdjęcia/nagrania wideo) – gdy wyrażono odrębną zgodę</li>
                <li><strong>Dane techniczne</strong> o korzystaniu z serwisu:
                    <ul>
                        <li>Adres IP</li>
                        <li>Pliki cookies</li>
                        <li>Identyfikatory urządzeń</li>
                        <li>Logi systemowe</li>
                    </ul>
                </li>
            </ol>

            <h2>Cele i podstawy prawne przetwarzania</h2>

            <h3>1. Kontakt</h3>
            <ul>
                <li><strong>Cel:</strong> Odpowiedzi na zapytania kierowane przez formularz kontaktowy lub e-mail</li>
                <li><strong>Podstawa prawna:</strong> Art. 6 ust. 1 lit. f RODO – uzasadniony interes Administratora</li>
            </ul>

            <h3>2. Realizacja usług</h3>
            <ul>
                <li><strong>Cel:</strong> Rejestracja, organizacja i realizacja zajęć, komunikacja organizacyjna, zarządzanie uczestnictwem</li>
                <li><strong>Podstawa prawna:</strong> Art. 6 ust. 1 lit. b RODO – wykonanie umowy</li>
                <li><strong>Dane zdrowotne:</strong> Art. 9 ust. 2 lit. a RODO (zgoda) lub lit. c (ochrona żywotnych interesów)</li>
            </ul>

            <h3>3. Rozliczenia</h3>
            <ul>
                <li><strong>Cel:</strong> Prowadzenie księgowości, rozliczenia podatkowe, archiwizacja dokumentacji</li>
                <li><strong>Podstawa prawna:</strong> Art. 6 ust. 1 lit. c RODO – obowiązek prawny</li>
            </ul>

            <h3>4. Bezpieczeństwo</h3>
            <ul>
                <li><strong>Cel:</strong> Zapewnienie bezpieczeństwa uczestników, dochodzenie i obrona roszczeń, zapewnienie jakości usług</li>
                <li><strong>Podstawa prawna:</strong> Art. 6 ust. 1 lit. f RODO – uzasadniony interes Administratora</li>
            </ul>

            <h3>5. Analiza i statystyki</h3>
            <ul>
                <li><strong>Cel:</strong> Tworzenie statystyk, ulepszanie serwisu, analiza frekwencji</li>
                <li><strong>Podstawa prawna:</strong> Cookies analityczne/marketingowe wyłącznie za zgodą (Art. 6 ust. 1 lit. a RODO)</li>
            </ul>

            <h3>6. Komunikacja marketingowa</h3>
            <ul>
                <li><strong>Cel:</strong> Marketing bezpośredni (newsletter, oferty), publikacja wizerunku (strona www, media społecznościowe)</li>
                <li><strong>Podstawa prawna:</strong> Zgoda (Art. 6 ust. 1 lit. a RODO) zgodnie z ustawą o świadczeniu usług drogą elektroniczną i Prawem telekomunikacyjnym</li>
            </ul>

            <h2>Pliki Cookies i technologie podobne</h2>
            <p>Serwis wykorzystuje pliki cookies w następujących celach:</p>

            <ul>
                <li>✅ <strong>Niezbędne</strong> – zapewnienie działania serwisu (logowanie, nawigacja, bezpieczeństwo)</li>
                <li>📊 <strong>Analityczne</strong> – statystyki odwiedzin i zdarzeń (anonimowe lub zanonimizowane dane)</li>
                <li>🎯 <strong>Marketingowe/funkcjonalne</strong> – treści osadzone, kampanie reklamowe (tylko za zgodą)</li>
            </ul>

            <div class="msc-legal-note">
                <strong>Zarządzanie cookies:</strong> Przy pierwszej wizycie w serwisie wyświetlamy baner zgody. Zgodami można zarządzać w ustawieniach przeglądarki lub panelu preferencji (CMP).
            </div>

            <h2>Odbiorcy danych i transfery</h2>
            <p>Dane osobowe mogą być przekazywane następującym kategoriom podmiotów przetwarzającym dane na nasze zlecenie:</p>

            <ul>
                <li>Dostawcy usług hostingowych i poczty elektronicznej</li>
                <li>Dostawcy systemu zapisów i dziennika obecności</li>
                <li>Systemy CRM i mailingowe</li>
                <li>Bramki płatnicze i operatorzy płatności</li>
                <li>Dostawcy usług chmurowych (backup, archiwizacja)</li>
                <li>Biuro rachunkowe</li>
                <li>Kancelaria prawna (w przypadku sporów)</li>
                <li>Ubezpieczyciel (w uzasadnionych przypadkach)</li>
                <li>Dostawcy serwisu IT</li>
            </ul>

            <div class="msc-legal-note">
                <p><strong>Transfery poza Europejski Obszar Gospodarczy (EOG):</strong></p>
                <p>Jeśli dane są przekazywane poza EOG, odbywa się to na podstawie standardowych klauzul umownych (SCC) zatwierdzonych przez Komisję Europejską lub innych mechanizmów z art. 46 RODO.</p>
            </div>

            <h3>Źródła danych</h3>
            <p>Dane pozyskujemy:</p>
            <ul>
                <li>Bezpośrednio od osoby, której dane dotyczą lub rodzica/opiekuna prawnego (formularze online, e-mail, telefon, osobiście w siedzibie)</li>
                <li>Z systemu zapisów i dziennika obecności (dane generowane automatycznie)</li>
                <li>Ze współpracy ze szkołą/klubem – w niezbędnym zakresie</li>
            </ul>

            <h2>Okres przechowywania danych</h2>
            
            <table class="msc-legal-table">
                <thead>
                    <tr>
                        <th>Typ danych</th>
                        <th>Okres przechowywania</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Dane umowne i dziennik obecności</strong></td>
                        <td>Czas trwania umowy + 6 lat (przedawnienie roszczeń cywilnoprawnych)</td>
                    </tr>
                    <tr>
                        <td><strong>Dokumenty księgowe</strong></td>
                        <td>5 lat od końca roku podatkowego (obowiązek prawny)</td>
                    </tr>
                    <tr>
                        <td><strong>Dane zdrowotne</strong></td>
                        <td>Czas trwania zajęć lub do momentu wycofania zgody</td>
                    </tr>
                    <tr>
                        <td><strong>Marketing / newsletter</strong></td>
                        <td>Do czasu wycofania zgody</td>
                    </tr>
                    <tr>
                        <td><strong>Wizerunek</strong></td>
                        <td>Do czasu wycofania zgody lub odwołania publikacji</td>
                    </tr>
                    <tr>
                        <td><strong>Logi serwera / cookies</strong></td>
                        <td>Zgodnie z cyklem życia technicznego (zwykle do 12 miesięcy)</td>
                    </tr>
                </tbody>
            </table>

            <div class="msc-legal-note">
                <p><strong>Wymóg podania danych:</strong></p>
                <p>Dane niezbędne do zawarcia umowy (imię, nazwisko, e-mail, telefon) są wymagane do świadczenia usługi. Ich niepodanie uniemożliwia realizację zajęć. Podanie danych zdrowotnych jest dobrowolne, ale ich brak może skutkować niedopuszczeniem do zajęć ze względów bezpieczeństwa.</p>
            </div>

            <h2>Bezpieczeństwo i minimalizacja</h2>
            <p>Stosujemy następujące środki techniczne i organizacyjne ochrony danych:</p>

            <ul>
                <li>✅ Szyfrowanie transmisji danych (protokół HTTPS/TLS)</li>
                <li>✅ Kontrola dostępu i autoryzacja użytkowników</li>
                <li>✅ Polityki haseł i uwierzytelnianie wieloskładnikowe (dla adminów)</li>
                <li>✅ Regularne kopie zapasowe (backup)</li>
                <li>✅ Ograniczenia dostępu do danych wrażliwych (dzieci, dane zdrowotne)</li>
                <li>✅ Szkolenia personelu w zakresie ochrony danych</li>
                <li>✅ Procedury zgłaszania naruszeń bezpieczeństwa</li>
                <li>✅ Minimalizacja danych – przetwarzamy tylko dane niezbędne</li>
            </ul>

            <div class="msc-legal-highlight">
                <p><strong>Zautomatyzowane decyzje:</strong></p>
                <p>Nie podejmujemy decyzji wywołujących skutki prawne lub podobnie istotnie wpływających na osobę w oparciu wyłącznie o zautomatyzowane przetwarzanie (w tym profilowanie).</p>
            </div>

            <h2>Prawa osób, których dane dotyczą</h2>
            
            <table class="msc-legal-table">
                <thead>
                    <tr>
                        <th>Prawo</th>
                        <th>Opis</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Dostęp</strong></td>
                        <td>Uzyskanie informacji, czy i jakie dane przetwarzamy, otrzymanie kopii danych</td>
                    </tr>
                    <tr>
                        <td><strong>Sprostowanie</strong></td>
                        <td>Poprawienie nieprawidłowych lub uzupełnienie niepełnych danych</td>
                    </tr>
                    <tr>
                        <td><strong>Usunięcie</strong></td>
                        <td>Żądanie usunięcia danych ("prawo do bycia zapomnianym") – jeśli nie istnieją podstawy prawne do dalszego przetwarzania</td>
                    </tr>
                    <tr>
                        <td><strong>Ograniczenie</strong></td>
                        <td>Ograniczenie przetwarzania (np. na czas weryfikacji prawidłowości danych)</td>
                    </tr>
                    <tr>
                        <td><strong>Sprzeciw</strong></td>
                        <td>Sprzeciw wobec przetwarzania opartego na uzasadnionym interesie administratora</td>
                    </tr>
                    <tr>
                        <td><strong>Przenoszenie</strong></td>
                        <td>Otrzymanie danych w ustrukturyzowanym, powszechnie używanym formacie nadającym się do odczytu maszynowego</td>
                    </tr>
                    <tr>
                        <td><strong>Cofnięcie zgody</strong></td>
                        <td>Wycofanie zgody na przetwarzanie w dowolnym momencie (nie wpływa na zgodność z prawem przetwarzania przed cofnięciem)</td>
                    </tr>
                </tbody>
            </table>

            <div class="msc-legal-highlight">
                <p><strong>Skarga do organu nadzorczego:</strong></p>
                <p>Przysługuje prawo wniesienia skargi do <strong>Prezesa Urzędu Ochrony Danych Osobowych (UODO)</strong></p>
                <ul style="list-style: none; padding: 0;">
                    <li>📍 Adres: ul. Stawki 2, 00-193 Warszawa</li>
                    <li>🌐 Web: <a href="https://uodo.gov.pl" target="_blank" style="color: #fbbf24;">uodo.gov.pl</a></li>
                </ul>
            </div>

            <h3>Kontakt w sprawach RODO</h3>
            <p>Aby skorzystać z powyższych praw, prosimy o kontakt:</p>
            <ul>
                <li>✉️ <strong>E-mail:</strong> rzeszow@basketballclinic.eu</li>
                <li>📞 <strong>Telefon:</strong> 512 206 472 / 512 206 471</li>
                <li>📍 <strong>Adres korespondencyjny:</strong> ul. Kolorowa 24/9, 35-235 Rzeszów</li>
            </ul>

            <h2>Dane dzieci i osoby małoletnie</h2>
            <p>Usługi świadczone drogą elektroniczną dla osób poniżej 16. roku życia wymagają zgody lub nadzoru rodzica/opiekuna prawnego. Dane dzieci przetwarzamy z zachowaniem podwyższonych standardów ochrony zgodnie z wytycznymi RODO dotyczącymi przetwarzania danych dzieci.</p>

            <h2>Zmiany polityki prywatności</h2>
            <p>Polityka prywatności może ulegać zmianom wraz z rozwojem serwisu, zmianą przepisów prawa lub sposobu przetwarzania danych. Aktualną wersję oraz datę jej obowiązywania zawsze znajdziesz na tej stronie.</p>
            <p>O istotnych zmianach poinformujemy poprzez komunikat w systemie lub wiadomość e-mail.</p>
        </div>

        <footer class="msc-legal-footer">
            <p>Ostatnia aktualizacja: 5 lutego 2026</p>
            <p>© 2026 Acroclinic - System zarządzania klubem sportowym</p>
            <p><a href="/regulamin" style="color: #f59e0b; text-decoration: none;">Regulamin</a> | <a href="/polityka-prywatnosci" style="color: #f59e0b; text-decoration: none;">Polityka Prywatności</a></p>
        </footer>
    </div>

</body>
</html>
