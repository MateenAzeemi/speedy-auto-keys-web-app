<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\PartsVerificationRequest;
use App\Models\PartsVerification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
class PartsVerificationController extends Controller
{
    public function store(Request $request)
    {
        // Verify the user is authenticated via token
        if (!Auth::guard('api')->check()) {
            return response()->json([
                'status' => 'error',
                'message' => 'You must be registered to use the verification tool'
            ], 401);
        }

        // Custom validation for VIN
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|string|max:4',
            'vin' => [
                'required',
                'string',
                'size:17',
                function ($attribute, $value, $fail) {
                    // Optional: Add custom VIN validation logic here
                    if (!preg_match('/^[A-HJ-NPR-Z0-9]{17}$/i', $value)) {
                        $fail('The VIN contains invalid characters.');
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Create verification record with authenticated user_id
            $verification = PartsVerification::create([
                'name' => $request->name,
                'make' => $request->make,
                'model' => $request->model,
                'year' => $request->year,
                'vin' => strtoupper($request->vin),
                'user_id' => Auth::guard('api')->id(),
            ]);

            // Send email
            Mail::to('mateenazeemi03@gmail.com')
                ->send(new PartsVerificationRequest($verification));

            return response()->json([
                'status' => 'success',
                'data' => $verification,
                'message' => 'Email submitted successfully. Please allow 24 hours for a reply by email. Remember to check your junk folder if not received.'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to submit verification request: ' . $e->getMessage()
            ], 500);
        }
    }
}
