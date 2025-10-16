<?php

namespace App\Models;

use App\Models\Booking;
use App\Models\RoomType;
use App\Models\RoomCategory;
use App\Models\BookingPerson;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @method static where(string $string, mixed $trip_id)
 */
class TripBookingPersonRoom extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['booking_person_id', 'booking_room_type_id', 'booking_room_category_id', 'booking_hotel_id', 'booking_id', 'trip_id'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function person()
    {
        return $this->belongsTo(BookingPerson::class, 'booking_person_id');
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'booking_room_type_id');
    }
    public function roomCategory()
    {
        return $this->belongsTo(RoomCategory::class, 'booking_room_category_id');
    }
}
