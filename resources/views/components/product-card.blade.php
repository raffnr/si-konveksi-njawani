@props(['produk'])

<div class="group relative">
    <a href="{{ route('produk.show', $produk->id_produk) }}" class="group relative block">
        <div class="">
        <div class="img-container">
            <img src="{{ asset('images/produk/' . $produk->id_produk. '.jpg') }}" alt="{{ $produk->nama_produk }}">
        </div>
        <div class="content-container text-center">
            <h1 class="font-bold text-xl">{{ $produk->nama_produk }}</h1>
            <p class="mt-2">S-3XL | Min Order 24pcs <br>
Harga mulai Rp{{ number_format($produk->harga, 0, ',', '.') }}</p>
        </div>
        </div>
    </a>
</div>