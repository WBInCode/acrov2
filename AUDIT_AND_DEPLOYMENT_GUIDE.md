# 🔒 AUDYT BEZPIECZEŃSTWA I PRZEWODNIK WDROŻENIA
## Acro Clinic - Szkoła Mistrzów

**Data audytu:** 5 lutego 2026
**Wersja:** Laravel 12.48.1 / PHP 8.3.30
**Status:** Gotowy do wdrożenia z poprawkami

---

## 📊 PODSUMOWANIE WYKONAWCZE

| Kategoria | Status | Priorytet |
|-----------|--------|-----------|
| Autentykacja | ✅ Dobry | - |
| Autoryzacja | ⚠️ Wymaga poprawek | WYSOKI |
| Walidacja danych | ✅ Dobry | - |
| CSRF Protection | ✅ Dobry | - |
| SQL Injection | ✅ Zabezpieczony | - |
| XSS | ⚠️ Częściowo | ŚREDNI |
| File Upload | ⚠️ Wymaga review | ŚREDNI |
| Rate Limiting | ❌ Brak | WYSOKI |
| Konfiguracja produkcji | ❌ Wymaga zmian | KRYTYCZNY |

---

## 🔴 KRYTYCZNE - DO NAPRAWY PRZED WDROŻENIEM

### 1. Konfiguracja .env dla produkcji

```env
# ❌ OBECNIE (development):
APP_ENV=local
APP_DEBUG=true
APP_KEY=base64:w8iAtuIK57Pbayj9pwJvNgRwmwGBBJT5tg0PVBntV+I=

# ✅ WYMAGANE (production):
APP_ENV=production
APP_DEBUG=false
APP_KEY=<WYGENERUJ_NOWY_KLUCZ>  # php artisan key:generate
APP_URL=https://twoja-domena.pl
```

**UWAGA:** Klucz APP_KEY został ujawniony w repozytorium - MUSI być wygenerowany nowy!

### 2. Brakująca autoryzacja w kontrolerach

#### ApprovalsController - KRYTYCZNE
```php
// ❌ OBECNY KOD - każdy zalogowany może zatwierdzać użytkowników!
public function approve($id) {
    $user = User::findOrFail($id);
    $user->is_active = true;
    $user->save();
    return response()->json(['success' => true]);
}

// ✅ WYMAGANA POPRAWKA:
public function approve($id) {
    if (!auth()->user()->isAdmin()) {
        return response()->json(['message' => 'Brak uprawnień.'], 403);
    }
    // ... reszta kodu
}
```

**Dotyczy metod:** `approve()`, `reject()`, `updateRole()`, `getPending()`, `getActive()`

#### PaymentsController - KRYTYCZNE
```php
// ❌ OBECNY KOD - brak sprawdzenia uprawnień w approveConfirmation/rejectConfirmation
public function approveConfirmation(Request $request, $id) {
    $confirmation = PaymentConfirmation::findOrFail($id);
    // ... bez sprawdzenia czy user jest adminem!
}

// ✅ WYMAGANA POPRAWKA:
public function approveConfirmation(Request $request, $id) {
    if (!auth()->user()->isModerator()) {
        return response()->json(['message' => 'Brak uprawnień.'], 403);
    }
    // ... reszta kodu
}
```

#### LegalController - ŚREDNIE
```php
// ❌ Brak sprawdzenia uprawnień w savePage()
// ✅ Dodać: if (!auth()->user()->isAdmin()) return 403;
```

### 3. Rate Limiting - BRAK

Obecnie brak ochrony przed atakami brute-force.

```php
// ✅ DODAĆ DO bootstrap/app.php lub RouteServiceProvider:

// routes/web.php - dodać throttle
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1'); // 5 prób na minutę

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:3,1'); // 3 próby na minutę
```

---

## 🟡 ŚREDNIE PRIORYTETU - ZALECANE

### 4. Ochrona przed XSS

#### Problem w messages.js
```javascript
// ⚠️ Potencjalne XSS jeśli dane nie są sanityzowane:
box.innerHTML = `<strong>${title}</strong>...`

// ✅ Używać escapeHtml() wszędzie gdzie wstawiane są dane użytkownika
```

#### Problem w blade templates
```php
// ⚠️ Sprawdzić wszystkie {!! $variable !!} - mogą być niebezpieczne
// ✅ Używać {{ $variable }} z automatycznym escapingiem
```

### 5. Walidacja File Upload

