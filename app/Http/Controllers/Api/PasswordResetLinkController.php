<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Otp;
use App\Models\User;
use Mail;
use Hash;
use Exception;

class PasswordResetLinkController extends Controller
{
    //send otp
    public function Otp(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => $validator->errors()]);
            }
            $user = User::where('email', $request->email)->first();
            if ($user) {
                $otpData = Otp::where('email', $request->email)->first();
                if ($otpData) {
                    $lastOtpTime = $otpData->updated_at;
                    $currentTime = now();
                    $timeDifference = $lastOtpTime->diffInMinutes();
                    if ($timeDifference < 2) {
                        return response()->json(['success' => false, 'message' => 'Please wait at least 2 minutes before requesting a new OTP.']);
                    }
                }
                $this->sendOtp($user);
                return response()->json(['success' => true, 'message' => 'OTP sent successfully.']);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    //change password
    public function changePassword(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'new_password' => 'required|confirmed',
                'otp' => 'required'
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => $validator->errors()]);
            }
            $otpData = Otp::where('otp', $request->otp)->first();
            if (!$otpData) {
                return response()->json(['success' => false, 'message' => 'OTP is not correct']);
            }
            $time = $otpData->updated_at;
            $currentTime = now();
            $timeDiff = $time->diffInMinutes($currentTime);
            if ($timeDiff > 2) {
                return response()->json(['success' => false, 'message' => 'OTP is expired']);
            }
            $user = User::where('email', $otpData->email)->first();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User not found']);
            }
            $user->update([
                'password' => Hash::make($request->new_password),
            ]);
            $otpData->delete();
            return response()->json(['success' => true, 'message' => 'Password updated successfully']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    //otp generic function
    public function sendOtp($user)
    {
        $otp = rand(100000, 999999);
        Otp::updateOrCreate(
            ['email' => $user->email],
            [
                'email' => $user->email,
                'otp' => $otp,
            ]
        );
        $data['email'] = $user->email;
        $data['title'] = 'Mail Verification';
        $data['body'] = 'Your OTP is: ' . $otp;
        Mail::send('mailVerification', ['data' => $data], function ($message) use ($data) {
            $message->to($data['email'])->subject($data['title']);
        });
    }
}
