@extends('layouts.auth')

@section('title', 'Register - Brankas Satba')

@section('content')
<div class="logo-container">
    <img src="{{ asset('favicon.ico') }}" alt="Logo" class="mb-3">
    <h1>Brankas Satba</h1>
    <p>Create a new account</p>
</div>

<div class="auth-card">
    <div class="card-body">
        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="mb-3">
                <label for="full_name" class="form-label">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-user text-muted"></i>
                    </span>
                    <input type="text" class="form-control @error('full_name') is-invalid @enderror" 
                        id="full_name" name="full_name" value="{{ old('full_name') }}" 
                        placeholder="Enter your full name" required>
                </div>
                @error('full_name')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-user-tag text-muted"></i>
                    </span>
                    <input type="text" class="form-control @error('username') is-invalid @enderror" 
                        id="username" name="username" value="{{ old('username') }}" 
                        placeholder="Choose a username" required>
                </div>
                @error('username')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-envelope text-muted"></i>
                    </span>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                        id="email" name="email" value="{{ old('email') }}" 
                        placeholder="Enter your email" required>
                </div>
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-user-shield text-muted"></i>
                    </span>
                    <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                        <option value="">Select a role</option>
                        <option value="{{ \App\Models\User::ROLE_STAFF }}" {{ old('role') == \App\Models\User::ROLE_STAFF ? 'selected' : '' }}>Staff</option>
                        <option value="{{ \App\Models\User::ROLE_ADMIN }}" {{ old('role') == \App\Models\User::ROLE_ADMIN ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                @error('role')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock text-muted"></i>
                    </span>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                        id="password" name="password" placeholder="Create a password" required>
                </div>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock text-muted"></i>
                    </span>
                    <input type="password" class="form-control" id="password_confirmation" 
                        name="password_confirmation" placeholder="Confirm your password" required>
                </div>
            </div>
            
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-plus me-2"></i> Register
                </button>
            </div>
            
            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="text-decoration-none">
                    <i class="fas fa-arrow-left me-1"></i> Back to Login
                </a>
            </div>
        </form>
    </div>
</div>

<div class="footer-text">
    <p>Secure access to warehouse management system</p>
</div>
@endsection 