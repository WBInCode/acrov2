@extends('layouts.app')

@section('header', 'Pulpit')

@section('content')
{{-- ====== HERO: Greeting + Week Strip ====== --}}
<section class="dash-hero">
    <div class="dash-hero-left">
        <p class="dash-greeting">
            @php
                $hour = (int) date('H');
                if ($hour < 12) $greeting = 'Dzień dobry';
                elseif ($hour < 18) $greeting = 'Cześć';
                else $greeting = 'Dobry wieczór';
            @endphp
            {{ $greeting }},
        </p>
        <h2 class="dash-name">{{ Auth::user()->first_name }}</h2>
        <div class="dash-role">
            <span class="ds-badge ds-badge-gold">
                @if(Auth::user()->isAdmin()) Administrator
                @elseif(Auth::user()->isModerator()) Trener
                @elseif(Auth::user()->children()->exists()) Rodzic
                @else Zawodnik @endif
            </span>
        </div>
    </div>
    <div class="dash-week">
        @php
            $today = now();
            $startOfWeek = $today->copy()->startOfWeek();
            $dayNames = ['Pon', 'Wt', 'Śr', 'Czw', 'Pt', 'Sob', 'Nd'];
        @endphp
        @for($i = 0; $i < 7; $i++)
            @php $day = $startOfWeek->copy()->addDays($i); @endphp
            <div class="dash-week-day {{ $day->isToday() ? 'is-today' : '' }} {{ $day->isPast() && !$day->isToday() ? 'is-past' : '' }}">
                <span class="dwd-label">{{ $dayNames[$i] }}</span>
                <span class="dwd-num">{{ $day->day }}</span>
                @if($day->isToday())
                    <span class="dwd-dot"></span>
                @endif
            </div>
        @endfor
    </div>
</section>

@if(Auth::user()->isModerator())
{{-- ====== ADMIN: Stats Row ====== --}}
<section class="dash-stats">
    <a href="{{ url('/attendance') }}" class="dash-stat-card">
        <div class="dsc-icon dsc-icon-green">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <div class="dsc-data">
            <span class="dsc-value">{{ $stats['today_sessions'] ?? 0 }}</span>
            <span class="dsc-label">Zajęcia dziś</span>
        </div>
        <svg class="dsc-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
    </a>
    <a href="{{ url('/approvals') }}" class="dash-stat-card">
        <div class="dsc-icon dsc-icon-indigo">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M20 8v6M23 11h-6"/></svg>
        </div>
        <div class="dsc-data">
            <span class="dsc-value">{{ $stats['pending_approvals'] ?? 0 }}</span>
            <span class="dsc-label">Oczekujące rejestracje</span>
        </div>
        <svg class="dsc-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
    </a>
    <a href="{{ url('/payments') }}" class="dash-stat-card">
        <div class="dsc-icon dsc-icon-gold">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
        </div>
        <div class="dsc-data">
            <span class="dsc-value">{{ $stats['pending_payments'] ?? 0 }}</span>
            <span class="dsc-label">Płatności do weryfikacji</span>
        </div>
        <svg class="dsc-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
    </a>
</section>

