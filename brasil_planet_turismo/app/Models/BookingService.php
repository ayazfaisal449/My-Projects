<?php

namespace App\Models;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Supplier;
use App\Models\BookingDetail;
use App\Models\BookingServiceNote;
use App\Models\BookingServiceProviderNote;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookingService extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['trip_id', 'booking_id', 'service_start_date', 'number_of_person', 'destination', 'participants', 'services_id', 'service_time', 'supplier_id', 'price', 'extra_charges', 'special_discount', 'extra_charges_comments', 'special_discount_comments', 'status'];

    protected $casts = [
        'participants' => 'array',
    ];

    public function bookingDetail()
    {
        return $this->belongsTo(BookingDetail::class, 'booking_id');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'services_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function bookingServiceNotes()
    {
        return $this->hasMany(BookingServiceNote::class, 'booking_id', 'booking_id');
    }

    public function bookingServiceProviderNotes()
    {
        return $this->hasMany(BookingServiceProviderNote::class, 'booking_id', 'booking_id');
    }

    public function getTotalAmountAttribute()
    {
        $totalAmount = 0;

        // Basic price calculation for the service
        $totalAmount += $this->price ?? 0;
        $totalAmount += $this->extra_charges ?? 0;

        if ($this->special_discount) {
            $totalAmount -= $this->special_discount;
        }

        // if ($this->service && $this->service_start_date) {
        //     $serviceDetail = $this->service->details()->first();
        //     if ($serviceDetail) {
        //         $activePeriodPrice = $serviceDetail->getActivePeriodPrice($this->service_start_date);
        //         if ($activePeriodPrice) {
        //             $totalAmount = $activePeriodPrice->price + ($activePeriodPrice->extra ?? 0);
        //         }
        //     }
        // }

        return $totalAmount;
    }
}
