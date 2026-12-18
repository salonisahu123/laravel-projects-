<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <title>@yield('title', 'Admin Dashboard')</title>

  <!-- base:css -->
  <link rel="stylesheet" href="{{ asset('admin/assets/vendors/typicons/typicons.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/assets/vendors/css/vendor.bundle.base.css') }}">
  <!-- endinject -->

  <!-- inject:css -->
  <link rel="stylesheet" href="{{ asset('admin/assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/assets/css/custom.css') }}?v={{ time() }}">
  <!-- endinject -->

  <!-- favicon -->
  <link rel="shortcut icon" href="{{ asset('admin/assets/images/favicon.ico') }}" />
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  @stack('css')

</head>

<body>

<div class="container-scroller">

    <!-- Navbar -->
    @include('admin.partials.navbar')

    <div class="container-fluid page-body-wrapper">

        <!-- Sidebar -->
        @include('admin.partials.sidebar')

        <!-- Mobile overlay (closes sidebar on tap) -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Main Content -->
        <div class="main-panel">
            <div class="content-wrapper">

                @yield('content')

            </div>

            <!-- Footer -->
            @include('admin.partials.footer')
        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- base:js -->
<script src="{{ asset('admin/assets/vendors/js/vendor.bundle.base.js') }}"></script>
<!-- endinject -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- Plugin js for this page -->
<script src="{{ asset('admin/assets/vendors/chart.js/chart.umd.js') }}"></script>
<script src="{{ asset('admin/assets/js/jquery.cookie.js') }}"></script>
<!-- End plugin js for this page -->

<!-- inject:js -->
<script src="{{ asset('admin/assets/js/off-canvas.js') }}"></script>
<script src="{{ asset('admin/assets/js/hoverable-collapse.js') }}"></script>
<script src="{{ asset('admin/assets/js/template.js') }}"></script>
<script src="{{ asset('admin/assets/js/settings.js') }}"></script>
<script src="{{ asset('admin/assets/js/todolist.js') }}"></script>
<!-- endinject -->

<!-- Custom js for this page -->
<!-- <script src="{{ asset('admin/assets/js/dashboard.js') }}"></script> -->
<!-- End custom js for this page -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Buttons extension -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: '{{ session('success') }}',
        confirmButtonColor: '#53a92c'
    });
</script>
@endif

<script>
function previewImage(event) {
    let input = event.target;
    let preview = document.getElementById('preview');
    let oldImage = document.getElementById('oldImage');

    if (input.files && input.files[0]) {
        let reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';

            // hide old image when new selected
            if (oldImage) {
                oldImage.style.display = 'none';
            }
        }

        reader.readAsDataURL(input.files[0]);
    }
}
</script>

@if(session('info'))
<script>
    Swal.fire({
        icon: 'info',
        title: 'Info',
        text: '{{ session('info') }}',
        confirmButtonColor: '#53a92c'
    });
</script>
@endif

