@extends('admin.layouts.main')
@section('container')

<main class="main-content">
    <header class="content-header">
        <h1>Edit Grade</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        <div class="form-container">
            <form action="{{ route('admin.grades.update', $grade) }}" method="POST" class="grade-form">
                @csrf
                @method('PUT')
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="student_id">Student *</label>
                        <select name="student_id" id="student_id" class="form-control" required disabled>
                            <option value="">Loading students...</option>
                        </select>
                        <div id="student-loading" class="loading-indicator" style="display: none;">
                            Loading students...
                        </div>
                        @error('student_id')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="class_id">Class *</label>
                        <select name="class_id" id="class_id" class="form-control" required onchange="loadClassData()">
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ (old('class_id', $grade->class_id) == $class->id) ? 'selected' : '' }}>
                                    {{ $class->class_name }} - {{ $class->academic_year }}
                                </option>
                            @endforeach
                        </select>
                        @error('class_id')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="subject_id">Subject *</label>
                        <select name="subject_id" id="subject_id" class="form-control" required disabled>
                            <option value="">Loading subjects...</option>
                        </select>
                        <div id="subject-loading" class="loading-indicator" style="display: none;">
                            Loading subjects...
                        </div>
                        @error('subject_id')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="exam_id">Exam *</label>
                        <select name="exam_id" id="exam_id" class="form-control" required disabled>
                            <option value="">Loading exams...</option>
                        </select>
                        <div id="exam-loading" class="loading-indicator" style="display: none;">
                            Loading exams...
                        </div>
                        @error('exam_id')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="marks_obtained">Marks Obtained *</label>
                        <input type="number" name="marks_obtained" id="marks_obtained" class="form-control" 
                               value="{{ old('marks_obtained', $grade->marks_obtained) }}" step="0.01" min="0" required>
                        @error('marks_obtained')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="total_marks">Total Marks *</label>
                        <input type="number" name="total_marks" id="total_marks" class="form-control" 
                               value="{{ old('total_marks', $grade->total_marks) }}" step="0.01" min="1" required>
                        @error('total_marks')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="remarks">Remarks</label>
                    <textarea name="remarks" id="remarks" class="form-control" rows="3" 
                              placeholder="Optional remarks about the grade">{{ old('remarks', $grade->remarks) }}</textarea>
                    @error('remarks')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                @if($errors->has('error'))
                    <div class="alert alert-error">
                        {{ $errors->first('error') }}
                    </div>
                @endif

                <div class="form-actions">
                    <a href="{{ route('admin.grades.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Grade</button>
                </div>
            </form>
        </div>
    </div>
</main>

<style>
@import url('{{ asset('css/dashboard.css') }}');

.form-container {
    background: white;
    border-radius: 8px;
    padding: 30px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    max-width: 800px;
    margin: 0 auto;
}

.grade-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-group label {
    font-weight: 600;
    color: #374151;
    font-size: 14px;
}

.form-control {
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.form-control:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.error-text {
    color: #dc2626;
    font-size: 12px;
    margin-top: 4px;
}

.alert {
    padding: 12px 16px;
    border-radius: 6px;
    margin-bottom: 20px;
}

.alert-error {
    background: #fee2e2;
    color: #dc2626;
    border: 1px solid #fecaca;
}

.form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
}

