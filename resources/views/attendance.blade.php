@extends('layouts.app')
@section('header', 'Lista obecności')
@section('breadcrumb-parent', 'Zarządzanie')
@section('breadcrumb-parent-url', '/dashboard')

@push('styles')
<style>
/* ================================================
   Attendance — Design System v3
   ================================================ */
.att-wrap {
    max-width: 860px;
    margin: 0 auto;
}

/* ---- Toolbar ---- */
.att-toolbar-card {
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 0;
    margin-bottom: 20px;
    overflow: hidden;
}
.att-toolbar-inner {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 14px 20px;
}
.att-nav-btn {
    width: 36px;
    height: 36px;
    display: grid;
    place-items: center;
    background: rgba(255,255,255,.03);
    border: 1px solid var(--border);
    border-radius: var(--r-sm);
    color: var(--text-secondary);
    cursor: pointer;
    transition: all var(--ease);
}
.att-nav-btn:hover { background: var(--accent-muted); color: var(--accent); border-color: rgba(212,175,55,.3); }
.att-nav-btn:active { transform: scale(.93); }
.att-date-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 8px;
}
.att-date-icon {
    width: 32px;
    height: 32px;
    display: grid;
    place-items: center;
    background: var(--accent-muted);
    border-radius: var(--r-sm);
    color: var(--accent);
    flex-shrink: 0;
}
.att-date {
    font-size: 15px;
    font-weight: 700;
    color: var(--text);
    letter-spacing: -.2px;
}
.att-spacer { flex: 1; }
.att-today-btn {
    height: 34px;
    padding: 0 18px;
    background: rgba(255,255,255,.04);
    border: 1px solid var(--border-hover);
    border-radius: var(--r-sm);
    color: var(--text-secondary);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    letter-spacing: .3px;
    transition: all var(--ease);
}
.att-today-btn:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-muted); }

/* ---- Status / Empty ---- */
.att-status {
    font-size: 13px;
    color: var(--text-tertiary);
    padding: 40px 20px;
    text-align: center;
    letter-spacing: .1px;
}
.att-status:empty { display: none; }
.att-status.is-error { color: var(--red); padding: 12px 0; }

/* ---- Sessions ---- */
.att-sessions {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

/* Session card */
.att-session {
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    overflow: hidden;
    transition: border-color var(--ease);
}
.att-session:hover { border-color: var(--border-hover); }
.att-session-head {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    padding: 16px 20px;
    background: var(--bg-surface);
    border-bottom: 1px solid var(--border);
}
.att-session-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--text);
    letter-spacing: -.1px;
}
.att-session-time {
    font-size: 12px;
    color: var(--text-tertiary);
    font-weight: 500;
    padding: 2px 8px;
    background: rgba(255,255,255,.04);
    border-radius: var(--r-xs);
}
.att-chips {
    display: inline-flex;
    gap: 5px;
    margin-left: auto;
    flex-wrap: wrap;
}
.att-chip {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    font-size: 11px;
    padding: 4px 10px;
    border-radius: 20px;
    font-weight: 600;
    letter-spacing: .2px;
}
.att-chip b { font-weight: 700; }
.att-chip-present { background: var(--green-muted); color: var(--green); }
.att-chip-absent  { background: var(--red-muted); color: var(--red); }
.att-chip-excused { background: var(--yellow-muted); color: var(--yellow); }
.att-chip-none    { background: rgba(100,100,100,.10); color: #777; }

/* ---- Table ---- */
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
    color: var(--text-tertiary);
    text-transform: uppercase;
    letter-spacing: .7px;
    padding: 10px 18px;
    border-bottom: 1px solid var(--border);
    background: var(--bg);
}
.att-table tbody td {
    padding: 11px 18px;
    border-bottom: 1px solid rgba(255,255,255,.03);
    color: var(--text-secondary);
    vertical-align: middle;
}
.att-table tbody tr:last-child td { border-bottom: none; }
.att-table tbody tr { transition: background .1s; }
.att-table tbody tr:hover { background: var(--accent-muted); }

/* Status left accent */
.att-row-present td:first-child { box-shadow: inset 3px 0 0 var(--green); }
.att-row-absent td:first-child  { box-shadow: inset 3px 0 0 var(--red); }
.att-row-excused td:first-child { box-shadow: inset 3px 0 0 var(--yellow); }

