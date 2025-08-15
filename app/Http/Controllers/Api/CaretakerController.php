<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Caretaker;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Notification;
use App\Notifications\sendNotification;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Auth;
use Exception;

class CaretakerController extends Controller
{
    //all caretakers
    public function index()
    {
        try {
            if (Auth::user()->hasRole('Medical Director')) {
                $caretakers = Caretaker::all();
                return response()->json(['success' => true, 'caretakers' => $caretakers]);
            } else {
                return response()->json(['success' => false, 'message' => 'Unauthorized User'], 403);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //store caretaker
    public function store(Request $request)
    {
        try {
            if (Auth::user()->hasRole('Medical Director')) {
                $validator = Validator::make($request->all(), [
                    'first_name' => 'required|string|min:4',
                    'last_name' => 'required|string|min:4',
                    'email_address' => 'required|email|unique:caretakers',
                    'phone_number' => 'required|numeric|min:11',
                    'patient_id' => 'required|numeric',
                    'secondary_number' => 'required|numeric|min:11',
                    'address' => 'required|string',
                    'medical_records' => 'required|array',
                    'medical_records.*' => 'required|mimes:pdf',
                    'identity_cardIds' => 'required|array',
                    'identity_cardIds.*' => 'required|mimes:pdf',
                ]);
                if ($validator->fails()) {
                    return response()->json(['success' => false, 'message' => $validator->errors()]);

                }
                $medical_records = $this->uploadFiles($request->file('medical_records'), 'caretakers');
                $identity_cards = $this->uploadFiles($request->file('identity_cardIds'), 'caretakers');
                $caretaker = Caretaker::create($this->getFormData($request, $medical_records, $identity_cards));
                Notification::send($caretaker, new sendNotification('caretaker created'));
                return response()->json(['success' => true, 'message' => 'caretaker created successfull'], 200);
            } else {
                return response()->json(['success' => false, 'message' => 'Unauthorized User'], 403);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }

    }
    //singleView
    public function show($id)
    {
        try {
            if (Auth()->user()->hasRole('Medical Director')) {
                $caretaker = Caretaker::findOrFail($id);
                if ($caretaker == null) {
                    return response()->json(['success' => false, 'message' => 'invalid id']);
                }
                return response()->json(['success' => true, 'caretaker' => $caretaker]);
            } else {
                return response()->json(['success' => false, 'message' => 'Unauthorized user'], 403);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //update caretaker
    public function update(Request $request)
    {
        try {
            if (Auth::user()->hasRole('Medical Director')) {
                $validator = Validator::make($request->all(), [
                    'first_name' => 'required|string',
                    'last_name' => 'required|string',
                    'email_address' => 'required|email',
                    'phone_number' => 'required|string',
                    'patient_id' => 'required|string',
                    'secondary_number' => 'required|string',
                    'address' => 'required|string',
                    'medical_records' => 'required|array',
                    'medical_records.*' => 'required|mimes:pdf',
                    'identity_cardIds' => 'required|array',
                    'identity_cardIds.*' => 'required|mimes:pdf',
                ]);
                if ($validator->fails()) {
                    return response()->json(['success' => false, 'message' => $validator->errors()]);
                }
                $caretaker = Caretaker::findOrFail($request->id);
                $caretaker->first_name = $request->first_name;
                $caretaker->last_name = $request->last_name;
                $caretaker->email_address = $request->email_address;
                $caretaker->phone_number = $request->phone_number;
                $caretaker->patient_id = $request->patient_id;
                $caretaker->secondary_number = $request->secondary_number;
                $caretaker->address = $request->address;
                $this->updateFiles($request, $caretaker, 'medical_records', 'caretakers');
                $this->updateFiles($request, $caretaker, 'identity_cardIds', 'caretakers');
                $caretaker->updateBy = Auth::user()->id;
                $caretaker->status = $request->status;
                $caretaker->save();
                Notification::send($caretaker, new sendNotification('caretaker updated'));
                return response()->json(['success' => true, 'message' => 'Caretaker updated successfully']);
            } else {
                return response()->json(['success' => false, 'message' => 'Unauthorized User'], 403);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //delete caretaker
    public function destroy($id)
    {
        try {
            if (Auth()->user()->hasRole('Medical Director')) {
                $caretaker = Caretaker::findOrFail($id);
                if ($caretaker == null) {
                    return response()->json(['success' => true, 'message' => 'invalid id']);
                }
                $identityCards = json_decode($caretaker->identity_cardIds);
                $medical_records = json_decode($caretaker->medical_records);
                foreach ($identityCards as $identityCard) {
                    Cloudinary::destroy($identityCard->public_id);
                }
                foreach ($medical_records as $medical_record) {
                    Cloudinary::destroy($medical_record->public_id);
                }
                $caretaker->delete();
                Notification::send($caretaker, new sendNotification('caretaker deleted'));
                return response()->json(['success' => true, 'message' => 'caretaker deleted successfull']);
            } else {
                return response()->json(['success' => true, 'message' => 'Unauthorized User'], 403);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    private function uploadFiles($files, $folder)
    {
        $uploaded_files = [];
        foreach ($files as $file) {
            $uploadResult = Cloudinary::uploadFile($file->getRealPath(), ['folder' => $folder]);
            $public_id = $uploadResult->getPublicId();
            $url = $uploadResult->getSecurePath();
            $uploaded_files[] = [
                'public_id' => $public_id,
                'url' => $url,
            ];
        }
        return $uploaded_files;
    }
    private function updateFiles(Request $request, $employee, $fileType, $folder)
    {
        $existingFiles = $employee->{$fileType} ? json_decode($employee->{$fileType}, true) : [];
        $newFiles = [];
        if ($request->hasFile($fileType)) {
            foreach ($request->file($fileType) as $index => $file) {
                $uploadResult = Cloudinary::uploadFile($file->getRealPath(), ['folder' => $folder]);
                $public_id = $uploadResult->getPublicId();
                $url = $uploadResult->getSecurePath();
                if (isset($existingFiles[$index])) {
                    Cloudinary::destroy($existingFiles[$index]['public_id']);
                    $existingFiles[$index] = [
                        'public_id' => $public_id,
                        'url' => $url
                    ];
                } else {
                    $newFiles[] = [
                        'public_id' => $public_id,
                        'url' => $url
                    ];
                }
            }
        }

        $updatedFiles = array_merge($existingFiles, $newFiles);
        $employee->{$fileType} = json_encode($updatedFiles);
    }
    private function getFormData($request, $medical_records, $identity_cards)
    {
        return [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email_address' => $request->email_address,
            'phone_number' => $request->phone_number,
            'patient_id' => $request->patient_id,
            'secondary_number' => $request->secondary_number,
            'address' => $request->address,
            'medical_records' => json_encode($medical_records),
            'identity_cardIds' => json_encode($identity_cards),
            'addedBy' => Auth::user()->id,
            'status' => 'active',

        ];
    }
}