.btn {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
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
<parameter name="newStr">.btn-secondary {
    background: #f3f4f6;
    color: #374151;
    border: 1px solid #d1d5db;
}

.btn-secondary:hover {
    background: #e5e7eb;
    border-color: #9ca3af;
    transform: translateY(-2px);
}

.loading-indicator {
    font-size: 0.875rem;
    color: #6b7280;
    margin-top: 0.5rem;
    font-style: italic;
}

.form-control:disabled {
    background-color: #f9fafb;
    color: #6b7280;
    cursor: not-allowed;
}
</style>

<script>
async function loadClassData() {
    const classSelect = document.getElementById('class_id');
    const classId = classSelect.value;
    
    // Reset all dependent dropdowns
    resetDropdowns();
    
    if (!classId) {
        return;
    }
    
    // Load all data in parallel
    await Promise.all([
        loadStudents(classId),
        loadSubjects(classId),
        loadExams(classId)
    ]);
}

function resetDropdowns() {
    const studentSelect = document.getElementById('student_id');
    const subjectSelect = document.getElementById('subject_id');
    const examSelect = document.getElementById('exam_id');
    
    studentSelect.innerHTML = '<option value="">Select Class First</option>';
    studentSelect.disabled = true;
    
    subjectSelect.innerHTML = '<option value="">Select Class First</option>';
    subjectSelect.disabled = true;
    
    examSelect.innerHTML = '<option value="">Select Class First</option>';
    examSelect.disabled = true;
}

async function loadStudents(classId) {
    const studentSelect = document.getElementById('student_id');
    const loadingIndicator = document.getElementById('student-loading');
    const currentStudentId = {{ old('student_id') ?? $grade->student_id ?? 'null' }};
    
    loadingIndicator.style.display = 'block';
    
    try {
        const response = await fetch(`/admin/grades/students/${classId}`);
        const data = await response.json();
        
        studentSelect.innerHTML = '<option value="">Select Student</option>';
        
        if (data.students && data.students.length > 0) {
            data.students.forEach(student => {
                const option = document.createElement('option');
                option.value = student.id;
                option.textContent = student.name + (student.student_id ? ` (${student.student_id})` : '');
                
                // Select the current student if it matches
                if (student.id == currentStudentId) {
                    option.selected = true;
                }
                
                studentSelect.appendChild(option);
            });
            studentSelect.disabled = false;
        } else {
            studentSelect.innerHTML = '<option value="">No students found in this class</option>';
        }
    } catch (error) {
        console.error('Error loading students:', error);
        studentSelect.innerHTML = '<option value="">Error loading students</option>';
    } finally {
        loadingIndicator.style.display = 'none';
    }
}

async function loadSubjects(classId) {
    const subjectSelect = document.getElementById('subject_id');
    const loadingIndicator = document.getElementById('subject-loading');
    const currentSubjectId = {{ old('subject_id') ?? $grade->subject_id ?? 'null' }};
    
    loadingIndicator.style.display = 'block';
    
    try {
        const response = await fetch(`/admin/class-subjects/get/${classId}`);
        const subjects = await response.json();
        
        subjectSelect.innerHTML = '<option value="">Select Subject</option>';
        
        if (subjects && subjects.length > 0) {
            subjects.forEach(subject => {
                const option = document.createElement('option');
                option.value = subject.id;
                option.textContent = `${subject.name} (${subject.subject_code})`;
                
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
        loadingIndicator.style.display = 'none';
    }
}

async function loadExams(classId) {
    const examSelect = document.getElementById('exam_id');
    const loadingIndicator = document.getElementById('exam-loading');
    const currentExamName = '{{ old("exam_id") ?? ($grade->exam->name ?? "") }}';
    
    loadingIndicator.style.display = 'block';
    
    try {
        const response = await fetch(`/admin/grades/exams/${classId}`);
        const data = await response.json();
        
        examSelect.innerHTML = '<option value="">Select Exam</option>';
        
        if (data.exams && data.exams.length > 0) {
            data.exams.forEach(exam => {
                const option = document.createElement('option');
                option.value = exam.name;
                option.textContent = exam.display_name;
                
                // Select the current exam if it matches
                if (exam.name === currentExamName) {
                    option.selected = true;
                }
                
                examSelect.appendChild(option);
            });
            examSelect.disabled = false;
        } else {
            examSelect.innerHTML = '<option value="">No exams found for this class</option>';
        }
    } catch (error) {
        console.error('Error loading exams:', error);
        examSelect.innerHTML = '<option value="">Error loading exams</option>';
    } finally {
        loadingIndicator.style.display = 'none';
    }
}

// Load data on page load
document.addEventListener('DOMContentLoaded', function() {
    const classSelect = document.getElementById('class_id');
    if (classSelect.value) {
        loadClassData();
    }
});
</script>

@endsection