<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HotelEmailRequest extends Mailable
{
    use Queueable, SerializesModels;

    public $hotel;
    public $booking;
    public $selectedRooms;
    public $selectedDates;

    /**
     * Create a new message instance.
     */
    public function __construct($hotel, $booking, $selectedRooms, $selectedDates)
    {
        $this->hotel = $hotel;
        $this->booking = $booking;
        $this->selectedRooms = $selectedRooms;
        $this->selectedDates = $selectedDates;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Hotel Booking Request - ' . $this->hotel->hotel->name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.hotel-request',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}