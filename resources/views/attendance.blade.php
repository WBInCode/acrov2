@extends('layouts.app')
@section('header', 'Lista obecności')

@section('content')
<div class="msc-page-content">
<div class="msc-card">
    <div class="msc-sched-toolbar">
        <button type="button" class="sched-nav-btn" data-att-nav="prev" aria-label="Poprzedni">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
        </button>
        <span class="msc-att-date" aria-live="polite"></span>
        <button type="button" class="sched-nav-btn" data-att-nav="next" aria-label="Następny">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
        </button>
        <span class="msc-spacer"></span>
        <button type="button" class="sched-today-btn" data-att-nav="today">Dzisiaj</button>
    </div>
</div>
<div id="msc-att-status" class="msc-status" aria-live="polite"></div>
<div class="msc-table-wrap">
    <div id="msc-att-sessions" class="msc-att-sessions">
        <!-- JS will populate this -->
    </div>
</div>
<div class="msc-card">
    <div class="msc-legend-title">Legenda statusów</div>
    <div class="msc-att-legend">
        <span><i class="present"></i> Obecny – uczestnik brał udział</span>
        <span><i class="absent"></i> Nieobecny – brak udziału</span>
        <span><i class="excused"></i> Uspraw. – nieobecność usprawiedliwiona</span>
        <span><strong>—</strong> brak decyzji</span>
        <span><span class="msc-att-child-badge" style="position:relative;top:-1px">D</span> Dziecko</span>
    </div>
</div>
</div>

<style>
.msc-att-child-badge { display:inline-block; width:20px; height:20px; line-height:20px; text-align:center; border-radius:50%; background:rgba(168,85,247,0.2); color:#c084fc; font-size:11px; font-weight:700; }
.msc-att-parent-label { font-size:11px; color:#888; font-weight:400; }
.msc-att-name-link { color:inherit; text-decoration:none; }
.msc-att-name-link:hover { color:var(--accent, #D4AF37); text-decoration:underline; }
</style>
@endsection

@push('scripts')
<script>
    window.MSC_ATTENDANCE = {
        root: '/api/',
        nonce: '{{ csrf_token() }}',
        i18n: {
            loading: 'Ładowanie...',
            noSessions: 'Brak sesji w tym dniu.',
            sessionsCount: 'Sesje: %d',
            loadingParticipants: 'Ładowanie uczestników...',
            noParticipants: 'Brak uczestników w tej grupie.',
            saving: 'Zapisywanie...',
            saved: 'Zapisano.',
            presentCol: 'Obecny'
        }
    };
</script>
<script src="{{ asset('assets/attendance.js') }}"></script>
@endpush
