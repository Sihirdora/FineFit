<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents; 
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema; // Tambahkan ini

class MaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 🚨 PERBAIKAN: Gunakan Schema::disableForeignKeyConstraints() di sini juga
        // untuk memastikan TRUNCATE berhasil jika seeder dijalankan sendiri atau 
        // jika nested calls di master seeder tidak efektif.
        Schema::disableForeignKeyConstraints();
        
        DB::table('materials')->truncate(); 

        DB::table('materials')->insert([
            [
                'name' => 'Cotton',
                'description' => 'Soft and breathable',
                'price_per_unit' => 45000.00,
                'image_url' => '/images/fabrics/cotton.jpg',
                'is_featured' => true,
                'created_at' => now(), 
                'updated_at' => now(),
            ],
            [
                'name' => 'Linen',
                'description' => 'Airy and elegant drape',
                'price_per_unit' => 65000.00,
                'image_url' => '/images/fabrics/linen.jpg',
                'is_featured' => true,
                'created_at' => now(), 
                'updated_at' => now(),
            ],
            [
                'name' => 'Denim',
                'description' => 'Durable and timeless',
                'price_per_unit' => 80000.00,
                'image_url' => '/images/fabrics/denim.jpg',
                'is_featured' => true,
                'created_at' => now(), 
                'updated_at' => now(),
            ],
        ]);
        
        // Aktifkan kembali Foreign Key Check
        Schema::enableForeignKeyConstraints();
    }
}