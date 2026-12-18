@extends('layouts.app')

@section('title', 'Timesheet')

@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
      .timesheet-section {
        padding: 20px 0px;
        overflow-y: auto;
    }
</style>
@endsection

@section('content')
<div class="row">

          <div class="col-xl-4">
<div class="timesheet-section p-4 bg-white shadow rounded">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 section-title text-primary">Timesheet Details</h5>
        <!--<button class="btn btn-outline-primary btn-sm">See More</button>-->
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle mb-0" id="timesheet-details-table">
            <thead class="table-light">
                <tr>
                    <th style="width: 30%;">Date</th>
                    <th style="width: 30%;">Total Time</th>
                    <th style="width: 30%;">Status</th>
                </tr>
            </thead>
            <tbody id="timesheet-details-table-body">
                <!-- Timesheet data will be injected here -->
            </tbody>
        </table>
    </div>
</div>

                   
                </div>
     



    <div class="col-xl-8">
        <div class="card card-h-100">
            <div class="card-body">
                <div id="calendar"></div>
            </div>
        </div>
    </div>


</div>

<div class="modal fade" id="timesheet-modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header p-3 bg-info-subtle">
                <h5 class="modal-title" id="modal-title">Timesheet</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body p-4">
                <form id="form-timesheet" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf
                    <input type="hidden" id="eventid" name="eventid" />
                    <input type="hidden" id="category_type" name="category_type" />

                    <div class="mb-3">
                        <label class="form-label">Related To <span class="text-danger">*</span></label>
                        <select name="related_to" class="form-select" id="related_to" required>
                            <option value="">Select</option>
                            <option value="Task">Task</option>
                        </select>
                    </div>

                    <div class="mb-3 task-select-box d-none">
                        <label class="form-label">Task</label>
                        <select name="task_id" class="form-select" id="task_id">
                            <option value="">Select Task</option>
                            @foreach($tasks as $task)
                                <option value="{{ $task->id }}">{{ $task->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control" id="date" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Document</label>
                        <input type="file" name="document" class="form-control" id="document">
                        <div class="mt-2">
                            <img id="document-preview" src="#" alt="Preview"
                                style="display:none; max-width:200px; height:auto; border:1px solid #ccc; padding:5px;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Start Time <span class="text-danger">*</span></label>
                        <input type="time" name="start_time" class="form-control" id="start_time" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">End Time <span class="text-danger">*</span></label>
                        <input type="time" name="end_time" class="form-control" id="end_time" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Total Time</label>
                        <input type="text" name="total_time_each" class="form-control" id="total_time" readonly>
                    </div>
  <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" id="description" rows="3"
                            placeholder="Enter description..."></textarea>
                    </div>
                    <div class="hstack gap-2 justify-content-end">
                        <button type="button" class="btn btn-soft-danger" id="btn-delete-event">Delete</button>
                        <button type="submit" class="btn btn-success" id="btn-save-event">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Image preview
    $('#document').on('change', function () {
        const file = this.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#document-preview').attr('src', e.target.result).show();
            };
            reader.readAsDataURL(file);
        } else {
            $('#document-preview').hide();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const calendarEl = document.getElementById('calendar');

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'timeGridWeek',
            editable: true,
            selectable: true,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'timeGridWeek,timeGridDay'
            },
            eventDisplay: 'block',
            events: '/timefetch-events',

            // On calendar navigation (week/month/day change)
            datesSet: function (info) {
                const start = info.startStr;
                const end = info.endStr;
                loadtimesheet(start, end);
            },

            dateClick: function (info) {
 const clickedDate = new Date(info.dateStr);
    const today = new Date();
    
    console.log('today is' , today);
    
    const isToday = clickedDate.toDateString() === today.toDateString();
    
    console.log('isToday' , isToday);

    if (isToday) {
        resetForm(info.dateStr); 
    } else {
        alert("You can only add a timesheet for today's date.");
    }
    },

         eventClick: function (info) {
    const e = info.event;

    const clickedDate = new Date(e.startStr); // Event's start date
    const today = new Date();

    // Check if the event date is today
    const isToday = clickedDate.toDateString() === today.toDateString();

    if (!isToday) {
        alert("You can only edit timesheet for today's date.");
        return;
    }

    $('#eventid').val(e.id);
    $('#related_to').val(e.extendedProps.related_to).trigger('change');
    $('#task_id').val(e.extendedProps.task_id);
    $('#date').val(e.startStr.split('T')[0]);
    $('#start_time').val(e.extendedProps.start_time);
    $('#end_time').val(e.extendedProps.end_time);
    $('#total_time').val(e.extendedProps.total_time_each);
    $('#description').val(e.extendedProps.description || '');

    if (e.extendedProps.document) {
        $('#document-preview').attr('src', '/uploads/timesheets/' + e.extendedProps.document).show();
    } else {
        $('#document-preview').hide();
    }

    $('#timesheet-modal').modal('show');
}

        });

        calendar.render();

        function resetForm(date = '') {
            $('#form-timesheet')[0].reset();
            $('#eventid').val('');
            $('#date').val(date);
            $('#related_to').val('').trigger('change');
            $('#task_id').val('');
            $('#total_time').val('');
                                    $('#description').val('');

            $('#document-preview').hide();
            $('#timesheet-modal').modal('show');
        }

        // Show/hide task selector based on related_to
        $('#related_to').on('change', function () {
            if ($(this).val() === 'Task') {
                $('.task-select-box').removeClass('d-none');
            } else {
                $('.task-select-box').addClass('d-none');
                $('#task_id').val('');
            }
        });

        // Calculate total time on start/end change
        $('#start_time, #end_time').on('change', function () {
            const start = $('#start_time').val();
            const end = $('#end_time').val();
            if (start && end) {
                const diff = calculateTimeDiff(start, end);
                $('#total_time').val(diff);
            }
        });

        function calculateTimeDiff(start, end) {
            const [sh, sm] = start.split(':').map(Number);
            const [eh, em] = end.split(':').map(Number);
            let minutes = (eh * 60 + em) - (sh * 60 + sm);
            if (minutes < 0) minutes += 1440; // Cross-midnight case
            const hrs = Math.floor(minutes / 60);
            const mins = minutes % 60;
            return `${hrs.toString().padStart(2, '0')}:${mins.toString().padStart(2, '0')}`;
        }

        // Submit form (create/update timesheet)
        $('#form-timesheet').on('submit', function (e) {
            e.preventDefault();
            const id = $('#eventid').val();
            const url = id ? `/timesheet/${id}` : '/timesheet';
            const formData = new FormData(this);
            if (id) formData.append('_method', 'PUT');

            $.ajax({
                url: url,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function () {
                    $('#timesheet-modal').modal('hide');
                    calendar.refetchEvents();
                    const view = calendar.view;
                    loadtimesheet(view.activeStart.toISOString().split('T')[0], view.activeEnd.toISOString().split('T')[0]);
                },
                error: function (xhr) {
                    alert("Something went wrong!");
                    console.error(xhr.responseText);
                }
            });
        });

        // Delete timesheet
        $('#btn-delete-event').on('click', function () {
            const id = $('#eventid').val();
            if (!id) return;

            if (confirm('Are you sure you want to delete this timesheet?')) {
                $.ajax({
                    url: `/timesheet/${id}`,
                    method: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        _method: 'DELETE'
                    },
                    success: function () {
                        $('#timesheet-modal').modal('hide');
                        calendar.refetchEvents();
                        const view = calendar.view;
                        loadtimesheet(view.activeStart.toISOString().split('T')[0], view.activeEnd.toISOString().split('T')[0]);
                    },
                    error: function (xhr) {
                        alert('Delete failed!');
                        console.error(xhr.responseText);
                    }
                });
            }
        });

        // Load timesheet summary & events for given week
        function loadtimesheet(startDate, endDate) {
            $.get('/timefetch-summary', { start: startDate, end: endDate }, function (data) {
                const now = new Date();
                let upcomingHtml = '';
                let missedHtml = '';

                (data.events || []).forEach(event => {
                    const startTime = new Date(event.start);
                    const endTime = new Date(event.end);
                    const status = (event.extendedProps.status || '').toLowerCase();
                    const taskName = event.title || 'Timesheet Entry';
                    const isPast = endTime < now;
                    const alertClass = status === 'cancel' ? 'danger' : 'info';

                    const html = `
                        <div class="alert alert-${alertClass} border mb-2">
                            <strong>${taskName}</strong><br>
                            <small>Status: ${status.toUpperCase()}</small><br>
                            <strong>Date:</strong> ${startTime.toLocaleDateString()}<br>
                            <strong>Time:</strong> ${event.extendedProps.start_time} - ${event.extendedProps.end_time}
                        </div>
                    `;

                    if (status === 'cancel' || (status === 'pending' && isPast)) {
                        missedHtml += html;
                    } else if (!isPast) {
                        upcomingHtml += html;
                    }
                });

                // Populate timesheet table
                const tableBody = document.getElementById('timesheet-details-table-body');
                tableBody.innerHTML = '';

                (data.all || []).forEach(item => {
                    const totalTimeSeconds = item.total_time || 0;
                    const hours = Math.floor(totalTimeSeconds / 3600);
                    const minutes = Math.floor((totalTimeSeconds % 3600) / 60);
                    const formattedTime = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:00`;
                    const isHalfDay = totalTimeSeconds < 30600; // less than 8.5 hours
                    const timeDisplay = isHalfDay ? 'Half Day' : 'Present';

                    tableBody.innerHTML += `
                        <tr>
                            <td><button class="btn btn-link p-0">${item.date}</button></td>
                            <td><button class="btn btn-link p-0">${formattedTime}</button></td>
                            <td><button class="btn btn-link p-0 text-${isHalfDay ? 'warning' : 'success'}">${timeDisplay}</button></td>
                        </tr>
                    `;
                });

                $('#upcoming-event-list').html(upcomingHtml || '<div class="alert alert-info">No upcoming timesheet entries.</div>');
                $('#missing-cancel-event-list').html(missedHtml || '<div class="alert alert-light text-danger">No missed or cancelled entries.</div>');
            });
        }

        // Load for initial calendar week
        const currentView = calendar.view;
        loadtimesheet(currentView.activeStart.toISOString().split('T')[0], currentView.activeEnd.toISOString().split('T')[0]);
    });
</script>



@endsection
