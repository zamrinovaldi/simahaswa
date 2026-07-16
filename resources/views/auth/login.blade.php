<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4 bg-green-100 text-green-700 p-3 rounded flex items-center gap-2" :status="session('status')" />

    @if (session('status'))
        <div class="mb-4 bg-green-100 text-green-700 p-3 rounded flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <i class="fa-regular fa-user text-gray-400"></i>
                </div>
                <input id="email" class="block w-full pl-10 pr-3 py-2 border border-gray-200 rounded bg-blue-50 focus:border-blue-500 focus:ring-blue-500" type="email" name="email" value="{{ old('email', 'admin@simahaswa.com') }}" required autofocus autocomplete="username" placeholder="Email" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-4">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <i class="fa-solid fa-lock text-gray-400"></i>
                </div>
                <input id="password" class="block w-full pl-10 pr-3 py-2 border border-gray-200 rounded bg-blue-50 focus:border-blue-500 focus:ring-blue-500"
                                type="password"
                                name="password"
                                value="password123"
                                required autocomplete="current-password" placeholder="Password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mb-6">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                <span class="ms-2 text-sm text-gray-500">Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-4 rounded-full flex justify-center items-center gap-2 transition-colors">
            <i class="fa-solid fa-arrow-right-to-bracket"></i> Login
        </button>
    </form>
</x-guest-layout>
