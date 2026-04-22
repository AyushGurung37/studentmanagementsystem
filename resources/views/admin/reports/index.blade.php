<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>SMS</h2>
                <span class="role-badge admin">Admin</span>
            </div>
            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="nav-item">Dashboard</a>
                <a href="{{ route('admin.students.all') }}" class="nav-item">Students</a>
                <a href="{{ route('admin.subjects') }}" class="nav-item">Subjects</a>
                <a href="{{ route('admin.classes') }}" class="nav-item">Classes</a>
                <a href="{{ route('admin.attendance') }}" class="nav-item">Attendance</a>
                <a href="{{ route('admin.class-subjects') }}" class="nav-item">Class Subjects</a>
                <a href="{{ route('admin.exams.index') }}" class="nav-item">Exams</a>
                <a href="{{ route('admin.grades.index') }}" class="nav-item">Grades</a>
                <a href="{{ route('admin.messages.index') }}" class="nav-item">Messages</a>
                <a href="{{ route('admin.routine.index') }}" class="nav-item">Routine</a>
                <a href="{{ route('admin.reports.index') }}" class="nav-item active">Reports</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="sidebar-footer">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1>Reports Management</h1>
            </header>

            <div class="content-area">
                <div class="reports-overview">
                    <div class="section-header">
                        <h2>Report Management</h2>
                        <p>Generate and view comprehensive reports for your school management system</p>
                    </div>

                    <div class="reports-grid">
                        <div class="report-card">
                            <div class="report-icon">
                                <!-- Heroicon: document-text -->
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div class="report-content">
                                <h3>View Reports</h3>
                                <p>Access and download previously generated reports</p>
                                <a href="{{ route('admin.reports.view') }}" class="btn btn-primary">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    View Reports
                                </a>
                            </div>
                        </div>

                        <div class="report-card">
                            <div class="report-icon">
                                <!-- Heroicon: chart-bar -->
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <div class="report-content">
                                <h3>Generate Report</h3>
                                <p>Create new custom reports with specific parameters</p>
                                <a href="{{ route('admin.reports.generate') }}" class="btn btn-success">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Generate Report
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="quick-stats">
                        <div class="stats-header">
                            <h3>Quick Statistics</h3>
                        </div>
                        <div class="stats-grid">
                            <div class="stat-item">
                                <div class="stat-icon">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"></path>
                                    </svg>
                                </div>
                                <div class="stat-content">
                                    <h4>{{ \App\Models\User::where('role', 'student')->count() }}</h4>
                                    <p>Total Students</p>
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-icon">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <div class="stat-content">
                                    <h4>{{ \App\Models\SchoolClass::count() }}</h4>
                                    <p>Total Classes</p>
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-icon">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                    </svg>
                                </div>
                                <div class="stat-content">
                                    <h4>{{ \App\Models\Grade::count() }}</h4>
                                    <p>Total Grades</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <style>
    .content-area {
        background: white;
        min-height: calc(100vh - 120px);
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .reports-overview {
        max-width: 1200px;
    }

    .section-header {
        margin-bottom: 40px;
        text-align: center;
    }

    .section-header h2 {
        margin: 0 0 10px 0;
        font-size: 28px;
        font-weight: 700;
        color: #1e293b;
    }

    .section-header p {
        margin: 0;
        font-size: 16px;
        color: #64748b;
    }

    .reports-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
        margin-bottom: 50px;
    }

    .report-card {
        background: white;
        border: 2px solid #e2e8f0;
        border-radius: 16px;
        padding: 30px;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .report-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .report-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        border-color: #cbd5e1;
    }

    .report-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: white;
    }

    .report-content h3 {
        margin: 0 0 10px 0;
        font-size: 22px;
        font-weight: 600;
        color: #1e293b;
    }

    .report-content p {
        margin: 0 0 25px 0;
        font-size: 14px;
        color: #64748b;
        line-height: 1.5;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-success {
        background: #10b981;
        color: white;
    }

    .btn-success:hover {
        background: #059669;
        transform: translateY(-1px);
    }

    .quick-stats {
        background: #f8fafc;
        border-radius: 12px;
        padding: 30px;
    }

    .stats-header {
        margin-bottom: 25px;
        text-align: center;
    }

    .stats-header h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: #1e293b;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .stat-item {
        background: white;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        flex-shrink: 0;
    }

    .stat-content h4 {
        margin: 0 0 5px 0;
        font-size: 24px;
        font-weight: 700;
        color: #1e293b;
    }

    .stat-content p {
        margin: 0;
        font-size: 14px;
        color: #64748b;
    }

    @media (max-width: 768px) {
        .content-area {
            padding: 20px;
        }
        
        .reports-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .report-card {
            padding: 20px;
        }
    }
    </style>
</body>
</html>