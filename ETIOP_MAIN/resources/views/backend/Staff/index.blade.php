@extends('layouts.master')
@section('title')
@lang('translation.staff')
@endsection
@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
<!-- DataTables Responsive CSS -->
<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet"
    type="text/css" />
<link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
@endsection



@section('content')
<style>
/* Style for the switch */
.switch {
    position: relative;
    display: inline-block;
    width: 34px;
    height: 20px;
}

.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    transition: 0.4s;
    border-radius: 50px;
}

.slider:before {
    position: absolute;
    content: "";
    height: 12px;
    width: 12px;
    border-radius: 50px;
    left: 4px;
    bottom: 4px;
    background-color: white;
    transition: 0.4s;
}

input:checked+.slider {
    background-color: #4CAF50;
}

input:checked+.slider:before {
    transform: translateX(14px);
}
</style>
@component('components.breadcrumb')
@slot('li_1') Staff @endslot
@slot('title') Staff Data @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Staff</h5>
                                @if((isset($permissions)) && (  
    ($permissions['staff_add'] == 2)
))
                <a href="{{ route('staff.create') }}"><button class="btn btn-primary"><i class="ri-add-line align-bottom me-1"></i> Add New</button></a>
                @endif
            </div>

            <div class="card-body">
                <table id="fixed-header" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                    style="width:100%">
                    <thead>
                        <tr>
                            <th>SR No.</th>
                             @if((isset($permissions)) && (  
    ($permissions['staff_edit'] == 2)||  ($permissions['staff_delete'] == 2)
))
                            <th>Action</th>
                            @endif
                            <th>Profile Pic</th>
                            <th>Full Name</th>
                            <th>Number</th>
                            <th>Email</th>
                            <th>Gender</th>
                            <th>Role</th>
                            <th>Address</th>
                            <th>Join Date</th>
                             @if((isset($permissions)) && (  
    ($permissions['staff_change_status'] == 2)
)) 
                            <th>Status</th>
                            @endif
                             
                        </tr>
                    </thead>
                      @if((isset($permissions)) && (  
    ($permissions['staff_viewall'] == 2)||  ($permissions['staff_viewown'] == 2)
))
                    <tbody>
                        @foreach ($users as $key => $user)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                              @if((isset($permissions)) && (  
    ($permissions['staff_edit'] == 2)||  ($permissions['staff_delete'] == 2)
))
           
                            <td>
                                <div class="dropdown d-inline-block">
                                    <button class="btn btn-soft-secondary btn-sm dropdown" type="button"
                                        data-bs-toggle="dropdown" aria-expanded="false" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="More Actions">
                                        <i class="ri-more-fill align-middle"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <!-- <li><a href="{{ route('staff.show', $user->id) }}" class="dropdown-item"
                                                data-bs-toggle="tooltip" data-bs-placement="top" title="View"><i
                                                    class="ri-eye-fill align-bottom me-2 text-muted"></i> View</a></li> -->
                                                     @if((isset($permissions)) && (  
    ($permissions['staff_edit'] == 2)
))
           
                                        <li><a href="{{ route('staff.edit', $user->id) }}" class="dropdown-item"
                                                data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"><i
                                                    class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit</a>
                                        </li>
                                        @endif
                                          @if((isset($permissions)) && (  
    ($permissions['staff_delete'] == 2)
))

                                          <li>
    <form action="{{ route('staff.destroy', $user->id) }}" method="POST" style="display: inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="dropdown-item" onclick="return confirm('Are you sure you want to delete this user?')">
            <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete
        </button>
    </form>
</li>

                                        <!--<li>-->
                                        <!--    <button type="button" class="dropdown-item sa-warning"-->
                                        <!--        data-id="{{ $user->id }}" data-bs-toggle="tooltip"-->
                                        <!--        data-bs-placement="top" title="Delete">-->
                                        <!--        <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete-->
                                        <!--    </button>-->
                                        <!--</li>-->
                                        @endif
                                    </ul>
                                </div>
                            </td>
                            @endif
                            <td>
                                @if($user->avatar && file_exists(public_path($user->avatar)))
                                <a href="{{ asset($user->avatar) }}" target="_blank">
                                    <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}" class="etiop-avatar-img" onerror="this.style.display='none';this.parentElement.nextElementSibling.style.display='inline-flex';">
                                </a>
                                <span class="etiop-avatar-initial" style="display:none;">{{ strtoupper(substr($user->name ?? 'S', 0, 1)) }}</span>
                                @else
                                <span class="etiop-avatar-initial">{{ strtoupper(substr($user->name ?? 'S', 0, 1)) }}</span>
                                @endif
                            </td>
                            <td>{{ $user->name }} {{ $user->last_name }}</td>
                            <td>{{ $user->mobile_number }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->gender }}</td>
                            <td>{{ $user->role_name }}</td>
                            <td>{{ $user->address }}</td>
                            <td><span class="badge bg-info-subtle text-info">{{ $user->date_of_joining }}</span></td>
                            @if((isset($permissions)) && (  
    ($permissions['staff_change_status'] == 2)
)) <td>
                                <label class="switch">
                                    <input type="checkbox" class="status-toggle" data-id="{{ $user->id }}"
                                        {{ $user->status == 1 ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>
                            </td>
                            @endif
                           
                        </tr>
                        @endforeach
                    </tbody>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Hidden delete form -->

@endsection


@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"
    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />

<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    var tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

    // Success alert after store, update, or delete
    @if(session('success'))
    Swal.fire({
        title: 'Success!',
        text: '{{ session('
        success ') }}',
        icon: 'success',
        confirmButtonText: 'OK'
    });
    @endif

    // Add event listener to all delete buttons for staff
    document.querySelectorAll('.sa-warning').forEach(button => {
        button.addEventListener('click', function() {
            const staffId = this.getAttribute('data-id'); // Get the staff ID

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit the form to delete the staff member
                    document.getElementById('delete-form-' + staffId).submit();
                }
            });
        });
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    var tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

    // Success alert after store, update, or delete
    @if(session('success'))
    Swal.fire({
        title: 'Success!',
        text: '{{ session('success') }}',
        icon: 'success',
        confirmButtonText: 'OK'
    });
    @endif

    // Add event listener to all delete buttons for staff
    document.querySelectorAll('.sa-warning').forEach(button => {
        button.addEventListener('click', function() {
            const staffId = this.getAttribute('data-id'); // Get the staff ID

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit the form to delete the staff member
                    document.getElementById('delete-form-' + staffId).submit();
                }
            });
        });
    });

    // Add event listener to the toggle switch
    document.querySelectorAll('.status-toggle').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const userId = this.getAttribute('data-id');
            const status = this.checked ? 1 : 0; // Set status to 1 if checked, 0 if unchecked

            // Send AJAX request to update the user's status
            fetch("{{ route('userall.updateStatus') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        id: userId,
                        status: status
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Staff status updated successfully.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        // If update fails, reset the toggle
                        this.checked = !this.checked;
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to update the status.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    this.checked = !this.checked;
                });
        });
    });
});
</script>

<script src="{{ URL::asset('build/js/pages/datatables.init.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection