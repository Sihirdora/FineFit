<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('design_options', function (Blueprint $table) {
            $table->id();
            // Foreign Key ke tabel product_types
            $table->foreignId('product_type_id')->constrained()->onDelete('cascade'); 
            
            $table->string('category', 50); // Contoh: 'Size', 'Color', 'Pocket'
            $table->string('label');        // Contoh: 'S', 'Hitam', 'Kantong Dada'
            $table->string('value')->nullable(); // Nilai visual (misal: kode HEX warna)
            $table->decimal('price_adjustment', 10, 2)->default(0); 
            
            $table->timestamps();

            // Opsional: Pastikan tidak ada duplikasi opsi untuk tipe produk tertentu
            $table->unique(['product_type_id', 'category', 'label']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('design_options');
    }
};