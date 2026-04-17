@extends('layouts.app')
@section('header', auth()->user()->role === 'msc_admin' ? 'Ustawienia' : 'Moje Konto')
@section('breadcrumb-parent', 'Mój profil')
@section('breadcrumb-parent-url', '/dashboard')

@push('styles')
<style>
/* ================================================
   Settings — Design System
   ================================================ */
.set-page { max-width: 720px; margin: 0 auto; display: flex; flex-direction: column; gap: 16px; }

.set-card {
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 22px 24px;
}
.set-card-hd { margin-bottom: 14px; }
.set-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--accent);
    margin: 0 0 3px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.set-title svg { opacity: .7; flex-shrink: 0; }
.set-desc { font-size: 12px; color: var(--text-tertiary); margin: 0; }

/* ---- Profile header ---- */
.set-profile {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 18px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--border);
}
.set-avatar {
    width: 50px;
    height: 50px;
    border-radius: var(--r-lg);
    background: var(--accent-muted);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    font-weight: 700;
    color: var(--accent);
    flex-shrink: 0;
    letter-spacing: .5px;
}
.set-profile-details h3 { margin: 0; font-size: 15px; font-weight: 700; color: var(--text); }
.set-profile-details p { margin: 2px 0 4px; font-size: 12px; color: var(--text-tertiary); }
.set-role {
    display: inline-block;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .7px;
    padding: 2px 10px;
    border-radius: var(--r-xs);
    background: var(--accent-muted);
    color: var(--accent);
}

/* ---- Form fields ---- */
.set-group { margin-bottom: 14px; }
.set-label {
    display: block;
    font-size: 10px;
    font-weight: 600;
    color: var(--text-tertiary);
    text-transform: uppercase;
    letter-spacing: .7px;
    margin-bottom: 5px;
}
.set-input, .set-select {
    width: 100%;
    padding: 10px 14px;
    border-radius: var(--r-sm);
    border: 1px solid var(--border);
    background: var(--bg);
    color: var(--text);
    font-size: 13px;
    font-family: inherit;
    transition: border-color var(--ease);
    box-sizing: border-box;
}
.set-input:focus, .set-select:focus {
    border-color: var(--accent);
    outline: none;
    box-shadow: 0 0 0 2px var(--accent-muted);
}
.set-help { font-size: 11px; color: var(--text-tertiary); margin-top: 4px; }

/* ---- Buttons ---- */
.set-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    height: 36px;
    padding: 0 18px;
    border-radius: var(--r-sm);
    border: none;
    font-size: 12px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    transition: all var(--ease);
    white-space: nowrap;
}
.set-btn-gold { background: var(--accent); color: #000; }
.set-btn-gold:hover { filter: brightness(1.12); box-shadow: 0 2px 12px var(--accent-glow); }
.set-btn-ghost { background: rgba(255,255,255,.04); color: var(--text-secondary); border: 1px solid var(--border); }
.set-btn-ghost:hover { border-color: var(--border-hover); color: var(--text); }
.set-btn-sm { height: 28px; padding: 0 10px; font-size: 11px; border-radius: var(--r-xs); }
.set-btn-danger { background: var(--red-muted); color: var(--red); border: 1px solid rgba(239,68,68,.2); }
.set-btn-danger:hover { background: rgba(239,68,68,.12); border-color: rgba(239,68,68,.35); }

.set-actions { display: flex; gap: 10px; align-items: center; margin-top: 4px; }
.set-status { font-size: 12px; color: var(--text-tertiary); }
.set-status.msc-text-error { color: var(--red); }
.set-status.msc-text-success { color: var(--green); }

/* ---- Children ---- */
.set-children-list { display: flex; flex-direction: column; gap: 8px; margin-bottom: 16px; }
.set-child-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: var(--r-sm);
    padding: 12px 14px;
    transition: border-color var(--ease);
}
.set-child-card:hover { border-color: var(--border-hover); }
.set-child-info { display: flex; gap: 10px; align-items: center; flex: 1; min-width: 0; }
.set-child-avatar {
    width: 36px;
    height: 36px;
    border-radius: var(--r-sm);
    background: var(--accent-muted);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    color: var(--accent);
    flex-shrink: 0;
}
.set-child-name { font-weight: 700; font-size: 13px; color: var(--text); }
.set-child-meta { font-size: 11px; color: var(--text-tertiary); display: flex; gap: 8px; margin-top: 2px; }
.set-child-meta svg { vertical-align: -1px; margin-right: 2px; }
.set-child-notes { font-size: 11px; color: var(--text-tertiary); margin-top: 2px; }
.set-child-empty { text-align: center; color: var(--text-tertiary); padding: 24px; font-size: 13px; }

