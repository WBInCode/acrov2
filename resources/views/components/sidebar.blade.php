<aside class="msc-d-sidebar">
    <div class="msc-d-brand">
        ACRO<span>CLINIC</span>
    </div>
    <nav class="msc-d-nav">
        <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
            <span class="ico">🏠</span> <span>Pulpit</span>
        </a>
        
        <!-- Admin Only -->
        @if(auth()->user()->role === 'msc_admin' || auth()->user()->role === 'msc_moderator')
            <div class="msc-nav-section">Zarządzanie</div>
            <a href="{{ url('/schedule') }}" class="{{ request()->is('schedule') ? 'active' : '' }}">
                <span class="ico">📅</span> <span>Plan zajęć</span>
            </a>
            <a href="{{ url('/attendance') }}" class="{{ request()->is('attendance') ? 'active' : '' }}">
                <span class="ico">✅</span> <span>Obecności</span>
            </a>
            <a href="{{ url('/class-types') }}" class="{{ request()->is('class-types') ? 'active' : '' }}">
                <span class="ico">📚</span> <span>Grupy</span>
            </a>
            <a href="{{ url('/payments') }}" class="{{ request()->is('payments') ? 'active' : '' }}">
                <span class="ico">💳</span> <span>Płatności</span>
            </a>
            <a href="{{ url('/approvals') }}" class="{{ request()->is('approvals') ? 'active' : '' }}">
                <span class="ico">🧾</span> <span>Rejestracje</span>
            </a>
            <a href="{{ url('/messages') }}" class="{{ request()->is('messages') ? 'active' : '' }}">
                <span class="ico">✉️</span> <span>Wiadomości</span>
            </a>
            <a href="{{ url('/settings') }}" class="{{ request()->is('settings') ? 'active' : '' }}">
                <span class="ico">⚙️</span> <span>Ustawienia</span>
            </a>
        @elseif(auth()->user()->role === 'coach')
            <!-- Trainer View - Limited -->
            <div class="msc-nav-section">Moje Zajęcia</div>
            <a href="{{ url('/schedule') }}" class="{{ request()->is('schedule') ? 'active' : '' }}">
                <span class="ico">📅</span> <span>Plan zajęć</span>
            </a>
            <a href="{{ url('/attendance') }}" class="{{ request()->is('attendance') ? 'active' : '' }}">
                <span class="ico">✅</span> <span>Obecności</span>
            </a>
            <a href="{{ url('/groups') }}" class="{{ request()->is('groups') ? 'active' : '' }}">
                <span class="ico">👥</span> <span>Moje Grupy</span>
            </a>
            <a href="{{ url('/messages') }}" class="{{ request()->is('messages') ? 'active' : '' }}">
                <span class="ico">💬</span> <span>Wiadomości</span>
            </a>
            <a href="{{ url('/settings') }}" class="{{ request()->is('settings') ? 'active' : '' }}">
                <span class="ico">👤</span> <span>Moje Konto</span>
            </a>
        @else
            <!-- Client Links -->
            <div class="msc-nav-section">Mój Profil</div>
            <a href="{{ url('/schedule') }}" class="{{ request()->is('schedule') ? 'active' : '' }}">
                <span class="ico">🗓️</span> <span>Mój Plan</span>
            </a>
            <a href="{{ url('/my-attendance') }}" class="{{ request()->is('my-attendance') ? 'active' : '' }}">
                <span class="ico">📊</span> <span>Moja Obecność</span>
            </a>
            <a href="{{ url('/payments') }}" class="{{ request()->is('payments') ? 'active' : '' }}">
                <span class="ico">💳</span> <span>Płatności</span>
            </a>
            <a href="{{ url('/messages') }}" class="{{ request()->is('messages') ? 'active' : '' }}">
                <span class="ico">💬</span> <span>Wiadomości</span>
            </a>
            <a href="{{ url('/settings') }}" class="{{ request()->is('settings') ? 'active' : '' }}">
                <span class="ico">👤</span> <span>Moje Konto</span>
            </a>
        @endif        
        <!-- Admin Only - Legal pages editing -->
        @if(auth()->user()->role === 'msc_admin')
            <div class="msc-nav-section">Administracja</div>
            <a href="{{ url('/legal-edit') }}" class="{{ request()->is('legal-edit') ? 'active' : '' }}">
                <span class="ico">📄</span> <span>Regulamin / Polityka</span>
            </a>
        @endif        
        <!-- Legal Links -->
        <div class="msc-nav-section" style="margin-top: auto; padding-top: 20px;">Informacje</div>
        <a href="{{ url('/regulamin') }}" style="font-size: 0.85rem; opacity: 0.8;">
            <span class="ico">📜</span> <span>Regulamin</span>
        </a>
        <a href="{{ url('/polityka-prywatnosci') }}" style="font-size: 0.85rem; opacity: 0.8;">
            <span class="ico">🔒</span> <span>Polityka Prywatności</span>
        </a>
    </nav>
</aside>

