<aside class="sidebar">

    {{-- SIDEBAR BRAND --}}
    <div class="sidebar-logo">

        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">

            <div class="brand-mark">
                M
            </div>

            <div class="brand-text">
                <h2>MARKSMEN</h2>
                <span>ADMIN PANEL</span>
            </div>

        </a>

    </div>


    {{-- SIDEBAR MENU --}}
    <nav class="sidebar-menu">

        {{-- MAIN --}}
        <div class="menu-section">
            <div class="menu-title">
                MAIN
            </div>

            <a
                href="{{ route('admin.dashboard') }}"
                class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
            >
                <span class="menu-icon">
                    <i class="fa-solid fa-house"></i>
                </span>

                <span class="menu-label">
                    Dashboard
                </span>
            </a>
        </div>


        {{-- CONTENT --}}
        <div class="menu-section">

            <div class="menu-title">
                CONTENT
            </div>

            <a
                href="{{ route('admin.categories.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
            >
                <span class="menu-icon">
                    <i class="fa-solid fa-layer-group"></i>
                </span>

                <span class="menu-label">
                    Gallery Categories
                </span>
            </a>


            <a
                href="{{ route('admin.galleries.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}"
            >
                <span class="menu-icon">
                    <i class="fa-solid fa-images"></i>
                </span>

                <span class="menu-label">
                    Gallery
                </span>
            </a>



            <a
                href="{{ route('admin.journals.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.journals.*') ? 'active' : '' }}"
            >
                <span class="menu-icon">
                    <i class="fa-solid fa-newspaper"></i>
                </span>

                <span class="menu-label">
                    Journals
                </span>
            </a>

            <a
                href="{{ route('admin.clients.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}"
            >
                <span class="menu-icon">
                    <i class="fa-solid fa-handshake"></i>
                </span>

                <span class="menu-label">
                    Clients & Partners
                </span>
            </a>

            <a
                href="{{ route('admin.testimonials.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}"
            >
                <span class="menu-icon">
                    <i class="fa-solid fa-comments"></i>
                </span>

                <span class="menu-label">
                    Testimonials
                </span>
            </a>
        </div>


        {{-- PRODUCTS --}}
        <div class="menu-section">
            <div class="menu-title">
                PRODUCTS
            </div>

            <a
                href="{{ route('admin.product-categories.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.product-categories.*') ? 'active' : '' }}"
            >
                <span class="menu-icon">
                    <i class="fa-solid fa-list-ol"></i>
                </span>
                <span class="menu-label">
                    Product Categories
                </span>
            </a>

            <a
                href="{{ route('admin.products.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
            >
                <span class="menu-icon">
                    <i class="fa-solid fa-box"></i>
                </span>
                <span class="menu-label">
                    Products
                </span>
            </a>
        </div>


        {{-- ENQUIRIES --}}
        <div class="menu-section">

            <div class="menu-title">
                ENQUIRIES
            </div>

            <a
                href="{{ route('admin.product-enquiries.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.product-enquiries.*') ? 'active' : '' }}"
            >
                <span class="menu-icon">
                    <i class="fa-solid fa-box-open"></i>
                </span>

                <span class="menu-label">
                    Product Enquiries
                </span>
            </a>


            <a
                href="{{ route('admin.contact-enquiries.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.contact-enquiries.*') ? 'active' : '' }}"
            >
                <span class="menu-icon">
                    <i class="fa-solid fa-envelope"></i>
                </span>

                <span class="menu-label">
                    Contact Enquiries
                </span>
            </a>

        </div>


        {{-- CAREERS --}}
        <div class="menu-section">

            <div class="menu-title">
                CAREERS
            </div>

            <a
                href="{{ route('admin.jobs.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.jobs.*') ? 'active' : '' }}"
            >
                <span class="menu-icon">
                    <i class="fa-solid fa-briefcase"></i>
                </span>

                <span class="menu-label">
                    Job Openings
                </span>
            </a>


            <a
                href="{{ route('admin.applications.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.applications.*') ? 'active' : '' }}"
            >
                <span class="menu-icon">
                    <i class="fa-solid fa-file-lines"></i>
                </span>

                <span class="menu-label">
                    Applications
                </span>
            </a>

        </div>


        {{-- ACCOUNT --}}
        <div class="menu-section">

            <div class="menu-title">
                ACCOUNT
            </div>

            <a
                href="{{ route('admin.change-password') }}"
                class="sidebar-link {{ request()->routeIs('admin.change-password') ? 'active' : '' }}"
            >
                <span class="menu-icon">
                    <i class="fa-solid fa-lock"></i>
                </span>

                <span class="menu-label">
                    Change Password
                </span>
            </a>

        </div>

    </nav>


    {{-- SIDEBAR FOOTER --}}
    <div class="sidebar-footer">

        <div class="sidebar-footer-inner">

            <div class="footer-icon">
                <i class="fa-solid fa-shield-halved"></i>
            </div>

            <div>
                <strong>Secure Admin</strong>
                <span>Marksmen Group</span>
            </div>

        </div>

    </div>

    {{-- PRESERVE SIDEBAR SCROLL POSITION --}}
    <script>
        (function () {
            const sidebarMenu = document.querySelector('.sidebar-menu');
            if (!sidebarMenu) return;

            function syncSidebarScroll() {
                const savedScroll = sessionStorage.getItem('admin_sidebar_scroll');
                if (savedScroll !== null) {
                    sidebarMenu.scrollTop = parseInt(savedScroll, 10);
                }

                // If active link is outside visible area, center it
                const activeLink = sidebarMenu.querySelector('.sidebar-link.active');
                if (activeLink) {
                    const menuHeight = sidebarMenu.clientHeight;
                    const linkTop = activeLink.offsetTop - sidebarMenu.offsetTop;
                    const linkHeight = activeLink.offsetHeight;
                    const currentScroll = sidebarMenu.scrollTop;

                    if (linkTop < currentScroll || (linkTop + linkHeight) > (currentScroll + menuHeight)) {
                        sidebarMenu.scrollTop = Math.max(0, linkTop - Math.floor(menuHeight / 2) + Math.floor(linkHeight / 2));
                        sessionStorage.setItem('admin_sidebar_scroll', sidebarMenu.scrollTop);
                    }
                }
            }

            syncSidebarScroll();

            // Also run on DOMContentLoaded and load to handle fonts/layout sizing
            document.addEventListener('DOMContentLoaded', syncSidebarScroll);
            window.addEventListener('load', syncSidebarScroll);

            sidebarMenu.addEventListener('scroll', function () {
                sessionStorage.setItem('admin_sidebar_scroll', sidebarMenu.scrollTop);
            }, { passive: true });

            sidebarMenu.querySelectorAll('.sidebar-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    sessionStorage.setItem('admin_sidebar_scroll', sidebarMenu.scrollTop);
                });
            });
        })();
    </script>

</aside>