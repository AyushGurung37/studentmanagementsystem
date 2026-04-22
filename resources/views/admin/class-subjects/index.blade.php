@extends('admin.layouts.main')
@section('container')

<main class="main-content">
    <header class="content-header">
        <h1>Class Subjects Management</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        <div class="class-subjects-container">
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
            @endif

            <!-- Assign Subjects to Class Section -->
            <div class="assign-section">
                <div class="section-header">
                    <h2>Assign Subjects to Class</h2>
                    <p>Select a class and assign subjects to it</p>
                </div>

                <form method="POST" action="{{ route('admin.class-subjects.assign') }}" class="assign-form">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="class_id">Select Class</label>
                            <select name="class_id" id="class_id" class="form-select" required onchange="loadClassSubjects()">
                                <option value="">Choose a class...</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->class_name }} - {{ $class->academic_year }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Available Subjects</label>
                        <div class="subjects-grid">
                            @foreach($subjects as $subject)
                            <div class="subject-card">
                                <input type="checkbox" name="subject_ids[]" value="{{ $subject->id }}" id="subject_{{ $subject->id }}" class="subject-checkbox">
                                <label for="subject_{{ $subject->id }}" class="subject-label">
                                    <div class="subject-info">
                                        <div class="subject-name">{{ $subject->name }}</div>
                                        <div class="subject-code">{{ $subject->subject_code }}</div>
                                        <div class="subject-credits">{{ $subject->credit_hours }} Credits</div>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Assign Subjects</button>
                        <button type="button" class="btn btn-outline" onclick="clearSelection()">Clear Selection</button>
                    </div>
                </form>
            </div>

            <!-- Current Assignments Section -->
            <div class="assignments-section">
                <div class="section-header">
                    <h2>Current Class-Subject Assignments</h2>
                    <p>Overview of all class-subject relationships</p>
                </div>

                <div class="assignments-grid">
                    @foreach($classes as $class)
                    <div class="class-card">
                        <div class="class-header">
                            <h3>{{ $class->class_name }}</h3>
                            <span class="academic-year">{{ $class->academic_year }}</span>
                        </div>
                        
                        <div class="subjects-list">
                            @if($class->subjects->count() > 0)
                                @foreach($class->subjects as $subject)
                                <div class="subject-item">
                                    <div class="subject-details">
                                        <span class="subject-name">{{ $subject->name }}</span>
                                        <span class="subject-code">{{ $subject->subject_code }}</span>
                                    </div>
                                    <form method="POST" action="{{ route('admin.class-subjects.remove') }}" class="remove-form" id="remove-form-{{ $class->id }}-{{ $subject->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="class_id" value="{{ $class->id }}">
                                        <input type="hidden" name="subject_id" value="{{ $subject->id }}">
                                        <button type="button" class="btn-remove" onclick="showDeleteModal('{{ $class->id }}', '{{ $subject->id }}', '{{ $subject->name }}', '{{ $subject->subject_code }}', '{{ $class->class_name }}')">×</button>
                                    </form>
                                </div>
                                @endforeach
                            @else
                                <div class="no-subjects">
                                    <p>No subjects assigned to this class</p>
                                </div>
                            @endif
                        </div>
                        
                        <div class="class-stats">
                            <span class="subjects-count">{{ $class->subjects->count() }} subjects assigned</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <div class="header-title">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: #dc3545; margin-right: 8px;">
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                    <path d="M12 9v4"/>
                    <path d="m12 17 .01 0"/>
                </svg>
                <h3>Confirm Remove</h3>
            </div>
            <span class="close" onclick="closeDeleteModal()">&times;</span>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to remove this subject from the class?</p>
            <div class="subject-info">
                <strong>Subject Name:</strong> <span id="modal-subject-name"></span><br>
                <strong>Subject Code:</strong> <span id="modal-subject-code"></span><br>
                <strong>Class:</strong> <span id="modal-class-name"></span>
            </div>
            <p class="warning-text">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline-block; vertical-align: middle; margin-right: 8px; color: #dc3545;">
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                    <path d="M12 9v4"/>
                    <path d="m12 17 .01 0"/>
                </svg>
                This action cannot be undone!
            </p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Cancel</button>
            <button type="button" class="btn btn-danger" onclick="confirmDelete()">Remove Subject</button>
        </div>
    </div>
</div>

<style>
.class-subjects-container {
    max-width: 100%;
    padding: 0 20px;
}

.assign-section, .assignments-section {
    background: white;
    border-radius: 12px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
}

.section-header {
    margin-bottom: 30px;
    border-bottom: 1px solid #e5e7eb;
    padding-bottom: 20px;
}

.section-header h2 {
    margin: 0 0 8px 0;
    color: #1f2937;
    font-size: 24px;
    font-weight: 700;
}

.section-header p {
    margin: 0;
    color: #6b7280;
    font-size: 14px;
}

.assign-form {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
    font-size: 14px;
}

.form-select {
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 14px;
    background: white;
    transition: all 0.2s ease;
}

.form-select:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.subjects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 15px;
    margin-top: 10px;
}

.subject-card {
    position: relative;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    transition: all 0.2s ease;
    overflow: hidden;
}

.subject-card:hover {
    border-color: #3b82f6;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.subject-checkbox {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.subject-checkbox:checked + .subject-label {
    background: #3b82f6;
    color: #000000;
    border-color: #3b82f6;
}

