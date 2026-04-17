@extends('layouts.app')
@section('header', 'Zarządzanie użytkownikami')
@section('breadcrumb-parent', 'Zarządzanie')
@section('breadcrumb-parent-url', '/dashboard')

@push('styles')
<style>
.usr-page { max-width: 1000px; margin: 0 auto; }
.usr-section { margin-bottom: 32px; }
.usr-section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 10px; }
.usr-section-title { font-size: 17px; font-weight: 700; color: var(--text); margin: 0; display: flex; align-items: center; gap: 8px; }
.usr-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.usr-dot-warn { background: var(--yellow); }
.usr-dot-ok { background: var(--green); }
.usr-count { font-size: 12px; background: rgba(255,255,255,.08); padding: 2px 8px; border-radius: var(--r-sm); font-weight: 600; color: var(--text-secondary); }
.usr-toolbar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-bottom: 14px; }
.usr-search { flex: 1; min-width: 200px; padding: 8px 14px; border-radius: var(--r-sm); border: 1px solid var(--border); background: var(--bg); color: var(--text); font-size: 13px; font-family: inherit; transition: border-color var(--ease); }
.usr-search:focus { border-color: var(--accent); outline: none; box-shadow: 0 0 0 2px var(--accent-muted); }
.usr-search::placeholder { color: var(--text-tertiary); }
.usr-filters { display: flex; gap: 6px; flex-wrap: wrap; }
.usr-filter-btn { padding: 5px 14px; border-radius: var(--r-pill); border: 1px solid var(--border); background: transparent; color: var(--text-secondary); cursor: pointer; font-size: 12px; transition: all var(--ease); font-family: inherit; }
.usr-filter-btn:hover { border-color: var(--border-hover); color: var(--text); }
.usr-filter-btn.active { background: var(--accent); color: #000; border-color: var(--accent); font-weight: 600; }
.usr-list { display: flex; flex-direction: column; gap: 8px; }
.usr-empty { text-align: center; color: var(--text-tertiary); padding: 28px; font-size: 14px; }

/* User card */
.usr-card { background: var(--bg-elevated); border: 1px solid var(--border); border-radius: var(--r-md); padding: 14px 18px; display: flex; align-items: center; gap: 14px; transition: all var(--ease); }
.usr-card:hover { border-color: var(--border-hover); background: var(--bg-surface); }
.usr-card.pending { border-left: 3px solid var(--yellow); }
.usr-avatar { width: 42px; height: 42px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 15px; font-weight: 700; flex-shrink: 0; }
.usr-avatar.admin { background: var(--red-muted); color: var(--red); }
.usr-avatar.moderator { background: var(--blue-muted); color: var(--blue); }
.usr-avatar.user { background: var(--accent-muted); color: var(--accent); }
.usr-info { flex: 1; min-width: 0; }
.usr-name { font-weight: 600; font-size: 14px; color: var(--text); }
.usr-name a { color: inherit; text-decoration: none; }
.usr-name a:hover { text-decoration: underline; }
.usr-meta { font-size: 12px; color: var(--text-secondary); margin-top: 2px; }
.usr-role-pill { display: inline-block; padding: 2px 10px; border-radius: var(--r-sm); font-size: 11px; font-weight: 600; }
.usr-role-pill.admin { background: var(--red-muted); color: var(--red); }
.usr-role-pill.moderator { background: var(--blue-muted); color: var(--blue); }
.usr-role-pill.user { background: var(--accent-muted); color: var(--accent); }
.usr-actions { display: flex; gap: 6px; flex-shrink: 0; flex-wrap: wrap; }
.usr-btn { padding: 7px 16px; border-radius: var(--r-sm); border: none; cursor: pointer; font-size: 12px; font-weight: 600; transition: all var(--ease); white-space: nowrap; font-family: inherit; }
.usr-btn-accent { background: var(--accent); color: #000; }
.usr-btn-accent:hover { filter: brightness(1.1); }
.usr-btn-ghost { background: rgba(255,255,255,.08); color: var(--text); border: 1px solid var(--border); }
.usr-btn-ghost:hover { background: rgba(255,255,255,.12); color: var(--text); }
.usr-btn-success { background: var(--green-muted); color: var(--green); border: 1px solid rgba(34,197,94,.3); }
.usr-btn-success:hover { background: rgba(34,197,94,.25); }
.usr-btn-danger { background: var(--red-muted); color: var(--red); border: 1px solid rgba(239,68,68,.3); }
.usr-btn-danger:hover:not(:disabled) { background: rgba(239,68,68,.25); }
.usr-btn-danger:disabled { opacity: .4; cursor: not-allowed; }
.usr-btn-sm { padding: 5px 12px; font-size: 11px; }

/* Modals */
.usr-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.6); backdrop-filter: blur(4px); z-index: 999; display: flex; align-items: center; justify-content: center; padding: 20px; }
.usr-modal { background: var(--bg-elevated); border-radius: var(--r-lg); width: 100%; max-width: 520px; box-shadow: var(--shadow-lg); border: 1px solid var(--border); }
.usr-modal-sm { max-width: 400px; }
.usr-modal-header { padding: 20px 24px 14px; display: flex; justify-content: space-between; align-items: center; }
.usr-modal-header h3 { font-size: 17px; font-weight: 700; color: var(--text); margin: 0; }
.usr-modal-close { background: none; border: none; color: var(--text-secondary); font-size: 22px; cursor: pointer; padding: 0 4px; }
.usr-modal-close:hover { color: var(--text); }
.usr-modal form, .usr-role-options, .usr-role-user, #usr-danger-body { padding: 0 24px 20px; }
.usr-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.usr-field { margin-bottom: 12px; }
.usr-field label { display: block; font-size: 11px; color: var(--text-secondary); text-transform: uppercase; letter-spacing: .3px; margin-bottom: 4px; }
.usr-field input, .usr-field select { width: 100%; padding: 8px 12px; border-radius: var(--r-sm); border: 1px solid var(--border); background: var(--bg); color: var(--text); font-size: 13px; font-family: inherit; box-sizing: border-box; transition: border-color var(--ease); }
.usr-field input:focus, .usr-field select:focus { border-color: var(--accent); outline: none; box-shadow: 0 0 0 2px var(--accent-muted); }
.usr-form-actions { display: flex; gap: 8px; justify-content: flex-end; padding: 0 24px 20px; }
.usr-role-user { font-size: 14px; color: var(--text); margin-bottom: 12px; padding-top: 0; }
.usr-role-opt { display: flex; align-items: center; gap: 12px; padding: 12px 14px; border-radius: var(--r-sm); border: 1px solid var(--border); cursor: pointer; transition: all var(--ease); margin-bottom: 8px; }
.usr-role-opt:hover { background: var(--bg-hover); border-color: var(--border-hover); }
.usr-role-opt.current { border-color: var(--accent); background: var(--accent-muted); }
.usr-role-opt-icon { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
.usr-role-opt-info { flex: 1; }
.usr-role-opt-name { font-weight: 600; font-size: 13px; color: var(--text); }
.usr-role-opt-desc { font-size: 11px; color: var(--text-secondary); margin-top: 1px; }
#usr-danger-body { font-size: 13px; color: var(--text); line-height: 1.5; }
#usr-danger-body strong { color: var(--red); }
.usr-danger-timer { font-size: 12px; color: var(--text-tertiary); padding: 0 24px 8px; }
.hidden { display: none !important; }

@media (max-width: 640px) {
    .usr-card { flex-wrap: wrap; }
    .usr-actions { width: 100%; justify-content: flex-end; }
    .usr-form-grid { grid-template-columns: 1fr; }
    .usr-toolbar { flex-direction: column; }
}
</style>
@endpush

@section('content')
<div class="usr-page">

    {{-- Pending registrations --}}
    <div class="usr-section" id="usr-pending-section">
        <div class="usr-section-header">
            <h2 class="usr-section-title">
                <span class="usr-dot usr-dot-warn"></span>
                Oczekujące rejestracje
                <span class="usr-count" id="usr-pending-count">0</span>
            </h2>
        </div>
        <div id="usr-pending-list" class="usr-list">
            <div class="usr-empty">Ładowanie…</div>
        </div>
    </div>

    {{-- Active users --}}
    <div class="usr-section">
        <div class="usr-section-header">
            <h2 class="usr-section-title">
                <span class="usr-dot usr-dot-ok"></span>
                Aktywni użytkownicy
                <span class="usr-count" id="usr-active-count">0</span>
            </h2>
            <button class="usr-btn usr-btn-accent" id="usr-create-btn">+ Utwórz konto</button>
        </div>
        <div class="usr-toolbar">
            <input type="text" class="usr-search" id="usr-search" placeholder="Szukaj po imieniu, nazwisku, emailu…">
            <div class="usr-filters">
                <button class="usr-filter-btn active" data-role="all">Wszyscy</button>
                <button class="usr-filter-btn" data-role="msc_admin">Admini</button>
                <button class="usr-filter-btn" data-role="msc_moderator">Trenerzy</button>
                <button class="usr-filter-btn" data-role="msc_user">Użytkownicy</button>
            </div>
        </div>
        <div id="usr-active-list" class="usr-list">
            <div class="usr-empty">Ładowanie…</div>
        </div>
    </div>
</div>

{{-- Create account modal --}}
<div class="usr-overlay hidden" id="usr-create-overlay">
    <div class="usr-modal">
        <div class="usr-modal-header">
            <h3>Utwórz nowe konto</h3>
            <button class="usr-modal-close" id="usr-create-close">&times;</button>
        </div>
        <form id="usr-create-form" autocomplete="off">
            <div class="usr-form-grid">
                <div class="usr-field">
                    <label>Imię</label>
                    <input type="text" name="first_name" required placeholder="Imię">
                </div>
                <div class="usr-field">
                    <label>Nazwisko</label>
                    <input type="text" name="last_name" required placeholder="Nazwisko">
                </div>
            </div>
            <div class="usr-field">
                <label>Email</label>
                <input type="email" name="email" required placeholder="email@domena.pl">
            </div>
            <div class="usr-form-grid">
                <div class="usr-field">
                    <label>Hasło</label>
                    <input type="password" name="password" required minlength="6" placeholder="Min. 6 znaków">
                </div>
                <div class="usr-field">
                    <label>Rola</label>
                    <select name="role">
                        <option value="msc_user">Użytkownik</option>
                        <option value="msc_moderator">Trener</option>
                        <option value="msc_admin">Administrator</option>
                    </select>
                </div>
            </div>
            <div class="usr-field">
                <label>Telefon (opcjonalnie)</label>
                <input type="text" name="phone" placeholder="+48 000 000 000">
            </div>
            <div class="usr-form-actions">
                <button type="button" class="usr-btn usr-btn-ghost" id="usr-create-cancel">Anuluj</button>
                <button type="submit" class="usr-btn usr-btn-accent">Utwórz konto</button>
            </div>
        </form>
    </div>
</div>

{{-- Role change modal --}}
<div class="usr-overlay hidden" id="usr-role-overlay">
    <div class="usr-modal usr-modal-sm">
        <div class="usr-modal-header">
            <h3 id="usr-role-title">Zmień rolę</h3>
            <button class="usr-modal-close" id="usr-role-close">&times;</button>
        </div>
        <div class="usr-role-user" id="usr-role-user"></div>
        <div class="usr-role-options" id="usr-role-options"></div>
        <div class="usr-form-actions">
            <button type="button" class="usr-btn usr-btn-ghost" id="usr-role-cancel">Anuluj</button>
        </div>
    </div>
</div>

{{-- Danger action modal (delete/deactivate) --}}
<div class="usr-overlay hidden" id="usr-danger-overlay">
    <div class="usr-modal usr-modal-sm">
        <div class="usr-modal-header">
            <h3 id="usr-danger-title">Potwierdź</h3>
            <button class="usr-modal-close" id="usr-danger-close">&times;</button>
        </div>
        <div id="usr-danger-body"></div>
        <div class="usr-danger-timer" id="usr-danger-timer"></div>
        <div class="usr-form-actions">
            <button type="button" class="usr-btn usr-btn-ghost" id="usr-danger-cancel">Anuluj</button>
            <button type="button" class="usr-btn usr-btn-danger" id="usr-danger-confirm" disabled>Potwierdź</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function() {
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;
    const CURRENT_USER_ID = {{ auth()->id() }};
    const ROLES = {
        msc_admin:     { label: 'Administrator', cls: 'admin', icon: '🛡️', desc: 'Pełny dostęp do systemu' },
        msc_moderator: { label: 'Trener',        cls: 'moderator', icon: '🏋️', desc: 'Zarządzanie grupami, sesjami, obecnością' },
        msc_user:      { label: 'Użytkownik',    cls: 'user', icon: '👤', desc: 'Dostęp do kalendarza, płatności, profilu' },
    };

    let activeUsers = [];
    let filterRole = 'all';
    let searchQuery = '';
    let dangerInterval = null;

    async function api(url, opts = {}) {
        const headers = { 'Accept': 'application/json' };
        if (CSRF) headers['X-CSRF-TOKEN'] = CSRF;
        if (!(opts.body instanceof FormData)) headers['Content-Type'] = 'application/json';
        const res = await fetch('/api' + url, { credentials: 'same-origin', ...opts, headers });
        const json = await res.json();
        if (!res.ok) throw new Error(json.message || 'Błąd');
        return json;
    }

    function el(tag, attrs, ...kids) {
        const e = document.createElement(tag);
        if (attrs) Object.entries(attrs).forEach(([k,v]) => {
            if (k === 'className') e.className = v;
            else if (k === 'innerHTML') e.innerHTML = v;
            else if (k.startsWith('on')) e.addEventListener(k.slice(2), v);
            else e.setAttribute(k, v);
        });
        kids.flat().forEach(c => c && e.append(typeof c === 'string' ? document.createTextNode(c) : c));
        return e;
    }

    // ===== PENDING =====
    async function loadPending() {
        const list = document.getElementById('usr-pending-list');
        const count = document.getElementById('usr-pending-count');
        try {
            const rows = await api('/approvals');
            count.textContent = rows.length;
            list.innerHTML = '';
            if (!rows.length) {
                list.innerHTML = '<div class="usr-empty">Brak oczekujących rejestracji.</div>';
                document.getElementById('usr-pending-section').style.display = 'none';
                return;
            }
            document.getElementById('usr-pending-section').style.display = '';
            rows.forEach(r => {
                const initials = ((r.first_name || '?')[0] + (r.last_name || '?')[0]).toUpperCase();
                const card = el('div', { className: 'usr-card pending' },
                    el('div', { className: 'usr-avatar user' }, initials),
                    el('div', { className: 'usr-info' },
                        el('div', { className: 'usr-name' }, `${r.first_name || ''} ${r.last_name || ''}`.trim() || r.email),
                        el('div', { className: 'usr-meta' }, r.email + (r.phone ? ' · ' + r.phone : '')),
                    ),
                    el('div', { className: 'usr-actions' },
                        el('button', { className: 'usr-btn usr-btn-success', onclick: () => approvePending(r.id) }, '✓ Akceptuj'),
                        el('button', { className: 'usr-btn usr-btn-danger usr-btn-sm', onclick: () => rejectPending(r.id, r) }, '✗ Odrzuć'),
                    ),
                );
                list.appendChild(card);
            });
        } catch (e) { list.innerHTML = '<div class="usr-empty" style="color:#f87171">' + e.message + '</div>'; }
    }

    async function approvePending(id) {
        try { await api('/approvals/' + id + '/approve', { method: 'POST' }); loadPending(); loadActive(); } catch (e) { alert(e.message); }
    }

    function rejectPending(id, user) {
        showDangerModal('Odrzucenie rejestracji', `Czy na pewno chcesz odrzucić rejestrację <strong>${user.first_name || ''} ${user.last_name || ''}</strong> (${user.email})? Konto zostanie usunięte.`, 3, async () => {
            await api('/approvals/' + id + '/reject', { method: 'POST' });
            loadPending(); loadActive();
        });
    }

    // ===== ACTIVE =====
    async function loadActive() {
        const list = document.getElementById('usr-active-list');
        const count = document.getElementById('usr-active-count');
        try {
            activeUsers = await api('/approvals/active');
            count.textContent = activeUsers.length;
            renderActive();
        } catch (e) { list.innerHTML = '<div class="usr-empty" style="color:#f87171">' + e.message + '</div>'; }
    }

    function renderActive() {
        const list = document.getElementById('usr-active-list');
        let filtered = activeUsers;
        if (filterRole !== 'all') filtered = filtered.filter(r => r.role === filterRole);
        if (searchQuery) {
            const q = searchQuery.toLowerCase();
            filtered = filtered.filter(r =>
                (r.first_name || '').toLowerCase().includes(q) ||
                (r.last_name || '').toLowerCase().includes(q) ||
                (r.email || '').toLowerCase().includes(q)
            );
        }
        list.innerHTML = '';
        if (!filtered.length) { list.innerHTML = '<div class="usr-empty">Brak wyników.</div>'; return; }

        filtered.forEach(r => {
            const roleInfo = ROLES[r.role] || ROLES.msc_user;
            const initials = ((r.first_name || '?')[0] + (r.last_name || '?')[0]).toUpperCase();
            const isSelf = r.id === CURRENT_USER_ID;

            const actions = [];
            if (!isSelf) {
                actions.push(el('button', { className: 'usr-btn usr-btn-ghost usr-btn-sm', onclick: () => openRoleModal(r) }, '🔑 Rola'));
                actions.push(el('button', { className: 'usr-btn usr-btn-danger usr-btn-sm', onclick: () => deleteUser(r) }, '🗑'));
            }

            const card = el('div', { className: 'usr-card' },
                el('div', { className: 'usr-avatar ' + roleInfo.cls }, initials),
                el('div', { className: 'usr-info' },
                    el('div', { className: 'usr-name' },
                        el('a', { href: '/profile/' + r.id }, `${r.first_name || ''} ${r.last_name || ''}`.trim() || r.email),
                        isSelf ? ' (Ty)' : '',
                    ),
                    el('div', { className: 'usr-meta' }, r.email + (r.phone ? ' · ' + r.phone : '')),
                ),
                el('span', { className: 'usr-role-pill ' + roleInfo.cls }, roleInfo.label),
                el('div', { className: 'usr-actions' }, ...actions),
            );
            list.appendChild(card);
        });
    }

    // ===== ROLE MODAL =====
    function openRoleModal(user) {
        const overlay = document.getElementById('usr-role-overlay');
        const userEl = document.getElementById('usr-role-user');
        const optionsEl = document.getElementById('usr-role-options');

        userEl.innerHTML = `<strong>${user.first_name} ${user.last_name}</strong> · ${user.email}`;
        optionsEl.innerHTML = '';

        Object.entries(ROLES).forEach(([role, info]) => {
            const isCurrent = user.role === role;
            const opt = el('div', { className: 'usr-role-opt' + (isCurrent ? ' current' : ''), onclick: isCurrent ? null : async () => {
                try {
                    await api('/approvals/' + user.id + '/role', { method: 'POST', body: JSON.stringify({ role }) });
                    overlay.classList.add('hidden');
                    loadActive();
                } catch (e) { alert(e.message); }
            }},
                el('div', { className: 'usr-role-opt-icon', style: 'background:' + (info.cls === 'admin' ? 'rgba(239,68,68,.15)' : info.cls === 'moderator' ? 'rgba(59,130,246,.15)' : 'rgba(212,175,55,.15)') }, info.icon),
                el('div', { className: 'usr-role-opt-info' },
                    el('div', { className: 'usr-role-opt-name' }, info.label + (isCurrent ? ' (aktualna)' : '')),
                    el('div', { className: 'usr-role-opt-desc' }, info.desc),
                ),
            );
            optionsEl.appendChild(opt);
        });

        overlay.classList.remove('hidden');
    }

    // ===== DANGER MODAL =====
    function showDangerModal(title, bodyHtml, waitSec, onConfirm) {
        const overlay = document.getElementById('usr-danger-overlay');
        document.getElementById('usr-danger-title').textContent = title;
        document.getElementById('usr-danger-body').innerHTML = bodyHtml;
        const timerEl = document.getElementById('usr-danger-timer');
        const confirmBtn = document.getElementById('usr-danger-confirm');
        confirmBtn.disabled = true;
        let remaining = waitSec;
        confirmBtn.textContent = `Potwierdź (${remaining})`;
        timerEl.textContent = `Poczekaj ${remaining}s…`;

        if (dangerInterval) clearInterval(dangerInterval);
        dangerInterval = setInterval(() => {
            remaining--;
            confirmBtn.textContent = `Potwierdź (${remaining})`;
            timerEl.textContent = `Poczekaj ${remaining}s…`;
            if (remaining <= 0) {
                clearInterval(dangerInterval);
                confirmBtn.disabled = false;
                confirmBtn.textContent = 'Potwierdź';
                timerEl.textContent = 'Możesz teraz potwierdzić.';
                timerEl.style.color = '#f87171';
            }
        }, 1000);

        confirmBtn.onclick = async () => {
            confirmBtn.disabled = true;
            confirmBtn.textContent = 'Przetwarzanie…';
            try { await onConfirm(); } catch (e) { alert(e.message); }
            overlay.classList.add('hidden');
        };
        overlay.classList.remove('hidden');
    }

    function closeDanger() {
        if (dangerInterval) clearInterval(dangerInterval);
        document.getElementById('usr-danger-overlay').classList.add('hidden');
    }

    function deleteUser(user) {
        showDangerModal('Usunięcie użytkownika', `Czy na pewno chcesz <strong>trwale usunąć</strong> konto <strong>${user.first_name} ${user.last_name}</strong> (${user.email})?<br><br>Wszystkie powiązane dane zostaną usunięte. Tej operacji nie można cofnąć.`, 4, async () => {
            await api('/approvals/' + user.id + '/reject', { method: 'POST' });
            loadActive();
        });
    }

    // ===== CREATE ACCOUNT MODAL =====
    function openCreate() { document.getElementById('usr-create-overlay').classList.remove('hidden'); document.getElementById('usr-create-form').reset(); }
    function closeCreate() { document.getElementById('usr-create-overlay').classList.add('hidden'); }

    document.getElementById('usr-create-btn').addEventListener('click', openCreate);
    document.getElementById('usr-create-close').addEventListener('click', closeCreate);
    document.getElementById('usr-create-cancel').addEventListener('click', closeCreate);
    document.getElementById('usr-create-overlay').addEventListener('click', e => { if (e.target.id === 'usr-create-overlay') closeCreate(); });

    document.getElementById('usr-create-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = Object.fromEntries(new FormData(e.target));
        try {
            await api('/approvals/create', { method: 'POST', body: JSON.stringify(fd) });
            closeCreate();
            loadActive();
        } catch (err) { alert(err.message); }
    });

    // ===== ROLE MODAL CLOSE =====
    document.getElementById('usr-role-close').addEventListener('click', () => document.getElementById('usr-role-overlay').classList.add('hidden'));
    document.getElementById('usr-role-cancel').addEventListener('click', () => document.getElementById('usr-role-overlay').classList.add('hidden'));
    document.getElementById('usr-role-overlay').addEventListener('click', e => { if (e.target.id === 'usr-role-overlay') document.getElementById('usr-role-overlay').classList.add('hidden'); });

    // ===== DANGER MODAL CLOSE =====
    document.getElementById('usr-danger-close').addEventListener('click', closeDanger);
    document.getElementById('usr-danger-cancel').addEventListener('click', closeDanger);
    document.getElementById('usr-danger-overlay').addEventListener('click', e => { if (e.target.id === 'usr-danger-overlay') closeDanger(); });

    // ===== SEARCH + FILTERS =====
    let debounce;
    document.getElementById('usr-search').addEventListener('input', (e) => {
        clearTimeout(debounce);
        debounce = setTimeout(() => { searchQuery = e.target.value.trim(); renderActive(); }, 200);
    });
    document.querySelectorAll('.usr-filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.usr-filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            filterRole = btn.dataset.role;
            renderActive();
        });
    });

    // ===== KEYBOARD =====
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeCreate();
            document.getElementById('usr-role-overlay').classList.add('hidden');
            closeDanger();
        }
    });

    // ===== INIT =====
    loadPending();
    loadActive();
})();
</script>
@endpush
