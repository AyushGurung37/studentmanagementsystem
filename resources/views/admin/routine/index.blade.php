@extends('admin.layouts.main')

@section('container')
<main class="main-content">
    <div class="routine-container">
        <div class="routine-header">
            <div class="header-content">
                <h1>View Routines</h1>
                <p>Manage and view class schedules and timetables</p>
            </div>
            <div class="user-info">
                <span>Welcome, Admin</span>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Filter Section -->
        <div class="filter-section">
            <form method="GET" action="{{ route('admin.routine.index') }}" class="filter-form">
                <div class="filter-group">
                    <label for="class_id">Filter by Class:</label>
                    <select name="class_id" id="class_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All Classes</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->class_name }} - {{ $class->academic_year }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>

        @if($routines->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                </div>
                <h3>No Routines Found</h3>
                <p>Start by creating your first class routine.</p>
                <a href="{{ route('admin.routine.create') }}" class="btn btn-primary">Create Routine</a>
            </div>
        @else
            <!-- Routine List Display -->
            <div class="routine-list-container">
                <table class="routine-table">
                    <thead>
                        <tr>
                            <th>DAY</th>
                            <th>CLASS</th>
                            <th>SUBJECT</th>
                            <th>TIME</th>
                            <th>CREATED</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($routines as $routine)
                            <tr>
                                <td class="day-cell">
                                    <span class="day-badge">{{ $routine->day_of_week }}</span>
                                </td>
                                <td class="class-cell">
                                    <div class="class-info">
                                        <div class="class-name">{{ $routine->schoolClass->class_name }}</div>
                                        <div class="academic-year">{{ $routine->schoolClass->academic_year }}</div>
                                    </div>
                                </td>
                                <td class="subject-cell">
                                    <span class="subject-badge">{{ $routine->subject->name }}</span>
                                </td>
                                <td class="time-cell">
                                    <span class="time-badge">{{ $routine->start_time->format('h:i A') }} - {{ $routine->end_time->format('h:i A') }}</span>
                                </td>
                                <td class="date-cell">
                                    <span class="date-text">{{ $routine->created_at->format('d/m/Y') }}</span>
                                </td>
                                <td class="actions-cell">
                                    <div class="action-menu">
                                        <button class="action-btn" onclick="toggleActionMenu(event)">⋯</button>
                                        <div class="action-dropdown">
                                            <a href="{{ route('admin.routine.edit', $routine) }}" class="action-item">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline-block; vertical-align: middle; margin-right: 8px;">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                                </svg>
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.routine.destroy', $routine) }}" style="margin: 0;" id="delete-form-{{ $routine->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="action-item delete" onclick="showDeleteModal({{ $routine->id }}, '{{ $routine->schoolClass->class_name }}', '{{ $routine->subject->name }}', '{{ $routine->day_of_week }}', '{{ $routine->start_time->format('h:i A') }} - {{ $routine->end_time->format('h:i A') }}')" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; font-family: inherit; font-size: inherit;">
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
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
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
            <p>Are you sure you want to delete this routine?</p>
            <div class="routine-info">
                <strong>Class:</strong> <span id="modal-routine-class"></span><br>
                <strong>Subject:</strong> <span id="modal-routine-subject"></span><br>
                <strong>Day:</strong> <span id="modal-routine-day"></span><br>
                <strong>Time:</strong> <span id="modal-routine-time"></span>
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
            <button type="button" class="btn btn-danger" onclick="confirmDelete()">Delete Routine</button>
        </div>
    </div>
</div>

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

.alert {
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1.5rem;
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

.filter-section {
    background: #f9fafb;
    padding: 1.5rem;
    border-radius: 12px;
    margin-bottom: 2rem;
    border: 1px solid #e5e7eb;
}

.filter-form {
    display: flex;
    gap: 1rem;
    align-items: end;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.filter-group label {
    font-weight: 500;
    color: #374151;
}

.form-select {
    padding: 0.5rem 1rem;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    background: white;
    min-width: 200px;
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: #6b7280;
}

.empty-icon {
    margin-bottom: 1rem;
    opacity: 0.5;
}

.empty-state h3 {
    color: #374151;
    margin-bottom: 0.5rem;
}

.routine-list-container {
    background: white;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    overflow: visible;
}

.routine-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    position: relative;
}

.routine-table thead {
    background: #f8f9fa;
    border-bottom: 1px solid #e5e7eb;
}

.routine-table th {
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    color: #6b7280;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    border-bottom: 1px solid #e5e7eb;
}

.routine-table tbody tr {
    border-bottom: 1px solid #f1f3f4;
    transition: background-color 0.2s;
}

.routine-table tbody tr:hover {
    background: #f8f9fa;
}

.routine-table td {
    padding: 1rem;
    vertical-align: middle;
}

.day-cell {
    width: 120px;
}

.day-badge {
    background: #e8f4fd;
    color: #1e40af;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 500;
    display: inline-block;
}

.class-cell {
    width: 150px;
}

.class-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.class-name {
    font-weight: 600;
    color: #111827;
    font-size: 0.875rem;
}

.academic-year {
    color: #6b7280;
    font-size: 0.75rem;
}

.subject-cell {
    width: 120px;
}

.subject-badge {
    background: #e0f2fe;
    color: #0369a1;
    padding: 0.375rem 0.75rem;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
    display: inline-block;
}

.time-cell {
    width: 180px;
}

.time-badge {
    background: #dcfce7;
    color: #166534;
    padding: 0.375rem 0.75rem;
    border-radius: 6px;
    font-size: 0.875rem;
    font-weight: 500;
    display: inline-block;
}

.date-cell {
    width: 120px;
}

.date-text {
    color: #6b7280;
    font-size: 0.875rem;
}

.actions-cell {
    width: 100px;
    text-align: center;
}

.actions-cell {
    width: 80px;
    text-align: center;
    position: relative;
    z-index: 1;
}

.action-menu {
    position: relative;
    display: inline-block;
    z-index: 10;
}

.action-btn {
    background: none;
    border: none;
    font-size: 1.5rem;
    color: #9ca3af;
    cursor: pointer;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    transition: all 0.2s;
    position: relative;
    z-index: 10;
}

.action-btn:hover {
    background: #f3f4f6;
    color: #374151;
}

.action-dropdown {
    position: absolute;
    right: 0;
    top: calc(100% + 5px);
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    min-width: 150px;
    z-index: 9999;
    display: none;
    overflow: visible;
}

.action-dropdown.show {
    display: block;
}

.action-item {
    display: block;
    padding: 0.75rem 1rem;
    color: #374151;
    text-decoration: none;
    font-size: 0.875rem;
    transition: background 0.2s;
    border: none;
    width: 100%;
    text-align: left;
    box-sizing: border-box;
}

.action-item:hover {
    background: #f3f4f6;
}

.action-item.delete {
    color: #dc2626;
}

.action-item.delete:hover {
    background: #fee2e2;
}

@media (max-width: 768px) {
    .routine-container {
        padding: 1rem;
    }
    
    .routine-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-form {
        flex-direction: column;
    }
    
    .routine-table {
        font-size: 0.75rem;
    }
    
    .routine-table th,
    .routine-table td {
        padding: 0.75rem 0.5rem;
    }
    
    .routine-table th {
        font-size: 0.625rem;
    }
    
    .day-badge,
    .subject-badge,
    .time-badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 0.5rem;
    }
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

.routine-info {
    background-color: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    margin: 15px 0;
    border-left: 4px solid #007bff;
}

.routine-info strong {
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

<script>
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

function showDeleteModal(routineId, className, subjectName, dayOfWeek, timeSlot) {
    currentDeleteId = routineId;
    document.getElementById('modal-routine-class').textContent = className;
    document.getElementById('modal-routine-subject').textContent = subjectName;
    document.getElementById('modal-routine-day').textContent = dayOfWeek;
    document.getElementById('modal-routine-time').textContent = timeSlot;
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