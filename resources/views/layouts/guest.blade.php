<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Login | Portfolio</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=red-hat-display:700,800|red-hat-text:400,500,600&display=swap" rel="stylesheet">

    <x-theme-script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-body antialiased bg-night text-ink">

    <x-theme-toggle class="absolute right-4 top-4" />

    <div class="min-h-screen flex items-center justify-center px-6 py-12">

        <div class="w-full max-w-md">

            <!-- Branding -->
            <div class="text-center mb-8">

                <img src="{{ asset('favicon.svg') }}" alt="" class="mx-auto mb-4 h-16 w-16">

                <h1 class="font-display text-3xl font-bold tracking-tight">
                    Admin
                </h1>

                <p class="text-mist mt-1">
                    Doodane Tech
                </p>

            </div>

            <!-- Login Card -->
            <div class="bg-panel border border-line/50 rounded-2xl p-8 shadow-2xl">

                {{ $slot }}

            </div>

            <p class="text-center text-sm text-mist mt-6">
                &copy; {{ date('Y') }} Doodane Tech
            </p>

        </div>

    </div>

</body>
</html>
