<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Nurse_Prescription;
use App\Notifications\sendNotification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Notification;

use Auth;
use Carbon\Carbon;
use Exception;

class NurseprescriptionController extends Controller
{
    //all nursePresception
    public function index()
    {
        try {
            $nurse_prescriptions = Nurse_Prescription::all();
            return response()->json(['success' => true, 'nurse_prescriptions' => $nurse_prescriptions]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //store nursePresception
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'patient_id' => 'required|numeric',
                'nurse_id' => 'required|numeric',
                'medicine' => 'required',
                'note' => 'nullable',
                'date' => ['required', 'after_or_equal:' . now()->format('Y-m-d')],
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => $validator->errors()]);
            }
            $morningChecked = $this->isWithinTimeRange('morning') ? 1 : 0;
            $afternoonChecked = $this->isWithinTimeRange('afternoon') ? 1 : 0;
            $eveningChecked = $this->isWithinTimeRange('evening') ? 1 : 0;
            $nurse_prescription = Nurse_Prescription::create([
                'patient_id' => $request->patient_id,
                'nurse_id' => $request->nurse_id,
                'medicine' => $request->medicine,
                'note' => $request->note,
                'date' => $request->date,
                'morning' => $morningChecked,
                'afternoon' => $afternoonChecked,
                'evening' => $eveningChecked,
                'addedBy' => Auth()->user()->id,
                'status' => $request->status,
            ]);
            Notification::send($nurse_prescription, new sendNotification('Nurse_Prescription created'));
            return response()->json(['success' => true, 'message' => 'Nurse_Prescription created successfull']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //single nursePresception
    public function show($id)
    {
        try {
            $nurse_prescription = Nurse_Prescription::findOrFail($id);
            if ($nurse_prescription == null) {

                return response()->json(['success' => false, 'message' => 'invalid id']);
            }
            return response()->json(['success' => true, 'nurse_prescription' => $nurse_prescription]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //update nursePresception
    public function update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'patient_id' => 'required|numeric',
                'nurse_id' => 'required|numeric',
                'medicine' => 'required',
                'note' => 'nullable',
                'date' => ['required', 'after_or_equal:' . now()->format('Y-m-d')],
                'morning' => 'required',
                'afternoon' => 'required',
                'evening' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => $validator->errors()]);
            }
            $nurse_prescription = Nurse_Prescription::findOrFail($request->id);
            $nurse_prescription->update([
                'patient_id' => $request->patient_id,
                'nurse_id' => $request->nurse_id,
                'medicine' => $request->medicine,
                'note' => $request->note,
                'date' => $request->date,
                'morning' => $request->morning,
                'afternoon' => $request->afternoon,
                'evening' => $request->evening,
                'updateBy' => Auth()->user()->id,
                'status' => $request->status,
            ]);
            Notification::send($nurse_prescription, new sendNotification('Nurse_Prescription updated'));
            return response()->json(['success' => true, 'message' => 'Nurse_Prescription updated successfull']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //delete nursePreception
    public function destroy($id)
    {
        try {
            $nurse_prescription = Nurse_Prescription::findOrFail($id);
            if ($nurse_prescription == null) {
                return response()->json(['success' => false, 'message' => 'invalid id']);
            }
            $nurse_prescription->delete();
            Notification::send($nurse_prescription, new sendNotification('Nurse_Prescription deleted'));
            return response()->json(['success' => true, 'message' => 'Nurse_Prescription deleted successfull']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //check time with date function 
    private function isWithinTimeRange($timeOfDay)
    {
        $now = Carbon::now('Asia/Karachi'); // Get current time in the specified timezone
        switch ($timeOfDay) {
            case 'morning':
                $start = $now->copy()->startOfDay()->addHours(6);  // 6:00 AM
                $end = $now->copy()->startOfDay()->addHours(10);   // 10:00 AM
                break;
            case 'afternoon':
                $start = $now->copy()->startOfDay()->addHours(13); // 1:00 PM
                $end = $now->copy()->startOfDay()->addHours(15);   // 3:00 PM
                break;
            case 'evening':
                $start = $now->copy()->startOfDay()->addHours(16); // 6:00 PM
                $end = $now->copy()->startOfDay()->addHours(21);   // 9:00 PM
                break;
            default:
                return false;
        }
        return $now->between($start, $end);
    }

}
