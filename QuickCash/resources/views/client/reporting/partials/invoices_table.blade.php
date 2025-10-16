<table class="table table-flush" id="invoices-list">
    <thead class="thead-light">
        <tr>
            <th class="text-dark opacity-9">ID</th>
            <th class="text-dark opacity-9">BROKER CODE</th>
            <th class="text-dark opacity-9">INVOICE NO</th>
            <th class="text-dark opacity-9">INVOICE DATE</th>
            <th class="text-dark opacity-9">DUE DATE</th>
            <th class="text-dark opacity-9">CUSTOMER NAME</th>
            <th class="text-dark opacity-9">INVOICE AMOUNT</th>
            <th class="text-dark opacity-9">CURRENCY</th>
            <th class="text-dark opacity-9">STATUS</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($invoices as $invoice)
            <tr>
                <td class="text-sm">{{ $loop->iteration }}</td>
                <td class="text-sm">{{ $invoice->broker->code ?? 'N/A' }}</td>
                <td class="text-sm">{{ $invoice->invoice_no }}</td>
                <td class="text-sm">{{ $invoice->created_at->format('m/d/Y') }}</td>
                <td class="text-sm">{{ $invoice->due_date->format('m/d/Y') }}</td>
                <td class="text-sm">{{ $invoice->customer_name }}</td>
                <td class="text-sm">$ {{ number_format($invoice->amount, 2) }}</td>
                <td class="text-sm">{{ $invoice->currency }}</td>
                <td class="text-sm">
                    @php
                        $statusClasses = [
                            'pending' => 'info',
                            'approved' => 'warning',
                            'paid' => 'success',
                            'rejected' => 'danger',
                        ];
                    @endphp
                    <span class="badge badge-{{ $statusClasses[$invoice->status] }} w-80">
                        {{ ucfirst($invoice->status) }}
                    </span>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@if ($invoices->hasPages())
    <div class="mt-3">
        {{ $invoices->links() }}
    </div>
@endif
