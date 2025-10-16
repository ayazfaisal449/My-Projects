<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceDetailTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_detail_id',
        'language_id',
        'short_description',
        'detailed_description'
    ];

    /**
     * Get the service detail that owns the translation.
     */
    public function serviceDetail()
    {
        return $this->belongsTo(ServiceDetail::class);
    }

    /**
     * Get the language that owns the translation.
     */
    public function language()
    {
        return $this->belongsTo(Language::class);
    }
}