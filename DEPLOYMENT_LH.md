# 🚀 Wdrożenie Acroclinic Dziennik — Podgląd dla klienta (LH.pl)

**Ostatnia aktualizacja:** 17 luty 2026  
**Wersja:** Laravel 12.48.1 / PHP 8.3.30

> 📌 **Stawiamy stronę na subdomenie** (np. `preview.acroclinic.pl`) jako podgląd dla klienta.  
> Prosta instrukcja krok-po-kroku.

---

## Co będzie potrzebne?

✅ Konto hostingowe na LH.pl (aktywne, z cPanel)  
✅ Domena główna `acroclinic.pl` podpięta do hostingu  
✅ Ten projekt na komputerze  
✅ Notatnik do zapisywania haseł

⏱️ **Czas:** 20-30 minut

---

## KROK 1: Wygeneruj klucz aplikacji

### Czego potrzebujemy?

Na swoim komputerze musisz mieć **gotowe pliki projektu**. Jeśli dopiero co pobrałeś projekt z GitHuba, przejdź dalej.

### 1.1. Otwórz folder projektu

1. Na swoim komputerze otwórz folder `Acroclinic-pl`
2. Powinieneś zobaczyć foldery: `app`, `config`, `database`, `public`, `resources`, itd.

### 1.2. Wygeneruj klucz aplikacji (APP_KEY)

**Co to jest?** To sekretny klucz, który zabezpiecza aplikację. Każda instalacja musi mieć unikalny klucz.

**Jak to zrobić?**

1. Otwórz **Wiersz polecenia** (CMD) lub **PowerShell**:
   - Naciśnij `Windows + R`
   - Wpisz `cmd` i naciśnij Enter

2. Przejdź do folderu projektu:
   ```
   cd "C:\Users\aaman\Desktop\Nowy folder (2)\Acroclinic-pl"
   ```
   *(Zmień ścieżkę na swoją - tam gdzie masz projekt)*

3. Wpisz komendę:
   ```
   C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php artisan key:generate --show
   ```
   
4. **SKOPIUJ** cały klucz który się pojawi (zaczyna się od `base64:...`)
5. **ZAPISZ GO** w Notatniku - będzie potrzebny za chwilę!

**Przykład:**
```
base64:abcDEF123xyz789QWERTY...
```

---

## KROK 2: Spakuj projekt do pliku ZIP

**Dlaczego?** Łatwiej wgrać jeden duży plik niż tysiące małych plików.

### 2.1. Spakuj cały folder projektu

1. Wejdź do folderu projektu `Acroclinic-pl`
2. Zaznacz **WSZYSTKIE** pliki i foldery wewnątrz (Ctrl+A)
3. Kliknij **prawym przyciskiem myszy** → **Wyślij do** → **Folder skompresowany (zip)**
4. Nazwij plik: `acroclinic-deploy.zip`
5. Poczekaj aż się spakuje (może potrwać 2-5 minut)

**⚠️ WAŻNE:** Pakujesz **zawartość** folderu, nie sam folder!

---

## KROK 3: Zaloguj się do cPanel

### 3.1. Wejdź na panel LH.pl

1. Otwórz przeglądarkę
2. Wejdź na: **https://panel.lh.pl**
3. Zaloguj się swoim **loginem** i **hasłem** od LH.pl

### 3.2. Znajdź cPanel

1. Po zalogowaniu zobaczysz listę swoich usług
2. Znajdź **hosting z domeną acroclinic.pl**
3. Kliknij **cPanel** (ikona z narzędziami)

---

## KROK 4: Utwórz bazę danych

**Co to jest?** Baza danych to miejsce gdzie aplikacja zapisuje dane (użytkowników, zajęcia, obecności, itd.)

### 4.1. Otwórz kreator baz danych

1. W cPanel znajdź sekcję **"Bazy danych"**
2. Kliknij na **"Kreator baz danych MySQL®"** (ŁATWIEJSZA opcja niż ręczne tworzenie)

### 4.2. Utwórz bazę

