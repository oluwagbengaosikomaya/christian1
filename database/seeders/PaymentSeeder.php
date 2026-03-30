<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;
use App\Models\Donor;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $donors = Donor::all();
        
        if ($donors->isEmpty()) {
            $this->command->warn('⚠️  No donors found. Please run DonorSeeder first.');
            return;
        }

        $payments = [
            [
                'payment_method' => 'card',
                'amount_paid' => 5000,
                'donor_id' => 1,
                'reference_no' => 'REF' . time() . '001',
                'status' => 'completed',
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'payment_method' => 'card',
                'amount_paid' => 10000,
                'donor_id' => 2,
                'reference_no' => 'REF' . time() . '002',
                'status' => 'completed',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'payment_method' => 'card',
                'amount_paid' => 25000,
                'donor_id' => 3,
                'reference_no' => 'REF' . time() . '003',
                'status' => 'completed',
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
            [
                'payment_method' => 'card',
                'amount_paid' => 50000,
                'donor_id' => 4,
                'reference_no' => 'REF' . time() . '004',
                'status' => 'completed',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'payment_method' => 'card',
                'amount_paid' => 15000,
                'donor_id' => 5,
                'reference_no' => 'REF' . time() . '005',
                'status' => 'completed',
                'created_at' => now()->subDays(7),
                'updated_at' => now()->subDays(7),
            ],
            [
                'payment_method' => 'card',
                'amount_paid' => 20000,
                'donor_id' => 1,
                'reference_no' => 'REF' . time() . '006',
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($payments as $payment) {
            Payment::create($payment);
        }

        $this->command->info('✅ 6 sample payments created successfully!');
    }
}
