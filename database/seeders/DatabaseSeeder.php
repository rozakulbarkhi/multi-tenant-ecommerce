<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->bound('tenant')) {
            $this->call([
                TenantUserSeeder::class,
                CategorySeeder::class,
                ProductSeeder::class,
            ]);
        } else {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }
    }
}
