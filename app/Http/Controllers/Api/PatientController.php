<?php

namespace App\Http\Controllers\Api;

use Auth;
use Exception;
use Carbon\Carbon;
use App\Models\Patient;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Notifications\sendNotification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Notification;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class PatientController extends Controller
{

    //viewAllpatients
    public function index()
    {
        try {
            if (Auth::user()->hasRole('Medical Director')) {
                $patients = Patient::all();
                return response()->json(['success' => true, 'patients' => $patients]);
            } else {
                return response()->json(['success' => false, 'message' => "unauthorized user"]);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //storePatient
    public function store(Request $request)
    {
        try {
            if (Auth()->user()->hasRole('Medical Director')) {
                $validator = Validator::make($request->all(), [
                    'profile_pic' => 'required|image',
                    'first_name' => 'required|min:4',
                    'last_name' => 'required|min:4',
                    'disease' => 'required',
                    'phone_number' => 'required|numeric|min:11',
                    'date_of_birth' => [
                        'required',
                        'date',
                        'before:' . Carbon::now()->subYears(5)->format('Y-m-d')
                    ],
                    'age' => 'required|numeric',
                    'address' => 'required',
                ]);
                if ($validator->fails()) {
                    return response()->json(['success' => false, 'message' => $validator->errors()]);
                }
                $image = request()->file('profile_pic');
                $upload = cloudinary()->upload($image->getRealPath(), ['folder' => 'Patients']);
                $Public_id = $upload->getPublicId();
                $url = $upload->getSecurePath();
                $patient = Patient::create([
                    'url' => $url,
                    'public_id' => $Public_id,
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                    'disease' => $request->disease,
                    'phone_number' => $request->phone_number,
                    'date_of_birth' => $request->date_of_birth,
                    'age' => $request->age,
                    'address' => $request->address,
                    'addedBy' => Auth()->user()->id,
                    'status' => 'active'
                ]);
            Notification::send($patient, new sendNotification('patient created'));
        return response()->json(['success' => true, 'message' => "patient created successfull"]);
            }
            return response()->json(['success' => false, 'message' => "unauthorized user"]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //viewSinglePatient
    public function show($id)
    {
        try {
            if (Auth()->user()->hasRole('Medical Director')) {
                $patient = Patient::find($id);
                if ($patient == null) {
                    return response()->json((['success' => false, 'message' => 'invalid id']));
                }
                return response()->json((['success' => true, 'patient' => $patient]));
            } else {
                return response()->json(['success' => false, 'message' => "unauthorized user"]);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    public function update(Request $request)
    {
        try {
            if (Auth()->user()->hasRole('Medical Director')) {
                $validator = Validator::make($request->all(), [
                    'profile_pic' => 'required|image',
                    'first_name' => 'required|min:4',
                    'last_name' => 'required|min:4',
                    'disease' => 'required',
                    'phone_number' => 'required|numeric|min:11',
                    'date_of_birth' => [
                        'required',
                        'date',
                        'before:' . Carbon::now()->subYears(5)->format('Y-m-d')
                    ],
                    'age' => 'required|numeric',
                    'address' => 'required',
                ]);
                if ($validator->fails()) {
                    return response()->json(['success' => false, 'message' => $validator->errors()]);
                }
                $patient = Patient::findOrFail($request->id);
                $public_id = $patient->public_id;
                $url = $patient->url;
                if ($request->hasFile('profile_pic')) {
                    if ($public_id) {
                        Cloudinary::destroy($public_id);
                    }
                    $file = $request->file('profile_pic');
                    $upload = cloudinary()->upload($file->getRealPath(), ['folder' => 'Patients']);
                    $public_id = $upload->getPublicId();
                    $url = $upload->getSecurePath();
                    $patient->public_id = $public_id;
                    $patient->url = $url;
                }
                $patient->first_name = $request->first_name;
                $patient->last_name = $request->last_name;
                $patient->disease = $request->disease;
                $patient->phone_number = $request->phone_number;
                $patient->date_of_birth = $request->date_of_birth;
                $patient->age = $request->age;
                $patient->address = $request->address;
                $patient->updateBy = Auth()->user()->id;
                $patient->status = $request->status;
                $patient->save();
            Notification::send($patient, new sendNotification('patient updated'));
            return response()->json(['success' =>true, 'message' => "patient updated successfull"]);
            } else {
                return response()->json(['success' => false, 'message' => "unauthorized user"]);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    //deletePatient
    public function destroy($id)
    {
        try {
            if (Auth()->user()->hasRole('Medical Director')) {
                $patient = Patient::findOrFail($id);
                $public_id = $patient->public_id;
                Cloudinary::destroy($public_id);
                $patient->delete();
            Notification::send($patient, new sendNotification('patient deleted'));
        return response()->json(['success' => true, 'message' => "patient deleted successfull"]);
            } else {
                return response()->json(['success' => false, 'message' => "unauthorized user"]);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
