<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookingHotelRoomPerson extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'booking_hotel_room_persons';
    
    protected $fillable = [
        'booking_hotel_room_id', 'person_id'
    ];

    public function bookingHotelRoom()
    {
        return $this->belongsTo(BookingHotelRoom::class);
    }

    public function person()
    {
        return $this->belongsTo(BookingPerson::class, 'person_id');
    }
}
