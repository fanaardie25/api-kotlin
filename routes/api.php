<?php

use App\Http\Controllers\api\JobController;
use App\Http\Controllers\api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login',[UserController::class,'login']);
Route::post('/register',[UserController::class,'register']);

Route::get('/jobs',[JobController::class,'index']);