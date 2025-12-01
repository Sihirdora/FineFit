<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ProductType;
use App\Models\Material;
use App\Models\DesignOption;
use App\Models\DesignConfiguration; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log; 

class DesignCustomizer extends Component
{
    // Menggunakan type hint Collection
    // LIVEWIRE 3: Properti yang diisi di mount harus dideklarasikan di sini.
    public Collection $productTypes;
    public Collection $materials;
    
    // DesignOptions harusnya tidak dijadikan properti publik Collection 
    // karena bisa jadi koleksi besar. Lebih baik dihitung di method render/property. 
    // Saya akan menghapusnya dari deklarasi publik dan menjadikannya properti terhitung (computed property).

    // Properti state
    public $selectedProductTypeId = 0;
    public $selectedMaterialId = 0;
    public $selectedOptions = []; 
    public $finalPrice = 0;
    
    // PENTING: Gunakan computed property untuk Design Options
    // agar data selalu terfilter berdasarkan $selectedProductTypeId saat ini.
    public function getDesignOptionsProperty(): Collection
    {
        // 1. Ambil DesignOption yang terkait dengan selectedProductTypeId
        $options = DesignOption::where('product_type_id', $this->selectedProductTypeId)
                               ->get();

        // 2. Kelompokkan berdasarkan 'category'
        $groupedOptions = $options->groupBy('category');
        
        return $groupedOptions;
    }

    public function mount()
    {
        // 1. Inisialisasi properti (Di Livewire 3, ini sering tidak diperlukan karena Collection ditipe hint)
        // Kita langsung ambil data dari DB

        $dbProductTypes = ProductType::all();
        $dbMaterials = Material::all();

        // --- LOGIC UTAMA: Ambil Data Database atau Fallback ---
        
        if ($dbProductTypes->isEmpty() || $dbMaterials->isEmpty()) {
            Log::warning("FineFit: Database kosong. Menggunakan data statis.");
            
            // Isi properti dengan data statis (Untuk Debugging)
            $this->productTypes = collect([
                (object)['id' => 1, 'name' => 'T-Shirt', 'base_price' => 75000, 'default_image_url' => '/images/mockup-tshirt.png'],
                (object)['id' => 2, 'name' => 'Jacket', 'base_price' => 250000, 'default_image_url' => '/images/mockup-jacket.png'],
            ]);

            $this->materials = collect([
                (object)['id' => 1, 'name' => 'Cotton', 'price_per_unit' => 45000],
                // ...
            ]);
            
            // NOTE: Di mode statis, designOptions akan ditangani oleh property di bawah.
        } else {
            // 🚨 PERBAIKAN: Gunakan data Database
            $this->productTypes = $dbProductTypes;
            $this->materials = $dbMaterials;
        }

        // 2. Set Pilihan Awal (Default)
        if ($this->productTypes->isNotEmpty()) {
            $this->selectedProductTypeId = $this->productTypes->first()->id;
        }
        if ($this->materials->isNotEmpty()) {
            $this->selectedMaterialId = $this->materials->first()->id;
        }
        
        // 3. Set Default Options berdasarkan selectedProductTypeId yang baru
        $this->setDefaultOptions();

        // 4. Hitung harga awal
        $this->calculatePrice();
    }
    
    // PERBAIKAN BARU: Set opsi default (misalnya, ambil opsi termurah dari setiap kategori)
    public function setDefaultOptions()
    {
        // Hanya dijalankan jika ada product type yang dipilih
        if (!$this->selectedProductTypeId) return;

        $defaultOptions = [];
        $groupedOptions = $this->designOptions; // Menggunakan computed property

        foreach ($groupedOptions as $category => $options) {
            // Ambil opsi dengan harga penyesuaian terendah sebagai default
            $defaultOption = $options->sortBy('price_adjustment')->first();
            if ($defaultOption) {
                // Gunakan nama kategori sebagai key, dan ID opsi sebagai value
                $defaultOptions[$category] = $defaultOption->id; 
            }
        }
        
        $this->selectedOptions = $defaultOptions;
    }
    
    // PERBAIKAN BARU: Panggil setDefaultOptions dan calculatePrice saat Product Type berubah
    public function updatedSelectedProductTypeId($value)
    {
        $this->setDefaultOptions();
        $this->calculatePrice();
    }
    
    // Memperbaiki calculatePrice
    public function calculatePrice()
    {
        // Cari data di koleksi
        $product = $this->productTypes->firstWhere('id', $this->selectedProductTypeId);
        $material = $this->materials->firstWhere('id', $this->selectedMaterialId);
        
        // Jika tidak ada produk atau material, harga 0 dan keluar
        if (!$product || !$material) {
             $this->finalPrice = 0;
             return;
        }
        
        // Harga Dasar
        $basePrice = $product->base_price + $material->price_per_unit; 
        
        // Hitung adjustment
        $adjustment = 0;
        
        // Ambil SEMUA design options yang saat ini aktif (sudah dikelompokkan)
        // Kita perlu meratakan semua opsi untuk mencari ID yang cocok
        $allDesignOptions = $this->designOptions->flatten();
        
        foreach ($this->selectedOptions as $selectedId) {
            $opt = $allDesignOptions->firstWhere('id', $selectedId);
            if ($opt) {
                 $adjustment += $opt->price_adjustment;
            }
        }

        $this->finalPrice = $basePrice + $adjustment;
    }
    
    public function updated($propertyName)
    {
        // Hanya hitung ulang harga jika ada perubahan pada opsi yang dipilih atau material
        if (str_starts_with($propertyName, 'selected') || $propertyName === 'selectedProductTypeId') {
             $this->calculatePrice();
        }
    }

    public function resetOptions()
    {
        // ... (Logika reset Anda sudah OK, tetapi perlu memanggil setDefaultOptions)
        $this->selectedProductTypeId = $this->productTypes->first()->id ?? null;
        $this->selectedMaterialId = $this->materials->first()->id ?? null;
        
        $this->setDefaultOptions(); // Reset ke opsi default
        
        $this->calculatePrice();
        session()->flash('info', 'Opsi desain telah diatur ulang.');
    }

    public function addToCart()
    {
        // Logika Anda sudah bagus, tetapi pastikan route dan model tersedia
        // ...
         if (!Auth::check()) {
            session()->flash('error', 'Anda harus login untuk menambahkan item ke keranjang.');
            return; // Hapus redirect jika Anda menggunakan modal/js redirect di Blade
        }
        
        // ... (Logika penyimpanan) ...
        try {
            // Pastikan Anda memproses selected_options ke JSON/String jika kolomnya TEXT
            $config = DesignConfiguration::create([
                'user_id' => Auth::id(),
                'product_type_id' => $this->selectedProductTypeId,
                'material_id' => $this->selectedMaterialId,
                'selected_options' => json_encode($this->selectedOptions), // Simpan sebagai JSON string
                'final_price' => $this->finalPrice,
                'status' => 'In Cart',
            ]);

            return redirect()->route('checkout.index')->with('success', 'Desain berhasil ditambahkan ke keranjang!');
            
        } catch (\Exception $e) {
            Log::error("Gagal menyimpan desain: " . $e->getMessage());
            session()->flash('error', 'Terjadi kesalahan saat menyimpan. Silakan coba lagi.');
        }
    }

    public function render()
    {
        // DesignOptions sekarang tersedia melalui $this->designOptions
        return view('livewire.design-customizer');
    }
}