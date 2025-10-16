<?php

namespace App\Models;

use App\Models\City;
use App\Models\State;
use App\Models\RoomType;
use App\Models\HotelRoom;
use App\Models\HotelPeriod;
use App\Models\RoomCategory;
use App\Models\HotelRoomCategoryType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @method static find(mixed $hotel_id)
 */
class Hotel extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['payment_method_id', 'name', 'emails', 'contact_no', 'hotel_website', 'image', 'country_id', 'city_id', 'state_id', 'address', 'check_in_time', 'check_out_time', 'Notes', 'add_ons', 'payment', 'allow_access', 'status', 'pix_code', 'account_detail', 'added_by'];

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    // public function roomCategories()
    // {
    //     return $this->belongsToMany(RoomCategory::class, 'hotel_room_categories');
    // }

    // public function roomTypes()
    // {
    //     return $this->belongsToMany(RoomType::class, 'hotel_room_types');
    // }

    public function roomCategories()
    {
        return $this->belongsToMany(RoomCategory::class, 'hotel_room_categories', 'hotel_id', 'room_category_id');
    }

    public function roomTypes()
    {
        return $this->belongsToMany(RoomType::class, 'hotel_room_types', 'hotel_id', 'room_type_id');
    }

    /**
     * Get the room category-type relationships for this hotel
     */
    public function roomCategoryTypes()
    {
        return $this->hasMany(HotelRoomCategoryType::class);
    }

    /**
     * Get room types grouped by category for this hotel
     */
    public function getRoomTypesByCategory()
    {
        return $this->roomCategoryTypes()
            ->with(['roomCategory', 'roomType'])
            ->get()
            ->groupBy('room_category_id')
            ->map(function ($items) {
                return [
                    'category' => $items->first()->roomCategory,
                    'types' => $items->pluck('roomType')
                ];
            });
    }

    public function periods()
    {
        return $this->hasMany(HotelPeriod::class);
    }

    public function rooms()
    {
        return $this->hasMany(HotelRoom::class);
    }

    public function hotelRooms()
    {
        return $this->hasMany(HotelRoom::class, 'hotel_id', 'id');
    }

    public function getImageUrlAttribute()
    {
        if ($this->image && file_exists(public_path("portal/assets/upload/hotel-images/{$this->image}"))) {
            return asset("portal/assets/upload/hotel-images/{$this->image}");
        }
        return asset('portal/assets/images/hotel-1.png'); // Default hotel image
    }

    public function bookingHotels()
    {
        return $this->hasMany(BookingHotel::class);
    }

    /**
     * Get room categories that are available in a specific period
     */
    public function getRoomCategoriesForPeriod($periodId)
    {
        return $this->rooms()
            ->where('hotel_period_id', $periodId)
            ->with('category')
            ->get()
            ->pluck('category')
            ->unique('id')
            ->values();
    }

    /**
     * Get room types for a specific category in a specific period
     */
    public function getRoomTypesForCategoryInPeriod($categoryId, $periodId)
    {
        return $this->rooms()
            ->where('hotel_period_id', $periodId)
            ->where('room_category_id', $categoryId)
            ->with('type')
            ->get()
            ->pluck('type')
            ->unique('id')
            ->values();
    }
}
