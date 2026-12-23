@extends('layouts.admin')

@section('title', 'View Message')

@section('content')
<div class="max-w-3xl">

    <a href="{{ route('admin.messages.index') }}"
       class="text-signal hover:underline">
        Back to Inbox
    </a>

    <div class="bg-panel border border-line/50 rounded-xl p-6 mt-6">

        <div class="flex justify-between items-start gap-4 mb-6">
            <div>
                <h1 class="font-display text-2xl font-bold">
                    {{ $message->subject ?? 'No Subject' }}
                </h1>

                <p class="text-mist text-sm mt-2">
                    Received {{ $message->created_at->format('d M Y, H:i') }}
                </p>
            </div>

            @if($message->is_read)
                <span class="bg-device text-mist px-3 py-1 rounded-full text-sm">
                    Read
                </span>
            @else
                <span class="bg-device text-signal px-3 py-1 rounded-full text-sm">
                    Unread
                </span>
            @endif
        </div>

        <div class="border-t border-line/50 pt-6 space-y-4">

            <div>
                <p class="text-mist text-sm">Sender</p>
                <p class="font-semibold">{{ $message->name }}</p>
            </div>

            <div>
                <p class="text-mist text-sm">Email Address</p>
                <a href="mailto:{{ $message->email }}"
                   class="text-signal hover:underline">
                    {{ $message->email }}
                </a>
            </div>

            <div>
                <p class="text-mist text-sm mb-2">Message</p>

                <div class="bg-device rounded-lg p-5 text-ink whitespace-pre-wrap break-words">{{ $message->message }}</div>
            </div>

        </div>

        <div class="flex flex-wrap gap-3 mt-8">

            <form action="{{ route('admin.messages.update', $message) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <input type="hidden" name="is_read"
                       value="{{ $message->is_read ? 0 : 1 }}">

                <button type="submit"
                        class="bg-signal text-night hover:bg-ink px-5 py-3 rounded-lg">
                    Mark as {{ $message->is_read ? 'Unread' : 'Read' }}
                </button>

            </form>

            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . ($message->subject ?? 'Your message')) }}"
               class="border border-line hover:border-signal hover:text-signal px-5 py-3 rounded-lg">
                Reply by Email
            </a>

            <form action="{{ route('admin.messages.destroy', $message) }}"
                  method="POST"
                  onsubmit="return confirm('Delete this message permanently?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="bg-red-700 text-white hover:bg-red-800 px-5 py-3 rounded-lg">
                    Delete Message
                </button>

            </form>

        </div>

    </div>

</div>
@endsection
