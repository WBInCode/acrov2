@extends('layouts.app')
@section('header', 'Zarządzanie typami zajęć')
@section('breadcrumb-parent', 'Zarządzanie')
@section('breadcrumb-parent-url', '/dashboard')

@push('styles')
<style>
/* ================================================
   Class Types — Design System
   ================================================ */
.ct-wrap {
    max-width: 860px;
    margin: 0 auto;
}

/* ---- Nav tabs ---- */
.ct-nav {
    display: flex;
    gap: 0;
    border-bottom: 1px solid var(--border);
    margin-bottom: 24px;
}
.ct-nav-tab {
    padding: 12px 20px;
    font-size: 13px;
    font-weight: 500;
    color: var(--text-secondary);
    text-decoration: none;
    border-bottom: 2px solid transparent;
    transition: all var(--ease);
    white-space: nowrap;
}
.ct-nav-tab:hover { color: var(--text); background: rgba(255,255,255,.02); }
.ct-nav-tab.active { color: var(--accent); border-bottom-color: var(--accent); font-weight: 600; }

/* ---- Form card ---- */
.ct-form-card {
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 24px;
    margin-bottom: 24px;
}
.ct-form-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--accent);
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.ct-form-title svg { flex-shrink: 0; }
.ct-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    margin-bottom: 16px;
}
.ct-field {
    display: flex;
    flex-direction: column;
    gap: 5px;
}
.ct-field.full { grid-column: 1 / -1; }
.ct-field label {
    font-size: 10px;
    font-weight: 600;
    color: var(--text-tertiary);
    text-transform: uppercase;
    letter-spacing: .7px;
}
.ct-field input,
.ct-field textarea {
    background: var(--bg);
    border: 1px solid var(--border);
    color: var(--text);
    padding: 10px 14px;
    border-radius: var(--r-sm);
    font-size: 13px;
    font-family: inherit;
    transition: border-color var(--ease);
    resize: vertical;
}
.ct-field input:focus,
.ct-field textarea:focus {
    border-color: var(--accent);
    outline: none;
    box-shadow: 0 0 0 2px var(--accent-muted);
}
.ct-field input::placeholder,
.ct-field textarea::placeholder { color: var(--text-tertiary); }
.ct-form-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}
.ct-btn-add {
    height: 38px;
    padding: 0 22px;
    background: var(--accent);
    color: #000;
    border: none;
    border-radius: var(--r-sm);
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all var(--ease);
}
.ct-btn-add:hover { filter: brightness(1.12); box-shadow: 0 2px 12px var(--accent-glow); }
.ct-form-status {
    font-size: 12px;
    color: var(--text-tertiary);
}
.ct-form-status.is-error { color: var(--red); }
.ct-form-status.is-ok { color: var(--green); }

/* ---- List section ---- */
.ct-list-card {
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 24px;
}
.ct-list-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.ct-list-title .ct-count {
    font-size: 11px;
    font-weight: 600;
    color: var(--text-secondary);
    background: rgba(255,255,255,.05);
    padding: 2px 10px;
    border-radius: var(--r-pill);
}

/* ---- Type cards ---- */
.ct-type-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.ct-type-card {
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    padding: 16px 20px;
    transition: all var(--ease);
    display: flex;
    align-items: flex-start;
    gap: 14px;
}
.ct-type-card:hover { border-color: var(--border-hover); background: var(--bg-surface); }
.ct-type-icon {
    width: 40px;
    height: 40px;
    border-radius: var(--r-sm);
    background: var(--accent-muted);
    display: grid;
    place-items: center;
    flex-shrink: 0;
    color: var(--accent);
}
.ct-type-body { flex: 1; min-width: 0; }
.ct-type-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 4px;
}
.ct-type-name {
    font-size: 14px;
    font-weight: 700;
    color: var(--text);
    letter-spacing: -.1px;
}
.ct-type-badge {
    font-size: 10px;
    font-weight: 600;
    color: var(--text-tertiary);
    background: rgba(255,255,255,.04);
    padding: 3px 10px;
    border-radius: var(--r-pill);
    white-space: nowrap;
    flex-shrink: 0;
}
.ct-type-desc {
    font-size: 12px;
    color: var(--text-secondary);
    line-height: 1.5;
    margin-bottom: 10px;
}
.ct-type-actions {
    display: flex;
    gap: 6px;
}
.ct-btn-edit {
    height: 28px;
    padding: 0 12px;
    background: transparent;
    border: 1px solid var(--border-hover);
    border-radius: var(--r-xs);
    color: var(--text-secondary);
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: all var(--ease);
}
.ct-btn-edit:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-muted); }
.ct-btn-delete {
    height: 28px;
    padding: 0 12px;
    background: transparent;
    border: 1px solid var(--red-muted);
    border-radius: var(--r-xs);
    color: var(--red);
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: all var(--ease);
}
.ct-btn-delete:hover { background: var(--red-muted); border-color: var(--red); }

