@extends('layouts.app')
@section('header', 'Płatności')

@section('content')
<div class="msc-page-content">
    <div id="msc-pay-status" class="msc-status-bar" style="display: none;"></div>

    @if(auth()->user()->role === 'msc_admin' || auth()->user()->role === 'msc_moderator')
    {{-- ==================== ADMIN VIEW ==================== --}}

    {{-- Generate payment form --}}
    <div class="msc-card">
        <div class="msc-card-header">
            <h3 class="msc-section-title">Generuj płatność</h3>
        </div>
        <div class="msc-pay-gen-mode">
            <button type="button" class="msc-pay-mode-btn active" data-mode="single">Dla użytkownika</button>
            <button type="button" class="msc-pay-mode-btn" data-mode="group">Dla grupy</button>
        </div>
        <form id="msc-gen-form" autocomplete="off">
            {{-- Single user picker --}}
            <div id="gen-single-picker" class="msc-pay-form-grid">
                <div class="msc-pay-field">
                    <label for="gen-user">Użytkownik</label>
                    <select id="gen-user"><option value="">Wybierz...</option></select>
                </div>
            </div>
            {{-- Group picker --}}
            <div id="gen-group-picker" class="msc-pay-form-grid" style="display:none;">
                <div class="msc-pay-field">
                    <label for="gen-group">Grupa</label>
                    <select id="gen-group"><option value="">Wybierz grupę...</option></select>
                </div>
                <div class="msc-pay-field">
                    <label>Członkowie grupy</label>
                    <div id="gen-group-members" class="msc-group-member-list">
                        <span class="msc-text-muted">Wybierz grupę</span>
                    </div>
                </div>
            </div>
            {{-- Common fields --}}
            <div class="msc-pay-form-grid">
                <div class="msc-pay-field">
                    <label for="gen-amount">Kwota (PLN)</label>
                    <input type="number" id="gen-amount" placeholder="np. 150" required min="0.01" max="99999" step="0.01">
                </div>
                <div class="msc-pay-field">
                    <label for="gen-due">Termin płatności</label>
                    <input type="date" id="gen-due">
                </div>
                <div class="msc-pay-field">
                    <label for="gen-period">Okres</label>
                    <input type="text" id="gen-period" placeholder="np. Kwiecień 2026" maxlength="100">
                </div>
                <div class="msc-pay-field msc-pay-desc-field">
                    <label for="gen-desc">Opis (opcjonalnie)</label>
                    <input type="text" id="gen-desc" placeholder="np. Opłata miesięczna" maxlength="500">
                </div>
            </div>
            <div class="msc-pay-actions">
                <button type="submit" class="msc-btn-gold">Generuj płatność</button>
                <span id="msc-gen-status" class="msc-status"></span>
            </div>
        </form>
    </div>

    {{-- Generated payments list --}}
    <div class="msc-card">
        <div class="msc-card-header">
            <h3 class="msc-section-title">Wygenerowane płatności</h3>
            <div class="msc-pay-tabs">
                <button type="button" class="msc-gen-tab active" data-status="">Wszystkie</button>
                <button type="button" class="msc-gen-tab" data-status="pending">Nieopłacone</button>
                <button type="button" class="msc-gen-tab" data-status="paid">Opłacone</button>
            </div>
        </div>
        <div class="msc-pay-filters">
            <div class="msc-filter-group">
                <label for="gen-filter-search">Szukaj użytkownika</label>
                <input type="text" id="gen-filter-search" placeholder="Email, imię lub nazwisko..." autocomplete="off">
            </div>
            <button type="button" id="gen-filter-reset" class="msc-btn-reset">Resetuj</button>
        </div>
        <div id="msc-gen-list" class="msc-confirmations-list">
            <p class="msc-text-muted">Ładowanie...</p>
        </div>
    </div>

    {{-- Confirmations --}}
    <div class="msc-card">
        <div class="msc-card-header">
            <h3 class="msc-section-title">Potwierdzenia przelewów</h3>
            <div class="msc-pay-tabs">
                <button type="button" class="msc-pay-tab active" data-status="pending">Oczekujące</button>
                <button type="button" class="msc-pay-tab" data-status="approved">Zatwierdzone</button>
                <button type="button" class="msc-pay-tab" data-status="rejected">Odrzucone</button>
            </div>
        </div>
        <div id="msc-admin-confirmations" class="msc-confirmations-list">
            <p class="msc-text-muted">Ładowanie...</p>
        </div>
    </div>

    @else
    {{-- ==================== USER VIEW ==================== --}}

    {{-- My assigned payments --}}
    <div class="msc-card">
        <h3 class="msc-section-title">Moje płatności do opłacenia</h3>
        <div id="msc-my-assigned" class="msc-confirmations-list">
            <p class="msc-text-muted">Ładowanie...</p>
        </div>
    </div>

    {{-- Upload confirmation --}}
    <div class="msc-card">
        <h3 class="msc-section-title">Wyślij potwierdzenie płatności</h3>
        <form id="msc-upload-form" enctype="multipart/form-data">
            <div class="msc-pay-form-grid">
                <div class="msc-pay-field">
                    <label for="pay-amount">Kwota (PLN)</label>
                    <input type="number" id="pay-amount" name="amount" placeholder="np. 150" required min="1" max="99999" step="0.01">
                </div>
                <div class="msc-pay-field">
                    <label for="pay-file">Potwierdzenie (zdjęcie/PDF)</label>
                    <input type="file" id="pay-file" name="file" accept=".jpg,.jpeg,.png,.pdf">
                </div>
                <div class="msc-pay-field msc-pay-desc-field">
                    <label for="pay-description">Opis (opcjonalnie)</label>
                    <input type="text" id="pay-description" name="description" placeholder="np. Za kwiecień 2026" maxlength="500">
                </div>
            </div>
            <div class="msc-pay-actions">
                <button type="submit" class="msc-btn-gold">Wyślij potwierdzenie</button>
                <span id="msc-upload-status" class="msc-status"></span>
            </div>
        </form>
    </div>

    {{-- My confirmation history --}}
    <div class="msc-card">
        <h3 class="msc-section-title">Historia potwierdzeń</h3>
        <div id="msc-my-history" class="msc-history-list">
            <p class="msc-text-muted">Ładowanie...</p>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
