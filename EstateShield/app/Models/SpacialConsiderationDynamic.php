<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpacialConsiderationDynamic extends Model
{
    use HasFactory;
    protected $fillable = [
        'consderation_question',
        'consderation_option',
        'consideration_id',
        'user_id',
    ];
}
