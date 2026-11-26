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
        $validated = $request->validate([
            'sender_name' => 'nullable|string|max:100',
            'message' => 'required|string|max:1000',
        ]);

        $sessionId = $request->session()->getId();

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

        ChatMessage::create([
            'session_id' => $validated['session_id'],
            'sender_name' => auth()->user()->name,
            'sender_type' => 'operator',
            'message' => $validated['message'],
        ]);

        return back()->with('status', 'Ответ отправлен в чат.');
    }
}
