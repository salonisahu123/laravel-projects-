
<style>
    .fa { color: #fff; }
    .cursor-pointer { cursor: pointer; }
    .collapse-row td { padding: 0 !important; }
    .sub-table td, .sub-table th { padding: 0.25rem 0.5rem; }
    /* Light background for subcomponent rows */
    .sub-row {
        background-color: #f8f9fa; /* Light gray, looks subtle with white/red theme */
    }
</style>

<body>
<div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6"
    data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed"
    data-boxed-layout="full">

    <!-- Header and Sidebar -->
    <x-header />
    <x-sidebar />

    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="card-title">Blood Bag Stock Inventory </h3>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered">
        <thead>
        <tr>
            <th>#</th>
            <th>Blood Group</th>
            <th>Bag Barcode</th>
            <th>Component</th>
            <th>Volume (ml)</th>
            <th>Available Volume (ml)</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @php $i = 1; @endphp
        @foreach($bloodGroups as $bg => $label)
            @php
                $items = $grouped[$bg] ?? collect();
            @endphp
            @foreach($items as $detail)
                @php
                    $status = $detail->status ?? 'available';
                    $totalVol = $detail->componentData->mb_vol ?? 0;
                    $availableVol = $detail->componentData->available_vol ?? 0;
                    $badgeClass = $status == 'allocated' ? 'bg-danger' : ($status == 'partial' ? 'bg-warning' : 'bg-success');
                @endphp
                <tr class="cursor-pointer" data-bs-toggle="collapse" data-bs-target="#sub-{{ $detail->id }}">
                    <td>{{ $i++ }}</td>
                    <td>{{ $label }}</td>
                    <td>{{ $detail->bagbarcode ?? 'N/A' }}</td>
                    <td>{{ $detail->componentData->component ?? 'N/A' }}</td>
                    <td>{{ $totalVol }}</td>
                    <td>{{ $availableVol }}</td>
                    <td><span class="badge {{ $badgeClass }}">{{ ucfirst($status) }}</span></td>
                    <td>
                        <a href="#" class="btn btn-sm btn-primary"><i class="fa fa-eye"></i></a>
                    </td>
                </tr>

                @if($detail->subComponents->isNotEmpty())
                    <tr class="collapse sub-row" id="sub-{{ $detail->id }}">
                        <td colspan="8" style="padding:0;">
                            <table class="table mb-0">
                                <thead>
                                <tr>
                                    <th>Subcomponent</th>
                                    <th>Bag Barcode</th>
                                    <th>Volume (ml)</th>
                                    <th>Status</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($detail->subComponents as $sub)
                                    <tr>
                                        <td>{{ $sub->component_name ?? 'N/A' }}</td>
                                        <td>{{ $sub->bagbarcode ?? 'N/A' }}</td>
                                        <td>{{ $sub->volume }}</td>
                                        <td>
                                            @php
                                                $subStatus = $sub->status ?? 'available';
                                                $subBadge = $subStatus == 'allocated' ? 'bg-danger' : ($subStatus == 'partial' ? 'bg-warning' : 'bg-success');
                                            @endphp
                                            <span class="badge {{ $subBadge }}">{{ ucfirst($subStatus) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </td>
                    </tr>
                @endif
            @endforeach
        @endforeach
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // SweetAlert for delete confirmation
    document.querySelectorAll('.delete-btn').forEach(function(button) {
        button.addEventListener('click', function(e) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This record will be deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Deleted!', 'The record has been deleted.', 'success');
                }
            });
        });
    });
</script>
</body>

