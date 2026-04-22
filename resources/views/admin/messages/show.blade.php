@extends('admin.layouts.main')
@section('container')

<main class="main-content">
    <header class="content-header">
        <h1>View Message</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        <div class="detail-card">
            <div class="detail-header">
                <h2>Message Details</h2>
                <div class="header-actions">
                    <span class="badge">Message #{{ str_pad($message->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>

            <div class="detail-grid">
                <div class="detail-item">
                    <label>Message ID</label>
                    <p>#{{ str_pad($message->id, 4, '0', STR_PAD_LEFT) }}</p>
                </div>

                <div class="detail-item">
                    <label>Class</label>
                    <p>{{ $message->schoolClass ? $message->schoolClass->class_name . ' - ' . $message->schoolClass->academic_year : 'N/A' }}</p>
                </div>

                <div class="detail-item">
                    <label>Sent At</label>
                    <p>{{ $message->created_at->format('F d, Y \a\t H:i') }}</p>
                </div>

                <div class="detail-item full-width">
                    <label>Title</label>
                    <p>{{ $message->title }}</p>
                </div>

                <div class="detail-item full-width">
                    <label>Message</label>
                    <div class="message-content">
                        <p>{{ $message->message }}</p>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.messages.index') }}" class="btn btn-primary">Back to Messages</a>
            </div>
        </div>
    </div>
</main>





<style>
@import url('{{ asset('css/dashboard.css') }}');

.message-content {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
    border-left: 4px solid #667eea;
    margin-top: 0.5rem;
}

.message-content p {
    margin: 0;
    line-height: 1.6;
    color: #374151;
    white-space: pre-wrap;
    word-wrap: break-word;
}

.header-actions {
    display: flex;
    gap: 1rem;
    align-items: center;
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