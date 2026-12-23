@if($project->image)
    <img src="{{ asset('storage/' . $project->image) }}"
         alt="Screenshot of {{ $project->title }}"
         loading="lazy"
         class="aspect-[4/3] w-full min-w-0 max-w-[700px] flex-[1_1_300px] rounded-box object-cover object-top sm:flex-[1_1_520px]">
@endif

<div class="min-w-0 flex-[1_1_300px]">
    <h2 class="font-display text-[clamp(2rem,3.4vw,2.75rem)] font-bold leading-tight">{{ $project->title }}</h2>

    @if($project->status === 'in_progress')
        <p class="mt-3 text-warn">In progress</p>
    @endif

    <p class="mt-5 max-w-prose text-lg leading-relaxed text-mist {{ ($onHome ?? false) ? 'line-clamp-6' : 'whitespace-pre-line' }}">{{ $project->description }}</p>

    @if($project->technologies)
        <p class="mt-4 font-medium">{{ $project->technologies }}</p>
    @endif

    <div class="mt-5 flex flex-wrap gap-x-7">
        @if($project->demo_url)
            <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer"
               class="py-2.5 font-semibold text-signal underline underline-offset-4 hover:text-ink">Live demo</a>
        @endif

        @if($project->github_url)
            <a href="{{ $project->github_url }}" target="_blank" rel="noopener noreferrer"
               class="py-2.5 font-semibold text-signal underline underline-offset-4 hover:text-ink">View on GitHub</a>
        @endif

        @if($onHome ?? false)
        <a href="{{ route('portfolio.projects') }}"
           class="py-2.5 font-semibold text-signal underline underline-offset-4 hover:text-ink">See all projects</a>
        @endif
    </div>
</div>
