@extends('admin.layouts.main')

@section('container')
<main class="main-content">
    <div class="routine-container">
        <div class="routine-header">
            <div class="header-content">
                <h1>Edit Routine</h1>
                <p>Update class schedule entry</p>
            </div>
            <div class="user-info">
                <span>Welcome, Admin</span>
            </div>
        </div>

        <div class="form-container">
            <form method="POST" action="{{ route('admin.routine.update', $routine) }}" class="routine-form">
                @csrf
                @method('PUT')
                
                @if($errors->any())
                    <div class="alert alert-error">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-grid">
                    <div class="form-group">
                        <label for="class_id">Class <span class="required">*</span></label>
                        <select name="class_id" id="class_id" class="form-select" required onchange="loadSubjects()">
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ (old('class_id') ?? $routine->class_id) == $class->id ? 'selected' : '' }}>
                                    {{ $class->class_name }} .{{$class->academic_year}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="subject_id">Subject <span class="required">*</span></label>
                        <select name="subject_id" id="subject_id" class="form-select" required>
                            <option value="">Loading subjects...</option>
                        </select>
                        <div id="subject-loading" class="loading-indicator" style="display: none;">
                            Loading subjects...
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="day_of_week">Day of Week <span class="required">*</span></label>
                        <select name="day_of_week" id="day_of_week" class="form-select" required>
                            <option value="">Select Day</option>
                            @foreach($days as $day)
                                <option value="{{ $day }}" {{ (old('day_of_week') ?? $routine->day_of_week) == $day ? 'selected' : '' }}>
                                    {{ $day }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="start_time">Start Time <span class="required">*</span></label>
                        <input type="time" name="start_time" id="start_time" class="form-input" 
                               value="{{ old('start_time') ?? $routine->start_time->format('H:i') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="end_time">End Time <span class="required">*</span></label>
                        <input type="time" name="end_time" id="end_time" class="form-input" 
                               value="{{ old('end_time') ?? $routine->end_time->format('H:i') }}" required>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>
                        </svg>
                        Update Routine
                    </button>
                    <a href="{{ route('admin.routine.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>

<style>
.main-content {
    background: white !important;
    min-height: 100vh;
}

.routine-container {
    background: white;
    min-height: 100vh;
    padding: 2rem;
}

.routine-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 2rem;
    gap: 2rem;
}

.header-content h1 {
    color: #1a1d2e;
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.header-content p {
    color: #6b7280;
    font-size: 1rem;
}

.user-info span {
    color: #6b7280;
    font-size: 1rem;
}

.btn {
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    border: none;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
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
    background: white;
    color: #667eea;
    border: 1px solid #667eea;
}

.btn-outline:hover {
    background: #667eea;
    color: white;
}

.form-container {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    border: 1px solid #e5e7eb;
    padding: 2rem;
}

.routine-form {
    max-width: 800px;
}

.alert {
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1.5rem;
}

.alert-error {
    background: #fef2f2;
    color: #dc2626;
    border: 1px solid #fecaca;
}

.alert ul {
    margin: 0;
    padding-left: 1.5rem;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group label {
    font-weight: 500;
    color: #374151;
}

.required {
    color: #dc2626;
}

.form-select,
.form-input {
    padding: 0.75rem 1rem;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    background: white;
    transition: border-color 0.2s;
}

.form-select:focus,
.form-input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-start;
    padding-top: 1rem;
    border-top: 1px solid #e5e7eb;
}

@media (max-width: 768px) {
    .routine-container {
        padding: 1rem;
    }
    
    .routine-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .form-actions {
        flex-direction: column;
    }
}

.loading-indicator {
    font-size: 0.875rem;
    color: #6b7280;
    margin-top: 0.5rem;
    font-style: italic;
}

.form-select:disabled {
    background-color: #f9fafb;
    color: #6b7280;
    cursor: not-allowed;
}
</style>

<script>
async function loadSubjects() {
    const classSelect = document.getElementById('class_id');
    const subjectSelect = document.getElementById('subject_id');
    const loadingIndicator = document.getElementById('subject-loading');
    
    const classId = classSelect.value;
    const currentSubjectId = {{ old('subject_id') ?? $routine->subject_id ?? 'null' }};
    
    // Reset subject dropdown
    subjectSelect.innerHTML = '<option value="">Select Class First</option>';
    subjectSelect.disabled = true;
    
    if (!classId) {
        return;
    }
    
    // Show loading indicator
    loadingIndicator.style.display = 'block';
    
    try {
        const url = "{{ route('admin.routine.subjects', 'PLACEHOLDER') }}".replace('PLACEHOLDER', classId);
        const response = await fetch(url);
        const data = await response.json();
        
        // Clear and populate subject dropdown
        subjectSelect.innerHTML = '<option value="">Select Subject</option>';
        
        if (data.subjects && data.subjects.length > 0) {
            data.subjects.forEach(subject => {
                const option = document.createElement('option');
                option.value = subject.id;
                option.textContent = subject.name;
                
                // Select the current subject if it matches
                if (subject.id == currentSubjectId) {
                    option.selected = true;
                }
                
                subjectSelect.appendChild(option);
            });
            subjectSelect.disabled = false;
        } else {
            subjectSelect.innerHTML = '<option value="">No subjects assigned to this class</option>';
        }
    } catch (error) {
        console.error('Error loading subjects:', error);
        subjectSelect.innerHTML = '<option value="">Error loading subjects</option>';
    } finally {
        // Hide loading indicator
        loadingIndicator.style.display = 'none';
    }
}

// Load subjects on page load
document.addEventListener('DOMContentLoaded', function() {
    const classSelect = document.getElementById('class_id');
    if (classSelect.value) {
        loadSubjects();
    }
});
</script>
@endsection