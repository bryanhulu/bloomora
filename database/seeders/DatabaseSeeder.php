<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@bloomora.test'],
            ['name' => 'Admin Bloomora', 'password' => 'password'],
        );

        foreach (['Bouquet', 'Rose', 'Tulip', 'Sunflower', 'Lily'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        $products = [
            ['category' => 'Bouquet', 'name' => 'Sunday Blush', 'description' => 'Rangkaian mawar lembut dan bunga musiman untuk momen istimewa.', 'price' => 285000, 'image' => 'photo-1490750967868-88aa4486c946'],
            ['category' => 'Rose', 'name' => 'Velvet Rose', 'description' => 'Mawar merah pilihan yang klasik, anggun, dan penuh makna.', 'price' => 195000, 'image' => 'photo-1518895949257-7621c3c786d7'],
            ['category' => 'Tulip', 'name' => 'Morning Tulips', 'description' => 'Tulip warna-warni yang membawa suasana cerah ke setiap ruangan.', 'price' => 320000, 'image' => 'photo-1520763185298-1b434c919102'],
            ['category' => 'Sunflower', 'name' => 'Golden Hour', 'description' => 'Bunga matahari segar untuk hadiah penuh energi dan keceriaan.', 'price' => 175000, 'image' => 'photo-1470252649378-9c29740c9fa8'],
            ['category' => 'Lily', 'name' => 'Lily Whisper', 'description' => 'Lili putih dengan tampilan bersih, wangi, dan menenangkan.', 'price' => 245000, 'image' => 'photo-1494972308805-463bc619d34e'],
        ];

        foreach ($products as $item) {
            Product::firstOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => Category::where('name', $item['category'])->value('id'),
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'image_url' => 'https://images.unsplash.com/'.$item['image'].'?auto=format&fit=crop&w=1200&q=85',
                ],
            );
        }
    }
}
