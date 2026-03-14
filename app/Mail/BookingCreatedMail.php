<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingCreatedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Appointment $appointment,
        public string $recipientType = 'customer' // 'customer' or 'provider'
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New Appointment Booking – BookEase');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.booking-created', with: [
            'appointment'   => $this->appointment,
            'recipientType' => $this->recipientType,
        ]);
    }
}
