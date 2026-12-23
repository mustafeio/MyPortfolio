<x-guest-layout>

    
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email Address" class="text-ink" />

            <x-text-input
                id="email"
                class="block mt-2 w-full bg-night border-line text-ink focus:border-signal focus:ring-signal"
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
            <x-input-label for="password" value="Password" class="text-ink" />

            <x-text-input
                id="password"
                class="block mt-2 w-full bg-night border-line text-ink focus:border-signal focus:ring-signal"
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
                    class="rounded border-line bg-night text-signal focus:ring-signal"
                >

                <span class="ms-2 text-sm text-mist">
                    Remember me
                </span>
            </label>
        </div>

        <!-- Login Button -->
        <div class="mt-7">
            <button type="submit" class="w-full rounded-md border-2 border-signal bg-signal px-6 py-3 font-semibold text-night hover:border-ink hover:bg-ink">Sign in</button>
        </div>

    </form>

</x-guest-layout>
