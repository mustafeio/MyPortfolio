@php
    $unread = \App\Models\Message::where('is_read', false)->count();
    $adminLinks = [
        ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
        ['Profile', 'admin.profile.edit', 'admin.profile.*'],
        ['Projects', 'admin.projects.index', 'admin.projects.*'],
        ['Certificates', 'admin.certificates.index', 'admin.certificates.*'],
        ['Skills', 'admin.skills.index', 'admin.skills.*'],
        ['Education', 'admin.education.index', 'admin.education.*'],
        ['Messages', 'admin.messages.index', 'admin.messages.*'],
        ['Settings', 'admin.settings.index', 'admin.settings.*'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>@yield('title') | Doodane Tech admin</title>

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=red-hat-display:700,800|red-hat-text:400,500,600&display=swap" rel="stylesheet">

    <x-theme-script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-night font-body text-ink antialiased lg:flex">

    <aside class="border-b border-line/50 bg-panel lg:sticky lg:top-0 lg:h-screen lg:w-52 lg:shrink-0 lg:overflow-y-auto lg:border-b-0 lg:border-r">
        <div class="flex items-center justify-between py-2.5 pl-6 pr-4 lg:pl-5 lg:pr-2">
            <a href="{{ route('admin.dashboard') }}" class="font-display text-lg font-bold">Doodane Tech</a>

            <div class="flex items-center gap-1">
                <x-theme-toggle />

                <button id="adminMenuButton" type="button"
                        class="-mr-2 rounded-md px-3 py-2 font-semibold text-signal lg:hidden"
                        aria-controls="adminMenu" aria-expanded="false">Menu</button>
            </div>
        </div>

        <div id="adminMenu" class="hidden px-3 pb-5 text-[15px] lg:block lg:px-2">
            <nav aria-label="Admin" class="flex flex-col gap-1">
                @foreach($adminLinks as [$label, $route, $pattern])
                    @php $active = request()->routeIs($pattern); @endphp
                    <a href="{{ route($route) }}" @if($active) aria-current="page" @endif
                       class="flex items-center justify-between rounded-md px-3 py-2.5 lg:py-2 {{ $active ? 'bg-signal font-semibold text-night' : 'text-mist hover:bg-device hover:text-ink' }}">
                        {{ $label }}
                        @if($route === 'admin.messages.index' && $unread > 0)
                            <span class="rounded-full px-2 text-sm font-semibold {{ $active ? 'bg-night text-signal' : 'bg-signal text-night' }}">{{ $unread }}<span class="sr-only"> unread</span></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="mt-4 border-t border-line/50 px-3 pt-4">
                <a href="{{ route('portfolio.home') }}" target="_blank" class="block py-2.5 text-signal lg:py-2 hover:text-ink">View my site</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="py-2.5 text-bad lg:py-2 hover:text-ink">Log out</button>
                </form>
            </div>
        </div>
    </aside>

    <main class="min-w-0 flex-1 px-6 py-10 lg:px-10">
        @yield('content')
    </main>

    <script>
        const adminMenuButton = document.getElementById('adminMenuButton');

        adminMenuButton.addEventListener('click', function () {
            const isHidden = document.getElementById('adminMenu').classList.toggle('hidden');
            adminMenuButton.setAttribute('aria-expanded', !isHidden);
            adminMenuButton.textContent = isHidden ? 'Menu' : 'Close';
        });
    </script>
</body>
</html>
