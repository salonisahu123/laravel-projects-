<?php echo $__env->yieldContent('css'); ?>
<!-- Layout config Js -->
<script src="<?php echo e(URL::asset('build/js/layout.js')); ?>"></script>
<!-- Bootstrap Css -->
<link href="<?php echo e(URL::asset('build/css/bootstrap.min.css')); ?>"  rel="stylesheet" type="text/css" />
<!-- Icons Css -->
<link href="<?php echo e(URL::asset('build/css/icons.min.css')); ?>" rel="stylesheet" type="text/css" />
<!-- App Css-->
<link href="<?php echo e(URL::asset('build/css/app.min.css')); ?>"  rel="stylesheet" type="text/css" />
<!-- custom Css-->
<link href="<?php echo e(URL::asset('build/css/custom.min.css')); ?>?v=<?php echo e(file_exists(public_path('build/css/custom.min.css')) ? filemtime(public_path('build/css/custom.min.css')) : time()); ?>"  rel="stylesheet" type="text/css" />

<!-- ETIOP Brand & Velzon Sidebar Palette -->
<style>
    :root, [data-bs-theme="light"], [data-bs-theme="dark"], [data-theme="default"], body {
        /* Primary Theme Color (ETIOP Maroon) */
        --vz-primary: #851425;
        --vz-primary-rgb: 133, 20, 37;
        --bs-primary: #851425;
        --bs-primary-rgb: 133, 20, 37;

        /* Link Colors */
        --vz-link-color: var(--vz-primary);
        --vz-link-hover-color: #6a0f1d;

        /* Sidebar Theming (Professional Clean White with Maroon Accents) */
        --vz-vertical-menu-bg: #ffffff;
        --vz-vertical-menu-item-color: #495057;
        --vz-vertical-menu-item-hover-color: #851425;
        --vz-vertical-menu-item-active-color: #851425;
        --vz-vertical-menu-sub-item-color: #555e68;
        --vz-vertical-menu-sub-item-hover-color: #851425;
        --vz-vertical-menu-sub-item-active-color: #851425;
        --vz-vertical-menu-item-active-bg: rgba(133, 20, 37, 0.06);

        /* Subtle Backgrounds */
        --vz-primary-text-emphasis: #5e0b18;
        --vz-primary-bg-subtle: #fbebee;
        --vz-primary-border-subtle: #f5c6cb;
    }
</style>
<?php /**PATH C:\laragon\www\ETIOP_MAIN\resources\views/layouts/head-css.blade.php ENDPATH**/ ?>