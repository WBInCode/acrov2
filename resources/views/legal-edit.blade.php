@extends('layouts.app')
@section('header', 'Edycja stron prawnych')

@section('content')
<div class="msc-page-content">
    <div class="msc-card" style="margin-bottom: 20px;">
        <h3 style="margin: 0 0 15px; font-size: 1rem; color: var(--msc-gold);">Wybierz stronę do edycji</h3>
        <div class="msc-legal-tabs">
            <button type="button" class="msc-legal-tab active" data-slug="terms">📜 Regulamin</button>
            <button type="button" class="msc-legal-tab" data-slug="privacy">🔒 Polityka Prywatności</button>
        </div>
    </div>

    <div class="msc-card">
        <form id="msc-legal-form">
            <div class="msc-legal-field">
                <label for="legal-title">Tytuł strony</label>
                <input type="text" id="legal-title" name="title" placeholder="np. Regulamin Serwisu" required maxlength="200">
            </div>
            
            <div class="msc-legal-field">
                <label for="legal-content">Treść (HTML)</label>
                <textarea id="legal-content" name="content" placeholder="<h2>1. Postanowienia ogólne</h2><p>...</p>" rows="20" required></textarea>
            </div>
            
            <div class="msc-legal-actions">
                <button type="submit" class="msc-btn-gold">💾 Zapisz zmiany</button>
                <button type="button" id="msc-legal-preview" class="msc-btn-outline">👁️ Podgląd</button>
                <span id="msc-legal-status" class="msc-status"></span>
            </div>
        </form>
        
        <div class="msc-legal-info" style="margin-top: 20px;">
            <p style="color: #888; font-size: 0.85rem;">
                <strong>Wskazówka:</strong> Możesz używać znaczników HTML jak: &lt;h2&gt;, &lt;h3&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;ol&gt;, &lt;li&gt;, &lt;strong&gt;, &lt;a&gt; itp.
            </p>
        </div>
    </div>
</div>

<!-- Preview modal -->
<div id="msc-legal-preview-modal" class="msc-modal" style="display: none;">
    <div class="msc-modal-content">
        <div class="msc-modal-header">
            <h3>Podgląd</h3>
            <button type="button" class="msc-modal-close" id="msc-legal-preview-close">&times;</button>
        </div>
        <div class="msc-modal-body" id="msc-legal-preview-body"></div>
    </div>
</div>

<style>
.msc-legal-tabs {
    display: flex;
    gap: 10px;
}
.msc-legal-tab {
    padding: 12px 24px;
    background: #111;
    border: 1px solid #333;
    border-radius: 8px;
    color: #ccc;
    cursor: pointer;
    font-size: 0.9rem;
    transition: all 0.2s;
}
.msc-legal-tab:hover {
    border-color: #444;
    color: #fff;
}
.msc-legal-tab.active {
    background: rgba(245, 158, 11, 0.1);
    border-color: var(--msc-gold);
    color: var(--msc-gold);
    font-weight: 600;
}
.msc-legal-field {
    margin-bottom: 20px;
}
.msc-legal-field label {
    display: block;
    font-size: 0.75rem;
    color: #aaa;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}
.msc-legal-field input[type="text"],
.msc-legal-field textarea {
    width: 100%;
    padding: 12px 15px;
    background: #111;
    border: 1px solid #333;
    border-radius: 8px;
    color: #fff;
    font-size: 0.9rem;
    font-family: 'Consolas', 'Monaco', monospace;
}
.msc-legal-field input[type="text"]:focus,
.msc-legal-field textarea:focus {
    border-color: var(--msc-gold);
    outline: none;
}
.msc-legal-field textarea {
    resize: vertical;
    min-height: 300px;
}
.msc-legal-actions {
    display: flex;
    align-items: center;
    gap: 15px;
    padding-top: 10px;
}
.msc-btn-gold {
    background: #f59e0b !important;
    background-color: #f59e0b !important;
    color: #000 !important;
    border: 2px solid #d97706 !important;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.msc-btn-gold:hover {
    background: #d97706 !important;
    background-color: #d97706 !important;
}
.msc-btn-outline {
    background: transparent;
    border: 1px solid #444;
    color: #ccc;
    padding: 12px 24px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
}
.msc-btn-outline:hover {
    border-color: var(--msc-gold);
    color: var(--msc-gold);
}
.msc-status {
    font-size: 0.85rem;
    color: #888;
}
.msc-status.msc-error {
    color: #ef4444;
}
.msc-status.msc-success {
    color: #22c55e;
}

/* Modal */
.msc-modal {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.8);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.msc-modal-content {
    background: #0a0a0a;
    border: 1px solid #333;
    border-radius: 16px;
    max-width: 900px;
    width: 100%;
    max-height: 90vh;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}
.msc-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 25px;
    border-bottom: 1px solid #222;
}
.msc-modal-header h3 {
    margin: 0;
    color: var(--msc-gold);
}
.msc-modal-close {
    background: transparent;
    border: none;
    color: #888;
    font-size: 1.5rem;
    cursor: pointer;
}
.msc-modal-close:hover {
    color: #fff;
}
.msc-modal-body {
    padding: 25px;
    overflow-y: auto;
    line-height: 1.8;
}
.msc-modal-body h2 {
    color: #f59e0b;
    font-size: 1.5rem;
    margin-top: 30px;
    margin-bottom: 15px;
}
.msc-modal-body h2:first-child {
    margin-top: 0;
}
.msc-modal-body h3 {
    color: #fbbf24;
    font-size: 1.2rem;
    margin-top: 20px;
    margin-bottom: 10px;
}
.msc-modal-body p {
    margin-bottom: 15px;
    color: #ccc;
}
.msc-modal-body ul, .msc-modal-body ol {
    margin-left: 25px;
    margin-bottom: 15px;
}
.msc-modal-body li {
    margin-bottom: 8px;
    color: #ccc;
}
.msc-modal-body strong {
    color: #fff;
}
.msc-modal-body a {
    color: #fbbf24;
}
</style>
@endsection

