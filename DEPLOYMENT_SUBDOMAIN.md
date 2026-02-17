# 🚀 Wdrożenie Acroclinic — Podgląd na subdomenie (LH.pl)

**Uproszczona instrukcja** - stawiamy stronę na subdomenie jako podgląd dla klienta.

---

## Co potrzebujesz?

✅ Hosting LH.pl z cPanel  
✅ Domenę główną `acroclinic.pl` podpiętą  
✅ Projekt na komputerze  
✅ 20-30 minut

---

## KROK 1: Wygeneruj klucz (APP_KEY)

1. Otwórz CMD: `Windows+R` → wpisz `cmd`
2. Przejdź do folderu:
   ```bash
   cd "C:\Users\aaman\Desktop\Nowy folder (2)\Acroclinic-pl"
   ```
3. Wygeneruj klucz:
   ```bash
   C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php artisan key:generate --show
   ```
4. Skopiuj wynik (np. `base64:abc123...`) i zapisz w Notatniku
base64:7gfn3E5Bydd/yhJxfcQJc5AhlAy74fwMLLyKvtHMyBA=
---

## KROK 2: Utwórz ZIP

1. Wejdź do folderu projektu `Acroclinic-pl`
2. Zaznacz wszystkie pliki (Ctrl+A)
3. Prawy przycisk → "Wyślij do" → "Folder skompresowany"
4. Nazwij: `acroclinic.zip`

---

## KROK 3: Utwórz subdomenę w cPanel

1. Zaloguj się: **https://panel.lh.pl**
2. Znajdź sekcję **"Domeny"**
3. Kliknij **"Subdomeny"**
4. Wpisz nazwę: `preview` (powstanie `preview.acroclinic.pl`)
5. **WAŻNE:** Zapisz ścieżkę folderu, np:
   ```
   /home/twojlogin/public_html/preview
   ```
6. Kliknij **"Utwórz"**

---

## KROK 4: Utwórz bazę danych

1. W cPanel znajdź **"Bazy danych MySQL"** (lub "Kreator baz danych")
2. **Krok 1:** Nazwa bazy → wpisz `acroclinic_db` → **"Dalej"**
3. **Krok 2:** Utwórz użytkownika:
   - Nazwa: `acroclinic_user`
   - Hasło: użyj **generatora** (kliknij ikonkę klucza)
   - **SKOPIUJ hasło** do Notatnika!
4. **Krok 3:** Zaznacz **"WSZYSTKIE UPRAWNIENIA"** → **"Wykonaj"**
5. Zapisz w Notatniku (z prefixem!):
   ```
   Baza: serwer332542_acroclinic
   User: serwer332542_acroclinic
   Hasło: rZ8wF=A03^oH!STC
   ```

---

## KROK 5: Wgraj i rozpakuj pliki

### 5.1 Upload ZIP

1. W cPanel: **"Menedżer plików"**
2. Przejdź do folderu subdomeny: `/public_html/preview/`
3. Kliknij **"Prześlij"** (Upload)
4. Wybierz `acroclinic.zip`
5. Poczekaj na upload (pasek postępu 100%)

### 5.2 Rozpakuj

1. W Menedżerze plików zaznacz `acroclinic.zip`
2. Kliknij **"Rozpakuj"** (Extract)
3. Potwierdź → Poczekaj 2-3 minuty
4. Po rozpakowaniu **USUŃ** `acroclinic.zip`

### 5.3 Upewnij się że struktura jest OK

W folderze `/public_html/preview/` powinieneś mieć:
```
preview/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
│   ├── index.php
│   ├── assets/
│   ├── 10/
│   └── build/
├── resources/
├── routes/
├── storage/
├── vendor/
├── .env.example
├── artisan
└── composer.json
```

---

## KROK 6: Utwórz plik .env

