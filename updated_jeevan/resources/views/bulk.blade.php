{{-- resources/views/bulk.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bulk Blood Stock Import</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .error-row {
            background-color: #fff1f1;
        }
        .error-badge {
            background: #dc3545;
            color: #fff;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
        }
    </style>
</head>
<body>

@php
    $company = strtolower(preg_replace('/\s+/', '', Auth::user()->blood_bank_name ?? ''));
@endphp

<div id="main-wrapper" data-theme="light" data-layout="vertical">

    <x-header />
    <x-sidebar />

    <div class="page-wrapper">
        <div class="container-fluid">

            {{-- ✅ SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ❌ ERROR SUMMARY --}}
            @if(session('hasErrors'))
                <div class="alert alert-danger">
                    <strong>Import stopped!</strong><br>
                    Please fix the highlighted rows in your CSV file and upload again.
                </div>
            @endif

            {{-- ================= UPLOAD FORM ================= --}}
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title mb-0">Bulk Blood Stock Import (CSV)</h4>
                        <a href="{{ asset('sample_bulk_import.csv') }}" class="btn btn-success btn-sm" download="sample_bulk_import.csv">
                            <i class="fa fa-download"></i> Download Sample CSV
                        </a>
                    </div>

                    <div class="alert alert-info py-2 mb-4">
                        <h6 class="mb-1 fw-bold">Instructions for Uploading:</h6>
                        <ul class="mb-0 ps-3" style="font-size: 0.9rem;">
                            <li>The CSV file must contain exactly 12 columns in the correct order. Do not change the headers.</li>
                            <li><strong>Dates:</strong> Ensure all dates (Donation Date, Expiry Date) are formatted as <strong>DD-MM-YYYY</strong> (e.g. 15-08-2026).</li>
                            <li><strong>Unique No & Bag Barcode:</strong> Must be completely unique and not exist in the database.</li>
                            <li><strong>Volume:</strong> Must be a numeric value (e.g., 350). Do not include text like "ml".</li>
                        </ul>
                    </div>

                    <form method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row align-items-end">
                            <div class="col-md-6">
                                <label>Select CSV File</label>
                                <input type="file" name="file" class="form-control" accept=".csv" required>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary mt-2">
                                    Upload & Validate
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ================= PREVIEW TABLE ================= --}}
            @if(session('previewRows'))
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">CSV Preview & Validation Result</h5>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="table-info">
                                    <tr>
                                        <th>Row</th>
                                        <th>Unique No</th>
                                        <th>Name</th>
                                        <th>Blood Group</th>
                                        <th>Bag Barcode</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach(session('previewRows') as $row)
                                    <tr class="{{ !empty($row['errors']) ? 'error-row' : '' }}">
                                        <td>{{ $row['row'] }}</td>
                                        <td>{{ $row['uniqueNumber'] }}</td>
                                        <td>{{ $row['firstName'] }}</td>
                                        <td>{{ $row['bloodGroup'] }}</td>
                                        <td>{{ $row['bagbarcode'] }}</td>
                                        <td>
                                            @if(empty($row['errors']))
                                                <span class="badge bg-success">OK</span>
                                            @else
                                                @foreach($row['errors'] as $err)
                                                    <div class="error-badge mb-1">{{ $err }}</div>
                                                @endforeach
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3 text-muted">
                            <strong>Note:</strong>
                            Rows highlighted in red were NOT imported.
                            Fix the errors in Excel and upload again.
                        </div>

                        {{-- ================= CONFIRM BUTTON ================= --}}
                        @if(!session('hasErrors') && session('bulk_rows'))
                            <form method="POST" action="{{ route('bulk.confirm', ['company' => $company]) }}" class="mt-4">
                                @csrf
                                <button class="btn btn-success">
                                    ✅ Confirm & Import Data
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif

            {{-- ================= UPLOAD HISTORY TABLE ================= --}}
            <div class="card mt-4">
                <div class="card-body">
                    <h5 class="mb-3">Upload History</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Upload Date</th>
                                    <th>Blood Bank</th>
                                    <th>Uploaded By</th>
                                    <th>File Name</th>
                                    <th>Total Records</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($uploadHistories as $history)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $history->created_at->format('d-m-Y H:i A') }}</td>
                                        <td>{{ $history->blood_bank_name }}</td>
                                        <td>{{ $history->user->name ?? 'System' }}</td>
                                        <td>{{ $history->file_name }}</td>
                                        <td>{{ $history->total_records }}</td>
                                        <td>
                                            <a href="{{ route('bulk.history.download', ['company' => $company, 'id' => $history->id]) }}" class="btn btn-sm btn-primary">
                                                <i class="fa fa-download"></i> Download
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No upload history found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <x-footer />
    </div>
</div>

</body>
</html>
