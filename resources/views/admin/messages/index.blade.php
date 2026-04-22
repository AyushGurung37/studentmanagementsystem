@extends('admin.layouts.main')
@section('container')

<main class="main-content">
    <header class="content-header">
        <h1>Messages</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        <!-- Message Form -->
        <div class="form-card">
            <h2>Send New Message</h2>
            
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif
            
            @if($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            
            <form method="POST" action="{{ route('admin.messages.store') }}" class="admission-form">
                @csrf
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="title">Title *</label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            value="{{ old('title') }}" 
                            placeholder="Enter message title"
                            maxlength="255"
                            required>
                    </div>
                    
                    <div class="form-group">
                        <label for="class_id">Class *</label>
                        <select 
                            id="class_id" 
                            name="class_id" 
                            required>
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                    {{ $class->class_name }} - {{ $class->academic_year }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group full-width">
                        <label for="message">Message *</label>
                        <textarea 
                            id="message" 
                            name="message" 
                            rows="4"
                            placeholder="Write your message here..."
                            required>{{ old('message') }}</textarea>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Send Message</button>
                    <button type="reset" class="btn btn-secondary">Cancel</button>
                </div>
            </form>
        </div>

        <!-- Messages Table -->
        <div class="subjects-container" style="margin-top: 2rem;">
            <div class="subjects-header">
                <h2>All Messages</h2>
            </div>

            <div class="table-wrapper">
                <table class="subjects-table">
                    <thead>
                        <tr>
                            <th class="sortable">
                                <div class="header-content">
                                    <span>ID</span>
                                </div>
                            </th>
                            <th class="sortable">
                                <div class="header-content">
                                    <span>Content</span>
                                </div>
                            </th>
                            <th class="sortable">
                                <div class="header-content">
                                    <span>Class</span>
                                </div>
                            </th>
                            <th class="sortable">
                                <div class="header-content">
                                    <span>Sent At</span>
                                </div>
                            </th>
                            <th class="action-col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $message)
                        <tr>
                            <td class="id-col">#{{ str_pad($message->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div style="max-width: 400px;">
                                    <strong>{{ Str::limit($message->title, 15, '...') }}</strong><br>
                                    <span style="color: #6b7280; font-size: 0.9rem;">{{ Str::limit($message->message, 20, '...') }}</span>
                                </div>
                            </td>
                            <td>{{ $message->schoolClass ? $message->schoolClass->class_name : 'N/A' }}</td>
                            <td>{{ $message->created_at->format('M d, Y H:i') }}</td>
                            <td class="action-col">
                                <div class="action-menu">
                                    <button class="action-btn" onclick="toggleActionMenu(event)">⋯</button>
                                    <div class="action-dropdown">
                                        <a href="{{ route('admin.messages.show', $message) }}" class="action-item">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline-block; vertical-align: middle; margin-right: 8px;">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                            View
                                        </a>
                                        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" style="margin: 0;" id="delete-form-{{ $message->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="action-item delete" onclick="showDeleteModal({{ $message->id }}, '{{ $message->title }}')" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; font-family: inherit; font-size: inherit;">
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
                            <td colspan="5" class="empty-state">
                                <div class="empty-content">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#d1d5db" stroke-width="1">
                                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                        <polyline points="22,6 12,13 2,6"></polyline>
                                    </svg>
                                    <p>No messages found</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($messages->hasPages())
            <div class="pagination-wrapper">
                <div class="pagination-info">
                    Showing {{ $messages->firstItem() }} to {{ $messages->lastItem() }} of {{ $messages->total() }} entries
                </div>
                <div class="pagination-controls">
                    @if ($messages->onFirstPage())
                        <span class="page-btn disabled">Previous</span>
                    @else
                        <a href="{{ $messages->previousPageUrl() }}" class="page-btn">Previous</a>
                    @endif

                    @foreach ($messages->getUrlRange(1, $messages->lastPage()) as $page => $url)
                        @if ($page == $messages->currentPage())
                            <span class="page-btn active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($messages->hasMorePages())
                        <a href="{{ $messages->nextPageUrl() }}" class="page-btn">Next</a>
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
            <p>Are you sure you want to delete this message?</p>
            <div class="message-info">
                <strong>Title:</strong> <span id="modal-message-title"></span>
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
            <button type="button" class="btn btn-danger" onclick="confirmDelete()">Delete Message</button>
        </div>
    </div>
</div>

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

function showDeleteModal(messageId, messageTitle) {
    currentDeleteId = messageId;
    document.getElementById('modal-message-title').textContent = messageTitle;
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

.message-info {
    background-color: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    margin: 15px 0;
    border-left: 4px solid #007bff;
}

.message-info strong {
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