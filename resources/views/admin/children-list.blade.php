@extends('layouts.app')

@section('header', 'Zarządzanie dziećmi')
@section('breadcrumb-parent', 'Zawodnicy')
@section('breadcrumb-parent-url', '/admin/children')

@push('styles')
<style>
/* ================================================
   Admin Children List — Design System
   ================================================ */
.ac-page { max-width: 960px; margin: 0 auto; }

/* ---- Toolbar ---- */
.ac-toolbar {
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 16px 20px;
    margin-bottom: 16px;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    align-items: center;
}
.ac-search-wrap { flex: 1; min-width: 200px; position: relative; }
.ac-search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-tertiary);
    pointer-events: none;
}
.ac-input {
    width: 100%;
    padding: 10px 14px 10px 36px;
    border-radius: var(--r-sm);
    border: 1px solid var(--border);
    background: var(--bg);
    color: var(--text);
    font-size: 13px;
    font-family: inherit;
    transition: border-color var(--ease);
}
.ac-input:focus { border-color: var(--accent); outline: none; box-shadow: 0 0 0 2px var(--accent-muted); }
.ac-input::placeholder { color: var(--text-tertiary); }
.ac-filters { display: flex; gap: 8px; }
.ac-select {
    padding: 9px 28px 9px 12px;
    border-radius: var(--r-sm);
    border: 1px solid var(--border);
    background: var(--bg);
    color: var(--text);
    font-size: 12px;
    font-family: inherit;
    min-width: 130px;
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='%23555' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
    transition: border-color var(--ease);
}
.ac-select:focus { border-color: var(--accent); outline: none; }
.ac-btn {
    height: 36px;
    padding: 0 18px;
    border-radius: var(--r-sm);
    border: none;
    cursor: pointer;
    font-size: 12px;
    font-weight: 600;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all var(--ease);
    white-space: nowrap;
}
.ac-btn-primary { background: var(--accent); color: #000; }
.ac-btn-primary:hover { filter: brightness(1.12); box-shadow: 0 2px 12px var(--accent-glow); }
.ac-btn-ghost { background: rgba(255,255,255,.04); color: var(--text-secondary); border: 1px solid var(--border); }
.ac-btn-ghost:hover { border-color: var(--text-tertiary); color: var(--text); background: rgba(255,255,255,.06); }
.ac-btn-sm { height: 28px; padding: 0 10px; font-size: 11px; border-radius: var(--r-xs); }
.ac-btn-danger { background: var(--red-muted); color: var(--red); border: 1px solid var(--red-muted); }
.ac-btn-danger:hover { background: rgba(239,68,68,.15); border-color: var(--red); }

/* ---- Form card ---- */
.ac-form-card {
    background: var(--bg-elevated);
    border: 1px solid var(--accent-muted);
    border-radius: var(--r-lg);
    padding: 22px;
    margin-bottom: 16px;
}
.ac-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 160px;
    gap: 12px;
    margin-bottom: 12px;
}
.ac-field { margin-bottom: 0; }
.ac-field label {
    display: block;
    font-size: 10px;
    font-weight: 600;
    color: var(--text-tertiary);
    text-transform: uppercase;
    letter-spacing: .7px;
    margin-bottom: 5px;
}
.ac-field input,
.ac-field select,
.ac-field textarea {
    width: 100%;
    padding: 9px 12px;
    border-radius: var(--r-sm);
    border: 1px solid var(--border);
    background: var(--bg);
    color: var(--text);
    font-size: 13px;
    font-family: inherit;
    transition: border-color var(--ease);
    box-sizing: border-box;
}
.ac-field input:focus, .ac-field select:focus, .ac-field textarea:focus {
    border-color: var(--accent);
    outline: none;
    box-shadow: 0 0 0 2px var(--accent-muted);
}
.ac-field textarea { resize: vertical; }
.ac-form-actions { display: flex; gap: 8px; margin-top: 14px; }

/* ---- Count ---- */
.ac-count {
    font-size: 12px;
    color: var(--text-tertiary);
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 6px;
}

/* ---- List ---- */
.ac-list { display: flex; flex-direction: column; gap: 8px; }
.ac-loading { text-align: center; color: var(--text-tertiary); padding: 40px; font-size: 13px; }
.ac-empty { text-align: center; color: var(--text-tertiary); padding: 40px; font-size: 13px; }

