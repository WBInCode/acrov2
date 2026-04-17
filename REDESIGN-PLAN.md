# PLAN REDESIGNU DZIENNIKA — AcroClinic.pl
## Podział pracy na 2 developerów (DEV A + DEV B)

---

## ZASADY WEJŚCIOWE (OBOWIĄZKOWE DO PRZECZYTANIA PRZED STARTEM)

### Kontekst projektu
- Aplikacja Laravel 12 + PHP 8.2 + SQLite, uruchamiana w Docker
- Frontend: Vanilla JS (IIFE), Custom CSS (bez frameworka), Inter font (Google Fonts)
- Budowanie: `docker compose up --build -d` → dostępne na `http://localhost:8000`
- Konta testowe: `admin@acroclinic.pl`, `trener1@acroclinic.pl`, `user1@acroclinic.pl` (hasło: `password`)
- 3 role: `msc_admin` (pełny dostęp), `msc_moderator` (trener), `msc_user` (użytkownik/rodzic)

### Design System — KRYTYCZNE ZASADY
Nowy design system jest już wdrożony w `public/assets/design-system.css`. **Każda nowa strona MUSI korzystać z tych tokenów i klas:**

#### Paleta kolorów (CSS Custom Properties)
```
--bg: #0c0c0c          /* tło strony */
--bg-elevated: #141414  /* karty, panele */
--bg-surface: #181818   /* podniesione elementy */
--bg-hover: #1e1e1e     /* hover state */
--border: #1e1e1e       /* obramowania */
--border-hover: #2c2c2c /* border na hover */
--text: #e8e8e8         /* tekst główny */
--text-secondary: #8a8a8a /* tekst drugorzędny */
--text-tertiary: #555   /* tekst trzecio */
--accent: #D4AF37       /* ZŁOTY AKCENT — główny kolor brandingowy */
--accent-muted: rgba(212,175,55,0.10) /* tło akcentu */
--accent-glow: rgba(212,175,55,0.22)  /* glow efect */
```

#### Kolory statusów (NIGDY nie zmieniać)
```
--green: #22c55e / --green-muted   → obecny, zatwierdzony, sukces
--red: #ef4444 / --red-muted       → nieobecny, odrzucony, błąd
--yellow: #eab308 / --yellow-muted → oczekujący, usprawiedliwiony, ostrzeżenie
--blue: #3b82f6 / --blue-muted     → informacja, przesłany
--purple: #8b5cf6 / --purple-muted → płatności, finanse
--pink: #ec4899 / --pink-muted     → wiadomości, komunikacja
--indigo: #6366f1 / --indigo-muted → kalendarz, plan, rejestracje
--cyan: #06b6d4 / --cyan-muted     → grupy, zawodnicy
```

#### Radiusy
```
--r-xs: 6px    (małe przyciski, chipy)
--r-sm: 8px    (przyciski, inputy, ikony nav)
--r-md: 12px   (karty, panele, tile)
--r-lg: 16px   (modale, duże karty)
--r-xl: 20px   (hero elementy)
--r-pill: 9999px (badge, pill, tagi)
```

#### Shadows
```
--shadow-sm:  0 1px 2px rgba(0,0,0,0.3)
--shadow-md:  0 4px 12px rgba(0,0,0,0.35)
--shadow-lg:  0 8px 24px rgba(0,0,0,0.4)
--shadow-glow: 0 0 20px var(--accent-glow)
```

#### Typography
- Font: `var(--font)` = Inter
- Rozmiary: 11 / 12 / 13 / 14 / 15 / 16 / 18 / 20 / 24 / 28 / 32px
- Waga: 400 (body), 500 (labels), 600 (headings, nav), 700 (hero, liczby)
- Letter-spacing: -0.2 do -0.8px na dużych tekstach, 0.5-1.2px na uppercase labels

