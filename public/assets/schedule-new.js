/* =============================================
   schedule-new.js — Clean calendar logic
   ============================================= */
(function () {
  'use strict';
  const C = window.CAL_CFG || {};
  const ROOT = (C.root || '/api/').replace(/\/?$/, '/');
  const NONCE = C.nonce || '';
  const CAN = !!C.canManage;
  const H_FROM = C.hours?.from ?? 8;
  const H_TO = C.hours?.to ?? 20;

  // DOM
  const grid = document.getElementById('cal-grid');
  const rangeEl = document.getElementById('cal-range');
  const statusEl = document.getElementById('cal-status');
  const viewBtns = document.querySelectorAll('.cal-view-btn');

  if (!grid) return;

  // Formatters
  const fmtFull = new Intl.DateTimeFormat('pl-PL', { weekday: 'long', day: 'numeric', month: 'long' });
  const fmtWeekday = new Intl.DateTimeFormat('pl-PL', { weekday: 'short' });
  const fmtTime = new Intl.DateTimeFormat('pl-PL', { hour: '2-digit', minute: '2-digit' });

  // State
  let mode = window.innerWidth <= 640 ? 'day' : 'week';
  let weekStart = getWeekStart(new Date());
  let dayDate = new Date(); dayDate.setHours(0, 0, 0, 0);
  let groupsCache = [];

  // Init active button
  viewBtns.forEach(b => b.classList.toggle('is-active', b.dataset.mode === mode));

  // ---- Helpers ----
  function iso(d) {
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
  }
  function getWeekStart(d) {
    const x = new Date(d); x.setHours(0, 0, 0, 0);
    const dow = (x.getDay() + 6) % 7;
    x.setDate(x.getDate() - dow);
    return x;
  }
  function addDays(d, n) { const x = new Date(d); x.setDate(x.getDate() + n); return x; }
  function cap(s) { return s.charAt(0).toUpperCase() + s.slice(1); }
  function pad(n) { return String(n).padStart(2, '0'); }
  function hours() { const a = []; for (let h = H_FROM; h <= H_TO; h++) a.push(h); return a; }

  function status(msg, err) {
    if (!statusEl) return;
    statusEl.textContent = msg || '';
    statusEl.className = 'cal-empty' + (err ? ' is-error' : '');
  }

  async function api(path, opts) {
    const res = await fetch(ROOT + path, Object.assign({
      headers: { 'X-CSRF-TOKEN': NONCE, 'Accept': 'application/json', 'Content-Type': 'application/json' },
      credentials: 'same-origin'
    }, opts || {}));
    if (!res.ok) {
      let msg = 'HTTP ' + res.status;
      try { const j = await res.json(); if (j.message) msg = j.message; } catch {}
      throw new Error(msg);
    }
    if (res.status === 204) return null;
    return res.json();
  }

  // ---- Build grid ----
  function build() {
    grid.innerHTML = '';
    const hrs = hours();
    const days = mode === 'week'
      ? Array.from({ length: 7 }, (_, i) => addDays(weekStart, i))
      : [dayDate];
    const cols = '56px repeat(' + days.length + ', 1fr)';
    const todayISO = iso(new Date());

    // Header row
    const hRow = el('div', 'cal-row cal-row-head' + (mode === 'day' ? ' is-day' : ''));
    hRow.style.gridTemplateColumns = cols;
    hRow.appendChild(el('div', 'cal-cell cal-cell-gutter cal-head-gutter'));
    days.forEach(d => {
      const isToday = iso(d) === todayISO;
      const dayName = cap(fmtWeekday.format(d));
      const dayNum = d.getDate();
      const hd = el('div', 'cal-cell cal-day-hd' + (isToday ? ' is-today' : ''));
      hd.innerHTML = dayName + '<span class="cal-day-num">' + dayNum + '</span>';
      hRow.appendChild(hd);
    });
    grid.appendChild(hRow);

    // Hour rows
    hrs.forEach(h => {
      const row = el('div', 'cal-row cal-row-body' + (mode === 'day' ? ' is-day' : ''));
      row.style.gridTemplateColumns = cols;

      const timeCell = el('div', 'cal-cell cal-cell-gutter cal-time');
      timeCell.textContent = pad(h) + ':00';
      row.appendChild(timeCell);

      days.forEach(d => {
        const slot = el('div', 'cal-cell cal-slot');
        slot.dataset.day = iso(d);
        slot.dataset.hour = h;
        row.appendChild(slot);
      });
      grid.appendChild(row);
    });

    // Update range text
    if (rangeEl) {
      rangeEl.textContent = mode === 'week'
        ? cap(fmtFull.format(weekStart)) + ' — ' + cap(fmtFull.format(addDays(weekStart, 6)))
        : cap(fmtFull.format(dayDate));
    }
  }

  function el(tag, cls) {
    const e = document.createElement(tag);
    if (cls) e.className = cls;
    return e;
  }

  // ---- Place events ----
  function placeEvents(rows) {
    if (!Array.isArray(rows)) return;
    rows.forEach(r => {
      const startRaw = r.start || r.starts_at || r.start_time;
      if (!startRaw) return;
      const s = new Date(String(startRaw).replace(' ', 'T'));
      const endRaw = r.end || r.ends_at || r.end_time;
      const e = endRaw ? new Date(String(endRaw).replace(' ', 'T')) : null;
      const dayISO = iso(s);

      // Range check
      if (mode === 'week') {
        const t = s.getTime();
        if (t < weekStart.getTime() || t >= addDays(weekStart, 7).getTime()) return;
      } else {
        if (dayISO !== iso(dayDate)) return;
      }

      const slot = grid.querySelector('.cal-slot[data-day="' + dayISO + '"][data-hour="' + s.getHours() + '"]');
      if (!slot) return;

      const mins = s.getMinutes();
      const topPct = (mins / 60) * 100;
      let durH = 1;
      if (e) durH = Math.max(0.5, (e - s) / 3600000);

      const box = el('div', 'cal-event');
      box.dataset.id = r.id;

      if (durH > 1) {
        box.classList.add('cal-event-abs');
        const slotH = slot.offsetHeight || 54;
        box.style.height = (durH * slotH - 6) + 'px';
        box.style.top = topPct + '%';
      } else if (mins > 0) {
        box.style.marginTop = topPct + '%';
      }

      const title = r.class_type_name || r.title || r.group_name || r.group_code || ('ID:' + r.id);
      const time = fmtTime.format(s) + (e ? '–' + fmtTime.format(e) : '');
      const coach = r.coach ? ' · ' + r.coach : '';

      box.innerHTML =
        '<div class="cal-event-title">' + esc(title) + '</div>' +
        '<div class="cal-event-meta">' + time + coach + '</div>' +
        (CAN ? '<button type="button" class="cal-event-del" title="Usuń">×</button>' : '');

      // Color
      if (r.color) {
        box.dataset.color = '1';
        box.style.background = r.color;
        box.style.borderLeftColor = r.color;
        const c = r.color.replace('#', '');
        if (c.length === 6) {
          const lum = 0.299 * parseInt(c.slice(0, 2), 16) + 0.587 * parseInt(c.slice(2, 4), 16) + 0.114 * parseInt(c.slice(4, 6), 16);
          if (lum > 150) {
            box.style.color = '#000';
            const metaEl = box.querySelector('.cal-event-meta');
            if (metaEl) metaEl.style.color = 'rgba(0,0,0,.55)';
          }
        }
      }

      slot.appendChild(box);
    });
  }

  function esc(s) { const d = document.createElement('div'); d.textContent = s; return d.innerHTML; }

  // ---- Load data ----
  async function load() {
    status('Ładowanie...');
    build();

    const from = mode === 'week' ? iso(weekStart) : iso(dayDate);
    const to = mode === 'week' ? iso(addDays(weekStart, 6)) : iso(dayDate);

    try {
      const endpoint = CAN ? 'sessions' : 'mysessions';
      let data = await api(endpoint + '?from=' + from + '&to=' + to + '&limit=500');
      if (CAN && Array.isArray(data)) data = data.filter(r => r.status !== 'canceled');
      placeEvents(data || []);
      status(data && data.length ? '' : (mode === 'week' ? 'Brak zajęć w tym tygodniu' : 'Brak zajęć'));
    } catch (err) {
      if (!CAN && /403/.test(err.message)) {
        status('Plan zajęć niedostępny');
      } else {
        status(err.message || 'Błąd', true);
      }
    }
  }

  // ---- Confirm dialog ----
  function confirm(opts) {
    return new Promise(resolve => {
      document.querySelectorAll('.cal-confirm, .cal-backdrop').forEach(n => n.remove());
      const bg = el('div', 'cal-backdrop');
      const box = el('div', 'cal-confirm');
      box.innerHTML =
        '<h4>' + (opts.title || 'Potwierdzenie') + '</h4>' +
        '<p>' + (opts.message || 'Czy na pewno?') + '</p>' +
        '<div class="cal-confirm-actions">' +
        '<button type="button" class="cal-btn cal-btn-ghost" data-act="no">' + (opts.cancelLabel || 'Anuluj') + '</button>' +
        '<button type="button" class="cal-btn ' + (opts.danger ? 'cal-btn-red' : 'cal-btn-gold') + '" data-act="yes">' + (opts.okLabel || 'OK') + '</button>' +
        '</div>';
      document.body.append(bg, box);
      const done = v => { bg.remove(); box.remove(); resolve(v); };
      box.querySelector('[data-act="no"]').onclick = () => done(false);
      box.querySelector('[data-act="yes"]').onclick = () => done(true);
      bg.onclick = () => done(false);
      const escH = e => { if (e.key === 'Escape') { document.removeEventListener('keydown', escH); done(false); } };
      document.addEventListener('keydown', escH);
    });
  }

  // ---- Add-session modal ----
  function openAddModal(day, hour) {
    document.querySelectorAll('.cal-modal, .cal-modal-bg').forEach(n => n.remove());
    const h2 = (hour + 1) % 24;

    const bg = el('div', 'cal-modal-bg');
    const modal = el('div', 'cal-modal');
    modal.innerHTML = `
      <h3>Dodaj zajęcia</h3>
      <div class="cal-field">
        <label class="cal-label">Typ zajęć</label>
        <select id="cm-type" required disabled><option>Ładowanie...</option></select>
      </div>
      <div class="cal-field" id="cm-groups-wrap" style="display:none">
        <label class="cal-label">Grupy</label>
        <div class="cal-group-picker">
          <input type="text" class="cal-gp-input" id="cm-group-q" placeholder="Szukaj grupy...">
          <div class="cal-gp-results" id="cm-group-res"></div>
          <div class="cal-gp-tags" id="cm-group-tags"></div>
        </div>
      </div>
      <div class="cal-field">
        <label class="cal-label">Data</label>
        <input type="text" value="${day}" disabled readonly>
      </div>
      <div class="cal-field">
        <label class="cal-label">Godziny</label>
        <div class="cal-time-row">
          <input type="time" id="cm-from" value="${pad(hour)}:00" required>
          <input type="time" id="cm-to" value="${pad(h2)}:00" required>
        </div>
      </div>
      <div class="cal-modal-actions">
        <button type="button" class="cal-btn cal-btn-ghost" id="cm-cancel">Anuluj</button>
        <button type="button" class="cal-btn cal-btn-gold" id="cm-save">Zapisz</button>
      </div>
      <div class="cal-modal-status" id="cm-status"></div>
    `;
    document.body.append(bg, modal);

    const typeSelect = modal.querySelector('#cm-type');
    const groupsWrap = modal.querySelector('#cm-groups-wrap');
    const groupQ = modal.querySelector('#cm-group-q');
    const groupRes = modal.querySelector('#cm-group-res');
    const groupTags = modal.querySelector('#cm-group-tags');
    const cmStatus = modal.querySelector('#cm-status');
    let allGroups = [];
    const selected = new Set();

    function close() { bg.remove(); modal.remove(); }
    bg.onclick = close;
    modal.querySelector('#cm-cancel').onclick = close;
    document.addEventListener('keydown', function escM(e) {
      if (e.key === 'Escape') { document.removeEventListener('keydown', escM); close(); }
    });

    function renderTags() {
      if (!selected.size) { groupTags.style.display = 'none'; return; }
      groupTags.style.display = 'flex';
      groupTags.innerHTML = Array.from(selected).map(id => {
        const g = allGroups.find(x => x.id == id);
        const name = g ? (g.name || g.code) : id;
        return '<span class="cal-gp-tag">' + esc(name) + '<button data-rm="' + id + '">×</button></span>';
      }).join('');
      groupTags.querySelectorAll('[data-rm]').forEach(b => {
        b.onclick = () => { selected.delete(b.dataset.rm); renderTags(); };
      });
    }

    // Load types
    api('class-types').then(types => {
      typeSelect.innerHTML = '<option value="">— Wybierz typ —</option>';
      (types || []).forEach(t => typeSelect.appendChild(new Option(t.name, t.id)));
      typeSelect.disabled = false;
    }).catch(() => { typeSelect.innerHTML = '<option>Błąd</option>'; });

    typeSelect.onchange = () => {
      const tid = typeSelect.value;
      if (!tid) { groupsWrap.style.display = 'none'; return; }
      api('groups').then(groups => {
        allGroups = (groups || []).filter(g => g.class_type_id == tid);
        groupsWrap.style.display = 'block';
        selected.clear();
        renderTags();
      }).catch(() => { allGroups = []; });
    };

    groupQ.oninput = () => {
      const q = groupQ.value.trim().toLowerCase();
      if (!q) { groupRes.style.display = 'none'; return; }
      const f = allGroups.filter(g => (g.name || g.code || '').toLowerCase().includes(q));
      if (!f.length) {
        groupRes.innerHTML = '<div class="cal-gp-item is-empty">Brak wyników</div>';
      } else {
        groupRes.innerHTML = f.map(g => {
          const name = g.name || g.code || g.id;
          const chk = selected.has(String(g.id)) ? ' checked' : '';
          return '<div class="cal-gp-item" data-gid="' + g.id + '"><input type="checkbox"' + chk + '> ' + esc(name) + '</div>';
        }).join('');
        groupRes.querySelectorAll('.cal-gp-item[data-gid]').forEach(item => {
          item.onclick = () => {
            const gid = item.dataset.gid;
            if (selected.has(gid)) { selected.delete(gid); item.querySelector('input').checked = false; }
            else { selected.add(gid); item.querySelector('input').checked = true; }
            renderTags();
          };
        });
      }
      groupRes.style.display = 'block';
    };

    // Save
    modal.querySelector('#cm-save').onclick = async () => {
      if (!selected.size) { cmStatus.textContent = 'Wybierz grupę'; return; }
      const from = modal.querySelector('#cm-from').value;
      const to = modal.querySelector('#cm-to').value;
      if (!from || !to) { cmStatus.textContent = 'Uzupełnij godziny'; return; }
      if (to <= from) { cmStatus.textContent = 'Koniec musi być po starcie'; return; }
      cmStatus.textContent = 'Zapisywanie...';
      try {
        await Promise.all(Array.from(selected).map(gid =>
          api('sessions', {
            method: 'POST',
            body: JSON.stringify({ group_id: Number(gid), start_time: day + ' ' + from + ':00', end_time: day + ' ' + to + ':00', status: 'scheduled' })
          })
        ));
        cmStatus.textContent = '✓ Dodano!';
        setTimeout(() => { close(); load(); }, 500);
      } catch (err) {
        cmStatus.textContent = err.message || 'Błąd';
      }
    };
  }

  // ---- Event delegation ----
  document.addEventListener('click', e => {
    // Nav buttons
    const nav = e.target.closest('[data-nav]');
    if (nav) {
      const act = nav.dataset.nav;
      if (mode === 'week') {
        if (act === 'prev') weekStart = getWeekStart(addDays(weekStart, -7));
        else if (act === 'next') weekStart = getWeekStart(addDays(weekStart, 7));
        else { weekStart = getWeekStart(new Date()); dayDate = new Date(); dayDate.setHours(0, 0, 0, 0); }
      } else {
        if (act === 'prev') { dayDate = addDays(dayDate, -1); weekStart = getWeekStart(dayDate); }
        else if (act === 'next') { dayDate = addDays(dayDate, 1); weekStart = getWeekStart(dayDate); }
        else { dayDate = new Date(); dayDate.setHours(0, 0, 0, 0); weekStart = getWeekStart(dayDate); }
      }
      load();
      return;
    }

    // View switch
    const vBtn = e.target.closest('[data-mode]');
    if (vBtn && vBtn.dataset.mode !== mode) {
      mode = vBtn.dataset.mode;
      viewBtns.forEach(b => b.classList.toggle('is-active', b.dataset.mode === mode));
      grid.setAttribute('aria-label', mode === 'week' ? 'Plan tygodnia' : 'Plan dnia');
      load();
      return;
    }

    // Delete event
    const del = e.target.closest('.cal-event-del');
    if (del && CAN) {
      e.stopPropagation();
      const ev = del.closest('.cal-event');
      if (!ev) return;
      confirm({ title: 'Usuń zajęcia', message: 'Na pewno usunąć?', okLabel: 'Usuń', cancelLabel: 'Anuluj', danger: true })
        .then(ok => {
          if (!ok) return;
          status('Usuwanie...');
          api('sessions/' + ev.dataset.id, { method: 'DELETE' })
            .then(() => { status(''); load(); })
            .catch(err => status(err.message, true));
        });
      return;
    }

    // Click empty slot → add modal (admin)
    const slot = e.target.closest('.cal-slot');
    if (slot && CAN && !e.target.closest('.cal-event')) {
      if (slot.querySelector('.cal-event')) return;
      openAddModal(slot.dataset.day, Number(slot.dataset.hour));
      return;
    }
  });

  // ---- Quick-add form (top bar) ----
  const qaForm = document.getElementById('cal-quick-add');
  const qaGroupSearch = document.getElementById('cal-qa-group-search');
  const qaGroupId = document.getElementById('cal-qa-group-id');
  const qaGroupDD = document.getElementById('cal-qa-group-dd');
  const qaStatus = document.getElementById('cal-qa-status');

  // Prefill date
  const qaDate = document.getElementById('cal-qa-date');
  if (qaDate) qaDate.value = iso(new Date());

  // Load groups for search
  api('groups').then(g => { groupsCache = Array.isArray(g) ? g : []; }).catch(() => {});

  if (qaGroupSearch && qaGroupDD) {
    qaGroupSearch.addEventListener('input', () => {
      const q = qaGroupSearch.value.trim().toLowerCase();
      if (!q) { qaGroupDD.style.display = 'none'; return; }
      const f = groupsCache.filter(g => (g.name || g.code || '').toLowerCase().includes(q));
      if (!f.length) {
        qaGroupDD.innerHTML = '<div class="cal-dd-item" style="color:#555;cursor:default">Brak wyników</div>';
      } else {
        qaGroupDD.innerHTML = f.map(g => '<div class="cal-dd-item" data-id="' + g.id + '">' + esc(g.name || g.code || g.id) + '</div>').join('');
        qaGroupDD.querySelectorAll('[data-id]').forEach(item => {
          item.onclick = () => {
            qaGroupSearch.value = item.textContent;
            qaGroupId.value = item.dataset.id;
            qaGroupDD.style.display = 'none';
          };
        });
      }
      qaGroupDD.style.display = 'block';
    });
    document.addEventListener('click', e => {
      if (!qaGroupSearch.contains(e.target) && !qaGroupDD.contains(e.target)) qaGroupDD.style.display = 'none';
    });
  }

  if (qaForm) {
    qaForm.addEventListener('submit', async e => {
      e.preventDefault();
      const gid = qaGroupId?.value;
      const date = qaDate?.value;
      const from = document.getElementById('cal-qa-from')?.value;
      const to = document.getElementById('cal-qa-to')?.value;
      if (!gid || !date || !from || !to) { if (qaStatus) qaStatus.textContent = 'Uzupełnij dane'; return; }
      if (to <= from) { if (qaStatus) qaStatus.textContent = 'Zła godzina'; return; }
      if (qaStatus) qaStatus.textContent = 'Zapisywanie...';
      try {
        await api('sessions', {
          method: 'POST',
          body: JSON.stringify({ group_id: Number(gid), starts_at: date + ' ' + from + ':00', ends_at: date + ' ' + to + ':00', status: 'scheduled' })
        });
        if (qaStatus) qaStatus.textContent = '✓';
        if (qaGroupSearch) qaGroupSearch.value = '';
        if (qaGroupId) qaGroupId.value = '';
        setTimeout(() => { if (qaStatus) qaStatus.textContent = ''; load(); }, 300);
      } catch (err) {
        if (qaStatus) qaStatus.textContent = err.message || 'Błąd';
      }
    });
  }

  // ---- Participant guard ----
  if (!CAN) {
    document.addEventListener('click', e => {
      if (e.target.closest('.cal-slot')) { e.stopImmediatePropagation(); }
    }, true);
  }

  // ---- Init ----
  load();

  // Public API
  document.addEventListener('msc:sessions:changed', () => { if (grid.isConnected) load(); });
  window.CAL_API = { reload: load };
})();
