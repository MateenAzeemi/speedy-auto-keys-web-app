<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductsImport;
use App\Models\Supplier;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->with('programmingType'); // Eager load the programmingType relationship

        // Handle search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('vehicle_make', 'like', "%{$search}%")
                    ->orWhere('vehicle_model', 'like', "%{$search}%")
                    ->orWhere('vehicle_year', 'like', "%{$search}%")
                    ->orWhere('programming_notes', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhereHas('programmingType', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Handle sorting
        $sortColumn = $request->get('sort', 'id');
        $sortDirection = $request->get('direction', 'desc');

        $allowedColumns = ['id', 'name', 'vehicle_make', 'vehicle_model', 'vehicle_year', 'price', 'programming_notes', 'title'];
        if ($sortColumn === 'programming_type') {
            // Join with programming_types table for sorting by programming type name
            $query->join('programming_types', 'products.programming_type', '=', 'programming_types.id')
                ->orderBy('programming_types.name', $sortDirection)
                ->select('products.*'); // Ensure only product columns are selected
        } elseif (in_array($sortColumn, $allowedColumns)) {
            $query->orderBy($sortColumn, $sortDirection);
        } else {
            $query->orderBy('id', 'desc');
        }

        // Paginate results (15 products per page)
        $products = $query->paginate(15)->appends([
            'search' => $request->search,
            'sort' => $sortColumn,
            'direction' => $sortDirection,
        ]);

        $sales_tax=Auth::user()->sales_tax;
        $sales_tax=(int)$sales_tax;
        return view('content.admin.products.view-products', compact('products','sales_tax'));
    }

    public function create()
    {
        $suppliers=Supplier::all();
        return view('content.admin.products.create-products',compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'title' => 'required',
            'vehicle_make' => 'required',
            'vehicle_model' => 'required',
            'vehicle_year' => ['required', 'regex:/^\s*\d{4}(\s*,\s*\d{4})*\s*$/'],
            'programming_type' => 'required|exists:programming_types,id', // Validate foreign key
            'price' => 'required|numeric',
            'description' => 'nullable',
            'programming_notes' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'title' => $request->title,
            'vehicle_make' => $request->vehicle_make,
            'vehicle_model' => $request->vehicle_model,
            'vehicle_year' => $request->vehicle_year,
            'programming_type' => $request->programming_type, // Use foreign key
            'price' => $request->price,
            'description' => $request->description,
            'programming_notes' => $request->programming_notes,
            'image' => $imagePath,
            'supplier_id' =>$request->supplier_id
        ]);

        return redirect()->route('admin.products.view')->with('success', 'Product added successfully.');
    }


    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('content.admin.products.show-product', compact('product')); // Assuming show-product.blade.php exists
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
          $suppliers=Supplier::all();
        return view('content.admin.products.edit-products', compact('product','suppliers'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'title' => 'required',
            'vehicle_make' => 'required',
            'vehicle_model' => 'required',
            'vehicle_year' => ['required', 'regex:/^\s*\d{4}(\s*,\s*\d{4})*\s*$/'],
            'programming_type' => 'required|exists:programming_types,id', // Validate foreign key
            'price' => 'required|numeric',
            'description' => 'nullable',
            'programming_notes' => 'nullable',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'remove_image' => 'nullable|boolean',
        ]);

        // Handle image upload or removal
        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        } elseif ($request->input('remove_image') && $imagePath) {
            // Remove image if checkbox is checked
            Storage::disk('public')->delete($imagePath);
            $imagePath = null;
        }

        $product->update([
            'name' => $request->name,
            'title' => $request->title,
            'vehicle_make' => $request->vehicle_make,
            'vehicle_model' => $request->vehicle_model,
            'vehicle_year' => $request->vehicle_year,
            'programming_type' => $request->programming_type, // Use foreign key
            'price' => $request->price,
            'description' => $request->description,
            'programming_notes' => $request->programming_notes,
            'image' => $imagePath,
              'supplier_id' =>$request->supplier_id
        ]);

        return redirect()->route('admin.products.view')->with('success', 'Product updated successfully.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('admin.products.view')->with('success', 'Product deleted successfully.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt|max:2048'
        ]);

        try {
            Excel::import(new ProductsImport, $request->file('csv_file'));
            return redirect()->route('admin.products.view')->with('success', 'Products imported successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.products.view')->with('error', 'Error importing file. Please check the format.');
        }
    }

    public function duplicate($id)
    {
        $originalProduct = Product::findOrFail($id);
        $newProduct = $originalProduct->replicate();
        $newProduct->name = $originalProduct->name;

        if ($originalProduct->image) {
            $originalImagePath = $originalProduct->image;
            $newImageName = uniqid() . '_' . basename($originalImagePath);
            $newImagePath = 'products/' . $newImageName;
            Storage::disk('public')->copy($originalImagePath, $newImagePath);
            $newProduct->image = $newImagePath;
        }

        $newProduct->save();

        return redirect()->route('admin.products.view')->with('success', 'Product duplicated successfully.');
    }

    public function export(Request $request)
    {
        // Fetch products
        $query = Product::query();

        // Apply search filter if present
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('title', 'like', '%' . $request->search . '%')
                ->orWhere('vehicle_make', 'like', '%' . $request->search . '%')
                ->orWhere('vehicle_model', 'like', '%' . $request->search . '%')
                ->orWhere('vehicle_year', 'like', '%' . $request->search . '%')
                ->orWhere('programming_type', 'like', '%' . $request->search . '%');
        }

        $products = $query->get();

        // Check if products exist
        if ($products->isEmpty()) {
            return redirect()->back()->with('error', 'No products found to export.');
        }

        // Set headers for CSV download
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="products_export_' . date('Y-m-d_H-i-s') . '.csv"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ];

        // Create a callback for streaming
        $callback = function () use ($products) {
            $output = fopen('php://output', 'w');

            // Add CSV column headers
            fputcsv($output, [
                'ID',
                'Name',
                'Title',
                'Vehicle Make',
                'Vehicle Model',
                'Vehicle Year',
                'Programming Type',
                'Price',
                'Image',
            ]);

            // Add product data to CSV
            foreach ($products as $product) {
                $imageUrl = $product->image ? 'https://speedyautokeys.com/storage/' . $product->image : '';
                fputcsv($output, [
                    $product->id,
                    $product->name,
                    $product->title,
                    $product->vehicle_make,
                    $product->vehicle_model,
                    '="' . $product->vehicle_year . '"',
                    $product->programming_type,
                    $product->price,
                    $imageUrl,
                ]);
            }

            fclose($output);
        };

        // Return streamed response
        return response()->stream($callback, 200, $headers);
    }

    public function bulkUpdatePrices(Request $request)
    {
        $request->validate([
            'update_type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $query = Product::query();

            // Apply search filter if present (to update only filtered products)
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('vehicle_make', 'like', "%{$search}%")
                        ->orWhere('vehicle_model', 'like', "%{$search}%")
                        ->orWhere('vehicle_year', 'like', "%{$search}%")
                        ->orWhere('programming_notes', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%");
                });
            }

            if ($request->update_type === 'percentage') {
                // Increase by percentage
                $percentage = $request->value;
                $query->update([
                    'price' => DB::raw("ROUND(price * (1 + {$percentage}/100), 2)")
                ]);
            } else {
                // Increase by fixed amount
                $amount = $request->value;
                $query->update([
                    'price' => DB::raw("ROUND(price + {$amount}, 2)")
                ]);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Prices updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error updating prices: ' . $e->getMessage());
        }
    }



    public function bulkUpdatePrices2(Request $request)
{
    $request->validate([
        'update_type' => 'required|in:percentage,fixed',
        'value' => 'required|numeric|min:0',
    ]);

    try {
        DB::beginTransaction();

        $query = Product::query();

        // Apply search filter if present (to update only filtered products)
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('vehicle_make', 'like', "%{$search}%")
                    ->orWhere('vehicle_model', 'like', "%{$search}%")
                    ->orWhere('vehicle_year', 'like', "%{$search}%")
                    ->orWhere('programming_notes', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%");
            });
        }

        if ($request->update_type === 'percentage') {
            // Decrease by percentage
            $percentage = $request->value;
            $query->update([
                'price' => DB::raw("ROUND(price * (1 - {$percentage}/100), 2)")
            ]);
        } else {
            // Decrease by fixed amount
            $amount = $request->value;
            $query->update([
                'price' => DB::raw("ROUND(price - {$amount}, 2)")
            ]);
        }

        DB::commit();

        return redirect()->back()->with('success', 'Prices decreased successfully.');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Error decreasing prices: ' . $e->getMessage());
    }
}


   public function updateSalesTax(Request $request)
{
    $user = Auth::user();

    if ($request->filled('sales_tax')) {
        $user->sales_tax = $request->sales_tax;
        $user->save();

        return redirect()->back()->with('success', 'Sales tax updated successfully.');
    }

    return redirect()->back()->with('warning', 'Sales tax was not updated because the value was empty.');
}

}
