═══════════════════════════════════════════════════════════════
  INSTRUKCJA WGRYWANIA PLIKÓW PHP NA SERWER
═══════════════════════════════════════════════════════════════

📁 Ten folder zawiera 4 pliki PHP do wykonania na serwerze.

═══════════════════════════════════════════════════════════════
  GDZIE WGRAĆ PLIKI?
═══════════════════════════════════════════════════════════════

Wszystkie pliki PHP wgrywasz do:
/public_html/preview/

⚠️ UWAGA: Tam gdzie jest index.php - główny katalog preview
⚠️ NIE DO preview/public/ - u Ciebie public został przeniesiony do głównego folderu!

═══════════════════════════════════════════════════════════════
  KOLEJNOŚĆ WYKONANIA
═══════════════════════════════════════════════════════════════

⚠️ SYMLINK.PHP - POMIŃ GO!
   W Twojej konfiguracji (gdzie public/ został przeniesiony do preview/)
   symlink nie jest potrzebny. Folder storage/ powinien być normalnym
   folderem, nie symlinkiem!

1️⃣  ~~SYMLINK.PHP~~ - POMIŃ

2️⃣  MIGRATE.PHP (tylko jeśli baza jest pusta)
   ├─ Wgraj do: /public_html/preview/migrate.php
   ├─ Otwórz:   https://preview.acroclinic.pl/migrate.php
   ├─ Poczekaj: 30-60 sekund (zobaczyć migracje)
   └─ USUŃ plik natychmiast!

3️⃣  OPTIMIZE.PHP
   ├─ Wgraj do: /public_html/preview/optimize.php
   ├─ Otwórz:   https://preview.acroclinic.pl/optimize.php
   ├─ Zobaczysz: checkmarki przy cache
   └─ USUŃ plik natychmiast!

4️⃣  CLEAR.PHP (opcjonalny - użyj gdy coś nie działa)
   ├─ Wgraj do: /public_html/preview/clear.php
   ├─ Otwórz:   https://preview.acroclinic.pl/clear.php
   ├─ Wyczyści cache gdy zmienisz .env
   └─ USUŃ plik po wykonaniu!

═══════════════════════════════════════════════════════════════
  JAK WGRAĆ? (cPanel - Menedżer plików)
═══════════════════════════════════════════════════════════════

1. Zaloguj się do cPanel (https://panel.lh.pl)
2. Otwórz "Menedżer plików"
3. Przejdź do: /public_html/preview/ (tam gdzie index.php)
4. Kliknij "Prześlij" (Upload)
5. Wybierz plik (np. symlink.php)
6. Poczekaj na upload
7. Odśwież stronę - zobaczysz plik
8. Skopiuj adres (np. https://preview.acroclinic.pl/symlink.php)
9. Wklej w przeglądarkę i wciśnij Enter
10. Zobaczysz wynik wykonania
11. WRÓĆ DO MENEDŻERA - zaznacz plik - USUŃ!

═══════════════════════════════════════════════════════════════
  ⚠️  BEZPIECZEŃSTWO - WAŻNE!
═══════════════════════════════════════════════════════════════

ZAWSZE USUWAJ PLIKI PHP PO WYKONANIU!

Te pliki dają dostęp do zarządzania aplikacją. Jeśli zostawisz
je na serwerze, ktokolwiek może je uruchomić!

═══════════════════════════════════════════════════════════════
  📧 KONFIGURACJA EMAIL (mail-server383307.lh.pl)
═══════════════════════════════════════════════════════════════

Przed wgraniem plików, upewnij się że w pliku .env masz:

MAIL_MAILER=smtp
MAIL_HOST=mail-server383307.lh.pl
MAIL_PORT=465
MAIL_USERNAME=kontakt@acroclinic.pl
MAIL_PASSWORD=twoje_haslo_do_emaila
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="kontakt@acroclinic.pl"
MAIL_FROM_NAME="Acroclinic Dziennik"

Port 465 = SSL (najczęściej używany na LH.pl)
Port 587 = TLS (alternatywa)

═══════════════════════════════════════════════════════════════
  🆘 PROBLEMY?
═══════════════════════════════════════════════════════════════

❌ "Call to undefined function symlink"
   → Hosting blokuje symlink - pomiń symlink.php
   
❌ "Database connection failed" przy migrate.php
   → Sprawdź .env - DB_HOST, DB_DATABASE, DB_PASSWORD
   
❌ Biały ekran po optimize.php
   → Uruchom clear.php a potem ponownie optimize.php
   
❌ "Class not found" 
   → Sprawdź czy vendor/ jest wgrany (folder z Composera)

═══════════════════════════════════════════════════════════════

Powodzenia! 🚀
