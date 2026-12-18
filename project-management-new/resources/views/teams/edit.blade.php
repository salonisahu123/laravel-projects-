@extends('layouts.app')

@section('title','Edit Team')

@section('content')

@component('components.breadcrumb')
@slot('li_1') Team @endslot
@slot('title') Edit Team @endslot
@endcomponent

<div class="row">
<div class="col-xl-12">
<div class="card">

<div class="card-header">
    <h4 class="card-title mb-0">Edit Team</h4>
</div>

<div class="card-body">

<form action="{{ route('teams.update',$team->id) }}" method="POST">
@csrf
@method('PUT')

<div class="row">

<div class="col-md-6 mb-3">
    <label>Team Name *</label>

    <input type="text"
           name="team_name"
           class="form-control"
           value="{{ old('team_name',$team->team_name) }}">
</div>

<div class="col-md-6 mb-3">
    <label>Select Employees *</label>

    <select name="employees[]"
            class="form-control select2"
            multiple>

        @foreach($employees as $employee)
            <option value="{{ $employee->id }}"
            {{ in_array($employee->id,$selectedEmployees) ? 'selected' : '' }}>
                {{ $employee->name }}
            </option>
        @endforeach

    </select>
</div>

</div>

<div class="text-end">
    <button type="submit" class="btn btn-primary">
        Update Team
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