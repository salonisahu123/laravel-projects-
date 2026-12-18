@extends('layouts.master')
@section('title') Enquiries @endsection
@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet" type="text/css" />
<link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
@component('components.breadcrumb')
@slot('li_1') Payment @endslot
@slot('title') Payment View @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Payment</h5>
            </div>
            <div class="card-body">
               
                <table id="fixed-headerr" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>SR No.</th>
                            <th>User Name</th>
                            <th>Phone No</th>
                            <th>Payment Date</th>
                            <th>Duration</th>
                            <th>Amount</th>
                            <th>Payment Status</th>
                            <th>Transaction ID</th>
                          
                        </tr>
                    </thead>
                    <?php
                    $payments = DB::table('payments')
                        ->join('users', 'payments.user_id', '=', 'users.id')
                        ->select('payments.*', 'users.name', 'users.mobile_number')
                        ->orderBy('payments.id', 'DESC')
                        ->get();

                      ?>
                    <tbody>
                        @foreach($payments as $key => $enquiry)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $enquiry->name }}</td>
                            <td>{{ $enquiry->mobile_number }}</td>
                            <td>{{ $enquiry->payment_date }}</td>
                            <td>{{ $enquiry->duration_type }}</td>
                            <td>{{ $enquiry->amount}}</td>
                            <td>{{ $enquiry->status}}</td>
                            <td>{{ $enquiry->trasaction_id}}</td>
                         
                        </tr>
                        @endforeach
                    </tbody>
                </table>
             
            </div>
        </div>
    </div>
</div>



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
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    var tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

    @if(session('success'))
    Swal.fire({
        title: 'Success!',
        text: '{{ session('success') }}',
        icon: 'success',
        confirmButtonText: 'OK'
    });
    @endif

    document.querySelectorAll('.sa-warning').forEach(button => {
        button.addEventListener('click', function() {
            const enquiryId = this.getAttribute('data-id');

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
                    document.getElementById('delete-form-' + enquiryId).submit();
                }
            });
        });
    });
});
</script>
@endsection