.subject-label {
    display: block;
    padding: 20px;
    cursor: pointer;
    transition: all 0.2s ease;
    background: white;
    border-radius: 10px;
}

.subject-info {
    text-align: center;
}

.subject-name {
    font-weight: 600;
    font-size: 16px;
    color: inherit;
    margin-bottom: 5px;
    display: block;
}

.subject-code {
    font-size: 12px;
    color: #6b7280;
    font-weight: 500;
    margin-bottom: 8px;
    display: block;
}

.subject-checkbox:checked + .subject-label .subject-code {
    color: #374151;
}

.subject-credits {
    font-size: 11px;
    color: #9ca3af;
    font-weight: 500;
}

.subject-checkbox:checked + .subject-label .subject-credits {
    color: #4b5563;
}

.form-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-start;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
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
    font-size: 14px;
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
}

.assignments-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 20px;
}

.class-card {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.2s ease;
}

.class-card:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}

.class-header {
    background: #f8fafc;
    padding: 20px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.class-header h3 {
    margin: 0;
    color: #1f2937;
    font-size: 18px;
    font-weight: 600;
}

.academic-year {
    background: #3b82f6;
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
}

.subjects-list {
    padding: 20px;
    min-height: 120px;
}

.subject-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #f3f4f6;
}

.subject-item:last-child {
    border-bottom: none;
}

.subject-details {
    flex: 1;
}

.subject-item .subject-name {
    font-weight: 500;
    color: #1f2937;
    display: block;
    margin-bottom: 2px;
}

.subject-item .subject-code {
    font-size: 12px;
    color: #6b7280;
}

.remove-form {
    margin: 0;
}

.btn-remove {
    background: #ef4444;
    color: white;
    border: none;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 16px;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.btn-remove:hover {
    background: #dc2626;
    transform: scale(1.1);
}

.no-subjects {
    text-align: center;
    color: #6b7280;
    font-style: italic;
    padding: 40px 20px;
}

.class-stats {
    background: #f8fafc;
    padding: 15px 20px;
    border-top: 1px solid #e5e7eb;
    text-align: center;
}

.subjects-count {
    color: #6b7280;
    font-size: 13px;
    font-weight: 500;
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

.alert-error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}

@media (max-width: 768px) {
    .subjects-grid {
        grid-template-columns: 1fr;
    }
    
    .assignments-grid {
        grid-template-columns: 1fr;
    }
    
    .form-actions {
        justify-content: stretch;
    }
    
    .btn {
        flex: 1;
        text-align: center;
    }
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
    border-radius: 8px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    animation: slideIn 0.3s ease-in-out;
}

.modal-header {
    padding: 20px 25px;
    border-bottom: 1px solid #dee2e6;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #f8f9fa;
    border-radius: 8px 8px 0 0;
}

.header-title {
    display: flex;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    color: #dc3545;
    font-size: 18px;
}

.close {
    color: #aaa;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    line-height: 1;
}

.close:hover {
    color: #000;
}

.modal-body {
    padding: 25px;
}

.modal-body p {
    margin: 0 0 15px 0;
    font-size: 16px;
    color: #333;
}

.subject-info {
    background-color: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    margin: 15px 0;
    border-left: 4px solid #007bff;
    text-align: left;
}

.subject-info strong {
    color: #495057;
}

.warning-text {
    color: #dc3545;
    font-weight: bold;
    margin-top: 15px !important;
}

.modal-footer {
    padding: 20px 25px;
    border-top: 1px solid #dee2e6;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    background-color: #f8f9fa;
    border-radius: 0 0 8px 8px;
}

.btn-danger {
    background-color: #dc3545;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-danger:hover {
    background-color: #c82333;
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
</style>

<script>
function loadClassSubjects() {
    const classId = document.getElementById('class_id').value;
    const checkboxes = document.querySelectorAll('.subject-checkbox');
    
    // Clear all checkboxes first
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
    
    if (classId) {
        fetch(`/admin/class-subjects/get/${classId}`)
            .then(response => response.json())
            .then(subjects => {
                subjects.forEach(subject => {
                    const checkbox = document.getElementById(`subject_${subject.id}`);
                    if (checkbox) {
                        checkbox.checked = true;
                    }
                });
            })
            .catch(error => {
                console.error('Error loading class subjects:', error);
            });
    }
}

function clearSelection() {
    const checkboxes = document.querySelectorAll('.subject-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
    document.getElementById('class_id').value = '';
}

// Delete Modal Functions
let currentDeleteClassId = null;
let currentDeleteSubjectId = null;

function showDeleteModal(classId, subjectId, subjectName, subjectCode, className) {
    currentDeleteClassId = classId;
    currentDeleteSubjectId = subjectId;
    document.getElementById('modal-subject-name').textContent = subjectName;
    document.getElementById('modal-subject-code').textContent = subjectCode;
    document.getElementById('modal-class-name').textContent = className;
    document.getElementById('deleteModal').style.display = 'block';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
    currentDeleteClassId = null;
    currentDeleteSubjectId = null;
}

function confirmDelete() {
    if (currentDeleteClassId && currentDeleteSubjectId) {
        document.getElementById(`remove-form-${currentDeleteClassId}-${currentDeleteSubjectId}`).submit();
    }
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('deleteModal');
    if (event.target === modal) {
        closeDeleteModal();
    }
}

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeDeleteModal();
    }
});
</script>

@endsection