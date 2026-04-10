<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('home', fn() => view('components.home'))->middleware('auth')->name('home');

//auth routes
route::get('register',[AuthController::class,'showRegisterForm'])->name('showRegister')->middleware('guest');
route::post('register',[AuthController::class,'register'])->name('register');

//login routes
route::get('login',[AuthController::class,'showLoginForm'])->name('showLogin')->middleware('guest');
route::post('login',[AuthController::class,'login'])->name('login');
route::post('logout',[AuthController::class,'logout'])->name('logout')->middleware('auth');
