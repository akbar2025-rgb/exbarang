<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // Get unique conversations
        $conversations = Chat::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->latest()
            ->get()
            ->groupBy(function ($chat) use ($userId) {
                return $chat->sender_id === $userId ? $chat->receiver_id : $chat->sender_id;
            })
            ->map(function ($messages) {
                return $messages->first();
            });

        $selectedUser = null;
        $messages = collect();

        if (request()->filled('user')) {
            $selectedUser = User::findOrFail(request('user'));
            $messages = Chat::where(function ($q) use ($userId, $selectedUser) {
                $q->where('sender_id', $userId)->where('receiver_id', $selectedUser->id);
            })->orWhere(function ($q) use ($userId, $selectedUser) {
                $q->where('sender_id', $selectedUser->id)->where('receiver_id', $userId);
            })->orderBy('created_at')->get();

            // Mark as read
            Chat::where('sender_id', $selectedUser->id)
                ->where('receiver_id', $userId)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return view('pages.chat.index', compact('conversations', 'selectedUser', 'messages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000',
            'product_id' => 'nullable|exists:products,id',
        ]);

        Chat::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'product_id' => $request->product_id,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Pesan terkirim!');
    }
}