<script>
$(document).on('click', '.delete-btn', function () {

    let url = $(this).data('url');

    Swal.fire({
        title: "Are you sure?",
        text: "This record will be deleted permanently!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, delete it",
        cancelButtonText: "Cancel",
        confirmButtonColor: "#dc3545",
        cancelButtonColor: "#6c757d"
    }).then((result) => {

        if (result.isConfirmed) {
            window.location.href = url; // SIMPLE REDIRECT DELETE
        }

    });

});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // 1. Dropdown internal click protection
    const notificationDropdown = document.querySelector('.custom-notification-dropdown');
    if (notificationDropdown) {
        notificationDropdown.addEventListener('click', function (e) {
            e.stopPropagation(); 
        });
    }

    // Custom Border Bottom style change on tab switch
    const tabs = document.querySelectorAll('#notificationTab button');
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => {
                t.classList.remove('text-success');
                t.classList.add('text-secondary');
                t.style.borderBottom = "none";
            });
            this.classList.remove('text-secondary');
            this.classList.add('text-success');
        });
    });
    document.getElementById('unread-tab').style.borderBottom = "2px solid #53a92c";
    document.getElementById('unread-tab').addEventListener('click', function() { this.style.borderBottom = "2px solid #53a92c"; });
    document.getElementById('read-tab').addEventListener('click', function() { this.style.borderBottom = "2px solid #53a92c"; });

    // 2. Click Logic for Unread Row -> DB Sync & Move Row to Read Pane Live
    const unreadContainer = document.getElementById('unread-list-container');
    const readContainer = document.getElementById('read-list-container');

    if (unreadContainer) {
        unreadContainer.addEventListener('click', function (e) {
            const row = e.target.closest('.notification-item-row');
            if (!row || row.getAttribute('data-unread') !== 'true') return;

            const notiId = row.getAttribute('data-id');
            const iconClass = row.getAttribute('data-icon-class');
            const badgeBg = row.getAttribute('data-badge-bg');
            const title = row.querySelector('.notification-title-text').innerText;
            const body = row.querySelector('.notification-body-text').innerText;
            const timeText = row.querySelector('small').innerText;

            // Step A: Live Counter Deductions
            let currentCountBadge = document.getElementById('headerUnreadCount');
            let globalBellBadge = document.getElementById('globalBellBadge');
            
            if (currentCountBadge) {
                let count = parseInt(currentCountBadge.innerText) || 0;
                if (count > 0) {
                    count--;
                    currentCountBadge.innerText = count + " New";
                    if (globalBellBadge) {
                        if (count === 0) globalBellBadge.remove();
                        else globalBellBadge.innerText = count;
                    }
                }
            }

            // Step B: Animate & Remove from Unread Screen
            row.style.opacity = '0';
            setTimeout(() => {
                row.remove();
                if (unreadContainer.querySelectorAll('.notification-item-row').length === 0) {
                    unreadContainer.innerHTML = `<div class="text-center py-5 text-muted empty-state-notice"><i class="typcn typcn-bell mx-0 d-block mb-2 text-black-50" style="font-size: 32px;"></i><span style="font-size: 13px;">No unread messages!</span></div>`;
                }
            }, 250);

            // Step C: Construct New Read Element and Append to History Side with absolute icon centering
            const emptyReadNotice = readContainer.querySelector('.empty-state-notice');
            if (emptyReadNotice) emptyReadNotice.remove();

            const newReadItem = document.createElement('div');
            newReadItem.className = "dropdown-item preview-item d-flex align-items-center border-bottom py-3 position-relative";
            newReadItem.style.cssText = "gap: 12px; width: 100%; box-sizing: border-box; background-color: #ffffff; opacity: 0; transition: all 0.3s ease;";
            newReadItem.innerHTML = `
                <div class="preview-thumbnail flex-shrink-0" style="width: 36px; height: 36px;">
                    <div class="preview-icon ${badgeBg} d-flex align-items-center justify-content-center rounded-circle w-100 h-100" style="opacity: 0.7;">
                        <i class="typcn ${iconClass} text-white d-flex align-items-center justify-content-center" style="font-size: 18px; width: 100%; height: 100%; line-height: 1; margin:0; padding:0;"></i>
                    </div>
                </div>
                <div class="preview-item-content flex-grow-1" style="min-width: 0; padding-right: 25px; word-wrap: break-word; white-space: normal;">
                    <h6 class="preview-subject font-weight-bold mb-1" style="font-size: 13px; line-height: 1.35; color: #8c8c8c;">${title}</h6>
                    <p class="font-weight-normal mb-1" style="font-size: 11.5px; line-height: 1.4; color: #9e9e9e;">${body}</p>
                    <small class="text-muted d-flex align-items-center font-weight-light mt-1" style="font-size: 10px; gap: 4px;"><i class="typcn typcn-watch" style="font-size: 12px;"></i>${timeText}</small>
                </div>
                <div class="status-dot-container flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 20px; height: 20px; margin-left: auto;">
                    <span class="rounded-circle" style="width: 8px; height: 8px; display: block; background-color: #dcdcdc;"></span>
                </div>
            `;
            readContainer.insertBefore(newReadItem, readContainer.firstChild);
            setTimeout(() => { newReadItem.style.opacity = '1'; }, 50);

            // Step D: Database Sync via Fetch API
            fetch(`/admin/notifications/${notiId}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .catch(error => console.error('Database Sync Error:', error));
        });
    }
});
</script>

@stack('scripts')

<script>
// Mobile sidebar toggle
(function () {
    const overlay = document.getElementById('sidebarOverlay');
    function isMobile() { return window.innerWidth <= 991; }

    // The mobile hamburger toggle (either offcanvas or minimize button on mobile view)
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-toggle="offcanvas"], [data-toggle="minimize"]');
        if (btn && isMobile()) {
            e.preventDefault();
            e.stopPropagation();
            document.body.classList.toggle('sidebar-open');
        }
    }, true); // capture phase to run before template.js

    // Close sidebar when overlay is tapped
    if (overlay) {
        overlay.addEventListener('click', function () {
            document.body.classList.remove('sidebar-open');
        });
    }

    // On resize to desktop, remove mobile class
    window.addEventListener('resize', function () {
        if (!isMobile()) {
            document.body.classList.remove('sidebar-open');
        }
    });
})();
</script>

</body>

</html>