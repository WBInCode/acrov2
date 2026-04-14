@extends('layouts.app')

@section('header', 'Formalności')

@section('content')
<div class="docs-page">

    {{-- Admin: document management --}}
    @if(auth()->user()->isAdmin())
    <div class="docs-admin-section">
        <div class="docs-admin-header">
            <h2>Zarządzanie dokumentami</h2>
            <button class="btn-accent" id="docs-add-btn">+ Nowy dokument</button>
        </div>

        <div id="docs-admin-form" class="docs-form hidden">
            <form id="docs-create-form" enctype="multipart/form-data">
                <div class="docs-form-row">
                    <div class="field">
                        <label>Nazwa dokumentu</label>
                        <input type="text" name="title" required placeholder="np. Deklaracja uczestnictwa">
                    </div>
                    <div class="field">
                        <label>Kategoria</label>
                        <select name="category">
                            <option value="declaration">Deklaracja</option>
                            <option value="form">Formularz</option>
                            <option value="info">Informacja</option>
                        </select>
                    </div>
                </div>
                <div class="field">
                    <label>Opis</label>
                    <textarea name="description" rows="2" placeholder="Krótki opis dokumentu..."></textarea>
                </div>
                <div class="field">
                    <label>Plik szablonu (opcjonalnie)</label>
                    <input type="file" name="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                </div>
                <div class="docs-form-actions">
                    <button type="submit" class="btn-accent">Zapisz</button>
                    <button type="button" class="btn-secondary" id="docs-cancel-btn">Anuluj</button>
                </div>
            </form>
        </div>

        <div id="docs-admin-list" class="docs-list"></div>
    </div>
    <hr class="docs-divider">
    @endif

    {{-- User view: documents to fill/download --}}
    <div class="docs-user-section">
        <div class="docs-filter">
            <button class="docs-tab active" data-cat="all">Wszystkie</button>
            <button class="docs-tab" data-cat="declaration">Deklaracje</button>
            <button class="docs-tab" data-cat="form">Formularze</button>
            <button class="docs-tab" data-cat="info">Informacje</button>
        </div>
        <div id="docs-user-list" class="docs-list"></div>
    </div>
</div>

