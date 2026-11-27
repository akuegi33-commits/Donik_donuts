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
        // Admin
        User::create([
            'name'      => 'Admin Donik Donuts',
            'email'     => 'admin@donikdonuts.com',
            'password'  => Hash::make('admin123'),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        // Kasir
        User::create([
            'name'      => 'Kasir 1',
            'email'     => 'kasir@donuts.com',
            'password'  => Hash::make('donuts123'),
            'role'      => 'kasir',
            'is_active' => true,
        ]);

        // Kategori
        $categories = [
            ['name' => 'Donut',  'slug' => 'donut',  'description' => 'Donut Donik Donuts dengan berbagai rasa'],
        ];

        foreach ($categories as $cat) {
            Category::create(array_merge($cat, ['is_active' => true]));
        }

        $catDonut = Category::where('slug', 'donut')->first();

        $products = [
            // Donut
            ['category_id' => $catDonut->id, 'name' => 'Coklat Kacang',          'price' => 8000, 'stock' => 50],
            ['category_id' => $catDonut->id, 'name' => 'Coklat Seres Warna Warni','price' => 8000, 'stock' => 50],
            ['category_id' => $catDonut->id, 'name' => 'Vanilla Keju',            'price' => 8000, 'stock' => 50],
            ['category_id' => $catDonut->id, 'name' => 'Strawberry Keju',         'price' => 8000, 'stock' => 50],
            ['category_id' => $catDonut->id, 'name' => 'Vanilla Sprinkle',        'price' => 8000, 'stock' => 50],
            ['category_id' => $catDonut->id, 'name' => 'Matcha',                  'price' => 9000, 'stock' => 50],
            ['category_id' => $catDonut->id, 'name' => 'Taro Seres',              'price' => 9000, 'stock' => 50],
            ['category_id' => $catDonut->id, 'name' => 'Coklat Keju',             'price' => 8000, 'stock' => 50],
            ['category_id' => $catDonut->id, 'name' => 'Vanilla Oreo',            'price' => 9000, 'stock' => 50],
            ['category_id' => $catDonut->id, 'name' => 'Tiramisu Keju',           'price' => 10000,'stock' => 50],
            ['category_id' => $catDonut->id, 'name' => 'Vanilla Red Velvet',      'price' => 9000, 'stock' => 50],
        ];

        foreach ($products as $p) {
            Product::create(array_merge($p, [
                'slug'         => \Illuminate\Support\Str::slug($p['name']) . '-' . time() . rand(1, 999),
                'is_available' => true,
            ]));
        }

        // Seed transaksi 7 hari terakhir
        $this->call([
            \Database\Seeders\SettingSeeder::class,
            \Database\Seeders\TransactionSeeder::class,
        ]);
    }
}