/* ---- Select ---- */
.att-select {
    background: var(--bg);
    border: 1px solid var(--border);
    color: var(--text-secondary);
    padding: 7px 28px 7px 12px;
    border-radius: var(--r-sm);
    font-size: 12px;
    font-weight: 500;
    font-family: inherit;
    cursor: pointer;
    transition: all var(--ease);
    min-width: 120px;
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='%23555' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
}
.att-select:focus { border-color: var(--accent); outline: none; box-shadow: 0 0 0 2px var(--accent-muted); }
.att-select.is-present { border-color: var(--green); color: var(--green); background-color: var(--green-muted); }
.att-select.is-absent  { border-color: var(--red); color: var(--red); background-color: var(--red-muted); }
.att-select.is-excused { border-color: var(--yellow); color: var(--yellow); background-color: var(--yellow-muted); }

/* ---- Legend ---- */
.att-legend-card {
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 18px 22px;
    margin-top: 20px;
}
.att-legend-title {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--text-tertiary);
    margin-bottom: 12px;
}
.att-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 18px;
    font-size: 12px;
    color: var(--text-secondary);
    align-items: center;
}
.att-legend span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.att-legend-dot {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}
.att-legend-dot.present { background: var(--green); box-shadow: 0 0 6px rgba(34,197,94,.4); }
.att-legend-dot.absent  { background: var(--red); box-shadow: 0 0 6px rgba(239,68,68,.4); }
.att-legend-dot.excused { background: var(--yellow); box-shadow: 0 0 6px rgba(234,179,8,.4); }

/* Child badge */
.att-child-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: var(--purple-muted);
    color: var(--purple);
    font-size: 10px;
    font-weight: 700;
}
.att-parent-label { font-size: 11px; color: var(--text-tertiary); font-weight: 400; }
.att-name-link { color: inherit; text-decoration: none; transition: color var(--ease); }
.att-name-link:hover { color: var(--accent); }

/* ---- Mobile ---- */
@media (max-width: 640px) {
    .att-wrap { padding: 0; }
    .att-toolbar-card { border-radius: var(--r-md); margin-bottom: 14px; }
    .att-toolbar-inner { padding: 10px 12px; gap: 4px; }
    .att-nav-btn { width: 32px; height: 32px; border-radius: var(--r-sm); }
    .att-date-wrap { gap: 6px; padding: 0 4px; }
    .att-date-icon { width: 28px; height: 28px; border-radius: var(--r-xs); }
    .att-date-icon svg { width: 14px; height: 14px; }
    .att-date { font-size: 13px; }
    .att-today-btn { height: 30px; padding: 0 12px; font-size: 11px; border-radius: var(--r-sm); }
    .att-status { padding: 24px 12px; font-size: 12px; }
    .att-session { border-radius: var(--r-md); }
    .att-session-head { padding: 12px 14px; gap: 6px; }
    .att-session-title { font-size: 13px; }
    .att-session-time { font-size: 11px; padding: 2px 6px; }
    .att-chips { margin-left: 0; width: 100%; }
    .att-chip { font-size: 10px; padding: 3px 8px; }
    .att-table thead th { padding: 8px 12px; font-size: 9px; }
    .att-table tbody td { padding: 9px 12px; font-size: 12px; }
    .att-select { min-width: 100px; font-size: 11px; padding: 6px 24px 6px 10px; }
    .att-legend-card { padding: 14px 16px; border-radius: var(--r-md); margin-top: 14px; }
    .att-legend { gap: 12px; font-size: 11px; }
}
</style>
@endpush

@section('content')
<div class="att-wrap">

    {{-- Date navigation --}}
    <div class="att-toolbar-card">
        <div class="att-toolbar-inner">
            <button type="button" class="att-nav-btn" data-att-nav="prev" aria-label="Poprzedni dzień">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <div class="att-date-wrap">
                <div class="att-date-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <span class="att-date" id="att-date" aria-live="polite"></span>
            </div>
            <button type="button" class="att-nav-btn" data-att-nav="next" aria-label="Następny dzień">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
            <span class="att-spacer"></span>
            <button type="button" class="att-today-btn" data-att-nav="today">Dzisiaj</button>
        </div>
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
            <span><strong style="color:#444;font-weight:500">—</strong> Brak decyzji</span>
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
