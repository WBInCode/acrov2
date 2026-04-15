@extends('layouts.app')
@section('header', auth()->user()->role === 'msc_admin' ? 'Ustawienia' : 'Moje Konto')

@section('content')
<div class="msc-page-content">
<div class="msc-settings-shell">
    <div class="msc-settings-container">
        
        <!-- User Profile Section - dla wszystkich -->
        <div class="msc-settings-section">
            <div class="msc-settings-section-header">
                <h2 class="msc-settings-section-title">👤 Mój profil</h2>
                <p class="msc-settings-section-desc">Twoje dane osobowe i kontaktowe</p>
            </div>
            <div class="msc-settings-panel">
                <div class="msc-profile-info">
                    <div class="msc-profile-avatar">
                        {{ strtoupper(substr(auth()->user()->first_name ?? 'U', 0, 1)) }}{{ strtoupper(substr(auth()->user()->last_name ?? 'S', 0, 1)) }}
                    </div>
                    <div class="msc-profile-details">
                        <h3>{{ auth()->user()->full_name }}</h3>
                        <p>{{ auth()->user()->email }}</p>
                        <span class="msc-role-badge">
                            @if(auth()->user()->role === 'msc_admin')
                                Administrator
                            @elseif(auth()->user()->role === 'msc_moderator')
                                Trener
                            @elseif(auth()->user()->children()->exists())
                                Rodzic
                            @else
                                Zawodnik
                            @endif
                        </span>
                    </div>
                </div>
                
                <div class="msc-settings-group">
                    <label class="msc-settings-label" for="msc-set-fname">Imię</label>
                    <input id="msc-set-fname" data-key="first_name" type="text" class="msc-settings-input"
                        placeholder="Twoje imię" value="{{ auth()->user()->first_name }}">
                </div>
                
                <div class="msc-settings-group">
                    <label class="msc-settings-label" for="msc-set-lname">Nazwisko</label>
                    <input id="msc-set-lname" data-key="last_name" type="text" class="msc-settings-input"
                        placeholder="Twoje nazwisko" value="{{ auth()->user()->last_name }}">
                </div>
                
                <div class="msc-settings-group">
                    <label class="msc-settings-label" for="msc-set-phone">Telefon</label>
                    <input id="msc-set-phone" data-key="phone" type="tel" class="msc-settings-input"
                        placeholder="np. 512 345 678" value="{{ auth()->user()->phone ?? '' }}">
                </div>
            </div>
        </div>
        
        <!-- Change Password Section -->
        <div class="msc-settings-section">
            <div class="msc-settings-section-header">
                <h2 class="msc-settings-section-title">🔒 Zmiana hasła</h2>
                <p class="msc-settings-section-desc">Aktualizuj swoje hasło logowania</p>
            </div>
            <div class="msc-settings-panel">
                <div class="msc-settings-group">
                    <label class="msc-settings-label" for="msc-pass-current">Aktualne hasło</label>
                    <input id="msc-pass-current" type="password" class="msc-settings-input"
                        placeholder="Wprowadź aktualne hasło">
                </div>
                
                <div class="msc-settings-group">
                    <label class="msc-settings-label" for="msc-pass-new">Nowe hasło</label>
                    <input id="msc-pass-new" type="password" class="msc-settings-input"
                        placeholder="Minimium 8 znaków">
                </div>
                
                <div class="msc-settings-group">
                    <label class="msc-settings-label" for="msc-pass-confirm">Powtórz nowe hasło</label>
                    <input id="msc-pass-confirm" type="password" class="msc-settings-input"
                        placeholder="Powtórz nowe hasło">
                </div>
                
                <div class="msc-settings-pass-actions">
                    <button type="button" class="msc-settings-btn msc-settings-btn-secondary" id="msc-btn-change-pass">
                        Zmień hasło
                    </button>
                    <span id="msc-pass-status" class="msc-settings-status"></span>
                </div>
            </div>
        </div>

        {{-- Children management section (for all users) --}}
        <div class="msc-settings-section">
            <div class="msc-settings-section-header">
                <h2 class="msc-settings-section-title">🏅 Moje dzieci</h2>
                <p class="msc-settings-section-desc">Dodawaj i zarządzaj profilami dzieci powiązanymi z Twoim kontem</p>
            </div>
            <div class="msc-settings-panel">
                <div id="msc-children-list" class="msc-children-list">
                    <p class="msc-text-muted">Ładowanie...</p>
                </div>
                <div class="msc-children-add">
                    <h4 class="msc-children-add-title">Dodaj dziecko</h4>
                    <form id="msc-child-form" autocomplete="off">
                        <div class="msc-pay-form-grid">
                            <div class="msc-pay-field">
                                <label for="child-fname">Imię</label>
                                <input type="text" id="child-fname" required maxlength="100" placeholder="Imię dziecka">
                            </div>
                            <div class="msc-pay-field">
                                <label for="child-lname">Nazwisko</label>
                                <input type="text" id="child-lname" required maxlength="100" placeholder="Nazwisko">
                            </div>
                            <div class="msc-pay-field">
                                <label for="child-bdate">Data urodzenia</label>
                                <input type="date" id="child-bdate" max="{{ date('Y-m-d') }}">
                            </div>
                            <div class="msc-pay-field msc-pay-desc-field">
                                <label for="child-notes">Uwagi (opcjonalnie)</label>
                                <input type="text" id="child-notes" maxlength="1000" placeholder="np. alergie, kontuzje...">
                            </div>
                        </div>
                        <div class="msc-pay-actions">
                            <button type="submit" class="msc-btn-gold">Dodaj dziecko</button>
                            <span id="msc-child-status" class="msc-status"></span>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @if(auth()->user()->role === 'msc_admin')
        <!-- Admin-only: System Settings -->
        <div class="msc-settings-section">
            <div class="msc-settings-section-header">
                <h2 class="msc-settings-section-title">⚙️ Ustawienia systemu</h2>
                <p class="msc-settings-section-desc">Konfiguracja systemu (tylko admin)</p>
            </div>
            <div class="msc-settings-panel">
                <div class="msc-settings-group">
                    <label class="msc-settings-label" for="msc-set-org">Nazwa organizacji</label>
                    <input id="msc-set-org" data-key="org_name" type="text" class="msc-settings-input"
                        placeholder="Wpisz nazwę organizacji" value="Acro Clinic">
                    <span class="msc-settings-help">Nazwa wyświetlana w nagłówkach i dokumentach</span>
                </div>

                <div class="msc-settings-group">
                    <label class="msc-settings-label">Domyślna długość zajęć</label>
                    <select id="msc-set-length" data-key="default_session_length" class="msc-settings-select">
                        <option value="30">30 minut</option>
                        <option value="45">45 minut</option>
                        <option value="60" selected>60 minut</option>
                        <option value="90">90 minut</option>
                    </select>
                </div>
            </div>
        </div>
        @endif

        <div class="msc-settings-actions">
            <div id="msc-settings-status" class="msc-settings-status" aria-live="polite"></div>
            <button type="button" class="msc-settings-btn msc-settings-btn-primary" id="msc-btn-save-profile">
                💾 Zapisz profil
            </button>
        </div>
    </div>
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
        el.classList.remove('msc-text-error', 'msc-text-success');
        el.classList.add(isError ? 'msc-text-error' : 'msc-text-success');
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
        childrenList.innerHTML = '<p class="msc-text-muted">Ładowanie...</p>';
        try {
            const data = await api('children');
            if (!data.length) {
                childrenList.innerHTML = '<p class="msc-text-muted">Nie dodano jeszcze żadnego dziecka.</p>';
                return;
            }
            childrenList.innerHTML = data.map(c => `
                <div class="msc-child-card" data-id="${c.id}">
                    <div class="msc-child-info">
                        <div class="msc-child-avatar">${esc(c.first_name[0])}${esc(c.last_name[0])}</div>
                        <div class="msc-child-details">
                            <div class="msc-child-name">${esc(c.first_name)} ${esc(c.last_name)}</div>
                            <div class="msc-child-meta">
                                ${c.birth_date ? `<span>📅 ${c.birth_date}</span>` : ''}
                                ${c.age !== null ? `<span>🎂 ${c.age} lat</span>` : ''}
                            </div>
                            ${c.notes ? `<div class="msc-child-notes">${esc(c.notes)}</div>` : ''}
                        </div>
                    </div>
                    <div class="msc-child-actions">
                        <button type="button" class="msc-btn-reject msc-btn-small" data-child-del="${c.id}">Usuń</button>
                    </div>
                </div>
            `).join('');
        } catch (e) {
            childrenList.innerHTML = `<p class="msc-text-error">Błąd: ${e.message}</p>`;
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
