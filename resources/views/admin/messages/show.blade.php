
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Message | Mustafe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-white min-h-screen">

<div class="max-w-3xl mx-auto p-6">

    <a href="{{ route('admin.messages.index') }}"
       class="text-blue-400 hover:underline">
        ← Back to Inbox
    </a>

    <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 mt-6">

        <div class="flex justify-between items-start gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold">
                    {{ $message->subject ?? 'No Subject' }}
                </h1>

                <p class="text-slate-400 text-sm mt-2">
                    Received {{ $message->created_at->format('d M Y, H:i') }}
                </p>
            </div>

            @if($message->is_read)
                <span class="bg-slate-700 text-slate-300 px-3 py-1 rounded-full text-sm">
                    Read
                </span>
            @else
                <span class="bg-blue-900/50 text-blue-300 px-3 py-1 rounded-full text-sm">
                    Unread
                </span>
            @endif
        </div>

        <div class="border-t border-slate-800 pt-6 space-y-4">

            <div>
                <p class="text-slate-500 text-sm">Sender</p>
                <p class="font-semibold">{{ $message->name }}</p>
            </div>

            <div>
                <p class="text-slate-500 text-sm">Email Address</p>
                <a href="mailto:{{ $message->email }}"
                   class="text-blue-400 hover:underline">
                    {{ $message->email }}
                </a>
            </div>

            <div>
                <p class="text-slate-500 text-sm mb-2">Message</p>

                <div class="bg-slate-800 rounded-lg p-5 text-slate-200 whitespace-pre-wrap break-words">{{ $message->message }}</div>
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
                        class="bg-blue-600 hover:bg-blue-700 px-5 py-3 rounded-lg">
                    Mark as {{ $message->is_read ? 'Unread' : 'Read' }}
                </button>

            </form>

            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . ($message->subject ?? 'Your message')) }}"
               class="bg-slate-700 hover:bg-slate-600 px-5 py-3 rounded-lg">
                Reply by Email
            </a>

            <form action="{{ route('admin.messages.destroy', $message) }}"
                  method="POST"
                  onsubmit="return confirm('Delete this message permanently?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="bg-red-700 hover:bg-red-800 px-5 py-3 rounded-lg">
                    Delete Message
                </button>

            </form>

        </div>

    </div>

</div>
</body>
</html>
