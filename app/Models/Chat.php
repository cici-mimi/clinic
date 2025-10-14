<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    protected $fillable = ['sender_id', 'receiver_id', 'message', 'seen'];


    // Sender relationship (always a User)
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Receiver relationship (always a User)
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    // Sender profile with selected fields
    public function senderProfile()
    {
        return $this->belongsTo(User::class, 'sender_id', 'id')
                    ->select(['id', 'name', 'picture', 'bio', 'usertype']);
    }

    // Receiver profile with selected fields
    public function receiverProfile()
    {
        return $this->belongsTo(User::class, 'receiver_id', 'id')
                    ->select(['id', 'name', 'picture', 'bio', 'usertype']);
    }
}