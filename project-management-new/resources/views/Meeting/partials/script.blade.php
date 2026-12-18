<script>
$(document).ready(function () {
    if ($('#event-table').length) {
        $('#event-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('meetings.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false },
                { data: 'title', name: 'title' },
                { data: 'project_name', name: 'project_name', orderable: false },
                { data: 'discussion_badge', name: 'discussion_badge', orderable: false },
                { data: 'category_type', name: 'category_type' },
                { data: 'event_date', name: 'event_date' },
                { data: 'start_time', name: 'start_time' },
                { data: 'end_time', name: 'end_time' },
                { data: 'attendees', name: 'attendees', orderable: false },
                { data: 'status', name: 'status' },
            ],
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            responsive: true
        });
    }
});
</script>
