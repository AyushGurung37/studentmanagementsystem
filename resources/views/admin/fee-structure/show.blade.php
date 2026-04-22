@extends('admin.layouts.main')
@section('container')

<main class="main-content">
    <header class="content-header">
        <h1>Fee Structure Details</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        <div class="details-container">
            <div class="details-header">
                <h2>Fee Structure Information</h2>
                <div class="header-actions">
                    <a href="{{ route('admin.fee-structure.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
            </div>

            <div class="details-grid">
                <div class="detail-item">
                    <label class="detail-label">ID:</label>
                    <span class="detail-value">{{ $feeStructure->id }}</span>
                </div>

                <div class="detail-item">
                    <label class="detail-label">Class:</label>
                    <span class="detail-value">{{ $feeStructure->schoolClass->class_name }}</span>
                </div>

                <div class="detail-item">
                    <label class="detail-label">Academic Year:</label>
                    <span class="detail-value">{{ $feeStructure->academic_year }}</span>
                </div>

                <div class="detail-item">
                    <label class="detail-label">Fee Amount:</label>
                    <span class="detail-value amount">Rs {{ number_format($feeStructure->amount, 2) }}</span>
                </div>

                <div class="detail-item">
                    <label class="detail-label">Created Date:</label>
                    <span class="detail-value">{{ $feeStructure->created_at->format('F j, Y \a\t g:i A') }}</span>
                </div>

                <div class="detail-item">
                    <label class="detail-label">Last Updated:</label>
                    <span class="detail-value">{{ $feeStructure->updated_at->format('F j, Y \a\t g:i A') }}</span>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="additional-info">
                <h3>Additional Information</h3>
                <div class="info-grid">
                    <div class="info-card">
                        <h4>Class Details</h4>
                        <p><strong>Class Name:</strong> {{ $feeStructure->schoolClass->class_name }}</p>
                        <p><strong>Academic Year:</strong> {{ $feeStructure->schoolClass->academic_year }}</p>
                        @if($feeStructure->schoolClass->description)
                            <p><strong>Description:</strong> {{ $feeStructure->schoolClass->description }}</p>
                        @endif
                    </div>

                    <div class="info-card">
                        <h4>Fee Information</h4>
                        <p><strong>Amount:</strong> Rs {{ number_format($feeStructure->amount, 2) }}</p>
                        <p><strong>Per:</strong> Academic Year</p>
                        <p><strong>Status:</strong> <span class="status-active">Active</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
.main-content {
    padding: 2rem;
    background: #f8fafc;
    min-height: 100vh;
}

.content-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.content-header h1 {
    font-size: 2rem;
    font-weight: 700;
    color: #1f2937;
    margin: 0;
}

.user-info span {
    color: #6b7280;
    font-size: 1rem;
}

.content-section {
    background: white;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.details-container {
    max-width: 800px;
    margin: 0 auto;
}

.details-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #e5e7eb;
}

.details-header h2 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1f2937;
    margin: 0;
}

.header-actions {
    display: flex;
    gap: 1rem;
}

.details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-bottom: 3rem;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.detail-label {
    font-weight: 600;
    color: #374151;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.detail-value {
    font-size: 1rem;
    color: #1f2937;
}

.detail-value.amount {
    font-size: 1.25rem;
    font-weight: 600;
    color: #059669;
}

.additional-info {
    margin-bottom: 3rem;
}

.additional-info h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 1rem;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.info-card {
    background: #f9fafb;
    padding: 1.5rem;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
}

.info-card h4 {
    font-size: 1rem;
    font-weight: 600;
    color: #1f2937;
    margin: 0 0 1rem 0;
}

.info-card p {
    margin: 0.5rem 0;
    color: #6b7280;
}

.status-active {
    color: #059669;
    font-weight: 600;
}

.btn {
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 6px;
    font-weight: 500;
    text-decoration: none;
    display: inline-block;
    cursor: pointer;
    transition: all 0.2s;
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

.btn-danger {
    background: #ef4444;
    color: white;
}

.btn-danger:hover {
    background: #dc2626;
}

@media (max-width: 768px) {
    .main-content {
        padding: 1rem;
    }
    
    .details-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .header-actions {
        width: 100%;
        justify-content: flex-start;
    }
    
    .details-grid {
        grid-template-columns: 1fr;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
}
</style>

@endsection