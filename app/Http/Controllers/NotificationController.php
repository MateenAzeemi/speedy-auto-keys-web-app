<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function markAsRead(Request $request)
    {
        $notification = Auth::user()->notifications()->find($request->notification_id);

        if ($notification) {
            $notification->markAsRead(); // Marks the notification as read
        }

        return response()->json(['success' => true]);
    }
}
