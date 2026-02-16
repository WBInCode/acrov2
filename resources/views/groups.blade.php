@extends('layouts.app')
@section('header', 'Zarządzanie Grupami')

@section('content')
<div class="msc-page-content">
    <!-- Nawigacja -->
    <div class="grp-nav-bar">
        <a href="{{ url('/class-types') }}" class="grp-nav-tab">Typy zajęć</a>
        <a href="{{ url('/groups') }}" class="grp-nav-tab active">Zarządzanie grupami</a>
    </div>
    <p class="grp-hint">Każda grupa musi być przypisana do typu zajęć. Jeśli nie widzisz typów na liście, najpierw dodaj typ w zakładce "Typy zajęć".</p>

    <!-- Formularz dodawania -->
    <div class="grp-card grp-card-add">
        <h3 class="grp-card-title">➕ Dodaj nową grupę</h3>
        <form id="msc-ct-new" class="grp-form" autocomplete="off">
            <div class="grp-form-grid">
                <div class="grp-field">
                    <label for="ct-type">Typ zajęć</label>
                    <select id="ct-type" name="class_type_id" required>
                        <option value="">Ładowanie...</option>
                    </select>
                </div>
                <div class="grp-field">
                    <label for="ct-name">Nazwa grupy</label>
                    <input type="text" id="ct-name" name="name" placeholder="np. Akrobatyka Poniedziałek 18:00" required maxlength="160">
                </div>
                <div class="grp-field">
                    <label for="ct-capacity">Pojemność (max osób)</label>
                    <input type="number" id="ct-capacity" name="capacity" min="1" max="60" value="15" required>
                </div>
                <div class="grp-field">
                    <label for="ct-color">Kolor grupy</label>
                    <input type="color" id="ct-color" name="color" value="#f59e0b">
                </div>
                <div class="grp-field grp-field-full">
                    <label for="ct-description">Opis grupy</label>
                    <textarea id="ct-description" name="description" placeholder="Dodatkowe informacje o grupie..." maxlength="1000" rows="2"></textarea>
                </div>
            </div>
            <div class="grp-actions">
                <button type="submit" class="grp-btn-primary">Dodaj grupę</button>
                <span id="msc-ct-new-status" class="grp-status" aria-live="polite"></span>
            </div>
        </form>
    </div>

    <!-- Lista grup -->
    <div class="grp-card">
        <h3 class="grp-card-title">📋 Istniejące grupy</h3>
        <div id="msc-ct-list" class="grp-list" aria-live="polite">
            <p class="grp-empty">Ładowanie...</p>
        </div>
    </div>
</div>

<!-- Template: wiersz grupy -->
<template id="msc-ct-row-tpl">
    <div class="grp-row">
        <div class="grp-row-header">
            <span class="grp-color" data-color></span>
            <div class="grp-row-info">
                <span class="grp-name" data-name></span>
                <span class="grp-type" data-type></span>
            </div>
            <span class="grp-cap" data-capacity></span>
        </div>
        <div class="grp-description" data-description></div>
        <div class="grp-details">
            <div class="grp-coaches" data-coaches>Trenerzy: ...</div>
            <div class="grp-members" data-members>Uczestnicy: ...</div>
        </div>
        <div class="grp-row-actions">
            <button type="button" class="grp-btn grp-btn-edit" data-act="edit">✏️ Edytuj</button>
            <button type="button" class="grp-btn grp-btn-coach" data-act="add-coach">+ Trener</button>
            <button type="button" class="grp-btn grp-btn-member" data-act="add-member">+ Uczestnik</button>
            <button type="button" class="grp-btn grp-btn-delete" data-act="delete">🗑️ Usuń</button>
        </div>
    </div>
</template>

<!-- Template: formularz edycji -->
<template id="msc-ct-edit-tpl">
    <div class="grp-edit-form">
        <h4 class="grp-edit-title">Edytuj grupę</h4>
        <div class="grp-form-grid">
            <div class="grp-field">
                <label>Typ zajęć</label>
                <select name="class_type_id" required>
                    <option value="">Ładowanie...</option>
                </select>
            </div>
            <div class="grp-field">
                <label>Nazwa</label>
                <input type="text" name="name" maxlength="160">
            </div>
            <div class="grp-field">
                <label>Pojemność (max osób)</label>
                <input type="number" name="capacity" min="1" max="60">
            </div>
            <div class="grp-field">
                <label>Kolor</label>
                <input type="color" name="color">
            </div>
            <div class="grp-field grp-field-full">
                <label>Opis</label>
                <textarea name="description" maxlength="1000" rows="2" placeholder="Opis grupy..."></textarea>
            </div>
        </div>
        <div class="grp-edit-actions">
            <button type="button" class="grp-btn-primary" data-act="save-edit">Zapisz</button>
            <button type="button" class="grp-btn grp-btn-cancel" data-act="cancel-edit">Anuluj</button>
        </div>
    </div>
