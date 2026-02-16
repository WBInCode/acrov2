# Wdrożenie Acroclinic na LH.pl - Instrukcja Krok po Kroku

## Przygotowanie Lokalne (na Twoim Komputerze)

### 1. Przygotuj aplikację do uploadu

**Windows:**
```bash
deploy.bat
```

**Linux/Mac:**
```bash
chmod +x deploy.sh
./deploy.sh
```

To automatycznie:
- Zbuduje assety (CSS, JS)
- Zainstaluje zależności produkcyjne
- Wyczyści cache
- Utworzy checklist

### 2. Przygotuj plik `.env` dla produkcji

1. Otwórz plik `.env.production`
2. Uzupełnij dane bazy danych (otrzymasz je w kroku 4)
3. Zapisz plik (nie uploaduj jeszcze!)

---

## Konfiguracja na LH.pl (cPanel)

### 3. Zaloguj się do cPanel

Przejdź do: https://panel.lh.pl

### 4. Utwórz bazę danych MySQL

1. W cPanel znajdź **"Bazy danych MySQL"**
2. Kliknij **"Utwórz nową bazę danych"**
   - Nazwa: `acroclinic_db` (lub własna)
3. Kliknij **"Utwórz użytkownika MySQL"**
   - Login: `acroclinic_user`
   - Hasło: (Wygeneruj silne hasło)
4. **Przypisz użytkownika do bazy:**
   - Zaznacz "Wszystkie uprawnienia"
   - Zapisz

**Notuj:**
- Nazwa bazy: `username_acroclinic_db` (LH.pl dodaje prefix)
- Użytkownik: `username_acroclinic_user`
- Hasło: (Twoje wygenerowane hasło)

### 5. Skonfiguruj domenę

1. W cPanel → **"Domeny"**
2. Znajdź swoją domenę (np. `acroclinic.pl`)
3. Kliknij **"Zarządzaj"**
4. Ustaw **Document Root** na:
   ```
   public_html/public
   ```
   (Jeśli uploadujesz do `public_html/`, document root to `public_html/public`)

### 6. Ustaw wersję PHP

1. W cPanel → **"Wybierz wersję PHP"**
2. Wybierz **PHP 8.2** lub **8.3**
3. Zapisz

---

## Upload Plików

### 7. Połącz się przez FTP

**Dane FTP:**
- Host: `ftp.twoja-domena.pl` lub IP z cPanel
- Login: (Twój login cPanel)
- Hasło: (Twoje hasło cPanel)
- Port: 21

**Program FTP:** FileZilla / WinSCP

### 8. Uploaduj pliki projektu

**Upload do:** `/public_html/`

**Pliki/foldery do uploadowania:**
```
✅ app/
✅ bootstrap/
✅ config/
✅ database/
✅ public/
✅ resources/
✅ routes/
✅ storage/
✅ vendor/
✅ .htaccess (root)
✅ .env.production
✅ artisan
✅ composer.json
✅ composer.lock
```

**NIE uploaduj:**
```
❌ node_modules/
❌ .git/
❌ tests/
❌ .env (local)
```

**Czas uploadu:** ~10-20 minut (zależy od połączenia)

---

## Konfiguracja na Serwerze

### 9. Skopiuj `.env.production` do `.env`

1. W cPanel → **"Menedżer plików"**
2. Przejdź do `/public_html/`
3. Znajdź plik `.env.production`
4. Kliknij prawym → **"Kopiuj"**
5. Nazwa kopii: `.env`
6. Kliknij **"Edytuj"** plik `.env`
7. Uzupełnij dane bazy danych z kroku 4:
   ```env
   DB_DATABASE=username_acroclinic_db
   DB_USERNAME=username_acroclinic_user
   DB_PASSWORD=twoje_haslo_z_kroku_4
   ```
8. Zapisz

### 10. Uruchom Terminal w cPanel

1. W cPanel → **"Terminal"**
2. Przejdź do folderu projektu:
   ```bash
   cd public_html
   ```

### 11. Wykonaj skrypt post-deployment

```bash
chmod +x post-deploy.sh
./post-deploy.sh
```

