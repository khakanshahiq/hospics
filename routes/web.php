<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\UserController;
Route::get('/', function () {
    return view('welcome');
});
// Route::get('/chat_messages', function () {
//     return view('chat.chat_messages');
// });
route::get('/login',[UserController::class,'login'])->name('login');
route::get('/users',[UserController::class,'Users'])->name('users');

route::get('/dashboard',[UserController::class,'dashboard'])->name('dashboard');
route::get('/index',[UserController::class,'index'])->name('index');
route::get('/chat',[UserController::class,'chat'])->name('chat');

route::post('/add/chat',[UserController::class,'store'])->name('store');
route::get('/add/group',[UserController::class,'addGroup'])->name('addGroup');



