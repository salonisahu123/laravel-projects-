<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" data-topbar="light" data-sidebar-image="none"
    data-theme="default" data-theme-colors="default">

<head>

    <meta charset="utf-8" />

    <title>
        <?php echo $__env->yieldContent('title'); ?> | SOMYA GROUP HRMS
    </title>

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="SOMYA GROUP HRMS - Human Resource Management System for employee, attendance, payroll, leave and workforce management."
    >

    <meta
        name="author"
        content="ACT T CONNECT"
    >

    <!-- App Favicon -->
    <link
        rel="shortcut icon"
        href="<?php echo e(URL::asset('build/images/logo-dark.png')); ?>"
    >

    <?php echo $__env->make('layouts.head-css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

</head>

<?php echo $__env->yieldContent('body'); ?>

<?php echo $__env->yieldContent('content'); ?>

<?php echo $__env->make('layouts.vendor-scripts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>

</html>
<?php /**PATH C:\laragon\www\runtime\resources\views/layouts/master-without-nav.blade.php ENDPATH**/ ?>