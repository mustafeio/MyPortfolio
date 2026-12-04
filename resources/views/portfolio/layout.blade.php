
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Mustafe Yasin | Portfolio')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#020d20] text-white antialiased">

    @include('portfolio.partials.navbar')

    <main>
        @yield('content')
    </main>

</body>
</html>
