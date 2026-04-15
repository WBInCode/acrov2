@extends('layouts.app')

@section('header', 'Pulpit')

@section('content')
<div class="dash-welcome">
    <div class="dash-welcome-left">
        <p class="dash-greeting">
            @php
                $hour = (int) date('H');
                if ($hour < 12) $greeting = 'Dzień dobry';
                elseif ($hour < 18) $greeting = 'Cześć';
                else $greeting = 'Dobry wieczór';
            @endphp
            {{ $greeting }},
        </p>
        <h2 class="dash-name">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</h2>
        <span class="dash-role-badge">
            @if(Auth::user()->isAdmin()) Administrator
            @elseif(Auth::user()->isModerator()) Trener
            @elseif(Auth::user()->children()->exists()) Rodzic
            @else Zawodnik @endif
        </span>
    </div>
    {{-- Week strip --}}
    <div class="week-strip">
        @php
            $today = now();
            $startOfWeek = $today->copy()->startOfWeek();
            $dayNames = ['Pon', 'Wt', 'Śr', 'Czw', 'Pt', 'Sob', 'Nd'];
        @endphp
        @for($i = 0; $i < 7; $i++)
            @php $day = $startOfWeek->copy()->addDays($i); @endphp
            <div class="week-day {{ $day->isToday() ? 'today' : '' }}">
                <span class="week-day-name">{{ $dayNames[$i] }}</span>
                <span class="week-day-num">{{ $day->day }}</span>
            </div>
        @endfor
    </div>
</div>

{{-- Quick Actions (round colored icons like Structured) --}}
@if(Auth::user()->isModerator())
<div class="quick-actions">
    <a href="{{ url('/attendance') }}" class="quick-action">
        <div class="qa-circle" style="background: #10b981;">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <span>Obecności</span>
    </a>
    <a href="{{ url('/schedule') }}" class="quick-action">
        <div class="qa-circle" style="background: #6366f1;">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <span>Kalendarz</span>
    </a>
    <a href="{{ url('/groups') }}" class="quick-action">
        <div class="qa-circle" style="background: #f59e0b;">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <span>Grupy</span>
    </a>
    <a href="{{ url('/messages') }}" class="quick-action">
        <div class="qa-circle" style="background: #ec4899;">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </div>
        <span>Wiadomości</span>
    </a>
    <a href="{{ url('/payments') }}" class="quick-action">
        <div class="qa-circle" style="background: #8b5cf6;">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
        </div>
        <span>Płatności</span>
    </a>
</div>
@else
<div class="quick-actions">
    <a href="{{ url('/schedule') }}" class="quick-action">
        <div class="qa-circle" style="background: #6366f1;">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <span>Mój Plan</span>
    </a>
    <a href="{{ url('/my-attendance') }}" class="quick-action">
        <div class="qa-circle" style="background: #10b981;">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
        </div>
        <span>Obecność</span>
    </a>
    <a href="{{ url('/payments') }}" class="quick-action">
        <div class="qa-circle" style="background: #f59e0b;">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
        </div>
        <span>Płatności</span>
    </a>
    <a href="{{ url('/messages') }}" class="quick-action">
        <div class="qa-circle" style="background: #ec4899;">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </div>
        <span>Wiadomości</span>
    </a>
</div>
@endif

