<?php $__env->startSection('header', 'Pulpit'); ?>

<?php $__env->startSection('content'); ?>
<div class="msc-grid-dashboard">
    
    <!-- Welcome Card -->
    <div class="msc-widget msc-welcome-card">
        <div class="msc-welcome-text">
            <h2>Witaj, <?php echo e(Auth::user()->first_name); ?>! 👋</h2>
            <p>
                <?php if(Auth::user()->isAdmin()): ?>
                    Panel Administratora. Masz pełną kontrolę nad systemem.
                <?php else: ?>
                    Twoje centrum treningowe. Sprawdź nadchodzące zajęcia i postępy.
                <?php endif; ?>
            </p>
        </div>
        <div class="msc-welcome-action">
            <a href="<?php echo e(url('/schedule')); ?>" style="background: var(--msc-gold); color: #000; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: 700; display: inline-block;">
                Otwórz Kalendarz
            </a>
        </div>
    </div>

    <!-- ADMIN / MODERATOR VIEW -->
    <?php if(Auth::user()->role === 'msc_admin' || Auth::user()->role === 'msc_moderator'): ?>
        <a href="<?php echo e(url('/approvals')); ?>" class="msc-widget">
            <div class="msc-widget-icon">🧾</div>
            <div class="msc-widget-title">Nowe Rejestracje</div>
            <div class="msc-widget-desc">Sprawdź i zatwierdź oczekujących użytkowników.</div>
        </a>
        
        <a href="<?php echo e(url('/attendance')); ?>" class="msc-widget">
            <div class="msc-widget-icon">✅</div>
            <div class="msc-widget-title">Obecności</div>
            <div class="msc-widget-desc">Szybkie sprawdzanie list obecności na dzisiaj.</div>
        </a>

        <a href="<?php echo e(url('/payments')); ?>" class="msc-widget">
            <div class="msc-widget-icon">💳</div>
            <div class="msc-widget-title">Płatności</div>
            <div class="msc-widget-desc">Monitoruj wpłaty i statusy karnetów.</div>
        </a>

        <a href="<?php echo e(url('/messages')); ?>" class="msc-widget">
            <div class="msc-widget-icon">✉️</div>
            <div class="msc-widget-title">Centrum Wiadomości</div>
            <div class="msc-widget-desc">Komunikacja z kursantami i rodzicami.</div>
        </a>

        <a href="<?php echo e(url('/class-types')); ?>" class="msc-widget">
            <div class="msc-widget-icon">�</div>
            <div class="msc-widget-title">Typy zajęć</div>
            <div class="msc-widget-desc">Zarządzaj kategoriami zajęć (Akrobatyka, Balet, itp.).</div>
        </a>

        <a href="<?php echo e(url('/groups')); ?>" class="msc-widget">
            <div class="msc-widget-icon">🏋️</div>
            <div class="msc-widget-title">Grupy treningowe</div>
            <div class="msc-widget-desc">Dodawaj grupy, przypisuj trenerów i uczestników.</div>
        </a>
    
    <!-- CLIENT VIEW -->
    <?php else: ?>
        <div class="msc-widget" style="border-color: var(--msc-gold);">
            <div class="msc-widget-icon">🥋</div>
            <div class="msc-widget-title">Następny Trening</div>
            <div class="msc-widget-desc">
                Twoje najbliższe zajęcia: <br>
                <?php if($nextSession): ?>
                    <?php
                        $days = ['niedziela', 'poniedziałek', 'wtorek', 'środa', 'czwartek', 'piątek', 'sobota'];
                        $dayName = $days[$nextSession->start_time->dayOfWeek];
                    ?>
                    <strong style="color: #fff; font-size: 1.1rem; display:block; margin-top:5px;">
                        <?php echo e(ucfirst($dayName)); ?>, <?php echo e($nextSession->start_time->format('H:i')); ?> (<?php echo e($nextSession->group->name ?? 'Zajęcia'); ?>)
                    </strong>
                <?php else: ?>
                    <span style="color: #888; font-size: 0.95rem; display:block; margin-top:5px;">Brak zaplanowanych zajęć</span>
                <?php endif; ?>
            </div>
        </div>

        <a href="<?php echo e(url('/schedule')); ?>" class="msc-widget">
            <div class="msc-widget-icon">🗓️</div>
            <div class="msc-widget-title">Mój Grafik</div>
            <div class="msc-widget-desc">Zobacz pełny plan zajęć na ten tydzień.</div>
        </a>

        <a href="<?php echo e(url('/payments')); ?>" class="msc-widget">
            <div class="msc-widget-icon">💳</div>
            <div class="msc-widget-title">Moje Płatności</div>
            <div class="msc-widget-desc">Sprawdź ważność karnetu i historię wpłat.</div>
        </a>

        <a href="<?php echo e(url('/messages')); ?>" class="msc-widget">
            <div class="msc-widget-icon">💬</div>
            <div class="msc-widget-title">Napisz do Trenera</div>
            <div class="msc-widget-desc">Masz pytania? Skontaktuj się z nami.</div>
        </a>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\dev\acro\Acroclinic-pl\resources\views/dashboard.blade.php ENDPATH**/ ?>