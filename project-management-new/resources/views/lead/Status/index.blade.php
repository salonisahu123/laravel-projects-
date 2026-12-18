@extends('layouts.app')

@section('title') Lead Statuses @endsection

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/lead.css') }}">
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Leads @endslot
    @slot('title') Lead Status Management @endslot
@endcomponent
@php
$permission = DB::table('permissions')->where('role_id',Auth::user()->role_id)->first();

@endphp

<div class="row" style="display: flex; justify-content: space-between; gap: 20px;">
    <!-- List of Statuses -->
    <div class="col-xl-6" style="flex: 1;">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">All Lead Statuses</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Status Name</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($statuses as $key => $status)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $status->status_name }}</td>
                                <td>{{ $status->created_at->format('F j, Y') }}</td>
                                <td>
                                     @if(Auth::user()->is_admin == 'ADM' || $permission->lead_status_edit== 2)
                                    <button class="btn btn-sm btn-warning" onclick="editStatus({{ $status->id }}, '{{ $status->status_name }}')">
                                        <i class="ri-edit-line"></i>
                                    </button>
                                    @endif
                             @if((Auth::user()->is_admin == 'ADM' ||$permission->lead_status_delete == 2 )  && $status->id != 24)


                                    <form action="{{ route('lead-statuses.destroy', $status->id) }}" method="POST" class="delete-form" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger sa-warning">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        @if($statuses->isEmpty())
                            <tr><td colspan="4" class="text-center">No statuses found.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Create/Update Form -->
          @if( Auth::user()->is_admin == 'ADM' ||$permission->lead_status_add == 2)

    <div class="col-xl-6" style="flex: 1;">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0" id="form-title">Add New Lead Status</h4>
            </div>
            <div class="card-body">
                <form id="status-form" method="POST" action="{{ route('lead-statuses.store') }}">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="form-method">
                    <input type="hidden" name="status_id" id="status-id">
                    <div class="form-group">
                        <label for="status_name">Status Name</label>
                        <input type="text" name="status_name" id="status-title" class="form-control" required>
                        @error('status_name')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary mt-3" id="form-submit">Add Status</button>
                    <button type="button" class="btn btn-secondary mt-3 d-none" id="cancel-edit" onclick="resetForm()">Cancel</button>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection


@section('script')
<script>
    window.storeStatusUrl = "{{ route('lead-statuses.store') }}";
    window.successMessage = "{{ session('success') }}";
</script>
<script src="{{ asset('assets/js/lead.js') }}"></script>
@endsection
