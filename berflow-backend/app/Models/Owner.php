<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Owner extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'user_id',
        'dob_day',
        'dob_month',
        'dob_year',
        'phone_number',
        'your_location',
        'gender',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function getFormattedBirthDateAttribute()
    {
        if ($this->dob_month && $this->dob_day && $this->dob_year) {
            return \Carbon\Carbon::createFromDate(
                $this->dob_year,
                $this->dob_month,
                $this->dob_day
            )->format('F j, Y');
        }
        return null;
    }
}
