<x-frontend-layout>
    {{-- Mengatur judul halaman secara dinamis --}}
    <x-slot name="title">
        Detail Produk: {{ $produk->nama_produk }}
    </x-slot>

    <div class="py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-x-24">

                <div class="w-full lg:w-1/2">
                    <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-lg bg-gray-100">
                        <img src="{{ asset('images/produk/' . $produk->id_produk . '.jpg') }}" alt="{{ $produk->nama_produk }}" class="h-full w-full object-contain object-center">
                    </div>
                </div>

                <div class="w-full lg:w-1/2 mt-10 lg:mt-0">
                    
                    <div>
                        <h1 class="text-4xl font-bold tracking-tight text-gray-900">{{ $produk->nama_produk }}</h1>
                        <div class="mt-3">
                            <p class="text-md text-gray-600">S-3XL | Min Order 24pcs</p>
                            <p class="text-xl tracking-tight text-gray-800 mt-2">Harga mulai Rp{{ number_format($produk->harga, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    {{-- Kita gunakan Alpine.js (x-data) untuk state management quantity --}}
                    <form action="{{ route('pesanan.review') }}" method="POST" enctype="multipart/form-data" class="mt-8" x-data="{ quantity: 24 }">
                        @csrf
                        {{-- Kirim ID produk secara tersembunyi --}}
                        <input type="hidden" name="product_id" value="{{ $produk->id_produk }}">

                        <div class="flex items-center justify-between">
    <h3 class="text-lg font-medium text-gray-900">Quantity:</h3>
    
    {{-- Kontainer untuk tombol dan input --}}
    <div class="flex items-center rounded-md border border-gray-300">
        
        {{-- Tombol Kurang --}}
        <button 
            type="button" 
            x-on:click="quantity = Math.max(24, quantity - 1)" 
            class="px-4 py-2 text-lg font-semibold text-gray-500 hover:bg-gray-100 rounded-l-md focus:outline-none">
            -
        </button>
        
        {{-- Input Angka --}}
        <input 
            type="text" 
            name="quantity" 
            x-model.number="quantity"
            class="w-16 text-center border-y-0 border-x border-gray-300 focus:ring-0 focus:border-gray-300 text-md font-semibold" 
            min="24">

        {{-- Tombol Tambah --}}
        <button 
            type="button" 
            x-on:click="quantity++" 
            class="px-4 py-2 text-lg font-semibold text-gray-500 hover:bg-gray-100 rounded-r-md focus:outline-none">
            +
        </button>

    </div>
</div>

                        <div class="mt-8 border-t border-gray-200 pt-8">
                            <h2 class="text-2xl font-semibold text-gray-900">Form Pemesanan</h2>
                            <div class="mt-6 grid grid-cols-1 gap-y-6">
                                
                                <div>
                                    <input type="text" name="jenis_bahan" id="jenis_bahan" required class="block w-full rounded-md border-gray-300 py-3 px-4 shadow-sm focus:border-custom-green focus:ring-custom-green sm:text-sm" placeholder="Jenis Bahan">
                                </div>
                                
                                <div>
                                    <input type="text" name="warna_bahan" id="warna_bahan" required class="block w-full rounded-md border-gray-300 py-3 px-4 shadow-sm focus:border-custom-green focus:ring-custom-green sm:text-sm" placeholder="Warna Bahan">
                                </div>
                                
                                <div>
                                    <input type="text" name="ukuran" id="ukuran" required class="block w-full rounded-md border-gray-300 py-3 px-4 shadow-sm focus:border-custom-green focus:ring-custom-green sm:text-sm" placeholder="Ukuran (Contoh: L:12, XL:12)">
                                </div>
                                
                                <div class="mt-2">
                                    <div x-data="{ focused: false }" class="flex justify-center rounded-md border-2 border-dashed border-gray-300 px-6 pt-8 pb-8" :class="{ 'border-green-500': focused }">
                                        <div class="space-y-1 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                            <div class="flex text-sm text-gray-600">
                                                <label for="design_file" class="relative cursor-pointer rounded-md bg-white font-medium text-green-700 focus-within:outline-none hover:text-green-600">
                                                    <span>Pilih file desain dari <span class="text-blue-500">komputer</span></span>
                                                    <input id="design_file" name="design_file" type="file" class="sr-only" @focus="focused = true" @blur="focused = false">
                                                </label>
                                            </div>
                                            <p class="text-xs text-gray-500">Max size: 5 MB</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-10">
                            <button type="submit" 
                                    class="w-full flex items-center justify-center rounded-md border border-transparent bg-custom-green px-8 py-3 text-base font-medium text-white hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-custom-green focus:ring-offset-2">
                                Buat Pesanan
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</x-frontend-layout>