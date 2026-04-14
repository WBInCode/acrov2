@extends('layouts.app')
@section('header', 'Plan zajęć')

@section('content')
<div class="cal">

    @if(auth()->user()->isAdmin() || auth()->user()->isModerator())
    <div class="cal-topbar">
        <form id="cal-quick-add" style="display:contents;">
            <div class="cal-group-wrap">
                <input type="text" id="cal-qa-group-search" placeholder="Szukaj grupy..." autocomplete="off">
                <input type="hidden" id="cal-qa-group-id" name="group_id" required>
                <div id="cal-qa-group-dd" class="cal-group-dropdown"></div>
            </div>
            <input type="date" id="cal-qa-date" name="date" required>
            <input type="time" id="cal-qa-from" name="from" required value="18:00">
            <input type="time" id="cal-qa-to" name="to" required value="19:00">
            <button type="submit" class="cal-add-btn">+ Dodaj</button>
            <span class="cal-add-status" id="cal-qa-status"></span>
        </form>
    </div>
    @endif

    <div class="cal-toolbar">
        <div class="cal-nav">
            <button type="button" class="cal-nav-btn" data-nav="prev" aria-label="Wstecz">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <button type="button" class="cal-today-btn" data-nav="today">Dziś</button>
            <button type="button" class="cal-nav-btn" data-nav="next" aria-label="Dalej">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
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
</script>
<script src="{{ asset('assets/schedule-new.js') }}"></script>
@endpush
