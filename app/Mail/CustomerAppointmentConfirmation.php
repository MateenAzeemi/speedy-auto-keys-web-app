<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomerAppointmentConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $customer;
    public $appointment;
    public $product;

    /**
     * Create a new message instance.
     */
    public function __construct($customer, $appointment = null, $product = null)
    {
        $this->customer = $customer;
        $this->appointment = $appointment;
        $this->product = $product;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Your Order Details')
            ->view('emails.customer-appointment')
            ->with([
                'customer' => $this->customer,
                'appointment' => $this->appointment,
                'product' => $this->product,
            ]);
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
