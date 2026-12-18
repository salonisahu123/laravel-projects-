$(document).ready(function () {

    let table;

    // ==============================
    // DataTable INIT (SAFE)
    // ==============================
    function initTable() {

        if ($.fn.DataTable.isDataTable('#quotation-table')) {
            $('#quotation-table').DataTable().destroy();
        }

        table = $('#quotation-table').DataTable({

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
    // DELETE CONFIRMATION
    // ==============================
    $(document).on('click', '.sa-warning', function () {

        let id = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "You won’t be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "No, cancel!"
        }).then((result) => {
            if (result.isConfirmed) {
                $('#delete-form-' + id).submit();
            }
        });
    });


    // ==============================
    // INIT AFTER FULL LOAD
    // ==============================
    $(window).on('load', function () {
        initTable();
    });

});