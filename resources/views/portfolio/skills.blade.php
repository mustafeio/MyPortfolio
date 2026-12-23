@extends('portfolio.layout')

@section('title', 'Skills | Mustafe Yasin')

@section('content')
@include('portfolio.partials.page-header', ['device' => 'skills', 'title' => 'My skills'])

@forelse($skillGroups as $category => $skills)
    <section class="border-t border-line/50">
        <div class="mx-auto flex max-w-7xl flex-wrap gap-x-14 gap-y-8 px-6 py-16">
            <h2 class="min-w-0 flex-[1_1_280px] font-display text-[clamp(2rem,3.4vw,2.75rem)] font-bold leading-tight">{{ $category }}</h2>

            <ul class="ml-2 flex min-w-0 flex-[2_1_440px] flex-col gap-7 self-start border-l-2 border-line pl-7">
                @foreach($skills as $skill)
                    <li class="relative">
                        <span aria-hidden="true" class="absolute -left-9 top-2 h-3.5 w-3.5 rounded-full border-2 border-signal bg-night"></span>
                        <div class="flex flex-wrap items-baseline justify-between gap-x-6">
                            <h3 class="text-xl font-semibold">{{ $skill->name }}</h3>
                            <p class="text-signal">{{ $skill->proficiency }}</p>
                        </div>
                        @if($skill->description)
                            <p class="mt-1.5 max-w-prose leading-relaxed text-mist">{{ $skill->description }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@empty
    <p class="mx-auto max-w-7xl px-6 pb-20 text-lg text-mist">Skills will be listed here soon.</p>
@endforelse
@endsection