{{-- ====== ADMIN: Quick Actions Grid ====== --}}
<section class="dash-actions">
    <h3 class="dash-section-title">Szybkie akcje</h3>
    <div class="dash-actions-grid">
        <a href="{{ url('/attendance') }}" class="dash-action-tile">
            <div class="dat-icon" style="--tile-color: var(--green); --tile-bg: var(--green-muted);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <div class="dat-text">
                <span class="dat-title">Obecności</span>
                <span class="dat-desc">Sprawdź listę</span>
            </div>
        </a>
        <a href="{{ url('/schedule') }}" class="dash-action-tile">
            <div class="dat-icon" style="--tile-color: var(--indigo); --tile-bg: var(--indigo-muted);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div class="dat-text">
                <span class="dat-title">Kalendarz</span>
                <span class="dat-desc">Plan zajęć</span>
            </div>
        </a>
        <a href="{{ url('/groups') }}" class="dash-action-tile">
            <div class="dat-icon" style="--tile-color: var(--yellow); --tile-bg: var(--yellow-muted);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div class="dat-text">
                <span class="dat-title">Grupy</span>
                <span class="dat-desc">Zarządzaj</span>
            </div>
        </a>
        <a href="{{ url('/messages') }}" class="dash-action-tile">
            <div class="dat-icon" style="--tile-color: var(--pink); --tile-bg: var(--pink-muted);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
            <div class="dat-text">
                <span class="dat-title">Wiadomości</span>
                <span class="dat-desc">Komunikacja</span>
            </div>
        </a>
        <a href="{{ url('/payments') }}" class="dash-action-tile">
            <div class="dat-icon" style="--tile-color: var(--purple); --tile-bg: var(--purple-muted);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
            </div>
            <div class="dat-text">
                <span class="dat-title">Płatności</span>
                <span class="dat-desc">Rozliczenia</span>
            </div>
        </a>
        <a href="{{ url('/admin/children') }}" class="dash-action-tile">
            <div class="dat-icon" style="--tile-color: var(--cyan); --tile-bg: var(--cyan-muted);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.5"/><path d="M20 21v-2a3 3 0 0 0-3-3H7a3 3 0 0 0-3 3v2"/></svg>
            </div>
            <div class="dat-text">
                <span class="dat-title">Zawodnicy</span>
                <span class="dat-desc">Lista zawodników</span>
            </div>
        </a>
    </div>
</section>

