
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Login | Portfolio</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-950 text-white">

    <div class="min-h-screen flex items-center justify-center px-6 py-12">

        <div class="w-full max-w-md">

            <!-- Branding -->
            <div class="text-center mb-8">

                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-blue-600 mb-4">
                    <span class="text-2xl font-bold">MY</span>
                </div>

                <h1 class="text-3xl font-bold tracking-tight">
                    Admin Portal
                </h1>

                <p class="text-slate-400 mt-2">
                    Manage your portfolio
                </p>

            </div>

            <!-- Login Card -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl">

                {{ $slot }}

            </div>

            <p class="text-center text-sm text-slate-500 mt-6">
                &copy; {{ date('Y') }} Portfolio. All rights reserved.
            </p>

        </div>

    </div>

</body>
</html>
