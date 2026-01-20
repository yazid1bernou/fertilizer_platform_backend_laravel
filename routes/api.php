<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');  

Route::post('/login' ,  [AuthController::class , 'login']);

Route::post('/farmer/verify-identity' , [FarmerController::class , 'verifyIdentity']);
Route::post('/farmer/register-farmer'  , [FarmerController::class , 'register']) ;


