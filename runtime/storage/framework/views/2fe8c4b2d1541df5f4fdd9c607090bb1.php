<script src="<?php echo e(URL::asset('build/libs/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/simplebar/simplebar.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/node-waves/waves.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/feather-icons/feather.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/js/pages/plugins/lord-icon-2.1.0.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/js/plugins.js')); ?>"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php echo $__env->yieldContent('script'); ?>
<?php echo $__env->yieldContent('script-bottom'); ?>
<!-- App js -->
<script src="<?php echo e(URL::asset('build/js/app.js')); ?>"></script>

<!-- Smart Sidebar Active State Synchronizer -->
<script>
(function() {
    function syncSidebarActiveState() {
        var nav = document.getElementById('navbar-nav');
        if (!nav) return;

        var currentUrl = window.location.href.split('?')[0].split('#')[0].replace(/\/+$/, '');
        var currentPath = window.location.pathname.replace(/\/+$/, '');
        if (!currentPath) currentPath = '/';

        var allLinks = Array.from(nav.querySelectorAll('a.nav-link[href]')).filter(function(a) {
            var href = a.getAttribute('href');
            return href && href !== '#' && href !== 'javascript:void(0);' && href !== 'javascript:void();';
        });

        var matchedLink = null;
        var maxMatchLen = 0;

        allLinks.forEach(function(link) {
            var linkUrl = link.href.split('?')[0].split('#')[0].replace(/\/+$/, '');
            var linkPath = '';
            try {
                linkPath = (new URL(link.href, window.location.origin)).pathname.replace(/\/+$/, '');
            } catch (e) {
                linkPath = '';
            }
            if (!linkPath) linkPath = '/';

            // 1. Exact match on URL or path
            if (linkUrl === currentUrl || linkPath === currentPath) {
                matchedLink = link;
                maxMatchLen = 999999;
            } else if (maxMatchLen < 999999 && linkPath !== '/' && linkPath !== '') {
                // 2. Prefix match (e.g. currentPath is /setup/salary/structures and link is /setup)
                if (currentPath.indexOf(linkPath) === 0 && linkPath.length > maxMatchLen) {
                    matchedLink = link;
                    maxMatchLen = linkPath.length;
                }
            }
        });

        var targetLink = matchedLink || nav.querySelector('ul.nav-sm a.nav-link.active') || nav.querySelector('li.nav-item > a.nav-link.menu-link.active:not([data-bs-toggle="collapse"])');

        if (targetLink) {
            targetLink.classList.add('active');

            // Open all parent collapse dropdowns and set their menu-links to active
            var parentCollapse = targetLink.closest('.collapse.menu-dropdown');
            while (parentCollapse) {
                parentCollapse.classList.add('show');
                var parentToggle = parentCollapse.parentElement.querySelector('a.menu-link[data-bs-toggle="collapse"]');
                if (parentToggle) {
                    parentToggle.classList.add('active');
                    parentToggle.setAttribute('aria-expanded', 'true');
                }
                parentCollapse = parentCollapse.parentElement.closest('.collapse.menu-dropdown');
            }

            // Smooth scroll into viewport
            setTimeout(function() {
                try {
                    targetLink.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                } catch(e) {}
            }, 100);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', syncSidebarActiveState);
    } else {
        syncSidebarActiveState();
    }
})();
</script>

<!-- Global Form Validation Error Engine (Shows error messages below respective inputs across all modules) -->
<script>
(function() {
    function findInput(container, fieldName) {
        if (!container) container = document;
        
        // 1. Direct name / id match
        let input = container.querySelector(`[name="${fieldName}"], [name="${fieldName}[]"], #${fieldName}`);
        if (input) return input;
        
        // 2. Dot notation to array brackets: options.pf_min -> options[pf_min]
        if (fieldName.includes('.')) {
            let parts = fieldName.split('.');
            let bracketName = parts[0] + parts.slice(1).map(p => `[${p}]`).join('');
            input = container.querySelector(`[name="${bracketName}"], [name="${bracketName}[]"]`);
            if (input) return input;
            
            // Array with wildcard e.g. items.0.name -> items[][name] or items[]
            let regexBracket = parts[0] + parts.slice(1).map(p => !isNaN(p) ? '[]' : `[${p}]`).join('');
            input = container.querySelector(`[name="${regexBracket}"]`);
            if (input) return input;

            // Try underscore id
            let idUnderscore = fieldName.replace(/\./g, '_');
            input = container.querySelector(`#${idUnderscore}`);
            if (input) return input;
        }
        
        // 3. Fallback suffix match
        input = container.querySelector(`[name$="[${fieldName}]"]`);
        if (input) return input;

        return null;
    }

    function showFieldError(inputEl, message) {
        if (!inputEl) return;
        inputEl.classList.add('is-invalid');
        
        let parent = inputEl.parentElement;
        let target = inputEl;
        
        // Adjust insertion position if input is inside an input-group, select2, or form-check
        if (inputEl.closest('.input-group')) {
            target = inputEl.closest('.input-group');
        } else if (inputEl.nextElementSibling && inputEl.nextElementSibling.classList.contains('select2-container')) {
            target = inputEl.nextElementSibling;
        } else if (inputEl.closest('.form-check')) {
            target = inputEl.closest('.form-check');
        }
        
        // Remove existing error message if present
        let existing = parent.querySelector('.invalid-feedback.dynamic-error') || 
                       (target.nextElementSibling && target.nextElementSibling.classList.contains('dynamic-error') ? target.nextElementSibling : null);
        if (existing) existing.remove();
        
        // Create new error feedback below input
        const errDiv = document.createElement('div');
        errDiv.className = 'invalid-feedback d-block text-danger fs-12 mt-1 dynamic-error';
        errDiv.innerHTML = `<i class="ri-error-warning-line me-1"></i> ${message}`;
        target.insertAdjacentElement('afterend', errDiv);
        
        // Auto-remove error when user interacts with field
        const clearHandler = function() {
            inputEl.classList.remove('is-invalid');
            if (errDiv && errDiv.parentNode) {
                errDiv.remove();
            }
            inputEl.removeEventListener('input', clearHandler);
            inputEl.removeEventListener('change', clearHandler);
        };
        inputEl.addEventListener('input', clearHandler);
        inputEl.addEventListener('change', clearHandler);
    }

    function clearContainerErrors(container) {
        if (!container) container = document;
        container.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        container.querySelectorAll('.invalid-feedback.dynamic-error').forEach(el => el.remove());
    }

    // 1. Handle Server-Side Validation Errors from Laravel Session
    <?php if(isset($errors) && $errors->any()): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const serverErrors = <?php echo json_encode($errors->toArray(), 15, 512) ?>;
            let firstInvalid = null;
            
            Object.keys(serverErrors).forEach(function(field) {
                const msg = Array.isArray(serverErrors[field]) ? serverErrors[field][0] : serverErrors[field];
                const input = findInput(document, field);
                if (input) {
                    showFieldError(input, msg);
                    if (!firstInvalid) firstInvalid = input;
                }
            });
            
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                if (typeof firstInvalid.focus === 'function') firstInvalid.focus();
            }
        });
    <?php endif; ?>

    // 2. Handle AJAX Validation Errors (jQuery AJAX global handler)
    if (typeof window.jQuery !== 'undefined') {
        $(document).ajaxError(function(event, jqXHR, ajaxSettings, thrownError) {
            if (jqXHR.status === 422 && jqXHR.responseJSON && jqXHR.responseJSON.errors) {
                const errors = jqXHR.responseJSON.errors;
                let activeForm = null;
                
                // Try to find the active submitting form or open modal
                if (document.activeElement && document.activeElement.closest('form')) {
                    activeForm = document.activeElement.closest('form');
                } else {
                    activeForm = document.querySelector('.modal.show form') || document.querySelector('form:not([style*="display: none"])');
                }
                
                clearContainerErrors(activeForm || document);
                
                let firstInvalid = null;
                Object.keys(errors).forEach(function(field) {
                    const msg = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
                    const input = findInput(activeForm || document, field);
                    if (input) {
                        showFieldError(input, msg);
                        if (!firstInvalid) firstInvalid = input;
                    }
                });
                
                if (firstInvalid) {
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    if (typeof firstInvalid.focus === 'function') firstInvalid.focus();
                }
            }
        });
    }

    // Export helpers globally if needed by custom scripts
    window.HRMSValidator = {
        showError: showFieldError,
        clearErrors: clearContainerErrors,
        findInput: findInput
    };
})();
</script>
<?php /**PATH C:\laragon\www\runtime\resources\views/layouts/vendor-scripts.blade.php ENDPATH**/ ?>