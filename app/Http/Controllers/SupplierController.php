<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $suppliers = Supplier::all();

    return view('content.admin.suppliers.index', compact('suppliers'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('content.admin.suppliers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $validated = $request->validate([
        'name'            => 'required|string|max:255',
        'phone'           => 'nullable|string|max:50',
        'extension'       => 'nullable|string|max:50',
        'contact_name'    => 'nullable|string|max:255',
        'email'           => 'required|email|unique:suppliers,email',
        'mailing_address' => 'nullable|string',
        'notes'           => 'nullable|string',
    ]);

    Supplier::create($validated);

    return redirect()->route('supplier.index')
                     ->with('success', 'Supplier created successfully.');
}


    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
      
     
        return view('content.admin.suppliers.edit',compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, Supplier $supplier)
{
    $validated = $request->validate([
        'name'            => 'required|string|max:255',
        'phone'           => 'nullable|string|max:50',
        'extension'       => 'nullable|string|max:50',
        'contact_name'    => 'nullable|string|max:255',
        'email'           => 'required|email|unique:suppliers,email,' . $supplier->id,
        'mailing_address' => 'nullable|string',
        'notes'           => 'nullable|string',
    ]);

    $supplier->update($validated);

    return redirect()->route('supplier.index')->with('success', 'Supplier updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Supplier $supplier)
{
    try {
        $supplier->delete();
        return redirect()->route('supplier.index')->with('success', 'Supplier deleted successfully.');
    } catch (\Exception $e) {
        return redirect()->route('supplier.index')->with('error', 'Failed to delete supplier. Please try again.');
    }
}

}
