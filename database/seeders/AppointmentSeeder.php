<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class AppointmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $faker = Faker::create();

        // Fetch all locksmiths and users
        $locksmiths = User::where('role', 'locksmith')->get();
        $customers = User::where('role', 'user')->get();

        if ($locksmiths->isEmpty() || $customers->isEmpty()) {
            $this->command->warn('No locksmiths or customers found. Please seed users first.');
            return;
        }

        foreach (range(1, 10) as $index) { // Create 10 appointments
            Appointment::create([
                'customer_id'  => $customers->random()->id,
                'locksmith_id' => $locksmiths->random()->id,
                'service_type' => fake()->randomElement(['automobile', 'residential', 'commercial']),
                'appointment_date' => Carbon::now()->addDays(rand(1, 30))->format('Y-m-d'),
                'appointment_time' => Carbon::now()->addHours(rand(1, 12))->format('H:i'),
                'status' => $faker->randomElement(['pending', 'confirmed', 'completed', 'cancelled', 'rescheduled']),
                'location' => $faker->address,
                'notes' => fake()->sentence(),
            ]);
        }

        $this->command->info('10 Dummy Appointments Created Successfully!');
    }
}
