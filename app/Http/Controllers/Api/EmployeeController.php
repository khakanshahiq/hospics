<?php

namespace App\Http\Controllers\Api;

use Auth;
use Exception;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Notification;
use App\Notifications\sendNotification;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;


class EmployeeController extends Controller
{
    //viewAllemployees
    public function index()
    {
        try {
            if (Auth::user()->hasRole('Medical Director')) {
                $employees = User::all();
                return response()->json(['success' => true, 'employees' => $employees]);
            } else {
                return response()->json(['success' => true, 'meessage' => 'Unauthorized user'], 403);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //storeEmployee
    public function store(Request $request)
    {
        try {
            if (Auth()->user()->hasRole('Medical Director')) {
                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|min:4',
                    'email' => 'required|email|unique:users',
                    'password' => 'required|string|min:8',
                    'identity_cardIds' => 'required|array',
                    'identity_cardIds.*' => 'required|mimes:pdf|max:10240',
                    'education_documents' => 'required|array',
                    'education_documents.*' => 'required|file|mimes:pdf|max:10240',
                    'specialist' => 'required|string',
                    'address' => 'required|string',
                    'phone_number' => 'required|numeric|min:11',
                    'date_of_birth' => [
                        'required',
                        'date',
                        'before:' . Carbon::now()->subYears(25)->format('Y-m-d')
                    ],
                    'last_name' => 'required|string|min:4',
                    'profile_pic' => 'required|image',
                ]);
                if ($validator->fails()) {
                    return response()->json(['success' => false, 'message' => $validator->errors()]);
                }
                $identity_cards = $this->uploadFiles($request->file('identity_cardIds'), 'Employees');
                $education_documents = $this->uploadFiles($request->file('education_documents'), 'Employees');
                $profile_image = request()->file('profile_pic');
                $upload_profile_pic = cloudinary()->upload($profile_image->getRealPath(), ['folder' => 'Employees']);
                $Public_id = $upload_profile_pic->getPublicId();
                $url = $upload_profile_pic->getSecurePath();
                $employee = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => $request->password,
                    'identity_cardIds' => json_encode($identity_cards),
                    'education_documents' => json_encode($education_documents),
                    'specialist' => $request->specialist,
                    'address' => $request->address,
                    'phone_number' => $request->phone_number,
                    'date_of_birth' => $request->date_of_birth,
                    'last_name' => $request->last_name,
                    'profile_pic_url' => $url,
                    'profile_pic_public_id' => $Public_id,
                    'addedBy' => Auth()->user()->id,
                    'status' => 'active',
                ]);
                Notification::send($employee, new sendNotification('employee created'));
            return response()->json(['success' => true, 'message' => 'employee created successfull']);
            } else {
                return response()->json(['success' => false, 'message' => 'Unauthorized user'], 403);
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
                $employee = User::find($id);
                if ($employee == null) {
                    return response()->json(['success' => true, 'message' => 'invalid id']);
                }
                return response()->json(['success' => true, 'employee' => $employee]);
            } else {
                return response()->json(['success' => true, 'message' => 'Unauthorized user']);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //update employee
    public function update(Request $request)
    {
        try {
            if (Auth::user()->hasRole('Medical Director')) {
                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|min:4',
                    'email' => 'required|email',
                    'identity_cardIds' => 'required|array',
                    'identity_cardIds.*' => 'required|file|mimes:pdf|max:10240',
                    'education_documents' => 'required|array',
                    'education_documents.*' => 'required|file|mimes:pdf|max:10240',
                    'specialist' => 'required|string',
                    'address' => 'required|string',
                    'phone_number' => 'required|numeric|min:11',
                    'date_of_birth' => [
                        'required',
                        'date',
                        'before:' . Carbon::now()->subYears(25)->format('Y-m-d')
                    ],
                    'last_name' => 'required|string|min:4',
                    'profile_pic' => 'nullable|image',
                ]);

                if ($validator->fails()) {
                    return response()->json($validator->errors());
                }
                $employee = User::findOrFail($request->id);
                $public_id = $employee->profile_pic_public_id;
                $url = $employee->profile_pic_url;
                $employee->name = $request->name;
                $employee->email = $request->email;
                $employee->specialist = $request->specialist;
                $employee->address = $request->address;
                $employee->phone_number = $request->phone_number;
                $employee->date_of_birth = $request->date_of_birth;
                $employee->last_name = $request->last_name;
                $this->updateFiles($request, $employee, 'identity_cardIds', 'Employees');
                $this->updateFiles($request, $employee, 'education_documents', 'Employees');
                if ($request->hasFile('profile_pic')) {
                    if ($public_id) {
                        Cloudinary::destroy($public_id);
                    }
                    $profile_image = request()->file('profile_pic');
                    $upload_profile_pic = cloudinary()->upload($profile_image->getRealPath(), ['folder' => 'Employees']);
                    $public_id = $upload_profile_pic->getPublicId();
                    $url = $upload_profile_pic->getSecurePath();
                    $employee->profile_pic_public_id = $public_id;
                    $employee->profile_pic_url = $url;
                    $employee->updateBy = Auth()->user()->id;
                    $employee->status = $request->status;
                }
                $employee->save();
                Notification::send($employee, new sendNotification('employee updated'));
            return response()->json(['success' => true, 'message' => 'Employee updated successfully']);
            } else {
                return response()->json(['success' => 'false', 'message' => 'Unauthorized user'], 403);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //delete employee
    public function destroy($id)
    {
        try {
            if (Auth()->user()->hasRole('Medical Director')) {
                $employee = User::findOrFail($id);
                if ($employee == null) {
                    return response()->json(['success' => true, 'message' => 'Invalid Id',]);
                }
                $identityCards = json_decode($employee->identity_cardIds);
                $educational_documents = json_decode($employee->education_documents);
                foreach ($identityCards as $identityCard) {
                    Cloudinary::destroy($identityCard->public_id);
                }
                foreach ($educational_documents as $educational_document) {
                    Cloudinary::destroy($educational_document->public_id);
                }
                $employee->delete();
                Notification::send($employee, new sendNotification('employee deleted'));
                return response()->json(['success' => true, 'message' => 'Employee deleted successfull',]);
            } else {
                return response()->json(['success' => false, 'message' => 'Unauthorized user',], 403);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    //upload files function
    private function uploadFiles($files, $folder)
    {
        $uploaded_files = [];
        foreach ($files as $file) {
            $uploadResult = Cloudinary::uploadFile($file->getRealPath(), ['folder' => $folder]);
            // Use secure_url() to get the secure URL of the uploaded file
            $public_id = $uploadResult->getPublicId();
            $url = $uploadResult->getSecurePath();
            $uploaded_files[] = [
                'public_id' => $public_id,
                'url' => $url,
            ];
        }
        return $uploaded_files;
    }
    //update file function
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
}
