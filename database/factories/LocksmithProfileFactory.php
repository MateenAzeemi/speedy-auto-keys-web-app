<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\LocksmithProfile;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LocksmithProfile>
 */
class LocksmithProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = LocksmithProfile::class;
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'service_area' => json_encode([$this->faker->city]),
            'pricing_config' => json_encode(['standard' => 50, 'emergency' => 100]),
            'availability_schedule' => json_encode(['Monday' => '9AM-5PM']),
            'rating' => $this->faker->randomFloat(2, 3, 5),
        ];
    }
}
