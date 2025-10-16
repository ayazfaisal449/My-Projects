<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CarType extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 
        'internal_name', 
        'title', 
        'photos', 
        'logo', 
        'persons_allowed', 
        'added_by'
    ];

    /**
     * Get the logo URL
     */
    public function getLogoUrlAttribute()
    {
        if ($this->logo) {
            return asset('portal/assets/upload/car-type-logos/' . $this->logo);
        }
        return asset('portal/assets/images/vehicle.png');
    }


    /**
     * Get the photos URLs
     */
    public function getPhotosUrlsAttribute()
    {
        if ($this->photos) {
            $photos = json_decode($this->photos, true);
            if (is_array($photos)) {
                return array_map(function($photo) {
                    return asset('portal/assets/upload/vehicle-photos/' . $photo);
                }, $photos);
            }
        }
        return [];
    }

    /**
     * Cast attributes
     */
    protected $casts = [
        'photos' => 'array',
    ];

    /**
     * Get all translations for this car type.
     */
    public function translations()
    {
        return $this->hasMany(CarTypeTranslation::class);
    }

    /**
     * Get translation for a specific language.
     */
    public function translation($languageId)
    {
        return $this->translations()->where('language_id', $languageId)->first();
    }

    /**
     * Get translation by language code.
     */
    public function translationByCode($languageCode)
    {
        $language = Language::where('code', $languageCode)->first();
        return $language ? $this->translation($language->id) : null;
    }

    /**
     * Get translated description for a language.
     */
    public function getTranslatedDescription($languageCode = null)
    {
        $translation = $languageCode ? $this->translationByCode($languageCode) : $this->translations()->first();
        return $translation ? $translation->description : '';
    }
}
