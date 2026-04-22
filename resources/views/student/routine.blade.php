<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Routine - SMS</title>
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
                <a href="{{ route('student.routine') }}" class="nav-item active">Routine</a>
                <a href="{{ route('student.report') }}" class="nav-item">Report</a>
                <a href="{{ route('student.payments') }}" class="nav-item">Payments</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="sidebar-footer">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1>Class Routine</h1>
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

            <!-- Main Content Area - Routine Schedule -->
            <div class="content-area">
                @if($className)
                    <div class="class-info-header">
                        <div class="class-info-card">
                            <div class="class-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="class-details">
                                <h2>{{ $className }}</h2>
                                <p>Weekly Class Schedule</p>
                            </div>
                        </div>
                    </div>

                    @if($routines->isNotEmpty())
                        <div class="routine-schedule">
                            @foreach(['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $day)
                                <div class="day-schedule">
                                    <div class="day-header">
                                        <h3>{{ $day }}</h3>
                                        <span class="day-count">
                                            {{ isset($routines[$day]) ? count($routines[$day]) : 0 }} 
                                            {{ isset($routines[$day]) && count($routines[$day]) === 1 ? 'class' : 'classes' }}
                                        </span>
                                    </div>
                                    
                                    <div class="day-classes">
                                        @if(isset($routines[$day]) && count($routines[$day]) > 0)
                                            @foreach($routines[$day] as $routine)
                                                <div class="class-card">
                                                    <div class="class-time">
                                                        <div class="time-range">
                                                            {{ $routine->start_time->format('H:i') }} - {{ $routine->end_time->format('H:i') }}
                                                        </div>
                                                    </div>
                                                    <div class="class-info">
                                                        <h4>{{ $routine->subject->name }}</h4>
                                                        @if($routine->subject->subject_code)
                                                            <p class="subject-code">{{ $routine->subject->subject_code }}</p>
                                                        @endif
                                                    </div>
                                                    @if($routine->isCurrentlyActive())
                                                        <div class="class-status">
                                                            <span class="status-badge active">Live Now</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="no-classes">
                                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                    <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                <p>No classes scheduled</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">
                                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <h3>No Schedule Available</h3>
                            <p>There are no routine schedules set up for your class yet.</p>
                        </div>
                    @endif
                @else
                    <div class="empty-state">
                        <div class="empty-icon">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"></path>
                            </svg>
                        </div>
                        <h3>No Class Assigned</h3>
                        <p>You are not currently assigned to any class. Please contact your administrator.</p>
                    </div>
                @endif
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

    .content-area {
        background: white;
        min-height: calc(100vh - 120px);
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    /* Class Info Header */
    .class-info-header {
        margin-bottom: 30px;
    }

    .class-info-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 25px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .class-icon {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .class-details h2 {
        margin: 0 0 5px 0;
        font-size: 24px;
        font-weight: 700;
    }

    .class-details p {
        margin: 0;
        opacity: 0.9;
        font-size: 16px;
    }

    /* Routine Schedule */
    .routine-schedule {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }

    .day-schedule {
        background: #f8fafc;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }

    .day-header {
        background: white;
        padding: 15px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .day-header h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        color: #1e293b;
    }

    .day-count {
        background: #e2e8f0;
        color: #64748b;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .day-classes {
        padding: 15px;
        min-height: 200px;
    }

    .class-card {
        background: white;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 20px;
        transition: all 0.2s ease;
    }

    .class-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transform: translateY(-1px);
    }

    .class-card:last-child {
        margin-bottom: 0;
    }

    .class-time {
        flex-shrink: 0;
        min-width: 120px;
    }

    .time-range {
        font-size: 16px;
        font-weight: 600;
        color: #1e40af;
        background: #dbeafe;
        padding: 8px 16px;
        border-radius: 20px;
        border: 1px solid #bfdbfe;
        display: inline-block;
        text-align: center;
    }

    .class-info {
        flex: 1;
    }

    .class-info h4 {
        margin: 0 0 6px 0;
        font-size: 18px;
        font-weight: 600;
        color: #1e293b;
    }

    .subject-code {
        margin: 0;
        font-size: 14px;
        color: #64748b;
        font-weight: 500;
    }

    .class-status {
        flex-shrink: 0;
    }

    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-badge.active {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .no-classes {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        color: #94a3b8;
        text-align: center;
    }

    .no-classes svg {
        margin-bottom: 12px;
        opacity: 0.5;
    }

    .no-classes p {
        margin: 0;
        font-size: 14px;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        color: #64748b;
    }

    .empty-icon {
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .empty-state h3 {
        margin: 0 0 10px 0;
        font-size: 20px;
        font-weight: 600;
        color: #334155;
    }

    .empty-state p {
        margin: 0;
        font-size: 16px;
        max-width: 400px;
        margin: 0 auto;
        line-height: 1.5;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .routine-schedule {
            grid-template-columns: 1fr;
        }
        
        .class-info-card {
            flex-direction: column;
            text-align: center;
            gap: 15px;
        }
        
        .class-card {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        
        .class-time {
            min-width: auto;
            text-align: left;
        }
    }
    </style>
</body>
</html>