<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Invoice Statement</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333333;
            line-height: 1.4;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        .header {
            width: 100%;
            margin-bottom: 25px;
            border-bottom: 2px solid #3498db;
            padding-bottom: 15px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            border: none;
            padding: 0;
            vertical-align: top;
        }

        .header-left {
            width: 40%;
        }

        .header-right {
            width: 60%;
            text-align: right;
        }

        .logo {
            max-width: 120px;
            height: auto;
        }

        .company-info {
            margin-top: 8px;
            font-size: 10px;
            color: #555555;
            line-height: 1.3;
        }

        .company-info p {
            margin: 2px 0;
        }

        .invoice-title h1 {
            color: #3498db;
            margin: 0 0 10px 0;
            font-size: 18px;
            font-weight: bold;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .pending {
            background-color: #f39c12;
            color: #ffffff;
        }

        .approved {
            background-color: #3498db;
            color: #ffffff;
        }

        .paid {
            background-color: #2ecc71;
            color: #ffffff;
        }

        .rejected {
            background-color: #e74c3c;
            color: #ffffff;
        }

        .partially_paid {
            background-color: #17a2b8;
            color: #ffffff;
        }

        .invoice-details {
            font-size: 10px;
            line-height: 1.3;
        }

        .invoice-details p {
            margin: 2px 0;
        }

        .client-info {
            width: 100%;
            margin-bottom: 20px;
        }

        .client-info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .client-info-table td {
            border: none;
            padding: 0 8px 0 0;
            vertical-align: top;
            width: 50%;
        }

        .info-box {
            padding: 12px;
            background-color: #f9f9f9;
            border-radius: 4px;
            border: 1px solid #eeeeee;
            margin-bottom: 10px;
        }

        .info-box h3 {
            color: #3498db;
            margin: 0 0 8px 0;
            font-size: 11px;
            font-weight: bold;
            border-bottom: 1px solid #eeeeee;
            padding-bottom: 6px;
        }

        .info-box p {
            margin: 3px 0;
            font-size: 10px;
            line-height: 1.3;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            border: 1px solid #dddddd;
        }

        .invoice-table th {
            background-color: #3498db;
            color: #ffffff;
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            font-size: 10px;
            border: 1px solid #dddddd;
        }

        .invoice-table td {
            padding: 10px 8px;
            border: 1px solid #dddddd;
            font-size: 10px;
            line-height: 1.3;
        }

        .invoice-table tr:nth-child(even) td {
            background-color: #f9f9f9;
        }

        .totals-section {
            width: 100%;
            margin-top: 20px;
        }

        .totals-table {
            width: 280px;
            margin-left: auto;
            border-collapse: collapse;
            border: 1px solid #dddddd;
        }

        .totals-table td {
            padding: 8px;
            border: 1px solid #dddddd;
            font-size: 10px;
            line-height: 1.3;
        }

        .totals-table .label-cell {
            text-align: left;
            font-weight: normal;
            background-color: #f8f9fa;
        }

        .totals-table .amount-cell {
            text-align: right;
            font-weight: normal;
        }

        .totals-table .highlight-row .label-cell,
        .totals-table .highlight-row .amount-cell {
            font-weight: bold;
            background-color: #e9ecef;
            color: #3498db;
        }

        .documents-section {
            margin-top: 25px;
        }

        .documents-section h3 {
            color: #3498db;
            border-bottom: 1px solid #eeeeee;
            padding-bottom: 8px;
            margin: 0 0 10px 0;
            font-size: 12px;
        }

        .document-item {
            padding: 6px 0;
            border-bottom: 1px dashed #eeeeee;
            font-size: 10px;
        }

        .document-item:last-child {
            border-bottom: none;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 9px;
            color: #777777;
            border-top: 1px solid #eeeeee;
            padding-top: 15px;
        }

        /* mPDF specific styles */
        p {
            margin: 0;
            padding: 0;
        }

        div {
            margin: 0;
            padding: 0;
        }

        h1,
        h2,
        h3,
        h4 {
            margin: 0;
            padding: 0;
        }
    </style>
</head>

<body>
    <!-- Header Section -->
    <div class="header">
        <table class="header-table">
            <tr>
                <td class="header-left">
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
                </td>
                <td class="header-right">
                    <div class="invoice-title">
                        <h1>INVOICE STATEMENT</h1>
                        <div class="status-badge {{ $payment->invoice?->status }}">
                            {{ ucfirst(str_replace('_', ' ', $payment->invoice?->status)) }}
                        </div>
                        <div class="invoice-details">
                            <p><strong>Invoice #:</strong> {{ $payment->invoice?->invoice_no }}</p>
                            <p><strong>Date Issued:</strong>
                                {{ Carbon\Carbon::parse($payment->invoice?->created_at)->format('d F Y') }}</p>
                            <p><strong>Due Date:</strong>
                                {{ Carbon\Carbon::parse($payment->invoice?->due_date)->format('d F Y') }}</p>
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Client Information Section -->
    <div class="client-info">
        <table class="client-info-table">
            <tr>
                <td>
                    <div class="info-box">
                        <h3>CLIENT CUSTOMER INFORMATION</h3>
                        <p><strong>Name:</strong> {{ $payment->invoice?->customer_name }}</p>
                        <p><strong>Email:</strong> {{ $payment->invoice?->customer_email }}</p>
                        <p><strong>Phone:</strong> {{ $payment->invoice?->customer_phone }}</p>
                    </div>
                </td>
                <td>
                    <div class="info-box">
                        <h3>BROKER INFORMATION</h3>
                        <p><strong>Broker Code:</strong> {{ $payment->invoice?->broker?->code }}</p>
                        <p><strong>Broker Name:</strong> {{ $payment->invoice?->broker?->name }}</p>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Invoice Items Table -->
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

    <!-- Totals Section -->
    <div class="totals-section">
        <table class="totals-table">
            <tr>
                <td class="label-cell">Invoice Amount:</td>
                <td class="amount-cell">{{ $payment->invoice?->currency }}
                    {{ number_format($payment->invoice?->amount, 2) }}</td>
            </tr>
            <tr>
                <td class="label-cell">Advance Received:</td>
                <td class="amount-cell">{{ $payment->invoice?->currency }}
                    {{ number_format($payment->advance_received, 2) }}</td>
            </tr>
            <tr>
                <td class="label-cell">Pending Amount:</td>
                @php
                    if ($payment->status === 'paid') {
                        $pendingAmount = 0;
                    } else {
                        $pendingAmount = $payment->pending_amount - $payment->pending_factoring_fee;
                    }
                    $factoringFeeAmount = $payment->total_factoring_fee;
                @endphp
                <td class="amount-cell">{{ $payment->invoice?->currency }} {{ number_format($pendingAmount, 2) }}</td>
            </tr>
            <tr>
                <td class="label-cell">Factoring Fee:</td>
                <td class="amount-cell">{{ $payment->invoice?->currency }} {{ number_format($factoringFeeAmount, 2) }}
                </td>
            </tr>
            <tr class="highlight-row">
                <td class="label-cell">Final Payment Amount:</td>
                <td class="amount-cell">{{ $payment->invoice?->currency }}
                    {{ number_format($payment->final_amount, 2) }}</td>
            </tr>
            <tr class="highlight-row">
                <td class="label-cell">Total Payment:</td>
                <td class="amount-cell">{{ $payment->invoice?->currency }}
                    {{ number_format($payment->final_amount + $payment->advance_received, 2) }}</td>
            </tr>
        </table>
    </div>

</body>

</html>
