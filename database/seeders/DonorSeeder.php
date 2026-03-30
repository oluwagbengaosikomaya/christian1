<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Donor;
use Illuminate\Support\Facades\Hash;

class DonorSeeder extends Seeder
{
    public function run(): void
    {
        $donors = [
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john.doe@example.com',
                'phone_number' => '+234 801 234 5678',
                'address' => '123 Main Street, Lagos, Nigeria',
                'password' => Hash::make('password123'),
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'email' => 'jane.smith@example.com',
                'phone_number' => '+234 802 345 6789',
                'address' => '456 Oak Avenue, Abuja, Nigeria',
                'password' => Hash::make('password123'),
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'Michael',
                'last_name' => 'Johnson',
                'email' => 'michael.j@example.com',
                'phone_number' => '+234 803 456 7890',
                'address' => '789 Pine Road, Port Harcourt, Nigeria',
                'password' => Hash::make('password123'),
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Williams',
                'email' => 'sarah.w@example.com',
                'phone_number' => '+234 804 567 8901',
                'address' => '321 Elm Street, Kano, Nigeria',
                'password' => Hash::make('password123'),
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'David',
                'last_name' => 'Brown',
                'email' => 'david.brown@example.com',
                'phone_number' => '+234 805 678 9012',
                'address' => '654 Maple Drive, Ibadan, Nigeria',
                'password' => Hash::make('password123'),
                'status' => 'Active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($donors as $donor) {
            Donor::create($donor);
        }

        $this->command->info('✅ 5 sample donors created successfully!');
        $this->command->info('   Email: john.doe@example.com | Password: password123');
    }
}
