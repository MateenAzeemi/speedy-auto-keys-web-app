<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;

class ProductsController extends Controller
{
    public function products(Request $request)
    {
        try {
            $query = Product::with('programmingType');

            // Filters
            if ($request->filled('make')) {
                $query->where('vehicle_make', $request->make);
            }

            if ($request->filled('model')) {
                $query->where('vehicle_model', $request->model);
            }

            if ($request->filled('year')) {
                $query->where(function ($q) use ($request) {
                    $q->whereRaw("FIND_IN_SET(?, vehicle_year)", [$request->year]);
                });
            }

            // Search
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('vehicle_make', 'like', "%{$search}%")
                        ->orWhere('vehicle_model', 'like', "%{$search}%")
                        ->orWhere('vehicle_year', 'like', "%{$search}%")
                        ->orWhere('programming_notes', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%OE Part: {$search}%")
                        ->orWhere('description', 'like', "%FCC ID: {$search}%")
                        ->orWhere('description', 'like', "%UPC: {$search}%");
                });
            }

            // Sorting
            $sortColumn = $request->get('sort', 'id');
            $sortDirection = $request->get('direction', 'desc');
            $allowedColumns = ['id', 'name', 'vehicle_make', 'vehicle_model', 'vehicle_year', 'price', 'programming_notes', 'title'];