1. **Krok 1 kreatora:** Podaj nazwę bazy
   - Wpisz: `acroclinic_db`
   - Kliknij **"Następna część"**

2. **Krok 2:** Utwórz użytkownika bazy
   - Nazwa użytkownika: `acroclinic_user`
   - Hasło: Kliknij **"Generator hasła"** (automatycznie wygeneruje silne hasło)
   - **📝 SKOPIUJ TO HASŁO** do Notatnika - będzie potrzebne!
   - Kliknij **"Utwórz użytkownika"**

3. **Krok 3:** Przypisz uprawnienia
   - Zaznacz checkboxa **"WSZYSTKIE UPRAWNIENIA"** (na górze)
   - Kliknij **"Następna część"**

4. **Gotowe!** Zobaczysz potwierdzenie

### 4.3. Zapisz dane bazy

**Otwórz Notatnik i zapisz:**
```
Nazwa bazy: serwer332542_acroclinic
Użytkownik: serwer332542_acroclinic 
Hasło: |=KBZ>50s5KK^k>7
```

**⚠️ UWAGA:** LH.pl automatycznie dodaje prefix (np. `ja12345_`) przed nazwą bazy i użytkownika. Zapisz **pełną nazwę** z tym prefixem!

---

## KROK 5: Wgraj pliki na serwer

### 5.1. Otwórz Menedżer plików

1. W cPanel znajdź sekcję **"Pliki"**
2. Kliknij **"Menedżer plików"**
3. Otworzy się nowa karta z przeglądarką plików (jak Windows Explorer, ale w przeglądarce)

### 5.2. Wgraj plik ZIP

1. W Menedżerze plików zobaczysz po lewej stronie foldery
2. Kliknij na folder **`public_html`** (to jest główna strona www)
3. U góry kliknij przycisk **"Prześlij"** (Upload)
4. Kliknij **"Wybierz plik"**
5. Wybierz plik `acroclinic-deploy.zip` który spakowałeś wcześniej
6. Poczekaj aż się wgra (pasek postępu pokaże 100%)
7. Kliknij **"Powrót do..."** żeby wrócić do Menedżera plików

### 5.3. Rozpakuj pliki

1. W folderze `public_html` zobaczysz teraz plik `acroclinic-deploy.zip`
2. Kliknij **prawym przyciskiem** na ten plik
3. Wybierz **"Rozpakuj"** (Extract)
4. Zostaw domyślną ścieżkę (powinno być: `/public_html/`)
5. Kliknij **"Extract File(s)"**
6. Poczekaj - może to potrwać 3-5 minut (wiele plików!)
7. Pojawi się komunikat "Extraction Results" - kliknij **"Zamknij"**

### 5.4. Przenieś pliki we właściwe miejsce

**⚠️ TO JEST NAJWAŻNIEJSZY KROK! Przeczytaj uważnie:**

Laravel ma specjalną strukturę - **nie wszystko** może być w `public_html/`.

**Teraz zrobimy to:**
```
public_html/              ← Tylko pliki PUBLICZNE
├── assets/               ← zostają tutaj
├── build/                ← zostają tutaj  
├── 10/                   ← zostają tutaj (loga)
├── index.php             ← ZOSTAJE ale zmodyfikujemy go
├── .htaccess             ← zostaje
└── robots.txt            ← zostaje

/home/twojanazwauzytkownika/acroclinic/    ← Reszta plików (CHRONIONE)
├── app/
├── config/
├── database/
├── resources/
├── routes/
├── storage/
├── vendor/
└── .env                  ← Tutaj będzie plik konfiguracji
```

**Jak to zrobić?**

1. **Utwórz folder chroniony:**
   - W Menedżerze plików kliknij **"+ Folder"** (u góry)
   - Wpisz nazwę: `acroclinic`
   - Kliknij **"Create New Folder"**
   - **WAŻNE:** Ten folder ma być **obok** `public_html`, nie w środku!

