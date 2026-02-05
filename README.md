# Acroclinic - System Zarządzania Szkołą Akrobatyki

System do zarządzania szkołą akrobatyki/sportu z funkcjami: rejestracja uczestników, harmonogram zajęć, obecności, płatności i komunikacja.

## 🛠️ Wymagania Systemowe

- **PHP** >= 8.2
- **Composer** >= 2.x
- **Node.js** >= 18.x
- **MySQL** >= 8.0 lub **SQLite** (development)
- Rozszerzenia PHP: `pdo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`

## 🚀 Instalacja Lokalna

### 1. Sklonuj repozytorium

```bash
git clone https://github.com/WBInCode/Acroclinic-pl.git
cd Acroclinic-pl
```

### 2. Zainstaluj zależności

```bash
composer install
npm install
```

### 3. Skonfiguruj środowisko

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Skonfiguruj bazę danych

**Dla SQLite (development):**
```bash
touch database/database.sqlite
```

**Dla MySQL (production):**  
Edytuj plik `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=acroclinic
DB_USERNAME=twoj_user
DB_PASSWORD=twoje_haslo
```

### 5. Uruchom migracje

```bash
php artisan migrate
```

### 6. Utwórz link do storage

```bash
php artisan storage:link
```

### 7. Zbuduj assety

```bash
npm run build
```

### 8. Uruchom serwer deweloperski

```bash
php artisan serve
```

Aplikacja będzie dostępna pod adresem: `http://localhost:8000`

## 🔧 Komendy Deweloperskie

```bash
# Uruchom serwer dev z hot reload
composer dev

# Uruchom testy
composer test

# Zminifikuj CSS
npm run minify:css

# Wyczyść cache
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

## 🌐 Wdrożenie na Hosting (LH.pl)

### Przygotowanie plików

1. Zbuduj assety lokalnie:
```bash
npm run build
npm run minify:css
```

2. Skonfiguruj `.env` dla produkcji:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://twoja-domena.pl

DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=nazwa_bazy_z_panelu
DB_USERNAME=user_z_panelu
DB_PASSWORD=haslo_z_panelu

SESSION_DRIVER=database
CACHE_STORE=database
```

### Wgrywanie na serwer

1. Wgraj wszystkie pliki przez FTP/SFTP
2. Ustaw `public/` jako katalog główny domeny
3. Przez SSH lub phpMyAdmin zaimportuj migracje:

```bash
# Przez SSH
php artisan migrate --force

# Lub eksportuj SQL lokalnie
php artisan migrate:status
```

4. Ustaw uprawnienia:
```bash
chmod -R 775 storage bootstrap/cache
```

5. Wygeneruj cache dla produkcji:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Ważne uwagi dla LH.pl

- Sprawdź dostępną wersję PHP w panelu (wymaga 8.2+)
- Symlinki mogą nie działać - rozważ ręczne kopiowanie `storage/app/public` do `public/storage`
- Skonfiguruj cron dla zadań harmonogramu:
```
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

## 📁 Struktura Projektu

```
├── app/
│   ├── Http/Controllers/    # Kontrolery
│   ├── Models/              # Modele Eloquent
│   └── Providers/           # Service Providers
├── config/                  # Pliki konfiguracyjne
├── database/
│   ├── migrations/          # Migracje bazy danych
│   └── seeders/             # Seedery
├── public/
│   ├── assets/              # CSS, JS, obrazy
│   └── index.php            # Entry point
├── resources/
│   ├── css/                 # Źródła CSS (Tailwind)
│   ├── js/                  # Źródła JS
│   └── views/               # Szablony Blade
├── routes/
│   └── web.php              # Routing aplikacji
└── storage/                 # Pliki przesłane, logi, cache
```

## 👥 Role Użytkowników

| Rola | Uprawnienia |
|------|-------------|
| `msc_admin` | Pełen dostęp - zarządzanie użytkownikami, grupami, płatnościami |
| `msc_moderator` | Zarządzanie zajęciami, obecnościami, wiadomościami |
| `msc_user` | Przeglądanie harmonogramu, płatności, kontakt z trenerami |

## 🔒 Bezpieczeństwo

- Wszystkie hasła są hashowane (bcrypt)
- CSRF protection na wszystkich formularzach
- XSS protection przez Blade escaping
- HTTPS wymuszane w produkcji
- Autoryzacja na poziomie kontrolerów

## 📄 Licencja

MIT License

## 🤝 Wsparcie

W razie problemów utwórz Issue w repozytorium GitHub.
