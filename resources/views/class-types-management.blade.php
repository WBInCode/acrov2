@extends('layouts.app')
@section('header', 'Typy zajęć')

@section('content')
<div class="msc-page-content">
    <!-- Navigation to Groups -->
    <div style="margin-bottom: 20px;">
        <a href="{{ url('/groups') }}" class="msc-nav-link-primary" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none;">
            🏋️ <span>Zarządzaj grupami treningowymi</span>
        </a>
        <p style="margin: 8px 0 0; color: #888; font-size: 0.9rem;">Po utworzeniu typu zajęć, przejdź do zarządzania grupami, aby dodać konkretne grupy treningowe.</p>
    </div>
    <!-- Formularz dodawania typu zajęć -->
    <div class="msc-card" style="margin-bottom: 20px;">
        <h3 style="margin: 0 0 15px; font-size: 1rem; color: var(--msc-gold);">Dodaj nowy typ zajęć</h3>
        <form id="msc-type-new" autocomplete="off">
            <div class="msc-type-form-grid">
                <div class="msc-type-field msc-field-full">
                    <label for="type-name">Nazwa typu zajęć</label>
                    <input type="text" id="type-name" name="name" placeholder="np. Akrobatyka" required maxlength="160">
                </div>
                <div class="msc-type-field msc-field-full">
                    <label for="type-icon">Ikona (emoji lub tekst)</label>
                    <input type="text" id="type-icon" name="icon" placeholder="🤸 lub 🎭" maxlength="10">
                </div>
                <div class="msc-type-field msc-type-desc-field">
                    <label for="type-description">Opis (wyświetlany na stronie głównej)</label>
                    <textarea id="type-description" name="description" placeholder="Krótki opis typu zajęć..." maxlength="1000" rows="3"></textarea>
                </div>
            </div>
            <div class="msc-type-actions">
                <button type="submit" class="msc-btn-primary">Dodaj typ</button>
                <span id="msc-type-new-status" class="msc-status" aria-live="polite"></span>
            </div>
        </form>
    </div>

    <!-- Lista typów -->
    <div class="msc-card">
        <h3 style="margin: 0 0 15px; font-size: 1rem; color: var(--msc-gold);">Istniejące typy zajęć</h3>
        <div id="msc-type-list" aria-live="polite">
            <p style="color: #888;">Ładowanie...</p>
        </div>
    </div>
</div>

<!-- Template dla karty typu -->
<template id="msc-type-card-tpl">
    <div class="msc-type-card">
        <div class="msc-type-header">
            <span class="msc-type-icon" data-icon></span>
            <span class="msc-type-name" data-name></span>
            <span class="msc-type-groups-count" data-groups-count></span>
        </div>
        <div class="msc-type-description" data-description></div>
        <div class="msc-type-actions">
            <button type="button" class="msc-btn-small msc-btn-gold-outline" data-act="edit">✏️ Edytuj</button>
            <button type="button" class="msc-btn-small msc-btn-danger" data-act="delete">Usuń</button>
        </div>
    </div>
</template>

<!-- Template dla formularza edycji -->
<template id="msc-type-edit-tpl">
    <div class="msc-type-edit-form">
        <h4 style="margin: 0 0 15px; color: var(--msc-gold);">Edytuj typ zajęć</h4>
        <div class="msc-type-form-grid">
            <div class="msc-type-field">
                <label>Nazwa</label>
                <input type="text" name="name" maxlength="160" required>
            </div>
            <div class="msc-type-field">
                <label>Ikona</label>
                <input type="text" name="icon" maxlength="10">
            </div>
            <div class="msc-type-field msc-type-desc-field">
                <label>Opis</label>
                <textarea name="description" maxlength="1000" rows="3"></textarea>
            </div>
        </div>
        <div class="msc-type-edit-actions">
            <button type="button" class="msc-btn-gold" data-act="save-edit">Zapisz</button>
            <button type="button" class="msc-btn-outline" data-act="cancel-edit">Anuluj</button>
        </div>
    </div>
</template>

