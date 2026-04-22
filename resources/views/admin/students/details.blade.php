@extends('admin.layouts.main')
@section('container')

<style>
.student-details-container {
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

.student-profile {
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
    background: linear-gradient(135deg, #17a2b8, #20c997);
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

.student-name {
    font-size: 28px;
    font-weight: bold;
    color: #333;
    margin: 0 0 10px 0;
}

.student-description {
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

.student-id-badge {
    background: #007bff;
    color: white;
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: bold;
    display: inline-block;
    margin-bottom: 10px;
}

@media (max-width: 768px) {
    .student-profile {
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
        <h1>Student Details</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        <a href="{{ route('admin.students.all') }}" class="back-button">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 12H5"></path>
                <path d="M12 19l-7-7 7-7"></path>
            </svg>
            Back to Students List
        </a>

        @if($student)
        <div class="student-details-container">
            <div class="details-header">
                <h2>Student Information</h2>
            </div>

            <div class="student-profile">
                <div class="profile-avatar">
                    <div class="avatar-container">
                        <div class="avatar-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="profile-info">
                    <div class="student-id-badge">
                        ID: {{ $student->studentDetails->student_id ?? 'N/A' }}
                    </div>
                    <h1 class="student-name">{{ $student->first_name }} {{ $student->last_name }}</h1>
                    <p class="student-description">
                        Student enrolled in {{ $student->studentDetails->class->class_name ?? 'N/A' }} 
                        @if($student->studentDetails && $student->studentDetails->admission_date)
                            since {{ \Carbon\Carbon::parse($student->studentDetails->admission_date)->format('F Y') }}
                        @endif
                        . Active student pursuing academic excellence with dedication and commitment to learning.
                    </p>

                    <div class="details-grid">
                        <div class="detail-item">
                            <span class="detail-label">Name:</span>
                            <span class="detail-value">{{ $student->first_name }} {{ $student->last_name }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Gender:</span>
                            <span class="detail-value">{{ $student->studentDetails ? ucfirst($student->studentDetails->gender) : 'N/A' }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Parent Name:</span>
                            <span class="detail-value">{{ $student->studentDetails->parent_name ?? 'N/A' }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Date Of Birth:</span>
                            <span class="detail-value">
                                {{ $student->studentDetails && $student->studentDetails->dob ? \Carbon\Carbon::parse($student->studentDetails->dob)->format('d.m.Y') : 'N/A' }}
                            </span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">E-mail:</span>
                            <span class="detail-value">{{ $student->email ?? 'N/A' }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Admission Date:</span>
                            <span class="detail-value">
                                {{ $student->studentDetails && $student->studentDetails->admission_date ? \Carbon\Carbon::parse($student->studentDetails->admission_date)->format('d.m.Y') : 'N/A' }}
                            </span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Class:</span>
                            <span class="detail-value">{{ $student->studentDetails->class->class_name ?? 'N/A' }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Academic Year:</span>
                            <span class="detail-value">{{ $student->studentDetails->class->academic_year ?? 'N/A' }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Phone:</span>
                            <span class="detail-value">{{ $student->contact_no ?? 'N/A' }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Parent Phone:</span>
                            <span class="detail-value">{{ $student->studentDetails->parent_phone ?? 'N/A' }}</span>
                        </div>

                        <div class="detail-item" style="grid-column: 1 / -1;">
                            <span class="detail-label">Address:</span>
                            <span class="detail-value">{{ $student->studentDetails->address ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="student-details-container">
            <div class="student-profile" style="justify-content: center; text-align: center; padding: 60px 30px;">
                <div>
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#d1d5db" stroke-width="1" style="margin-bottom: 20px;">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <h3 style="color: #666; margin: 0;">Student not found</h3>
                    <p style="color: #999; margin: 10px 0 0 0;">The requested student details could not be found.</p>
                </div>
            </div>
        </div>
        @endif
    </div>
</main>

@endsection