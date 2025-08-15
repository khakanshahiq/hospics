<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\AdmininstructionController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\CaretakerController;
use App\Http\Controllers\Api\PrescriptionController;
use App\Http\Controllers\Api\MedicineController;
use App\Http\Controllers\Api\NurseprescriptionController;
use App\Http\Controllers\Api\PatientservicesdeatailController;
use App\Http\Controllers\Api\PasswordResetLinkController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\GroupController;





// Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/Otp', [PasswordResetLinkController::class, 'Otp']);
Route::post('/changePassword', [PasswordResetLinkController::class, 'changePassword']);


    Route::post('/register', [AuthController::class, 'register']);
    Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('/logout', [AuthController::class, 'logout']);
    //employees controller
    Route::get('/viewEmployee', [EmployeeController::class, 'index']);
    Route::post('/createEmployee', [EmployeeController::class, 'store']);
    Route::get('/showEmployee/{id}', [EmployeeController::class, 'show']);
    Route::post('/updateEmployee', [EmployeeController::class, 'update']);
    Route::delete('/deleteEmployee/{id}', [EmployeeController::class, 'destroy']);
    //patents controllers
    Route::get('/viewPatient', [PatientController::class, 'index']);
    Route::post('/createPatient', [PatientController::class, 'store']);
    Route::get('/showPatient/{id}', [PatientController::class, 'show']);
    Route::post('/updatePatient', [PatientController::class, 'update']);
    Route::delete('/deletePatient/{id}', [PatientController::class, 'destroy']);
    //admin instruction about patient controller
    Route::get('/viewAdminInstruction', [AdmininstructionController::class, 'index']);
    Route::post('/createAdminInstruction', [AdmininstructionController::class, 'store']);
    Route::get('/showAdminInstruction/{id}', [AdmininstructionController::class, 'show']);
    Route::post('/UpdateAdmIninstruction', [AdmininstructionController::class, 'update']);
    Route::delete('/DeleteAdminInstruction/{id}', [AdmininstructionController::class, 'destroy']);
    //caretaker controller
    Route::get('/viewCaretaker', [CaretakerController::class, 'index']);
    Route::post('/createCaretaker', [CaretakerController::class, 'store']);
    Route::get('/showCaretaker/{id}', [CaretakerController::class, 'show']);
    Route::post('/updateCaretaker', [CaretakerController::class, 'update']);
    Route::delete('/deleteCaretaker/{id}', [CaretakerController::class, 'destroy']);
    //medicine controller 
    Route::get('/viewMedicine', [MedicineController::class, 'index']);
    Route::post('/createMedicine', [MedicineController::class, 'store']);
    Route::get('/showMedicine/{id}', [MedicineController::class, 'show']);
    Route::post('/updateMedicine', [MedicineController::class, 'update']);
    Route::delete('/deleteMedicine/{id}', [MedicineController::class, 'destroy']);
    //doctor preception controller
    Route::get('/viewPrescription', [PrescriptionController::class, 'index']);
    Route::post('/createPrescription', [PrescriptionController::class, 'store']);
    Route::get('/showPrescription/{id}', [PrescriptionController::class, 'show']);
    Route::post('/updatePrescription', [PrescriptionController::class, 'update']);
    Route::delete('/deletePrescription/{id}', [PrescriptionController::class, 'destroy']);
    //nurse Prescription controller
    Route::get('/viewNursePrescription', [NurseprescriptionController::class, 'index']);
    Route::post('/createNursePrescription', [NurseprescriptionController::class, 'store']);
    Route::get('/showNursePrescriptions/{id}', [NurseprescriptionController::class, 'show']);
    Route::post('/updateNursePrescriptions', [NurseprescriptionController::class, 'update']);
    Route::delete('deleteNursePrescriptions/{id}', [NurseprescriptionController::class, 'destroy']);
    Route::post('/updateNurPrescription/{id}', [NurseprescriptionController::class, 'updatePrescription']);
    //patientservicesdetail controller
    Route::get('/viewPatientServiceDetails', [PatientservicesdeatailController::class, 'index']);
    Route::post('/createPatientServiceDetails', [PatientservicesdeatailController::class, 'store']);
    Route::get('/showPatientServiceDetails/{id}', [PatientservicesdeatailController::class, 'show']);
    Route::post('/updatePatientServiceDetails', [PatientservicesdeatailController::class, 'update']);
    Route::delete('/deletePatientServiceDetails/{id}', [PatientservicesdeatailController::class, 'destroy']);
    //role controller
    Route::get('/viewRole', [RoleController::class, 'index']);
    Route::post('/createRole', [RoleController::class, 'store']);
    Route::get('/showRole/{id}', [RoleController::class, 'show']);
    Route::post('/updateRole', [RoleController::class, 'update']);
    Route::delete('/deleteRole/{id}', [RoleController::class, 'destroy']);
    Route::post('/updatePassword', [AuthController::class, 'updatePassword']);
    //notification controller
    
    Route::get('/NotificationAll', [NotificationController::class, 'NotificationAll']);
    Route::post('/adminReadNotification',[NotificationController::class,'adminReadNotification']);
    Route::get('/userReadNotification/{id}',[NotificationController::class,'userReadNotification']);
   Route::delete('/userNotificationDelete/{id}', [NotificationController::class, 'userNotificationDelete']);
   Route::get('/AdmindeleteNotification',[NotificationController::class,'adminDeleteNotification']);

