@php
    $ownerName = $profile?->full_name ?: 'Mustafe Yasin Mohamed';
    $metaDescription = $settings->get('site_description')
        ?: $profile?->bio
        ?: 'Portfolio of '.$ownerName.': projects, skills, certificates and education in networking and cybersecurity.';
    $metaDescription = \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish($metaDescription), 155);
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-smooth" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Mustafe Yasin | Portfolio')</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Preview shown when the link is shared on WhatsApp, LinkedIn, Facebook... --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $settings->get('site_title') ?: $ownerName }}">
    <meta property="og:title" content="@yield('title', 'Mustafe Yasin | Portfolio')">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($profile?->profile_image)
        <meta property="og:image" content="{{ asset('storage/' . $profile->profile_image) }}">
    @endif

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=red-hat-display:700,800|red-hat-text:400,500,600&display=swap" rel="stylesheet">

    <x-theme-script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-night font-body text-ink antialiased">

    <a href="#content"
       class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-lg focus:bg-signal focus:px-4 focus:py-2 focus:font-semibold focus:text-night">
        Skip to content
    </a>

    @include('portfolio.partials.navbar')

    <main id="content" class="flex-1">
        @yield('content')
    </main>

    @include('portfolio.partials.footer')

</body>
</html>
