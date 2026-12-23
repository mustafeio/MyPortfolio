@extends('portfolio.layout')

@section('title', 'Certificates | Mustafe Yasin')

@section('content')
@include('portfolio.partials.page-header', ['device' => 'certificates', 'title' => 'Certificates'])

@if($mainCertificate)
    <section class="border-t border-line/50">
        <div class="mx-auto max-w-7xl px-6 py-20">
            @include('portfolio.partials.certificate-card')
        </div>
    </section>
@else
    <p class="mx-auto max-w-7xl px-6 pb-20 text-lg text-mist">Certificates will be listed here soon.</p>
@endif

@if($certificates->isNotEmpty())
    <section class="border-t border-line/50">
        <div class="mx-auto flex max-w-7xl flex-wrap gap-x-14 gap-y-8 px-6 py-20">
        <h2 class="min-w-0 flex-[1_1_280px] font-display text-[clamp(2rem,3.4vw,2.75rem)] font-bold leading-tight">Courses</h2>

        <ol class="ml-2 flex min-w-0 flex-[2_1_440px] flex-col gap-8 self-start border-l-2 border-line pl-7">
            @foreach($certificates as $certificate)
                <li class="relative">
                    <span aria-hidden="true" class="absolute -left-9 top-2 h-3.5 w-3.5 rounded-full border-2 border-signal bg-night"></span>
                    <h3 class="text-xl font-semibold">{{ $certificate->title }}</h3>
                    <p class="mt-1 text-mist">{{ $certificate->issuer }}@if($certificate->issue_date), {{ $certificate->issue_date->format('F Y') }}@endif</p>

                    @if($certificate->description)
                        <p class="mt-2 max-w-prose leading-relaxed text-mist">{{ $certificate->description }}</p>
                    @endif

                    <div class="flex flex-wrap gap-x-7">
                        @if($certificate->verification_url)
                            <a href="{{ $certificate->verification_url }}" target="_blank" rel="noopener noreferrer"
                               aria-label="Verify {{ $certificate->title }}" class="py-2.5 font-semibold text-signal underline underline-offset-4 hover:text-ink">Verify</a>
                        @endif

                        @if($certificate->certificate_file)
                            <a href="{{ asset('storage/' . $certificate->certificate_file) }}" target="_blank" rel="noopener noreferrer"
                               aria-label="View the {{ $certificate->title }} certificate" class="py-2.5 font-semibold text-signal underline underline-offset-4 hover:text-ink">View certificate</a>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
        </div>
    </section>
@endif
@endsection
