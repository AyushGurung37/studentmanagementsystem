@extends('admin.layouts.main')
@section('container')

<main class="main-content">
    <header class="content-header">
        <h1>Mark Daily Attendance</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <!-- Filters Section -->
        <div class="attendance-filters">
            <form method="GET" action="{{ route('admin.attendance.daily') }}" class="filter-form">
                <div class="filter-row">
                    <div class="filter-group">
                        <label for="class_id">Select Class</label>
                        <select name="class_id" id="class_id" class="filter-select" onchange="this.form.submit()">
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                    {{ $class->class_name }} - {{ $class->academic_year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="date">Select Date</label>
                        <input type="date" name="date" id="date" class="filter-input" 
                               value="{{ $attendanceDate }}" onchange="this.form.submit()">
                    </div>
                </div>

                <div class="filter-actions">
                    <button type="button" class="btn btn-secondary" onclick="resetFilters()">Reset</button>
                    <a href="{{ route('admin.attendance') }}" class="btn btn-primary">View Attendance</a>
                </div>
            </form>
        </div>

        @if($selectedClass && $students->count() > 0)
        <!-- Daily Attendance Form -->
        <div class="daily-attendance">
            <div class="attendance-header">
                <h3>Mark Attendance for {{ $selectedClass->class_name }}</h3>
                <p>Date: {{ \Carbon\Carbon::parse($attendanceDate)->format('l, F j, Y') }}</p>
            </div>

            <form method="POST" action="{{ route('admin.attendance.store') }}" class="attendance-form">
                @csrf
                <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">
                <input type="hidden" name="attendance_date" value="{{ $attendanceDate }}">

                <div class="students-grid">
                    @foreach($students as $student)
                    @php
                        $currentAttendance = $student->attendances->first();
                        $currentStatus = $currentAttendance ? $currentAttendance->status : 'present';
                    @endphp
                    <div class="student-card">
                        <div class="student-info">
                            <h4>{{ $student->first_name }} {{ $student->last_name }}</h4>
                            <p>ID: {{ $student->studentDetails->student_id ?? 'N/A' }}</p>
                        </div>
                        
                        <div class="attendance-options">
                            <label class="attendance-option {{ $currentStatus == 'present' ? 'selected' : '' }}">
                                <input type="radio" name="attendance[{{ $student->id }}]" value="present" 
                                       {{ $currentStatus == 'present' ? 'checked' : '' }}>
                                <span class="option-icon present">✓</span>
                                <span class="option-text">Present</span>
                            </label>
                            
                            <label class="attendance-option {{ $currentStatus == 'absent' ? 'selected' : '' }}">
                                <input type="radio" name="attendance[{{ $student->id }}]" value="absent"
                                       {{ $currentStatus == 'absent' ? 'checked' : '' }}>
                                <span class="option-icon absent">✗</span>
                                <span class="option-text">Absent</span>
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="form-actions">
                    <div class="bulk-actions">
                        <button type="button" class="btn btn-outline" onclick="markAll('present')">Mark All Present</button>
                        <button type="button" class="btn btn-outline" onclick="markAll('absent')">Mark All Absent</button>
                    </div>
                    <div class="action-buttons">
                        <button type="submit" class="btn btn-primary btn-large">Save Attendance</button>
                        <a href="{{ route('admin.attendance') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
        @elseif($selectedClass)
        <div class="empty-state">
            <p>No students found in this class.</p>
        </div>
        @else
        <div class="empty-state">
            <p>Please select a class to mark attendance.</p>
        </div>
        @endif
    </div>
</main>
<style>
.attendance-filters {
    background: white;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
}

.filter-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.filter-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.filter-group {
    display: flex;
    flex-direction: column;
}

.filter-group label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
    font-size: 14px;
}

.filter-select, .filter-input {
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 14px;
    background: white;
    transition: all 0.2s ease;
}

.filter-select:focus, .filter-input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.filter-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
    transform: translateY(-2px);
}

.btn-secondary {
    background: #f3f4f6;
    color: #374151;
    border: 1px solid #d1d5db;
}

.btn-secondary:hover {
    background: #e5e7eb;
    border-color: #9ca3af;
    transform: translateY(-2px);
}

.btn-outline {
    background: #f3f4f6;
    color: #374151;
    border: 1px solid #d1d5db;
}

.btn-outline:hover {
    background: #e5e7eb;
    border-color: #9ca3af;
    transform: translateY(-2px);
}

.btn-large {
    padding: 16px 32px;
    font-size: 16px;
}

.daily-attendance {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
}

.attendance-header {
    background: #f8fafc;
    padding: 25px;
    border-bottom: 1px solid #e5e7eb;
}

.attendance-header h3 {
    margin: 0 0 8px 0;
    color: #1f2937;
    font-size: 20px;
    font-weight: 600;
}

.attendance-header p {
    margin: 0;
    color: #6b7280;
    font-size: 14px;
}

.attendance-form {
    padding: 25px;
}

.students-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.student-card {
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    padding: 20px;
    transition: all 0.2s ease;
}

.student-card:hover {
    border-color: #d1d5db;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.student-info {
    margin-bottom: 16px;
}

.student-info h4 {
    margin: 0 0 4px 0;
    color: #1f2937;
    font-size: 16px;
    font-weight: 600;
}

.student-info p {
    margin: 0;
    color: #6b7280;
    font-size: 14px;
}

.attendance-options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
}

.attendance-option {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 12px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
    background: white;
}

.attendance-option:hover {
    border-color: #d1d5db;
}

.attendance-option.selected {
    border-color: #3b82f6;
    background: #eff6ff;
}

.attendance-option input[type="radio"] {
    display: none;
}

.option-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    font-weight: bold;
    font-size: 12px;
    color: white;
}

.option-icon.present {
    background: #10b981;
}

.option-icon.absent {
    background: #ef4444;
}

.option-text {
    font-size: 14px;
    font-weight: 500;
    color: #374151;
}

.form-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
}

.action-buttons {
    display: flex;
    gap: 12px;
    align-items: center;
}

.bulk-actions {
    display: flex;
    gap: 12px;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #6b7280;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
}

.alert {
    padding: 16px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 500;
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

@media (max-width: 768px) {
    .filter-row {
        grid-template-columns: 1fr;
    }
    
    .filter-actions {
        justify-content: stretch;
        flex-direction: column;
    }
    
    .students-grid {
        grid-template-columns: 1fr;
    }
    
    .form-actions {
        flex-direction: column;
        gap: 16px;
        align-items: stretch;
    }
    
    .bulk-actions {
        justify-content: center;
    }
    
    .action-buttons {
        justify-content: center;
        flex-direction: column;
        gap: 12px;
    }
}
</style>

<script>
function resetFilters() {
    window.location.href = '{{ route("admin.attendance.daily") }}';
}

function markAll(status) {
    const radios = document.querySelectorAll(`input[type="radio"][value="${status}"]`);
    radios.forEach(radio => {
        radio.checked = true;
        updateOptionSelection(radio);
    });
}

function updateOptionSelection(radio) {
    // Remove selected class from all options in this student card
    const studentCard = radio.closest('.student-card');
    const options = studentCard.querySelectorAll('.attendance-option');
    options.forEach(option => option.classList.remove('selected'));
    
    // Add selected class to the chosen option
    radio.closest('.attendance-option').classList.add('selected');
}

// Add event listeners to all radio buttons
document.addEventListener('DOMContentLoaded', function() {
    const radios = document.querySelectorAll('input[type="radio"]');
    radios.forEach(radio => {
        radio.addEventListener('change', function() {
            updateOptionSelection(this);
        });
    });
});
</script>

@endsection