@extends('portfolio.layout')

@section('title', 'Education | Mustafe Yasin')

@section('content')
@include('portfolio.partials.page-header', ['device' => 'education', 'title' => 'Education'])

<section class="border-t border-line/50">
    <div class="mx-auto max-w-7xl px-6 py-20">
        @if($educations->isEmpty())
            <p class="text-lg text-mist">Education will be listed here soon.</p>
        @else
            <ol class="ml-2 flex flex-col gap-12 border-l-2 border-line pl-7">
                @foreach($educations as $education)
                    <li class="relative flex flex-wrap gap-x-14 gap-y-2">
                        <span aria-hidden="true" class="absolute -left-9 top-3 h-3.5 w-3.5 rounded-full border-2 border-signal {{ $education->status === 'studying' ? 'bg-signal' : 'bg-night' }}"></span>

                        <div class="flex-[1_1_220px] pt-1.5 text-lg text-mist">
                            @if($education->start_date || $education->end_date)
                                <p>
                                    {{ collect([
                                        $education->start_date?->format('M Y'),
                                        $education->end_date?->format('M Y') ?? 'Present',
                                    ])->filter()->implode(' – ') }}
                                </p>
                            @endif
                            <p class="text-signal">{{ ucfirst(str_replace('_', ' ', $education->status)) }}</p>
                        </div>

                        <div class="min-w-0 flex-[3_1_440px]">
                            <h2 class="font-display text-3xl font-bold leading-tight">{{ $education->qualification }}</h2>
                            <p class="mt-2 text-lg font-medium">{{ $education->institution }}</p>
                            @if($education->field_of_study)
                                <p class="text-lg text-mist">{{ $education->field_of_study }}</p>
                            @endif
                            @if($education->description)
                                <p class="mt-3 max-w-prose whitespace-pre-line leading-relaxed text-mist">{{ $education->description }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>
</section>
@endsection
