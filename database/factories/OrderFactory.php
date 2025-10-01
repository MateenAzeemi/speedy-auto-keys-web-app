<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Order;
use App\Models\LocksmithProfile;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Order::class;
    public function definition(): array
    {
        return [
            'customer_name' => $this->faker->name,
            'customer_phone' => $this->faker->phoneNumber,
            'vehicle_make' => $this->faker->company,
            'vehicle_model' => $this->faker->word,
            'vehicle_year' => $this->faker->year,
            'key_type' => $this->faker->randomElement(['Standard', 'Remote', 'Smart Key']),
            'status' => $this->faker->randomElement(['pending', 'assigned', 'completed']),
            'locksmith_id' => LocksmithProfile::factory(),
            'total_price' => $this->faker->randomFloat(2, 50, 300),
            'service_charge' => $this->faker->randomFloat(2, 10, 50),
        ];
    }
}
