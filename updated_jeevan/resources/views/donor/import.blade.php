<style>
    .fa {
        color: #fff;
    }

    .error-row {
        background-color: #ffe6e6;
    }

    .error-text {
        color: red;
        font-size: 12px;
    }
</style>

@php
$company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
@endphp

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<body>

<div id="main-wrapper" data-theme="light" data-layout="vertical">

    <x-header />
    <x-sidebar />

    <div class="page-wrapper">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">

                    <div class="card">
                        <div class="card-body">

                            {{-- ================= ALERT ================= --}}
                            @if(session('message'))
                                <div class="alert alert-{{ session('type') == 'error' ? 'danger' : session('type') }}">
                                    {{ session('message') }}
                                </div>
                            @endif

                            {{-- ================= DOWNLOAD + INSTRUCTIONS ================= --}}
                            <div class="mb-4">

                                <a href="{{ asset('camp_donor_import_sample.csv') }}?v={{ time() }}" 
                                   class="btn btn-success mb-3"
                                   download="camp_donor_import_sample.csv">
                                    📥 Download Optimized Sample CSV
                                </a>

                                <div class="alert alert-info">
                                    <div class="fw-bold mb-2">📋 Instructions & Optimized Format:</div>
                                    <ul class="mb-0">
                                        <li>Download the optimized sample CSV file and use the exact column headers.</li>
                                        <li><b>Required Fields in Excel:</b> <code>prefix, first_name, mobile, gender, age (or dob), donor_id_proof, blood_group, address, state, district, bag_type, manufacturer, batch_number, segment</code></li>
                                        <li><b>Auto-Managed by Controller (No need to fill in Excel):</b> 
                                            <code>donor_approve</code> (FIT), 
                                            <code>donor_type</code> (CAMP), 
                                            <code>donor_for</code> (ALL), 
                                            <code>counselling_by & technician</code> (Logged-in Staff), 
                                            <code>checks</code> (Arms Inspected, Vein OK, Pre-Screening, Post Tips = Yes), 
                                            <code>consents</code> (SMS & Call = Yes, Apheresis = No), 
                                            <code>ml</code> (Auto-calculated from bag type: 350/450), 
                                            <code>serology tests</code> (Auto-calculated 14 test results from Blood Group).
                                        </li>
                                        <li><b>Optional Vitals:</b> <code>weight, hb, bp, pulse</code> (if left blank, standard healthy defaults will be applied automatically).</li>
                                        <li><b>Date Format:</b> <code>YYYY-MM-DD</code> (e.g. 2026-10-16). If collection date is blank, Camp Date or Today is auto-filled.</li>
                                        <li><b>Mobile Number:</b> Must be 10 digits and unique within <b>90 days</b>.</li>
                                        <li>Rows with validation errors will be highlighted in <span style="color:red; font-weight:bold;">red</span> in preview.</li>
                                    </ul>
                                </div>

                            </div>

                            {{-- ================= UPLOAD FORM ================= --}}
                          <form action="{{ route('donor.import', $company) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row align-items-end mb-3">

        {{-- CAMP DROPDOWN --}}
        <div class="col-md-4">
            <label class="form-label">Select Camp (Optional)</label>

            <select name="camp_id" class="form-control select2">
                <option value="">-- Select Camp --</option>

                @foreach($camps as $camp)
                  <option value="{{ $camp->id }}" {{ old('camp_id') == $camp->id ? 'selected' : '' }}>
                        {{ $camp->camp_name }} ({{ $camp->camp_date }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- FILE INPUT --}}
        <div class="col-md-4">
            <label class="form-label">Upload File</label>

            <input type="file" name="file" class="form-control" required>
        </div>

        {{-- BUTTON --}}
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">
                 Validate & Upload
            </button>
        </div>

    </div>
