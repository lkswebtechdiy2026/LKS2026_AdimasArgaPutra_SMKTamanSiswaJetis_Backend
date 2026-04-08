<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusinessVerifController;
use App\Http\Controllers\FinancingApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Auth
Route::get('/users', [AuthController::class, 'index']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

//Business
Route::get('/business-verifications', [BusinessVerifController::class, 'index']);
Route::post('/business-verifications', [BusinessVerifController::class, 'store']);
// Route::patch('/business-verifications/{id}/approve')

//Financing
Route::get('/financing-applications', [FinancingApplication::class, 'index']);
