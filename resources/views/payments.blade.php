@extends('layouts.app')
@section('header', 'Płatności')

@push('styles')
<style>
/* ================================================
   Payments — Premium Dark Theme
   ================================================ */
.pay-page { max-width: 960px; margin: 0 auto; display: flex; flex-direction: column; gap: 16px; }

.pay-card {
    background: linear-gradient(135deg, #131313 0%, #0f0f0f 100%);
    border: 1px solid #1c1c1c;
    border-radius: 14px;
    padding: 22px 24px;
}
.pay-card-hd {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 18px;
}
.pay-title {
    font-size: 15px;
    font-weight: 700;
    color: #D4AF37;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}
.pay-title svg { opacity: .7; flex-shrink: 0; }

/* ---- Mode toggle ---- */
.pay-mode { display: flex; gap: 4px; background: #0a0a0a; border-radius: 10px; padding: 3px; }
.pay-mode-btn {
    padding: 7px 18px;
    border-radius: 8px;
    border: none;
    background: transparent;
    color: #666;
    font-size: 12px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    transition: all .15s;
}
.pay-mode-btn:hover { color: #aaa; }
.pay-mode-btn.active { background: #D4AF37; color: #000; }

/* ---- Tabs ---- */
.pay-tabs { display: flex; gap: 2px; background: #0a0a0a; border-radius: 10px; padding: 3px; }
.pay-tab {
    padding: 6px 16px;
    border-radius: 8px;
    border: none;
    background: transparent;
    color: #555;
    font-size: 11px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    transition: all .15s;
    white-space: nowrap;
}
.pay-tab:hover { color: #999; }
.pay-tab.active { background: rgba(212,175,55,.12); color: #D4AF37; }

/* ---- Form grid ---- */
.pay-form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 14px;
    margin-bottom: 14px;
}
.pay-field {}
.pay-field label {
    display: block;
    font-size: 10px;
    font-weight: 600;
    color: #555;
    text-transform: uppercase;
    letter-spacing: .7px;
    margin-bottom: 5px;
}
.pay-field input,
.pay-field select,
.pay-field textarea {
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
.pay-field input:focus, .pay-field select:focus {
    border-color: #D4AF37;
    outline: none;
    box-shadow: 0 0 0 2px rgba(212,175,55,.1);
}
.pay-field input[type="file"] {
    display: none;
}

/* Custom file upload zone */
.pay-upload-zone {
    border: 2px dashed #2a2a2a;
    border-radius: 12px;
    padding: 24px 16px;
    text-align: center;
    cursor: pointer;
    transition: all .2s;
    background: #0a0a0a;
    position: relative;
}
.pay-upload-zone:hover, .pay-upload-zone.dragover {
    border-color: #D4AF37;
    background: rgba(212,175,55,.03);
}
.pay-upload-zone.has-file {
    border-color: #34d399;
    background: rgba(16,185,129,.03);
}
.pay-upload-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: rgba(212,175,55,.08);
    margin: 0 auto 10px;
    color: #D4AF37;
    transition: all .2s;
}
.pay-upload-zone.has-file .pay-upload-icon {
    background: rgba(16,185,129,.1);
    color: #34d399;
}
.pay-upload-text {
    font-size: 13px;
    color: #777;
    line-height: 1.5;
}
.pay-upload-text strong {
    color: #D4AF37;
    font-weight: 600;
}
.pay-upload-zone.has-file .pay-upload-text strong {
    color: #34d399;
}
.pay-upload-hint {
    font-size: 11px;
    color: #444;
    margin-top: 4px;
}
.pay-upload-file-info {
    display: none;
    align-items: center;
    gap: 8px;
    margin-top: 10px;
    padding: 8px 12px;
    background: rgba(255,255,255,.03);
    border-radius: 8px;
    border: 1px solid #1e1e1e;
}
.pay-upload-zone.has-file .pay-upload-file-info { display: flex; }
.pay-file-name {
    font-size: 12px;
    color: #ccc;
    flex: 1;
    min-width: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.pay-file-size {
    font-size: 11px;
    color: #555;
    flex-shrink: 0;
}
.pay-file-remove {
    background: none;
    border: none;
    color: #666;
    cursor: pointer;
    padding: 2px;
    transition: color .12s;
    flex-shrink: 0;
}
.pay-file-remove:hover { color: #f87171; }

/* Upload form card enhanced */
.pay-upload-card {
    position: relative;
    overflow: hidden;
}
.pay-upload-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, #D4AF37, #f59e0b, #D4AF37);
    opacity: .5;
}

/* Stats bar for user */
.pay-stats-bar {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 12px;
}
.pay-stat-card {
    background: linear-gradient(135deg, #131313 0%, #0f0f0f 100%);
    border: 1px solid #1c1c1c;
    border-radius: 12px;
    padding: 16px 18px;
    display: flex;
    align-items: center;
    gap: 12px;
}
.pay-stat-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
}
.pay-stat-icon.gold { background: rgba(212,175,55,.1); color: #D4AF37; }
.pay-stat-icon.red { background: rgba(239,68,68,.1); color: #f87171; }
.pay-stat-icon.green { background: rgba(16,185,129,.1); color: #34d399; }
.pay-stat-val { font-size: 20px; font-weight: 800; color: #f0f0f0; letter-spacing: -.5px; }
.pay-stat-label { font-size: 11px; color: #666; margin-top: 1px; }

/* File preview in admin confirmations */
.pay-file-preview {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    background: rgba(96,165,250,.05);
    border: 1px solid rgba(96,165,250,.12);
    border-radius: 8px;
    color: #60a5fa;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: all .12s;
    text-decoration: none;
}
.pay-file-preview:hover { background: rgba(96,165,250,.1); border-color: rgba(96,165,250,.25); }
.pay-field-wide { grid-column: 1 / -1; }
.pay-actions { display: flex; gap: 10px; align-items: center; margin-top: 4px; }

/* ---- Members list ---- */
.pay-members {
    max-height: 180px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 4px;
    padding: 8px;
    border-radius: 10px;
    border: 1px solid #1a1a1a;
    background: #0a0a0a;
}
.pay-member-check {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 5px 8px;
    border-radius: 7px;
    font-size: 12px;
    color: #ccc;
    cursor: pointer;
    transition: background .1s;
}
.pay-member-check:hover { background: rgba(255,255,255,.03); }
.pay-member-check input[type="checkbox"] { accent-color: #D4AF37; }
.pay-member-check small { color: #555; }

/* ---- Filters ---- */
.pay-filters {
    display: flex;
    gap: 10px;
    align-items: end;
    margin-bottom: 14px;
    flex-wrap: wrap;
}
.pay-filters input {
    padding: 8px 12px;
    border-radius: 10px;
    border: 1px solid #222;
    background: #0a0a0a;
    color: #ddd;
    font-size: 12px;
    font-family: inherit;
    min-width: 220px;
}
.pay-filters input:focus { border-color: #D4AF37; outline: none; }

/* ---- Buttons ---- */
.pay-btn {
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
.pay-btn-gold { background: #D4AF37; color: #000; }
.pay-btn-gold:hover { filter: brightness(1.12); box-shadow: 0 2px 12px rgba(212,175,55,.25); }
.pay-btn-ghost { background: rgba(255,255,255,.04); color: #888; border: 1px solid #222; }
.pay-btn-ghost:hover { border-color: #444; color: #ddd; }
.pay-btn-sm { height: 28px; padding: 0 10px; font-size: 11px; border-radius: 7px; }
.pay-btn-approve { background: rgba(34,197,94,.08); color: #4ade80; border: 1px solid rgba(34,197,94,.2); }
.pay-btn-approve:hover { background: rgba(34,197,94,.15); border-color: rgba(34,197,94,.35); }
.pay-btn-danger { background: rgba(239,68,68,.06); color: #f87171; border: 1px solid rgba(239,68,68,.2); }
.pay-btn-danger:hover { background: rgba(239,68,68,.12); border-color: rgba(239,68,68,.35); }
.pay-btn-view { background: rgba(96,165,250,.06); color: #60a5fa; border: 1px solid rgba(96,165,250,.2); }
.pay-btn-view:hover { background: rgba(96,165,250,.12); border-color: rgba(96,165,250,.35); }

/* ---- Payment items ---- */
.pay-list { display: flex; flex-direction: column; gap: 8px; }
.pay-item {
    background: #111;
    border: 1px solid #1a1a1a;
    border-radius: 12px;
    padding: 16px 18px;
    transition: border-color .15s;
}
.pay-item:hover { border-color: #252525; }
.pay-item-hd {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 6px;
}
.pay-user { font-weight: 700; font-size: 14px; color: #eee; }
.pay-user-email { font-size: 12px; color: #555; margin-left: 4px; }
.pay-amount { font-weight: 700; font-size: 15px; color: #D4AF37; white-space: nowrap; }
.pay-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 6px 14px;
    font-size: 12px;
    color: #555;
    margin-bottom: 6px;
    align-items: center;
}
.pay-meta svg { vertical-align: -1px; margin-right: 2px; }
.pay-status {
    display: inline-flex;
    align-items: center;
    padding: 2px 10px;
    border-radius: 7px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.pay-status-pending { background: rgba(245,158,11,.1); color: #f59e0b; }
.pay-status-paid { background: rgba(34,197,94,.1); color: #4ade80; }
.pay-status-overdue { background: rgba(239,68,68,.1); color: #f87171; }
.pay-status-approved { background: rgba(34,197,94,.1); color: #4ade80; }
.pay-status-rejected { background: rgba(239,68,68,.1); color: #f87171; }
.pay-desc { font-size: 12px; color: #666; margin-top: 4px; }
.pay-note { font-size: 12px; color: #888; margin-top: 6px; padding: 8px 12px; border-radius: 8px; background: rgba(255,255,255,.02); border-left: 3px solid #D4AF37; }
.pay-item-actions { display: flex; gap: 6px; margin-top: 10px; flex-wrap: wrap; }

/* ---- Status bar ---- */
.pay-flash {
    padding: 10px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    display: none;
}
.pay-flash.success { background: rgba(34,197,94,.08); color: #4ade80; border: 1px solid rgba(34,197,94,.15); display: block; }
.pay-flash.error { background: rgba(239,68,68,.08); color: #f87171; border: 1px solid rgba(239,68,68,.15); display: block; }
.pay-inline-status { font-size: 12px; color: #888; }
.pay-muted { color: #444; font-size: 13px; padding: 20px 0; text-align: center; }
.pay-error-text { color: #f87171; font-size: 13px; padding: 20px 0; text-align: center; }

/* ---- Mobile ---- */
@media (max-width: 768px) {
    .pay-card { padding: 16px; }
    .pay-card-hd { flex-direction: column; align-items: flex-start; }
    .pay-form-grid { grid-template-columns: 1fr; }
    .pay-item-hd { flex-direction: column; align-items: flex-start; gap: 4px; }
    .pay-amount { font-size: 14px; }
    .pay-filters { flex-direction: column; }
    .pay-filters input { min-width: 100%; }
}
@media (max-width: 480px) {
    .pay-mode-btn { padding: 6px 12px; font-size: 11px; }
    .pay-tab { padding: 5px 10px; font-size: 10px; }
    .pay-btn { height: 30px; padding: 0 12px; font-size: 11px; }
}
</style>
@endpush

@section('content')
<div class="pay-page">
    <div id="msc-pay-status" class="pay-flash"></div>

    @if(auth()->user()->role === 'msc_admin' || auth()->user()->role === 'msc_moderator')

    {{-- Generate payment form --}}
    <div class="pay-card">
        <div class="pay-card-hd">
            <h3 class="pay-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2" stroke-linecap="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                Generuj płatność
            </h3>
        </div>
        <div class="pay-mode">
            <button type="button" class="pay-mode-btn active" data-mode="single">Dla użytkownika</button>
            <button type="button" class="pay-mode-btn" data-mode="group">Dla grupy</button>
        </div>
        <form id="msc-gen-form" autocomplete="off" style="margin-top: 16px;">
            <div id="gen-single-picker" class="pay-form-grid">
                <div class="pay-field">
                    <label for="gen-user">Użytkownik</label>
                    <select id="gen-user"><option value="">Wybierz użytkownika...</option></select>
                </div>
            </div>
            <div id="gen-group-picker" class="pay-form-grid" style="display:none;">
                <div class="pay-field">
                    <label for="gen-group">Grupa</label>
                    <select id="gen-group"><option value="">Wybierz grupę...</option></select>
                </div>
                <div class="pay-field">
                    <label>Członkowie grupy</label>
                    <div id="gen-group-members" class="pay-members">
                        <span class="pay-muted" style="padding:4px 0">Wybierz grupę</span>
                    </div>
                </div>
            </div>
            <div class="pay-form-grid">
                <div class="pay-field">
                    <label for="gen-amount">Kwota (PLN)</label>
                    <input type="number" id="gen-amount" placeholder="np. 150" required min="0.01" max="99999" step="0.01">
                </div>
                <div class="pay-field">
                    <label for="gen-due">Termin płatności</label>
                    <input type="date" id="gen-due">
                </div>
                <div class="pay-field">
                    <label for="gen-period">Okres</label>
                    <input type="text" id="gen-period" placeholder="np. Kwiecień 2026" maxlength="100">
                </div>
            </div>
            <div class="pay-form-grid">
                <div class="pay-field pay-field-wide">
                    <label for="gen-desc">Opis (opcjonalnie)</label>
                    <input type="text" id="gen-desc" placeholder="np. Opłata miesięczna" maxlength="500">
                </div>
            </div>
            <div class="pay-actions">
                <button type="submit" class="pay-btn pay-btn-gold">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Generuj płatność
                </button>
                <span id="msc-gen-status" class="pay-inline-status"></span>
            </div>
        </form>
    </div>

    {{-- Generated payments list --}}
    <div class="pay-card">
        <div class="pay-card-hd">
            <h3 class="pay-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                Wygenerowane płatności
            </h3>
            <div class="pay-tabs">
                <button type="button" class="pay-tab pay-gen-tab active" data-status="">Wszystkie</button>
                <button type="button" class="pay-tab pay-gen-tab" data-status="pending">Nieopłacone</button>
                <button type="button" class="pay-tab pay-gen-tab" data-status="paid">Opłacone</button>
            </div>
        </div>
        <div class="pay-filters">
            <div class="pay-field" style="margin:0">
                <label for="gen-filter-search">Szukaj użytkownika</label>
                <input type="text" id="gen-filter-search" placeholder="Email, imię lub nazwisko..." autocomplete="off">
            </div>
            <button type="button" id="gen-filter-reset" class="pay-btn pay-btn-ghost pay-btn-sm">Resetuj</button>
        </div>
        <div id="msc-gen-list" class="pay-list">
            <p class="pay-muted">Ładowanie...</p>
        </div>
    </div>

    {{-- Confirmations --}}
    <div class="pay-card">
        <div class="pay-card-hd">
            <h3 class="pay-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2" stroke-linecap="round"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                Potwierdzenia przelewów
            </h3>
            <div class="pay-tabs">
                <button type="button" class="pay-tab pay-conf-tab active" data-status="pending">Oczekujące</button>
                <button type="button" class="pay-tab pay-conf-tab" data-status="approved">Zatwierdzone</button>
                <button type="button" class="pay-tab pay-conf-tab" data-status="rejected">Odrzucone</button>
            </div>
        </div>
        <div id="msc-admin-confirmations" class="pay-list">
            <p class="pay-muted">Ładowanie...</p>
        </div>
    </div>

    @else
    {{-- ==================== USER VIEW ==================== --}}

    {{-- Stats bar --}}
    <div class="pay-stats-bar">
        <div class="pay-stat-card">
            <div class="pay-stat-icon red">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
            </div>
            <div>
                <div class="pay-stat-val" id="pay-stat-pending">—</div>
                <div class="pay-stat-label">Do opłacenia</div>
            </div>
        </div>
        <div class="pay-stat-card">
            <div class="pay-stat-icon gold">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
            </div>
            <div>
                <div class="pay-stat-val" id="pay-stat-amount">—</div>
                <div class="pay-stat-label">Łączna kwota</div>
            </div>
        </div>
        <div class="pay-stat-card">
            <div class="pay-stat-icon green">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div>
                <div class="pay-stat-val" id="pay-stat-confirmed">—</div>
                <div class="pay-stat-label">Wysłane potwierdzenia</div>
            </div>
        </div>
    </div>

    <div class="pay-card">
        <h3 class="pay-title" style="margin-bottom:16px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2" stroke-linecap="round"><rect x="1" y="4" width="22" height="16" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
            Moje płatności do opłacenia
        </h3>
        <div id="msc-my-assigned" class="pay-list">
            <p class="pay-muted">Ładowanie...</p>
        </div>
    </div>

    <div class="pay-card pay-upload-card">
        <h3 class="pay-title" style="margin-bottom:18px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            Wyślij potwierdzenie płatności
        </h3>
        <form id="msc-upload-form" enctype="multipart/form-data">
            <div class="pay-form-grid">
                <div class="pay-field">
                    <label for="pay-amount">Kwota (PLN)</label>
                    <input type="number" id="pay-amount" name="amount" placeholder="np. 150" required min="1" max="99999" step="0.01">
                </div>
                <div class="pay-field">
                    <label>Potwierdzenie (zdjęcie/PDF)</label>
                    <div class="pay-upload-zone" id="pay-upload-zone">
                        <input type="file" id="pay-file" name="file" accept=".jpg,.jpeg,.png,.pdf">
                        <div class="pay-upload-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                        </div>
                        <div class="pay-upload-text">
                            <strong>Kliknij lub przeciągnij plik</strong><br>
                            <span class="pay-upload-hint">JPG, PNG lub PDF · max 10MB</span>
                        </div>
                        <div class="pay-upload-file-info">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            <span class="pay-file-name"></span>
                            <span class="pay-file-size"></span>
                            <button type="button" class="pay-file-remove" title="Usuń plik">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pay-form-grid">
                <div class="pay-field pay-field-wide">
                    <label for="pay-description">Opis (opcjonalnie)</label>
                    <input type="text" id="pay-description" name="description" placeholder="np. Za kwiecień 2026" maxlength="500">
                </div>
            </div>
            <div class="pay-actions">
                <button type="submit" class="pay-btn pay-btn-gold">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Wyślij potwierdzenie
                </button>
                <span id="msc-upload-status" class="pay-inline-status"></span>
            </div>
        </form>
    </div>

    <div class="pay-card">
        <h3 class="pay-title" style="margin-bottom:16px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Historia potwierdzeń
        </h3>
        <div id="msc-my-history" class="pay-list">
            <p class="pay-muted">Ładowanie...</p>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
(function(){
    const CSRF = '{{ csrf_token() }}';
    const API  = '/api/';
    const IS_ADMIN = {{ auth()->user()->role === 'msc_admin' || auth()->user()->role === 'msc_moderator' ? 'true' : 'false' }};

    const statusBar = document.getElementById('msc-pay-status');

    function flash(msg, type) {
        statusBar.textContent = msg;
        statusBar.className = 'pay-flash' + (type ? ' ' + type : '');
        statusBar.style.display = 'block';
        setTimeout(() => { statusBar.style.display = 'none'; }, 5000);
    }

    function esc(t) { const d = document.createElement('div'); d.textContent = t; return d.innerHTML; }

    async function api(path, opts = {}) {
        const o = Object.assign({ headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } }, opts);
        const res = await fetch(API + path, o);
        if (!res.ok) {
            let m = 'HTTP ' + res.status;
            try { const j = await res.json(); if (j.message) m = j.message; } catch {}
            throw new Error(m);
        }
        return res.json();
    }

    async function apiJSON(path, body, method = 'POST') {
        return api(path, {
            method,
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
            body: JSON.stringify(body)
        });
    }

    function statusLabel(s) {
        return { pending: 'Nieopłacone', paid: 'Opłacone', overdue: 'Zaległe' }[s] || s;
    }
    function confStatusLabel(s) {
        return { pending: 'Oczekuje', approved: 'Zatwierdzone', rejected: 'Odrzucone' }[s] || s;
    }

    // ================== ADMIN ==================
    if (IS_ADMIN) {
        let allUsersData = [], allGroupsData = [];
        let genMode = 'single';
        let genStatusFilter = '';
        let genSearchFilter = '';
        let allGenPayments = [];
        let confTab = 'pending';

        // --- Load users & groups for generator ---
        async function loadUsersGroups() {
            try {
                const data = await api('payments/users-with-groups');
                allUsersData = data.users || [];
                allGroupsData = data.groups || [];

                const userSel = document.getElementById('gen-user');
                userSel.innerHTML = '<option value="">Wybierz użytkownika...</option>' +
                    allUsersData.map(u => `<option value="${u.id}">${u.name} (${esc(u.email)})</option>`).join('');

                const grpSel = document.getElementById('gen-group');
                grpSel.innerHTML = '<option value="">Wybierz grupę...</option>' +
                    allGroupsData.map(g => `<option value="${g.id}">${esc(g.name)}</option>`).join('');
            } catch (e) { flash('Błąd ładowania użytkowników: ' + e.message, 'error'); }
        }

        // --- Mode toggle ---
        document.querySelectorAll('.pay-mode-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.pay-mode-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                genMode = btn.dataset.mode;
                document.getElementById('gen-single-picker').style.display = genMode === 'single' ? '' : 'none';
                document.getElementById('gen-group-picker').style.display = genMode === 'group' ? '' : 'none';
            });
        });

        // --- Group change → show members ---
        document.getElementById('gen-group')?.addEventListener('change', function() {
            const gid = parseInt(this.value);
            const box = document.getElementById('gen-group-members');
            if (!gid) { box.innerHTML = '<span class="pay-muted" style="padding:4px 0">Wybierz grupę</span>'; return; }
            const members = allUsersData.filter(u => u.groups.some(g => g.id === gid));
            if (!members.length) { box.innerHTML = '<span class="pay-muted" style="padding:4px 0">Brak członków w tej grupie</span>'; return; }
            box.innerHTML = members.map(u =>
                `<label class="pay-member-check"><input type="checkbox" value="${u.id}" checked> ${esc(u.name)} <small style="color:#555">(${esc(u.email)})</small></label>`
            ).join('');
        });

        // --- Generate form submit ---
        document.getElementById('msc-gen-form')?.addEventListener('submit', async e => {
            e.preventDefault();
            const amount = parseFloat(document.getElementById('gen-amount').value);
            const due = document.getElementById('gen-due').value || null;
            const period = document.getElementById('gen-period').value.trim() || null;
            const desc = document.getElementById('gen-desc').value.trim() || null;
            const statusEl = document.getElementById('msc-gen-status');

            if (!amount || amount <= 0) { statusEl.textContent = 'Podaj kwotę.'; return; }

            try {
                if (genMode === 'single') {
                    const uid = document.getElementById('gen-user').value;
                    if (!uid) { statusEl.textContent = 'Wybierz użytkownika.'; return; }
                    await apiJSON('payments/generate', { user_id: parseInt(uid), amount, due_date: due, period_label: period, description: desc });
                    flash('Płatność wygenerowana!', 'success');
                } else {
                    const checks = document.querySelectorAll('#gen-group-members input[type=checkbox]:checked');
                    const ids = Array.from(checks).map(c => parseInt(c.value));
                    if (!ids.length) { statusEl.textContent = 'Zaznacz co najmniej jednego użytkownika.'; return; }
                    const res = await apiJSON('payments/generate-bulk', { user_ids: ids, amount, due_date: due, period_label: period, description: desc });
                    flash(res.message || 'Wygenerowano!', 'success');
                }
                statusEl.textContent = '';
                document.getElementById('msc-gen-form').reset();
                loadGenerated();
            } catch (err) {
                statusEl.textContent = '❌ ' + err.message;
            }
        });

        // --- Load generated payments ---
        async function loadGenerated() {
            const list = document.getElementById('msc-gen-list');
            list.innerHTML = '<p class="pay-muted">Ładowanie...</p>';
            try {
                const url = 'payments/generated' + (genStatusFilter ? '?status=' + genStatusFilter : '');
                allGenPayments = await api(url);
                renderGenerated();
            } catch (e) {
                list.innerHTML = `<p class="pay-error-text">Błąd: ${e.message}</p>`;
            }
        }

        function renderGenerated() {
            const list = document.getElementById('msc-gen-list');
            let data = allGenPayments;
            if (genSearchFilter) {
                const s = genSearchFilter.toLowerCase();
                data = data.filter(p =>
                    (p.user_name && p.user_name.toLowerCase().includes(s)) ||
                    (p.user_email && p.user_email.toLowerCase().includes(s))
                );
            }
            if (!data.length) {
                list.innerHTML = '<p class="pay-muted">Brak płatności.</p>';
                return;
            }
            list.innerHTML = data.map(p => {
                const sc = 'pay-status pay-status-' + p.status;
                return `
                <div class="pay-item" data-id="${p.id}">
                    <div class="pay-item-hd">
                        <div>
                            <span class="pay-user">${esc(p.user_name)}</span>
                            <span class="pay-user-email">(${esc(p.user_email)})</span>
                        </div>
                        <span class="pay-amount">${parseFloat(p.amount).toFixed(2)} PLN</span>
                    </div>
                    <div class="pay-meta">
                        <span class="${sc}">${statusLabel(p.status)}</span>
                        ${p.period_label ? `<span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/></svg>${esc(p.period_label)}</span>` : ''}
                        ${p.due_date ? `<span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>Termin: ${p.due_date}</span>` : ''}
                        <span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>Utworzono: ${p.created_at}</span>
                        ${p.paid_at ? `<span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>Opłacono: ${p.paid_at}</span>` : ''}
                    </div>
                    ${p.description ? `<div class="pay-desc">${esc(p.description)}</div>` : ''}
                    ${p.status === 'pending' ? `
                    <div class="pay-item-actions">
                        <button type="button" class="pay-btn pay-btn-sm pay-btn-approve" data-gen-act="paid"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>Oznacz opłacone</button>
                        <button type="button" class="pay-btn pay-btn-sm pay-btn-danger" data-gen-act="delete"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>Usuń</button>
                    </div>` : ''}
                </div>`;
            }).join('');
        }

        // --- Gen tabs ---
        document.querySelectorAll('.pay-gen-tab').forEach(tab => {
            tab.addEventListener('click', () => {
                document.querySelectorAll('.pay-gen-tab').forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                genStatusFilter = tab.dataset.status;
                loadGenerated();
            });
        });

        // --- Gen search ---
        document.getElementById('gen-filter-search')?.addEventListener('input', function() {
            genSearchFilter = this.value;
            renderGenerated();
        });
        document.getElementById('gen-filter-reset')?.addEventListener('click', () => {
            document.getElementById('gen-filter-search').value = '';
            genSearchFilter = '';
            renderGenerated();
        });

        // --- Gen actions (mark paid / delete) ---
        document.getElementById('msc-gen-list')?.addEventListener('click', async e => {
            const item = e.target.closest('.pay-item');
            if (!item) return;
            const id = item.dataset.id;
            const act = e.target.dataset.genAct;
            if (!act) return;

            if (act === 'paid') {
                if (!confirm('Oznaczyć tę płatność jako opłaconą?')) return;
                try {
                    await apiJSON('payments/generated/' + id + '/paid', {});
                    flash('Oznaczono jako opłacone.', 'success');
                    loadGenerated();
                } catch (err) { flash('Błąd: ' + err.message, 'error'); }
            } else if (act === 'delete') {
                if (!confirm('Usunąć tę płatność?')) return;
                try {
                    await api('payments/generated/' + id, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
                    flash('Płatność usunięta.', 'success');
                    loadGenerated();
                } catch (err) { flash('Błąd: ' + err.message, 'error'); }
            }
        });

        // === Confirmations (existing) ===
        const adminList = document.getElementById('msc-admin-confirmations');
        const confTabs = document.querySelectorAll('.pay-conf-tab');

        async function loadConfirmations() {
            if (!adminList) return;
            adminList.innerHTML = '<p class="pay-muted">Ładowanie...</p>';
            try {
                const data = await api('payments/confirmations?status=' + confTab);
                if (!data.length) { adminList.innerHTML = '<p class="pay-muted">Brak potwierdzeń.</p>'; return; }
                adminList.innerHTML = data.map(c => {
                    const sc = 'pay-status pay-status-' + c.status;
                    return `
                    <div class="pay-item" data-id="${c.id}">
                        <div class="pay-item-hd">
                            <div>
                                <span class="pay-user">${esc(c.user_name)}</span>
                                <span class="pay-user-email">(${esc(c.user_email)})</span>
                            </div>
                            <span class="pay-amount">${parseFloat(c.amount).toFixed(2)} PLN</span>
                        </div>
                        <div class="pay-meta">
                            <span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>${c.created_at}</span>
                            <span class="${sc}">${confStatusLabel(c.status)}</span>
                            ${c.reviewed_by_name ? `<span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>${esc(c.reviewed_by_name)}</span>` : ''}
                        </div>
                        ${c.description ? `<div class="pay-desc">${esc(c.description)}</div>` : ''}
                        ${c.admin_note ? `<div class="pay-note"><strong>Uwagi:</strong> ${esc(c.admin_note)}</div>` : ''}
                        ${c.status === 'pending' ? `
                        <div class="pay-item-actions">
                            ${c.file_path ? `<a href="/storage/${c.file_path}" target="_blank" class="pay-file-preview"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>Potwierdzenie</a>` : ''}
                            <button type="button" class="pay-btn pay-btn-sm pay-btn-approve" data-conf-act="approve"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>Zatwierdź</button>
                            <button type="button" class="pay-btn pay-btn-sm pay-btn-danger" data-conf-act="reject"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>Odrzuć</button>
                        </div>` : (c.file_path ? `<div class="pay-item-actions"><a href="/storage/${c.file_path}" target="_blank" class="pay-file-preview"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>Potwierdzenie</a></div>` : '')}
                    </div>`;
                }).join('');
            } catch (e) { adminList.innerHTML = `<p class="pay-error-text">Błąd: ${e.message}</p>`; }
        }

        confTabs.forEach(t => t.addEventListener('click', () => {
            confTabs.forEach(b => b.classList.remove('active'));
            t.classList.add('active');
            confTab = t.dataset.status;
            loadConfirmations();
        }));

        adminList?.addEventListener('click', async e => {
            const item = e.target.closest('.pay-item');
            if (!item) return;
            const id = item.dataset.id;
            const act = e.target.dataset.confAct;
            if (!act) return;

            if (act === 'approve') {
                if (!confirm('Zatwierdzić tę płatność?')) return;
                try {
                    await apiJSON('payments/confirmations/' + id + '/approve', {});
                    flash('Zatwierdzone!', 'success');
                    loadConfirmations();
                } catch (err) { flash('Błąd: ' + err.message, 'error'); }
            } else if (act === 'reject') {
                const note = prompt('Podaj powód odrzucenia:');
                if (!note) return;
                try {
                    await apiJSON('payments/confirmations/' + id + '/reject', { admin_note: note });
                    flash('Odrzucone.', 'success');
                    loadConfirmations();
                } catch (err) { flash('Błąd: ' + err.message, 'error'); }
            }
        });

        // --- Init admin ---
        loadUsersGroups();
        loadGenerated();
        loadConfirmations();

    } else {
        // ================== USER ==================
        const assignedList = document.getElementById('msc-my-assigned');
        const historyList = document.getElementById('msc-my-history');
        const uploadForm = document.getElementById('msc-upload-form');
        const uploadStatus = document.getElementById('msc-upload-status');

        // --- Custom file upload zone ---
        const uploadZone = document.getElementById('pay-upload-zone');
        const fileInput = document.getElementById('pay-file');
        const fileName = uploadZone?.querySelector('.pay-file-name');
        const fileSize = uploadZone?.querySelector('.pay-file-size');
        const fileRemove = uploadZone?.querySelector('.pay-file-remove');

        function formatBytes(bytes) {
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1048576) return (bytes/1024).toFixed(1) + ' KB';
            return (bytes/1048576).toFixed(1) + ' MB';
        }

        function updateFileDisplay() {
            if (!uploadZone || !fileInput) return;
            const file = fileInput.files[0];
            if (file) {
                uploadZone.classList.add('has-file');
                if(fileName) fileName.textContent = file.name;
                if(fileSize) fileSize.textContent = formatBytes(file.size);
            } else {
                uploadZone.classList.remove('has-file');
                if(fileName) fileName.textContent = '';
                if(fileSize) fileSize.textContent = '';
            }
        }

        if (uploadZone && fileInput) {
            uploadZone.addEventListener('click', (e) => {
                if (e.target.closest('.pay-file-remove')) return;
                fileInput.click();
            });
            fileInput.addEventListener('change', updateFileDisplay);

            uploadZone.addEventListener('dragover', (e) => { e.preventDefault(); uploadZone.classList.add('dragover'); });
            uploadZone.addEventListener('dragleave', () => { uploadZone.classList.remove('dragover'); });
            uploadZone.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadZone.classList.remove('dragover');
                if (e.dataTransfer.files.length) {
                    fileInput.files = e.dataTransfer.files;
                    updateFileDisplay();
                }
            });
        }
        if (fileRemove) {
            fileRemove.addEventListener('click', (e) => {
                e.stopPropagation();
                if(fileInput) { fileInput.value = ''; updateFileDisplay(); }
            });
        }

        // --- Load my assigned payments ---
        async function loadAssigned() {
            if (!assignedList) return;
            assignedList.innerHTML = '<p class="pay-muted">Ładowanie...</p>';
            try {
                const data = await api('payments/generated?status=pending');
                const statPending = document.getElementById('pay-stat-pending');
                const statAmount = document.getElementById('pay-stat-amount');
                if (statPending) statPending.textContent = data.length;
                if (statAmount) {
                    const total = data.reduce((s, p) => s + parseFloat(p.amount || 0), 0);
                    statAmount.textContent = total.toFixed(0) + ' zł';
                }
                if (!data.length) { assignedList.innerHTML = '<p class="pay-muted">Brak płatności do opłacenia. 🎉</p>'; return; }
                assignedList.innerHTML = data.map(p => {
                    const sc = 'pay-status pay-status-' + p.status;
                    return `
                    <div class="pay-item">
                        <div class="pay-item-hd">
                            <span class="pay-amount">${parseFloat(p.amount).toFixed(2)} PLN</span>
                            <span class="${sc}">${statusLabel(p.status)}</span>
                        </div>
                        <div class="pay-meta">
                            ${p.period_label ? `<span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/></svg>${esc(p.period_label)}</span>` : ''}
                            ${p.due_date ? `<span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>Termin: ${p.due_date}</span>` : ''}
                            <span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>${p.created_at}</span>
                        </div>
                        ${p.description ? `<div class="pay-desc">${esc(p.description)}</div>` : ''}
                    </div>`;
                }).join('');
            } catch (e) { assignedList.innerHTML = `<p class="pay-error-text">Błąd: ${e.message}</p>`; }
        }

        // --- Load my confirmation history ---
        async function loadHistory() {
            if (!historyList) return;
            historyList.innerHTML = '<p class="pay-muted">Ładowanie...</p>';
            try {
                const data = await api('payments/history');
                const statConfirmed = document.getElementById('pay-stat-confirmed');
                if (statConfirmed) statConfirmed.textContent = data.length;
                if (!data.length) { historyList.innerHTML = '<p class="pay-muted">Brak historii.</p>'; return; }
                historyList.innerHTML = data.map(c => {
                    const sc = 'pay-status pay-status-' + c.status;
                    return `
                    <div class="pay-item">
                        <div class="pay-item-hd">
                            <span class="pay-amount">${parseFloat(c.amount).toFixed(2)} PLN</span>
                            <span class="${sc}">${confStatusLabel(c.status)}</span>
                        </div>
                        <div class="pay-meta">
                            <span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>Wysłano: ${c.created_at}</span>
                            ${c.reviewed_at ? `<span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>Rozpatrzone: ${c.reviewed_at}</span>` : ''}
                        </div>
                        ${c.description ? `<div class="pay-desc">${esc(c.description)}</div>` : ''}
                        ${c.admin_note ? `<div class="pay-note"><strong>Uwagi admina:</strong> ${esc(c.admin_note)}</div>` : ''}
                    </div>`;
                }).join('');
            } catch (e) { historyList.innerHTML = `<p class="pay-error-text">Błąd: ${e.message}</p>`; }
        }

        // --- Upload form ---
        uploadForm?.addEventListener('submit', async e => {
            e.preventDefault();
            uploadStatus.textContent = 'Wysyłanie...';
            try {
                const res = await fetch(API + 'payments/confirmations', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                    body: new FormData(uploadForm)
                });
                if (!res.ok) { const err = await res.json().catch(() => ({})); throw new Error(err.message || 'HTTP ' + res.status); }
                const data = await res.json();
                uploadStatus.textContent = '✓ ' + (data.message || 'Wysłano!');
                uploadForm.reset();
                updateFileDisplay();
                flash('Potwierdzenie wysłane!', 'success');
                loadHistory();
            } catch (err) {
                uploadStatus.textContent = '❌ ' + err.message;
            }
        });

        // --- Init user ---
        loadAssigned();
        loadHistory();
    }
})();
</script>
@endpush