2. **Przenieś foldery NON-PUBLIC do `/home/.../acroclinic/`:**
   
   Zaznacz (Ctrl + klik) te foldery w `public_html`:
   - `app`
   - `bootstrap`
   - `config`
   - `database`
   - `resources`
   - `routes`
   - `storage`
   - `vendor`
   - Wszystkie pliki `.php` **OPRÓCZ** `index.php`
   - Plik `artisan`
   - Pliki `composer.json`, `composer.lock`
   - Plik `.env.example`
   
   Kliknij **"Przenieś"** (Move)
   
   W okienku wpisz ścieżkę: `/home/TWOJANAZWA/acroclinic/`
   
   *(Zmień TWOJANAZWA na swoją nazwę użytkownika - zobaczysz ją w pasku u góry)*
   
   Kliknij **"Move File(s)"**

3. **Co zostaje w `public_html`:**
   - Folder `assets/`
   - Folder `build/`
   - Folder `10/` (loga)
   - Plik `index.php`
   - Plik `.htaccess`
   - Plik `robots.txt`
   - Plik `favicon.ico`

### 5.5. Usuń plik ZIP

1. Wróć do folderu `public_html`
2. Zaznacz plik `acroclinic-deploy.zip`
3. Kliknij **"Usuń"** (delete)
4. Potwierdź usunięcie

---

## KROK 6: Utwórz plik konfiguracyjny (.env)

**Co to jest?** Plik `.env` to "mózg" aplikacji - przechowuje hasła do bazy, ustawienia email, klucz bezpieczeństwa.

### 6.1. Skopiuj template

1. W Menedżerze plików przejdź do `/home/TWOJANAZWA/acroclinic/`
2. Znajdź plik `.env.example`
3. Kliknij na niego **prawym przyciskiem** → **"Kopiuj"** (Copy)
4. Wklej w tym samym folderze
5. Zmień nazwę kopii na `.env` (bez "example")

### 6.2. Edytuj plik .env

1. Kliknij **prawym przyciskiem** na plik `.env`
2. Wybierz **"Edytuj"** (Edit)
3. Pojawi się edytor tekstowy

### 6.3. Wypełnij dane (skopiuj i wklej zamiast tego co tam jest)

**📝 UWAGA:** Wklej poniższy tekst, ale **UZUPEŁNIJ** wartości w CAPSACH swoimi danymi!

```env
APP_NAME="Acroclinic Dziennik"
APP_ENV=production
APP_KEY=TUTAJ_WKLEJ_KLUCZ_Z_KROKU_1
APP_DEBUG=false
APP_URL=https://acroclinic.pl

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=TUTAJ_PELNA_NAZWA_BAZY_Z_PREFIXEM
DB_USERNAME=TUTAJ_NAZWA_USERA_BAZY_Z_PREFIXEM
DB_PASSWORD=TUTAJ_HASLO_BAZY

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
MAIL_PASSWORD=TUTAJ_HASLO_DO_EMAILA
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=kontakt@acroclinic.pl
MAIL_FROM_NAME="Acroclinic Dziennik"
```

**Przykład wypełnienia:**
```
APP_KEY=base64:abcDEF123xyz...  ← Ten z Kroku 1
DB_DATABASE=ja12345_acroclinic_db  ← Z Kroku 4
DB_USERNAME=ja12345_acroclinic_user  ← Z Kroku 4
DB_PASSWORD=xY9#kLm2@pQw  ← Z Kroku 4
```

### 6.4. Zapisz plik

1. Kliknij **"Zapisz zmiany"** (Save Changes) w prawym górnym rogu
2. Kliknij **"Zamknij"** (Close)

---

## KROK 7: Zmodyfikuj plik index.php

**Dlaczego?** Plik `index.php` musi "wiedzieć" gdzie jest reszta aplikacji (folder `acroclinic`).

### 7.1. Otwórz plik do edycji

1. W Menedżerze plików przejdź do `/public_html/`
2. Znajdź plik `index.php`
3. Kliknij **prawym przyciskiem** → **"Edytuj"** (Edit)

### 7.2. Zamień cały kod

