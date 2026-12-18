@extends('layouts.master')

@section('title')
    Businesses
@endsection

@section('css')
<meta name="csrf-token" content="{{ csrf_token() }}">

<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet" />
<link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" />
<link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet" />
@endsection

@section('content')

@component('components.breadcrumb')
    @slot('li_1')
        Businesses
    @endslot

    @slot('title')
        Business Data
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h5 class="card-title mb-0">Businesses</h5>

                @if(isset($permissions) && $permissions['shop_add'] == 2)
                    <a href="{{ route('shop.create') }}">
                        <button class="btn btn-primary">
                            <i class="ri-add-line align-bottom me-1"></i> Add New
                        </button>
                    </a>
                @endif

            </div>

            <div class="card-body">

                <!-- FILTERS -->
                <div class="row g-3 mb-4 p-3 rounded-3" style="background: #f8fafc; border: 1px solid #edf2f7;">

                    <!-- CATEGORY -->
                    <div class="col-md-4">
                        <label class="form-label fs-12 text-muted text-uppercase fw-bold mb-1"><i class="ri-apps-2-line me-1" style="color: #851425;"></i> Category</label>
                        <select id="categoryFilter" class="form-select">
                            <option value="">All Categories</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->category_name }}">
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- SUBCATEGORY -->
                    <div class="col-md-4">
                        <label class="form-label fs-12 text-muted text-uppercase fw-bold mb-1"><i class="ri-node-tree me-1" style="color: #851425;"></i> Subcategory</label>
                        <select id="subcategoryFilter" class="form-select">
                            <option value="">All Subcategories</option>

                            @foreach($subcategories as $subcategory)
                                <option
                                    value="{{ $subcategory->subcategory_name }}"
                                    data-category="{{ $subcategory->category->category_name ?? '' }}">

                                    {{ $subcategory->subcategory_name }}

                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- STATUS -->
                    <div class="col-md-4">
                        <label class="form-label fs-12 text-muted text-uppercase fw-bold mb-1"><i class="ri-checkbox-circle-line me-1" style="color: #851425;"></i> Status</label>
                        <select id="statusFilter" class="form-select">
                            <option value="">All Status</option>
                            <option value="Approved">Approved</option>
                            <option value="Pending">Pending</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </div>

                </div>

                <!-- TABLE -->
                <table id="fixed-header"
                       class="table table-bordered dt-responsive nowrap table-striped align-middle">

                    <thead>
                        <tr>
                            <th>SR No.</th>
                            <th>Priority</th>
                            <th>Action</th>
                            <th>Business Image</th>
                            <th>Business Name</th>
                            <th>Proposer Mobile No</th>
                            <th>Owner</th>
                            <th>Category</th>
                            <th>Sub Category</th>
                            <th>City</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    @if(isset($permissions) &&
                        ($permissions['shop_viewall'] == 2 ||
                         $permissions['shop_viewown'] == 2))

                    <tbody>

                        @foreach ($shops as $key => $shop)

                        <tr>

                            <!-- SR -->
                            <td>{{ $key + 1 }}</td>

                            <!-- PRIORITY -->
                            <td>

                                <input type="number"
                                       class="form-control priority-input"
                                       value="{{ $shop->priority }}"
                                       data-id="{{ $shop->id }}"
                                       data-url="{{ route('shop.priority', $shop->id) }}"
                                       min="0"
                                       max="2"
                                       style="width:80px;">

                            </td>

                            <!-- ACTION -->
                            <td>

                                <div class="dropdown d-inline-block">

                                    <button class="btn btn-soft-secondary btn-sm dropdown"
                                            type="button"
                                            data-bs-toggle="dropdown">

                                        <i class="ri-more-fill align-middle"></i>

                                    </button>

                                    <ul class="dropdown-menu dropdown-menu-end">

                                        <li>
                                            <a href="{{ route('shop.show', $shop->id) }}"
                                               class="dropdown-item">

                                                <i class="ri-eye-fill me-2 text-muted"></i>
                                                View
                                            </a>
                                        </li>

                                        @if($permissions['shop_edit'] == 2)

                                        <li>
                                            <a href="{{ route('shop.edit', $shop->id) }}"
                                               class="dropdown-item">

                                                <i class="ri-pencil-fill me-2 text-muted"></i>
                                                Edit
                                            </a>
                                        </li>

                                        @endif

                                        @if($permissions['shop_delete'] == 2)

                                        <li>

                                            <button type="button"
                                                    class="dropdown-item sa-warning"
                                                    data-id="{{ $shop->id }}">

                                                <i class="ri-delete-bin-fill me-2 text-muted"></i>
                                                Delete

                                            </button>

                                        </li>

                                        @endif

                                        @if($permissions['shop_change_status'] == 2)

                                        <li>

                                            <select class="form-control status-select"
                                                    data-id="{{ $shop->id }}">

                                                <option value="">
                                                    Approve Business
                                                </option>

                                                @if($shop->shop_status == 'pending')

                                                    <option value="approved">
                                                        Approve
                                                    </option>

                                                    <option value="rejected">
                                                        Reject
                                                    </option>

                                                @elseif($shop->shop_status == 'approved')

                                                    <option value="rejected">
                                                        Reject
                                                    </option>

                                                @elseif($shop->shop_status == 'rejected')

                                                    <option value="approved">
                                                        Approve
                                                    </option>

                                                @endif

                                            </select>

                                        </li>

                                        @endif

                                    </ul>

                                </div>

                            </td>

                            <!-- IMAGE -->
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($shop->shop_image && file_exists(public_path($shop->shop_image)))
                                        <a href="{{ asset($shop->shop_image) }}" target="_blank" class="d-inline-block">
                                            <img src="{{ asset($shop->shop_image) }}"
                                                 alt="{{ $shop->shop_name }}"
                                                 class="rounded-3 shadow-sm border object-fit-cover"
                                                 style="width: 54px; height: 54px;"
                                                 onerror="this.parentElement.style.display='none';this.parentElement.nextElementSibling.style.display='inline-flex';">
                                        </a>
                                        <div class="rounded-3 align-items-center justify-content-center text-white fw-bold shadow-sm"
                                             style="display:none; width: 54px; height: 54px; background: #851425;">
                                            <i class="ri-store-2-line fs-20"></i>
                                        </div>
                                    @else
                                        <div class="rounded-3 d-inline-flex align-items-center justify-content-center text-white fw-bold shadow-sm"
                                             style="width: 54px; height: 54px; background: #851425;">
                                            <i class="ri-store-2-line fs-20"></i>
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <!-- NAME -->
                            <td>{{ $shop->shop_name }}</td>

                            <!-- MOBILE -->
                            <td>{{ $shop->proposer_mobile_no ?? 'N/A' }}</td>

                            <!-- OWNER -->
                            <td>{{ $shop->shopOwner->name ?? 'N/A' }}</td>

                            <!-- CATEGORY -->
                            <td>{{ $shop->category->category_name ?? 'N/A' }}</td>

                            <!-- SUBCATEGORY -->
                            <td>{{ $shop->subcategory->subcategory_name ?? 'N/A' }}</td>

                            <!-- CITY -->
                            <td>{{ $shop->city }}</td>

                            <!-- STATUS -->
                            <td data-status="{{ ucfirst($shop->shop_status) }}">

                                <span class="badge {{ $shop->shop_status == 'approved' ? 'bg-success-subtle text-success' : ($shop->shop_status == 'rejected' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning') }} fs-12 px-2 py-1">
                                    {{ ucfirst($shop->shop_status) }}
                                </span>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                    @endif

                </table>
