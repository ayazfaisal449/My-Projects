<?php
namespace App\Models;

use App\Models\Booking;
use App\Models\Hotel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookingHotelNote extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['booking_hotel_id', 'notes', 'booking_id'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
}
