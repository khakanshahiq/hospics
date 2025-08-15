<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Prescription;
use Carbon\Carbon;
use App\Notifications\sendNotification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Notification;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Auth;
use Exception;

class PrescriptionController extends Controller
{
//all presciption
    public function index()
    {
     try {
            $prescriptions = Prescription::all();
            return response()->json(['success' => true, 'message' => $prescriptions]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //store presciption
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'patient_id' => 'required',
                'nurse_id' => 'required',
                'patient_current_condition' => 'required',
                'medicines' => 'required',
                'dosage' => 'required',
                'morning' => 'required',
                'afternoon' => 'required',
                'evening' => 'required',
                'assign_date' => 'required|date',
                'start_date' => 'required|date',
                'end_date' => "required",
                'note' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => $validator->errors()]);
            }
            $startDate = Carbon::parse($request->start_date);
            if ($startDate->gt(Carbon::now())) {
                return response()->json(['success' => false, 'message' => 'start date must be current date']);
            }
            $endDate = Carbon::parse($request->end_date);
            $alreadyGiven = Prescription::where('patient_id', $request->patient_id)
                ->where('nurse_id', $request->nurse_id)
                ->whereBetween('assign_date', [$startDate, $endDate])
                ->first();
            for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
                $prescription=Prescription::create([
                    'patient_id' => $request->patient_id,
                    'nurse_id' => $request->nurse_id,
                    'patient_current_condition' => $request->patient_current_condition,
                    'medicines' => json_encode($request->medicines),
                    'dosage' => $request->dosage,
                    'morning' => $request->morning,
                    'afternoon' => $request->afternoon,
                    'evening' => $request->evening,
                    'assign_date' => $date->format('Y-m-d'),
                    'note' => $request->note,
                    'addedBy' => Auth::user()->id,
                    'status' => 'active',
                    'start_date' => $startDate,
                    'end_date' => $startDate,
                ]);
            Notification::send($prescription, new sendNotification('presception created'));
               }
            return response()->json(['success' => true, 'message' => 'Prescriptions created successfully.']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    
    }
    //single prescription
    public function show($id)
    {
        try {
            $prescription = Prescription::findOrFail($id);
            if ($prescription ==null) {
                return response()->json(['success' => false, 'message' => 'invalid id']);
            }
            return response()->json(['success' => true, 'prescription' => $prescription]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //update presciption
    public function update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'morning' => 'boolean',
                'afternoon' => 'boolean',
                'evening' => 'boolean',
                'status' => 'nullable|string',
                'id' => 'required|integer|exists:prescriptions,id'
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => $validator->errors()]);
            }
            $prescription = Prescription::findOrFail($request->id);
            $times = ['morning', 'afternoon', 'evening'];
            $isSelected = false;
            $atLeastOneTrue = false;

            foreach ($times as $time) {
                if ($request->has($time)) {
                    $isSelected = true;
                    if ($request->$time != 1) {
                        return response()->json(['success' => false, 'message' => ['please enter value']]);
                    } else {
                        $atLeastOneTrue = true;
                    }
                }
            }
            if (!$isSelected) {
                return response()->json(['success' => false, 'message' => ['At least one dose (morning, afternoon, or evening) must be selected.']], 400);
            }
            if (!$atLeastOneTrue) {
                return response()->json(['success' => false, 'message' => ['At least one dose (morning, afternoon, or evening) must be true.']], 400);
            }
            $updateData = [];
            foreach ($times as $time) {
                if ($request->has($time) && $request->$time == 1) {
                    if ($prescription->$time == 1) {
                        return response()->json(['success' => false, 'message' => ucfirst($time) . ' dose has already been taken.'], 400);
                    }
                    $timeStatus = $this->checkTimeRange($time);
                    if ($timeStatus === 'too_early') {
                        return response()->json(['success' => false, 'message' => ucfirst($time) . ' dose time has not started yet.'], 400);
                    } elseif ($timeStatus === 'too_late') {
                        return response()->json(['success' => false, 'message' => ucfirst($time) . ' dose time is over.'], 400);
                    }
                    $updateData[$time] = 1;
                }
            }
            if ($request->has('status')) {
                $updateData['status'] = $request->status;
            }
            $updateData['updateBy'] = Auth::user()->id;
            $prescription->update($updateData);
            Notification::send($prescription, new sendNotification('presception updated'));
            return response()->json(['success' => true, 'message' => 'Prescription updated successfully']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    //delete prescription
    public function destroy($id)
    {
        try {
            $prescription = Prescription::findOrFail($id);
            if ($prescription == null) {
                return response()->json(['success' => false, 'message' => 'invalid id']);
            }
            $prescription->delete();
            Notification::send($prescription, new sendNotification('presception deleted'));
            return response()->json(['success' => true, 'message' => 'Prescription deleted successfull']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    private function checkTimeRange($time)
    {
        $currentTime = Carbon::now();
        $timeRanges = [
            'morning' => ['start' => '08:00', 'end' => '12:00'],
            'afternoon' => ['start' => '12:00', 'end' => '18:00'],
            'evening' => ['start' => '18:00', 'end' => '22:00'],
        ];
        $startTime = Carbon::parse($timeRanges[$time]['start']);
        $endTime = Carbon::parse($timeRanges[$time]['end']);
        if ($currentTime->lt($startTime)) {
            return 'too_early';
        } elseif ($currentTime->gt($endTime)) {
            return 'too_late';
        }
        return 'within_range';
    }
}
