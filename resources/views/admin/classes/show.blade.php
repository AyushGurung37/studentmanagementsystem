@extends('admin.layouts.main')
@section('container')

<main class="main-content">
    <header class="content-header">
        <h1>Class Details</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        <div class="class-details-container">
            <div class="class-header">
                <h2>{{ $class->class_name }}</h2>
                <div class="class-actions">
                    <a href="{{ route('admin.classes') }}" class="btn btn-secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px;">
                            <path d="m12 19-7-7 7-7"/>
                            <path d="M19 12H5"/>
                        </svg>
                        Back to Classes
                    </a>
                </div>
            </div>

            <!-- Class Information -->
            <div class="info-section">
                <h3>Class Information</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Class Name:</label>
                        <span>{{ $class->class_name }}</span>
                    </div>
                    <div class="info-item">
                        <label>Academic Year:</label>
                        <span>{{ $class->academic_year }}</span>
                    </div>
                    <div class="info-item">
                        <label>Created Date:</label>
                        <span>{{ $class->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="info-item">
                        <label>Last Updated:</label>
                        <span>{{ $class->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>

            <!-- Students in Class -->
            <div class="students-section">
                <h3>Students in this Class</h3>
                @if($class->students && $class->students->count() > 0)
                    <div class="students-grid">
                        @foreach($class->students as $studentDetail)
                            <div class="student-card">
                                <div class="student-info">
                                    <p><strong>Student Name:</strong> {{ $studentDetail->user->first_name ?? 'N/A' }}</p>
                                    <p><strong>Student ID:</strong> {{ $studentDetail->student_id ?? 'N/A' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#d1d5db" stroke-width="1">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <p>No students assigned to this class yet</p>
                        <a href="{{ route('admin.students.admission') }}" class="btn btn-primary">Add Students</a>
                    </div>
                @endif
            </div>

            <!-- Subjects for Class -->
            <div class="subjects-section">
                <h3>Subjects for this Class</h3>
                @if($class->subjects && $class->subjects->count() > 0)
                    <div class="subjects-grid">
                        @foreach($class->subjects as $subject)
                            <div class="subject-card">
                                <div class="subject-info">
                                    <h4>{{ $subject->name }}</h4>
                                    <p>Code: {{ $subject->subject_code }}</p>
                                    <p>Credit Hours: {{ $subject->credit_hours }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#d1d5db" stroke-width="1">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        </svg>
                        <p>No subjects assigned to this class yet</p>
                        <a href="{{ route('admin.class-subjects') }}" class="btn btn-primary">Assign Subjects</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</main>

<style>
.class-details-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.class-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid #e5e7eb;
}

.class-header h2 {
    color: #1f2937;
    font-size: 2rem;
    margin: 0;
}

.class-actions {
    display: flex;
    gap: 10px;
}

.btn {
    display: inline-flex;
    align-items: center;
    padding: 10px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-primary {
    background-color: #3b82f6;
    color: white;
}

.btn-primary:hover {
    background-color: #2563eb;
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

.info-section, .students-section, .subjects-section {
    background: white;
    border-radius: 8px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.info-section h3, .students-section h3, .subjects-section h3 {
    color: #1f2937;
    font-size: 1.25rem;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e5e7eb;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.info-item label {
    font-weight: 600;
    color: #374151;
}

.info-item span {
    color: #6b7280;
}

.students-grid, .subjects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.student-card, .subject-card {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 16px;
    transition: all 0.2s ease;
}

.student-card:hover, .subject-card:hover {
    border-color: #3b82f6;
    box-shadow: 0 2px 8px rgba(59, 130, 246, 0.1);
}

.student-info h4, .subject-info h4 {
    color: #1f2937;
    margin: 0 0 8px 0;
    font-size: 1.1rem;
}

.student-info p, .subject-info p {
    color: #6b7280;
    margin: 4px 0;
    font-size: 0.9rem;
}

.student-actions {
    margin-top: 12px;
}

.btn-link {
    color: #3b82f6;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
}

.btn-link:hover {
    color: #2563eb;
    text-decoration: underline;
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #6b7280;
}

.empty-state svg {
    margin-bottom: 16px;
}

.empty-state p {
    margin-bottom: 20px;
    font-size: 1.1rem;
}
</style>

@endsection