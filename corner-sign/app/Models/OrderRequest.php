<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderRequest extends Model
{
    //
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_id',
        'driver_id',
        'request_status',
        'status',
        'tip',
        'rating',
        'comments',
        'accepted_at',
        'order_type',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function userinfo()
    {
        return $this->belongsTo(related: UserDetail::class);
    }
    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id', 'id');
    }

}
