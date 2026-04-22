@extends('admin.layouts.main')
@section('container')

<style>
.report-details-container {
    max-width: 1000px;
    margin: 0 auto;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    overflow: hidden;
}

.details-header {
    background: #f8f9fa;
    padding: 20px 30px;
    border-bottom: 1px solid #dee2e6;
}

.details-header h2 {
    margin: 0;
    color: #333;
    font-size: 24px;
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

.back-button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: #6c757d;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    margin-bottom: 20px;
    font-size: 14px;
}

.back-button:hover {
    background: #5a6268;
    color: white;
}

.report-id-badge {
    background: #667eea;
    color: white;
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: bold;
    display: inline-block;
    margin-bottom: 10px;
}

@media (max-width: 768px) {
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

<main class="main-content">
    <header class="content-header">
        <h1>Report Details</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        <a href="{{ route('admin.reports.view') }}" class="back-button">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 12H5"></path>
                <path d="M12 19l-7-7 7-7"></path>
            </svg>
            Back to Reports List
        </a>

        <div class="report-details-container">
            <div class="details-header">
                <h2>Student Report</h2>
            </div>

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
                    <div class="report-id-badge">
                        Report #{{ str_pad($reportData['report_index'] + 1, 4, '0', STR_PAD_LEFT) }}
                    </div>
                    <h1 class="report-name">{{ $reportData['title'] }}</h1>
                    
                    @if(isset($reportData['student_not_found']) && $reportData['student_not_found'])
                        <!-- Student Not Found -->
                        <p class="report-description">
                            Report for {{ $reportData['student_name'] }} in {{ $reportData['class_name'] }}. 
                            Student data could not be retrieved from the database.
                        </p>

                        <div class="details-grid">
                            <div class="detail-item">
                                <span class="detail-label">Student Name:</span>
                                <span class="detail-value">{{ $reportData['student_name'] }}</span>
                            </div>

                            <div class="detail-item">
                                <span class="detail-label">Class:</span>
                                <span class="detail-value">{{ $reportData['class_name'] }}</span>
                            </div>

                            <div class="detail-item">
                                <span class="detail-label">Generated Date:</span>
                                <span class="detail-value">{{ $reportData['generated_date'] }}</span>
                            </div>
                        </div>
                    @else
                        <!-- Complete Student Information -->
                        <p class="report-description">
                            Academic report for {{ $reportData['student']->first_name }} {{ $reportData['student']->last_name }} 
                            @if($reportData['class'])
                                in {{ $reportData['class']->class_name }}
                            @endif
                            . This report includes detailed information about student performance, attendance records, grades, and overall academic progress.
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
                                <span class="detail-value">{{ $reportData['class'] ? $reportData['class']->class_name : ($reportData['student']->studentDetails->class->class_name ?? 'N/A') }}</span>
                            </div>

                            <div class="detail-item">
                                <span class="detail-label">Academic Year:</span>
                                <span class="detail-value">{{ $reportData['class'] ? $reportData['class']->academic_year : ($reportData['student']->studentDetails->class->academic_year ?? 'N/A') }}</span>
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
                    @endif
                </div>
            </div>
        </div>
    </div>
</main>

@endsection