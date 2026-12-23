@extends('portfolio.layout')

@section('title', 'Contact | Mustafe Yasin')

@section('content')
@include('portfolio.partials.page-header', ['device' => 'contact', 'title' => 'Contact me', 'lead' => 'Interested in working together or discussing technology? Send me a message.'])

<section class="border-t border-line/50">
    <div class="mx-auto max-w-7xl px-6 py-20">
        <div class="grid gap-12 lg:grid-cols-[2fr_3fr]">
            <div>
                <dl class="space-y-7 text-lg">
                    @if($contactEmail)
                        <div>
                            <dt class="font-semibold">Email</dt>
                            <dd class="mt-1 break-words">
                                <a href="mailto:{{ $contactEmail }}" class="text-signal hover:underline">{{ $contactEmail }}</a>
                            </dd>
                        </div>
                    @endif

                    @if($contactLocation)
                        <div>
                            <dt class="font-semibold">Location</dt>
                            <dd class="mt-1 text-mist">{{ $contactLocation }}</dd>
                        </div>
                    @endif

                    @if($socialLinks->isNotEmpty())
                        <div>
                            <dt class="font-semibold">Find me on</dt>
                            <dd class="mt-3">
                                @include('portfolio.partials.social-icons')
                            </dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="rounded-box border border-line/50 bg-panel p-6 sm:p-8">
                @if(session('success'))
                    <p role="status" class="mb-6 rounded-lg border border-ok/30 bg-ok/10 px-5 py-4 text-ok">
                        {{ session('success') }}
                    </p>
                @endif

                <form method="POST" action="{{ route('portfolio.contact.send') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-ink">Your name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="255" required autocomplete="name"
                               @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                               class="mt-2 w-full rounded-lg border-line bg-night px-4 py-3 text-ink focus:border-signal focus:ring-signal">
                        @error('name')
                            <p id="name-error" class="mt-2 text-sm text-bad">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-ink">Your email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" required autocomplete="email"
                               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                               class="mt-2 w-full rounded-lg border-line bg-night px-4 py-3 text-ink focus:border-signal focus:ring-signal">
                        @error('email')
                            <p id="email-error" class="mt-2 text-sm text-bad">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-medium text-ink">Subject (optional)</label>
                        <input id="subject" name="subject" type="text" value="{{ old('subject') }}" maxlength="255"
                               @error('subject') aria-invalid="true" aria-describedby="subject-error" @enderror
                               class="mt-2 w-full rounded-lg border-line bg-night px-4 py-3 text-ink focus:border-signal focus:ring-signal">
                        @error('subject')
                            <p id="subject-error" class="mt-2 text-sm text-bad">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-ink">Message</label>
                        <textarea id="message" name="message" rows="6" required minlength="10" maxlength="5000"
                                  @error('message') aria-invalid="true" aria-describedby="message-error" @enderror
                                  class="mt-2 w-full rounded-lg border-line bg-night px-4 py-3 text-ink focus:border-signal focus:ring-signal">{{ old('message') }}</textarea>
                        @error('message')
                            <p id="message-error" class="mt-2 text-sm text-bad">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="rounded-md border-2 border-signal bg-signal px-6 py-3 font-semibold text-night hover:border-ink hover:bg-ink">
                        Send message
                    </button>

                    {{-- Hidden from people. Spam bots fill it in, and their message is ignored. --}}
                    <div class="hidden" aria-hidden="true">
                        <label for="website">Leave this empty</label>
                        <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
