@extends('layouts.app')
@section('header', 'Płatności')

@section('content')
<div class="msc-page-content">
    <!-- Status messages -->
    <div id="msc-pay-status" class="msc-status-bar" style="display: none;"></div>

    @if(auth()->user()->role === 'msc_admin' || auth()->user()->role === 'msc_moderator')
    <!-- Admin/Moderator View: Pending confirmations -->
    <div class="msc-card" style="margin-bottom: 20px;">
        <div class="msc-card-header">
            <h3 style="margin: 0; font-size: 1rem; color: var(--msc-gold);">🔔 Potwierdzenia oczekujące na weryfikację</h3>
            <div class="msc-pay-tabs">
                <button type="button" class="msc-pay-tab active" data-status="pending">Oczekujące</button>
                <button type="button" class="msc-pay-tab" data-status="approved">Zatwierdzone</button>
                <button type="button" class="msc-pay-tab" data-status="rejected">Odrzucone</button>
            </div>
        </div>
        <div id="msc-admin-confirmations" class="msc-confirmations-list">
            <p style="color: #888;">Ładowanie...</p>
        </div>
    </div>

    <!-- Admin: All payments history with filters -->
    <div class="msc-card" style="margin-bottom: 20px;">
        <div class="msc-card-header">
            <h3 style="margin: 0; font-size: 1rem; color: var(--msc-gold);">📊 Historia wszystkich płatności</h3>
        </div>
        
        <!-- Filters -->
        <div class="msc-pay-filters">
            <div class="msc-filter-group">
                <label for="filter-search">🔍 Szukaj użytkownika</label>
                <input type="text" id="filter-search" placeholder="Wpisz email, imię lub nazwisko..." autocomplete="off" list="user-suggestions">
                <datalist id="user-suggestions"></datalist>
            </div>
            <div class="msc-filter-group">
                <label for="filter-status">Status</label>
                <select id="filter-status">
                    <option value="">Wszystkie</option>
                    <option value="pending">Oczekujące</option>
                    <option value="approved">Zatwierdzone</option>
                    <option value="rejected">Odrzucone</option>
                </select>
            </div>
            <div class="msc-filter-group">
                <label for="filter-user">Użytkownik</label>
                <select id="filter-user">
                    <option value="">Wszyscy użytkownicy</option>
                </select>
            </div>
            <button type="button" id="filter-reset" class="msc-btn-reset">🔄 Resetuj</button>
        </div>

        <div id="msc-all-history" class="msc-history-list" style="margin-top: 20px;">
            <p style="color: #888;">Ładowanie...</p>
        </div>
    </div>
    @endif

    <!-- User's own section - tylko dla zwykłych użytkowników -->
    @if(auth()->user()->role !== 'msc_admin' && auth()->user()->role !== 'msc_moderator')
    <div class="msc-card" style="margin-bottom: 20px;">
        <h3 style="margin: 0 0 15px; font-size: 1rem; color: var(--msc-gold);">📤 Wyślij potwierdzenie płatności</h3>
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
                    <input type="text" id="pay-description" name="description" placeholder="np. Za styczeń 2026" maxlength="500">
                </div>
            </div>
            <div class="msc-pay-actions">
                <button type="submit" class="msc-btn-gold">📤 Wyślij potwierdzenie</button>
                <span id="msc-upload-status" class="msc-status"></span>
            </div>
        </form>
    </div>
    @endif

    <!-- User's history - tylko dla zwykłych użytkowników -->
    @if(auth()->user()->role !== 'msc_admin' && auth()->user()->role !== 'msc_moderator')
    <div class="msc-card">
        <h3 style="margin: 0 0 15px; font-size: 1rem; color: var(--msc-gold);">📋 Moje płatności</h3>
        <div id="msc-my-history" class="msc-history-list">
            <p style="color: #888;">Ładowanie...</p>
        </div>
    </div>
    @endif
</div>

<style>
.msc-status-bar {
    background: rgba(245, 158, 11, 0.1);
    border: 1px solid var(--msc-gold);
    border-radius: 8px;
    padding: 12px 20px;
    margin-bottom: 20px;
    color: #fbbf24;
}
.msc-status-bar.error {
    background: rgba(239, 68, 68, 0.1);
    border-color: #ef4444;
    color: #ef4444;
}
.msc-status-bar.success {
    background: rgba(34, 197, 94, 0.1);
    border-color: #22c55e;
    color: #22c55e;
}

.msc-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 15px;
}