#### Zdefiniowane klasy komponentów (UŻYWAĆ zamiast pisać własne)
```
Karty:     .ds-card, .ds-card-interactive, .ds-card-flush
Badges:    .ds-badge, .ds-badge-green, .ds-badge-red, .ds-badge-yellow, .ds-badge-blue, .ds-badge-gold, .ds-badge-muted
Przyciski: .ds-btn, .ds-btn-primary, .ds-btn-secondary, .ds-btn-ghost, .ds-btn-danger, .ds-btn-success, .ds-btn-sm, .ds-btn-xs
Inputy:    .ds-input, .ds-label
Taby:      .ds-tabs, .ds-tab, .ds-tab.active
Stat cards: .ds-stat, .ds-stat-label, .ds-stat-value, .ds-stat-value.gold
Tabele:    .ds-table
Empty:     .ds-empty, .ds-empty-icon, .ds-empty-title, .ds-empty-desc
Modale:    .ds-modal-overlay, .ds-modal, .ds-modal-header, .ds-modal-body, .ds-modal-footer
Toolbar:   .ds-toolbar, .ds-search
Pill tags: .ds-pill
Status dot: .ds-dot, .ds-dot-green, .ds-dot-red, .ds-dot-yellow, .ds-dot-gold
```

### Wzorce UI (KONSEKWENTNIE stosować na każdej stronie)

1. **Sekcje** — tytuł sekcji ZAWSZE w tym formacie:
```html
<h3 class="dash-section-title">TYTUŁ</h3>
```
CSS: `font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:1.2px; color:var(--text-tertiary)` + linia `::after`

2. **Karty akcji** — link-tile z ikoną i opisem:
```html
<a href="..." class="dash-action-tile">
    <div class="dat-icon" style="--tile-color: var(--green); --tile-bg: var(--green-muted);">
        <svg>...</svg>
    </div>
    <div class="dat-text">
        <span class="dat-title">Tytuł</span>
        <span class="dat-desc">Opis</span>
    </div>
</a>
```

3. **Timeline items** (listy z kolorowymi indykatorami):
```html
<a href="..." class="dash-tl-item">
    <div class="dti-indicator" style="--ind-color: var(--green);"></div>
    <div class="dti-body">
        <div class="dti-title">Tytuł</div>
        <div class="dti-desc">Opis</div>
    </div>
    <div class="dti-action"><svg chevron.../></div>
</a>
```

4. **Stat cards** z ikoną (admin dashboard pattern):
```html
<a href="..." class="dash-stat-card">
    <div class="dsc-icon dsc-icon-green"><svg.../></div>
    <div class="dsc-data">
        <span class="dsc-value">42</span>
        <span class="dsc-label">Opis</span>
    </div>
    <svg class="dsc-arrow">chevron...</svg>
</a>
```

5. **Hover effects** — KAŻDY klikalny element musi mieć:
   - `transition: all var(--ease);`
   - Na hover: `border-color: var(--border-hover);` lub `background: var(--bg-hover);`
   - Strzałki/ikony: `transform: translateX(2px)` na hover

6. **Inline CSS** — wkładać do `@push('styles')<style>...</style>@endpush`, NIE w body

7. **Inline JS** — wkładać do `@push('scripts')<script>...</script>@endpush`

8. **Breadcrumbs** — w widokach ustawiać:
```blade
@section('header', 'Nazwa strony')
@section('breadcrumb-parent', 'Sekcja nadrzędna')
@section('breadcrumb-parent-url', '/url')
```

### Inspiracja designu
- **Structured Daily Planner** — czysta hierarchia bloków, timeline, progress indicators, minimalizm
- **ActiveNow.io** — intuicyjne zarządzanie szkołą sportową, czytelne karty statusu, prosty flow
- Design musi być **intuicyjny** — wygląd sugeruje działanie (kolorowy = klikalne, szary = info, złoty = ważne)
- **Prosty** — minimum kliknięć, czytelna hierarchia, nic zbędnego
- **Konsekwentny** — te same wzorce na każdej stronie

### Czego NIE robić
- NIE zmieniać logiki kontrolerów ani API (chyba że coś nie działa)
- NIE zmieniać modeli ani migracji
- NIE dotykać landing page (`landing.blade.php`) ani auth page (`auth.blade.php`)
- NIE dodawać nowych zależności npm/composer
- NIE używać Tailwind — zostajemy przy custom CSS
- NIE usuwać istniejących danych z `dashboard-v2.css` (inne strony jeszcze z nich korzystają, dopóki nie zostaną przepisane)

### Jak testować
```bash
docker compose up --build -d
# Otwórz http://localhost:8000
# Zaloguj się jako: admin@acroclinic.pl / password
# Przejdź do strony którą redesignujesz
# Sprawdź też rolę trener (trener1@acroclinic.pl) i user (user1@acroclinic.pl)
```

---

## DEVELOPER A — Strony zarządzania i komunikacji

