
<x-guest-layout>

    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">
            Welcome Back
        </h2>

        <p class="text-slate-400 text-sm mt-2">
            Sign in to manage your portfolio.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email Address" class="text-slate-300" />

            <x-text-input
                id="email"
                class="block mt-2 w-full bg-slate-800 border-slate-700 text-white focus:border-blue-500 focus:ring-blue-500"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="admin@example.com"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-5">
            <x-input-label for="password" value="Password" class="text-slate-300" />

            <x-text-input
                id="password"
                class="block mt-2 w-full bg-slate-800 border-slate-700 text-white focus:border-blue-500 focus:ring-blue-500"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Enter your password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="mt-5">
            <label class="inline-flex items-center">
                <input
                    type="checkbox"
                    name="remember"
                    class="rounded border-slate-600 bg-slate-800 text-blue-600 focus:ring-blue-500"
                >

                <span class="ms-2 text-sm text-slate-400">
                    Remember me
                </span>
            </label>
        </div>

        <!-- Login Button -->
        <div class="mt-7">
            <x-primary-button class="w-full justify-center bg-blue-600 hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800">
                Sign In
            </x-primary-button>
        </div>

    </form>

</x-guest-layout>
