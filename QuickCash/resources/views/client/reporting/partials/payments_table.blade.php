<table class="table table-flush" id="payments-list">
    <thead class="thead-light">
        <tr>
            <th class="text-dark opacity-9">ID</th>
            <th class="text-dark opacity-9">INVOICE NO</th>
            <th class="text-dark opacity-9">ADVANCE PAYMENT RECEIVED</th>
            <th class="text-dark opacity-9">FACTORING FEE</th>
            <th class="text-dark opacity-9">REMAINING BALANCE DUE</th>
            <th class="text-dark opacity-9">FINAL PAYMENT RECEIVED</th>
            <th class="text-dark opacity-9">PAYMENT STATUS</th>
            <th class="text-dark opacity-9">PAYMENT DATE</th>
            <th class="text-dark opacity-9">CUSTOMER PAYMENT DATE</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($payments as $payment)
            <tr>
                <td class="text-sm">{{ $loop->iteration }}</td>
                <td class="text-sm">{{ $payment->invoice->invoice_no ?? 'N/A' }}</td>
                <td class="text-sm">$ {{ number_format($payment->advance_received, 2) }}</td>
                <td class="text-sm">$ {{ number_format($payment->factoring_fee, 2) }}</td>
                <td class="text-sm">$ {{ number_format($payment->invoice->amount - $payment->advance_received, 2) }}
                </td>
                <td class="text-sm">$ {{ number_format($payment->final_amount, 2) }}</td>
                <td class="text-sm">
                    @php
                        $statusClasses = [
                            'unpaid' => 'danger',
                            'paid' => 'success',
                        ];
                    @endphp
                    <span class="badge badge-{{ $statusClasses[$payment->status] }} w-80">
                        {{ ucfirst($payment->status) }}
                    </span>
                </td>
                <td class="text-sm">
                    {{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('m/d/Y') : 'N/A' }}
                </td>
                <td class="text-sm">
                    {{ $payment->customer_payment_date ? \Carbon\Carbon::parse($payment->customer_payment_date)->format('m/d/Y') : 'N/A' }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@if ($payments->hasPages())
    <div class="mt-3">
        {{ $payments->links() }}
    </div>
@endif
