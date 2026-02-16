# Acroclinic.pl — Instrukcja wdrożenia na LH.pl

**Ostatnia aktualizacja:** 16 luty 2026  
**Wersja projektu:** Laravel 12.48.1 / PHP 8.3.30

## Wymagania

- Hosting LH.pl z PHP ≥ 8.3 i MySQL/MariaDB
- Dostęp do cPanel (panel klienta LH.pl)
- SSH (opcjonalnie, ale zalecane) lub Menedżer plików w cPanel
- Domena `acroclinic.pl` podpięta do hostingu
- Composer 2.x
- Node.js 18+ i npm (do budowania assetów lokalnie)

---

## KROK 1: Przygotowanie plików lokalnie

### 1.1 Zainstaluj zależności produkcyjne

```bash
composer install --no-dev --optimize-autoloader
```

### 1.2 Zbuduj assety frontendowe

```bash
npm install
npm run build
```

### 1.3 Wygeneruj klucz aplikacji

```bash
php artisan key:generate --show
```

Skopiuj wygenerowany klucz (zaczyna się od `base64:...`).

---

## KROK 2: Konfiguracja bazy danych w cPanel

1. Zaloguj się do **cPanel** na LH.pl
2. Przejdź do **Bazy danych MySQL**
3. Utwórz nową bazę danych, np. `acroclinic_db`
4. Utwórz nowego użytkownika, np. `acroclinic_user` z **silnym hasłem**
5. Przypisz użytkownika do bazy z **WSZYSTKIMI uprawnieniami**
6. Zanotuj:
   - Nazwa bazy: `cpanel_prefix_acroclinic_db`
   - Użytkownik: `cpanel_prefix_acroclinic_user`
   - Hasło: (to, które ustawiłeś)

---

## KROK 3: Przygotowanie pliku .env

1. Skopiuj `.env.example` jako `.env` (lub użyj `.env.production` jeśli istnieje)
2. Uzupełnij wartości:

```env
APP_NAME="Acroclinic Dziennik"
APP_ENV=production
APP_KEY=base64:(KLUCZ Z KROKU 1.3)
APP_DEBUG=false
APP_URL=https://acroclinic.pl

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=cpanel_prefix_acroclinic_db
DB_USERNAME=cpanel_prefix_acroclinic_user
DB_PASSWORD=TWOJE_HASLO

SESSION_DRIVER=database
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=smtp.lh.pl
MAIL_PORT=587
MAIL_USERNAME=kontakt@acroclinic.pl
MAIL_PASSWORD=HASLO_DO_EMAIL
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=kontakt@acroclinic.pl
MAIL_FROM_NAME="${APP_NAME}"
```

> **Uwaga:** Lokalna wersja używa SQLite, ale produkcja **MUSI** używać MySQL/MariaDB!

---

## KROK 4: Upload plików na serwer

### Struktura katalogów na serwerze LH.pl:

LH.pl trzyma publiczne pliki w katalogu `public_html/`. Laravel wymaga specjalnej struktury:

```
/home/user/
├── acroclinic/              ← TU WGRYWASZ PLIKI LARAVEL (poza public/)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   │   ├── css/
│   │   ├── js/
│   │   └── views/
│   │       ├── landing.blade.php    ← Nowa strona główna
│   │       ├── layouts/
│   │       └── ...
│   ├── routes/
│   │   ├── web.php
│   │   └── console.php
│   ├── storage/
│   │   ├── app/
│   │   ├── framework/
│   │   └── logs/
│   ├── vendor/
│   ├── .env                 ← KRYTYCZNY - dane produkcyjne!
│   ├── .htaccess
│   ├── artisan
│   ├── composer.json
│   └── composer.lock
│
└── public_html/             ← TU WGRYWASZ ZAWARTOŚĆ FOLDERU public/
    ├── .htaccess
    ├── index.php            ← ZMODYFIKOWANY (patrz niżej)
    ├── favicon.ico
    ├── robots.txt
    ├── assets/              ← CSS, JS, obrazy (schedule.js, groups.js, itp.)
    │   ├── auth.js
    │   ├── dashboard.js
    │   ├── groups.js
    │   ├── schedule.js
    │   ├── style.css
    │   ├── bg-net.js
    │   └── ...
    ├── 10/                  ← Logo AcroClinic i WB Partners (nowy)
    │   ├── acroclinic-1.png
    │   ├── acroclinic-1-1024x834.png
    │   ├── cropped-acroclinic-1.png
    │   ├── WB-Partners-Logo.png
    │   └── ...
    ├── build/               ← Assety z Vite (manifest.json)
    │   └── manifest.json
    └── storage/             ← Symlink do storage/app/public
```

> **Ważne:** Folder `public/10/` zawiera loga używane na stronie landing!

### 4.1 Wgraj pliki przez Menedżer plików lub FTP

**Opcja A — Menedżer plików (cPanel):**

1. Spakuj cały projekt do `.zip` (bez `node_modules/`)
2. Wgraj `.zip` przez Menedżer plików do `/home/user/`
3. Rozpakuj
4. Przenieś zawartość `public/` do `public_html/`
5. Resztę plików przenieś do np. `/home/user/acroclinic/`

