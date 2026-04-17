@extends('layouts.app')
@section('header', 'Plan zajęć')

@if(auth()->user()->isAdmin() || auth()->user()->isModerator())
    @section('breadcrumb-parent', 'Zarządzanie')
    @section('breadcrumb-parent-url', '/dashboard')
@else
    @section('breadcrumb-parent', 'Mój profil')
    @section('breadcrumb-parent-url', '/dashboard')
@endif

@push('styles')
<style>
    @media (max-width: 640px) {
        .content { min-height: 0 !important; flex: none !important; padding-bottom: 0 !important; }
    }
</style>
@endpush

@section('content')
<div class="cal">

    {{-- Admin quick-add collapsed behind toggle --}}
    @if(auth()->user()->isAdmin() || auth()->user()->isModerator())
    <div class="cal-topbar">
        <button type="button" class="cal-topbar-toggle" id="cal-qa-toggle">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>Szybkie dodawanie</span>
        </button>
        <form id="cal-quick-add" class="cal-qa-form" style="display:none;">
            <div class="cal-qa-row">
                <div class="cal-qa-field cal-qa-field--group">
                    <label class="cal-qa-label">Grupa</label>
                    <div class="cal-group-wrap">
                        <input type="text" id="cal-qa-group-search" placeholder="Szukaj grupy..." autocomplete="off">
                        <input type="hidden" id="cal-qa-group-id" name="group_id" required>
                        <div id="cal-qa-group-dd" class="cal-group-dropdown"></div>
                    </div>
                </div>
                <div class="cal-qa-field">
                    <label class="cal-qa-label">Data</label>
                    <input type="date" id="cal-qa-date" name="date" required>
                </div>
                <div class="cal-qa-field cal-qa-field--time">
                    <label class="cal-qa-label">Od — Do</label>
                    <div class="cal-qa-times">
                        <input type="time" id="cal-qa-from" name="from" required value="18:00">
                        <span class="cal-qa-sep">—</span>
                        <input type="time" id="cal-qa-to" name="to" required value="19:00">
                    </div>
                </div>
            </div>
            <div class="cal-qa-actions">
                <button type="submit" class="cal-add-btn">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Dodaj sesję
                </button>
                <span class="cal-add-status" id="cal-qa-status"></span>
            </div>
        </form>
    </div>
    @endif

    {{-- Navigation toolbar --}}
    <div class="cal-toolbar">
        <div class="cal-toolbar-left">
            <div class="cal-nav">
                <button type="button" class="cal-nav-btn" data-nav="prev" aria-label="Wstecz">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
                <button type="button" class="cal-today-btn" data-nav="today">Dziś</button>
                <button type="button" class="cal-nav-btn" data-nav="next" aria-label="Dalej">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </div>
            <span class="cal-range" id="cal-range">—</span>
        </div>
        <div class="cal-toolbar-right">
            @if(isset($children) && $children->count() > 1)
            <div class="cal-child-filter" id="cal-child-filter">
                <button type="button" class="cal-child-btn is-active" data-child-id="">Wszystkie</button>
                @foreach($children as $child)
                <button type="button" class="cal-child-btn" data-child-id="{{ $child->id }}">{{ $child->first_name }}</button>
                @endforeach
            </div>
            @endif
            <div class="cal-views" role="group" aria-label="Widok">
                <button type="button" class="cal-view-btn" data-mode="day">Dzień</button>
                <button type="button" class="cal-view-btn is-active" data-mode="week">Tydzień</button>
                <button type="button" class="cal-view-btn" data-mode="month">Miesiąc</button>
            </div>
        </div>
    </div>

    {{-- Calendar grid --}}
    <div class="cal-body">
        <div class="cal-grid" id="cal-grid"></div>
        <div class="cal-empty" id="cal-status"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.CAL_CFG = {
        root: '/api/',
        nonce: '{{ csrf_token() }}',
        canManage: {{ auth()->user()->isAdmin() || auth()->user()->isModerator() ? 1 : 0 }},
        hours: { from: 8, to: 20 },
        children: {!! isset($children) && $children->count() ? $children->map(fn($c) => ['id' => $c->id, 'name' => $c->first_name])->values()->toJson() : '[]' !!}
    };
    // Toggle quick-add form
    document.addEventListener('DOMContentLoaded', function() {
        var toggle = document.getElementById('cal-qa-toggle');
        var form = document.getElementById('cal-quick-add');
        if (toggle && form) {
            toggle.addEventListener('click', function() {
                var open = form.style.display !== 'none';
                form.style.display = open ? 'none' : 'flex';
                toggle.classList.toggle('is-open', !open);
            });
        }
    });
</script>
<script src="{{ asset('assets/schedule-new.js') }}?v={{ filemtime(public_path('assets/schedule-new.js')) }}"></script>
@endpush
