<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB as FacadesDB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Tas Kulit Premium',
                'price' => 250000,
                'stock' => 30,
                'image' => 'https://placehold.co/300x200',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dompet Anyaman',
                'price' => 120000,
                'stock' => 50,
                'image' => 'https://placehold.co/300x200',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Gelang Kayu Handmade',
                'price' => 45000,
                'stock' => 100,
                'image' => 'https://placehold.co/300x200',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Patung Kayu Ukir',
                'price' => 300000,
                'stock' => 20,
                'image' => 'https://placehold.co/300x200',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kerajinan Rotan Mini',
                'price' => 90000,
                'stock' => 40,
                'image' => 'https://placehold.co/300x200',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Aksesoris Kain Tenun',
                'price' => 75000,
                'stock' => 60,
                'image' => 'https://placehold.co/300x200',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kotak Perhiasan Batik',
                'price' => 150000,
                'stock' => 25,
                'image' => 'https://placehold.co/300x200',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Topi Rajut Handmade',
                'price' => 85000,
                'stock' => 35,
                'image' => 'https://placehold.co/300x200',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        FacadesDB::table('products')->insert($products);
    }
}
