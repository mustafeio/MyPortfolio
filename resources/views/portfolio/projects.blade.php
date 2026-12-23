@extends('portfolio.layout')

@section('title', 'Projects | Mustafe Yasin')

@section('content')
@include('portfolio.partials.page-header', ['device' => 'projects', 'title' => 'Projects'])

@forelse($projects as $project)
    <section class="border-t border-line/50">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-14 px-6 py-20">
            @include('portfolio.partials.project-card')
        </div>
    </section>
@empty
    <section class="border-t border-line/50">
        <div class="mx-auto max-w-7xl px-6 py-20">
            <h2 class="font-display text-[clamp(2rem,3.4vw,2.75rem)] font-bold leading-tight">My first projects are on the way</h2>
            <p class="mt-5 max-w-prose text-lg text-mist">Until then, you can see what I have learned.</p>
            <a href="{{ route('portfolio.certificates') }}" class="mt-7 inline-block rounded-md border-2 border-signal bg-signal px-6 py-3 font-semibold text-night hover:border-ink hover:bg-ink">See my certificates</a>
        </div>
    </section>
@endforelse
@endsection
