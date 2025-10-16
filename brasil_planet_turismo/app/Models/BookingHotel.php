<?php

namespace App\Models;

use App\Models\Hotel;
use App\Models\TripBookingPersonRoom;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookingHotel extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['booking_id', 'hotel_id', 'check_in_date', 'check_out_date', 'extra_charges', 'special_discount', 'extra_charges_comments', 'special_discount_comments', 'override_rooming_list', 'status'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function bookingHotelNotes()
    {
        return $this->hasMany(BookingHotelNote::class);
    }

    public function personRooms()
    {
        return $this->hasMany(TripBookingPersonRoom::class, 'booking_hotel_id');
    }

    public function rooms()
    {
        return $this->hasMany(BookingHotelRoom::class);
    }

    /**
     * Get the number of rooms for this hotel booking
     */
    public function getNumberOfRoomsAttribute()
    {
        return $this->rooms()->count();
    }
}
