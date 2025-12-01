@extends('layouts.app') 

{{-- Asumsi Header/Sidebar sudah ditangani oleh layouts.app --}}

@section('content')
<main class="p-8 w-full">
    {{-- Hapus <div class="max-w-7xl mx-auto..."> agar konten mengikuti lebar utama --}}
    <div class="bg-white p-8 rounded-xl shadow-2xl">
        
        <!-- HEADER NAVIGASI KHUSUS DESIGN DI DALAM CONTAINER (DIHAPUS KARENA DUPLIKASI DENGAN layouts.app HEADER) -->
        {{-- <header class="mb-6 pb-4 border-b border-gray-100 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-gray-800">Design Customization</h1>
            ... (Search Bar dan Tombol Aksi)
        </header> --}}

        {{-- KONTEN LIVEWIRE DI SINI --}}
        <!-- Konten design-customizer.blade.php yang Anda berikan -->
        <div class="p-4"> 
            {{-- Hapus wire:poll.10s dari wrapper Livewire, lebih baik diletakkan di App.blade jika perlu refresh global --}}

            {{-- Notifikasi Sukses/Error --}}
            @if (session()->has('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 shadow-md" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if (session()->has('error') || session()->has('info'))
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-4 shadow-md" role="alert">
                    <span class="block sm:inline">{{ session('error') ?? session('info') }}</span>
                </div>
            @endif

            <h1 class="text-3xl font-bold mb-6 text-gray-800">Design Customization</h1>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                {{-- ============================================= --}}
                {{-- KOLOM KIRI: OPSI KUSTOMISASI --}}
                {{-- ============================================= --}}
                <div class="lg:col-span-2 space-y-8 p-6 bg-white rounded-lg shadow-xl">

                    {{-- 1. MODEL TYPE (T-Shirt, Hoodie, Dress) --}}
                    @if (isset($productTypes) && $productTypes->isNotEmpty())
                        <div>
                            <h3 class="text-xl font-semibold mb-3 border-b pb-2 text-brown-700">Model Type</h3>
                            <div class="flex flex-wrap gap-3">
                                @foreach ($productTypes as $productType)
                                    <button 
                                        wire:click="$set('selectedProductTypeId', {{ $productType->id }})"
                                        class="px-4 py-2 rounded-lg text-sm font-medium transition-colors border-2 shadow-sm
                                            @if (($selectedProductTypeId ?? null) == $productType->id) 
                                                bg-brown-700 text-white border-brown-700 font-bold 
                                            @else 
                                                bg-gray-100 text-gray-700 hover:bg-gray-200 border-gray-300
                                            @endif"
                                    >
                                        {{ $productType->name }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @else
                        {{-- Pesan fallback jika data kosong --}}
                        <div class="p-4 bg-red-50 text-red-600 border border-red-200 rounded text-sm">
                            <i class="fa-solid fa-exclamation-circle mr-1"></i>
                            Data <strong>Product Types</strong> tidak ditemukan. Pastikan data dikirim dari Controller/Livewire.
                        </div>
                    @endif

                    {{-- 2. FABRIC / MATERIAL --}}
                    @if (isset($materials) && $materials->isNotEmpty())
                        <div>
                            <h3 class="text-xl font-semibold mb-3 border-b pb-2 text-brown-700">Material Kain</h3>
                            <div class="flex flex-wrap gap-3">
                                @foreach ($materials as $material)
                                    <button 
                                        wire:click="$set('selectedMaterialId', {{ $material->id }})"
                                        class="px-4 py-2 rounded-lg text-sm font-medium transition-colors border-2 shadow-sm
                                            @if (($selectedMaterialId ?? null) == $material->id) 
                                                border-brown-700 bg-brown-50 font-bold ring-2 ring-brown-300
                                            @else 
                                                border-gray-200 bg-white hover:border-gray-400
                                            @endif"
                                    >
                                        {{ $material->name }} (Rp{{ number_format($material->price_per_unit) }})
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- 3. OPSI DINAMIS --}}
                    @foreach ($designOptions ?? [] as $category => $options)
                        @if($options instanceof \Illuminate\Support\Collection && $options->isNotEmpty())
                            <div wire:key="{{ $category }}-options">
                                <h3 class="text-xl font-semibold mb-3 border-b pb-2 text-brown-700">{{ $category }}</h3>
                                <div class="flex flex-wrap gap-3">
                                    @foreach ($options as $option)
                                        @php
                                            $isSelected = isset($selectedOptions[$category]) && $selectedOptions[$category] == $option->id;
                                            
                                            $priceText = '';
                                            if ($option->price_adjustment > 0) {
                                                $priceText = ' (+Rp' . number_format($option->price_adjustment, 0, ',', '.') . ')';
                                            }
                                        @endphp
                                        
                                        @if ($category == 'Colors')
                                            <button
                                                wire:click="$set('selectedOptions.{{ $category }}', {{ $option->id }})"
                                                style="background-color: {{ $option->value }}"
                                                title="{{ $option->label }} {{ $priceText }}"
                                                class="w-8 h-8 rounded-full border-2 transition-all shadow-sm
                                                    @if ($isSelected)
                                                        border-brown-700 ring-2 ring-offset-2 ring-brown-500
                                                    @else
                                                        border-gray-400 hover:ring-1 hover:ring-brown-300
                                                    @endif"
                                            ></button>
                                        @else
                                            <button 
                                                wire:click="$set('selectedOptions.{{ $category }}', {{ $option->id }})"
                                                class="px-4 py-2 rounded-lg text-sm font-medium transition-colors border-2 shadow-sm
                                                    @if ($isSelected) 
                                                        bg-brown-700 text-white border-brown-700 font-bold
                                                    @else 
                                                        bg-gray-100 text-gray-700 hover:bg-gray-200 border-gray-300
                                                    @endif"
                                            >
                                                {{ $option->label }} {{ $priceText }}
                                            </button>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach

                    {{-- ACTION BUTTONS --}}
                    <div class="pt-6 border-t mt-8 space-x-4 flex justify-end">
                        <button 
                            wire:click="resetOptions" 
                            class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 px-6 rounded-lg transition-colors shadow-lg"
                        >
                            Reset
                        </button>
                        <button 
                            wire:click="addToCart" 
                            class="bg-brown-700 hover:bg-brown-800 text-white font-semibold py-3 px-6 rounded-lg shadow-xl transition-colors"
                        >
                            <i class="fa-solid fa-cart-plus mr-2"></i> Tambahkan ke Keranjang
                        </button>
                    </div>

                </div>

                {{-- ============================================= --}}
                {{-- KOLOM KANAN: PREVIEW & HARGA --}}
                {{-- ============================================= --}}
                <div class="col-span-1 space-y-6">
                    {{-- 1. MOCKUP PREVIEW --}}
                    <div class="bg-white p-6 rounded-lg shadow-xl text-center border border-gray-200">
                        @php
                            $currentProduct = null;
                            if(isset($productTypes) && isset($selectedProductTypeId)) {
                                $currentProduct = $productTypes->firstWhere('id', $selectedProductTypeId);
                            }
                        @endphp
                        
                        <h3 class="text-xl font-bold mb-4">{{ $currentProduct->name ?? 'Pilih Model' }}</h3>

                        <img 
                            src="{{ $currentProduct->default_image_url ?? 'https://placehold.co/300x300?text=Pilih+Model' }}" 
                            alt="Product Preview" 
                            class="w-full h-auto object-contain bg-gray-50 rounded"
                            onerror="this.onerror=null;this.src='https://placehold.co/300x300?text=No+Image';"
                        >
                    </div>

                    {{-- 2. RINGKASAN HARGA --}}
                    <div class="bg-cream-200 p-6 rounded-lg shadow-xl border border-brown-300">
                        <h3 class="text-xl font-bold mb-3 text-brown-800">Harga Desain</h3>
                        <p class="text-gray-600">Total Harga:</p>
                        <p class="text-4xl font-extrabold text-brown-700">
                            Rp{{ number_format($finalPrice ?? 0, 0, ',', '.') }}
                        </p>
                        <p class="text-sm text-gray-500 mt-2">
                            <span wire:loading class="text-blue-500">
                                <i class="fa-solid fa-sync fa-spin mr-1"></i> Menghitung...
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- AKHIR KONTEN LIVEWIRE -->
        
    </div>
</main>

{{-- FOOTER KHUSUS INI DIHAPUS KARENA DUPLIKASI DENGAN @include('layouts.footer') di layouts.app --}}
{{-- <footer class="bg-white border-t border-gray-100 mt-8 p-8 text-sm text-gray-600">
    ... (Konten Footer)
</footer> --}}

@endsection