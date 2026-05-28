<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Kategorileri Oluşturuyoruz
        $steam = Category::create(['name' => 'Steam Cüzdan Kodu']);
        $epic = Category::create(['name' => 'Epic Games']);
        $playstation = Category::create(['name' => 'PlayStation Network']);

        // 2. Steam Kategorisine Ürünler Ekliyoruz
        Product::create([
            'category_id' => $steam->id,
            'name' => '100 TL Steam Cüzdan Kodu',
            'price' => 100.00,
            'stock' => 50
        ]);
        Product::create([
            'category_id' => $steam->id,
            'name' => '250 TL Steam Cüzdan Kodu',
            'price' => 250.00,
            'stock' => 25
        ]);

        // 3. Epic Games Kategorisine Ürünler (Oyunlar) Ekliyoruz
        Product::create([
            'category_id' => $epic->id,
            'name' => 'PUBG: Battlegrounds - G-Coin Paketi',
            'price' => 150.00,
            'stock' => 100
        ]);
        Product::create([
            'category_id' => $epic->id,
            'name' => 'Ready or Not - Full Edition',
            'price' => 450.00,
            'stock' => 15
        ]);

        // 4. PlayStation Kategorisine Ürünler Ekliyoruz
        Product::create([
            'category_id' => $playstation->id,
            'name' => 'PSN 500 TL Bakiye Kodu',
            'price' => 500.00,
            'stock' => 30
        ]);
    }
}