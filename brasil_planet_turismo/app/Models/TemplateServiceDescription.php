<?php

namespace App\Models;

use App\Models\TemplateService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TemplateServiceDescription extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['template_service_id', 'description'];

    public function service()
    {
        return $this->belongsTo(TemplateService::class);
    }
}
