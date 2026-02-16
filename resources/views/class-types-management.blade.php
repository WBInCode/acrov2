@extends('layouts.app')
@section('header', 'Zarządzanie typami zajęć')

@section('content')
<div class="msc-page-content">

    <!-- Nawigacja do grup -->
    <div class="msc-nav-bar">
        <a href="{{ url('/class-types') }}" class="msc-nav-tab active">Typy zajęć</a>
        <a href="{{ url('/groups') }}" class="msc-nav-tab">Zarządzanie grupami →</a>
    </div>

    <!-- Formularz dodawania nowego typu -->
    <div class="msc-card" style="margin-bottom: 20px;">
        <h3 style="margin: 0 0 15px; font-size: 1rem; color: var(--msc-gold);">Dodaj nowy typ zajęć</h3>
        <form id="msc-type-new" autocomplete="off">
            <div class="msc-type-form-grid">
                <div class="msc-type-field">
                    <label for="type-name">Nazwa typu</label>
                    <input type="text" id="type-name" name="name" placeholder="np. Akrobatyka" required maxlength="160">
                </div>
                <div class="msc-type-field msc-type-desc-field">
                    <label for="type-description">Opis</label>
                    <textarea id="type-description" name="description" placeholder="Krótki opis typu zajęć..." maxlength="1000" rows="2"></textarea>
                </div>
            </div>
            <div class="msc-type-form-actions">
                <button type="submit" class="msc-btn-gold">Dodaj typ</button>
                <span id="msc-type-new-status" class="msc-status" aria-live="polite"></span>
            </div>
        </form>
    </div>

    <!-- Lista typów zajęć -->
    <div class="msc-card">
        <h3 style="margin: 0 0 15px; font-size: 1rem; color: var(--msc-gold);">Typy zajęć</h3>
        <div id="msc-type-list" aria-live="polite">
            <p style="color: #888;">Ładowanie...</p>
        </div>
    </div>
</div>

<!-- Template dla karty typu zajęć -->
<template id="msc-type-card-tpl">
    <div class="msc-type-card">
        <div class="msc-type-header">
            <span class="msc-type-name"></span>
            <span class="msc-type-groups-count"></span>
        </div>
        <div class="msc-type-description"></div>
        <div class="msc-type-card-actions">
            <button type="button" class="msc-btn-small msc-btn-gold-outline" data-act="edit">✏️ Edytuj</button>
            <button type="button" class="msc-btn-small msc-btn-danger" data-act="delete">Usuń</button>
        </div>
    </div>
</template>

<!-- Template dla formularza edycji -->
<template id="msc-type-edit-tpl">
    <div class="msc-type-edit-form">
        <h4 style="margin: 0 0 12px; color: var(--msc-gold); font-size: 0.95rem;">Edytuj typ zajęć</h4>
        <div class="msc-type-edit-grid">
            <div class="msc-type-field">
                <label>Nazwa</label>
                <input type="text" name="name" maxlength="160">
            </div>
            <div class="msc-type-field">
                <label>Opis</label>
                <textarea name="description" maxlength="1000" rows="2"></textarea>
            </div>
        </div>
        <div class="msc-type-edit-actions">
            <button type="button" class="msc-btn-gold" data-act="save-edit">Zapisz</button>
            <button type="button" class="msc-btn-outline" data-act="cancel-edit">Anuluj</button>
        </div>
    </div>
</template>

<style>
/* Nawigacja */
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

