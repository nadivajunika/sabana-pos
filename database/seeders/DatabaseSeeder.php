<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Hanya mengisi database yang masih kosong, aman dijalankan tiap deploy.
        if (User::exists()) {
            return;
        }

        $ownerPassword = $this->initialPassword('OWNER_PASSWORD');
        $kasirPassword = $this->initialPassword('KASIR_PASSWORD');

        User::firstOrCreate(
            ['username' => 'owner'],
            [
                'name' => 'Pemilik Sabana',
                'email' => 'owner@sabana.local',
                'password' => $ownerPassword,
                'role' => 'owner',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['username' => 'kasir'],
            [
                'name' => 'Staff Kasir',
                'email' => 'kasir@sabana.local',
                'password' => $kasirPassword,
                'role' => 'cashier',
                'is_active' => true,
            ]
        );

        $catAyam = Category::firstOrCreate(
            ['name' => 'Ayam Goreng'],
            ['description' => 'Menu ayam Sabana', 'is_active' => true]
        );
        $catMinuman = Category::firstOrCreate(
            ['name' => 'Minuman'],
            ['description' => 'Minuman', 'is_active' => true]
        );

        $products = [
            ['Ayam Original', $catAyam->id, 18000, 50, 'images/products/ayam-original.jpg', 'Ayam goreng renyah bumbu khas Sabana'],
            ['Ayam Geprek', $catAyam->id, 20000, 35, null, 'Ayam crispy geprek dengan sambal pedas'],
            ['Ayam Crispy', $catAyam->id, 18000, 40, 'images/products/ayam-crispy.jpg', 'Paha bawah goreng tepung ekstra renyah'],
            ['Nasi Putih', $catAyam->id, 5000, 100, 'images/products/nasi-putih.jpg', 'Nasi putih hangat pulen'],
            ['Es Teh Manis', $catMinuman->id, 5000, 80, null, 'Es teh manis segar'],
            ['Es Jeruk', $catMinuman->id, 7000, 60, null, 'Es jeruk peras segar'],
        ];

        foreach ($products as [$name, $categoryId, $price, $stock, $image, $description]) {
            $product = Product::firstOrCreate(
                ['name' => $name],
                [
                    'category_id' => $categoryId,
                    'description' => $description,
                    'image' => $image,
                    'price' => $price,
                    'stock' => $stock,
                    'is_active' => true,
                ]
            );

            if ($image && ! $product->image) {
                $product->update(['image' => $image]);
            }
        }
    }

    private function initialPassword(string $key): string
    {
        $password = env($key);

        if ($password) {
            return $password;
        }

        if (app()->isProduction()) {
            throw new \RuntimeException("{$key} belum diisi.");
        }

        return 'password123';
    }
}
