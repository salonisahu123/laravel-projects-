@extends('admin.layouts.app')

@section('title', 'Add Project')

@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/project.css') }}">
@endpush

@php
    use App\Helpers\PermissionHelper;
@endphp

@if(PermissionHelper::hasPermission('Projects', 'add'))

@section('content')

@include('admin.partials.breadcrumb', [
'title' => 'Add Project',
'breadcrumb' => [
['name' => 'Dashboard', 'url' => route('admin.dashboard')],
['name' => 'Projects', 'url' => route('admin.projects.index')],
['name' => 'Add Project']
]
])

<div class="content-wrapper">

    <div class="card shadow-sm border-0">

        <div class="card-body">

       <form action="{{ route('admin.projects.store') }}" method="POST">
    @csrf

    <div class="row">

        {{-- PROJECT NAME --}}
        <div class="col-md-4 mb-3">
            <label class="form-label fw-bold">Project Name</label>
            <input type="text" name="project_name" class="form-control" placeholder="Enter project name">

            @error('project_name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="col-md-4 mb-3">
        <label class="form-label fw-bold">Select Client</label>

     <select name="client_id" id="client_id" class="form-control">
    <option value="">Select Client</option>

    @foreach($clients as $client)
        <option value="{{ $client->id }}">
            {{ $client->name }}
        </option>
    @endforeach
</select>
    </div>

        {{-- COMPANY --}}
       <div class="col-md-4 mb-3">
    <label class="form-label fw-bold">Select Company</label>

    <select name="company_id" id="company_id" class="form-control">
        <option value="">Select Company</option>
    </select>

    @error('company_id')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

        {{-- STAGE --}}
        <!--<div class="col-md-4 mb-3">-->
        <!--    <label class="form-label fw-bold">Stage</label>-->

        <!--    <select name="stage_id" class="form-control">-->
        <!--        <option value="">Select Stage</option>-->

        <!--        @foreach($stages as $stage)-->
        <!--        <option value="{{ $stage->id }}">-->
        <!--            {{ $stage->stage_name }}-->
        <!--        </option>-->
        <!--        @endforeach-->
        <!--    </select>-->

        <!--    @error('stage')-->
        <!--        <small class="text-danger">{{ $message }}</small>-->
        <!--    @enderror-->
        <!--</div>-->


        {{-- COMPLETION DATE --}}
        <div class="col-md-4 mb-3">
            <label class="form-label fw-bold">Expected Completion Date</label>
            <input type="date" name="expected_completion_date" class="form-control">

            @error('expected_completion_date')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- ASSIGN STAFF --}}
        <div class="col-md-4 mb-3">
            <label class="form-label fw-bold">Assign Staff</label>

            <div class="custom-select-wrapper">

                <div class="custom-select-box" id="selectBox">
                    <div id="selectedTags" class="selected-tags">
                        <span id="staffPlaceholder" class="text-muted">Select Staff</span>
                    </div>
                    <i class="fa fa-chevron-down"></i>
                </div>

                <div class="custom-dropdown" id="dropdown">

                    <input type="text" id="searchStaff" class="form-control" placeholder="Search staff...">

                    <div class="options">

                        @foreach($staffs as $staff)
                        <div class="option" data-id="{{ $staff->id }}" data-name="{{ $staff->name }}">
                            {{ $staff->name }}
                        </div>
                        @endforeach

                    </div>

                </div>

            </div>

            <div id="selectedInputs"></div>

            @error('assigned_staff_ids')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

      
        {{-- PROJECT TYPE --}}
        <div class="col-md-4 mb-3">
            <label class="form-label fw-bold">Project Type</label>
        
            <select name="project_type"
                    id="project_type"
                    class="form-control">
                <option value="">Select Type</option>
                <option value="CTE">CTE</option>
                <option value="CTO">CTO</option>
                <option value="EC">EC</option>
            </select>
        
            @error('project_type')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        
        {{-- EC PROJECT CLASSIFICATION --}}
        <div class="col-md-4 mb-3"
             id="ecProjectClassificationWrapper"
             style="display:none;">
        
            <label class="form-label fw-bold">
                EC Project Classification
            </label>
        
            <select name="ec_project_classification"
                    id="ec_project_classification"
                    class="form-control">
                <option value="">Select Classification</option>
                <option value="infrastructure">
                    Infrastructure Development Project
                </option>
                <option value="other">
                    Other EC Project
                </option>
            </select>
        
            <small class="text-muted">
                Form 1A is applicable only for Infrastructure Development projects.
            </small>
        
            @error('ec_project_classification')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
       

       <div class="col-md-12 mb-3">
          <div id="documentChecklist" style="display:none;"></div>
       </div>

        {{-- NOTES --}}
        <div class="col-md-12 mb-3">
            <label class="form-label fw-bold">Notes</label>
            <textarea name="notes" class="form-control" rows="3"></textarea>

            @error('notes')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

    </div>

    {{-- BUTTONS --}}
    <div class="text-end">

        <a href="{{ route('admin.projects.index') }}" class="btn btn-light border">
            Cancel
        </a>

        <button type="submit" class="btn btn-dark">
            Save Project
        </button>

    </div>

</form>

        </div>

    </div>

</div>

@else

<div class="content-wrapper">
    <div class="alert alert-danger">
        <h5 class="mb-1">
            <i class="fa fa-ban"></i> Access Denied
        </h5>
        You do not have permission to add projects.
    </div>
</div>

@endif

@endsection

@push('scripts')


