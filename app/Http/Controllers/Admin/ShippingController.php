<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ShippingController extends Controller
{
    /**
     * Display a listing of shipping options.
     */
    public function index()
    {
        $shippings = Shipping::latest()->paginate(10);
        return view('content.admin.shippings.view-shipping-options', compact('shippings'));
    }

    /**
     * Show the form for creating a new shipping option.
     */
    public function create()
    {
        return view('content.admin.shippings.create-shipping-options');
    }

    /**
     * Store a newly created shipping option in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|string|max:255',
            'delivery_days' => 'required|integer|min:1',
            'cost' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.shippings.create')
                ->withErrors($validator)
                ->withInput();
        }

        Shipping::create($request->all());

        return redirect()
            ->route('admin.shippings.view')
            ->with('success', 'Shipping option created successfully.');
    }

    /**
     * Show the form for editing the specified shipping option.
     */
    public function edit(Shipping $shipping)
    {
        return view('content.admin.shippings.edit-shipping-options', compact('shipping'));
    }

    /**
     * Update the specified shipping option in storage.
     */
    public function update(Request $request, Shipping $shipping)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|string|max:255',
            'delivery_days' => 'required|integer|min:1',
            'cost' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.shippings.edit', $shipping->id)
                ->withErrors($validator)
                ->withInput();
        }

        $shipping->update($request->all());

        return redirect()
            ->route('admin.shippings.view')
            ->with('success', 'Shipping option updated successfully.');
    }

    /**
     * Remove the specified shipping option from storage.
     */
    public function destroy(Shipping $shipping)
    {
        $shipping->delete();

        return redirect()
            ->route('admin.shippings.view')
            ->with('success', 'Shipping option deleted successfully.');
    }
}