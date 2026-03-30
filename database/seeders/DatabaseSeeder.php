<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting database seeding...');
        $this->command->newLine();

        // Seed Admin (already exists from setup)
        $this->command->info('📌 Admin account already created');
        $this->command->info('   Username: admin | Password: password123');
        $this->command->newLine();

        // Seed Projects
        $this->call(ProjectSeeder::class);
        $this->command->newLine();

        // Seed Posts
        $this->call(PostSeeder::class);
        $this->command->newLine();

        // Seed Donors
        $this->call(DonorSeeder::class);
        $this->command->newLine();

        // Seed Payments
        $this->call(PaymentSeeder::class);
        $this->command->newLine();

        $this->command->info('🎉 Database seeding completed successfully!');
        $this->command->newLine();
        $this->command->info('📊 Summary:');
        $this->command->info('   ✅ 12 Projects');
        $this->command->info('   ✅ 10 Blog Posts');
        $this->command->info('   ✅ 5 Donors');
        $this->command->info('   ✅ 6 Payments');
        $this->command->info('   ✅ 1 Admin');
        $this->command->newLine();
        $this->command->info('🔐 Login Credentials:');
        $this->command->info('   Admin: admin / password123');
        $this->command->info('   Donor: john.doe@example.com / password123');
        $this->command->newLine();
    }
}
