
@extends('portfolio.layout')

@section('title', 'Home | Mustafe Yasin')

@section('content')

<section class="min-h-[85vh] flex items-center">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 lg:grid-cols-2">

        <div>
            <p class="mb-5 font-semibold tracking-widest text-cyan-400">
                Hello I'm
            </p>

            <h1 class="text-5xl font-bold leading-tight md:text-7xl">
                {{ $profile->full_name ?? 'Mustafe Yasin Mohamed' }}
            </h1>

            <h2 class="mt-5 text-2xl font-semibold text-cyan-400">
                {{ $profile->professional_title ?? 'Networking & Cybersecurity' }}
            </h2>

            <p class="mt-6 max-w-xl leading-8 text-slate-400">
                {{ $profile->bio ?? 'Welcome To My Personal Portfolio' }}
            </p>

            <div class="mt-9 flex flex-wrap gap-4">

                <a href="{{ route('portfolio.projects') }}"
                   class="rounded-lg bg-cyan-500 px-7 py-3 font-semibold text-[#020d20] hover:bg-cyan-400">
                    View Projects
                </a>

                <a href="{{ route('portfolio.contact') }}"
                   class="rounded-lg border border-cyan-500 px-7 py-3 font-semibold text-cyan-400 hover:bg-cyan-500 hover:text-[#020d20]">
                    Contact Me
                </a>

                @if($profile && $profile->cv_file)
                    <a href="{{ asset('storage/' . $profile->cv_file) }}"
                       download
                       class="rounded-lg border border-slate-500 px-7 py-3 font-semibold text-white hover:bg-slate-700">
                        Download CV
                    </a>
                @endif

            </div>
        </div>

        <div class="flex justify-center">
            @if($profile && $profile->profile_image)
                <img src="{{ asset('storage/' . $profile->profile_image) }}"
                     alt="{{ $profile->full_name }}"
                     class="h-72 w-72 rounded-full border-4 border-cyan-500 object-cover shadow-2xl shadow-cyan-500/20 md:h-96 md:w-96">
            @else
                <div class="flex h-72 w-72 items-center justify-center rounded-full border-4 border-cyan-500 bg-[#071a33] text-7xl font-bold text-cyan-400 md:h-96 md:w-96">
                    MY
                </div>
            @endif
        </div>

    </div>
</section>

@endsection
