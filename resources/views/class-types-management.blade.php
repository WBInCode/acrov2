@extends('layouts.app')
@section('header', 'Zarządzanie typami zajęć')

@section('content')
<div class="msc-page-content">

<style>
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
const CAN_DELETE = {{ auth()->user()->isModerator() ? 'true' : 'false' }};

// Formularz dodawania nowego typu
document.getElementById('msc-type-new').addEventListener('submit', async (e) => {
    // ... code ...
});

// ... inside loadTypes ...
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