**Usuń wszystko** co tam jest i wklej poniższy kod:

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// ZMIEŃ "ja12345" NA SWOJĄ NAZWĘ UŻYTKOWNIKA
$laravelBase = '/home/TWOJANAZWA/acroclinic';

// Sprawdź tryb maintenance
if (file_exists($maintenance = $laravelBase.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Załaduj Composer autoloader
require $laravelBase.'/vendor/autoload.php';

// Uruchom Laravel
$app = require_once $laravelBase.'/bootstrap/app.php';
$app->handleRequest(Request::capture());
```

**⚠️ ZMIEŃ** linię 8: `/home/TWOJANAZWA/acroclinic` na swoją ścieżkę!

**Jak sprawdzić swoją ścieżkę?**
- Patrz na górny pasek w Menedżerze plików
- Np. jeśli widzisz `/home/jan.kowalski/`, to wpisz: `/home/jan.kowalski/acroclinic`

### 7.3. Zapisz i zamknij

1. Kliknij **"Zapisz zmiany"**
2. Kliknij **"Zamknij"**

---

## KROK 8: Ustaw uprawnienia do folderów

**Dlaczego?** Laravel musi mieć prawo do zapisu w folderach `storage` i `bootstrap/cache`.

### 8.1. Ustaw uprawnienia storage

1. W Menedżerze plików przejdź do `/home/TWOJANAZWA/acroclinic/`
2. Znajdź folder `storage`
3. Kliknij **prawym przyciskiem** → **"Zmień uprawnienia"** (Change Permissions)
4. Zaznacz checkboxy tak, żeby było **0775**:
   ```
   ✅ Read  ✅ Write  ✅ Execute  (Owner)
   ✅ Read  ✅ Write  ✅ Execute  (Group)
   ✅ Read  ⬜ Write  ✅ Execute  (World)
   ```
5. Zaznacz **"Rekursywnie (do podfolderów)"**
6. Kliknij **"Zmień uprawnienia"**

### 8.2. Ustaw uprawnienia bootstrap/cache

1. Wciąż w folderze `acroclinic`
2. Wejdź do folderu `bootstrap` → podfolder `cache`
3. Kliknij **prawym na folder `cache`** → **"Zmień uprawnienia"**
4. Ustaw znów **0775** (jak wyżej)
5. Rekursywnie: **TAK**
6. Kliknij **"Zmień uprawnienia"**

---

## KROK 9: Utwórz symlink do storage (zdjęcia/pliki)

**Co to jest?** Symlink to "skrót" - dzięki niemu publiczne pliki (np. zdjęcia profilowe) będą dostępne przez www.

### 9.1. Utwórz tymczasowy plik PHP

1. Przejdź do `/public_html/`
2. Kliknij **"+ Plik"** (u góry)
3. Nazwij go: `create_symlink.php`
4. Kliknij **"Create New File"**

### 9.2. Edytuj plik

1. Kliknij **prawym na `create_symlink.php`** → **"Edytuj"**
2. Wklej ten kod:

```php
<?php
// ZMIEŃ "TWOJANAZWA" na swoją nazwę użytkownika!
$target = '/home/TWOJANAZWA/acroclinic/storage/app/public';
$link = __DIR__ . '/storage';

if (file_exists($link)) {
    echo "Symlink już istnieje!";
} else {
    symlink($target, $link);
    echo "✅ Symlink utworzony pomyślnie!";
}
?>
```

**⚠️ WAŻNE:** Zmień `TWOJANAZWA` na swoją nazwę użytkownika (jak w poprz ednich krokach)!

3. Kliknij **"Zapisz zmiany"**

### 9.3. Uruchom plik

1. W przeglądarce wejdź na: **https://acroclinic.pl/create_symlink.php**
2. Powinieneś zobaczyć: "✅ Symlink utworzony pomyślnie!"

### 9.4. NATYCHMIAST usuń ten plik

1. Wróć do Menedżera plików
2. Zaznacz `create_symlink.php`
3. Kliknij **"Usuń"**
4. Potwierdź

---

## KROK 10: Uruchom migracje bazy danych

**Co to robi?** Tworzy tabele w bazie danych (użytkownicy, zajęcia, grupy, obecności itd.)

### 10.1. Utwórz plik migracji

1. W `/public_html/` utwórz nowy plik: `run_migrations.php`
2. Kliknij prawym → **"Edytuj"**
3. Wklej kod:

```php
<?php
// ZMIEŃ "TWOJANAZWA"!
require '/home/TWOJANAZWA/acroclinic/vendor/autoload.php';
$app = require_once '/home/TWOJANAZWA/acroclinic/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "<h2>Uruchamianie migracji...</h2>";
$kernel->call('migrate', ['--force' => true]);
echo "<pre>" . $kernel->output() . "</pre>";

echo "<h2>Dodawanie danych testowych...</h2>";
$kernel->call('db:seed', ['--force' => true]);
echo "<pre>" . $kernel->output() . "</pre>";

echo "<h2>✅ GOTOWE!</h2>";
?>
```

4. **Zmień** `TWOJANAZWA` w liniach 2-3
5. Zapisz plik

### 10.2. Uruchom migracje

1. W przeglądarce wejdź na: **https://acroclinic.pl/run_migrations.php**
2. Poczekaj - może potrwać 30-60 sekund
3. Powinieneś zobaczyć listę wykonanych migracji i na końcu "✅ GOTOWE!"

**Jeśli widzisz błędy:**
- Sprawdź dane bazy w pliku `.env` (Krok 6)
- Sprawdź czy baza istnieje w cPanel

### 10.3. NATYCHMIAST usuń ten plik!

1. **To ważne dla bezpieczeństwa!**
2. Wróć do Menedżera plików
3. Usuń plik `run_migrations.php`

---

## KROK 11: Optymalizacja (przyspieszenie strony)

### 11.1. Utwórz plik optymalizacji

1. W `/public_html/` utwórz plik: `optimize_app.php`
2. Edytuj i wklej:

```php
<?php
// ZMIEŃ "TWOJANAZWA"!
require '/home/TWOJANAZWA/acroclinic/vendor/autoload.php';
$app = require_once '/home/TWOJANAZWA/acroclinic/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "<h2>Optymalizacja aplikacji...</h2>";

$kernel->call('config:cache');
echo "<p>✅ Konfiguracja zapisana w cache</p>";

$kernel->call('route:cache');
echo "<p>✅ Trasy zapisane w cache</p>";

$kernel->call('view:cache');
echo "<p>✅ Widoki skompilowane</p>";

echo "<h2>✅ Optymalizacja zakończona!</h2>";
?>
```

3. Zmień `TWOJANAZWA` i zapisz

### 11.2. Uruchom optymalizację

1. Wejdź na: **https://acroclinic.pl/optimize_app.php**
2. Poczekaj na zielone checkmarki

### 11.3. Usuń ten plik

1. Usuń `optimize_app.php` (bezpieczeństwo!)

---

## KROK 12: Włącz certyfikat SSL (HTTPS)

**Co to daje?** Zieloną kłódkę w przeglądarce i bezpieczne połączenie.

### 12.1. Włącz SSL w cPanel

1. Wróć do cPanel (głównego panelu)
2. Znajdź sekcję **"Bezpieczeństwo"**
3. Kliknij **"Let's Encrypt SSL"** (darmowe certyfikaty)
4. Znajdź domenę `acroclinic.pl` na liście
5. Kliknij **"Wydaj"** (Issue)
6. Poczekaj 1-2 minuty - certyfikat zostanie automatycznie zainstalowany
7. Zobaczysz status: **"Aktywny"** (Active)

### 12.2. Wymuszenie HTTPS

Dobra wiadomość: plik `.htaccess` już ma regułę przekierowania na HTTPS!

Sprawdź czy działa:
- Wejdź na: **http://acroclinic.pl** (bez "s")
- Powinno Cię automatycznie przekierować na **https://acroclinic.pl** (z "s")

---

## KROK 13: TEST - Sprawdź czy strona działa!

### 13.1. Otwórz stronę

1. W przeglądarce wejdź na: **https://acroclinic.pl**
2. Powinieneś zobaczyć **nową stronę główną** (landing page) z:
   - ✅ Logo AcroClinic u góry
   - ✅ Duże logo na środku
   - ✅ Napis "Rozumiemy, czujemy, trenujemy"
   - ✅ Przyciski "Zobacz programy" i "Dołącz"
   - ✅ Sekcje: Kim jesteśmy, Programy, Sklep, Partnerzy
   - ✅ Footer z social media

**Jeśli widzisz błąd 500 lub biały ekran:**
- Wróć do Kroku 7 i sprawdź ścieżkę w `index.php`
- Sprawdź plik `.env` - czy `APP_KEY` jest wypełniony

### 13.2. Sprawdź panel administracyjny

1. Kliknij "Dziennik" w menu (lub wejdź na: https://acroclinic.pl/dashboard)
2. Powinieneś zobaczyć formularz logowania

### 13.3. Zaloguj się

**Użyj konta administratora:**
- Email: `admin@acroclinic.pl`
- Hasło: `Admin123!`

3. Kliknij "Zaloguj się"
4. Jeśli wszystko OK - zobaczysz panel z kafelkami (Typy zajęć, Grupy, Plan zajęć, itd.)

### 13.4. **NATYCHMIAST zmień hasło!**

1. Kliknij swoje imię w prawym górnym rogu
2. Wybierz "Ustawienia" lub "Profil"
3. Zmień hasło `Admin123!` na swoje własne, silne hasło
4. Zapisz

---

## KROK 14: Zmień hasła testowe (BEZPIECZEŃSTWO!)

Aplikacja utworzyła kilka kont testowych. **MUSISZ je zabezpieczyć albo usunąć!**

### Konta utworzone przez seeder:

| Email | Hasło domyślne | Rola |
|-------|----------------|------|
| admin@acroclinic.pl | Admin123! | Administrator |
| trener1@acroclinic.pl | Admin123! | Trener (moderator) |
| trener2@acroclinic.pl | Admin123! | Trener (moderator) |
| user1@acroclinic.pl ... user10@acroclinic.pl | Admin123! | Uczestnik |

### Co zrobić?

**Opcja A - Zmień hasła:**
1. Zaloguj się jako admin
2. Id do "Użytkownicy"
3. Dla każdego konta testowego kliknij "Edytuj" i zmień hasło

**Opcja B - Usuń konta testowe:**
1. Zostaw tylko konto `admin@acroclinic.pl` (ze zmienionym hasłem)
2. Usuń resztę

---

## KROK 15: Setupkonfiguracja email (OPCJONALNE)

Jeśli chcesz żeby aplikacja wysyłała emaile (powiadomienia, resetowanie hasła):

### 15.1. Utwórz konto email w cPanel

1. W cPanel znajdź **"Email" → "Konta e-mail"**
2. Kliknij **"Utwórz"** (Create)
3. Wpisz:
   - Email: `kontakt` (przed @)
   - Domena: wybierz `acroclinic.pl`
   - Hasło: Wygeneruj silne hasło
4. Kliknij **"Utwórz konto"**

### 15.2. Uzupełnij dane SMTP w .env

1. Otwórz plik `/home/TWOJANAZWA/acroclinic/.env` w edytorze
2. Znajdź linię `MAIL_PASSWORD=`
3. Wklej hasło do emaila `kontakt@acroclinic.pl`
4. Zapisz

### 15.3. Wyczyść cache po zmianie .env

Utwórz tymczasowy plik `clear_config.php` w `public_html`:

```php
<?php
require '/home/TWOJANAZWA/acroclinic/vendor/autoload.php';
$app = require_once '/home/TWOJANAZWA/acroclinic/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->call('config:clear');
echo "✅ Cache wyczyszczony!";
?>
```

Wejdź na `https://acroclinic.pl/clear_config.php`, potem **USUŃ** ten plik.

---

## ✅ CHECKLIST - Sprawdź czy wszystko zrobione

Zaznacz każdy punkt jak go wykonasz:

- [ ] Wygenerowałem APP_KEY (Krok 1)
- [ ] Spakowałem projekt do ZIP (Krok 2)
- [ ] Zalogowałem się do cPanel (Krok 3)
- [ ] Utworzyłem bazę danych i użytkownika (Krok 4)
- [ ] Wgrałem i rozpakowałem pliki (Krok 5)
- [ ] Przeniosłem foldery do `/acroclinic/` (Krok 5.4)
- [ ] Utworzyłem plik `.env` z moimi danymi (Krok 6)
- [ ] Zmodyfikowałem `index.php` ze swoją ścieżką (Krok 7)
- [ ] Ustawiłem uprawnienia 0775 dla `storage` i `bootstrap/cache` (Krok 8)
- [ ] Utworzyłem symlink (Krok 9) i usunałem plik PHP
- [ ] Uruchomiłem migracje (Krok 10) i usunałem plik PHP
- [ ] Zoptymalizowałem aplikację (Krok 11) i usunął em plik PHP
- [ ] Włączyłem SSL (Krok 12)
- [ ] Strona działa - widzę landing page (Krok 13)
- [ ] Mogę się zalogować do panelu (Krok 13)
- [ ] **ZMIENIŁEM hasło admina!** (Krok 13.4)
- [ ] Zmieniłem/usunąłem konta testowe (Krok 14)
- [ ] Nie zostawiłem żadnych plików PHP w `public_html` (wszystkie usunięte!)

---

## 🆘 Pomoc - Co jeśli coś nie działa?

### Biały ekran lub błąd 500

**Problem:** Najczęściej zła ścieżka w `index.php` lub brak `APP_KEY`

**Rozwiązanie:**
1. Sprawdź plik `public_html/index.php` - linia z `$laravelBase = '...'`
2. Musi być: `/home/TWOJANAZWA/acroclinic` (twoja prawdziwa nazwa!)
3. Sprawdź plik `.env` - czy `APP_KEY=` jest wypełniony

### Błąd "Database connection failed"

**Problem:** Złe dane bazy w `.env`

**Rozwiązanie:**
1. Otwórz `/home/TWOJANAZWA/acroclinic/.env`
2. Sprawdź linię `DB_DATABASE=` - **musi mieć prefix** (np. `ja12345_acroclinic_db`)
3. Sprawdź `DB_USERNAME=` - też z prefixem
4. Sprawdź `DB_PASSWORD=` - czy hasło się zgadza

### CSS/style nie ładuje się (strona bez kolorów)

**Problem:** Brakuje folderów `assets` lub `build` w `public_html`

**Rozwiązanie:**
1. Sprawdź czy w `/public_html/` są foldery:
   - `assets/` (z plikami .css, .js)
   - `build/` (z plikiem manifest.json)
   - `10/` (z logami .png)
2. Jeśli ich nie ma - wróć do Kroku 5 i upewnij się, że nie przeniosłeś ich do `/acroclinic/`

### Logo nie wyświetla się

**Problem:** Brak folderu `10/` w `public_html`

**Rozwiązanie:**
- Folder `public/10/` z projektu **MUSI** być w `public_html/10/`
- Nie może być w `/acroclinic/`!

### Nie mogę się zalogować

**Problem:** Nie uruchomiły się migracje lub seedy

**Rozwiązanie:**
1. Powtórz Krok 10 (migracje)
2. Sprawdź w cPanel → phpMyAdmin czy baza ma tabele
3. Jeśli tabele są puste - powtórz seedy

---

## 📞 Kontakt

**Projekt:** Acroclinic Dziennik  
**GitHub:** https://github.com/WBInCode/Acroclinic-pl  
**Hosting:** LH.pl  

Jeśli nic z powyższych nie pomaga:
1. Otwórz w cPanel: **Statystyki → Logi błędów** (Error Log)
2. Zobacz co dokładnie jest nie tak
3. Lub napisz do supportu LH.pl z screenem błędu

---

**🎉 Gotowe! Twoja strona powinna działać!**

---

## Ostatnie commity (changelog)

### 2026-02-16 — Commit 1eeb79a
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
