<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        if (!Auth::guard('api')->check()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'recipient_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string',
            'transaction_id' => 'nullable|string|unique:transactions,transaction_id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Generate unique order_id string
        $uniqueOrderId = 'ORD-' . strtoupper(Str::random(10));

        $transaction = Transaction::create([
            'order_id' => $uniqueOrderId,
            'user_id' => Auth::guard('api')->id(),
            'recipient_id' => $request->recipient_id,
            'amount' => $request->amount,
            'commission_fee' => 19.00,
            'payment_status' => 'paid',
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Transaction recorded successfully',
            'transaction' => $transaction,
        ], 201);
    }
}
