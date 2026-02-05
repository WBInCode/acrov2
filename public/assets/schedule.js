(function () {
  const C = window.MSC_SCHEDULE || {};
  const ROOT = (C.root || '').replace(/\/?$/, '/');
  const NONCE = C.nonce || '';
  const CAN_MANAGE = !!C.canManage;
  if (!ROOT) { return; }

  const $ = (q, c = document) => c.querySelector(q);
  const grid = $('#msc-sched-grid');
  const rangeEl = $('.msc-sched-range');
  const stat = $('#msc-sched-status');
  const topForm = document.getElementById('msc-sched-top-add');
  let coachGroupsCache = null;
  const modeButtons = document.querySelectorAll('.msc-mode-btn');
  const fmtDayFull = new Intl.DateTimeFormat(undefined, { weekday: 'long', day: 'numeric', month: 'long' });
  const fmtDayShort = new Intl.DateTimeFormat(undefined, { weekday: 'short', day: 'numeric', month: 'numeric' });
  const fmtTime = new Intl.DateTimeFormat(undefined, { hour: '2-digit', minute: '2-digit' });

  // Helper tworzący komórkę siatki; brakowało tej funkcji co powodowało ReferenceError
  function cell(html, cls) {
    const d = document.createElement('div');
    d.className = cls || '';
    if (html) d.innerHTML = html;
    return d;
  }

  function setStatus(msg, err = false) { if (!stat) return; stat.textContent = msg || ''; stat.className = err ? 'msc-error' : 'msc-status'; }
  function weekStart(d) { const x = new Date(d); const day = (x.getDay() + 6) % 7; x.setHours(0, 0, 0, 0); x.setDate(x.getDate() - day); return x; }
  function addDays(d, n) { const x = new Date(d); x.setDate(x.getDate() + n); return x; }
  // Lokalny YYYY-MM-DD (bez przesunięcia strefowego jak w toISOString)
  function isoDate(d) {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
  }
  function capitalize(s) { return s.charAt(0).toUpperCase() + s.slice(1); }

  const CAN_EDIT = CAN_MANAGE === true || CAN_MANAGE === 1; // explicit
  let viewMode = 'week'; // default start in week view
  let currentWeekStart = weekStart(new Date());
  let currentDay = new Date(); currentDay.setHours(0, 0, 0, 0);

  function parseHHMM(s) {
    if (!s || typeof s !== 'string') return { h: 8, m: 0 };
    const m = s.match(/^(\d{1,2}):(\d{2})$/); if (!m) return { h: 8, m: 0 };
    let h = Math.min(23, Math.max(0, parseInt(m[1], 10))); let mi = Math.min(59, Math.max(0, parseInt(m[2], 10)));
    return { h: h, m: mi };
  }
  function clampHour(x) { return Math.max(0, Math.min(23, x | 0)); }

  function hourRange() {
    const wf = parseHHMM(C.workHours && C.workHours.from);
    const wt = parseHHMM(C.workHours && C.workHours.to);
    // build integer hour labels from start..endRow inclusive
    let start = clampHour(wf.h);
    let endRow = clampHour(wt.h);
    if (wt.m > 0 && endRow < 23) endRow += 1; // include next row only if within 0..23
    if (endRow < start) { start = 6; endRow = 20; }
    // inclusive rows between start..endRow, both capped 0..23
    const len = Math.max(1, Math.min(24, (endRow - start + 1)));
    return Array.from({ length: len }, (_, i) => start + i);
  }

  function buildSkeleton() {
    if (!grid) return;
    grid.innerHTML = '';
    grid.classList.add('msc-sched-grid-built');
    const hours = hourRange();
    let days = [];
    if (viewMode === 'week') {
      days = [...Array(7)].map((_, i) => addDays(currentWeekStart, i));
    } else {
      days = [currentDay];
    }
    const head = document.createElement('div'); head.className = 'msc-sched-row msc-sched-head';
    if (viewMode === 'day') head.classList.add('msc-single-day');
    head.appendChild(cell('', 'msc-sched-cell msc-sched-timehead'));
    days.forEach(d => {
      const isToday = isoDate(d) === isoDate(new Date());
      const hd = cell(capitalize(fmtDayFull.format(d)), 'msc-sched-cell msc-sched-dayhead' + (isToday && viewMode === 'week' ? ' msc-today' : ''));
      head.appendChild(hd);
    });
    grid.appendChild(head);
    hours.forEach(h => {
      const row = document.createElement('div'); row.className = 'msc-sched-row';
      if (viewMode === 'day') row.classList.add('msc-single-day');
      row.appendChild(cell(String(h).padStart(2, '0') + ':00', 'msc-sched-cell msc-sched-hour'));
      days.forEach((d, di) => {
        const slot = cell('', 'msc-sched-cell msc-sched-slot');
        // In week mode, di is 0..6; in day mode always 0
        slot.dataset.day = isoDate(d);
        slot.dataset.hour = h;
        row.appendChild(slot);
      });
      grid.appendChild(row);
    });
    if (rangeEl) {
      if (viewMode === 'week') {
        const end = addDays(currentWeekStart, 6);
        rangeEl.textContent = fmtDayFull.format(currentWeekStart) + ' — ' + fmtDayFull.format(end);
      } else {
        rangeEl.textContent = fmtDayFull.format(currentDay);
      }
    }
  }

  async function loadData() {
    setStatus('Ładowanie...');
    buildSkeleton();
    let from, to;
    if (viewMode === 'week') {
      from = isoDate(currentWeekStart);
      to = isoDate(addDays(currentWeekStart, 6));
    } else {
      from = isoDate(currentDay);
      to = isoDate(currentDay);
    }
    try {
      // Pobieramy surowe sesje; w przyszłości można dodać filtr status
      let endpoint;
      if (CAN_EDIT) {
        endpoint = `sessions?from=${from}&to=${to}&limit=500`;
      } else {
        endpoint = `mysessions?from=${from}&to=${to}&limit=500`;
      }
      let rows = await api(endpoint);
      // Odfiltruj anulowane jeśli admin (mysessions już daje tylko scheduled)
      if (CAN_EDIT && Array.isArray(rows)) rows = rows.filter(r => r.status !== 'canceled');
      place(rows || []);
      if (rows && rows.length) {
        setStatus(`Zajęcia: ${rows.length}`);
      } else {
        setStatus(viewMode === 'week' ? 'Brak zajęć w tym tygodniu.' : 'Brak zajęć w tym dniu.');
      }
    } catch (e) {
      // Jeśli uczestnik (brak CAN_EDIT) dostanie 403 (bo np. stary endpoint w cache) pokaż neutralny komunikat
      if (!CAN_EDIT && /403/.test(e.message || '')) {
        setStatus('Plan zajęć niedostępny.', false);
      } else {
        setStatus(e.message || 'Błąd', true);
      }
    }
  }

  function place(rows) {
    if (!Array.isArray(rows) || !grid) return;
    rows.forEach(r => {
      // API returns: start, end, title (not starts_at, ends_at, group_name)
      const startField = r.start || r.starts_at || r.start_time;
      if (!startField) return;
      const s = new Date(String(startField).replace(' ', 'T'));
      const endField = r.end || r.ends_at || r.end_time;
      const e = endField ? new Date(String(endField).replace(' ', 'T')) : null;
      const dayISO = isoDate(s);
      if (viewMode === 'week') {
        // ensure in current week range
        const startRange = currentWeekStart.getTime();
        const endRange = addDays(currentWeekStart, 7).getTime();
        if (s.getTime() < startRange || s.getTime() >= endRange) return;
      } else {
        if (dayISO !== isoDate(currentDay)) return;
      }
      const startHour = s.getHours();
      const startMinutes = s.getMinutes();
      const slot = grid.querySelector(`.msc-sched-slot[data-day="${dayISO}"][data-hour="${startHour}"]`);
      if (!slot) return;

      // Calculate duration in hours for multi-hour events
      let durationHours = 1;
      let topOffset = (startMinutes / 60) * 100; // % offset from slot top
      if (e) {
        const durationMs = e.getTime() - s.getTime();
        durationHours = Math.max(0.5, durationMs / (1000 * 60 * 60)); // minimum 30min
      }

      const box = document.createElement('div');
      box.className = 'msc-sched-event';
      box.dataset.id = r.id;

      // Multi-hour event styling
      if (durationHours > 1) {
        box.classList.add('msc-sched-event-multi');
        // Height spans multiple cells: each cell is ~60px + 1px border
        const slotHeight = slot.offsetHeight || 60;
        box.style.height = `${(durationHours * slotHeight) - 8}px`;
        box.style.top = `${topOffset}%`;
      } else if (startMinutes > 0) {
        box.style.top = `${topOffset}%`;
      }

      // API returns 'title' not 'group_name'
      const title = r.title || r.group_name || r.group_code || ('ID:' + r.id);
      const timeRange = `${fmtTime.format(s)}${e ? '–' + fmtTime.format(e) : ''}`;
      box.innerHTML = `<div class="msc-sched-event-inner"><strong>${title}</strong><br><span>${timeRange}${r.coach ? (' • ' + r.coach) : ''}</span></div>` + (CAN_EDIT ? '<button type="button" class="msc-sched-del" title="Usuń" aria-label="Usuń">×</button>' : '');
      if (r.color) {
        box.dataset.hasColor = '1';
        box.style.background = r.color;
        // kontrast: prosta luminancja
        const c = r.color.replace('#', '');
        if (c.length === 6) {
          const R = parseInt(c.slice(0, 2), 16), G = parseInt(c.slice(2, 4), 16), B = parseInt(c.slice(4, 6), 16);
          const lum = 0.299 * R + 0.587 * G + 0.114 * B;
          box.style.color = lum > 150 ? '#000' : '#fff';
        }
      }
      slot.appendChild(box);
    });
  }

  // Anchored popover confirm near target element; returns promise<boolean>
  function uiConfirmAnchor(target, { title = 'Potwierdzenie', message = 'Czy na pewno?', okLabel = 'OK', cancelLabel = 'Anuluj', danger = false } = {}) {
    // Close any existing popovers
    document.querySelectorAll('.msc-pop-confirm').forEach(p => p.remove());
    return new Promise(resolve => {
      const wrap = document.createElement('div');
      wrap.className = 'msc-pop-confirm';
      wrap.innerHTML = `
        <h4>${title}</h4>
        <p>${message}</p>
        <div class="msc-pop-actions">
          <button type="button" class="msc-pop-btn" data-act="cancel">${cancelLabel}</button>
          <button type="button" class="msc-pop-btn ${danger ? 'msc-pop-btn-danger' : ''}" data-act="ok">${okLabel}</button>
        </div>
      `;
      // Position inside parent event container (absolute) so we rely on slot positioning.
      const host = target.closest('.msc-sched-event');
      if (!host) { resolve(false); return; }
      host.style.position = 'relative';
      host.appendChild(wrap);
      const cleanup = (res) => { wrap.remove(); resolve(res); };
      wrap.querySelector('[data-act="cancel"]').addEventListener('click', () => cleanup(false));
      wrap.querySelector('[data-act="ok"]').addEventListener('click', () => cleanup(true));
      // outside click
      setTimeout(() => {
        function outside(ev) { if (!wrap.contains(ev.target)) { document.removeEventListener('mousedown', outside); cleanup(false); } }
        document.addEventListener('mousedown', outside);
      }, 0);
      function esc(ev) { if (ev.key === 'Escape') { document.removeEventListener('keydown', esc); cleanup(false); } }
      document.addEventListener('keydown', esc);
      setTimeout(() => { wrap.querySelector('[data-act="ok"]').focus(); }, 10);
    });
  }
  // Centered modal confirmation consistent with theme
  function uiConfirmModal({ title = 'Potwierdzenie', message = 'Czy na pewno?', okLabel = 'OK', cancelLabel = 'Anuluj', danger = false } = {}) {
    return new Promise(resolve => {
      // remove any existing modal
      document.querySelectorAll('.msc-modal, .msc-modal-backdrop').forEach(n => n.remove());
      const backdrop = document.createElement('div');
      backdrop.className = 'msc-modal-backdrop';
      Object.assign(backdrop.style, { position: 'fixed', inset: '0', background: 'rgba(0,0,0,0.5)', backdropFilter: 'blur(2px)', zIndex: '9998' });
      const modal = document.createElement('div');
      modal.className = 'msc-modal';
      modal.setAttribute('role', 'dialog');
      modal.setAttribute('aria-modal', 'true');
      Object.assign(modal.style, { position: 'fixed', zIndex: '9999', left: '50%', top: '20%', transform: 'translateX(-50%)', maxWidth: '460px', width: 'calc(100% - 32px)' });
      modal.innerHTML = `
        <div class="msc-card">
          <h3 style="margin:0 0 8px;">${title}</h3>
          <p style="margin:0 0 12px;">${message}</p>
          <div style="display:flex; gap:8px; justify-content:flex-end;">
            <button type="button" class="msc-btn-outline" data-act="cancel">${cancelLabel}</button>
            <button type="button" class="${danger ? 'msc-btn-danger' : 'msc-btn-primary'}" data-act="ok">${okLabel}</button>
          </div>
        </div>`;
      function cleanup(res) { backdrop.remove(); modal.remove(); resolve(res); }
      document.body.appendChild(backdrop);
      document.body.appendChild(modal);
      modal.querySelector('[data-act="cancel"]').addEventListener('click', () => cleanup(false));
      modal.querySelector('[data-act="ok"]').addEventListener('click', () => cleanup(true));
      backdrop.addEventListener('click', () => cleanup(false));
      function esc(ev) { if (ev.key === 'Escape') { document.removeEventListener('keydown', esc); cleanup(false); } }
      document.addEventListener('keydown', esc);
      setTimeout(() => { const ok = modal.querySelector('[data-act="ok"]'); ok && ok.focus(); }, 10);
    });
  }

  async function api(path) {
    const url = ROOT + path;
    console.debug('[MSC_SCHEDULE] GET', url);
    const res = await fetch(url, { headers: { 'X-CSRF-TOKEN': NONCE, 'Accept': 'application/json' } });
    if (!res.ok) {
      let m = res.status + ' ' + res.statusText;
      try { const j = await res.json(); if (j && j.message) m = j.message + ' (HTTP ' + res.status + ')'; } catch (e) { /* body not json */ }
      console.error('[MSC_SCHEDULE] Błąd fetch', url, 'status', res.status, m);
      throw new Error(m + ' URL:' + url);
    }
    try { const data = await res.json(); console.debug('[MSC_SCHEDULE] OK', url, data); return data; } catch (e) { console.warn('[MSC_SCHEDULE] Empty/invalid JSON', url); return []; }
  }

  document.addEventListener('click', e => {
    // Slot click -> quick add in calendar (admin only) ONLY when slot is empty
    const slot = e.target.closest('.msc-sched-slot');
    if (slot && CAN_EDIT) {
      // If click is on an existing event (or its delete button), do not attempt inline create
      if (e.target.closest('.msc-sched-event')) {
        // let other handlers (like delete) process
      } else if (slot.querySelector('.msc-sched-event')) {
        // Slot already occupied by an event -> do not show add form
        return; // nothing else to do
      } else {
        // Close any open modals
        document.querySelectorAll('.msc-sched-new-form, .msc-sched-modal-backdrop').forEach(f => f.remove());

        const day = slot.dataset.day; const hour = slot.dataset.hour;
        const pad = n => String(n).padStart(2, '0');
        const h = Number(hour) || 0; const h2 = (h + 1) % 24;

        // Create backdrop
        const backdrop = document.createElement('div');
        backdrop.className = 'msc-sched-modal-backdrop';
        document.body.appendChild(backdrop);

        // Create modal form
        const form = document.createElement('form');
        form.className = 'msc-sched-new-form';
        form.innerHTML = `
          <h3>Dodaj nowe zajęcia</h3>
          <div class="msc-snf-field">
            <label class="msc-snf-label">Typ zajęć</label>
            <select name="group_id" required disabled>
              <option value="">Ładowanie...</option>
            </select>
          </div>
          <div class="msc-snf-field">
            <label class="msc-snf-label">Data</label>
            <input type="text" value="${day}" disabled readonly>
          </div>
          <div class="msc-snf-field">
            <label class="msc-snf-label">Godziny</label>
            <div class="msc-snf-time-row">
              <input type="time" name="from" value="${pad(h)}:00" required>
              <input type="time" name="to" value="${pad(h2)}:00" required>
            </div>
          </div>
          <div class="msc-snf-actions">
            <button type="button" class="msc-btn-outline msc-snf-cancel">Anuluj</button>
            <button type="submit" class="msc-btn-primary">Zapisz zajęcia</button>
          </div>
          <div class="msc-snf-status" aria-live="polite"></div>
        `;
        document.body.appendChild(form);

        const statusBox = form.querySelector('.msc-snf-status');
        const groupSelect = form.querySelector('select[name="group_id"]');

        // Close modal function
        function closeModal() {
          backdrop.remove();
          form.remove();
        }

        // Load available groups
        fetch(ROOT + 'groups?role=coach', { headers: { 'X-CSRF-TOKEN': NONCE, 'Accept': 'application/json' } })
          .then(r => r.ok ? r.json() : Promise.reject(new Error('HTTP ' + r.status)))
          .then(list => {
            groupSelect.innerHTML = '';
            if (Array.isArray(list) && list.length) {
              groupSelect.appendChild(new Option('— Wybierz typ zajęć —', ''));
              list.forEach(g => { groupSelect.appendChild(new Option(g.name, g.id)); });
              groupSelect.disabled = false;
              setTimeout(() => groupSelect.focus(), 50);
            } else {
              groupSelect.appendChild(new Option('Brak zdefiniowanych typów', ''));
            }
          })
          .catch(() => {
            groupSelect.innerHTML = '';
            groupSelect.appendChild(new Option('Błąd ładowania', ''));
          });

        // Form submit
        form.addEventListener('submit', ev => {
          ev.preventDefault();
          const fd = new FormData(form);
          const class_type_id = fd.get('group_id'); // input name is group_id but API expects class_type_id
          const from = fd.get('from');
          const to = fd.get('to');
          if (!class_type_id || !from || !to) { statusBox.textContent = 'Wypełnij wszystkie pola.'; return; }
          if (to <= from) { statusBox.textContent = 'Godzina końca musi być po godzinie startu.'; return; }
          statusBox.textContent = 'Zapisywanie...';
          fetch(ROOT + 'sessions', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': NONCE },
            body: JSON.stringify({ class_type_id: Number(class_type_id), start_time: `${day} ${from}:00`, end_time: `${day} ${to}:00`, status: 'scheduled' })
          }).then(async r => {
            if (!r.ok) { let m = 'HTTP ' + r.status; try { const j = await r.json(); if (j.message) m = j.message; } catch { } throw new Error(m); }
            return r.json();
          }).then(() => {
            statusBox.textContent = '✓ Dodano pomyślnie!';
            setTimeout(() => { closeModal(); document.dispatchEvent(new CustomEvent('msc:sessions:changed')); }, 600);
          }).catch(err => { statusBox.textContent = err.message || 'Błąd zapisu'; });
        });

        // Cancel button
        form.querySelector('.msc-snf-cancel').addEventListener('click', closeModal);

        // Backdrop click closes modal
        backdrop.addEventListener('click', closeModal);

        // ESC key closes modal
        function escHandler(ev) {
          if (ev.key === 'Escape') { closeModal(); document.removeEventListener('keydown', escHandler); }
        }
        document.addEventListener('keydown', escHandler);

        return;
      }
    }
    const delBtn = e.target.closest('.msc-sched-del');
    if (delBtn && CAN_EDIT) {
      e.preventDefault();
      const ev = delBtn.closest('.msc-sched-event');
      if (!ev) return; const id = ev.dataset.id;
      if (!id) return;
      uiConfirmAnchor(delBtn, { title: 'Usuń zajęcia', message: 'Usunąć to zajęcie?', okLabel: 'Usuń', cancelLabel: 'Anuluj', danger: true }).then(ok => {
        if (!ok) return;
        setStatus('Usuwanie...');
        fetch(ROOT + 'sessions/' + id, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': NONCE, 'Accept': 'application/json' } })
          .then(r => { if (r.status === 204 || r.ok) { setStatus('Usunięto.'); document.dispatchEvent(new CustomEvent('msc:sessions:changed')); } else { return r.json().then(j => { throw new Error(j.message || ('HTTP ' + r.status)); }).catch(err => { throw err; }); } })
          .catch(err => { setStatus(err.message || 'Błąd', true); });
      });
      return;
    }
    const navBtn = e.target.closest('[data-nav]');
    if (navBtn) {
      e.preventDefault();
      const act = navBtn.getAttribute('data-nav');
      if (viewMode === 'week') {
        if (act === 'prev') currentWeekStart = weekStart(addDays(currentWeekStart, -7));
        else if (act === 'next') currentWeekStart = weekStart(addDays(currentWeekStart, 7));
        else if (act === 'today') { currentWeekStart = weekStart(new Date()); currentDay = new Date(); currentDay.setHours(0, 0, 0, 0); }
      } else { // day mode
        if (act === 'prev') { currentDay = addDays(currentDay, -1); currentWeekStart = weekStart(currentDay); }
        else if (act === 'next') { currentDay = addDays(currentDay, 1); currentWeekStart = weekStart(currentDay); }
        else if (act === 'today') { currentDay = new Date(); currentDay.setHours(0, 0, 0, 0); currentWeekStart = weekStart(currentDay); }
      }
      loadData();
      return;
    }
    const modeBtn = e.target.closest('[data-mode]');
    if (modeBtn) {
      e.preventDefault();
      const newMode = modeBtn.getAttribute('data-mode');
      if (newMode && newMode !== viewMode) {
        viewMode = newMode;
        modeButtons.forEach(b => b.classList.toggle('msc-active', b.getAttribute('data-mode') === viewMode));
        // adjust aria-label
        if (grid) {
          grid.setAttribute('aria-label', viewMode === 'week' ? 'Plan tygodnia' : 'Plan dnia');
        }
        loadData();
      }
    }
  });

  // Zamknięcie formularza ESC (backup - modal ma własny handler)
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
      document.querySelectorAll('.msc-sched-new-form, .msc-sched-modal-backdrop').forEach(el => el.remove());
    }
  });
  // Nie potrzebujemy już starego handlera click - backdrop obsługuje to bezpośrednio

  // Initial load z osłoną diagnostyczną
  try { loadData(); } catch (err) { setStatus((err && err.message) || 'Błąd inicjalizacji', true); console.error('MSC schedule init error', err); }
  // Signal active view for background tuning
  try { document.dispatchEvent(new CustomEvent('msc:view:schedule')); } catch (_e) { }
  // Public hook to reload when sessions change
  document.addEventListener('msc:sessions:changed', () => {
    // Only reload if panel schedule jest w DOM (heurystyka: grid istnieje)
    if (grid && grid.isConnected) { loadData(); }
  });
  window.MSC_SCHEDULE_API = { reload: loadData };
  // --- Top quick-add form (admin/coach) ---
  if (CAN_EDIT && topForm) {
    const sel = topForm.querySelector('select[name="group_id"]');
    const statusEl = topForm.querySelector('[data-status]');
    // No explicit color input; color derives from class type/group
    // prefill date & hours
    try { const d = new Date(); const pad = n => String(n).padStart(2, '0'); topForm.querySelector('input[name="date"]').value = `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`; const fh = d.getHours(); const th = (fh + 1) % 24; topForm.querySelector('input[name="from"]').value = pad(fh) + ':00'; topForm.querySelector('input[name="to"]').value = pad(th) + ':00'; } catch { }
    function loadGroups() {
      statusEl.textContent = 'Ładowanie typów...';
      fetch(ROOT + 'groups?role=coach', { headers: { 'X-CSRF-TOKEN': NONCE, 'Accept': 'application/json' } })
        .then(r => r.ok ? r.json() : Promise.reject(new Error('HTTP ' + r.status)))
        .then(list => {
          coachGroupsCache = list || []; sel.innerHTML = '';
          if (!coachGroupsCache.length) { sel.innerHTML = '<option value="">Brak typów</option>'; statusEl.textContent = ''; return; }
          sel.appendChild(new Option('Typ zajęć', ''));
          coachGroupsCache.forEach(g => sel.appendChild(new Option(g.name, g.id)));
          statusEl.textContent = '';
        })
        .catch(e => { sel.innerHTML = '<option value="">Błąd</option>'; statusEl.textContent = e.message || 'Błąd'; });
    }
    loadGroups();
    // Keep group selection simple; color is derived server-side
    topForm.addEventListener('submit', ev => {
      ev.preventDefault();
      const fd = new FormData(topForm);
      const group_id = fd.get('group_id');
      const date = fd.get('date');
      const from = fd.get('from');
      const to = fd.get('to');
      if (!group_id || !date || !from || !to) { statusEl.textContent = 'Brak danych.'; return; }
      if (to <= from) { statusEl.textContent = 'Złe godziny.'; return; }
      statusEl.textContent = 'Zapisywanie...';
      fetch(ROOT + 'sessions', { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': NONCE }, body: JSON.stringify({ group_id: Number(group_id), starts_at: `${date} ${from}:00`, ends_at: `${date} ${to}:00`, status: 'scheduled' }) })
        .then(async r => { if (!r.ok) { let m = 'HTTP ' + r.status; try { const j = await r.json(); if (j.message) m = j.message; } catch { } throw new Error(m); } return r.json(); })
        .then(() => { statusEl.textContent = 'Dodano'; setTimeout(() => { statusEl.textContent = ''; document.dispatchEvent(new CustomEvent('msc:sessions:changed')); }, 150); })
        .catch(err => statusEl.textContent = err.message || 'Błąd');
    });

    // --- Recurring form ---
    const recForm = document.getElementById('msc-rec-form');
    if (recForm) {
      const recSel = recForm.querySelector('select[name="group_id"]');
      const recStatus = recForm.querySelector('[data-status]');
      const recDelBtn = recForm.querySelector('[data-rec-delete]');
      // Prefill dates: from today to +6 weeks, and clamp time from settings
      try {
        const d = new Date(); const pad = n => String(n).padStart(2, '0');
        recForm.querySelector('input[name="date_from"]').value = `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
        const e = new Date(d); e.setDate(e.getDate() + 42);
        recForm.querySelector('input[name="date_to"]').value = `${e.getFullYear()}-${pad(e.getMonth() + 1)}-${pad(e.getDate())}`;
        const wf = C.workHours && C.workHours.from || '08:00'; const wt = C.workHours && C.workHours.to || '20:00';
        recForm.querySelector('input[name="from"]').value = wf; recForm.querySelector('input[name="to"]').value = wt;
      } catch { }
      // Reuse loaded groups
      function populateRecGroups() {
        recSel.innerHTML = '';
        if (coachGroupsCache && coachGroupsCache.length) {
          recSel.appendChild(new Option('Typ zajęć', ''));
          coachGroupsCache.forEach(g => recSel.appendChild(new Option(g.name, g.id)));
        } else {
          recSel.appendChild(new Option('Ładowanie...', ''));
          fetch(ROOT + 'groups?role=coach', { headers: { 'X-CSRF-TOKEN': NONCE, 'Accept': 'application/json' } })
            .then(r => r.ok ? r.json() : Promise.reject(new Error('HTTP ' + r.status)))
            .then(list => { coachGroupsCache = list || []; recSel.innerHTML = ''; recSel.appendChild(new Option('Typ zajęć', '')); coachGroupsCache.forEach(g => recSel.appendChild(new Option(g.name, g.id))); })
            .catch(() => { recSel.innerHTML = ''; recSel.appendChild(new Option('Błąd', '')); });
        }
      }
      populateRecGroups();
      recForm.addEventListener('submit', (ev) => {
        ev.preventDefault();
        const fd = new FormData(recForm);
        const group_id = fd.get('group_id');
        const date_from = fd.get('date_from');
        const date_to = fd.get('date_to');
        const weekday = parseInt(fd.get('weekday'), 10);
        const from = fd.get('from');
        const to = fd.get('to');
        if (!group_id || !date_from || !date_to || !weekday || !from || !to) { recStatus.textContent = 'Brak danych.'; return; }
        if (to <= from) { recStatus.textContent = 'Złe godziny.'; return; }
        recStatus.textContent = 'Przetwarzanie...';
        fetch(ROOT + 'sessions/recurring', {
          method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': NONCE },
          body: JSON.stringify({ group_id: Number(group_id), date_from, date_to, weekday: Number(weekday), time_from: from, time_to: to, status: 'scheduled' })
        }).then(async r => {
          if (!r.ok) { let m = 'HTTP ' + r.status; try { const j = await r.json(); if (j.message) m = j.message; } catch { } throw new Error(m); }
          return r.json();
        }).then(res => {
          const c = (res && typeof res.created === 'number') ? res.created : 0;
          recStatus.textContent = c > 0 ? ('Utworzono: ' + c) : 'Brak nowych (istniały).';
          // refresh grid after brief delay
          setTimeout(() => { document.dispatchEvent(new CustomEvent('msc:sessions:changed')); }, 150);
        }).catch(err => { recStatus.textContent = err.message || 'Błąd'; });
      });
      // Delete recurring
      if (recDelBtn) {
        recDelBtn.addEventListener('click', () => {
          const fd = new FormData(recForm);
          const group_id = fd.get('group_id');
          const date_from = fd.get('date_from');
          const date_to = fd.get('date_to');
          const weekday = parseInt(fd.get('weekday'), 10);
          const from = fd.get('from');
          if (!group_id || !date_from || !date_to || !weekday || !from) { recStatus.textContent = 'Brak danych.'; return; }
          uiConfirmModal({ title: 'Usuń cykliczne', message: 'Usunąć wszystkie zajęcia w tej serii?', okLabel: 'Usuń', cancelLabel: 'Anuluj', danger: true }).then(ok => {
            if (!ok) return;
            recStatus.textContent = 'Usuwanie...';
            fetch(ROOT + 'sessions/recurring/delete', {
              method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': NONCE },
              body: JSON.stringify({ group_id: Number(group_id), date_from, date_to, weekday: Number(weekday), time_from: from })
            }).then(async r => {
              if (!r.ok) { let m = 'HTTP ' + r.status; try { const j = await r.json(); if (j.message) m = j.message; } catch { } throw new Error(m); }
              return r.json();
            }).then(res => {
              const d = (res && typeof res.deleted === 'number') ? res.deleted : 0;
              recStatus.textContent = 'Usunięto: ' + d;
              setTimeout(() => { document.dispatchEvent(new CustomEvent('msc:sessions:changed')); }, 150);
            }).catch(err => { recStatus.textContent = err.message || 'Błąd'; });
          });
        });
      }
    }
  }
  // Dodatkowy twardy blok dla uczestnika: przechwycenie kliknięć zanim stare cache'owane js je obsłuży
  if (!CAN_EDIT) {
    document.addEventListener('click', function (e) {
      if (e.target.closest && e.target.closest('.msc-sched-slot')) {
        // Zatrzymaj aby żaden stary handler nie utworzył formularza
        e.stopImmediatePropagation();
        e.stopPropagation();
        // Jeśli formularz już istnieje (stary cache) usuń go:
        document.querySelectorAll('.msc-sched-new-form').forEach(f => f.remove());
      }
    }, true); // capture
    // Mutation observer – usuwa inline form jeśli coś jednak ją doda
    const obs = new MutationObserver(muts => {
      muts.forEach(m => {
        m.addedNodes && m.addedNodes.forEach(n => {
          if (n.nodeType === 1) {
            if (n.matches && n.matches('.msc-sched-new-form')) n.remove();
            n.querySelectorAll && n.querySelectorAll('.msc-sched-new-form').forEach(f => f.remove());
          }
        });
      });
    });
    if (grid) obs.observe(grid, { childList: true, subtree: true });
  }
})();