1. Znajdź plik `.env.example`
2. Prawy przycisk → **"Kopiuj"**
3. Wklej w tym samym miejscu
4. Zmień nazwę kopii na `.env`
5. Kliknij prawym na `.env` → **"Edytuj"**
6. Wklej poniższy kod (UZUPEŁNIJ SWOJE DANE!):
  Baza: serwer332542_acroclinic
   User: serwer332542_acroclinic
   Hasło: rZ8wF=A03^oH!STC
   ```

```env
APP_NAME="Acroclinic Dziennik"
APP_ENV=production
APP_KEY=base64:7gfn3E5Bydd/yhJxfcQJc5AhlAy74fwMLLyKvtHMyBA=
APP_DEBUG=false
APP_URL=https://preview.acroclinic.pl

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=sql170.lh.pl
DB_PORT=3306
DB_DATABASE=serwer383307_acro
DB_USERNAME=serwer383307_acro
DB_PASSWORD=16LGwRGmouK=GG^&

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=database
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=smtp.lh.pl
MAIL_PORT=587
MAIL_USERNAME=kontakt@acroclinic.pl
MAIL_PASSWORD=HASLO_DO_EMAILA
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=kontakt@acroclinic.pl
MAIL_FROM_NAME="Acroclinic Dziennik"
```

**Zapisz zmiany** i zamknij.

---

## KROK 7: Przygotuj public jako główny katalog

**Dlaczego?** Subdomena musi "pokazywać" folder `public/`, nie cały projekt.

### Opcja A: Zmień document root w cPanel (NAJLEPSZE)

1. W cPanel → **"Domeny"** → **"Subdomeny"**
2. Przy `preview.acroclinic.pl` kliknij **"Edytuj"** (ołówek)
3. Zmień "Katalog główny dokumentów" na:
   ```
   /home/twojlogin/public_html/preview/public
   ```
4. Zapisz

### Opcja B: Przenieś zawartość public/ (jeśli opcja A nie działa)

1. Otwórz folder `/public_html/preview/public/`
2. Zaznacz wszystko w środku (Ctrl+A)
3. Skopiuj
4. Wróć do `/public_html/preview/`
5. Wklej (nadpisz pliki jeśli zapyta)
6. Edytuj `index.php` w głównym folderze preview:

Zmień linie 7-9 na:
```php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
```

---

## KROK 8: Ustaw uprawnienia

### 8.1 Folder storage

1. Znajdź folder `/public_html/preview/storage`
2. Prawy przycisk → **"Zmień uprawnienia"**
3. Ustaw **0775**:
   ```
   ✅ Read  ✅ Write  ✅ Execute  (Owner)
   ✅ Read  ✅ Write  ✅ Execute  (Group)
   ✅ Read  ⬜ Write  ✅ Execute  (World)
   ```
4. Zaznacz **"Rekursywnie"**
5. Zastosuj

### 8.2 Folder bootstrap/cache

1. Przejdź do `/public_html/preview/bootstrap/cache`
2. Zmień uprawnienia na **0775** (jak wyżej)
3. Rekursywnie

---

## KROK 9: Utwórz symlink do storage

Stwórz plik pomocniczy `symlink.php` w `/public_html/preview/public/`:

```php
<?php
// ZMIEŃ "twojlogin" na swoją nazwę użytkownika!
$target = '/home/twojlogin/public_html/preview/storage/app/public';
$link = __DIR__ . '/storage';

if (file_exists($link)) {
    echo "✅ Symlink już istnieje!";
} else {
    symlink($target, $link);
    echo "✅ Symlink utworzony!";
}
?>
```

1. Wejdź na: `https://preview.acroclinic.pl/symlink.php`
2. Zobaczysz: "✅ Symlink utworzony!"
3. **NATYCHMIAST USUŃ** plik `symlink.php`

---

## KROK 10: Uruchom migracje

Stwórz plik `migrate.php` w `/public_html/preview/public/`:

```php
<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "<h2>🚀 Migracje...</h2>";
$kernel->call('migrate', ['--force' => true]);
echo "<pre>" . $kernel->output() . "</pre>";

echo "<h2>🌱 Seeding...</h2>";
$kernel->call('db:seed', ['--force' => true]);
echo "<pre>" . $kernel->output() . "</pre>";

echo "<h2>✅ GOTOWE!</h2>";
?>
```

