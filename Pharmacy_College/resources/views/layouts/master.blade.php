<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SRGI College of Pharmacy — Executive ERP')</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/pharmacy_logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/design-tokens.css') }}?v={{ filemtime(public_path('css/design-tokens.css')) }}">
    <link rel="stylesheet" href="{{ asset('admin/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/style.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/bootstrap-select.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/pharmacy-theme.css') }}?v={{ filemtime(public_path('admin/css/pharmacy-theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/industry-icons.css') }}?v={{ filemtime(public_path('css/industry-icons.css')) }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    @yield('css')
</head>

<body class="dashboard dashboard_1">

<div class="full_container">
<div class="inner_container">

    <x-admin-sidebar />

    <div id="content">
        <x-admin-header />

        <div class="midde_cont">
            <div class="container-fluid">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        <i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i> {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i> {{ $errors->first() }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>

        <x-admin-footer />
    </div>

</div>
</div>

<!-- Core JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('admin/js/popper.min.js') }}"></script>
<script src="{{ asset('admin/js/bootstrap.min.js') }}"></script>

<!-- Plugins -->
<script src="{{ asset('admin/js/animate.js') }}"></script>
<script src="{{ asset('admin/js/bootstrap-select.js') }}"></script>
<script src="{{ asset('admin/js/perfect-scrollbar.min.js') }}"></script>
<script src="{{ asset('admin/js/custom.js') }}"></script>
<script>
(function () {
    var sidebar = document.getElementById('sidebar');
    if (!sidebar) return;
    var STORAGE_KEY = 'srgiAdminSidebarScroll';

    function updatePerfectScrollbar() {
        if (window.ps && typeof window.ps.update === 'function') {
            window.ps.update();
        }
    }

    function restoreSidebarScroll() {
        var saved = sessionStorage.getItem(STORAGE_KEY);
        if (saved !== null) {
            sidebar.scrollTop = parseInt(saved, 10) || 0;
        }
        var activeLink = sidebar.querySelector('ul.components li.active > a');
        if (activeLink) {
            var sRect = sidebar.getBoundingClientRect();
            var aRect = activeLink.getBoundingClientRect();
            if (aRect.top < sRect.top + 60 || aRect.bottom > sRect.bottom - 20) {
                activeLink.scrollIntoView({ block: 'center', behavior: 'auto' });
            }
        }
        updatePerfectScrollbar();
    }

    restoreSidebarScroll();
    document.addEventListener('DOMContentLoaded', restoreSidebarScroll);

    sidebar.addEventListener('scroll', function () {
        sessionStorage.setItem(STORAGE_KEY, String(sidebar.scrollTop));
    }, { passive: true });

    sidebar.addEventListener('click', function (e) {
        var link = e.target.closest('a[href]');
        if (link && link.getAttribute('href') && !link.getAttribute('href').startsWith('javascript:')) {
            sessionStorage.setItem(STORAGE_KEY, String(sidebar.scrollTop));
        }
    });

    window.addEventListener('beforeunload', function () {
        sessionStorage.setItem(STORAGE_KEY, String(sidebar.scrollTop));
    });
})();
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- DataTables & Export Buttons -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$.fn.dataTable.ext.errMode = 'none';
$(document).ready(function () {
    $('.datatable').each(function () {
        if ($.fn.DataTable.isDataTable(this)) {
            $(this).DataTable().destroy();
        }
        let $table = $(this);
        let exportOpts = {
            columns: function (idx) {
                let txt = $table.find('thead th').eq(idx).text().trim().toLowerCase();
                return txt !== 'action' && txt !== 'actions';
            }
        };
        $table.DataTable({
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            responsive: true,
            autoWidth: false,
            dom: '<"d-flex justify-content-between align-items-center flex-wrap mb-2"lBf>rtip',
            buttons: [
                { extend: 'copy', className: 'btn btn-secondary btn-sm', exportOptions: exportOpts },
                { extend: 'csv', className: 'btn btn-info btn-sm', exportOptions: exportOpts },
                { extend: 'excel', className: 'btn btn-success btn-sm', exportOptions: exportOpts },
                { extend: 'pdf', className: 'btn btn-danger btn-sm', orientation: 'landscape', pageSize: 'A4', exportOptions: exportOpts },
                { extend: 'print', className: 'btn btn-dark btn-sm', exportOptions: exportOpts }
            ]
        });
    });

    if ($.fn.select2) {
        $('.select2').select2({ width: '100%' });
    }
});
</script>

@if (session('success') || session('error') || $errors->any())
@php
    $popupIsSuccess = session('success') ? true : false;
    $popupTitle = $popupIsSuccess ? 'Saved Successfully!' : 'Action Failed';
    $popupMessage = session('success') ?? session('error') ?? $errors->first();
    $popupPayload = [
        'icon' => $popupIsSuccess ? 'success' : 'error',
        'title' => $popupTitle,
        'text' => $popupMessage,
    ];
@endphp
<div class="modal fade" id="globalFlashModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content border-0 shadow-lg text-center p-4" style="border-radius: 16px;">
            <div class="mb-3">
                @if ($popupIsSuccess)
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; background: #ecfdf5; color: #059669; font-size: 28px;">
                        <i class="fa-solid fa-circle-check"></i>
                    </span>
                @else
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; background: #fef2f2; color: #dc2626; font-size: 28px;">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </span>
                @endif
            </div>
            <h5 class="font-weight-bold mb-2" style="color: #0A2540;">{{ $popupTitle }}</h5>
            <p class="text-muted mb-3" style="font-size: 14px;">{{ $popupMessage }}</p>
            <button type="button" class="btn btn-primary px-4" data-dismiss="modal" style="background: #0A2540; border-color: #0A2540;">OK</button>
        </div>
    </div>
</div>
<script>
$(document).ready(function () {
    var flashData = @json($popupPayload);

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: flashData.icon,
            title: flashData.title,
            text: flashData.text,
            confirmButtonText: 'OK',
            confirmButtonColor: '#0A2540',
            timer: flashData.icon === 'success' ? 3500 : undefined,
            timerProgressBar: flashData.icon === 'success'
        });
    } else {
        $('#globalFlashModal').modal('show');
    }
});
</script>
@endif

@yield('script')
<script defer src="{{ asset('vendor/lucide/lucide.min.js') }}?v={{ filemtime(public_path('vendor/lucide/lucide.min.js')) }}"></script>
<script defer src="{{ asset('js/industry-icons.js') }}?v={{ filemtime(public_path('js/industry-icons.js')) }}"></script>
</body>
</html>
