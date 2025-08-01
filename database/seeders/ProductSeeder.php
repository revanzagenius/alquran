<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada kategori terlebih dahulu
        $category = Category::first();
        if (!$category) {
            $category = Category::create([
                'name' => 'Al-Quran Standar',
                'slug' => 'al-quran-standar',
                'description' => 'Al-Quran dengan kualitas standar'
            ]);
        }

        Product::create([
            'name' => 'Al-Quran Standar Hijau Premium',
            'slug' => 'al-quran-standar-hijau-premium',
            'description' => 'Al-Quran dengan cover hijau elegan dan kaligrafi indah',
            'price' => 125000,
            'stock' => 50,
            'sku' => 'PRD-ALQ001',
            'image' => null, // Tidak ada image untuk testing
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        Product::create([
            'name' => 'Al-Quran Custom Premium',
            'slug' => 'al-quran-custom-premium',
            'description' => 'Kustomisasi penuh dengan desain sesuai keinginan',
            'price' => 275000,
            'stock' => 25,
            'sku' => 'PRD-ALQ002',
            'image' => null,
            'is_active' => true,
            'category_id' => $category->id,
        ]);

        Product::create([
            'name' => 'Al-Quran Standar Biru',
            'slug' => 'al-quran-standar-biru',
            'description' => 'Al-Quran dengan cover biru elegan dan kaligrafi indah',
            'price' => 150000,
            'stock' => 0, // Stok habis
            'sku' => 'PRD-ALQ003',
            'image' => null,
            'is_active' => true,
            'category_id' => $category->id,
        ]);
    }
}
