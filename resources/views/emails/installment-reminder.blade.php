<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installment Reminder</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #e9ecef;
            border-top: none;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-radius: 0 0 5px 5px;
            font-size: 0.9em;
            color: #6c757d;
        }
        .payment-details {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .payment-details h3 {
            margin-top: 0;
            color: #495057;
        }
        .payment-details ul {
            margin-bottom: 0;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Payment Reminder</h2>
        </div>
        <div class="content">
            <p>Dear {{ $installment->groupMember->student->name }},</p>
            
            <p>{!! nl2br($message) !!}</p>
            
            <div class="payment-details">
                <h3>Payment Details:</h3>
                <ul>
                    <li><strong>Student:</strong> {{ $installment->groupMember->student->name }}</li>
                    <li><strong>Group:</strong> {{ $installment->groupMember->group->name }}</li>
                    <li><strong>Installment Number:</strong> {{ $installment->installment_number }}</li>
                    <li><strong>Amount:</strong> {{ number_format($installment->due_amount, 2) }}</li>
                    <li><strong>Due Date:</strong> {{ $installment->due_date }}</li>
                    <li><strong>Days Overdue:</strong> {{ $installment->created_at->diffInDays(now()) }} days</li>
                </ul>
            </div>
            
            <p>Please make the payment as soon as possible to avoid any inconvenience.</p>
            
            <p>Thank you for your prompt attention to this matter.</p>
        </div>
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>