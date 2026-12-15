<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function fetch(Request $request)
    {
        $sessionId = $request->session()->getId();
        return response()->json(
            ChatMessage::where('session_id', $sessionId)->orderBy('id')->get()
        );
    }

    public function sendGuest(Request $request)
    {
        if (auth()->check() && auth()->user()->role === 'operator') {
            return response()->json(['message' => 'Оператор не может отправлять сообщения в чат поддержки.'], 403);
        }

        $validated = $request->validate([
            'sender_name' => 'nullable|string|max:100',
            'message' => 'required|string|max:1000',
        ]);

        $sessionId = $request->session()->getId();

        $duplicate = ChatMessage::where('session_id', $sessionId)
            ->where('sender_type', 'guest')
            ->where('message', $validated['message'])
            ->where('created_at', '>=', now()->subSeconds(2))
            ->first();

        if ($duplicate) {
            return response()->json($duplicate);
        }

        $msg = ChatMessage::create([
            'session_id' => $sessionId,
            'sender_name' => $validated['sender_name'] ?: 'Посетитель',
            'sender_type' => 'guest',
            'message' => $validated['message'],
        ]);

        return response()->json($msg);
    }


    public function replyOperator(Request $request)
    {
        $validated = $request->validate([
            'session_id' => 'required|string',
            'message' => 'required|string|max:1000',
        ]);

        $duplicate = ChatMessage::where('session_id', $validated['session_id'])
            ->where('sender_type', 'operator')
            ->where('message', $validated['message'])
            ->where('created_at', '>=', now()->subSeconds(2))
            ->first();

        $msg = $duplicate ?: ChatMessage::create([
            'session_id' => $validated['session_id'],
            'sender_name' => auth()->user()->name,
            'sender_type' => 'operator',
            'message' => $validated['message'],
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'id' => $msg->id,
                'sender_name' => $msg->sender_name,
                'sender_type' => $msg->sender_type,
                'message' => $msg->message,
                'time' => $msg->created_at?->format('H:i') ?? '',
            ]);
        }

        return back()->with('status', 'Ответ отправлен в чат.');
    }

    public function fetchSession(string $sessionId)
    {
        $messages = ChatMessage::where('session_id', $sessionId)
            ->orderBy('id')
            ->get()
            ->map(function ($msg) {
                return [
                    'id' => $msg->id,
                    'sender_name' => $msg->sender_name,
                    'sender_type' => $msg->sender_type,
                    'message' => $msg->message,
                    'time' => $msg->created_at->format('H:i'),
                ];
            });

        return response()->json($messages);
    }
    public function destroySession(string $sessionId)
    {
        ChatMessage::where('session_id', $sessionId)->delete();

        return response()->json(['status' => 'ok']);
    }




}
