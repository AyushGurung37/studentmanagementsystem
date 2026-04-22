<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed - SMS</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>
    <div class="failure-container">
        <div class="failure-card">
            <div class="failure-icon">
                <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
            </div>
            
            <h1>Payment Failed</h1>
            <p class="failure-message">
                {{ session('error_message') ?? 'Unfortunately, your payment could not be processed at this time.' }}
            </p>
            
            <div class="failure-details">
                <div class="detail-item">
                    <h3>What happened?</h3>
                    <p>Your payment transaction was not completed successfully. This could be due to:</p>
                    <ul>
                        <li>Insufficient funds in your account</li>
                        <li>Network connectivity issues</li>
                        <li>Payment gateway timeout</li>
                        <li>Transaction was cancelled</li>
                    </ul>
                </div>
                
                <div class="detail-item">
                    <h3>What can you do?</h3>
                    <p>Please try the following:</p>
                    <ul>
                        <li>Check your account balance</li>
                        <li>Ensure stable internet connection</li>
                        <li>Try again after a few minutes</li>
                        <li>Contact support if the issue persists</li>
                    </ul>
                </div>
            </div>
            
            <div class="action-buttons">
                <a href="{{ route('student.payments') }}" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5M17 13v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6"></path>
                    </svg>
                    Try Again
                </a>
                <a href="{{ route('student.dashboard') }}" class="btn btn-secondary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
                        <polyline points="9,22 9,12 15,12 15,22"></polyline>
                    </svg>
                    Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .failure-container {
            padding: 2rem;
            width: 100%;
            max-width: 600px;
        }

        .failure-card {
            background: white;
            border-radius: 16px;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .failure-icon {
            color: #ef4444;
            margin-bottom: 1.5rem;
        }

        .failure-card h1 {
            color: #1f2937;
            font-size: 2rem;
            font-weight: 700;
            margin: 0 0 0.5rem 0;
        }

        .failure-message {
            color: #6b7280;
            font-size: 1.125rem;
            margin: 0 0 2rem 0;
        }

        .failure-details {
            text-align: left;
            margin-bottom: 2rem;
        }

        .detail-item {
            background: #f9fafb;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .detail-item:last-child {
            margin-bottom: 0;
        }

        .detail-item h3 {
            color: #1f2937;
            font-size: 1.125rem;
            font-weight: 600;
            margin: 0 0 0.75rem 0;
        }

        .detail-item p {
            color: #6b7280;
            margin: 0 0 0.75rem 0;
        }

        .detail-item ul {
            color: #6b7280;
            margin: 0;
            padding-left: 1.25rem;
        }

        .detail-item li {
            margin-bottom: 0.25rem;
        }

        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .btn-secondary:hover {
            background: #e5e7eb;
            border-color: #9ca3af;
        }

        .btn-outline {
            background: transparent;
            color: #6b7280;
            border: 1px solid #d1d5db;
        }

        .btn-outline:hover {
            background: #f9fafb;
            color: #374151;
        }

        @media (max-width: 640px) {
            .failure-container {
                padding: 1rem;
            }
            
            .failure-card {
                padding: 2rem 1.5rem;
            }
            
            .failure-card h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</body>
</html>