 $(document).ready(function () {
        $('.select2').select2();

        $('#testingType').change(function () {
            const type = $(this).val();
            $('#preTestingSection').toggle(type === 'pre');
            $('#postTestingSection').toggle(type === 'post');
        });
    });

    
    $(document).ready(function () {
        $('#testing-table').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            responsive: true
        });

        document.querySelectorAll('.sa-warning').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, delete it!",
                    cancelButtonText: "No, cancel!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(`delete-form-${id}`).submit();
                    }
                });
            });
        });
    });

$(document).ready(function () {

    $('.select2').select2();

    function toggleSections(type) {
        if (type === 'pre') {
            $('#preTestingSection').show();
            $('#postTestingSection').hide();
        } else if (type === 'post') {
            $('#preTestingSection').hide();
            $('#postTestingSection').show();
        } else {
            $('#preTestingSection').hide();
            $('#postTestingSection').hide();
        }
    }

    // initial load
    const currentType = $('#testingType').val();
    toggleSections(currentType);

    // change event
    $('#testingType').on('change', function () {
        toggleSections($(this).val());
    });

});