@extends('layout.main')

@section('container')

<div class="login-container">
    <div class="login-card">
        <div class="login-header text-center">
            <h1 class="login-title">Admin Login</h1>
            <p class="login-subtitle">Enter your credentials to access the dashboard</p>
        </div>

        {{-- Display Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf

            <!-- Email -->
            <div class="mb-4">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>

            <!-- Admin ID -->
            <!-- <div class="mb-4">
                <label class="form-label">Admin ID</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-id-card"></i>
                    </span>
                    <input type="text" name="admin_id" class="form-control" required>
                </div>
            </div> -->

            <!-- Password -->
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn login-btn w-100">
                <i class="fas fa-sign-in-alt me-2"></i> Login
            </button>
        </form>
    </div>
</div>

@endsection