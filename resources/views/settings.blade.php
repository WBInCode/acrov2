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
                            @else
                                Uczestnik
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
})();
</script>
@endpush
