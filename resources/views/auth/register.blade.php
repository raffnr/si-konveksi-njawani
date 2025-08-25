<x-auth-custom-layout>
    <h1 class="text-4xl font-bold text-gray-800">Register</h1>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-6">
        @csrf

        <div>
            <label for="name" class="text-sm font-medium text-gray-700">Name</label>
            <input id="name" name="nama" type="text" :value="old('nama')" required autofocus autocomplete="name"
                   class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-custom-green focus:border-custom-green sm:text-sm">
            <x-input-error :messages="$errors->get('nama')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="text-sm font-medium text-gray-700">Email address</label>
            <input id="email" name="email" type="email" :value="old('email')" required autocomplete="username"
                   class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-custom-green focus:border-custom-green sm:text-sm">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="no_telepon" class="text-sm font-medium text-gray-700">No. Telepon</label>
            <input id="no_telepon" name="no_telepon" type="text" :value="old('no_telepon')" required autocomplete="tel"
                   class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-custom-green focus:border-custom-green sm:text-sm">
            <x-input-error :messages="$errors->get('no_telepon')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="text-sm font-medium text-gray-700">Password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password"
                   class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-custom-green focus:border-custom-green sm:text-sm">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="text-sm font-medium text-gray-700">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                   class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-custom-green focus:border-custom-green sm:text-sm">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

         <div class="flex items-center">
            <input id="terms" type="checkbox" name="terms" required class="h-4 w-4 text-green-600 focus:ring-custom-green border-gray-300 rounded">
            <label for="terms" class="ml-2 block text-sm text-gray-900">Saya menyetujui <a href="#" class="underline">Syarat & Ketentuan</a></label>
        </div>

        <div>
           <button type="submit"
        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-custom-green hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-custom-green">
    Signup
</button>
        </div>
    </form>

    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">
            Punya akun?
            <a href="{{ route('login') }}" class="font-medium text-custom-green hover:text-green-500">
                Sign In
            </a>
        </p>
    </div>
</x-auth-custom-layout>