</template>

<style>
/* ===== Groups page styles ===== */
:root {
    --grp-gold: #f59e0b;
    --grp-gold-hover: #e5a00d;
    --grp-bg: #111;
    --grp-card-bg: #181818;
    --grp-card-border: #2a2a2a;
    --grp-input-bg: #141414;
    --grp-input-border: #333;
    --grp-text: #eee;
    --grp-text-muted: #999;
    --grp-danger: #dc2626;
}

.grp-nav-bar {
    display: flex;
    gap: 8px;
    margin-bottom: 20px;
    border-bottom: 1px solid var(--grp-card-border);
    padding-bottom: 12px;
}
.grp-nav-tab {
    padding: 8px 18px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    color: var(--grp-text-muted);
    border: 1px solid var(--grp-input-border);
    transition: all 0.2s;
}
.grp-nav-tab:hover { color: var(--grp-gold); border-color: var(--grp-gold); }
.grp-nav-tab.active {
    background: var(--grp-gold);
    color: #000;
    border-color: var(--grp-gold);
    font-weight: 600;
}

.grp-hint { margin: 0 0 16px; color: var(--grp-text-muted); font-size: 0.85rem; }

.grp-card {
    background: var(--grp-card-bg);
    border: 1px solid var(--grp-card-border);
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
}
.grp-card-add { border-left: 3px solid var(--grp-gold); }
.grp-card-title {
    margin: 0 0 16px;
    font-size: 1.05rem;
    color: var(--grp-gold);
    font-weight: 600;
}

/* Form grid */
.grp-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    margin-bottom: 14px;
}
.grp-field-full { grid-column: 1 / -1; }
@media (max-width: 640px) {
    .grp-form-grid { grid-template-columns: 1fr; }
}
.grp-field label {
    display: block;
    margin-bottom: 5px;
    font-size: 0.85rem;
    color: var(--grp-text-muted);
    font-weight: 500;
}
.grp-field input,
.grp-field textarea,
.grp-field select {
    width: 100%;
    box-sizing: border-box;
    background: var(--grp-input-bg);
    border: 1px solid var(--grp-input-border);
    color: var(--grp-text);
    padding: 9px 10px;
    border-radius: 6px;
    font-size: 0.9rem;
    transition: border-color 0.2s;
}
.grp-field input:focus,
.grp-field textarea:focus,
.grp-field select:focus {
    border-color: var(--grp-gold);
    outline: none;
    box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.15);
}
.grp-field input[type="color"] { height: 40px; cursor: pointer; padding: 4px; }
.grp-field input[type="number"] { -moz-appearance: textfield; }
.grp-field input[type="number"]::-webkit-inner-spin-button,
.grp-field input[type="number"]::-webkit-outer-spin-button {
    opacity: 1;
    height: 30px;
}

.grp-actions { display: flex; align-items: center; gap: 12px; }
.grp-status { font-size: 0.9rem; color: var(--grp-text-muted); }
.grp-status.msc-error { color: var(--grp-danger); }

/* Primary button */
.grp-btn-primary {
    background: var(--grp-gold);
    color: #000 !important;
    border: none;
    padding: 10px 22px;
    font-size: 0.95rem;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.2s;
}
.grp-btn-primary:hover {
    background: var(--grp-gold-hover);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
}

/* Group list */
.grp-list { display: flex; flex-direction: column; gap: 14px; }
.grp-empty { color: var(--grp-text-muted); text-align: center; padding: 20px 0; }

/* Group row card */
.grp-row {
    background: var(--grp-input-bg);
    border: 1px solid var(--grp-card-border);
    border-radius: 8px;
    padding: 16px;
    transition: border-color 0.2s;
}
.grp-row:hover { border-color: #444; }

.grp-row-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 8px;
}
.grp-color {
    width: 18px;
    height: 18px;
    border-radius: 4px;
    border: 1px solid #555;
    flex-shrink: 0;
}
.grp-row-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
    flex: 1;
    min-width: 0;
}
.grp-name {
    font-weight: 600;
    color: var(--grp-gold);
    font-size: 1rem;
    word-break: break-word;
}
.grp-type {
    font-size: 0.8rem;
    color: var(--grp-text-muted);
}
.grp-cap {
    font-size: 0.8rem;
    color: var(--grp-text-muted);
    white-space: nowrap;
    background: var(--grp-card-border);
    padding: 3px 10px;
    border-radius: 12px;
    flex-shrink: 0;
}

