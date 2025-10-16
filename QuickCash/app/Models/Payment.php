<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'invoice_id',
        'advance_received', // Gross advance amount
        'factoring_fee',    // Percentage (e.g., 3 for 3%)
        'final_amount',     // Gross final payment
        'payment_date',
        'payment_method',
        'company_name',
        'customer_payment_date',
        'bank_reference_number',
        'status',
    ];

    protected $appends = [
        'gross_advance_amount',
        'advance_factoring_fee',
        'pending_amount',
        'pending_factoring_fee',
        'total_factoring_fee',
        'total_client_receivable',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
    public function getPendingFactoringFeeAttribute(): float
    {
        return ($this->pending_amount * $this->factoring_fee) / 100;
    }
    public function getPendingAmountAttribute(): float
    {
        return max(0, $this->invoice->amount - $this->gross_advance_amount);
    }

    public function getGrossAdvanceAmountAttribute(): float
    {
        return $this->advance_received / (1 - ($this->factoring_fee / 100));
    }
    public function getAdvanceFactoringFeeAttribute(): float
    {
        return $this->gross_advance_amount * ($this->factoring_fee / 100);
    }

    public function getTotalFactoringFeeAttribute(): float
    {
        return $this->advance_factoring_fee + $this->pending_factoring_fee;
    }

    public function getTotalClientReceivableAttribute(): float
    {
        return $this->invoice->amount - $this->total_factoring_fee;
    }

}
