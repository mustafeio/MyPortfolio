
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Messages | Mustafe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-white min-h-screen">

<div class="max-w-7xl mx-auto px-6 py-8">

    <div class="mb-8">
        <a href="{{ route('admin.dashboard') }}"
           class="inline-flex items-center gap-2 bg-slate-800 hover:bg-blue-600 text-white px-5 py-2 rounded-lg transition duration-200 font-medium">
            <span>&larr;</span> Back to Dashboard
        </a>
    </div>

    <div class="mb-8">
        <p class="text-blue-400 text-sm uppercase tracking-wider font-semibold">Admin Panel</p>
        <h1 class="text-3xl font-bold mt-2">Messages</h1>
        <p class="text-slate-400 mt-2">View and manage messages sent through your portfolio.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/30 text-green-400 px-5 py-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
            <p class="text-slate-400 text-sm">Total Messages</p>
            <h2 class="text-3xl font-bold mt-2">{{ $messages->count() }}</h2>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
            <p class="text-slate-400 text-sm">Unread Messages</p>
            <h2 class="text-3xl font-bold text-blue-400 mt-2">
                {{ $messages->where('is_read', false)->count() }}
            </h2>
        </div>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">

        <div class="px-6 py-5 border-b border-slate-800">
            <h2 class="text-lg font-semibold">Inbox</h2>
        </div>

        @if($messages->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-800/70 text-slate-400 text-sm">
                        <tr>
                            <th class="px-6 py-4">Sender</th>
                            <th class="px-6 py-4">Subject</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800">
                        @foreach($messages as $message)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="px-6 py-4">
                                    <p class="font-semibold">{{ $message->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $message->email }}</p>
                                </td>

                                <td class="px-6 py-4 text-slate-300">
                                    {{ $message->subject ?: 'No Subject' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-400">
                                    {{ $message->created_at->format('M d, Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($message->is_read)
                                        <span class="px-3 py-1 rounded-full text-xs bg-slate-700 text-slate-300">
                                            Read
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs bg-blue-500/10 text-blue-400">
                                            Unread
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('admin.messages.show', $message) }}"
                                           class="text-blue-400 hover:text-blue-300 text-sm font-medium">
                                            View
                                        </a>

                                        <form action="{{ route('admin.messages.destroy', $message) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this message?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-red-400 hover:text-red-300 text-sm font-medium">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-16">
                <div class="text-4xl mb-4">📩</div>
                <h3 class="text-xl font-semibold">Your Inbox Is Empty</h3>
                <p class="text-slate-400 mt-2">Messages from your portfolio visitors will appear here.</p>
            </div>
        @endif
    </div>
</div>

</body>
</html>
