@extends('layouts.app')

@section('title', 'Confirm Delete User - Brankas Satba')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Delete User</h5>
                    <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Users
                    </a>
                </div>
                
                <div class="card-body">
                    <div class="alert alert-danger">
                        <h4 class="alert-heading">Warning!</h4>
                        <p>Are you sure you want to delete user <strong>{{ $user->username }}</strong>?</p>
                        <p class="mb-0">This action cannot be undone.</p>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="mb-2"><strong>Username:</strong> {{ $user->username }}</div>
                            <div class="mb-2"><strong>Full Name:</strong> {{ $user->full_name }}</div>
                            <div class="mb-2"><strong>Email:</strong> {{ $user->email }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-2"><strong>Role:</strong> {{ ucfirst($user->role) }}</div>
                            <div class="mb-2"><strong>Status:</strong> {{ $user->is_active ? 'Active' : 'Inactive' }}</div>
                            <div class="mb-2"><strong>Last Login:</strong> {{ $user->last_login ? $user->last_login->format('d M Y, H:i') : 'Never' }}</div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
                        <form action="{{ route('users.destroy', $user) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete User</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 