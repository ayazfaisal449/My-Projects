<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoomTypeTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_type_id',
        'language_id',
        'name',
        'description'
    ];

    /**
     * Get the room type that owns this translation
     */
    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    /**
     * Get the language for this translation
     */
    public function language()
    {
        return $this->belongsTo(Language::class);
    }
}