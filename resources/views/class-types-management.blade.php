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
    <div class="msc-card">
        <h3 class="msc-section-title">Dodaj nowy typ zajęć</h3>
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
        <h3 class="msc-section-title">Typy zajęć</h3>
        <div id="msc-type-list" aria-live="polite">
            <p class="msc-text-muted">Ładowanie...</p>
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
        <h4 class="msc-section-title" style="font-size: 0.95rem;">Edytuj typ zajęć</h4>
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
            list.innerHTML = '<p class="msc-text-muted">Brak typów zajęć. Dodaj pierwszy powyżej.</p>';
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
        list.innerHTML = '<p class="msc-text-error">Błąd: ' + err.message + '</p>';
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
