<?php echo $__env->yieldContent('css'); ?>
<!-- Layout config Js -->
<script src="<?php echo e(URL::asset('build/js/layout.js')); ?>"></script>
<!-- Bootstrap Css -->
<link href="<?php echo e(URL::asset('build/css/bootstrap.min.css')); ?>" id="bootstrap-style" rel="stylesheet" type="text/css" />
<!-- Icons Css -->
<link href="<?php echo e(URL::asset('build/css/icons.min.css')); ?>" rel="stylesheet" type="text/css" />
<!-- App Css-->
<link href="<?php echo e(URL::asset('build/css/app.min.css')); ?>" id="app-style" rel="stylesheet" type="text/css" />
<!-- custom Css-->
<link href="<?php echo e(URL::asset('build/css/custom.min.css')); ?>" id="app-style" rel="stylesheet" type="text/css" />


<!-- SOMYA HRMS Custom Theme Override -->
<style>
    :root, [data-bs-theme="light"], [data-bs-theme="dark"], [data-theme="default"], body {
        /* Primary Theme Color (Logo Dark Blue) */
        --vz-primary: #162d50;
        --vz-primary-rgb: 22, 45, 80;
        --bs-primary: #162d50;
        --bs-primary-rgb: 22, 45, 80;
        
        /* Secondary Theme Color (Logo Light Blue/Cyan) */
        --vz-secondary: #0ea5e9;
        --vz-secondary-rgb: 14, 165, 233;
        --bs-secondary: #0ea5e9;
        --bs-secondary-rgb: 14, 165, 233;
        
        /* Link Colors */
        --vz-link-color: var(--vz-primary);
        --vz-link-hover-color: #0f1e36;
        
        /* Sidebar Theming (Professional White/Light) */
        --vz-vertical-menu-bg: #ffffff;
        --vz-vertical-menu-item-color: #64748b;
        --vz-vertical-menu-item-hover-color: var(--vz-primary);
        --vz-vertical-menu-item-active-color: var(--vz-primary);
        --vz-vertical-menu-sub-item-color: #64748b;
        --vz-vertical-menu-sub-item-hover-color: var(--vz-primary);
        --vz-vertical-menu-sub-item-active-color: var(--vz-primary);
        --vz-vertical-menu-item-active-bg: rgba(22, 45, 80, 0.04);
        
        /* Subtle Backgrounds */
        --vz-primary-text-emphasis: #0e1d33;
        --vz-primary-bg-subtle: #f0f4f8;
        --vz-primary-border-subtle: #cbd5e1;
    }

    /* Force Buttons to adopt the root theme instantly */
    .btn-primary {
        --bs-btn-bg: var(--vz-primary);
        --bs-btn-border-color: var(--vz-primary);
        --bs-btn-hover-bg: #0f1e36;
        --bs-btn-hover-border-color: #0f1e36;
        --bs-btn-active-bg: #0f1e36;
        --bs-btn-active-border-color: #0f1e36;
    }
    
    .btn-secondary {
        --bs-btn-bg: var(--vz-secondary);
        --bs-btn-border-color: var(--vz-secondary);
        --bs-btn-hover-bg: #0284c7;
        --bs-btn-hover-border-color: #0284c7;
        --bs-btn-active-bg: #0284c7;
        --bs-btn-active-border-color: #0284c7;
    }
    
    /* Backgrounds & Text Utilities */
    .bg-primary, .badge.bg-primary { background-color: var(--vz-primary) !important; }
    .bg-secondary, .badge.bg-secondary { background-color: var(--vz-secondary) !important; }
    .bg-primary-subtle { background-color: var(--vz-primary-bg-subtle) !important; }
    
    .text-primary { color: var(--vz-primary) !important; }
    .text-secondary { color: var(--vz-secondary) !important; }
    
    /* Borders & UI Elements */
    .border-primary { border-color: var(--vz-primary) !important; }
    .border-secondary { border-color: var(--vz-secondary) !important; }
    
    .nav-pills .nav-link.active, .nav-pills .show>.nav-link {
        background-color: var(--vz-primary);
    }
    
    .progress-bar {
        background-color: var(--vz-primary);
    }
    
    /* Sidebar Active States Refinement */
    .navbar-menu .navbar-nav .nav-link.active {
        color: var(--vz-vertical-menu-item-active-color) !important;
        background-color: var(--vz-vertical-menu-item-active-bg);
        border-right: 3px solid var(--vz-primary);
    }
    
    .navbar-menu .navbar-nav .nav-link:hover {
        color: var(--vz-vertical-menu-item-hover-color);
        background-color: rgba(22, 45, 80, 0.02);
    }
    
    /* Border & Shadows for Professional Look */
    .card {
        border: 1px solid var(--vz-primary-border-subtle);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        border-radius: 12px;
    }
    
    .card-header {
        border-bottom: 1px solid var(--vz-primary-border-subtle);
        background-color: #ffffff;
        border-radius: 12px 12px 0 0 !important;
    }
    
    /* Input Fields */
    .form-control, .form-select {
        border: 1px solid var(--vz-primary-border-subtle);
        border-radius: 6px;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--vz-secondary);
        box-shadow: 0 0 0 0.25rem rgba(14, 165, 233, 0.25);
    }
    
    /* Universal Validation Error Message Styling */
    .invalid-feedback.dynamic-error,
    .invalid-feedback {
        font-size: 12px !important;
        color: #ef4444 !important;
        margin-top: 4px !important;
        display: block !important;
        font-weight: 500 !important;
    }
    .form-control.is-invalid,
    .form-select.is-invalid,
    .salary-input-box.is-invalid,
    .form-check-input.is-invalid {
        border-color: #ef4444 !important;
    }

    /* Universal Report Header & Back to Reports Button */
    .page-head, .page-top, .top-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
    }
    .btn-back-reports {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 14px;
        font-size: 13px;
        font-weight: 500;
        color: #009ef7 !important;
        background: #ffffff;
        border: 1.5px solid #009ef7;
        border-radius: 8px;
        text-decoration: none !important;
        transition: all 0.2s ease-in-out;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        line-height: 1.4;
        white-space: nowrap;
    }
    .btn-back-reports:hover {
        background: rgba(0, 158, 247, 0.08);
        color: #0086d4 !important;
        border-color: #0086d4;
    }
    .btn-back-reports i {
        font-size: 15px;
    }
</style>
<?php /**PATH C:\laragon\www\runtime\resources\views/layouts/head-css.blade.php ENDPATH**/ ?>