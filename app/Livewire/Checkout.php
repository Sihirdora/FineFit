<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\DesignConfiguration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log; // 🚨 PERBAIKAN: Impor Facade Log

class Checkout extends Component
{
    // Properti untuk menampung item keranjang
    public Collection $cartItems;
    public $subtotal = 0;
    public $shippingCost = 25000;
    public $grandTotal = 0;

    // Properti untuk formulir pengiriman (Shipping Form)
    public $shippingAddress = '';
    public $city = '';
    public $postalCode = '';
    public $paymentMethod = 'Bank Transfer';

    // Inisialisasi data keranjang
    public function mount()
    {
        $this->cartItems = collect();
        
        if (Auth::check()) {
            // Ambil semua konfigurasi desain yang statusnya 'In Cart'
            $this->cartItems = DesignConfiguration::where('user_id', Auth::id())
                                                ->where('status', 'In Cart')
                                                ->with(['productType', 'material']) // Eager load relasi jika ada
                                                ->get();
            $this->calculateTotals();
        }
    }

    // Hitung ulang total harga
    public function calculateTotals()
    {
        $this->subtotal = $this->cartItems->sum('final_price');
        $this->grandTotal = $this->subtotal + $this->shippingCost;
    }

    // Proses Checkout
    public function processCheckout()
    {
        if ($this->cartItems->isEmpty()) {
            session()->flash('error', 'Keranjang belanja Anda kosong.');
            return;
        }

        // Validasi formulir pengiriman
        $this->validate([
            'shippingAddress' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'postalCode' => 'required|digits:5',
            'paymentMethod' => 'required|string',
        ]);

        try {
            // Update status semua item di keranjang menjadi 'Pending Payment'
            DesignConfiguration::where('user_id', Auth::id())
                                ->where('status', 'In Cart')
                                ->update(['status' => 'Pending Payment']);
            
            // Logika lanjutan untuk membuat Order baru (misalnya ke tabel 'orders')
            // ... [Tambahkan logika untuk Order di sini] ...

            session()->flash('success', 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran Anda.');
            $this->redirect(route('tracking.index'), navigate: true); // Redirect ke halaman Tracking
            
        } catch (\Exception $e) {
            // Penggunaan Log sekarang sudah benar karena Facade sudah diimpor
            \Illuminate\Support\Facades\Log::error("Gagal memproses checkout: " . $e->getMessage()); 
            session()->flash('error', 'Terjadi kesalahan saat checkout. Silakan coba lagi.');
        }
    }

    public function render()
    {
        return view('livewire.checkout');
    }
}