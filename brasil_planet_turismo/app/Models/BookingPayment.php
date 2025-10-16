<?php

namespace App\Models;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookingPayment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['date', 'payment_amount_received', 'payment_bank_name', 'payment_account_no', 'booking_id', 'status', 'payment_status', 'payment_method', 'is_scheduled', 'schedule_date', 'added_by'];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
