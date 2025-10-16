<?php

namespace App\Models;

use App\Models\Service;
use App\Models\ServiceAgenda;
use App\Models\ServiceDetail;
use App\Models\ServicePeriodPrice;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServicePeriod extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'from', 'to', 'price', 'extra', 'percentage', 'added_by'];

    public function serviceDetails()
    {
        return $this->belongsToMany(ServiceDetail::class, 'service_detail_service_period');
    }

    public function price()
    {
        return $this->hasMany(ServicePeriodPrice::class, 'period_id');
    }
}
