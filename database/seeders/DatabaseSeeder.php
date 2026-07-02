<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Staff;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);


           // Sample Products
        Product::create([
            'name' => 'MacBook Pro 14" M3',
            'category' => 'laptops',
            'brand' => 'Apple',
            'price' => 1850000,
            'stock' => 5,
            'sold' => 3,
            'ram' => '18GB',
            'storage' => '512GB',
            'condition' => 'new',
            'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=400'
        ]);

        // Sample Staff
        Staff::create([
            'name' => 'John Doe',
            'email' => 'john@zubeg.com',
            'phone' => '08012345678',
            'role' => 'admin',
            'status' => 'active',
            'sales_count' => 45
        ]);
    }
}
