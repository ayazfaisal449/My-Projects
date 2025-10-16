<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PayType extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'created_by',
        'pay_type',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function compensations(): HasMany 
    {
        $this->hasMany(EmployeeCompensation::class,'pay_type_id');    
    }
}
