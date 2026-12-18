@extends('layouts.master')

@section('title', 'Student Clubs | SRGI College of Pharmacy')

@section('content')
<div class="row column_title">
   <div class="col-md-12">
      <div class="page_title d-flex justify-content-between align-items-center flex-wrap" style="gap:10px;">
         <div>
            <h2>Student Clubs</h2>
            <p class="text-muted mb-0">Manage the public club directory and student club activity pages.</p>
         </div>
         <a href="{{ route('admin.clubs.create') }}" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-plus mr-1"></i> Add Club
         </a>
      </div>
   </div>
</div>

{{-- 4 Summary Cards --}}
<div class="row mb-4">
   <div class="col-md-6 col-xl-3 mb-3 mb-xl-0">
      <div class="rbac-stat-card navy">
         <div>
            <div class="rbac-stat-label">Total Clubs</div>
            <div class="rbac-stat-val">{{ $clubs->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-people-group"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3 mb-3 mb-xl-0">
      <div class="rbac-stat-card green">
         <div>
            <div class="rbac-stat-label">Active on Site</div>
            <div class="rbac-stat-val">{{ $clubs->where('is_active', true)->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-circle-check"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3 mb-3 mb-md-0">
      <div class="rbac-stat-card gold">
         <div>
            <div class="rbac-stat-label">Details Ready</div>
            <div class="rbac-stat-val">{{ $clubs->filter(fn ($c) => ! empty($c->activities))->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-list-check"></i></span>
      </div>
   </div>
   <div class="col-md-6 col-xl-3">
      <div class="rbac-stat-card">
         <div>
            <div class="rbac-stat-label">Hidden / Draft</div>
            <div class="rbac-stat-val">{{ $clubs->where('is_active', false)->count() }}</div>
         </div>
         <span class="rbac-stat-icon"><i class="fa-solid fa-eye-slash"></i></span>
      </div>
   </div>
</div>

<div class="card-panel">
   <div class="table-responsive">
      <table class="table table-bordered table-hover mb-0">
         <thead class="thead-dark">
            <tr>
               <th>Club</th>
               <th>Category</th>
               <th>Website Details</th>
               <th>Display Order</th>
               <th>Status</th>
               <th style="width:260px;">Actions</th>
            </tr>
         </thead>
         <tbody>
            @forelse ($clubs as $club)
               <tr>
                  <td>
                     <div class="d-flex align-items-center" style="gap:12px;">
                        <img src="{{ asset($club->logo_path) }}" alt="" width="48" height="48" style="object-fit:contain; border-radius:8px; background:#fff;">
                        <div>
                           <strong>{{ $club->name }}</strong>
                           <div><code>{{ $club->slug }}</code></div>
                        </div>
                     </div>
                  </td>
                  <td class="text-nowrap">{{ $club->category }}</td>
                  <td class="text-nowrap">
                     @if (! empty($club->activities))
                        <span class="badge badge-success">Details ready</span>
                     @else
                        <span class="badge badge-warning">Directory only</span>
                     @endif
                  </td>
                  <td class="text-nowrap font-weight-bold">{{ $club->sort_order }}</td>
                  <td class="text-nowrap">
                     @if ($club->is_active)
                        <span class="badge badge-success">Active</span>
                     @else
                        <span class="badge badge-secondary">Hidden</span>
                     @endif
                  </td>
                  <td>
                     <div class="d-flex align-items-center" style="gap:6px;">
                        <a href="{{ route('admin.clubs.edit', $club) }}" class="btn btn-outline-primary btn-sm">
                           <i class="fa-solid fa-pen mr-1"></i> Edit
                        </a>
                        <form action="{{ route('admin.clubs.status', $club) }}" method="POST">
                           @csrf
                           @method('PATCH')
                           <button type="submit" class="btn btn-sm {{ $club->is_active ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                              {{ $club->is_active ? 'Hide' : 'Activate' }}
                           </button>
                        </form>
                        <form action="{{ route('admin.clubs.destroy', $club) }}" method="POST" onsubmit="return confirm('Delete this club permanently?');">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-danger btn-sm" title="Delete Club">
                              <i class="fa-solid fa-trash mr-1"></i> Delete
                           </button>
                        </form>
                     </div>
                  </td>
               </tr>
            @empty
               <tr>
                  <td colspan="6" class="text-center text-muted py-4">No clubs have been added yet.</td>
               </tr>
            @endforelse
         </tbody>
      </table>
   </div>
</div>
@endsection
