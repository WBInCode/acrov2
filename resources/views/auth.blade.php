@extends('layouts.guest')

@section('content')
<div class="auth-page">
    <a href="/" class="auth-back">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
        Strona główna
    </a>

    <div id="msc-auth" class="auth-card">
        <div class="auth-logo">
            <div class="auth-logo-text">Acro<span>Clinic</span></div>
            <div class="auth-logo-sub">Panel zarządzania klubem</div>
        </div>

        <div class="msc-auth-banners" aria-live="polite">
            @if(session('error'))
                <div class="msc-banner msc-banner-error">
                    {{ session('error') }}
                </div>
            @endif
            @if(session('message'))
                <div class="msc-banner msc-banner-info">
                    {{ session('message') }}
                </div>
            @endif
        </div>

        <nav class="auth-tabs" role="tablist">
            <button class="msc-auth-tab active" data-tab="login" role="tab" aria-selected="true">Logowanie</button>
            <button class="msc-auth-tab" data-tab="register" role="tab" aria-selected="false">Rejestracja</button>
            <button class="msc-auth-tab" data-tab="reset" role="tab" aria-selected="false">Reset</button>
        </nav>

        <div class="msc-auth-panels">
            <!-- LOGIN -->
            <section id="msc-tab-login" class="msc-auth-panel" role="tabpanel">
                <header class="msc-panel-head">
                    <div class="msc-ph-icon">🔐</div>
                    <div class="msc-ph-text">
                        <h2 class="msc-ph-title">Logowanie</h2>
                        <p class="msc-ph-sub">Zaloguj się do panelu klubu.</p>
                    </div>
                </header>
                <form id="msc-login-form" autocomplete="off" class="msc-form" novalidate>
                    <div class="msc-field">
                        <label for="msc-login-email">E-mail</label>
                        <input id="msc-login-email" type="email" inputmode="email" autocomplete="username" required placeholder="jan@example.com">
                    </div>
                    <div class="msc-field msc-field-pass">
                        <label for="msc-login-pass">Hasło</label>
                        <div class="msc-pass-wrap">
                            <input id="msc-login-pass" type="password" autocomplete="current-password" required placeholder="Twoje hasło">
                            <button type="button" class="msc-pass-toggle" data-target="msc-login-pass" aria-label="Pokaż hasło"><span class="msc-pass-ico"></span></button>
                        </div>
                    </div>
                    <div class="msc-field msc-consent">
                        <label class="msc-consent-line">
                            <input type="checkbox" id="msc-login-consent" required>
                            <span>Akceptuję <a href="/regulamin" target="_blank">regulamin</a> i <a href="/polityka-prywatnosci" target="_blank">politykę prywatności</a></span>
                        </label>
                    </div>
                    <div class="msc-actions">
                        <button type="submit" class="msc-btn msc-btn-primary w-100" data-action="login">Zaloguj się</button>
                        <div class="msc-alt-links">
                            <a href="#" data-switch="register">Nie masz konta?</a> · <a href="#" data-switch="reset">Zapomniałeś hasła?</a>
                        </div>
                    </div>
                    <div id="msc-login-status" class="msc-feedback" aria-live="polite"></div>
                </form>
            </section>

            <!-- REGISTER -->
            <section id="msc-tab-register" class="msc-auth-panel hidden" role="tabpanel">
                <header class="msc-panel-head">
                    <div class="msc-ph-icon">🆕</div>
                    <div class="msc-ph-text">
                        <h2 class="msc-ph-title">Rejestracja</h2>
                        <p class="msc-ph-sub">Utwórz konto aby korzystać z panelu.</p>
                    </div>
                </header>
                <form id="msc-reg-form" autocomplete="off" class="msc-form" novalidate>
                    <div class="msc-grid-2">
                        <div class="msc-field" style="grid-column: 1 / -1;">
                            <label for="msc-reg-email">E-mail</label>
                            <input id="msc-reg-email" type="email" required placeholder="jan@example.com" autocomplete="email">
                        </div>
                        <div class="msc-field msc-field-pass">
                            <label for="msc-reg-pass">Hasło <small>(min 6)</small></label>
                            <div class="msc-pass-wrap">
                                <input id="msc-reg-pass" type="password" minlength="6" required placeholder="Hasło" autocomplete="new-password">
                                <button type="button" class="msc-pass-toggle" data-target="msc-reg-pass" aria-label="Pokaż hasło"><span class="msc-pass-ico"></span></button>
                            </div>
                        </div>
                        <div class="msc-field msc-field-pass">
                            <label for="msc-reg-pass-confirm">Powtórz hasło</label>
                            <div class="msc-pass-wrap">
                                <input id="msc-reg-pass-confirm" type="password" minlength="6" required placeholder="Powtórz" autocomplete="new-password">
                                <button type="button" class="msc-pass-toggle" data-target="msc-reg-pass-confirm" aria-label="Pokaż hasło"><span class="msc-pass-ico"></span></button>
                            </div>
                        </div>
                        <div class="msc-field">
                            <label for="msc-reg-first">Imię</label>
                            <input id="msc-reg-first" type="text" required placeholder="Jan">
                        </div>
                        <div class="msc-field">
                            <label for="msc-reg-last">Nazwisko</label>
                            <input id="msc-reg-last" type="text" required placeholder="Kowalski">
                        </div>
                        <div class="msc-field" style="grid-column: 1 / -1;">
                            <div id="msc-pass-strength" class="msc-pass-strength" data-score="0">
                                <div class="msc-ps-bar"><span></span></div>
                                <div class="msc-ps-label">Siła hasła: —</div>
                            </div>
                        </div>
                    </div>
                    <div class="msc-field msc-consent">
                        <label class="msc-consent-line">
                            <input type="checkbox" id="msc-reg-consent" required>
                            <span>Akceptuję <a href="/regulamin" target="_blank">regulamin</a> i <a href="/polityka-prywatnosci" target="_blank">politykę prywatności</a></span>
                        </label>
                    </div>
                    <div class="msc-actions">
                        <button type="submit" class="msc-btn msc-btn-primary w-100" data-action="register">Zarejestruj się</button>
                        <div class="msc-alt-links"><a href="#" data-switch="login">Masz konto? Zaloguj się</a></div>
                    </div>
                    <div id="msc-reg-status" class="msc-feedback" aria-live="polite"></div>
                </form>
            </section>

            <!-- RESET -->
            <section id="msc-tab-reset" class="msc-auth-panel hidden" role="tabpanel">
                <header class="msc-panel-head">
                    <div class="msc-ph-icon">♻️</div>
                    <div class="msc-ph-text">
                        <h2 class="msc-ph-title">Reset hasła</h2>
                        <p class="msc-ph-sub">Wyślemy link do ustawienia nowego hasła.</p>
                    </div>
                </header>
                <form id="msc-reset-form" autocomplete="off" class="msc-form" novalidate>
                    <div class="msc-panel-intro">
                        <p>Podaj adres e-mail użyty przy rejestracji.</p>
                    </div>
                    <div class="msc-field">
                        <label for="msc-reset-email">E-mail</label>
                        <input id="msc-reset-email" type="email" required placeholder="jan@example.com" autocomplete="email">
                    </div>
                    <div class="msc-actions">
                        <button type="submit" class="msc-btn msc-btn-primary w-100" data-action="reset">Wyślij link</button>
                        <div class="msc-alt-links"><a href="#" data-switch="login">Powrót do logowania</a></div>
                    </div>
                    <div id="msc-reset-status" class="msc-feedback" aria-live="polite"></div>
                </form>
            </section>
        </div>

        <footer class="auth-footer">
            <p class="auth-footer-links">
                <a href="/regulamin" target="_blank">Regulamin</a>
                &nbsp;·&nbsp;
                <a href="/polityka-prywatnosci" target="_blank">Polityka Prywatności</a>
            </p>
            <p class="auth-footer-copy">© 2026 AcroClinic · <a href="https://wb-incode.pl" target="_blank">Wb-incode</a></p>
        </footer>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.MSC_AUTH = {
        csrf: '{{ csrf_token() }}',
        defaultTab: 'login',
        regRoot: '/api/',
        branding: { title: "AcroClinic", tagline: "Panel zarządzania klubem" },
        i18n: {
            register: "Rejestracja",
            login: "Logowanie",
            email: "E-mail",
            first: "Imię",
            last: "Nazwisko",
            password: "Hasło",
            submit: "Wyślij",
            haveAcc: "Masz już konto? Zaloguj się.",
            noAcc: "Nie masz konta? Zarejestruj się.",
            okReg: "Rejestracja przyjęta. Poczekaj na akceptację.",
            okLogin: "Zalogowano. Przekierowuję…",
            fillAll: "Wypełnij wszystkie pola.",
            badCreds: "Nieprawidłowy e-mail lub hasło.",
            pending: "Twoje konto oczekuje na akceptację.",
            forbidden: "Brak uprawnień.",
            badEmail: "Nieprawidłowy e-mail.",
            weakPass: "Hasło za krótkie (min 6).",
            passMismatch: "Hasła nie są identyczne.",
            needConsent: "Wymagana akceptacja regulaminu.",
        }
    };
</script>
<script src="{{ asset('assets/auth-new.js') }}"></script>
@endpush
