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

class CancelFriendRequestEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $cancelRequest;
    

    public function __construct($cancelRequest)
    {
        $this->$cancelRequest = $cancelRequest;
        
    }

    public function broadcastOn()
    {
        return new Channel('cancel-friend');
    }

    public function broadcastAs()
    {
        return 'cancel-friend-event';
    }
}
