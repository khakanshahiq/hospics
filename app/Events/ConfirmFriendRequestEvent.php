<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Support\Facades\Auth;
use App\Models\Friend;

class ConfirmFriendRequestEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $confirmFriend;
    

    public function __construct($confirmFriend)
    {
        $this->confirmFriend = $confirmFriend;
        
    }

    public function broadcastOn()
    {
        return new Channel('confirm-friend');
    }

    public function broadcastAs()
    {
        return 'confirm-friend-event';
    }
}
