<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        $steam = Category::create([
            'name' => 'Steam Wallet Code',
            'keywords' => 'steam, wallet, codes, funds'
        ]);
        
        $epic = Category::create([
            'name' => 'Epic Games',
            'keywords' => 'epic, games, store, pc'
        ]);
        
        $playstation = Category::create([
            'name' => 'PlayStation Network',
            'keywords' => 'psn, playstation, plus, console'
        ]);

        Product::create([
            'category_id' => $steam->id,
            'name' => '100 TL Steam Wallet Code',
            'price' => 100.00,
            'stock' => 50,
            'image' => 'https://images.unsplash.com/photo-1560253023-3ec5d502959f?w=600&auto=format&fit=crop&q=80',
            'description' => '100 TL dynamic balance update key for global Steam wallets.'
        ]);
        
        Product::create([
            'category_id' => $steam->id,
            'name' => '250 TL Steam Wallet Code',
            'price' => 250.00,
            'stock' => 25,
            'image' => 'https://images.unsplash.com/photo-1560253023-3ec5d502959f?w=600&auto=format&fit=crop&q=80',
            'description' => '250 TL dynamic balance update key for global Steam wallets.'
        ]);

        Product::create([
            'category_id' => $epic->id,
            'name' => 'PUBG: Battlegrounds - G-Coin Pack',
            'price' => 150.00,
            'stock' => 100,
            'image' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=600&auto=format&fit=crop&q=80',
            'description' => 'Exclusive in-game currency bundle for character cosmetics and tactical passes.'
        ]);
        
        Product::create([
            'category_id' => $epic->id,
            'name' => 'Ready or Not - Full Edition',
            'price' => 450.00,
            'stock' => 15,
            'image' => 'https://images.unsplash.com/photo-1551103782-8ab07afd45c1?w=600&auto=format&fit=crop&q=80',
            'description' => 'Intense, tactical first-person shooter depicting modern-day SWAT situations.'
        ]);

        Product::create([
            'category_id' => $playstation->id,
            'name' => 'PSN 500 TL Wallet Voucher',
            'price' => 500.00,
            'stock' => 30,
            'image' => 'https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?w=600&auto=format&fit=crop&q=80',
            'description' => '500 TL top-up code redeemable on the official PlayStation Network Store.'
        ]);
    }
}