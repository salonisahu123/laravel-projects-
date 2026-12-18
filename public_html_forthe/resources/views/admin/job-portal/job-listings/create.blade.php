@extends('admin.layouts.app')

@section('title', 'Add Job')

@section('content')

@include('admin.partials.breadcrumb', [
'title' => 'Add Job',
'breadcrumb' => [
['name' => 'Dashboard', 'url' => route('dashboard')],
['name' => 'Job List', 'url' => route('job-portal.job-listings.index')],
['name' => 'Add Job']
]
])

<div class="content-wrapper">

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Add Job</h4>

            <a href="{{ route('job-portal.job-listings.index') }}"
                class="btn btn-sm btn-light border">
                Back
            </a>
        </div>

        <div class="card-body">

            <form method="POST" action="{{ route('job-portal.job-listings.store') }}">
                @csrf

                <div class="row">

                    {{-- Recruiter --}}
                    @if($isSuperAdmin)
                    {{-- Recruiter - only Super Admin --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Recruiter
                        </label>

                        <select name="job_recruiter_id"
        id="job_recruiter_id"
        class="form-control @error('job_recruiter_id') is-invalid @enderror">
                            <option value="">Select Recruiter</option>

                            @foreach($jobRecruiters as $jobRecruiter)
                                
                                    <option value="{{ $jobRecruiter->id }}"
        data-company="{{ $jobRecruiter->company_name ?? '' }}"
        {{ old('job_recruiter_id') == $jobRecruiter->id ? 'selected' : '' }}>
                            
                                    {{ trim(($jobRecruiter->first_name ?? '') . ' ' . ($jobRecruiter->last_name ?? '')) ?: 'Recruiter #' . $jobRecruiter->id }}
                            
                                    @if(!empty($jobRecruiter->company_name))
                                        - {{ $jobRecruiter->company_name }}
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        @error('job_recruiter_id')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    @endif
                    
                    {{-- Property --}}
                 @if($isSuperAdmin || $canSelectProperty)

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Property
                        </label>
                
                        <select name="property_listing_id"
        id="property_listing_id"
        class="form-control @error('property_listing_id') is-invalid @enderror">
                
                            <option value="">Select Property</option>
                
                            @foreach($properties as $property)
                                <option value="{{ $property->id }}"
        data-company="{{ $propertyCompanies[$property->auth_id] ?? '' }}"
        {{ old('property_listing_id') == $property->id ? 'selected' : '' }}>
    {{ $property->property_title }}
</option>
                            @endforeach
                
                        </select>
                
                        @error('property_listing_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                
                @endif

                    {{-- Job Title --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Job Title <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            name="job_title"
                            value="{{ old('job_title') }}"
                            class="form-control @error('job_title') is-invalid @enderror"
                            placeholder="Example: Hotel Manager"
                            >

                        @error('job_title')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Company Name --}}
                    <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">
                        Company Name
                    </label>
                
                    <input type="text"
                           name="company_name"
                           id="company_name"
                           value="{{ old('company_name', $companyName) }}"
                           class="form-control @error('company_name') is-invalid @enderror"
                           placeholder="Company name will be filled automatically"
                           readonly>
                
                    @error('company_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                   {{-- Job Category --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Job Category
                        </label>

                        <select name="job_category_id"
                            id="job_category_id"
                            class="form-control @error('job_category_id') is-invalid @enderror">
                            <option value="">Select Job Category</option>

                            @foreach($jobCategories as $jobCategory)
                                <option value="{{ $jobCategory->id }}"
                                    {{ old('job_category_id') == $jobCategory->id ? 'selected' : '' }}>
                                    {{ $jobCategory->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('job_category_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    
                    {{-- Job Role --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                Job Role
                            </label>
                        
                            <select name="job_role_id"
                                    id="job_role_id"
                                    class="form-control @error('job_role_id') is-invalid @enderror">
                        
                                <option value="">Select Job Role</option>
                        
                                @foreach($jobRoles as $jobRole)
                                    <option value="{{ $jobRole->id }}"
                                            data-category="{{ $jobRole->job_category_id }}"
                                            {{ old('job_role_id') == $jobRole->id ? 'selected' : '' }}>
                                        {{ $jobRole->name }}
                                    </option>
                                @endforeach
                        
                            </select>
                        
                            @error('job_role_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                    {{-- Location --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Location
                        </label>

                        <input type="text"
                            name="location"
                            value="{{ old('location') }}"
                            class="form-control @error('location') is-invalid @enderror"
                            placeholder="Example: Mumbai">

                        @error('location')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Job Type --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Job Type
                        </label>

                        <select name="job_type"
                            class="form-control @error('job_type') is-invalid @enderror">
                            <option value="">Select Job Type</option>
                            <option value="Full Time" {{ old('job_type') == 'Full Time' ? 'selected' : '' }}>Full Time</option>
                            <option value="Part Time" {{ old('job_type') == 'Part Time' ? 'selected' : '' }}>Part Time</option>
                            <option value="Contract" {{ old('job_type') == 'Contract' ? 'selected' : '' }}>Contract</option>
                            <option value="Internship" {{ old('job_type') == 'Internship' ? 'selected' : '' }}>Internship</option>
                        </select>

                        @error('job_type')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Salary Range --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Salary Range
                        </label>

                        <input type="text"
                            name="salary_range"
                            value="{{ old('salary_range') }}"
                            class="form-control @error('salary_range') is-invalid @enderror"
                            placeholder="Example: ₹30,000 - ₹50,000">

                        @error('salary_range')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Experience Required --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Experience Required
                        </label>

                        <input type="text"
                            name="experience_required"
                            value="{{ old('experience_required') }}"
                            class="form-control @error('experience_required') is-invalid @enderror"
                            placeholder="Example: 2-5 Years">

                        @error('experience_required')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Skills --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Skills
                        </label>

                        <input type="text"
                            name="skills"
                            value="{{ old('skills') }}"
                            class="form-control @error('skills') is-invalid @enderror"
                            placeholder="Example: Communication, Team Management">

                        @error('skills')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Application Deadline --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Application Deadline
                        </label>

                        <input type="date"
                            name="application_deadline"
                            value="{{ old('application_deadline') }}"
                            class="form-control @error('application_deadline') is-invalid @enderror">

                        @error('application_deadline')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Job Description --}}
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">
                            Job Description
                        </label>

                        <textarea name="job_description"
                            rows="5"
                            class="form-control @error('job_description') is-invalid @enderror"
                            placeholder="Write job details...">{{ old('job_description') }}</textarea>

                        @error('job_description')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('job-portal.job-listings.index') }}"
                        class="btn btn-light border">
                        Cancel
                    </a>

                    <button type="submit"
                        class="btn text-white"
                        style="background:#1a3d26;">
                        Save Job
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categorySelect = document.getElementById('job_category_id');
    const roleSelect = document.getElementById('job_role_id');

    if (!categorySelect || !roleSelect) {
        return;
    }

    const roleOptions = Array.from(roleSelect.options);

    function filterJobRoles() {
        const selectedCategory = categorySelect.value;
        const selectedRole = roleSelect.value;

        roleSelect.innerHTML = '';

        roleOptions.forEach(function (option) {
            if (
                option.value === '' ||
                option.dataset.category === selectedCategory
            ) {
                roleSelect.appendChild(option);
            }
        });

        const selectedRoleExists = Array.from(roleSelect.options)
            .some(function (option) {
                return option.value === selectedRole;
            });

        roleSelect.value = selectedRoleExists ? selectedRole : '';
    }

    categorySelect.addEventListener('change', filterJobRoles);

    filterJobRoles();
});

/////////////////////////////////////////////////////////////////
const recruiterSelect = document.getElementById('job_recruiter_id');
const propertySelect = document.getElementById('property_listing_id');
const companyInput = document.getElementById('company_name');

function updateCompanyName() {
    if (!companyInput) {
        return;
    }

    let companyName = '';

    if (recruiterSelect && recruiterSelect.value) {
        const selectedRecruiter =
            recruiterSelect.options[recruiterSelect.selectedIndex];

        companyName = selectedRecruiter.dataset.company || '';
    } else if (propertySelect && propertySelect.value) {
        const selectedProperty =
            propertySelect.options[propertySelect.selectedIndex];

        companyName = selectedProperty.dataset.company || '';
    }

    companyInput.value = companyName;
}

if (recruiterSelect) {
    recruiterSelect.addEventListener('change', updateCompanyName);
}

if (propertySelect) {
    propertySelect.addEventListener('change', updateCompanyName);
}

updateCompanyName();
</script>
@endpush