<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DesignOptionSeeder extends Seeder
{
    public function run(): void
    {
        // Menonaktifkan Foreign Key Checks sementara untuk TRUNCATE
        Schema::disableForeignKeyConstraints();
        DB::table('design_options')->truncate();
        Schema::enableForeignKeyConstraints();

        // Ambil ID Product Type yang sudah dibuat
        $tshirtId = DB::table('product_types')->where('name', 'T-Shirt')->value('id') ?? 1;

        $options = [];
        
        // --- 1. WARNA (COLORS) ---
        $colors = [
            ['label' => 'Red', 'value' => '#E53E3E', 'adjustment' => 0],
            ['label' => 'Navy', 'value' => '#3182CE', 'adjustment' => 0],
            ['label' => 'Purple', 'value' => '#805AD5', 'adjustment' => 5000],
            ['label' => 'Pink', 'value' => '#D53F8C', 'adjustment' => 5000],
            ['label' => 'Brown', 'value' => '#8B543D', 'adjustment' => 0],
            ['label' => 'Teal', 'value' => '#38B2AC', 'adjustment' => 2000],
        ];
        foreach ($colors as $c) {
            $options[] = ['product_type_id' => $tshirtId, 'category' => 'Colors', 'label' => $c['label'], 'value' => $c['value'], 'price_adjustment' => $c['adjustment'], 'created_at' => now(), 'updated_at' => now()];
        }
        
        // --- 2. UKURAN (SIZE) ---
        $sizes = [
            ['label' => 'Normal', 'adjustment' => 0],
            ['label' => 'Oversize', 'adjustment' => 15000],
            ['label' => 'Slim Fit', 'adjustment' => 5000],
        ];
        foreach ($sizes as $s) {
            $options[] = ['product_type_id' => $tshirtId, 'category' => 'Size', 'label' => $s['label'], 'value' => null, 'price_adjustment' => $s['adjustment'], 'created_at' => now(), 'updated_at' => now()];
        }
        
        // --- 3. DETAIL KUSTOM (CUSTOM DETAILS) ---
        $details = [
            ['label' => 'Pocket Type', 'option_label' => 'Kantong Dada', 'adjustment' => 10000],
            ['label' => 'Pocket Type', 'option_label' => 'Tanpa Kantong', 'adjustment' => 0],
            ['label' => 'Embroidery', 'option_label' => 'Logo Kecil', 'adjustment' => 25000],
            ['label' => 'Embroidery', 'option_label' => 'Tanpa Bordir', 'adjustment' => 0],
        ];
        foreach ($details as $d) {
            $options[] = ['product_type_id' => $tshirtId, 'category' => $d['label'], 'label' => $d['option_label'], 'value' => null, 'price_adjustment' => $d['adjustment'], 'created_at' => now(), 'updated_at' => now()];
        }


        if (!empty($options)) {
            DB::table('design_options')->insert($options);
        }
    }
}