@extends('layouts.app')
@section('header', 'Typy zajęć')

@section('content')
<div class="msc-page-content">
    <!-- Formularz dodawania -->
    <div class="msc-card" style="margin-bottom: 20px;">
        <h3 style="margin: 0 0 15px; font-size: 1rem; color: var(--msc-gold);">Dodaj nową grupę</h3>
        <form id="msc-ct-new" class="msc-ct-form" autocomplete="off">
            <div class="msc-ct-form-grid">
                <div class="msc-ct-field">
                    <label for="ct-code">Kod</label>
                    <input type="text" id="ct-code" name="code" placeholder="np. AKR" required maxlength="10">
                </div>
                <div class="msc-ct-field">
                    <label for="ct-name">Nazwa grupy</label>
                    <input type="text" id="ct-name" name="name" placeholder="np. Akrobatyka" required maxlength="160">
                </div>
                <div class="msc-ct-field">
                    <label for="ct-color">Kolor</label>
                    <input type="color" id="ct-color" name="color" value="#f59e0b">
                </div>
                <div class="msc-ct-field">
                    <label for="ct-capacity">Pojemność: <output id="ct-cap-out">15</output></label>
                    <input type="range" id="ct-capacity" name="capacity" min="1" max="60" value="15" class="msc-range">
                </div>
                <div class="msc-ct-field msc-ct-desc-field">
                    <label for="ct-description">Opis (wyświetlany na stronie głównej)</label>
                    <textarea id="ct-description" name="description" placeholder="Krótki opis grupy..." maxlength="1000" rows="2"></textarea>
                </div>
            </div>
            <div class="msc-ct-actions">
                <button type="submit" class="msc-btn-gold">Dodaj grupę</button>
                <span id="msc-ct-new-status" class="msc-status" aria-live="polite"></span>
            </div>
        </form>
    </div>

    <!-- Lista grup -->
    <div class="msc-card">
        <h3 style="margin: 0 0 15px; font-size: 1rem; color: var(--msc-gold);">Istniejące grupy</h3>
        <div id="msc-ct-list" class="msc-ct-list" aria-live="polite">
            <p style="color: #888;">Ładowanie...</p>
        </div>
    </div>
</div>

<!-- Template dla wiersza grupy -->
<template id="msc-ct-row-tpl">
    <div class="msc-ct-row">
        <div class="msc-ct-row-header">
            <span class="msc-ct-color" data-color></span>
            <span class="msc-ct-name" data-name></span>
            <span class="msc-ct-code" data-code></span>
            <span class="msc-ct-cap" data-capacity></span>
        </div>
        <div class="msc-ct-description" data-description></div>
        <div class="msc-ct-details">
            <div class="msc-ct-coaches" data-coaches>Trenerzy: ...</div>
            <div class="msc-ct-members" data-members>Uczestnicy: ...</div>
        </div>
        <div class="msc-ct-row-actions">
            <button type="button" class="msc-btn-small msc-btn-gold-outline" data-act="edit">✏️ Edytuj</button>
            <button type="button" class="msc-btn-small msc-btn-outline" data-act="add-coach">+ Trener</button>
            <button type="button" class="msc-btn-small msc-btn-outline" data-act="add-member">+ Uczestnik</button>
            <button type="button" class="msc-btn-small msc-btn-danger" data-act="delete">Usuń</button>
        </div>
    </div>
</template>

<!-- Template dla formularza edycji grupy -->
<template id="msc-ct-edit-tpl">
    <div class="msc-ct-edit-form">
        <h4 style="margin: 0 0 15px; color: var(--msc-gold);">Edytuj grupę</h4>
        <div class="msc-ct-form-grid">
            <div class="msc-ct-field">
                <label>Nazwa</label>
                <input type="text" name="name" maxlength="160">
            </div>
            <div class="msc-ct-field">
                <label>Kolor</label>
                <input type="color" name="color">
            </div>
            <div class="msc-ct-field">
                <label>Pojemność: <output class="edit-cap-out">15</output></label>
                <input type="range" name="capacity" min="1" max="60" class="msc-range">
            </div>
            <div class="msc-ct-field msc-ct-desc-field">
                <label>Opis</label>
                <textarea name="description" maxlength="1000" rows="2" placeholder="Opis grupy..."></textarea>
            </div>
        </div>
        <div class="msc-ct-edit-actions">
            <button type="button" class="msc-btn-gold" data-act="save-edit">Zapisz</button>
            <button type="button" class="msc-btn-outline" data-act="cancel-edit">Anuluj</button>
        </div>
    </div>
</template>

