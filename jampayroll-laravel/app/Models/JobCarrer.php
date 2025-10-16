<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JobCarrer extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'created_by',
        'job_title',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
