<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $conversations = Message::with(['sender', 'receiver'])
            ->where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->latest()
            ->get()
            ->groupBy(function ($message) use ($userId) {
                return $message->sender_id === $userId
                    ? $message->receiver_id
                    : $message->sender_id;
            })
            ->map(function ($messages) {
                return $messages->first();
            });

        $activeUser = null;
        $activeMessages = collect();

        if (request()->filled('with')) {
            $activeUser = User::find(request('with'));
            if ($activeUser) {
                $activeMessages = Message::with(['sender', 'receiver'])
                    ->where(function ($q) use ($userId) {
                        $q->where('sender_id', $userId)
                          ->where('receiver_id', request('with'));
                    })
                    ->orWhere(function ($q) use ($userId) {
                        $q->where('sender_id', request('with'))
                          ->where('receiver_id', $userId);
                    })
                    ->oldest()
                    ->get();

                Message::where('sender_id', request('with'))
                    ->where('receiver_id', $userId)
                    ->update(['is_read' => true]);
            }
        }

        $users = User::where('id', '!=', $userId)->get();

        return view('messages.index', compact(
            'conversations',
            'activeUser',
            'activeMessages',
            'users',
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'body'        => 'required|string|max:1000',
        ]);

        Message::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'body'        => $request->body,
        ]);

        return redirect()->route('messages.index', ['with' => $request->receiver_id]);
    }
}