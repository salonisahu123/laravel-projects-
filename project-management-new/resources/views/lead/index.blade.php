@extends('layouts.app')

@section('title') Leads @endsection
@section('css')
<link rel="stylesheet" href="{{ asset('assets/css/lead.css') }}">
@endsection
@section('content')

@component('components.breadcrumb')
@slot('li_1') CRM @endslot
@slot('title') Lead Management @endslot
@endcomponent
@php

$permission = DB::table('permissions')->where('role_id',Auth::user()->role_id)->first();
@endphp
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Leads Table</h5>
        <div>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLabelModal" id="openLabelModal">Add Label</button>
          @if( Auth::user()->is_admin == 'ADM' ||$permission->lead_add == 2)
          <a href="{{ route('admin-leads.create') }}" class="btn btn-primary">Add New Lead</a>
          @endif
        </div>
      </div>

      <div class="card-body">
        <div class="mb-3 row">
          <div class="col-md-3">
            <select id="filterSource" class="form-select select2">
              <option value="">All Sources</option>
              @foreach($sources as $source)
              <option value="{{ $source->id }}">{{ $source->source_name }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-3">
            <select id="filterStatus" class="form-select select2">
              <option value="">All Statuses</option>
              @foreach($statuses as $status)
              <option value="{{ $status->id }}">{{ $status->status_name }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-3">
            <select id="filterLeadOwner" class="form-select select2">
              <option value="">All Owners</option>
              @foreach($owners as $leadowner)
              <option value="{{ $leadowner->id }}">{{ $leadowner->name }}</option>
              @endforeach
            </select>
          </div>

        </div>

        <table id="leads-table" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
          <thead>
            <tr>
              <th>S.No</th>
              <th>Actions</th>
              <th>Lead Name</th>
              <th>Company</th>
              <th>Source</th>
              <th>Created At</th>
              <th>Status</th>
              <th>Lead Owner</th>
              <th>Label</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Add Label Modal -->
<div class="modal fade" id="addLabelModal" tabindex="-1" aria-labelledby="addLabelModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="labelForm">
      @csrf
      <input type="hidden" name="table_name" value="leads">
      <input type="hidden" name="company_id" value="{{ Auth::id() }}">
      <input type="hidden" id="label_id" name="label_id"> <!-- used for edit -->

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addLabelModalLabel">Add Label</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div id="labelErrors" class="alert alert-danger d-none"></div>

          <div class="mb-3">
            <label for="label_name" class="form-label">Label Name</label>
            <input type="text" name="label_name" class="form-control" id="label_name">
          </div>

          <div class="mb-3">
            <label for="color" class="form-label">Color</label>
            <input type="color" name="color" class="form-control form-control-color" id="color" value="#563d7c" title="Choose label color">
          </div>

          <div class="mb-3">
            <label class="form-label">Existing Labels</label>
            <div id="labelList" class="d-flex flex-wrap gap-2">
              <!-- Labels will be dynamically loaded via JS -->
              <!-- Example Static Label -->
              <span class="badge d-flex align-items-center gap-2 text-white px-2 py-1" style="background-color:#28a745;">
                <span>Example</span>
                <i class="ri-pencil-line edit-label" data-id="1" style="cursor:pointer;"></i>
                <i class="ri-delete-bin-line delete-label" data-id="1" style="cursor:pointer;"></i>
              </span>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="labelSubmitBtn">Add Label</button>
        </div>
      </div>
    </form>
  </div>
</div>
<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- Follow Back Modal -->
<div class="modal fade" id="followBackModal" tabindex="-1" aria-labelledby="followBackModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="followBackForm">
      @csrf
      <input type="hidden" name="user_id" id="user_id" value="{{Auth::user()->id}}">
      <input type="hidden" name="lead_id" id="lead_id">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="followBackModalLabel">Schedule Follow Back</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div id="followBackErrors" class="alert alert-danger d-none"></div>
          <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="3" placeholder="Enter follow-up notes..."></textarea>
          </div>
          <div class="mb-3">
            <label for="follow_date" class="form-label">Date</label>
            <input type="date" name="follow_date" class="form-control" id="follow_date">
          </div>
          <div class="mb-3">
            <label for="follow_time" class="form-label">Time</label>
            <input type="time" name="follow_time" class="form-control" id="follow_time">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Follow Back</button>
        </div>
      </div>
    </form>
  </div>
</div>


<!--Quotation upload for model-->
<!-- Quotation Upload Modal -->
<div class="modal fade" id="quotationModal" tabindex="-1" aria-labelledby="quotationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="quotationUploadForm" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="lead_id" id="modalLeadId">
      <input type="hidden" name="status_id" id="modalStatusId">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="quotationModalLabel">Upload Quotation</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="file" name="quotation_file" class="form-control" required>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Upload & Change Status</button>
        </div>
      </div>
    </form>
  </div>
</div>


@endsection

@section('script')
<script>
  window.leadsIndexUrl = "{{ route('admin-leads.index') }}";
</script>
<script src="{{ asset('assets/js/lead.js') }}"></script>
@endsection