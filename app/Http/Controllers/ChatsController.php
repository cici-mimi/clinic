<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Events\MessageSent;
use Illuminate\Support\Facades\DB;

class ChatsController extends Controller
{
    public function fetchMessages(Request $request)
    {
        $receiverId = $request->input('receiver_id');
        $sender = Auth::user();

        $messages = Chat::where(function ($query) use ($sender, $receiverId) {
            $query->where('sender_id', $sender->id)
                  ->where('receiver_id', $receiverId);
        })->orWhere(function ($query) use ($sender, $receiverId) {
            $query->where('sender_id', $receiverId)
                  ->where('receiver_id', $sender->id);
        })->orderBy('created_at', 'asc')->get();

        return response()->json(['messages' => $messages]);
    }

    public function sendMessageFromUserToAdmin(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'receiver_id' => 'required|exists:users,id',
        ]);

        $sender = Auth::user();

        $chat = new Chat();
        $chat->sender_id = $sender->id;
        $chat->receiver_id = $request->receiver_id;
        $chat->message = $request->message;
        $chat->seen = false;
        $chat->save();

        event(new MessageSent($chat));
                
                        
        return response()->json(['success' => true, 'message' => 'Message sent successfully']);
    }
}