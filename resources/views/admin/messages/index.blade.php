@extends('layouts.admin')

@section('title', 'Manage Messages')

@section('content')
<div class="max-w-7xl">


    <div class="mb-8">
        <h1 class="font-display text-3xl font-bold">Messages</h1>
        <p class="text-mist mt-2">View and manage messages sent through your portfolio.</p>
    </div>

    @if(session('success'))
        <div class="bg-ok/10 border border-ok/30 text-ok px-5 py-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">
        <div class="bg-panel border border-line/50 rounded-xl p-6">
            <p class="text-mist text-sm">Total Messages</p>
            <h2 class="text-3xl font-bold">{{ $messages->count() }}</h2>
        </div>

        <div class="bg-panel border border-line/50 rounded-xl p-6">
            <p class="text-mist text-sm">Unread Messages</p>
            <h2 class="text-3xl font-bold text-signal mt-2">
                {{ $messages->where('is_read', false)->count() }}
            </h2>
        </div>
    </div>

    <div class="bg-panel border border-line/50 rounded-xl overflow-hidden">

        <div class="px-6 py-5 border-b border-line/50">
            <h2 class="text-lg font-semibold">Inbox</h2>
        </div>

        @if($messages->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-device text-mist text-sm">
                        <tr>
                            <th class="px-6 py-4">Sender</th>
                            <th class="px-6 py-4">Subject</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-line/40">
                        @foreach($messages as $message)
                            <tr class="hover:bg-device/60 transition">
                                <td class="px-6 py-4">
                                    <p class="font-semibold">{{ $message->name }}</p>
                                    <p class="text-xs text-mist">{{ $message->email }}</p>
                                </td>

                                <td class="px-6 py-4 text-ink">
                                    {{ $message->subject ?: 'No Subject' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-mist">
                                    {{ $message->created_at->format('M d, Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($message->is_read)
                                        <span class="px-3 py-1 rounded-full text-xs whitespace-nowrap bg-device text-mist">
                                            Read
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs whitespace-nowrap bg-device text-signal">
                                            Unread
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('admin.messages.show', $message) }}"
                                           class="text-signal hover:text-ink text-sm font-medium">
                                            View
                                        </a>

                                        <form action="{{ route('admin.messages.destroy', $message) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this message?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-bad hover:text-ink text-sm font-medium">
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
                <h3 class="text-xl font-semibold">Your Inbox Is Empty</h3>
                <p class="text-mist mt-2">Messages from your portfolio visitors will appear here.</p>
            </div>
        @endif
    </div>
</div>
@endsection
