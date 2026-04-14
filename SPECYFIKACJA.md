# AcroClinic.pl — co zostało zrobione

Repozytorium: https://github.com/WBInCode/Acroclinic-pl (branch: `vvv`)  
Stack: Laravel 12, PHP 8.2+, SQLite, Vite 7, Tailwind 4, czyste JS


## Zrealizowane zadania (TASKS.txt)

### 1. Branding
Zmieniono czcionkę przy logo na białą. Ustawiono nazwę "pierwszy klub AKROBATYKI" w odpowiednich miejscach interfejsu.

### 2. Typy zajęć
Dodano seeder z 5 typami: Acro, Fit Kid, Taniec, Warsztaty szkoleniowe, Zajęcia wspierające. Panel CRUD do zarządzania typami (admin/trener). Każdy typ ma nazwę, opis, ikonę i kolor.

### 3. Dokumenty / Formalności
Nowy moduł — sekcja "Formalności" z pełnym obiegiem dokumentów:
- Admin tworzy szablony dokumentów (deklaracje uczestnictwa, formularze, regulaminy)
- Użytkownik pobiera dokument, wypełnia i składa plik przez formularz
- Admin przegląda złożone dokumenty i zatwierdza/odrzuca
- Pliki: DocumentsController (12 metod), model Document + DocumentSubmission, widok documents.blade.php
- Migracja: tabele documents i document_submissions

### 4. Podgląd zawodnika (profil)
Rozbudowano stronę profilu użytkownika (/profile/{id}). Po kliknięciu w uczestnika widać:
- Dane osobowe
- Grupy, do których jest zapisany
- Statystyki obecności (procent, per grupa, ostatnie sesje)
- Dla rodziców: zakładka "Obecność dzieci" zamiast pustych własnych statystyk — wyświetla frekwencję każdego dziecka osobno z linkami do profili w panelu admina

### 5. System kont rodzic → dzieci
Pełny dwupoziomowy system:

**Panel rodzica** (/children):
- Rodzic dodaje profile dzieci (imię, nazwisko, data urodzenia, notatki)
- Edycja i usuwanie profili
- Widok: children.blade.php

**Panel admin/trener** (/admin/children):
- Lista wszystkich dzieci z wyszukiwaniem i filtrami (grupa, status aktywności)
- Szybki zapis dziecka do grupy z poziomu listy
- Profil dziecka z trzema zakładkami:
  - Dane — karta rodzica, dane dziecka, edycja
  - Grupy — aktywne zapisy, zapis/wypis z grup
  - Obecność — statystyki per grupa, wykres procentowy
- Dezaktywacja profilu (tylko admin)
- Widoki: admin/children-list.blade.php, admin/child-profile.blade.php

**Baza danych:**
- Tabele: children, child_enrollments, child_attendances
- Model Child z relacjami (parent, enrollments, groups, attendances) i akcesorami (fullName, age)
- Relacja User → hasMany(Child)

### 6. Integracja dzieci z obecnością
Zmodyfikowano moduł obecności, żeby obsługiwał zarówno dorosłych jak i dzieci:
- Na liście obecności dzieci wyświetlane z oznaczeniem "D" i nazwiskiem rodzica
- Trener oznacza status dziecka tak samo jak dorosłego (obecny/nieobecny/usprawiedliwiony)
- Dane zapisywane do osobnej tabeli child_attendances
- Rodzice, których dzieci są zapisane do grupy, nie pojawiają się jako dorośli uczestnicy (eliminacja duplikatów)

### 7. Sidebar — sekcja "Uczestnicy"
Dodano w nawigacji bocznej sekcję "Uczestnicy" (widoczna dla trenera/admina):
- Dzieci → /admin/children
- Dorośli → /approvals


## Elementy istniejące wcześniej (nie modyfikowane)

Poniższe moduły istniały w projekcie przed rozpoczęciem prac:
- Dashboard — strona główna po zalogowaniu
- Kalendarz zajęć — interaktywny kalendarz sesji treningowych + wersja publiczna
- Oznaczanie obecności — panel trenera/admina (rozszerzony o dzieci — patrz wyżej)
- Moja obecność — statystyki uczestnika
- Płatności — generowanie, potwierdzenia wpłat, historia
- Wiadomości — 1-do-1 + broadcast
- Zatwierdzanie użytkowników — rejestracja wymaga akceptacji admina
- Grupy — CRUD + przypisywanie trenerów i członków
- Ustawienia — profil, hasło
- Strony prawne — regulamin, polityka prywatności (edytowalne)
- Landing page — strona publiczna
- Autoryzacja — logowanie, rejestracja, reset hasła


## Co zostało do zrobienia

**Task 7 — Uprawnienia trenerów:** Każdy trener ma mieć dostęp do każdej grupy (bez ograniczania widoczności per trener).

**Task 8 — Płatności per osoba:** Wygenerować płatności i przypisać je przy indywidualnym użytkowniku (płatności per osoba, nie per grupa).


## Konta testowe

| Email | Hasło | Rola |
|-------|-------|------|
| admin@acroclinic.pl | Admin123! | Admin |
| trener1@acroclinic.pl | Admin123! | Trener |
| trener2@acroclinic.pl | Admin123! | Trener |
| user1-10@acroclinic.pl | Admin123! | Uczestnik |
