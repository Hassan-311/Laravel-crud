<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/user', [UserController::class , 'show'])->name('Users.adduser');
Route::post('/adduser', [UserController::class , 'add_user']);
Route::get('/allusers', [UserController::class, 'fetch'])->name('Users.fetchuser');
Route::get('/edit/{id}',[UserController::class, 'edituser']);
Route::post('/editdata/{id}',[UserController::class, 'edit_data']);
Route::get('/deleteuser/{id}',[UserController::class, 'delete']);
