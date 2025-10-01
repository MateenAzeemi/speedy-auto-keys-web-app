<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Appointment;
use App\Models\Order;
use App\Models\LocksmithProfile;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Appointment::class;

    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'locksmith_id' => LocksmithProfile::factory(),
            'date' => $this->faker->date,
            'time_slot' => $this->faker->time,
            'status' => $this->faker->randomElement(['scheduled', 'completed', 'canceled']),
        ];
    }
}