### Branch: `redesign/dev-a`

### Zakres prac (w kolejności):
1. `resources/views/schedule.blade.php` + `public/assets/schedule-new.css` — Plan zajęć
2. `resources/views/attendance.blade.php` — Lista obecności (admin/trener)
3. `resources/views/my-attendance.blade.php` — Moja obecność (user)
4. `resources/views/messages.blade.php` — Wiadomości
5. `resources/views/documents.blade.php` — Formalności
6. `resources/views/profile.blade.php` — Profil zawodnika
7. `resources/views/legal-edit.blade.php` — Edycja regulaminu (admin)

### PROMPT DLA COPILOT AGENT (DEV A):

```
Jesteś senior frontend developerem redesignującym dziennik szkoły sportowej AcroClinic. 
Pracujesz w Laravel 12 + Vanilla JS + Custom CSS (dark theme, gold accent #D4AF37).

PRZED ROZPOCZĘCIEM PRACY:
1. Przeczytaj plik REDESIGN-PLAN.md w katalogu głównym projektu — zawiera KRYTYCZNE zasady design systemu
2. Przeczytaj public/assets/design-system.css — to twój design token reference
3. Przeczytaj resources/views/dashboard.blade.php — to wzorcowa strona (reference design)
4. Przeczytaj resources/views/layouts/app.blade.php — layout z breadcrumbami
5. Przeczytaj resources/views/components/sidebar.blade.php — zaktualizowany sidebar

TWÓJ ZAKRES: Strony 1-7 wymienione poniżej. Każdą stronę redesignujesz zachowując 100% funkcjonalności.

WZORZEC PRACY (dla każdej strony):
1. Przeczytaj CAŁĄ obecną treść .blade.php (HTML + inline CSS + inline JS)
2. Zidentyfikuj: jakie API endpointy wywołuje JS, jakie dane wyświetla, jakie akcje wykonuje
3. Przepisz HTML na nowy styl (ds-* klasy z design-system.css + page-specific klasy)
4. Przenieś inline CSS do @push('styles')
5. Zachowaj cały JS logic (API calls, event handlers) — zmień tylko selektory CSS klas jeśli się zmieniły
6. Dodaj @section('breadcrumb-parent') i @section('breadcrumb-parent-url')
7. Przetestuj: docker compose up --build -d, zaloguj się odpowiednią rolą, sprawdź funkcjonalność

STRONY DO REDESIGNU:

1. SCHEDULE (schedule.blade.php + schedule-new.css)
   - Strona kalendarza zajęć (widok dzień/tydzień/miesiąc)
   - Quick-add form dla admina (dodaj sesję)
   - Filtr po dziecku dla usera
   - Breadcrumb: "Zarządzanie › Plan zajęć" (admin) lub "Mój profil › Mój Plan" (user)
   - Wzór: Structured-style — vertical time blocks w dziennym widoku, 7-kolumnowy grid w tygodniowym
   - Kolory sesji: wg typu zajęć (class_type.color)

2. ATTENDANCE (attendance.blade.php)
   - Lista obecności z date nav (prev/next/today)
   - Session cards z tabelą uczestników
   - Dropdown: present/absent/excused/none — kolorowanie wiersza
   - Breadcrumb: "Zarządzanie › Obecności"
   - Wzór: touch-friendly rows, status chips, colored left border per row
   - Session selector: horizontal scrollable cards (nie dropdown)
   - "Mark all present" batch button

3. MY-ATTENDANCE (my-attendance.blade.php)
   - Widok frekwencji użytkownika
   - Circular progress SVG per group
   - Child tabs (dla rodziców z wieloma dziećmi)
   - Breadcrumb: "Mój profil › Obecność"
   - Wzór: duże czytelne procentowe karty, calendar heatmap (opcjonalnie)

4. MESSAGES (messages.blade.php)
   - Tabbed: Inbox / Sent / Compose / Broadcast(admin)
   - Wiadomość: subject, body, sender, date, read/unread
   - Compose: recipient search dropdown, subject, body
   - Breadcrumb: "Wiadomości"
   - Wzór: email-client — 2-panel desktop (list + detail), compose slide-in

5. DOCUMENTS (documents.blade.php)
   - Category tabs (declarations/forms/info)
   - Document cards: title, status badge, download/upload buttons
   - Admin: create template + review submissions modal
   - Breadcrumb: "Formalności"
   - Wzór: pill-style category tabs, drag-drop upload

6. PROFILE (profile.blade.php)
   - Header: avatar + name + role badges
   - Tabs: Attendance / Payments / Documents / Groups / Children
   - Dynamic content per tab (loaded via API)
   - Breadcrumb: "Zawodnicy › [Imię Nazwisko]"
   - Wzór: full-width header, stat bar pod headerem

7. LEGAL-EDIT (legal-edit.blade.php)
   - Admin edycja regulaminu/polityki prywatności
   - Textarea + save button
   - Breadcrumb: "Ustawienia › Edycja prawna"

WAŻNE:
- Użyj wzorców z dashboard.blade.php (dash-section-title, dash-action-tile, dash-tl-item, ds-card, ds-badge etc.)
- Inline CSS w @push('styles'), JS w @push('scripts')
- Każdy hover ma transition + feedback wizualny
- Mobile responsive: 860px (sidebar collapse), 640px (stack), 480px (compact)
- Nie zmieniaj logiki kontrolerów ani API
- Testuj na 3 rolach: admin, trener, user
```

