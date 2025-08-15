<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Chat;
use App\Events\MessageEvent;


class UserController extends Controller
{
 public function login(){

return view('auth.login');

 }   

 public function dashboard(){

    return redirect()->route('users');
    
     }   

public function Users(){
    
$allusers=User::all();
return view('chat.chat_messages',compact('allusers'));
    
}

public function index(){

return view('index');

}
public function chat(){

   return view('frontentchat');
   
   }
//    public function store(Request $request)
//     {
//         $message = Chat::create([
//             'sender_id' => $request->sender_id,
//             'receiver_id' => $request->receiver_id,
//             'message' => $request->message,
//         ]);

//         event(new MessageEvent($message));

//         return redirect()->back();
//     }

public function addGroup(){

return view('group.add_group');

}

}
