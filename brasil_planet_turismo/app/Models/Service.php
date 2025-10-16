<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\City;
use App\Models\State;
use App\Models\User;
use App\Models\CarType;
use App\Models\Supplier;
use App\Models\ServiceDetail;
use App\Models\ServicePeriod;
use App\Models\BookingService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['service_name', 'internal_id', 'service_by', 'status', 'added_by'];

    public function details()
    {
        return $this->hasMany(ServiceDetail::class);
    }

    public function city()
    {
        return $this->hasOne(City::class, 'id', 'city_id');
    }

    public function state()
    {
        return $this->hasOne(State::class, 'id', 'belonging_state_id');
    }

    // public function suppliers()
    // {
    //     return $this->belongsToMany(Supplier::class, 'supplier_service');
    // }

    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class, 'supplier_service')->withPivot('supplier_id', 'service_id');
    }

    public function bookingServices()
    {
        return $this->hasMany(BookingService::class, 'services_id');
    }

    public function carType()
    {
        return $this->hasOne(CarType::class, 'id', 'car_type_id');
    }

    public function addedByUser()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function getActivePeriodPriceForDate($dateInput = null): float
    {
        $dateToUse = $dateInput ? Carbon::parse($dateInput) : Carbon::now();

        $serviceDetail = $this->details()->first();

        if (!$serviceDetail) {
            return 0.0;
        }

        $priceInfo = $serviceDetail->getPriceInfoForDate($dateToUse);

        if ($priceInfo) {
            return (float) ($priceInfo->price ?? 0) + (float) ($priceInfo->extra ?? 0);
        }

        return 0.0;
    }

    public function getTotalAmountAttribute(): float
    {
        return $this->getActivePeriodPriceForDate();
    }
}
