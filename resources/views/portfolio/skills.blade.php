
@extends('portfolio.layout')

@section('title', 'Skills | Mustafe Yasin')

@section('content')
<section class="min-h-[80vh] px-6 py-20">
    <div class="mx-auto max-w-7xl">
        <p class="font-semibold tracking-widest text-cyan-400">WHAT I KNOW</p>
        <h1 class="mt-4 text-4xl font-bold">My Skills</h1>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($skills as $skill)
                <div class="rounded-xl border border-cyan-900/40 bg-[#071a33] p-6">
                    <h2 class="text-xl font-bold">{{ $skill->name }}</h2>
                    <p class="mt-2 text-sm text-cyan-400">{{ $skill->category }}</p>
                    <p class="mt-4 text-slate-400">{{ $skill->description }}</p>
                    <p class="mt-4 font-semibold text-white">
                        {{ $skill->proficiency }}
                    </p>
                </div>
            @empty
                <p class="text-slate-400">No skills have been added yet.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
