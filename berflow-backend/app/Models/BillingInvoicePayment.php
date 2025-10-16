<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillingInvoicePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'bank_name',
        'account_number',
        'routing_number',
    ];

    public function invoice()
    {
        return $this->belongsTo(BillingInvoice::class, 'invoice_id');
    }
}
