<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\AdminAppointmentConfirmation;
use App\Mail\CustomerAppointmentConfirmation;
use App\Mail\LocksmithAppointment;
use App\Models\Appointment;
use App\Models\Order;
use App\Models\LocksmithProfile;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Stripe\Customer;

class OrderController extends Controller
{
    // public function store(Request $request)
    // {
    //     // Ensure user is authenticated
    //     if (!Auth::guard('api')->check()) {
    //         return response()->json([
    //             'status' => 'error',
    //             'message' => 'Unauthorized'
    //         ], 401);
    //     }

    //     // Validate incoming request
    //     $request->validate([
    //         'product_id' => 'required|exists:products,id',
    //         'locksmith_id' => [
    //             'required',
    //             function ($attribute, $value, $fail) {
    //                 // Check if locksmith profile exists
    //                 if (!LocksmithProfile::where('id', $value)->exists()) {
    //                     $fail('The selected locksmith profile does not exist.');
    //                 }
    //             }
    //         ],
    //         'total_price' => 'nullable|numeric',
    //         'service_charge' => 'nullable|numeric',
    //     ]);

    //     // Prepare validated data
    //     $validated = $request->only(['product_id', 'locksmith_id', 'total_price', 'service_charge']);
    //     $validated['user_id'] = Auth::guard('api')->id(); // Assign user from token
    //     $validated['status'] = 'pending'; // Default

    //     // Create the order
    //     try {
    //         $order = Order::create($validated);

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Order created successfully',
    //             'order' => $order
    //         ], 201);

    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to create order: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }



    public function index()
    {
        if (!Auth::guard('api')->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $userId = Auth::guard('api')->id();

        $orders = Order::with(['product', 'locksmith','appointment'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'orders' => $orders,
        ]);
    }

public function store(Request $request)
{
    if (!Auth::guard('api')->check()) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unauthorized',
        ], 401);
    }

    $request->validate([
        'orders' => 'required|array|min:1',
        'orders.*.product_id' => 'required|exists:products,id',
        'orders.*.quantity' => 'required|integer|min:1',
        'orders.*.locksmith_id' => 'nullable|exists:locksmith_profiles,id',
        'orders.*.total_price' => 'nullable|numeric',
        'orders.*.service_charge' => 'nullable|numeric',
        'orders.*.appointment' => 'nullable|array',
        'orders.*.appointment.appointment_date' => 'nullable|date',
        'orders.*.appointment.appointment_time' => 'nullable|string',
        'orders.*.appointment.location' => 'nullable|string',
        'orders.*.appointment.notes' => 'nullable|string',
    ]);

    $customer = User::find(Auth::guard('api')->id());
    $createdOrders = [];

    foreach ($request->orders as $item) {
        // 1. Create Order
        $order = Order::create([
            'user_id' => $customer->id,
            'product_id' => $item['product_id'],
            'quantity' => $item['quantity'],
            'locksmith_id' => $item['locksmith_id'] ?? null,
            'total_price' => $item['total_price'] ?? null,
            'service_charge' => $item['service_charge'] ?? 0.00,
            'shipping_details' => $item['shipping_details'] ?? NULL,
            'status' => 'pending',
        ]);

        $product = Product::find($item['product_id']);
        $appointment = null;

        // 2. Handle Appointment if exists
        if (
            !empty($item['appointment']) &&
            !empty($item['appointment']['appointment_date']) &&
            !empty($item['appointment']['appointment_time'])
        ) {
            $appointment = Appointment::create([
                'locksmith_id' => $item['locksmith_id'],
                'order_id' => $order->id,
                'appointment_date' => $item['appointment']['appointment_date'],
                'appointment_time' => $item['appointment']['appointment_time'],
                'location' => $item['appointment']['location'],
                'notes' => $item['appointment']['notes'] ?? null,
                'customer_id' => $customer->id,
                'status' => 'pending',
            ]);

            // Send email to locksmith if available
            $locksmith = LocksmithProfile::find($appointment->locksmith_id);
            if ($locksmith) {
                $locksmithEmail = $locksmith->notification_email ?? optional(User::find($locksmith->user_id))->email;
                if ($locksmithEmail) {
                    Mail::to($locksmithEmail)->send(new LocksmithAppointment($locksmith, $appointment, $product));
                }
            }

            // Add appointment to the order object
            $order->appointment = $appointment;
        }

        // 3. Always notify Customer and Admin (with or without appointment)
        if ($customer) {
            Mail::to($customer->email)->send(new CustomerAppointmentConfirmation($customer, $appointment, $product));
        }

        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            Mail::to($admin->email)->send(new AdminAppointmentConfirmation($appointment, $item['locksmith_id'] ?? null, $product));
        }

        $createdOrders[] = $order;
    }

    return response()->json([
        'success' => true,
        'message' => 'Orders created successfully.',
        'orders' => $createdOrders
    ], 201);
}





   public function confirm(Request $request)
{
    $request->validate([
        'orders' => 'required|array',
        'orders.*.order_id' => 'required|integer',
        'orders.*.quantity' => 'required|integer|min:1'
    ]);

    $confirmedOrders = [];

    foreach ($request->orders as $item) {
        $order = Order::find($item['order_id']);

        if (!$order) {
            continue; // Skip if not found
        }

        $order->status = 'confirmed';
        $order->quantity = $item['quantity'];
        $order->save();
        $confirmedOrders[] = $order;

        $appointment = Appointment::where('order_id', $item['order_id'])->first();

        if ($appointment) {
            $appointment->status = 'confirmed';
            $appointment->save();

            $locksmith = LocksmithProfile::find($appointment->locksmith_id);
            $customer = User::find($appointment->customer_id);

            if ($locksmith) {
                $locksmithEmail = $locksmith->notification_email ?? optional(User::find($locksmith->user_id))->email;

                if ($locksmithEmail) {
                    Mail::to($locksmithEmail)->send(new LocksmithAppointment($locksmith, $appointment));
                }
            }

            if ($customer) {
                Mail::to($customer->email)->send(new CustomerAppointmentConfirmation($customer, $appointment));
            }
        }
    }

    return response()->json([
        'success' => true,
        'message' => 'Orders confirmed successfully.',
        'orders' => $confirmedOrders
    ], 201);
}



}
