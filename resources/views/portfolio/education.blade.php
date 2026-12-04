
@extends('portfolio.layout')

@section('title', 'Education | Mustafe Yasin')

@section('content')
<section class="min-h-[80vh] px-6 py-20">
    <div class="mx-auto max-w-5xl">
        <p class="font-semibold tracking-widest text-cyan-400">MY BACKGROUND</p>
        <h1 class="mt-4 text-4xl font-bold">Education</h1>

        <div class="mt-10 space-y-6">
            @forelse($educations as $education)
                <div class="rounded-xl border border-cyan-900/40 bg-[#071a33] p-7">
                    <h2 class="text-xl font-bold">{{ $education->qualification }}</h2>
                    <p class="mt-2 text-cyan-400">{{ $education->institution }}</p>
                    <p class="mt-2 text-slate-300">{{ $education->field_of_study }}</p>

                    <p class="mt-3 text-sm text-slate-400">
                        {{ $education->start_date }}
                        —
                        {{ $education->end_date ?? 'Present' }}
                    </p>

                    <p class="mt-3 text-sm text-cyan-400">
                        {{ ucfirst($education->status) }}
                    </p>

                    <p class="mt-4 text-slate-400">{{ $education->description }}</p>
                </div>
            @empty
                <p class="text-slate-400">No education records have been added yet.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
