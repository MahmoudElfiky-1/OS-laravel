<?php

use App\Http\Controllers\userController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/users',[userController::class,'index']);
// Route::get('/users/create',[userController::class,'create']);
// Route::post('/users',[userController::class,'store']);
// Route::get('/users/{id}',[userController::class,'show']);
// Route::get('/users/{id}/edit',[userController::class,'edit']);
// Route::put('/users/{id}',[userController::class,'update']);
// Route::delete('/users/{id}',[userController::class,'destroy']);

Route::resource('users',userController::class);

