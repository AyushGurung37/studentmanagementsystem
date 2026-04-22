@extends('admin.layouts.main')
@section('container')

<style>
#generated_password {
    font-family: 'Courier New', monospace;
    font-weight: bold;
    background-color: #f8f9fa;
    border: 1px solid #ddd;
    color: #333;
}
</style>

<main class="main-content">
    <header class="content-header">
        <h1>Student Admission Form</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        <div class="form-card">
            <h2>Add New Student</h2>
            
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
            
            <form method="POST" action="{{ route('admin.students.store') }}" class="admission-form">
                @csrf
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="first_name">First Name *</label>
                        <input 
                            type="text" 
                            id="first_name" 
                            name="first_name" 
                            value="{{ old('first_name') }}" 
                            placeholder="e.g., John"
                            maxlength="255"
                            required>
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Last Name *</label>
                        <input 
                            type="text" 
                            id="last_name" 
                            name="last_name" 
                            value="{{ old('last_name') }}" 
                            placeholder="e.g., Doe"
                            maxlength="255"
                            required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            placeholder="e.g., john.doe@example.com"
                            maxlength="255"
                            required>
                        <small class="form-hint">Required for sending login credentials</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_no">Contact Number *</label>
                        <input 
                            type="text" 
                            id="contact_no" 
                            name="contact_no" 
                            value="{{ old('contact_no') }}" 
                            placeholder="e.g., +1234567890"
                            maxlength="20"
                            required>
                    </div>
                    
                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        <small class="form-hint">Student's gender</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="dob">Date of Birth *</label>
                        <input 
                            type="date" 
                            id="dob" 
                            name="dob" 
                            value="{{ old('dob') }}" 
                            max="{{ date('Y-m-d', strtotime('-4 years')) }}"
                            required>
                        <small class="form-hint">Student must be at least 4 years old</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address *</label>
                        <textarea 
                            id="address" 
                            name="address" 
                            rows="3"
                            placeholder="Enter student's address"
                            required>{{ old('address') }}</textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="class_id">Class *</label>
                        <select id="class_id" name="class_id" required>
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->class_name }} ({{ $class->academic_year }})
                            </option>
                            @endforeach
                        </select>
                        <small class="form-hint">Select student's class</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="parent_name">Parent Name</label>
                        <input 
                            type="text" 
                            id="parent_name" 
                            name="parent_name" 
                            value="{{ old('parent_name') }}" 
                            placeholder="e.g., John Doe Sr."
                            maxlength="255">
                    </div>
                    
                    <div class="form-group">
                        <label for="parent_phone">Parent Phone</label>
                        <input 
                            type="text" 
                            id="parent_phone" 
                            name="parent_phone" 
                            value="{{ old('parent_phone') }}" 
                            placeholder="e.g., +1234567890"
                            maxlength="20">
                    </div>
                    
                    <div class="form-group">
                        <label for="admission_date">Admission Date</label>
                        <input 
                            type="date" 
                            id="admission_date" 
                            name="admission_date" 
                            value="{{ old('admission_date', date('Y-m-d')) }}">
                        <small class="form-hint">Leave blank to use today's date</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="generated_password">Generated Password</label>
                        <input 
                            type="text" 
                            id="generated_password" 
                            name="generated_password" 
                            readonly
                            placeholder="Password will be generated automatically">
                        <small class="form-hint">This password will be sent to the student's email address</small>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Add Student</button>
                    <a href="{{ route('admin.students.all') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</main>

@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Generate strong password function
    function generateStrongPassword(length = 12) {
        const uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        const lowercase = 'abcdefghijklmnopqrstuvwxyz';
        const numbers = '0123456789';
        const symbols = '!@#$%^&*';
        
        // Ensure at least one character from each category
        let password = '';
        password += uppercase[Math.floor(Math.random() * uppercase.length)];
        password += lowercase[Math.floor(Math.random() * lowercase.length)];
        password += numbers[Math.floor(Math.random() * numbers.length)];
        password += symbols[Math.floor(Math.random() * symbols.length)];
        
        // Fill the rest randomly
        const allChars = uppercase + lowercase + numbers + symbols;
        for (let i = 4; i < length; i++) {
            password += allChars[Math.floor(Math.random() * allChars.length)];
        }
        
        // Shuffle the password
        return password.split('').sort(() => Math.random() - 0.5).join('');
    }
    
    // Generate initial password
    const passwordField = document.getElementById('generated_password');
    passwordField.value = generateStrongPassword();
});
</script>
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