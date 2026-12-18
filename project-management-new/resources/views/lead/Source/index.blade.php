@extends('layouts.app')

@section('title') Lead Sources @endsection

@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/lead.css') }}">
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Leads @endslot
        @slot('title') Lead Source Management @endslot
    @endcomponent

    @php
$permission = DB::table('permissions')->where('role_id',Auth::user()->role_id)->first();

@endphp

    <div class="row" style="display: flex; justify-content: space-between; gap: 20px;">
        <!-- Source List -->
        <div class="col-xl-6" style="flex: 1;">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">All Lead Sources</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Source Name</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sources as $key => $source)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $source->source_name }}</td>
                                    <td>{{ $source->created_at->format('F j, Y') }}</td>
                                    <td>
                                        @if(Auth::user()->is_admin == 'ADM' || $permission->lead_source_edit == 2)
                                        <button class="btn btn-sm btn-warning" onclick="editSource({{ $source->id }}, '{{ $source->source_name }}')">
                                            <i class="ri-edit-line"></i>
                                        </button>
                                        @endif
                                              @if( Auth::user()->is_admin == 'ADM' || $permission->lead_source_delete == 2)

                                        <form action="{{ route('lead-sources.destroy', $source->id) }}" method="POST" style="display:inline;" class="delete-form">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger sa-warning">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            @if($sources->isEmpty())
                                <tr><td colspan="4" class="text-center">No sources found.</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Create/Update Form -->

           @if(  Auth::user()->is_admin == 'ADM' || $permission->lead_source_add == 2)
        <div class="col-xl-6" style="flex: 1;">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0" id="form-title">Add New Source</h4>
                </div>
                <div class="card-body">
                    <form id="source-form" method="POST" action="{{ route('lead-sources.store') }}">
                        @csrf
                        <input type="hidden" name="_method" value="POST" id="form-method">
                        <input type="hidden" name="source_id" id="source-id">
                        <div class="form-group">
                            <label for="source_name">Source Name</label>
                            <input type="text" name="source_name" id="source-title" class="form-control" required>
                            @error('source_name')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary mt-3" id="form-submit">Add Source</button>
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
    window.storeSourceUrl = "{{ route('lead-sources.store') }}";
    window.successMessage = "{{ session('success') }}";
</script>
<script src="{{ asset('assets/js/lead.js') }}"></script>
@endsection