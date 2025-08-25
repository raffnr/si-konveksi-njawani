@props(['pesanan'])

@php
    // Logika untuk menentukan status mana yang sudah aktif
    $statuses = ['pembayaran dp', 'diproses', 'pelunasan', 'dikirim', 'sampai'];
    $currentStatusIndex = array_search(strtolower($pesanan->status_pesanan), $statuses);
    if ($pesanan->status_pembayaran === 'dp_paid') {
        $currentStatusIndex = max($currentStatusIndex, 1); // Pastikan minimal 'diproses' aktif jika DP lunas
    }
@endphp

<div class="bg-white border border-gray-200 rounded-lg p-6 flex flex-col sm:flex-row gap-6">
    <div class="w-full sm:w-48 flex-shrink-0">
        @if($pesanan->detailPesanans->first() && $pesanan->detailPesanans->first()->produk)
            <img src="{{ asset('images/produk/' . $pesanan->detailPesanans->first()->produk->id_produk . '.jpg') }}" alt="Produk" class="rounded-md object-cover w-full h-full bg-gray-100">
        @endif
    </div>

    <div class="flex-grow">
        @if($pesanan->detailPesanans->first() && $pesanan->detailPesanans->first()->produk)
            <h2 class="text-xl font-bold text-gray-900">{{ $pesanan->detailPesanans->first()->produk->nama_produk }}</h2>
        @endif
        
        <div class="mt-1 text-sm text-gray-500 space-y-1">
            <p>No Pesanan: {{ $pesanan->id_pesanan_midtrans ?? 'N/A' }}</p>
            <p>Kuantitas: {{ $pesanan->detailPesanans->first()->kuantitas ?? 'N/A' }}x</p>
            <p>Tanggal: {{ $pesanan->tanggal->format('d/m/Y') }}</p>
        </div>

        <div class="mt-6">
            <p class="text-sm font-medium text-gray-700 mb-3">Status Pesanan</p>
            <div class="flex items-center">
                @foreach ($statuses as $index => $status)
                    {{-- Lingkaran Status --}}
                    <div class="flex flex-col items-center">
                        <div @class([
                            'h-4 w-4 rounded-full flex items-center justify-center',
                            'bg-green-600' => $index <= $currentStatusIndex,
                            'bg-gray-300' => $index > $currentStatusIndex,
                        ])>
                            @if ($index <= $currentStatusIndex)
                                <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            @endif
                        </div>
                        <p class="mt-2 text-xs text-center capitalize">{{ $status }}</p>
                    </div>

                    {{-- Garis Penghubung (kecuali untuk status terakhir) --}}
                    @if (!$loop->last)
                        <div @class([
                            'flex-1 h-0.5',
                            'bg-green-600' => $index < $currentStatusIndex,
                            'bg-gray-300' => $index >= $currentStatusIndex,
                        ])></div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <div class="flex-shrink-0 text-left sm:text-right">
        <p class="text-sm text-gray-500">Total</p>
        <p class="text-xl font-bold text-gray-900 mb-4">Rp{{ number_format($pesanan->total_biaya, 0, ',', '.') }}</p>
        <button class="w-full sm:w-auto px-5 py-2.5 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-custom-green hover:opacity-90">
            Cetak Nota
        </button>
    </div>
</div>