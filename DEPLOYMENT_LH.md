# Acroclinic.pl — Instrukcja wdrożenia na LH.pl

## Wymagania

- Hosting LH.pl z PHP ≥ 8.2 i MySQL/MariaDB
- Dostęp do cPanel (panel klienta LH.pl)
- SSH (opcjonalnie, ale zalecane) lub Menedżer plików w cPanel
- Domena `acroclinic.pl` podpięta do hostingu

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

1. Skopiuj `.env.production` jako `.env`
2. Uzupełnij wartości:

```env
APP_KEY=base64:(KLUCZ Z KROKU 1.3)
APP_URL=https://acroclinic.pl

DB_DATABASE=cpanel_prefix_acroclinic_db
DB_USERNAME=cpanel_prefix_acroclinic_user
DB_PASSWORD=TWOJE_HASLO

MAIL_HOST=smtp.lh.pl
MAIL_PORT=587
MAIL_USERNAME=kontakt@acroclinic.pl
MAIL_PASSWORD=HASLO_DO_EMAIL
MAIL_ENCRYPTION=tls
```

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
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   ├── .env
│   ├── .htaccess
│   ├── artisan
│   ├── composer.json
│   └── composer.lock
│
└── public_html/             ← TU WGRYWASZ ZAWARTOŚĆ FOLDERU public/
    ├── .htaccess
    ├── index.php            ← ZMODYFIKOWANY (patrz niżej)
    ├── favicon.ico
    ├── hero-bg.png
    ├── hero-bg.webp
    ├── robots.txt
    ├── assets/
    ├── build/
    └── storage/
```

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

## KROK 10: Test

1. Wejdź na `https://acroclinic.pl` — powinna wyświetlić się strona landing
2. Zaloguj się jako admin: `admin@acroclinic.pl` / `Admin123!`
3. **NATYCHMIAST zmień hasło admina** w Ustawieniach
4. Przetestuj:
   - Logowanie/rejestrację
   - Typy zajęć i grupy
   - Plan zajęć
   - Obecności
   - Wiadomości
   - Płatności

---

## Konta testowe (po seedowaniu)

| Rola | Email | Hasło |
|------|-------|-------|
| Admin | admin@acroclinic.pl | Admin123! |
| Trener 1 | trener1@acroclinic.pl | Admin123! |
| Trener 2 | trener2@acroclinic.pl | Admin123! |
| Uczestnik 1-10 | user1@acroclinic.pl ... user10@acroclinic.pl | Admin123! |

> **WAŻNE:** Zmień hasła po pierwszym logowaniu!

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

- [ ] Baza danych utworzona w cPanel
- [ ] Użytkownik bazy przypisany z uprawnieniami
- [ ] Pliki Laravel w `/home/user/acroclinic/`
- [ ] Pliki publiczne w `/home/user/public_html/`
- [ ] `index.php` zmodyfikowany ze ścieżkami
- [ ] `.env` uzupełniony danymi produkcyjnymi
- [ ] Uprawnienia `storage/` i `bootstrap/cache/` ustawione
- [ ] Migracje uruchomione
- [ ] Seedy uruchomione
- [ ] Cache zoptymalizowany
- [ ] SSL włączony
- [ ] Hasła testowe zmienione
- [ ] Pliki tymczasowe (migrate.php, optimize.php, link_storage.php) usunięte
