<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserBusinessInformation extends Model
{
    protected $fillable = [
        'business_name',
        'type',
        'address',
        'city',
        'state',
        'zip_code',
        'country',
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
