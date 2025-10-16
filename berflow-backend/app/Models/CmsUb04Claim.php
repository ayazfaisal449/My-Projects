<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsUb04Claim extends Model
{
    protected $table = 'billing_manual_claim_ub04';

    protected $guarded = ['id'];

    protected $casts = [
        'line_items'               => 'array',
        'patient_dob'              => 'date',
        'statement_from_date'      => 'date',
        'statement_through_date'   => 'date',
        'admission_date'           => 'date',
        'occurrence_date_31'       => 'date',
        'occurrence_date_32'       => 'date',
        'occurrence_date_34'       => 'date',
        'occurrence_from_35'       => 'date',
        'occurrence_through_35'    => 'date',
        'occurrence_from_37'       => 'date',
        'occurrence_through_37'    => 'date',
        'principal_procedure_date' => 'date',
        'other_procedure_date_a'   => 'date',
        'other_procedure_date_b'   => 'date',
        'other_procedure_date_c'   => 'date',
        'other_procedure_date_d'   => 'date',
        'other_procedure_date_e'   => 'date',

    ];

    // Mutator for line items
    public function setLineItemsAttribute($value)
    {
        if (is_array($value)) {
            $processed = array_map(function ($item) {
                return [
                    'rev_code'            => $item['rev_code'] ?? null,
                    'description'         => $item['description'] ?? null,
                    'hcpcs_code'          => $item['hcpcs_code'] ?? null,
                    'service_date'        => $item['service_date'] ?? null,
                    'service_units'       => $item['service_units'] ?? 1,
                    'total_charges'       => $item['total_charges'] ?? 0,
                    'non_covered_charges' => $item['non_covered_charges'] ?? 0,
                ];
            }, $value);

            $this->attributes['line_items'] = json_encode(array_values($processed));
        } else {
            // fallback in case string or already-encoded JSON is passed
            $this->attributes['line_items'] = $value;
        }
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function insuranceProvider()
    {
        return $this->belongsTo(PatientInsurance::class);
    }
    public function lineItems()
    {
        return $this->hasMany(BillingManualClaimUb04LineItem::class, 'claim_id');
    }

}
