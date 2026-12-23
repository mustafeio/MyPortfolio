{{-- Links to every page, drawn as a network. x and y are positions in % of the map. --}}
@php
    $devices = [
        ['portfolio.about', 'About', 14, 12],
        ['portfolio.skills', 'Skills', 14, 49],
        ['portfolio.education', 'Education', 14, 86],
        ['portfolio.projects', 'Projects', 86, 12],
        ['portfolio.certificates', 'Certificates', 86, 49],
        ['portfolio.contact', 'Contact', 86, 86],
    ];
@endphp

<nav aria-label="Network map" class="relative aspect-square w-full min-w-0 max-w-[640px] flex-[1_1_300px] sm:flex-[1_1_480px]">
    <div aria-hidden="true">
        <div class="absolute left-[14%] top-[12%] h-[74%] w-0.5 -translate-x-1/2 bg-line"></div>
        <div class="absolute left-[86%] top-[12%] h-[74%] w-0.5 -translate-x-1/2 bg-line"></div>
        <div class="absolute left-[14%] top-[49%] h-0.5 w-[18%] -translate-y-1/2 bg-line"></div>
        <div class="absolute left-[68%] top-[49%] h-1 w-[18%] -translate-y-1/2 bg-signal"></div>
    </div>

    @if($profile?->profile_image)
        <img src="{{ asset('storage/' . $profile->profile_image) }}" alt="{{ $profile->full_name }}"
             class="absolute left-[28%] top-[23%] h-[52%] w-[44%] rounded-box border-2 border-signal object-cover object-[50%_20%]">
    @else
        <div class="absolute left-[28%] top-[23%] flex h-[52%] w-[44%] items-center justify-center rounded-box border-2 border-signal bg-device font-display text-6xl font-extrabold text-signal">MY</div>
    @endif

    @foreach($devices as [$route, $label, $x, $y])
        @php $main = $route === 'portfolio.certificates'; @endphp
        <a href="{{ route($route) }}" style="left: {{ $x }}%; top: {{ $y }}%"
           class="group absolute flex w-24 -translate-x-1/2 -translate-y-[33px] flex-col items-center text-[15px] focus-visible:rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-signal {{ $main ? 'font-semibold text-signal' : 'font-medium text-ink' }}">
            <span class="flex h-[66px] w-[66px] items-center justify-center rounded-box border-2 transition-colors {{ $main ? 'border-signal bg-signal text-night group-hover:border-ink group-hover:bg-ink' : 'border-line bg-device group-hover:border-signal group-hover:text-signal' }}">
                @include('portfolio.partials.device-icon', ['device' => str_replace('portfolio.', '', $route)])
            </span>
            <span class="bg-night px-1.5 py-1">{{ $label }}</span>
        </a>
    @endforeach
</nav>
