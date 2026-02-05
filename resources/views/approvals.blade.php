@extends('layouts.app')
@section('header', 'Rejestracje')

@section('content')
<div class="msc-page-content">
<div class="msc-card" style="margin-bottom:24px;">
    <div id="msc-appr-status" class="msc-status" aria-live="polite"></div>
    <table class="msc-table" aria-label="Lista oczekujących">
        <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Imię</th>
                <th>Nazwisko</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody id="msc-appr-body">
            <!-- JS Populated -->
        </tbody>
    </table>
</div>

<div class="msc-card">
    <h2 class="msc-header" style="margin:0 0 14px; font-size:1.3rem; text-shadow:none;">Aktywni użytkownicy</h2>
    <div id="msc-active-status" class="msc-status" aria-live="polite"></div>
    <table class="msc-table" aria-label="Lista aktywnych użytkowników">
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
        <tbody id="msc-active-body">
            <!-- JS Populated -->
        </tbody>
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