</div>
            </div>

        </div>

    </div>
</div>

<!-- DELETE FORMS -->
@foreach($shops as $shop)

<form id="delete-form-{{ $shop->id }}"
      action="{{ route('shop.destroy', $shop->id) }}"
      method="POST"
      style="display:none;">

    @csrf
    @method('DELETE')

</form>

@endforeach

@endsection

@section('script')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>

<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>

<script>

$(document).ready(function () {

    var table = $('#fixed-header').DataTable();

    // SAVE ALL SUBCATEGORIES
    var allSubcategories = $('#subcategoryFilter').html();

    // CATEGORY FILTER
    $('#categoryFilter').on('change', function () {

        var category = $(this).val();

        $('#subcategoryFilter').html(
            '<option value="">All Subcategories</option>'
        );

        $(allSubcategories).filter('option').each(function () {

            if ($(this).data('category') == category) {

                $('#subcategoryFilter').append($(this));
            }
        });

        table.column(7).search(category).draw();

        table.column(8).search('').draw();
    });

    // SUBCATEGORY FILTER
    $('#subcategoryFilter').on('change', function () {

        table.column(8).search($(this).val()).draw();
    });

    // STATUS FILTER
    $('#statusFilter').on('change', function () {

        table.column(10).search($(this).val()).draw();
    });

    // DELETE
    $('.sa-warning').on('click', function () {

        let shopId = $(this).data('id');

        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {

            if (result.isConfirmed) {

                $('#delete-form-' + shopId).submit();
            }
        });
    });

    // STATUS UPDATE
    $('.status-select').on('change', function () {

        let status = $(this).val();
        let shopId = $(this).data('id');

        fetch(`/shop/${shopId}/status`, {

            method: 'PATCH',

            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN':
                    $('meta[name="csrf-token"]').attr('content')
            },

            body: JSON.stringify({ status })

        })
        .then(response => response.json())
        .then(() => {

            location.reload();
        });

    });

    // PRIORITY UPDATE
    $('.priority-input').on('change', function () {

        let priority = $(this).val();
        let url = $(this).data('url');

        fetch(url, {

            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN':
                    $('meta[name="csrf-token"]').attr('content')
            },

            body: JSON.stringify({
                priority,
                _method: 'PATCH'
            })

        })
        .then(response => response.json())
        .then(data => {

            if (data.success) {

                Swal.fire(
                    'Success',
                    'Priority updated successfully!',
                    'success'
                );
            }
        });

    });

});

</script>

@endsection