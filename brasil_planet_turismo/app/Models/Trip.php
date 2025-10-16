<?php

namespace App\Models;

use App\Models\Itinerary;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Trip extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['trip_name', 'no_of_persons', 'trip_start_date', 'trip_end_date', 'first_contact_date', 'trip_confirmation_date', 'itinerary_id', 'stats', 'notes', 'customer_notes', 'staff_member_id', 'status', 'added_by'];

    public function itineraryInfo($id)
    {
        return Itinerary::find($id);
    }

    public function categoryInfo($id)
    {
        return RoomCategory::find($id);
    }

    public function roomTypeInfo($id)
    {
        return RoomType::find($id);
    }

    public function personInfo($id)
    {
        return BookingPerson::find($id);
    }

    public function howKnowAboutUsInfo()
    {
        return $this->belongsTo(HowKnowAboutUs::class, 'how_know_about_us_id');
    }

    public function bookingServiceInfo()
    {
        return $this->hasMany(BookingService::class, 'trip_id');
    }

    public function itinerary()
    {
        return $this->belongsTo(Itinerary::class);
    }

    public function booking()
    {
        return $this->hasOne(Booking::class);
    }

    public function staffMember()
    {
        return $this->belongsTo(User::class, 'staff_member_id');
    }

    /**
     * Get the itinerary IDs associated with the trip.
     * itinerary_id is expected to be a JSON string or an array of IDs.
     *
     * @return int[]
     */
    public function getItineraryIds(): array
    {
        if (empty($this->itinerary_id)) {
            return [];
        }

        $ids = is_array($this->itinerary_id) ? $this->itinerary_id : json_decode($this->itinerary_id, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($ids)) {
            return array_map('intval', array_filter($ids, 'is_numeric'));
        }

        return []; // Return empty array if not a valid JSON array string or already an array
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'Confirmed');
    }
}
