@extends('portfolio.layout')

@section('title', 'Home | Mustafe Yasin')

@section('content')

<section class="mx-auto flex max-w-7xl flex-wrap items-center gap-14 px-6 pb-20 pt-10 lg:pb-24">
    <div class="min-w-0 flex-[1_1_420px]">
        <h1 class="font-display text-[clamp(2.75rem,5.4vw,4.75rem)] font-extrabold leading-[1.02] tracking-tight">
            {{ $profile?->full_name ?: 'Mustafe Yasin Mohamed' }}
        </h1>

        <p class="mt-6 text-2xl font-medium leading-snug">
            {{ $profile?->professional_title ?: 'Networking and cybersecurity' }}
        </p>

        <p class="mt-4 max-w-md text-lg leading-relaxed text-mist">{{ $profile?->bio ?: 'Pick a device on the map to see my work, skills and certificates.' }}</p>

        <div class="mt-8 flex flex-wrap gap-3.5">
            @if($project)
                <a href="{{ route('portfolio.projects') }}" class="rounded-md border-2 border-signal bg-signal px-6 py-3 font-semibold text-night hover:border-ink hover:bg-ink">See my projects</a>
            @else
                <a href="{{ route('portfolio.contact') }}" class="rounded-md border-2 border-signal bg-signal px-6 py-3 font-semibold text-night hover:border-ink hover:bg-ink">Contact me</a>
            @endif

            @if($profile?->cv_file)
                <a href="{{ asset('storage/' . $profile->cv_file) }}" download
                   class="rounded-md border-2 border-line px-6 py-3 font-semibold text-ink hover:border-signal hover:text-signal">
                    Download CV
                </a>
            @endif
        </div>

        @if($socialLinks->isNotEmpty())
            <div class="mt-8">
                @include('portfolio.partials.social-icons')
            </div>
        @endif
    </div>

    @include('portfolio.partials.network-map')
</section>

@if($mainCertificate)
    <section class="border-t border-line/50">
        <div class="mx-auto flex max-w-7xl flex-wrap gap-14 px-6 py-20">
            @include('portfolio.partials.certificate-card', ['onHome' => true])

            @if($timeline->isNotEmpty())
                <ol class="ml-2 flex min-w-0 flex-[1_1_440px] flex-col gap-[18px] self-start border-l-2 border-line pl-7">
                    @foreach($timeline as $certificate)
                        <li class="relative flex gap-5 leading-relaxed">
                            <span aria-hidden="true" class="absolute -left-9 top-1.5 h-3.5 w-3.5 rounded-full border-2 border-signal bg-night"></span>
                            <span class="w-20 shrink-0 text-mist">{{ $certificate->issue_date?->format('M Y') }}</span>
                            <span class="min-w-0 font-medium">{{ $certificate->title }}</span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </section>
@endif

@if($project)
    <section class="border-t border-line/50">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-14 px-6 py-20 lg:py-24">
        @include('portfolio.partials.project-card', ['onHome' => true])
        </div>
    </section>
@endif

@endsection
