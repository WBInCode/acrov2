<!DOCTYPE html>
<html class="msc-hard-black msc-abs-black-html" lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name', 'Acroclinic')); ?></title>
    
    <!-- Preload critical assets -->
    <link rel="preload" href="<?php echo e(asset('assets/style.min.css')); ?>" as="style">
    <link rel="preload" href="<?php echo e(asset('assets/dashboard.css')); ?>" as="style">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Assets -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/style.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/dashboard.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/notifications.css')); ?>">
    
    <!-- Neural Bg - deferred for performance -->
    <script src="<?php echo e(asset('assets/bg-net.js')); ?>" defer></script>
    <script src="<?php echo e(asset('assets/bg-net-auto.js')); ?>" defer></script>
    <script src="<?php echo e(asset('assets/notifications.js')); ?>" defer></script>
</head>
<body class="msc-hard-black msc-abs-black msc-has-net">

    <div class="msc-theme msc-theme-gold" data-admin="1">
        <div class="msc-dashboard">
            <?php echo $__env->make('components.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <main class="msc-d-main">
                <header class="msc-d-top">
                    <!-- Title Section -->
                    <h1 id="msc-d-heading"><?php echo $__env->yieldContent('header', 'Pulpit'); ?></h1>
                    
                    <div class="msc-d-actions">
                        <span class="msc-user-name"><?php echo e(Auth::user()->full_name); ?> (<?php echo e(Auth::user()->isAdmin() ? 'Admin' : (Auth::user()->isModerator() ? 'Trener' : 'Uczestnik')); ?>)</span>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="msc-logout-btn" title="Wyloguj się" style="background:none;border:none;cursor:pointer;">
                                <span class="msc-logout-text">Wyloguj</span>
                            </button>
                        </form>
                    </div>
                </header>

                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\dev\acro\Acroclinic-pl\resources\views/layouts/app.blade.php ENDPATH**/ ?>