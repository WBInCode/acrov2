@extends('layouts.app')
@section('header', 'Rejestracje')

@push('styles')
<style>
/* ================================================
   Approvals — Premium Dark Theme
   ================================================ */
.apr-page { max-width: 960px; margin: 0 auto; display: flex; flex-direction: column; gap: 16px; }

.apr-card {
    background: linear-gradient(135deg, #131313 0%, #0f0f0f 100%);
    border: 1px solid #1c1c1c;
    border-radius: 14px;
    padding: 22px 24px;
    overflow: hidden;
}
.apr-heading {
    font-size: 15px;
    font-weight: 700;
    color: #D4AF37;
    margin: 0 0 6px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.apr-heading svg { opacity: .7; flex-shrink: 0; }
.apr-status {
    font-size: 12px;
    color: #555;
    margin-bottom: 14px;
}
.apr-status.apr-error { color: #f87171; }

/* ---- Table ---- */
.apr-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.apr-table thead th {
    text-align: left;
    font-size: 10px;
    font-weight: 600;
    color: #555;
    text-transform: uppercase;
    letter-spacing: .7px;
    padding: 8px 12px;
    border-bottom: 1px solid #1c1c1c;
}
.apr-table tbody td {
    padding: 12px 12px;
    color: #ccc;
    border-bottom: 1px solid rgba(255,255,255,.03);
    vertical-align: middle;
}
.apr-table tbody tr { transition: background .12s; }
.apr-table tbody tr:hover { background: rgba(255,255,255,.02); }
.apr-table tbody tr:last-child td { border-bottom: none; }

/* Email column */
.apr-table td:nth-child(2) { color: #999; font-size: 12px; }

/* Role pill */
.apr-role { display: inline-block; padding: 3px 10px; border-radius: 7px; font-size: 11px; font-weight: 600; }
.apr-role-admin { background: rgba(212,175,55,.12); color: #D4AF37; }
.apr-role-mod { background: rgba(96,165,250,.1); color: #60a5fa; }
.apr-role-user { background: rgba(255,255,255,.05); color: #888; }

/* ---- Action Buttons ---- */
.apr-btn {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 5px 12px;
    border-radius: 7px;
    border: 1px solid #222;
    background: rgba(255,255,255,.04);
    color: #bbb;
    font-size: 11px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    transition: all .15s;
    white-space: nowrap;
}
.apr-btn:hover { border-color: #444; color: #eee; background: rgba(255,255,255,.07); }
.apr-btn-approve { border-color: rgba(34,197,94,.25); color: #4ade80; background: rgba(34,197,94,.06); }
.apr-btn-approve:hover { background: rgba(34,197,94,.12); border-color: rgba(34,197,94,.4); }
.apr-btn-gold { border-color: rgba(212,175,55,.25); color: #D4AF37; background: rgba(212,175,55,.06); }
.apr-btn-gold:hover { background: rgba(212,175,55,.12); border-color: rgba(212,175,55,.4); }
.apr-btn-blue { border-color: rgba(96,165,250,.2); color: #60a5fa; background: rgba(96,165,250,.06); }
.apr-btn-blue:hover { background: rgba(96,165,250,.12); border-color: rgba(96,165,250,.35); }
.apr-btn-danger { border-color: rgba(239,68,68,.2); color: #f87171; background: rgba(239,68,68,.06); }
.apr-btn-danger:hover { background: rgba(239,68,68,.12); border-color: rgba(239,68,68,.4); }
.apr-btn-you { border: none; background: none; color: #555; cursor: default; padding: 5px 0; }

.apr-actions { display: flex; gap: 5px; flex-wrap: wrap; }

/* ---- Empty state ---- */
.apr-empty { text-align: center; color: #444; padding: 28px; font-size: 13px; }

/* ---- Mobile ---- */
@media (max-width: 768px) {
    .apr-card { padding: 16px; }
    .apr-table { font-size: 12px; }
    .apr-table thead { display: none; }
    .apr-table tbody tr {
        display: flex;
        flex-wrap: wrap;
        gap: 4px 12px;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255,255,255,.04);
    }
    .apr-table tbody td {
        padding: 0;
        border: none;
    }
    .apr-table tbody td:first-child { display: none; }
    .apr-table td:nth-child(2) { width: 100%; font-size: 11px; order: 2; }
    .apr-table td:nth-child(3),
    .apr-table td:nth-child(4) { font-weight: 600; }
    .apr-table td:last-child { width: 100%; order: 10; margin-top: 6px; }
}
@media (max-width: 480px) {
    .apr-btn { padding: 4px 8px; font-size: 10px; }
}
</style>
@endpush

@section('content')
<div class="apr-page">
    <div class="apr-card">
        <h2 class="apr-heading">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2" stroke-linecap="round"><path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
            Oczekujące rejestracje
        </h2>
        <div id="msc-appr-status" class="apr-status" aria-live="polite"></div>
        <table class="apr-table" aria-label="Lista oczekujących">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Imię</th>
                    <th>Nazwisko</th>
                    <th>Akcje</th>
                </tr>
            </thead>
            <tbody id="msc-appr-body"></tbody>
        </table>
    </div>

    <div class="apr-card">
        <h2 class="apr-heading">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2" stroke-linecap="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
            Aktywni użytkownicy
        </h2>
        <div id="msc-active-status" class="apr-status" aria-live="polite"></div>
        <table class="apr-table" aria-label="Lista aktywnych użytkowników">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Imię</th>
                    <th>Nazwisko</th>
                    <th>Rola</th>
                    <th>Akcje</th>
                </tr>
            </thead>
            <tbody id="msc-active-body"></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.MSC_APPROVALS = {
        root: '/api/',
        nonce: '{{ csrf_token() }}',
        currentUserId: 1,
        canChangeRoles: 1,
        i18n: { loading: 'Ładowanie...', nonePending: 'Brak oczekujących.', pendingCount: 'Oczekujących: %d', approve: 'Akceptuj', reject: 'Odrzuć', confirmDelete: 'Usunąć?', activeCount: 'Aktywnych: %d', noneActive: 'Brak aktywnych', user: 'Użytkownik', admin: 'Administrator', moderator: 'Moderator', takeAdmin: 'Zabierz admina', giveAdmin: 'Nadaj admina', giveModerator: 'Nadaj moderatora', takeModerator: 'Zabierz moderatora', deleteUser: 'Usuń', takeAdminToMod: 'Zmień na moderatora', noRolePerms: 'Brak uprawnień', you: '(Ty)', processing: 'Przetwarzanie...', error: 'Błąd', emptyShort: 'Brak' }
    };
</script>
<script src="{{ asset('assets/approvals.js') }}"></script>
@endpush
