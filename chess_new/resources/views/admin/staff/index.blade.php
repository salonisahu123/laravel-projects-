<body class="">
<div class="wrapper">

    <x-admin-sidebar />

    <div class="main-panel">

        <x-admin-header />

        <link rel="stylesheet"
href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

        <style>

            .card{
                border:none;
                border-radius:15px;
                box-shadow:0 8px 25px rgba(0,0,0,.08);
            }

            .card-header{
                display:flex;
                justify-content:space-between;
                align-items:center;
            }

            .btn-round{
                border-radius:30px;
            }

            .table th{
                font-size:12px;
                text-transform:uppercase;
                font-weight:700;
                white-space:nowrap;
            }

         .badge-active,
.badge-inactive{
    display:inline-flex;
    align-items:center;
    justify-content:center;

     width:95px;          /* Pehle 115px tha */
    height:32px;   

    border-radius:25px;

    color:#fff;
    font-size:12px;
height:30px;
width:90px;
    font-weight:500;

    text-transform:uppercase;
}

.badge-active{
    background:#28a745;
}

.badge-inactive{
    background:#dc3545;
}

.status-cell{
    display:flex;
    align-items:center;
    gap:8px;   /* Badge aur toggle ke beech spacing */
}
   .action-btn{
    width:42px;
    height:42px;
    border-radius:50%;
    background:#3d3733;
    color:#fff;
    border:none;
    display:flex;
    align-items:center;
    justify-content:center;
    transition:.2s;
}

.action-btn:hover{
    background:#222;
    color:#fff;
}

.action-btn:focus,
.action-btn:active,
.action-btn.show{
    background:#3d3733 !important;
    color:#fff !important;
    box-shadow:none !important;
    outline:none !important;
}

.dropdown-menu{
    min-width:180px;
    border:none;
    border-radius:12px;
    box-shadow:0 10px 30px rgba(0,0,0,.12);
}

.dropdown-item{
    padding:10px 18px;
}
.status-switch{
    position:relative;
    display:inline-block;
    width:42px;
    height:22px;
    margin-left:10px;
}

.status-switch input{
    display:none;
}

.status-slider{
    position:absolute;
    inset:0;
    background:#d1d5db;
    border-radius:50px;
    cursor:pointer;
    transition:.3s;
}

.status-slider::before{
    content:"";
    position:absolute;
    width:16px;
    height:16px;
    left:3px;
    top:3px;
    background:#fff;
    border-radius:50%;
    transition:.3s;
    box-shadow:0 2px 6px rgba(0,0,0,.25);
}

.status-switch input:checked + .status-slider{
    background:#22c55e;
}

.status-switch input:checked + .status-slider::before{
    transform:translateX(20px);
}


        </style>

        <div class="content">

            <div class="row">

                <div class="col-md-12">

                    <div class="main-card">

                        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center border-bottom">
                            <div>
                                <h4 class="card-title mb-0 font-weight-bold" style="color: #1a202c; font-size: 1.25rem;">
                                    👨‍💼 Staff Management
                                </h4>
                                <p class="card-category text-muted mb-0" style="font-size: 0.85rem;">
                                    Manage administrative staff members, assign system roles & manage access
                                </p>
                            </div>

                            <a href="{{ route('staff.create') }}"
                               class="btn btn-success btn-unified-add">

                                <i class="fa fa-plus mr-1"></i> Add Staff

                            </a>

                        </div>

                        <div class="card-body p-4">

                            @if(session('success'))

                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>

                            @endif

                            <div class="table-responsive">

                                <table class="table unified-table align-middle"
                                       id="staffTable">

                                    <thead>

                                    <tr>

                                        <th>ID</th>

                                        <th>Name</th>

                                        <th>Email</th>

                                        <th>Mobile</th>

                                        <th>Role</th>

                                        <th>Status</th>

                                        <th>Created At</th>

                                        <th width="220">
                                            Actions
                                        </th>

                                    </tr>

                                    </thead>

                                    <tbody>

                                    @foreach($staffs as $staff)

                                        <tr>

                                            <td>
                                                {{ $staff->id }}
                                            </td>

                                            <td>

                                                @if($staff->staffDetail)

                                                    {{ $staff->staffDetail->first_name }}
                                                    {{ $staff->staffDetail->last_name }}

                                                @else

                                                    {{ $staff->name }}

                                                @endif

                                            </td>

                                            <td>
                                                {{ $staff->email }}
                                            </td>

                                            <td>
                                                {{ $staff->staffDetail->mobile_no ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $staff->staffDetail->role->name ?? '-' }}
                                            </td>

                                          <td>
    <form action="{{ route('staff.change-status',$staff->id) }}"
          method="POST"
          class="status-cell">

        @csrf

        <span class="{{ ($staff->staffDetail->status ?? 'inactive') == 'active' ? 'badge-active' : 'badge-inactive' }}">
            {{ strtoupper($staff->staffDetail->status ?? 'inactive') }}
        </span>

        <label class="status-switch">
            <input type="checkbox"
                   onchange="this.form.submit()"
                   {{ ($staff->staffDetail->status ?? 'inactive') == 'active' ? 'checked' : '' }}>

            <span class="status-slider"></span>
        </label>

    </form>
</td>

                                            <td>
                                                {{ $staff->created_at->format('d M Y') }}
                                            </td>

                                         <td>
    <div class="dropdown">

        <button
            class="btn action-btn dropdown-toggle"
            type="button"
            data-toggle="dropdown"
            aria-haspopup="true"
            aria-expanded="false">

            <i class="fa fa-ellipsis-v"></i>

        </button>

        <div class="dropdown-menu dropdown-menu-right">

            <a class="dropdown-item"
               href="{{ route('staff.show',$staff->id) }}">
                <i class="fa fa-eye mr-2"></i> View
            </a>

            <a class="dropdown-item"
               href="{{ route('staff.edit',$staff->id) }}">
                <i class="fa fa-edit mr-2"></i> Edit
            </a>

            <div class="dropdown-divider"></div>

            <form action="{{ route('staff.destroy',$staff->id) }}" method="POST">
                @csrf
                @method('DELETE')

                <button class="dropdown-item text-danger">
                    <i class="fa fa-trash mr-2"></i> Delete
                </button>
            </form>

        </div>

    </div>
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

        <x-admin-footer />

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>

$(document).ready(function(){

    $('#staffTable').DataTable({

        pageLength: 10,

        responsive: true,

        ordering: true,

        searching: true,

        language: {

            search: "Search Staff:",

            lengthMenu: "Show _MENU_ records",

            info: "Showing _START_ to _END_ of _TOTAL_ staff"

        }

    });

});

</script>

</body>
```
