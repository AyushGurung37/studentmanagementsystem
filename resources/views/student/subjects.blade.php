<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Subjects - SMS</title>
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
                <a href="{{ route('student.subjects') }}" class="nav-item active">My Subjects</a>
                <a href="{{ route('student.attendance') }}" class="nav-item">Attendance</a>
                <a href="{{ route('student.grades') }}" class="nav-item">Grades</a>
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
                <h1>My Subjects</h1>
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

            <!-- Main Content Area -->
            <div class="content-area">
                @if($className)
                    <div class="class-info-header">
                        <div class="class-info-card">
                            <div class="class-icon">
                                <!-- Heroicon: book-open -->
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                </svg>
                            </div>
                            <div class="class-details">
                                <h2>{{ $className }}</h2>
                                <p>Your enrolled class</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if($subjects->count() > 0)
                    <div class="subjects-section">
                        <div class="section-header">
                            <h3>Enrolled Subjects ({{ $subjects->count() }})</h3>
                        </div>
                        
                        <div class="subjects-grid">
                            @foreach($subjects as $subject)
                                <div class="subject-card">
                                    <div class="subject-header">
                                        <div class="subject-icon">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                            </svg>
                                        </div>
                                        <div class="subject-info">
                                            <h4>{{ $subject['name'] }}</h4>
                                            <span class="subject-code">{{ $subject['subject_code'] }}</span>
                                        </div>
                                    </div>
                                    @if($subject['description'])
                                        <div class="subject-description">
                                            <p>{{ $subject['description'] }}</p>
                                        </div>
                                    @endif
                                    <div class="subject-actions">
                                        <button class="btn btn-outline" onclick="viewSubjectDetails('{{ $subject['name'] }}', '{{ $subject['subject_code'] }}', '{{ $subject['description'] }}')">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            </svg>
                                            View Details
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                        <h3>No Subjects Available</h3>
                        @if(!$className)
                            <p>You are not assigned to any class yet. Please contact your administrator.</p>
                        @else
                            <p>No subjects have been assigned to your class yet.</p>
                        @endif
                    </div>
                @endif
            </div>
        </main>
    </div>

    <!-- Subject Details Modal -->
    <div id="subjectModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalSubjectName">Subject Details</h3>
            </div>
            <div class="modal-body">
                <div class="modal-subject-info">
                    <div class="info-row">
                        <strong>Subject Code:</strong>
                        <span id="modalSubjectCode"></span>
                    </div>
                    <div class="info-row" id="modalDescriptionRow" style="display: none;">
                        <strong>Description:</strong>
                        <span id="modalSubjectDescription"></span>
                    </div>
                    <div class="info-row">
                        <strong>Class:</strong>
                        <span>{{ $className ?? 'Not assigned' }}</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeSubjectModal()">Close</button>
            </div>
        </div>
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

    function viewSubjectDetails(name, code, description) {
        document.getElementById('modalSubjectName').textContent = name;
        document.getElementById('modalSubjectCode').textContent = code;
        
        const descriptionRow = document.getElementById('modalDescriptionRow');
        const descriptionSpan = document.getElementById('modalSubjectDescription');
        
        if (description && description.trim() !== '') {
            descriptionSpan.textContent = description;
            descriptionRow.style.display = 'flex';
        } else {
            descriptionRow.style.display = 'none';
        }
        
        document.getElementById('subjectModal').style.display = 'block';
    }

    function closeSubjectModal() {
        document.getElementById('subjectModal').style.display = 'none';
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('subjectModal');
        if (event.target === modal) {
            closeSubjectModal();
        }
    }

    // Close modal with Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeSubjectModal();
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

    /* Subjects Page Specific Styles */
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

    .subjects-section {
        margin-bottom: 30px;
    }

    .section-header {
        margin-bottom: 24px;
    }

    .section-header h3 {
        margin: 0 0 8px 0;
        font-size: 20px;
        font-weight: 600;
        color: #1f2937;
    }

    .section-header p {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
    }

    .subjects-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 24px;
    }

    .subject-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #f3f4f6;
        transition: all 0.3s ease;
    }

    .subject-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        border-color: #e5e7eb;
    }

    .subject-header {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 16px;
    }

    .subject-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        flex-shrink: 0;
    }

    .subject-info h4 {
        margin: 0 0 4px 0;
        font-size: 18px;
        font-weight: 600;
        color: #1f2937;
    }

    .subject-code {
        background: #f3f4f6;
        color: #6b7280;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
    }

    .subject-description {
        margin-bottom: 20px;
    }

    .subject-description p {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.5;
    }

    .subject-actions {
        display: flex;
        gap: 12px;
    }

    .btn {
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
    }

    .btn-outline {
        background: transparent;
        color: #3b82f6;
        border: 2px solid #3b82f6;
    }

    .btn-outline:hover {
        background: #3b82f6;
        color: white;
    }

    .btn-secondary {
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #d1d5db;
    }

    .btn-secondary:hover {
        background: #e5e7eb;
        border-color: #9ca3af;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .empty-icon {
        margin-bottom: 24px;
        color: #d1d5db;
    }

    .empty-state h3 {
        margin: 0 0 12px 0;
        font-size: 20px;
        font-weight: 600;
        color: #374151;
    }

    .empty-state p {
        margin: 0;
        color: #6b7280;
        font-size: 16px;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        animation: fadeIn 0.3s ease-in-out;
    }

    .modal-content {
        background-color: #fff;
        margin: 10% auto;
        padding: 0;
        border-radius: 16px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        animation: slideIn 0.3s ease-in-out;
    }

    .modal-header {
        padding: 24px 24px 0 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: #1f2937;
    }

    .modal-body {
        padding: 24px;
    }

    .modal-subject-info {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 12px 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-row strong {
        color: #374151;
        font-weight: 600;
        min-width: 120px;
    }

    .info-row span {
        color: #6b7280;
        text-align: right;
        flex: 1;
    }

    .modal-footer {
        padding: 0 24px 24px 24px;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideIn {
        from { 
            opacity: 0;
            transform: translateY(-50px);
        }
        to { 
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .subjects-grid {
            grid-template-columns: 1fr;
        }
        
        .class-info-header {
            flex-direction: column;
            text-align: center;
            gap: 12px;
        }
        
        .subject-header {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .modal-content {
            margin: 5% auto;
            width: 95%;
        }
        
        .info-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }
        
        .info-row span {
            text-align: left;
        }
    }
    </style>
</body>
</html>