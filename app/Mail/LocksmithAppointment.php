<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LocksmithAppointment extends Mailable
{
    use Queueable, SerializesModels;

    public $locksmith;
public $appointment;
public $product;
    /**
     * Create a new message instance.
     */
   public function __construct($locksmith, $appointment,$product)
{
    $this->locksmith = $locksmith;
    $this->appointment = $appointment;
    $this->product=$product;
}

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Appointment book')
            ->view('emails.locksmith-appointment') // Ensure this Blade file exists
            ->with([
                'name' => $this->locksmith->contact_name,
                'email' => $this->locksmith->notification_email,
            ]);
    }
}
