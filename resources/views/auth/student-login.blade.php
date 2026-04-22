<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - EduCore</title>
    <link rel="stylesheet" href="{{ asset('css/new-auth.css') }}">
</head>
<body>
    <div class="new-auth-container">
        <div class="new-auth-card">
            <div class="new-auth-header">
                <h1>Student Login</h1>
                <p>Enter your credentials to access the dashboard</p>
            </div>

            @if ($errors->any())
                <div class="new-alert new-alert-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('student.login.post') }}" class="new-auth-form">
                @csrf
                
                <div class="new-form-group">
                    <label for="email">Email</label>
                    <div class="new-input-wrapper">
                        <div class="new-input-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        <input type="text" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your student mail" required autofocus>
                    </div>
                </div>

                <div class="new-form-group">
                    <label for="password">Password</label>
                    <div class="new-input-wrapper">
                        <div class="new-input-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                        </div>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                </div>

                <div class="new-form-checkbox">
                    <label>
                        <input type="checkbox" id="show-password">
                        <span>Show Password</span>
                    </label>
                </div>

                <button type="submit" class="new-btn-submit">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                        <polyline points="10 17 15 12 10 7"></polyline>
                        <line x1="15" y1="12" x2="3" y2="12"></line>
                    </svg>
                    Login
                </button>

                <div class="back-link">
                    <a href="{{ route('home') }}">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 12H5"></path>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        Back
                    </a>
                </div>
            </form>

            <div class="new-auth-footer">
                <p>Copyright © 2025 Student Management System. All rights reserved.</p>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('show-password').addEventListener('change', function() {
            const passwordInput = document.getElementById('password');
            passwordInput.type = this.checked ? 'text' : 'password';
        });
    </script>
</body>
</html>
