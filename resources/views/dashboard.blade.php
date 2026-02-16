@extends('layouts.app')

@section('header', 'Pulpit')

@section('content')
<div class="msc-grid-dashboard">
    
    <!-- Welcome Card -->
    <div class="msc-widget msc-welcome-card">
        <div class="msc-welcome-text">
            <h2>Witaj, {{ Auth::user()->first_name }}! 👋</h2>
            <p>
                @if(Auth::user()->isAdmin())
                    Panel Administratora. Masz pełną kontrolę nad systemem.
                @else
                    Twoje centrum treningowe. Sprawdź nadchodzące zajęcia i postępy.
                @endif
            </p>
        </div>
        <div class="msc-welcome-action">
            <a href="{{ url('/schedule') }}" style="background: var(--msc-gold); color: #000; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: 700; display: inline-block;">
                Otwórz Kalendarz
            </a>
        </div>
    </div>

    <!-- ADMIN / MODERATOR / COACH VIEW -->
    @if(in_array(Auth::user()->role, ['msc_admin', 'msc_moderator', 'coach']))
        @if(Auth::user()->role !== 'coach')
        <a href="{{ url('/approvals') }}" class="msc-widget">
            <div class="msc-widget-icon">🧾</div>
            <div class="msc-widget-title">Nowe Rejestracje</div>
            <div class="msc-widget-desc">Sprawdź i zatwierdź oczekujących użytkowników.</div>
        </a>
        @endif
        
        <a href="{{ url('/attendance') }}" class="msc-widget">
            <div class="msc-widget-icon">✅</div>
            <div class="msc-widget-title">Obecności</div>
            <div class="msc-widget-desc">Szybkie sprawdzanie list obecności na dzisiaj.</div>
        </a>

        @if(Auth::user()->role !== 'coach')
        <a href="{{ url('/payments') }}" class="msc-widget">
            <div class="msc-widget-icon">💳</div>
            <div class="msc-widget-title">Płatności</div>
            <div class="msc-widget-desc">Monitoruj wpłaty i statusy karnetów.</div>
        </a>
        @endif

        <a href="{{ url('/messages') }}" class="msc-widget">
            <div class="msc-widget-icon">✉️</div>
            <div class="msc-widget-title">Centrum Wiadomości</div>
            <div class="msc-widget-desc">Komunikacja z kursantami i rodzicami.</div>
        </a>

        <a href="{{ url('/class-types') }}" class="msc-widget">
            <div class="msc-widget-icon">🏷️</div>
            <div class="msc-widget-title">Typy zajęć</div>
            <div class="msc-widget-desc">Zarządzaj kategoriami zajęć (Akrobatyka, Balet, itp.).</div>
        </a>

        <a href="{{ url('/groups') }}" class="msc-widget">
            <div class="msc-widget-icon">🏋️</div>
            <div class="msc-widget-title">Grupy treningowe</div>
            <div class="msc-widget-desc">Dodawaj grupy, przypisuj trenerów i uczestników.</div>
        </a>
    
    <!-- CLIENT VIEW -->
    @else
        <div class="msc-widget" style="border-color: var(--msc-gold);">
            <div class="msc-widget-icon">📅</div>
            <div class="msc-widget-title">Następny Trening</div>
            <div class="msc-widget-desc">
                Twoje najbliższe zajęcia: <br>
                @if($nextSession)
                    @php
                        $days = ['niedziela', 'poniedziałek', 'wtorek', 'środa', 'czwartek', 'piątek', 'sobota'];
                        $dayName = $days[$nextSession->start_time->dayOfWeek];
                    @endphp
                    <strong style="color: #fff; font-size: 1.1rem; display:block; margin-top:5px;">
                        {{ ucfirst($dayName) }}, {{ $nextSession->start_time->format('H:i') }} ({{ $nextSession->group->name ?? 'Zajęcia' }})
                    </strong>
                @else
                    <span style="color: #888; font-size: 0.95rem; display:block; margin-top:5px;">Brak zaplanowanych zajęć</span>
                @endif
            </div>
        </div>

        <a href="{{ url('/schedule') }}" class="msc-widget">
            <div class="msc-widget-icon">🗓️</div>
            <div class="msc-widget-title">Mój Grafik</div>
            <div class="msc-widget-desc">Zobacz pełny plan zajęć na ten tydzień.</div>
        </a>

        <a href="{{ url('/payments') }}" class="msc-widget">
            <div class="msc-widget-icon">💳</div>
            <div class="msc-widget-title">Moje Płatności</div>
            <div class="msc-widget-desc">Sprawdź ważność karnetu i historię wpłat.</div>
        </a>

        <a href="{{ url('/messages') }}" class="msc-widget">
            <div class="msc-widget-icon">✉️</div>
            <div class="msc-widget-title">Napisz do Trenera</div>
            <div class="msc-widget-desc">Masz pytania? Skontaktuj się z nami.</div>
        </a>
    @endif

</div>
@endsection
