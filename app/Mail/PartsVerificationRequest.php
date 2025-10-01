<?php

namespace App\Mail;

use App\Models\PartsVerification;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PartsVerificationRequest extends Mailable
{
    use Queueable, SerializesModels;

    public $verification;

    public function __construct(PartsVerification $verification)
    {
        $this->verification = $verification;
    }

    public function build()
    {
        return $this->subject('New Parts Verification Request')
            ->view('emails.parts_verification');
    }
}