@extends('admin.layouts.app')

@section('title', 'Edit Project')

@push('css')
<link rel="stylesheet" href="{{ asset('admin/assets/css/project.css') }}">
@endpush

@php
    use App\Helpers\PermissionHelper;
@endphp

@if(PermissionHelper::hasPermission('Projects', 'edit'))

@section('content')

@include('admin.partials.breadcrumb', [
'title' => 'Edit Project',
'breadcrumb' => [
['name' => 'Dashboard', 'url' => route('admin.dashboard')],
['name' => 'Projects', 'url' => route('admin.projects.index')],
['name' => 'Edit Project']
]
])

<div class="content-wrapper">

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <form action="{{ route('admin.projects.update', $project->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    {{-- PROJECT NAME --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Project Name</label>
                        <input type="text" name="project_name"
                            value="{{ $project->project_name }}"
                            class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Select Client</label>
                
                    <select name="client_id" class="form-control" id="client_id">
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}"
                                {{ $project->client_id == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                    {{-- COMPANY --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Select Company</label>

                        <select name="company_id" id="company_id" class="form-control">

                            @foreach($companies as $company)
                            <option value="{{ $company->id }}"
                                {{ $project->company_id == $company->id ? 'selected' : '' }}>

                                {{ $company->company_name ?? $company->name }}

                            </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- STAGE --}}
                    <!--<div class="col-md-4 mb-3">-->
                    <!--    <label class="form-label fw-bold">Stage</label>-->

                    <!--    <select name="stage_id" class="form-control">-->

                    <!--        @foreach($stages as $stage)-->
                    <!--        <option value="{{ $stage->id }}"-->
                    <!--            {{ $project->stage == $stage->id ? 'selected' : '' }}>-->

                    <!--            {{ $stage->stage_name }}-->

                    <!--        </option>-->
                    <!--        @endforeach-->

                    <!--    </select>-->
                    <!--</div>-->

                    {{-- COMPLETION DATE --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Expected Completion Date</label>

                        <input type="date" name="expected_completion_date"
                            value="{{ \Carbon\Carbon::parse($project->expected_completion_date)->format('Y-m-d') }}"
                            class="form-control">
                    </div>

                    {{-- ASSIGN STAFF --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Assign Staff</label>

                        <div class="custom-select-wrapper">

                            <div class="custom-select-box" id="selectBox">

                                <div id="selectedTags" class="selected-tags"></div>
                                <i class="fa fa-chevron-down"></i>

                            </div>

                            <div class="custom-dropdown" id="dropdown">

                                <input type="text" id="searchStaff" class="form-control" placeholder="Search staff...">

                                <div class="options">

                                    @foreach($staffs as $staff)
                                    <div class="option"
                                        data-id="{{ $staff->id }}"
                                        data-name="{{ $staff->name }}">
                                        {{ $staff->name }}
                                    </div>
                                    @endforeach

                                </div>

                            </div>

                        </div>

                        <div id="selectedInputs"></div>
                    </div>

                    
                {{-- PROJECT TYPE --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Project Type</label>
                
                    <select name="project_type"
                            id="project_type"
                            class="form-control">
                        <option value="CTE" {{ $project->project_type == 'CTE' ? 'selected' : '' }}>CTE</option>
                        <option value="CTO" {{ $project->project_type == 'CTO' ? 'selected' : '' }}>CTO</option>
                        <option value="EC" {{ $project->project_type == 'EC' ? 'selected' : '' }}>EC</option>
                    </select>
                </div>
                
                {{-- EC PROJECT CLASSIFICATION --}}
                <div class="col-md-4 mb-3"
                     id="ecProjectClassificationWrapper"
                     style="{{ $project->project_type === 'EC' ? '' : 'display:none;' }}">
                
                    <label class="form-label fw-bold">
                        EC Project Classification
                    </label>
                
                    <select name="ec_project_classification"
                            id="ec_project_classification"
                            class="form-control">
                
                        <option value="">Select Classification</option>
                
                        <option value="infrastructure"
                            {{ $project->ec_project_classification === 'infrastructure' ? 'selected' : '' }}>
                            Infrastructure Development Project
                        </option>
                
                        <option value="other"
                            {{ $project->ec_project_classification === 'other' ? 'selected' : '' }}>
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
                        <div id="documentChecklist"></div>
                    </div>

                    {{-- NOTES --}}
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Notes</label>
                        <textarea name="notes" class="form-control">{{ $project->notes }}</textarea>
                    </div>

                </div>

                <div class="text-end">

                    <a href="{{ route('admin.projects.index') }}" class="btn btn-light border">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-dark">
                        Update Project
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
    // 🔥 IMPORTANT: preload already selected staff from DB
    let selected = @json($project -> assigned_staff_ids ?? []);

    const box = document.getElementById("selectBox");
    const dropdown = document.getElementById("dropdown");
    const search = document.getElementById("searchStaff");
    const selectedTags = document.getElementById("selectedTags");
    const selectedInputs = document.getElementById("selectedInputs");

    const options = document.querySelectorAll(".option");

    // OPEN / CLOSE DROPDOWN
    box.addEventListener("click", function(e) {
        e.stopPropagation();
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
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

            if (selected.includes(parseInt(id))) {
                opt.style.display = "none";
                return;
            }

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

            let id = parseInt(this.getAttribute("data-id"));
            let name = this.getAttribute("data-name");

            if (selected.includes(id)) return;

            selected.push(id);

            this.style.display = "none";

            // hidden input
            let input = document.createElement("input");
            input.type = "hidden";
            input.name = "assigned_staff_ids[]";
            input.value = id;
            input.id = `input_${id}`;
            selectedInputs.appendChild(input);

            // tag
            let tag = document.createElement("span");
            tag.className = "tag";
            tag.id = `tag_${id}`;
            tag.innerHTML = `${name} <i class="fa fa-times"></i>`;

            // REMOVE TAG
            tag.querySelector("i").addEventListener("click", function(e) {
                e.stopPropagation();

                selected = selected.filter(i => i != id);

                document.getElementById(`input_${id}`).remove();
                document.getElementById(`tag_${id}`).remove();

                document.querySelector(`.option[data-id="${id}"]`).style.display = "block";
            });

            selectedTags.appendChild(tag);
        });
    });

    // 🔥 PRESELECT STAFF ON LOAD (IMPORTANT FIX)
    document.addEventListener("DOMContentLoaded", function() {

        selected.forEach(id => {

            let option = document.querySelector(`.option[data-id="${id}"]`);

            if (!option) return;

            let name = option.getAttribute("data-name");

            option.style.display = "none";

            // hidden input
            let input = document.createElement("input");
            input.type = "hidden";
            input.name = "assigned_staff_ids[]";
            input.value = id;
            input.id = `input_${id}`;
            selectedInputs.appendChild(input);

            // tag
            let tag = document.createElement("span");
            tag.className = "tag";
            tag.id = `tag_${id}`;
            tag.innerHTML = `${name} <i class="fa fa-times"></i>`;

            tag.querySelector("i").addEventListener("click", function(e) {
                e.stopPropagation();

                selected = selected.filter(i => i != id);

                document.getElementById(`input_${id}`).remove();
                document.getElementById(`tag_${id}`).remove();

                option.style.display = "block";
            });

            selectedTags.appendChild(tag);
        });

    });

const allDocs = @json($categories);
const selectedDocs = @json($selectedDocs ?? []);

const projectTypeSelect = document.getElementById('project_type');
const documentChecklist = document.getElementById('documentChecklist');

const ecProjectClassificationWrapper = document.getElementById('ecProjectClassificationWrapper');
const ecProjectClassification = document.getElementById('ec_project_classification');

document.addEventListener("DOMContentLoaded", function () {

    // 👉 initial render (EDIT page fix)
    if (projectTypeSelect.value) {
        renderDocs(projectTypeSelect.value);
    }

    // 👉 change event
  
    projectTypeSelect.addEventListener('change', function () {
        let type = this.value;
    
        if (type === 'EC') {
            ecProjectClassificationWrapper.style.display = 'block';
        } else {
            ecProjectClassificationWrapper.style.display = 'none';
            ecProjectClassification.value = '';
        }
    
        renderDocs(type);
    });


});

function renderDocs(type) {

    if (!type || !allDocs[type]) {
        documentChecklist.innerHTML = '';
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

        html += `<h6 class="mt-2 mb-2">${section}</h6>`;

        Object.values(allDocs[type][section] || {}).forEach(doc => {

            let checked = selectedDocs.includes(doc.id) ? "checked" : "";

            html += `
                <div class="form-check mb-2">

                    <input
                        class="form-check-input document-checkbox"
                        type="checkbox"
                        name="documents[]"
                        value="${doc.id}"
                        id="doc_${count}"
                        ${checked}
                    >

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
    const selectAll = document.getElementById('selectAllDocs');

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            document.querySelectorAll('.document-checkbox')
                .forEach(cb => cb.checked = this.checked);
        });
    }
}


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

                if (res.status && res.data.length > 0) {
                    res.data.forEach(company => {
                        html += `<option value="${company.id}">${company.name}</option>`;
                    });
                } else {
                    html += `<option value="">No companies found</option>`;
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