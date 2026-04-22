@extends('admin.layouts.main')
@section('container')

<main class="main-content">
    <header class="content-header">
        <h1>All Grades</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        <div class="subjects-container">
            <div class="subjects-header">
                <h2>All Grades</h2>
            </div>

            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            @if($errors->has('error'))
            <div class="alert alert-error">
                {{ $errors->first('error') }}
            </div>
            @endif

            <!-- Search Form -->
            <form method="GET" action="{{ route('admin.grades.index') }}" class="search-filters">
                <div class="filter-group">
                    <input 
                        type="text" 
                        name="student_name" 
                        placeholder="Search by Student Name ..." 
                        value="{{ request('student_name') }}"
                        class="filter-input">
                    
                    <select name="class_id" class="filter-input">
                        <option value="">Filter by Class ...</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->class_name }} - {{ $class->academic_year }}
                            </option>
                        @endforeach
                    </select>
                    
                    <select name="subject_id" class="filter-input">
                        <option value="">Filter by Subject ...</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                    
                    <button type="submit" class="btn btn-search">SEARCH</button>
                </div>
                
                @if(request()->hasAny(['student_name', 'class_id', 'subject_id']))
                <div class="filter-actions">
                    <a href="{{ route('admin.grades.index') }}" class="btn-clear">Clear Filters</a>
                </div>
                @endif
            </form>
            <!-- Grades Table -->
            <div class="table-wrapper">
                <table class="subjects-table">
                    <thead>
                        <tr>
                            <th class="sortable" onclick="sortTable('id')">
                                <div class="header-content">
                                    <span>ID</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'id' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'id' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable('student_name')">
                                <div class="header-content">
                                    <span>Student</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'student_name' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'student_name' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable('class_name')">
                                <div class="header-content">
                                    <span>Class</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'class_name' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'class_name' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable('subject_name')">
                                <div class="header-content">
                                    <span>Subject</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'subject_name' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'subject_name' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable('exam_name')">
                                <div class="header-content">
                                    <span>Exam</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'exam_name' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'exam_name' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable('marks_obtained')">
                                <div class="header-content">
                                    <span>Marks</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'marks_obtained' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'marks_obtained' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable('grade')">
                                <div class="header-content">
                                    <span>Grade</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'grade' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'grade' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable('created_at')">
                                <div class="header-content">
                                    <span>Created Date</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'created_at' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'created_at' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </th>
                            <th class="action-col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($grades as $grade)
                        <tr>
                            <td class="id-col">#{{ str_pad($grade->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $grade->student->first_name }} {{ $grade->student->last_name }}</td>
                            <td>{{ $grade->schoolClass->class_name }}</td>
                            <td>{{ $grade->subject->name }}</td>
                            <td>{{ $grade->exam->name }}</td>
                            <td>{{ $grade->marks_obtained }}</td>
                            <td>
                                <span class="grade-badge grade-{{ strtolower(str_replace('+', 'plus', $grade->grade)) }}">
                                    {{ $grade->grade }}
                                </span>
                            </td>
                            <td>{{ $grade->created_at->format('M d, Y') }}</td>
                            <td class="action-col">
                                <div class="action-menu">
                                    <button class="action-btn" onclick="toggleActionMenu(event)">⋯</button>
                                    <div class="action-dropdown">
                                        <a href="{{ route('admin.grades.edit', $grade) }}" class="action-item">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline-block; vertical-align: middle; margin-right: 8px;">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.grades.destroy', $grade) }}" style="margin: 0;" id="delete-form-{{ $grade->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="action-item delete" onclick="showDeleteModal({{ $grade->id }}, '{{ $grade->student->first_name }} {{ $grade->student->last_name }}', '{{ $grade->subject->name }}', '{{ $grade->exam->name }}')" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; font-family: inherit; font-size: inherit;">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline-block; vertical-align: middle; margin-right: 8px;">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                </svg>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="empty-state">
                                <div class="empty-content">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#d1d5db" stroke-width="1">
                                        <path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                    </svg>
                                    <p>No grades found</p>
                                    <a href="{{ route('admin.grades.create') }}" class="btn btn-primary">Add Your First Grade</a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($grades->hasPages())
            <div class="pagination-wrapper">
                <div class="pagination-info">
                    Showing {{ $grades->firstItem() }} to {{ $grades->lastItem() }} of {{ $grades->total() }} entries
                </div>
                <div class="pagination-controls">
                    @if ($grades->onFirstPage())
                        <span class="page-btn disabled">Previous</span>
                    @else
                        <a href="{{ $grades->previousPageUrl() }}" class="page-btn">Previous</a>
                    @endif

                    @foreach ($grades->getUrlRange(1, $grades->lastPage()) as $page => $url)
                        @if ($page == $grades->currentPage())
                            <span class="page-btn active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($grades->hasMorePages())
                        <a href="{{ $grades->nextPageUrl() }}" class="page-btn">Next</a>
                    @else
                        <span class="page-btn disabled">Next</span>
                    @endif
                </div>
            </div>
            @endif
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
                <h3>Confirm Delete</h3>
            </div>
            <span class="close" onclick="closeDeleteModal()">&times;</span>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to delete this grade?</p>
            <div class="grade-info">
                <strong>Student:</strong> <span id="modal-student-name"></span><br>
                <strong>Subject:</strong> <span id="modal-subject-name"></span><br>
                <strong>Exam:</strong> <span id="modal-exam-name"></span>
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
            <button type="button" class="btn btn-danger" onclick="confirmDelete()">Delete Grade</button>
        </div>
    </div>
