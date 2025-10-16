<?php

namespace App\Models;

use App\Models\BookingDetail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookingServiceProviderNote extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['booking_id', 'notes'];

    public function bookingDetail()
    {
        return $this->belongsTo(BookingDetail::class, 'booking_id');
    }

    public function bookingService()
    {
        return $this->belongsTo(BookingService::class, 'booking_id', 'booking_id');
    }
}
