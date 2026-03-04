@extends('layouts.admin')

@section('title', 'Staff Management')

@section('content')
<div class="container-xxl">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0">Staff & Users</h4>
            <p class="text-muted small mb-0">Manage hospital personnel accounts and portal access</p>
        </div>
        <a href="{{ route('administration.users.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i> Add New Staff
        </a>
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Staff Member</th>
                        <th>Role</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $staff)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-3 bg-primary-soft text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(13, 110, 253, 0.1);">
                                        {{ substr($staff->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $staff->name }}</div>
                                        <div class="text-muted small">{{ $staff->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-info text-dark text-capitalize">
                                    {{ $staff->role }}
                                </span>
                            </td>
                            <td>
                                <span class="text-muted small">
                                    {{ $staff->department->name ?? 'Global/Admin' }}
                                </span>
                            </td>
                            <td>
                                @if($staff->is_active)
                                    <span class="badge bg-success-soft text-success border border-success px-2" style="background: rgba(25, 135, 84, 0.1);">Active</span>
                                @else
                                    <span class="badge bg-danger-soft text-danger border border-danger px-2" style="background: rgba(220, 53, 69, 0.1);">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('administration.users.edit', $staff) }}" class="btn btn-outline-secondary" title="Edit">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('administration.users.toggle-status', $staff) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn {{ $staff->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" 
                                                title="{{ $staff->is_active ? 'Deactivate' : 'Activate' }}">
                                            {{ $staff->is_active ? 'Block' : 'Unblock' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-people text-muted display-4"></i>
                                <p class="mt-2 text-muted">No staff accounts found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
