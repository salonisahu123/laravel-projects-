@extends('layouts.app')
@section('title') Add Timesheet @endsection

@section('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

@endsection

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Timesheet @endslot
    @slot('title') Add Timesheet @endslot
@endcomponent

<div class="row">
    <div class="col-xl-12">
        <form action="{{ route('timesheet.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Add Timesheet</h4>
                </div>
                <div class="card-body">
                    <div id="timesheet-rows">
                        @php
                            $oldRows = old('related_to', [null]); // to handle both fresh and error states
                        @endphp

                     @foreach($oldRows as $index => $oldRelated)
<div class="timesheet-row border border-dashed rounded p-3 mb-3">
    <input type="hidden" name="timesheet_id[]" value="{{ old('timesheet_id.' . $index, \Str::uuid()) }}">

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Related To <span class="text-danger">*</span></label>
            <select name="related_to[]" class="form-select related-to @error('related_to.' . $index) is-invalid @enderror">
                <option value="">Select</option>
                <option value="Task" {{ old('related_to.' . $index) == 'Task' ? 'selected' : '' }}>Task</option>
            </select>
            @error('related_to.' . $index)
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 task-select-box {{ old('related_to.' . $index) == 'Task' ? '' : 'd-none' }}">
            <label class="form-label">Task</label>
            <select name="task_id[]" class="form-select task-dropdown @error('task_id.' . $index) is-invalid @enderror">
                <option value="">Select Task</option>
                @foreach($tasks as $task)
                    <option value="{{ $task->id }}" {{ old('task_id.' . $index) == $task->id ? 'selected' : '' }}>{{ $task->title }}</option>
                @endforeach
            </select>
            @error('task_id.' . $index)
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Document</label>
            <input type="file" name="document[]" class="form-control @error('document.' . $index) is-invalid @enderror">
            @error('document.' . $index)
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Start Time <span class="text-danger">*</span></label>
            <input type="time" name="start_time[]" class="form-control start-time @error('start_time.' . $index) is-invalid @enderror" value="{{ old('start_time.' . $index) }}">
            @error('start_time.' . $index)
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">End Time <span class="text-danger">*</span></label>
            <input type="time" name="end_time[]" class="form-control end-time @error('end_time.' . $index) is-invalid @enderror" value="{{ old('end_time.' . $index) }}">
            @error('end_time.' . $index)
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Total Time</label>
            <input type="text" name="total_time_each[]" class="form-control total-time" value="{{ old('total_time_each.' . $index) }}" readonly>
        </div>

        <div class="col-md-12 d-flex justify-content-end">
            <button type="button" class="btn btn-success add-row me-2">+</button>
            <button type="button" class="btn btn-danger remove-row">-</button>
        </div>
    </div>
</div>
@endforeach

                    </div>
                </div>

                <div class="card-footer text-end">
                                                    <a href="{{ route('timesheet.show' , Auth::id()) }}" class="btn btn-secondary">Cancel</a>

                    <button type="submit" class="btn btn-primary">Save Timesheet</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    function calculateTimeDiff(start, end) {
        let [sh, sm] = start.split(":").map(Number);
        let [eh, em] = end.split(":").map(Number);
        let startMin = sh * 60 + sm;
        let endMin = eh * 60 + em;
        let totalMin = endMin - startMin;
        if (totalMin < 0) totalMin += 1440;
        let h = Math.floor(totalMin / 60);
        let m = totalMin % 60;
        return `${h}h ${m}m`;
    }

    $(document).ready(function () {
        $(document).on('click', '.add-row', function () {
            let newRow = $('.timesheet-row:first').clone();
            newRow.find('input, select').val('');
            newRow.find('.task-select-box').addClass('d-none');
            newRow.find('input[name="timesheet_id[]"]').val('{{ \Str::uuid() }}');
            $('#timesheet-rows').append(newRow);
        });

        $(document).on('click', '.remove-row', function () {
            if ($('.timesheet-row').length > 1) {
                $(this).closest('.timesheet-row').remove();
            }
        });

        $(document).on('change', '.related-to', function () {
            let row = $(this).closest('.timesheet-row');
            if ($(this).val() === 'Task') {
                row.find('.task-select-box').removeClass('d-none');
            } else {
                row.find('.task-select-box').addClass('d-none').find('select').val('');
            }
        });

        $(document).on('change', '.start-time, .end-time', function () {
            let row = $(this).closest('.timesheet-row');
            let start = row.find('.start-time').val();
            let end = row.find('.end-time').val();
            if (start && end) {
                let diff = calculateTimeDiff(start, end);
                row.find('.total-time').val(diff);
            }
        });

        // Trigger time calculation on load if old values are present
        $('.timesheet-row').each(function () {
            let row = $(this);
            let start = row.find('.start-time').val();
            let end = row.find('.end-time').val();
            if (start && end) {
                let diff = calculateTimeDiff(start, end);
                row.find('.total-time').val(diff);
            }
        });
    });
</script>
@endsection
