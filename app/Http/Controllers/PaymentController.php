<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'locksmith_id' => 'required|exists:users,id',
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'transaction_id' => 'required|string|unique:transactions,transaction_id',
            'status' => 'required|in:pending,completed,failed,refunded',
        ]);

        $transaction = Transaction::create($validated);
        return response()->json(['message' => 'Payment recorded successfully', 'transaction' => $transaction], 201);
    }
}
