<?php

namespace App\Http\Controllers\Api;

use Auth;
use Exception;
use Illuminate\Http\Request;
use App\Models\Admin_instruction;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Notification;
use App\Notifications\sendNotification;
use Illuminate\Support\Facades\Validator;

class AdmininstructionController extends Controller
{
    //viewAdmin_instruction
    public function index()
    {
        try {
            $admininstructions = Admin_instruction::all();
            return response()->json(['success' => true, 'data' => $admininstructions]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //createAdmin_instruction
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'patient_id' => 'required|numeric',
                'referTo' => 'required',
                'description' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => $validator->errors()]);
            }
            $Admin_instruction = Admin_instruction::create([
                'patient_id' => $request->patient_id,
                'referTo' => $request->referTo,
                'description' => $request->description,
            ]);
            Notification::send($Admin_instruction, new sendNotification('Admin_instruction created'));
            return response()->json(['success' => true, 'message' => "Admin_instruction created successfull"]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //singleViewAdmin_instruction
    public function show($id)
    {
        try {
            $Admin_instruction = Admin_instruction::find($id);
            if ($Admin_instruction == null) {
                return response()->json(['success' => false, 'message' => "invalid id"]);
            }
            return response()->json(['success' => true, 'data' => $Admin_instruction]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //updateAdmin_instruction
    public function update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'patient_id' => 'required|numeric',
                'referTo' => 'required',
                'description' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(["success" => true, 'errors' => $validator->errors()]);
            }
            $Admin_instruction = Admin_instruction::findOrFail($request->id);
            $user = Auth()->user()->id;
            $Admin_instruction->update([
                'patient_id' => $request->patient_id,
                'referTo' => $request->referTo,
                'description' => $request->description,
            ]);
            Notification::send($Admin_instruction, new sendNotification('Admin_instruction updated'));
        return response()->json(['success' => true, 'message' => "Admin_instruction updated successfull"]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //deleteAdmin_instruction
    public function destroy($id)
    {
        try {
            $Admin_instruction = Admin_instruction::find($id);
            if ($Admin_instruction == null) {
                return response()->json(['success' => false, 'message' => "invalid id"]);
            }
            $Admin_instruction->delete();
            Notification::send($Admin_instruction, new sendNotification('Admin_instruction deleted'));
            return response()->json(['success' => true, 'message' => "Admin_instruction deleted successfull"]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
