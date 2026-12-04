
@extends('portfolio.layout')

@section('title', 'About | Mustafe Yasin')

@section('content')
<section class="min-h-[80vh] px-6 py-20">
    <div class="mx-auto max-w-5xl">
        <p class="font-semibold tracking-widest text-cyan-400">GET TO KNOW ME</p>
        <h1 class="mt-4 text-4xl font-bold md:text-5xl">About Me</h1>

        <div class="mt-10 rounded-2xl border border-cyan-900/40 bg-[#06152c] p-8">
            <h2 class="text-2xl font-bold text-cyan-400">
                {{ $profile->full_name ?? 'Mustafe Yasin Mohamed' }}
            </h2>

            <p class="mt-4 text-slate-300">
                {{ $profile->bio ?? 'My biography will appear here.' }}
            </p>

            <div class="mt-8 space-y-3 text-slate-400">
                <p><strong class="text-white">Profession:</strong> {{ $profile->professional_title ?? 'Student' }}</p>
                <p><strong class="text-white">Location:</strong> {{ $profile->location ?? 'Not specified' }}</p>
                <p><strong class="text-white">Email:</strong> {{ $profile->email ?? 'Not specified' }}</p>
            </div>
        </div>
    </div>
</section>
@endsection
