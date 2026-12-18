@extends('layouts.master')
@section('title') Categories @endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1') Categories @endslot
@slot('title') Edit Category @endslot
@endcomponent

<div class="row col-xl-6">
    <!-- Edit Category Section -->
    <div class="col-xl-6" style="flex: 1;">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Update Category</h4>
            </div><!-- end card header -->
            
            <div class="card-body">
                <div class="live-preview">
                    <form action="{{ route('categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT') <!-- Specify PUT for update -->
                        
                        <div class="row mb-3">
                            <div class="col-lg-3">
                                <label for="category_name" class="form-label">Name</label>
                            </div>
                            <div class="col-lg-9">
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="category_name" 
                                    name="category_name" 
                                    placeholder="Enter Category name" 
                                    value="{{ $category->category_name }}" 
                                    required
                                >
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div><!-- end col -->
</div><!-- end row -->

@endsection

@section('script')
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection
