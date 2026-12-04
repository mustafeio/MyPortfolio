
<nav class="sticky top-0 z-50 border-b border-cyan-900/40 bg-[#020d20]/95 backdrop-blur-lg">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">

        <a href="{{ route('portfolio.home') }}"
           class="text-xl font-bold text-white">
            {{ 'Doodane - Tech' }}
            <!-- <span class="text-cyan-400"></span> -->
        </a>

        <div class="hidden lg:flex items-center gap-7 text-sm text-slate-300">
            <a href="{{ route('portfolio.home') }}" class="hover:text-cyan-400">Home</a>
            <a href="{{ route('portfolio.about') }}" class="hover:text-cyan-400">About</a>
            <a href="{{ route('portfolio.skills') }}" class="hover:text-cyan-400">Skills</a>
            <a href="{{ route('portfolio.projects') }}" class="hover:text-cyan-400">Projects</a>
            <a href="{{ route('portfolio.certificates') }}" class="hover:text-cyan-400">Certificates</a>
            <a href="{{ route('portfolio.education') }}" class="hover:text-cyan-400">Education</a>
            <a href="{{ route('portfolio.contact') }}"
               class="rounded-lg bg-cyan-500 px-5 py-2 font-semibold text-[#020d20] hover:bg-cyan-400">
                Contact
            </a>
        </div>

        <button id="menuButton"
                class="text-2xl text-cyan-400 lg:hidden"
                aria-label="Open navigation menu"
                aria-expanded="false">
            ☰
        </button>
    </div>

    <div id="mobileMenu" class="hidden border-t border-cyan-900/40 px-6 py-5 lg:hidden">
        <div class="flex flex-col gap-5 text-slate-300">
            <a href="{{ route('portfolio.home') }}">Home</a>
            <a href="{{ route('portfolio.about') }}">About</a>
            <a href="{{ route('portfolio.skills') }}">Skills</a>
            <a href="{{ route('portfolio.projects') }}">Projects</a>
            <a href="{{ route('portfolio.certificates') }}">Certificates</a>
            <a href="{{ route('portfolio.education') }}">Education</a>
            <a href="{{ route('portfolio.contact') }}">Contact</a>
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
        menuButton.textContent = isOpen ? '✕' : '☰';
    });
</script>
