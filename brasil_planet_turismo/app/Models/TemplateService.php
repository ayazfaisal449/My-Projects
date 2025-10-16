<?php

namespace App\Models;

use App\Models\Service;
use App\Models\Template;
use Illuminate\Database\Eloquent\Model;
use App\Models\TemplateServiceDescription;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TemplateService extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['template_id', 'service_id', 'service_type', 'service_date', 'service_time', 'service_price', 'service_voucher_text'];

    public function template()
    {
        return $this->belongsTo(Template::class);
    }

    public function descriptions()
    {
        return $this->hasMany(TemplateServiceDescription::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
