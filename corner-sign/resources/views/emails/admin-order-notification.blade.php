<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Order Created - Corner Sign</title>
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
            background-color: #dc3545;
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
        .order-info {
            background-color: white;
            padding: 15px;
            border-left: 4px solid #dc3545;
            margin: 15px 0;
        }
        .footer {
            background-color: #6c757d;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 0 0 5px 5px;
            font-size: 12px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }
        .label {
            font-weight: bold;
            color: #495057;
        }
        .value {
            color: #212529;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>🚨 New Order Created - Corner Sign</h2>
    </div>
    
    <div class="content">
        <p>Hello <strong>{{ $admin_name }}</strong>,</p>
        
        <div class="order-info">
            <h3>📋 Order Details:</h3>
            
            <div class="info-row">
                <span class="label">Order ID:</span>
                <span class="value">#{{ $order_number }}</span>
            </div>
            
            <div class="info-row">
                <span class="label">Created by Agent:</span>
                <span class="value">{{ $agent_name }}</span>
            </div>
            
            <div class="info-row">
                <span class="label">Total Amount:</span>
                <span class="value">${{ number_format($total_amount, 2) }}</span>
            </div>
            
            <div class="info-row">
                <span class="label">Created at:</span>
                <span class="value">{{ $timestamp }}</span>
            </div>
        </div>
        
        <p><strong>Message:</strong> {{ $message }}</p>
        
        <p>Please log into the admin panel to view the complete order details and take any necessary actions.</p>
    </div>
    
    <div class="footer">
        <p>&copy; {{ date('Y') }} Corner Sign. All rights reserved.</p>
        <p>This is an automated system notification.</p>
    </div>
</body>
</html>