            if (in_array($sortColumn, $allowedColumns)) {
                $query->orderBy($sortColumn, $sortDirection);
            } else {
                $query->orderBy('id', 'asc');
            }
            $admin_data = User::where('role', 'admin')->first();
            $sales_tax = (int)$admin_data->sales_tax;
            // If fetching all
            if ($request->boolean('all')) {
                $products = $query->get();

                $products->transform(function ($product) use ($sales_tax) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'title' => $product->title,
                        'vehicle_make' => $product->vehicle_make,
                        'vehicle_model' => $product->vehicle_model,
                        'vehicle_year' => $product->vehicle_year,
                        'programming_type' => $product->programmingType ? [
                            'id' => $product->programmingType->id,
                            'name' => $product->programmingType->procedure,
                            'procedure' => $product->programmingType->procedure,
                            'locksmith_available' => $product->programmingType->locksmith_available,
                            'not_available_notes' => $product->programmingType->not_available_notes,
                            'image' => $product->programmingType->image ? url('storage/' . ltrim($product->programmingType->image, '/')) : null,
                            'created_at' => $product->programmingType->created_at,
                            'updated_at' => $product->programmingType->updated_at,
                        ] : null,
                        'price' => $product->price,
                        'sales_tax' => $sales_tax,
                        'description' => $product->description,
                        'programming_notes' => $product->programming_notes,
                        'image' => $product->image ? url('storage/' . ltrim($product->image, '/')) : null,
                        'created_at' => $product->created_at,
                        'updated_at' => $product->updated_at,
                    ];
                });

                return response()->json([
                    'success' => true,
                    'data' => $products,
                    'message' => 'All products fetched successfully.'
                ], 200);
            }

            // Paginated version
            $perPage = $request->get('per_page', 16);
            $products = $query->paginate($perPage);


            $products->getCollection()->transform(function ($product) use ($sales_tax) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'title' => $product->title,
                    'vehicle_make' => $product->vehicle_make,
                    'vehicle_model' => $product->vehicle_model,
                    'vehicle_year' => $product->vehicle_year,
                    'programming_type' => $product->programmingType ? [
                        'id' => $product->programmingType->id,
                        'name' => $product->programmingType->name,
                        'procedure' => $product->programmingType->procedure,
                        'locksmith_available' => $product->programmingType->message_if_locksmith,
                        'not_available_notes' => $product->programmingType->message_if_no_locksmith,
                        'image' => $product->programmingType->image ? url('storage/' . ltrim($product->programmingType->image, '/')) : null,
                        'created_at' => $product->programmingType->created_at,
                        'updated_at' => $product->programmingType->updated_at,
                    ] : null,
                    'price' => $product->price,
                    'sales_tax' => $sales_tax,
                    'description' => $product->description,
                    'programming_notes' => $product->programming_notes,
                    'image' => $product->image ? url('storage/' . ltrim($product->image, '/')) : null,
                    'created_at' => $product->created_at,
                    'updated_at' => $product->updated_at,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $products,
                'message' => 'Products fetched successfully.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching products.',
                'error' => $e->getMessage()
            ], 500);
        }
    }




   public function getRelatedProducts(Request $request)
{
    try {
        $query = Product::with('programmingType');

        // Filters
        if ($request->filled('make')) {
            $query->where('vehicle_make', $request->make);
        }

        if ($request->filled('model')) {
            $query->where('vehicle_model', $request->model);
        }

        if ($request->filled('year')) {
            $query->where(function ($q) use ($request) {
                $q->whereRaw("FIND_IN_SET(?, vehicle_year)", [$request->year]);
            });
        }

        // Limit to 5 related products
        $products = $query->limit(5)->get();

        $admin_data = User::where('role', 'admin')->first();
        $sales_tax = (int)$admin_data->sales_tax;

        // Transform results
        $products->transform(function ($product) use ($sales_tax) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'title' => $product->title,
                'vehicle_make' => $product->vehicle_make,
                'vehicle_model' => $product->vehicle_model,
                'vehicle_year' => $product->vehicle_year,
                'programming_type' => $product->programmingType ? [
                    'id' => $product->programmingType->id,
                    'name' => $product->programmingType->name,
                    'procedure' => $product->programmingType->procedure,
                    'locksmith_available' => $product->programmingType->message_if_locksmith,
                    'not_available_notes' => $product->programmingType->message_if_no_locksmith,
                    'image' => $product->programmingType->image ? url('storage/' . ltrim($product->programmingType->image, '/')) : null,
                    'created_at' => $product->programmingType->created_at,
                    'updated_at' => $product->programmingType->updated_at,
                ] : null,
                'price' => $product->price,
                'sales_tax' => $sales_tax,
                'description' => $product->description,
                'programming_notes' => $product->programming_notes,
                'image' => $product->image ? url('storage/' . ltrim($product->image, '/')) : null,
                'created_at' => $product->created_at,
                'updated_at' => $product->updated_at,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $products,
            'message' => 'Related products fetched successfully.'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while fetching related products.',
            'error' => $e->getMessage()
        ], 500);
    }
}








  public function getMakes(Request $request)
{
    $query = Product::select('vehicle_make')
        ->distinct()
        ->whereNotNull('vehicle_make');

    // If fcc_id is passed, filter by description
    if ($request->filled('fcc_id')) {
        $fccId = $request->input('fcc_id');
        $query->where('description', 'like', '%' . $fccId . '%');
    }

    $makes = $query->orderBy('vehicle_make')
        ->paginate(10);

    return response()->json([
        'success' => true,
        'data' => $makes,
        'message' => 'Vehicle makes fetched successfully.'
    ], 200);
}


    public function getModels(Request $request)
    {
        $make = $request->get(key: 'make');

        $modelsQuery = Product::select('vehicle_model')
            ->distinct()
            ->whereNotNull('vehicle_model');

        if ($make) {
            $modelsQuery->where('vehicle_make', $make);
        }

        $models = $modelsQuery->orderBy('vehicle_model')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $models,
            'message' => 'Vehicle models fetched successfully.'
        ], 200);
    }

    public function getYears(Request $request)
    {
        $make = $request->get('make');
        $model = $request->get('model');

        $yearsQuery = Product::select('vehicle_year')
            ->whereNotNull('vehicle_year');

        if ($make) {
            $yearsQuery->where('vehicle_make', $make);
        }

        if ($model) {
            $yearsQuery->where('vehicle_model', $model);
        }

        $products = $yearsQuery->get();

        $years = collect();

        foreach ($products as $product) {
            $productYears = explode(',', $product->vehicle_year);
            foreach ($productYears as $year) {
                $years->push(trim($year));
            }
        }

        $uniqueYears = $years->unique()->sortDesc()->values();

        // Manual Pagination
        $perPage = 20;
        $page = $request->get('page', 1);
        $paginatedYears = $uniqueYears->forPage($page, $perPage)->values();

        return response()->json([
            'success' => true,
            'data' => [
                'current_page' => (int) $page,
                'per_page' => $perPage,
                'total' => $uniqueYears->count(),
                'last_page' => ceil($uniqueYears->count() / $perPage),
                'years' => $paginatedYears,
            ],
            'message' => 'Vehicle years fetched successfully.'
        ], 200);
    }
}
