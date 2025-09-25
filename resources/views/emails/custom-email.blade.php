{{-- resources/views/emails/custom-email.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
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
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        .greeting {
            font-size: 18px;
            color: #495057;
            margin-bottom: 20px;
        }
        .content {
            margin-bottom: 30px;
            line-height: 1.8;
        }
        .content p {
            margin-bottom: 15px;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }
        .sender-info {
            margin-top: 20px;
            font-style: italic;
            color: #6c757d;
        }
        .copy-notice {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            color: #856404;
            font-size: 14px;
            text-align: center;
        }
        @media only screen and (max-width: 600px) {
            body {
                padding: 10px;
            }
            .email-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <div class="logo">{{ config('app.name') }}</div>
            @if($isCopy)
                <div class="copy-notice">
                    <strong>Note:</strong> This is a copy of the email you sent.
                </div>
            @endif
        </div>

        <!-- Greeting -->
        <div class="greeting">
            Hello {{ $recipientName }},
        </div>

        <!-- Content -->
        <div class="content">
            {!! nl2br(e($emailContent)) !!}
        </div>

        <!-- Sender Info -->
        <div class="sender-info">
            Best regards,<br>
            {{ $senderName }}
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This email was sent from {{ config('app.name') }}.</p>
            <p>
                <small>
                    If you received this email in error, please ignore it.
                    <br>
                    &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                </small>
            </p>
        </div>
    </div>
</body>
</html>
