@extends('layouts.app')
@section('header', 'Edycja stron prawnych')
@section('breadcrumb-parent', 'Ustawienia')
@section('breadcrumb-parent-url', '/settings')

@push('styles')
<style>
.legal-page { max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; gap: 16px; }

.legal-card {
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    padding: 22px 24px;
}
.legal-card-title {
    margin: 0 0 15px;
    font-size: 15px;
    font-weight: 700;
    color: var(--accent);
}
.legal-tabs {
    display: flex;
    gap: 8px;
}
.legal-tab {
    padding: 12px 24px;
    background: var(--bg-surface);
    border: 1px solid var(--border);
    border-radius: var(--r-sm);
    color: var(--text-secondary);
    cursor: pointer;
    font-size: 13px;
    font-family: inherit;
    transition: all var(--ease);
}
.legal-tab:hover {
    border-color: var(--border-hover);
    color: var(--text);
}
.legal-tab.active {
    background: var(--accent-muted);
    border-color: var(--accent);
    color: var(--accent);
    font-weight: 600;
}
.legal-field {
    margin-bottom: 20px;
}
.legal-field label {
    display: block;
    font-size: 10px;
    font-weight: 600;
    color: var(--text-tertiary);
    text-transform: uppercase;
    letter-spacing: .7px;
    margin-bottom: 8px;
}
.legal-field input[type="text"],
.legal-field textarea {
    width: 100%;
    padding: 12px 15px;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r-sm);
    color: var(--text);
    font-size: 13px;
    font-family: 'Consolas', 'Monaco', monospace;
    box-sizing: border-box;
    transition: border-color var(--ease);
}
.legal-field input[type="text"]:focus,
.legal-field textarea:focus {
    border-color: var(--accent);
    outline: none;
    box-shadow: 0 0 0 2px var(--accent-muted);
}
.legal-field textarea {
    resize: vertical;
    min-height: 300px;
}
.legal-actions {
    display: flex;
    align-items: center;
    gap: 15px;
    padding-top: 10px;
}
.legal-btn-save {
    background: var(--accent);
    color: #000;
    border: none;
    padding: 12px 24px;
    border-radius: var(--r-sm);
    font-weight: 700;
    font-family: inherit;
    font-size: 13px;
    cursor: pointer;
    transition: all var(--ease);
}
.legal-btn-save:hover {
    filter: brightness(1.12);
    box-shadow: 0 2px 12px var(--accent-glow);
}
.legal-btn-preview {
    background: transparent;
    border: 1px solid var(--border);
    color: var(--text-secondary);
    padding: 12px 24px;
    border-radius: var(--r-sm);
    cursor: pointer;
    font-family: inherit;
    font-size: 13px;
    transition: all var(--ease);
}
.legal-btn-preview:hover {
    border-color: var(--accent);
    color: var(--accent);
}
.legal-status {
    font-size: 12px;
    color: var(--text-secondary);
}
.legal-status.is-error {
    color: var(--red);
}
.legal-status.is-success {
    color: var(--green);
}
.legal-info {
    margin-top: 20px;
    font-size: 12px;
    color: var(--text-secondary);
    line-height: 1.6;
}

/* Preview Modal */
.legal-modal {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.7);
    backdrop-filter: blur(4px);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.legal-modal-content {
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    max-width: 900px;
    width: 100%;
    max-height: 90vh;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}