.grp-description {
    color: #bbb;
    font-size: 0.88rem;
    margin-bottom: 10px;
    line-height: 1.4;
    word-break: break-word;
}

.grp-details {
    display: flex;
    gap: 20px;
    margin-bottom: 12px;
    font-size: 0.84rem;
    color: var(--grp-text-muted);
    flex-wrap: wrap;
}

/* Action buttons */
.grp-row-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.grp-btn {
    padding: 6px 14px;
    font-size: 0.82rem;
    border-radius: 5px;
    cursor: pointer;
    border: 1px solid transparent;
    transition: all 0.2s;
    font-weight: 500;
    white-space: nowrap;
}
.grp-btn-edit {
    background: transparent;
    border-color: var(--grp-gold);
    color: var(--grp-gold);
}
.grp-btn-edit:hover { background: var(--grp-gold); color: #000; }

.grp-btn-coach {
    background: transparent;
    border-color: #3b82f6;
    color: #3b82f6;
}
.grp-btn-coach:hover { background: #3b82f6; color: #fff; }

.grp-btn-member {
    background: transparent;
    border-color: #10b981;
    color: #10b981;
}
.grp-btn-member:hover { background: #10b981; color: #fff; }

.grp-btn-delete {
    background: transparent;
    border-color: var(--grp-danger);
    color: var(--grp-danger);
}
.grp-btn-delete:hover { background: var(--grp-danger); color: #fff; }

.grp-btn-cancel {
    background: transparent;
    border-color: #555;
    color: var(--grp-text-muted);
}
.grp-btn-cancel:hover { background: var(--grp-card-border); color: #fff; }

/* Badge for coaches/members */
.grp-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: var(--grp-card-border);
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 0.82rem;
    color: var(--grp-text);
    border: none;
    cursor: pointer;
    transition: all 0.2s;
}
.grp-badge:hover {
    background: var(--grp-danger);
    color: #fff;
}

/* Edit form */
.grp-edit-form {
    background: #1e1e1e;
    padding: 16px;
    border-radius: 8px;
    margin-top: 12px;
    border: 1px solid var(--grp-gold);
}
.grp-edit-title {
    margin: 0 0 14px;
    color: var(--grp-gold);
    font-size: 0.95rem;
}
.grp-edit-actions { display: flex; gap: 10px; margin-top: 4px; }

/* Inline add form */
.grp-inline-add {
    background: #1e1e1e;
    padding: 14px;
    border-radius: 8px;
    margin-top: 10px;
    border: 1px solid var(--grp-input-border);
}
.grp-inline-add label {
    display: block;
    margin-bottom: 6px;
    color: var(--grp-text-muted);
    font-size: 0.88rem;
}
.grp-inline-row {
    display: flex;
    gap: 8px;
    align-items: flex-start;
}
.grp-inline-row > div { flex: 1; position: relative; }
.grp-inline-search {
    width: 100%;
    background: var(--grp-input-bg);
    border: 1px solid var(--grp-input-border);
    color: var(--grp-text);
    padding: 9px 10px;
    border-radius: 6px;
    font-size: 0.9rem;
    box-sizing: border-box;
}
.grp-inline-search:focus { border-color: var(--grp-gold); outline: none; }
.grp-search-results {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: var(--grp-input-bg);
    border: 1px solid var(--grp-input-border);
    border-top: none;
    border-radius: 0 0 6px 6px;
    max-height: 200px;
    overflow-y: auto;
    z-index: 100;
}
.grp-search-item {
    padding: 8px 10px;
    cursor: pointer;
    color: var(--grp-text);
    border-bottom: 1px solid var(--grp-card-border);
    display: flex;
    align-items: center;
    gap: 8px;
    transition: background 0.15s;
}
.grp-search-item:hover { background: var(--grp-card-border); }
.grp-search-item input[type="checkbox"] { cursor: pointer; accent-color: var(--grp-gold); }
.grp-selected-users {
    margin-top: 8px;
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}
.grp-selected-tag {
    background: var(--grp-card-border);
    padding: 4px 10px;
    border-radius: 16px;
    color: var(--grp-text);
    font-size: 0.82rem;
    display: flex;
    align-items: center;
    gap: 4px;
}
.grp-selected-tag button {
    background: none;
    border: none;
    color: var(--grp-gold);
    cursor: pointer;
    font-size: 1rem;
    line-height: 1;
    padding: 0;
}
</style>

<script>
window.MSC_CLASS_TYPES = {
    root: '/api/',
    nonce: '{{ csrf_token() }}',
    canDelete: {{ auth()->user()->isModerator() ? 'true' : 'false' }}
};
</script>
<script src="{{ asset('assets/groups.js') }}"></script>
@endsection
