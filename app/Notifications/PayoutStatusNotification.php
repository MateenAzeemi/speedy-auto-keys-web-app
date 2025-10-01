<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class PayoutStatusNotification extends Notification
{
    use Queueable;

    protected $status;
    protected $amount;

    public function __construct($status, $amount)
    {
        $this->status = $status;
        $this->amount = $amount;
    }

    public function via($notifiable)
    {
        return ['database']; // Store in database for in-app notifications
    }

    public function toArray($notifiable)
    {
        return [
            'message' => "Your payout request of $$this->amount has been {$this->status}.",
            'status' => $this->status,
        ];
    }
}