.legal-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 25px;
    border-bottom: 1px solid var(--border);
}
.legal-modal-header h3 {
    margin: 0;
    color: var(--accent);
    font-size: 16px;
}
.legal-modal-close {
    background: transparent;
    border: none;
    color: var(--text-secondary);
    font-size: 24px;
    cursor: pointer;
    transition: color var(--ease);
}
.legal-modal-close:hover {
    color: var(--text);
}
.legal-modal-body {
    padding: 25px;
    overflow-y: auto;
    line-height: 1.8;
}
.legal-modal-body h2 {
    color: var(--accent);
    font-size: 1.5rem;
    margin-top: 30px;
    margin-bottom: 15px;
}
.legal-modal-body h2:first-child { margin-top: 0; }
.legal-modal-body h3 { color: var(--accent); font-size: 1.2rem; margin-top: 20px; margin-bottom: 10px; }
.legal-modal-body p { margin-bottom: 15px; color: var(--text-secondary); }
.legal-modal-body ul, .legal-modal-body ol { margin-left: 25px; margin-bottom: 15px; }
.legal-modal-body li { margin-bottom: 8px; color: var(--text-secondary); }
.legal-modal-body strong { color: var(--text); }
.legal-modal-body a { color: var(--accent); }

@media (max-width: 640px) {
    .legal-card { padding: 16px; }
    .legal-tabs { flex-direction: column; }
    .legal-tab { text-align: center; }
    .legal-actions { flex-wrap: wrap; }
}
</style>
@endpush

@section('content')
<div class="legal-page">
    <div class="legal-card">
        <h3 class="legal-card-title">Wybierz stronę do edycji</h3>
        <div class="legal-tabs">
            <button type="button" class="legal-tab active" data-slug="terms">📜 Regulamin</button>
            <button type="button" class="legal-tab" data-slug="privacy">🔒 Polityka Prywatności</button>
        </div>
    </div>

    <div class="legal-card">
        <form id="legal-form">
            <div class="legal-field">
                <label for="legal-title">Tytuł strony</label>
                <input type="text" id="legal-title" name="title" placeholder="np. Regulamin Serwisu" required maxlength="200">
            </div>
            
            <div class="legal-field">
                <label for="legal-content">Treść (HTML)</label>
                <textarea id="legal-content" name="content" placeholder="<h2>1. Postanowienia ogólne</h2><p>...</p>" rows="20" required></textarea>
            </div>
            
            <div class="legal-actions">
                <button type="submit" class="legal-btn-save">💾 Zapisz zmiany</button>
                <button type="button" id="legal-preview-btn" class="legal-btn-preview">👁️ Podgląd</button>
                <span id="legal-status" class="legal-status"></span>
            </div>
        </form>
        
        <div class="legal-info">
            <strong>Wskazówka:</strong> Możesz używać znaczników HTML jak: &lt;h2&gt;, &lt;h3&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;ol&gt;, &lt;li&gt;, &lt;strong&gt;, &lt;a&gt; itp.
        </div>
    </div>
</div>

<!-- Preview modal -->
<div id="legal-preview-modal" class="legal-modal" style="display: none;">
    <div class="legal-modal-content">
        <div class="legal-modal-header">
            <h3>Podgląd</h3>
            <button type="button" class="legal-modal-close" id="legal-preview-close">&times;</button>
        </div>
        <div class="legal-modal-body" id="legal-preview-body"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    const NONCE = '{{ csrf_token() }}';
    const ROOT = '/api/';
    
    let currentSlug = 'terms';
    
    const form = document.getElementById('legal-form');
    const titleInput = document.getElementById('legal-title');
    const contentInput = document.getElementById('legal-content');
    const statusEl = document.getElementById('legal-status');
    const tabs = document.querySelectorAll('.legal-tab');
    const previewBtn = document.getElementById('legal-preview-btn');
    const previewModal = document.getElementById('legal-preview-modal');
    const previewBody = document.getElementById('legal-preview-body');
    const previewClose = document.getElementById('legal-preview-close');
    
    function setStatus(msg, type) {
        statusEl.textContent = msg;
        statusEl.className = 'legal-status' + (type === 'error' ? ' is-error' : (type === 'success' ? ' is-success' : ''));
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
        previewBody.innerHTML = contentInput.value || '<p style="color:var(--text-secondary);">Brak treści</p>';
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
    
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && previewModal.style.display !== 'none') {
            previewModal.style.display = 'none';
        }
    });
    
    // Initial load
    loadPage(currentSlug);
})();
</script>
@endpush
