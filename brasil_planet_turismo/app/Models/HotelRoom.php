<?php

namespace App\Models;

use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\HotelPeriod;
use App\Models\RoomCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HotelRoom extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['hotel_id', 'room_type_id', 'room_category_id', 'price', 'extra', 'discount_type', 'hotel_period_id'];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function type()
    {
        return $this->hasOne(RoomType::class, 'id', 'room_type_id');
    }

    public function category()
    {
        return $this->hasOne(RoomCategory::class, 'id', 'room_category_id');
    }

    public function hotelPeriod()
    {
        return $this->belongsTo(HotelPeriod::class, 'hotel_period_id');
    }
}