/* ---- Row ---- */
.ac-row {
    display: flex;
    align-items: center;
    gap: 14px;
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    padding: 14px 18px;
    transition: all var(--ease);
}
.ac-row:hover { border-color: var(--border-hover); background: var(--bg-hover); }
.ac-row.inactive { opacity: 0.45; }
.ac-avatar {
    width: 42px;
    height: 42px;
    border-radius: var(--r-md);
    background: var(--accent-muted);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 700;
    color: var(--accent);
    flex-shrink: 0;
    letter-spacing: .5px;
}
.ac-info { flex: 1; min-width: 0; }
.ac-name { font-weight: 700; font-size: 14px; color: var(--text); letter-spacing: -.1px; }
.ac-name a { color: inherit; text-decoration: none; transition: color var(--ease); }
.ac-name a:hover { color: var(--accent); }
.ac-meta { font-size: 12px; color: var(--text-tertiary); margin-top: 2px; }
.ac-meta a { color: var(--text-secondary); text-decoration: none; transition: color var(--ease); }
.ac-meta a:hover { color: var(--accent); }
.ac-groups { display: flex; flex-wrap: wrap; gap: 4px; flex-shrink: 0; max-width: 280px; }
.ac-pill {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: var(--r-sm);
    font-size: 10px;
    font-weight: 600;
    color: var(--text);
    background: rgba(255,255,255,.04);
    border-left: 3px solid var(--accent);
    white-space: nowrap;
}
.ac-enroll-wrap { display: flex; gap: 4px; align-items: center; flex-shrink: 0; }
.ac-enroll-wrap select {
    padding: 5px 22px 5px 8px;
    font-size: 11px;
    border-radius: 8px;
    border: 1px solid var(--border);
    background: var(--bg);
    color: var(--text-secondary);
    max-width: 130px;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8' fill='%23555' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 8px center;
}
.ac-actions { display: flex; gap: 4px; flex-shrink: 0; }
.ac-badge { font-size: 10px; padding: 2px 8px; border-radius: var(--r-xs); font-weight: 600; }
.ac-badge-inactive { background: var(--red-muted); color: var(--red); }
.hidden { display: none !important; }

/* ---- Mobile ---- */
@media (max-width: 768px) {
    .ac-toolbar { flex-direction: column; padding: 14px; }
    .ac-search-wrap { min-width: 100%; }
    .ac-filters { width: 100%; }
    .ac-select { flex: 1; }
    .ac-form-grid { grid-template-columns: 1fr 1fr; }
    .ac-row { flex-wrap: wrap; padding: 12px 14px; gap: 10px; }
    .ac-groups { max-width: 100%; }
    .ac-enroll-wrap { width: 100%; }
    .ac-enroll-wrap select { flex: 1; max-width: none; }
}
@media (max-width: 480px) {
    .ac-form-grid { grid-template-columns: 1fr; }
    .ac-avatar { width: 36px; height: 36px; border-radius: 10px; font-size: 12px; }
    .ac-name { font-size: 13px; }
}

