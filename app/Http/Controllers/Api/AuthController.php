<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Exception;

class AuthController extends Controller
{
    //login user
    public function login(Request $request)
    {
        try {
            $credentials = $request->only('email','password');
            if (Auth::attempt($credentials)) {
                $user = Auth::user();
                $roles = $user->roles()->pluck('name')->toArray();
                $permissions = $user->getAllPermissions()->pluck('name')->toArray();
                $token = $user->createToken('AuthToken')->plainTextToken;
                 $includedPermissions=[
                    'role-list',
                    'role-create',
                    'role-edit',
                    'role-delete',
                    'user-list',
                    'user-create',
                    'user-edit',
                    'user-delete',
                    'clientsFeedback-list',
                ];
                $permissionMap = [];
                foreach ($includedPermissions as $permission) {
                    $permissionMap[$permission] = in_array($permission, $permissions);
                }
                $responseObject = [
                    'success' => true,
                    'access_token' => $token,
                    'token_type' => 'Bearer',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $roles[0] ?? 'user',
                        'permissions' =>$permissionMap,
                    ],
                ];
                return response()->json(['success' => true, 'message' => $responseObject], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Unauthorized user'], 401);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    //user registered
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);
        if ($validator->fails()) {
            return response()->json($validator->errors());
        }
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        $user->assignRole($request->role);
        return response(['success' => 'user created successfull', 'user' => $user]);
    }
    //user logout
    public function logout()
    {
        auth()->user()->tokens()->delete();
        return response()->json(['success' => true, 'message' => "user logout successfull"]);
    }
    //user updatePassword
    public function updatePassword(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'old_password' => 'required',
                'new_password' => 'required|confirmed'
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => $validator->errors()]);
            }
            if (!Hash::check($request->old_password, auth()->user()->password)) {
                return response()->json(['success' => false, 'message' => 'Old password does not match'], 400);
            }
            auth()->user()->update([
                'password' => Hash::make($request->new_password)
            ]);
            return response()->json(['success' => true, 'message' => 'Password updated successfully'], 200);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    protected function responseToken($token){

        return response()->json([
            'success'=>true,
            'access_token'=>$token,
            'token_type'=>'Bearer',
            'expires_in'=>auth()->factory()->getTTL()*60,
             ]); 
        }
}
