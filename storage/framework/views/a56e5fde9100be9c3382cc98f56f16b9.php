<?php $__env->startSection('header', 'Plan zajęć'); ?>

<?php $__env->startSection('content'); ?>
<div class="msc-page-content">
<div class="msc-card" style="margin-bottom:16px;">

    <?php if(auth()->user()->isAdmin() || auth()->user()->isModerator()): ?>
    <!-- Admin Controls -->
    <form id="msc-sched-top-add" class="msc-inline-form"
        style="display:flex;flex-wrap:wrap;gap:8px;align-items:flex-start;margin:0 0 12px;">
        <div style="position:relative;min-width:200px;">
            <input type="text" id="msc-new-group-search" placeholder="Wpisz nazwę grupy..." 
                   style="width:100%;background:#1a1a1a;border:1px solid #333;color:#fff;padding:8px;border-radius:4px;font-size:0.9rem;">
            <input type="hidden" id="msc-new-group" name="group_id" required>
            <div id="msc-group-search-results" style="display:none;position:absolute;top:100%;left:0;right:0;background:#1a1a1a;border:1px solid #333;border-top:none;border-radius:0 0 4px 4px;max-height:200px;overflow-y:auto;z-index:100;"></div>
        </div>
        <input type="date" id="msc-new-date" name="date" required style="min-width:140px;">
        <input type="time" id="msc-new-from" name="from" required value="18:00" style="padding:8px;">
        <input type="time" id="msc-new-to" name="to" required value="19:00" style="padding:8px;">
        <button type="submit" class="msc-btn-primary" style="background:var(--msc-gold);color:#000;padding:8px 16px;border:none;border-radius:6px;font-weight:600;cursor:pointer;">Dodaj zajęcia</button>
        <span class="msc-status" id="msc-add-status"></span>
    </form>
    <?php endif; ?>

    <div class="msc-sched-toolbar" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
        <div style="display:flex;align-items:center;gap:4px;">
            <button type="button" class="msc-btn-outline msc-nav-btn" data-nav="prev" aria-label="Poprzedni">
                <span class="msc-nav-ico" aria-hidden="true">&lt;</span>
            </button>
            <span class="msc-sched-range" aria-live="polite">-</span>
            <button type="button" class="msc-btn-outline msc-nav-btn" data-nav="next" aria-label="Następny">
                <span class="msc-nav-ico" aria-hidden="true">&gt;</span>
            </button>
        </div>
        
        <span style="flex-grow:1;min-width:20px;"></span>
        
        <!-- Filter by group -->
        <div style="position:relative;width:180px;flex-shrink:0;">
            <input type="text" id="msc-filter-group-search" placeholder="Filtruj grupę..." 
                   style="width:100%;background:#1a1a1a;border:1px solid #333;color:#fff;padding:6px 8px;border-radius:4px;font-size:0.9rem;">
            <input type="hidden" id="msc-filter-group">
            <div id="msc-filter-search-results" style="display:none;position:absolute;top:100%;left:0;right:0;background:#1a1a1a;border:1px solid #333;border-top:none;border-radius:0 0 4px 4px;max-height:200px;overflow-y:auto;z-index:100;"></div>
        </div>
        
        <div class="msc-mode-switch" role="group" aria-label="Tryb widoku" style="display:flex;flex-shrink:0;">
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    window.MSC_SCHEDULE = {
        root: '/api/',
        nonce: '<?php echo e(csrf_token()); ?>',
        canManage: <?php echo e(auth()->user()->isAdmin() || auth()->user()->isModerator() ? 1 : 0); ?>,
        workHours: { from: '08:00', to: '20:00' },
        defaultSessionLength: 60
    };
</script>
<script src="<?php echo e(asset('assets/schedule.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\dev\acro\Acroclinic-pl\resources\views/schedule.blade.php ENDPATH**/ ?>