//    Route::get('/allusers', [ChatController::class, 'allUsers'])->name('all.Users');
   Route::post('/allMessages', [ChatController::class, 'allMessages']);
    Route::post('/sendMessage', [ChatController::class, 'sendMessage']);
    Route::get('/searchUser/{name}', [ChatController::class, 'searchUser'])->name('search.user');
    Route::get('/unreadMessages', [ChatController::class, 'unreadMessages']);
    Route::post('/updateMessages', [ChatController::class, 'updateMessages']);

    Route::post('/getAllUsers',[ChatController::class,'getAllUsers'])->name('getalluser');
    Route::post('/addFriend',[ChatController::class,'addFriend'])->name('addFriend');
    Route::post('/confirm/{id}',[ChatController::class,'confirm'])->name('confirm');
    Route::post('/removeReceiverRequest/{id}',[ChatController::class,'removeReceiverRequest'])->name('removeReceiverRequest');
    Route::post('cancelRequest/{id}', [ChatController::class, 'cancelRequest']);
    Route::get('/allFriends',[ChatController::class,'allFriends'])->name('allfriends');
    Route::get('unfriend/{id}', [ChatController::class, 'unfriend'])->name('unfriend');
    Route::post('deleteSingleChatMessage/{id}', [ChatController::class, 'deleteSingleChatMessage'])->name('deleteSingleChatMessage');
    Route::post('/editMessage', [ChatController::class, 'editMessage']);

//chat groupcontoller
    Route::get('/allUsers', [GroupController::class, 'allUsers'])->name('allUsers');
    Route::post('/createGroup', [GroupController::class, 'createGroup'])->name('createGroup');
    Route::get('/allParticpants', [GroupController::class, 'allParticpants'])->name('allParticpants');

    Route::post('getGroupMessages/{group_id}', [GroupController::class, 'getGroupMessages']);
    Route::post('/sendGroupMessage', [GroupController::class, 'sendGroupMessage'])->name('sendGroupMessage');
    Route::post('/updateGroupMessage', [GroupController::class, 'updateGroupMessage'])->name('updateGroupMessage');
    Route::post('/deleteGroupMessage/{id}', [GroupController::class, 'deleteGroupMessage'])->name('deleteGroupMessage');
    Route::post('/removeGroup/{id}', [GroupController::class, 'removeGroup'])->name('removeGroup');
    Route::post('/editGroupMessage', [GroupController::class, 'editGroupMessage'])->name('editGroupMessage');




});


   
//    Route::get('/chatdashboard/{id}', [ChatController::class, 'user'])->name('user');
//    Route::get('/messages', [ChatController::class, 'getMessages']);




