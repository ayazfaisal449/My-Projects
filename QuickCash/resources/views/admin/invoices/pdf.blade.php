<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Invoice #{{ $invoice->invoice_no }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #333333;
            font-size: 12px;
            line-height: 1.4;
        }

        .header {
            width: 100%;
            margin-bottom: 20px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .header-table td {
            border: none;
            padding: 0;
            vertical-align: top;
        }

        .header-left {
            width: 50%;
        }

        .header-right {
            width: 50%;
            text-align: right;
        }

        .logo {
            width: 100px;
            height: auto;
        }

        .company-info {
            margin-top: 10px;
            font-size: 11px;
            line-height: 1.3;
        }

        .invoice-info h3 {
            margin: 0 0 10px 0;
            font-size: 16px;
            font-weight: bold;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 5px;
        }

        .badge-secondary {
            background-color: #6c757d;
            color: #ffffff;
        }

        .badge-warning {
            background-color: #ffc107;
            color: #212529;
        }

        .badge-success {
            background-color: #28a745;
            color: #ffffff;
        }

        .badge-danger {
            background-color: #dc3545;
            color: #ffffff;
        }

        .badge-info {
            background-color: #17a2b8;
            color: #ffffff;
        }

        .invoice-details {
            margin-bottom: 20px;
        }

        .invoice-details-table {
            width: 100%;
            border-collapse: collapse;
        }

        .invoice-details-table td {
            border: none;
            padding: 0 10px 0 0;
            vertical-align: top;
            width: 50%;
        }

        .invoice-details h4 {
            margin: 0 0 8px 0;
            font-size: 13px;
            font-weight: bold;
            color: #333333;
        }

        .invoice-details p {
            margin: 2px 0;
            font-size: 11px;
            line-height: 1.3;
        }

        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            border: 1px solid #dddddd;
        }

        .main-table th {
            background-color: #f2f2f2;
            border: 1px solid #dddddd;
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
        }

        .main-table td {
            border: 1px solid #dddddd;
            padding: 10px 8px;
            text-align: left;
            font-size: 11px;
            line-height: 1.3;
        }

        .total-section {
            width: 100%;
            margin-top: 20px;
        }

        .total-table {
            width: 250px;
            margin-left: auto;
            border-collapse: collapse;
            border: 1px solid #dddddd;
        }

        .total-table td {
            border: 1px solid #dddddd;
            padding: 8px;
            font-size: 11px;
        }

        .total-table .total-label {
            font-weight: bold;
            text-align: right;
            background-color: #f8f9fa;
        }

        .total-table .total-amount {
            font-weight: bold;
            text-align: right;
        }

        .document-list {
            margin-top: 20px;
        }

        .document-list h4 {
            margin: 0 0 10px 0;
            font-size: 13px;
            font-weight: bold;
        }

        .document-item {
            border-bottom: 1px solid #eeeeee;
            padding: 8px 0;
            font-size: 11px;
        }

        .document-item:last-child {
            border-bottom: none;
        }

        /* mPDF specific adjustments */
        p {
            margin: 0;
            padding: 0;
        }

        div {
            margin: 0;
            padding: 0;
        }

        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
    </style>
</head>

<body>
    <!-- Header Section -->
    <table class="header-table">
        <tr>
            <td class="header-left">
                <img src="{{ public_path('portal/assets/images/logo.png') }}" class="logo" alt="Logo">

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
                    <p>{{ $admin->phone }}</p>
                </div>
            </td>
            <td class="header-right">
                <div class="invoice-info">
                    <h3>Invoice #{{ $invoice->invoice_no }}</h3>
                    <div>
                        <span
                            class="badge
                            @if ($invoice->status == 'pending') badge-secondary
                            @elseif($invoice->status == 'approved') badge-warning
                            @elseif($invoice->status == 'partially_paid') badge-info
                            @elseif($invoice->status == 'paid') badge-success
                            @elseif($invoice->status == 'rejected') badge-danger @endif">
                            {{ ucfirst($invoice->status) }}
                        </span>
                        <p style="margin-top: 8px;">Date Issued:
                            {{ Carbon\Carbon::parse($invoice->created_at)->format('d F Y') }}</p>
                        <p>Date Due: {{ Carbon\Carbon::parse($invoice->due_date)->format('d F Y') }}</p>
                    </div>
                </div>
            </td>
        </tr>
    </table>

    <!-- Invoice To and Broker Section -->
    <div class="invoice-details">
        <table class="invoice-details-table">
            <tr>
                <td>
                    <h4>Invoice To:</h4>
                    <p>{{ $invoice->customer_name }}</p>
                    <p>{{ $invoice->customer_email }}</p>
                    <p>{{ $invoice->customer_phone }}</p>
                </td>
                <td>
                    <h4>Broker:</h4>
                    <p>{{ $invoice->broker?->code }}</p>
                    <p>{{ $invoice->broker?->name }}</p>
                </td>
            </tr>
        </table>
    </div>

    <!-- Main Invoice Table -->
    <table class="main-table">
        <thead>
            <tr>
                <th>Invoice Number</th>
                <th>Notes</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $invoice->invoice_no }}</td>
                <td>{{ $invoice->note ?? 'N/A' }}</td>
                <td>{{ $invoice->currency }} {{ number_format($invoice->amount, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Total Section -->
    <div class="total-section">
        <table class="total-table">
            <tr>
                <td class="total-label">Total:</td>
                <td class="total-amount">{{ $invoice->currency }} {{ number_format($invoice->amount, 2) }}</td>
            </tr>
            @if (isset($invoice->payment) && $invoice->payment)
                <tr>
                    <td class="label-cell">Advance Received:</td>
                    <td class="amount-cell">{{ $invoice->currency }}
                        {{ number_format($invoice->payment->advance_received ?? 0, 2) }}</td>
                </tr>

                <tr>
                    <td class="label-cell">Pending Amount:</td>
                    @php
                        $pendingAmount =
                            $invoice->payment->status === 'paid'
                                ? 0
                                : $invoice->payment->pending_amount - ($invoice->payment->pending_factoring_fee ?? 0);
                    @endphp
                    <td class="amount-cell">{{ $invoice->currency }} {{ number_format($pendingAmount, 2) }}</td>
                </tr>

                <tr>
                    <td class="label-cell">Factoring Fee:</td>
                    <td class="amount-cell">{{ $invoice->currency }}
                        {{ number_format($invoice->payment->total_factoring_fee ?? 0, 2) }}</td>
                </tr>

                <tr class="highlight-row">
                    <td class="label-cell">Final Payment Amount:</td>
                    <td class="amount-cell">{{ $invoice->currency }}
                        {{ number_format($invoice->payment->final_amount ?? 0, 2) }}</td>
                </tr>

                <tr class="highlight-row">
                    <td class="label-cell">Total Payment:</td>
                    <td class="amount-cell">{{ $invoice->currency }}
                        {{ number_format(($invoice->payment->final_amount ?? 0) + ($invoice->payment->advance_received ?? 0), 2) }}
                    </td>
                </tr>
            @endif
        </table>
    </div>

    <!-- Documents Section -->
    @if ($invoice->documents && $invoice->documents->count() > 0)
        <div class="document-list">
            <h4>Attached Documents:</h4>
            @foreach ($invoice->documents as $document)
                <div class="document-item">
                    <span>{{ $document->name ?? 'File' }}</span>
                </div>
            @endforeach
        </div>
    @endif
</body>

</html>
