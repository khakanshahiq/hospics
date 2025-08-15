<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UnfriendEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $unfriend;
    

    public function __construct($unfriend)
    {
        $this->$unfriend = $unfriend;
        
    }

    public function broadcastOn()
    {
        return new Channel('unfriend-friend');
    }

    public function broadcastAs()
    {
        return 'unfriend-friend-event';
    }
}
