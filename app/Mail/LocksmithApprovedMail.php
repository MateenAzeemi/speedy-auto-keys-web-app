<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LocksmithApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $locksmith;

    /**
     * Create a new message instance.
     */
    public function __construct($locksmith)
    {
        $this->locksmith = $locksmith;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Your Locksmith Account Has Been Approved')
            ->view('emails.locksmith-approved') // Ensure this Blade file exists
            ->with([
                'name' => $this->locksmith->name,
                'email' => $this->locksmith->email,
            ]);
    }
}
