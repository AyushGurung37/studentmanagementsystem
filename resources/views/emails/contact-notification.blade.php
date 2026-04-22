<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Contact Message</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #0d6efd;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f8f9fa;
            padding: 20px;
            border: 1px solid #dee2e6;
        }
        .footer {
            background-color: #6c757d;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 0 0 5px 5px;
            font-size: 14px;
        }
        .info-row {
            margin-bottom: 15px;
            padding: 10px;
            background-color: white;
            border-radius: 3px;
            border-left: 4px solid #0d6efd;
        }
        .label {
            font-weight: bold;
            color: #495057;
        }
        .message-box {
            background-color: white;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>New Contact Message</h1>
        <p>Student Management System</p>
    </div>
    
    <div class="content">
        <p>You have received a new contact message from your website:</p>
        
        <div class="info-row">
            <span class="label">Name:</span> {{ $contact['name'] }}
        </div>
        
        <div class="info-row">
            <span class="label">Phone:</span> {{ $contact['phone'] }}
        </div>
        
        <div class="info-row">
            <span class="label">Email:</span> {{ $contact['email'] }}
        </div>
        
        <div class="info-row">
            <span class="label">Date:</span> {{ now()->format('F j, Y \a\t g:i A') }}
        </div>
        
        <div class="info-row">
            <span class="label">Message:</span>
            <div class="message-box">
                {{ $contact['message'] }}
            </div>
        </div>
    </div>
    
    <div class="footer">
        <p>This email was sent from the SMS Contact Form</p>
        <p>Please respond to the customer at: {{ $contact['email'] }}</p>
    </div>
</body>
</html>