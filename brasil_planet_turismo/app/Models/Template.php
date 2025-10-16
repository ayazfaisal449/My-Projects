<?php

namespace App\Models;

use App\Models\TemplateService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Template extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['departure_date', 'end_date', 'departure_time', 'status', 'added_by'];

    public function services()
    {
        return $this->hasMany(TemplateService::class);
    }
}
