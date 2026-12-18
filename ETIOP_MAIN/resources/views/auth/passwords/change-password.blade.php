@extends('layouts.master')
@section('title') @lang('translation.banner') @endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')  Password @endslot
@slot('title')  Change Password @endslot
@endcomponent

<div class="row" style="display: flex; justify-content: space-between; gap: 20px;">
  
    <div class="col-xl-6" style="flex: 1;">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Change Password</h4>
            </div><!-- end card header -->
            
            <div class="card-body">
                <div class="live-preview">
                    <form action="{{ route('userall.change-password') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                       
                       <div class="form-group">
    <label for="password">New Password</label>
    <input type="password" name="password" id="password" class="form-control" required>
    @error('password')
        <div class="text-danger mt-1">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="password_confirmation">Confirm Password</label>
    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
    @error('password_confirmation')
        <div class="text-danger mt-1">{{ $message }}</div>
    @enderror
</div>


                     

                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                    </form>
                </div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div><!-- end col -->
</div><!-- end row -->
@endsection

@section('script')
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" />
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Success alert after store, update, or delete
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

@endsection