```php
// ⚠️ OBECNY KOD:
'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120'

// ✅ ZALECANE DODANIE:
// 1. Sprawdzanie rzeczywistego MIME type (nie tylko rozszerzenia)
// 2. Skanowanie antywirusowe dla plików
// 3. Przechowywanie poza webroot lub przez presigned URLs
```

### 6. Session Security

```php
// ✅ DODAĆ DO config/session.php:
'secure' => true,           // Tylko HTTPS
'http_only' => true,        // Brak dostępu JS
'same_site' => 'lax',       // Ochrona CSRF
```

### 7. Content Security Policy

```apache
# ✅ DODAĆ DO .htaccess:
Header set Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data:; connect-src 'self'"
```

---

## 🟢 DOBRE PRAKTYKI - JUŻ ZAIMPLEMENTOWANE

### ✅ CSRF Protection
- Token CSRF jest generowany i weryfikowany
- Obsługa 419 błędów z przekierowaniem

### ✅ Password Security
- BCRYPT_ROUNDS=12 (dobre)
- Walidacja siły hasła przy rejestracji
- Hashowanie przez Laravel Hash facade

### ✅ SQL Injection Protection
- Użycie Eloquent ORM i Query Builder
- Parametryzowane zapytania

### ✅ Session Management
- Regeneracja sesji po logowaniu
- Invalidacja przy wylogowaniu

### ✅ Input Validation
- Walidacja w kontrolerach przez $request->validate()
- Ograniczenia długości pól

---

## 🎯 POTENCJALNE WEKTORY ATAKU

### 1. Eskalacja uprawnień (WYSOKIE RYZYKO)
**Ścieżka ataku:**
1. Zarejestruj konto jako zwykły użytkownik
2. Wyślij POST do `/api/approvals/{id}/approve` z ID innego użytkownika
3. Aktywuj dowolne konto bez autoryzacji

**Rozwiązanie:** Dodać autoryzację we wszystkich metodach ApprovalsController

### 2. IDOR w wiadomościach (ŚREDNIE RYZYKO)
**Ścieżka ataku:**
1. Zaloguj się jako user1
2. Wyślij GET `/api/messages/123` gdzie 123 to ID wiadomości user2
3. Możliwe odczytanie cudzych wiadomości

**Obecny status:** ✅ Sprawdzane jest czy user jest sender_id lub recipient_id

### 3. Brute-force login (WYSOKIE RYZYKO)
**Ścieżka ataku:**
1. Skrypt próbujący tysiące haseł
2. Brak rate limiting = nieograniczone próby

**Rozwiązanie:** Dodać throttle middleware

### 4. Path Traversal w file upload (NISKIE RYZYKO)
**Status:** Laravel Storage automatycznie sanityzuje ścieżki

### 5. Mass Assignment (NISKIE RYZYKO)
**Status:** $fillable zdefiniowane w modelach

---

## 🚀 PRZEWODNIK WDROŻENIA

### Hosting: lh.pl (Shared Hosting)

