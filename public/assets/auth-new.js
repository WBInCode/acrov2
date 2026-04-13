/* ===========================================
   AUTH-NEW — Clean auth logic (no visual junk)
   =========================================== */
(function () {
  const Cfg  = window.MSC_AUTH || {};
  const base = (Cfg.regRoot || '').replace(/\/?$/, '/');
  const EP   = {
    register: base + 'register',
    login:    base + 'login',
    reset:    base + 'password/forgot',
    validate: base + 'password/validate',
    complete: base + 'password/complete'
  };
  const emailRe = /^[^@\s]+@[^@\s]+\.[^@\s]+$/;
  const $  = (q, c = document) => c.querySelector(q);
  const $$ = (q, c = document) => Array.from(c.querySelectorAll(q));

  /* ---- helpers ---- */
  function fb(el, msg, type) {
    if (!el) return;
    el.textContent = msg || '';
    el.className = 'msc-feedback' + (type ? ' msc-' + type : '');
  }

  async function post(url, body) {
    const h = { 'Content-Type': 'application/json', Accept: 'application/json' };
    if (Cfg.csrf) h['X-CSRF-TOKEN'] = Cfg.csrf;
    const res = await fetch(url, { method: 'POST', headers: h, credentials: 'same-origin', body: JSON.stringify(body) });
    let j = null;
    try { j = await res.json(); } catch {}
    if (!res.ok) {
      let m = (j && j.message) || res.statusText || 'Error';
      if (res.status === 401) m = Cfg.i18n?.badCreds  || 'Nieprawidłowy e-mail lub hasło.';
      if (res.status === 403 && /pending/i.test(m)) m = Cfg.i18n?.pending || 'Konto oczekuje na akceptację.';
      throw new Error(m);
    }
    return j;
  }

  /* ---- Icons ---- */
  const ICO_EYE     = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12Z"/><circle cx="12" cy="12" r="3"/></svg>';
  const ICO_EYE_OFF = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.77 21.77 0 0 1 5.17-6.88"/><path d="M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a21.83 21.83 0 0 1-2.16 3.19M14.12 14.12a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

  /* ==== AuthUI ==== */
  class AuthUI {
    constructor(root) {
      this.root   = root;
      this.panels = {};
      this.tabs   = [];
    }

    mount() {
      this.collect();
      this.bindTabs();
      const qp = new URLSearchParams(location.search);
      if (qp.get('msc-reset') === '1' && qp.get('login') && qp.get('key')) {
        this.injectCompletePanel(qp.get('login'), qp.get('key'));
        this.activate('complete');
      } else {
        this.activate(Cfg.defaultTab === 'reset' ? 'reset' : 'login');
      }
      this.initForms();
      this.initPassToggles();
      this.initStrengthMeter();
      this.initCapsLock();
    }

    /* ---- tabs / panels ---- */
    collect() {
      this.tabs = $$('.msc-auth-tab', this.root);
      $$('.msc-auth-panel', this.root).forEach(p => {
        const id = p.id.replace('msc-tab-', '');
        this.panels[id] = p;
      });
    }

    bindTabs() {
      document.addEventListener('click', e => {
        const tab = e.target.closest('.msc-auth-tab');
        if (tab) { e.preventDefault(); this.activate(tab.dataset.tab); }
        const sw = e.target.closest('[data-switch]');
        if (sw) { e.preventDefault(); this.activate(sw.dataset.switch); }
      });
    }

    activate(name) {
      if (!this.panels[name]) return;
      Object.values(this.panels).forEach(p => p.classList.add('hidden'));
      this.tabs.forEach(t => {
        const on = t.dataset.tab === name;
        t.setAttribute('aria-selected', on);
        t.classList.toggle('active', on);
      });
      this.panels[name].classList.remove('hidden');
      const focus = { login: '#msc-login-email', register: '#msc-reg-email', reset: '#msc-reset-email' };
      if (focus[name]) $(focus[name])?.focus();
    }

    /* ---- password toggles ---- */
    initPassToggles() {
      function sync(btn, inp) {
        const ico  = btn.querySelector('.msc-pass-ico');
        const show = inp.type === 'text';
        if (ico) ico.innerHTML = show ? ICO_EYE_OFF : ICO_EYE;
        btn.setAttribute('aria-label', show ? 'Ukryj hasło' : 'Pokaż hasło');
      }
      document.querySelectorAll('.msc-pass-toggle').forEach(btn => {
        const inp = document.getElementById(btn.dataset.target);
        if (inp) sync(btn, inp);
      });
      document.addEventListener('click', e => {
        const btn = e.target.closest('.msc-pass-toggle');
        if (!btn) return;
        const inp = document.getElementById(btn.dataset.target);
        if (!inp) return;
        inp.type = inp.type === 'password' ? 'text' : 'password';
        sync(btn, inp);
      });
    }

    /* ---- strength meter ---- */
    initStrengthMeter() {
      const meter = $('#msc-pass-strength');
      const inp   = $('#msc-reg-pass');
      if (!meter || !inp) return;
      const bar   = meter.querySelector('.msc-ps-bar span');
      const label = meter.querySelector('.msc-ps-label');
      function score(p) {
        if (!p) return 0;
        let s = 0;
        if (p.length >= 6)  s++;
        if (p.length >= 10) s++;
        if (/[a-z]/.test(p) && /[A-Z]/.test(p)) s++;
        if (/\d/.test(p))   s++;
        if (/[^\w\s]/.test(p)) s++;
        return Math.min(4, s);
      }
      const names = ['Bardzo słabe', 'Słabe', 'Średnie', 'Dobre', 'Silne'];
      const scales = [0.14, 0.34, 0.60, 0.80, 1];
      function upd() {
        const sc = score(inp.value);
        meter.dataset.score = sc;
        if (bar) bar.style.transform = 'scaleX(' + scales[sc] + ')';
        if (label) label.textContent = 'Siła hasła: ' + (names[sc] || '—');
      }
      inp.addEventListener('input', upd);
      upd();
    }

    /* ---- CapsLock indicator ---- */
    initCapsLock() {
      function attach(el) {
        if (!el) return;
        const badge = document.createElement('span');
        badge.className = 'msc-caps-indicator';
        badge.textContent = 'CAPS';
        el.parentElement?.classList.add('msc-pass-has-indicator');
        el.parentElement?.appendChild(badge);
        function check(e) {
          badge.classList.toggle('on', !!e.getModifierState?.('CapsLock'));
        }
        el.addEventListener('keydown', check);
        el.addEventListener('keyup', check);
        el.addEventListener('focus', () => badge.classList.add('visible'));
        el.addEventListener('blur',  () => badge.classList.remove('visible'));
      }
      attach($('#msc-login-pass'));
      attach($('#msc-reg-pass'));
    }

    /* ---- forms ---- */
    initForms() {
      this.initLogin();
      this.initRegister();
      this.initReset();
      this.initComplete();
    }

    initLogin() {
      const f = $('#msc-login-form'); if (!f) return;
      const out = $('#msc-login-status');
      f.addEventListener('submit', e => {
        e.preventDefault(); fb(out, '');
        const email   = $('#msc-login-email')?.value.trim();
        const pass    = $('#msc-login-pass')?.value || '';
        const consent = $('#msc-login-consent')?.checked;
        if (!email || !pass) return fb(out, Cfg.i18n?.fillAll || 'Wypełnij wszystkie pola.', 'error');
        if (!consent) return fb(out, Cfg.i18n?.needConsent || 'Wymagana akceptacja regulaminu.', 'error');
        post(EP.login, { email, password: pass, consent: true }).then(r => {
          fb(out, Cfg.i18n?.okLogin || 'Zalogowano. Przekierowuję…', 'ok');
          setTimeout(() => {
            const url = r.redirect || (Cfg.redirect || '').trim();
            if (url) location.href = url; else location.reload();
          }, 650);
        }).catch(err => fb(out, err.message || 'Błąd logowania', 'error'));
      });
    }

    initRegister() {
      const f = $('#msc-reg-form'); if (!f) return;
      const out = $('#msc-reg-status');
      f.addEventListener('submit', e => {
        e.preventDefault(); fb(out, '');
        const email   = $('#msc-reg-email')?.value.trim();
        const pass    = $('#msc-reg-pass')?.value || '';
        const pass2   = $('#msc-reg-pass-confirm')?.value || '';
        const first   = $('#msc-reg-first')?.value.trim();
        const last    = $('#msc-reg-last')?.value.trim();
        const consent = $('#msc-reg-consent')?.checked;
        if (!email || !pass || !first || !last) return fb(out, Cfg.i18n?.fillAll || 'Wypełnij wszystkie pola.', 'error');
        if (!emailRe.test(email)) return fb(out, Cfg.i18n?.badEmail || 'Nieprawidłowy e-mail.', 'error');
        if (pass.length < 6) return fb(out, Cfg.i18n?.weakPass || 'Hasło za krótkie (min 6).', 'error');
        if (pass !== pass2) return fb(out, Cfg.i18n?.passMismatch || 'Hasła nie są identyczne.', 'error');
        if (!consent) return fb(out, Cfg.i18n?.needConsent || 'Wymagana akceptacja regulaminu.', 'error');
        post(EP.register, { email, first_name: first, last_name: last, password: pass, password_confirmation: pass2, consent: true }).then(() => {
          fb(out, Cfg.i18n?.okReg || 'Rejestracja przyjęta. Poczekaj na akceptację.', 'ok');
          f.reset();
          this.activate('login');
        }).catch(err => fb(out, err.message || 'Błąd rejestracji', 'error'));
      });
    }

    initReset() {
      const f = $('#msc-reset-form'); if (!f) return;
      const out = $('#msc-reset-status');
      f.addEventListener('submit', e => {
        e.preventDefault(); fb(out, '');
        const email = $('#msc-reset-email')?.value.trim();
        if (!email) return fb(out, 'Podaj e-mail.', 'error');
        post(EP.reset, { email }).then(r => {
          fb(out, r?.message || 'Jeśli adres istnieje – wysłano link.', 'ok');
          f.reset();
        }).catch(() => fb(out, 'Jeśli adres istnieje – wysłano link.', 'ok'));
      });
    }

    /* ---- password reset complete (from email link) ---- */
    injectCompletePanel(login, key) {
      if (this.panels['complete']) return;
      const wrap = document.createElement('section');
      wrap.className = 'msc-auth-panel hidden';
      wrap.id = 'msc-tab-complete';
      wrap.setAttribute('role', 'tabpanel');
      wrap.innerHTML = `
        <header class="msc-panel-head">
          <div class="msc-ph-icon">🔑</div>
          <div class="msc-ph-text">
            <h2 class="msc-ph-title">Nowe hasło</h2>
            <p class="msc-ph-sub">Ustaw nowe hasło do swojego konta.</p>
          </div>
        </header>
        <form id="msc-complete-form" class="msc-form" novalidate>
          <div class="msc-field msc-field-pass">
            <label for="msc-new-pass">Hasło <small>(min 6)</small></label>
            <div class="msc-pass-wrap">
              <input id="msc-new-pass" type="password" autocomplete="new-password" required minlength="6" placeholder="Nowe hasło">
              <button type="button" class="msc-pass-toggle" data-target="msc-new-pass" aria-label="Pokaż hasło"><span class="msc-pass-ico"></span></button>
            </div>
          </div>
          <div class="msc-field msc-field-pass">
            <label for="msc-new-pass2">Powtórz hasło</label>
            <div class="msc-pass-wrap">
              <input id="msc-new-pass2" type="password" autocomplete="new-password" required minlength="6" placeholder="Powtórz">
              <button type="button" class="msc-pass-toggle" data-target="msc-new-pass2" aria-label="Pokaż hasło"><span class="msc-pass-ico"></span></button>
            </div>
          </div>
          <div class="msc-actions">
            <button type="submit" class="msc-btn msc-btn-primary w-100">Zapisz hasło</button>
          </div>
          <div id="msc-complete-status" class="msc-feedback" aria-live="polite"></div>
        </form>`;
      this.root.querySelector('.msc-auth-panels')?.appendChild(wrap);
      this.panels['complete'] = wrap;
      this._pendingReset = { login, key };
    }

    initComplete() {
      if (!this.panels['complete'] || !this._pendingReset) return;
      const creds = this._pendingReset;
      const out = $('#msc-complete-status');
      post(EP.validate, { login: creds.login, key: creds.key })
        .then(r => { if (!r.success) fb(out, r.message, 'error'); })
        .catch(() => fb(out, 'Link nieważny lub wygasł.', 'error'));

      const f = $('#msc-complete-form'); if (!f) return;
      f.addEventListener('submit', e => {
        e.preventDefault(); fb(out, '');
        const p1 = $('#msc-new-pass')?.value || '';
        const p2 = $('#msc-new-pass2')?.value || '';
        if (p1.length < 6) return fb(out, Cfg.i18n?.weakPass || 'Hasło za krótkie (min 6).', 'error');
        if (p1 !== p2) return fb(out, Cfg.i18n?.passMismatch || 'Hasła nie są identyczne.', 'error');
        post(EP.complete, { login: creds.login, key: creds.key, password: p1 }).then(r => {
          if (r.success) {
            fb(out, 'Hasło zaktualizowane. Możesz się zalogować.', 'ok');
            f.reset();
            setTimeout(() => this.activate('login'), 900);
          } else fb(out, r.message || 'Błąd.', 'error');
        }).catch(err => fb(out, err.message || 'Błąd zapisu hasła.', 'error'));
      });
    }
  }

  /* ---- boot ---- */
  document.addEventListener('DOMContentLoaded', () => {
    const host = document.getElementById('msc-auth');
    if (!host) return;
    new AuthUI(host).mount();
  });
})();