---

## DEVELOPER B — Strony administracyjne i ustawienia

### Branch: `redesign/dev-b`

### Zakres prac (w kolejności):
1. `resources/views/groups.blade.php` — Grupy
2. `resources/views/class-types-management.blade.php` — Typy zajęć
3. `resources/views/admin/children-list.blade.php` — Lista zawodników
4. `resources/views/admin/child-profile.blade.php` — Profil dziecka
5. `resources/views/admin/parents.blade.php` — Rodzice
6. `resources/views/approvals.blade.php` — Rejestracje / Zarządzanie użytkownikami
7. `resources/views/payments.blade.php` — Płatności
8. `resources/views/settings.blade.php` — Ustawienia
9. `resources/views/children.blade.php` — Panel "Moje dzieci" (user)

### PROMPT DLA COPILOT AGENT (DEV B):

```
Jesteś senior frontend developerem redesignującym dziennik szkoły sportowej AcroClinic. 
Pracujesz w Laravel 12 + Vanilla JS + Custom CSS (dark theme, gold accent #D4AF37).

PRZED ROZPOCZĘCIEM PRACY:
1. Przeczytaj plik REDESIGN-PLAN.md w katalogu głównym projektu — zawiera KRYTYCZNE zasady design systemu
2. Przeczytaj public/assets/design-system.css — to twój design token reference
3. Przeczytaj resources/views/dashboard.blade.php — to wzorcowa strona (reference design)
4. Przeczytaj resources/views/layouts/app.blade.php — layout z breadcrumbami
5. Przeczytaj resources/views/components/sidebar.blade.php — zaktualizowany sidebar

TWÓJ ZAKRES: Strony 1-9 wymienione poniżej. Każdą stronę redesignujesz zachowując 100% funkcjonalności.

WZORZEC PRACY (dla każdej strony):
1. Przeczytaj CAŁĄ obecną treść .blade.php (HTML + inline CSS + inline JS)
2. Zidentyfikuj: jakie API endpointy wywołuje JS, jakie dane wyświetla, jakie akcje wykonuje
3. Przepisz HTML na nowy styl (ds-* klasy z design-system.css + page-specific klasy)
4. Przenieś inline CSS do @push('styles')
5. Zachowaj cały JS logic (API calls, event handlers) — zmień tylko selektory CSS klas jeśli się zmieniły
6. Dodaj @section('breadcrumb-parent') i @section('breadcrumb-parent-url')
7. Przetestuj: docker compose up --build -d, zaloguj się odpowiednią rolą, sprawdź funkcjonalność

STRONY DO REDESIGNU:

1. GROUPS (groups.blade.php)
   - CRUD grup treningowych
   - Stats bar: ilość grup, trenerów, zawodników
   - Expandable group cards: members, coaches, edit/delete
   - Breadcrumb: "Zarządzanie › Grupy"
   - Wzór: capacity progress bar (X/Y), color indicator wg class_type, inline-edit

2. CLASS-TYPES (class-types-management.blade.php)
   - CRUD typów zajęć (Acro, Fit Kid, etc.)
   - Add form + type cards list
   - Breadcrumb: "Zarządzanie › Typy zajęć"
   - Wzór: grid kart z color swatch, inline edit (click-to-edit)

3. CHILDREN-LIST (admin/children-list.blade.php)
   - Search, group filter, active filter
   - Add form (admin), children list
   - Breadcrumb: "Zawodnicy › Lista"
   - Wzór: card-list hybrid rows, pill-style filter toggles, bulk actions

4. CHILD-PROFILE (admin/child-profile.blade.php)
   - Header: avatar, name, age, status
   - Tabs: Info / Groups / Attendance
   - Breadcrumb: "Zawodnicy › [Imię dziecka]"
   - Wzór: full-width header, attendance sparkline w headerze

5. PARENTS (admin/parents.blade.php)
   - Search + expandable parent cards
   - Children list inside each parent card
   - Breadcrumb: "Zawodnicy › Rodzice"
   - Wzór: cleaner accordion, parent card z children count badge

6. APPROVALS (approvals.blade.php)
   - Pending registrations + Active users + Create account + Role change
   - Modals: create, role change, danger confirm
   - Breadcrumb: "Zarządzanie › Rejestracje"
   - Wzór: 2-column layout (pending left / active right), approve=green, reject=red

7. PAYMENTS (payments.blade.php)
   - Admin: generate form (single/group mode) + generated payments list + confirmation management
   - User: upload zone + payment history
   - Breadcrumb: "Płatności" (user) lub "Zarządzanie › Płatności" (admin)
   - Wzór: wizard-style generation, prominent amounts, auto-color overdue/paid/pending

8. SETTINGS (settings.blade.php)
   - Profile form + Password change + Children management + Admin settings
   - Breadcrumb: "Ustawienia" lub "Moje Konto"
   - Wzór: sectioned layout z card per sekcja, inline edit pattern

9. CHILDREN (children.blade.php)
   - User's "Moje dzieci" panel
   - Add child form + children cards with groups
   - Breadcrumb: "Mój profil › Moje dzieci"
   - Wzór: konsystentny z admin children-list ale uproszczony

WAŻNE:
- Użyj wzorców z dashboard.blade.php (dash-section-title, dash-action-tile, dash-tl-item, ds-card, ds-badge etc.)
- Inline CSS w @push('styles'), JS w @push('scripts')
- Każdy hover ma transition + feedback wizualny
- Mobile responsive: 860px (sidebar collapse), 640px (stack), 480px (compact)
- Nie zmieniaj logiki kontrolerów ani API
- Testuj na 3 rolach: admin, trener, user
```

