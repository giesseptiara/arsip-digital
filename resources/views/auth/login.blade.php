<x-guest-layout>

    <div class="-mx-6 -mt-8 mb-6 px-6 py-6
                bg-slate-900 → bg-slate-800
                rounded-t-lg">

        <div class="flex justify-center mb-3">
            <img
                src="{{ asset('images/logo-polri.png') }}"
                alt="POLRI"
                class="w-16 h-auto"
            >
        </div>

        <div class="text-center">
            <h1 class="text-white text-sm font-semibold tracking-wide">
                SISTEM PENGARSIPAN DIGITAL
            </h1>
            <p class="text-blue-100 text-xs mt-1">
                Kepolisian Daerah Sumatera Barat
            </p>
        </div>
    </div>

    <x-auth-session-status
        class="mb-4 text-center text-sm text-blue-700"
        :status="session('status')"
    />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label
                for="email"
                value="Email"
                class="text-gray-700 mb-1"
            />
            <x-text-input
                id="email"
                type="email"
                name="email"
                placeholder="nama@gmail.com"
                class="block w-full rounded-md
                       bg-gray-50 border border-gray-300
                       px-3 py-2.5
                       focus:bg-white
                       focus:border-blue-700
                       focus:ring-2 focus:ring-blue-700"
                required
                autofocus
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-600" />
        </div>

        <div>
            <x-input-label
                for="password"
                value="Password"
                class="text-gray-700 mb-1"
            />
            <x-text-input
                id="password"
                type="password"
                name="password"
                placeholder="••••••••"
                class="block w-full rounded-md
                       bg-gray-50 border border-gray-300
                       px-3 py-2.5
                       focus:bg-white
                       focus:border-blue-700
                       focus:ring-2 focus:ring-blue-700"
                required
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-600" />
        </div>

        <div class="flex items-center justify-between text-xs">
            <label class="flex items-center gap-2 text-gray-700">
                <input
                    type="checkbox"
                    name="remember"
                    class="rounded border-gray-300 text-blue-700 focus:ring-blue-700"
                >
                Ingat saya
            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="text-blue-700 hover:text-blue-900 transition"
                >
                    Lupa password?
                </a>
            @endif
        </div>

        <x-primary-button
            class="w-full justify-center py-2.5
                   bg-slate-900 → bg-slate-800
                   focus:bg-blue-900
                   text-white tracking-wide"
        >
            MASUK
        </x-primary-button>
    </form>

</x-guest-layout>
