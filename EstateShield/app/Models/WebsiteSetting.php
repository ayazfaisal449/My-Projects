<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    use HasFactory;
    protected $fillable = [
        'updated_by',
        'address',
        'phone',
        'email',
        'copyright',
        'logo',
        'logo_footer',
        'fav_icon',
    ];
     // Relationships
     public function updatedBy()
     {
         return $this->belongsTo(User::class);
     }
}
