<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Pay Slip</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
        }
        .container { width: 100%; padding: 20px; }
        .row { display: flex; flex-wrap: wrap; margin-bottom: 10px; }
        .col-4, .col-3, .col-8, .col-9, .col-12 { padding: 5px; }
        .col-3 { width: 25%; }
        .col-4 { width: 33.33%; }
        .col-8 { width: 66.66%; }
        .col-9 { width: 75%; }
        .col-12 { width: 100%; }
        .text-bold { font-weight: bold; }
        .text-success { color: green; }
        .text-muted { color: #999; }
        .card { border: 1px solid #ccc; padding: 15px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table td { padding: 5px; border: 1px solid #ddd; }
        h5 { margin-top: 20px; }
        .section-title { font-size: 16px; margin-top: 30px; margin-bottom: 10px; border-bottom: 1px solid #000; }
        img.logo { height: 50px; }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="row">
            <div class="col-9">
                <img src="{{ public_path('assets/img/small-logos/logo.png') }}" class="logo" alt="Logo">
            </div>
            <div class="col-3">
                <div class="text-bold">TRN: {{ $employee->trn ?? '' }}</div>
            </div>
            <div class="col-8">
                <div>{{ $employee->address->street_address ?? '' }}, {{ $employee->address->city ?? '' }}</div>
            </div>
            <div class="col-4">
                <div class="text-bold">Pay Stub Details:</div>
                <table>
                    <tr>
                        <td class="text-bold">PAY DATE:</td>
                        <td>{{ \Carbon\Carbon::parse($payroll->check_date)->format('d-m-Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-bold">NET PAY:</td>
                        <td class="text-success">$ {{ number_format($payItem->net_salary,2) ?? '' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Employee Details --}}
        <h5 class="section-title">Employee Details</h5>
        <div class="card">
            <div class="row">
                <div class="col-4 text-bold">Name:</div>
                <div class="col-8">{{ $employee->first_name ?? '' }} {{ $employee->last_name ?? '' }}</div>
            </div>
            <div class="row">
                <div class="col-4 text-bold">Email:</div>
                <div class="col-8">{{ $employee->email ?? '' }}</div>
            </div>
            <div class="row">
                <div class="col-4 text-bold">Contact:</div>
                <div class="col-8">{{ $employee->mobile ?? '' }}</div>
            </div>
            <div class="row">
                <div class="col-4 text-bold">Address:</div>
                <div class="col-8">{{ $employee->address->street_address ?? '' }}, {{ $employee->address->city ?? '' }}</div>
            </div>
        </div>

        {{-- Salary Details --}}
        <h5 class="section-title">Salary Details</h5>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <td class="text-bold">Pay</td>
                        <td class="text-bold">Current Salary</td>
                        <td class="text-bold">Year To Date</td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Salary (Regular)</td>
                        <td class="text-success">$ {{ $payItem->base_salary ?? '' }}</td>
                        <td class="text-success">$ 4,371.67</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Tax Details --}}
        <h5 class="section-title">Tax Details</h5>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <td class="text-bold">Tax Name</td>
                        <td class="text-bold">Amount</td>
                        <td class="text-bold">Applied</td>
                        <td class="text-bold">Year To Date</td>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($taxesApplied as $tax)
                    <tr>
                        <td>{{ ucwords($tax->adjustable->tax_name ?? '') }}</td>
                        <td class="text-success">{{ $tax->adjustable->amount_currency }} {{ number_format($tax->adjustable->tax_amount,2) }}</td>
                        <td class="text-success">$ {{ number_format($tax->amount,2) ?? '' }}</td>
                        <td class="text-success">$ {{ $tax->amount ?? '' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-muted">No taxes applied.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Deduction Details --}}
        <h5 class="section-title">Deduction Details</h5>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <td class="text-bold">Deduction Name</td>
                        <td class="text-bold">Amount</td>
                        <td class="text-bold">Applied</td>
                        <td class="text-bold">Year To Date</td>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($deductionsApplied as $deduction)
                    <tr>
                        <td>{{ ucwords($deduction->adjustable->deducation_name ?? '') }}</td>
                        <td class="text-success">{{ $deduction->adjustable->amount_currency }} {{ number_format($deduction->adjustable->amount,2) }}</td>
                        <td class="text-success">$ {{ number_format($deduction->amount,2) ?? '' }}</td>
                        <td class="text-success">$ 4,371.67</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-muted">No deductions applied.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Summary --}}
        <h5 class="section-title">Summary</h5>
        <div class="card">
            <div class="row">
                <div class="col-8 text-bold">Total Pay</div>
                <div class="col-4">$ {{ number_format($payItem->gross_salary,2) ?? '' }}</div>
            </div>
            <div class="row">
                <div class="col-8 text-bold">Total Taxes</div>
                <div class="col-4">$ {{ number_format($payItem->tax,2) ?? '' }}</div>
            </div>
            <div class="row">
                <div class="col-8 text-bold">Total Deductions</div>
                <div class="col-4">$ {{ number_format($payItem->deductions,2) ?? '' }}</div>
            </div>
            <hr>
            <div class="row">
                <div class="col-8 text-bold">Net Pay</div>
                <div class="col-4 text-success">$ {{ number_format($payItem->net_salary,2) ?? '' }}</div>
            </div>
        </div>
    </div>
</body>
</html>
