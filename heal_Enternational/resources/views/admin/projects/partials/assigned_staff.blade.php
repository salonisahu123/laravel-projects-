@php
use App\Helpers\PermissionHelper;
@endphp

<div class="tab-pane fade" id="assigned_staff">

    {{-- Summary --}}
    <div class="row mb-4">
    
        <div class="col-md-3">
            <a href="{{ route('admin.staff.index', [
                'staff_ids' => $assignedStaffs->pluck('id')->implode(',')
            ]) }}" class="text-decoration-none text-dark">
    
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="mb-1">Assigned Staff</h6>
                        <h3>{{ $assignedStaffs->count() }}</h3>
                    </div>
                </div>
    
            </a>
        </div>
    
    </div>

    {{-- Staff Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">

            <div class="table-responsive">
                
                @php
                $hasStaffActions =
                    PermissionHelper::hasPermission('Staff Management', 'view_all') ||
                    PermissionHelper::hasPermission('Staff Management', 'view_own');
                @endphp

    <table class="table table-bordered table-hover mb-0">

        <thead class="bg-light">
            <tr>
                <th>#</th>
                <th>Photo</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Role</th>
                <th>Status</th>
                <th>Assigned Date</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        @forelse($assignedStaffs as $key => $staff)

            <tr>

                <td>{{ $key + 1 }}</td>

                <td width="80">

                    @if($staff->image)
                        <img src="{{ asset($staff->image) }}"
                             alt="{{ $staff->name }}"
                             width="50"
                             height="50"
                             style="border-radius:50%;object-fit:cover;">
                    @else
                        <div class="text-muted">
                            No Image
                        </div>
                    @endif

                </td>

                <td>
                    <strong>{{ $staff->name }}</strong>
                </td>

                <td>
                    {{ $staff->email ?? '-' }}
                </td>

                <td>
                    {{ $staff->mobile ?? '-' }}
                </td>

                <td>
                    {{ $staff->role->role ?? '-' }}
                </td>

                <td>
                    @if($staff->is_active)
                        <span class="badge badge-success">
                            Active
                        </span>
                    @else
                        <span class="badge badge-danger">
                            Inactive
                        </span>
                    @endif
                </td>

                <td>
                    {{ $project->created_at->format('d M Y') }}
                </td>

                <td>

                    @if(
                        PermissionHelper::hasPermission('Staff Management', 'view_all') ||
                        PermissionHelper::hasPermission('Staff Management', 'view_own')
                    )

                    <a href="{{ route('admin.staff.show',$staff->id) }}"
                       class="btn btn-info btn-sm">
                        View
                    </a>

                    @endif
                    
                     @if(!$hasStaffActions)
                    <span class="text-muted">No Actions</span>
                     @endif

                </td>
                
            </tr>

        @empty

            <tr>
                <td colspan="9" class="text-center text-muted py-4">
                    No Staff Assigned
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

        </div>

    </div>

</div>