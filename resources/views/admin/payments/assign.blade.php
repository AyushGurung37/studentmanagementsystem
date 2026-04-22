@extends('admin.layouts.main')
@section('container')

<main class="main-content">
    <header class="content-header">
        <h1>Assign Payment</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        <div class="form-container">
            <div class="form-header">
                <h2>Record Fee Payment</h2>
                <p>Record a new fee payment for a student</p>
            </div>

            <form method="POST" action="{{ route('admin.payments.store') }}" class="payment-form">
                @csrf
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="student_id" class="form-label">Student *</label>
                        <select id="student_id" name="student_id" class="form-input" required onchange="loadFeeStructures()">
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->user->first_name }} {{ $student->user->last_name }} 
                                    ({{ $student->student_id }}) - {{ $student->class->class_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="fee_structure_id" class="form-label">Fee Structure *</label>
                        <select id="fee_structure_id" name="fee_structure_id" class="form-input" required onchange="updateFeeAmount()">
                            <option value="">Select Fee Structure</option>
                            @foreach($feeStructures as $feeStructure)
                                <option value="{{ $feeStructure->id }}" 
                                        data-amount="{{ $feeStructure->amount }}"
                                        data-class="{{ $feeStructure->class_id }}"
                                        {{ old('fee_structure_id') == $feeStructure->id ? 'selected' : '' }}>
                                    {{ $feeStructure->schoolClass->class_name }} - {{ $feeStructure->academic_year }} 
                                    (Rs {{ number_format($feeStructure->amount, 2) }})
                                </option>
                            @endforeach
                        </select>
                        @error('fee_structure_id')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="paid_amount" class="form-label">Payment Amount *</label>
                        <input type="number" id="paid_amount" name="paid_amount" class="form-input" 
                               step="0.01" min="0.01" value="{{ old('paid_amount') }}" placeholder="0.00" required>
                        <small class="form-help">Fee Amount: $<span id="fee-amount">0.00</span></small>
                        @error('paid_amount')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="payment_date" class="form-label">Payment Date *</label>
                        <input type="date" id="payment_date" name="payment_date" class="form-input" 
                               value="{{ old('payment_date') ?? date('Y-m-d') }}" required>
                        @error('payment_date')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="payment_method" class="form-label">Payment Method *</label>
                    <select id="payment_method" name="payment_method" class="form-input" required>
                        <option value="">Select Payment Method</option>
                        <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash</option>
                    </select>
                    @error('payment_method')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Record Payment</button>
                    <a href="{{ route('admin.payments.list') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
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

.form-container {
    max-width: 800px;
    margin: 0 auto;
}

.form-header {
    text-align: center;
    margin-bottom: 2rem;
}

.form-header h2 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1f2937;
    margin: 0 0 0.5rem 0;
}

.form-header p {
    color: #6b7280;
    margin: 0;
}

.payment-form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-label {
    font-weight: 500;
    color: #374151;
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
}

.form-input {
    padding: 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 1rem;
    transition: border-color 0.2s;
}

.form-input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-help {
    color: #6b7280;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.error-message {
    color: #ef4444;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid #e5e7eb;
}

.btn {
    padding: 0.75rem 1.5rem;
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

@media (max-width: 768px) {
    .main-content {
        padding: 1rem;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .form-actions {
        flex-direction: column;
    }
}
</style>

<script>
function loadFeeStructures() {
    const studentSelect = document.getElementById('student_id');
    const feeStructureSelect = document.getElementById('fee_structure_id');
    const selectedStudent = studentSelect.value;
    
    if (!selectedStudent) {
        feeStructureSelect.innerHTML = '<option value="">Select Fee Structure</option>';
        return;
    }
    
    // Get the selected student's class
    const studentOption = studentSelect.options[studentSelect.selectedIndex];
    // This is a simplified version - in a real app, you'd make an AJAX call to get class-specific fee structures
    
    updateFeeAmount();
}

function updateFeeAmount() {
    const feeStructureSelect = document.getElementById('fee_structure_id');
    const feeAmountSpan = document.getElementById('fee-amount');
    const paidAmountInput = document.getElementById('paid_amount');
    
    if (feeStructureSelect.value) {
        const selectedOption = feeStructureSelect.options[feeStructureSelect.selectedIndex];
        const amount = selectedOption.getAttribute('data-amount');
        feeAmountSpan.textContent = parseFloat(amount).toFixed(2);
        
        // Set the paid amount to the full fee amount by default
        if (!paidAmountInput.value) {
            paidAmountInput.value = parseFloat(amount).toFixed(2);
        }
    } else {
        feeAmountSpan.textContent = '0.00';
    }
}
</script>

@endsection