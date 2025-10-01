<?php

namespace App\Http\Controllers;

use App\Models\Payout;
use App\Models\Transaction;
use App\Notifications\PayoutStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayoutController extends Controller
{
    public function requestPayout(Request $request)
    {
        $locksmith = Auth::user();
        if ($locksmith->role !== 'locksmith') {
            return redirect()->back()->with('error', 'Unauthorized');
        }

        // Calculate locksmith's available balance
        $totalEarnings = Transaction::where('recipient_id', $locksmith->id)
            ->where('payment_status', 'paid')
            ->sum('amount');

        $commission = Transaction::where('recipient_id', $locksmith->id)
            ->where('payment_status', 'paid')
            ->sum('commission_fee');

        $netEarnings = $totalEarnings - $commission;

        if ($netEarnings < 50) {
            return redirect()->back()->with('error', 'Minimum payout amount is $50');
        }

        // Create payout request
        Payout::create([
            'locksmith_id' => $locksmith->id,
            'amount' => $netEarnings,
            'payment_method' => $request->payment_method,
            'transaction_id' => 'PAYOUT_' . uniqid(),
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Payout request submitted');
    }

    public function adminPayouts()
    {
        $payouts = Payout::where('status', 'pending')->get();
        return view('content.admin.payout', compact('payouts'));
    }

    public function approvePayout($id)
    {
        $payout = Payout::findOrFail($id);
        $payout->update(['status' => 'completed']);

        // Mark all related transactions as "paid" in payout_status
        Transaction::where('recipient_id', $payout->locksmith_id)
            ->where('payout_status', ['pending', 'failed'])
            ->update(['payout_status' => 'completed']);

        // Notify locksmith
        $payout->locksmith->notify(new PayoutStatusNotification('approved', $payout->amount));
        return redirect()->back()->with('success', 'Payout approved and locksmith notified.');
    }

    public function reject($id)
    {
        $payout = Payout::findOrFail($id);

        if ($payout->status !== 'pending') {
            return redirect()->back()->with('error', 'Payout is already processed.');
        }

        $payout->update(['status' => 'failed']);

        // Mark all related transactions as "paid" in payout_status
        Transaction::where('recipient_id', $payout->locksmith_id)
            ->where('payout_status', ['pending', 'failed'])
            ->update(['payout_status' => 'failed']);

        $payout->locksmith->notify(new PayoutStatusNotification('rejected', $payout->amount));

        return redirect()->back()->with('success', 'Payout rejected and locksmith notified.');
    }
}