{{-- Timeline section --}}
<div class="timeline-section">
    <h3 class="section-title">Dzisiejszy plan</h3>
    <div class="timeline">
        @if(Auth::user()->isModerator())
            {{-- Admin: live stats timeline --}}
            <a href="{{ url('/approvals') }}" class="timeline-item">
                <div class="tl-time">Teraz</div>
                <div class="tl-dot" style="--dot-color: #6366f1;"></div>
                <div class="tl-content">
                    <div class="tl-title">Nowe Rejestracje</div>
                    <div class="tl-desc">{{ ($stats['pending_approvals'] ?? 0) > 0 ? ($stats['pending_approvals'] . ' oczekujących') : 'Brak oczekujących' }}</div>
                </div>
                <div class="tl-check"></div>
            </a>
            <a href="{{ url('/attendance') }}" class="timeline-item">
                <div class="tl-time">Zajęcia</div>
                <div class="tl-dot" style="--dot-color: #10b981;"></div>
                <div class="tl-content">
                    <div class="tl-title">Dzisiejsze zajęcia</div>
                    <div class="tl-desc">{{ ($stats['today_sessions'] ?? 0) > 0 ? ($stats['today_sessions'] . ' sesji zaplanowanych') : 'Brak zajęć na dziś' }}</div>
                </div>
                <div class="tl-check"></div>
            </a>
            <a href="{{ url('/payments') }}" class="timeline-item">
                <div class="tl-time">Finanse</div>
                <div class="tl-dot" style="--dot-color: #f59e0b;"></div>
                <div class="tl-content">
                    <div class="tl-title">Płatności do weryfikacji</div>
                    <div class="tl-desc">{{ ($stats['pending_payments'] ?? 0) > 0 ? ($stats['pending_payments'] . ' oczekujących potwierdzeń') : 'Wszystko zweryfikowane' }}</div>
                </div>
                <div class="tl-check"></div>
            </a>
            <a href="{{ url('/schedule') }}" class="timeline-item">
                <div class="tl-time">Plan</div>
                <div class="tl-dot" style="--dot-color: #8b5cf6;"></div>
                <div class="tl-content">
                    <div class="tl-title">Kalendarz zajęć</div>
                    <div class="tl-desc">Zarządzaj planem</div>
                </div>
                <div class="tl-check"></div>
            </a>
            <a href="{{ url('/groups') }}" class="timeline-item">
                <div class="tl-time">Grupy</div>
                <div class="tl-dot" style="--dot-color: #06b6d4;"></div>
                <div class="tl-content">
                    <div class="tl-title">Grupy treningowe</div>
                    <div class="tl-desc">Trenerzy i zawodnicy</div>
                </div>
                <div class="tl-check"></div>
            </a>
        @else
            {{-- User timeline --}}
            <div class="timeline-item {{ $nextSession ? '' : 'tl-empty' }}">
                <div class="tl-time">
                    @if($nextSession)
                        {{ $nextSession->start_time->format('H:i') }}
                    @else
                        —
                    @endif
                </div>
                <div class="tl-dot" style="--dot-color: var(--accent);"></div>
                <div class="tl-content">
                    @if($nextSession)
                        @php
                            $days = ['niedziela', 'poniedziałek', 'wtorek', 'środa', 'czwartek', 'piątek', 'sobota'];
                            $dayName = $days[$nextSession->start_time->dayOfWeek];
                        @endphp
                        <div class="tl-meta">{{ $nextSession->start_time->format('H:i') }} – {{ $nextSession->end_time->format('H:i') }} ({{ $nextSession->start_time->diffInMinutes($nextSession->end_time) }} min)</div>
                        <div class="tl-title">{{ $nextSession->group->name ?? 'Zajęcia' }}</div>
                        <div class="tl-desc">{{ ucfirst($dayName) }}</div>
                    @else
                        <div class="tl-title">Brak zaplanowanych zajęć</div>
                        <div class="tl-desc">Sprawdź kalendarz</div>
                    @endif
                </div>
                <div class="tl-check"></div>
            </div>
            <a href="{{ url('/schedule') }}" class="timeline-item">
                <div class="tl-time">Plan</div>
                <div class="tl-dot" style="--dot-color: #6366f1;"></div>
                <div class="tl-content">
                    <div class="tl-title">Mój Grafik</div>
                    <div class="tl-desc">Plan zajęć na ten tydzień</div>
                </div>
                <div class="tl-check"></div>
            </a>
            <a href="{{ url('/payments') }}" class="timeline-item">
                <div class="tl-time">Karnet</div>
                <div class="tl-dot" style="--dot-color: #f59e0b;"></div>
                <div class="tl-content">
                    <div class="tl-title">Moje Płatności</div>
                    <div class="tl-desc">Historia wpłat i status</div>
                </div>
                <div class="tl-check"></div>
            </a>
        @endif
    </div>
</div>
@endsection
