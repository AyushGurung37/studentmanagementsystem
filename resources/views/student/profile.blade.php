<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - SMS</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>SMS</h2>
                <span class="role-badge student">Student</span>
            </div>
            <nav class="sidebar-nav">
                <a href="{{ route('student.dashboard') }}" class="nav-item">Home</a>
                <a href="{{ route('student.subjects') }}" class="nav-item">My Subjects</a>
                <a href="{{ route('student.attendance') }}" class="nav-item">Attendance</a>
                <a href="{{ route('student.grades') }}" class="nav-item">Grades</a>
                <a href="{{ route('student.routine') }}" class="nav-item">Routine</a>
                <a href="{{ route('student.report') }}" class="nav-item">Report</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="sidebar-footer">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1>My Profile</h1>
                <div class="user-info">
                    <div class="user-dropdown">
                        <button class="user-icon-btn" onclick="toggleUserDropdown()">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: #6b7280;">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </button>
                        <div class="user-dropdown-menu" id="userDropdown">
                            <div class="user-info-section">
                                <div class="user-avatar">
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: #10b981;">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </div>
                                <div class="user-details">
                                    <h3>{{ auth()->user()->name }}</h3>
                                    <p>{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                            <div class="dropdown-actions">
                                <a href="{{ route('student.profile') }}" class="dropdown-item">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7Z"/>
                                    </svg>
                                    My Profile
                                </a>
                                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="dropdown-item logout-btn">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <div class="content-section">
                <div class="form-card">
                    <h2>Profile Information</h2>
                    
                    @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                    @endif
                    
                    @if($errors->any())
                    <div class="alert alert-error">
                        <ul>
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    
                    <form method="POST" action="{{ route('student.profile.update') }}" class="admission-form">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="first_name">First Name *</label>
                                <input 
                                    type="text" 
                                    id="first_name" 
                                    name="first_name" 
                                    value="{{ old('first_name', $student->first_name) }}" 
                                    placeholder="Enter your first name"
                                    maxlength="255"
                                    required>
                            </div>
                            
                            <div class="form-group">
                                <label for="last_name">Last Name *</label>
                                <input 
                                    type="text" 
                                    id="last_name" 
                                    name="last_name" 
                                    value="{{ old('last_name', $student->last_name) }}" 
                                    placeholder="Enter your last name"
                                    maxlength="255"
                                    required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    value="{{ $student->email }}" 
                                    readonly
                                    style="background-color: #f9fafb; cursor: not-allowed;">
                                <small class="form-hint">Email address cannot be changed</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="contact_no">Phone Number</label>
                                <input 
                                    type="text" 
                                    id="contact_no" 
                                    name="contact_no" 
                                    value="{{ old('contact_no', $student->contact_no) }}" 
                                    placeholder="Enter your phone number"
                                    maxlength="20">
                            </div>
                            
                            <div class="form-group">
                                <label for="password">New Password</label>
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    placeholder="Enter new password (leave blank to keep current)"
                                    minlength="8">
                                <small class="form-hint">Leave blank to keep current password</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="password_confirmation">Confirm New Password</label>
                                <input 
                                    type="password" 
                                    id="password_confirmation" 
                                    name="password_confirmation" 
                                    placeholder="Confirm new password">
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                            <button type="reset" class="btn btn-secondary">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
    function toggleUserDropdown() {
        const dropdown = document.getElementById('userDropdown');
        dropdown.classList.toggle('show');
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('userDropdown');
        const userIcon = document.querySelector('.user-icon-btn');
        
        if (!userIcon.contains(event.target) && !dropdown.contains(event.target)) {
            dropdown.classList.remove('show');
        }
    });
    </script>

    <style>
    .user-dropdown {
        position: relative;
    }

    .user-icon-btn {
        background: none;
        border: none;
        cursor: pointer;
        padding: 8px;
        border-radius: 50%;
        transition: background-color 0.2s;
    }

    .user-icon-btn:hover {
        background-color: rgba(0, 0, 0, 0.05);
    }

    .user-dropdown-menu {
        position: absolute;
        top: 100%;
        right: 0;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        min-width: 280px;
        z-index: 1000;
        display: none;
        overflow: hidden;
    }

    .user-dropdown-menu.show {
        display: block;
    }

    .user-info-section {
        padding: 20px;
        border-bottom: 1px solid #f3f4f6;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .user-avatar {
        width: 60px;
        height: 60px;
        background: #d1fae5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .user-details h3 {
        margin: 0 0 5px 0;
        font-size: 16px;
        font-weight: 600;
        color: #111827;
    }

    .user-details p {
        margin: 0;
        font-size: 14px;
        color: #6b7280;
    }

    .dropdown-actions {
        padding: 8px 0;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 20px;
        color: #374151;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: background-color 0.2s;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        cursor: pointer;
        font-family: inherit;
    }

    .dropdown-item:hover {
        background-color: #f9fafb;
    }

    .logout-btn {
        color: #dc2626;
    }

    .logout-btn:hover {
        background-color: #fee2e2;
    }
    </style>
</body>
</html>