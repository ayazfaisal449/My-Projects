<?php
namespace App\Exports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AdminReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;
    protected $type;

    public function __construct($data, $type)
    {
        $this->data = $data;
        $this->type = $type;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        switch ($this->type) {
            case 'invoice':
                return [
                    'ID', 'Invoice No', 'Invoice Date', 'Due Date',
                    'Customer Name', 'Amount', 'Currency', 'Status', 'Broker Code',
                ];

            case 'payment':
                return [
                    'ID', 'Invoice No', 'Client Name', 'Advance Received',
                    'Factoring Fee', 'Remaining Balance', 'Final Amount',
                    'Status', 'Payment Date',
                ];

            case 'client':
            default:
                return [
                    'ID', 'Client Name', 'Email', 'Phone', 'Address',
                    'Business Location', 'Business Type', 'Status',
                    'Business Name', 'Registration Date',
                ];
        }
    }

    public function map($item): array
    {
        switch ($this->type) {
            case 'invoice':
                return [
                    $item->id,
                    $item->invoice_no,
                    $item->created_at ? Carbon::parse($item->invoice_date)->format('m/d/Y') : 'N/A',
                    $item->due_date ? Carbon::parse($item->due_date)->format('m/d/Y') : 'N/A',
                    $item->customer_name,
                    $item->amount,
                    $item->currency,
                    ucfirst($item->status),
                    $item->broker?->code ?? 'N/A',
                ];

            case 'payment':
                // $basePendingAmount = $item->amount - $item->advance_received - $item->final_amount;
                // $factoringFee      = ($basePendingAmount * $item->factoring_fee) / 100;
                // $remainingBalance  = $basePendingAmount - $factoringFee;
                $invoiceAmount   = $item->amount ?? 0;
                $advanceReceived = $item->advance_received ?? 0;
                $finalAmount     = $item->final_amount ?? 0;
                $factoringFeePct = $item->factoring_fee ?? 0;

                $grossAdvance = $advanceReceived / (1 - ($factoringFeePct / 100));
                $advanceFee   = $grossAdvance * ($factoringFeePct / 100);

                $pendingAmount = max(0, $invoiceAmount - $grossAdvance - $finalAmount);
                $pendingFee    = $pendingAmount * ($factoringFeePct / 100);

                $remainingBalance = $pendingAmount - $pendingFee;

                return [
                    $item->id,
                    $item->invoice_no ?? 'N/A',
                    $item->first_name . ' ' . $item->last_name,
                    $item->currency . number_format($item->advance_received, 2),
                    $item->currency . number_format($item->factoring_fee, 2),
                    $item->currency . number_format($remainingBalance, 2),
                    $item->currency . number_format($item->final_amount, 2),
                    ucfirst($item->status),
                    $item->payment_date ? Carbon::parse($item->payment_date)->format('m/d/Y') : 'N/A',
                ];

            case 'client':
            default:
                $statusText = $item->status;
                if ($item->status == 'active') {
                    $statusText = 'Accepted';
                } elseif ($item->status == 'inactive') {
                    $statusText = 'Rejected';
                }

                return [
                    $item->id,
                    $item->first_name . ' ' . $item->last_name,
                    $item->email,
                    $item->phone ?? 'N/A',
                    $item->businessInformation ?
                    $item->businessInformation->address . ', ' .
                    $item->businessInformation->city . ', ' .
                    $item->businessInformation->state . ', ' .
                    $item->businessInformation->zip_code : 'N/A',
                    $item->businessInformation ?
                    $item->businessInformation->address . ', ' .
                    $item->businessInformation->city : 'N/A',
                    $item->businessInformation->type ?? 'N/A',
                    $statusText,
                    $item->businessInformation->business_name ?? 'N/A',
                    $item->created_at ? $item->created_at->format('m/d/Y H:i:s') : 'N/A',
                ];
        }
    }
}