{{-- ====== ADMIN: Today's Timeline ====== --}}
<section class="dash-timeline-section">
    <h3 class="dash-section-title">Przegląd</h3>
    <div class="dash-timeline">
        <a href="{{ url('/approvals') }}" class="dash-tl-item">
            <div class="dti-indicator" style="--ind-color: var(--indigo);"></div>
            <div class="dti-body">
                <div class="dti-title">Nowe Rejestracje</div>
                <div class="dti-desc">{{ ($stats['pending_approvals'] ?? 0) > 0 ? ($stats['pending_approvals'] . ' oczekujących') : 'Brak oczekujących' }}</div>
            </div>
            <div class="dti-action">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </div>
        </a>
        <a href="{{ url('/attendance') }}" class="dash-tl-item">
            <div class="dti-indicator" style="--ind-color: var(--green);"></div>
            <div class="dti-body">
                <div class="dti-title">Dzisiejsze zajęcia</div>
                <div class="dti-desc">{{ ($stats['today_sessions'] ?? 0) > 0 ? ($stats['today_sessions'] . ' sesji zaplanowanych') : 'Brak zajęć na dziś' }}</div>
            </div>
            <div class="dti-action">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </div>
        </a>
        <a href="{{ url('/payments') }}" class="dash-tl-item">
            <div class="dti-indicator" style="--ind-color: var(--yellow);"></div>
            <div class="dti-body">
                <div class="dti-title">Płatności do weryfikacji</div>
                <div class="dti-desc">{{ ($stats['pending_payments'] ?? 0) > 0 ? ($stats['pending_payments'] . ' oczekujących potwierdzeń') : 'Wszystko zweryfikowane' }}</div>
            </div>
            <div class="dti-action">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </div>
        </a>
        <a href="{{ url('/schedule') }}" class="dash-tl-item">
            <div class="dti-indicator" style="--ind-color: var(--purple);"></div>
            <div class="dti-body">
                <div class="dti-title">Kalendarz zajęć</div>
                <div class="dti-desc">Zarządzaj planem</div>
            </div>
            <div class="dti-action">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </div>
        </a>
        <a href="{{ url('/groups') }}" class="dash-tl-item">
            <div class="dti-indicator" style="--ind-color: var(--cyan);"></div>
            <div class="dti-body">
                <div class="dti-title">Grupy treningowe</div>
                <div class="dti-desc">Trenerzy i zawodnicy</div>
            </div>
            <div class="dti-action">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </div>
        </a>
    </div>
</section>

@else
{{-- ====== USER: Next Session Card ====== --}}
<section class="dash-next-session">
    @if($nextSession)
        <div class="dns-card">
            <div class="dns-accent" style="background: var(--accent);"></div>
            <div class="dns-content">
                <div class="dns-label">Następne zajęcia</div>
                <div class="dns-group">{{ $nextSession->group->name ?? 'Zajęcia' }}</div>
                @php
                    $days = ['niedziela', 'poniedziałek', 'wtorek', 'środa', 'czwartek', 'piątek', 'sobota'];
                    $dayName = $days[$nextSession->start_time->dayOfWeek];
                @endphp
                <div class="dns-time">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="14" height="14"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    {{ ucfirst($dayName) }}, {{ $nextSession->start_time->format('H:i') }} – {{ $nextSession->end_time->format('H:i') }}
                    <span class="dns-duration">({{ $nextSession->start_time->diffInMinutes($nextSession->end_time) }} min)</span>
                </div>
            </div>
            <a href="{{ url('/schedule') }}" class="dns-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </div>
    @else
        <div class="dns-card dns-card-empty">
            <div class="dns-accent" style="background: var(--text-tertiary);"></div>
            <div class="dns-content">
                <div class="dns-label">Następne zajęcia</div>
                <div class="dns-group" style="color: var(--text-secondary);">Brak zaplanowanych zajęć</div>
                <div class="dns-time">Sprawdź kalendarz, aby zobaczyć plan</div>
            </div>
            <a href="{{ url('/schedule') }}" class="dns-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </div>
    @endif
</section>

{{-- ====== USER: Quick Actions Grid ====== --}}
<section class="dash-actions">
    <h3 class="dash-section-title">Szybki dostęp</h3>
    <div class="dash-actions-grid">
        <a href="{{ url('/schedule') }}" class="dash-action-tile">
            <div class="dat-icon" style="--tile-color: var(--indigo); --tile-bg: var(--indigo-muted);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div class="dat-text">
                <span class="dat-title">Mój Plan</span>
                <span class="dat-desc">Harmonogram zajęć</span>
            </div>
        </a>
        <a href="{{ url('/my-attendance') }}" class="dash-action-tile">
            <div class="dat-icon" style="--tile-color: var(--green); --tile-bg: var(--green-muted);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
            </div>
            <div class="dat-text">
                <span class="dat-title">Obecność</span>
                <span class="dat-desc">Twoja frekwencja</span>
            </div>
        </a>
        <a href="{{ url('/payments') }}" class="dash-action-tile">
            <div class="dat-icon" style="--tile-color: var(--yellow); --tile-bg: var(--yellow-muted);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
            </div>
            <div class="dat-text">
                <span class="dat-title">Płatności</span>
                <span class="dat-desc">Historia i status</span>
            </div>
        </a>
        <a href="{{ url('/messages') }}" class="dash-action-tile">
            <div class="dat-icon" style="--tile-color: var(--pink); --tile-bg: var(--pink-muted);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </div>
            <div class="dat-text">
                <span class="dat-title">Wiadomości</span>
                <span class="dat-desc">Kontakt z trenerem</span>
            </div>
        </a>
    </div>
</section>

{{-- ====== USER: Timeline Links ====== --}}
<section class="dash-timeline-section">
    <h3 class="dash-section-title">Nawigacja</h3>
    <div class="dash-timeline">
        <a href="{{ url('/schedule') }}" class="dash-tl-item">
            <div class="dti-indicator" style="--ind-color: var(--indigo);"></div>
            <div class="dti-body">
                <div class="dti-title">Mój Grafik</div>
                <div class="dti-desc">Plan zajęć na ten tydzień</div>
            </div>
            <div class="dti-action">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </div>
        </a>
        <a href="{{ url('/payments') }}" class="dash-tl-item">
            <div class="dti-indicator" style="--ind-color: var(--yellow);"></div>
            <div class="dti-body">
                <div class="dti-title">Moje Płatności</div>
                <div class="dti-desc">Historia wpłat i status</div>
            </div>
            <div class="dti-action">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </div>
        </a>
        <a href="{{ url('/documents') }}" class="dash-tl-item">
            <div class="dti-indicator" style="--ind-color: var(--blue);"></div>
            <div class="dti-body">
                <div class="dti-title">Formalności</div>
                <div class="dti-desc">Dokumenty i deklaracje</div>
            </div>
            <div class="dti-action">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </div>
        </a>
    </div>
</section>
@endif
@endsection

@push('styles')
<style>
/* ====== DASHBOARD v3 — Structured + ActiveNow Inspired ====== */

/* Hero Section */
.dash-hero {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 24px;
    margin-bottom: 32px;
    padding-bottom: 24px;
    border-bottom: 1px solid var(--border);
}

.dash-greeting {
    font-size: 13px;
    color: var(--text-secondary);
    margin-bottom: 4px;
    font-weight: 500;
}

.dash-name {
    font-size: 28px;
    font-weight: 700;
    color: #fff;
    letter-spacing: -0.8px;
    margin-bottom: 10px;
    line-height: 1.1;
}

.dash-role { display: flex; }

/* Week Strip */
.dash-week {
    display: flex;
    gap: 4px;
    flex-shrink: 0;
}

.dash-week-day {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    padding: 8px 10px 10px;
    border-radius: var(--r-md);
    min-width: 48px;
    transition: all var(--ease);
    position: relative;
}

.dwd-label {
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-tertiary);
}

.dwd-num {
    font-size: 18px;
    font-weight: 600;
    color: var(--text-secondary);
    line-height: 1;
}

.dwd-dot {
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: var(--accent);
    margin-top: 2px;
}

.dash-week-day.is-today {
    background: var(--accent);
    box-shadow: 0 2px 12px var(--accent-glow);
}
.dash-week-day.is-today .dwd-label { color: rgba(0,0,0,0.45); }
.dash-week-day.is-today .dwd-num { color: #000; font-weight: 700; }
.dash-week-day.is-today .dwd-dot { background: #000; }

.dash-week-day.is-past { opacity: 0.45; }

/* Stats Row (Admin) */
.dash-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 12px;
    margin-bottom: 32px;
}

.dash-stat-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px 20px;
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    transition: all var(--ease);
    text-decoration: none;
}
.dash-stat-card:hover {
    border-color: var(--border-hover);
    background: var(--bg-hover);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.dsc-icon {
    width: 44px;
    height: 44px;
    border-radius: var(--r-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.dsc-icon svg { width: 22px; height: 22px; }
.dsc-icon-green  { background: var(--green-muted); color: var(--green); }
.dsc-icon-indigo { background: var(--indigo-muted); color: var(--indigo); }
.dsc-icon-gold   { background: var(--accent-muted); color: var(--accent); }

.dsc-data {
    flex: 1;
    min-width: 0;
}
.dsc-value {
    display: block;
    font-size: 24px;
    font-weight: 700;
    color: #fff;
    letter-spacing: -0.5px;
    line-height: 1.1;
}
.dsc-label {
    font-size: 12px;
    color: var(--text-secondary);
    font-weight: 500;
}

.dsc-arrow {
    width: 18px;
    height: 18px;
    color: var(--text-tertiary);
    flex-shrink: 0;
    transition: transform var(--ease), color var(--ease);
}
.dash-stat-card:hover .dsc-arrow { transform: translateX(2px); color: var(--accent); }

/* Section Title */
.dash-section-title {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: var(--text-tertiary);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 12px;
}
.dash-section-title::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border);
}

/* Quick Actions Grid */
.dash-actions { margin-bottom: 32px; }

.dash-actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 10px;
}

.dash-action-tile {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px 18px;
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    transition: all var(--ease);
    text-decoration: none;
}
.dash-action-tile:hover {
    border-color: var(--border-hover);
    background: var(--bg-hover);
    transform: translateY(-1px);
    box-shadow: var(--shadow-sm);
}

.dat-icon {
    width: 40px;
    height: 40px;
    border-radius: var(--r-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: var(--tile-bg);
    color: var(--tile-color);
    transition: transform var(--ease);
}
.dat-icon svg { width: 20px; height: 20px; }
.dash-action-tile:hover .dat-icon { transform: scale(1.08); }

.dat-text { min-width: 0; }
.dat-title {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #fff;
    letter-spacing: -0.2px;
}
.dat-desc {
    display: block;
    font-size: 12px;
    color: var(--text-secondary);
    margin-top: 1px;
}

/* Next Session Card (User) */
.dash-next-session { margin-bottom: 32px; }

.dns-card {
    display: flex;
    align-items: stretch;
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    overflow: hidden;
    transition: border-color var(--ease), box-shadow var(--ease);
}
.dns-card:hover {
    border-color: var(--accent);
    box-shadow: 0 0 0 1px var(--accent-muted);
}

.dns-accent {
    width: 4px;
    flex-shrink: 0;
}

.dns-content {
    flex: 1;
    padding: 20px 24px;
    min-width: 0;
}

.dns-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--text-tertiary);
    margin-bottom: 8px;
}