.msc-pay-tabs {
    display: flex;
    gap: 8px;
}
.msc-pay-tab {
    padding: 6px 16px;
    background: #111;
    border: 1px solid #333;
    border-radius: 6px;
    color: #999;
    cursor: pointer;
    font-size: 0.8rem;
    transition: all 0.2s;
}
.msc-pay-tab:hover {
    border-color: #555;
    color: #ccc;
}
.msc-pay-tab.active {
    background: var(--msc-gold);
    color: #000;
    border-color: var(--msc-gold);
}

/* Filters */
.msc-pay-filters {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr auto;
    gap: 15px;
    padding: 20px;
    background: #0a0a0a;
    border-radius: 8px;
    border: 1px solid #222;
    align-items: end;
}
@media (max-width: 900px) {
    .msc-pay-filters {
        grid-template-columns: 1fr 1fr;
    }
}
@media (max-width: 600px) {
    .msc-pay-filters {
        grid-template-columns: 1fr;
    }
}
.msc-filter-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.msc-filter-group label {
    font-size: 0.85rem;
    color: #888;
    font-weight: 500;
}
.msc-filter-group input,
.msc-filter-group select {
    padding: 10px 12px;
    background: #111;
    border: 1px solid #333;
    border-radius: 6px;
    color: #fff;
    font-size: 0.9rem;
}
.msc-filter-group input:focus,
.msc-filter-group select:focus {
    border-color: var(--msc-gold);
    outline: none;
}
/* Datalist suggestions styling */
#filter-search {
    position: relative;
}
datalist option {
    background: #111;
    color: #fff;
    padding: 8px;
}
.msc-filter-group input:focus,
.msc-filter-group select:focus {
    outline: none;
    border-color: var(--msc-gold);
}
.msc-btn-reset {
    padding: 10px 20px;
    background: #222;
    border: 1px solid #444;
    color: #fff;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.9rem;
    align-self: flex-end;
    transition: all 0.2s;
}
.msc-btn-reset:hover {
    background: #333;
    border-color: #666;
}
.msc-pay-tab:hover {
    border-color: #444;
    color: #fff;
}
.msc-pay-tab.active {
    background: rgba(245, 158, 11, 0.1);
    border-color: var(--msc-gold);
    color: var(--msc-gold);
}

.msc-pay-form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 15px;
}
.msc-pay-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.msc-pay-field label {
    font-size: 0.75rem;
    color: #aaa;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.msc-pay-field input[type="number"],
.msc-pay-field input[type="text"] {
    padding: 10px 12px;
    background: #111;
    border: 1px solid #333;
    border-radius: 8px;
    color: #fff;
    font-size: 0.9rem;
}
.msc-pay-field input:focus {
    border-color: var(--msc-gold);
    outline: none;
}
.msc-pay-field input[type="file"] {
    padding: 8px;
    background: #111;
    border: 1px solid #333;
    border-radius: 8px;
    color: #ccc;
    font-size: 0.85rem;
}
.msc-pay-desc-field {
    grid-column: 1 / -1;
}
.msc-pay-actions {
    display: flex;
    align-items: center;
    gap: 15px;
}
.msc-btn-gold {
    background: #f59e0b !important;
    color: #000 !important;
    border: 2px solid #d97706 !important;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.msc-btn-gold:hover {
    background: #d97706 !important;
}
.msc-btn-gold:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
.msc-status {
    font-size: 0.85rem;
    color: #888;
}

/* Confirmation items */
.msc-confirmations-list,
.msc-history-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.msc-conf-item {
    background: #111;
    border: 1px solid #222;
    border-radius: 10px;
    padding: 15px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.msc-conf-item:hover {
    border-color: #333;
}
.msc-conf-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}
.msc-conf-user {
    font-weight: 600;
    color: #fff;
}
.msc-conf-amount {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--msc-gold);
}
.msc-conf-meta {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    font-size: 0.85rem;
    color: #888;
}
.msc-conf-desc {
    color: #aaa;
    font-size: 0.9rem;
}
.msc-conf-status {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}
.msc-conf-status.pending {
    background: rgba(245, 158, 11, 0.2);
    color: #fbbf24;
}
.msc-conf-status.approved {
    background: rgba(34, 197, 94, 0.2);
    color: #22c55e;
}
.msc-conf-status.rejected {
    background: rgba(239, 68, 68, 0.2);
    color: #ef4444;
}
.msc-conf-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 5px;
}
.msc-conf-actions button {
    padding: 6px 14px;
    border-radius: 6px;
    font-size: 0.8rem;
    cursor: pointer;
    transition: all 0.2s;
}
.msc-btn-approve {
    background: rgba(34, 197, 94, 0.1);
    border: 1px solid #22c55e;
    color: #22c55e;
}
.msc-btn-approve:hover {
    background: #22c55e;
    color: #fff;
}
.msc-btn-reject {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid #ef4444;
    color: #ef4444;
}
.msc-btn-reject:hover {
    background: #ef4444;
    color: #fff;
}
.msc-btn-view {
    background: transparent;
    border: 1px solid #444;
    color: #ccc;
}
.msc-btn-view:hover {
    border-color: var(--msc-gold);
    color: var(--msc-gold);
}
.msc-conf-note {
    background: rgba(255,255,255,0.03);
    padding: 10px;
    border-radius: 6px;
    font-size: 0.85rem;
    color: #aaa;
}
.msc-conf-note strong {
    color: #fff;
}
</style>
@endsection

