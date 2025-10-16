<?php
namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'               => $this->id,
            'invoice_id'       => $this->invoice_id,
            'payment_date'     => Carbon::parse($this->payment_date)->format('Y-m-d'),
            'amount'           => $this->amount,
            'status'           => $this->status,
            'factoring_fee'    => $this->factoring_fee,
            'advance_received' => $this->advance_received,
            'final_amount'     => $this->final_amount,
            'created_at'       => Carbon::parse($this->created_at)->format('Y-m-d H:i'),
            'updated_at'       => Carbon::parse($this->updated_at)->format('Y-m-d H:i'),
            'factoring_amount' => $this->total_factoring_fee,
            'pending_amount'   => $this->calculatePendingAmount(),
            'invoice'          => [
                'invoice_no'    => $this->invoice->invoice_no,
                'amount'        => $this->invoice->amount,
                'customer_name' => $this->invoice->customer_name,
                'broker'        => [
                    'id'   => $this->invoice->broker->id,
                    'name' => $this->invoice->broker->name,
                    'code' => $this->invoice->broker->code,
                ],
            ],
        ];
    }

    protected function calculatePendingAmount()
    {
        if ($this->status === 'paid') {
            $pendingAmount = 0;
        } else {
            $pendingAmount = $this->pending_amount - $this->pending_factoring_fee;
        }

        return $pendingAmount;
    }
}
