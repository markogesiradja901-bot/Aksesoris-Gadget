<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo untuk pengujian lokal. Ganti password sebelum aplikasi dipublikasikan.
        User::firstOrCreate(
            ['email' => 'admin@tokogadget.test'],
            ['name' => 'Admin Toko', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        User::firstOrCreate(
            ['email' => 'pembeli@tokogadget.test'],
            ['name' => 'Pembeli Demo', 'password' => Hash::make('password'), 'role' => 'pembeli']
        );

        foreach (['Charger', 'Pelindung Layar', 'Audio', 'Aksesoris Lainnya'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        $products = [
            ['name' => 'Charger Type C', 'category' => 'Charger', 'description' => 'Charger Type C untuk kebutuhan pengisian daya gadget.', 'price' => 75000, 'stock' => 20, 'image' => 'images/Charger Type C.jpg'],
            ['name' => 'Tempered Glass', 'category' => 'Pelindung Layar', 'description' => 'Pelindung layar untuk membantu mengurangi goresan.', 'price' => 25000, 'stock' => 30, 'image' => 'images/Tempered Glass.jpg'],
            ['name' => 'Wireless Earbuds', 'category' => 'Audio', 'description' => 'Earbuds nirkabel untuk mendengarkan audio.', 'price' => 125000, 'stock' => 15, 'image' => 'images/Wireless Earbuds.jpg'],
            ['name' => 'Neiku', 'category' => 'Aksesoris Lainnya', 'description' => 'Aksesoris gadget Neiku.', 'price' => 50000, 'stock' => 15, 'image' => 'images/Neiku.jpg'],
            ['name' => 'Corde', 'category' => 'Aksesoris Lainnya', 'description' => 'Aksesoris gadget Corde.', 'price' => 45000, 'stock' => 15, 'image' => 'images/Corde.jpg'],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['name' => $product['name']], $product);
        }
    }
}
