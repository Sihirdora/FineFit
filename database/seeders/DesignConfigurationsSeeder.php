<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DesignConfigurationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // PENTING: Hapus data di tabel anak (design_configurations) terlebih dahulu
        DB::table('design_configurations')->truncate();
        
        // Catatan: Tidak perlu insert data di sini, karena ini hanya tabel transaksi.
    }
}