#### Wymagania:
- PHP 8.1+ (zalecane 8.3)
- MySQL 8.0+ lub MariaDB 10.4+
- Dostęp SSH (zalecany)
- SSL certyfikat (Let's Encrypt)

#### Kroki:

1. **Przygotowanie bazy danych:**
```sql
CREATE DATABASE acroclinic_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'acroclinic_user'@'localhost' IDENTIFIED BY 'SILNE_HASLO_123!';
GRANT ALL PRIVILEGES ON acroclinic_db.* TO 'acroclinic_user'@'localhost';
FLUSH PRIVILEGES;
```

2. **Konfiguracja .env produkcyjnego:**
```env
APP_NAME="Acro Clinic - Szkoła Mistrzów"
APP_ENV=production
APP_DEBUG=false
APP_KEY=  # Wygeneruj nowy: php artisan key:generate
APP_URL=https://acroclinic.pl

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=acroclinic_db
DB_USERNAME=acroclinic_user
DB_PASSWORD=SILNE_HASLO_123!

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true

CACHE_DRIVER=file
QUEUE_CONNECTION=database
```

3. **Upload plików:**
```bash
# Wyklucz z uploadu:
- node_modules/
- .env
- .git/
- storage/logs/*
- storage/framework/cache/*
- tests/
```

4. **Komendy po uploadzie:**
```bash
cd /home/user/domains/acroclinic.pl/public_html

# Instalacja zależności (bez dev)
composer install --no-dev --optimize-autoloader

# Migracje
php artisan migrate --force

# Cache
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Uprawnienia
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

5. **Konfiguracja .htaccess dla public/:**
```apache
# Przekierowanie do public/
RewriteEngine On
RewriteCond %{REQUEST_URI} !^/public/
RewriteRule ^(.*)$ /public/$1 [L]
```

---

### Hosting: Vercel (Serverless)

⚠️ **UWAGA:** Vercel nie jest idealny dla Laravel z powodu:
- Brak persystentnego storage (sessions, file uploads)
- Cold starts
- Limity execution time

#### Alternatywa dla Vercel-like: Railway.app / Render.com

```yaml
# render.yaml
services:
  - type: web
    name: acroclinic
    env: php
    plan: starter
    buildCommand: |
      composer install --no-dev --optimize-autoloader
      php artisan migrate --force
      php artisan config:cache
    startCommand: php artisan serve --host=0.0.0.0 --port=$PORT
    envVars:
      - key: APP_ENV
        value: production
      - key: APP_DEBUG
        value: false
      - key: DATABASE_URL
        fromDatabase:
          name: acroclinic-db
          property: connectionString
```

---

## 📋 CHECKLIST PRZED WDROŻENIEM

### Bezpieczeństwo:
- [ ] Wygenerować nowy APP_KEY
- [ ] Ustawić APP_DEBUG=false
- [ ] Ustawić APP_ENV=production
- [ ] Dodać autoryzację do ApprovalsController
- [ ] Dodać autoryzację do PaymentsController (approve/reject)
- [ ] Dodać autoryzację do LegalController (savePage)
- [ ] Dodać rate limiting na login/register
- [ ] Włączyć HTTPS
- [ ] Ustawić secure cookies
- [ ] Dodać CSP headers

### Baza danych:
- [ ] Zmienić z SQLite na MySQL/MariaDB
- [ ] Wykonać migracje
- [ ] Utworzyć backup strategy

### Performance:
- [ ] Uruchomić `php artisan optimize`
- [ ] Skonfigurować cache (Redis zalecany)
- [ ] Włączyć OPcache w PHP

### Monitoring:
- [ ] Skonfigurować logging do pliku
- [ ] Ustawić powiadomienia o błędach (Sentry/Bugsnag)
- [ ] Monitorować uptime

---

## 🔧 SZYBKIE POPRAWKI DO IMPLEMENTACJI

### 1. Plik: app/Http/Controllers/ApprovalsController.php

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ApprovalsController extends Controller
{
    // ✅ DODAĆ NA POCZĄTKU KAŻDEJ METODY ADMINA:
    private function authorizeAdmin()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Brak uprawnień administratora.');
        }
    }

    public function index()
    {
        $this->authorizeAdmin();
        return view('approvals');
    }

    public function getPending()
    {
        $this->authorizeAdmin();
        $users = User::where('is_active', false)->get();
        return response()->json($users);
    }

    public function getActive()
    {
        $this->authorizeAdmin();
        $users = User::where('is_active', true)->get();
        return response()->json($users);
    }

    public function approve($id)
    {
        $this->authorizeAdmin();
        $user = User::findOrFail($id);
        $user->is_active = true;
        $user->save();
        return response()->json(['success' => true]);
    }

    public function reject($id)
    {
        $this->authorizeAdmin();
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(['success' => true]);
    }
    
    public function updateRole(Request $request, $id)
    {
        $this->authorizeAdmin();
        
        $user = User::findOrFail($id);
        
        if ($user->id === Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Cannot change your own role.'], 403);
        }

        $request->validate([
            'role' => 'required|in:msc_admin,msc_moderator,msc_user'
        ]);

        $user->role = $request->role;
        $user->save();
        
        return response()->json(['success' => true]);
    }
}
```

### 2. Plik: routes/web.php - Dodać throttling

```php
// Zmienić:
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Na:
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:3,1');
```

---

## 📞 KONTAKT W RAZIE PROBLEMÓW

**Dokumentacja Laravel:** https://laravel.com/docs/12.x
**Bezpieczeństwo PHP:** https://www.php.net/manual/en/security.php
**OWASP Top 10:** https://owasp.org/www-project-top-ten/

---

## 📝 HISTORIA ZMIAN

| Data | Zmiana |
|------|--------|
| 2026-02-05 | Początkowy audyt |
| 2026-02-05 | Naprawiono wybór trenera w usprawiedliwieniach |
| 2026-02-05 | Dodano endpoint /api/mysessions |

---

*Dokument wygenerowany automatycznie przez AI Assistant*
*Ostatnia aktualizacja: 5 lutego 2026*