.set-add-title { font-size: 12px; font-weight: 700; color: var(--text-secondary); text-transform: uppercase; letter-spacing: .5px; margin-bottom: 12px; }
.set-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 160px;
    gap: 12px;
    margin-bottom: 12px;
}
.set-form-grid-wide { grid-column: 1 / -1; }

/* ---- Mobile ---- */
@media (max-width: 640px) {
    .set-card { padding: 16px; }
    .set-form-grid { grid-template-columns: 1fr; }
    .set-child-card { flex-direction: column; align-items: flex-start; }
}
</style>
@endpush

@section('content')
<div class="set-page">

    <!-- Profil -->
    <div class="set-card">
        <div class="set-card-hd">
            <h2 class="set-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Mój profil
            </h2>
            <p class="set-desc">Twoje dane osobowe i kontaktowe</p>
        </div>

        <div class="set-profile">
            <div class="set-avatar">
                {{ strtoupper(substr(auth()->user()->first_name ?? 'U', 0, 1)) }}{{ strtoupper(substr(auth()->user()->last_name ?? 'S', 0, 1)) }}
            </div>
            <div class="set-profile-details">
                <h3>{{ auth()->user()->full_name }}</h3>
                <p>{{ auth()->user()->email }}</p>
                <span class="set-role">
                    @if(auth()->user()->role === 'msc_admin') Administrator
                    @elseif(auth()->user()->role === 'msc_moderator') Trener
                    @elseif(auth()->user()->children()->exists()) Rodzic
                    @else Zawodnik @endif
                </span>
            </div>
        </div>

        <div class="set-group">
            <label class="set-label" for="msc-set-fname">Imię</label>
            <input id="msc-set-fname" data-key="first_name" type="text" class="set-input" placeholder="Twoje imię" value="{{ auth()->user()->first_name }}">
        </div>
        <div class="set-group">
            <label class="set-label" for="msc-set-lname">Nazwisko</label>
            <input id="msc-set-lname" data-key="last_name" type="text" class="set-input" placeholder="Twoje nazwisko" value="{{ auth()->user()->last_name }}">
        </div>
        <div class="set-group">
            <label class="set-label" for="msc-set-phone">Telefon</label>
            <input id="msc-set-phone" data-key="phone" type="tel" class="set-input" placeholder="np. 512 345 678" value="{{ auth()->user()->phone ?? '' }}">
        </div>
    </div>

    <!-- Hasło -->
    <div class="set-card">
        <div class="set-card-hd">
            <h2 class="set-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                Zmiana hasła
            </h2>
            <p class="set-desc">Aktualizuj swoje hasło logowania</p>
        </div>
        <div class="set-group">
            <label class="set-label" for="msc-pass-current">Aktualne hasło</label>
            <input id="msc-pass-current" type="password" class="set-input" placeholder="Wprowadź aktualne hasło">
        </div>
        <div class="set-group">
            <label class="set-label" for="msc-pass-new">Nowe hasło</label>
            <input id="msc-pass-new" type="password" class="set-input" placeholder="Minimum 8 znaków">
        </div>
        <div class="set-group" style="margin-bottom:0">
            <label class="set-label" for="msc-pass-confirm">Powtórz nowe hasło</label>
            <input id="msc-pass-confirm" type="password" class="set-input" placeholder="Powtórz nowe hasło">
        </div>
        <div class="set-actions" style="margin-top:14px">
            <button type="button" class="set-btn set-btn-ghost" id="msc-btn-change-pass">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                Zmień hasło
            </button>
            <span id="msc-pass-status" class="set-status"></span>
        </div>
    </div>

    <!-- Zawodnicy -->
    <div class="set-card">
        <div class="set-card-hd">
            <h2 class="set-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                Moi zawodnicy
            </h2>
            <p class="set-desc">Dodawaj i zarządzaj profilami zawodników powiązanymi z Twoim kontem</p>
        </div>

        <div id="msc-children-list" class="set-children-list">
            <p class="set-child-empty">Ładowanie...</p>
        </div>

        <div class="set-add-title">Dodaj zawodnika</div>
        <form id="msc-child-form" autocomplete="off">
            <div class="set-form-grid">
                <div class="set-group" style="margin:0">
                    <label class="set-label" for="child-fname">Imię</label>
                    <input type="text" id="child-fname" class="set-input" required maxlength="100" placeholder="Imię dziecka">
                </div>
                <div class="set-group" style="margin:0">
                    <label class="set-label" for="child-lname">Nazwisko</label>
                    <input type="text" id="child-lname" class="set-input" required maxlength="100" placeholder="Nazwisko">
                </div>
                <div class="set-group" style="margin:0">
                    <label class="set-label" for="child-bdate">Data urodzenia</label>
                    <input type="date" id="child-bdate" class="set-input" max="{{ date('Y-m-d') }}">
                </div>
            </div>
            <div class="set-group">
                <label class="set-label" for="child-notes">Uwagi (opcjonalnie)</label>
                <input type="text" id="child-notes" class="set-input" maxlength="1000" placeholder="np. alergie, kontuzje...">
            </div>
            <div class="set-actions">
                <button type="submit" class="set-btn set-btn-gold">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Dodaj zawodnika
                </button>
                <span id="msc-child-status" class="set-status"></span>
            </div>
        </form>
    </div>

    @if(auth()->user()->role === 'msc_admin')
    <!-- System -->
    <div class="set-card">
        <div class="set-card-hd">
            <h2 class="set-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
                Ustawienia systemu
            </h2>
            <p class="set-desc">Konfiguracja systemu (tylko admin)</p>
        </div>
        <div class="set-group">
            <label class="set-label" for="msc-set-org">Nazwa organizacji</label>
            <input id="msc-set-org" data-key="org_name" type="text" class="set-input" placeholder="Wpisz nazwę organizacji" value="Acro Clinic">
            <p class="set-help">Nazwa wyświetlana w nagłówkach i dokumentach</p>
        </div>
        <div class="set-group" style="margin:0">
            <label class="set-label">Domyślna długość zajęć</label>
            <select id="msc-set-length" data-key="default_session_length" class="set-select">
                <option value="30">30 minut</option>
                <option value="45">45 minut</option>
                <option value="60" selected>60 minut</option>
                <option value="90">90 minut</option>
            </select>
        </div>
    </div>
    @endif

    <!-- Zapisz -->
    <div class="set-actions">
        <button type="button" class="set-btn set-btn-gold" id="msc-btn-save-profile">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
            Zapisz profil
        </button>
        <span id="msc-settings-status" class="set-status" aria-live="polite"></span>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function(){
    const NONCE = '{{ csrf_token() }}';
    const ROOT = '/api/';
    
    const statusEl = document.getElementById('msc-settings-status');
    const passStatusEl = document.getElementById('msc-pass-status');
    const saveBtn = document.getElementById('msc-btn-save-profile');
    const changePassBtn = document.getElementById('msc-btn-change-pass');
    
    function setStatus(el, msg, isError) {
        if (!el) return;
        el.textContent = msg;
        el.className = 'set-status ' + (isError ? 'msc-text-error' : 'msc-text-success');
    }
    
    // Save profile
    if (saveBtn) {
        saveBtn.addEventListener('click', async () => {
            const firstName = document.getElementById('msc-set-fname')?.value.trim();
            const lastName = document.getElementById('msc-set-lname')?.value.trim();
            const phone = document.getElementById('msc-set-phone')?.value.trim();
            
            setStatus(statusEl, 'Zapisywanie...');
            
            try {
                const res = await fetch(ROOT + 'settings/profile', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': NONCE,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ first_name: firstName, last_name: lastName, phone: phone })
                });
                
                if (!res.ok) {
                    const err = await res.json().catch(() => ({}));
                    throw new Error(err.message || 'HTTP ' + res.status);
                }
                
                setStatus(statusEl, '✓ Profil zapisany!');
            } catch (e) {
                setStatus(statusEl, '❌ ' + e.message, true);
            }
        });
    }
    
    // Change password
    if (changePassBtn) {
        changePassBtn.addEventListener('click', async () => {
            const current = document.getElementById('msc-pass-current')?.value;
            const newPass = document.getElementById('msc-pass-new')?.value;
            const confirm = document.getElementById('msc-pass-confirm')?.value;
            
            if (!current || !newPass) {
                setStatus(passStatusEl, 'Wypełnij wszystkie pola', true);
                return;
            }
            
            if (newPass !== confirm) {
                setStatus(passStatusEl, 'Hasła nie są zgodne', true);
                return;
            }
            
            if (newPass.length < 8) {
                setStatus(passStatusEl, 'Hasło musi mieć min. 8 znaków', true);
                return;
            }
            
            setStatus(passStatusEl, 'Zmieniam hasło...');
            
            try {
                const res = await fetch(ROOT + 'settings/password', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': NONCE,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ current_password: current, new_password: newPass, new_password_confirmation: confirm })
                });
                
                if (!res.ok) {
                    const err = await res.json().catch(() => ({}));
                    throw new Error(err.message || 'HTTP ' + res.status);
                }
                
                setStatus(passStatusEl, '✓ Hasło zmienione!');
                document.getElementById('msc-pass-current').value = '';
                document.getElementById('msc-pass-new').value = '';
                document.getElementById('msc-pass-confirm').value = '';
            } catch (e) {
                setStatus(passStatusEl, '❌ ' + e.message, true);
            }
        });
    }

    // ============ CHILDREN MANAGEMENT ============
    const childrenList = document.getElementById('msc-children-list');
    const childForm = document.getElementById('msc-child-form');
    const childStatus = document.getElementById('msc-child-status');

    function esc(t) { const d = document.createElement('div'); d.textContent = t; return d.innerHTML; }

    async function api(path, opts = {}) {
        const o = Object.assign({ headers: { 'X-CSRF-TOKEN': NONCE, 'Accept': 'application/json' } }, opts);
        const res = await fetch(ROOT + path, o);
        if (!res.ok) {
            let m = 'HTTP ' + res.status;
            try { const j = await res.json(); if (j.message) m = j.message; } catch {}
            throw new Error(m);
        }
        return res.json();
    }

    async function loadChildren() {
        if (!childrenList) return;
        childrenList.innerHTML = '<p class="set-child-empty">Ładowanie...</p>';
        try {
            const data = await api('children');
            if (!data.length) {
                childrenList.innerHTML = '<p class="set-child-empty">Nie dodano jeszcze żadnego zawodnika.</p>';
                return;
            }
            childrenList.innerHTML = data.map(c => `
                <div class="set-child-card" data-id="${c.id}">
                    <div class="set-child-info">
                        <div class="set-child-avatar">${esc(c.first_name[0])}${esc(c.last_name[0])}</div>
                        <div>
                            <div class="set-child-name">${esc(c.first_name)} ${esc(c.last_name)}</div>
                            <div class="set-child-meta">
                                ${c.birth_date ? `<span><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>${c.birth_date}</span>` : ''}
                                ${c.age !== null ? `<span><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>${c.age} lat</span>` : ''}
                            </div>
                            ${c.notes ? `<div class="set-child-notes">${esc(c.notes)}</div>` : ''}
                        </div>
                    </div>
                    <button type="button" class="set-btn set-btn-sm set-btn-danger" data-child-del="${c.id}">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                        Usuń
                    </button>
                </div>
            `).join('');
        } catch (e) {
            childrenList.innerHTML = `<p class="set-child-empty" style="color:#f87171">Błąd: ${e.message}</p>`;
        }
    }

    // Add child form
    if (childForm) {
        childForm.addEventListener('submit', async e => {
            e.preventDefault();
            if (childStatus) childStatus.textContent = '';
            const fname = document.getElementById('child-fname')?.value.trim();
            const lname = document.getElementById('child-lname')?.value.trim();
            const bdate = document.getElementById('child-bdate')?.value || null;
            const notes = document.getElementById('child-notes')?.value.trim() || null;

            if (!fname || !lname) {
                if (childStatus) childStatus.textContent = 'Podaj imię i nazwisko.';
                return;
            }

            try {
                await api('children', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': NONCE, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ first_name: fname, last_name: lname, birth_date: bdate, notes })
                });
                childForm.reset();
                if (childStatus) childStatus.textContent = '✓ Dodano!';
                loadChildren();
            } catch (err) {
                if (childStatus) childStatus.textContent = '❌ ' + err.message;
            }
        });
    }

    // Delete child
    if (childrenList) {
        childrenList.addEventListener('click', async e => {
            const delBtn = e.target.closest('[data-child-del]');
            if (!delBtn) return;
            const id = delBtn.dataset.childDel;
            if (!confirm('Usunąć profil dziecka? Operacja jest nieodwracalna.')) return;
            try {
                await api('children/' + id, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': NONCE, 'Accept': 'application/json' }
                });
                loadChildren();
            } catch (err) { alert('Błąd: ' + err.message); }
        });
    }

    loadChildren();
})();
</script>
@endpush
