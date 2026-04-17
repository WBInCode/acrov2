@extends('layouts.app')
@section('header', 'Wiadomości')
@section('breadcrumb-parent', 'Komunikacja')
@section('breadcrumb-parent-url', '/dashboard')

@push('styles')
<style>
.msg-page { max-width: 960px; margin: 0 auto; }
.msg-card {
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 22px 24px;
}
.msc-msg-tabs {
    display: flex;
    gap: 2px;
    background: var(--bg);
    border-radius: var(--r-sm);
    padding: 3px;
    margin-bottom: 18px;
    border-bottom: none;
    overflow-x: auto;
}
.msc-msg-tab {
    padding: 8px 18px;
    border-radius: var(--r-sm);
    border: none;
    border-bottom: none;
    background: transparent;
    color: var(--text-tertiary);
    font-size: 12px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    transition: all var(--ease);
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.msc-msg-tab:hover { color: var(--text-secondary); background: transparent; }
.msc-msg-tab.active { background: var(--accent-muted); color: var(--accent); border-bottom: none; }
.msc-msg-tab-primary { color: var(--accent); }
.msc-tab-icon { font-size: 14px; opacity: .6; width: auto; height: auto; }
.msc-msg-tab.active .msc-tab-icon { opacity: 1; }
.msc-tab-label { margin-left: 0; }
.msc-msg-shell { min-height: 400px; }
.msc-msg-content { min-height: 300px; }
.msc-msg-list { display: flex; flex-direction: column; gap: 8px; }
.msc-msg-item {
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    padding: 16px 18px;
    transition: all var(--ease);
}
.msc-msg-item:hover { border-color: var(--border-hover); background: var(--bg-hover); }
.msc-msg-item.msc-msg-read { opacity: 0.5; }
.msc-msg-item-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 6px;
}
.msc-msg-subject { font-size: 14px; font-weight: 700; color: var(--text); }
.msc-msg-meta { font-size: 11px; color: var(--text-tertiary); white-space: nowrap; }
.msc-msg-body { font-size: 13px; color: var(--text-secondary); line-height: 1.6; }
.msc-msg-read-badge {
    display: inline-block;
    font-size: 10px;
    padding: 1px 8px;
    border-radius: var(--r-xs);
    background: var(--accent-muted);
    color: var(--accent);
    margin-left: 8px;
    vertical-align: middle;
    width: auto;
    height: auto;
}
.msc-msg-item-actions { display: flex; gap: 6px; margin-top: 12px; flex-wrap: wrap; }
.msc-msg-action-btn {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 5px 12px;
    border-radius: var(--r-sm);
    border: 1px solid var(--border);
    background: rgba(255,255,255,.03);
    color: var(--text-secondary);
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: all var(--ease);
    font-family: inherit;
    white-space: nowrap;
}
.msc-msg-action-btn:hover { border-color: var(--border-hover); color: var(--text); background: rgba(255,255,255,.06); }
.msc-msg-action-btn.msc-reply { border-color: rgba(212,175,55,.25); color: var(--accent); background: rgba(212,175,55,.05); }
.msc-msg-action-btn.msc-reply:hover { background: var(--accent-muted); border-color: rgba(212,175,55,.4); }
.msc-msg-action-btn.msc-danger { border-color: var(--red-muted); color: var(--red); background: rgba(239,68,68,.04); }
.msc-msg-action-btn.msc-danger:hover { background: var(--red-muted); border-color: rgba(239,68,68,.35); }
.msc-msg-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 56px 20px;
    color: var(--text-tertiary);
    text-align: center;
}
.msc-msg-empty-icon { font-size: 40px; margin-bottom: 12px; opacity: .35; }
.msc-msg-empty p { font-size: 13px; }
.msc-status { font-size: 12px; color: var(--text-tertiary); padding: 6px 0; }
.msc-error { color: var(--red); }
.msc-msg-compose { padding: 4px 0; }
.msc-msg-form { display: flex; flex-direction: column; gap: 14px; }
.msc-form-group { display: flex; flex-direction: column; gap: 5px; }
.msc-form-group label {
    font-size: 10px;
    font-weight: 600;
    color: var(--text-tertiary);
    text-transform: uppercase;
    letter-spacing: .7px;
}
.msc-msg-form input[type="text"],
.msc-msg-form textarea,
.msc-msg-form select,
.msc-recipient-search,
.msc-bc-search,
.msc-bc-subject,
.msc-bc-body {
    width: 100%;
    padding: 10px 14px;
    border-radius: var(--r-sm);
    border: 1px solid var(--border);
    background: var(--bg);
    color: var(--text);
    font-size: 13px;
    font-family: inherit;
    transition: border-color var(--ease);
    box-sizing: border-box;
}
.msc-msg-form input[type="text"]:focus,
.msc-msg-form textarea:focus,
.msc-recipient-search:focus,
.msc-bc-search:focus,
.msc-bc-subject:focus,
.msc-bc-body:focus {
    border-color: var(--accent);
    outline: none;
    box-shadow: 0 0 0 2px var(--accent-muted);
}
.msc-msg-form textarea { min-height: 120px; resize: vertical; }
.msc-form-actions { display: flex; gap: 10px; justify-content: flex-end; }
.msc-btn-cancel {
    height: 36px;
    padding: 0 18px;
    border-radius: var(--r-sm);
    border: 1px solid var(--border);
    background: rgba(255,255,255,.04);
    color: var(--text-secondary);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    transition: all var(--ease);
}
.msc-btn-cancel:hover { border-color: var(--border-hover); color: var(--text); }
.msc-btn-send {
    height: 36px;
    padding: 0 22px;
    border-radius: var(--r-sm);
    border: none;
    background: var(--accent);
    color: #000;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    transition: all var(--ease);
}
.msc-btn-send:hover { filter: brightness(1.12); box-shadow: 0 2px 12px var(--accent-glow); }
.msc-msg-quote {
    background: var(--bg);
    border-left: 3px solid var(--accent);
    border-radius: 0 var(--r-sm) var(--r-sm) 0;
    padding: 12px 16px;
}
.msc-msg-quote-header { font-size: 11px; color: var(--accent); font-weight: 600; margin-bottom: 4px; }
.msc-msg-quote-body { font-size: 12px; color: var(--text-tertiary); }
.msc-recipient-search-wrap { position: relative; }
.msc-recipient-dropdown {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    border-top: none;
    border-radius: 0 0 var(--r-sm) var(--r-sm);
    max-height: 220px;
    overflow-y: auto;
    z-index: 100;
}
.msc-recipient-dropdown.msc-dropdown-show { display: block; }
.msc-dropdown-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    cursor: pointer;
    transition: background .1s;
}
.msc-dropdown-item:hover { background: var(--bg-hover); }
.msc-user-avatar {
    width: 30px;
    height: 30px;
    border-radius: var(--r-sm);
    background: var(--accent-muted);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    color: var(--accent);
    flex-shrink: 0;
}
.msc-user-name { font-size: 13px; color: var(--text); font-weight: 600; }
.msc-user-role { font-size: 11px; color: var(--text-tertiary); }
.msc-dropdown-empty { padding: 14px; color: var(--text-tertiary); font-size: 13px; text-align: center; }
.msc-recipient-selected { border-color: var(--accent) !important; }
.msc-recipient-locked {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r-sm);
}
.msc-recipient-icon { font-size: 16px; }
.msc-recipient-name { font-size: 13px; font-weight: 600; color: var(--text); }
.msc-recipient-badge {
    font-size: 10px;
    padding: 2px 8px;
    border-radius: var(--r-xs);
    background: var(--accent-muted);
    color: var(--accent);
    font-weight: 600;
}
.msc-bc-layout { display: flex; flex-direction: column; gap: 14px; }
.msc-bc-box {
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    padding: 16px;
}
.msc-box-head {
    font-size: 13px;
    font-weight: 700;
    color: var(--accent);
    margin-bottom: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.msc-bc-toolbar { display: flex; justify-content: space-between; width: 100%; font-size: 12px; }
.msc-bc-count { font-size: 12px; color: var(--text-tertiary); }
.msc-link { color: var(--accent); cursor: pointer; font-size: 11px; text-decoration: none; }
.msc-link:hover { text-decoration: underline; }
.msc-bc-recipients {
    display: flex;
    flex-direction: column;
    gap: 2px;
    max-height: 220px;
    overflow-y: auto;
}
.msc-bc-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 7px 10px;
    border-radius: var(--r-sm);
    cursor: pointer;
    transition: background .1s;
    font-size: 12px;
    color: var(--text-secondary);
}
.msc-bc-item:hover { background: var(--bg-hover); }
.msc-bc-item.checked { background: var(--accent-muted); color: var(--text); }
.msc-bc-name { flex: 1; }
.msc-bc-item input[type="checkbox"] { accent-color: var(--accent); }
.msc-row { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 8px; }
.msc-confirm-modal {
    position: fixed;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    background: rgba(0,0,0,.65);
    backdrop-filter: blur(6px);
}
.msc-confirm-box {
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 32px;
    max-width: 400px;
    width: calc(100% - 32px);
    box-shadow: var(--shadow-lg);
    text-align: center;
}
.msc-confirm-icon { font-size: 32px; margin-bottom: 12px; }
.msc-confirm-title { font-size: 16px; font-weight: 700; color: var(--text); margin-bottom: 8px; }
.msc-confirm-message { font-size: 13px; color: var(--text-tertiary); margin-bottom: 20px; }
.msc-confirm-actions { display: flex; gap: 10px; justify-content: center; }
.msc-confirm-btn {
    padding: 9px 22px;
    border-radius: var(--r-sm);
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    border: none;
    font-family: inherit;
    transition: all var(--ease);
}
.msc-confirm-btn-cancel {
    background: rgba(255,255,255,.04);
    border: 1px solid var(--border);
    color: var(--text-secondary);
}
.msc-confirm-btn-cancel:hover { border-color: var(--border-hover); color: var(--text); }
.msc-confirm-btn-confirm { background: var(--accent); color: #000; }
.msc-confirm-btn-confirm:hover { filter: brightness(1.12); }
@media (max-width: 768px) {
    .msg-card { padding: 16px; }
    .msc-msg-tabs { flex-wrap: nowrap; overflow-x: auto; }
    .msc-msg-tab { padding: 7px 12px; font-size: 11px; }
    .msc-msg-item { padding: 14px; }
    .msc-msg-item-header { flex-direction: column; gap: 2px; }
    .msc-msg-meta { font-size: 10px; }
}
@media (max-width: 480px) {
    .msc-msg-action-btn { font-size: 10px; padding: 4px 8px; }
    .msc-tab-label { display: none; }
    .msc-msg-tab { padding: 7px 10px; }
}
</style>
@endpush

@section('content')
<div class="msg-page">
<div class="msg-card">
    <div class="msc-msg-shell">
        <div class="msc-msg-tabs">
            <button type="button" class="msc-msg-tab active" data-tab="inbox">
                <svg class="msc-tab-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 002 2h16a2 2 0 002-2v-6l-3.45-6.89A2 2 0 0016.76 4H7.24a2 2 0 00-1.79 1.11z"/></svg>
                <span class="msc-tab-label">Odebrane</span>
            </button>
            <button type="button" class="msc-msg-tab" data-tab="sent">
                <svg class="msc-tab-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                <span class="msc-tab-label">Wysłane</span>
            </button>
            <button type="button" class="msc-msg-tab msc-msg-tab-primary" data-tab="compose">
                <svg class="msc-tab-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                <span class="msc-tab-label">Nowa wiadomość</span>
            </button>
            @if(auth()->user()->isModerator())
            <button type="button" class="msc-msg-tab" data-tab="broadcast" data-broadcast>
                <svg class="msc-tab-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
                <span class="msc-tab-label">Wyślij do wielu</span>
            </button>
            @endif
        </div>

        <div class="msc-msg-content">
            <div class="msc-msg-list" id="msc-msg-list" aria-live="polite"></div>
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
            <button type="button" class="msc-msg-action-btn msc-reply" data-act="reply">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="9 17 4 12 9 7"/><path d="M20 18v-2a4 4 0 00-4-4H4"/></svg>
                Odpowiedz
            </button>
            <button type="button" class="msc-msg-action-btn" data-act="read">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                Przeczytane
            </button>
            <button type="button" class="msc-msg-action-btn msc-danger" data-act="delete">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
                Usuń
            </button>
        </div>
    </div>
</template>

@endsection

@push('scripts')
<script>
    window.MSC_MESSAGES = {
        root: '/api/',
        nonce: '{{ csrf_token() }}',
        isAdmin: {{ auth()->user()->isModerator() ? '1' : '0' }}
    };
</script>
<script src="{{ asset('assets/messages.js') }}"></script>
@endpush
