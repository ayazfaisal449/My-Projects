<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CalendlyEvent extends Model
{
    use HasFactory,SoftDeletes;
    protected $fillable = [
        'event_type',
        'start_time',
        'end_time',
        'event_url',
    ];
}
