
@extends('portfolio.layout')

@section('title', 'Projects | Mustafe Yasin')

@section('content')
<section class="min-h-[80vh] px-6 py-20">
    <div class="mx-auto max-w-7xl">
        <p class="font-semibold tracking-widest text-cyan-400">MY WORK</p>
        <h1 class="mt-4 text-4xl font-bold">Projects</h1>

        <div class="mt-10 grid gap-7 md:grid-cols-2 lg:grid-cols-3">
            @forelse($projects as $project)
                <div class="overflow-hidden rounded-xl border border-cyan-900/40 bg-[#071a33]">
                    @if($project->image)
                        <img src="{{ asset('storage/' . $project->image) }}"
                             alt="{{ $project->title }}"
                             class="h-52 w-full object-cover">
                    @endif

                    <div class="p-6">
                        <h2 class="text-xl font-bold">{{ $project->title }}</h2>
                        <p class="mt-3 text-slate-400">{{ $project->description }}</p>

                        <p class="mt-4 text-sm text-cyan-400">
                            {{ $project->technologies }}
                        </p>

                        <div class="mt-6 flex flex-wrap gap-4">
                            @if($project->github_url)
                                <a href="{{ $project->github_url }}" target="_blank"
                                   class="text-cyan-400 hover:underline">GitHub</a>
                            @endif

                            @if($project->demo_url)
                                <a href="{{ $project->demo_url }}" target="_blank"
                                   class="text-cyan-400 hover:underline">Live Demo</a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-slate-400">No projects have been added yet.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
