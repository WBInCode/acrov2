@extends('layouts.app')

@section('header', 'Moi zawodnicy')

@section('content')
<div class="children-page">
    <div class="children-header">
        <h2>Panel zawodników</h2>
        <button class="btn-accent" id="ch-add-btn">+ Dodaj zawodnika</button>
    </div>

    <div id="ch-form-wrap" class="ch-form hidden">
        <form id="ch-form" autocomplete="off">
            <input type="hidden" name="id" value="">
            <div class="ch-form-row">
                <div class="field">
                    <label>Imię</label>
                    <input type="text" name="first_name" required placeholder="Imię dziecka">
                </div>
                <div class="field">
                    <label>Nazwisko</label>
                    <input type="text" name="last_name" required placeholder="Nazwisko">
                </div>
                <div class="field">
                    <label>Data urodzenia</label>
                    <input type="date" name="birth_date">
                </div>
            </div>
            <div class="field">
                <label>Notatki (opcjonalnie)</label>
                <textarea name="notes" rows="2" placeholder="Alergie, uwagi zdrowotne..."></textarea>
            </div>
            <div class="ch-form-actions">
                <button type="submit" class="btn-accent" id="ch-save-btn">Zapisz</button>
                <button type="button" class="btn-secondary" id="ch-cancel-btn">Anuluj</button>
            </div>
        </form>
    </div>

    <div id="ch-list" class="ch-list">
        <div class="ch-loading">Ładowanie…</div>
    </div>
</div>