</div>

<script>
function sortTable(column) {
    const currentSort = '{{ request("sort") }}';
    const currentDirection = '{{ request("direction") }}';
    
    let newDirection = 'asc';
    
    // If clicking the same column, toggle direction
    if (currentSort === column) {
        newDirection = currentDirection === 'asc' ? 'desc' : 'asc';
    }
    
    // Build URL with current search parameters
    const url = new URL(window.location);
    url.searchParams.set('sort', column);
    url.searchParams.set('direction', newDirection);
    
    // Redirect to sorted URL
    window.location.href = url.toString();
}

// Toggle action menu
function toggleActionMenu(event) {
    event.stopPropagation();
    const dropdown = event.target.nextElementSibling;
    
    // Close all other dropdowns
    document.querySelectorAll('.action-dropdown').forEach(d => {
        if (d !== dropdown) d.classList.remove('show');
    });
    
    dropdown.classList.toggle('show');
}

// Close dropdowns when clicking outside
document.addEventListener('click', function() {
    document.querySelectorAll('.action-dropdown').forEach(d => {
        d.classList.remove('show');
    });
});

// Delete Modal Functions
let currentDeleteId = null;

function showDeleteModal(gradeId, studentName, subjectName, examName) {
    currentDeleteId = gradeId;
    document.getElementById('modal-student-name').textContent = studentName;
    document.getElementById('modal-subject-name').textContent = subjectName;
    document.getElementById('modal-exam-name').textContent = examName;
    document.getElementById('deleteModal').style.display = 'block';
    
    // Close any open action dropdowns
    document.querySelectorAll('.action-dropdown').forEach(d => {
        d.classList.remove('show');
    });
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
    currentDeleteId = null;
}

function confirmDelete() {
    if (currentDeleteId) {
        document.getElementById('delete-form-' + currentDeleteId).submit();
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
<style>
@import url('{{ asset('css/dashboard.css') }}');

.header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
}

.sort-arrows {
    display: flex;
    flex-direction: column;
    gap: 1px;
    margin-left: 8px;
}

.arrow-up, .arrow-down {
    width: 12px;
    height: 12px;
    color: #d1d5db;
    transition: color 0.2s ease;
}

.arrow-up.active, .arrow-down.active {
    color: #3b82f6;
}

.sortable:hover .arrow-up,
.sortable:hover .arrow-down {
    color: #9ca3af;
}

.sortable:hover .arrow-up.active,
.sortable:hover .arrow-down.active {
    color: #2563eb;
}

.sortable {
    cursor: pointer;
    transition: all 0.2s ease;
    user-select: none;
}

.sortable:hover {
    background-color: #f9fafb;
}

.grade-badge {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
    text-align: center;
    min-width: 40px;
}

.grade-aplus { background: #dcfce7; color: #166534; }
.grade-a { background: #dbeafe; color: #1e40af; }
.grade-bplus { background: #e0f2fe; color: #0369a1; }
.grade-b { background: #f0f9ff; color: #0284c7; }
.grade-cplus { background: #fef3c7; color: #d97706; }
.grade-c { background: #fef3c7; color: #ca8a04; }
.grade-d { background: #fed7aa; color: #ea580c; }
.grade-f { background: #fee2e2; color: #dc2626; }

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

.grade-info {
    background-color: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    margin: 15px 0;
    border-left: 4px solid #007bff;
}

.grade-info strong {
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

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s ease;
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

.btn-danger {
    background-color: #dc3545;
    color: white;
}

.btn-danger:hover {
    background-color: #c82333;
}

.alert {
    padding: 12px 16px;
    border-radius: 6px;
    margin-bottom: 20px;
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

.alert-error {
    background: #fee2e2;
    color: #dc2626;
    border: 1px solid #fecaca;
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

@endsection