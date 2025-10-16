<?php

namespace App\Models;

use App\Models\Booking;
use App\Models\TripBookingPersonRoom;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookingPerson extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['person_name', 'person_dob', 'person_passport_no', 'person_room_id', 'trip_id', 'booking_id'];

    protected $table = 'booking_persons';

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function rooms()
    {
        return $this->hasMany(TripBookingPersonRoom::class);
    }

    // public function room()
    // {
    //     return $this->belongsTo(HotelRoom::class, 'person_room_id');
    // }
}
