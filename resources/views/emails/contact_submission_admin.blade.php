<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Contact Submission</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #edf2f7;
        }
        th {
            width: 35%;
            color: #4a5568;
            font-weight: bold;
        }
        .message-box {
            background-color: #f7fafc;
            border-left: 4px solid #4a5568;
            padding: 15px;
            margin-top: 10px;
            white-space: pre-wrap;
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
        <h2>New Contact Inquiry Received</h2>
        <p>A user has submitted a contact form on the website. Below are the details:</p>
        
        <table>
            <tr>
                <th>Inquiry Type</th>
                <td><strong>{{ $inquiry_type }}</strong></td>
            </tr>
            <tr>
                <th>Name</th>
                <td>{{ $first_name }} {{ $last_name }}</td>
            </tr>
            <tr>
                <th>Email Address</th>
                <td><a href="mailto:{{ $email }}">{{ $email }}</a></td>
            </tr>
            <tr>
                <th>Phone Number</th>
                <td>{{ $phone }}</td>
            </tr>
            <tr>
                <th>Organization</th>
                <td>{{ $organization }}</td>
            </tr>
            <tr>
                <th>Job Title</th>
                <td>{{ $job_title }}</td>
            </tr>
            <tr>
                <th>Country</th>
                <td>{{ $country }}</td>
            </tr>
            <tr>
                <th>Industry</th>
                <td>{{ $industry }}</td>
            </tr>
            <tr>
                <th>Annual Revenue</th>
                <td>{{ $revenue_range }}</td>
            </tr>
            <tr>
                <th>Employee Range</th>
                <td>{{ $employee_range }}</td>
            </tr>
        </table>

        @if($message_content)
            <h3>Message</h3>
            <div class="message-box">{{ $message_content }}</div>
        @endif

        <div class="footer">
            This is an automated notification from the Contact Portal.
        </div>
    </div>
</body>
</html>
