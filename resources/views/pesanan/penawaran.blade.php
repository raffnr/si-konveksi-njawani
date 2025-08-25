<x-frontend-layout>
    <x-slot name="title">Surat Penawaran</x-slot>

    <div class="py-16 sm:py-24">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">Surat Penawaran</h1>

            <div class="mt-12 flex flex-col lg:flex-row gap-x-12">
                <div class="w-full lg:w-1/3">
                    <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-lg bg-gray-100">
                         <img src="{{ asset('images/produk/' . $produk->id_produk . '.jpg') }}" alt="{{ $produk->nama_produk }}" class="h-full w-full object-contain object-center">
                    </div>
                </div>

                <div class="w-full lg:w-2/3 mt-8 lg:mt-0">
                    <div>
                           <p class="font-bold">{{ Auth::user()->nama }}</p>
                            <p class="text-gray-600">{{ Auth::user()->no_telepon }}</p>
    {{-- Mengambil alamat dari database, tampilkan '-' jika kosong --}}
                            <p class="text-gray-600">{{ Auth::user()->alamat ?? '-' }}</p> 
                    </div>

                    <div class="mt-6 border-t border-gray-200 pt-6">
                        <dl class="space-y-4">
                            <div class="flex justify-between"><dt class="text-gray-600">Nama Produk:</dt><dd class="font-medium">{{ $produk->nama_produk }}</dd></div>
                            <div class="flex justify-between"><dt class="text-gray-600">Bahan:</dt><dd class="font-medium">{{ $jenis_bahan }}</dd></div>
                            <div class="flex justify-between"><dt class="text-gray-600">Warna Bahan:</dt><dd class="font-medium">{{ $warna_bahan }}</dd></div>
                            <div class="flex justify-between"><dt class="text-gray-600">Ukuran:</dt><dd class="font-medium">{{ $ukuran }}</dd></div>
                            <div class="flex justify-between"><dt class="text-gray-600">Harga Satuan:</dt><dd class="font-medium">Rp{{ number_format($produk->harga, 0, ',', '.') }}</dd></div>
                            <div class="flex justify-between"><dt class="text-gray-600">Kuantitas:</dt><dd class="font-medium">{{ $quantity }} pcs</dd></div>
                            <div class="flex justify-between border-t pt-4"><dt class="text-gray-600">Subtotal</dt><dd class="font-medium">Rp{{ number_format($subtotal, 0, ',', '.') }}</dd></div>
                            <div class="flex justify-between"><dt class="text-gray-600">Down Payment (50% dari total)</dt><dd class="font-medium">Rp{{ number_format($down_payment, 0, ',', '.') }}</dd></div>
                        </dl>
                    </div>

                    <div class="mt-8 border-t border-gray-200 pt-6 flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-600">Down Payment:</p>
                            <p class="text-3xl font-bold">Rp{{ number_format($down_payment, 0, ',', '.') }}</p>
                        </div>

                        <form action="{{ route('payment.process') }}" method="POST">
                            @csrf
                            {{-- Kirim semua data yang dibutuhkan untuk membuat pesanan nanti --}}
                            <input type="hidden" name="product_id" value="{{ $produk->id_produk }}">
                            <input type="hidden" name="quantity" value="{{ $quantity }}">
                            <input type="hidden" name="jenis_bahan" value="{{ $jenis_bahan }}">
                            <input type="hidden" name="warna_bahan" value="{{ $warna_bahan }}">
                            <input type="hidden" name="ukuran" value="{{ $ukuran }}">
                            <input type="hidden" name="design_path" value="{{ $design_path }}">
                            <input type="hidden" name="total_biaya" value="{{ $subtotal }}">
                            <input type="hidden" name="down_payment" value="{{ $down_payment }}">

                            <button type="submit" class="rounded-md border border-transparent bg-custom-green px-8 py-3 text-base font-medium text-white hover:opacity-90">Bayar DP</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-frontend-layout>