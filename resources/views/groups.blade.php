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



<script>
window.MSC_CLASS_TYPES = {
    root: '/api/',
    nonce: '{{ csrf_token() }}',
    canDelete: {{ auth()->user()->isModerator() ? 'true' : 'false' }}
};
</script>
<script src="{{ asset('assets/groups.js') }}"></script>
@endsection
