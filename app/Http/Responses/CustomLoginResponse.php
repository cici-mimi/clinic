<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class CustomLoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        if ($user->user_type === 'admin') {
            return redirect()->intended('/admin/chats');
        }

        if ($user->user_type === 'user') {
            return redirect()->intended('/user/chats'); // ✅ Send users to their chat page
        }

        return redirect()->intended('/'); // fallback
    }
}