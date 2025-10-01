<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\StripeService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class StripePaymentController extends Controller
{
    protected $stripeService;

    public function __construct(StripeService $stripeService)
    {
        $this->stripeService = $stripeService;
    }

   public function createPaymentIntent(Request $request)
{
    $request->validate([
        'amount' => 'required|numeric',
        'currency' => 'required|string',
        'payment_method_type' => 'required|string',
    ]);

    // Log incoming request
    Log::info('Stripe PaymentIntent request received', [
        'amount' => $request->amount,
        'currency' => $request->currency,
        'payment_method_type' => $request->payment_method_type,
    ]);

    try {
        $result = $this->stripeService->createPaymentIntent(
            $request->amount,
            $request->currency,
            $request->payment_method_type
        );

        // Log Stripe response
        Log::info('Stripe PaymentIntent created successfully', [
            'result' => $result,
        ]);

        return response()->json($result);

    } catch (\Exception $e) {
        // Log error details
        Log::error('Stripe PaymentIntent creation failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'request' => $request->all(),
        ]);

        return response()->json([
            'error' => $e->getMessage(),
        ], 400);
    }
}
}
