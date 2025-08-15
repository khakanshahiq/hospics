<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patientservicesdetail;
use App\Notifications\sendNotification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Notification;
use Auth;
use Carbon\Carbon;
use Exception;

class PatientservicesdeatailController extends Controller
{
    //all patientservicesdetails
    public function index()
    {
        try {
            $patientservicedetails = Patientservicesdetail::all();
            return response()->json(['success' => true, 'patientservicedetails' => $patientservicedetails]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //store patientservicesdetails
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'admin_id' => 'required|numeric',
                'referTo' => 'required',
                'patient_id' => 'required|numeric',
                'description' => 'required',
                'check_in' => 'required|date',
                'check_out' => 'required|date',
                'services' => 'required|array',
                'services.*' => 'string',
                'comments' => 'required',
                'patient_condition' => 'required',
            ]);
            $now = Carbon::now();
            $checkIn = Carbon::parse($request->check_in);
            $checkOut = Carbon::parse($request->check_out);
            if (!$checkIn->isSameDay($now)) {
                return response()->json(['success' => false, 'message' => 'Check-in time must be on the current date.']);
            } else if (!$checkOut->isSameDay($now)) {

                return response()->json(['success' => false, 'message' => 'Check-out time must be on the current date.']);
            }
            $startOfAllowedTime = $now->copy()->startOfDay()->addHours(8);
            $endOfAllowedTime = $now->copy()->startOfDay()->addHours(13);
            if ($checkIn < $startOfAllowedTime || $checkIn > $endOfAllowedTime) {
                return response()->json(['success' => false, 'message' => 'Check-in time must be between 8 AM and 12 PM.']);
            } else if ($checkOut < $startOfAllowedTime || $checkOut > $endOfAllowedTime) {
                return response()->json(['success' => false, 'message' => 'Check-out time must be between 8 AM and 12 PM.']);
            }
            $existingServices = Patientservicesdetail::where('patient_id', $request->patient_id)
                ->where('addedBy', Auth()->user()->id)->whereDate('check_in', $now->toDateString())->exists();
            if ($existingServices) {
                return response()->json(['success' => false, 'message' => 'Services already assigned from ' . Auth()->user()->name . ' for today']);
            }
            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => $validator->errors()]);
            }
            $nowTime = Carbon::now('Asia/Karachi');
            $patientservicesdetail = Patientservicesdetail::create([
                'admin_id' => $request->admin_id,
                'referTo' => $request->referTo,
                'patient_id' => $request->patient_id,
                'description' => $request->description,
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
                'services' => json_encode($request->services),
                'comments' => $request->comments,
                'patient_condition' => $request->patient_condition,
                'addedBy' => Auth()->user()->id,
                'status' => $request->status,
            ]);
            Notification::send($patientservicesdetail, new sendNotification('patient created'));
            return response()->json(['success' => true, 'message' => 'patientservicesdetail created successfull',]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //single patientServiceDetail
    public function show($id)
    {
        try {
            $Patientservicesdetail = Patientservicesdetail::findOrFail($id);
            if ($Patientservicesdetail == null) {
                return response()->json(['success' => false, 'message' => 'invalid id']);
            }
            return response()->json($Patientservicesdetail);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //update pateintServiceDetail
    public function update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'admin_id' => 'required',
                'referTo' => 'required',
                'patient_id' => 'required',
                'description' => 'required',
                'check_in' => 'required|date_format:Y-m-d H:i:s',
                'check_out' => 'required|date_format:Y-m-d H:i:s',
                'services' => 'required|array',
                'services.*' => 'string',
                'comments' => 'required',
                'patient_condition' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => true, 'message' => $validator->errors()]);
            }
            $Patientservicesdetail = Patientservicesdetail::findOrFail($request->id);
            $user = Auth()->user()->id;
            $Patientservicesdetail->update([
                'admin_id' => $request->admin_id,
                'referTo' => $request->referTo,
                'patient_id' => $request->patient_id,
                'description' => $request->description,
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
                'services' => json_encode($request->services),
                'comments' => $request->comments,
                'patient_condition' => $request->patient_condition,
                'updateBy' => $user,
            ]);
            Notification::send($Patientservicesdetail, new sendNotification('patient updated'));
            return response()->json(['success' => true, 'message' => 'Patientservicesdetail updated successfull',]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //delete patientServiceDetail
    public function destroy($id)
    {
        try {
            $Patientservicesdetail = Patientservicesdetail::findOrFail($id);
            if ($Patientservicesdetail == null) {
                return response()->json(['success' => false, 'message' => 'invalid id']);
            }
            $Patientservicesdetail->delete();
            Notification::send($Patientservicesdetail, new sendNotification('patient deleted'));
            return response()->json(['success' => true, 'message' => 'Patientservicesdetail deleted successfull']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