<style>
.msc-nav-link-primary {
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
.msc-nav-link-primary:hover {
    background: #e5a00d;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
}
.msc-nav-link-primary span {
    color: #000 !important;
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
.msc-type-form-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 15px;
    margin-bottom: 15px;
}
.msc-field-full { grid-column: 1 / -1; }
.msc-type-desc-field { grid-column: 1 / -1; }
.msc-type-field label { display: block; margin-bottom: 5px; font-size: 0.9rem; color: #aaa; }
.msc-type-field input,
.msc-type-field textarea {
    width: 100%;
    background: #1a1a1a;
    border: 1px solid #333;
    color: #fff;
    padding: 8px;
    border-radius: 4px;
    font-size: 0.95rem;
}
.msc-type-field input:focus,
.msc-type-field textarea:focus { border-color: var(--msc-gold); outline: none; }
.msc-type-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}
.msc-status { font-size: 0.9rem; color: #888; }

#msc-type-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 15px;
}
.msc-type-card {
    background: #1a1a1a;
    border: 1px solid #333;
    border-radius: 6px;
    padding: 15px;
}
.msc-type-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}
.msc-type-icon {
    font-size: 1.5rem;
}
.msc-type-name {
    font-weight: 600;
    color: var(--msc-gold);
    font-size: 1.1rem;
    flex: 1;
}
.msc-type-groups-count {
    background: #2a2a2a;
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 0.8rem;
    color: #888;
}
.msc-type-description {
    color: #aaa;
    font-size: 0.9rem;
    margin-bottom: 12px;
    line-height: 1.4;
    min-height: 40px;
}
.msc-type-actions {
    display: flex;
    gap: 8px;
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

.msc-type-edit-form {
    background: #2a2a2a;
    padding: 15px;
    border-radius: 6px;
    margin-top: 10px;
}
.msc-type-edit-actions {
    display: flex;
    gap: 10px;
}
.msc-type-edit-actions .msc-btn-gold,
.msc-type-edit-actions .msc-btn-outline {
    padding: 8px 16px;
    font-size: 0.9rem;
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
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
}
.msc-type-edit-actions .msc-btn-outline {
    background: transparent;
    border: 1px solid #555;
    color: #aaa;
}
.msc-type-edit-actions .msc-btn-outline:hover {
    background: #2a2a2a;
    border-color: #777;
}
</style>

<script>
const ROOT = '/api/';
const NONCE = document.querySelector('meta[name="csrf-token"]')?.content || '';

// Formularz dodawania nowego typu
document.getElementById('msc-type-new').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    const fd = new FormData(form);
    const data = Object.fromEntries(fd);
    const status = document.getElementById('msc-type-new-status');
    
    status.textContent = 'Zapisywanie...';
    try {
        const res = await fetch(ROOT + 'class-types', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': NONCE },
            body: JSON.stringify(data)
        });
        if (!res.ok) {
            const err = await res.json();
            throw new Error(err.message || 'Błąd HTTP ' + res.status);
        }
        status.textContent = '✓ Dodano!';
        form.reset();
        loadTypes();
        setTimeout(() => { status.textContent = ''; }, 2000);
    } catch (err) {
        status.textContent = err.message;
    }
});

// Ładowanie listy typów
async function loadTypes() {
    const list = document.getElementById('msc-type-list');
    try {
        const res = await fetch(ROOT + 'class-types', { headers: { 'X-CSRF-TOKEN': NONCE } });
        if (!res.ok) throw new Error('HTTP ' + res.status);
        const types = await res.json();
        
        if (!types || types.length === 0) {
            list.innerHTML = '<p style="color: #888;">Brak typów zajęć</p>';
            return;
        }
        
        const tpl = document.getElementById('msc-type-card-tpl');
        list.innerHTML = '';
        
        types.forEach(type => {
            const clone = tpl.content.cloneNode(true);
            const card = clone.querySelector('.msc-type-card');
            
            card.querySelector('[data-icon]').textContent = type.icon || '📋';
            card.querySelector('[data-name]').textContent = type.name;
            card.querySelector('[data-groups-count]').textContent = `${type.groups_count || 0} grup`;
            const desc = card.querySelector('[data-description]');
            desc.textContent = type.description || 'Brak opisu';
            if (!type.description) desc.style.fontStyle = 'italic';
            
            card.querySelector('[data-act="edit"]').addEventListener('click', () => editType(card, type));
            card.querySelector('[data-act="delete"]').addEventListener('click', () => deleteType(type.id));
            
            list.appendChild(clone);
        });
    } catch (err) {
        list.innerHTML = `<p style="color: #f87171;">Błąd: ${err.message}</p>`;
    }
}

// Edycja typu
function editType(card, type) {
    const existing = card.querySelector('.msc-type-edit-form');
    if (existing) { existing.remove(); return; }
    
    const tpl = document.getElementById('msc-type-edit-tpl');
    const clone = tpl.content.cloneNode(true);
    const form = clone.querySelector('.msc-type-edit-form');
    
    form.querySelector('[name="name"]').value = type.name;
    form.querySelector('[name="icon"]').value = type.icon || '';
    form.querySelector('[name="description"]').value = type.description || '';
    
    form.querySelector('[data-act="save-edit"]').addEventListener('click', async () => {
        const data = {
            name: form.querySelector('[name="name"]').value,
            icon: form.querySelector('[name="icon"]').value,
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
    
    form.querySelector('[data-act="cancel-edit"]').addEventListener('click', () => {
        form.remove();
    });
    
    card.appendChild(form);
}

// Usuwanie typu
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

// Załaduj typy przy starcie
loadTypes();
</script>
@endsection
