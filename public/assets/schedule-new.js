/* =============================================
   schedule-new.js — Calendar with day/week/month/agenda
   ============================================= */
(function () {
  'use strict';
  const C = window.CAL_CFG || {};
  const ROOT = (C.root || '/api/').replace(/\/?$/, '/');
  const NONCE = C.nonce || '';
  const CAN = !!C.canManage;
  const H_FROM = C.hours?.from ?? 8;
  const H_TO = C.hours?.to ?? 20;
  const CHILDREN = Array.isArray(C.children) ? C.children : [];
  const IS_PARENT = CHILDREN.length > 0;

  const grid = document.getElementById('cal-grid');
  const rangeEl = document.getElementById('cal-range');
  const statusEl = document.getElementById('cal-status');
  const viewBtns = document.querySelectorAll('.cal-view-btn');
  if (!grid) return;

  const fmtFull = new Intl.DateTimeFormat('pl-PL', { weekday: 'long', day: 'numeric', month: 'long' });
  const fmtWeekday = new Intl.DateTimeFormat('pl-PL', { weekday: 'short' });
  const fmtTime = new Intl.DateTimeFormat('pl-PL', { hour: '2-digit', minute: '2-digit' });
  const fmtMonth = new Intl.DateTimeFormat('pl-PL', { month: 'long', year: 'numeric' });

  // State
  let mode = window.innerWidth <= 640 ? 'agenda' : 'week';
  let weekStart = getWeekStart(new Date());
  let dayDate = new Date(); dayDate.setHours(0, 0, 0, 0);
  let monthDate = new Date(dayDate);
  let groupsCache = [];
  let lastEvents = [];
  let activeChildFilter = '';

  viewBtns.forEach(b => b.classList.toggle('is-active', b.dataset.mode === mode));

  // ---- Helpers ----
  function iso(d) {
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
  }
  function getWeekStart(d) {
    const x = new Date(d); x.setHours(0, 0, 0, 0);
    x.setDate(x.getDate() - ((x.getDay() + 6) % 7));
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
    statusEl.style.display = msg ? '' : 'none';
  }

  function el(tag, cls) {
    const e = document.createElement(tag);
    if (cls) e.className = cls;
    return e;
  }
  function esc(s) { const d = document.createElement('div'); d.textContent = s; return d.innerHTML; }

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

  // ---- Build WEEK/DAY grid ----
  function buildGrid() {
    grid.innerHTML = '';
    grid.className = 'cal-grid';
    const hrs = hours();
    const days = mode === 'week'
      ? Array.from({ length: 7 }, (_, i) => addDays(weekStart, i))
      : [dayDate];
    const cols = '56px repeat(' + days.length + ', 1fr)';
    const todayISO = iso(new Date());

    const hRow = el('div', 'cal-row cal-row-head' + (mode === 'day' ? ' is-day' : ''));
    hRow.style.gridTemplateColumns = cols;
    hRow.appendChild(el('div', 'cal-cell cal-cell-gutter cal-head-gutter'));
    days.forEach(d => {
      const isToday = iso(d) === todayISO;
      const hd = el('div', 'cal-cell cal-day-hd' + (isToday ? ' is-today' : ''));
      hd.innerHTML = cap(fmtWeekday.format(d)) + '<span class="cal-day-num">' + d.getDate() + '</span>';
      hRow.appendChild(hd);
    });
    grid.appendChild(hRow);

    hrs.forEach(h => {
      const row = el('div', 'cal-row cal-row-body' + (mode === 'day' ? ' is-day' : ''));
      row.style.gridTemplateColumns = cols;
      const tc = el('div', 'cal-cell cal-cell-gutter cal-time');
      tc.textContent = pad(h) + ':00';
      row.appendChild(tc);
      days.forEach(d => {
        const slot = el('div', 'cal-cell cal-slot');
        slot.dataset.day = iso(d);
        slot.dataset.hour = h;
        row.appendChild(slot);
      });
      grid.appendChild(row);
    });

    if (rangeEl) {
      rangeEl.textContent = mode === 'week'
        ? cap(fmtFull.format(weekStart)) + ' — ' + cap(fmtFull.format(addDays(weekStart, 6)))
        : cap(fmtFull.format(dayDate));
    }
  }

  // ---- Build MONTH grid ----
  function buildMonth() {
    grid.innerHTML = '';
    grid.className = 'cal-grid cal-grid-month';
    const todayISO = iso(new Date());
    const y = monthDate.getFullYear(), m = monthDate.getMonth();
    const firstDay = new Date(y, m, 1);
    const lastDay = new Date(y, m + 1, 0);
    const startDow = (firstDay.getDay() + 6) % 7;

    // Header row
    const hRow = el('div', 'cal-month-head');
    ['Pon', 'Wt', 'Śr', 'Czw', 'Pt', 'Sob', 'Nd'].forEach(n => {
      const cell = el('div', 'cal-month-hd');
      cell.textContent = n;
      hRow.appendChild(cell);
    });
    grid.appendChild(hRow);

    // Weeks
    let day = new Date(firstDay);
    day.setDate(day.getDate() - startDow);

    while (day <= lastDay || day.getDay() !== 1) {
      const row = el('div', 'cal-month-row');
      for (let i = 0; i < 7; i++) {
        const cell = el('div', 'cal-month-cell');
        const dayISO = iso(day);
        cell.dataset.day = dayISO;
        const isOther = day.getMonth() !== m;
        const isToday = dayISO === todayISO;
        if (isOther) cell.classList.add('is-other');
        if (isToday) cell.classList.add('is-today');

        const num = el('div', 'cal-month-num');
        num.textContent = day.getDate();
        cell.appendChild(num);

        const evWrap = el('div', 'cal-month-events');
        cell.appendChild(evWrap);
        row.appendChild(cell);
        day = addDays(day, 1);
      }
      grid.appendChild(row);
      if (day > lastDay && day.getDay() === 1) break;
    }

    if (rangeEl) rangeEl.textContent = cap(fmtMonth.format(monthDate));
  }

  // ---- Build AGENDA (mobile) ----
  function buildAgenda() {
    grid.innerHTML = '';
    grid.className = 'cal-grid cal-grid-agenda';
    if (rangeEl) rangeEl.textContent = cap(fmtFull.format(dayDate));
  }

  // ---- Place events (week/day) ----
  function placeEventsGrid(rows) {
    if (!Array.isArray(rows)) return;
    rows.forEach(r => {
      const s = new Date(String(r.start).replace(' ', 'T'));
      const e = r.end ? new Date(String(r.end).replace(' ', 'T')) : null;
      const dayISO = iso(s);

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
      box.dataset.eventJson = JSON.stringify(r);

      if (durH > 1) {
        box.classList.add('cal-event-abs');
        const slotH = slot.offsetHeight || 54;
        box.style.height = (durH * slotH - 6) + 'px';
        box.style.top = topPct + '%';
      } else if (mins > 0) {
        box.style.marginTop = topPct + '%';
      }

      const title = r.class_type_name || r.title || r.group_name || '';
      const time = fmtTime.format(s) + (e ? '–' + fmtTime.format(e) : '');
      const coach = r.coach ? ' · ' + r.coach : '';
      const childTag = r.child_name ? '<div class="cal-event-child">' + esc(r.child_name) + '</div>' : '';

      box.innerHTML =
        '<div class="cal-event-title">' + esc(title) + '</div>' +
        childTag +
        '<div class="cal-event-meta">' + time + coach + '</div>' +
        (CAN ? '<button type="button" class="cal-event-del" title="Usuń">×</button>' : '');

      applyEventColor(box, r.color);
      slot.appendChild(box);
    });
  }

  // ---- Place events (month) ----
  function placeEventsMonth(rows) {
    if (!Array.isArray(rows)) return;
    const byDay = {};
    rows.forEach(r => {
      const s = new Date(String(r.start).replace(' ', 'T'));
      const d = iso(s);
      (byDay[d] = byDay[d] || []).push(r);
    });

    Object.entries(byDay).forEach(([d, evts]) => {
      const cell = grid.querySelector('.cal-month-cell[data-day="' + d + '"]');
      if (!cell) return;
      const wrap = cell.querySelector('.cal-month-events');
      const max = 3;
      evts.slice(0, max).forEach(r => {
        const dot = el('div', 'cal-month-evt');
        dot.style.borderLeftColor = r.color || '#D4AF37';
        dot.dataset.eventJson = JSON.stringify(r);
        const s = new Date(String(r.start).replace(' ', 'T'));
        dot.innerHTML = '<span class="cal-month-evt-time">' + fmtTime.format(s) + '</span> ' +
          '<span class="cal-month-evt-title">' + esc(r.class_type_name || r.group_name || '') + '</span>' +
          (r.child_name ? ' <span class="cal-month-evt-child">' + esc(r.child_name) + '</span>' : '');
        wrap.appendChild(dot);
      });
      if (evts.length > max) {
        const more = el('div', 'cal-month-more');
        more.textContent = '+' + (evts.length - max) + ' więcej';
        wrap.appendChild(more);
      }
    });
  }

  // ---- Build agenda events ----
  function placeEventsAgenda(rows) {
    grid.innerHTML = '';
    if (!rows || !rows.length) {
      grid.innerHTML = '<div class="cal-agenda-empty">Brak zajęć na ten dzień</div>';
      return;
    }
    const sorted = [...rows].sort((a, b) => new Date(a.start) - new Date(b.start));
    sorted.forEach(r => {
      const s = new Date(String(r.start).replace(' ', 'T'));
      const e = r.end ? new Date(String(r.end).replace(' ', 'T')) : null;
      const dISO = iso(s);
      if (dISO !== iso(dayDate)) return;

      const card = el('div', 'cal-agenda-card');
      card.dataset.eventJson = JSON.stringify(r);
      const dur = e ? Math.round((e - s) / 60000) : 60;

      card.innerHTML =
        '<div class="cal-agenda-time">' +
          '<div class="cal-agenda-hour">' + fmtTime.format(s) + '</div>' +
          '<div class="cal-agenda-dur">' + dur + ' min</div>' +
        '</div>' +
        '<div class="cal-agenda-color" style="background:' + (r.color || '#D4AF37') + '"></div>' +
        '<div class="cal-agenda-info">' +
          '<div class="cal-agenda-title">' + esc(r.class_type_name || r.group_name || 'Zajęcia') + '</div>' +
          '<div class="cal-agenda-sub">' + esc(r.group_name || '') + (r.coach ? ' · ' + esc(r.coach) : '') + '</div>' +
          (r.child_name ? '<div class="cal-agenda-child">' + esc(r.child_name) + '</div>' : '') +
        '</div>';
      grid.appendChild(card);
    });
  }

  // ---- Event color helper ----
  function applyEventColor(box, color) {
    if (!color) return;
    box.dataset.color = '1';
    box.style.background = color;
    box.style.borderLeftColor = color;
    const c = color.replace('#', '');
    if (c.length === 6) {
      const lum = 0.299 * parseInt(c.slice(0, 2), 16) + 0.587 * parseInt(c.slice(2, 4), 16) + 0.114 * parseInt(c.slice(4, 6), 16);
      if (lum > 150) {
        box.style.color = '#000';
        const m = box.querySelector('.cal-event-meta');
        if (m) m.style.color = 'rgba(0,0,0,.55)';
      }
    }
  }

  // ---- Load data ----
  async function load() {
    status('Ładowanie...');
    if (mode === 'month') {
      buildMonth();
    } else if (mode === 'agenda') {
      buildAgenda();
    } else {
      buildGrid();
    }

    const from = mode === 'month'
      ? iso(new Date(monthDate.getFullYear(), monthDate.getMonth(), 1 - 6))
      : mode === 'week' ? iso(weekStart) : iso(dayDate);
    const to = mode === 'month'
      ? iso(new Date(monthDate.getFullYear(), monthDate.getMonth() + 1, 6))
      : mode === 'week' ? iso(addDays(weekStart, 6)) : iso(dayDate);

    try {
      const endpoint = CAN ? 'sessions' : 'mysessions';
      let url = endpoint + '?from=' + from + '&to=' + to + '&limit=500';
      if (!CAN && activeChildFilter) url += '&child_id=' + activeChildFilter;
      let data = await api(url);
      if (CAN && Array.isArray(data)) data = data.filter(r => r.status !== 'canceled');
      lastEvents = data || [];

      if (mode === 'month') placeEventsMonth(lastEvents);
      else if (mode === 'agenda') placeEventsAgenda(lastEvents);
      else placeEventsGrid(lastEvents);

      status(lastEvents.length ? '' : (mode === 'month' ? 'Brak zajęć w tym miesiącu' : mode === 'week' ? 'Brak zajęć w tym tygodniu' : 'Brak zajęć'));
    } catch (err) {
      if (!CAN && /403/.test(err.message)) {
        status('Plan zajęć niedostępny');
      } else {
        status(err.message || 'Błąd', true);
      }
    }
  }

  // ---- Event detail popup ----
  function showEventPopup(evData) {
    closePopup();
    const s = new Date(String(evData.start).replace(' ', 'T'));
    const e = evData.end ? new Date(String(evData.end).replace(' ', 'T')) : null;
    const dur = e ? Math.round((e - s) / 60000) : 60;

    const bg = el('div', 'cal-popup-bg');
    const popup = el('div', 'cal-popup');
    popup.innerHTML =
      '<button type="button" class="cal-popup-close">×</button>' +
      '<div class="cal-popup-color" style="background:' + (evData.color || '#D4AF37') + '"></div>' +
      '<h3 class="cal-popup-title">' + esc(evData.class_type_name || evData.title || 'Zajęcia') + '</h3>' +
      '<div class="cal-popup-group">' + esc(evData.group_name || '') + '</div>' +
      (evData.child_name ? '<div class="cal-popup-child">' + esc(evData.child_name) + '</div>' : '') +
      '<div class="cal-popup-details">' +
        '<div class="cal-popup-row"><span class="cal-popup-label">Data</span><span>' + cap(fmtFull.format(s)) + '</span></div>' +
        '<div class="cal-popup-row"><span class="cal-popup-label">Godziny</span><span>' + fmtTime.format(s) + (e ? ' – ' + fmtTime.format(e) : '') + '</span></div>' +
        '<div class="cal-popup-row"><span class="cal-popup-label">Czas trwania</span><span>' + dur + ' min</span></div>' +
        (evData.coach ? '<div class="cal-popup-row"><span class="cal-popup-label">Trener</span><span>' + esc(evData.coach) + '</span></div>' : '') +
        '<div class="cal-popup-row"><span class="cal-popup-label">Status</span><span>' + (evData.status === 'scheduled' ? 'Zaplanowane' : evData.status || '—') + '</span></div>' +
      '</div>' +
      (CAN ? '<div class="cal-popup-actions"><a href="/attendance" class="cal-btn cal-btn-gold cal-popup-att-link">Przejdź do obecności</a></div>' : '');

    document.body.append(bg, popup);
    bg.onclick = closePopup;
    popup.querySelector('.cal-popup-close').onclick = closePopup;
    const escH = ev => { if (ev.key === 'Escape') { document.removeEventListener('keydown', escH); closePopup(); } };
    document.addEventListener('keydown', escH);
  }

  function closePopup() {
    document.querySelectorAll('.cal-popup, .cal-popup-bg').forEach(n => n.remove());
  }

  // ---- Confirm dialog ----
  function confirmDialog(opts) {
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
      const escH = ev => { if (ev.key === 'Escape') { document.removeEventListener('keydown', escH); done(false); } };
      document.addEventListener('keydown', escH);
    });
  }

  // ---- Add-session modal (with recurring) ----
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
      <div class="cal-field">
        <label class="cal-label">Powtarzanie</label>
        <select id="cm-repeat">
          <option value="none">Nie powtarzaj</option>
          <option value="weekly">Co tydzień</option>
          <option value="biweekly">Co 2 tygodnie</option>
        </select>
      </div>
      <div class="cal-field" id="cm-weeks-wrap" style="display:none">
        <label class="cal-label">Przez ile tygodni</label>
        <input type="number" id="cm-weeks" value="12" min="1" max="24">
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
    const repeatSelect = modal.querySelector('#cm-repeat');
    const weeksWrap = modal.querySelector('#cm-weeks-wrap');
    let allGroups = [];
    const selected = new Set();

    function close() { bg.remove(); modal.remove(); }
    bg.onclick = close;
    modal.querySelector('#cm-cancel').onclick = close;
    document.addEventListener('keydown', function escM(e) {
      if (e.key === 'Escape') { document.removeEventListener('keydown', escM); close(); }
    });

    repeatSelect.onchange = () => {
      weeksWrap.style.display = repeatSelect.value === 'none' ? 'none' : 'block';
    };

    function renderTags() {
      if (!selected.size) { groupTags.style.display = 'none'; return; }
      groupTags.style.display = 'flex';
      groupTags.innerHTML = Array.from(selected).map(id => {
        const g = allGroups.find(x => x.id == id);
        return '<span class="cal-gp-tag">' + esc(g ? (g.name || g.code) : id) + '<button data-rm="' + id + '">×</button></span>';
      }).join('');
      groupTags.querySelectorAll('[data-rm]').forEach(b => {
        b.onclick = () => { selected.delete(b.dataset.rm); renderTags(); };
      });
    }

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
          const chk = selected.has(String(g.id)) ? ' checked' : '';
          return '<div class="cal-gp-item" data-gid="' + g.id + '"><input type="checkbox"' + chk + '> ' + esc(g.name || g.code || g.id) + '</div>';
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

    modal.querySelector('#cm-save').onclick = async () => {
      if (!selected.size) { cmStatus.textContent = 'Wybierz grupę'; return; }
      const from = modal.querySelector('#cm-from').value;
      const to = modal.querySelector('#cm-to').value;
      if (!from || !to) { cmStatus.textContent = 'Uzupełnij godziny'; return; }
      if (to <= from) { cmStatus.textContent = 'Koniec musi być po starcie'; return; }
      const repeat = repeatSelect.value;
      const weeks = modal.querySelector('#cm-weeks')?.value || 12;
      cmStatus.textContent = 'Zapisywanie...';
      try {
        let totalCreated = 0;
        await Promise.all(Array.from(selected).map(async gid => {
          const res = await api('sessions', {
            method: 'POST',
            body: JSON.stringify({
              group_id: Number(gid),
              start_time: day + ' ' + from + ':00',
              end_time: day + ' ' + to + ':00',
              repeat: repeat,
              repeat_weeks: Number(weeks),
              status: 'scheduled'
            })
          });
          totalCreated += res.created || 1;
        }));
        cmStatus.textContent = '✓ Dodano ' + totalCreated + ' sesji';
        setTimeout(() => { close(); load(); }, 600);
      } catch (err) {
        cmStatus.textContent = err.message || 'Błąd';
      }
    };
  }

  // ---- Event delegation ----
  document.addEventListener('click', e => {
    // Child filter
    const childBtn = e.target.closest('.cal-child-btn');
    if (childBtn) {
      activeChildFilter = childBtn.dataset.childId || '';
      document.querySelectorAll('.cal-child-btn').forEach(b => b.classList.toggle('is-active', b === childBtn));
      load();
      return;
    }

    // Nav
    const nav = e.target.closest('[data-nav]');
    if (nav) {
      const act = nav.dataset.nav;
      if (mode === 'month') {
        if (act === 'prev') monthDate = new Date(monthDate.getFullYear(), monthDate.getMonth() - 1, 1);
        else if (act === 'next') monthDate = new Date(monthDate.getFullYear(), monthDate.getMonth() + 1, 1);
        else monthDate = new Date();
      } else if (mode === 'week') {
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
      load();
      return;
    }

    // Delete event
    const del = e.target.closest('.cal-event-del');
    if (del && CAN) {
      e.stopPropagation();
      const ev = del.closest('.cal-event');
      if (!ev) return;
      confirmDialog({ title: 'Usuń zajęcia', message: 'Na pewno usunąć?', okLabel: 'Usuń', cancelLabel: 'Anuluj', danger: true })
        .then(ok => {
          if (!ok) return;
          status('Usuwanie...');
          api('sessions/' + ev.dataset.id, { method: 'DELETE' })
            .then(() => { status(''); load(); })
            .catch(err => status(err.message, true));
        });
      return;
    }

    // Click event → popup (for all users)
    const evEl = e.target.closest('[data-event-json]');
    if (evEl && !e.target.closest('.cal-event-del')) {
      try {
        const evData = JSON.parse(evEl.dataset.eventJson);
        showEventPopup(evData);
      } catch {}
      return;
    }

    // Month cell click → go to day view
    const monthCell = e.target.closest('.cal-month-cell');
    if (monthCell && mode === 'month' && !e.target.closest('[data-event-json]')) {
      const d = monthCell.dataset.day;
      if (d) {
        dayDate = new Date(d + 'T00:00:00');
        weekStart = getWeekStart(dayDate);
        mode = 'day';
        viewBtns.forEach(b => b.classList.toggle('is-active', b.dataset.mode === 'day'));
        load();
      }
      return;
    }

    // Click empty slot → add modal (admin)
    const slot = e.target.closest('.cal-slot');
    if (slot && CAN && !e.target.closest('.cal-event')) {
      openAddModal(slot.dataset.day, Number(slot.dataset.hour));
      return;
    }
  });

  // ---- Quick-add form ----
  const qaForm = document.getElementById('cal-quick-add');
  const qaGroupSearch = document.getElementById('cal-qa-group-search');
  const qaGroupId = document.getElementById('cal-qa-group-id');
  const qaGroupDD = document.getElementById('cal-qa-group-dd');
  const qaStatus = document.getElementById('cal-qa-status');
  const qaDate = document.getElementById('cal-qa-date');
  if (qaDate) qaDate.value = iso(new Date());

  api('groups').then(g => { groupsCache = Array.isArray(g) ? g : []; }).catch(() => {});

  if (qaGroupSearch && qaGroupDD) {
    qaGroupSearch.addEventListener('input', () => {
      const q = qaGroupSearch.value.trim().toLowerCase();
      if (!q) { qaGroupDD.style.display = 'none'; return; }
      const f = groupsCache.filter(g => (g.name || g.code || '').toLowerCase().includes(q));
      qaGroupDD.innerHTML = !f.length
        ? '<div class="cal-dd-item" style="color:#555;cursor:default">Brak wyników</div>'
        : f.map(g => '<div class="cal-dd-item" data-id="' + g.id + '">' + esc(g.name || g.code || g.id) + '</div>').join('');
      qaGroupDD.querySelectorAll('[data-id]').forEach(item => {
        item.onclick = () => {
          qaGroupSearch.value = item.textContent;
          qaGroupId.value = item.dataset.id;
          qaGroupDD.style.display = 'none';
        };
      });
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
          body: JSON.stringify({ group_id: Number(gid), start_time: date + ' ' + from + ':00', end_time: date + ' ' + to + ':00', repeat: 'none' })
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

  // Guard participant clicks
  if (!CAN) {
    document.addEventListener('click', e => {
      if (e.target.closest('.cal-slot') && !e.target.closest('.cal-event')) { e.stopImmediatePropagation(); }
    }, true);
  }

  // Auto-switch to agenda on mobile resize
  let lastWidth = window.innerWidth;
  window.addEventListener('resize', () => {
    const w = window.innerWidth;
    if (w <= 640 && lastWidth > 640 && mode !== 'agenda') {
      mode = 'agenda';
      viewBtns.forEach(b => b.classList.toggle('is-active', b.dataset.mode === mode));
      load();
    } else if (w > 640 && lastWidth <= 640 && mode === 'agenda') {
      mode = 'week';
      viewBtns.forEach(b => b.classList.toggle('is-active', b.dataset.mode === mode));
      load();
    }
    lastWidth = w;
  });

  // Init
  load();

  document.addEventListener('msc:sessions:changed', () => { if (grid.isConnected) load(); });
  window.CAL_API = { reload: load };
})();