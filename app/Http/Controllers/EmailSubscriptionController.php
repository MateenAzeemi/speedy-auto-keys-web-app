<?php

namespace App\Http\Controllers;

use App\Mail\LocksmithApprovedMail;
use App\Mail\SubscriptionConfirmation;
use App\Mail\SubscriptionNotification;
use Illuminate\Http\Request;
use App\Models\EmailSubscription;
use Illuminate\Support\Facades\Mail;

class EmailSubscriptionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:email_subscriptions,email',
        ]);

        // Store the email in the database
        EmailSubscription::create(['email' => $request->email]);

        // Send confirmation email to the subscriber
        Mail::to($request->email)->send(new SubscriptionConfirmation($request->email));

        // Send notification email to admin (your email)
        Mail::to('customerservice@speedyautokeys.com')->send(new SubscriptionNotification($request->email));

        return redirect()->route('comingsoon')->with('success', 'Subscription successful! Check your email.');
    }
}
