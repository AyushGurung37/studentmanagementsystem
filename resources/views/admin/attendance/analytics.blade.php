@extends('admin.layouts.main')
@section('container')

<main class="main-content">
    <header class="content-header">
        <h1>Attendance Analytics</h1>
        <div class="user-info">
            <span>Welcome, Admin</span>
        </div>
    </header>

    <div class="content-section">
        <div class="analytics-container">
            <!-- Filters Section -->
            <div class="analytics-filters">
                <form method="GET" action="{{ route('admin.attendance.analytics') }}" class="filter-form">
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
                                <option value="">Select Month</option>
                                <option value="2026-01" {{ request('month') == '2026-01' ? 'selected' : '' }}>January</option>
                                <option value="2026-02" {{ request('month') == '2026-02' ? 'selected' : '' }}>February</option>
                                <option value="2026-03" {{ request('month') == '2026-03' ? 'selected' : '' }}>March</option>
                                <option value="2026-04" {{ request('month') == '2026-04' ? 'selected' : '' }}>April</option>
                                <option value="2026-05" {{ request('month') == '2026-05' ? 'selected' : '' }}>May</option>
                                <option value="2026-06" {{ request('month') == '2026-06' ? 'selected' : '' }}>June</option>
                                <option value="2026-07" {{ request('month') == '2026-07' ? 'selected' : '' }}>July</option>
                                <option value="2026-08" {{ request('month') == '2026-08' ? 'selected' : '' }}>August</option>
                                <option value="2026-09" {{ request('month') == '2026-09' ? 'selected' : '' }}>September</option>
                                <option value="2026-10" {{ request('month') == '2026-10' ? 'selected' : '' }}>October</option>
                                <option value="2026-11" {{ request('month') == '2026-11' ? 'selected' : '' }}>November</option>
                                <option value="2026-12" {{ request('month') == '2026-12' ? 'selected' : '' }}>December</option>
                            </select>
                        </div>
                    </div>

                    <div class="filter-actions">
                        <button type="button" class="btn btn-secondary" onclick="resetFilters()">Reset</button>
                        <a href="{{ route('admin.attendance') }}" class="btn btn-primary">View Attendance</a>
                    </div>
                </form>
            </div>

            @if($selectedClass && !empty($analyticsData))
            <!-- Overview Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon present">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3>{{ $analyticsData['overallPercentage'] }}%</h3>
                        <p>Overall Attendance</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon present">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3>{{ $analyticsData['presentCount'] }}</h3>
                        <p>Total Present</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon absent">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3>{{ $analyticsData['absentCount'] }}</h3>
                        <p>Total Absent</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3>{{ $analyticsData['totalStudents'] }}</h3>
                        <p>Total Students</p>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="charts-section">
                <!-- Bar Chart for Daily Attendance -->
                <div class="chart-container full-width">
                    <div class="chart-header">
                        <h3>Daily Attendance Trend - {{ \Carbon\Carbon::parse($currentMonth)->format('F Y') }}</h3>
                    </div>
                    <div class="chart-content">
                        <canvas id="attendanceBarChart" width="400" height="200"></canvas>
                    </div>
                </div>

                <!-- Pie Chart for Overall Attendance Distribution -->
                <div class="chart-container">
                    <div class="chart-header">
                        <h3>Overall Attendance Distribution</h3>
                    </div>
                    <div class="chart-content">
                        <canvas id="attendancePieChart" width="400" height="300"></canvas>
                    </div>
                </div>
            </div>

            @elseif(request('class_id') && !request('month'))
            <div class="empty-state">
                <p>Please select a month to view analytics for the selected class.</p>
            </div>
            @elseif(!request('class_id') && request('month'))
            <div class="empty-state">
                <p>Please select a class to view analytics for the selected month.</p>
            </div>
            @elseif($selectedClass)
            <div class="empty-state">
                <p>No attendance data found for this class in the selected month.</p>
            </div>
            @else
            <div class="empty-state">
                <p>Please select both a class and month to view analytics.</p>
            </div>
            @endif
        </div>
    </div>
</main>

<style>
.analytics-container {
    max-width: 100%;
    padding: 0 20px;
}

.analytics-filters {
    background: white;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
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

.btn-outline {
    background: #f3f4f6;
    color: #374151;
    border: 1px solid #d1d5db;
}

.btn-outline:hover {
    background: #e5e7eb;
    border-color: #9ca3af;
    transform: translateY(-2px);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    display: flex;
    align-items: center;
    gap: 15px;
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f3f4f6;
    color: #6b7280;
}

.stat-icon.present {
    background: #d1fae5;
    color: #065f46;
}

.stat-icon.absent {
    background: #fee2e2;
    color: #991b1b;
}

.stat-icon svg {
    width: 24px;
    height: 24px;
}

.stat-content h3 {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    color: #1f2937;
}

.stat-content p {
    margin: 5px 0 0 0;
    color: #6b7280;
    font-size: 14px;
}

.charts-section {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
    margin-bottom: 30px;
}

.chart-container.full-width {
    grid-column: 1 / -1;
}

.chart-container {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    overflow: hidden;
}

.chart-header {
    background: #f8fafc;
    padding: 15px 20px;
    border-bottom: 1px solid #e5e7eb;
}

.chart-header h3 {
    margin: 0;
    color: #1f2937;
    font-size: 16px;
    font-weight: 600;
}

.chart-content {
    padding: 20px;
}

#attendanceBarChart {
    height: 400px !important;
}

