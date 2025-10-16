<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookingHotelRoom extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_hotel_id', 'hotel_name', 'room_category_id', 'room_type_id', 'is_custom',
        'base_price', 'extra_charges', 'special_discount', 'total_price'
    ];

    public function bookingHotel()
    {
        return $this->belongsTo(BookingHotel::class);
    }

    public function roomCategory()
    {
        return $this->belongsTo(RoomCategory::class);
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function persons()
    {
        return $this->hasMany(BookingHotelRoomPerson::class);
    }
}
