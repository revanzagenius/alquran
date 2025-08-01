<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customizations', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama opsi kustomisasi
            $table->string('type'); // cover_material, cover_color, embossing_name, font_style, size, packaging
            $table->string('value'); // Nilai opsi
            $table->decimal('price_adjustment', 10, 2)->default(0); // Penyesuaian harga
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customizations');
    }
};
