<x-frontend-layout>
    <div class="bg-white">
        <div class="mx-auto max-w-2xl px-4 py-16 sm:px-6 sm:py-24 lg:max-w-7xl lg:px-8">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 mb-24">Produk</h2>

            <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                @forelse ($produks as $produk)
                    <x-product-card :produk="$produk" />
                @empty
                    <p class="col-span-4 text-center text-gray-500">Saat ini belum ada produk yang tersedia.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-frontend-layout>