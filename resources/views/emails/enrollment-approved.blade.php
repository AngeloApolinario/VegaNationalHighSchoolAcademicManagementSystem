<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Enrollment Approved</title>
    <style>
        /* Reset some default styles */
        body,
        p,
        h2 {
            margin: 0;
            padding: 0;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }

        body {
            background-color: #f4f6f8;
            color: #333333;
            line-height: 1.6;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background-color: #6875F5;
            color: #ffffff;
            padding: 30px 20px;
            text-align: center;
        }

        .header h2 {
            font-size: 24px;
        }

        .body {
            padding: 30px 20px;
        }

        .body p {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .button {
            display: inline-block;
            background-color: #6875F5;
            color: #ffffff;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .button:hover {
            background-color: #505cd8;
        }

        .footer {
            background-color: #f4f6f8;
            padding: 20px;
            text-align: center;
            font-size: 14px;
            color: #888888;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h2>Enrollment Approved!</h2>
        </div>

        <!-- Body -->
        <div class="body">
            <p>Hello <strong>{{ $user->name }}</strong>,</p>

            <p>We are pleased to inform you that your enrollment request has been <strong>approved</strong> at <strong>Vega National High School</strong>.</p>

            <p>To complete your account setup, please click the button below to set your password:</p>

            <p style="text-align: center;">
                <a href="{{ route('password.setup', ['token' => $token]) }}" class="button">Set Up My Password</a>
            </p>

            <p>If you did not request this, please ignore this email.</p>

            <p>Thank you,<br>
                <strong>Vega National High School Admissions</strong>
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            &copy; {{ date('Y') }} Vega National High School. All rights reserved.
        </div>
    </div>
</body>

</html>