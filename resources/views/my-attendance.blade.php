@extends('layouts.app')

@section('header', 'Obecność')
@section('breadcrumb-parent', 'Mój profil')
@section('breadcrumb-parent-url', '/dashboard')

@push('styles')
<style>
/* Child tabs override for design system */
.msc-child-tabs { display:flex; gap:8px; margin-bottom:20px; flex-wrap:wrap; }
.msc-child-tab {
    padding:8px 18px; border-radius: var(--r-sm); border:1px solid var(--border);
    background: var(--bg-elevated); color: var(--text-secondary); cursor:pointer;
    font-size:14px; transition:all var(--ease); font-family: inherit;
}
.msc-child-tab:hover { border-color: var(--accent); color: var(--text); }
.msc-child-tab.active { background: var(--accent); color:#000; border-color: var(--accent); font-weight:600; }
</style>
@endpush

@section('content')
<div class="msc-my-attendance">
    <h1 class="msc-page-title">Obecność</h1>

    <!-- Child tabs (hidden if not parent) -->
    <div class="msc-child-tabs" id="msc-child-tabs" style="display:none;"></div>
    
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
    let isParent = false;
    let childrenData = [];
    let activeChildId = null;
    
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
                if (data.children) {
                    isParent = true;
                    childrenData = data.children;
                    renderChildTabs();
                    if (childrenData.length > 0) {
                        selectChild(childrenData[0].child_id);
                    }
                } else {
                    renderSummary(data);
                    renderGroups(data.stats, null);
                }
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

    function renderChildTabs() {
        const tabsEl = document.getElementById('msc-child-tabs');
        if (childrenData.length <= 0) { tabsEl.style.display = 'none'; return; }
        tabsEl.style.display = 'flex';
        tabsEl.innerHTML = childrenData.map(c =>
            `<button type="button" class="msc-child-tab" data-child-id="${c.child_id}">${escapeHtml(c.child_name)}</button>`
        ).join('');
    }

    function selectChild(childId) {
        activeChildId = childId;
        document.querySelectorAll('.msc-child-tab').forEach(btn => {
            btn.classList.toggle('active', parseInt(btn.dataset.childId) === childId);
        });
        const child = childrenData.find(c => c.child_id === childId);
        if (!child) return;
        renderSummary(child);
        renderGroups(child.stats, childId);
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
    
    function renderGroups(stats, childId) {
        const container = document.getElementById('msc-attendance-groups');
        
        if (!stats || stats.length === 0) {
            container.innerHTML = `
                <div class="msc-no-groups">
                    <div class="msc-no-groups-icon">📋</div>
                    <p>${isParent ? 'Dziecko nie jest zapisane do żadnej grupy' : 'Nie jesteś zapisany/a do żadnej grupy'}</p>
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
                    <button type="button" class="msc-btn-view" data-action="history" data-group="${group.group_id}" data-name="${escapeHtml(group.group_name)}" ${childId ? 'data-child="' + childId + '"' : ''}>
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
    
    function openHistory(groupId, groupName, childId) {
        const modal = document.getElementById('msc-history-modal');
        const title = document.getElementById('msc-history-title');
        const body = document.getElementById('msc-history-body');
        
        title.textContent = 'Historia: ' + groupName;
        body.innerHTML = '<div class="msc-history-loading"><div class="msc-spinner"></div><p>Ładowanie...</p></div>';
        modal.style.display = 'flex';

        let url = 'attendance/my-history/' + groupId;
        if (childId) url += '?child_id=' + childId;
        
        api(url)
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
        const childTab = e.target.closest('.msc-child-tab');
        if (childTab) {
            selectChild(parseInt(childTab.dataset.childId));
            return;
        }

        const historyBtn = e.target.closest('[data-action="history"]');
        if (historyBtn) {
            openHistory(historyBtn.dataset.group, historyBtn.dataset.name, historyBtn.dataset.child || null);
            return;
        }
        
        const excuseBtn = e.target.closest('[data-action="excuse"]');
        if (excuseBtn) {
            const coachId = excuseBtn.dataset.coach;
            const date = excuseBtn.dataset.date;
            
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
