<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::latest()->get();

        $totalMessages = Message::count();
        $unreadMessages = Message::where('is_read', false)->count();

        return view('admin.messages.index', compact(
            'messages',
            'totalMessages',
            'unreadMessages'
        ));
    }

    public function create()
    {
        return redirect()->route('admin.messages.index');
    }

    public function store(Request $request)
    {
        return redirect()->route('admin.messages.index');
    }

    public function show(Message $message)
    {
        $message->update(['is_read' => true]);

        return view('admin.messages.show', compact('message'));
    }

    public function edit(Message $message)
    {
        return redirect()->route('admin.messages.show', $message);
    }

    public function update(Request $request, Message $message)
    {
        $validated = $request->validate([
            'is_read' => 'required|boolean',
        ]);

        $message->update($validated);

        return back()->with('success', 'Message status updated!');
    }

    public function destroy(Message $message)
    {
        $message->delete();

        return redirect()->route('admin.messages.index')
            ->with('success', 'Message deleted successfully!');
    }
}
