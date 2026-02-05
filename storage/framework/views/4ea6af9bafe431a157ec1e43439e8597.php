<?php $__env->startSection('header', 'Wiadomości'); ?>

<?php $__env->startSection('content'); ?>
<div class="msc-page-content">
<div class="msc-card">
    <div class="msc-msg-shell">
        <div class="msc-msg-tabs">
            <button type="button" class="msc-msg-tab active" data-tab="inbox">
                <span class="msc-tab-icon">📥</span>
                <span class="msc-tab-label">Odebrane</span>
            </button>
            <button type="button" class="msc-msg-tab" data-tab="sent">
                <span class="msc-tab-icon">📤</span>
                <span class="msc-tab-label">Wysłane</span>
            </button>
            <button type="button" class="msc-msg-tab msc-msg-tab-primary" data-tab="compose">
                <span class="msc-tab-icon">✏️</span>
                <span class="msc-tab-label">Nowa wiadomość</span>
            </button>
            <?php if(in_array(auth()->user()->role ?? '', ['admin', 'coach', 'moderator', 'msc_admin', 'msc_moderator'])): ?>
            <button type="button" class="msc-msg-tab" data-tab="broadcast" data-broadcast>
                <span class="msc-tab-icon">📢</span>
                <span class="msc-tab-label">Wyślij do wielu</span>
            </button>
            <?php endif; ?>
        </div>
        
        <div class="msc-msg-content">
            <div class="msc-msg-list" id="msc-msg-list" aria-live="polite">
                <!-- JS Populated -->
            </div>
            <div class="msc-status" id="msc-msg-status" aria-live="polite"></div>
        </div>
    </div>
</div>
</div>

<template id="msc-msg-item-tpl">
    <div class="msc-msg-item">
        <div class="msc-msg-item-header">
            <span class="msc-msg-subject" data-subject></span>
            <span class="msc-msg-meta" data-meta></span>
        </div>
        <div class="msc-msg-body" data-body></div>
        <div class="msc-msg-item-actions">
            <button type="button" class="msc-msg-action-btn msc-reply" data-act="reply">↩️ Odpowiedz</button>
            <button type="button" class="msc-msg-action-btn" data-act="read">✓ Oznacz jako przeczytane</button>
            <button type="button" class="msc-msg-action-btn msc-danger" data-act="delete">🗑 Usuń</button>
        </div>
    </div>
</template>

<style>
/* Messages specific styles */
.msc-msg-shell {
    min-height: 400px;
}

.msc-msg-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    padding: 16px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    background: rgba(0,0,0,0.2);
    border-radius: 12px 12px 0 0;
}

.msc-msg-tab {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 10px;
    background: rgba(20,20,20,0.8);
    color: #ccc;
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
}

.msc-msg-tab:hover {
    background: rgba(40,40,40,0.9);
    border-color: rgba(245,158,11,0.4);
    color: #fff;
}

.msc-msg-tab.active {
    background: linear-gradient(135deg, rgba(245,158,11,0.2), rgba(217,119,6,0.15));
    border-color: #f59e0b;
    color: #ffd36b;
    box-shadow: 0 0 15px rgba(245,158,11,0.2);
}

