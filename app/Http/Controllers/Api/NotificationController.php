<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\sendNotification;
use Illuminate\Validation\ValidationException;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Validator;
use DB;
use Exception;

use App\Models\User;
use Auth;

class NotificationController extends Controller
{
    public function NotificationAll()
    {
        try {
            $user = Auth::user();
            $notifications = $user->notifications;
            if ($user->hasRole('Medical Director')) {
                $additionalNotifications = DatabaseNotification::where('type', 'App\Notifications\sendNotification')->get();
                $notifications = $notifications->merge($additionalNotifications);
            }
            return response()->json(['success' => true, 'message' => $notifications], 200);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
//admin notification
public function adminReadNotification()
{
    try {
        $admin = Auth::user();
        if (!$admin->hasRole('Medical Director')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }
        $affectedRows = DB::table('notifications')
            ->whereNull('admin_read_at')
            ->update(['admin_read_at' => now()]);
        if ($affectedRows === 0) {
            return response()->json(['success' => false, 'message' => 'No unread notifications']);
        }
        return response()->json(['success' => true, 'message' => 'All notifications marked as read by admin']);
    } catch (Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()]);
    }
}
//user read notification
public function userReadNotification($id)
{
    try {
        $auth_userId = Auth::user()->id;
        $user = User::where('id', $auth_userId)->where('id', $id)->first();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found']);
        }
        $unreadNotifications = $user->unreadNotifications;
        if ($unreadNotifications->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No unread notifications']);
        }
        $unreadNotifications->markAsRead();
        return response()->json(['success' => true, 'message' => 'Notifications marked as read'], 200);
    } catch (Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()]);
    }
}
  //delete notification
  public function userNotificationDelete($id)
  {
      try {
          $notification = DB::table('notifications')
              ->where('id', $id)
              ->where('notifiable_id', auth()->id())
              ->first();
          if (!$notification) {
              return response()->json(['success' => false, 'message' => 'Notification not found']);
          }
          DB::table('notifications')->where('id', $id)->delete();
          return response()->json(['success' => true, 'message' => 'Notification deleted successfully'], 200);
      } catch (Exception $e) {
          return response()->json(['success' => false, 'message' => $e->getMessage()]);
      }
  }
  //admin delete notification
  public function adminDeleteNotification()
    {
        try {
            DB::table('notifications')->delete();
            return response()->json(['success' => true, 'message' => 'Notifications deleted successfully'], 200);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
