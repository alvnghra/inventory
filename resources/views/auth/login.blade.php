@extends('layouts.auth')

@section('title', 'Login - Brankas Satba')

@section('content')
<div class="logo-container">
    <img src="{{ asset('favicon.ico') }}" alt="Logo" class="mb-3">
    <h1>Brankas Satba</h1>
    <p>Sign in to access your account</p>
</div>

<div class="auth-card">
    <div class="card-body">
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            @if(session('error'))
            <div class="alert alert-danger mb-4" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            </div>
            @endif
            
            <div class="mb-4">
                <label for="username" class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-user text-muted"></i>
                    </span>
                    <input type="text" class="form-control @error('username') is-invalid @enderror" 
                        id="username" name="username" value="{{ old('username') }}" 
                        placeholder="Enter your username" required autofocus>
                </div>
                @error('username')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock text-muted"></i>
                    </span>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                        id="password" name="password" placeholder="Enter your password" required>
                </div>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">Remember Me</label>
            </div>
            
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt me-2"></i> Login
                </button>
            </div>
        </form>
    </div>
</div>

<div class="footer-text">
    <p>Secure access to warehouse management system</p>
</div>
@endsection 