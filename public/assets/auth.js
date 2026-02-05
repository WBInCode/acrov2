(function () {
  // Removed global body/html background mutations to avoid affecting the theme.
  const Cfg = window.MSC_AUTH || {};
  const apiBase = (Cfg.regRoot || '').replace(/\/?$/, '/');
  const endpoints = {
    register: apiBase + 'register',
    login: apiBase + 'login',
    reset: apiBase + 'password/forgot',
    validate: apiBase + 'password/validate',
    complete: apiBase + 'password/complete'
  };
  const emailRe = /^[^@\s]+@[^@\s]+\.[^@\s]+$/;
  const $ = (q, c = document) => c.querySelector(q); const $$ = (q, c = document) => Array.from(c.querySelectorAll(q));

  function feedback(el, msg, type) { if (!el) return; el.textContent = msg || ''; el.className = 'msc-feedback' + (type ? (' msc-' + type) : ''); el.setAttribute('role', 'status'); el.setAttribute('aria-live', 'polite'); }
  async function post(url, body) {
    const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
    if (Cfg.csrf) headers['X-CSRF-TOKEN'] = Cfg.csrf;
    const res = await fetch(url, { method: 'POST', headers, credentials: 'same-origin', body: JSON.stringify(body) }); let j = null; try { j = await res.json(); } catch { } if (!res.ok) { let m = (j && j.message) || res.statusText || 'Error'; if (res.status === 401) m = Cfg.i18n?.badCreds || 'Nieprawidłowy e-mail lub hasło.'; if (res.status === 403 && /pending/i.test(m)) m = Cfg.i18n?.pending || 'Konto oczekuje na akceptację.'; throw new Error(m); } return j;
  }

  class AuthUI {
    constructor(root) { this.root = root; this.current = null; this.panels = {}; this.tabs = []; }
    mount() {
      this.collect(); this.bindTabs(); this.showLoading(); const qp = new URLSearchParams(window.location.search); if (qp.get('msc-reset') === '1' && qp.get('login') && qp.get('key')) { this.injectCompletePanel(qp.get('login'), qp.get('key')); this.activate('complete'); }
      else { const def = (Cfg.defaultTab === 'login' || Cfg.defaultTab === 'reset') ? Cfg.defaultTab : 'register'; this.activate(def); }
      this.insertInitialBanners(); this.initForms(); this.hideLoadingDelayed();
    }
    collect() { this.tabs = $$('.msc-auth-tab', this.root); $$('.msc-auth-panel', this.root).forEach(p => { const id = p.id.replace('msc-tab-', ''); this.panels[id] = p; }); }
    bindTabs() { document.addEventListener('click', e => { const tabBtn = e.target.closest('.msc-auth-tab'); if (tabBtn) { e.preventDefault(); this.activate(tabBtn.getAttribute('data-tab')); } const sw = e.target.closest('[data-switch]'); if (sw) { e.preventDefault(); this.activate(sw.getAttribute('data-switch')); } }); }
    animateTransition(next) { /* disabled fancy animations for stability */ this.current = next; }
    activate(name) {
      if (!this.panels[name]) return; // hide all
      Object.values(this.panels).forEach(p => p.classList.add('hidden'));
      this.tabs.forEach(t => { const on = t.getAttribute('data-tab') === name; t.setAttribute('aria-selected', on ? 'true' : 'false'); t.classList.toggle('active', on); });
      const next = this.panels[name]; next.classList.remove('hidden'); this.current = next;
      if (name === 'login') $('#msc-login-email')?.focus(); else if (name === 'register') $('#msc-reg-email')?.focus(); else if (name === 'reset') $('#msc-reset-email')?.focus();
    }
    initForms() { this.initRegister(); this.initLogin(); this.initReset(); this.initComplete(); }
    initPassToggles() {
      const ICON_EYE = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12Z"/><circle cx="12" cy="12" r="3"/></svg>';
      const ICON_EYE_OFF = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.77 21.77 0 0 1 5.17-6.88"/><path d="M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a21.83 21.83 0 0 1-2.16 3.19M14.12 14.12a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
      function sync(btn, inp) {
        const span = btn.querySelector('.msc-pass-ico'); const showing = inp.getAttribute('type') === 'text'; if (span) { span.innerHTML = showing ? ICON_EYE_OFF : ICON_EYE; }
        btn.setAttribute('aria-label', showing ? 'Ukryj hasło' : 'Pokaż hasło'); btn.title = showing ? 'Ukryj hasło' : 'Pokaż hasło';
      }
      document.querySelectorAll('.msc-pass-toggle').forEach(btn => { const id = btn.getAttribute('data-target'); const inp = document.getElementById(id); if (inp) sync(btn, inp); });
      document.addEventListener('click', e => { const btn = e.target.closest('.msc-pass-toggle'); if (!btn) return; const id = btn.getAttribute('data-target'); const inp = document.getElementById(id); if (!inp) return; const isPwd = inp.getAttribute('type') === 'password'; inp.setAttribute('type', isPwd ? 'text' : 'password'); btn.setAttribute('aria-pressed', isPwd ? 'true' : 'false'); sync(btn, inp); });
    }
    injectCompletePanel(login, key) {
      if (this.panels['complete']) return; const wrap = document.createElement('div'); wrap.className = 'msc-auth-panel hidden'; wrap.id = 'msc-tab-complete'; wrap.innerHTML = `<div class="msc-panel-intro">${Cfg.i18n?.resetSetNew || 'Ustaw nowe hasło'}</div>
      <form id="msc-complete-form" class="msc-auth-form" novalidate>
        <div><label>${Cfg.i18n?.password || 'Hasło'}<input type="password" id="msc-new-pass" autocomplete="new-password" required minlength="6"></label></div>
        <div><label>${Cfg.i18n?.passwordRepeat || 'Powtórz hasło'}<input type="password" id="msc-new-pass2" autocomplete="new-password" required minlength="6"></label></div>
        <div class="msc-feedback" id="msc-complete-status"></div>
        <div><button type="submit" class="msc-btn msc-btn-primary w-100">${Cfg.i18n?.savePassword || 'Zapisz hasło'}</button></div>
      </form>`;
      this.root.querySelector('.msc-auth-panels')?.appendChild(wrap); this.panels['complete'] = wrap;
      // Add a dynamic tab (visually hidden or inline?) We'll not add visible toggle to avoid confusion unless param present.
      const tab = document.createElement('button'); tab.type = 'button'; tab.className = 'msc-auth-tab'; tab.dataset.tab = 'complete'; tab.setAttribute('aria-selected', 'false'); tab.textContent = Cfg.i18n?.setPassword || 'Nowe hasło'; tab.style.display = 'none'; this.tabs.push(tab); this.root.querySelector('.msc-auth-tabs')?.appendChild(tab);
      // Store pending creds for validate
      this._pendingReset = { login, key };
    }
    initComplete() {
      if (!this.panels['complete']) return; const creds = this._pendingReset; if (!creds) return; const out = $('#msc-complete-status'); // validate first
      post(endpoints.validate, { login: creds.login, key: creds.key }).then(r => { if (!r.success) { feedback(out, r.message, 'error'); } else { feedback(out, Cfg.i18n?.enterNewPass || 'Podaj nowe hasło.', 'ok'); } }).catch(() => { feedback(out, 'Link nieważny lub wygasł.', 'error'); });
      const f = $('#msc-complete-form'); if (!f) return; f.addEventListener('submit', e => {
        e.preventDefault(); feedback(out, ''); const p1 = $('#msc-new-pass')?.value || ''; const p2 = $('#msc-new-pass2')?.value || ''; if (p1.length < 6) { feedback(out, Cfg.i18n?.weakPass || 'Hasło za krótkie (min 6).', 'error'); return; } if (p1 !== p2) { feedback(out, Cfg.i18n?.passMismatch || 'Hasła nie są identyczne.', 'error'); return; } post(endpoints.complete, { login: creds.login, key: creds.key, password: p1 }).then(r => {
          if (r.success) {
            feedback(out, Cfg.i18n?.passUpdated || 'Hasło zaktualizowane. Możesz się zalogować.', 'ok'); f.reset(); // Switch after short delay
            setTimeout(() => { this.activate('login'); $('#msc-login-email')?.focus(); }, 900);
          } else { feedback(out, r.message || 'Błąd.', 'error'); }
        }).catch(err => { feedback(out, err.message || 'Błąd zapisu hasła.', 'error'); });
      });
    }
    initRegister() { const f = $('#msc-reg-form'); if (!f) return; const out = $('#msc-reg-status'); f.addEventListener('submit', e => { e.preventDefault(); feedback(out, ''); const email = $('#msc-reg-email')?.value.trim(); const pass = $('#msc-reg-pass')?.value || ''; const passConfirm = $('#msc-reg-pass-confirm')?.value || ''; const first = $('#msc-reg-first')?.value.trim(); const last = $('#msc-reg-last')?.value.trim(); const consent = $('#msc-reg-consent')?.checked; if (!email || !pass || !first || !last) { feedback(out, Cfg.i18n?.fillAll || 'Wypełnij wszystkie pola.', 'error'); return; } if (!emailRe.test(email)) { feedback(out, Cfg.i18n?.badEmail || 'Nieprawidłowy e-mail.', 'error'); return; } if (pass.length < 6) { feedback(out, Cfg.i18n?.weakPass || 'Hasło za krótkie (min 6).', 'error'); return; } if (pass !== passConfirm) { feedback(out, Cfg.i18n?.passMismatch || 'Hasła nie są identyczne.', 'error'); return; } if (!consent) { feedback(out, Cfg.i18n?.needConsent || 'Wymagana akceptacja regulaminu i polityki prywatności.', 'error'); return; } post(endpoints.register, { email, first_name: first, last_name: last, password: pass, password_confirmation: passConfirm, consent: true }).then(() => { feedback(out, Cfg.i18n?.okReg || 'Rejestracja przyjęta. Poczekaj na akceptację.', 'ok'); f.reset(); this.activate('login'); }).catch(err => { feedback(out, err.message || 'Błąd rejestracji', 'error'); }); }); }
    initStrengthMeter() {
      const meter = $('#msc-pass-strength'); const inp = $('#msc-reg-pass'); if (!meter || !inp) return;
      const bar = meter.querySelector('.msc-ps-bar span'); const label = meter.querySelector('.msc-ps-label');
      function score(p) { if (!p) return 0; let s = 0; if (p.length >= 6) s++; if (p.length >= 10) s++; if (/[a-z]/.test(p) && /[A-Z]/.test(p)) s++; if (/\d/.test(p)) s++; if (/[^\w\s]/.test(p)) s++; return Math.min(4, s); }
      function describe(s) { switch (s) { case 0: return 'Bardzo słabe'; case 1: return 'Słabe'; case 2: return 'Średnie'; case 3: return 'Dobre'; case 4: return 'Silne'; default: return '-'; } }
      function update() {
        const sc = score(inp.value);
        meter.setAttribute('data-score', String(sc));
        // Use transform scale for smoother, conflict-free growth
        if (bar) {
          const scales = [0.14, 0.34, 0.60, 0.80, 1];
          bar.style.transform = 'scaleX(' + scales[sc] + ')';
          meter.style.setProperty('--msc-ps-scale', String(scales[sc]));
        }
        if (label) { label.textContent = 'Siła hasła: ' + describe(sc); label.setAttribute('aria-live', 'polite'); }
      }
      inp.addEventListener('input', update); update();
    }
    initLogin() { const f = $('#msc-login-form'); if (!f) return; const out = $('#msc-login-status'); f.addEventListener('submit', e => { e.preventDefault(); feedback(out, ''); const email = $('#msc-login-email')?.value.trim(); const pass = $('#msc-login-pass')?.value || ''; const consent = $('#msc-login-consent')?.checked; if (!email || !pass) { feedback(out, Cfg.i18n?.fillAll || 'Wypełnij wszystkie pola.', 'error'); return; } if (!consent) { feedback(out, Cfg.i18n?.needConsent || 'Wymagana akceptacja regulaminu i polityki prywatności.', 'error'); return; } post(endpoints.login, { email, password: pass, consent: true }).then((r) => { feedback(out, Cfg.i18n?.okLogin || 'Zalogowano. Trwa odświeżanie…', 'ok'); setTimeout(() => { const url = r.redirect || (Cfg.redirect || '').trim(); if (url) window.location.href = url; else window.location.reload(); }, 650); }).catch(err => { feedback(out, err.message || 'Błąd logowania', 'error'); }); }); }
    initReset() { const f = $('#msc-reset-form'); if (!f) return; const out = $('#msc-reset-status'); f.addEventListener('submit', e => { e.preventDefault(); feedback(out, ''); const email = $('#msc-reset-email')?.value.trim(); if (!email) { feedback(out, 'Podaj e-mail.', 'error'); return; } post(endpoints.reset, { email }).then(r => { feedback(out, (r && r.message) || 'Jeśli adres istnieje – wysłano link.', 'ok'); f.reset(); }).catch(() => { feedback(out, 'Jeśli adres istnieje – wysłano link.', 'ok'); }); }); }
    showLoading() { const ov = $('.msc-auth-loading', this.root); if (ov) ov.hidden = false; }
    hideLoadingDelayed() { setTimeout(() => { const ov = $('.msc-auth-loading', this.root); if (ov) ov.classList.add('msc-fade-out-fast'); setTimeout(() => { if (ov) ov.remove(); }, 450); }, 320); }
    insertInitialBanners() { const wrap = $('.msc-auth-banners', this.root); if (!wrap) return; const banners = []; if (Cfg.i18n?.welcomeBanner) { banners.push({ type: 'info', html: Cfg.i18n.welcomeBanner }); } if (Cfg.i18n?.maintenance) { banners.push({ type: 'warn', html: Cfg.i18n.maintenance }); } banners.forEach(b => { const el = document.createElement('div'); el.className = 'msc-auth-banner' + (b.type ? (' ' + b.type) : ''); el.innerHTML = b.html; wrap.appendChild(el); }); }
  }

  function init() { const host = document.getElementById('msc-auth'); if (!host) return; if (!document.body.classList.contains('msc-auth-enhanced')) document.body.classList.add('msc-auth-enhanced'); const ui = new AuthUI(host); ui.mount(); ui.initPassToggles(); ui.initStrengthMeter(); }
  // Ensure gold aesthetic by default unless classes already provided
  document.addEventListener('DOMContentLoaded', () => {
    const host = document.getElementById('msc-auth'); if (!host) return;
    const hasTheme = host.className.includes('msc-auth-theme-gold') || host.className.includes('msc-auth-theme-emerald');
    if (!hasTheme) { host.classList.add('msc-auth-theme-gold', 'msc-auth-fx-matte'); }
  });
  // Dynamic branding replacement (title/tagline/logo)
  document.addEventListener('DOMContentLoaded', () => {
    const b = Cfg.branding || {}; const hero = document.querySelector('.msc-auth-hero-inner'); if (hero) {
      if (b.logo) { const img = document.createElement('img'); img.src = b.logo; img.alt = b.title || 'Logo'; img.className = 'msc-auth-logo'; hero.prepend(img); }
      if (b.title) { const h = hero.querySelector('.msc-auth-hero-title'); if (h) h.textContent = b.title; }
      if (b.tagline) { const t = hero.querySelector('.msc-auth-hero-tag'); if (t) t.textContent = b.tagline; }
    }
    // CapsLock indicator
    function attachCaps(el) { if (!el) return; const badge = document.createElement('span'); badge.className = 'msc-caps-indicator'; badge.textContent = 'CAPS'; badge.setAttribute('aria-hidden', 'true'); el.parentElement?.classList.add('msc-pass-has-indicator'); el.parentElement?.appendChild(badge); function upd(e) { const caps = e.getModifierState && e.getModifierState('CapsLock'); badge.classList.toggle('on', !!caps); } el.addEventListener('keydown', upd); el.addEventListener('keyup', upd); el.addEventListener('focus', () => badge.classList.add('visible')); el.addEventListener('blur', () => badge.classList.remove('visible')); }
    attachCaps(document.getElementById('msc-login-pass'));
    attachCaps(document.getElementById('msc-reg-pass'));
  });
  document.addEventListener('DOMContentLoaded', init);

  // Lightning background effect (optional)
  document.addEventListener('DOMContentLoaded', () => {
    if (!Cfg.enableLightning) return; // feature gated
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    function spawnLightning() {
      if (document.querySelector('canvas.msc-bg-lightning')) return;
      const cv = document.createElement('canvas'); cv.className = 'msc-bg-lightning'; cv.setAttribute('aria-hidden', 'true');
      Object.assign(cv.style, { position: 'fixed', inset: '0', zIndex: '-1', width: '100%', height: '100%', pointerEvents: 'none' });
      document.body.appendChild(cv);
      const ctx = cv.getContext('2d');
      function resize() { cv.width = window.innerWidth * devicePixelRatio; cv.height = window.innerHeight * devicePixelRatio; ctx.scale(devicePixelRatio, devicePixelRatio); }
      resize(); window.addEventListener('resize', resize);
      // lightning bolts store
      const bolts = [];
      function spawnBolt() {
        const startX = Math.random() * window.innerWidth * 0.8 + window.innerWidth * 0.1;
        const segments = 8 + Math.floor(Math.random() * 6);
        const points = [{ x: startX, y: 0 }];
        let prevX = startX; let y = 0;
        for (let i = 1; i <= segments; i++) { y += (window.innerHeight / segments) * (0.85 + Math.random() * 0.3); const dev = (Math.random() - .5) * 120; const x = prevX + dev; points.push({ x, y }); prevX = x; }
        bolts.push({ points, life: 0, max: 520 + Math.random() * 360, branch: Math.random() < 0.65 });
      }
      let lastSpawn = 0;
      function drawBolt(b) {
        ctx.beginPath(); ctx.lineWidth = 2.4; ctx.lineJoin = 'round'; ctx.lineCap = 'round';
        const p = b.points; ctx.moveTo(p[0].x, p[0].y);
        for (let i = 1; i < p.length; i++) { const midX = (p[i - 1].x + p[i].x) / 2; const midY = (p[i - 1].y + p[i].y) / 2; ctx.quadraticCurveTo(p[i - 1].x, p[i - 1].y, midX, midY); }
        const fade = (1 - b.life / b.max);
        ctx.strokeStyle = 'rgba(180,220,255,' + fade + ')'; ctx.shadowBlur = 24; ctx.shadowColor = 'rgba(170,215,255,0.95)'; ctx.stroke();
        // occasional branch
        if (b.branch && b.life < b.max * 0.5 && Math.random() < 0.35) { const base = p[Math.floor(Math.random() * (p.length - 2)) + 1]; ctx.beginPath(); ctx.moveTo(base.x, base.y); const bx = base.x + (Math.random() - .5) * 210; const by = base.y + 150 + Math.random() * 160; ctx.lineTo(bx, by); ctx.lineWidth = 1.6; ctx.strokeStyle = 'rgba(200,240,255,' + fade + ')'; ctx.shadowBlur = 14; ctx.shadowColor = 'rgba(195,240,255,0.9)'; ctx.stroke(); }
      }
      function loop(ts) {
        ctx.clearRect(0, 0, cv.width, cv.height);
        // subtle background flash on active bolts
        let glow = 0; for (const b of bolts) { const phase = 1 - b.life / b.max; if (phase > 0.6) glow += (phase - 0.6) * 1.3; }
        if (glow > 0) { ctx.fillStyle = 'rgba(80,120,170,' + Math.min(.45, glow) + ')'; ctx.fillRect(0, 0, cv.width / devicePixelRatio, cv.height / devicePixelRatio); if (glow > .4) { ctx.fillStyle = 'rgba(255,255,255,' + Math.min(.08, glow - 0.4) + ')'; ctx.fillRect(0, 0, cv.width / devicePixelRatio, cv.height / devicePixelRatio); } }
        for (let i = bolts.length - 1; i >= 0; i--) { const b = bolts[i]; drawBolt(b); b.life += 16; if (b.life >= b.max) bolts.splice(i, 1); }
        if (ts - lastSpawn > 1100 + Math.random() * 900) { spawnBolt(); lastSpawn = ts; }
        requestAnimationFrame(loop);
      }
      requestAnimationFrame(loop);
    }
    spawnLightning();
    // Fallback particle glow if canvas unsupported
    if (!('HTMLCanvasElement' in window)) {
      if (!document.querySelector('.msc-fallback-glow')) {
        const fg = document.createElement('div'); fg.className = 'msc-fallback-glow';
        fg.style.cssText = 'position:fixed;inset:0;z-index:-2;background:radial-gradient(circle at 30% 40%,rgba(80,120,200,.15),transparent 60%),radial-gradient(circle at 70% 70%,rgba(80,120,200,.12),transparent 65%);pointer-events:none;mix-blend-mode:screen;animation:mscGlowAlt 12s ease-in-out infinite alternate;';
        document.body.appendChild(fg);
        const st = document.createElement('style'); st.textContent = '@keyframes mscGlowAlt{0%{filter:blur(40px) brightness(1);}100%{filter:blur(60px) brightness(1.3);}}'; document.head.appendChild(st);
      }
    }
  });

  // Background net (gold) for auth shell (register/login/reset)
  function startNet() {
    try {
      const host = document.getElementById('msc-auth');
      if (!host) return;
      // Skip only if lightning effect is enabled to avoid layering; allow animation even with reduced motion on this short-lived auth screen
      if ((window.MSC_AUTH && window.MSC_AUTH.enableLightning) || document.querySelector('canvas.msc-bg-lightning')) return;
      // Prefer shared module if present
      if (window.MSC_BG_NET) { window.MSC_BG_NET.start({ id: 'msc-bg-net', tone: 'gold', density: 0.08, speed: 0.35, opacity: 0.22, force: true }); return; }

      // Create container once on body (fixed viewport layer like example)
      let root = document.getElementById('msc-bg-net');
      if (!root) { root = document.createElement('div'); root.id = 'msc-bg-net'; root.className = 'msc-bg-net'; document.body.appendChild(root); }
      try { document.body.classList.add('msc-has-net'); } catch (_e) { }
      // Force animation class even with reduced motion for this dedicated auth page context
      if (!root.classList.contains('msc-animate-force')) root.classList.add('msc-animate-force');
      if (root.dataset._inited) return; root.dataset._inited = '1';
      const cvs = document.createElement('canvas'); const ctx = cvs.getContext('2d', { alpha: true }); root.appendChild(cvs);
      let W = 1, H = 1, DPR = 1; let NODES = []; let LINK_DIST = 0; let NODE_SIZE = 0;
      const density = 0.08, speed = 0.35, baseOpacity = 0.22; const COL = { node: '#D4AF37', line: 'rgba(212,175,55,0.45)', glow: '#D4AF37', core: '#F2D16B' };
      function rnd(a, b) { return a + Math.random() * (b - a); }
      function spawn() { const ang = Math.random() * Math.PI * 2; const s = speed * rnd(0.5, 1.5); return { x: Math.random() * W, y: Math.random() * H, vx: Math.cos(ang) * s, vy: Math.sin(ang) * s, r: Math.random() * Math.PI, rv: rnd(-0.002, 0.002), a: rnd(0.5, 1), av: rnd(-0.005, 0.005) }; }
      function resize() {
        // Full page height (viewport or scroll height), fixed to viewport
        W = window.innerWidth;
        H = window.innerHeight;
        DPR = Math.min(2, window.devicePixelRatio || 1);
        cvs.width = (W * DPR) | 0; cvs.height = (H * DPR) | 0;
        cvs.style.width = W + 'px'; cvs.style.height = H + 'px';
        root.style.width = W + 'px'; root.style.height = H + 'px';
        LINK_DIST = Math.max(80, Math.min(180, Math.sqrt(W * H) * 0.08));
        NODE_SIZE = Math.max(1, Math.min(2.2, Math.sqrt(W * H) / 1200));
        const target = Math.max(30, (W * H / 10000) * density) | 0;
        if (NODES.length > target) NODES.length = target; else while (NODES.length < target) NODES.push(spawn());
      }
      function tick() {
        ctx.clearRect(0, 0, cvs.width, cvs.height); ctx.save(); ctx.scale(DPR, DPR);
        for (let i = 0; i < NODES.length; i++) { const a = NODES[i]; a.x += a.vx; a.y += a.vy; a.r += a.rv; a.a += a.av; if (a.a < 0.4 || a.a > 1) a.av *= -1; if (a.x < -20) a.x = W + 20; if (a.x > W + 20) a.x = -20; if (a.y < -20) a.y = H + 20; if (a.y > H + 20) a.y = -20; }
        ctx.lineWidth = 1; for (let i = 0; i < NODES.length; i++) { const a = NODES[i]; let links = 0; for (let j = i + 1; j < NODES.length && links < 4; j++) { const b = NODES[j]; const dx = a.x - b.x, dy = a.y - b.y; const d = Math.hypot(dx, dy); if (d < LINK_DIST) { const alpha = baseOpacity * (1 - d / LINK_DIST) * 0.9; ctx.strokeStyle = COL.line; ctx.globalAlpha = alpha; ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(b.x, b.y); ctx.stroke(); links++; } } }
        for (let i = 0; i < NODES.length; i++) { const n = NODES[i]; const s = NODE_SIZE * 3 * (0.8 + (i % 7) / 35); ctx.save(); ctx.translate(n.x, n.y); ctx.rotate(n.r); ctx.globalAlpha = Math.min(1, baseOpacity * 1.6 * n.a); ctx.shadowBlur = 12; ctx.shadowColor = COL.glow; ctx.fillStyle = COL.node; ctx.fillRect(-s / 2, -s / 2, s, s); ctx.globalAlpha = Math.min(1, baseOpacity * 2 * n.a); ctx.shadowBlur = 0; ctx.fillStyle = COL.core; ctx.fillRect(-s * 0.3, -s * 0.3, s * 0.6, s * 0.6); ctx.restore(); }
        ctx.restore(); requestAnimationFrame(tick);
      }
      window.addEventListener('resize', resize); resize(); requestAnimationFrame(tick);
    } catch (e) { /* ignore */ }
  }
  // fire on multiple lifecycle events to avoid builder timing
  document.addEventListener('DOMContentLoaded', startNet);
  window.addEventListener('load', startNet);
  window.addEventListener('pageshow', startNet);

  // Light retry loop if canvas failed to attach due to timing
  (function retryInit(attempt) {
    if (attempt > 3) return;
    if (!document.querySelector('#msc-bg-net canvas')) { startNet(); setTimeout(() => retryInit(attempt + 1), 350); }
  })(1);
})();
