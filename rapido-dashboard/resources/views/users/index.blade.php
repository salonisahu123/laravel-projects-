@extends('layouts.app')

@section('title', 'Users Management')
@section('page-title', 'Users Management')

@section('content')
<div class="container-fluid px-0">
    <!-- Header with Action Button -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon bg-primary-subtle text-primary border border-primary-subtle">
                <x-icon name="users" size="20" />
            </div>
            <div>
                <h4 class="fw-bold mb-1">User Accounts</h4>
                <p class="text-muted small mb-0">Manage customer accounts, system administrators, and account statuses.</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('users.export') }}" class="btn btn-outline-success shadow-sm fw-semibold">
                <x-icon name="download" size="16" /> Export to CSV
            </a>
            <a href="{{ route('users.create') }}" class="btn btn-rapido shadow-sm">
                <x-icon name="user-plus" size="16" /> Add New User
            </a>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="card-custom p-3 mb-4">
        <form method="GET" action="{{ route('users.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5 col-sm-12">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><x-icon name="search" size="15" class="text-muted" /></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by name, email, or phone..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <select name="role" class="form-select">
                    <option value="">All Roles</option>
                    <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>Customer (User)</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-12 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                @if(request()->hasAny(['search', 'status', 'role']))
                    <a href="{{ route('users.index') }}" class="btn btn-light border" title="Reset Filters"><x-icon name="rotate-ccw" size="15" /></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Users Table Card -->
    <div class="card-custom overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-secondary">
                    <tr>
                        <th class="ps-4">User</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($users as $user)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-circle" style="background: {{ $user->role === 'admin' ? '#fee2e2' : '#f1f5f9' }}; color: {{ $user->role === 'admin' ? '#dc2626' : '#475569' }};">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $user->name }}</div>
                                        <div class="text-muted small">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                {{ $user->phone ?? '—' }}
                            </td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1"><i class="fa-solid fa-shield-halved me-1"></i> Admin</span>
                                @else
                                    <span class="badge bg-light text-secondary border px-2 py-1"><i class="fa-regular fa-user me-1"></i> Customer</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('users.toggle-status', $user) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="border-0 bg-transparent p-0" title="Click to toggle status" @disabled($user->id === auth()->id())>
                                        @if($user->status === 'active')
                                            <span class="badge-active" role="button"><span class="badge-dot"></span> Active</span>
                                        @else
                                            <span class="badge-inactive" role="button"><span class="badge-dot"></span> Inactive</span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td class="text-muted">
                                {{ $user->created_at ? $user->created_at->format('M d, Y') : '—' }}
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('users.show', $user) }}" class="btn btn-light border" title="View Profile">
                                        <i class="fa-regular fa-eye text-muted"></i>
                                    </a>
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-light border text-danger" title="Edit User">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete user {{ $user->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-light border text-danger" title="Delete User">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-users-slash fs-2 mb-2 d-block text-secondary"></i>
                                No users found matching your search.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-3 border-top d-flex justify-content-end">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

