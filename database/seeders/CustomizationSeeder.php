<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customization;

class CustomizationSeeder extends Seeder
{
    public function run(): void
    {
        // Cover Material
        Customization::create(['name' => 'Kulit Asli', 'type' => 'cover_material', 'value' => 'genuine_leather', 'price_adjustment' => 50000]);
        Customization::create(['name' => 'Kulit Sintetis', 'type' => 'cover_material', 'value' => 'synthetic_leather', 'price_adjustment' => 25000]);
        Customization::create(['name' => 'Hard Cover', 'type' => 'cover_material', 'value' => 'hard_cover', 'price_adjustment' => 0]);

        // Cover Color
        Customization::create(['name' => 'Merah Maroon', 'type' => 'cover_color', 'value' => 'maroon', 'price_adjustment' => 0]);
        Customization::create(['name' => 'Biru Navy', 'type' => 'cover_color', 'value' => 'navy', 'price_adjustment' => 0]);
        Customization::create(['name' => 'Hijau Emerald', 'type' => 'cover_color', 'value' => 'emerald', 'price_adjustment' => 0]);
        Customization::create(['name' => 'Hitam Premium', 'type' => 'cover_color', 'value' => 'black', 'price_adjustment' => 15000]);
        Customization::create(['name' => 'Coklat Tan', 'type' => 'cover_color', 'value' => 'tan', 'price_adjustment' => 0]);

        // Font Style
        Customization::create(['name' => 'Kaligrafi Arab Klasik', 'type' => 'font_style', 'value' => 'arabic_classic', 'price_adjustment' => 0]);
        Customization::create(['name' => 'Kaligrafi Modern', 'type' => 'font_style', 'value' => 'modern', 'price_adjustment' => 25000]);
        Customization::create(['name' => 'Kaligrafi Traditional', 'type' => 'font_style', 'value' => 'traditional', 'price_adjustment' => 15000]);

        // Size
        Customization::create(['name' => 'Ukuran A4', 'type' => 'size', 'value' => 'a4', 'price_adjustment' => 0]);
        Customization::create(['name' => 'Ukuran A5', 'type' => 'size', 'value' => 'a5', 'price_adjustment' => -25000]);
        Customization::create(['name' => 'Ukuran B5', 'type' => 'size', 'value' => 'b5', 'price_adjustment' => -15000]);

        // Packaging
        Customization::create(['name' => 'Box Standard', 'type' => 'packaging', 'value' => 'standard', 'price_adjustment' => 0]);
        Customization::create(['name' => 'Box Premium', 'type' => 'packaging', 'value' => 'premium', 'price_adjustment' => 35000]);
        Customization::create(['name' => 'Box Gift Set', 'type' => 'packaging', 'value' => 'gift_set', 'price_adjustment' => 50000]);
    }
}
