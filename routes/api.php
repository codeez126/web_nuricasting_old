<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FirebaseController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
Route::middleware(['user', 'fireauth'])->group(function () {
    Route::get('/get/users', [FirebaseController::class, 'getUsers']);
});

Route::post('send/otp',[LoginController::class,'sendOtp']);
Route::post('verify/otp',[LoginController::class,'verifyOtp']);

