<div class="min-w-0 flex-[1_1_380px]">
    <h2 class="font-display text-[clamp(2rem,3.4vw,2.75rem)] font-bold leading-tight">{{ $mainCertificate->title }}</h2>

    <p class="mt-5 text-lg text-mist">
        {{ $mainCertificate->issuer }}@if($mainCertificate->issue_date), {{ $mainCertificate->issue_date->format('F Y') }}@endif
    </p>

    @if($mainCertificate->description)
        <p class="mt-3 max-w-prose leading-relaxed text-mist {{ ($onHome ?? false) ? 'line-clamp-5' : '' }}">{{ $mainCertificate->description }}</p>
    @endif

    <div class="mt-7 flex flex-wrap gap-3.5">
        @if($mainCertificate->verification_url)
            <a href="{{ $mainCertificate->verification_url }}" target="_blank" rel="noopener noreferrer"
               class="rounded-md border-2 border-signal bg-signal px-6 py-3 font-semibold text-night hover:border-ink hover:bg-ink">Verify certificate</a>
        @endif

        @if($onHome ?? false)
            <a href="{{ route('portfolio.certificates') }}"
               class="rounded-md border-2 border-line px-6 py-3 font-semibold text-ink hover:border-signal hover:text-signal">See all certificates</a>
        @elseif($mainCertificate->certificate_file)
            <a href="{{ asset('storage/' . $mainCertificate->certificate_file) }}" target="_blank" rel="noopener noreferrer"
               class="rounded-md border-2 border-line px-6 py-3 font-semibold text-ink hover:border-signal hover:text-signal">View certificate</a>
        @endif
    </div>
</div>
