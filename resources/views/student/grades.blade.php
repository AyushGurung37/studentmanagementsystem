<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Grades - SMS</title>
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
                <a href="{{ route('student.grades') }}" class="nav-item active">Grades</a>
                <a href="{{ route('student.routine') }}" class="nav-item">Routine</a>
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
                <h1>My Grades</h1>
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
                    <div class="class-info-header">
                        <div class="class-info-card">
                            <div class="class-icon">
                                <!-- Heroicon: academic-cap -->
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443a55.381 55.381 0 0 1 5.25 2.882V15" />
                                </svg>
                            </div>
                            <div class="class-details">
                                <h2>{{ $className }}</h2>
                                <p>Academic Performance Report</p>
                            </div>
                        </div>
                    </div>

                    @if($grades->count() > 0)
                        <div class="grades-section">
                            <div class="section-header">
                                <h3>My Grades ({{ $grades->count() }} {{ $grades->count() === 1 ? 'result' : 'results' }})</h3>
                            </div>
                            
                            <div class="grades-list">
                                @foreach($grades as $grade)
                                    <div class="grade-card">
                                        <div class="grade-header">
                                            <div class="subject-info">
                                                <h4>{{ $grade->subject->name }}</h4>
                                                <span class="subject-code">{{ $grade->subject->subject_code }}</span>
                                            </div>
                                            <div class="grade-badge grade-{{ strtolower($grade->grade) }}">
                                                {{ $grade->grade }}
                                            </div>
                                        </div>
                                        
                                        <div class="grade-details">
                                            <div class="exam-info">
                                                <div class="info-item">
                                                    <span class="label">Exam:</span>
                                                    <span class="value">{{ $grade->exam->name }}</span>
                                                </div>
                                                <div class="info-item">
                                                    <span class="label">Date:</span>
                                                    <span class="value">{{ $grade->created_at->format('M j, Y') }}</span>
                                                </div>
                                            </div>
                                            
                                            <div class="marks-info">
                                                <div class="marks-display">
                                                    <span class="marks-obtained">{{ $grade->marks_obtained }}</span>
                                                    <span class="marks-separator">/</span>
                                                    <span class="marks-total">{{ $grade->total_marks }}</span>
                                                </div>
                                                <div class="percentage">
                                                    {{ $grade->percentage }}%
                                                </div>
                                            </div>
                                        </div>
                                        
                                        @if($grade->remarks)
                                            <div class="grade-remarks">
                                                <span class="remarks-label">Remarks:</span>
                                                <span class="remarks-text">{{ $grade->remarks }}</span>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="empty-state">
                            <h3>No Grades Available</h3>
                            <p>You don't have any grades recorded yet. Grades will appear here once your exams are evaluated.</p>
                        </div>
                    @endif
                @else
                    <div class="empty-state">
                        <div class="empty-icon">
                            <!-- Heroicon: exclamation-triangle -->
                            <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"></path>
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

    /* Grades Section */
    .grades-section {
        margin-bottom: 30px;
    }

    .section-header {
        margin-bottom: 20px;
    }

    .section-header h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: #1e293b;
    }

    .grades-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .grade-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        transition: all 0.2s ease;
    }

    .grade-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-color: #cbd5e1;
    }

    .grade-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 16px;
    }

    .subject-info h4 {
        margin: 0 0 4px 0;
        font-size: 18px;
        font-weight: 600;
        color: #1e293b;
    }

    .subject-code {
        background: #f1f5f9;
        color: #64748b;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
    }

    .grade-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 16px;
        font-weight: 700;
        text-align: center;
        min-width: 50px;
    }

    .grade-a\+ { background: #dcfce7; color: #166534; }
    .grade-a { background: #dbeafe; color: #1e40af; }
    .grade-b\+ { background: #e0f2fe; color: #0369a1; }
    .grade-b { background: #fef3c7; color: #d97706; }
    .grade-c\+ { background: #fed7aa; color: #ea580c; }
    .grade-c { background: #fecaca; color: #dc2626; }
    .grade-d { background: #fde68a; color: #ca8a04; }
    .grade-f { background: #fee2e2; color: #991b1b; }

    .grade-details {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .exam-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .info-item {
        display: flex;
        gap: 8px;
        font-size: 14px;
    }

    .label {
        color: #64748b;
        font-weight: 500;
    }

    .value {
        color: #1e293b;
        font-weight: 600;
    }

    .marks-info {
        text-align: right;
    }

    .marks-display {
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .marks-obtained {
        color: #059669;
    }

    .marks-separator {
        color: #64748b;
        margin: 0 4px;
    }

    .marks-total {
        color: #64748b;
    }

    .percentage {
        font-size: 14px;
        color: #64748b;
        font-weight: 500;
    }

    .grade-remarks {
        background: #f8fafc;
        padding: 12px;
        border-radius: 8px;
        border-left: 4px solid #3b82f6;
    }

    .remarks-label {
        font-weight: 600;
        color: #374151;
        margin-right: 8px;
    }

    .remarks-text {
        color: #6b7280;
        font-style: italic;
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
        .class-info-card {
            flex-direction: column;
            text-align: center;
            gap: 15px;
        }
        
        .grade-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
        
        .grade-details {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }
        
        .marks-info {
            text-align: left;
        }
    }
    </style>
</body>
</html>