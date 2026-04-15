@extends('layouts.app')

@section('header', 'Formalności')

@push('styles')
<style>
/* ================================================
   Documents — Premium Dark Theme
   ================================================ */
.docs-page { max-width: 960px; margin: 0 auto; display: flex; flex-direction: column; gap: 16px; }

.docs-card {
    background: linear-gradient(135deg, #131313 0%, #0f0f0f 100%);
    border: 1px solid #1c1c1c;
    border-radius: 14px;
    padding: 22px 24px;
}
.docs-card-hd {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 16px;
}
.docs-title {
    font-size: 15px;
    font-weight: 700;
    color: #D4AF37;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}
.docs-title svg { opacity: .7; flex-shrink: 0; }

/* ---- Form ---- */
.docs-form {
    background: #0e0e0e;
    border: 1px solid rgba(212,175,55,.12);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 16px;
}
.docs-form-row {
    display: grid;
    grid-template-columns: 1fr 200px;
    gap: 12px;
    margin-bottom: 12px;
}
.docs-field { margin-bottom: 12px; }
.docs-field label {
    display: block;
    font-size: 10px;
    font-weight: 600;
    color: #555;
    text-transform: uppercase;
    letter-spacing: .7px;
    margin-bottom: 5px;
}
.docs-field input,
.docs-field select,
.docs-field textarea {
    width: 100%;
    padding: 9px 12px;
    border-radius: 10px;
    border: 1px solid #222;
    background: #0a0a0a;
    color: #ddd;
    font-size: 13px;
    font-family: inherit;
    transition: border-color .15s;
    box-sizing: border-box;
}
.docs-field input:focus, .docs-field select:focus, .docs-field textarea:focus {
    border-color: #D4AF37;
    outline: none;
    box-shadow: 0 0 0 2px rgba(212,175,55,.1);
}
.docs-field textarea { resize: vertical; }
.docs-field input[type="file"] { padding: 7px 10px; font-size: 12px; }
.docs-form-actions { display: flex; gap: 8px; margin-top: 4px; }

/* ---- Buttons ---- */
.docs-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    height: 34px;
    padding: 0 16px;
    border-radius: 10px;
    border: none;
    font-size: 12px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    transition: all .15s;
    white-space: nowrap;
}
.docs-btn-gold { background: #D4AF37; color: #000; }
.docs-btn-gold:hover { filter: brightness(1.12); box-shadow: 0 2px 12px rgba(212,175,55,.25); }
.docs-btn-ghost { background: rgba(255,255,255,.04); color: #888; border: 1px solid #222; }
.docs-btn-ghost:hover { border-color: #444; color: #ddd; background: rgba(255,255,255,.06); }
.docs-btn-sm { height: 28px; padding: 0 10px; font-size: 11px; border-radius: 7px; }
.docs-btn-danger { background: rgba(239,68,68,.06); color: #f87171; border: 1px solid rgba(239,68,68,.2); }
.docs-btn-danger:hover { background: rgba(239,68,68,.12); border-color: rgba(239,68,68,.35); }
.docs-btn-approve { background: rgba(34,197,94,.06); color: #4ade80; border: 1px solid rgba(34,197,94,.2); }
.docs-btn-approve:hover { background: rgba(34,197,94,.12); border-color: rgba(34,197,94,.35); }
.docs-btn-view { background: rgba(96,165,250,.06); color: #60a5fa; border: 1px solid rgba(96,165,250,.2); }
.docs-btn-view:hover { background: rgba(96,165,250,.12); border-color: rgba(96,165,250,.35); }

/* ---- Tabs ---- */
.docs-tabs {
    display: flex;
    gap: 2px;
    background: #0a0a0a;
    border-radius: 10px;
    padding: 3px;
    margin-bottom: 16px;
    flex-wrap: wrap;
}
.docs-tab {
    padding: 7px 16px;
    border-radius: 8px;
    border: none;
    background: transparent;
    color: #555;
    font-size: 12px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    transition: all .15s;
    white-space: nowrap;
}
.docs-tab:hover { color: #999; }
.docs-tab.active { background: rgba(212,175,55,.12); color: #D4AF37; }

/* ---- Document cards ---- */
.docs-list { display: flex; flex-direction: column; gap: 8px; }
.doc-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    background: #111;
    border: 1px solid #1a1a1a;
    border-radius: 12px;
    padding: 16px 18px;
    transition: all .15s;
}
.doc-card:hover { border-color: #282828; background: #131313; }
.doc-info { flex: 1; min-width: 0; }
.doc-title { font-weight: 700; font-size: 14px; color: #f0f0f0; }
.doc-desc { font-size: 12px; color: #666; margin-top: 3px; }
.doc-meta { display: flex; gap: 6px; margin-top: 8px; flex-wrap: wrap; }

.doc-badge {
    display: inline-flex;
    align-items: center;
    padding: 2px 10px;
    border-radius: 7px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
}
.doc-badge.declaration { background: rgba(212,175,55,.1); color: #D4AF37; }
.doc-badge.form { background: rgba(96,165,250,.1); color: #60a5fa; }
.doc-badge.info { background: rgba(34,197,94,.1); color: #4ade80; }
.doc-badge.pending { background: rgba(245,158,11,.1); color: #f59e0b; }
.doc-badge.submitted { background: rgba(96,165,250,.1); color: #60a5fa; }
.doc-badge.approved { background: rgba(34,197,94,.1); color: #4ade80; }
.doc-badge.rejected { background: rgba(239,68,68,.1); color: #f87171; }

.doc-actions { display: flex; gap: 6px; flex-shrink: 0; flex-wrap: wrap; }
.doc-empty { text-align: center; color: #444; padding: 40px; font-size: 13px; }
.hidden { display: none !important; }

/* Upload */
.doc-upload-form { display: inline-flex; }

/* Submissions */
.doc-submissions {
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid #1a1a1a;
    display: flex;
    flex-direction: column;
    gap: 6px;
    font-size: 12px;
    color: #888;
}
.doc-sub-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 6px 0;
    flex-wrap: wrap;
}
.doc-sub-item .name { font-weight: 600; color: #ccc; }

/* ---- Mobile ---- */
@media (max-width: 768px) {
    .docs-card { padding: 16px; }
    .docs-card-hd { flex-direction: column; align-items: flex-start; }
    .docs-form-row { grid-template-columns: 1fr; }
    .doc-card { flex-direction: column; align-items: flex-start; }
    .doc-actions { width: 100%; }
}

/* ---- doc-btn (used for Wycofaj and inline actions) ---- */
.doc-btn { padding: 6px 14px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); background: transparent; color: #ccc; cursor: pointer; font-size: 12px; transition: all .2s; white-space: nowrap; height: 32px; display: inline-flex; align-items: center; justify-content: center; }
.doc-btn:hover { background: rgba(255,255,255,0.08); color: #fff; }
.doc-btn.primary { background: var(--accent, #D4AF37); color: #000; border-color: var(--accent, #D4AF37); font-weight: 600; }
.doc-btn.danger { color: #f87171; border-color: rgba(239,68,68,0.3); }
.doc-btn.danger:hover { background: rgba(239,68,68,0.15); }

/* ---- Submissions modal ---- */
.subs-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.6); z-index: 999; display: flex; align-items: center; justify-content: center; padding: 20px; }
.subs-modal { background: #1a1a1f; border-radius: 16px; width: 100%; max-width: 720px; max-height: 85vh; display: flex; flex-direction: column; box-shadow: 0 24px 64px rgba(0,0,0,.5); border: 1px solid rgba(255,255,255,.08); }
.subs-modal-header { padding: 20px 24px 16px; border-bottom: 1px solid rgba(255,255,255,.06); display: flex; justify-content: space-between; align-items: center; flex-shrink: 0; }
.subs-modal-header h3 { font-size: 17px; font-weight: 600; color: #fff; margin: 0; }
.subs-close { background: none; border: none; color: #999; font-size: 22px; cursor: pointer; padding: 0 4px; line-height: 1; }
.subs-close:hover { color: #fff; }
.subs-toolbar { padding: 12px 24px; display: flex; gap: 8px; align-items: center; flex-wrap: wrap; border-bottom: 1px solid rgba(255,255,255,.04); flex-shrink: 0; }
.subs-search { flex: 1; min-width: 160px; padding: 7px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,.1); background: rgba(255,255,255,.05); color: #fff; font-size: 13px; }
.subs-search::placeholder { color: #666; }
.subs-filter-btn { padding: 5px 12px; border-radius: 16px; border: 1px solid rgba(255,255,255,.1); background: transparent; color: #aaa; cursor: pointer; font-size: 12px; transition: all .2s; }
.subs-filter-btn.active { background: var(--accent, #D4AF37); color: #000; border-color: var(--accent, #D4AF37); font-weight: 600; }
.subs-body { flex: 1; overflow-y: auto; padding: 8px 24px 16px; }
.subs-body::-webkit-scrollbar { width: 6px; }
.subs-body::-webkit-scrollbar-thumb { background: rgba(255,255,255,.12); border-radius: 3px; }
.subs-empty { text-align: center; color: #666; padding: 32px 0; font-size: 14px; }
.subs-row { display: grid; grid-template-columns: 1fr auto auto auto; align-items: center; gap: 10px; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,.04); }
.subs-row:last-child { border-bottom: none; }
.subs-user { display: flex; flex-direction: column; gap: 2px; }
.subs-user-name { font-weight: 600; font-size: 14px; color: #fff; }
.subs-user-date { font-size: 11px; color: #777; }
.subs-status-pill { font-size: 11px; padding: 3px 10px; border-radius: 10px; font-weight: 500; text-align: center; }
.subs-status-pill.submitted { background: rgba(59,130,246,.15); color: #60a5fa; }
.subs-status-pill.pending { background: rgba(234,179,8,.15); color: #facc15; }
.subs-status-pill.approved { background: rgba(34,197,94,.15); color: #4ade80; }
.subs-status-pill.rejected { background: rgba(239,68,68,.15); color: #f87171; }
.subs-actions { display: flex; gap: 4px; }
.subs-actions button { width: 30px; height: 30px; border-radius: 8px; border: 1px solid rgba(255,255,255,.1); background: transparent; cursor: pointer; font-size: 14px; display: flex; align-items: center; justify-content: center; transition: all .15s; }
.subs-actions .subs-approve { color: #4ade80; }
.subs-actions .subs-approve:hover { background: rgba(34,197,94,.15); }
.subs-actions .subs-reject { color: #f87171; }
.subs-actions .subs-reject:hover { background: rgba(239,68,68,.15); }
.subs-actions .subs-download { color: #60a5fa; }
.subs-actions .subs-download:hover { background: rgba(59,130,246,.15); }
.subs-counter { font-size: 12px; color: #666; padding: 8px 0 0; text-align: right; }

@media (max-width: 600px) {
    .subs-modal { max-height: 92vh; }
    .subs-row { grid-template-columns: 1fr auto; gap: 6px; }
    .subs-row > :nth-child(3) { grid-column: 1; }
    .subs-row > :nth-child(4) { grid-column: 2; }
}
</style>
@endpush

@section('content')
<div class="docs-page">

    @if(auth()->user()->isAdmin())
    <div class="docs-card">
        <div class="docs-card-hd">
            <h2 class="docs-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                Zarządzanie dokumentami
            </h2>
            <button class="docs-btn docs-btn-gold" id="docs-add-btn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Nowy dokument
            </button>
        </div>

        <div id="docs-admin-form" class="docs-form hidden">
            <form id="docs-create-form" enctype="multipart/form-data">
                <div class="docs-form-row">
                    <div class="docs-field">
                        <label>Nazwa dokumentu</label>
                        <input type="text" name="title" required placeholder="np. Deklaracja uczestnictwa">
                    </div>
                    <div class="docs-field">
                        <label>Kategoria</label>
                        <select name="category">
                            <option value="declaration">Deklaracja</option>
                            <option value="form">Formularz</option>
                            <option value="info">Informacja</option>
                        </select>
                    </div>
                </div>
                <div class="docs-field">
                    <label>Opis</label>
                    <textarea name="description" rows="2" placeholder="Krótki opis dokumentu..."></textarea>
                </div>
                <div class="docs-field">
                    <label>Plik szablonu (opcjonalnie)</label>
                    <input type="file" name="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                </div>
                <div class="docs-form-actions">
                    <button type="submit" class="docs-btn docs-btn-gold">Zapisz</button>
                    <button type="button" class="docs-btn docs-btn-ghost" id="docs-cancel-btn">Anuluj</button>
                </div>
            </form>
        </div>

        <div id="docs-admin-list" class="docs-list"></div>
    </div>
    @endif

    <div class="docs-card">
        <div class="docs-card-hd">
            <h2 class="docs-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2" stroke-linecap="round"><path d="M22 19a2 2 0 01-2 2H4a2 2 0 01-2-2V5a2 2 0 012-2h5l2 3h9a2 2 0 012 2z"/></svg>
                Dokumenty
            </h2>
        </div>
        <div class="docs-tabs">
            <button class="docs-tab active" data-cat="all">Wszystkie</button>
            <button class="docs-tab" data-cat="declaration">Deklaracje</button>
            <button class="docs-tab" data-cat="form">Formularze</button>
            <button class="docs-tab" data-cat="info">Informacje</button>
        </div>
        <div id="docs-user-list" class="docs-list"></div>
    </div>
</div>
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
                        doc.has_template ? h('button', { className: 'docs-btn docs-btn-sm docs-btn-view', onclick: () => window.open('/api/documents/' + doc.id + '/download') }, h('span', {innerHTML: '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>'}), !sub ? ' Pobierz szablon' : ' Pobierz') : null,
                        !sub || sub.status === 'rejected' ? createUploadBtn(doc.id) : null,
                        sub && (sub.status === 'submitted' || sub.status === 'pending') ? h('button', { className: 'doc-btn danger', onclick: () => withdrawDoc(doc.id) }, '↩ Wycofaj') : null,
                    ),
                );
                list.appendChild(card);
            });
        } catch (e) { list.innerHTML = '<div class="doc-empty">Błąd ładowania.</div>'; }
    }

    function createUploadBtn(docId) {
        const wrap = h('div', { className: 'doc-upload-form' });
        const fileInput = h('input', { type: 'file', accept: '.pdf,.jpg,.jpeg,.png', style: 'display:none' });
        const btn = h('button', { className: 'docs-btn docs-btn-sm docs-btn-gold', onclick: () => fileInput.click() }, h('span', {innerHTML: '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>'}), ' Prześlij');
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

    async function withdrawDoc(docId) {
        if (!confirm('Na pewno chcesz wycofać przesłaną deklarację?')) return;
        try {
            await api('/documents/' + docId + '/withdraw', { method: 'DELETE' });
            loadUserDocs();
        } catch (e) { alert(e.message); }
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
                        h('button', { className: 'docs-btn docs-btn-sm docs-btn-ghost', onclick: () => openSubmissionsModal(doc.id, doc.title) }, h('span', {innerHTML: '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>'}), ' Zgłoszenia'),
                        h('button', { className: 'docs-btn docs-btn-sm docs-btn-danger', onclick: () => deleteDoc(doc.id) }, h('span', {innerHTML: '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>'})),
                    ),
                );
                list.appendChild(card);
            });
        } catch (e) { list.innerHTML = '<div class="doc-empty">Błąd ładowania.</div>'; }
    }

    // ===== Submissions modal =====
    let modalDocId = null;
    let modalSubs = [];
    let modalFilter = 'all';
    let modalSearch = '';

    function openSubmissionsModal(docId, docTitle) {
        modalDocId = docId;
        modalFilter = 'all';
        modalSearch = '';

        const overlay = h('div', { className: 'subs-overlay', onclick: (e) => { if (e.target === overlay) overlay.remove(); } });
        const modal = h('div', { className: 'subs-modal' });
        modal.innerHTML = `
            <div class="subs-modal-header">
                <h3>Zgłoszenia — ${docTitle}</h3>
                <button class="subs-close" id="subs-close-btn">&times;</button>
            </div>
            <div class="subs-toolbar">
                <input class="subs-search" id="subs-search" placeholder="Szukaj po nazwisku, emailu...">
                <button class="subs-filter-btn active" data-filter="all">Wszystkie</button>
                <button class="subs-filter-btn" data-filter="submitted">Oczekujące</button>
                <button class="subs-filter-btn" data-filter="approved">Zaakceptowane</button>
                <button class="subs-filter-btn" data-filter="rejected">Odrzucone</button>
            </div>
            <div class="subs-body" id="subs-body"></div>
        `;
        overlay.appendChild(modal);
        document.body.appendChild(overlay);

        modal.querySelector('#subs-close-btn').addEventListener('click', () => overlay.remove());
        modal.querySelector('#subs-search').addEventListener('input', (e) => {
            modalSearch = e.target.value.toLowerCase();
            renderModalSubs();
        });
        modal.querySelectorAll('.subs-filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                modal.querySelectorAll('.subs-filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                modalFilter = btn.dataset.filter;
                renderModalSubs();
            });
        });

        document.addEventListener('keydown', function escHandler(e) {
            if (e.key === 'Escape') { overlay.remove(); document.removeEventListener('keydown', escHandler); }
        });

        loadModalSubs();
    }

    async function loadModalSubs() {
        try {
            modalSubs = await api('/documents/' + modalDocId + '/submissions');
            renderModalSubs();
        } catch (e) {
            document.getElementById('subs-body').innerHTML = '<div class="subs-empty">Błąd ładowania zgłoszeń.</div>';
        }
    }

    function renderModalSubs() {
        const body = document.getElementById('subs-body');
        if (!body) return;

        let filtered = modalSubs;
        if (modalFilter !== 'all') {
            filtered = filtered.filter(s => s.status === modalFilter);
        }
        if (modalSearch) {
            filtered = filtered.filter(s =>
                (s.user_name || '').toLowerCase().includes(modalSearch) ||
                (s.user_email || '').toLowerCase().includes(modalSearch)
            );
        }

        body.innerHTML = '';
        if (!filtered.length) {
            body.innerHTML = '<div class="subs-empty">Brak zgłoszeń' + (modalSearch || modalFilter !== 'all' ? ' dla wybranego filtra.' : '.') + '</div>';
            return;
        }

        filtered.forEach(s => {
            const row = h('div', { className: 'subs-row' },
                h('div', { className: 'subs-user' },
                    h('span', { className: 'subs-user-name' }, s.user_name),
                    h('span', { className: 'subs-user-date' }, s.created_at + (s.reviewed_at ? '  •  Sprawdzono: ' + s.reviewed_at : '')),
                ),
                h('span', { className: 'subs-status-pill ' + s.status }, STATUS_LABELS[s.status] || s.status),
                s.note ? h('span', { style: 'font-size:11px;color:#999;max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap', title: s.note }, '💬 ' + s.note) : h('span'),
                h('div', { className: 'subs-actions' },
                    s.file_path ? h('button', { className: 'subs-download', title: 'Pobierz plik', onclick: () => window.open('/api/documents/submissions/' + s.id + '/download') }, '⬇') : null,
                    s.status === 'submitted' ? h('button', { className: 'subs-approve', title: 'Zaakceptuj', onclick: () => modalReview(s.id, 'approved') }, '✓') : null,
                    s.status === 'submitted' ? h('button', { className: 'subs-reject', title: 'Odrzuć', onclick: () => modalReview(s.id, 'rejected') }, '✗') : null,
                ),
            );
            body.appendChild(row);
        });

        const counter = h('div', { className: 'subs-counter' }, 'Wyświetlono ' + filtered.length + ' z ' + modalSubs.length);
        body.appendChild(counter);
    }

    async function modalReview(subId, status) {
        const note = status === 'rejected' ? prompt('Powód odrzucenia:') : null;
        if (status === 'rejected' && note === null) return;
        try {
            await api('/documents/submissions/' + subId + '/review', { method: 'POST', body: JSON.stringify({ status, note }) });
            await loadModalSubs();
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
