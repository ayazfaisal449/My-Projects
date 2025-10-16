<?php

namespace App\Models;

use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\HotelRoom;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoomCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'added_by'];

    public function hotels()
    {
        return $this->belongsToMany(Hotel::class, 'hotel_room_categories');
    }

    public function room()
    {
        return $this->belongsTo(HotelRoom::class);
    }

}
