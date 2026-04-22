<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments - SMS</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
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
                <a href="{{ route('student.attendance') }}" class="nav-item">Attendance</a>
                <a href="{{ route('student.grades') }}" class="nav-item">Grades</a>
                <a href="{{ route('student.routine') }}" class="nav-item">Routine</a>
                <a href="{{ route('student.report') }}" class="nav-item">Report</a>
                <a href="{{ route('student.payments') }}" class="nav-item active">Payments</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="sidebar-footer">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </aside>

        <main class="main-content">
            <header class="content-header">
                <h1>Fee Payments</h1>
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
            <!-- Payment Summary Cards -->
            <div class="dashboard-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #667eea;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <rect x="1" y="3" width="15" height="13"></rect>
                            <path d="m16 8 2 2-2 2"></path>
                            <path d="M21 14V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2Z"></path>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h3>Total Fees</h3>
                        <p class="stat-number">Rs {{ number_format($totalFees ?? 0, 2) }}</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #10b981;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="m9 12 2 2 4-4"></path>
                            <path d="M21 12c.552 0 1.005-.449.95-.998a10 10 0 1 0-8.953 8.953c.55-.055.998-.398.998-.95 0-.551-.448-1.006-.998-.95a8 8 0 1 1 7.953-7.953c-.055.55.399.998.95.998Z"></path>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h3>Paid Amount</h3>
                        <p class="stat-number">Rs {{ number_format($totalPaid ?? 0, 2) }}</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: #f59e0b;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12,6 12,12 16,14"></polyline>
                        </svg>
                    </div>
                    <div class="stat-info">
                        <h3>Pending Amount</h3>
                        <p class="stat-number">Rs {{ number_format($pendingAmount ?? 0, 2) }}</p>
                    </div>
                </div>
            </div>

            <!-- Payment Progress -->
            <div class="payment-progress-section">
                <h2>Payment Progress</h2>
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $paymentPercentage ?? 0 }}%"></div>
                    </div>
                    <div class="progress-info">
                        <span class="progress-text">{{ $paymentPercentage ?? 0 }}% Complete</span>
                        <span class="progress-amount">Rs {{ number_format($totalPaid ?? 0, 2) }} of Rs {{ number_format($totalFees ?? 0, 2) }} paid</span>
                    </div>
                </div>
            </div>
            <!-- Fee Structure -->
            <div class="fee-structure-section">
                <h2>Fee Structure</h2>
                <div class="fee-breakdown">
                    @forelse($feeBreakdown ?? [] as $fee)
                        <div class="fee-item">
                            <div class="fee-details">
                                <h4>{{ $fee['name'] }}</h4>
                                <p>{{ $fee['description'] }}</p>
                                @if($fee['pending'] > 0)
                                    <small class="pending-info">Pending: Rs {{ number_format($fee['pending'], 2) }}</small>
                                @endif
                            </div>
                            <div class="fee-amount">
                                <span class="amount">Rs {{ number_format($fee['amount'], 2) }}</span>
                                <span class="status {{ $fee['status'] }}">{{ ucfirst($fee['status']) }}</span>
                                @if($fee['status'] === 'pending' && $fee['pending'] > 0)
                                    <form method="POST" action="{{ route('fee.pay') }}" style="margin-top: 0.5rem;">
                                        @csrf
                                        <input type="hidden" name="fee_structure_id" value="{{ $fee['id'] }}">
                                        <button type="submit" class="pay-btn">Pay with eSewa</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="no-fees">
                            <p>No fee structure found for your class.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Payment History -->
            <div class="payment-history-section">
                <h2>Payment History</h2>
                <div class="payment-history">
                    @forelse($paymentHistory ?? [] as $payment)
                        <div class="payment-record">
                            <div class="payment-info">
                                <div class="payment-icon success">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                        <polyline points="22,4 12,14.01 9,11.01"></polyline>
                                    </svg>
                                </div>
                                <div class="payment-details">
                                    <h4>{{ $payment->feeStructure->schoolClass->class_name }} Fee Payment</h4>
                                    <p>Transaction ID: {{ $payment->transaction_code }}</p>
                                    <small>{{ $payment->payment_date->format('F j, Y \a\t g:i A') }}</small>
                                    <small>Method: {{ ucfirst($payment->payment_method) }}</small>
                                </div>
                            </div>
                            <div class="payment-amount success">Rs {{ number_format($payment->paid_amount, 2) }}</div>
                        </div>
                    @empty
                        <div class="no-payments">
                            <div class="payment-record">
                                <div class="payment-info">
                                    <div class="payment-icon pending">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <polyline points="12,6 12,12 16,14"></polyline>
                                        </svg>
                                    </div>
                                    <div class="payment-details">
                                        <h4>No Payment History</h4>
                                        <p>You haven't made any payments yet</p>
                                        <small>Start by paying your pending fees above</small>
                                    </div>
                                </div>
                                <div class="payment-amount pending">$0.00</div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
            <!-- Quick Actions -->
            <div class="quick-actions-section">
                <h2>Quick Actions</h2>
                <div class="action-buttons">
                    @if(($pendingAmount ?? 0) > 0)
                        <div class="action-info">
                            <p>You have pending payments. Please pay your fees using the "Pay with eSewa" buttons above.</p>
                        </div>
                    @else
                        <div class="action-info success">
                            <p>🎉 All your fees are paid! Thank you for staying up to date with your payments.</p>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
    <style>
        /* Dashboard Grid - Matching Main Dashboard */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-info {
            flex: 1;
        }

        .stat-info h3 {
            margin: 0 0 0.5rem 0;
            font-size: 0.875rem;
            font-weight: 500;
            color: #6b7280;
        }

        .stat-number {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
        }

        /* Legacy Payment Summary Styles - Remove these */
        .payment-summary {
            display: none;
        }

        .payment-progress-section {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .payment-progress-section h2 {
            margin: 0 0 1rem 0;
            color: #1f2937;
        }

        .progress-container {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .progress-bar {
            width: 100%;
            height: 12px;
            background: #e5e7eb;
            border-radius: 6px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #10b981, #059669);
            border-radius: 6px;
            transition: width 0.3s ease;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .progress-text {
            font-weight: 600;
            color: #1f2937;
        }

        .progress-amount {
            color: #6b7280;
            font-size: 0.875rem;
        }
        .fee-structure-section,
        .payment-history-section,
        .quick-actions-section {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .fee-structure-section h2,
        .payment-history-section h2,
        .quick-actions-section h2 {
            margin: 0 0 1.5rem 0;
            color: #1f2937;
        }

        .fee-breakdown {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .fee-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .fee-item:hover {
            border-color: #3b82f6;
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.1);
        }

        .fee-details h4 {
            margin: 0 0 0.25rem 0;
            color: #1f2937;
        }

        .fee-details p {
            margin: 0;
            color: #6b7280;
            font-size: 0.875rem;
        }

        .fee-amount {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.5rem;
        }

        .fee-amount .amount {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1f2937;
        }

        .status {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
        }

        .status.paid {
            background: #d1fae5;
            color: #065f46;
        }

        .status.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .pay-btn {
            background: #10b981;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .pay-btn:hover {
            background: #059669;
        }

        .pending-info {
            color: #dc2626;
            font-weight: 500;
        }

        .no-fees,
        .no-payments {
            text-align: center;
            padding: 2rem;
            color: #6b7280;
        }

        .payment-history {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .payment-record {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        .payment-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .payment-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .payment-icon.success {
            background: #d1fae5;
            color: #065f46;
        }

        .payment-icon.pending {
            background: #fef3c7;
            color: #92400e;
        }
        .payment-details h4 {
            margin: 0 0 0.25rem 0;
            color: #1f2937;
        }

        .payment-details p {
            margin: 0 0 0.25rem 0;
            color: #6b7280;
            font-size: 0.875rem;
        }

        .payment-details small {
            color: #9ca3af;
            font-size: 0.75rem;
        }

        .payment-amount {
            font-size: 1.125rem;
            font-weight: 600;
        }

        .payment-amount.success {
            color: #059669;
        }

        .payment-amount.pending {
            color: #d97706;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .action-info {
            background: #fef3c7;
            color: #92400e;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
            width: 100%;
        }

        .action-info.success {
            background: #d1fae5;
            color: #065f46;
        }

        .action-info p {
            margin: 0;
            font-weight: 500;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .action-btn.primary {
            background: #3b82f6;
            color: white;
        }

        .action-btn.primary:hover {
            background: #2563eb;
        }

        .action-btn.secondary {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .action-btn.secondary:hover {
            background: #e5e7eb;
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
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .modal-header h3 {
            margin: 0;
            color: #1f2937;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #6b7280;
        }

        .modal-body {
            padding: 1.5rem;
        }
        .payment-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            font-weight: 500;
            color: #374151;
        }

        .form-input {
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 1rem;
        }

        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .payment-methods {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .payment-method {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .payment-method:hover {
            border-color: #3b82f6;
            background: #f8fafc;
        }

        .payment-method input[type="radio"] {
            margin: 0;
        }

        .method-icon {
            font-size: 1.25rem;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            padding: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn.primary {
            background: #3b82f6;
            color: white;
        }

        .btn.primary:hover {
            background: #2563eb;
        }

        .btn.secondary {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .btn.secondary:hover {
            background: #e5e7eb;
        }

        @media (max-width: 768px) {
            .payment-summary {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .fee-item,
            .payment-record {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            
            .fee-amount,
            .payment-amount {
                align-self: flex-end;
            }
        }

        /* User Dropdown Styles - Matching Dashboard */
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
    </style>
    <script>
        function toggleUserDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('show');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            const button = document.querySelector('.user-icon-btn');
            
            if (!button.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.remove('show');
            }
        });

        // Show loading state when payment form is submitted
        document.addEventListener('DOMContentLoaded', function() {
            const paymentForms = document.querySelectorAll('form[action*="fee/pay"]');
            
            paymentForms.forEach(form => {
                form.addEventListener('submit', function() {
                    const button = form.querySelector('.pay-btn');
                    if (button) {
                        button.disabled = true;
                        button.innerHTML = 'Processing...';
                    }
                });
            });
        });
    </script>
</body>
</html>