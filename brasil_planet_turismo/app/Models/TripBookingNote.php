<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TripBookingNote extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['booking_notes', 'booking_id', 'trip_id'];
}
