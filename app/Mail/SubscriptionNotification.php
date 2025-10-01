<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubscriptionNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $subscriberEmail;

    public function __construct($subscriberEmail)
    {
        $this->subscriberEmail = $subscriberEmail;
    }

    public function build()
    {
        return $this->subject('New Subscription Alert 🚀')
            ->html('
                <div style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">
                    <div style="max-width: 600px; background: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);">
                        <h2 style="color: #333;">🚀 New Subscription Alert!</h2>
                        <p style="font-size: 16px; color: #555;">A new user has subscribed for the launch:</p>
                        <p style="font-size: 18px; font-weight: bold; color: #2d89e5;">' . $this->subscriberEmail . '</p>
                        <hr style="border: none; border-top: 1px solid #ddd;">
                        <p style="color: #777; font-size: 14px;">Stay tuned for more updates! 🎉</p>
                    </div>
                </div>
            ');
    }
}
