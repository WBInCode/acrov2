@extends('layouts.app')
@section('header', 'Wiadomości')

@section('content')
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
            @if(auth()->user()->isModerator())
            <button type="button" class="msc-msg-tab" data-tab="broadcast" data-broadcast>
                <span class="msc-tab-icon">📢</span>
                <span class="msc-tab-label">Wyślij do wielu</span>
            </button>
            @endif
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
