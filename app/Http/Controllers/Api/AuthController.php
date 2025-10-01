<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{

    
   public function login(Request $request)
    {
        $tStart = microtime(true);

        // Generate a correlation/request ID so all related log entries can be grouped.
        $requestId = (string) Str::uuid();

        // Basic request context (never log raw password!)
        $ctx = [
            'request_id' => $requestId,
            'email'      => $request->input('email'),
            'role'       => $request->input('role'),
            'ip'         => $request->ip(),
            'user_agent' => substr((string) $request->header('User-Agent'), 0, 255),
        ];

        Log::debug('Login request received.', $ctx);
        // Log::channel('auth')->debug('Login request received.', $ctx); // optional custom channel

        try {
            $validated = $request->validate([
                'email'    => 'required|email',
                'password' => 'required',
                'role'     => 'required|string', // Add role in login request
            ]);
        } catch (ValidationException $e) {
            $ctx['errors'] = $e->errors();
            Log::warning('Login validation failed.', $ctx);
            // Re-throw so Laravel returns the validation error JSON/redirect as usual.
            throw $e;
        }

        // Find user with matching email AND role
        $user = User::where('email', $validated['email'])
            ->where('role', $validated['role'])
            ->first();

        if (!$user) {
            Log::notice('Login failed: user not found for supplied email+role.', $ctx);
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials.',
            ], 401);
        }

        if (!Hash::check($validated['password'], $user->password)) {
            $ctxUser = $ctx + ['user_id' => $user->id];
            Log::notice('Login failed: password mismatch.', $ctxUser);
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials.',
            ], 401);
        }

        // Issue token
        $token = Str::random(60);
        $user->remember_token = $token;
        $user->save();

        $durationMs = (int) round((microtime(true) - $tStart) * 1000);
        $ctxSuccess = $ctx + [
            'user_id'     => $user->id,
            'duration_ms' => $durationMs,
        ];
        Log::info('Login successful.', $ctxSuccess);

        // (Optional) include correlation ID in response headers for debugging
        return response()->json([
            'success' => true,
            'user'    => $user,
            'token'   => $token,
        ])->header('X-Request-Id', $requestId);
    }

    public function signup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|string|min:6',
            'role' => 'required|string',
            'image' => 'nullable|string',
        ]);

        // Check if the email already exists for this role
        $existing = User::where('email', $request->email)
            ->where('role', $request->role)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'User with this email and role already exists.',
            ], 409);
        }

        $imagePath = $request->filled('image') ? $request->image : null;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
            'image' => $imagePath,
            'status' => 'approved',
            'profile_completed' => 0,
        ]);

        $token = Str::random(60);
        $user->remember_token = $token;
        $user->save();

        return response()->json([
            'success' => true,
            'user' => $user,
            'token' => $token,
        ]);
    }


    public function saveProfile(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'role' => 'required|string',
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
             'secondary_phone_number' => 'nullable|string|max:20',
          
            'mailing_address_street' => 'required|string|max:255',
            'mailing_address_city' => 'required|string|max:100',
            'mailing_address_state' => 'required|string|max:100',
            'mailing_address_zip' => 'required|string|max:20',
            'service_address_street' => 'nullable|string|max:255',
            'service_address_city' => 'nullable|string|max:100',
            'service_address_state' => 'nullable|string|max:100',
            'service_address_zip' => 'nullable|string|max:20',
            'use_mailing_as_service' => 'nullable|boolean',
        ]);

        $user = User::where('email', $request->email)
            ->where('role', $request->role)
            ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found or not authorized.',
            ], 404);
        }

        $address = [
            'mailing' => [
                'street' => $request->mailing_address_street,
                'city' => $request->mailing_address_city,
                'state' => $request->mailing_address_state,
                'zip' => $request->mailing_address_zip,
            ],
            'service' => $request->use_mailing_as_service ? [
                'street' => $request->mailing_address_street,
                'city' => $request->mailing_address_city,
                'state' => $request->mailing_address_state,
                'zip' => $request->mailing_address_zip,
            ] : [
                'street' => $request->service_address_street ?? '',
                'city' => $request->service_address_city ?? '',
                'state' => $request->service_address_state ?? '',
                'zip' => $request->service_address_zip ?? '',
            ],
        ];

        $user->name = $request->name;
        $user->phone_number = $request->phone_number;
            $user->secondary_phone_number = $request->secondary_phone_number;
        $user->address = json_encode($address);
        $user->status = 'approved';
        $user->profile_completed = 1;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
            'user' => $user,
        ]);
    }

    //  public function update_address(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email|exists:users,email',
    //         'role' => 'required|string',
           
    //     ]);

    //     $user = User::where('email', $request->email)
    //         ->where('role', $request->role)
    //         ->first();

    //     if (!$user) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'User not found or not authorized.',
    //         ], 404);
    //     }

    //     $address = [
    //         'mailing' => [
    //             'street' => $request->mailing_address_street,
    //             'city' => $request->mailing_address_city,
    //             'state' => $request->mailing_address_state,
    //             'zip' => $request->mailing_address_zip,
    //         ],
    //         'service' => [
    //             'street' => $request->mailing_address_street,
    //             'city' => $request->mailing_address_city,
    //             'state' => $request->mailing_address_state,
    //             'zip' => $request->mailing_address_zip,
    //         ],
    //         'shipping_address' => [
    //             'street' => $request->shipping_address_street,
    //             'city' => $request->shipping_address_city,
    //             'state' => $request->shipping_address_state,
    //             'zip' => $request->shipping_address_zip,
    //         ],
           
    //     ];

      
    //     $user->address = json_encode($address);
      
    //     $user->save();

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Profile updated successfully.',
    //         'user' => $user,
    //     ]);
    // }


    public function update_address(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:users,email',
        'role' => 'required|string',
    ]);

    $user = User::where('email', $request->email)
        ->where('role', $request->role)
        ->first();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not found or not authorized.',
        ], 404);
    }

    // Decode existing address or start fresh
    $address = $user->address ? json_decode($user->address, true) : [];

    // Update mailing address if provided
    if ($request->hasAny(['mailing_address_street', 'mailing_address_city', 'mailing_address_state', 'mailing_address_zip'])) {
        $address['mailing'] = [
            'street' => $request->mailing_address_street,
            'city' => $request->mailing_address_city,
            'state' => $request->mailing_address_state,
            'zip' => $request->mailing_address_zip,
        ];
    }
        if ($request->hasAny(['mailing_address_street', 'mailing_address_city', 'mailing_address_state', 'mailing_address_zip'])) {
        $address['service'] = [
            'street' => $request->mailing_address_street,
            'city' => $request->mailing_address_city,
            'state' => $request->mailing_address_state,
            'zip' => $request->mailing_address_zip,
        ];
    }

   

    // Update shipping address if provided
    if ($request->hasAny(['shipping_address_street', 'shipping_address_city', 'shipping_address_state', 'shipping_address_zip'])) {
        $address['shipping'] = [
            'street' => $request->shipping_address_street,
            'city' => $request->shipping_address_city,
            'state' => $request->shipping_address_state,
            'zip' => $request->shipping_address_zip,
        ];
    }

    // Save only if something changed
    if (!empty($address)) {
        $user->address = json_encode($address);
        $user->save();
    }

    return response()->json([
        'success' => true,
        'message' => 'Profile updated successfully.',
        'user' => $user,
    ]);
}


 public function deleteprofile(Request $request)
{
    if (!Auth::guard('api')->check()) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unauthorized',
        ], 401);
    }

   $user=User::find(Auth::guard('api')->id());
    // Optionally keep a copy for logging
    $userId = $user->id;

    // Delete the user
    $user->delete();

    return response()->json([
        'status' => 'success',
        'message' => 'User deleted successfully',
        'user_id' => $userId
    ]);
}


    public function checkProfile(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'role' => 'required|string',
        ]);

        $user = User::where('email', $request->email)
            ->where('role', $request->role)
            ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found or not authorized.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'isComplete' => $user->profile_completed === 1,
            'profile' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone_number' => $user->phone_number ?? '',
                'secondary_phone_number'=> $user->secondary_phone_number ?? '',
                'address' => json_decode($user->address, true) ?? [],
                'image' => $user->image,
                'status' => $user->status,
                'profile_completed' => $user->profile_completed,
                'role' => $user->role,
            ],
        ]);
    }


   public function updateprofile(Request $request)
{
    // Ensure user is authenticated via API guard
    if (!Auth::guard('api')->check()) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unauthorized',
        ], 401);
    }

    // Validate incoming request
    $request->validate([
        'phone_number' => 'required|string|max:20',
        'secondary_phone_number' => 'nullable|string|max:20',
    ]);

    // Get the authenticated user
    $customer = User::find(Auth::guard('api')->id());

    if (!$customer) {
        return response()->json([
            'status' => 'error',
            'message' => 'User not found',
        ], 404);
    }

    // Update the fields
    $customer->phone_number = $request->input('phone_number');
    $customer->secondary_phone_number = $request->input('secondary_phone_number');
    $customer->save();

    return response()->json([
        'status' => 'success',
        'message' => 'Profile updated successfully',
        'data' => $customer
    ]);
}

public function constantdata()
{
    $user = User::where('role', 'admin')->first();
    $deposit = $user->deposit;
    $sales_tax = $user->sales_tax;

    return response()->json([
        'status' => 'success',
        'message' => 'Data get successfully',
        'data' => [
            'deposit' => $deposit,
            'sales_tax' => $sales_tax
        ]
    ]);
}


}