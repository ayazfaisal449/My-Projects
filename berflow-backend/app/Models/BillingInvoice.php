<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillingInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'invoice_number',
        'company_name',
        'company_address',
        'company_address1',
        'company_tel',
        'company_email',
        'client_tel',
        'client_address',
        'client_email',
        'date_of_issue',
        'due_date',
        'subtotal',
        'discount',
        'tax',
        'total_due',
        'user_id',
    ];

    public function items()
    {
        return $this->hasMany(BillingInvoiceItem::class, 'invoice_id');
    }

    public function payment()
    {
        return $this->hasOne(BillingInvoicePayment::class, 'invoice_id');
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
