<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\User;
use App\Models\Chat;


Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});



Broadcast::channel('my-channel.{chatId}', function (User $user, int $chatId) {
    
    return $user->id === Chat::findOrNew($chatId)->user_id;
    
});

Broadcast::channel('group-message.{group_id}', function ($user, $group_id) {
    return true; // or add logic to verify if the user is authorized to join the group
});
Broadcast::channel('group-message', function () {
    return true; // or implement your own logic
});
// In routes/channels.php
Broadcast::channel('chat', function () {
    return true;
});