<style>
.docs-page { max-width: 900px; margin: 0 auto; }
.docs-admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
.docs-admin-header h2 { font-size: 18px; font-weight: 600; color: var(--text-primary, #fff); }
.docs-form { background: var(--surface-2, rgba(255,255,255,0.04)); border-radius: 12px; padding: 20px; margin-bottom: 20px; }
.docs-form-row { display: grid; grid-template-columns: 1fr 200px; gap: 12px; }
.docs-form .field { margin-bottom: 12px; }
.docs-form label { display: block; font-size: 12px; color: var(--text-secondary, #aaa); margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.3px; }
.docs-form input, .docs-form select, .docs-form textarea { width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color: #fff; font-size: 14px; }
.docs-form textarea { resize: vertical; }
.docs-form-actions { display: flex; gap: 8px; }
.btn-accent { padding: 8px 20px; border-radius: 8px; background: var(--accent, #D4AF37); color: #000; font-weight: 600; border: none; cursor: pointer; font-size: 13px; }
.btn-accent:hover { filter: brightness(1.1); }
.btn-secondary { padding: 8px 20px; border-radius: 8px; background: rgba(255,255,255,0.08); color: #fff; border: none; cursor: pointer; font-size: 13px; }
.docs-divider { border: none; border-top: 1px solid rgba(255,255,255,0.06); margin: 24px 0; }
.docs-filter { display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap; }
.docs-tab { padding: 6px 16px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.1); background: transparent; color: #aaa; cursor: pointer; font-size: 13px; transition: all .2s; }
.docs-tab.active { background: var(--accent, #D4AF37); color: #000; border-color: var(--accent, #D4AF37); font-weight: 600; }
.docs-list { display: flex; flex-direction: column; gap: 10px; }
.doc-card { background: var(--surface-2, rgba(255,255,255,0.04)); border-radius: 12px; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; gap: 16px; transition: background .2s; }
.doc-card:hover { background: rgba(255,255,255,0.06); }
.doc-info { flex: 1; }
.doc-title { font-weight: 600; font-size: 15px; color: #fff; }
.doc-desc { font-size: 13px; color: #999; margin-top: 2px; }
.doc-meta { display: flex; gap: 8px; margin-top: 6px; }
.doc-badge { font-size: 11px; padding: 2px 8px; border-radius: 10px; }
.doc-badge.declaration { background: rgba(212,175,55,0.15); color: #D4AF37; }
.doc-badge.form { background: rgba(59,130,246,0.15); color: #60a5fa; }
.doc-badge.info { background: rgba(34,197,94,0.15); color: #4ade80; }
.doc-badge.pending { background: rgba(234,179,8,0.15); color: #facc15; }
.doc-badge.submitted { background: rgba(59,130,246,0.15); color: #60a5fa; }
.doc-badge.approved { background: rgba(34,197,94,0.15); color: #4ade80; }
.doc-badge.rejected { background: rgba(239,68,68,0.15); color: #f87171; }
.doc-actions { display: flex; gap: 6px; flex-shrink: 0; }
.doc-btn { padding: 6px 14px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); background: transparent; color: #ccc; cursor: pointer; font-size: 12px; transition: all .2s; white-space: nowrap; }
.doc-btn:hover { background: rgba(255,255,255,0.08); color: #fff; }
.doc-btn.primary { background: var(--accent, #D4AF37); color: #000; border-color: var(--accent, #D4AF37); font-weight: 600; }
.doc-btn.danger { color: #f87171; border-color: rgba(239,68,68,0.3); }
.doc-btn.danger:hover { background: rgba(239,68,68,0.15); }
.hidden { display: none !important; }
.doc-empty { text-align: center; color: #666; padding: 40px; }
.doc-upload-form { margin-top: 8px; }
.doc-upload-form input[type=file] { font-size: 12px; color: #aaa; }

/* Admin submission list inside card */
.doc-submissions { margin-top: 10px; padding-top: 10px; border-top: 1px solid rgba(255,255,255,0.06); }
.doc-sub-item { display: flex; justify-content: space-between; align-items: center; padding: 6px 0; font-size: 13px; color: #ccc; }
.doc-sub-item .name { font-weight: 500; }

@media (max-width: 600px) {
    .doc-card { flex-direction: column; align-items: flex-start; }
    .doc-actions { width: 100%; }
    .docs-form-row { grid-template-columns: 1fr; }
}
</style>
@endsection

@push('scripts')
<script>
(function() {
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content;
    const isAdmin = {{ auth()->user()->isAdmin() ? 'true' : 'false' }};
    const CAT_LABELS = { declaration: 'Deklaracja', form: 'Formularz', info: 'Informacja' };
    const STATUS_LABELS = { pending: 'Oczekuje', submitted: 'Przesłano', approved: 'Zaakceptowano', rejected: 'Odrzucono' };
    let currentCat = 'all';

    function h(tag, attrs, ...ch) {
        const el = document.createElement(tag);
        if (attrs) Object.entries(attrs).forEach(([k,v]) => {
            if (k.startsWith('on')) el.addEventListener(k.slice(2), v);
            else if (k === 'className') el.className = v;
            else if (k === 'innerHTML') el.innerHTML = v;
            else el.setAttribute(k, v);
        });
        ch.flat().forEach(c => c && el.append(typeof c === 'string' ? document.createTextNode(c) : c));
        return el;
    }

    async function api(url, opts = {}) {
        const headers = { 'Accept': 'application/json' };
        if (CSRF) headers['X-CSRF-TOKEN'] = CSRF;
        if (!(opts.body instanceof FormData)) headers['Content-Type'] = 'application/json';
        const res = await fetch('/api' + url, { credentials: 'same-origin', ...opts, headers: { ...headers, ...opts.headers } });
        const json = await res.json();
        if (!res.ok) throw new Error(json.message || 'Błąd');
        return json;
    }

    // ===== User documents =====
    async function loadUserDocs() {
        const list = document.getElementById('docs-user-list');
        try {
            const docs = await api('/documents' + (currentCat !== 'all' ? '?category=' + currentCat : ''));
            list.innerHTML = '';
            if (!docs.length) { list.innerHTML = '<div class="doc-empty">Brak dokumentów.</div>'; return; }
            docs.forEach(doc => {
                const sub = doc.submission;
                const card = h('div', { className: 'doc-card' },
                    h('div', { className: 'doc-info' },
                        h('div', { className: 'doc-title' }, doc.title),
                        doc.description ? h('div', { className: 'doc-desc' }, doc.description) : null,
                        h('div', { className: 'doc-meta' },
                            h('span', { className: 'doc-badge ' + doc.category }, CAT_LABELS[doc.category] || doc.category),
                            sub ? h('span', { className: 'doc-badge ' + sub.status }, STATUS_LABELS[sub.status] || sub.status) : null,
                        ),
                    ),
                    h('div', { className: 'doc-actions' },
                        doc.has_template ? h('button', { className: 'doc-btn', onclick: () => window.open('/api/documents/' + doc.id + '/download') }, '⬇ Pobierz') : null,
                        !sub || sub.status === 'rejected' ? createUploadBtn(doc.id) : null,
                    ),
                );
                list.appendChild(card);
            });
        } catch (e) { list.innerHTML = '<div class="doc-empty">Błąd ładowania.</div>'; }
    }

    function createUploadBtn(docId) {
        const wrap = h('div', { className: 'doc-upload-form' });
        const fileInput = h('input', { type: 'file', accept: '.pdf,.jpg,.jpeg,.png', style: 'display:none' });
        const btn = h('button', { className: 'doc-btn primary', onclick: () => fileInput.click() }, '📎 Prześlij');
        fileInput.addEventListener('change', async () => {
            if (!fileInput.files[0]) return;
            const fd = new FormData();
            fd.append('file', fileInput.files[0]);
            try {
                await api('/documents/' + docId + '/submit', { method: 'POST', body: fd, headers: {} });
                loadUserDocs();
            } catch (e) { alert(e.message); }
        });
        wrap.append(btn, fileInput);
        return wrap;
    }

    // ===== Category tabs =====
    document.querySelectorAll('.docs-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.docs-tab').forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            currentCat = tab.dataset.cat;
            loadUserDocs();
        });
    });

    // ===== Admin: create document =====
    if (isAdmin) {
        const addBtn = document.getElementById('docs-add-btn');
        const formWrap = document.getElementById('docs-admin-form');
        const cancelBtn = document.getElementById('docs-cancel-btn');
        const form = document.getElementById('docs-create-form');

        addBtn?.addEventListener('click', () => formWrap.classList.remove('hidden'));
        cancelBtn?.addEventListener('click', () => { formWrap.classList.add('hidden'); form.reset(); });

        form?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const fd = new FormData(form);
            try {
                await api('/documents/admin', { method: 'POST', body: fd, headers: {} });
                form.reset();
                formWrap.classList.add('hidden');
                loadAdminDocs();
                loadUserDocs();
            } catch (e) { alert(e.message); }
        });

        loadAdminDocs();
    }

    async function loadAdminDocs() {
        const list = document.getElementById('docs-admin-list');
        if (!list) return;
        try {
            const docs = await api('/documents/admin');
            list.innerHTML = '';
            if (!docs.length) { list.innerHTML = '<div class="doc-empty">Brak dokumentów. Dodaj pierwszy.</div>'; return; }
            docs.forEach(doc => {
                const card = h('div', { className: 'doc-card' },
                    h('div', { className: 'doc-info' },
                        h('div', { className: 'doc-title' }, doc.title + (!doc.is_active ? ' (nieaktywny)' : '')),
                        h('div', { className: 'doc-meta' },
                            h('span', { className: 'doc-badge ' + doc.category }, CAT_LABELS[doc.category] || doc.category),
                            h('span', { className: 'doc-badge submitted' }, doc.submissions_count + ' przesłanych'),
                            doc.pending_count > 0 ? h('span', { className: 'doc-badge pending' }, doc.pending_count + ' oczekuje') : null,
                        ),
                    ),
                    h('div', { className: 'doc-actions' },
                        h('button', { className: 'doc-btn', onclick: () => toggleSubmissions(doc.id, card) }, '👥 Zgłoszenia'),
                        h('button', { className: 'doc-btn danger', onclick: () => deleteDoc(doc.id) }, '🗑'),
                    ),
                );
                list.appendChild(card);
            });
        } catch (e) { list.innerHTML = '<div class="doc-empty">Błąd ładowania.</div>'; }
    }

    async function toggleSubmissions(docId, card) {
        let existing = card.querySelector('.doc-submissions');
        if (existing) { existing.remove(); return; }
        try {
            const subs = await api('/documents/' + docId + '/submissions');
            const wrap = h('div', { className: 'doc-submissions' });
            if (!subs.length) { wrap.textContent = 'Brak zgłoszeń.'; }
            subs.forEach(s => {
                const item = h('div', { className: 'doc-sub-item' },
                    h('span', { className: 'name' }, s.user_name),
                    h('span', { className: 'doc-badge ' + s.status }, STATUS_LABELS[s.status] || s.status),
                    h('span', null, s.created_at),
                    s.file_path ? h('button', { className: 'doc-btn', onclick: () => window.open('/api/documents/submissions/' + s.id + '/download') }, '⬇') : null,
                    s.status === 'submitted' ? h('div', { style: 'display:flex;gap:4px' },
                        h('button', { className: 'doc-btn', style: 'color:#4ade80', onclick: () => reviewSub(s.id, 'approved', card, docId) }, '✓'),
                        h('button', { className: 'doc-btn danger', onclick: () => reviewSub(s.id, 'rejected', card, docId) }, '✗'),
                    ) : null,
                );
                wrap.appendChild(item);
            });
            card.appendChild(wrap);
        } catch (e) { /* ignore */ }
    }

    async function reviewSub(subId, status, card, docId) {
        const note = status === 'rejected' ? prompt('Powód odrzucenia:') : null;
        try {
            await api('/documents/submissions/' + subId + '/review', { method: 'POST', body: JSON.stringify({ status, note }) });
            const existing = card.querySelector('.doc-submissions');
            if (existing) existing.remove();
            toggleSubmissions(docId, card);
            loadAdminDocs();
        } catch (e) { alert(e.message); }
    }

    async function deleteDoc(id) {
        if (!confirm('Na pewno usunąć ten dokument?')) return;
        try {
            await api('/documents/admin/' + id, { method: 'DELETE' });
            loadAdminDocs();
            loadUserDocs();
        } catch (e) { alert(e.message); }
    }

    loadUserDocs();
})();
</script>
@endpush