@push('scripts')
<script>
(function(){
    const NONCE = '{{ csrf_token() }}';
    const ROOT = '/api/';
    const isAdmin = {{ auth()->user()->role === 'msc_admin' || auth()->user()->role === 'msc_moderator' ? 'true' : 'false' }};
    
    const statusBar = document.getElementById('msc-pay-status');
    const uploadForm = document.getElementById('msc-upload-form');
    const uploadStatus = document.getElementById('msc-upload-status');
    const adminList = document.getElementById('msc-admin-confirmations');
    const historyList = document.getElementById('msc-my-history');
    const allHistoryList = document.getElementById('msc-all-history');
    const tabs = document.querySelectorAll('.msc-pay-tab');
    
    const filterSearch = document.getElementById('filter-search');
    const filterStatus = document.getElementById('filter-status');
    const filterUser = document.getElementById('filter-user');
    const filterReset = document.getElementById('filter-reset');
    
    let currentTab = 'pending';
    let allPayments = [];
    let allUsers = [];
    
    function showStatus(msg, type) {
        statusBar.textContent = msg;
        statusBar.className = 'msc-status-bar' + (type ? ' ' + type : '');
        statusBar.style.display = 'block';
        setTimeout(() => { statusBar.style.display = 'none'; }, 5000);
    }
    
    function setUploadStatus(msg) {
        uploadStatus.textContent = msg;
    }
    
    async function api(path, opts = {}) {
        const o = Object.assign({
            headers: { 'X-CSRF-TOKEN': NONCE, 'Accept': 'application/json' }
        }, opts);
        
        const res = await fetch(ROOT + path, o);
        if (!res.ok) {
            let msg = 'HTTP ' + res.status;
            try { const j = await res.json(); if (j.message) msg = j.message; } catch {}
            throw new Error(msg);
        }
        return res.json();
    }
    
    // Admin: Load confirmations
    async function loadAdminConfirmations() {
        if (!adminList) return;
        adminList.innerHTML = '<p style="color: #888;">Ładowanie...</p>';
        
        try {
            const data = await api('payments/confirmations?status=' + currentTab);
            
            if (!data.length) {
                adminList.innerHTML = '<p style="color: #888;">Brak potwierdzeń w tej kategorii.</p>';
                return;
            }
            
            adminList.innerHTML = data.map(c => `
                <div class="msc-conf-item" data-id="${c.id}">
                    <div class="msc-conf-header">
                        <div>
                            <span class="msc-conf-user">${c.user_name || 'Nieznany'}</span>
                            <span style="color:#666; font-size:0.85rem;"> (${c.user_email})</span>
                        </div>
                        <span class="msc-conf-amount">${parseFloat(c.amount).toFixed(2)} PLN</span>
                    </div>
                    <div class="msc-conf-meta">
                        <span>📅 ${c.created_at}</span>
                        <span class="msc-conf-status ${c.status}">${c.status === 'pending' ? 'Oczekuje' : (c.status === 'approved' ? 'Zatwierdzone' : 'Odrzucone')}</span>
                        ${c.reviewed_by_name && c.reviewed_at ? `<span>👤 Rozpatrzył: ${c.reviewed_by_name}</span>` : ''}
                    </div>
                    ${c.description ? `<div class="msc-conf-desc">${escapeHtml(c.description)}</div>` : ''}
                    ${c.admin_note ? `<div class="msc-conf-note"><strong>Uwagi:</strong> ${escapeHtml(c.admin_note)}</div>` : ''}
                    ${c.status === 'pending' ? `
                    <div class="msc-conf-actions">
                        ${c.file_path ? `<button type="button" class="msc-btn-view" onclick="window.open('/storage/${c.file_path}', '_blank')">👁️ Zobacz plik</button>` : ''}
                        <button type="button" class="msc-btn-approve" data-act="approve">✓ Zatwierdź</button>
                        <button type="button" class="msc-btn-reject" data-act="reject">✗ Odrzuć</button>
                    </div>
                    ` : (c.file_path ? `<div class="msc-conf-actions"><button type="button" class="msc-btn-view" onclick="window.open('/storage/${c.file_path}', '_blank')">👁️ Zobacz plik</button></div>` : '')}
                </div>
            `).join('');
        } catch (e) {
            adminList.innerHTML = `<p style="color: #ef4444;">Błąd: ${e.message}</p>`;
        }
    }
    
    // User: Load history
    async function loadHistory() {
        if (!historyList) return;
        historyList.innerHTML = '<p style="color: #888;">Ładowanie...</p>';
        
        try {
            const data = await api('payments/history');
            
            if (!data.length) {
                historyList.innerHTML = '<p style="color: #888;">Brak historii płatności.</p>';
                return;
            }
            
            historyList.innerHTML = data.map(c => `
                <div class="msc-conf-item">
                    <div class="msc-conf-header">
                        <span class="msc-conf-amount">${parseFloat(c.amount).toFixed(2)} PLN</span>
                        <span class="msc-conf-status ${c.status}">${c.status === 'pending' ? 'Oczekuje' : (c.status === 'approved' ? 'Zatwierdzone' : 'Odrzucone')}</span>
                    </div>
                    <div class="msc-conf-meta">
                        <span>📅 Wysłano: ${c.created_at}</span>
                        ${c.reviewed_at ? `<span>✓ Rozpatrzone: ${c.reviewed_at}</span>` : ''}
                    </div>
                    ${c.description ? `<div class="msc-conf-desc">${escapeHtml(c.description)}</div>` : ''}
                    ${c.admin_note ? `<div class="msc-conf-note"><strong>Uwagi admina:</strong> ${escapeHtml(c.admin_note)}</div>` : ''}
                </div>
            `).join('');
        } catch (e) {
            historyList.innerHTML = `<p style="color: #ef4444;">Błąd: ${e.message}</p>`;
        }
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // Admin: Load all payments history
    async function loadAllHistory() {
        if (!allHistoryList) return;
        allHistoryList.innerHTML = '<p style="color: #888;">Ładowanie...</p>';
        
        try {
            const data = await api('payments/all-history');
            allPayments = data;
            
            // Populate users dropdown and datalist
            const users = [...new Set(data.map(p => JSON.stringify({id: p.user_id, name: p.user_name, email: p.user_email})))].map(s => JSON.parse(s));
            allUsers = users;
            
            // Dropdown with email first
            if (filterUser) {
                filterUser.innerHTML = '<option value="">Wszyscy użytkownicy</option>' + 
                    users.map(u => `<option value="${u.id}">${u.email} (${u.name})</option>`).join('');
            }
            
            // Populate datalist for autocomplete
            const datalist = document.getElementById('user-suggestions');
            if (datalist) {
                datalist.innerHTML = users.map(u => 
                    `<option value="${u.email}">${u.name}</option>`
                ).join('');
            }
            
            renderFilteredHistory();
        } catch (e) {
            allHistoryList.innerHTML = `<p style="color: #ef4444;">Błąd: ${e.message}</p>`;
        }
    }
    
    // Render filtered history
    function renderFilteredHistory() {
        if (!allHistoryList) return;
        
        const searchTerm = filterSearch ? filterSearch.value.toLowerCase() : '';
        const statusFilter = filterStatus ? filterStatus.value : '';
        const userFilter = filterUser ? filterUser.value : '';
        
        let filtered = allPayments.filter(p => {
            // Search by email first (priority), then name
            const matchSearch = !searchTerm || 
                (p.user_email && p.user_email.toLowerCase().includes(searchTerm)) ||
                (p.user_name && p.user_name.toLowerCase().includes(searchTerm));
            
            // Filter by status
            const matchStatus = !statusFilter || p.status === statusFilter;
            
            // Filter by user
            const matchUser = !userFilter || p.user_id == userFilter;
            
            return matchSearch && matchStatus && matchUser;
        });
        
        if (!filtered.length) {
            allHistoryList.innerHTML = '<p style="color: #888;">Brak płatności spełniających kryteria.</p>';
            return;
        }
        
        allHistoryList.innerHTML = filtered.map(c => `
            <div class="msc-conf-item">
                <div class="msc-conf-header">
                    <div>
                        <span class="msc-conf-user">${c.user_name || 'Nieznany'}</span>
                        <span style="color:#666; font-size:0.85rem;"> (${c.user_email})</span>
                    </div>
                    <span class="msc-conf-amount">${parseFloat(c.amount).toFixed(2)} PLN</span>
                </div>
                <div class="msc-conf-meta">
                    <span>📅 Wysłano: ${c.created_at}</span>
                    <span class="msc-conf-status ${c.status}">${c.status === 'pending' ? 'Oczekuje' : (c.status === 'approved' ? 'Zatwierdzone' : 'Odrzucone')}</span>
                    ${c.reviewed_at ? `<span>✓ Rozpatrzone: ${c.reviewed_at}</span>` : ''}
                    ${c.reviewed_by_name ? `<span>👤 Przez: ${c.reviewed_by_name}</span>` : ''}
                </div>
                ${c.description ? `<div class="msc-conf-desc">${escapeHtml(c.description)}</div>` : ''}
                ${c.admin_note ? `<div class="msc-conf-note"><strong>Uwagi:</strong> ${escapeHtml(c.admin_note)}</div>` : ''}
                ${c.file_path ? `<div class="msc-conf-actions"><button type="button" class="msc-btn-view" onclick="window.open('/storage/${c.file_path}', '_blank')">👁️ Zobacz plik</button></div>` : ''}
            </div>
        `).join('');
    }
    
    // Filter event listeners
    if (filterSearch) {
        filterSearch.addEventListener('input', renderFilteredHistory);
    }
    if (filterStatus) {
        filterStatus.addEventListener('change', renderFilteredHistory);
    }
    if (filterUser) {
        filterUser.addEventListener('change', renderFilteredHistory);
    }
    if (filterReset) {
        filterReset.addEventListener('click', () => {
            if (filterSearch) filterSearch.value = '';
            if (filterStatus) filterStatus.value = '';
            if (filterUser) filterUser.value = '';
            renderFilteredHistory();
        });
    }
    
    // Upload form
    if (uploadForm) {
        uploadForm.addEventListener('submit', async e => {
            e.preventDefault();
            
            const formData = new FormData(uploadForm);
            setUploadStatus('Wysyłanie...');
            
            try {
                const res = await fetch(ROOT + 'payments/confirmations', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': NONCE, 'Accept': 'application/json' },
                    body: formData
                });
                
                if (!res.ok) {
                    const err = await res.json().catch(() => ({}));
                    throw new Error(err.message || 'HTTP ' + res.status);
                }
                
                const data = await res.json();
                setUploadStatus('✓ ' + (data.message || 'Wysłano!'));
                uploadForm.reset();
                showStatus('Potwierdzenie zostało wysłane i oczekuje na weryfikację.', 'success');
                loadHistory();
            } catch (e) {
                setUploadStatus('❌ ' + e.message);
                showStatus('Błąd wysyłania: ' + e.message, 'error');
            }
        });
    }
    
    // Admin tabs
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            currentTab = tab.dataset.status;
            loadAdminConfirmations();
        });
    });
    
    // Admin actions (approve/reject)
    if (adminList) {
        adminList.addEventListener('click', async e => {
            const item = e.target.closest('.msc-conf-item');
            if (!item) return;
            const id = item.dataset.id;
            
            if (e.target.matches('[data-act="approve"]')) {
                if (!confirm('Czy na pewno zatwierdzić tę płatność?')) return;
                
                try {
                    await api('payments/confirmations/' + id + '/approve', { method: 'POST' });
                    showStatus('Płatność zatwierdzona!', 'success');
                    loadAdminConfirmations();
                } catch (e) {
                    showStatus('Błąd: ' + e.message, 'error');
                }
            } else if (e.target.matches('[data-act="reject"]')) {
                const note = prompt('Podaj powód odrzucenia:');
                if (!note) return;
                
                try {
                    await api('payments/confirmations/' + id + '/reject', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': NONCE, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                        body: JSON.stringify({ admin_note: note })
                    });
                    showStatus('Płatność odrzucona.', 'success');
                    loadAdminConfirmations();
                } catch (e) {
                    showStatus('Błąd: ' + e.message, 'error');
                }
            }
        });
    }
    
    // Initial load
    if (isAdmin) {
        loadAdminConfirmations();
        loadAllHistory();
    } else {
        loadHistory();
    }
})();
</script>
@endpush
