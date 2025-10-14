<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function userprofile()
    {
        $user = Auth::user();
        $booking = Booking::where('user_id', $user->id)->get();

        return view('home.userprofile', compact('user', 'booking'));
    }

    public function bookings()
    {
        $user = Auth::user();
        return Booking::where('user_id', $user->id)->get();
    }

    public function chats()
    {
        $user = Auth::user();

        if (!$user || $user->usertype !== 'user') {
            return redirect()->route('login')->with('fail', 'You must be logged in as a user to access chats.');
        }

        // Get all admins from the users table
        $admins = \App\Models\User::where('usertype', 'admin')->get();

        return view('home.chats', compact('user', 'admins'));
    }

    public function adminChats()
    {
        $admin = Auth::user();

        if (!$admin || $admin->usertype !== 'admin') {
            return redirect()->route('login')->with('fail', 'You must be logged in as an admin to access chats.');
        }

        $users = \App\Models\User::where('usertype', 'user')->get();
        
        $unreadCounts = Chat::select('sender_id',DB::raw('COUNT(*) as count'))
                ->where('receiver_id', $admin->id)
                ->where('seen', false)
                ->groupBy('sender_id')
                ->pluck('count', 'sender_id');

        return view('admin.chats', compact('admin', 'users', 'unreadCounts'));
    }

    public function adminChatMessages($userId)
    {
        $admin = Auth::user();

        if (!$admin || $admin->usertype !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        Chat::where('sender_id', $userId)
        ->where('receiver_id', Auth::id())
        ->where('seen', false)
        ->update(['seen' => true]);

        $messages = \App\Models\Chat::where(function ($query) use ($admin, $userId) {
            $query->where('sender_id', $admin->id)->where('receiver_id', $userId);
        })->orWhere(function ($query) use ($admin, $userId) {
            $query->where('sender_id', $userId)->where('receiver_id', $admin->id);
        })->orderBy('created_at')->get();


        return response()->json($messages);
    }

    public function chatMessages($adminId)
    {
        $user = Auth::user();

        $messages = \App\Models\Chat::where(function ($query) use ($user, $adminId) {
            $query->where('sender_id', $user->id)->where('receiver_id', $adminId);
        })->orWhere(function ($query) use ($user, $adminId) {
            $query->where('sender_id', $adminId)->where('receiver_id', $user->id);
        })->orderBy('created_at')->get();

        return response()->json($messages);
    }
        
}
