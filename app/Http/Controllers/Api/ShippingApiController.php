<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipping;
use Illuminate\Http\JsonResponse;

class ShippingApiController extends Controller
{
    /**
     * Get all shipping options.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $shippings = Shipping::select('id', 'type', 'delivery_days as days', 'cost')
                ->orderBy('delivery_days')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $shippings
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch shipping options',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get a specific shipping option.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        try {
            $shipping = Shipping::select('id', 'type', 'delivery_days as days', 'cost')
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $shipping
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Shipping option not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }
}