<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ServiceEmailRequest extends Mailable
{
    use Queueable, SerializesModels;

    public $service;
    public $booking;
    public $selectedServices;

    /**
     * Create a new message instance.
     */
    public function __construct($service, $booking, $selectedServices)
    {
        $this->service = $service;
        $this->booking = $booking;
        $this->selectedServices = $selectedServices;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Service Booking Request - ' . $this->service->supplier->name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.service-request',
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