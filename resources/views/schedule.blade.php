@extends('layouts.app')
@section('header', 'Plan zajęć')

@section('content')
<div class="msc-page-content">
<div class="msc-card" style="margin-bottom:16px;">

    <!-- Admin Controls Mock -->
    <form id="msc-sched-top-add" class="msc-inline-form"
        style="display:flex;flex-wrap:wrap;gap:8px;align-items:flex-end;margin:0 0 12px;">
        <select name="group_id" required style="min-width:160px;">
            <option>Grupa Akrobatyka</option>
            <option>Grupa Balet</option>
        </select>
        <input type="date" name="date" required style="min-width:140px;">
        <input type="time" name="from" required>
        <input type="time" name="to" required>
        <button type="button" class="msc-btn-primary">Dodaj</button>
        <span class="msc-status" data-status></span>
    </form>

    <div class="msc-sched-toolbar">
        <button type="button" class="msc-btn-outline msc-nav-btn" data-nav="prev" aria-label="Poprzedni">
            <span class="msc-nav-ico" aria-hidden="true">&lt;</span>
        </button>
        <span class="msc-sched-range" aria-live="polite">-</span>
        <button type="button" class="msc-btn-outline msc-nav-btn" data-nav="next" aria-label="Następny">
            <span class="msc-nav-ico" aria-hidden="true">&gt;</span>
        </button>
        <span class="msc-spacer"></span>
        <div class="msc-mode-switch" role="group" aria-label="Tryb widoku">
            <button type="button" class="msc-btn-outline msc-mode-btn" data-mode="day">Dzień</button>
            <button type="button" class="msc-btn-outline msc-mode-btn msc-active"
                data-mode="week">Tydzień</button>
        </div>
    </div>
</div>
<div class="msc-sched-wrapper">
    <div class="msc-sched-grid" id="msc-sched-grid" aria-label="Plan tygodnia" role="table"
        style="min-height: 400px; position: relative;">
        <!-- JS Grid -->
</div>
    <div id="msc-sched-status" class="msc-status" style="margin-top:12px;" aria-live="polite"></div>
</div>
</div>
@endsection

@push('scripts')
<script>
    window.MSC_SCHEDULE = {
        root: '/api/',
        nonce: '{{ csrf_token() }}',
        canManage: 1,
        workHours: { from: '08:00', to: '20:00' },
        defaultSessionLength: 60
    };
</script>
<script src="{{ asset('assets/schedule.js') }}"></script>
@endpush
