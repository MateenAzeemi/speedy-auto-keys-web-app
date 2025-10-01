<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\LocksmithProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        // If the user is an admin, get all orders with locksmith relation
        if (Auth::user()->role === 'admin') {
            $orders = Order::with('locksmith','appointment')->orderby('created_at','desc')->get();
            return view('content.admin.orders.view-orders', compact('orders'));
        }
        // If the user is a locksmith, get only their own orders
        elseif (Auth::user()->role === 'locksmith') {
            $orders = Order::with('locksmith')->get();
            return view('content.locksmith.orders.view-orders', compact('orders'));
        }
    }


    public function show($id)
    {
        $order = Order::with('locksmith')->findOrFail($id);
        $locksmiths = LocksmithProfile::all();
        return view('content.locksmith.orders.view-orders-details', compact('order', 'locksmiths'));
    }

    public function assignLocksmith(Request $request, $id)
    {
        $request->validate(['locksmith_id' => 'required|exists:locksmith_profiles,id']);

        $order = Order::findOrFail($id);
        $order->locksmith_id = $request->locksmith_id;
        $order->status = 'assigned';
        $order->save();

        return redirect()->route('locksmith.orders.view', $id)->with('success', 'Locksmith assigned successfully.');
    }

    public function updateStatus(Request $request, $id)
{
    $request->validate([
        'shipper'         => 'nullable|string|max:255',
        'tracking_number' => 'nullable|string|max:255',
        'shipping_date'   => 'nullable|date',
        'receiving_date'  => 'nullable|date',
    ]);

    $order = Order::findOrFail($id);

    // Update fields
    $order->shipper         = $request->shipper;
    $order->tracking_number = $request->tracking_number;
    $order->shipping_date   = $request->shipping_date;
    $order->receiving_date  = $request->receiving_date;

    // Auto-set status
    if ($order->receiving_date) {
        $order->status = 'completed';
    } elseif ($order->shipping_date) {
        $order->status = 'confirmed';
    } else {
        $order->status = 'pending';
    }

    $order->save();

    return redirect()
        ->route('admin.orders.view', $id)
        ->with('success', 'Order updated successfully.');
}



    public function destroy($id)
    {
        if (Auth::user()->role === 'admin') {
            $order = Order::findOrFail($id);
            $order->delete();

            return redirect()->route('admin.orders.view')->with('success', 'Order deleted successfully.');
        }
        // If the user is a locksmith, get only their own orders
        elseif (Auth::user()->role === 'locksmith') {
            $order = Order::findOrFail($id);
            $order->delete();

            return redirect()->route('locksmith.orders.view')->with('success', 'Order deleted successfully.');
        }
    }
}
