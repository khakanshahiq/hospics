<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Events\MessageEvent;
use App\Events\MessageCountEvent;
use App\Events\ReadStatusEvent;
use App\Events\AddFriendEvent;
use App\Events\UnfriendEvent;
use Pusher\Pusher;
use App\Models\Chat;
use App\Models\User;
use App\Models\Friend;
use App\Models\Group;
use App\Events\MessageDeleted;
use App\Events\MessageEdited;



use Auth;


class ChatController extends Controller
{
    //all users
    public function getAllUsers(Request $request)
    {
        try {
            $authUserId = auth()->id();
            $users = User::with([
                'friends' => function ($query) use ($authUserId) {
                    $query->where('friend_id', $authUserId);
                },
                'friendOf' => function ($query) use ($authUserId) {
                    $query->where('user_id', $authUserId);
                }
            ])->get();
            $users = $users->filter(function ($user) use ($authUserId) {
                return $user->id !== $authUserId;
            })->map(function ($user) use ($authUserId) {
                $user->showConfirm = $user->friends->contains('friend_id', $authUserId);
                $friendship = $user->friends->first() ?? $user->friendOf->first();
                $user->status = $friendship ? $friendship->status : null;
                return $user;
            });
            $cancelRequest = Friend::where('user_id', $authUserId)->where('status', 'confirm')->get();
            return response()->json(['success' => true, 'users' => $users, 'cancelRequest' => $cancelRequest]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message'->$e->getMessage()]);
        }
    }
    //get messages
    public function getMessages(Request $request)
    {
        try {
            $userId = Auth::id();
            $otherUserId = $request->input('sender_id');
            $messages = Chat::where(function ($query) use ($userId, $otherUserId) {
                $query->where('sender_id', $userId)
                    ->where('receiver_id', $otherUserId);
            })->orWhere(function ($query) use ($userId, $otherUserId) {
                $query->where('sender_id', $otherUserId)
                    ->where('receiver_id', $userId);
            })->orderBy('created_at', 'asc')
                ->get();
            return response()->json([
                'success' => true,
                'messages' => $messages
            ]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    //all friends
    public function allFriends()
    {
        try {
            if (!auth()->check()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }
            $currentUserId = auth()->id();
            
            // Retrieve approved friends
            $approvedFriends = Friend::where('status', 'approved')
                ->where(function ($query) use ($currentUserId) {
                    $query->where('user_id', $currentUserId)
                        ->orWhere('friend_id', $currentUserId);
                })->with(['users', 'friend'])->get();
    
            $friends = $approvedFriends->map(function ($friend) use ($currentUserId) {
                $friendUser = ($friend->user_id == $currentUserId) ? $friend->friend : $friend->user;
                $friendUser->type = 'friend';
                $friendUser->timestamp = $friend->updated_at;
                return $friendUser;
            });
    
            // Retrieve groups where the user is either the creator or a member
            $groups = Group::where(function ($query) use ($currentUserId) {
                $query->where('created_by', $currentUserId)
                      ->orWhereHas('members', function ($subQuery) use ($currentUserId) {
                          $subQuery->where('user_id', $currentUserId);
                      });
            })->with('members', 'user')->get();
    
            $groups = $groups->map(function ($group) {
                $group->type = 'group';
                $group->timestamp = $group->updated_at;
                return $group;
            });
    
            // Combine and sort the results by timestamp
            $combinedResults = $friends->merge($groups)->sortByDesc('timestamp')->values();
    
            return response()->json([
                'success' => true,
                'results' => $combinedResults,
                'approvedFriends' => $approvedFriends
            ], 200);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    

    //search users
    public function searchUser($name)
    {
        try {
            $currentUserId = auth()->id();
            $friends = Friend::where('status', 'approved')
                ->where(function ($query) use ($currentUserId) {
                    $query->where('user_id', '!=', $currentUserId)
                        ->orWhere('friend_id', '!=', $currentUserId);
                })->get();
            $friendIds = $friends->pluck('user_id')->merge($friends->pluck('friend_id'))->toArray();
            $friendIds = array_diff($friendIds, [$currentUserId]);
            $users = User::whereIn('id', $friendIds)
                ->where('name', 'like', '%' . $name . '%')
                ->get()
                ->map(function ($user) use ($currentUserId) {
                    $user->online = ($user->id === $currentUserId);
                    return $user;
                });

            return response()->json(['success' => true, 'users' => $users]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //all messages 
    public function allMessages(Request $request)
    {
        try {
            $userId = Auth::id();
            $messages = Chat::with('sender', 'receiver')->where(function ($query) use ($userId, $request) {
                $query->where('sender_id', $userId)
                    ->where('receiver_id', $request->receiver_id);
            })->orWhere(function ($query) use ($userId, $request) {
                $query->where('sender_id', $request->receiver_id)
                    ->where('receiver_id', $userId);
            })->orderBy('created_at', 'asc')->get();
            return response()->json(['success' => true, 'messages' => $messages,]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    //send messages
    public function sendMessage(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'receiver_id' => 'required',
                'message' => 'required'
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => $validator->errors()]);
            }
            if (auth()->user()->id == $request->receiver_id) {
                return redirect()->back();
            }
            $message = Chat::create([
                'sender_id' => auth()->user()->id,
                'receiver_id' => $request->receiver_id,
                'message' => $request->message,
            ]);
            // $unreadCount = Chat::where('receiver_id', $request->receiver_id)
            //     ->where('read', 'unread')
            //     ->count();
            $user = Auth()->user();
            $receiver = User::where('id', auth()->user()->id)->get();
            broadcast(new MessageEvent($message, $user))->toOthers();
            // broadcast(new MessageCountEvent($request->receiver_id, $unreadCount))->toOthers();
            return response()->json(['success' => true, 'message' => 'Message sent successfully']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function updateMessages(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'sender_id' => 'required|exists:users,id',
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => $validator->errors()], 400);
            }
            $receiverId = auth()->id();
            $senderId = $request->input('sender_id');
            Chat::where('sender_id', $senderId)
                ->where('receiver_id', $receiverId)
                ->where('read', 'unread')
                ->update(['read' => 'read']);
            // broadcast(new ReadStatusEvent($senderId, $receiverId))->toOthers();
            return response()->json(['success' => true, 'message' => 'Messages marked as read.']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //add friend
    public function addFriend(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'friend_id' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => $validator->errors()], 400);
            }
            $userId = auth()->user()->id;
            $friendId = $request->friend_id;
            if ($userId == $friendId) {
                return response()->json(['success' => false, 'message' => 'Not allowed to send request to yourself'], 400);
            }
            $addFriend = Friend::create([
                'user_id' => auth()->user()->id,
                'friend_id' => $request->friend_id,
                'status' => 'confirm'
            ]);
            broadcast(new AddFriendEvent($addFriend))->toOthers();
            $pusher = new Pusher(
                env('PUSHER_APP_KEY'),
                env('PUSHER_APP_SECRET'),
                env('PUSHER_APP_ID'),
                [
                    'cluster' => env('PUSHER_APP_CLUSTER'),
                    'useTLS' => true,
                ]
            );
            $pusher->trigger('add-friend', 'add-friend-event', ['message' => 'Friend request added']);
            return response()->json(['success' => true, 'message' => 'Friend request sent', 'data' => $addFriend]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    //confirm friend
    public function confirm(Request $request, $id)
    {
        try {
            $confirm = Friend::where('friend_id', auth()->user()->id)
                ->where('id', $id)
                ->update(['status' => 'approved']);
            $pusher = new Pusher(
                env('PUSHER_APP_KEY'),
                env('PUSHER_APP_SECRET'),
                env('PUSHER_APP_ID'),
                [
                    'cluster' => env('PUSHER_APP_CLUSTER'),
                    'useTLS' => true,
                ]
            );
            $pusher->trigger('confirm-friend', 'confirm-friend-event', ['message' => 'Friend request confirm']);
            return response()->json(['success' => true, 'message' => 'Friend request confirmed']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    //cancel request in receiver
    public function removeReceiverRequest(Request $request, $id)
    {
        try {
            $confirm = Friend::where('friend_id', auth()->user()->id)
                ->where('id', $id)
                ->delete();
            $pusher = new Pusher(
                env('PUSHER_APP_KEY'),
                env('PUSHER_APP_SECRET'),
                env('PUSHER_APP_ID'),
                [
                    'cluster' => env('PUSHER_APP_CLUSTER'),
                    'useTLS' => true,
                ]
            );
            $pusher->trigger('remove-request', 'remove-request-event', ['message' => 'Friend request confirm']);
            return response()->json(['success' => true, 'message' => 'Friend request canceled']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    // Cancel friend request
    public function cancelRequest($id)
    {
        try {
            if (auth::check()) {
                $friend = Friend::where('user_id', auth()->user()->id)
                    ->where('id', $id)
                    ->first(); // Retrieve the Friend model instance
                if (!$friend) {
                    return response()->json(['success' => false, 'message' => 'Friend request not found'], 404);
                }
                $friend->delete();
                $pusher = new Pusher(
                    env('PUSHER_APP_KEY'),
                    env('PUSHER_APP_SECRET'),
                    env('PUSHER_APP_ID'),
                    [
                        'cluster' => env('PUSHER_APP_CLUSTER'),
                        'useTLS' => true,
                    ]
                );
                $pusher->trigger('cancel-friend', 'cancel-friend-event', ['message' => 'Friend request cancel']);
                return response()->json(['success' => true, 'message' => 'Friend request cancelled']);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    //unfriend
    public function unfriend($id)
    {
        try {
            $auth_id = auth()->user()->id;
            $unfriend = Friend::where('id', $id)
                ->where(function ($query) use ($auth_id) {
                    $query->where('user_id', $auth_id)
                        ->orWhere('friend_id', $auth_id);
                })->delete();
            $pusher = new Pusher(
                env('PUSHER_APP_KEY'),
                env('PUSHER_APP_SECRET'),
                env('PUSHER_APP_ID'),
                [
                    'cluster' => env('PUSHER_APP_CLUSTER'),
                    'useTLS' => true,
                ]
            );
            $pusher->trigger('unfriend-friend', 'unfriend-friend-event', ['message' => 'unfriend successfull']);
            return response()->json(['success' => true, 'message' => 'User unfriended successfully']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function deleteSingleChatMessage($id)
    {
        try {
            $deleteSingleChatMessage = Chat::find($id);
            if ($deleteSingleChatMessage) {
                $deleteSingleChatMessage->delete();
               
                // broadcast(new MessageDeleted($deleteSingleChatMessage))->toOthers();
                broadcast(new MessageDeleted($id))->toOthers();
    
                return response()->json(['success' => true, 'message' => 'Message deleted']);
            } else {
                return response()->json(['success' => false, 'message' => 'Message not found'], 404);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    // In your MessageController.php
public function editMessage(Request $request)
{
    $request->validate([
        'id' => 'required|exists:chats,id',
        'message' => 'required|string'
    ]);

    $message = Chat::find($request->id);
    $message->message = $request->message;
    $message->save();

    // Broadcast an event to notify other users
    broadcast(new MessageEdited($message));

    return response()->json(['success' => true]);
}


    }
