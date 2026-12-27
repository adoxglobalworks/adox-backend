<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inquiry Received - {{ config('app.name', 'Adox Global') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333333;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }
        h2 {
            color: #1a365d;
            margin-top: 0;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #718096;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Thank You for Contacting {{ config('app.name', 'Adox Global') }}</h2>
        <p>Dear {{ $first_name }} {{ $last_name }},</p>
        
        <p>Thank you for reaching out to us. We have received your inquiry and our team is reviewing it. We will get back to you as soon as possible.</p>
        
        <p>Best regards,<br><strong>{{ config('app.name', 'Adox Global') }} Team</strong></p>

        <div class="footer">
            This is an automated response. Please do not reply directly to this email.
        </div>
    </div>
</body>
</html>
