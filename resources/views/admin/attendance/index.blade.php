@extends('admin.layouts.main')
@section('container')

<main class="main-content">
    <header class="content-header">
        <h1>Student Attendance</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        <div class="attendance-container">
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            <!-- Filters Section -->
            <div class="attendance-filters">
                <form method="GET" action="{{ route('admin.attendance') }}" class="filter-form">
                    <div class="filter-row">
                        <div class="filter-group">
                            <label for="class_id">Select Class</label>
                            <select name="class_id" id="class_id" class="filter-select" onchange="this.form.submit()">
                                <option value="">Select Class</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                        {{ $class->class_name }} - {{ $class->academic_year }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filter-group">
                            <label for="month">Select Month</label>
                            <select name="month" id="month" class="filter-select" onchange="this.form.submit()">
                                @foreach($months as $month)
                                    <option value="{{ $month['value'] }}" {{ $currentMonth == $month['value'] ? 'selected' : '' }}>
                                        {{ $month['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="filter-actions">
                        <button type="button" class="btn btn-secondary" onclick="resetFilters()">Reset</button>
                        <a href="{{ route('admin.attendance.daily') }}" class="btn btn-primary">Mark Daily Attendance</a>
                    </div>
                </form>
            </div>

            @if($selectedClass && $students->count() > 0)
            <!-- Attendance Sheet -->
            <div class="attendance-sheet">
                <div class="sheet-header">
                    <h3>Attendance Sheet Of {{ $selectedClass->class_name }}: {{ \Carbon\Carbon::parse($currentMonth)->format('F Y') }}</h3>
                </div>

                <div class="attendance-table-wrapper">
                    <table class="attendance-table">
                        <thead>
                            <tr>
                                <th class="student-name">Students</th>
                                @php
                                    $startDate = \Carbon\Carbon::parse($currentMonth . '-01');
                                    $endDate = $startDate->copy()->endOfMonth();
                                @endphp
                                @for($date = $startDate->copy(); $date <= $endDate; $date->addDay())
                                    <th class="date-cell">{{ $date->format('j') }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                            <tr>
                                <td class="student-name">{{ $student->first_name }} {{ $student->last_name }}</td>
                                @for($date = $startDate->copy(); $date <= $endDate; $date->addDay())
                                    @php
                                        $dateStr = $date->format('Y-m-d');
                                        $status = $attendanceData[$student->id][$dateStr] ?? null;
                                    @endphp
                                    <td class="attendance-cell">
                                        @if($status)
                                            <span class="status-icon status-{{ $status }}">
                                                @if($status == 'present')
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                    </svg>
                                                @elseif($status == 'absent')
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                                    </svg>
                                                @endif
                                            </span>
                                        @else
                                            <span class="status-icon status-unmarked">-</span>
                                        @endif
                                    </td>
                                @endfor
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @elseif($selectedClass)
            <div class="empty-state">
                <p>No students found in this class.</p>
            </div>
            @else
            <div class="empty-state">
                <p>Please select a class to view attendance.</p>
            </div>
            @endif
        </div>
    </div>
</main>

<style>
.attendance-container {
    max-width: 100%;
    overflow: hidden;
    padding: 0 20px;
    height: calc(100vh - 120px);
    display: flex;
    flex-direction: column;
}

.attendance-filters {
    background: white;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    flex-shrink: 0;
}

.filter-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.filter-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.filter-group {
    display: flex;
    flex-direction: column;
}

.filter-group label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
    font-size: 14px;
}

.filter-select, .filter-input {
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 14px;
    background: white;
    transition: all 0.2s ease;
}

.filter-select:focus, .filter-input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.filter-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
    transform: translateY(-2px);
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

.attendance-sheet {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    max-width: 100%;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.sheet-header {
    background: #f8fafc;
    padding: 15px 20px;
    border-bottom: 1px solid #e5e7eb;
    flex-shrink: 0;
}

.sheet-header h3 {
    margin: 0;
    color: #1f2937;
    font-size: 18px;
    font-weight: 600;
}

.attendance-table-wrapper {
    overflow: auto;
    flex: 1;
    width: 100%;
    box-sizing: border-box;
}

.attendance-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}

.attendance-table th {
    background: #f9fafb;
    padding: 8px 6px;
    text-align: center;
    font-weight: 600;
    color: #374151;
    border-bottom: 2px solid #e5e7eb;
    position: sticky;
    top: 0;
    z-index: 10;
    font-size: 11px;
}

.attendance-table th.student-name {
    text-align: left;
    padding-left: 15px;
    min-width: 150px;
    background: #f9fafb;
    font-size: 12px;
}

.attendance-table td {
    padding: 8px 6px;
    text-align: center;
    border-bottom: 1px solid #f3f4f6;
}

.attendance-table td.student-name {
    text-align: left;
    padding-left: 15px;
    font-weight: 500;
    color: #1f2937;
    background: white;
    border-right: 1px solid #e5e7eb;
    font-size: 12px;
}

.attendance-table tbody tr:hover {
    background: #f9fafb;
}

.attendance-table tbody tr:hover td.student-name {
    background: #f9fafb;
}

.date-cell {
    min-width: 30px;
    width: 30px;
}

.attendance-cell {
    width: 30px;
    padding: 6px 3px;
}

.status-icon {
    display: inline-block;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    line-height: 20px;
    text-align: center;
    font-weight: bold;
    font-size: 10px;
}

.status-present {
    background: #10b981;
    color: white;
}

.status-absent {
    background: #ef4444;
    color: white;
}

.status-unmarked {
    background: #e5e7eb;
    color: #9ca3af;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #6b7280;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
}

.alert {
    padding: 16px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 500;
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

@media (max-width: 768px) {
    .filter-row {
        grid-template-columns: 1fr;
    }
    
    .filter-actions {
        justify-content: stretch;
    }
    
    .btn {
        flex: 1;
        text-align: center;
    }
}
</style>

<script>
function resetFilters() {
    window.location.href = '{{ route("admin.attendance") }}';
}
</script>

@endsection