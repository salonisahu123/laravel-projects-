$(document).ready(function () {

    $('#role-table').DataTable({
        paging: true,
        searching: true,
        info: true,
        lengthChange: true,
        pageLength: 5,
        lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]]
    });

    $('.sa-warning').on('click', function () {
        var roleId = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "You won’t be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "No, cancel!"
        }).then((result) => {
            if (result.isConfirmed) {
                $('#delete-form-' + roleId).submit();
            }
        });
    });

});