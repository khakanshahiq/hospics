<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RemoveRequestEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $removeRequest;
    

    public function __construct($removeRequest)
    {
        $this->removeRequest = $removeRequest;
        
    }

    public function broadcastOn()
    {
        return new Channel('remove-request');
    }

    public function broadcastAs()
    {
        return 'remove-request-event';
    }
}
