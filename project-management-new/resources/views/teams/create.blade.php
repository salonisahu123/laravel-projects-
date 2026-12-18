@extends('layouts.app')

@section('title','Add Team')

@section('content')

@component('components.breadcrumb')
@slot('li_1') Team @endslot
@slot('title') Add Team @endslot
@endcomponent

<div class="row">
<div class="col-xl-12">
<div class="card">

<div class="card-header">
    <h4 class="card-title mb-0">Add Team</h4>
</div>

<div class="card-body">

<form action="{{ route('teams.store') }}" method="POST">
@csrf

<div class="row">

<div class="col-md-6 mb-3">
    <label>Team Name *</label>

    <input type="text"
           name="team_name"
           class="form-control"
           value="{{ old('team_name') }}"
           placeholder="Enter team name">
</div>

<div class="col-md-6 mb-3">
    <label>Select Employees *</label>

    <select name="employees[]"
            class="form-control select2"
            multiple>

        @foreach($employees as $employee)
            <option value="{{ $employee->id }}">
                {{ $employee->name }}
            </option>
        @endforeach

    </select>
</div>

</div>

<div class="text-end">
    <button type="submit" class="btn btn-primary">
        Save Team
    </button>

    <a href="{{ route('teams.index') }}"
       class="btn btn-secondary">
       Back
    </a>
</div>

</form>

</div>
</div>
</div>
</div>

@endsection
@section('script')

<script>
$(document).ready(function () {
    $('.select2').select2({
        placeholder: "Select Employees",
        allowClear: true,
        width: '100%'
    });
});
</script>

@endsection