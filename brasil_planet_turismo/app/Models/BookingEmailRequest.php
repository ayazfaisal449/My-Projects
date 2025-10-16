<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookingEmailRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'type',
        'item_id',
        'selected_items',
        'status',
        'email_content',
        'recipient_email',
        'sent_at'
    ];

    protected $casts = [
        'selected_items' => 'array',
        'sent_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function hotel()
    {
        return $this->belongsTo(BookingHotel::class, 'item_id');
    }

    public function service()
    {
        return $this->belongsTo(BookingService::class, 'item_id');
    }
}