(function(){
    const CSRF = '{{ csrf_token() }}';
    const API  = '/api/';
    const IS_ADMIN = {{ auth()->user()->role === 'msc_admin' || auth()->user()->role === 'msc_moderator' ? 'true' : 'false' }};

    const statusBar = document.getElementById('msc-pay-status');

    function flash(msg, type) {
        statusBar.textContent = msg;
        statusBar.className = 'msc-status-bar' + (type ? ' ' + type : '');
        statusBar.style.display = 'block';
        setTimeout(() => { statusBar.style.display = 'none'; }, 5000);
    }

    function esc(t) { const d = document.createElement('div'); d.textContent = t; return d.innerHTML; }

    async function api(path, opts = {}) {
        const o = Object.assign({ headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } }, opts);
        const res = await fetch(API + path, o);
        if (!res.ok) {
            let m = 'HTTP ' + res.status;
            try { const j = await res.json(); if (j.message) m = j.message; } catch {}
            throw new Error(m);
        }
        return res.json();
    }

    async function apiJSON(path, body, method = 'POST') {
        return api(path, {
            method,
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        });
    }

    function statusLabel(s) {
        return { pending: 'Nieopłacone', paid: 'Opłacone', overdue: 'Zaległe' }[s] || s;
    }
    function confStatusLabel(s) {
        return { pending: 'Oczekuje', approved: 'Zatwierdzone', rejected: 'Odrzucone' }[s] || s;
    }

    // ================== ADMIN ==================
    if (IS_ADMIN) {
        let allUsersData = [], allGroupsData = [];
        let genMode = 'single';
        let genStatusFilter = '';
        let genSearchFilter = '';
        let allGenPayments = [];
        let confTab = 'pending';

        // --- Load users & groups for generator ---
        async function loadUsersGroups() {
            try {
                const data = await api('payments/users-with-groups');
                allUsersData = data.users || [];
                allGroupsData = data.groups || [];

                const userSel = document.getElementById('gen-user');
                userSel.innerHTML = '<option value="">Wybierz użytkownika...</option>' +
                    allUsersData.map(u => `<option value="${u.id}">${u.name} (${esc(u.email)})</option>`).join('');

                const grpSel = document.getElementById('gen-group');
                grpSel.innerHTML = '<option value="">Wybierz grupę...</option>' +
                    allGroupsData.map(g => `<option value="${g.id}">${esc(g.name)}</option>`).join('');
            } catch (e) { flash('Błąd ładowania użytkowników: ' + e.message, 'error'); }
        }

        // --- Mode toggle ---
        document.querySelectorAll('.msc-pay-mode-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.msc-pay-mode-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                genMode = btn.dataset.mode;
                document.getElementById('gen-single-picker').style.display = genMode === 'single' ? '' : 'none';
                document.getElementById('gen-group-picker').style.display = genMode === 'group' ? '' : 'none';
            });
        });

        // --- Group change → show members ---
        document.getElementById('gen-group')?.addEventListener('change', function() {
            const gid = parseInt(this.value);
            const box = document.getElementById('gen-group-members');
            if (!gid) { box.innerHTML = '<span class="msc-text-muted">Wybierz grupę</span>'; return; }
            const members = allUsersData.filter(u => u.groups.some(g => g.id === gid));
            if (!members.length) { box.innerHTML = '<span class="msc-text-muted">Brak członków w tej grupie</span>'; return; }
            box.innerHTML = members.map(u =>
                `<label class="msc-member-check"><input type="checkbox" value="${u.id}" checked> ${esc(u.name)} <small class="msc-text-muted">(${esc(u.email)})</small></label>`
            ).join('');
        });

        // --- Generate form submit ---
        document.getElementById('msc-gen-form')?.addEventListener('submit', async e => {
            e.preventDefault();
            const amount = parseFloat(document.getElementById('gen-amount').value);
            const due = document.getElementById('gen-due').value || null;
            const period = document.getElementById('gen-period').value.trim() || null;
            const desc = document.getElementById('gen-desc').value.trim() || null;
            const statusEl = document.getElementById('msc-gen-status');

            if (!amount || amount <= 0) { statusEl.textContent = 'Podaj kwotę.'; return; }

            try {
                if (genMode === 'single') {
                    const uid = document.getElementById('gen-user').value;
                    if (!uid) { statusEl.textContent = 'Wybierz użytkownika.'; return; }
                    await apiJSON('payments/generate', { user_id: parseInt(uid), amount, due_date: due, period_label: period, description: desc });
                    flash('Płatność wygenerowana!', 'success');
                } else {
                    const checks = document.querySelectorAll('#gen-group-members input[type=checkbox]:checked');
                    const ids = Array.from(checks).map(c => parseInt(c.value));
                    if (!ids.length) { statusEl.textContent = 'Zaznacz co najmniej jednego użytkownika.'; return; }
                    const res = await apiJSON('payments/generate-bulk', { user_ids: ids, amount, due_date: due, period_label: period, description: desc });
                    flash(res.message || 'Wygenerowano!', 'success');
                }
                statusEl.textContent = '';
                document.getElementById('msc-gen-form').reset();
                loadGenerated();
            } catch (err) {
                statusEl.textContent = '❌ ' + err.message;
            }
        });

        // --- Load generated payments ---
        async function loadGenerated() {
            const list = document.getElementById('msc-gen-list');
            list.innerHTML = '<p class="msc-text-muted">Ładowanie...</p>';
            try {
                const url = 'payments/generated' + (genStatusFilter ? '?status=' + genStatusFilter : '');
                allGenPayments = await api(url);
                renderGenerated();
            } catch (e) {
                list.innerHTML = `<p class="msc-text-error">Błąd: ${e.message}</p>`;
            }
        }

        function renderGenerated() {
            const list = document.getElementById('msc-gen-list');
            let data = allGenPayments;
            if (genSearchFilter) {
                const s = genSearchFilter.toLowerCase();
                data = data.filter(p =>
                    (p.user_name && p.user_name.toLowerCase().includes(s)) ||
                    (p.user_email && p.user_email.toLowerCase().includes(s))
                );
            }
            if (!data.length) {
                list.innerHTML = '<p class="msc-text-muted">Brak płatności.</p>';
                return;
            }
            list.innerHTML = data.map(p => `
                <div class="msc-conf-item" data-id="${p.id}">
                    <div class="msc-conf-header">
                        <div>
                            <span class="msc-conf-user">${esc(p.user_name)}</span>
                            <span class="msc-text-muted"> (${esc(p.user_email)})</span>
                        </div>
                        <span class="msc-conf-amount">${parseFloat(p.amount).toFixed(2)} PLN</span>
                    </div>
                    <div class="msc-conf-meta">
                        <span class="msc-conf-status ${p.status}">${statusLabel(p.status)}</span>
                        ${p.period_label ? `<span>📋 ${esc(p.period_label)}</span>` : ''}
                        ${p.due_date ? `<span>📅 Termin: ${p.due_date}</span>` : ''}
                        <span>🕐 Utworzono: ${p.created_at}</span>
                        ${p.paid_at ? `<span>✓ Opłacono: ${p.paid_at}</span>` : ''}
                    </div>
                    ${p.description ? `<div class="msc-conf-desc">${esc(p.description)}</div>` : ''}
                    ${p.status === 'pending' ? `
                    <div class="msc-conf-actions">
                        <button type="button" class="msc-btn-approve" data-gen-act="paid">✓ Oznacz opłacone</button>
                        <button type="button" class="msc-btn-reject" data-gen-act="delete">🗑 Usuń</button>
                    </div>` : ''}
                </div>
            `).join('');
        }

        // --- Gen tabs ---
        document.querySelectorAll('.msc-gen-tab').forEach(tab => {
            tab.addEventListener('click', () => {
                document.querySelectorAll('.msc-gen-tab').forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                genStatusFilter = tab.dataset.status;
                loadGenerated();
            });
        });

        // --- Gen search ---
        document.getElementById('gen-filter-search')?.addEventListener('input', function() {
            genSearchFilter = this.value;
            renderGenerated();
        });
        document.getElementById('gen-filter-reset')?.addEventListener('click', () => {
            document.getElementById('gen-filter-search').value = '';
            genSearchFilter = '';
            renderGenerated();
        });

        // --- Gen actions (mark paid / delete) ---
        document.getElementById('msc-gen-list')?.addEventListener('click', async e => {
            const item = e.target.closest('.msc-conf-item');
            if (!item) return;
            const id = item.dataset.id;
            const act = e.target.dataset.genAct;
            if (!act) return;

            if (act === 'paid') {
                if (!confirm('Oznaczyć tę płatność jako opłaconą?')) return;
                try {
                    await apiJSON('payments/generated/' + id + '/paid', {});
                    flash('Oznaczono jako opłacone.', 'success');
                    loadGenerated();
                } catch (err) { flash('Błąd: ' + err.message, 'error'); }
            } else if (act === 'delete') {
                if (!confirm('Usunąć tę płatność?')) return;
                try {
                    await api('payments/generated/' + id, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
                    flash('Płatność usunięta.', 'success');
                    loadGenerated();
                } catch (err) { flash('Błąd: ' + err.message, 'error'); }
            }
        });

        // === Confirmations (existing) ===
        const adminList = document.getElementById('msc-admin-confirmations');
        const confTabs = document.querySelectorAll('.msc-pay-tab');

        async function loadConfirmations() {
            if (!adminList) return;
            adminList.innerHTML = '<p class="msc-text-muted">Ładowanie...</p>';
            try {
                const data = await api('payments/confirmations?status=' + confTab);
                if (!data.length) { adminList.innerHTML = '<p class="msc-text-muted">Brak potwierdzeń.</p>'; return; }
                adminList.innerHTML = data.map(c => `
                    <div class="msc-conf-item" data-id="${c.id}">
                        <div class="msc-conf-header">
                            <div>
                                <span class="msc-conf-user">${esc(c.user_name)}</span>
                                <span class="msc-text-muted"> (${esc(c.user_email)})</span>
                            </div>
                            <span class="msc-conf-amount">${parseFloat(c.amount).toFixed(2)} PLN</span>
                        </div>
                        <div class="msc-conf-meta">
                            <span>📅 ${c.created_at}</span>
                            <span class="msc-conf-status ${c.status}">${confStatusLabel(c.status)}</span>
                            ${c.reviewed_by_name ? `<span>👤 ${esc(c.reviewed_by_name)}</span>` : ''}
                        </div>
                        ${c.description ? `<div class="msc-conf-desc">${esc(c.description)}</div>` : ''}
                        ${c.admin_note ? `<div class="msc-conf-note"><strong>Uwagi:</strong> ${esc(c.admin_note)}</div>` : ''}
                        ${c.status === 'pending' ? `
                        <div class="msc-conf-actions">
                            ${c.file_path ? `<button type="button" class="msc-btn-view" onclick="window.open('/storage/${c.file_path}', '_blank')">👁️ Plik</button>` : ''}
                            <button type="button" class="msc-btn-approve" data-conf-act="approve">✓ Zatwierdź</button>
                            <button type="button" class="msc-btn-reject" data-conf-act="reject">✗ Odrzuć</button>
                        </div>` : (c.file_path ? `<div class="msc-conf-actions"><button type="button" class="msc-btn-view" onclick="window.open('/storage/${c.file_path}', '_blank')">👁️ Plik</button></div>` : '')}
                    </div>
                `).join('');
            } catch (e) { adminList.innerHTML = `<p class="msc-text-error">Błąd: ${e.message}</p>`; }
        }

        confTabs.forEach(t => t.addEventListener('click', () => {
            confTabs.forEach(b => b.classList.remove('active'));
            t.classList.add('active');
            confTab = t.dataset.status;
            loadConfirmations();
        }));

        adminList?.addEventListener('click', async e => {
            const item = e.target.closest('.msc-conf-item');
            if (!item) return;
            const id = item.dataset.id;
            const act = e.target.dataset.confAct;
            if (!act) return;

            if (act === 'approve') {
                if (!confirm('Zatwierdzić tę płatność?')) return;
                try {
                    await apiJSON('payments/confirmations/' + id + '/approve', {});
                    flash('Zatwierdzone!', 'success');
                    loadConfirmations();
                } catch (err) { flash('Błąd: ' + err.message, 'error'); }
            } else if (act === 'reject') {
                const note = prompt('Podaj powód odrzucenia:');
                if (!note) return;
                try {
                    await apiJSON('payments/confirmations/' + id + '/reject', { admin_note: note });
                    flash('Odrzucone.', 'success');
                    loadConfirmations();
                } catch (err) { flash('Błąd: ' + err.message, 'error'); }
            }
        });

        // --- Init admin ---
        loadUsersGroups();
        loadGenerated();
        loadConfirmations();

    } else {
        // ================== USER ==================
        const assignedList = document.getElementById('msc-my-assigned');
        const historyList = document.getElementById('msc-my-history');
        const uploadForm = document.getElementById('msc-upload-form');
        const uploadStatus = document.getElementById('msc-upload-status');

        // --- Load my assigned payments ---
        async function loadAssigned() {
            if (!assignedList) return;
            assignedList.innerHTML = '<p class="msc-text-muted">Ładowanie...</p>';
            try {
                const data = await api('payments/generated?status=pending');
                if (!data.length) { assignedList.innerHTML = '<p class="msc-text-muted">Brak płatności do opłacenia. 🎉</p>'; return; }
                assignedList.innerHTML = data.map(p => `
                    <div class="msc-conf-item">
                        <div class="msc-conf-header">
                            <span class="msc-conf-amount">${parseFloat(p.amount).toFixed(2)} PLN</span>
                            <span class="msc-conf-status ${p.status}">${statusLabel(p.status)}</span>
                        </div>
                        <div class="msc-conf-meta">
                            ${p.period_label ? `<span>📋 ${esc(p.period_label)}</span>` : ''}
                            ${p.due_date ? `<span>📅 Termin: ${p.due_date}</span>` : ''}
                            <span>🕐 ${p.created_at}</span>
                        </div>
                        ${p.description ? `<div class="msc-conf-desc">${esc(p.description)}</div>` : ''}
                    </div>
                `).join('');
            } catch (e) { assignedList.innerHTML = `<p class="msc-text-error">Błąd: ${e.message}</p>`; }
        }

        // --- Load my confirmation history ---
        async function loadHistory() {
            if (!historyList) return;
            historyList.innerHTML = '<p class="msc-text-muted">Ładowanie...</p>';
            try {
                const data = await api('payments/history');
                if (!data.length) { historyList.innerHTML = '<p class="msc-text-muted">Brak historii.</p>'; return; }
                historyList.innerHTML = data.map(c => `
                    <div class="msc-conf-item">
                        <div class="msc-conf-header">
                            <span class="msc-conf-amount">${parseFloat(c.amount).toFixed(2)} PLN</span>
                            <span class="msc-conf-status ${c.status}">${confStatusLabel(c.status)}</span>
                        </div>
                        <div class="msc-conf-meta">
                            <span>📅 Wysłano: ${c.created_at}</span>
                            ${c.reviewed_at ? `<span>✓ Rozpatrzone: ${c.reviewed_at}</span>` : ''}
                        </div>
                        ${c.description ? `<div class="msc-conf-desc">${esc(c.description)}</div>` : ''}
                        ${c.admin_note ? `<div class="msc-conf-note"><strong>Uwagi admina:</strong> ${esc(c.admin_note)}</div>` : ''}
                    </div>
                `).join('');
            } catch (e) { historyList.innerHTML = `<p class="msc-text-error">Błąd: ${e.message}</p>`; }
        }

        // --- Upload form ---
        uploadForm?.addEventListener('submit', async e => {
            e.preventDefault();
            uploadStatus.textContent = 'Wysyłanie...';
            try {
                const res = await fetch(API + 'payments/confirmations', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                    body: new FormData(uploadForm)
                });
                if (!res.ok) { const err = await res.json().catch(() => ({})); throw new Error(err.message || 'HTTP ' + res.status); }
                const data = await res.json();
                uploadStatus.textContent = '✓ ' + (data.message || 'Wysłano!');
                uploadForm.reset();
                flash('Potwierdzenie wysłane!', 'success');
                loadHistory();
            } catch (err) {
                uploadStatus.textContent = '❌ ' + err.message;
            }
        });

        // --- Init user ---
        loadAssigned();
        loadHistory();
    }
})();
</script>
@endpush