.dns-group {
    font-size: 20px;
    font-weight: 700;
    color: #fff;
    letter-spacing: -0.4px;
    margin-bottom: 8px;
}

.dns-time {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: var(--text-secondary);
    font-weight: 500;
}

.dns-duration {
    color: var(--text-tertiary);
    font-weight: 400;
}

.dns-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 56px;
    flex-shrink: 0;
    color: var(--text-tertiary);
    transition: all var(--ease);
    border-left: 1px solid var(--border);
}
.dns-btn svg { width: 20px; height: 20px; }
.dns-btn:hover { background: var(--bg-hover); color: var(--accent); }

.dns-card-empty .dns-group { font-size: 16px; }

/* Timeline */
.dash-timeline-section { margin-bottom: 16px; }

.dash-timeline {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.dash-tl-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 14px 18px;
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    text-decoration: none;
    transition: all var(--ease);
}
.dash-tl-item:hover {
    background: var(--bg-hover);
    border-color: var(--border-hover);
    transform: translateX(2px);
}

.dti-indicator {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: var(--ind-color, var(--accent));
    flex-shrink: 0;
    box-shadow: 0 0 0 3px var(--bg-elevated);
}
.dash-tl-item:hover .dti-indicator {
    box-shadow: 0 0 0 3px var(--bg-hover), 0 0 8px var(--ind-color);
}

.dti-body { flex: 1; min-width: 0; }
.dti-title {
    font-size: 14px;
    font-weight: 600;
    color: #fff;
    letter-spacing: -0.2px;
}
.dti-desc {
    font-size: 12px;
    color: var(--text-secondary);
    margin-top: 1px;
}

.dti-action {
    flex-shrink: 0;
    color: var(--text-tertiary);
    transition: all var(--ease);
}
.dti-action svg { width: 16px; height: 16px; }
.dash-tl-item:hover .dti-action { color: var(--accent); transform: translateX(2px); }

/* ====== Responsive ====== */
@media (max-width: 860px) {
    .dash-hero {
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
    }
    .dash-week { overflow-x: auto; width: 100%; }
    .dash-name { font-size: 24px; }
    .dash-stats { grid-template-columns: 1fr; }
    .dash-actions-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 480px) {
    .dash-actions-grid { grid-template-columns: 1fr; }
    .dash-stat-card { padding: 14px 16px; }
    .dsc-value { font-size: 20px; }
    .dns-content { padding: 16px 18px; }
    .dns-group { font-size: 17px; }
}
</style>
@endpush
