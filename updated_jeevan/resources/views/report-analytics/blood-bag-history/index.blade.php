<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blood Bag History & Traceability | Jeevan Setu</title>
    <style>
        .page-wrapper {
            background: #f4f6f9;
            min-height: 100vh;
        }
        .history-card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            background: #fff;
            margin-bottom: 25px;
        }
        .history-card-header {
            background: #fff;
            border-bottom: 1px solid #edf2f7;
            padding: 18px 24px;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .search-hero-box {
            background: linear-gradient(135deg, #072643, #0f4c81);
            border-radius: 14px;
            padding: 30px;
            color: #fff;
            margin-bottom: 25px;
            box-shadow: 0 6px 20px rgba(7,38,67,0.18);
        }
        .search-hero-box h4 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .table-history th {
            background-color: #072643 !important;
            color: #fff !important;
            font-weight: 600;
            text-align: center;
            vertical-align: middle;
            font-size: 13px;
            border: 1px solid #0b345c !important;
            padding: 10px 8px;
        }
        .table-history td {
            vertical-align: middle;
            text-align: center;
            font-size: 13px;
            padding: 10px 8px;
            border: 1px solid #e9ecef;
        }
        .badge-bg {
            background-color: #e7211c;
            color: #fff;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
        }
        .btn-track {
            background: linear-gradient(135deg, #e7211c, #c01410);
            color: #fff !important;
            font-weight: 600;
            border-radius: 8px;
            padding: 10px 24px;
            border: none;
            transition: 0.3s;
        }
        .btn-track:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231,33,28,0.35);
        }
        .btn-view-history {
            background-color: #072643;
            color: #fff !important;
            font-weight: 600;
            font-size: 12px;
            border-radius: 6px;
            padding: 6px 12px;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .btn-view-history:hover {
            background-color: #0b345c;
            color: #fff;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <x-header />
        <x-sidebar />

        <div class="page-wrapper">
            <!-- Breadcrumbs -->
            <div class="page-breadcrumb">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <h3 class="page-title text-truncate text-dark font-weight-bold mb-1">
                            <i class="fas fa-hand-holding-heart text-info mr-2"></i> Blood Bag History & Traceability
                        </h3>
                        <div class="d-flex align-items-center">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb m-0 p-0">
                                    <li class="breadcrumb-item"><a href="{{ route('reportIndex', ['company' => $company]) }}" class="text-muted">Report & Analytics</a></li>
                                    <li class="breadcrumb-item text-muted active" aria-current="page">Blood Bag History</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid pt-2">
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <strong><i class="fas fa-exclamation-triangle mr-1"></i> Error:</strong> {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <!-- Direct Quick Track Search Box -->
                <div class="search-hero-box">
                    <div class="row align-items-center">
                        <div class="col-lg-7 mb-3 mb-lg-0">
                            <h4><i class="fas fa-barcode mr-2"></i> Instant Blood Bag History Lookup</h4>
                            <p class="mb-0 text-white-50">Enter or scan any Blood Bag Barcode or Unit Number to view its complete lifecycle: Donor, Testing, Component Separation, Stock, and Allocation.</p>
                        </div>
                        <div class="col-lg-5">
                            <form action="{{ route('search.unit', ['company' => $company]) }}" method="GET">
                                <div class="input-group">
                                    <input type="text" name="q" class="form-control form-control-lg border-0 shadow-sm" placeholder="Enter Bag Barcode / Unit ID..." required autofocus>
                                    <div class="input-group-append">
                                        <button class="btn btn-track" type="submit">
                                            <i class="fas fa-search mr-1"></i> Track History
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Filters Card -->
                <div class="history-card mb-4">
                    <div class="card-body py-3">
                        <form method="GET" action="{{ route('bloodBagHistoryIndex', ['company' => $company]) }}" class="row align-items-end">
                            <div class="col-md-3 mb-2 mb-md-0">
                                <label class="font-weight-semibold text-dark small mb-1">Search Keyword</label>
                                <input type="text" name="search" class="form-control" placeholder="Unit / Donor / Mobile..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2 mb-2 mb-md-0">
                                <label class="font-weight-semibold text-dark small mb-1">Blood Group</label>
                                <select name="blood_group" class="form-control">
                                    <option value="">All Blood Groups</option>
                                    @foreach(['A Rh Positive', 'A Rh Negative', 'B Rh Positive', 'B Rh Negative', 'O Rh Positive', 'O Rh Negative', 'AB Rh Positive', 'AB Rh Negative'] as $bg)
                                        <option value="{{ $bg }}" {{ request('blood_group') == $bg ? 'selected' : '' }}>{{ $bg }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 mb-2 mb-md-0">
                                <label class="font-weight-semibold text-dark small mb-1">From Date</label>
                                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                            </div>
                            <div class="col-md-2 mb-2 mb-md-0">
                                <label class="font-weight-semibold text-dark small mb-1">To Date</label>
                                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                            </div>
                            <div class="col-md-3 d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-block font-weight-bold mr-1">
                                    <i class="fas fa-filter mr-1"></i> Filter
                                </button>
                                <a href="{{ route('bloodBagHistoryIndex', ['company' => $company]) }}" class="btn btn-secondary font-weight-bold" title="Reset Filters">
                                    <i class="fas fa-redo"></i>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Blood Bags History Table -->
                <div class="history-card">
                    <div class="history-card-header">
                        <h4 class="card-title mb-0 text-dark font-weight-bold">
                            <i class="fas fa-history text-info mr-2"></i> Collected Blood Bags Register
                        </h4>
                        <span class="badge badge-light border px-3 py-2 text-dark font-weight-semibold">
                            Total Units Found: {{ number_format($totalBags) }}
                        </span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-history mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">Sr</th>
                                        <th>Unit Number / Barcode</th>
                                        <th>Donor Name</th>
                                        <th>Mobile</th>
                                        <th>Blood Group</th>
                                        <th>Bag Type</th>
                                        <th>Segment / Batch</th>
                                        <th>Donation Date</th>
                                        <th>Components</th>
                                        <th style="width: 140px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($donors as $i => $donor)
                                        @php
                                            $latestJourney = $donor->donorJourneys->first();
                                            $compCount = $latestJourney ? $latestJourney->componentsData->count() : 0;
                                        @endphp
                                        <tr>
                                            <td>{{ $donors->firstItem() + $i }}</td>
                                            <td class="font-weight-bold text-dark text-left">
                                                <i class="fas fa-tint text-danger mr-1"></i>
                                                <strong>{{ $donor->unique_number }}</strong>
                                            </td>
                                            <td class="text-left font-weight-semibold">
                                                {{ $donor->prefix }} {{ $donor->first_name }} {{ $donor->last_name }}
                                            </td>
                                            <td>{{ $donor->mobile ?? '—' }}</td>
                                            <td>
                                                <span class="badge-bg">{{ $donor->blood_group ?? ($latestJourney->blood_group ?? '—') }}</span>
                                            </td>
                                            <td>{{ $donor->bag_type ?? '—' }}</td>
                                            <td>
                                                <small class="text-muted d-block">Seg: {{ $donor->segment ?? '—' }}</small>
                                                <small class="text-muted d-block">Batch: {{ $donor->batch_number ?? '—' }}</small>
                                            </td>
                                            <td>{{ $donor->created_at ? \Carbon\Carbon::parse($donor->created_at)->format('d-M-Y h:i A') : '—' }}</td>
                                            <td>
                                                @if($compCount > 0)
                                                    <span class="badge badge-info px-2 py-1">{{ $compCount }} Associated</span>
                                                @else
                                                    <span class="badge badge-light border px-2 py-1 text-muted">Direct / Unseparated</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('search.unit', ['company' => $company, 'q' => $donor->unique_number]) }}" class="btn btn-view-history" title="View Complete Bag Lifecycle & Traceability">
                                                    <i class="fas fa-eye"></i> View History
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center py-4 text-muted">
                                                <i class="fas fa-info-circle mr-1"></i> No Blood Bag Records Found matching your criteria.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($donors->hasPages())
                        <div class="card-footer bg-white d-flex justify-content-end py-3">
                            {{ $donors->links() }}
                        </div>
                    @endif
                </div>

            </div>

            <x-footer />
        </div>
    </div>
</body>
</html>
