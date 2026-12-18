@extends('layouts.app')

@section('title', 'Departments')

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/role.css') }}">
@endsection

@section('content')

@component('components.breadcrumb')
@slot('li_1') Departments @endslot
@slot('title') Departments Table @endslot
@endcomponent

<div class="row" style="display: flex; gap: 20px;">

    <!-- LEFT: LIST -->
    <div class="col-xl-6" style="flex: 1;">
        <div class="card">

            <div class="card-header">
                <h4 class="card-title mb-0">Departments</h4>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle" id="department-table">

                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Department Name</th>
                                <!--<th>Code</th>-->
                                <!--<th>Type</th> -->
                                <th>Created</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($departments as $key => $dept)

                            <tr>

                                <td>{{ $key + 1 }}</td>
                                <td>{{ $dept->dept_name }}</td>
                                <!--<td>{{ $dept->dept_code }}</td>-->

                                {{-- 🔥 GLOBAL / COMPANY LABEL --}}
                                <!--<td>-->
                                <!--    @if($dept->company_id == null)-->
                                <!--        <span class="badge bg-success">Global</span>-->
                                <!--    @else-->
                                <!--        <span class="badge bg-primary">Company</span>-->
                                <!--    @endif-->
                                <!--</td>-->

                                <td>{{ $dept->created_at->format('d M Y') }}</td>

                                <td>

                                    {{-- EDIT --}}
                                    <a href="{{ route('departments.index', ['edit' => $dept->id]) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="ri-pencil-line"></i>
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('departments.destroy', $dept->id) }}"
                                          method="POST"
                                          style="display:inline;">
                                        @csrf
                                        @method('DELETE')

                                        <button type="button"
                                                class="btn btn-sm btn-danger sa-warning">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>

                                </td>

                            </tr>

                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>

    <!-- RIGHT: FORM -->
    <div class="col-xl-6" style="flex: 1;">
        <div class="card">

            <div class="card-header">
                <h4 class="card-title mb-0">
                    {{ isset($editDepartment) ? 'Edit Department' : 'Add Department' }}
                </h4>
            </div>

            <div class="card-body">

                <form action="{{ isset($editDepartment)
                                ? route('departments.update', $editDepartment->id)
                                : route('departments.store') }}"
                      method="POST">

                    @csrf
                    @if(isset($editDepartment))
                        @method('PUT')
                    @endif

                    {{-- NAME --}}
                    <div class="mb-3">
                        <label>Department Name</label>
                        <input type="text"
                               name="dept_name"
                               class="form-control @error('dept_name') is-invalid @enderror"
                               value="{{ old('dept_name', $editDepartment->dept_name ?? '') }}"
                               placeholder="Enter Department Name">
                        @error('dept_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- CODE --}}
                  

                    <div class="text-end">
                        <button class="btn btn-primary">
                            {{ isset($editDepartment) ? 'Update' : 'Submit' }}
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

</div>

@endsection
@section('script')

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).on('click', '.sa-warning', function () {

    let form = $(this).closest('form');

    Swal.fire({
        title: 'Are you sure?',
        text: "Department delete ho jayega!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });

});
</script>

@endsection