#attendancePieChart {
    height: 300px !important;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #6b7280;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
}

@media (max-width: 768px) {
    .charts-section {
        grid-template-columns: 1fr;
    }
    
    .chart-container.full-width {
        grid-column: 1;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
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

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
function resetFilters() {
    window.location.href = '{{ route("admin.attendance.analytics") }}';
}

@if($selectedClass && !empty($analyticsData))
// Chart.js Bar Chart
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('attendanceBarChart').getContext('2d');
    
    const dailyData = @json($analyticsData['dailyStats']);
    console.log('Daily Data:', dailyData); // Debug log
    
    const labels = dailyData.map(day => day.date);
    const attendancePercentages = dailyData.map(day => day.percentage);
    const presentCounts = dailyData.map(day => day.present);
    const absentCounts = dailyData.map(day => day.absent);
    
    console.log('Labels:', labels); // Debug log
    console.log('Percentages:', attendancePercentages); // Debug log
    console.log('Present:', presentCounts); // Debug log
    console.log('Absent:', absentCounts); // Debug log
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Present Students',
                data: presentCounts,
                backgroundColor: 'rgba(16, 185, 129, 0.8)',
                borderColor: '#10b981',
                borderWidth: 2,
                borderRadius: 6,
                borderSkipped: false,
            }, {
                label: 'Absent Students',
                data: absentCounts,
                backgroundColor: 'rgba(239, 68, 68, 0.8)',
                borderColor: '#ef4444',
                borderWidth: 2,
                borderRadius: 6,
                borderSkipped: false,
            }, {
                label: 'Attendance Percentage',
                data: attendancePercentages,
                type: 'line',
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3,
                fill: false,
                tension: 0.4,
                pointBackgroundColor: '#3b82f6',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Daily Attendance Analysis',
                    font: {
                        size: 16,
                        weight: 'bold'
                    },
                    color: '#1f2937'
                },
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: '#e5e7eb',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: true,
                    callbacks: {
                        title: function(context) {
                            return 'Date: ' + context[0].label;
                        },
                        label: function(context) {
                            if (context.datasetIndex === 0) {
                                return 'Present: ' + context.parsed.y + ' students';
                            } else if (context.datasetIndex === 1) {
                                return 'Absent: ' + context.parsed.y + ' students';
                            } else {
                                return 'Attendance: ' + context.parsed.y + '%';
                            }
                        }
                    }
                }
            },
            scales: {
                x: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Days with Attendance Records',
                        font: {
                            size: 14,
                            weight: 'bold'
                        },
                        color: '#374151'
                    },
                    grid: {
                        color: '#f3f4f6',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#6b7280',
                        font: {
                            size: 11
                        }
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Number of Students',
                        font: {
                            size: 14,
                            weight: 'bold'
                        },
                        color: '#374151'
                    },
                    grid: {
                        color: '#f3f4f6',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#6b7280',
                        font: {
                            size: 11
                        },
                        stepSize: 1
                    },
                    min: 0
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Attendance Percentage (%)',
                        font: {
                            size: 14,
                            weight: 'bold'
                        },
                        color: '#374151'
                    },
                    grid: {
                        drawOnChartArea: false,
                        color: '#f3f4f6',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#6b7280',
                        font: {
                            size: 11
                        },
                        callback: function(value) {
                            return value + '%';
                        }
                    },
                    min: 0,
                    max: 100
                }
            },
            interaction: {
                mode: 'index',
                intersect: false
            }
        }
    });

    // Pie Chart for Overall Attendance Distribution
    const pieCtx = document.getElementById('attendancePieChart').getContext('2d');
    
    const totalPresent = {{ $analyticsData['presentCount'] }};
    const totalAbsent = {{ $analyticsData['absentCount'] }};
    
    new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: ['Present', 'Absent'],
            datasets: [{
                data: [totalPresent, totalAbsent],
                backgroundColor: [
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(239, 68, 68, 0.8)'
                ],
                borderColor: [
                    '#10b981',
                    '#ef4444'
                ],
                borderWidth: 3,
                hoverBackgroundColor: [
                    'rgba(16, 185, 129, 0.9)',
                    'rgba(239, 68, 68, 0.9)'
                ],
                hoverBorderWidth: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Monthly Attendance Summary',
                    font: {
                        size: 16,
                        weight: 'bold'
                    },
                    color: '#1f2937',
                    padding: {
                        bottom: 20
                    }
                },
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            size: 14,
                            weight: '500'
                        },
                        generateLabels: function(chart) {
                            const data = chart.data;
                            if (data.labels.length && data.datasets.length) {
                                return data.labels.map((label, i) => {
                                    const dataset = data.datasets[0];
                                    const value = dataset.data[i];
                                    const total = dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                    
                                    return {
                                        text: `${label}: ${value} (${percentage}%)`,
                                        fillStyle: dataset.backgroundColor[i],
                                        strokeStyle: dataset.borderColor[i],
                                        lineWidth: dataset.borderWidth,
                                        pointStyle: 'circle',
                                        hidden: false,
                                        index: i
                                    };
                                });
                            }
                            return [];
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: '#e5e7eb',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: true,
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            return `${label}: ${value} students (${percentage}%)`;
                        }
                    }
                }
            },
            elements: {
                arc: {
                    borderWidth: 3
                }
            },
            interaction: {
                intersect: false
            }
        }
    });
});
@endif
</script>

@endsection