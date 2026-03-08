<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $subjectText }}</title>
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
            background: linear-gradient(135deg, #1e3a8a 0%, #3730a3 50%, #7e22ce 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9fafb;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .message-box {
            background: white;
            padding: 25px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #1e40af;
            font-size: 16px;
        }
        .button {
            display: inline-block;
            background: #1e40af;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin: 10px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
        }
        .highlight {
            background: #e0f2fe;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            text-align: center;
        }
        .highlight a {
            color: #1e40af;
            text-decoration: none;
            font-weight: bold;
        }
        .signature {
            margin-top: 30px;
            padding: 20px;
            background: white;
            border-radius: 8px;
        }
        .subject-badge {
            background: rgba(255, 255, 255, 0.2);
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📬 QUICKDROP EXPRESS</h1>
       
        <div class="subject-badge">
            {{ $subjectText }}
        </div>
    </div>

    <div class="content">
        <p>Dear Valued Customer,</p>

        <div class="message-box">
            {!! nl2br(e($messageBody)) !!}
        </div>

        <div class="highlight">
            <p style="margin: 0 0 10px 0;">
                <strong>Need assistance with this message?</strong>
            </p>
            <p style="margin: 0;">
                Our support team is here to help! 
                <a href="mailto:quickdropexpress.com@gmail.com">Contact us</a>
            </p>
        </div>

        <!-- ✅ Track Button (if applicable) -->
        <p style="text-align: center; margin-top: 30px;">
            <strong>Track your shipment anytime:</strong><br>
            <a href="{{ url('/track') }}" class="button">
                🔍 Track Your Package
            </a>
        </p>

        <div class="signature">
            <p style="margin: 0;">
                <strong>Best regards,</strong><br>
                <span style="color: #1e40af; font-size: 18px;">QuickDrop Express</span><br>
                <span style="color: #6b7280;">Logistics Team</span>
            </p>
        </div>

        <div class="footer">
            <p>For any questions or assistance, please contact our support team:</p>
            <p>📞 Phone: +447742663627<br>
               📧 Email: quickdropexpress.com@gmail.com</p>
            
            <p style="font-size: 12px; margin-top: 20px;">
                {{ config('app.name') }} | Delivering Excellence<br>
                This is an automated message from our system. Please do not reply directly to this email.
            </p>
        </div>
    </div>
</body>
</html>