Ten skrypt automatycznie:
- Wygeneruje `APP_KEY`
- Uruchomi migracje bazy danych
- Utworzy symlink storage
- Ustawi uprawnienia
- Skonfiguruje cache produkcyjny

**Jeśli nie masz dostępu do terminala**, wykonaj ręcznie:

```bash
# Wygeneruj APP_KEY
php artisan key:generate --force

# Uruchom migracje
php artisan migrate --force

# Symlink storage (jeśli nie działa, pomiń)
php artisan storage:link

# Cache dla produkcji
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 12. Ustaw uprawnienia katalogów

W Terminalu lub przez FTP:

```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chmod -R 775 storage/logs
chmod -R 775 storage/framework
chmod -R 775 storage/app
```

### 13. Włącz SSL (HTTPS)

1. W cPanel → **"SSL/TLS Status"**
2. Znajdź swoją domenę
3. Kliknij **"Run AutoSSL"** (Let's Encrypt - bezpłatny)
4. Poczekaj 2-5 minut na aktywację

---

## Testowanie

### 14. Odwiedź swoją stronę

Przejdź do: **https://acroclinic.pl**

**Powinieneś zobaczyć:** Landing page aplikacji

### 15. Test rejestracji i logowania

1. Kliknij **"Zarejestruj się"**
2. Utwórz konto (będzie pierwsze konto admin)
3. **WAŻNE:** Pierwsze konto wymaga aktywacji w bazie:

**Aktywuj pierwsze konto admin:**

W cPanel → **"phpMyAdmin"**:
```sql
UPDATE users 
SET is_active = 1, role = 'msc_admin' 
WHERE id = 1;
```

4. Zaloguj się na stronie
5. Sprawdź czy dashboard się ładuje

### 16. Test funkcjonalności

- [ ] Panel admina - zatwierdzanie użytkowników
- [ ] Tworzenie grup zajęć
- [ ] Harmonogram
- [ ] Obecności
- [ ] Płatności
- [ ] Wiadomości

---

## Rozwiązywanie Problemów

### Błąd 500 (Internal Server Error)

**Sprawdź logi:**
```bash
# W Terminalu cPanel:
tail -50 storage/logs/laravel.log
```

**Najczęstsze przyczyny:**
- Brak `.env` - upewnij się że plik istnieje
- Błędne dane bazy - sprawdź credentials w `.env`
- Brak uprawnień - wykonaj `chmod` z kroku 12

### Strona wyświetla "Mix Manifest not found"

**Rozwiązanie:**
Lokalnie uruchom ponownie:
```bash
npm run build
```
Uploaduj na nowo folder `public/build/`

### "No application encryption key"

**Rozwiązanie:**
W Terminalu na serwerze:
```bash
php artisan key:generate --force
```

### Storage/uploads nie działają

**Jeśli `php artisan storage:link` nie działa:**

Ręcznie skopiuj pliki:
```bash
cp -r storage/app/public/* public/storage/
```

Lub przez FTP: skopiuj zawartość `storage/app/public/` do `public/storage/`

### "Access denied for user"

**Problem:** Błędne dane bazy w `.env`

**Sprawdź:**
1. Czy `DB_DATABASE` ma prefix (np. `username_acroclinic_db`)
2. Czy hasło jest poprawne
3. Czy użytkownik jest przypisany do bazy w cPanel

---

## Performance i Optymalizacja

### Po wdrożeniu, zoptymalizuj:

```bash
# W Terminalu cPanel:
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Monitoring

**Logi błędów:** `storage/logs/laravel.log`

**Czyszczenie logów:**
```bash
> storage/logs/laravel.log
```

---

## Rollback (Cofnięcie zmian)

Jeśli coś pójdzie nie tak:

1. **Przywróć backup bazy:**
   - W phpMyAdmin → Import → Wybierz backup
   
2. **Przywróć stary `.env`:**
   - Skopiuj backup `.env`
   
3. **Wyczyść cache:**
   ```bash
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   ```

---

## Kontakt i Wsparcie

**Dokumentacja Laravel:** https://laravel.com/docs  
**Support LH.pl:** https://lh.pl/pomoc  

**Repozytorium projektu:** [Link do GitHub]

---

**Powodzenia! 🚀**

