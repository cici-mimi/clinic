<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SemaphoreService
{
    public function sendSMS($number, $message)
    {
        return Http::post('https://api.semaphore.co/api/v4/messages', [
            'apikey'     => env('SEMAPHORE_API_KEY'),
            'number'     => $number,
            'message'    => $message,
            'sendername' => env('SEMAPHORE_SENDER_NAME'),
        ])->json();
    }
}