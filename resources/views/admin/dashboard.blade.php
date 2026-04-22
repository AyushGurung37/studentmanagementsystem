@extends('admin.layouts.main')
@section('container')

        <main class="main-content">
            <header class="content-header">
                <h1>Admin Dashboard</h1>
                <div class="user-info">
                    <span>Welcome, Admin</span>
                </div>
            </header>

            <div class="dashboard-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #667eea;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h3>Total Students</h3>
                        <p class="stat-number">{{ $totalStudents }}</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #f093fb;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h3>Total Subjects</h3>
                        <p class="stat-number">{{ $totalSubjects }}</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #4facfe;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h3>Attendance Today</h3>
                        <p class="stat-number">{{ $attendancePercentage }}%</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #43e97b;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h3>Average Grade</h3>
                        <p class="stat-number">{{ $averageGrade }}</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-content">
                <!-- Recent Activities Section -->
                <div class="content-section activities-section">
                    <div class="section-header">
                        <h2>Payment Trends</h2>
                        <span class="section-subtitle">Monthly payment collection</span>
                    </div>
                    <div class="payments-chart-container">
                        <canvas id="paymentsChart" width="400" height="200"></canvas>
                    </div>
                </div>

                <!-- Student Gender Distribution Chart -->
                <div class="content-section chart-section">
                    <div class="chart-header">
                        <h2>Students</h2>
                    </div>
                    <div class="compact-chart-container">
                        <div class="chart-wrapper-compact">
                            <canvas id="genderChart" width="200" height="200"></canvas>
                        </div>
                        <div class="chart-legend">
                            <div class="legend-item">
                                <div class="legend-indicator female"></div>
                                <div class="legend-details">
                                    <span class="legend-label">Female Students</span>
                                    <span class="legend-count">{{ $femaleStudents ?? 0 }}</span>
                                </div>
                            </div>
                            <div class="legend-item">
                                <div class="legend-indicator male"></div>
                                <div class="legend-details">
                                    <span class="legend-label">Male Students</span>
                                    <span class="legend-count">{{ $maleStudents ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gender Distribution Chart
    const genderCtx = document.getElementById('genderChart').getContext('2d');
    
    const maleCount = {{ $maleStudents ?? 0 }};
    const femaleCount = {{ $femaleStudents ?? 0 }};
    const totalCount = maleCount + femaleCount;
    
    new Chart(genderCtx, {
        type: 'doughnut',
        data: {
            labels: ['Female Students', 'Male Students'],
            datasets: [{
                data: [femaleCount, maleCount],
                backgroundColor: [
                    '#3b82f6', // Blue for female
                    '#f59e0b'  // Orange for male
                ],
                borderColor: [
                    '#ffffff',
                    '#ffffff'
                ],
                borderWidth: 3,
                hoverBackgroundColor: [
                    '#2563eb',
                    '#d97706'
                ],
                hoverBorderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false // We'll use custom legend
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
                            const percentage = totalCount > 0 ? ((value / totalCount) * 100).toFixed(1) : 0;
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            },
            cutout: '65%',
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

    // Payments Line Chart
    const paymentsCtx = document.getElementById('paymentsChart').getContext('2d');
    
    // Sample payment data - replace with actual data from controller
    const paymentData = @json($monthlyPayments ?? []);
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const currentMonth = new Date().getMonth();
    const displayMonths = months.slice(Math.max(0, currentMonth - 5), currentMonth + 1);
    const displayData = paymentData.slice(Math.max(0, currentMonth - 5), currentMonth + 1);
    
    new Chart(paymentsCtx, {
        type: 'line',
        data: {
            labels: displayMonths,
            datasets: [{
                label: 'Payments Collected',
                data: displayData,
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#10b981',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8,
                pointHoverBackgroundColor: '#059669',
                pointHoverBorderColor: '#ffffff',
                pointHoverBorderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: '#e5e7eb',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return `Rs ${context.parsed.y.toLocaleString()}`;
                        }
                    }
                }
            },
            scales: {
                x: {
                    display: true,
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#6b7280',
                        font: {
                            size: 12
                        }
                    }
                },
                y: {
                    display: true,
                    grid: {
                        color: '#f3f4f6',
                        drawBorder: false
                    },
                    ticks: {
                        color: '#6b7280',
                        font: {
                            size: 12
                        },
                        callback: function(value) {
                            return 'Rs ' + value.toLocaleString();
                        }
                    }
                }
            },
            elements: {
                point: {
                    hoverRadius: 8
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });
});
</script>

<style>
.dashboard-content {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 2rem;
    margin-top: 2rem;
}

.activities-section {
    min-height: 400px;
}

.section-header {
    margin-bottom: 1.5rem;
}

.section-header h2 {
    margin: 0 0 0.25rem 0;
    font-size: 1.25rem;
    font-weight: 600;
    color: #1f2937;
}

.section-subtitle {
    font-size: 0.875rem;
    color: #6b7280;
    font-weight: 400;
}

.payments-chart-container {
    height: 300px;
    position: relative;
    padding: 1rem 0;
}

.chart-section {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    height: fit-content;
}

.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.chart-header h2 {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
    color: #1f2937;
}

.compact-chart-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1.5rem;
}

.chart-wrapper-compact {
    width: 200px;
    height: 200px;
    position: relative;
}

.chart-legend {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    width: 100%;
}

.legend-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 0.5rem;
}

.legend-indicator {
    width: 40px;
    height: 4px;
    border-radius: 2px;
}

.legend-indicator.female {
    background: #3b82f6;
}

.legend-indicator.male {
    background: #f59e0b;
}

.legend-details {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.legend-label {
    font-size: 0.875rem;
    color: #6b7280;
    font-weight: 500;
}

.legend-count {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f2937;
}

@media (max-width: 1024px) {
    .dashboard-content {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .chart-section {
        order: -1;
    }
}

@media (max-width: 768px) {
    .chart-legend {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .legend-item {
        flex-direction: row;
        justify-content: flex-start;
        text-align: left;
    }
    
    .legend-indicator {
        width: 20px;
        height: 20px;
        border-radius: 4px;
        flex-shrink: 0;
    }
}
</style>

@endsection