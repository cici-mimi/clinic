<?php

namespace App\Listeners;

use App\Models\User;
use Illuminate\Auth\Events\Login;
use App\Providers\EventServiceProvider;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class LogLastLogin
{
    /**
     * Create the event listener.
     */
    public function handle(Login $event): void
    {
        if ($event->user instanceof User) {
            $event->user->update([
                'last_login_at' => now(),
            ]);
        }
    }
}

