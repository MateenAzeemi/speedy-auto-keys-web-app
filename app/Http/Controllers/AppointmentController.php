<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function locksmithAppointments()
    {
        if (Auth::user()->role !== 'locksmith') {
            return redirect()->route('dashboard')->with('error', 'Unauthorized access.');
        }

        $locksmithProfileId = Auth::user()->locksmithProfile->id ?? null;

        if (!$locksmithProfileId) {
            return redirect()->route('dashboard')->with('error', 'No locksmith profile found.');
        }

    $appointments = Appointment::where('locksmith_id', $locksmithProfileId)
    ->with(['order.product']) // each appointment → order → product
    ->orderBy('created_at', 'desc')
    ->get();

 

        return view('content.locksmith.appointments.index', compact('appointments'));
    }


public function updateStatus(Request $request, Appointment $appointment)
{
    $locksmithProfileId = Auth::user()->locksmithProfile->id ?? null;

    if (!$locksmithProfileId || $appointment->locksmith_id !== $locksmithProfileId) {
        return redirect()->back()->with('error', 'Unauthorized action.');
    }

    // Case 1: Confirm button pressed
    if ($request->has('status')) {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $appointment->status = $request->status;
        $appointment->save();

        return redirect()->back()->with('success', 'Appointment status updated successfully.');
    }

    // Case 2: Update button pressed
    if ($request->has('appointment_date') || $request->has('appointment_time')) {
        $request->validate([
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
        ]);

        $appointment->appointment_date = $request->appointment_date;
        $appointment->appointment_time = $request->appointment_time;
        $appointment->save();

        return redirect()->back()->with('success', 'Appointment date & time updated successfully.');
    }

    return redirect()->back()->with('error', 'No action performed.');
}


}
