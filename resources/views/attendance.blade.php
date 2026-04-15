@extends('layouts.app')
@section('header', 'Lista obecności')

@push('styles')
<style>
/* ---- Attendance page overrides ---- */
.att-wrap {
    max-width: 900px;
    margin: 0 auto;
}

/* Toolbar card */
.att-toolbar-card {
    background: #111;
    border: 1px solid #1e1e1e;
    border-radius: 12px;
    padding: 14px 20px;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.att-nav-btn {
    width: 34px;
    height: 34px;
    display: grid;
    place-items: center;
    background: transparent;
    border: 1px solid transparent;
    border-radius: 8px;
    color: #777;
    cursor: pointer;
    transition: all .12s;
}
.att-nav-btn:hover { background: #1a1a1a; color: #ddd; border-color: #2a2a2a; }
.att-nav-btn:active { transform: scale(.92); }
.att-date {
    font-size: 15px;
    font-weight: 700;
    color: #e8e8e8;
    padding: 0 6px;
    letter-spacing: -.2px;
}
.att-spacer { flex: 1; }
.att-today-btn {
    height: 32px;
    padding: 0 16px;
    background: transparent;
    border: 1px solid #2a2a2a;
    border-radius: 8px;
    color: #999;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    transition: all .12s;
}
.att-today-btn:hover { border-color: #D4AF37; color: #D4AF37; background: rgba(212,175,55,.08); }

/* Status message */
.att-status {
    font-size: 13px;
    color: #666;
    padding: 8px 0;
    text-align: center;
}
.att-status.is-error { color: #ef4444; }

/* Sessions container */
.att-sessions {
    display: flex;
    flex-direction: column;
    gap: 12px;
    min-height: 100px;
}

/* Session card */
.att-session {
    background: #111;
    border: 1px solid #1e1e1e;
    border-radius: 12px;
    overflow: hidden;
}
.att-session-head {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    padding: 14px 18px;
    border-bottom: 1px solid #1a1a1a;
    background: #0f0f0f;
}
.att-session-title {
    font-size: 15px;
    font-weight: 700;
    color: #fff;
}
.att-session-time {
    font-size: 12px;
    color: #888;
    font-weight: 500;
}
.att-chips {
    display: inline-flex;
    gap: 6px;
    margin-left: auto;
    flex-wrap: wrap;
}
.att-chip {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    font-size: 11px;
    padding: 3px 10px;
    border-radius: 20px;
    font-weight: 600;
    letter-spacing: .2px;
}
.att-chip-present { background: rgba(16,185,129,.12); color: #34d399; }
.att-chip-absent  { background: rgba(239,68,68,.12); color: #f87171; }
.att-chip-excused { background: rgba(245,158,11,.12); color: #fbbf24; }
.att-chip-none    { background: rgba(136,136,136,.10); color: #888; }

/* Participants table */
.att-session-body { padding: 0; }
.att-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.att-table thead th {
    text-align: left;
    font-size: 10px;
    font-weight: 600;
    color: #555;
    text-transform: uppercase;
    letter-spacing: .6px;
    padding: 10px 16px;
    border-bottom: 1px solid #1a1a1a;
    background: #0d0d0d;
}
.att-table tbody td {
    padding: 10px 16px;
    border-bottom: 1px solid #141414;
    color: #ccc;
    vertical-align: middle;
}
.att-table tbody tr:last-child td { border-bottom: none; }
.att-table tbody tr:hover { background: rgba(255,255,255,.02); }

/* Status indicator left border */
.att-row-present td:first-child { box-shadow: inset 3px 0 0 #10b981; }
.att-row-absent td:first-child  { box-shadow: inset 3px 0 0 #ef4444; }
.att-row-excused td:first-child { box-shadow: inset 3px 0 0 #f59e0b; }

/* Select dropdown */
.att-select {
    background: #0c0c0c;
    border: 1px solid #222;
    color: #ccc;
    padding: 6px 10px;
    border-radius: 8px;
    font-size: 12px;
    font-family: inherit;
    cursor: pointer;
    transition: border-color .15s;
    min-width: 110px;
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23666' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 8px center;
    padding-right: 24px;
}
.att-select:focus { border-color: #D4AF37; outline: none; box-shadow: 0 0 0 2px rgba(212,175,55,.15); }
.att-select.is-present { border-color: #10b981; color: #34d399; }
.att-select.is-absent  { border-color: #ef4444; color: #f87171; }
.att-select.is-excused { border-color: #f59e0b; color: #fbbf24; }

/* Legend */
.att-legend-card {
    background: #111;
    border: 1px solid #1e1e1e;
    border-radius: 12px;
    padding: 16px 20px;
    margin-top: 16px;
}
.att-legend-title {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .8px;
    color: #555;
    margin-bottom: 10px;
}
.att-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    font-size: 12px;
    color: #888;
    align-items: center;
}
.att-legend-dot {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    margin-right: 5px;
    vertical-align: middle;
}
.att-legend-dot.present { background: #10b981; }
.att-legend-dot.absent  { background: #ef4444; }
.att-legend-dot.excused { background: #f59e0b; }

/* Child badge */
.att-child-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: rgba(168,85,247,.15);
    color: #c084fc;
    font-size: 10px;
    font-weight: 700;
}
.att-parent-label { font-size: 11px; color: #666; font-weight: 400; }
.att-name-link { color: inherit; text-decoration: none; transition: color .12s; }
.att-name-link:hover { color: #D4AF37; }

/* ---- Mobile ---- */
@media (max-width: 640px) {
    .att-toolbar-card {
        padding: 10px 12px;
        border-radius: 10px;
        gap: 4px;
    }
    .att-nav-btn { width: 30px; height: 30px; }
    .att-date { font-size: 13px; padding: 0 4px; }
    .att-today-btn { height: 28px; padding: 0 12px; font-size: 11px; }
    .att-session-head { padding: 10px 12px; gap: 6px; }
    .att-session-title { font-size: 13px; }
    .att-chips { margin-left: 0; width: 100%; }
    .att-chip { font-size: 10px; padding: 2px 7px; }
    .att-table thead th { padding: 8px 10px; font-size: 9px; }
    .att-table tbody td { padding: 8px 10px; font-size: 12px; }
    .att-select { min-width: 90px; font-size: 11px; padding: 5px 22px 5px 8px; }
    .att-legend-card { padding: 12px 14px; }
    .att-legend { gap: 10px; font-size: 11px; }
}
</style>
@endpush

@section('content')
<div class="att-wrap">

    {{-- Date navigation --}}
    <div class="att-toolbar-card">
        <button type="button" class="att-nav-btn" data-att-nav="prev" aria-label="Poprzedni dzień">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
        </button>
        <span class="att-date" id="att-date" aria-live="polite"></span>
        <button type="button" class="att-nav-btn" data-att-nav="next" aria-label="Następny dzień">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
        </button>
        <span class="att-spacer"></span>
        <button type="button" class="att-today-btn" data-att-nav="today">Dzisiaj</button>
    </div>

    {{-- Status --}}
    <div class="att-status" id="att-status" aria-live="polite"></div>

    {{-- Sessions --}}
    <div class="att-sessions" id="att-sessions"></div>

    {{-- Legend --}}
    <div class="att-legend-card">
        <div class="att-legend-title">Legenda statusów</div>
        <div class="att-legend">
            <span><span class="att-legend-dot present"></span> Obecny</span>
            <span><span class="att-legend-dot absent"></span> Nieobecny</span>
            <span><span class="att-legend-dot excused"></span> Usprawiedliwiony</span>
            <span><strong style="color:#555">—</strong> Brak decyzji</span>
            <span><span class="att-child-badge">J</span> Junior</span>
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
            loadingParticipants: 'Ładowanie zawodników...',
            noParticipants: 'Brak zawodników w tej grupie.',
            saving: 'Zapisywanie...',
            saved: 'Zapisano.',
            presentCol: 'Obecny'
        }
    };
</script>
<script src="{{ asset('assets/attendance.js') }}"></script>
@endpush
