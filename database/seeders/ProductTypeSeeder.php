<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProductTypeSeeder extends Seeder
{
    public function run(): void
    {
        // Menonaktifkan Foreign Key Checks sementara untuk TRUNCATE
        Schema::disableForeignKeyConstraints();
        DB::table('product_types')->truncate();
        Schema::enableForeignKeyConstraints();
        
        DB::table('product_types')->insert([
            ['id' => 1, 'name' => 'T-Shirt', 'base_price' => 75000, 'description' => 'Kaos lengan pendek standar.', 'default_image_url' => '/images/tshirt_mockup.png', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Hoodie', 'base_price' => 180000, 'description' => 'Jaket bertudung dengan saku depan.', 'default_image_url' => '/images/hoodie_mockup.png', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'Dress', 'base_price' => 220000, 'description' => 'Gaun santai untuk sehari-hari.', 'default_image_url' => '/images/dress_mockup.png', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'name' => 'Jacket', 'base_price' => 250000, 'description' => 'Jaket kasual tipis.', 'default_image_url' => '/images/jacket_mockup.png', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}