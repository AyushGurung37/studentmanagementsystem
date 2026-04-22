@extends('admin.layouts.main')
@section('container')

<main class="main-content">
    <header class="content-header">
        <h1>All Students</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        <div class="subjects-container">
            <div class="subjects-header">
                <h2>All Students</h2>
            </div>

            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            <!-- Search Form -->
            <form method="GET" action="{{ route('admin.students.all') }}" class="search-filters">
                <div class="filter-group">
                    <input 
                        type="text" 
                        name="student_id" 
                        placeholder="Search by Student ID ..." 
                        value="{{ request('student_id') }}"
                        class="filter-input">
                    
                    <select name="academic_year" class="filter-input">
                        <option value="">Filter by Academic Year ...</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year }}" {{ request('academic_year') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                    
                    <button type="submit" class="btn btn-search">SEARCH</button>
                </div>
                
                @if(request()->hasAny(['student_id', 'academic_year']))
                <div class="filter-actions">
                    <a href="{{ route('admin.students.all') }}" class="btn-clear">Clear Filters</a>
                </div>
                @endif
            </form>

            <!-- Students Table -->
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
                            <th class="sortable" onclick="sortTable('student_id')">
                                <div class="header-content">
                                    <span>Student ID</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'student_id' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'student_id' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable('first_name')">
                                <div class="header-content">
                                    <span>Name</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'first_name' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'first_name' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable('email')">
                                <div class="header-content">
                                    <span>Email</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'email' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'email' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable('contact_no')">
                                <div class="header-content">
                                    <span>Contact No</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'contact_no' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'contact_no' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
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
                            <th class="sortable" onclick="sortTable('academic_year')">
                                <div class="header-content">
                                    <span>Academic Year</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'academic_year' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'academic_year' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </th>
                            <th class="action-col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                        <tr>
                            <td class="id-col">#{{ str_pad($student->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $student->studentDetails->student_id ?? 'N/A' }}</td>
                            <td>{{ $student->first_name }}</td>
                            <td>{{ $student->email ?? 'N/A' }}</td>
                            <td>{{ $student->contact_no ?? 'N/A' }}</td>
                            <td>{{ $student->studentDetails->class->class_name ?? 'N/A' }}</td>
                            <td>{{ $student->studentDetails->class->academic_year ?? 'N/A' }}</td>
                            <td class="action-col">
                                <div class="action-menu">
                                    <button class="action-btn" onclick="toggleActionMenu(event)">⋯</button>
                                    <div class="action-dropdown">
                                        <a href="{{ route('admin.students.details', $student->id) }}" class="action-item">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline-block; vertical-align: middle; margin-right: 8px;">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                            View
                                        </a>
                                        <a href="{{ route('admin.students.edit', $student->id) }}" class="action-item">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline-block; vertical-align: middle; margin-right: 8px;">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.students.destroy', $student->id) }}" style="margin: 0;" id="delete-form-{{ $student->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="action-item delete" onclick="showDeleteModal({{ $student->id }}, '{{ $student->first_name }}', '{{ $student->studentDetails->student_id ?? 'N/A' }}')" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; font-family: inherit; font-size: inherit;">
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
                            <td colspan="8" class="empty-state">
                                <div class="empty-content">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#d1d5db" stroke-width="1">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    <p>No students found</p>
                                    <a href="{{ route('admin.students.admission') }}" class="btn btn-primary">Add Your First Student</a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($students->hasPages())
            <div class="pagination-wrapper">
                <div class="pagination-info">
                    Showing {{ $students->firstItem() }} to {{ $students->lastItem() }} of {{ $students->total() }} entries
                </div>
                <div class="pagination-controls">
                    @if ($students->onFirstPage())
                        <span class="page-btn disabled">Previous</span>
                    @else
                        <a href="{{ $students->previousPageUrl() }}" class="page-btn">Previous</a>
                    @endif

                    @foreach ($students->getUrlRange(1, $students->lastPage()) as $page => $url)
                        @if ($page == $students->currentPage())
                            <span class="page-btn active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($students->hasMorePages())
                        <a href="{{ $students->nextPageUrl() }}" class="page-btn">Next</a>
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
            <p>Are you sure you want to delete this student?</p>
            <div class="student-info">
                <strong>Student Name:</strong> <span id="modal-student-name"></span><br>
                <strong>Student ID:</strong> <span id="modal-student-id"></span>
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
            <button type="button" class="btn btn-danger" onclick="confirmDelete()">Delete Student</button>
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

function showDeleteModal(studentId, studentName, studentIdNumber) {
    currentDeleteId = studentId;
    document.getElementById('modal-student-name').textContent = studentName;
    document.getElementById('modal-student-id').textContent = studentIdNumber;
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

.student-info {
    background-color: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    margin: 15px 0;
    border-left: 4px solid #007bff;
}

.student-info strong {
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