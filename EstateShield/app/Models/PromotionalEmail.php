<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromotionalEmail extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'temp_id',
        'email',
        'is_allowed',
    ];
}
