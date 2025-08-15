<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Exception;
use App\Models\Medicine;
use Illuminate\Http\Request;
use App\Notifications\sendNotification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Notification;


class MedicineController extends Controller
{
    //all medicine 
    public function index()
    {
        try {
            $medicines = Medicine::all();
            return response()->json(['success' => true, 'message' => $medicines]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //store medicine
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|unique:medicines',
                'doctor_id' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['success', false, 'message' => $validator->errors()]);
            }
            Medicine::create([
                'name' => $request->name,
                'doctor_id' => $request->doctor_id,
                'addedBy' => Auth()->user()->id,
                'status' => 'active'
            ]);

            return response()->json(['success' => true, 'message' => 'medicine created successfull',]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }

    }
    //update medicine
    public function update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'doctor_id' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => true, 'message' => $validator->errors()]);
            }
            $medicine = Medicine::where('name', $request->name)->where('id', '!=', $request->id)->first();
            if ($medicine) {
                return response()->json(['success' => false, 'message' => 'This medicine already exists.']);
            }
            $medicine = Medicine::find($request->id)->update([
                'name' => $request->name,
                'doctor_id' => $request->doctor_id,
                'updateBy' => Auth()->user()->id,
                'status' => 'active'
            ]);
            return response()->json([
                'success' => true,
                'message' => 'medicine updated successfull'
            ]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //single medicine
    public function show($id)
    {
        try {
            $medicine = Medicine::findOrFail($id);
            if ($medicine == null) {
                return response()->json(['success' => false, 'message' => 'invalid id']);
            }
            return response()->json(['success' => true, 'medicine' => $medicine]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    public function destroy($id)
    {
        try {
            $medicine = Medicine::find($id);
            if ($medicine == null) {
                return response()->json(['success' => false, 'message' => 'invalid id']);
            }
            $medicine->delete();
            return response()->json(['success' => true, 'message' => 'medicine deleted successfull']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }

    }



}
