<?php

namespace App\Imports;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $imagePath = null;

        // Check if image URL exists and download it
        if (!empty($row['image_url'])) {
            try {
                $imageContent = Http::withOptions(['verify' => false])->get($row['image_url'])->body();

                if ($imageContent) {
                    $imageName = 'products/' . uniqid() . '.jpeg'; // Generate unique name
                    Storage::disk('public')->put($imageName, $imageContent); // Save image to storage
                    $imagePath = $imageName;
                }
            } catch (\Exception $e) {
                // Log error if image download fails
                Log::error("Image Download Failed: " . $e->getMessage());
            }
        }

        return new Product([
            'name' => $row['name'],
            'title' => $row['title'],
            'vehicle_make' => $row['vehicle_make'],
            'vehicle_model' => $row['vehicle_model'],
            'vehicle_year' => $row['vehicle_year'],
            'programming_type' => $row['programming_type'],
            'description' => $row['description'],
            'programming_notes' => $row['programming_notes'],
            'image' => $imagePath, // Save stored image path in DB
        ]);
    }

    private function saveImageFromUrl($imageUrl)
    {
        try {
            $imageContent = Http::get($imageUrl)->body(); // Fetch image
            $extension = pathinfo(parse_url($imageUrl, PHP_URL_PATH), PATHINFO_EXTENSION);
            $imageName = 'products/' . uniqid() . '.' . ($extension ?: 'jpg'); // Generate unique name
            Storage::disk('public')->put($imageName, $imageContent); // Save to storage

            return $imageName; // Return image path
        } catch (\Exception $e) {
            return null; // Return null if image download fails
        }
    }
}
