<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeder bawaan user (opsional)
        // \App\Models\User::factory(10)->create();

        // Tambahkan seeder produk
        $this->call(ProductSeeder::class);
    }
}
