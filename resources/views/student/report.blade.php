<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report - SMS</title>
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
                <a href="{{ route('student.report') }}" class="nav-item active">Report</a>
                <a href="{{ route('student.payments') }}" class="nav-item">Payments</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="sidebar-footer">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1>Report</h1>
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
                                    <!-- Heroicon: user -->
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"></path>
                                    </svg>
                                    My Profile
                                </a>
                                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="dropdown-item logout-btn">
                                        <!-- Heroicon: arrow-right-on-rectangle -->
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

            <!-- Main Content Area -->
            <div class="content-area">
                @if($className)
                    <div class="report-section">
                        <div class="section-header">
                            <h3>Academic Report</h3>
                        </div>
                        
                        @if($reportData)
                            <!-- Display actual report data -->
                            <div class="report-details-container">
                                <div class="report-profile">
                                    <div class="profile-avatar">
                                        <div class="avatar-container">
                                            <div class="avatar-icon">
                                                <svg viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                                    <polyline points="14,2 14,8 20,8"/>
                                                    <line x1="16" y1="13" x2="8" y2="13"/>
                                                    <line x1="16" y1="17" x2="8" y2="17"/>
                                                    <polyline points="10,9 9,9 8,9"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="profile-info">
                                        <h1 class="report-name">{{ $reportData['title'] }}</h1>
                                        
                                        <p class="report-description">
                                            Academic report for {{ $reportData['student']->first_name }} {{ $reportData['student']->last_name }} 
                                            in {{ $reportData['class']->class_name }}. 
                                            This report includes detailed information about student performance, attendance records, grades, and overall academic progress.
                                        </p>

                                        <div class="details-grid">
                                            <!-- Basic Student Information -->
                                            <div class="detail-item">
                                                <span class="detail-label">Student Name:</span>
                                                <span class="detail-value">{{ $reportData['student']->first_name }} {{ $reportData['student']->last_name }}</span>
                                            </div>

                                            <div class="detail-item">
                                                <span class="detail-label">Student ID:</span>
                                                <span class="detail-value">{{ $reportData['student']->studentDetails->student_id ?? 'N/A' }}</span>
                                            </div>

                                            <div class="detail-item">
                                                <span class="detail-label">Email:</span>
                                                <span class="detail-value">{{ $reportData['student']->email ?? 'N/A' }}</span>
                                            </div>

                                            <div class="detail-item">
                                                <span class="detail-label">Contact Number:</span>
                                                <span class="detail-value">{{ $reportData['student']->contact_no ?? 'N/A' }}</span>
                                            </div>

                                            <div class="detail-item">
                                                <span class="detail-label">Class:</span>
                                                <span class="detail-value">{{ $reportData['class']->class_name }}</span>
                                            </div>

                                            <div class="detail-item">
                                                <span class="detail-label">Academic Year:</span>
                                                <span class="detail-value">{{ $reportData['class']->academic_year }}</span>
                                            </div>

                                            <div class="detail-item">
                                                <span class="detail-label">Parent Name:</span>
                                                <span class="detail-value">{{ $reportData['student']->studentDetails->parent_name ?? 'N/A' }}</span>
                                            </div>

                                            <div class="detail-item">
                                                <span class="detail-label">Parent Phone:</span>
                                                <span class="detail-value">{{ $reportData['student']->studentDetails->parent_phone ?? 'N/A' }}</span>
                                            </div>

                                            <div class="detail-item">
                                                <span class="detail-label">Attendance:</span>
                                                <span class="detail-value">
                                                    <span style="background: {{ $reportData['attendance_percentage'] >= 75 ? '#28a745' : ($reportData['attendance_percentage'] >= 50 ? '#ffc107' : '#dc3545') }}; color: white; padding: 8px 20px; border-radius: 25px; font-weight: 500; display: inline-block;">
                                                        {{ $reportData['attendance_percentage'] }}%
                                                    </span>
                                                </span>
                                            </div>

                                            <div class="detail-item">
                                                <span class="detail-label">Generated Date:</span>
                                                <span class="detail-value">{{ $reportData['generated_date'] }}</span>
                                            </div>

                                            <div class="detail-item" style="grid-column: 1 / -1;">
                                                <span class="detail-label">Address:</span>
                                                <span class="detail-value">{{ $reportData['student']->studentDetails->address ?? 'N/A' }}</span>
                                            </div>
                                        </div>

                                        <!-- Subject Grades Section -->
                                        @if($reportData['subject_averages'] && count($reportData['subject_averages']) > 0)
                                        <div style="margin-top: 30px;">
                                            <h3 style="color: #333; margin-bottom: 20px; font-size: 18px; border-bottom: 2px solid #667eea; padding-bottom: 10px;">Subject Performance</h3>
                                            <div class="subjects-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 15px;">
                                                @foreach($reportData['subject_averages'] as $subjectName => $average)
                                                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #667eea;">
                                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                                        <h4 style="margin: 0; color: #333; font-size: 14px;">{{ $subjectName }}</h4>
                                                        <span style="background: {{ $average['percentage'] >= 75 ? '#28a745' : ($average['percentage'] >= 50 ? '#ffc107' : '#dc3545') }}; color: white; padding: 12px 24px; border-radius: 25px; font-size: 18px; font-weight: bold; min-width: 60px; text-align: center; display: inline-block;">
                                                            {{ $average['grade'] }}
                                                        </span>
                                                    </div>
                                                    <div style="color: #666; font-weight: 500;">
                                                        {{ $average['percentage'] }}%
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @elseif($reportData['grades']->count() == 0)
                                        <div style="margin-top: 30px; text-align: center; padding: 20px; background: #f8f9fa; border-radius: 8px;">
                                            <p style="color: #666; margin: 0;">No grade records found for this student.</p>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @else
                            <!-- No report found -->
                            <div class="report-content">
                                <div class="report-placeholder">
                                    <h3>No Report Available</h3>
                                    <p>Your academic report has not been generated yet. Please contact your administrator to generate your report.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="empty-state">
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

    /* Report Section */
    .report-section {
        margin-bottom: 30px;
    }

    .section-header {
        margin-bottom: 20px;
    }

    .section-header h3 {
        margin: 0 0 8px 0;
        font-size: 20px;
        font-weight: 600;
        color: #1e293b;
    }

    .section-header p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    /* Report Details Styles */
    .report-details-container {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .report-profile {
        display: flex;
        padding: 30px;
        gap: 30px;
    }

    .profile-avatar {
        flex-shrink: 0;
    }

    .avatar-container {
        width: 180px;
        height: 240px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .avatar-icon {
        width: 80px;
        height: 80px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .avatar-icon svg {
        width: 50px;
        height: 50px;
        color: white;
    }

    .profile-info {
        flex: 1;
    }

    .report-name {
        font-size: 28px;
        font-weight: bold;
        color: #333;
        margin: 0 0 10px 0;
    }

    .report-description {
        color: #666;
        line-height: 1.6;
        margin-bottom: 30px;
        font-size: 14px;
    }

    .details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px 40px;
    }

    .detail-item {
        display: flex;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .detail-label {
        font-weight: 500;
        color: #666;
        width: 140px;
        flex-shrink: 0;
    }

    .detail-value {
        color: #333;
        font-weight: 500;
        flex: 1;
    }

    .report-content {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 40px;
    }

    .report-placeholder {
        text-align: center;
        padding: 40px 20px;
        color: #64748b;
    }

    .report-placeholder h3 {
        margin: 0 0 10px 0;
        font-size: 20px;
        font-weight: 600;
        color: #334155;
    }

    .report-placeholder p {
        margin: 0;
        font-size: 16px;
        max-width: 500px;
        margin: 0 auto;
        line-height: 1.5;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        color: #64748b;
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
        .report-content {
            padding: 20px;
        }
        
        .report-placeholder {
            padding: 20px 10px;
        }

        .report-profile {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .details-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        
        .detail-item {
            flex-direction: column;
            gap: 5px;
        }
        
        .detail-label {
            width: auto;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    }
    </style>
</body>
</html>