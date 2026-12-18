@extends('layouts.app')

@section('title','Teams')

@section('content')

@component('components.breadcrumb')
@slot('li_1') Team @endslot
@slot('title') Team List @endslot
@endcomponent

<div class="row">
<div class="col-xl-12">
<div class="card">

<div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="card-title mb-0">Team Table</h4>

    <a href="{{ route('teams.create') }}" class="btn btn-primary">
        <i class="ri-add-line me-1"></i> Add Team
    </a>
</div>

<div class="card-body">

<div class="">
<table class="table table-bordered align-middle" id="team-table">

<thead class="table-light">
<tr>
    <th>#</th>
    <th>Action</th>
    <th>Team Name</th>
    <th>Members</th>
</tr>
</thead>

<tbody>

@forelse($teams as $key => $team)

<tr>
<td>{{ $key + 1 }}</td>

<td class="text-nowrap">

<a href="{{ route('teams.show',$team->id) }}"
class="btn btn-info btn-sm text-white"
title="View">
<i class="ri-eye-line"></i>
</a>

<a href="{{ route('teams.edit',$team->id) }}"
class="btn btn-warning btn-sm text-white"
title="Edit">
<i class="ri-pencil-line"></i>
</a>

<form action="{{ route('teams.destroy',$team->id) }}"
method="POST"
style="display:inline;">

@csrf
@method('DELETE')

<button type="submit"
class="btn btn-danger btn-sm"
title="Delete"
onclick="return confirm('Delete Team?')">
<i class="ri-delete-bin-line"></i>
</button>

</form>

</td>

<td>{{ $team->team_name }}</td>

<td>
<div class="d-flex align-items-center">

@foreach($team->employees->take(3) as $emp)

<div class="me-1" title="{{ $emp->name }}">

@if($emp->image)

<img src="{{ asset('uploads/employees/'.$emp->image) }}"
width="38"
height="38"
class="rounded-circle border"
style="object-fit:cover;">

@else

<img src="{{ asset('build/images/users/avatar-1.jpg') }}"
width="38"
height="38"
class="rounded-circle border">

@endif

</div>

@endforeach

@if($team->employees->count() > 3)

<div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center"
style="width:38px;height:38px;font-size:13px;">
+{{ $team->employees->count() - 3 }}
</div>

@endif

</div>
</td>

</tr>

@empty

<tr>
<td colspan="4" class="text-center text-muted">
No Team Found
</td>
</tr>

@endforelse

</tbody>

</table>
</div>

</div>
</div>
</div>
</div>

@endsection
@section('script')
<script>
    $(document).ready(function () {

    let table;

    // ==============================
    // DataTable INIT
    // ==============================
    function initTable() {

        if ($.fn.DataTable.isDataTable('#team-table')) {
            $('#team-table').DataTable().destroy();
        }

        table = $('#team-table').DataTable({

            dom:
                '<"row mb-3"<"col-md-6"B><"col-md-6 text-end"f>>' +
                'rt' +
                '<"row mt-3"<"col-md-6"l><"col-md-6 text-end"p>>',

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
    // DELETE CONFIRM (SweetAlert optional)
    // ==============================
    $(document).on('click', '.btn-danger', function (e) {

        let form = $(this).closest('form');

        // agar simple confirm use karna hai to uncomment:
        // return confirm("Delete Team?");

        e.preventDefault();

        Swal.fire({
            title: "Are you sure?",
            text: "This team will be deleted!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });


    // ==============================
    // INIT ON LOAD
    // ==============================
    $(window).on('load', function () {
        initTable();
    });

});
</script>
@endsection
    
    
    