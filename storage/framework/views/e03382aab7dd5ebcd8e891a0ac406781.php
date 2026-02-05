

<?php $__env->startSection('title', 'Moja Obecność'); ?>

<?php $__env->startSection('content'); ?>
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

<style>
.msc-my-attendance {
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
}

.msc-page-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: #fff;
    margin-bottom: 24px;
}

/* Summary Card */
.msc-attendance-summary {
    background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
    border-radius: 16px;
    padding: 32px;
    margin-bottom: 24px;
    border: 1px solid #333;
}

.msc-summary-loading {
    text-align: center;
    padding: 20px;
    color: #888;
}

.msc-summary-loading .msc-spinner {
    width: 32px;
    height: 32px;
    border: 3px solid #333;
    border-top-color: var(--msc-gold);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 12px;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

.msc-summary-content {
    display: flex;
    align-items: center;
    gap: 32px;
    flex-wrap: wrap;
}

.msc-summary-circle {
    position: relative;
    width: 140px;
    height: 140px;
    flex-shrink: 0;
}

.msc-summary-circle svg {
    transform: rotate(-90deg);
    width: 100%;
    height: 100%;
}

.msc-circle-bg {
    fill: none;
    stroke: #333;
    stroke-width: 10;
}

.msc-circle-progress {
    fill: none;
    stroke: var(--msc-gold);
    stroke-width: 10;
    stroke-linecap: round;
    transition: stroke-dashoffset 0.5s ease;
}

.msc-summary-percent {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.msc-percent-value {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--msc-gold);
    line-height: 1;
}

.msc-percent-label {
    font-size: 0.75rem;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.msc-summary-details {
    flex: 1;
    min-width: 200px;
}

.msc-summary-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #fff;
    margin-bottom: 16px;
}

.msc-summary-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
    gap: 16px;
}

.msc-stat-item {
    text-align: center;
    padding: 12px;
    background: rgba(255,255,255,0.05);
    border-radius: 8px;
}

.msc-stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #fff;
}

.msc-stat-value.msc-present { color: #4ade80; }
.msc-stat-value.msc-absent { color: #f87171; }
.msc-stat-value.msc-excused { color: #fbbf24; }

.msc-stat-label {
    font-size: 0.75rem;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 4px;
}

/* Groups Cards */
.msc-attendance-groups {
    display: grid;
    gap: 16px;
}

.msc-group-card {
    background: #1a1a1a;
    border: 1px solid #333;
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 20px;
    transition: all 0.2s ease;
}

.msc-group-card:hover {
    border-color: var(--msc-gold);
    transform: translateX(4px);
}

.msc-group-progress {
    position: relative;
    width: 60px;
    height: 60px;
    flex-shrink: 0;
}

.msc-group-progress svg {
    transform: rotate(-90deg);
    width: 100%;
    height: 100%;
}

.msc-group-progress .msc-circle-bg {
    stroke-width: 6;
}

.msc-group-progress .msc-circle-progress {
    stroke-width: 6;
}

.msc-group-percent {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    font-weight: 600;
    color: #fff;
}

.msc-group-info {
    flex: 1;
    min-width: 0;
}

.msc-group-name {
    font-size: 1.1rem;
    font-weight: 600;
    color: #fff;
    margin-bottom: 4px;
}

.msc-group-type {
    font-size: 0.85rem;
    color: var(--msc-gold);
    margin-bottom: 8px;
}

.msc-group-stats {
    display: flex;
    gap: 16px;
    font-size: 0.8rem;
    color: #888;
}

.msc-group-stat span {
    font-weight: 600;
}

.msc-group-stat.present span { color: #4ade80; }
.msc-group-stat.absent span { color: #f87171; }
.msc-group-stat.excused span { color: #fbbf24; }

.msc-group-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.msc-btn-view {
    padding: 8px 16px;
    background: transparent;
    border: 1px solid var(--msc-gold);
    color: var(--msc-gold);
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.msc-btn-view:hover {
    background: var(--msc-gold);
    color: #000;
}

.msc-btn-excuse {
    padding: 8px 16px;
    background: rgba(251,191,36,0.1);
    border: 1px solid rgba(251,191,36,0.3);
    color: #fbbf24;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.msc-btn-excuse:hover {
    background: rgba(251,191,36,0.2);
}

.msc-no-groups {
    text-align: center;
    padding: 40px 20px;
    color: #888;
}

.msc-no-groups-icon {
    font-size: 3rem;
    margin-bottom: 12px;
}

/* History Modal */
.msc-history-modal {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.9);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.msc-history-content {
    background: #1a1a1a;
    border: 1px solid #333;
    border-radius: 16px;
    width: 100%;
    max-width: 600px;
    max-height: 80vh;
    display: flex;
    flex-direction: column;
}

.msc-history-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    border-bottom: 1px solid #333;
}

.msc-history-header h2 {
    font-size: 1.25rem;
    font-weight: 600;
    color: #fff;
    margin: 0;
}

.msc-history-close {
    width: 36px;
    height: 36px;
    background: transparent;
    border: 1px solid #333;
    color: #888;
    border-radius: 8px;
    font-size: 1.5rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.msc-history-close:hover {
    background: #333;
    color: #fff;
}

.msc-history-body {
    padding: 20px 24px;
    overflow-y: auto;
    flex: 1;
}

.msc-history-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 12px 0;
    border-bottom: 1px solid #222;
}

.msc-history-item:last-child {
    border-bottom: none;
}

.msc-history-status {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}

.msc-history-status.present {
    background: rgba(74,222,128,0.2);
    color: #4ade80;
}

.msc-history-status.absent {
    background: rgba(248,113,113,0.2);
    color: #f87171;
}

.msc-history-status.excused {
    background: rgba(251,191,36,0.2);
    color: #fbbf24;
}

.msc-history-status.unknown {
    background: rgba(136,136,136,0.2);
    color: #888;
}

.msc-history-info {
    flex: 1;
    min-width: 0;
}

.msc-history-date {
    font-weight: 600;
    color: #fff;
    margin-bottom: 2px;
}

.msc-history-time {
    font-size: 0.85rem;
    color: #888;
}

.msc-history-coach {
    font-size: 0.8rem;
    color: var(--msc-gold);
}

.msc-history-action {
    flex-shrink: 0;
}

.msc-btn-excuse-small {
    padding: 6px 12px;
    background: transparent;
    border: 1px solid #fbbf24;
    color: #fbbf24;
    border-radius: 4px;
    font-size: 0.75rem;
    cursor: pointer;
    transition: all 0.2s ease;
}

.msc-btn-excuse-small:hover {
    background: rgba(251,191,36,0.2);
}

.msc-history-loading {
    text-align: center;
    padding: 40px;
    color: #888;
}

@media (max-width: 640px) {
    .msc-summary-content {
        flex-direction: column;
        text-align: center;
    }
    
    .msc-group-card {
        flex-direction: column;
        text-align: center;
    }
    
    .msc-group-stats {
        justify-content: center;
    }
    
    .msc-group-actions {
        flex-direction: row;
    }
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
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
                    body.innerHTML = '<p style="text-align:center;color:#888;padding:20px;">Brak historii obecności</p>';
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
                body.innerHTML = '<p style="text-align:center;color:#f87171;padding:20px;">Błąd ładowania danych</p>';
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
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\dev\acro\Acroclinic-pl\resources\views/my-attendance.blade.php ENDPATH**/ ?>