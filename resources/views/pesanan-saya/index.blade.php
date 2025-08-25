<x-frontend-layout>
    <x-slot name="title">
        Pesanan Saya
    </x-slot>

    <div class="bg-white">
        <div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">Pesanan Saya</h1>

            <div class="mt-8 border-b border-gray-200">
                <nav class="-mb-px flex space-x-6" aria-label="Tabs">
                    <a href="#" class="border-custom-green text-custom-green whitespace-nowrap border-b-2 py-3 px-1 text-sm font-semibold">Diproses</a>
                    <a href="#" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-3 px-1 text-sm font-medium">Menunggu Pelunasan</a>
                    <a href="#" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-3 px-1 text-sm font-medium">Dikirim</a>
                    <a href="#" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 whitespace-nowrap border-b-2 py-3 px-1 text-sm font-medium">Sampai</a>
                </nav>
            </div>

            <div class="mt-8 space-y-8">
                @forelse ($pesanans as $pesanan)
                    <x-order-card :pesanan="$pesanan" />
                @empty
                    <div class="text-center py-12 border border-dashed rounded-lg">
                        <p class="text-gray-500">Anda belum memiliki riwayat pesanan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-frontend-layout>