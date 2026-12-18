$(document).ready(function () {

    // ==============================
    // Select2
    // ==============================
    $('#ClientFilter').select2({
        placeholder: "Select Client",
        allowClear: true,
        width: '100%'
    });


    let table;

    // ==============================
    // DataTable INIT (FIXED)
    // ==============================
    function initTable() {

        if ($.fn.DataTable.isDataTable('#client-table')) {
            $('#client-table').DataTable().destroy();
        }

        table = $('#client-table').DataTable({

            dom:
                '<"row mb-3"<"col-md-6"B><"col-md-6 text-end"f>>' +
                'rt' +
                '<"row mt-3"<"col-md-6"l><"col-md-6 text-end"p>>',

            buttons: [
                { extend: 'copy', className: 'btn btn-sm btn-primary' },
                { extend: 'csv', className: 'btn btn-sm btn-success' },
                { extend: 'excel', className: 'btn btn-sm btn-info' },
                { extend: 'pdf', className: 'btn btn-sm btn-danger' },
                { extend: 'print', className: 'btn btn-sm btn-dark' }
            ],

            responsive: true
        });
    }


    // ==============================
    // FILTER (FIXED PROPER WAY)
    // ==============================
    $('#ClientFilter').on('change', function () {

        let value = $(this).val();

        if (!value) {
            table.search('').columns().search('').draw();
        } else {
            table.column(3).search(value).draw(); // Name column
        }
    });


    // ==============================
    // DELETE CONFIRMATION
    // ==============================
    $(document).on('click', '.sa-warning', function () {

        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $('#delete-form-' + id).submit();
            }
        });
    });


    // ==============================
    // INIT ON LOAD
    // ==============================
    $(window).on('load', function () {
        initTable();
    });

});