<div class="p-4 bg-white rounded-xl shadow-lg">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Checkout Pesanan</h1>
    
    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    @if ($cartItems->isEmpty())
        <div class="p-10 text-center text-gray-500">
            <i class="fas fa-shopping-cart fa-3x mb-3"></i>
            <p class="text-xl font-semibold">Keranjang Anda Kosong.</p>
            <a href="{{ route('design.index') }}" class="mt-4 inline-block text-brown-700 hover:underline">Mulai Desain Sekarang</a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- ============================================= --}}
            {{-- KOLOM KIRI: RINGKASAN ITEM & PENGIRIMAN --}}
            {{-- ============================================= --}}
            <div class="lg:col-span-2 space-y-8">
                
                {{-- 1. RINGKASAN ITEM --}}
                <div>
                    <h2 class="text-2xl font-semibold mb-4 text-brown-700">Item dalam Keranjang ({{ $cartItems->count() }})</h2>
                    <div class="space-y-4">
                        @foreach ($cartItems as $item)
                            <div class="flex border p-4 rounded-lg bg-gray-50 items-center">
                                <img src="{{ $item->productType->default_image_url ?? 'https://placehold.co/80x80?text=No+Image' }}" 
                                     alt="Item Preview" class="w-20 h-20 object-cover rounded mr-4"
                                     onerror="this.onerror=null;this.src='https://placehold.co/80x80?text=No+Image';"
                                >
                                <div class="flex-1">
                                    <p class="font-bold text-gray-800">{{ $item->productType->name ?? 'Produk Kustom' }}</p>
                                    <p class="text-sm text-gray-600">Material: {{ $item->material->name ?? 'N/A' }}</p>
                                    {{-- Tampilkan opsi yang dipilih --}}
                                    <p class="text-xs text-gray-500">
                                        {{ implode(', ', array_map(fn($id, $category) => "$category", json_decode($item->selected_options ?? '[]', true) ?? [], array_keys(json_decode($item->selected_options ?? '[]', true) ?? []))) }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-lg text-brown-700">Rp{{ number_format($item->final_price, 0, ',', '.') }}</p>
                                    {{-- Tambahkan tombol hapus jika diperlukan --}}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- 2. DETAIL PENGIRIMAN --}}
                <div class="pt-6 border-t border-gray-200">
                    <h2 class="text-2xl font-semibold mb-4 text-brown-700">Alamat Pengiriman</h2>
                    <form wire:submit.prevent="processCheckout" class="space-y-4">
                        
                        <div>
                            <label for="shippingAddress" class="block text-sm font-medium text-gray-700">Alamat Lengkap</label>
                            <textarea wire:model="shippingAddress" id="shippingAddress" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:border-brown-500 focus:ring-brown-500 @error('shippingAddress') border-red-500 @enderror"></textarea>
                            @error('shippingAddress') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700">Kota</label>
                                <input type="text" wire:model="city" id="city" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm @error('city') border-red-500 @enderror">
                                @error('city') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="postalCode" class="block text-sm font-medium text-gray-700">Kode Pos</label>
                                <input type="text" wire:model="postalCode" id="postalCode" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm @error('postalCode') border-red-500 @enderror">
                                @error('postalCode') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- 3. METODE PEMBAYARAN --}}
                        <div class="pt-4 border-t border-gray-100">
                            <h2 class="text-2xl font-semibold mb-4 text-brown-700">Metode Pembayaran</h2>
                            <div class="space-y-3">
                                <label class="flex items-center">
                                    <input type="radio" wire:model="paymentMethod" value="Bank Transfer" class="form-radio text-brown-700">
                                    <span class="ml-3 text-gray-700 font-medium">Transfer Bank</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" wire:model="paymentMethod" value="Virtual Account" class="form-radio text-brown-700">
                                    <span class="ml-3 text-gray-700 font-medium">Virtual Account</span>
                                </label>
                            </div>
                        </div>
                        
                        {{-- Tombol Checkout di kolom ini (opsional, tapi baik untuk UX) --}}
                        <div class="mt-6">
                            <button type="submit" class="w-full bg-brown-700 hover:bg-brown-800 text-white font-semibold py-3 rounded-lg shadow-xl transition-colors disabled:opacity-50" wire:loading.attr="disabled">
                                <span wire:loading.remove>Lanjutkan ke Pembayaran (Rp{{ number_format($grandTotal, 0, ',', '.') }})</span>
                                <span wire:loading>Memproses Pesanan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ============================================= --}}
            {{-- KOLOM KANAN: RINGKASAN HARGA --}}
            {{-- ============================================= --}}
            <div class="lg:col-span-1">
                <div class="bg-cream-200 p-6 rounded-lg shadow-xl border border-brown-300 sticky top-4">
                    <h3 class="text-xl font-bold mb-4 text-brown-800">Ringkasan Pembayaran</h3>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal Item:</span>
                            <span class="font-medium">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Biaya Pengiriman:</span>
                            <span class="font-medium">Rp{{ number_format($shippingCost, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-gray-400 pt-3 flex justify-between items-center mt-3">
                            <span class="text-xl font-bold text-brown-700">Total Pembayaran:</span>
                            <span class="text-2xl font-extrabold text-brown-700">Rp{{ number_format($grandTotal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>