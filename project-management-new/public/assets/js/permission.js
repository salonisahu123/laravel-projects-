$(document).ready(function () {

    $('#permission-table').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
        responsive: true
    });

    $('.sa-warning').on('click', function () {
        var permissionId = $(this).data('id');
        Swal.fire({
            title: "Are you sure?",
            text: "You won’t be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "No, cancel!"
        }).then((result) => {
            if (result.isConfirmed) {
                $('#delete-form-' + permissionId).submit();
            }
        });
    });

 $(document).ready(function () {
    $('#roleFilter').select2({
        placeholder: "Select Role",
        width: '100%'
    });
});

    $('input[type="checkbox"]').on('change', function () {
        const checkedId = $(this).attr('id');

        if (checkedId.startsWith('all_') && checkedId.endsWith('_view')) {
            const module = checkedId.replace('all_', '').replace('_view', '');
            const ownId = module + '_show';
            if ($(this).is(':checked')) {
                $('#' + ownId).prop('checked', false);
            }
        } else if (checkedId.endsWith('_show')) {
            const module = checkedId.replace('_show', '');
            const allId = 'all_' + module + '_view';
            if ($(this).is(':checked')) {
                $('#' + allId).prop('checked', false);
            }
        }
    });

});