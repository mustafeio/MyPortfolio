@extends('portfolio.layout')

@section('title', 'About | Mustafe Yasin')

@section('content')
@include('portfolio.partials.page-header', ['device' => 'about', 'title' => 'About me', 'lead' => $profile?->professional_title])

<section class="border-t border-line/50">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-14 px-6 py-20">
        @if($profile?->profile_image)
            <img src="{{ asset('storage/' . $profile->profile_image) }}" alt="{{ $profile->full_name }}"
                 class="aspect-[5/6] w-full max-w-[380px] rounded-box border-2 border-signal object-cover object-[50%_20%]">
        @endif

        <div class="min-w-0 flex-[1_1_380px]">
            <h2 class="font-display text-[clamp(2rem,3.4vw,2.75rem)] font-bold leading-tight">{{ $profile?->full_name ?: 'Mustafe Yasin Mohamed' }}</h2>

            @if($profile?->bio)
                <p class="mt-5 max-w-prose whitespace-pre-line text-lg leading-relaxed text-mist">{{ $profile->bio }}</p>
            @endif

            <dl class="mt-8 grid gap-6 sm:grid-cols-2">
                @if($contactLocation)
                    <div>
                        <dt class="text-mist">Location</dt>
                        <dd class="mt-1 font-medium">{{ $contactLocation }}</dd>
                    </div>
                @endif

                @if($contactEmail)
                    <div>
                        <dt class="text-mist">Email</dt>
                        <dd class="mt-1 break-words font-medium"><a href="mailto:{{ $contactEmail }}" class="text-signal hover:text-ink">{{ $contactEmail }}</a></dd>
                    </div>
                @endif
            </dl>

            <div class="mt-9 flex flex-wrap gap-3.5">
                <a href="{{ route('portfolio.contact') }}" class="rounded-md border-2 border-signal bg-signal px-6 py-3 font-semibold text-night hover:border-ink hover:bg-ink">Contact me</a>

                @if($profile?->cv_file)
                    <a href="{{ asset('storage/' . $profile->cv_file) }}" download class="rounded-md border-2 border-line px-6 py-3 font-semibold text-ink hover:border-signal hover:text-signal">Download CV</a>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