/* Status */
.msc-status { font-size: 0.85rem; color: #888; }
.msc-status.msc-error { color: #ef4444; }

/* Formularz */
.msc-type-form-grid {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 15px;
}
.msc-type-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.msc-type-field label {
    font-size: 0.75rem;
    color: #aaa;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.msc-type-field input[type="text"],
.msc-type-field textarea {
    width: 100%;
    padding: 10px 12px;
    background: #111;
    border: 1px solid #333;
    border-radius: 8px;
    color: #fff;
    font-size: 0.9rem;
    font-family: inherit;
    box-sizing: border-box;
    resize: vertical;
}
.msc-type-field input:focus,
.msc-type-field textarea:focus {
    border-color: var(--msc-gold);
    outline: none;
}

/* Formularz akcje */
.msc-type-form-actions {
    display: flex;
    align-items: center;
    gap: 15px;
}

/* Przyciski */
.msc-btn-gold {
    background: var(--msc-gold);
    color: #000;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.msc-btn-gold:hover {
    background: #e5a00d;
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
}

/* Lista typów */
#msc-type-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.msc-type-card {
    background: #1a1a1a;
    border: 1px solid #333;
    border-radius: 10px;
    padding: 16px;
    overflow: hidden;
}
.msc-type-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
    flex-wrap: wrap;
}
.msc-type-name {
    font-weight: 600;
    color: var(--msc-gold);
    font-size: 1.05rem;
    flex: 1;
    min-width: 0;
    word-break: break-word;
}
.msc-type-groups-count {
    background: #2a2a2a;
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 0.8rem;
    color: #888;
    white-space: nowrap;
    flex-shrink: 0;
}
.msc-type-description {
    color: #aaa;
    font-size: 0.88rem;
    margin-bottom: 12px;
    line-height: 1.4;
}
.msc-type-card-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

/* Przyciski małe */
.msc-btn-small {
    padding: 6px 12px;
    font-size: 0.82rem;
    border-radius: 6px;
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
    background: transparent;
    border: 1px solid #b91c1c;
    color: #ef4444;
}
.msc-btn-danger:hover { background: #b91c1c; color: #fff; }

/* Formularz edycji - wewnątrz karty */
.msc-type-edit-form {
    background: #222;
    padding: 14px;
    border-radius: 8px;
    margin-top: 12px;
    border: 1px solid rgba(212, 175, 55, 0.2);
}
.msc-type-edit-grid {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 12px;
}
.msc-type-edit-form .msc-type-field input,
.msc-type-edit-form .msc-type-field textarea {
    width: 100%;
    box-sizing: border-box;
    max-width: 100%;
}
.msc-type-edit-actions {
    display: flex;
    gap: 10px;
}
.msc-type-edit-actions .msc-btn-gold,
.msc-type-edit-actions .msc-btn-outline {
    padding: 8px 16px;
    font-size: 0.85rem;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
    font-weight: 500;
}
.msc-type-edit-actions .msc-btn-gold {
    background: var(--msc-gold);
    color: #000;
    border: none;
}
.msc-type-edit-actions .msc-btn-gold:hover {
    background: #e5a00d;
}
.msc-type-edit-actions .msc-btn-outline {
    background: transparent;
    border: 1px solid #555;
    color: #aaa;
}
.msc-type-edit-actions .msc-btn-outline:hover {
    background: #2a2a2a;
}
</style>

<script>
const ROOT = '/api/';
const NONCE = document.querySelector('meta[name="csrf-token"]')?.content || '';
const CAN_DELETE = {{ auth()->user()->isModerator() ? 'true' : 'false' }};

async function loadTypes() {
    const list = document.getElementById('msc-type-list');
    if (!list) return;

    try {
        const res = await fetch(ROOT + 'class-types');
        if (!res.ok) throw new Error('HTTP ' + res.status);

        const types = await res.json();

        if (types.length === 0) {
            list.innerHTML = '<p style="color: #888;">Brak typów zajęć. Dodaj pierwszy powyżej.</p>';
            return;
        }

        list.innerHTML = '';
        const tpl = document.getElementById('msc-type-card-tpl');

        types.forEach(type => {
            const clone = tpl.content.cloneNode(true);
            const card = clone.querySelector('.msc-type-card');

            card.querySelector('.msc-type-name').textContent = type.name;
            card.querySelector('.msc-type-description').textContent = type.description || 'Brak opisu';
            card.querySelector('.msc-type-groups-count').textContent = (type.groups_count || 0) + ' grup';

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
        list.innerHTML = '<p style="color: #f87171;">Błąd: ' + err.message + '</p>';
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

                status.textContent = '✅ Dodano typ zajęć';
                status.classList.remove('msc-error');
                form.reset();
                loadTypes();
                setTimeout(() => { status.textContent = ''; }, 3000);
            } catch (err) {
                status.textContent = '❌ ' + err.message;
                status.classList.add('msc-error');
            }
        });
    }
});

function editType(card, type) {
    const existing = card.querySelector('.msc-type-edit-form');
    if (existing) { existing.remove(); return; }

    const tpl = document.getElementById('msc-type-edit-tpl');
    const clone = tpl.content.cloneNode(true);
    const form = clone.querySelector('.msc-type-edit-form');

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
    card.appendChild(form);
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
