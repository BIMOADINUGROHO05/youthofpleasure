<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name'        => 'Youth of Pleasure T-Shirt',
                'description' => 'Kaos hitam putih minimalis dengan desain streetwear.',
                'price'       => 150000,
                'stock'       => 20,
                'image'       => 'yop_tshirt.jpg',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Youth of Pleasure Hoodie',
                'description' => 'Hoodie nyaman dengan nuansa gothic modern.',
                'price'       => 300000,
                'stock'       => 15,
                'image'       => 'yop_hoodie.jpg',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'Youth of Pleasure Cap',
                'description' => 'Topi streetwear dengan logo bordir.',
                'price'       => 100000,
                'stock'       => 30,
                'image'       => 'yop_cap.jpg',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
