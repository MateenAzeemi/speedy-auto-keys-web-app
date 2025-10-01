<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\LocksmithAppointment;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\LocksmithProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;


class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        // Ensure user is authenticated
        if (!Auth::guard('api')->check()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 401);
        }

        // Validate request
        $request->validate([
            'locksmith_id' => [
                'required',
                function ($attribute, $value, $fail) {
                    $profile = LocksmithProfile::find($value);
                    if (!$profile) {
                        $fail('The selected locksmith profile does not exist.');
                    }
                }
            ],
            'order_id' => 'required|integer|exists:orders,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|date_format:H:i:s',
            'location' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        try {
            $appointment = Appointment::create([
                'locksmith_id' => $request->locksmith_id, // from locksmith_profiles.id
                'order_id' => $request->order_id,
                'appointment_date' => $request->appointment_date,
                'appointment_time' => $request->appointment_time,
                'location' => $request->location,
                'notes' => $request->notes,
                'customer_id' => Auth::guard('api')->id(),
                'status' => 'pending',
            ]);



            return response()->json([
                'status' => 'pending',
                'data' => $appointment,
                'message' => 'Appointment created successfully'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create appointment: ' . $e->getMessage()
            ], 500);
        }
    }
}
