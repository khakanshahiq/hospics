<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use App\Models\Group;
use App\Models\User;
use App\Models\Friend;
use App\Models\Conversation;
use App\Events\groupEvent;
use App\Events\GroupCreated;
use App\Events\GroupMessageEdited;


use App\Events\MessageDeleted;

use Pusher\Pusher;


use Illuminate\Support\Facades\Validator;

class GroupController extends Controller
{
    public function createGroup(Request $request)
{
    $validator = Validator::make($request->all(), [
        'group_name' => 'required|string|min:4',
        'participants' => 'required|array',
        'participants.*' => 'exists:users,id',
    ]);

    if ($validator->fails()) {
        return response()->json(['success' => false, 'message' => $validator->errors()]);
    }

    $creatorId = auth()->id();
    $creator = User::find($creatorId); // Fetch the creator's name

    $group = Group::create([
        'group_name' => $request->group_name,
        'created_by' => $creatorId,
    ]);

    $participants = $request->participants;
    $participants[] = $creatorId; // Add the creator to the participants

    $group->users()->attach($participants);

    $participantsData = $group->users()->get()->map(function($user) {
        return [
            'id' => $user->id,
            'name' => $user->name
        ];
    });

    broadcast(new GroupCreated($group, $participantsData, $creator->name))->toOthers();

    return response()->json(['success' => true, 'group' => $group]);
}



    //allusers
    public function allUsers()
    {
        try {
            $auth_user=auth()->user()->id;
            $allUsers = Friend::where('status','approved')->where(function ($query) use ($auth_user){
                $query->where('user_id',$auth_user)->orWhere('friend_id',$auth_user);

            })->with('user','friend')->get();
            $currentUserId = auth()->id();
            $approvedFriends = Friend::where('status', 'approved')->where(function ($query) use ($currentUserId) {
                $query->where('user_id', $currentUserId)
                    ->orWhere('friend_id', $currentUserId);
            })->get();

            $friends = $approvedFriends->map(function ($friend) use ($currentUserId) {
                $friendUser = ($friend->user_id == $currentUserId) ? $friend->friend : $friend->user;
               
                return $friendUser;
            });
            
            return response()->json(['success' => true, 'allUsers' =>   $friends]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }

    }
    public function getGroupMessages(Request $request,$groupId)
    {
       
     $messages = Conversation::where('group_id', $groupId)->orderBy('created_at', 'asc')
                ->with('user')->get();
    return response()->json(['success' => true, 'messages' => $messages]);
    
       
    }
    
   
    public function sendGroupMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'group_id' => 'required',
            'message' => 'required',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()]);
        }
        $group_id=$request->group_id;
        $user = auth()->user();
        $message = Conversation::create([
            'user_id' => auth()->user()->id,
            'group_id' => $request->group_id,
            'message' => $request->message
        ]);
    
        broadcast(new groupEvent($user, $message))->toOthers();
    
        return response()->json(['success' => true, 'message' => 'Message sent successfully']);
    }
    public function updateGroupMessage(Request $request) {
        $group_id = $request->input('group_id');
        $user_id = auth()->id(); 
        Conversation::where('group_id', $group_id)
            ->where('user_id', $user_id)
            ->where('status', 'unread')
            ->update(['status' => 'read']);
    
        return response()->json(['success' => true, 'message' => 'Messages read successfully']);
    }
 public function deleteGroupMessage($id)
{
    try {
        $groupMessageDelete = Conversation::find($id);

        if ($groupMessageDelete) {
           

           
            // Delete the message
            $groupMessageDelete->delete();
            broadcast(new MessageDeleted($id))->toOthers();

            return response()->json(['success' => true, 'message' => 'Group message deleted']);
        }

        return response()->json(['success' => false, 'message' => 'Message not found']);
    } catch (Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()]);
    }
}
  public function removeGroup($id){
try{

$auth_user=auth()->user()->id;
$reomveGroup=Group::where('created_by',$auth_user)->where('id',$id)->first();
if($reomveGroup){
    $reomveGroup->delete();
    broadcast(new MessageDeleted($id))->toOthers();
    return response()->json(['success'=>true,'message'=>'group deleted successfull']);   

}

 return response()->json(['success'=>false,'message'=>'unauthorized user']);   
} catch (Exception $e) {
    return response()->json(['success' => false, 'message' => $e->getMessage()]);
}
  }   
  public function editGroupMessage(Request $request)
  {
      $request->validate([
          'id' => 'required|exists:conversations,id',
          'message' => 'required|string'
      ]);
  
      $message = Conversation::find($request->id);
      $message->message = $request->message;
      $message->save();
     broadcast(new GroupMessageEdited($message));
  
      return response()->json(['success' => true]);
  }
  

    
}