---

## PROCEDURA MERGE

### Kolejność:
1. DEV A i DEV B pracują równolegle na swoich branchach
2. Pliki NIE nachodzą na siebie (każdy dev edytuje inne pliki .blade.php)
3. Wspólne pliki (NIE EDYTOWAĆ po starcie):
   - `public/assets/design-system.css` ← już gotowe, nie modyfikować
   - `resources/views/layouts/app.blade.php` ← już gotowe, nie modyfikować
   - `resources/views/components/sidebar.blade.php` ← już gotowe, nie modyfikować
   - `resources/views/dashboard.blade.php` ← reference, nie modyfikować
4. `public/assets/dashboard-v2.css` ← NIE usuwać, dopóki OBA devy nie skończą
5. Po zakończeniu:
   - DEV A merge do main
   - DEV B rebase na main, merge
   - Final: usunąć z dashboard-v2.css stare klasy `.dash-welcome`, `.week-strip`, `.quick-actions`, `.qa-circle`, `.timeline-section`, `.timeline`, `.timeline-item`, `.tl-*`

### Konflikt-free zones:
- DEV A edytuje TYLKO: schedule, attendance, my-attendance, messages, documents, profile, legal-edit
- DEV B edytuje TYLKO: groups, class-types, children-list, child-profile, parents, approvals, payments, settings, children

---

## CHECKLIST PO ZAKOŃCZENIU

Dla KAŻDEJ strony:
- [ ] Design token vars z design-system.css (nie hardcoded colors)
- [ ] Mobile responsive (860px sidebar, 640px stack, 480px compact)
- [ ] Hover effects na wszystkich interaktywnych elementach
- [ ] Breadcrumbs ustawione w @section
- [ ] CSS w @push('styles'), JS w @push('scripts')
- [ ] Testowane na 3 rolach (admin, trener, user)
- [ ] Zero JS console errors
- [ ] 100% zachowanie funkcjonalności (CRUD, API calls, modals, filters)
- [ ] Spójna z dashboard.blade.php reference design
