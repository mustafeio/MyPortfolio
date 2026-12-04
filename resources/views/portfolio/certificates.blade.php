
@extends('portfolio.layout')

@section('title', 'Certificates | Mustafe Yasin')

@section('content')
<section class="min-h-[80vh] px-6 py-20">
    <div class="mx-auto max-w-7xl">
        <p class="font-semibold tracking-widest text-cyan-400">MY ACHIEVEMENTS</p>
        <h1 class="mt-4 text-4xl font-bold">Certificates</h1>

        <div class="mt-10 grid gap-6 md:grid-cols-2">
            @forelse($certificates as $certificate)
                <div class="rounded-xl border border-cyan-900/40 bg-[#071a33] p-7">
                    <h2 class="text-xl font-bold">{{ $certificate->title }}</h2>
                    <p class="mt-2 text-cyan-400">{{ $certificate->issuer }}</p>

                    <p class="mt-3 text-slate-400">
                        {{ $certificate->description }}
                    </p>

                    @if($certificate->issue_date)
                        <p class="mt-4 text-sm text-slate-500">
                            Issued: {{ $certificate->issue_date }}
                        </p>
                    @endif

                    @if($certificate->verification_url)
                        <a href="{{ $certificate->verification_url }}" target="_blank"
                           class="mt-5 inline-block text-cyan-400 hover:underline">
                            Verify Certificate →
                        </a>
                    @endif

                    @if($certificate->certificate_file)
                        <a href="{{ asset('storage/' . $certificate->certificate_file) }}"
                           target="_blank"
                           class="mt-3 block text-cyan-400 hover:underline">
                            View Certificate File →
                        </a>
                    @endif
                </div>
            @empty
                <p class="text-slate-400">No certificates have been added yet.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
