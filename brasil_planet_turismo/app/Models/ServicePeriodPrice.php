<?php

namespace App\Models;

use App\Models\ServiceDetail;
use App\Models\ServicePeriodPrice;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServicePeriodPrice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['period_id', 'service_detail_id', 'price', 'extra', 'percentage', 'added_by'];

    public function period()
    {
        return $this->belongsTo(ServicePeriod::class);
    }

    public function serviceDetail()
    {
        return $this->belongsTo(ServiceDetail::class);
    }
}
