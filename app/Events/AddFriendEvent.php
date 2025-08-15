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

class AddFriendEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $addFriend;
    

    public function __construct($addFriend)
    {
        $this->addFriend = $addFriend;
        
    }

    public function broadcastOn()
    {
        return new Channel('add-friend');
    }

    public function broadcastAs()
    {
        return 'add-friend-event';
    }
  

}


