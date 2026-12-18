<style>
    .fa {
        color: #fff;
    }

    .component-badge {
        padding: 8px 14px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.3px;
        display: inline-block;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
</style>

<body>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
      crossorigin="anonymous">

<div id="main-wrapper"
     data-theme="light"
     data-layout="vertical"
     data-navbarbg="skin6"
     data-sidebartype="full"
     data-sidebar-position="fixed"
     data-header-position="fixed"
     data-boxed-layout="full">

    <x-header />
    <x-sidebar />

    <div class="page-wrapper">

        <div class="container-fluid">

            <div class="row">

                <div class="col-12">

                    <div class="card shadow-sm border-0">

                        <div class="card-body">

                            <!-- HEADER -->
                            <div class="d-flex justify-content-between align-items-center mb-3">

                                <h3 class="card-title fw-bold mb-0">
                                    Blood Bag Stock Inventory
                                </h3>

                                <a href="{{ route('donor.bulk.create', ['company' => $company]) }}"
                                   class="btn btn-danger">

                                    + Add Blood Stock

                                </a>

                            </div>

                            <!-- TABLE -->
                            <div class="table-responsive">

                                <table id="zero_config"
                                       class="table table-striped table-bordered align-middle no-wrap">

                                    <thead class="table-dark text-center">

                                        <tr>
                                            <th>S.No.</th>
                                            <th>Blood Group</th>
                                            <th>Quantity</th>
                                            <th>Components</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>

                                    </thead>

                                    <tbody class="text-center">

@php
$i = 1;
@endphp

@foreach($bloodGroups as $bg => $label)

@php

    $items = $grouped[$bg] ?? collect();

    $count = $items->count();

    $status = $count > 0 ? 'In Stock' : 'Out of Stock';

    $badgeClass = $count > 0 ? 'bg-success' : 'bg-danger';

@endphp

<tr>

    <!-- SERIAL -->
    <td>
        {{ $i++ }}
    </td>

    <!-- BLOOD GROUP -->
    <td class="fw-bold text-start">
        {{ $label }}
    </td>

    <!-- QUANTITY -->
    <td>
        <span class="badge bg-primary px-3 py-2" style="min-width: 60px; display: inline-block; text-align: center;">
            {{ $count }}
        </span>
    </td>

@php
$colors = [
    'PRBC'          => 'background:#ffedd5; color:#c2410c; border:1px solid #fdba74;', // Light Orange
    'FFP'           => 'background:#fce7f3; color:#be185d; border:1px solid #f9a8d4;', // Light Pink
    'Platelets'     => 'background:#dbeafe; color:#1d4ed8; border:1px solid #93c5fd;', // Light Blue
    'SDP'           => 'background:#d1fae5; color:#047857; border:1px solid #6ee7b7;', // Light Emerald
    'RDP'           => 'background:#ede9fe; color:#6d28d9; border:1px solid #c4b5fd;', // Light Purple
    'WHB'           => 'background:#fee2e2; color:#b91c1c; border:1px solid #fca5a5;', // Light Red
    'PRP'           => 'background:#e0e7ff; color:#4338ca; border:1px solid #a5b4fc;', // Light Indigo
    'LDPRBC'        => 'background:#f3f4f6; color:#374151; border:1px solid #d1d5db;', // Light Gray
    'RDP Aliqout A' => 'background:#ccfbf1; color:#0f766e; border:1px solid #5eead4;', // Light Teal
    'RDP Aliqout B' => 'background:#fef3c7; color:#b45309; border:1px solid #fcd34d;', // Light Amber
    'Cryo'          => 'background:#cffafe; color:#0e7490; border:1px solid #67e8f9;', // Light Cyan
    'Plasma'        => 'background:#ecfccb; color:#4d7c0f; border:1px solid #bef264;', // Light Lime
    'WB'            => 'background:#f5f3ff; color:#5b21b6; border:1px solid #ddd6fe;', // Light Violet
    'PCV'           => 'background:#ffe4e6; color:#be123c; border:1px solid #fda4af;', // Light Rose
    'Buffy Coat'    => 'background:#dcfce7; color:#15803d; border:1px solid #86efac;', // Light Green
];
@endphp

<!-- COMPONENTS -->
<td>

    @if(isset($componentSummary[$bg]) && $componentSummary[$bg]->count())

        <div class="d-flex flex-wrap justify-content-start gap-2">

            @foreach($componentSummary[$bg] as $component => $qty)

                <span
                    class="badge rounded-pill fw-semibold"
                    style="{{ $colors[$component] ?? 'background:#f1f5f9; color:#475569; border:1px solid #cbd5e1;' }} padding: 5px 12px; font-size: 13px;"
                >
                    {{ $component }} : {{ $qty }}
                </span>

            @endforeach

        </div>

    @else

<span class="text-muted" style="color: #000 !important;">
    No Components
</span>
    @endif

</td>

    <!-- STATUS -->
    <td>

        <span class="badge {{ $badgeClass }} px-3 py-2" style="min-width:120px; display:inline-block; font-size:13px;">

            {{ $status }}

        </span>

    </td>

    <!-- ACTION -->
    <td>

        @if($count > 0)

            <a href="{{ route('inventory.show', [$company, $items->first()->blood_stock_id ?? 0]) }}"
               class="btn btn-sm btn-primary"
               title="View Record">

                <i class="fa fa-eye"></i>

            </a>

        @else

            <button class="btn btn-sm btn-secondary"
                    disabled
                    title="No stock">

                <i class="fa fa-eye-slash"></i>

            </button>

        @endif

    </td>

</tr>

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

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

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

                Swal.fire(
                    'Deleted!',
                    'The record has been deleted.',
                    'success'
                );

            }

        });

    });

});

</script>

</body>