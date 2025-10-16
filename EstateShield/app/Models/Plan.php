<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'amount',
        'details',
        'plan_duration',
        'plan_type',
        'price_id',
        'payment_months',
        'status',
    ];
    use HasFactory;
    public function user(){
        return $this->belongsTo(User::class, 'package_id', 'id');
    }

    public function Subscription(){
        return $this->belongsTo(Subscription::class);
    }
}