</form>

                            {{-- ================= PREVIEW TABLE ================= --}}
                            @if(session('preview'))
                            <div class="mt-4">

                                <h5 class="mb-3">Preview & Validation Result</h5>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">

                                        <thead class="table-info">
                                            <tr>
                                                <th>Row</th>
                                                <th>Unique ID</th>
                                                <th>Prefix</th>
                                                <th>Name</th>
                                                <th>Mobile</th>
                                                <th>Blood Group</th>
                                                <th>Gender</th>
                                                <th>State</th>
                                                <th>District</th>
                                                <th>DOB/Age</th>
                                                <th>Address</th>
                                                <th>Collection Date</th>
                                                <th>ID Proof</th>
                                                <th>Donor Type</th>
                                                <th>Donor For</th>
                                                <th>Approve</th>
                                                <th>Counselling By</th>
                                                <th>Wt/Hb/BP/Pulse</th>
                                                <th>Status</th>
                                                <th>Error Details</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach(session('preview') as $row)
                                            <tr class="{{ !empty($row['errors']) ? 'error-row' : '' }}">

                                                <td>{{ $row['row_number'] }}</td>
                                                <td>{{ $row['unique_number'] ?? 'Auto' }}</td>
                                                <td>{{ $row['prefix'] }}</td>
                                                <td>{{ $row['first_name'] }}</td>
                                                <td>{{ $row['mobile'] }}</td>
                                                <td>{{ $row['blood_group'] }}</td>
                                                <td>{{ $row['gender'] }}</td>
                                                <td>{{ $row['state'] }}</td>
                                                <td>{{ $row['district'] }}</td>
                                                <td>{{ $row['dob'] ?? $row['age'] }}</td>
                                                <td>{{ $row['address'] }}</td>
                                                <td>{{ $row['donation_date'] ?? '-' }}</td>
                                                <td>{{ $row['donor_id_proof'] }}</td>
                                                <td>{{ $row['donor_type'] ?? 'CAMP' }}</td>
                                                <td>{{ $row['donor_for'] }}</td>
                                                <td>{{ $row['donor_approve'] }}</td>
                                                <td>{{ $row['counselling_by'] ?? '-' }}</td>
                                                <td>
                                                    {{ $row['weight'] ?? '-' }} / {{ $row['hb'] ?? '-' }} / {{ $row['bp'] ?? '-' }} / {{ $row['pulse'] ?? '-' }}
                                                </td>

                                                <td>
                                                    @if(empty($row['errors']))
                                                        <span class="badge bg-success">OK</span>
                                                    @else
                                                        <span class="badge bg-danger">Error</span>
                                                    @endif
                                                </td>

                                                <td>
                                                    @if(!empty($row['errors']))
                                                        <ul class="mb-0 pl-3" style="font-size: 12px; color: red;">
                                                            @foreach($row['errors'] as $field => $errorMsg)
                                                                <li><strong>{{ ucfirst($field) }}:</strong> {{ $errorMsg }}</li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </td>

                                            </tr>
                                            @endforeach
                                        </tbody>

                                    </table>
                                </div>

                                <div class="mt-2 text-muted">
                                    ⚠️ Rows highlighted in red were NOT imported. Fix and re-upload.
                                </div>
                                
                                @if(session('temp_import_file') && !session('hasErrors'))
                                <form action="{{ route('donor.import.confirm', $company) }}" method="POST" class="mt-4 text-end">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        ✅ Confirm & Upload Data
                                    </button>
                                </form>
                                @endif

                            </div>
                            @endif

                        </div>
                </div>
            </div>

            {{-- ================= UPLOAD HISTORY TABLE ================= --}}
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Upload History</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Upload Date</th>
                                            <th>Camp (Optional)</th>
                                            <th>File Name</th>
                                            <th>Total Records</th>
                                            <th>Success</th>
                                            <th>Failed</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($uploadHistories as $history)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $history->imported_at ? \Carbon\Carbon::parse($history->imported_at)->format('d-m-Y H:i A') : $history->created_at->format('d-m-Y H:i A') }}</td>
                                                <td>{{ $history->camp ? $history->camp->camp_name . ' (' . $history->camp->camp_date . ')' : 'No Camp' }}</td>
                                                <td>{{ $history->file_name }}</td>
                                                <td>{{ $history->total_rows }}</td>
                                                <td>{{ $history->success_rows }}</td>
                                                <td>{{ $history->failed_rows }}</td>
                                                <td>
                                                    <a href="{{ route('donor.import.download', ['id' => $history->id]) }}" class="btn btn-sm btn-primary mb-1" title="Download Uploaded File">
                                                        <i class="fa fa-download"></i> Download
                                                    </a>
                                                    <button type="button" 
                                                            class="btn btn-sm btn-danger ms-1 mb-1 btn-delete-import" 
                                                            data-filename="{{ $history->file_name }}"
                                                            data-url="{{ route('donor.import.delete', ['company' => $company, 'id' => $history->id]) }}"
                                                            title="Delete Import & Remove All Donors">
                                                        <i class="fa fa-trash"></i> Delete Batch & Donors
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center">No upload history found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <x-footer />
    </div>

</div>

{{-- Hidden Form for Delete Action --}}
<form id="deleteImportForm" method="POST" style="display: none;">
    @csrf
</form>

</body>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- ================= SWEET ALERT ================= --}}
@if(session('message'))
<script>
Swal.fire({
    icon: "{{ session('type') }}",
    title: "{{ session('type') == 'success' ? 'Success' : 'Notice' }}",
    text: "{{ session('message') }}",
});
</script>
@endif

<script>
document.addEventListener("DOMContentLoaded", function () {
    const deleteButtons = document.querySelectorAll('.btn-delete-import');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function () {
            const url = this.getAttribute('data-url');
            const fileName = this.getAttribute('data-filename');

            Swal.fire({
                title: 'Delete Import & Donors?',
                html: `Are you sure you want to delete <b>${fileName}</b> and <b>all associated donors</b>?<br><br><span class="text-danger small font-weight-bold">⚠️ Note: If any donor has already started their donor journey (testing, components, or stock allocation), deletion will be safely blocked.</span>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Delete Batch & Donors',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById('deleteImportForm');
                    form.action = url;
                    form.submit();
                }
            });
        });
    });
});
</script>