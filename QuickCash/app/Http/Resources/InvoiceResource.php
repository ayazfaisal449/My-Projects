<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    public function toArray($request)
    {
        // Default values when payment is not loaded
        $paymentData = [
            'advance_received'    => 0,
            'pending_amount'      => 0,
            'total_factoring_fee' => 0,
            'final_amount'        => 0,
            'total_payment'       => 0,

        ];

        // Calculate payment values if payment is loaded
        if ($this->relationLoaded('payment') && $this->payment) {
            $pendingAmount = $this->payment->status === 'paid'
            ? 0
            : $this->payment->pending_amount - ($this->payment->pending_factoring_fee ?? 0);

            $totalPayment = ($this->payment->final_amount ?? 0) + ($this->payment->advance_received ?? 0);

            $paymentData = [
                'advance_received'    => $this->payment->advance_received ?? 0,
                'pending_amount'      => $pendingAmount,
                'total_factoring_fee' => $this->payment->total_factoring_fee ?? 0,
                'final_amount'        => $this->payment->final_amount ?? 0,
                'total_payment'       => $totalPayment,

            ];
        }

        return [
            'id'             => $this->id,
            'invoice_no'     => $this->invoice_no,
            'broker'         => [
                'id'   => $this->broker->id,
                'name' => $this->broker->name,
                'code' => $this->broker->code,
            ],
            'due_date'       => \Carbon\Carbon::parse($this->due_date)->format('Y-m-d'),
            'customer_name'  => $this->customer_name,
            'customer_email' => $this->customer_email,
            'customer_phone' => $this->customer_phone,
            'amount'         => $this->amount,
            'currency'       => $this->currency,
            'note'           => $this->note,
            'status'         => $this->status,
            'created_at'     => $this->created_at->toDateTimeString(),
            'updated_at'     => $this->updated_at->toDateTimeString(),
            'documents'      => DocumentResource::collection($this->whenLoaded('documents')),

            // Payment data (will use defaults if not loaded)
            'payment'        => $paymentData,
        ];
    }
}
