<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DesignDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. NONAKTIFKAN Foreign Key Check
        Schema::disableForeignKeyConstraints();

        // 2. PENGHAPUSAN (Urutan: Tabel Anak harus dihapus duluan)
        $this->call([
            // Hapus data transaksi/konfigurasi anak yang memiliki FK ke ProductType & Material
            DesignConfigurationsSeeder::class, 
            
            // Sekarang aman untuk TRUNCATE tabel induk (ProductType & Material)
            MaterialSeeder::class,
            ProductTypeSeeder::class,
        ]);
        
        // 3. PENGISIAN DATA (Urutan: Tabel Induk harus diisi duluan)
        $this->call([
            ProductTypeSeeder::class, // Ulangi panggilan untuk mengisi data Product Types
            MaterialSeeder::class,    // Ulangi panggilan untuk mengisi data Material
            DesignOptionSeeder::class, // Isi data Opsi yang merujuk ke Product Type
        ]);

        // 4. AKTIFKAN Foreign Key Check kembali
        Schema::enableForeignKeyConstraints();
    }
}