@push('scripts')
<script>
(function(){
    const NONCE = '{{ csrf_token() }}';
    const ROOT = '/api/';
    
    let currentSlug = 'terms';
    
    const form = document.getElementById('msc-legal-form');
    const titleInput = document.getElementById('legal-title');
    const contentInput = document.getElementById('legal-content');
    const statusEl = document.getElementById('msc-legal-status');
    const tabs = document.querySelectorAll('.msc-legal-tab');
    const previewBtn = document.getElementById('msc-legal-preview');
    const previewModal = document.getElementById('msc-legal-preview-modal');
    const previewBody = document.getElementById('msc-legal-preview-body');
    const previewClose = document.getElementById('msc-legal-preview-close');
    
    function setStatus(msg, type) {
        statusEl.textContent = msg;
        statusEl.className = 'msc-status' + (type === 'error' ? ' msc-error' : (type === 'success' ? ' msc-success' : ''));
    }
    
    async function loadPage(slug) {
        setStatus('Ładowanie...', '');
        try {
            const res = await fetch(ROOT + 'legal/' + slug, {
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': NONCE }
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();
            
            titleInput.value = data.title || '';
            contentInput.value = data.content || '';
            
            if (data.is_default) {
                setStatus('📝 Strona nie była jeszcze edytowana - wypełnij treść', '');
            } else {
                setStatus('✓ Załadowano (ostatnia zmiana: ' + (data.updated_at || '?') + ')', 'success');
            }
        } catch (e) {
            setStatus('❌ Błąd ładowania: ' + e.message, 'error');
        }
    }
    
    async function savePage() {
        const title = titleInput.value.trim();
        const content = contentInput.value.trim();
        
        if (!title || !content) {
            setStatus('Wypełnij tytuł i treść', 'error');
            return;
        }
        
        setStatus('Zapisywanie...', '');
        try {
            const res = await fetch(ROOT + 'legal/' + currentSlug, {
                method: 'PUT',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': NONCE
                },
                body: JSON.stringify({ title, content })
            });
            if (!res.ok) {
                const err = await res.json().catch(() => ({}));
                throw new Error(err.message || 'HTTP ' + res.status);
            }
            const data = await res.json();
            setStatus('✓ Zapisano pomyślnie!', 'success');
        } catch (e) {
            setStatus('❌ Błąd zapisu: ' + e.message, 'error');
        }
    }
    
    // Tab switching
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            currentSlug = tab.dataset.slug;
            loadPage(currentSlug);
        });
    });
    
    // Form submit
    form.addEventListener('submit', e => {
        e.preventDefault();
        savePage();
    });
    
    // Preview
    previewBtn.addEventListener('click', () => {
        previewBody.innerHTML = contentInput.value || '<p style="color:#888;">Brak treści</p>';
        previewModal.style.display = 'flex';
    });
    
    previewClose.addEventListener('click', () => {
        previewModal.style.display = 'none';
    });
    
    previewModal.addEventListener('click', e => {
        if (e.target === previewModal) {
            previewModal.style.display = 'none';
        }
    });
    
    // Initial load
    loadPage(currentSlug);
})();
</script>
@endpush
