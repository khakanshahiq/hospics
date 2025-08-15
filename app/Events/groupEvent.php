<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class groupEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
public $message;
public $user;

    /**
     * Create a new event instance.
     */
    public function __construct($user,$message)
    {
        $this->message=$message;
        $this->user=$user;

    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
        return [
            new Channel('group-message'),
        ];
    }
    public function broadcastAs()
    {
        return  'group-message-event';
    }
    public function broadcastWith()
    {
        return  [
            'message'=>$this->message,
            'user'=>[
                'id'=>$this->user->id,
                'name'=>$this->user->name,
            ]
            ];
    }

}
