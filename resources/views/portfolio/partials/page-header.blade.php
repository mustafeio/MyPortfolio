{{-- The path from Home (your photo) to this page (its device on the map) --}}
<header class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-9 gap-y-7 px-6 pb-14 pt-14">
    <div class="flex items-center">
        <a href="{{ route('portfolio.home') }}" aria-label="Back to Home"
           class="block h-[76px] w-[68px] overflow-hidden rounded-box border-2 border-signal hover:border-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-signal">
            @if($profile?->profile_image)
                <img src="{{ asset('storage/' . $profile->profile_image) }}" alt="" class="h-full w-full object-cover object-[50%_20%]">
            @else
                <span class="flex h-full w-full items-center justify-center bg-device font-display text-xl font-extrabold text-signal">MY</span>
            @endif
        </a>
        <span aria-hidden="true" class="h-1 w-12 bg-signal"></span>
        <span class="flex h-[66px] w-[66px] items-center justify-center rounded-box bg-signal text-night">
            @include('portfolio.partials.device-icon', ['device' => $device])
        </span>
    </div>

    <div class="min-w-0 flex-[1_1_300px]">
        <h1 class="font-display text-[clamp(2.5rem,4.6vw,4rem)] font-extrabold leading-[1.05] tracking-tight">{{ $title }}</h1>
        @isset($lead)
            <p class="mt-3 max-w-prose text-lg text-mist">{{ $lead }}</p>
        @endisset
    </div>
</header>