/* Deactivation confirmation modal */
.deact-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.6); z-index: 999; display: flex; align-items: center; justify-content: center; padding: 20px; }
.deact-modal { background: #1a1a1f; border-radius: 16px; width: 100%; max-width: 420px; padding: 28px; text-align: center; box-shadow: 0 24px 64px rgba(0,0,0,.5); border: 1px solid rgba(255,255,255,.08); }
.deact-icon { font-size: 40px; margin-bottom: 12px; }
.deact-title { font-size: 18px; font-weight: 700; color: #fff; margin-bottom: 8px; }
.deact-desc { font-size: 13px; color: #999; margin-bottom: 20px; line-height: 1.5; }
.deact-name { color: #f87171; font-weight: 600; }
.deact-timer { font-size: 12px; color: #666; margin-bottom: 12px; }
.deact-actions { display: flex; gap: 10px; justify-content: center; }
.deact-confirm { padding: 10px 28px; border-radius: 10px; border: none; font-weight: 700; font-size: 13px; cursor: pointer; transition: all .2s; }
.deact-confirm.deact-off { background: rgba(239,68,68,.15); color: #f87171; border: 1px solid rgba(239,68,68,.3); }
.deact-confirm.deact-off:hover:not(:disabled) { background: rgba(239,68,68,.3); }
.deact-confirm.deact-on { background: rgba(34,197,94,.15); color: #4ade80; border: 1px solid rgba(34,197,94,.3); }
.deact-confirm.deact-on:hover:not(:disabled) { background: rgba(34,197,94,.3); }
.deact-confirm:disabled { opacity: 0.4; cursor: not-allowed; }
.deact-cancel { padding: 10px 28px; border-radius: 10px; border: 1px solid rgba(255,255,255,.1); background: rgba(255,255,255,.06); color: #ccc; font-size: 13px; cursor: pointer; font-weight: 600; }
.deact-cancel:hover { background: rgba(255,255,255,.1); color: #fff; }
</style>
@endpush

@section('content')
<div class="ac-page">
    <div class="ac-toolbar">
        <div class="ac-search-wrap">
            <span class="ac-search-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <input type="text" id="ac-search" class="ac-input" placeholder="Szukaj po imieniu, nazwisku lub rodzicu…">
        </div>
        <div class="ac-filters">
            <select id="ac-filter-group" class="ac-select">
                <option value="">Wszystkie grupy</option>
            </select>
            <select id="ac-filter-active" class="ac-select">
                <option value="" selected>Wszyscy</option>
                <option value="1">Aktywni</option>
                <option value="0">Nieaktywni</option>
            </select>
        </div>
        @if($isAdmin)
        <button class="ac-btn ac-btn-primary" id="ac-add-btn">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Dodaj zawodnika
        </button>
        @endif
    </div>

    @if($isAdmin)
    <div id="ac-form-wrap" class="ac-form-card hidden">
        <form id="ac-form" autocomplete="off">
            <input type="hidden" name="id" value="">
            <div class="ac-form-grid">
                <div class="ac-field">
                    <label>Rodzic</label>
                    <select name="parent_id" required id="ac-parent-select">
                        <option value="">— wybierz rodzica —</option>
                    </select>
                </div>
                <div class="ac-field">
                    <label>Imię</label>
                    <input type="text" name="first_name" required placeholder="Imię dziecka">
                </div>
                <div class="ac-field">
                    <label>Nazwisko</label>
                    <input type="text" name="last_name" required placeholder="Nazwisko">
                </div>
                <div class="ac-field">
                    <label>Data urodzenia</label>
                    <input type="date" name="birth_date">
                </div>
            </div>
            <div class="ac-field" style="margin-bottom:0">
                <label>Notatki</label>
                <textarea name="notes" rows="2" placeholder="Alergie, uwagi zdrowotne…"></textarea>
            </div>
            <div class="ac-form-actions">
                <button type="submit" class="ac-btn ac-btn-primary" id="ac-save-btn">Zapisz</button>
                <button type="button" class="ac-btn ac-btn-ghost" id="ac-cancel-btn">Anuluj</button>
            </div>
        </form>
    </div>
    @endif

    <div class="ac-count" id="ac-count"></div>

    <div id="ac-list" class="ac-list">
        <div class="ac-loading">Ładowanie…</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;
    const IS_ADMIN = {{ $isAdmin ? 'true' : 'false' }};
    const hdr = { 'Accept': 'application/json', 'Content-Type': 'application/json' };
    if (CSRF) hdr['X-CSRF-TOKEN'] = CSRF;

    let allGroups = [];
    let allUsers = [];
    let debounceTimer = null;

    // === API helper ===
    async function api(url, opts = {}) {
        const headers = { ...hdr };
        if (opts.body && typeof opts.body === 'object' && !(opts.body instanceof FormData)) {
            opts.body = JSON.stringify(opts.body);
        }
        const res = await fetch('/api' + url, { credentials: 'same-origin', ...opts, headers });
        const json = await res.json();
        if (!res.ok) throw new Error(json.message || 'Błąd');
        return json;
    }

    // === Load groups for filters and enroll dropdown ===
    async function loadGroups() {
        try {
            allGroups = await api('/groups');
            const sel = document.getElementById('ac-filter-group');
            allGroups.forEach(g => {
                const o = document.createElement('option');
                o.value = g.id;
                o.textContent = (g.class_type_name || '') + ' – ' + g.name;
                sel.appendChild(o);
            });
        } catch (_) {}
    }

    // === Load users for parent dropdown (admin only) ===
    async function loadUsers() {
        if (!IS_ADMIN) return;
        try {
            allUsers = await api('/users');
            const sel = document.getElementById('ac-parent-select');
            allUsers.forEach(u => {
                const o = document.createElement('option');
                o.value = u.id;
                o.textContent = (u.full_name || u.email) + ' (' + u.email + ')';
                sel.appendChild(o);
            });
        } catch (_) {}
    }

    // === Load children ===
    async function loadChildren() {
        const list = document.getElementById('ac-list');
        const countEl = document.getElementById('ac-count');
        const s = document.getElementById('ac-search').value.trim();
        const groupId = document.getElementById('ac-filter-group').value;
        const active = document.getElementById('ac-filter-active').value;

        let qs = '?';
        if (s) qs += 's=' + encodeURIComponent(s) + '&';
        if (groupId) qs += 'group_id=' + groupId + '&';
        if (active !== '') qs += 'active=' + active + '&';

        try {
            const children = await api('/children/admin' + qs);
            countEl.innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="vertical-align:-2px"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg> Znaleziono: ' + children.length;
            list.innerHTML = '';
            if (!children.length) {
                list.innerHTML = '<div class="ac-empty">Brak wyników.</div>';
                return;
            }
            children.forEach(ch => renderRow(list, ch));
        } catch (e) {
            list.innerHTML = '<div class="ac-loading" style="color:#f87171">' + e.message + '</div>';
        }
    }

    function renderRow(container, ch) {
        const initials = (ch.first_name?.[0] || '') + (ch.last_name?.[0] || '');
        const row = document.createElement('div');
        row.className = 'ac-row' + (!ch.is_active ? ' inactive' : '');
        row.dataset.id = ch.id;

        // Avatar
        const avatar = document.createElement('div');
        avatar.className = 'ac-avatar';
        avatar.textContent = initials;
        row.appendChild(avatar);

        // Info
        const info = document.createElement('div');
        info.className = 'ac-info';
        const nameLink = `<a href="/admin/children/${ch.id}">${ch.first_name} ${ch.last_name}</a>`;
        const agePart = ch.age != null ? ` (${ch.age} lat)` : '';
        const inactiveBadge = !ch.is_active ? ' <span class="ac-badge ac-badge-inactive">Nieaktywny</span>' : '';
        info.innerHTML = `<div class="ac-name">${nameLink}${agePart}${inactiveBadge}</div>`;
        info.innerHTML += `<div class="ac-meta">Rodzic: <a href="/profile/${ch.parent_id}">${ch.parent_name || '—'}</a></div>`;
        row.appendChild(info);

        // Groups pills
        const groupsDiv = document.createElement('div');
        groupsDiv.className = 'ac-groups';
        (ch.groups || []).forEach(g => {
            const pill = document.createElement('span');
            pill.className = 'ac-pill';
            pill.style.borderLeftColor = g.color || '#D4AF37';
            pill.textContent = g.group_name || g.class_type || '?';
            groupsDiv.appendChild(pill);
        });
        row.appendChild(groupsDiv);

        // Quick enroll
        const enrollWrap = document.createElement('div');
        enrollWrap.className = 'ac-enroll-wrap';
        const enrollSel = document.createElement('select');
        enrollSel.innerHTML = '<option value="">+ Grupa</option>';
        const currentGroupIds = (ch.groups || []).map(g => g.group_id);
        allGroups.filter(g => !currentGroupIds.includes(g.id)).forEach(g => {
            const o = document.createElement('option');
            o.value = g.id;
            o.textContent = g.name;
            enrollSel.appendChild(o);
        });
        enrollSel.addEventListener('change', async () => {
            if (!enrollSel.value) return;
            try {
                await api(`/children/${ch.id}/enroll`, { method: 'POST', body: { group_id: Number(enrollSel.value) } });
                loadChildren();
            } catch (e) { alert(e.message); }
        });
        enrollWrap.appendChild(enrollSel);
        row.appendChild(enrollWrap);

        // Admin actions
        if (IS_ADMIN) {
            const actions = document.createElement('div');
            actions.className = 'ac-actions';

            const editBtn = document.createElement('button');
            editBtn.className = 'ac-btn ac-btn-ghost ac-btn-sm';
            editBtn.innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>';
            editBtn.title = 'Edytuj';
            editBtn.addEventListener('click', () => openEditForm(ch));
            actions.appendChild(editBtn);

            const toggleBtn = document.createElement('button');
            toggleBtn.className = 'ac-btn ac-btn-sm ' + (ch.is_active ? 'ac-btn-danger' : 'ac-btn-primary');
            toggleBtn.innerHTML = ch.is_active
                ? '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>'
                : '<svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><polygon points="5,3 19,12 5,21"/></svg>';
            toggleBtn.title = ch.is_active ? 'Dezaktywuj' : 'Aktywuj';
            toggleBtn.addEventListener('click', () => {
                showDeactivateModal(ch);
            });
            actions.appendChild(toggleBtn);

            const deleteBtn = document.createElement('button');
            deleteBtn.className = 'ac-btn ac-btn-sm ac-btn-danger';
            deleteBtn.textContent = '🗑';
            deleteBtn.title = 'Usuń trwale';
            deleteBtn.addEventListener('click', () => {
                showDeleteModal(ch);
            });
            actions.appendChild(deleteBtn);

            row.appendChild(actions);
        }

        container.appendChild(row);
    }

    // === Form: add / edit child (admin only) ===
    function openEditForm(ch) {
        const wrap = document.getElementById('ac-form-wrap');
        const form = document.getElementById('ac-form');
        if (!wrap || !form) return;
        form.querySelector('[name=id]').value = ch.id;
        form.querySelector('[name=parent_id]').value = ch.parent_id;
        form.querySelector('[name=first_name]').value = ch.first_name;
        form.querySelector('[name=last_name]').value = ch.last_name;
        form.querySelector('[name=birth_date]').value = ch.birth_date || '';
        form.querySelector('[name=notes]').value = ch.notes || '';
        wrap.classList.remove('hidden');
    }

    if (IS_ADMIN) {
        document.getElementById('ac-add-btn')?.addEventListener('click', () => {
            const form = document.getElementById('ac-form');
            form.reset();
            form.querySelector('[name=id]').value = '';
            document.getElementById('ac-form-wrap').classList.remove('hidden');
        });

        document.getElementById('ac-cancel-btn')?.addEventListener('click', () => {
            document.getElementById('ac-form-wrap').classList.add('hidden');
        });

        document.getElementById('ac-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const fd = Object.fromEntries(new FormData(e.target));
            const id = fd.id; delete fd.id;
            if (!fd.birth_date) delete fd.birth_date;
            if (fd.parent_id) fd.parent_id = Number(fd.parent_id);

            try {
                if (id) {
                    await api(`/children/admin/${id}`, { method: 'PUT', body: fd });
                } else {
                    await api('/children/admin', { method: 'POST', body: fd });
                }
                document.getElementById('ac-form-wrap').classList.add('hidden');
                loadChildren();
            } catch (e) { alert(e.message); }
        });
    }

    // === Deactivation confirmation modal ===
    function showDeactivateModal(ch) {
        const isDeactivating = ch.is_active;
        const WAIT_SECONDS = 3;

        const overlay = document.createElement('div');
        overlay.className = 'deact-overlay';

        const modal = document.createElement('div');
        modal.className = 'deact-modal';
        modal.innerHTML = `
            <div class="deact-icon">${isDeactivating ? '⚠️' : '✅'}</div>
            <div class="deact-title">${isDeactivating ? 'Dezaktywacja zawodnika' : 'Aktywacja zawodnika'}</div>
            <div class="deact-desc">
                ${isDeactivating
                    ? 'Czy na pewno chcesz dezaktywować konto zawodnika <span class="deact-name">' + ch.first_name + ' ' + ch.last_name + '</span>?<br>Zawodnik zostanie usunięty z aktywnych list.'
                    : 'Czy na pewno chcesz ponownie aktywować zawodnika <span class="deact-name">' + ch.first_name + ' ' + ch.last_name + '</span>?'}
            </div>
            <div class="deact-timer" id="deact-timer">Poczekaj ${WAIT_SECONDS}s aby potwierdzić...</div>
            <div class="deact-actions">
                <button class="deact-cancel" id="deact-cancel-btn">Anuluj</button>
                <button class="deact-confirm ${isDeactivating ? 'deact-off' : 'deact-on'}" id="deact-confirm-btn" disabled>
                    ${isDeactivating ? 'Dezaktywuj' : 'Aktywuj'} (<span id="deact-countdown">${WAIT_SECONDS}</span>)
                </button>
            </div>
        `;
        overlay.appendChild(modal);
        document.body.appendChild(overlay);

        const confirmBtn = modal.querySelector('#deact-confirm-btn');
        const countdownSpan = modal.querySelector('#deact-countdown');
        const timerText = modal.querySelector('#deact-timer');
        let remaining = WAIT_SECONDS;

        const interval = setInterval(() => {
            remaining--;
            countdownSpan.textContent = remaining;
            if (remaining <= 0) {
                clearInterval(interval);
                confirmBtn.disabled = false;
                confirmBtn.textContent = isDeactivating ? 'Dezaktywuj' : 'Aktywuj';
                timerText.textContent = 'Możesz teraz potwierdzić.';
                timerText.style.color = isDeactivating ? '#f87171' : '#4ade80';
            }
        }, 1000);

        modal.querySelector('#deact-cancel-btn').addEventListener('click', () => {
            clearInterval(interval);
            overlay.remove();
        });

        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) { clearInterval(interval); overlay.remove(); }
        });

        confirmBtn.addEventListener('click', async () => {
            confirmBtn.disabled = true;
            confirmBtn.textContent = 'Przetwarzanie...';
            try {
                await api(`/children/admin/${ch.id}/deactivate`, { method: 'POST' });
                overlay.remove();
                loadChildren();
            } catch (e) {
                alert(e.message);
                overlay.remove();
            }
        });
    }

    // === Delete confirmation modal ===
    function showDeleteModal(ch) {
        const WAIT_SECONDS = 5;

        const overlay = document.createElement('div');
        overlay.className = 'deact-overlay';

        const modal = document.createElement('div');
        modal.className = 'deact-modal';
        modal.innerHTML = `
            <div class="deact-icon">🗑️</div>
            <div class="deact-title">Trwałe usunięcie zawodnika</div>
            <div class="deact-desc">
                Czy na pewno chcesz <strong style="color:#f87171">trwale usunąć</strong> zawodnika
                <span class="deact-name">${ch.first_name} ${ch.last_name}</span>?<br><br>
                Zostaną usunięte wszystkie dane: zapisy do grup, obecności i historia.
                <strong>Tej operacji nie można cofnąć!</strong>
            </div>
            <div class="deact-timer" id="deact-timer-del">Poczekaj ${WAIT_SECONDS}s aby potwierdzić...</div>
            <div class="deact-actions">
                <button class="deact-cancel" id="deact-cancel-del">Anuluj</button>
                <button class="deact-confirm deact-off" id="deact-confirm-del" disabled>
                    Usuń trwale (<span id="deact-countdown-del">${WAIT_SECONDS}</span>)
                </button>
            </div>
        `;
        overlay.appendChild(modal);
        document.body.appendChild(overlay);

        const confirmBtn = modal.querySelector('#deact-confirm-del');
        const countdownSpan = modal.querySelector('#deact-countdown-del');
        const timerText = modal.querySelector('#deact-timer-del');
        let remaining = WAIT_SECONDS;

        const interval = setInterval(() => {
            remaining--;
            countdownSpan.textContent = remaining;
            if (remaining <= 0) {
                clearInterval(interval);
                confirmBtn.disabled = false;
                confirmBtn.textContent = 'Usuń trwale';
                timerText.textContent = 'Możesz teraz potwierdzić usunięcie.';
                timerText.style.color = '#f87171';
            }
        }, 1000);

        modal.querySelector('#deact-cancel-del').addEventListener('click', () => {
            clearInterval(interval);
            overlay.remove();
        });

        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) { clearInterval(interval); overlay.remove(); }
        });

        confirmBtn.addEventListener('click', async () => {
            confirmBtn.disabled = true;
            confirmBtn.textContent = 'Usuwanie...';
            try {
                await api(`/children/admin/${ch.id}`, { method: 'DELETE' });
                overlay.remove();
                loadChildren();
            } catch (e) {
                alert(e.message);
                overlay.remove();
            }
        });
    }

    // === Search + filters ===
    document.getElementById('ac-search').addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(loadChildren, 300);
    });
    document.getElementById('ac-filter-group').addEventListener('change', loadChildren);
    document.getElementById('ac-filter-active').addEventListener('change', loadChildren);

    // === Init ===
    (async () => {
        await loadGroups();
        if (IS_ADMIN) await loadUsers();
        loadChildren();
    })();
})();
</script>
@endpush
