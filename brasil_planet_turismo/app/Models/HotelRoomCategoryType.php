<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HotelRoomCategoryType extends Model
{
    use HasFactory;

    protected $table = 'hotel_room_category_types';

    protected $fillable = [
        'hotel_id',
        'room_category_id',
        'room_type_id',
    ];

    /**
     * Get the hotel that owns this relationship
     */
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    /**
     * Get the room category
     */
    public function roomCategory()
    {
        return $this->belongsTo(RoomCategory::class);
    }

    /**
     * Get the room type
     */
    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }
}