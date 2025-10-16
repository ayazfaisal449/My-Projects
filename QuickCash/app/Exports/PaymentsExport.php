<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PaymentsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $payment;

    public function __construct($payment)
    {
        $this->payment = $payment;
    }

    public function collection()
    {
        return $this->payment;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Invoice No',
            'Advance Received',
            'Factoring Fee',
            'Balance Due',
            'Final Amount',
            'Status',
            'Payment Date',
        ];
    }

    public function map($payment): array
    {
        // $fee_amount = ($payment->invoice_amount * $payment->factoring_fee / 100);
        // $remaining  = $payment->invoice_amount - $payment->advance_received - $fee_amount - $payment->final_amount;
        // $basePending        = $payment->invoice?->amount - $payment->advance_received - $payment->final_amount;
        // $factoringFeeAmount = ($payment->advance_received * $payment->factoring_fee) / 100;
        $remaining = $payment->pending_amount - $payment->pending_factoring_fee;

        return [
            $payment->id,
            $payment->invoice->invoice_no ?? 'N/A',
            $payment->advance_received,
            $payment->total_factoring_fee,
            $remaining ? $remaining : 0,
            $payment->final_amount,
            $payment->status,
            $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d') : 'N/A',
        ];
    }
}
