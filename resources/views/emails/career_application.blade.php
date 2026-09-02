<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Job Application</title>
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
            width: 30%;
            color: #4a5568;
            font-weight: bold;
        }
        .cover-letter {
            background-color: #f7fafc;
            border-left: 4px solid #4a5568;
            padding: 15px;
            margin-top: 10px;
            white-space: pre-wrap;
            font-style: italic;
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
        <h2>New Job Application Received</h2>
        <p>A new application has been submitted for the position: <strong>{{ $job_title }}</strong>.</p>
        
        <table>
            <tr>
                <th>Candidate Name</th>
                <td>{{ $name }}</td>
            </tr>
            <tr>
                <th>Email Address</th>
                <td><a href="mailto:{{ $email }}">{{ $email }}</a></td>
            </tr>
            <tr>
                <th>Phone Number</th>
                <td>{{ $phone }}</td>
            </tr>
            @if($linkedin)
            <tr>
                <th>LinkedIn URL</th>
                <td><a href="{{ $linkedin }}" target="_blank">{{ $linkedin }}</a></td>
            </tr>
            @endif
            @if($portfolio)
            <tr>
                <th>Portfolio URL</th>
                <td><a href="{{ $portfolio }}" target="_blank">{{ $portfolio }}</a></td>
            </tr>
            @endif
        </table>

        @if($cover_letter)
            <h3>Cover Letter</h3>
            <div class="cover-letter">{{ $cover_letter }}</div>
        @endif

        <p>The candidate's resume has been attached to this email.</p>

        <div class="footer">
            This is an automated notification from the Careers Portal.
        </div>
    </div>
</body>
</html>
