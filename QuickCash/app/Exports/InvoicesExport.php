<?php
namespace App\Exports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InvoicesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $invoices;

    public function __construct($invoices)
    {
        $this->invoices = $invoices;
    }

    public function collection()
    {
        return $this->invoices;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Broker Code',
            'Invoice No',
            'Invoice Date',
            'Due Date',
            'Customer Name',
            'Amount',
            'Currency',
            'Status',
        ];
    }

    public function map($invoice): array
    {

        return [
            $invoice->id,
            $invoice->broker?->code,
            $invoice->invoice_no,
            $invoice->created_at ? Carbon::parse($invoice->created_at)->format('Y-m-d') : 'N/A',
            $invoice->due_date ? Carbon::parse($invoice->due_date)->format('Y-m-d') : 'N/A',
            $invoice->customer_name,
            $invoice->amount,
            $invoice->currency,
            $invoice->status,
        ];
    }
}
