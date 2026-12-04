
@extends('portfolio.layout')

@section('title', 'Contact | Mustafe Yasin')

@section('content')
<section class="min-h-[80vh] px-6 py-20">
    <div class="mx-auto max-w-4xl">
        <p class="font-semibold tracking-widest text-cyan-400">LET'S CONNECT</p>
        <h1 class="mt-4 text-4xl font-bold">Contact Me</h1>

        <div class="mt-10 rounded-2xl border border-cyan-900/40 bg-[#06152c] p-8">
            <p class="text-slate-300">
                Interested in working together or discussing technology?
                Feel free to contact me.
            </p>

            <div class="mt-8 space-y-5">
                <p>
                    <strong class="text-white">Email:</strong>
                    <span class="text-cyan-400">{{ $profile->email ?? 'Not provided' }}</span>
                </p>

                <p>
                    <strong class="text-white">Location:</strong>
                    <span class="text-slate-400">{{ $profile->location ?? 'Not provided' }}</span>
                </p>

                @foreach($socialLinks as $link)
                    <p>
                        <strong class="text-white">{{ $link->platform }}:</strong>
                        <a href="{{ $link->url }}" target="_blank"
                           class="text-cyan-400 hover:underline">
                            Visit Profile
                        </a>
                    </p>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
