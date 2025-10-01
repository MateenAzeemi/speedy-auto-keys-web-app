<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $customers = User::where('role', 'user')->get();
        $locksmiths = User::where('role', 'locksmith')->get();
        $orders = Order::all();

        if ($customers->isEmpty() || $locksmiths->isEmpty() || $orders->isEmpty()) {
            $this->command->warn("Not enough data to seed transactions. Please create users and orders first.");
            return;
        }

        // Generate 10 dummy transactions
        for ($i = 0; $i < 10; $i++) {
            $customer = $customers->random();
            $locksmith = $locksmiths->random();
            $order = $orders->random();
            $amount = rand(100, 300); // Random amount between 100-300
            $commission = 29.00;

            Transaction::create([
                'order_id' => $order->id,
                'user_id' => $customer->id,
                'recipient_id' => $locksmith->id,
                'amount' => $amount,
                'commission_fee' => $commission,
                'payment_status' => ['pending', 'paid', 'refunded'][rand(0, 2)], // Random status
                'payment_method' => ['Stripe', 'PayPal', 'Cash'][rand(0, 2)], // Random method
                'transaction_id' => 'TXN_' . uniqid(),
            ]);
        }

        $this->command->info('10 Dummy transactions created successfully!');
    }
}