.msc-msg-tab-primary {
    background: linear-gradient(135deg, #f59e0b, #d97706) !important;
    border-color: #f59e0b !important;
    color: #000 !important;
    font-weight: 600;
    text-shadow: none;
}

.msc-msg-tab-primary * {
    color: #000 !important;
}

.msc-msg-tab-primary:hover {
    background: linear-gradient(135deg, #fbbf24, #f59e0b) !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(245,158,11,0.4);
    color: #000 !important;
}

.msc-msg-tab-primary:hover * {
    color: #000 !important;
}

.msc-tab-icon {
    font-size: 1.1rem;
}

.msc-msg-content {
    padding: 20px;
}

.msc-msg-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.msc-msg-item {
    background: rgba(25,25,25,0.9);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 12px;
    padding: 16px;
    transition: all 0.2s ease;
}

.msc-msg-item.msc-msg-read {
    background: rgba(15,15,15,0.7);
    border-color: rgba(255,255,255,0.05);
    opacity: 0.7;
}

.msc-msg-item:hover {
    border-color: rgba(245,158,11,0.3);
    background: rgba(35,35,35,0.9);
}

.msc-msg-item.msc-msg-read:hover {
    opacity: 0.85;
}

.msc-msg-item-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 10px;
    gap: 12px;
}

.msc-msg-subject {
    font-weight: 600;
    color: #f59e0b;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 8px;
}

.msc-msg-read-badge {
    display: inline-flex;
    align-items: center;
    font-size: 0.7rem;
    padding: 2px 8px;
    background: rgba(34,197,94,0.15);
    color: #22c55e;
    border-radius: 6px;
    font-weight: 500;
}

.msc-msg-meta {
    font-size: 0.8rem;
    color: #888;
    white-space: nowrap;
}

.msc-msg-body {
    color: #ccc;
    font-size: 0.9rem;
    line-height: 1.5;
    margin-bottom: 12px;
    padding: 10px;
    background: rgba(0,0,0,0.3);
    border-radius: 8px;
}

.msc-msg-item-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.msc-msg-action-btn {
    padding: 8px 16px;
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 8px;
    background: rgba(40,40,40,0.8);
    color: #ccc;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.2s ease;
}

.msc-msg-action-btn:hover {
    background: rgba(60,60,60,0.9);
    color: #fff;
}

.msc-msg-action-btn.msc-reply {
    border-color: rgba(212,175,55,0.4);
    color: #D4AF37;
}

.msc-msg-action-btn.msc-reply:hover {
    background: rgba(212,175,55,0.2);
    border-color: #D4AF37;
    color: #ffd700;
}

.msc-msg-action-btn.msc-danger {
    border-color: rgba(239,68,68,0.4);
}

.msc-msg-action-btn.msc-danger:hover {
    background: rgba(239,68,68,0.2);
    border-color: #ef4444;
    color: #fca5a5;
}

/* Compose form styles */
.msc-msg-compose {
    background: rgba(20,20,20,0.95);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 12px;
    padding: 24px;
}

/* Reply quote block */
.msc-msg-quote {
    background: rgba(0,0,0,0.3);
    border-left: 3px solid #D4AF37;
    border-radius: 0 8px 8px 0;
    padding: 12px 16px;
    margin-bottom: 8px;
}

.msc-msg-quote-header {
    font-size: 0.85rem;
    color: #D4AF37;
    margin-bottom: 8px;
    font-weight: 500;
}

.msc-msg-quote-body {
    font-size: 0.9rem;
    color: #888;
    line-height: 1.5;
    white-space: pre-wrap;
    max-height: 100px;
    overflow-y: auto;
}

/* Locked recipient for replies */
.msc-recipient-locked {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 18px;
    background: linear-gradient(135deg, rgba(212,175,55,0.1), rgba(212,175,55,0.05));
    border: 1px solid rgba(212,175,55,0.3);
    border-radius: 10px;
}

.msc-recipient-icon {
    font-size: 1.5rem;
}

.msc-recipient-name {
    flex: 1;
    color: #fff;
    font-weight: 500;
    font-size: 1rem;
}

.msc-recipient-badge {
    background: #D4AF37;
    color: #000;
    font-size: 0.75rem;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 12px;
    text-transform: uppercase;
}

/* New recipient search */
.msc-recipient-search-wrap {
    position: relative;
}

.msc-recipient-search {
    width: 100%;
    padding: 14px 18px !important;
    font-size: 1rem !important;
}

.msc-recipient-search.msc-recipient-selected {
    border-color: #D4AF37;
    background: rgba(212,175,55,0.1);
}

.msc-recipient-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: #1a1a1a;
    border: 1px solid #333;
    border-top: none;
    border-radius: 0 0 10px 10px;
    max-height: 250px;
    overflow-y: auto;
    z-index: 100;
    display: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
}