/* ---- Edit form inline ---- */
.ct-edit-form {
    background: var(--bg-surface);
    border: 1px solid var(--accent-muted);
    border-radius: var(--r-sm);
    padding: 16px;
    margin-top: 12px;
}
.ct-edit-title {
    font-size: 12px;
    font-weight: 700;
    color: var(--accent);
    margin-bottom: 12px;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.ct-edit-grid {
    display: grid;
    gap: 10px;
    margin-bottom: 12px;
}
.ct-edit-actions {
    display: flex;
    gap: 8px;
}
.ct-btn-save {
    height: 32px;
    padding: 0 16px;
    background: var(--accent);
    color: #000;
    border: none;
    border-radius: var(--r-sm);
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    transition: all var(--ease);
}
.ct-btn-save:hover { filter: brightness(1.1); }
.ct-btn-cancel {
    height: 32px;
    padding: 0 16px;
    background: transparent;
    border: 1px solid var(--border-hover);
    border-radius: var(--r-sm);
    color: var(--text-secondary);
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    font-family: inherit;
    transition: all var(--ease);
}
.ct-btn-cancel:hover { border-color: var(--text-tertiary); color: var(--text); }

/* Empty / loading */
.ct-empty { font-size: 13px; color: var(--text-tertiary); text-align: center; padding: 30px 0; }

/* ---- Mobile ---- */
@media (max-width: 640px) {
    .ct-form-card, .ct-list-card { padding: 16px; border-radius: var(--r-md); }
    .ct-form-grid { grid-template-columns: 1fr; }
    .ct-type-card { padding: 14px 16px; gap: 10px; }
    .ct-type-icon { width: 34px; height: 34px; border-radius: 8px; }
    .ct-type-icon svg { width: 16px; height: 16px; }
    .ct-type-name { font-size: 13px; }
    .ct-type-desc { font-size: 11px; }
    .ct-type-top { flex-wrap: wrap; }
    .ct-nav-tab { padding: 10px 14px; font-size: 12px; }
}
</style>
@endpush

@section('content')
<div class="ct-wrap">

    {{-- Navigation --}}
    <div class="ct-nav">
        <a href="{{ url('/class-types') }}" class="ct-nav-tab active">Typy zajęć</a>
        <a href="{{ url('/groups') }}" class="ct-nav-tab">Zarządzanie grupami →</a>
    </div>

    {{-- Add new form --}}
    <div class="ct-form-card">
        <div class="ct-form-title">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Dodaj nowy typ zajęć
        </div>
        <form id="msc-type-new" autocomplete="off">
            <div class="ct-form-grid">
                <div class="ct-field">
                    <label for="type-name">Nazwa typu</label>
                    <input type="text" id="type-name" name="name" placeholder="np. Akrobatyka" required maxlength="160">
                </div>
                <div class="ct-field full">
                    <label for="type-description">Opis</label>
                    <textarea id="type-description" name="description" placeholder="Krótki opis typu zajęć..." maxlength="1000" rows="2"></textarea>
                </div>
            </div>
            <div class="ct-form-actions">
                <button type="submit" class="ct-btn-add">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Dodaj typ
                </button>
                <span id="msc-type-new-status" class="ct-form-status" aria-live="polite"></span>
            </div>
        </form>
    </div>

    {{-- Types list --}}
    <div class="ct-list-card">
        <div class="ct-list-title">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            Typy zajęć
            <span class="ct-count" id="ct-count"></span>
        </div>
        <div id="msc-type-list" class="ct-type-list" aria-live="polite">
            <p class="ct-empty">Ładowanie...</p>
        </div>
    </div>
</div>

{{-- Card template --}}
<template id="msc-type-card-tpl">
    <div class="ct-type-card">
        <div class="ct-type-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
        </div>
        <div class="ct-type-body">
            <div class="ct-type-top">
                <span class="ct-type-name"></span>
                <span class="ct-type-badge"></span>
            </div>
            <div class="ct-type-desc"></div>
            <div class="ct-type-actions">
                <button type="button" class="ct-btn-edit" data-act="edit">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edytuj
                </button>
                <button type="button" class="ct-btn-delete" data-act="delete">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                    Usuń
                </button>
            </div>
        </div>
    </div>
</template>

{{-- Edit template --}}
<template id="msc-type-edit-tpl">
    <div class="ct-edit-form">
        <div class="ct-edit-title">Edytuj typ zajęć</div>
        <div class="ct-edit-grid">
            <div class="ct-field">
                <label>Nazwa</label>
                <input type="text" name="name" maxlength="160">
            </div>
            <div class="ct-field">
                <label>Opis</label>
                <textarea name="description" maxlength="1000" rows="2"></textarea>
            </div>
        </div>
        <div class="ct-edit-actions">
            <button type="button" class="ct-btn-save" data-act="save-edit">Zapisz</button>
            <button type="button" class="ct-btn-cancel" data-act="cancel-edit">Anuluj</button>
        </div>
    </div>
</template>



<script>
const ROOT = '/api/';
const NONCE = document.querySelector('meta[name="csrf-token"]')?.content || '';
const CAN_DELETE = {{ auth()->user()->isModerator() ? 'true' : 'false' }};

async function loadTypes() {
    const list = document.getElementById('msc-type-list');
    const countEl = document.getElementById('ct-count');
    if (!list) return;

    try {
        const res = await fetch(ROOT + 'class-types');
        if (!res.ok) throw new Error('HTTP ' + res.status);

        const types = await res.json();
        if (countEl) countEl.textContent = types.length;

        if (types.length === 0) {
            list.innerHTML = '<p class="ct-empty">Brak typów zajęć. Dodaj pierwszy powyżej.</p>';
            return;
        }

        list.innerHTML = '';
        const tpl = document.getElementById('msc-type-card-tpl');

        types.forEach(type => {
            const clone = tpl.content.cloneNode(true);
            const card = clone.querySelector('.ct-type-card');

            card.querySelector('.ct-type-name').textContent = type.name;
            card.querySelector('.ct-type-desc').textContent = type.description || 'Brak opisu';
            card.querySelector('.ct-type-badge').textContent = (type.groups_count || 0) + ' grup';

            card.querySelector('[data-act="edit"]').addEventListener('click', () => editType(card, type));
            const delBtn = card.querySelector('[data-act="delete"]');
            if (CAN_DELETE) {
                delBtn.addEventListener('click', () => deleteType(type.id));
            } else {
                delBtn.remove();
            }

            list.appendChild(clone);
        });
    } catch (err) {
        list.innerHTML = '<p class="ct-empty" style="color:#f87171">Błąd: ' + err.message + '</p>';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('msc-type-new');
    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const status = document.getElementById('msc-type-new-status');

            const data = {
                name: form.querySelector('[name="name"]').value,
                description: form.querySelector('[name="description"]').value
            };

            try {
                const res = await fetch(ROOT + 'class-types', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': NONCE },
                    body: JSON.stringify(data)
                });

                if (!res.ok) {
                    const err = await res.json();
                    throw new Error(err.message || 'HTTP ' + res.status);
                }

                status.textContent = 'Dodano typ zajęć';
                status.className = 'ct-form-status is-ok';
                form.reset();
                loadTypes();
                setTimeout(() => { status.textContent = ''; status.className = 'ct-form-status'; }, 3000);
            } catch (err) {
                status.textContent = err.message;
                status.className = 'ct-form-status is-error';
            }
        });
    }
});

