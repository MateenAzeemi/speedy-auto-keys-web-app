<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminAppointmentConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $appointment, $locksmith, $product;

    public function __construct($appointment = null, $locksmith = null, $product = null)
    {
        $this->appointment = $appointment;
        $this->locksmith = $locksmith;
        $this->product = $product;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Order Notification - Admin'
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-appointment',
            with: [
                'appointment' => $this->appointment,
                'locksmith' => $this->locksmith,
                'product' => $this->product,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments(): array
    {
        return [];
    }
}
