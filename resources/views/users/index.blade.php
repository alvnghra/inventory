@extends('layouts.app')

@section('title', 'User Management - Brankas Satba')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>User Management</h2>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New User
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->full_name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge {{ $user->role_name == 'admin' ? 'bg-danger' : 'bg-info' }}">
                                    {{ ucfirst($user->role_name) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $user->last_login ? $user->last_login->format('d M Y, H:i') : 'Never' }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    @if(!$user->isSuperAdmin())
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning" title="Edit User">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('users.password.edit', $user) }}" class="btn btn-sm btn-info" title="Change Password">
                                        <i class="fas fa-key"></i>
                                    </a>
                                    @if(auth()->id() != $user->id)
                                    <a href="{{ route('users.confirm-delete', $user) }}" class="btn btn-sm btn-danger" title="Delete User">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    @endif
                                    @else
                                    <span class="badge bg-dark p-2">
                                        <i class="fas fa-lock"></i> Super Admin (No Edit)
                                    </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">No users found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection 