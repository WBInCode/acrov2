<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="msc-abs-black-html">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', config('app.name')); ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/logo.png')); ?>">
    <link rel="apple-touch-icon" href="<?php echo e(asset('assets/logo.png')); ?>">
    
    <!-- Google Fonts - Roboto & Roboto Slab -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Roboto:wght@400;500;600;700&family=Roboto+Slab:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="<?php echo e(asset('assets/style.css')); ?>">
    
    <!-- Neural Background -->
    <script src="<?php echo e(asset('assets/bg-net.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/bg-net-auto.js')); ?>"></script>
</head>
<body class="msc-landing-body msc-has-net">
    
    <!-- Landing Page - NO msc-theme classes to avoid conflicts -->
    <div class="msc-landing">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
    
    <script>
        // Optional refined interactions can go here
    </script>
</body>
</html>

<?php /**PATH D:\dev\acro\Acroclinic-pl\resources\views/layouts/landing.blade.php ENDPATH**/ ?>