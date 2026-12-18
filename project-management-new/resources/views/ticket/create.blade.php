@extends('layouts.app')

@section('title') Create Ticket @endsection

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/ticket.css') }}">
@endsection

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('ticket.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">

                {{-- TITLE --}}
                <div class="col-md-6 mb-3">
                    <label>Title *</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                {{-- DEPARTMENT --}}
                <div class="col-md-6 mb-3">
                    <label>Department *</label>
                    <select name="department_id" id="department_id" class="form-control" required>
                        <option value="">Select Department</option>

                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" data-code="{{ $dept->dept_code }}">
                                {{ $dept->dept_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- PROJECT (DYNAMIC BASED ON CLIENT CHECK) --}}
                <div class="col-md-6 mb-3" id="project_box" style="display:none;">
                    <label>Project *</label>
                    <select name="project_id" id="project_id" class="form-control">
                        <option value="">Select Project</option>
                    </select>
                </div>

                {{-- PRIORITY --}}
                <div class="col-md-6 mb-3">
                    <label>Priority *</label>
                    <select name="priority" class="form-control" required>
                        <option value="">Select</option>
                        <option value="Low">Low</option>
                        <option value="Medium">Medium</option>
                        <option value="High">High</option>
                        <option value="Critical">Critical</option>
                    </select>
                </div>

                {{-- EMAIL --}}
                <div class="col-md-6 mb-3">
                    <label>Email *</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                {{-- MOBILE --}}
                <div class="col-md-6 mb-3">
                    <label>Mobile *</label>
                    <input type="text" name="mobile_no" class="form-control" required>
                </div>

                {{-- SUBJECT --}}
                <div class="col-md-6 mb-3">
                    <label>Subject *</label>
                    <input type="text" name="subject" class="form-control" required>
                </div>

                {{-- FILE --}}
                <div class="col-md-6 mb-3">
                    <label>Attachment</label>
                    <input type="file" name="file" class="form-control">
                </div>

                {{-- DESCRIPTION --}}
                <div class="col-12 mb-3">
                    <label>Description *</label>
                    <textarea name="description" class="form-control" rows="5" required></textarea>
                </div>

                {{-- SUBMIT --}}
                <div class="col-12 text-end">
                    <button class="btn btn-primary">Create Ticket</button>
                    <a href="{{ route('ticket.index') }}" class="btn btn-secondary">Back</a>
                </div>

            </div>

        </form>

    </div>
</div>

@endsection

@section('script')
<script src="{{ asset('assets/js/ticket.js') }}"></script>

<script>
$('#department_id').on('change', function () {

    let dept_code = $(this).find(':selected').data('code');

    if (dept_code == 'client') {

        $.ajax({
            url: "/get-client-projects",
            type: "GET",
            success: function (res) {

                if (res.length > 0) {

                    $('#project_box').show();
                    $('#project_id').html('<option value="">Select Project</option>');

                    $.each(res, function (key, value) {
                        $('#project_id').append(`
                            <option value="${value.id}">
                                ${value.project_name}
                            </option>
                        `);
                    });

                } else {
                    $('#project_box').hide();
                    $('#project_id').html('');
                }
            }
        });

    } else {
        $('#project_box').hide();
        $('#project_id').html('');
    }
});
</script>

@endsection