.msc-recipient-dropdown.msc-dropdown-show {
    display: block;
}

.msc-dropdown-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    cursor: pointer;
    transition: background 0.15s ease;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

.msc-dropdown-item:last-child {
    border-bottom: none;
}

.msc-dropdown-item:hover {
    background: rgba(212,175,55,0.1);
}

.msc-user-avatar {
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, #D4AF37, #b8963c);
    color: #000;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.9rem;
}

.msc-user-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.msc-user-info .msc-user-name {
    color: #fff;
    font-weight: 500;
}

.msc-user-role {
    font-size: 0.75rem;
    color: #888;
}

.msc-dropdown-empty {
    padding: 16px;
    text-align: center;
    color: #666;
}

.msc-msg-compose .msc-msg-form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.msc-msg-compose .msc-form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.msc-msg-compose label {
    color: #aaa;
    font-size: 0.85rem;
    font-weight: 500;
}

.msc-msg-compose input,
.msc-msg-compose select,
.msc-msg-compose textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 12px 16px;
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 10px;
    background: rgba(10,10,10,0.9);
    color: #fff;
    font-size: 0.95rem;
    transition: all 0.2s ease;
}

.msc-msg-compose select option {
    background: #1a1a1a;
    color: #fff;
}

.msc-msg-compose input:focus,
.msc-msg-compose select:focus,
.msc-msg-compose textarea:focus {
    outline: none;
    border-color: #f59e0b;
    box-shadow: 0 0 0 3px rgba(245,158,11,0.1);
}

.msc-msg-compose textarea {
    min-height: 150px;
    resize: vertical;
}

.msc-msg-compose .msc-form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 8px;
}

.msc-msg-compose .msc-btn-cancel {
    padding: 12px 24px;
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 10px;
    background: rgba(40,40,40,0.8);
    color: #ccc;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.2s ease;
}

.msc-msg-compose .msc-btn-cancel:hover {
    background: rgba(60,60,60,0.9);
    color: #fff;
}

.msc-msg-compose .msc-btn-send {
    padding: 12px 32px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #f59e0b, #d97706) !important;
    color: #000 !important;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    text-shadow: none;
}

.msc-btn-send,
button.msc-btn-send {
    background: linear-gradient(135deg, #f59e0b, #d97706) !important;
    color: #000 !important;
    text-shadow: none;
}

.msc-msg-compose .msc-btn-send:hover {
    background: linear-gradient(135deg, #fbbf24, #f59e0b) !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(245,158,11,0.4);
    color: #000 !important;
}

/* Broadcast layout */
.msc-bc-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

@media (max-width: 900px) {
    .msc-bc-layout {
        grid-template-columns: 1fr;
    }
}

.msc-bc-box {
    background: rgba(15,15,15,0.9);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px;
    padding: 16px;
}

.msc-box-head {
    font-weight: 600;
    color: #f59e0b;
    font-size: 1rem;
    margin-bottom: 16px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.msc-bc-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 12px;
}

.msc-bc-count {
    color: #888;
    font-size: 0.85rem;
}

.msc-link {
    color: #f59e0b;
    text-decoration: none;
    font-size: 0.85rem;
}

.msc-link:hover {
    text-decoration: underline;
}

.msc-bc-recipients {
    max-height: 250px;
    overflow-y: auto;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 8px;
    background: rgba(0,0,0,0.3);
}

.msc-bc-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 12px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    cursor: pointer;
    transition: background 0.15s;
}

.msc-bc-item:hover {
    background: rgba(245,158,11,0.1);
}

.msc-bc-item.checked {
    background: rgba(245,158,11,0.15);
}

.msc-bc-name {
    color: #ccc;
    font-size: 0.9rem;
}

.msc-bc-item input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: #f59e0b;
}

.msc-row {
    margin-bottom: 12px;
}

.msc-row:last-child {
    margin-bottom: 0;
}

.msc-right {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 16px;
}