<style>
.msc-ct-form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    margin-bottom: 15px;
}
.msc-ct-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.msc-ct-field label {
    font-size: 0.75rem;
    color: #aaa;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.msc-ct-field input[type="text"] {
    padding: 10px 12px;
    background: #111;
    border: 1px solid #333;
    border-radius: 8px;
    color: #fff;
    font-size: 0.9rem;
}
.msc-ct-field input[type="text"]:focus {
    border-color: var(--msc-gold);
    outline: none;
}
.msc-ct-field input[type="color"] {
    width: 100%;
    height: 40px;
    padding: 2px;
    background: #111;
    border: 1px solid #333;
    border-radius: 8px;
    cursor: pointer;
}
.msc-range {
    width: 100%;
    accent-color: var(--msc-gold);
}
.msc-ct-actions {
    display: flex;
    align-items: center;
    gap: 15px;
}
.msc-btn-gold {
    background: #f59e0b !important;
    background-color: #f59e0b !important;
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
    background-color: #d97706 !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
}
.msc-ct-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.msc-ct-row {
    background: #111;
    border: 1px solid #222;
    border-radius: 12px;
    padding: 15px;
    transition: border-color 0.2s;
}
.msc-ct-row:hover {
    border-color: #333;
}
.msc-ct-row-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 10px;
}
.msc-ct-color {
    width: 16px;
    height: 16px;
    border-radius: 4px;
    flex-shrink: 0;
}
.msc-ct-name {
    font-weight: 600;
    font-size: 1rem;
    color: #fff;
}
.msc-ct-code {
    background: rgba(255,255,255,0.1);
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 0.75rem;
    color: #aaa;
}
.msc-ct-cap {
    margin-left: auto;
    font-size: 0.8rem;
    color: #888;
}
.msc-ct-details {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 12px;
    font-size: 0.85rem;
    color: #999;
}
.msc-ct-row-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.msc-btn-small {
    padding: 6px 12px;
    font-size: 0.75rem;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
}
.msc-btn-outline {
    background: transparent;
    border: 1px solid #444;
    color: #ccc;
}
.msc-btn-outline:hover {
    border-color: var(--msc-gold);
    color: var(--msc-gold);
}
.msc-btn-danger {
    background: transparent;
    border: 1px solid #ef4444;
    color: #ef4444;
}
.msc-btn-danger:hover {
    background: #ef4444;
    color: #fff;
}
.msc-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: rgba(245, 158, 11, 0.2);
    color: #fbbf24;
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    margin: 2px;
    border: none;
    cursor: pointer;
}
.msc-badge:hover {
    background: rgba(245, 158, 11, 0.4);
}
.msc-badge.msc-rem::after {
    content: '×';
    margin-left: 4px;
    opacity: 0.7;
}
.msc-status {
    font-size: 0.8rem;
    color: #888;
}
.msc-status.msc-error {
    color: #ef4444;
}
.msc-inline-add-coach,
.msc-inline-add-member {
    background: rgba(255,255,255,0.03);
    border-radius: 8px;
    padding: 10px;
    margin-top: 10px;
}
.msc-inline-add-form {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
}
.msc-inline-add-form input,
.msc-inline-add-form select {
    padding: 8px 10px;
    background: #0a0a0a;
    border: 1px solid #333;
    border-radius: 6px;
    color: #fff;
    font-size: 0.85rem;
}
.msc-inline-add-form button {
    padding: 8px 14px;
    border-radius: 6px;
    font-size: 0.8rem;
    cursor: pointer;
}
.msc-inline-add-form button[type="submit"] {
    background: var(--msc-gold);
    color: #000;
    border: none;
}
.msc-inline-add-form button[data-close] {
    background: transparent;
    border: 1px solid #444;
    color: #888;
}

/* Description field styles */
.msc-ct-desc-field {
    grid-column: 1 / -1;
}
.msc-ct-field textarea {
    padding: 10px 12px;
    background: #111;
    border: 1px solid #333;
    border-radius: 8px;
    color: #fff;
    font-size: 0.9rem;
    resize: vertical;
    min-height: 60px;
}
.msc-ct-field textarea:focus {
    border-color: var(--msc-gold);
    outline: none;
}
.msc-ct-description {
    font-size: 0.85rem;
    color: #999;
    margin-bottom: 10px;
    font-style: italic;
    padding-left: 28px;
}
.msc-ct-description:empty {
    display: none;
}

/* Edit button styles */
.msc-btn-gold-outline {
    background: transparent !important;
    border: 1px solid #f59e0b !important;
    color: #f59e0b !important;
}
.msc-btn-gold-outline:hover {
    background: rgba(245, 158, 11, 0.1) !important;
    border-color: #d97706 !important;
}

/* Edit form styles */
.msc-ct-edit-form {
    background: rgba(245, 158, 11, 0.05);
    border: 1px solid rgba(245, 158, 11, 0.3);
    border-radius: 12px;
    padding: 20px;
    margin-top: 15px;
}
.msc-ct-edit-actions {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}
.msc-ct-edit-actions .msc-btn-outline {
    padding: 10px 20px;
}
</style>
@endsection

@push('scripts')
<script>
    window.MSC_CLASS_TYPES = {
        root: '/api/',
        nonce: '{{ csrf_token() }}'
    };
</script>
<script src="{{ asset('assets/class-types.js') }}"></script>
@endpush
