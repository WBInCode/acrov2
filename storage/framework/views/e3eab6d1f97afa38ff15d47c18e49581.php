<aside class="msc-d-sidebar">
    <div class="msc-d-brand">
        ACRO<span>CLINIC</span>
    </div>
    <nav class="msc-d-nav">
        <a href="<?php echo e(url('/dashboard')); ?>" class="<?php echo e(request()->is('dashboard') ? 'active' : ''); ?>">
            <span class="ico">🏠</span> <span>Pulpit</span>
        </a>
        
        <!-- Admin Only -->
        <?php if(auth()->user()->role === 'msc_admin' || auth()->user()->role === 'msc_moderator'): ?>
            <div class="msc-nav-section">Zarządzanie</div>
            <a href="<?php echo e(url('/schedule')); ?>" class="<?php echo e(request()->is('schedule') ? 'active' : ''); ?>">
                <span class="ico">📅</span> <span>Plan zajęć</span>
            </a>
            <a href="<?php echo e(url('/attendance')); ?>" class="<?php echo e(request()->is('attendance') ? 'active' : ''); ?>">
                <span class="ico">✅</span> <span>Obecności</span>
            </a>
            <a href="<?php echo e(url('/class-types')); ?>" class="<?php echo e(request()->is('class-types') ? 'active' : ''); ?>">
                <span class="ico">📚</span> <span>Grupy</span>
            </a>
            <a href="<?php echo e(url('/payments')); ?>" class="<?php echo e(request()->is('payments') ? 'active' : ''); ?>">
                <span class="ico">💳</span> <span>Płatności</span>
            </a>
            <a href="<?php echo e(url('/approvals')); ?>" class="<?php echo e(request()->is('approvals') ? 'active' : ''); ?>">
                <span class="ico">🧾</span> <span>Rejestracje</span>
            </a>
            <a href="<?php echo e(url('/messages')); ?>" class="<?php echo e(request()->is('messages') ? 'active' : ''); ?>">
                <span class="ico">✉️</span> <span>Wiadomości</span>
            </a>
            <a href="<?php echo e(url('/settings')); ?>" class="<?php echo e(request()->is('settings') ? 'active' : ''); ?>">
                <span class="ico">⚙️</span> <span>Ustawienia</span>
            </a>
        <?php elseif(auth()->user()->role === 'coach'): ?>
            <!-- Trainer View - Limited -->
            <div class="msc-nav-section">Moje Zajęcia</div>
            <a href="<?php echo e(url('/schedule')); ?>" class="<?php echo e(request()->is('schedule') ? 'active' : ''); ?>">
                <span class="ico">📅</span> <span>Plan zajęć</span>
            </a>
            <a href="<?php echo e(url('/attendance')); ?>" class="<?php echo e(request()->is('attendance') ? 'active' : ''); ?>">
                <span class="ico">✅</span> <span>Obecności</span>
            </a>
            <a href="<?php echo e(url('/groups')); ?>" class="<?php echo e(request()->is('groups') ? 'active' : ''); ?>">
                <span class="ico">👥</span> <span>Moje Grupy</span>
            </a>
            <a href="<?php echo e(url('/messages')); ?>" class="<?php echo e(request()->is('messages') ? 'active' : ''); ?>">
                <span class="ico">💬</span> <span>Wiadomości</span>
            </a>
            <a href="<?php echo e(url('/settings')); ?>" class="<?php echo e(request()->is('settings') ? 'active' : ''); ?>">
                <span class="ico">👤</span> <span>Moje Konto</span>
            </a>
        <?php else: ?>
            <!-- Client Links -->
            <div class="msc-nav-section">Mój Profil</div>
            <a href="<?php echo e(url('/schedule')); ?>" class="<?php echo e(request()->is('schedule') ? 'active' : ''); ?>">
                <span class="ico">🗓️</span> <span>Mój Plan</span>
            </a>
            <a href="<?php echo e(url('/my-attendance')); ?>" class="<?php echo e(request()->is('my-attendance') ? 'active' : ''); ?>">
                <span class="ico">📊</span> <span>Moja Obecność</span>
            </a>
            <a href="<?php echo e(url('/payments')); ?>" class="<?php echo e(request()->is('payments') ? 'active' : ''); ?>">
                <span class="ico">💳</span> <span>Płatności</span>
            </a>
            <a href="<?php echo e(url('/messages')); ?>" class="<?php echo e(request()->is('messages') ? 'active' : ''); ?>">
                <span class="ico">💬</span> <span>Wiadomości</span>
            </a>
            <a href="<?php echo e(url('/settings')); ?>" class="<?php echo e(request()->is('settings') ? 'active' : ''); ?>">
                <span class="ico">👤</span> <span>Moje Konto</span>
            </a>
        <?php endif; ?>        
        <!-- Admin Only - Legal pages editing -->
        <?php if(auth()->user()->role === 'msc_admin'): ?>
            <div class="msc-nav-section">Administracja</div>
            <a href="<?php echo e(url('/legal-edit')); ?>" class="<?php echo e(request()->is('legal-edit') ? 'active' : ''); ?>">
                <span class="ico">📄</span> <span>Regulamin / Polityka</span>
            </a>
        <?php endif; ?>        
        <!-- Legal Links -->
        <div class="msc-nav-section" style="margin-top: auto; padding-top: 20px;">Informacje</div>
        <a href="<?php echo e(url('/regulamin')); ?>" style="font-size: 0.85rem; opacity: 0.8;">
            <span class="ico">📜</span> <span>Regulamin</span>
        </a>
        <a href="<?php echo e(url('/polityka-prywatnosci')); ?>" style="font-size: 0.85rem; opacity: 0.8;">
            <span class="ico">🔒</span> <span>Polityka Prywatności</span>
        </a>
    </nav>
</aside>

<?php /**PATH D:\dev\acro\Acroclinic-pl\resources\views/components/sidebar.blade.php ENDPATH**/ ?>