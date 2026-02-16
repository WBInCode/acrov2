@extends('layouts.app')
@section('header', 'Zarządzanie Grupami')

@section('content')
<div class="msc-page-content">
    <!-- Nawigacja -->
    <div class="msc-nav-bar">
        <a href="{{ url('/class-types') }}" class="msc-nav-tab">Typy zajęć</a>
        <a href="{{ url('/groups') }}" class="msc-nav-tab active">Zarządzanie grupami</a>
    </div>
    <p style="margin: 0 0 16px; color: #888; font-size: 0.85rem;">Każda grupa musi być przypisana do typu zajęć. Jeśli nie widzisz typów na liście, najpierw dodaj typ w zakładce "Typy zajęć".</p>

    <!-- Formularz dodawania -->
    <div class="msc-card" style="margin-bottom: 20px;">
        <h3 style="margin: 0 0 15px; font-size: 1rem; color: var(--msc-gold);">Dodaj nową grupę</h3>
        <form id="msc-ct-new" class="msc-ct-form" autocomplete="off">
            <div class="msc-ct-form-grid">
                <div class="msc-ct-field msc-field-full">
                    <label for="ct-type">Typ zajęć</label>
                    <select id="ct-type" name="class_type_id" required>
                        <option value="">Ładowanie...</option>
                    </select>
                </div>
                <div class="msc-ct-field">
                    <label for="ct-code">Kod grupy</label>
                    <input type="text" id="ct-code" name="code" placeholder="np. AKR-PON-18" required maxlength="40">
                </div>
                <div class="msc-ct-field msc-field-full">
                    <label for="ct-capacity">Pojemność: <output id="ct-cap-out">15</output></label>
                    <input type="range" id="ct-capacity" name="capacity" min="1" max="60" value="15" class="msc-range">
                </div>
                <div class="msc-ct-field msc-field-full">
                    <label for="ct-name">Nazwa grupy</label>
                    <input type="text" id="ct-name" name="name" placeholder="np. Akrobatyka Poniedziałek 18:00" required maxlength="160">
                </div>
                <div class="msc-ct-field msc-field-full">
                    <label for="ct-color">Kolor grupy</label>
                    <input type="color" id="ct-color" name="color" value="#f59e0b" style="height: 40px; cursor: pointer;">
                </div>
                <div class="msc-ct-field msc-field-full">
                    <label for="ct-description">Opis grupy</label>
                    <textarea id="ct-description" name="description" placeholder="Dodatkowe informacje o grupie..." maxlength="1000" rows="2"></textarea>
                </div>
            </div>
            <div class="msc-ct-actions">
                <button type="submit" class="msc-btn-primary">Dodaj grupę</button>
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
            <span class="msc-ct-type" data-type></span>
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
                <label>Typ zajęć</label>
                <select name="class_type_id" required>
                    <option value="">Ładowanie...</option>
                </select>
            </div>
            <div class="msc-ct-field">
                <label>Kod</label>
                <input type="text" name="code" maxlength="40" readonly style="background: #2a2a2a; cursor: not-allowed;">
            </div>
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
.msc-nav-link {
    background: transparent;
    border: 1px solid #555;
    color: #fff !important;
    padding: 8px 16px;
    font-size: 0.9rem;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
}
.msc-nav-link:hover {
    background: #2a2a2a;
    border-color: var(--msc-gold);
    color: var(--msc-gold) !important;
}
.msc-btn-primary {
    background: var(--msc-gold);
    color: #000 !important;
    border: none;
    padding: 10px 20px;
    font-size: 1rem;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
    font-weight: 600;
}
.msc-btn-primary:hover {
    background: #e5a00d;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
}
.msc-btn-outline {
    background: transparent;
    border: 1px solid #555;
    color: #aaa;
    padding: 8px 16px;
    font-size: 0.9rem;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
}
.msc-btn-outline:hover {
    background: #2a2a2a;
    border-color: #777;
}
.msc-ct-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-bottom: 15px;
}
.msc-field-full { grid-column: 1 / -1; }
@media (max-width: 768px) {
    .msc-ct-form-grid {
        grid-template-columns: 1fr;
    }
}
.msc-ct-field label { display: block; margin-bottom: 5px; font-size: 0.9rem; color: #aaa; }
.msc-ct-field input,
.msc-ct-field textarea,
.msc-ct-field select {
    width: 100%;
    background: #1a1a1a;
    border: 1px solid #333;
    color: #fff;
    padding: 8px;
    border-radius: 4px;
    font-size: 0.95rem;
}
.msc-ct-field input:focus,
.msc-ct-field textarea:focus,
.msc-ct-field select:focus { border-color: var(--msc-gold); outline: none; }
.msc-ct-field input[type="color"] { height: 40px; cursor: pointer; }
.msc-range {
    -webkit-appearance: none;
    appearance: none;
    height: 6px;
    background: #333;
    border-radius: 3px;
    outline: none;
}
.msc-range::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 18px; height: 18px;
    background: var(--msc-gold);
    border-radius: 50%;
    cursor: pointer;
}
.msc-ct-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}
.msc-status { font-size: 0.9rem; color: #888; }

.msc-ct-list { display: flex; flex-direction: column; gap: 15px; }
.msc-ct-row {
    background: #1a1a1a;
    border: 1px solid #333;
    border-radius: 6px;
    padding: 15px;
}
.msc-ct-row-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}
.msc-ct-color {
    width: 20px;
    height: 20px;
    border-radius: 4px;
    border: 1px solid #555;
}
.msc-ct-name { font-weight: 600; color: var(--msc-gold); font-size: 1rem; word-break: break-word; }
.msc-ct-code {
    background: #2a2a2a;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 0.85rem;
    color: #aaa;
    font-family: 'Courier New', monospace;
    white-space: nowrap;
}
.msc-ct-type {
    background: #2a2a2a;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 0.85rem;
    color: #888;
    white-space: nowrap;
}
.msc-ct-cap {
    margin-left: auto;
    font-size: 0.85rem;
    color: #888;
    white-space: nowrap;
}
.msc-ct-description {
    color: #aaa;
    font-size: 0.9rem;
    margin-bottom: 10px;
    line-height: 1.4;
    word-break: break-word;
    overflow-wrap: break-word;
}
.msc-ct-details {
    display: flex;
    gap: 20px;
    margin-bottom: 10px;
    font-size: 0.85rem;
    color: #888;
}
.msc-ct-row-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.msc-btn-small {
    padding: 6px 12px;
    font-size: 0.85rem;
    border-radius: 4px;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
}
.msc-btn-gold-outline {
    background: transparent;
    border: 1px solid var(--msc-gold);
    color: var(--msc-gold);
}
.msc-btn-gold-outline:hover { background: var(--msc-gold); color: #000; }
.msc-btn-outline {
    background: transparent;
    border: 1px solid #555;
    color: #aaa;
}
.msc-btn-outline:hover { background: #2a2a2a; }
.msc-btn-danger {
    background: #b91c1c;
    color: #fff;
}
.msc-btn-danger:hover { background: #991b1b; }

.msc-ct-edit-form {
    background: #2a2a2a;
    padding: 15px;
    border-radius: 6px;
    margin-top: 10px;
}
.msc-ct-edit-actions {
    display: flex;
    gap: 10px;
}
.msc-ct-edit-actions button {
    padding: 8px 16px;
    font-size: 0.9rem;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
    font-weight: 500;
}
.msc-ct-edit-actions .msc-btn-gold {
    background: var(--msc-gold);
    color: #000;
    border: none;
}
.msc-ct-edit-actions .msc-btn-gold:hover {
    background: #e5a00d;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
}
.msc-ct-edit-actions .msc-btn-outline {
    background: transparent;
    border: 1px solid #555;
    color: #aaa;
}
.msc-ct-edit-actions .msc-btn-outline:hover {
    background: #2a2a2a;
    border-color: #777;
}

/* Nav bar */
.msc-nav-bar {
    display: flex;
    gap: 8px;
    margin-bottom: 20px;
    border-bottom: 1px solid #333;
    padding-bottom: 12px;
}
.msc-nav-tab {
    padding: 8px 18px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    color: #aaa;
    border: 1px solid #333;
    transition: all 0.2s;
}
.msc-nav-tab:hover { color: var(--msc-gold); border-color: var(--msc-gold); }
.msc-nav-tab.active {
    background: var(--msc-gold);
    color: #000;
    border-color: var(--msc-gold);
    font-weight: 600;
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
