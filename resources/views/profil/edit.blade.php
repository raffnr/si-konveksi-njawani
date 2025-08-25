<x-frontend-layout>
    <x-slot name="title">Pengaturan Profil</x-slot>

    <div class="py-16 sm:py-24">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">Profil Pengguna</h1>

            {{-- Container utama dengan state Alpine.js --}}
            <div x-data="{ editMode: false }" class="mt-10 flex flex-col lg:flex-row gap-x-12">

                <div class="w-full lg:w-1/3">
                    <div class="aspect-w-1 aspect-h-1 w-48 h-48 mx-auto lg:mx-0 rounded-lg bg-gray-200 overflow-hidden">
                        <img src="{{ $user->foto_profil_url }}" alt="{{ $user->nama }}" class="h-full w-full object-cover">
                    </div>
                </div>

                <div class="w-full lg:w-2/3 mt-8 lg:mt-0">

                    <div x-show="!editMode">
                        <dl class="space-y-6">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Nama:</dt>
                                <dd class="mt-1 text-lg text-gray-900">{{ $user->nama }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Email:</dt>
                                <dd class="mt-1 text-lg text-gray-900">{{ $user->email }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">No Telepon:</dt>
                                <dd class="mt-1 text-lg text-gray-900">{{ $user->no_telepon }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Alamat:</dt>
                                <dd class="mt-1 text-lg text-gray-900">{{ $user->alamat ?? '-' }}</dd>
                            </div>
                        </dl>
                        <div class="mt-8">
                            <button @click="editMode = true" type="button" class="inline-flex items-center gap-x-2 rounded-md bg-custom-green px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:opacity-90">
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M2.695 14.763l-1.262 3.154a.5.5 0 00.65.65l3.155-1.262a4 4 0 001.343-.885L17.5 5.5a2.121 2.121 0 00-3-3L3.58 13.42a4 4 0 00-.885 1.343z" /></svg>
                                Edit Profil
                            </button>
                        </div>
                    </div>

                    <div x-show="editMode" style="display: none;">
                        <form method="post" action="{{ route('profil.update') }}">
                            @csrf
                            @method('patch')

                            <div class="space-y-6">
                                <div>
                                    <label for="nama" class="block text-sm font-medium leading-6 text-gray-900">Nama:</label>
                                    <div class="mt-2"><input type="text" name="nama" id="nama" value="{{ old('nama', $user->nama) }}" required class="block w-full rounded-md border-0 py-2.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-green-600"></div>
                                    <x-input-error class="mt-2" :messages="$errors->get('nama')" />
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium leading-6 text-gray-900">Email:</label>
                                    <div class="mt-2"><input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required class="block w-full rounded-md border-0 py-2.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-green-600"></div>
                                    <x-input-error class="mt-2" :messages="$errors->get('email')" />
                                </div>
                                <div>
                                    <label for="no_telepon" class="block text-sm font-medium leading-6 text-gray-900">No Telepon:</label>
                                    <div class="mt-2"><input type="text" name="no_telepon" id="no_telepon" value="{{ old('no_telepon', $user->no_telepon) }}" required class="block w-full rounded-md border-0 py-2.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-green-600"></div>
                                    <x-input-error class="mt-2" :messages="$errors->get('no_telepon')" />
                                </div>
                                <div>
                                    <label for="alamat" class="block text-sm font-medium leading-6 text-gray-900">Alamat:</label>
                                    <div class="mt-2"><textarea name="alamat" id="alamat" rows="3" class="block w-full rounded-md border-0 py-1.5 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-green-600">{{ old('alamat', $user->alamat) }}</textarea></div>
                                    <x-input-error class="mt-2" :messages="$errors->get('alamat')" />
                                </div>
                            </div>
                            <div class="mt-8 flex items-center gap-x-4">
                                <button type="submit" class="rounded-md bg-custom-green px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:opacity-90">Simpan Perubahan</button>
                                <button @click="editMode = false" type="button" class="rounded-md bg-white px-5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Batalkan</button>
                            </div>
                        </form>
                        @if (session('status') === 'profil-updated')
                            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600 mt-4">Tersimpan.</p>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-frontend-layout>