1. Wejdź na: `https://preview.acroclinic.pl/migrate.php`
2. Poczekaj 30-60 sekund
3. Zobaczysz listę wykonanych migracji
4. **USUŃ** plik `migrate.php`

---

## KROK 11: Optymalizacja

Stwórz plik `optimize.php` w `/public_html/preview/public/`:

```php
<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "<h2>⚡ Optymalizacja...</h2>";

$kernel->call('config:cache');
echo "<p>✅ Config cache</p>";

$kernel->call('route:cache');
echo "<p>✅ Route cache</p>";

$kernel->call('view:cache');
echo "<p>✅ View cache</p>";

echo "<h2>✅ Zakończono!</h2>";
?>
```

1. Wejdź na: `https://preview.acroclinic.pl/optimize.php`
2. Zobacz checkmarki
3. **USUŃ** plik `optimize.php`

---

## KROK 12: Włącz SSL

1. W cPanel: **"SSL/TLS Status"**
2. Znajdź `preview.acroclinic.pl`
3. Kliknij **"Run AutoSSL"**
4. Poczekaj 1-2 minuty
5. Status zmieni się na "Active"

---

## ✅ TEST - Sprawdź czy działa!

1. Wejdź na: **https://preview.acroclinic.pl**
2. Powinieneś zobaczyć stronę landing z:
   - Logo AcroClinic
   - Napis "Rozumiemy, czujemy, trenujemy"
   - Przyciski, sekcje programów

3. Kliknij "Dziennik" → Logowanie
4. Zaloguj się:
   - Email: `admin@acroclinic.pl`
   - Hasło: `Admin123!`

5. **NATYCHMIAST zmień hasło!**
   - Kliknij swoje imię → Profil
   - Zmień hasło na własne

---

## 🔒 BEZPIECZEŃSTWO

### Konta testowe do usunięcia/zmiany:

| Email | Hasło | Rola |
|-------|-------|------|
| admin@acroclinic.pl | Admin123! | Admin |
| trener1@acroclinic.pl | Admin123! | Trener |
| trener2@acroclinic.pl | Admin123! | Trener |
| user1@acroclinic.pl ... user10@acroclinic.pl | Admin123! | Uczestnik |

**Co zrobić?**
- Zmień hasła WSZYSTKICH kont
- Lub usuń konta testowe (user1-user10)
- Zostaw tylko admin (ze zmienionym hasłem)

---

## 🆘 Problemy?

### Biały ekran / błąd 500
- Sprawdź plik `.env` - czy APP_KEY jest wypełniony
- Sprawdź uprawnienia `storage/` i `bootstrap/cache/` (0775)

### "Database connection failed"
- Sprawdź w `.env` czy nazwy bazy mają prefix (np. `ja12345_acroclinic_db`)
- Sprawdź hasło bazy

### CSS/logo nie działa
- Sprawdź czy document root wskazuje na folder `public/`
- Sprawdź czy folder `10/` i `assets/` są w `public/`

### Nie można zalogować
- Sprawdź czy migracje się wykonały (KROK 10)
- Sprawdź w cPanel → phpMyAdmin czy tabele istnieją

---

## 📋 Checklist

- [ ] APP_KEY wygenerowany
- [ ] Subdomena utworzona w cPanel
- [ ] Baza danych utworzona
- [ ] ZIP wgrany i rozpakowany
- [ ] Plik `.env` utworzony i wypełniony
- [ ] Document root wskazuje na `/preview/public/`
- [ ] Uprawnienia 0775 dla storage i cache
- [ ] Symlink utworzony
- [ ] Migracje wykonane
- [ ] Optymalizacja wykonana
- [ ] SSL włączony
- [ ] Strona działa
- [ ] **Hasła zmienione!**
- [ ] Wszystkie pliki .php pomocnicze usunięte

---

**🎉 Gotowe! Strona działa na: https://preview.acroclinic.pl**

Możesz pokazać klientowi link jako podgląd.
