<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Account Credentials</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .email-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 28px;
        }
        .credentials-box {
            background-color: #f8f9fa;
            border: 2px solid #007bff;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .credential-item {
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #dee2e6;
        }
        .credential-item:last-child {
            border-bottom: none;
        }
        .credential-label {
            font-weight: bold;
            color: #495057;
            display: inline-block;
            width: 120px;
        }
        .credential-value {
            color: #007bff;
            font-weight: bold;
            font-family: 'Courier New', monospace;
        }
        .login-button {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
        }
        .login-button:hover {
            background-color: #0056b3;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Welcome to {{ config('app.name') }}</h1>
            <p>Your Student Account Has Been Created</p>
        </div>

        <p>Dear {{ $student_name }},</p>

        <p>Your student account has been successfully created by the administration. Below are your login credentials to access the student portal:</p>

        <div class="credentials-box">
            <h3 style="margin-top: 0; color: #007bff;">Your Login Credentials</h3>
            
            <div class="credential-item">
                <span class="credential-label">Student ID:</span>
                <span class="credential-value">{{ $student_id }}</span>
            </div>
            
            <div class="credential-item">
                <span class="credential-label">Email:</span>
                <span class="credential-value">{{ $email }}</span>
            </div>
            
            <div class="credential-item">
                <span class="credential-label">Password:</span>
                <span class="credential-value">{{ $password }}</span>
            </div>
        </div>

        <div class="warning">
            <strong>Important Security Notice:</strong>
            <ul style="margin: 10px 0;">
                <li>Please change your password after your first login</li>
                <li>Keep your credentials secure and do not share them with anyone</li>
                <li>If you suspect your account has been compromised, contact the administration immediately</li>
            </ul>
        </div>

        <div style="text-align: center;">
            <a href="{{ $login_url }}" class="login-button">Login to Student Portal</a>
        </div>

        <h3>Getting Started:</h3>
        <ol>
            <li>Click the "Login to Student Portal" button above or visit the student login page</li>
            <li>Enter your email and password</li>
            <li>Access your student dashboard</li>
            <li>Update your password in your profile settings</li>
        </ol>

        <p>If you have any questions or need assistance, please contact the school administration.</p>

        <div class="footer">
            <p>This email was sent automatically by {{ config('app.name') }} system.</p>
            <p>Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>