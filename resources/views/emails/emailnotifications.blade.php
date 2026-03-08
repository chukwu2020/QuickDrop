<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Package Shipped - {{ $tracking->tracking_code }}</title>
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
        .tracking-code {
            background: #1e40af;
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
        }
        .details {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #1e40af;
        }
        .button {
            display: inline-block;
            background: #1e40af;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="header">
         <h1>📬 QUICKDROP EXPRESS</h1>
        <h4> Your Package Has Been Registered</h4>
        <p>We're getting your shipment ready for delivery</p>
    </div>

    <div class="content">
        <p>Dear <strong>{{ $tracking->shippingDetail->client_name }}</strong>,</p>

        <p>
            A package has been shipped to you via <strong>QuickDrop Express</strong>.  
            The shipment has been successfully registered in our system and is now being processed for delivery.  
            You can track its progress at any time using the link below.
        </p>

        <div class="tracking-code">
            Tracking Number: <em>Will be provided once shipment is ready</em>
        </div>

        <div class="details">
            <p><strong>Shipment Details:</strong></p>
            <ul>
                <li><strong>From:</strong> {{ $tracking->shippingDetail->sender_name }}</li>
                <li><strong>Recipient:</strong> {{ $tracking->shippingDetail->client_name }}</li>
                <li><strong>Email:</strong> {{ $tracking->shippingDetail->client_email }}</li>
                <li><strong>Phone:</strong> {{ $tracking->shippingDetail->client_phone }}</li>
                <li><strong>Delivery Address:</strong> {{ $tracking->shippingDetail->client_address }}</li>
                <li><strong>Shipment Origin:</strong> {{ $tracking->shippingDetail->origin }}</li>
                <li><strong>Luggage Items:</strong>
                    <ul>
                        @foreach($tracking->shippingDetail->client_luggage_items as $item)
                            <li>{{ $item['type'] }} — Qty: {{ $item['quantity'] }} @if(!empty($item['weight'])) ({{ $item['weight'] }} kg) @endif</li>
                        @endforeach
                    </ul>
                </li>
                <li><strong>Current Status:</strong> <span style="color: #f59e0b;">● Registered - Awaiting Shipment</span></li>
            </ul>
        </div>

        <p style="text-align: center;">
            <strong>Track your shipment here:</strong><br>
            <a href="{{ url('/track/' . $tracking->tracking_code) }}" class="button">
                🔍 Track Your Package
            </a>
        </p>

        <div class="footer">
            <p>For any questions or assistance, please contact our support team:</p>
            <p>📞 Phone: +447742663627<br>
               📧 Email: quickdropexpress.com@gmail.com</p>

            <p style="margin-top: 20px;">
                <strong>Sincerely,</strong><br>
                Logistics Team<br>
                {{ config('app.name') }}
            </p>
        </div>