<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title> Your Package is On The Way! - {{ $tracking->tracking_code }}</title>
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
        .agent-contact {
            background: #e0f2fe;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }
        .agent-contact a {
            color: #1e40af;
            text-decoration: none;
            font-weight: bold;
        }
        .agent-contact ul {
            list-style-type: none;
            padding-left: 0;
            margin: 0;
        }
        .agent-contact li {
            margin-bottom: 6px;
        }
    </style>
</head>
<body>
    <div class="header">
         <h1>📬 QUICKDROP EXPRESS</h1>
        <h4> YOUR PACKAGE IS ON THE MOVE!</h4>
        <p>Fast-track delivery activated</p>
    </div>

    <div class="content">
        <p>Hey <strong>{{ $tracking->shippingDetail->client_name }}! Great news! 🎉</strong></p>

        <p>Your package has left our facility and is now speeding its way to you!</p>

        <div class="tracking-code">
            <strong>TCode:</strong> {{ $tracking->tracking_code }}
        </div>

        <div class="details">
            <p><strong>Delivery Details:</strong></p>
            <ul>
                <li><strong>From:</strong> {{ $tracking->shippingDetail->sender_name }}</li>
                <li><strong>Origin:</strong> {{ $tracking->shippingDetail->origin ?? 'Not specified' }}</li>
                <li><strong>Recipient:</strong> {{ $tracking->shippingDetail->client_name }}</li>
                <li><strong>Phone:</strong> {{ $tracking->shippingDetail->client_phone }}</li>
                <li><strong>Destination:</strong> {{ $tracking->shippingDetail->client_address }}</li>
                <li><strong>Package Contents:</strong>
                    <ul>
                        @foreach($tracking->shippingDetail->client_luggage_items as $item)
                            <li>{{ $item['type'] }} ×{{ $item['quantity'] }} @if(!empty($item['weight'])) ({{ $item['weight'] }}kg) @endif</li>
                        @endforeach
                    </ul>
                </li>
                <li><strong>Current Status:</strong> 
                    <span style="color: #f59e0b;">● In Transit - Active Tracking</span>
                </li>
            </ul>

            <!-- ✅ Agent Contact -->
            <div class="agent-contact">
                <ul>
                    <li><strong>Assigned Agent:</strong> {{ $tracking->shippingDetail->agent_name ?? 'Not assigned' }}</li>
                    <li>
                        <strong>WhatsApp:</strong> 
                        @if(!empty($tracking->shippingDetail->agent_whatsapp))
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', $tracking->shippingDetail->agent_whatsapp) }}" target="_blank">
                                {{ $tracking->shippingDetail->agent_whatsapp }}
                            </a>
                        @else
                            Not provided
                        @endif
                    </li>
                </ul>
            </div>
        </div>

        <!-- ✅ Track Button -->
        <p style="text-align: center; margin-top: 30px;">
            <strong>Or click below to track your shipment:</strong><br>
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
    </div>
</body>
</html>
