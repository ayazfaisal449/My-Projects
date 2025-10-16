<?php

namespace App\Models;

use App\Models\Service;
use App\Models\ServiceAgenda;
use App\Models\ServicePeriod;
use App\Models\ServicePeriodPrice;
use App\Models\CarType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class ServiceDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['status', 'service_agenda_id', 'vehicle_type_id', 'max_capacity', 'added_by', 'service_id'];

    public function getVehicleIcon(): string
    {
        $vehicleIcon = $this?->vehicle_icon ?? null;
        $picturePath = public_path("portal/assets/upload/Services/{$vehicleIcon}");

        if (!empty($vehicleIcon) && File::exists($picturePath)) {
            return asset("portal/assets/upload/Services/{$vehicleIcon}");
        }

        return asset('portal/assets/images/vehicle.png');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function periods()
    {
        return $this->belongsToMany(ServicePeriod::class, 'service_detail_service_period');
    }

    public function agenda()
    {
        return $this->belongsTo(ServiceAgenda::class, 'id');
    }

    public function vehicleType()
    {
        return $this->belongsTo(CarType::class, 'vehicle_type_id');
    }

    /**
     * Get all translations for this service detail.
     */
    public function translations()
    {
        return $this->hasMany(ServiceDetailTranslation::class);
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
     * Get translated short description for a language.
     */
    public function getTranslatedShortDescription($languageCode = null)
    {
        $translation = $languageCode ? $this->translationByCode($languageCode) : $this->translations()->first();
        return $translation ? $translation->short_description : '';
    }

    /**
     * Get translated detailed description for a language.
     */
    public function getTranslatedDetailedDescription($languageCode = null)
    {
        $translation = $languageCode ? $this->translationByCode($languageCode) : $this->translations()->first();
        return $translation ? $translation->detailed_description : '';
    }

    // public function price()
    // {
    //     return $this->hasManyThrough(ServicePeriodPrice::class, ServicePeriod::class);
    // }

    public function getPriceInfoForDate(Carbon $date): ?object
    {
        $activePeriod = null;

        foreach ($this->periods()->orderBy('from')->get() as $period) {
            $periodFrom = Carbon::parse($period->from);
            $periodTo = Carbon::parse($period->to);
            if ($date->betweenIncluded($periodFrom, $periodTo)) {
                $activePeriod = $period;
                break;
            }
        }

        if (!$activePeriod) {
            return null;
        }

        $periodPriceEntry = ServicePeriodPrice::where('service_detail_id', $this->id)->where('period_id', $activePeriod->id)->first();

        if ($periodPriceEntry) {
            return (object) ['price' => $periodPriceEntry->price, 'extra' => $periodPriceEntry->extra ?? 0];
        } elseif (isset($activePeriod->price)) {
            return (object) ['price' => $activePeriod->price, 'extra' => $activePeriod->extra ?? 0];
        }

        return null;
    }
}
