@extends('admin.layouts.main')
@section('container')

<main class="main-content">
    <header class="content-header">
        <h1>All Fee Payments</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        <div class="subjects-container">
            <div class="subjects-header">
                <h2>All Fee Payments</h2>
                <a href="{{ route('admin.payments.assign') }}" class="btn btn-primary">Record New Payment</a>
            </div>

            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            <!-- Summary Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3>Total Payments</h3>
                        <p class="stat-number">{{ number_format($totalPayments) }}</p>
                        <small>All time</small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2v20m9-9H3"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3>Total Amount</h3>
                        <p class="stat-number">Rs {{ number_format($totalAmount, 2) }}</p>
                        <small>All time</small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3>Today's Payments</h3>
                        <p class="stat-number">{{ number_format($todayPayments) }}</p>
                        <small>Rs {{ number_format($todayAmount, 2) }}</small>
                    </div>
                </div>
            </div>

            <!-- Search Form -->
            <form method="GET" action="{{ route('admin.payments.list') }}" class="search-filters">
                <div class="filter-group">
                    <input 
                        type="text" 
                        name="search" 
                        placeholder="Search by transaction code or student name..." 
                        value="{{ request('search') }}"
                        class="filter-input">
                    
                    <select name="class_id" class="filter-input">
                        <option value="">Filter by Class ...</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->class_name }}
                            </option>
                        @endforeach
                    </select>
                    
                    <button type="submit" class="btn btn-search">SEARCH</button>
                </div>
                
                @if(request()->hasAny(['search', 'class_id']))
                <div class="filter-actions">
                    <a href="{{ route('admin.payments.list') }}" class="btn-clear">Clear Filters</a>
                </div>
                @endif
            </form>

            <!-- Payments Table -->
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
                            <th class="sortable" onclick="sortTable('transaction_code')">
                                <div class="header-content">
                                    <span>Transaction Code</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'transaction_code' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'transaction_code' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable('student_name')">
                                <div class="header-content">
                                    <span>Student Name</span>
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
                            <th class="sortable" onclick="sortTable('paid_amount')">
                                <div class="header-content">
                                    <span>Paid Amount</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'paid_amount' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'paid_amount' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable('payment_status')">
                                <div class="header-content">
                                    <span>Status</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'payment_status' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'payment_status' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </th>
                            <th class="sortable" onclick="sortTable('payment_date')">
                                <div class="header-content">
                                    <span>Payment Date</span>
                                    <div class="sort-arrows">
                                        <svg class="w-3 h-3 arrow-up {{ request('sort') == 'payment_date' && request('direction') == 'asc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                        <svg class="w-3 h-3 arrow-down {{ request('sort') == 'payment_date' && request('direction') == 'desc' ? 'active' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feePayments as $payment)
                        <tr>
                            <td class="id-col">#{{ str_pad($payment->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="transaction-info">
                                    <span class="transaction-code">{{ $payment->transaction_code }}</span>
                                    <small class="payment-method">{{ $payment->payment_method }}</small>
                                </div>
                            </td>
                            <td>{{ $payment->student->user->first_name }} {{ $payment->student->user->last_name }}</td>
                            <td>{{ $payment->student->class->class_name ?? 'N/A' }}</td>
                            <td>Rs {{ number_format($payment->paid_amount, 2) }}</td>
                            <td>
                                <span class="status-badge {{ strtolower(str_replace(' ', '-', $payment->payment_status)) }}">
                                    {{ $payment->payment_status }}
                                </span>
                            </td>
                            <td>{{ $payment->payment_date->format('M j, Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <div class="empty-content">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#d1d5db" stroke-width="1">
                                        <rect x="1" y="3" width="15" height="13"></rect>
                                        <path d="m16 8 2 2-2 2"></path>
                                        <path d="M21 12H9"></path>
                                    </svg>
                                    <p>No payment records found</p>
                                    <a href="{{ route('admin.payments.assign') }}" class="btn btn-primary">Record Your First Payment</a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($feePayments->hasPages())
            <div class="pagination-wrapper">
                <div class="pagination-info">
                    Showing {{ $feePayments->firstItem() }} to {{ $feePayments->lastItem() }} of {{ $feePayments->total() }} entries
                </div>
                <div class="pagination-controls">
                    @if ($feePayments->onFirstPage())
                        <span class="page-btn disabled">Previous</span>
                    @else
                        <a href="{{ $feePayments->previousPageUrl() }}" class="page-btn">Previous</a>
                    @endif

                    @foreach ($feePayments->getUrlRange(1, $feePayments->lastPage()) as $page => $url)
                        @if ($page == $feePayments->currentPage())
                            <span class="page-btn active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($feePayments->hasMorePages())
                        <a href="{{ $feePayments->nextPageUrl() }}" class="page-btn">Next</a>
                    @else
                        <span class="page-btn disabled">Next</span>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</main>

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
</script>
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

.subjects-container {
    max-width: 100%;
}

.subjects-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.subjects-header h2 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1f2937;
    margin: 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 1rem;
    border: 1px solid #e5e7eb;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.stat-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f3f4f6;
    border-radius: 12px;
    color: #6b7280;
}

.stat-content h3 {
    margin: 0 0 0.5rem 0;
    font-size: 0.875rem;
    color: #6b7280;
    font-weight: 500;
}

.stat-number {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f2937;
}

.stat-content small {
    color: #9ca3af;
    font-size: 0.75rem;
}

.search-filters {
    background: #f9fafb;
    padding: 1.5rem;
    border-radius: 8px;
    margin-bottom: 2rem;
}

.filter-group {
    display: flex;
    gap: 1rem;
    align-items: center;
    flex-wrap: wrap;
}

.filter-input {
    padding: 0.5rem;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 0.875rem;
    min-width: 200px;
}

.filter-input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.filter-actions {
    margin-top: 1rem;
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

.btn-search {
    background: #f59e0b;
    color: white;
    padding: 0.5rem 1.5rem;
    font-weight: 600;
}

.btn-search:hover {
    background: #d97706;
}

.table-wrapper {
    overflow-x: auto;
}

.subjects-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
}

.subjects-table th,
.subjects-table td {
    padding: 0.75rem;
    text-align: left;
    border-bottom: 1px solid #e5e7eb;
}

.subjects-table th {
    background: #f9fafb;
    font-weight: 600;
    color: #374151;
}

.subjects-table tbody tr:hover {
    background: #f9fafb;
}

.id-col {
    font-weight: 600;
    color: #6b7280;
}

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

.transaction-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.transaction-code {
    font-family: monospace;
    font-size: 0.875rem;
    background: #f3f4f6;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-weight: 600;
}

.payment-method {
    background: #e0e7ff;
    color: #3730a3;
    padding: 0.125rem 0.375rem;
    border-radius: 4px;
    font-size: 0.625rem;
    font-weight: 500;
    text-transform: uppercase;
}

.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
}

.status-badge.fully-paid {
    background: #d1fae5;
    color: #065f46;
}

.status-badge.partially-paid {
    background: #fef3c7;
    color: #92400e;
}

.status-badge.unpaid {
    background: #fee2e2;
    color: #991b1b;
}

.empty-state {
    text-align: center;
    padding: 3rem 1rem;
}

.empty-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
}

.empty-content p {
    color: #6b7280;
    font-size: 1.125rem;
    margin: 0;
}

.pagination-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 2rem;
    padding-top: 1rem;
    border-top: 1px solid #e5e7eb;
}

.pagination-info {
    color: #6b7280;
    font-size: 0.875rem;
}

.pagination-controls {
    display: flex;
    gap: 0.5rem;
}

.page-btn {
    padding: 0.5rem 0.75rem;
    border: 1px solid #d1d5db;
    border-radius: 4px;
    color: #374151;
    text-decoration: none;
    font-size: 0.875rem;
    transition: all 0.2s;
}

.page-btn:hover {
    background: #f9fafb;
}

.page-btn.active {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

.page-btn.disabled {
    color: #9ca3af;
    cursor: not-allowed;
}

.page-btn.disabled:hover {
    background: transparent;
}

.alert {
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

@media (max-width: 768px) {
    .main-content {
        padding: 1rem;
    }
    
    .content-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .subjects-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .filter-group {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-input {
        min-width: auto;
    }
}
</style>

@endsection