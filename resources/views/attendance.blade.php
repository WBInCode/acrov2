@extends('layouts.app')
@section('header', 'Lista obecności')

@section('content')
<div class="msc-page-content">
<div class="msc-card" style="margin-bottom:16px;">
    <h2 class="msc-header" style="margin:0 0 12px; font-size:1.35rem; text-shadow:none;">Lista obecności</h2>
    <div class="msc-sched-toolbar">
        <button type="button" class="msc-btn-outline msc-nav-btn" data-att-nav="prev" aria-label="Poprzedni">
            <span class="msc-nav-ico" aria-hidden="true">&lt;</span>
        </button>
        <span class="msc-att-date" aria-live="polite"></span>
        <button type="button" class="msc-btn-outline msc-nav-btn" data-att-nav="next" aria-label="Następny">
            <span class="msc-nav-ico" aria-hidden="true">&gt;</span>
        </button>
        <span class="msc-spacer"></span>
        <button type="button" class="msc-btn msc-btn-ghost" data-att-nav="today">Dzisiaj</button>
    </div>
</div>
<div id="msc-att-status" class="msc-status" aria-live="polite"></div>
<div class="msc-table-wrap">
    <div id="msc-att-sessions" class="msc-att-sessions">
        <!-- JS will populate this -->
    </div>
</div>
<div class="msc-card" style="margin-top:12px; padding:10px 14px;">
    <div style="font-weight:600; font-size:.8rem; margin-bottom:6px; letter-spacing:.5px; text-transform:uppercase;">
        Legenda statusów</div>
    <div class="msc-att-legend">
        <span><i class="present"></i> Obecny – uczestnik brał udział</span>
        <span><i class="absent"></i> Nieobecny – brak udziału</span>
        <span><i class="excused"></i> Uspraw. – nieobecność usprawiedliwiona</span>
        <span><strong>—</strong> brak decyzji</span>
    </div>
</div>
</div>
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
