<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Nurse extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'gender',
        'services',
        'department',
        'experience',
        'qualification',
        'specialty_area_of_services',
        'contact',
        'street_address',
        'city',
        'state',
        'zip_code',
        'added_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
    public function hospital()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