function editType(card, type) {
    const existing = card.querySelector('.ct-edit-form');
    if (existing) { existing.remove(); return; }

    const tpl = document.getElementById('msc-type-edit-tpl');
    const clone = tpl.content.cloneNode(true);
    const form = clone.querySelector('.ct-edit-form');

    form.querySelector('[name="name"]').value = type.name;
    form.querySelector('[name="description"]').value = type.description || '';

    form.querySelector('[data-act="save-edit"]').addEventListener('click', async () => {
        const data = {
            name: form.querySelector('[name="name"]').value,
            description: form.querySelector('[name="description"]').value
        };
        try {
            const res = await fetch(ROOT + 'class-types/' + type.id, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': NONCE },
                body: JSON.stringify(data)
            });
            if (!res.ok) {
                const err = await res.json();
                throw new Error(err.message || 'HTTP ' + res.status);
            }
            loadTypes();
        } catch (err) {
            alert('Błąd: ' + err.message);
        }
    });

    form.querySelector('[data-act="cancel-edit"]').addEventListener('click', () => form.remove());
    var body = card.querySelector('.ct-type-body');
    if (body) body.appendChild(form); else card.appendChild(form);
}

async function deleteType(id) {
    if (!confirm('Czy na pewno usunąć ten typ zajęć? Wszystkie grupy tego typu również zostaną usunięte.')) return;
    try {
        const res = await fetch(ROOT + 'class-types/' + id, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': NONCE }
        });
        if (!res.ok) {
            const err = await res.json();
            throw new Error(err.message || 'HTTP ' + res.status);
        }
        loadTypes();
    } catch (err) {
        alert('Błąd: ' + err.message);
    }
}

loadTypes();
</script>
@endsection
