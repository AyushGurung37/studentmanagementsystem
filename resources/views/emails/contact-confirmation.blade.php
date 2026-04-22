<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thank You for Contacting Us</title>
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
            background-color: #28a745;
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
        .highlight {
            background-color: #d4edda;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #28a745;
            margin: 15px 0;
        }
        .contact-info {
            background-color: white;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Thank You!</h1>
        <p>Student Management System</p>
    </div>
    
    <div class="content">
        <p>Dear {{ $contact['name'] }},</p>
        
        <div class="highlight">
            <strong>Thank you for contacting us!</strong> We have received your message and will get back to you as soon as possible.
        </div>
        
        <p>Here's a summary of your message:</p>
        
        <div class="contact-info">
            <p><strong>Date:</strong> {{ now()->format('F j, Y \a\t g:i A') }}</p>
            <p><strong>Your Message:</strong></p>
            <p style="background-color: #f8f9fa; padding: 10px; border-radius: 3px; margin-top: 5px;">
                {{ $contact['message'] }}
            </p>
        </div>
        
        <p>We typically respond within 24 hours during business hours (Mon-Fri: 10:00 AM - 5:00 PM).</p>
        
        <p>If you have any urgent questions, you can also reach us at:</p>
        <ul>
            <li><strong>Phone:</strong> +977 9819106222</li>
            <li><strong>Email:</strong> info@sms.edu.np</li>
            <li><strong>Address:</strong> POKHARA, NEPAL</li>
        </ul>
    </div>
    
    <div class="footer">
        <p>Best regards,<br>Student Management System Team</p>
        <p>This is an automated confirmation email.</p>
    </div>
</body>
</html>