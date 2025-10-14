<?php

namespace App\Events;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    public function __construct(Chat $message)
    {
        $this->message = $message;
    }

    public function broadcastOn()
    {
        // Private channel for the receiver
        return new PrivateChannel('chat.' . $this->message->receiver_id);
    }

    public function broadcastWith()
    {
        $sender = User::find($this->message->sender_id);

        return [
            'message' => $this->message->message,
            'receiver_id' => $this->message->receiver_id,
            'sender_id' => $this->message->sender_id,
            'sender' => [
                'id' => $sender->id,
                'name' => $sender->name,
                'usertype' => $sender->usertype,
                'image' => asset('storage/' . ($sender->picture ?? 'default-avatar.png')),
            ],
            'created_at' => $this->message->created_at,
        ];
    }

    public function broadcastAs()
    {
        return 'message.sent';
    }
}