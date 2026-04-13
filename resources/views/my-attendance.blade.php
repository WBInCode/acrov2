@extends('layouts.app')

@section('header', 'Moja Obecność')

@section('content')
<div class="msc-my-attendance">
    <h1 class="msc-page-title">Moja Obecność</h1>
    
    <!-- Summary Card -->
    <div class="msc-attendance-summary" id="msc-attendance-summary">
        <div class="msc-summary-loading">
            <div class="msc-spinner"></div>
            <p>Ładowanie statystyk...</p>
        </div>
    </div>
    
    <!-- Groups Breakdown -->
    <div class="msc-attendance-groups" id="msc-attendance-groups">
        <!-- JS rendered -->
    </div>
    
    <!-- History Detail Modal -->
    <div class="msc-history-modal" id="msc-history-modal" style="display:none;">
        <div class="msc-history-content">
            <div class="msc-history-header">
                <h2 id="msc-history-title">Historia obecności</h2>
                <button type="button" class="msc-history-close" id="msc-history-close">&times;</button>
            </div>
            <div class="msc-history-body" id="msc-history-body">
                <!-- JS rendered -->
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function(){
    const ROOT = '/api/';
    const NONCE = document.querySelector('meta[name="csrf-token"]')?.content;
    
    function api(path, opts = {}) {
        opts.headers = Object.assign({'Accept':'application/json'}, opts.headers || {});
        if (NONCE) opts.headers['X-CSRF-TOKEN'] = NONCE;
        if (!opts.credentials) opts.credentials = 'same-origin';
        return fetch(ROOT + path, opts)
            .then(r => r.json().catch(() => ({}))
            .then(j => { if (!r.ok) throw new Error(j.message || r.status); return j; }));
    }
    
    function formatDate(dateStr) {
        const d = new Date(dateStr);
        return d.toLocaleDateString('pl-PL', { weekday: 'long', day: 'numeric', month: 'long' });
    }
    
    function createCircleSvg(percent, radius = 54) {
        const circumference = 2 * Math.PI * radius;
        const offset = circumference - (percent / 100) * circumference;
        return `
            <svg viewBox="0 0 120 120">
                <circle class="msc-circle-bg" cx="60" cy="60" r="${radius}"></circle>
                <circle class="msc-circle-progress" cx="60" cy="60" r="${radius}"
                    stroke-dasharray="${circumference}" stroke-dashoffset="${offset}"></circle>
            </svg>
        `;
    }
    
    function loadStats() {
        api('attendance/my-stats')
            .then(data => {
                renderSummary(data);
                renderGroups(data.stats);
            })
            .catch(err => {
                document.getElementById('msc-attendance-summary').innerHTML = `
                    <div class="msc-no-groups">
                        <div class="msc-no-groups-icon">⚠️</div>
                        <p>Nie udało się załadować danych</p>
                    </div>
                `;
            });
    }
    
    function renderSummary(data) {
        const overall = data.overall;
        const totalAbsent = data.stats.reduce((sum, s) => sum + s.absent, 0);
        const totalExcused = data.stats.reduce((sum, s) => sum + s.excused, 0);
        
        document.getElementById('msc-attendance-summary').innerHTML = `
            <div class="msc-summary-content">
                <div class="msc-summary-circle">
                    ${createCircleSvg(overall.percentage)}
                    <div class="msc-summary-percent">
                        <span class="msc-percent-value">${overall.percentage}%</span>
                        <span class="msc-percent-label">frekwencja</span>
                    </div>
                </div>
                <div class="msc-summary-details">
                    <h2 class="msc-summary-title">Ogólna Statystyka</h2>
                    <div class="msc-summary-stats">
                        <div class="msc-stat-item">
                            <div class="msc-stat-value msc-present">${overall.present}</div>
                            <div class="msc-stat-label">Obecności</div>
                        </div>
                        <div class="msc-stat-item">
                            <div class="msc-stat-value msc-absent">${totalAbsent}</div>
                            <div class="msc-stat-label">Nieobecności</div>
                        </div>
                        <div class="msc-stat-item">
                            <div class="msc-stat-value msc-excused">${totalExcused}</div>
                            <div class="msc-stat-label">Usprawiedliwione</div>
                        </div>
                        <div class="msc-stat-item">
                            <div class="msc-stat-value">${overall.total}</div>
                            <div class="msc-stat-label">Wszystkich zajęć</div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }
    
    function renderGroups(stats) {
        const container = document.getElementById('msc-attendance-groups');
        
        if (!stats || stats.length === 0) {
            container.innerHTML = `
                <div class="msc-no-groups">
                    <div class="msc-no-groups-icon">📋</div>
                    <p>Nie jesteś zapisany/a do żadnej grupy</p>
                </div>
            `;
            return;
        }
        
        container.innerHTML = stats.map(group => `
            <div class="msc-group-card" data-group-id="${group.group_id}">
                <div class="msc-group-progress">
                    ${createCircleSvg(group.percentage, 24)}
                    <div class="msc-group-percent">${group.percentage}%</div>
                </div>
                <div class="msc-group-info">
                    <div class="msc-group-name">${escapeHtml(group.group_name)}</div>
                    <div class="msc-group-type">${escapeHtml(group.class_type)}</div>
                    <div class="msc-group-stats">
                        <span class="msc-group-stat present">✓ <span>${group.present}</span></span>
                        <span class="msc-group-stat absent">✗ <span>${group.absent}</span></span>
                        <span class="msc-group-stat excused">⚠ <span>${group.excused}</span></span>
                        <span class="msc-group-stat">z ${group.total_sessions} zajęć</span>
                    </div>
                </div>
                <div class="msc-group-actions">
                    <button type="button" class="msc-btn-view" data-action="history" data-group="${group.group_id}" data-name="${escapeHtml(group.group_name)}">
                        Szczegóły
                    </button>
                </div>
            </div>
        `).join('');
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    function openHistory(groupId, groupName) {
        const modal = document.getElementById('msc-history-modal');
        const title = document.getElementById('msc-history-title');
        const body = document.getElementById('msc-history-body');
        
        title.textContent = 'Historia: ' + groupName;
        body.innerHTML = '<div class="msc-history-loading"><div class="msc-spinner"></div><p>Ładowanie...</p></div>';
        modal.style.display = 'flex';
        
        api('attendance/my-history/' + groupId)
            .then(history => {
                if (!history || history.length === 0) {
                    body.innerHTML = '<p class="msc-text-muted" style="text-align:center;padding:20px;">Brak historii obecności</p>';
                    return;
                }
                
                body.innerHTML = history.map(item => {
                    const statusIcon = {
                        'present': '✓',
                        'absent': '✗',
                        'excused': '⚠',
                        'unknown': '?'
                    }[item.status] || '?';
                    
                    const statusLabel = {
                        'present': 'Obecny/a',
                        'absent': 'Nieobecny/a',
                        'excused': 'Usprawiedliwiony/a',
                        'unknown': 'Brak danych'
                    }[item.status] || 'Brak danych';
                    
                    return `
                        <div class="msc-history-item">
                            <div class="msc-history-status ${item.status}">${statusIcon}</div>
                            <div class="msc-history-info">
                                <div class="msc-history-date">${formatDate(item.date)}</div>
                                <div class="msc-history-time">${item.time}</div>
                                ${item.coach_name ? `<div class="msc-history-coach">Trener: ${escapeHtml(item.coach_name)}</div>` : ''}
                            </div>
                            ${item.status === 'absent' && item.coach_id ? `
                                <div class="msc-history-action">
                                    <button type="button" class="msc-btn-excuse-small" 
                                        data-action="excuse" 
                                        data-coach="${item.coach_id}" 
                                        data-date="${item.date}">
                                        Wyślij usprawiedliwienie
                                    </button>
                                </div>
                            ` : ''}
                        </div>
                    `;
                }).join('');
            })
            .catch(err => {
                body.innerHTML = '<p class="msc-text-error" style="text-align:center;padding:20px;">Błąd ładowania danych</p>';
            });
    }
    
    function closeHistory() {
        document.getElementById('msc-history-modal').style.display = 'none';
    }
    
    // Event listeners
    document.addEventListener('click', e => {
        const historyBtn = e.target.closest('[data-action="history"]');
        if (historyBtn) {
            openHistory(historyBtn.dataset.group, historyBtn.dataset.name);
            return;
        }
        
        const excuseBtn = e.target.closest('[data-action="excuse"]');
        if (excuseBtn) {
            // Redirect to messages with prefilled data
            const coachId = excuseBtn.dataset.coach;
            const date = excuseBtn.dataset.date;
            
            // Sprawdź czy coach_id istnieje
            if (!coachId || coachId === 'null' || coachId === 'undefined') {
                alert('Brak informacji o trenerze dla tych zajęć');
                return;
            }
            
            window.location.href = `/messages?compose=1&to=${coachId}&subject=${encodeURIComponent('Usprawiedliwienie nieobecności ' + date)}`;
            return;
        }
        
        if (e.target.matches('#msc-history-close') || e.target.matches('#msc-history-modal')) {
            closeHistory();
        }
    });
    
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeHistory();
    });
    
    // Init
    loadStats();
})();
</script>
@endpush
