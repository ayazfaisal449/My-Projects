<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Leave Requests</title>
    <style>
        .w-full,table{width:100%}body,html{margin:0;padding:0}h4{margin:0 0 .5rem!important}.w-half{width:50%}.margin-top{margin-top:1.25rem!important}.footer{font-size:.875rem;padding:1rem;background-color:#e2e8f0;text-align:center}table{border-collapse:collapse}.table-wrapper{overflow-x:auto}table.products{font-size:.875rem;min-width:800px}table.products th{background-color:#4caf50;color:#fff;padding:.5rem;text-align:left}table.products td{padding:.5rem;background-color:#f1f5f9;border-bottom:1px solid #ddd}.badge{padding:.25rem .5rem;border-radius:.25rem;font-size:.75rem;font-weight:700;display:inline-block}.badge-info{background-color:#0dcaf0;color:#fff}.badge-success{background-color:#198754;color:#fff}.badge-danger{background-color:#dc3545;color:#fff}@media (max-width:768px){.w-half{width:100%;display:block}}
    </style>
</head>
<body>

    <table class="w-full" style="padding-top: 50px; padding-left: 30px;">
        <tr>
            <td class="w-half">
                <img src="{{ public_path('assets/img/small-logos/logo.png') }}" alt="Logo" width="100" />
            </td>
        </tr>
    </table>

    <div class="margin-top" style="padding-left: 30px;">
        <table class="w-full">
            <tr>
                <td class="w-half">
                    <h4>Leave Requests</h4>
                    <div>Date: {{ now()->format('d-m-Y') }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="margin-top table-wrapper">
        <table class="products">
            <thead>
                <tr>
                    <th>Employee Name</th>
                    <th>Leave Type</th>
                    <th>Duration</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Reason</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($requests as $request)
                <tr>
                    <td>{{ ucfirst($request->employee->employeeDetails->first_name ?? '') }}</td>
                    <td>{{ ucfirst($request->leaveType->title ?? '') }}</td>
                    <td>
                        @php
                            $totalDays = \Carbon\Carbon::parse($request->start_date)->diffInDays(\Carbon\Carbon::parse($request->end_date));
                        @endphp
                        {{ $totalDays }} {{ $totalDays == 1 ? 'day' : 'days' }}
                    </td>
                    <td>{{ \Carbon\Carbon::parse($request->start_date)->format('d F Y') }} - {{ \Carbon\Carbon::parse($request->end_date)->format('d F Y') }}</td>
                    <td id="status-{{ $request->id }}">
                        @if ($request->status == 'pending')
                            <span class="badge badge-info">Pending</span>
                        @elseif ($request->status == 'approved')
                            <span class="badge badge-success">Approved</span>
                        @elseif ($request->status == 'cancelled')
                            <span class="badge badge-danger">Cancelled</span>
                        @endif
                    </td>
                    <td>{{ $request->reason }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;">No leave requests found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="footer margin-top">
        <div>&copy; {{ config('app.name') }}</div>
    </div>

</body>
</html>
