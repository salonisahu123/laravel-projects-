<script src="<?php echo e(URL::asset('build/libs/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/simplebar/simplebar.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/node-waves/waves.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/feather-icons/feather.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/js/pages/plugins/lord-icon-2.1.0.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/js/plugins.js')); ?>"></script>
<?php echo $__env->yieldContent('script'); ?>
<?php echo $__env->yieldContent('script-bottom'); ?>
<!-- App js -->
<script src="<?php echo e(URL::asset('build/js/app.js')); ?>"></script>

<!-- Smart Sidebar Synchronizer & Mini-Mode Click Engine -->
<script>
(function() {
    function initSidebarEngine() {
        var nav = document.getElementById('navbar-nav');
        if (!nav) return;

        // 1. Mini-Mode (data-sidebar-size="sm") Click-to-Open/Close Flyout
        nav.addEventListener('click', function(e) {
            var isSmall = document.documentElement.getAttribute('data-sidebar-size') === 'sm';
            if (!isSmall) return;

            var menuLink = e.target.closest('a.menu-link[data-bs-toggle="collapse"]');
            if (!menuLink) return;

            var navItem = menuLink.closest('.nav-item');
            if (!navItem) return;

            var isOpen = navItem.classList.contains('flyout-open');

            // Close all open flyouts
            nav.querySelectorAll('.nav-item.flyout-open').forEach(function(item) {
                item.classList.remove('flyout-open');
            });

            if (!isOpen) {
                navItem.classList.add('flyout-open');
                e.preventDefault();
                e.stopPropagation();
            }
        });

        // 2. Close flyout when clicking outside in mini-mode
        document.addEventListener('click', function(e) {
            if (document.documentElement.getAttribute('data-sidebar-size') === 'sm') {
                if (!e.target.closest('.app-menu')) {
                    nav.querySelectorAll('.nav-item.flyout-open').forEach(function(item) {
                        item.classList.remove('flyout-open');
                    });
                }
            }
        });

        // 3. Close flyouts when hamburger toggled
        var hamburger = document.getElementById('topnav-hamburger-icon');
        if (hamburger) {
            hamburger.addEventListener('click', function() {
                nav.querySelectorAll('.nav-item.flyout-open').forEach(function(item) {
                    item.classList.remove('flyout-open');
                });
            });
        }

        // 4. Smart Sidebar Active State Synchronizer
        var currentUrl = window.location.href.split('?')[0].split('#')[0].replace(/\/+$/, '');
        var currentPath = window.location.pathname.replace(/\/+$/, '') || '/';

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
            } catch (err) {
                linkPath = '';
            }
            if (!linkPath) linkPath = '/';

            if (linkUrl === currentUrl || linkPath === currentPath) {
                matchedLink = link;
                maxMatchLen = 999999;
            } else if (maxMatchLen < 999999 && linkPath !== '/' && linkPath !== '') {
                if (currentPath.indexOf(linkPath) === 0 && linkPath.length > maxMatchLen) {
                    matchedLink = link;
                    maxMatchLen = linkPath.length;
                }
            }
        });

        if (!matchedLink && (currentPath === '/index' || currentPath === '/')) {
            matchedLink = nav.querySelector('li.nav-item > a.nav-link.menu-link[href$="/loginpage"], li.nav-item > a.nav-link.menu-link[href$="/index"]');
        }

        var targetLink = matchedLink || nav.querySelector('ul.nav-sm a.nav-link.active') || nav.querySelector('li.nav-item > a.nav-link.menu-link.active:not([data-bs-toggle="collapse"])');

        if (targetLink) {
            targetLink.classList.add('active');
            var parentCollapse = targetLink.closest('.collapse.menu-dropdown');
            while (parentCollapse) {
                parentCollapse.classList.add('show');
                var parentToggle = parentCollapse.parentElement.querySelector('a.menu-link[data-bs-toggle="collapse"]');
                if (parentToggle) {
                    parentToggle.classList.add('active');
                    parentToggle.setAttribute('aria-expanded', 'true');
                    parentToggle.classList.remove('collapsed');
                }
                parentCollapse = parentCollapse.parentElement.closest('.collapse.menu-dropdown');
            }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSidebarEngine);
    } else {
        initSidebarEngine();
    }
})();
</script>
<?php /**PATH C:\laragon\www\ETIOP_MAIN\resources\views/layouts/vendor-scripts.blade.php ENDPATH**/ ?>