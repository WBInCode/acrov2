<?php $__env->startSection('content'); ?>
<div id="msc-auth" class="msc-auth-shell msc-theme msc-auth-refine msc-auth-visual msc-auth-fit" style="position: relative;">
    <a href="/" style="position: absolute; top: 20px; left: 20px; color: #888; text-decoration: none; font-size: 0.9rem; z-index: 1000; font-weight: 600; display: flex; align-items: center; gap: 8px;">
        <span style="font-size: 1.2rem;">&larr;</span> Powrót do strony głównej
    </a>
    <div class="msc-auth-hero">
        <div class="msc-auth-hero-inner">
            <h1 class="msc-auth-hero-title">Panel Klubu</h1>
            <p class="msc-auth-hero-tag">Zarządzaj treningami, grupami i obecnościami – szybciej i czytelniej.
            </p>
        </div>
    </div>
    <div class="msc-auth-main">
        <div class="msc-auth-header">
            <h1 class="msc-auth-context">Dostęp do konta</h1>
        </div>
        <div class="msc-auth-banners" aria-live="polite">
            <!-- dynamic success / warning banners inserted here -->
            <?php if(session('error')): ?>
                <div class="msc-banner msc-banner-error" style="background: rgba(248,113,113,0.1); border: 1px solid rgba(248,113,113,0.3); padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; color: #f87171;">
                    <strong>⚠️</strong> <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>
            <?php if(session('message')): ?>
                <div class="msc-banner msc-banner-info" style="background: rgba(212,175,55,0.1); border: 1px solid rgba(212,175,55,0.3); padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; color: #D4AF37;">
                    <strong>ℹ️</strong> <?php echo e(session('message')); ?>

                </div>
            <?php endif; ?>
        </div>

        <nav class="msc-auth-tabs" role="tablist" aria-label="Formularze uwierzytelniania">
            <button class="msc-auth-tab" data-tab="login" role="tab" aria-selected="true"
                aria-controls="msc-tab-login">Logowanie</button>
            <button class="msc-auth-tab" data-tab="register" role="tab" aria-selected="false"
                aria-controls="msc-tab-register">Rejestracja</button>
            <button class="msc-auth-tab" data-tab="reset" role="tab" aria-selected="false"
                aria-controls="msc-tab-reset">Reset</button>
        </nav>
        <div class="msc-auth-panels">
            <!-- LOGIN -->
            <section id="msc-tab-login" class="msc-auth-panel" role="tabpanel"
                aria-labelledby="msc-tab-btn-login">
                <header class="msc-panel-head">
                    <div class="msc-ph-icon" aria-hidden="true">🔐</div>
                    <div class="msc-ph-text">
                        <h2 class="msc-ph-title">Logowanie</h2>
                        <p class="msc-ph-sub">Uzyskaj dostęp do swojego konta i panelu klubu.</p>
                    </div>
                </header>
                <form id="msc-login-form" autocomplete="off" class="msc-form" novalidate>
                    <div class="msc-field">
                        <label for="msc-login-email">E-mail</label>
                        <input id="msc-login-email" type="email" inputmode="email" autocomplete="username"
                            required placeholder="name@example.com">
                    </div>
                    <div class="msc-field msc-field-pass">
                        <label for="msc-login-pass">Hasło</label>
                        <div class="msc-pass-wrap"><input id="msc-login-pass" type="password"
                                autocomplete="current-password" required placeholder="Twoje hasło"><button
                                type="button" class="msc-pass-toggle" data-target="msc-login-pass"
                                aria-label="Pokaż hasło" aria-pressed="false"><span class="msc-pass-ico"
                                    aria-hidden="true"></span></button></div>
                    </div>
                    <div class="msc-field msc-consent">
                        <label class="msc-consent-line"><input type="checkbox" id="msc-login-consent" required>
                            <span>Akceptuję <a href="/regulamin" target="_blank" rel="noopener">regulamin</a> i
                                <a href="/polityka-prywatnosci" target="_blank" rel="noopener">politykę
                                    prywatności</a>.</span></label>
                    </div>
                    <div class="msc-actions">
                        <button type="submit" class="msc-btn msc-btn-primary w-100" data-action="login">Zaloguj
                            się</button>
                        <div class="msc-alt-links"><a href="#" data-switch="register">Nie masz konta?</a> · <a
                                href="#" data-switch="reset">Nie pamiętasz hasła?</a></div>
                    </div>
                    <div id="msc-login-status" class="msc-feedback" aria-live="polite"></div>
                </form>
            </section>
            <!-- REGISTER -->
            <section id="msc-tab-register" class="msc-auth-panel hidden" role="tabpanel"
                aria-labelledby="msc-tab-btn-register">
                <header class="msc-panel-head">
                    <div class="msc-ph-icon" aria-hidden="true">🆕</div>
                    <div class="msc-ph-text">
                        <h2 class="msc-ph-title">Rejestracja</h2>
                        <p class="msc-ph-sub">Utwórz konto aby zapisywać się na zajęcia i śledzić obecności.</p>
                    </div>
                </header>
                <form id="msc-reg-form" autocomplete="off" class="msc-form" novalidate>
                    <div class="msc-grid-2">
                        <div class="msc-field" style="grid-column: 1 / -1;">
                            <label for="msc-reg-email">E-mail</label>
                            <input id="msc-reg-email" type="email" inputmode="email" required
                                placeholder="name@example.com" autocomplete="email">
                        </div>
                        <div class="msc-field msc-field-pass">
                            <label for="msc-reg-pass">Hasło <small>(min 6)</small></label>
                            <div class="msc-pass-wrap"><input id="msc-reg-pass" type="password" minlength="6"
                                    required placeholder="Hasło" autocomplete="new-password"><button
                                    type="button" class="msc-pass-toggle" data-target="msc-reg-pass"
                                    aria-label="Pokaż hasło" aria-pressed="false"><span class="msc-pass-ico"
                                        aria-hidden="true"></span></button></div>
                        </div>
                        <div class="msc-field msc-field-pass">
                            <label for="msc-reg-pass-confirm">Powtórz hasło</label>
                            <div class="msc-pass-wrap"><input id="msc-reg-pass-confirm" type="password" minlength="6"
                                    required placeholder="Powtórz hasło" autocomplete="new-password"><button
                                    type="button" class="msc-pass-toggle" data-target="msc-reg-pass-confirm"
                                    aria-label="Pokaż hasło" aria-pressed="false"><span class="msc-pass-ico"
                                        aria-hidden="true"></span></button></div>
                        </div>
                        <div class="msc-field">
                            <label for="msc-reg-first">Imię</label>
                            <input id="msc-reg-first" type="text" required placeholder="Jan">
                        </div>
                        <div class="msc-field">
                            <label for="msc-reg-last">Nazwisko</label>
                            <input id="msc-reg-last" type="text" required placeholder="Kowalski">
                        </div>
                        <div class="msc-field msc-field-strength" aria-live="polite" style="grid-column: 1 / -1;">
                            <div id="msc-pass-strength" class="msc-pass-strength" data-score="0">
                                <div class="msc-ps-bar"><span></span></div>
                                <div class="msc-ps-label">Siła hasła: -</div>
                            </div>
                        </div>
                    </div>
                    <div class="msc-field msc-consent">
                        <label class="msc-consent-line"><input type="checkbox" id="msc-reg-consent" required>
                            <span>Akceptuję <a href="/regulamin" target="_blank" rel="noopener">regulamin</a> i
                                <a href="/polityka-prywatnosci" target="_blank" rel="noopener">politykę
                                    prywatności</a>.</span></label>
                    </div>
                    <div class="msc-actions">
                        <button type="submit" class="msc-btn msc-btn-primary w-100"
                            data-action="register">Zarejestruj się</button>
                        <div class="msc-alt-links"><a href="#" data-switch="login">Masz konto? Zaloguj się</a>
                        </div>
                    </div>
                    <div id="msc-reg-status" class="msc-feedback" aria-live="polite"></div>
                </form>
            </section>
            <!-- RESET -->
            <section id="msc-tab-reset" class="msc-auth-panel hidden" role="tabpanel"
                aria-labelledby="msc-tab-btn-reset">
                <header class="msc-panel-head">
                    <div class="msc-ph-icon" aria-hidden="true">♻️</div>
                    <div class="msc-ph-text">
                        <h2 class="msc-ph-title">Reset hasła</h2>
                        <p class="msc-ph-sub">Wyślemy link jeśli adres istnieje w systemie.</p>
                    </div>
                </header>
                <form id="msc-reset-form" autocomplete="off" class="msc-form" novalidate>
                    <div class="msc-panel-intro">
                        <p>Podaj adres e-mail użyty przy rejestracji.</p>
                        <p>Jeśli konto istnieje – wyślemy link do ustawienia nowego hasła.</p>
                    </div>
                    <div class="msc-field">
                        <label for="msc-reset-email">E-mail</label>
                        <input id="msc-reset-email" type="email" required placeholder="name@example.com"
                            autocomplete="email">
                    </div>
                    <div class="msc-actions">
                        <button type="submit" class="msc-btn msc-btn-primary w-100" data-action="reset">Wyślij
                            link resetu</button>
                        <div class="msc-alt-links"><a href="#" data-switch="login">Powrót do logowania</a></div>
                    </div>
                    <div id="msc-reset-status" class="msc-feedback" aria-live="polite"></div>
                </form>
            </section>
        </div>
        
        <!-- Legal Footer -->
        <footer style="margin-top: 40px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.05); text-align: center; color: #666; font-size: 0.85rem;">
            <p style="margin: 0;">
                <a href="/regulamin" target="_blank" style="color: #f59e0b; text-decoration: none;">Regulamin</a> 
                <span style="margin: 0 8px;">|</span> 
                <a href="/polityka-prywatnosci" target="_blank" style="color: #f59e0b; text-decoration: none;">Polityka Prywatności</a>
            </p>
            <p style="margin: 10px 0 0; color: #555; font-size: 0.8rem;">© 2026 MenageSC - System zarządzania klubem sportowym</p>
        </footer>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    window.MSC_AUTH = {
        csrf: '<?php echo e(csrf_token()); ?>',
        defaultTab: 'login',
        branding: { title: "Acro Dziennik", tagline: "Panel zarządzania", logo: "" },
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
            okLogin: "Zalogowano. Trwa odświeżanie…",
            fillAll: "Wypełnij wszystkie pola.",
            badCreds: "Nieprawidłowy e-mail lub hasło.",
            pending: "Twoje konto oczekuje na akceptację.",
            forbidden: 'Brak uprawnień.',
            badEmail: "Nieprawidłowy e-mail.",
            weakPass: "Hasło za krótkie (min 6).",
            welcomeBanner: '<strong>Witamy!</strong> Zaloguj się aby zarządzać treningami i obecnościami.',
        }
    };
</script>
<script src="<?php echo e(asset('assets/auth.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\dev\acro\Acroclinic-pl\resources\views/auth.blade.php ENDPATH**/ ?>