<style>
.children-page { max-width: 800px; margin: 0 auto; }
.children-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.children-header h2 { font-size: 18px; font-weight: 600; color: #fff; }
.btn-accent { padding: 8px 20px; border-radius: 8px; background: var(--accent, #D4AF37); color: #000; font-weight: 600; border: none; cursor: pointer; font-size: 13px; }
.btn-accent:hover { filter: brightness(1.1); }
.btn-secondary { padding: 8px 20px; border-radius: 8px; background: rgba(255,255,255,0.08); color: #fff; border: none; cursor: pointer; font-size: 13px; }
.ch-form { background: var(--surface-2, rgba(255,255,255,0.04)); border-radius: 12px; padding: 20px; margin-bottom: 20px; }
.ch-form-row { display: grid; grid-template-columns: 1fr 1fr 160px; gap: 12px; }
.ch-form .field { margin-bottom: 12px; }
.ch-form label { display: block; font-size: 12px; color: #aaa; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.3px; }
.ch-form input, .ch-form textarea { width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color: #fff; font-size: 14px; }
.ch-form textarea { resize: vertical; }
.ch-form-actions { display: flex; gap: 8px; }
.ch-list { display: flex; flex-direction: column; gap: 12px; }
.ch-card { background: var(--surface-2, rgba(255,255,255,0.04)); border-radius: 14px; padding: 20px; transition: background .2s; position: relative; }
.ch-card:hover { background: rgba(255,255,255,0.06); }
.ch-card-top { display: flex; justify-content: space-between; align-items: flex-start; }
.ch-avatar { width: 48px; height: 48px; border-radius: 50%; background: var(--accent, #D4AF37); display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: 700; color: #000; flex-shrink: 0; margin-right: 14px; }
.ch-info { flex: 1; }
.ch-name { font-size: 17px; font-weight: 600; color: #fff; }
.ch-meta { font-size: 12px; color: #888; margin-top: 2px; }
.ch-groups { margin-top: 10px; display: flex; flex-wrap: wrap; gap: 6px; }
.ch-group-pill { display: inline-block; padding: 4px 12px; border-radius: 10px; font-size: 12px; color: #fff; font-weight: 500; background: rgba(212,175,55,0.15); border-left: 3px solid var(--accent, #D4AF37); }
.ch-notes { font-size: 12px; color: #999; margin-top: 8px; font-style: italic; }
.ch-actions { display: flex; gap: 6px; flex-shrink: 0; }
.ch-btn { padding: 6px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); background: transparent; color: #ccc; cursor: pointer; font-size: 12px; }
.ch-btn:hover { background: rgba(255,255,255,0.08); color: #fff; }
.ch-btn.danger { color: #f87171; border-color: rgba(239,68,68,0.3); }
.ch-btn.danger:hover { background: rgba(239,68,68,0.15); }
.ch-loading { text-align: center; color: #888; padding: 40px; }
.ch-empty { text-align: center; color: #666; padding: 40px; }
.hidden { display: none !important; }

@media (max-width: 600px) {
    .ch-form-row { grid-template-columns: 1fr; }
    .ch-card-top { flex-direction: column; gap: 10px; }
}
</style>
@endsection

@push('scripts')
<script>
(function() {
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;
    const headers = { 'Accept': 'application/json', 'Content-Type': 'application/json' };
    if (CSRF) headers['X-CSRF-TOKEN'] = CSRF;

    const formWrap = document.getElementById('ch-form-wrap');
    const form = document.getElementById('ch-form');
    const addBtn = document.getElementById('ch-add-btn');
    const cancelBtn = document.getElementById('ch-cancel-btn');
    let editingId = null;

    addBtn.addEventListener('click', () => {
        editingId = null;
        form.reset();
        form.querySelector('[name=id]').value = '';
        formWrap.classList.remove('hidden');
    });

    cancelBtn.addEventListener('click', () => {
        formWrap.classList.add('hidden');
        form.reset();
        editingId = null;
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = Object.fromEntries(new FormData(form));
        const id = fd.id;
        delete fd.id;
        if (!fd.birth_date) delete fd.birth_date;

        const url = id ? `/api/children/${id}` : '/api/children';
        const method = id ? 'PUT' : 'POST';

        try {
            const res = await fetch(url, { method, headers, credentials: 'same-origin', body: JSON.stringify(fd) });
            const json = await res.json();
            if (!res.ok) throw new Error(json.message || 'Błąd');
            formWrap.classList.add('hidden');
            form.reset();
            editingId = null;
            loadChildren();
        } catch (e) { alert(e.message); }
    });

    async function loadChildren() {
        const list = document.getElementById('ch-list');
        try {
            const res = await fetch('/api/children', { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }, credentials: 'same-origin' });
            const children = await res.json();
            list.innerHTML = '';
            if (!children.length) {
                list.innerHTML = '<div class="ch-empty">Nie masz jeszcze dodanych zawodników.<br>Kliknij "+ Dodaj zawodnika" aby rozpocząć.</div>';
                return;
            }
            children.forEach(ch => {
                const initials = (ch.first_name?.[0] || '') + (ch.last_name?.[0] || '');
                const card = document.createElement('div');
                card.className = 'ch-card';
                card.innerHTML = `
                    <div class="ch-card-top">
                        <div style="display:flex;align-items:center">
                            <div class="ch-avatar">${initials}</div>
                            <div class="ch-info">
                                <div class="ch-name">${ch.first_name} ${ch.last_name}</div>
                                <div class="ch-meta">
                                    ${ch.birth_date ? 'Ur. ' + ch.birth_date : ''}
                                    ${ch.age !== null && ch.age !== undefined ? ' (' + ch.age + ' lat)' : ''}
                                </div>
                            </div>
                        </div>
                        <div class="ch-actions">
                            <button class="ch-btn" data-edit="${ch.id}">✏️ Edytuj</button>
                            <button class="ch-btn danger" data-del="${ch.id}">🗑</button>
                        </div>
                    </div>
                    ${ch.groups.length ? `<div class="ch-groups">${ch.groups.map(g =>
                        `<span class="ch-group-pill" style="border-left-color:${g.color || '#D4AF37'}">${g.class_type ? g.class_type + ' · ' : ''}${g.group_name}</span>`
                    ).join('')}</div>` : ''}
                    ${ch.notes ? `<div class="ch-notes">${ch.notes}</div>` : ''}
                `;

                card.querySelector('[data-edit]').addEventListener('click', () => {
                    editingId = ch.id;
                    form.querySelector('[name=id]').value = ch.id;
                    form.querySelector('[name=first_name]').value = ch.first_name;
                    form.querySelector('[name=last_name]').value = ch.last_name;
                    form.querySelector('[name=birth_date]').value = ch.birth_date || '';
                    form.querySelector('[name=notes]').value = ch.notes || '';
                    formWrap.classList.remove('hidden');
                });

                card.querySelector('[data-del]').addEventListener('click', async () => {
                    if (!confirm(`Usunąć profil ${ch.first_name} ${ch.last_name}?`)) return;
                    try {
                        await fetch(`/api/children/${ch.id}`, { method: 'DELETE', headers, credentials: 'same-origin' });
                        loadChildren();
                    } catch (e) { alert(e.message); }
                });

                list.appendChild(card);
            });
        } catch (e) {
            list.innerHTML = '<div class="ch-loading" style="color:#f87171">Błąd ładowania.</div>';
        }
    }

    loadChildren();
})();
</script>
@endpush
