@extends('layouts.master')
@section('title') Requirement @endsection
@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
<!-- DataTables Responsive CSS -->
<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet" type="text/css" />
<link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
@component('components.breadcrumb')
@slot('li_1') Requirement @endslot
@slot('title') Requirement Data @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
       
            <div class="card-header align-items-center d-flex">
                <!--<h4 class="card-title mb-0 flex-grow-1">Requirements</h4>-->
            </div><!-- end card header -->

            <div class="card-body">
                <div class="live-preview">
                    <div class="table-responsive">
                 @if((isset($permissions)) && (($permissions['requirement_view'] == 2) || 
                               ($permissions['requirement_delete'] == 2)))
               <table id="fixed-headerr" class="table table-bordered dt-responsive nowrap table-striped align-middle"
                    style="width:100%">
                    <thead>
                        <tr>
                            <th>SR No.</th>
                             @if((isset($permissions)) && (($permissions['requirement_delete'] == 2)))
                            <th>Action</th>
                           @endif
                            <th>User Name</th>
                            <th>Email</th>
                            <th>Mobile No</th>
                            <th>Business Name </th>
                            <th>Message</th>
                            <th>Created At</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                       
                        @foreach($requirements as $key => $requirement)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                             @if((isset($permissions)) && (($permissions['requirement_delete'] == 2)))
                            <td>
                                <div class="dropdown d-inline-block">
                                    <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ri-more-fill align-middle"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        
                                        <li>
                                            <button type="button" class="dropdown-item sa-warning" data-id="{{ $requirement->id }}" data-bs-toggle="tooltip" title="Delete">
                                                <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete
                                            </button>
                                        </li>
                                      
                                    </ul>
                                </div>
                            </td>
                            @endif
                            <td>{{ $requirement->user->name }}</td>
                            <td>{{ $requirement->email }}</td>
                            <td>{{ $requirement->phone }}</td>
                              <td><a href="{{route('shop.show',$requirement->shop->id)}}">{{ $requirement->shop->shop_name ?? 'N/A' }}</a></td>
                            <td>{{ $requirement->message }}</td>
                            <td>{{ $requirement->created_at->format('d/m/Y') }}</td>
                           
                        </tr>
                        @endforeach
                    </tbody>
                </table>
              
                @endif
                  </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden delete form -->
@foreach($requirements as $requirement)
<form id="delete-form-{{ $requirement->id }}" action="{{ route('requirement.destroy', $requirement->id) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endforeach

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#fixed-headerr').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50, 100],
        order: [[0, 'asc']],
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search payments..."
        },
        
    });

    // SweetAlert success message
    @if(session('success'))
    Swal.fire({
        title: 'Success!',
        text: '{{ session('success') }}',
        icon: 'success',
        confirmButtonText: 'OK'
    });
    @endif
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {



    // ✅ SweetAlert delete confirmation
    document.querySelectorAll('.sa-warning').forEach(button => {
        button.addEventListener('click', function() {
            const requirementId = this.getAttribute('data-id');
            Swal.fire({
                title: "Are you sure?",
                text: "This requirement will be permanently deleted!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + requirementId).submit();
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire("Cancelled", "Your data is safe :)", "error");
                }
            });
        });
    });

});
</script>
@endsection