**Opcja B — FTP (FileZilla):**

1. Podłącz się do serwera (dane FTP z cPanel)
2. Wgraj pliki jak w strukturze powyżej

### 4.2 Zmodyfikuj `public_html/index.php`

Otwórz plik `public_html/index.php` i zmień ścieżki tak, aby wskazywały na katalog Laravel:

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Ścieżka do głównego katalogu Laravel (ZMIEŃ na swoją!)
$laravelBase = dirname(__DIR__) . '/acroclinic';

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = $laravelBase.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require $laravelBase.'/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once $laravelBase.'/bootstrap/app.php';

$app->handleRequest(Request::capture());
```

### 4.3 Symlink storage

Na LH.pl symlinki mogą wymagać SSH. Jeśli masz dostęp SSH:

```bash
cd /home/user/public_html
ln -s /home/user/acroclinic/storage/app/public storage
```

Jeśli nie masz SSH, utwórz w `public_html/` plik `link_storage.php`:

```php
<?php
symlink('/home/user/acroclinic/storage/app/public', __DIR__.'/storage');
echo "Symlink created!";
```

Wejdź na `https://acroclinic.pl/link_storage.php`, a potem **skasuj ten plik**.

---

## KROK 5: Ustawienia uprawnień

Przez Menedżer plików lub SSH ustaw uprawnienia:

```bash
# Katalogi storage i cache muszą być zapisywalne
chmod -R 775 /home/user/acroclinic/storage
chmod -R 775 /home/user/acroclinic/bootstrap/cache

# Właściciel
chown -R user:user /home/user/acroclinic/
```

Jeśli nie masz SSH, w cPanel → Menedżer plików → kliknij prawym na katalog `storage/` → Zmień uprawnienia → ustaw `0775` rekursywnie.

---

## KROK 6: Uruchomienie migracji

### Opcja A — SSH (zalecane)

```bash
cd /home/user/acroclinic
php artisan migrate --force
php artisan db:seed --force
```

### Opcja B — Bez SSH (plik web)

Utwórz tymczasowy plik `public_html/migrate.php`:

```php
<?php
require dirname(__DIR__) . '/acroclinic/vendor/autoload.php';
$app = require_once dirname(__DIR__) . '/acroclinic/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->call('migrate', ['--force' => true]);
echo "<pre>Migracje zakończone!\n";
echo $kernel->output();
echo "</pre>";

$kernel->call('db:seed', ['--force' => true]);
echo "<pre>Seeding zakończony!\n";
echo $kernel->output();
echo "</pre>";
```

Wejdź na `https://acroclinic.pl/migrate.php`, a potem **natychmiast skasuj ten plik**.

---

## KROK 7: Optymalizacja produkcyjna

Przez SSH lub plik tymczasowy uruchom:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

Bez SSH — utwórz `public_html/optimize.php`:

```php
<?php
require dirname(__DIR__) . '/acroclinic/vendor/autoload.php';
$app = require_once dirname(__DIR__) . '/acroclinic/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->call('config:cache');
$kernel->call('route:cache');
$kernel->call('view:cache');
$kernel->call('optimize');

echo "Optymalizacja zakończona!";
```

**Skasuj plik po użyciu.**

---

## KROK 8: Konfiguracja domeny i SSL

1. W cPanel → **Domeny** → upewnij się, że `acroclinic.pl` wskazuje na `public_html/`
2. W cPanel → **Let's Encrypt SSL** → wydaj darmowy certyfikat SSL
3. Plik `.htaccess` w `public_html/` automatycznie przekierowuje na HTTPS

---

## KROK 9: Konfiguracja email (opcjonalnie)

1. W cPanel → **Konta e-mail** → utwórz `kontakt@acroclinic.pl`
2. Zanotuj dane SMTP:
   - Host: `smtp.lh.pl` lub `mail.acroclinic.pl`
   - Port: `587`
   - Szyfrowanie: `TLS`
3. Uzupełnij dane w `.env`

---

## KROK 10: Test i weryfikacja

1. Wejdź na `https://acroclinic.pl` — powinna wyświetlić się **nowa strona landing** z:
   - Logo AcroClinic w header i hero
   - Sekcja "Rozumiemy, czujemy, trenujemy"
   - Sekcja "Kim jesteśmy" z checklistą IMOPEKSIS (2 kolumny)
   - Programy treningowe (5 kart)
   - Link do sklepu (acroclinicshop.wb-trade.pl)
   - WB Partners logo
   - Footer z social media (Instagram, Facebook)
   - Przycisk scroll-to-top

2. Kliknij "Dziennik" w menu lub przejdź na `https://acroclinic.pl/dashboard`

3. Zaloguj się jako admin: `admin@acroclinic.pl` / `Admin123!`

4. **NATYCHMIAST zmień hasło admina** w panelu

5. Przetestuj wszystkie funkcje:
   - Logowanie/rejestrację
   - Typy zajęć (ClassTypes)
   - Grupy i dodawanie trenerów/uczestników
   - Plan zajęć (Schedule)
   - Obecności (Attendance)
   - Wiadomości (Messages)
   - Płatności
   - Zgłoszenia w grupach (jeśli używane)

---

## Konta testowe (po seedowaniu)

| Rola | Email | Hasło | Uprawnienia |
|------|-------|-------|-------------|
| **Administrator** | admin@acroclinic.pl | Admin123! | Pełny dostęp do systemu |
| **Moderator (Trener) 1** | trener1@acroclinic.pl | Admin123! | Zarządzanie zajęciami i grupami |
| **Moderator (Trener) 2** | trener2@acroclinic.pl | Admin123! | Zarządzanie zajęciami i grupami |
| **Uczestnik 1-10** | user1@acroclinic.pl ... user10@acroclinic.pl | Admin123! | Widok swoich zajęć i obecności |

> **WAŻNE:**  
> - Role w systemie: `msc_admin`, `msc_moderator` (trener), `msc_user`
> - Rola `coach` została usunięta - używaj `msc_moderator`
> - **Zmień wszystkie hasła po pierwszym logowaniu!**
> - Usuń konta testowe przed produkcją lub zmień ich hasła na unikalne

---

## Rozwiązywanie problemów

### Biały ekran / Error 500
```bash
# Sprawdź logi
cat /home/user/acroclinic/storage/logs/laravel.log | tail -50

# Wyczyść cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Brak uprawnień do storage
```bash
chmod -R 775 storage bootstrap/cache
```

### Baza danych nie działa
- Sprawdź dane w `.env` (prefix cPanel w nazwie bazy i usera!)
- Upewnij się, że user jest powiązany z bazą w cPanel

### Assety nie ładują się (CSS/JS)
- Sprawdź, czy folder `build/` jest w `public_html/`
- Sprawdź, czy `public_html/assets/` zawiera pliki

---

## Checklist wdrożenia

- [ ] Baza danych utworzona w cPanel (MySQL/MariaDB)
- [ ] Użytkownik bazy przypisany z WSZYSTKIMI uprawnieniami
- [ ] Pliki Laravel w `/home/user/acroclinic/`
- [ ] Pliki publiczne w `/home/user/public_html/`
- [ ] Folder `public/10/` z logami wgrany do `public_html/10/`
- [ ] `index.php` zmodyfikowany ze ścieżkami do `/home/user/acroclinic/`
- [ ] `.env` uzupełniony danymi produkcyjnymi (APP_NAME, DB, MAIL)
- [ ] `APP_KEY` wygenerowany i ustawiony
- [ ] `DB_CONNECTION=mysql` (nie sqlite!)
- [ ] Uprawnienia `storage/` i `bootstrap/cache/` ustawione na 775
- [ ] Symlink `public_html/storage` → `acroclinic/storage/app/public`
- [ ] Migracje uruchomione (`php artisan migrate --force`)
- [ ] Seedy uruchomione (`php artisan db:seed --force`)
- [ ] Cache zoptymalizowany (config, route, view)
- [ ] SSL włączony (Let's Encrypt z cPanel)
- [ ] Strona landing działa (logo, sekcje, przyciski)
- [ ] Dashboard działa (logowanie, grupy, zajęcia)
- [ ] Hasła testowe **ZMIENIONE**
- [ ] Pliki tymczasowe usunięte (migrate.php, optimize.php, link_storage.php)
- [ ] Logi `.gitignore` zaktualizowane (storage/logs/*.log nie wgrane)

---

## Ostatnie commity (changelog)

### 2026-02-16 — Commit 1eeb79a
- Kompletny redesign strony landing z IMOPEKSIS brandingiem
- Premium black/gold theme z glassmorphism
- 45 plików graficznych (logo AcroClinic i WB Partners) w `public/10/`
- Sekcje: Hero, O Nas (2 kolumny), Programy (5 kart), Sklep, Partnerzy
- Responsywny design z burger menu
- Canvas bg-net.js animation

### 2026-02-15 — Commit 3303915
- Usunięcie duplikatu filtra grup w kalendarzu
- Optymalizacja performance: targeted DOM refresh zamiast full reload

### 2026-02-15 — Commit f1994b9
- Unifikacja ról: usunięcie martwego kodu `coach`, pozostawienie `msc_moderator`
- Tagging: wyszukiwanie po emailu + display "Name (email)"
- Fix: 2 broken group filters → 1 working filter

### 2026-02-15 — Commit 7083d09
- Groups UI rework: usunięcie "Kod grupy", slider→number input
- Fix APP_NAME, page titles, branding (Laravel → Acroclinic Dziennik)
- Fix broken models: TrainingSession::participants, User relationships
- Authorization + N+1 query fixes

---

## Kontakt i wsparcie

**Projekt:** Acroclinic Dziennik  
**GitHub:** https://github.com/WBInCode/Acroclinic-pl  
**Hosting:** LH.pl  
**Domena:** acroclinic.pl  

W razie problemów sprawdź logi w `storage/logs/laravel.log` lub skontaktuj się z supportem LH.pl.