.msc-bc-box input[type="text"],
.msc-bc-box textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 12px 16px;
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 10px;
    background: rgba(10,10,10,0.9);
    color: #fff;
    font-size: 0.95rem;
}

.msc-bc-box input[type="text"]:focus,
.msc-bc-box textarea:focus {
    outline: none;
    border-color: #f59e0b;
    box-shadow: 0 0 0 3px rgba(245,158,11,0.1);
}

.msc-bc-box textarea {
    min-height: 120px;
    resize: vertical;
}

.msc-bc-box label {
    color: #ccc;
    font-size: 0.9rem;
    cursor: pointer;
}

.msc-bc-box input[type="checkbox"] {
    width: 16px;
    height: 16px;
    accent-color: #f59e0b;
}

.msc-msg-empty {
    text-align: center;
    padding: 40px;
    color: #666;
}

.msc-msg-empty-icon {
    font-size: 3rem;
    margin-bottom: 16px;
}

/* Universal button text fixes for messages */
.msc-msg-shell button,
.msc-msg-shell .msc-btn-send,
.msc-msg-shell .msc-msg-tab-primary {
    color: inherit;
}

.msc-msg-shell .msc-btn-send,
.msc-msg-shell .msc-msg-tab-primary,
.msc-msg-shell button[type="submit"],
button.msc-btn-send,
button.msc-msg-tab-primary {
    background: linear-gradient(135deg, #f59e0b, #d97706) !important;
    color: #1a1a1a !important;
    font-weight: 600;
}

.msc-msg-shell .msc-btn-cancel,
.msc-msg-shell .msc-msg-action-btn {
    color: #ccc !important;
}

.msc-msg-tab-primary .msc-tab-icon,
.msc-msg-tab-primary .msc-tab-label,
.msc-btn-send * {
    color: #1a1a1a !important;
}

/* Confirmation Modal */
.msc-confirm-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    backdrop-filter: blur(4px);
    animation: mscFadeIn 0.2s ease-out;
}

.msc-confirm-box {
    background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%);
    border: 1px solid rgba(245,158,11,0.3);
    border-radius: 16px;
    padding: 32px;
    max-width: 450px;
    width: 90%;
    box-shadow: 0 20px 60px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.05);
    animation: mscSlideUp 0.3s ease-out;
}

.msc-confirm-icon {
    font-size: 3rem;
    text-align: center;
    margin-bottom: 16px;
}

.msc-confirm-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: #fff;
    text-align: center;
    margin-bottom: 12px;
}

.msc-confirm-message {
    color: #aaa;
    text-align: center;
    line-height: 1.6;
    margin-bottom: 28px;
}

.msc-confirm-actions {
    display: flex;
    gap: 12px;
    justify-content: center;
}

.msc-confirm-btn {
    padding: 12px 28px;
    border-radius: 10px;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    border: none;
}

.msc-confirm-btn-cancel {
    background: rgba(60,60,60,0.8);
    color: #ccc;
    border: 1px solid rgba(255,255,255,0.2);
}

.msc-confirm-btn-cancel:hover {
    background: rgba(80,80,80,0.9);
    color: #fff;
}

.msc-confirm-btn-confirm {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #fff;
}

.msc-confirm-btn-confirm:hover {
    background: linear-gradient(135deg, #f87171, #ef4444);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(239,68,68,0.4);
}

@keyframes mscFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes mscSlideUp {
    from {
        opacity: 0;
        transform: translateY(30px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    window.MSC_MESSAGES = {
        root: '/api/',
        nonce: '<?php echo e(csrf_token()); ?>',
        isAdmin: <?php echo e(in_array(auth()->user()->role ?? '', ['admin', 'coach', 'moderator', 'msc_admin', 'msc_moderator']) ? '1' : '0'); ?>

    };
</script>
<script src="<?php echo e(asset('assets/messages.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\dev\acro\Acroclinic-pl\resources\views/messages.blade.php ENDPATH**/ ?>