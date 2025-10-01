<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $makes = ['Toyota', 'Honda', 'Ford', 'Chevrolet', 'Nissan', 'BMW', 'Hyundai'];
        $models = ['Camry', 'Accord', 'F-150', 'Malibu', 'Altima', '3 Series', 'Elantra'];
        $years = range(2010, 2024);

        for ($i = 1; $i <= 100; $i++) {
            $make = $makes[array_rand($makes)];
            $model = $models[array_rand($models)];
            $year = $years[array_rand($years)];
            $price = rand(30, 120) + 0.99;

            Product::create([
                'name' => "$make $model $year ",
                'vehicle_make' => $make,
                'vehicle_model' => $model,
                'vehicle_year' => $year,
                'price' => $price,
                'description' => "High-quality key for $make $model $year.",
                'image' => strtolower($make) . '_' . strtolower($model) . '_' . $year . '.jpg',
            ]);
        }
    }
}
