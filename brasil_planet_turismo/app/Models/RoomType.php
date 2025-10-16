<?php

namespace App\Models;

use App\Models\Hotel;
use App\Models\HotelRoom;
use App\Models\RoomCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoomType extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'icon', 'max_guests', 'added_by'];

    public function hotels()
    {
        return $this->belongsToMany(Hotel::class, 'hotel_room_types');
    }

    public function room()
    {
        return $this->belongsTo(HotelRoom::class);
    }


    /**
     * Get all translations for this room type
     */
    public function translations()
    {
        return $this->hasMany(RoomTypeTranslation::class);
    }

    /**
     * Get translation for a specific language
     */
    public function translation($languageId)
    {
        return $this->translations()->where('language_id', $languageId)->first();
    }

    /**
     * Get translation for a specific language code
     */
    public function translationByCode($languageCode)
    {
        $language = Language::where('code', $languageCode)->first();
        if (!$language) {
            return null;
        }
        return $this->translation($language->id);
    }

    /**
     * Get the name in a specific language with fallback
     */
    public function getTranslatedName($languageCode = null)
    {
        if (!$languageCode) {
            $languageCode = 'en-US'; // Default fallback
        }

        $translation = $this->translationByCode($languageCode);
        
        if ($translation) {
            return $translation->name;
        }

        // Fallback to default language or original name
        $defaultTranslation = $this->translationByCode('en-US');
        return $defaultTranslation ? $defaultTranslation->name : $this->name;
    }

    /**
     * Get the description in a specific language with fallback
     */
    public function getTranslatedDescription($languageCode = null)
    {
        if (!$languageCode) {
            $languageCode = 'en-US'; // Default fallback
        }

        $translation = $this->translationByCode($languageCode);
        
        if ($translation) {
            return $translation->description;
        }

        // Fallback to default language
        $defaultTranslation = $this->translationByCode('en-US');
        return $defaultTranslation ? $defaultTranslation->description : null;
    }

    public function getIconUrlAttribute()
    {
        if ($this->icon) {
            return asset('portal/assets/images/room-types/' . $this->icon);
        }
        return asset('portal/assets/images/room-type-default.png');
    }
}
