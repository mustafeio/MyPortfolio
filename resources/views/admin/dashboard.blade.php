@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-6xl">
    <h1 class="font-display text-3xl font-bold">Dashboard</h1>

    <div class="mt-8 grid gap-6 sm:grid-cols-3">
        @foreach([
            ['Projects', $projectsCount, 'admin.projects.index', 'Manage projects'],
            ['Certificates', $certificatesCount, 'admin.certificates.index', 'Manage certificates'],
            ['Messages', $messagesCount, 'admin.messages.index', $unreadCount ? "Read {$unreadCount} new" : 'View messages'],
        ] as [$label, $count, $route, $action])
            <div class="rounded-box border border-line/50 bg-panel p-6">
                <h2 class="text-mist">{{ $label }}</h2>
                <p class="mt-2 font-display text-4xl font-bold">{{ $count }}</p>
                <a href="{{ route($route) }}" class="mt-3 inline-block py-2.5 font-semibold text-signal underline underline-offset-4 hover:text-ink">{{ $action }}</a>
            </div>
        @endforeach
    </div>

    @if($missing)
        <section class="mt-10 rounded-box border border-line/50 bg-panel p-6">
            <h2 class="font-display text-xl font-bold">Still missing on your site</h2>

            <ul class="mt-4 divide-y divide-line/40">
                @foreach($missing as [$text, $route, $action])
                    <li class="flex flex-wrap items-center justify-between gap-x-6 py-2">
                        <span>{{ $text }}</span>
                        <a href="{{ route($route) }}" class="py-2.5 font-semibold text-signal underline underline-offset-4 hover:text-ink">{{ $action }}</a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <section id="social-links" class="mt-10 rounded-box border border-line/50 bg-panel p-6">
        <h2 class="font-display text-xl font-bold">Social links</h2>
        <p class="mt-2 max-w-prose text-mist">Paste the address of each profile you want to show. Leave a field empty to hide its icon.</p>

        @if(session('social_saved'))
            <p role="status" class="mt-5 rounded-lg border border-ok/30 bg-ok/10 px-5 py-4 text-ok">{{ session('social_saved') }}</p>
        @endif

        <form method="POST" action="{{ route('admin.social-links.update') }}" class="mt-6">
            @csrf
            @method('PUT')

            <div class="grid gap-x-8 gap-y-5 md:grid-cols-2">
                @foreach(config('social') as $key => $social)
                    @php
                        $field = "{$key}_url";
                        $error = $errors->social->first($field);
                    @endphp
                    <div>
                        <label for="{{ $field }}" class="font-medium">{{ $social['label'] }}</label>
                        <div class="mt-2 flex items-center gap-3">
                            @include('portfolio.partials.social-badge', ['platform' => $key])
                            <input id="{{ $field }}" name="{{ $field }}" type="text" inputmode="url" autocomplete="off" maxlength="255"
                                   value="{{ old($field, $settings->get($field)) }}"
                                   placeholder="{{ $social['example'] }}"
                                   @if($error) aria-invalid="true" aria-describedby="{{ $field }}-error" @endif
                                   class="w-full min-w-0 rounded-lg border-line bg-night px-4 py-2.5 text-ink placeholder:text-mist/60 focus:border-signal focus:ring-signal">
                        </div>
                        @if($error)
                            <p id="{{ $field }}-error" class="mt-2 text-sm text-bad">{{ $error }}</p>
                        @endif
                    </div>
                @endforeach
            </div>

            <button type="submit" class="mt-7 rounded-md border-2 border-signal bg-signal px-6 py-3 font-semibold text-night hover:border-ink hover:bg-ink">
                Save social links
            </button>
        </form>
    </section>
</div>
@endsection
