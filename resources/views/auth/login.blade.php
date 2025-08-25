<x-auth-custom-layout>
    <h1 class="text-4xl font-bold text-gray-800">Login</h1>
    <p class="mt-2 text-gray-600">Masukan Kredensial Anda untuk Mengakses</p>

    <x-auth-session-status class="my-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-6">
        @csrf

        <div>
            <label for="email" class="text-sm font-medium text-gray-700">Email address</label>
            <input id="email" name="email" type="email" :value="old('email')" required autofocus autocomplete="username"
                   class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-custom-green focus:border-custom-green sm:text-sm">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex justify-between items-center">
                <label for="password" class="text-sm font-medium text-gray-700">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm font-medium text-custom-green hover:text-green-500">
                        Forgot password?
                    </a>
                @endif
            </div>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                   class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-custom-green focus:border-custom-green sm:text-sm">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center">
            <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
            <label for="remember_me" class="ml-2 block text-sm text-gray-900">Ingat Saya</label>
        </div>


        <div>
           <button type="submit"
        class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-custom-green hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-custom-green">
    Login
</button>
        </div>
    </form>

    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-medium text-custom-green hover:text-green-500">
                Sign Up
            </a>
        </p>
    </div>
</x-auth-custom-layout>