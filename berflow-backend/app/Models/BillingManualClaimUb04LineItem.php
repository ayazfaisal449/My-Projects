<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillingManualClaimUb04LineItem extends Model
{
    use HasFactory;

    protected $table = 'billing_manual_claim_ub04_line_items';

    protected $fillable = [
        'claim_id',
        'rev_code',
        'description',
        'hcpcs_code',
        'service_date',
        'service_units',
        'total_charges',
        'non_covered_charges',
        'line_number',
        'modifier',
    ];

    public function claim()
    {
        return $this->belongsTo(CmsUb04Claim::class, 'claim_id');
    }
}
