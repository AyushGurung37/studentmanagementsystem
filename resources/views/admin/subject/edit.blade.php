@extends('admin.layouts.main')
@section('container')

<main class="main-content">
    <header class="content-header">
        <h1>Edit Subject</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        <div class="form-card">
            <h2>Edit Subject Details</h2>
            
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
            
            <form method="POST" action="{{ route('admin.subjects.update', $subject->id) }}" class="admission-form">
                @csrf
                @method('PUT')
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="subject_code">Subject Code *</label>
                        <input 
                            type="text" 
                            id="subject_code" 
                            name="subject_code" 
                            value="{{ old('subject_code', $subject->subject_code) }}" 
                            placeholder="e.g., CS101"
                            maxlength="255"
                            required>
                        <small class="form-hint">Unique identifier for the subject</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="name">Subject Name *</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name', $subject->name) }}" 
                            placeholder="e.g., Computer Science"
                            maxlength="255"
                            required>
                    </div>
                    
                    <div class="form-group">
                        <label for="credit_hours">Credit Hours *</label>
                        <input 
                            type="number" 
                            id="credit_hours" 
                            name="credit_hours" 
                            value="{{ old('credit_hours', $subject->credit_hours) }}" 
                            placeholder="e.g., 3"
                            min="1"
                            max="10"
                            required>
                        <small class="form-hint">Number of credit hours (1-10)</small>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Subject</button>
                    <a href="{{ route('admin.subjects') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>

@endsection
<style>
.form-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-start;
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid #e5e7eb;
    width: 100%;
}

.form-card {
    width: 100%;
}

.admission-form {
    width: 100%;
}

.btn {
    padding: 12px 30px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    text-align: center;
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

@media (max-width: 768px) {
    .form-actions {
        flex-direction: column;
        gap: 12px;
    }
}
</style>