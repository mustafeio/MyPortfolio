@php
    $navLinks = [
        'portfolio.home' => 'Home',
        'portfolio.about' => 'About',
        'portfolio.skills' => 'Skills',
        'portfolio.projects' => 'Projects',
        'portfolio.certificates' => 'Certificates',
        'portfolio.education' => 'Education',
    ];
@endphp

<nav aria-label="Main" class="sticky top-0 z-50 border-b border-line/50 bg-night/95 backdrop-blur-lg">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">

        <a href="{{ route('portfolio.home') }}"
           class="font-display text-xl font-bold text-ink">
            Doodane Tech
        </a>

        <div class="hidden items-center gap-7 text-sm text-mist lg:flex">
            @foreach($navLinks as $route => $label)
                <a href="{{ route($route) }}"
                   @if(request()->routeIs($route)) aria-current="page" @endif
                   class="border-b-2 py-1 hover:text-signal {{ request()->routeIs($route) ? 'border-signal text-signal' : 'border-transparent' }}">{{ $label }}</a>
            @endforeach

            <a href="{{ route('portfolio.contact') }}"
               @if(request()->routeIs('portfolio.contact')) aria-current="page" @endif
               class="rounded-md bg-signal px-5 py-2.5 font-semibold text-night hover:bg-ink">
                Contact
            </a>

            <x-theme-toggle class="-ml-3 -mr-2" />
        </div>

        <div class="flex items-center gap-1 lg:hidden">
            <x-theme-toggle />

            <button id="menuButton"
                    type="button"
                    class="-mr-2 px-2 text-2xl text-signal"
                    aria-label="Open navigation menu"
                    aria-controls="mobileMenu"
                    aria-expanded="false">
                ☰
            </button>
        </div>
    </div>

    <div id="mobileMenu" class="hidden border-t border-line/50 px-6 py-3 lg:hidden">
        <div class="flex flex-col text-mist">
            @foreach($navLinks + ['portfolio.contact' => 'Contact'] as $route => $label)
                <a href="{{ route($route) }}"
                   @if(request()->routeIs($route)) aria-current="page" @endif
                   class="py-3 {{ request()->routeIs($route) ? 'font-semibold text-signal' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>
</nav>

<script>
    const menuButton = document.getElementById('menuButton');
    const mobileMenu = document.getElementById('mobileMenu');

    menuButton.addEventListener('click', function () {
        mobileMenu.classList.toggle('hidden');

        const isOpen = !mobileMenu.classList.contains('hidden');
        menuButton.setAttribute('aria-expanded', isOpen);
        menuButton.setAttribute('aria-label', isOpen ? 'Close navigation menu' : 'Open navigation menu');
        menuButton.textContent = isOpen ? '✕' : '☰';
    });
</script>
