@extends('layouts.app')
@section('header', 'Zarządzanie Grupami')

@push('styles')
<style>
/* ================================================
   Groups Management — Premium Dark Theme v2
   ================================================ */
.grp-wrap {
    max-width: 960px;
    margin: 0 auto;
}

/* ---- Nav ---- */
.grp-nav {
    display: flex;
    gap: 0;
    border-bottom: 1px solid #1e1e1e;
    margin-bottom: 20px;
}
.grp-nav a {
    padding: 12px 20px;
    font-size: 13px;
    font-weight: 500;
    color: #777;
    text-decoration: none;
    border-bottom: 2px solid transparent;
    transition: all .15s;
    display: flex;
    align-items: center;
    gap: 6px;
}
.grp-nav a:hover { color: #ccc; background: rgba(255,255,255,.02); }
.grp-nav a.active { color: #D4AF37; border-bottom-color: #D4AF37; font-weight: 600; }

/* ---- Stats bar ---- */
.grp-stats-bar {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 20px;
}
.grp-stat {
    background: linear-gradient(135deg, #131313 0%, #0f0f0f 100%);
    border: 1px solid #1c1c1c;
    border-radius: 12px;
    padding: 16px 18px;
    display: flex;
    align-items: center;
    gap: 12px;
}
.grp-stat-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
}
.grp-stat-icon.gold { background: rgba(212,175,55,.1); color: #D4AF37; }
.grp-stat-icon.blue { background: rgba(59,130,246,.1); color: #60a5fa; }
.grp-stat-icon.green { background: rgba(16,185,129,.1); color: #34d399; }
.grp-stat-val { font-size: 20px; font-weight: 800; color: #f0f0f0; letter-spacing: -.5px; }
.grp-stat-label { font-size: 11px; color: #666; margin-top: 1px; }

/* ---- Toolbar (search + filter) ---- */
.grp-toolbar {
    background: linear-gradient(135deg, #131313 0%, #0f0f0f 100%);
    border: 1px solid #1c1c1c;
    border-radius: 14px;
    padding: 14px 18px;
    margin-bottom: 16px;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    align-items: center;
}
.grp-search-wrap {
    flex: 1;
    min-width: 200px;
    position: relative;
}
.grp-search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #444;
    pointer-events: none;
}
.grp-search-input {
    width: 100%;
    box-sizing: border-box;
    background: #0a0a0a;
    border: 1px solid #222;
    color: #ddd;
    padding: 9px 12px 9px 36px;
    border-radius: 10px;
    font-size: 13px;
    font-family: inherit;
    transition: border-color .15s;
}
.grp-search-input:focus { border-color: #D4AF37; outline: none; box-shadow: 0 0 0 2px rgba(212,175,55,.1); }
.grp-search-input::placeholder { color: #444; }
.grp-filter-select {
    background: #0a0a0a;
    border: 1px solid #222;
    color: #ddd;
    padding: 9px 32px 9px 12px;
    border-radius: 10px;
    font-size: 13px;
    font-family: inherit;
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='%23555' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    transition: border-color .15s;
    min-width: 160px;
}
.grp-filter-select:focus { border-color: #D4AF37; outline: none; }

/* ---- Cards ---- */
.grp-card {
    background: linear-gradient(135deg, #131313 0%, #0f0f0f 100%);
    border: 1px solid #1c1c1c;
    border-radius: 14px;
    padding: 24px;
    margin-bottom: 20px;
}
.grp-card-title {
    font-size: 14px;
    font-weight: 700;
    color: #D4AF37;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.grp-card-title svg { flex-shrink: 0; }
.grp-card-title.white { color: #e0e0e0; }

/* Collapsible form */
.grp-add-toggle {
    display: flex;
    align-items: center;
    justify-content: space-between;
    cursor: pointer;
    user-select: none;
}
.grp-add-toggle .grp-chevron {
    transition: transform .2s;
    color: #555;
}
.grp-add-toggle.open .grp-chevron { transform: rotate(180deg); }
.grp-add-body {
    max-height: 0;
    overflow: hidden;
    transition: max-height .3s ease, opacity .2s;
    opacity: 0;
}
.grp-add-body.open {
    max-height: 500px;
    opacity: 1;
    margin-top: 18px;
}

/* ---- Form ---- */
.grp-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    margin-bottom: 16px;
}
.grp-field {
    display: flex;
    flex-direction: column;
    gap: 5px;
}
.grp-field-full { grid-column: 1 / -1; }
.grp-field label {
    font-size: 10px;
    font-weight: 600;
    color: #555;
    text-transform: uppercase;
    letter-spacing: .7px;
}
.grp-field input,
.grp-field textarea,
.grp-field select {
    width: 100%;
    box-sizing: border-box;
    background: #0a0a0a;
    border: 1px solid #222;
    color: #ddd;
    padding: 10px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-family: inherit;
    transition: border-color .15s;
    resize: vertical;
}
.grp-field input:focus,
.grp-field textarea:focus,
.grp-field select:focus {
    border-color: #D4AF37;
    outline: none;
    box-shadow: 0 0 0 2px rgba(212,175,55,.1);
}
.grp-field input::placeholder,
.grp-field textarea::placeholder { color: #444; }
.grp-field input[type="color"] {
    height: 42px;
    cursor: pointer;
    padding: 4px 6px;
    border-radius: 10px;
}
.grp-field select {
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='%23555' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 28px;
}

/* Actions */
.grp-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}
.grp-btn-primary {
    height: 38px;
    padding: 0 22px;
    background: #D4AF37;
    color: #000;
    border: none;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all .15s;
}
.grp-btn-primary:hover { filter: brightness(1.12); box-shadow: 0 2px 12px rgba(212,175,55,.25); }
.grp-status { font-size: 12px; color: #666; }
.grp-status.is-error { color: #f87171; }
.grp-status.is-ok { color: #34d399; }

/* ---- Group list ---- */
.grp-list { display: flex; flex-direction: column; gap: 10px; }
.grp-empty { color: #555; text-align: center; padding: 30px 0; font-size: 13px; }

/* ---- Group row ---- */
.grp-row {
    background: #0c0c0c;
    border: 1px solid #1a1a1a;
    border-radius: 12px;
    overflow: hidden;
    transition: all .15s;
}
.grp-row:hover { border-color: #282828; background: #0e0e0e; }

.grp-row-main {
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    cursor: pointer;
    user-select: none;
}
.grp-color-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,.06);
    flex-shrink: 0;
    display: grid;
    place-items: center;
    position: relative;
}
.grp-color-icon svg { opacity: .85; }
.grp-row-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
    flex: 1;
    min-width: 0;
}
.grp-name {
    font-weight: 700;
    color: #f0f0f0;
    font-size: 14px;
    letter-spacing: -.1px;
}
.grp-type {
    font-size: 11px;
    color: #666;
}
.grp-row-badges {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}
.grp-pill {
    font-size: 10px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 12px;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.grp-pill-cap { background: rgba(255,255,255,.05); color: #888; }
.grp-pill-coach { background: rgba(59,130,246,.08); color: #60a5fa; }
.grp-pill-member { background: rgba(16,185,129,.08); color: #34d399; }
.grp-row-chevron {
    color: #444;
    transition: transform .2s;
    flex-shrink: 0;
}
.grp-row.expanded .grp-row-chevron { transform: rotate(180deg); }

/* Expanded panel */
.grp-row-detail {
    max-height: 0;
    overflow: hidden;
    transition: max-height .3s ease;
}
.grp-row.expanded .grp-row-detail {
    max-height: 600px;
}
.grp-detail-inner {
    padding: 0 20px 18px;
    border-top: 1px solid #1a1a1a;
}
.grp-description {
    color: #777;
    font-size: 12px;
    margin: 14px 0 12px;
    line-height: 1.5;
    padding: 0;
}
.grp-detail-section {
    margin-bottom: 12px;
}
.grp-detail-label {
    font-size: 10px;
    font-weight: 600;
    color: #555;
    text-transform: uppercase;
    letter-spacing: .7px;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.grp-detail-label svg { flex-shrink: 0; }
.grp-people-list {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}
.grp-people-empty {
    font-size: 12px;
    color: #444;
    font-style: italic;
}

/* Action buttons */
.grp-row-actions {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    padding-top: 10px;
    border-top: 1px solid #151515;
}
.grp-btn {
    height: 28px;
    padding: 0 12px;
    font-size: 11px;
    font-weight: 600;
    border-radius: 7px;
    cursor: pointer;
    border: 1px solid transparent;
    transition: all .12s;
    font-family: inherit;
    background: transparent;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    white-space: nowrap;
}
.grp-btn-edit { border-color: #2a2a2a; color: #aaa; }
.grp-btn-edit:hover { border-color: #D4AF37; color: #D4AF37; background: rgba(212,175,55,.06); }
.grp-btn-coach { border-color: rgba(59,130,246,.25); color: #60a5fa; }
.grp-btn-coach:hover { background: rgba(59,130,246,.1); border-color: #3b82f6; }
.grp-btn-member { border-color: rgba(16,185,129,.25); color: #34d399; }
.grp-btn-member:hover { background: rgba(16,185,129,.1); border-color: #10b981; }
.grp-btn-delete { border-color: rgba(239,68,68,.2); color: #ef4444; }
.grp-btn-delete:hover { background: rgba(239,68,68,.08); border-color: rgba(239,68,68,.4); }
.grp-btn-cancel { border-color: #2a2a2a; color: #777; }
.grp-btn-cancel:hover { border-color: #444; color: #ccc; }

/* Badge (coach/member removal) */
.grp-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: rgba(255,255,255,.04);
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 11px;
    color: #ccc;
    border: none;
    cursor: pointer;
    transition: all .12s;
}
.grp-badge:hover { background: rgba(239,68,68,.15); color: #f87171; }
.grp-badge-coach {
    background: rgba(59,130,246,.06);
    border: 1px solid rgba(59,130,246,.12);
    color: #93bbfc;
}
.grp-badge-coach:hover { background: rgba(239,68,68,.12); border-color: rgba(239,68,68,.2); color: #f87171; }
.grp-badge-member {
    background: rgba(16,185,129,.06);
    border: 1px solid rgba(16,185,129,.12);
    color: #6ee7b7;
}
.grp-badge-member:hover { background: rgba(239,68,68,.12); border-color: rgba(239,68,68,.2); color: #f87171; }

/* Edit form inline */
.grp-edit-form {
    background: #111;
    border: 1px solid rgba(212,175,55,.15);
    border-radius: 10px;
    padding: 18px;
    margin-top: 14px;
}
.grp-edit-title {
    font-size: 12px;
    font-weight: 700;
    color: #D4AF37;
    margin-bottom: 14px;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.grp-edit-actions { display: flex; gap: 8px; margin-top: 4px; }

/* Inline add (coach/member) */
.grp-inline-add {
    background: #111;
    border: 1px solid #1e1e1e;
    border-radius: 10px;
    padding: 14px;
    margin-top: 10px;
}
.grp-inline-add label {
    display: block;
    margin-bottom: 6px;
    color: #666;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.grp-inline-row { display: flex; gap: 8px; align-items: flex-start; }
.grp-inline-row > div { flex: 1; position: relative; }
.grp-inline-search {
    width: 100%;
    background: #0a0a0a;
    border: 1px solid #222;
    color: #ddd;
    padding: 9px 12px;
    border-radius: 8px;
    font-size: 13px;
    box-sizing: border-box;
    font-family: inherit;
}
.grp-inline-search:focus { border-color: #D4AF37; outline: none; box-shadow: 0 0 0 2px rgba(212,175,55,.1); }
.grp-search-results {
    display: none;
    position: absolute;
    top: 100%;
    left: 0; right: 0;
    background: #111;
    border: 1px solid #222;
    border-top: none;
    border-radius: 0 0 8px 8px;
    max-height: 200px;
    overflow-y: auto;
    z-index: 100;
}
.grp-search-item {
    padding: 8px 12px;
    cursor: pointer;
    color: #ccc;
    border-bottom: 1px solid #1a1a1a;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: background .1s;
    font-size: 12px;
}
.grp-search-item:hover { background: rgba(212,175,55,.05); }
.grp-search-item:last-child { border-bottom: none; }
.grp-search-item input[type="checkbox"] { accent-color: #D4AF37; cursor: pointer; }
.grp-selected-users { margin-top: 8px; display: flex; flex-wrap: wrap; gap: 6px; }
.grp-selected-tag {
    background: rgba(255,255,255,.04);
    padding: 4px 10px;
    border-radius: 16px;
    color: #ccc;
    font-size: 11px;
    display: flex;
    align-items: center;
    gap: 4px;
    border: 1px solid #1e1e1e;
}
.grp-selected-tag button { background: none; border: none; color: #D4AF37; cursor: pointer; font-size: 14px; line-height: 1; padding: 0; }

/* ---- Mobile ---- */
@media (max-width: 640px) {
    .grp-stats-bar { grid-template-columns: 1fr; gap: 8px; }
    .grp-stat { padding: 12px 14px; border-radius: 10px; }
    .grp-stat-val { font-size: 17px; }
    .grp-toolbar { padding: 10px 14px; border-radius: 12px; }
    .grp-card { padding: 16px; border-radius: 12px; }
    .grp-form-grid { grid-template-columns: 1fr; }
    .grp-row-main { padding: 12px 14px; gap: 10px; }
    .grp-color-icon { width: 36px; height: 36px; border-radius: 8px; }
    .grp-name { font-size: 13px; }
    .grp-row-badges { flex-wrap: wrap; }
    .grp-detail-inner { padding: 0 14px 14px; }
    .grp-nav a { padding: 10px 14px; font-size: 12px; }
    .grp-row-actions { gap: 4px; }
    .grp-btn { font-size: 10px; padding: 0 8px; height: 26px; }
    .grp-filter-select { min-width: 0; flex: 1; }
}
</style>
@endpush

@section('content')
<div class="grp-wrap">
    {{-- Navigation --}}
    <div class="grp-nav">
        <a href="{{ url('/class-types') }}">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            Typy zajęć
        </a>
        <a href="{{ url('/groups') }}" class="active">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Zarządzanie grupami
        </a>
    </div>

    {{-- Stats bar --}}
    <div class="grp-stats-bar">
        <div class="grp-stat">
            <div class="grp-stat-icon gold">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div>
                <div class="grp-stat-val" id="grp-stat-total">—</div>
                <div class="grp-stat-label">Grup łącznie</div>
            </div>
        </div>
        <div class="grp-stat">
            <div class="grp-stat-icon blue">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div>
                <div class="grp-stat-val" id="grp-stat-coaches">—</div>
                <div class="grp-stat-label">Trenerów</div>
            </div>
        </div>
        <div class="grp-stat">
            <div class="grp-stat-icon green">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
            </div>
            <div>
                <div class="grp-stat-val" id="grp-stat-members">—</div>
                <div class="grp-stat-label">Zawodników</div>
            </div>
        </div>
    </div>

    {{-- Search & filter toolbar --}}
    <div class="grp-toolbar">
        <div class="grp-search-wrap">
            <div class="grp-search-icon">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </div>
            <input type="text" class="grp-search-input" id="grp-search" placeholder="Szukaj grupy po nazwie, typie lub trenerze...">
        </div>
        <select class="grp-filter-select" id="grp-filter-type">
            <option value="">Wszystkie typy</option>
        </select>
    </div>

    {{-- Add form (collapsible) --}}
    <div class="grp-card">
        <div class="grp-add-toggle" id="grp-add-toggle">
            <div class="grp-card-title" style="margin-bottom:0">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Dodaj nową grupę
            </div>
            <svg class="grp-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
        </div>
        <div class="grp-add-body" id="grp-add-body">
            <form id="msc-ct-new" class="grp-form" autocomplete="off">
                <div class="grp-form-grid">
                    <div class="grp-field">
                        <label for="ct-type">Typ zajęć</label>
                        <select id="ct-type" name="class_type_id" required>
                            <option value="">— Wybierz typ zajęć —</option>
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
                    <button type="submit" class="grp-btn-primary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Dodaj grupę
                    </button>
                    <span id="msc-ct-new-status" class="grp-status" aria-live="polite"></span>
                </div>
            </form>
        </div>
    </div>

    {{-- Group list --}}
    <div class="grp-card">
        <div class="grp-card-title white">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Istniejące grupy
            <span style="font-size:11px;font-weight:600;color:#888;background:rgba(255,255,255,.05);padding:2px 10px;border-radius:12px" id="grp-count"></span>
        </div>
        <div id="msc-ct-list" class="grp-list" aria-live="polite">
            <p class="grp-empty">Ładowanie...</p>
        </div>
    </div>
</div>

{{-- Row template --}}
<template id="msc-ct-row-tpl">
    <div class="grp-row">
        <div class="grp-row-main" data-act="toggle">
            <div class="grp-color-icon" data-color>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.7)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <div class="grp-row-info">
                <span class="grp-name" data-name></span>
                <span class="grp-type" data-type></span>
            </div>
            <div class="grp-row-badges">
                <span class="grp-pill grp-pill-cap" data-capacity></span>
                <span class="grp-pill grp-pill-coach" data-coach-count title="Trenerzy">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <span>0</span>
                </span>
                <span class="grp-pill grp-pill-member" data-member-count title="Zawodnicy">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                    <span>0</span>
                </span>
            </div>
            <svg class="grp-row-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
        </div>
        <div class="grp-row-detail">
            <div class="grp-detail-inner">
                <div class="grp-description" data-description></div>
                <div class="grp-detail-section">
                    <div class="grp-detail-label">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Trenerzy
                    </div>
                    <div class="grp-people-list" data-coaches><span class="grp-people-empty">Ładowanie...</span></div>
                </div>
                <div class="grp-detail-section">
                    <div class="grp-detail-label">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2" stroke-linecap="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                        Zawodnicy
                    </div>
                    <div class="grp-people-list" data-members><span class="grp-people-empty">Ładowanie...</span></div>
                </div>
                <div class="grp-row-actions">
                    <button type="button" class="grp-btn grp-btn-edit" data-act="edit">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edytuj
                    </button>
                    <button type="button" class="grp-btn grp-btn-coach" data-act="add-coach">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Trener
                    </button>
                    <button type="button" class="grp-btn grp-btn-member" data-act="add-member">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Zawodnik
                    </button>
                    <button type="button" class="grp-btn grp-btn-delete" data-act="delete">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        Usuń
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

{{-- Edit template --}}
<template id="msc-ct-edit-tpl">
    <div class="grp-edit-form">
        <div class="grp-edit-title">Edytuj grupę</div>
        <div class="grp-form-grid">
            <div class="grp-field">
                <label>Typ zajęć</label>
                <select name="class_type_id" required>
                    <option value="">— Wybierz typ —</option>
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
<script>
(function(){
  // -- Collapsible "Add" form --
  const toggle = document.getElementById('grp-add-toggle');
  const addBody = document.getElementById('grp-add-body');
  if(toggle && addBody){
    toggle.addEventListener('click', () => {
      toggle.classList.toggle('open');
      addBody.classList.toggle('open');
    });
  }

  // -- Search & Filter --
  const searchInput = document.getElementById('grp-search');
  const filterSelect = document.getElementById('grp-filter-type');
  let allGroupsData = [];

  function applyFilters(){
    const q = (searchInput?.value || '').trim().toLowerCase();
    const typeFilter = filterSelect?.value || '';
    const rows = document.querySelectorAll('#msc-ct-list .grp-row');
    let visible = 0;
    rows.forEach(row => {
      const name = (row.dataset.name || '').toLowerCase();
      const typeName = (row.dataset.typeName || '').toLowerCase();
      const coaches = (row.dataset.coachNames || '').toLowerCase();
      const typeId = row.dataset.classTypeId || '';
      const matchQ = !q || name.includes(q) || typeName.includes(q) || coaches.includes(q);
      const matchType = !typeFilter || typeId === typeFilter;
      row.style.display = (matchQ && matchType) ? '' : 'none';
      if(matchQ && matchType) visible++;
    });
    const countEl = document.getElementById('grp-count');
    if(countEl) countEl.textContent = visible;
  }

  if(searchInput) searchInput.addEventListener('input', applyFilters);
  if(filterSelect) filterSelect.addEventListener('change', applyFilters);
})();
</script>
<script src="{{ asset('assets/groups.js') }}"></script>
@endsection
