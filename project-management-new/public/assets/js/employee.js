$(function () {

    // ==============================
    // Select2
    // ==============================
    $('#employeeFilter').select2({
        placeholder: "Select Employee",
        allowClear: true,
        width: '100%'
    });

    $('#roleFilter').select2({
        placeholder: "Select Role",
        allowClear: true,
        width: '100%'
    });


    let table;

    // ==============================
    // DataTable Init (SAFE)
    // ==============================
    function initDataTable() {

        if ($.fn.DataTable.isDataTable('#employee-table')) {
            $('#employee-table').DataTable().destroy();
        }

        table = $('#employee-table').DataTable({
            dom:
                "<'row mb-3'<'col-md-6 d-flex align-items-center'B><'col-md-6'f>>" +
                "<'row'<'col-12'tr>>" +
                "<'row mt-2'<'col-md-5'i><'col-md-7'p>>",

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
    // FILTER (SAFE + FIXED)
    // ==============================
    $.fn.dataTable.ext.search = $.fn.dataTable.ext.search || [];

    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {

        if (!table) return true;

        let selectedEmp = $('#employeeFilter').val();
        let selectedRole = $('#roleFilter').val();

        let row = table.row(dataIndex).node();
        if (!row) return true;

        let empId = String($(row).data('employee-id'));
        let roleId = String($(row).data('role-id'));

        if (selectedEmp && empId !== selectedEmp) {
            return false;
        }

        if (selectedRole && roleId !== selectedRole) {
            return false;
        }

        return true;
    });


    // ==============================
    // Trigger Filter
    // ==============================
    $(document).on('change', '#employeeFilter, #roleFilter', function () {
        if (table) {
            table.draw();
        }
    });


    // ==============================
    // Delete (SAFE event binding)
    // ==============================
    $(document).on('click', '.sa-warning', function () {

        let id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#delete-form-' + id).submit();
            }
        });
    });


    // ==============================
    // INIT EVERYTHING AFTER LOAD
    // ==============================
    $(window).on('load', function () {
        initDataTable();
    });

});