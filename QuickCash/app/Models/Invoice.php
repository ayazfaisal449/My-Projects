<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Invoice extends Model
{
    protected $fillable = [
        'user_id',
        'broker_id',
        'invoice_no', // Keep this in fillable
        'due_date',
        'customer_name',
        'customer_email',
        'customer_phone',
        'amount',
        'currency',
        'note',
        'status',
    ];
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invoice) {
            // Only generate invoice_no if it's not already set
            if (empty($invoice->invoice_no)) {
                // Lock the table for this transaction to prevent race conditions
                $latestInvoice = Invoice::where('user_id', $invoice->user_id)
                    ->lockForUpdate()
                    ->orderBy('invoice_no', 'desc')
                    ->first();

                $invoice->invoice_no = $latestInvoice ? $latestInvoice->invoice_no + 1 : 1;
            }
        });
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable');
    }

    public function broker(): BelongsTo
    {
        return $this->belongsTo(Broker::class, 'broker_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class, 'invoice_id');
    }
}