<script>
let selected = [];

const box = document.getElementById("selectBox");
const dropdown = document.getElementById("dropdown");
const search = document.getElementById("searchStaff");
const selectedTags = document.getElementById("selectedTags");
const selectedInputs = document.getElementById("selectedInputs");

function updatePlaceholder() {
    const placeholder = document.getElementById('staffPlaceholder');

    if (selected.length > 0) {
        placeholder.style.display = 'none';
    } else {
        placeholder.style.display = 'block';
    }
}

const options = document.querySelectorAll(".option");

// OPEN / CLOSE DROPDOWN
box.addEventListener("click", function(e) {
    e.stopPropagation();
    dropdown.style.display =
        dropdown.style.display === "block" ? "none" : "block";
});

    // CLOSE ON OUTSIDE CLICK
    document.addEventListener("click", function(e) {
        if (!box.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = "none";
        }
    });

    // SEARCH FILTER

    search.addEventListener("keyup", function() {

        let value = this.value.toLowerCase();

        options.forEach(opt => {

            let id = opt.getAttribute("data-id");
            let text = opt.textContent.toLowerCase();

            // IF ALREADY SELECTED → ALWAYS HIDE
            if (selected.includes(id)) {
                opt.style.display = "none";
                return;
            }

            // SEARCH FILTER
            if (text.includes(value)) {
                opt.style.display = "block";
            } else {
                opt.style.display = "none";
            }
        });

    });

    // SELECT STAFF
    options.forEach(option => {
        option.addEventListener("click", function() {

            let id = this.getAttribute("data-id");
            let name = this.getAttribute("data-name");

            if (selected.includes(id)) return;

            selected.push(id);

            // HIDE FROM LIST
            this.style.display = "none";

            // HIDDEN INPUT
            let input = document.createElement("input");
            input.type = "hidden";
            input.name = "assigned_staff_ids[]";
            input.value = id;
            input.id = `input_${id}`;
            selectedInputs.appendChild(input);

            // TAG UI
            let tag = document.createElement("span");
            tag.className = "tag";
            tag.id = `tag_${id}`;
            tag.innerHTML = `${name} <i class="fa fa-times"></i>`;

            // REMOVE ACTION
            tag.querySelector("i").addEventListener("click", function(e) {
                e.stopPropagation();

                // remove from array
                selected = selected.filter(i => i !== id);

                // remove hidden input
                document.getElementById(`input_${id}`).remove();

                // remove tag
                document.getElementById(`tag_${id}`).remove();

                // SHOW BACK IN LIST
                document.querySelector(`.option[data-id="${id}"]`).style.display = "block";

                updatePlaceholder();
            });

            selectedTags.appendChild(tag);

            updatePlaceholder();
        });
    });

const projectTypeSelect = document.getElementById('project_type');
const ecProjectClassificationWrapper = document.getElementById('ecProjectClassificationWrapper');
const ecProjectClassification = document.getElementById('ec_project_classification');

const documentChecklist = document.getElementById('documentChecklist');

const allDocs = @json($categories);

projectTypeSelect.addEventListener('change', function () {

    let type = this.value;

    if (type === 'EC') {
        ecProjectClassificationWrapper.style.display = 'block';
    } else {
        ecProjectClassificationWrapper.style.display = 'none';
        ecProjectClassification.value = '';
    }

    if (!type || !allDocs[type]) {
        documentChecklist.style.display = 'none';
        return;
    }

    let html = `
        <div class="card border shadow-sm">

            <div class="card-header d-flex justify-content-between align-items-center">

                <strong>Required Document Checklist (${type})</strong>

                <label>
                    <input type="checkbox" id="selectAllDocs">
                    Select All
                </label>

            </div>

            <div class="card-body">
    `;

    let count = 0;

    Object.keys(allDocs[type]).forEach(section => {

        html += `
            <h6 class="document-section-title">
                ${section}
            </h6>
        `;

        allDocs[type][section].forEach(doc => {

            html += `
                <div class="form-check mb-2">

                    <input
                        class="form-check-input document-checkbox"
                        type="checkbox"
                        name="documents[]"
                        value="${doc.id}"
                        id="doc_${count}">

                    <label class="form-check-label" for="doc_${count}">
                        ${doc.document_name}
                    </label>

                </div>
            `;

            count++;
        });

    });

    html += `
            </div>
        </div>
    `;

    documentChecklist.innerHTML = html;
    documentChecklist.style.display = 'block';

    document.getElementById('selectAllDocs').addEventListener('change', function () {
        document.querySelectorAll('.document-checkbox')
            .forEach(cb => cb.checked = this.checked);
    });

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const clientSelect = document.getElementById('client_id');
    const companyDropdown = document.getElementById('company_id');

    clientSelect.addEventListener('change', function () {

        let clientId = this.value;

        companyDropdown.innerHTML = '<option value="">Loading...</option>';

        if (!clientId) {
            companyDropdown.innerHTML = '<option value="">Select Company</option>';
            return;
        }

        fetch(`{{ url('admin/get-client-companies') }}/${clientId}`)
            .then(res => res.json())
            .then(res => {

                let html = '<option value="">Select Company</option>';

                if (res.status && res.data) {
                    res.data.forEach(company => {
                        html += `<option value="${company.id}">${company.name}</option>`;
                    });
                }

                companyDropdown.innerHTML = html;
            })
            .catch(() => {
                companyDropdown.innerHTML = '<option value="">Error loading companies</option>';
            });
    });

});
</script>

@endpush