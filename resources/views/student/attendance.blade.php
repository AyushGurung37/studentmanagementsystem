<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance - SMS</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>SMS</h2>
                <span class="role-badge student">Student</span>
            </div>
            <nav class="sidebar-nav">
                <a href="{{ route('student.dashboard') }}" class="nav-item">Home</a>
                <a href="{{ route('student.subjects') }}" class="nav-item">My Subjects</a>
                <a href="{{ route('student.attendance') }}" class="nav-item active">Attendance</a>
                <a href="{{ route('student.grades') }}" class="nav-item">Grades</a>
                <a href="{{ route('student.routine') }}" class="nav-item">Routine</a>
                <a href="{{ route('student.report') }}" class="nav-item">Report</a>
                <a href="{{ route('student.payments') }}" class="nav-item">Payments</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="sidebar-footer">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1>Attendance Analytics</h1>
                <div class="user-info">
                    <div class="user-dropdown">
                        <button class="user-icon-btn" onclick="toggleUserDropdown()">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: #6b7280;">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </button>
                        <div class="user-dropdown-menu" id="userDropdown">
                            <div class="user-info-section">
                                <div class="user-avatar">
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: #10b981;">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </div>
                                <div class="user-details">
                                    <h3>{{ auth()->user()->name }}</h3>
                                    <p>{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                            <div class="dropdown-actions">
                                <a href="{{ route('student.profile') }}" class="dropdown-item">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7Z"/>
                                    </svg>
                                    My Profile
                                </a>
                                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="dropdown-item logout-btn">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Attendance Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon present">
                        <!-- Heroicon: chart-bar -->
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3 id="overallAttendance">0%</h3>
                        <p>Overall Attendance</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon present">
                        <!-- Heroicon: check -->
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3 id="presentDays">0</h3>
                        <p>Total Present</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon absent">
                        <!-- Heroicon: x -->
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3 id="absentDays">0</h3>
                        <p>Total Absent</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <!-- Heroicon: calendar -->
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <h3 id="totalDays">0</h3>
                        <p>Total Days</p>
                    </div>
                </div>
            </div>

            <!-- Attendance Chart -->
            <div class="charts-section">
                <!-- Bar Chart for Daily Attendance -->
                <div class="chart-container full-width">
                    <div class="chart-header">
                        <div class="chart-title-section">
                            <h3>Daily Attendance Trend</h3>
                            @php
                                $currentYear = \Carbon\Carbon::now()->year;
                            @endphp

                            <select id="monthSelector" class="month-dropdown" onchange="changeMonth(this.value)">
                                @for ($month = now()->month; $month >= 1; $month--)
                                    @php
                                        $date = \Carbon\Carbon::create($currentYear, $month, 1);
                                    @endphp
                                    <option value="{{ $date->format('Y-m') }}">
                                        {{ $date->format('F Y') }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>
                   <div class="chart-content">
                        <div id="attendanceChartMessage" class="chart-message" style="display:none;"></div>
                        <canvas id="attendanceChart" width="400" height="200"></canvas>
                    </div>
                </div>

                <!-- Pie Chart for Overall Attendance Distribution -->
                <div class="chart-container">
                    <div class="chart-header">
                        <h3>Overall Attendance Distribution</h3>
                    </div>
                    
                    <div class="chart-content">
                        <div id="attendancePieChartMessage" class="chart-message" style="display:none;"></div>
                        <canvas id="attendancePieChart" width="400" height="300"></canvas>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
    function toggleUserDropdown() {
        const dropdown = document.getElementById('userDropdown');
        dropdown.classList.toggle('show');
    }

    function changeMonth(selectedMonth) {
        console.log('Selected month:', selectedMonth);

        if (!selectedMonth || !selectedMonth.match(/^\d{4}-\d{2}$/)) {
            console.error('Invalid month format:', selectedMonth);
            showErrorMessage('Invalid month format');
            return;
        }

        showLoadingState();

        fetch(`{{ route('student.monthly.attendance.data') }}?month=${selectedMonth}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Received data:', data);

                if (data.success) {
                    hideChartMessage();
                    hidePieChartMessage();
                    updateAttendanceChart(data);
                    updateAttendanceStats(data);
                } else {
                    showNoDataMessage(data.message || 'No attendance records found for this month');
                }
            })
            .catch(error => {
                console.error('Error fetching attendance data:', error);
                showErrorMessage('Failed to load attendance data. Please try again.');
            });
    }

    function showLoadingState() {
        const overallAttendance = document.getElementById('overallAttendance');
        const presentDays = document.getElementById('presentDays');
        const absentDays = document.getElementById('absentDays');
        const totalDays = document.getElementById('totalDays');

        if (overallAttendance) overallAttendance.textContent = 'Loading...';
        if (presentDays) presentDays.textContent = 'Loading...';
        if (absentDays) absentDays.textContent = 'Loading...';
        if (totalDays) totalDays.textContent = 'Loading...';

        showChartMessage('Loading attendance data...');
        showPieChartMessage('Loading attendance data...');
    }

    function showNoDataMessage(message) {
        const overallAttendance = document.getElementById('overallAttendance');
        const presentDays = document.getElementById('presentDays');
        const absentDays = document.getElementById('absentDays');
        const totalDays = document.getElementById('totalDays');

        if (overallAttendance) overallAttendance.textContent = '0%';
        if (presentDays) presentDays.textContent = '0';
        if (absentDays) absentDays.textContent = '0';
        if (totalDays) totalDays.textContent = '0';

        showChartMessage(message);
        showPieChartMessage('No data available');

        if (window.attendanceChart) {
            window.attendanceChart.data.labels = [];
            window.attendanceChart.data.datasets[0].data = [];
            window.attendanceChart.data.datasets[1].data = [];
            window.attendanceChart.data.datasets[2].data = [];
            window.attendanceChart.update();
        }

        if (window.attendancePieChart) {
            window.attendancePieChart.data.datasets[0].data = [0, 0];
            window.attendancePieChart.update();
        }
    }

    function showErrorMessage(message) {
        showChartMessage(message, '#dc2626');
        showPieChartMessage('Error loading data', '#dc2626');
    }

    function updateAttendanceChart(data) {
        const hasCanvas = document.getElementById('attendanceChart');
        const hasPieCanvas = document.getElementById('attendancePieChart');

        if (!hasCanvas || !hasPieCanvas) {
            return;
        }

        const labels = data.dailyStats.map(day => day.date);
        const presentCounts = data.dailyStats.map(day => day.present);
        const absentCounts = data.dailyStats.map(day => day.absent);
        const percentages = data.dailyStats.map(day => day.percentage);

        if (window.attendanceChart) {
            window.attendanceChart.data.labels = labels;
            window.attendanceChart.data.datasets[0].data = presentCounts;
            window.attendanceChart.data.datasets[1].data = absentCounts;
            window.attendanceChart.data.datasets[2].data = percentages;
            window.attendanceChart.update();
        } else {
            createAttendanceChart(data);
        }

        if (window.attendancePieChart) {
            window.attendancePieChart.data.datasets[0].data = [
                data.stats.total_present,
                data.stats.total_absent
            ];
            window.attendancePieChart.update();
        } else {
            createPieChart(data);
        }
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('userDropdown');
        const userIcon = document.querySelector('.user-icon-btn');
        
        if (!userIcon.contains(event.target) && !dropdown.contains(event.target)) {
            dropdown.classList.remove('show');
        }
    });

    // Initialize Attendance Chart
    document.addEventListener('DOMContentLoaded', function() {
        initializeAttendanceChart();
    });

    function createAttendanceChart(data) {
        const chartElement = document.getElementById('attendanceChart');
        if (!chartElement) {
            console.error('Chart canvas element not found');
            return;
        }
        
        const ctx = chartElement.getContext('2d');
        
        const labels = data.dailyStats.map(day => day.date);
        const attendancePercentages = data.dailyStats.map(day => day.percentage);
        const presentCounts = data.dailyStats.map(day => day.present);
        const absentCounts = data.dailyStats.map(day => day.absent);
        
        window.attendanceChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Present',
                    data: presentCounts,
                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                    borderColor: '#10b981',
                    borderWidth: 2,
                    borderRadius: 6,
                    borderSkipped: false,
                }, {
                    label: 'Absent',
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
                                    return 'Present: ' + (context.parsed.y === 1 ? 'Yes' : 'No');
                                } else if (context.datasetIndex === 1) {
                                    return 'Absent: ' + (context.parsed.y === 1 ? 'Yes' : 'No');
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
                            text: 'Attendance Status (0=Absent, 1=Present)',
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
                            stepSize: 1,
                            callback: function(value) {
                                return value === 1 ? 'Present' : value === 0 ? 'Absent' : '';
                            }
                        },
                        min: 0,
                        max: 1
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
    }

    function createPieChart(data) {
        const pieChartElement = document.getElementById('attendancePieChart');
        if (!pieChartElement) {
            console.error('Pie chart canvas element not found');
            return;
        }
        
        const pieCtx = pieChartElement.getContext('2d');
        
        const totalPresent = data.stats.total_present;
        const totalAbsent = data.stats.total_absent;
        
        window.attendancePieChart = new Chart(pieCtx, {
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
                                            text: `${label}: ${value} days (${percentage}%)`,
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
                                return `${label}: ${value} days (${percentage}%)`;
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
    }

    async function initializeAttendanceChart() {
        const selectedMonth = document.getElementById('monthSelector').value;

        const response = await fetch(
            `{{ route("student.monthly.attendance.data") }}?month=${selectedMonth}`
        );

        const data = await response.json();

        updateAttendanceStats(data);
        createAttendanceChart(data);
        createPieChart(data);
    }

    function updateAttendanceStats(data) {
        // Update the stats from the API response
        if (data.stats) {
            const overallAttendance = document.getElementById('overallAttendance');
            const presentDays = document.getElementById('presentDays');
            const absentDays = document.getElementById('absentDays');
            const totalDays = document.getElementById('totalDays');
            
            if (overallAttendance) overallAttendance.textContent = data.stats.overall_attendance + '%';
            if (presentDays) presentDays.textContent = data.stats.total_present;
            if (absentDays) absentDays.textContent = data.stats.total_absent;
            if (totalDays) totalDays.textContent = data.stats.total_days;
        } else {
            // Fallback calculation if stats not provided
            const totalAttendance = data.attendance ? data.attendance.reduce((sum, val) => sum + val, 0) : 0;
            const monthsWithData = data.attendance ? data.attendance.filter(val => val > 0).length : 0;
            const overallPercentage = monthsWithData > 0 ? Math.round(totalAttendance / monthsWithData) : 0;
            
            const overallAttendance = document.getElementById('overallAttendance');
            const presentDays = document.getElementById('presentDays');
            const absentDays = document.getElementById('absentDays');
            const totalDays = document.getElementById('totalDays');
            
            if (overallAttendance) overallAttendance.textContent = overallPercentage + '%';
            if (presentDays) presentDays.textContent = '0';
            if (absentDays) absentDays.textContent = '0';
            if (totalDays) totalDays.textContent = '0';
        }
    }

    function showChartMessage(message, color = '#6b7280') {
        const msg = document.getElementById('attendanceChartMessage');
        if (msg) {
            msg.textContent = message;
            msg.style.display = 'flex';
            msg.style.color = color;
        }
    }

    function hideChartMessage() {
        const msg = document.getElementById('attendanceChartMessage');
        if (msg) {
            msg.style.display = 'none';
            msg.textContent = '';
        }
    }

    function showPieChartMessage(message, color = '#6b7280') {
        const msg = document.getElementById('attendancePieChartMessage');
        if (msg) {
            msg.textContent = message;
            msg.style.display = 'flex';
            msg.style.color = color;
        }
    }

    function hidePieChartMessage() {
        const msg = document.getElementById('attendancePieChartMessage');
        if (msg) {
            msg.style.display = 'none';
            msg.textContent = '';
        }
    }
    </script>

    <style>
    .user-dropdown {
        position: relative;
    }

    .user-icon-btn {
        background: none;
        border: none;
        cursor: pointer;
        padding: 8px;
        border-radius: 50%;
        transition: background-color 0.2s;
    }

    .user-icon-btn:hover {
        background-color: rgba(0, 0, 0, 0.05);
    }

    .user-dropdown-menu {
        position: absolute;
        top: 100%;
        right: 0;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        min-width: 280px;
        z-index: 1000;
        display: none;
        overflow: hidden;
    }

    .user-dropdown-menu.show {
        display: block;
    }

    .user-info-section {
        padding: 20px;
        border-bottom: 1px solid #f3f4f6;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .user-avatar {
        width: 60px;
        height: 60px;
        background: #d1fae5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .user-details h3 {
        margin: 0 0 5px 0;
        font-size: 16px;
        font-weight: 600;
        color: #111827;
    }

    .user-details p {
        margin: 0;
        font-size: 14px;
        color: #6b7280;
    }

    .dropdown-actions {
        padding: 8px 0;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 20px;
        color: #374151;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: background-color 0.2s;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        cursor: pointer;
        font-family: inherit;
    }

    .dropdown-item:hover {
        background-color: #f9fafb;
    }

    .logout-btn {
        color: #dc2626;
    }

    .logout-btn:hover {
        background-color: #fee2e2;
    }

    /* Attendance Page Specific Styles */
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

    .chart-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .chart-container.full-width {
        grid-column: 1 / -1;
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

    .chart-title-section {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .month-dropdown {
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 14px;
        font-weight: 600;
        color: #3b82f6;
        cursor: pointer;
        transition: all 0.2s ease;
        outline: none;
    }

    .month-dropdown:hover {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .month-dropdown:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .chart-content {
        padding: 20px;
        height: 400px;
        position: relative;
    }

    .chart-message {
        position: absolute;
        inset: 0;
        display: none;
        align-items: center;
        justify-content: center;
        color: #6b7280;
        font-size: 16px;
        background: rgba(255, 255, 255, 0.9);
        z-index: 2;
    }

    .chart-content canvas {
        max-height: 100%;
    }

    #attendanceChart {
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
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .charts-section {
            grid-template-columns: 1fr;
        }
        
        .chart-container.full-width {
            grid-column: 1;
        }
        
        .chart-content {
            padding: 1rem;
            height: 300px;
        }
    }
    </style>
</body>
</html>