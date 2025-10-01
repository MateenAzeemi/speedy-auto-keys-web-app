<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Customer;
use Stripe\PaymentIntent;
use Stripe\EphemeralKey;
use Stripe\Exception\ApiErrorException;

class StripeService
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

   public function createPaymentIntent(float $amount, string $currency, string $paymentMethodType)
{
    Log::info('StripeService::createPaymentIntent called', [
        'amount' => $amount,
        'currency' => $currency,
        'paymentMethodType' => $paymentMethodType,
    ]);

    $validTypes = ['card', 'paypal'];
    if (!in_array($paymentMethodType, $validTypes)) {
        Log::warning('Invalid payment method type provided', [
            'paymentMethodType' => $paymentMethodType,
        ]);
        throw new \Exception("Invalid payment method type");
    }

    try {
        // Create a new customer
        $customer = Customer::create();
        Log::info('Stripe Customer created', [
            'customer_id' => $customer->id,
        ]);

        // Create payment intent
        $paymentIntent = PaymentIntent::create([
            'amount' => round($amount * 100), // amount in cents
            'currency' => strtolower($currency),
            'customer' => $customer->id,
            'payment_method_types' => [$paymentMethodType],
        ]);
        Log::info('Stripe PaymentIntent created', [
            'payment_intent_id' => $paymentIntent->id,
            'client_secret' => $paymentIntent->client_secret,
        ]);

        // Create ephemeral key
        $ephemeralKey = EphemeralKey::create(
            ['customer' => $customer->id],
            ['stripe_version' => '2025-03-31.basil']
        );
        Log::info('Stripe EphemeralKey created', [
            'ephemeral_key_id' => $ephemeralKey->id ?? null,
        ]);

        return [
            'clientSecret' => $paymentIntent->client_secret,
            'ephemeralSecret' => $ephemeralKey->secret,
            'customerId' => $customer->id,
            'publishableKey' => config('services.stripe.key'),
        ];

    } catch (ApiErrorException $e) {
        // Stripe-specific API errors
        Log::error('Stripe API error during createPaymentIntent', [
            'message' => $e->getMessage(),
            'http_status' => $e->getHttpStatus(),
            'stripe_code' => $e->getError()->code ?? null,
            'stripe_param' => $e->getError()->param ?? null,
            'trace' => $e->getTraceAsString(),
        ]);
        throw $e;
    } catch (\Exception $e) {
        // General errors
        Log::error('Unexpected error in createPaymentIntent', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        throw $e;
    }
}
}
