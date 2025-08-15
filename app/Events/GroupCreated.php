<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Group;

class GroupCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $group;
    public $participants;
    public $creatorName;

    public function __construct($group, $participants, $creatorName)
    {
        $this->group = $group;
        $this->participants = $participants;
        $this->creatorName = $creatorName;
    }

    public function broadcastOn()
    {
        return new Channel('group-create');
    }

    public function broadcastWith()
    {
        return [
            'group' => $this->group,
            'participants' => $this->participants,
            'creatorName' => $this->creatorName
        ];
    }
}
