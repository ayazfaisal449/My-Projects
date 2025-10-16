<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Invoice Statement</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            border-bottom: 2px solid #3498db;
            padding-bottom: 20px;
        }

        .logo-container {
            width: 40%;
        }

        .logo {
            max-width: 150px;
            height: auto;
        }

        .company-info {
            margin-top: 10px;
            font-size: 12px;
            color: #555;
        }

        .invoice-title {
            text-align: right;
        }

        .invoice-title h1 {
            color: #3498db;
            margin-bottom: 5px;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .pending {
            background-color: #f39c12;
            color: white;
        }

        .approved {
            background-color: #3498db;
            color: white;
        }

        .paid {
            background-color: #2ecc71;
            color: white;
        }

        .rejected {
            background-color: #e74c3c;
            color: white;
        }

        .client-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .info-box {
            width: 48%;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .info-box h3 {
            color: #3498db;
            margin-top: 0;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .invoice-table th {
            background-color: #3498db;
            color: white;
            padding: 12px;
            text-align: left;
        }

        .invoice-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        .invoice-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .totals-table {
            width: 300px;
            margin-left: auto;
            border-collapse: collapse;
        }

        .totals-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .totals-table tr:last-child td {
            font-weight: bold;
            background-color: #f9f9f9;
        }

        .documents-section {
            margin-top: 30px;
        }

        .documents-section h3 {
            color: #3498db;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .document-list {
            list-style-type: none;
            padding: 0;
        }

        .document-item {
            padding: 8px 0;
            border-bottom: 1px dashed #eee;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .highlight {
            font-weight: bold;
            color: #3498db;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="logo-container">
            <img src="{{ public_path('portal/assets/images/logo.png') }}" class="logo" alt="Company Logo">
            <div class="company-info">
                @php
                    $addressParts = array_filter([
                        $admin?->businessInformation?->address,
                        $admin?->businessInformation?->city,
                        $admin?->businessInformation?->zip_code,
                        $admin?->businessInformation?->state,
                        $admin?->businessInformation?->country,
                    ]);
                @endphp
                <p>{{ implode(', ', $addressParts) }}</p>
                <p>Phone: {{ $admin->phone }}</p>
            </div>
        </div>

        <div class="invoice-title">
            <h1>INVOICE STATEMENT</h1>
            <div class="status-badge {{ $payment->invoice?->status }}">
                {{ ucfirst(str_replace('_', ' ', $payment->invoice?->status)) }}
            </div>
            <p><strong>Invoice #:</strong> {{ $payment->invoice?->invoice_no }}</p>
            <p><strong>Date Issued:</strong> {{ Carbon\Carbon::parse($payment->invoice?->created_at)->format('d F Y') }}
            </p>
            <p><strong>Due Date:</strong> {{ Carbon\Carbon::parse($payment->invoice?->due_date)->format('d F Y') }}</p>
        </div>
    </div>

    <div class="client-info">
        <div class="info-box">
            <h3>CLIENT CUSTOMER INFORMATION</h3>
            <p><strong>Name:</strong> {{ $payment->invoice?->customer_name }}</p>
            <p><strong>Email:</strong> {{ $payment->invoice?->customer_email }}</p>
            <p><strong>Phone:</strong> {{ $payment->invoice?->customer_phone }}</p>
        </div>

        <div class="info-box">
            <h3>BROKER INFORMATION</h3>
            <p><strong>Broker Code:</strong> {{ $payment->invoice?->broker?->code }}</p>
            <p><strong>Broker Name:</strong> {{ $payment->invoice?->broker?->name }}</p>
        </div>
    </div>

    <table class="invoice-table">
        <thead>
            <tr>
                <th>Invoice Number</th>
                <th>Description</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $payment->invoice?->invoice_no }}</td>
                <td>{{ $payment->invoice?->note ?? 'No description provided' }}</td>
                <td>{{ $payment->invoice?->currency }} {{ number_format($payment->invoice?->amount, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <table class="totals-table">
        <tr>
            <td>Invoice Amount:</td>
            <td>{{ $payment->invoice?->currency }} {{ number_format($payment->invoice?->amount, 2) }}</td>
        </tr>
        <tr>
            <td>Advance Received:</td>
            <td>{{ $payment->invoice?->currency }} {{ number_format($payment->advance_received, 2) }}</td>
        </tr>
        <tr>
            <td>Pending Amount:</td>
            @php
                if ($payment->status === 'paid') {
                    $pendingAmount = 0;
                } else {
                    $pendingAmount = $payment->pending_amount - $payment->pending_factoring_fee;
                }
                $factoringFeeAmount = $payment->total_factoring_fee;

            @endphp
            <td>{{ $payment->invoice?->currency }}
                {{ number_format($pendingAmount, 2) }}
            </td>
        </tr>
        <tr>
            <td>Factoring Fee:</td>
            <td>{{ $payment->invoice?->currency }} {{ number_format($factoringFeeAmount, 2) }}</td>
        </tr>
        <tr class="highlight">
            <td>Final Payment Amount:</td>
            <td>{{ $payment->invoice?->currency }} {{ number_format($payment->final_amount, 2) }}
            </td>
        </tr>
        </tr class="highlight">
        <td>Total Payment:</td>
        <td>{{ $payment->invoice?->currency }}
            {{ number_format($payment->final_amount + $payment->advance_received, 2) }}</td>
        </tr>
    </table>
</body>

</html>
