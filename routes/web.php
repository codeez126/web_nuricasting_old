<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FirebaseController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();
// Event App Start
Route::middleware(['user', 'fireauth'])->group(function () {
    // Route::get('/home/customer', [App\Http\Controllers\HomeController::class, 'customer'])->middleware('user','fireauth');
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/get/users', [FirebaseController::class, 'getUsers']);
    Route::get('/get/groups', [FirebaseController::class, 'getGroups']);
    Route::post('/create/group', [FirebaseController::class, 'createGroup']);
    Route::post('/delete/group', [FirebaseController::class, 'deleteGroup']);
    Route::resource('/home/profile', App\Http\Controllers\Auth\ProfileController::class);

    Route::post('public/newevent/', [App\Http\Controllers\HomeController::class, 'create_events'])->name('newevent');
    Route::post('public/newcoupon/', [App\Http\Controllers\HomeController::class, 'create_coupon']);
    Route::post('public/edit-event/', [App\Http\Controllers\HomeController::class, 'edit_event'])->name('edit-event');
    Route::post('public/update-event/', [App\Http\Controllers\HomeController::class, 'update_event'])->name('update-event');
    Route::post('public/reject_user/', [App\Http\Controllers\HomeController::class, 'reject_user']);
    Route::post('public/accept_user/', [App\Http\Controllers\HomeController::class, 'accept_user']);
    Route::post('public/custom_username/', [App\Http\Controllers\HomeController::class, 'custom_username']);
    Route::post('public/users-event/', [App\Http\Controllers\HomeController::class, 'user_event'])->name('users-event');
    Route::post('public/reject_user_for_event/', [App\Http\Controllers\HomeController::class, 'reject_user_for_event']);
    Route::post('public/accept_user_for_event/', [App\Http\Controllers\HomeController::class, 'accept_user_for_event']);
    Route::post('public/delete_coupon/', [App\Http\Controllers\HomeController::class, 'delete_coupon']);
    Route::get('public/joined_user_pdf/', [App\Http\Controllers\HomeController::class, 'joined_user_pdf']);
    Route::get('public/joined_paid_user_pdf/', [App\Http\Controllers\HomeController::class, 'joined_user_paid_pdf']);
    Route::get('public/joined_unpaid_user_pdf/', [App\Http\Controllers\HomeController::class, 'joined_user_unpaid_pdf']);
    Route::post('public/paidToUser/', [App\Http\Controllers\HomeController::class, 'paid_to_user']);
    Route::post('public/askDocuments/', [App\Http\Controllers\HomeController::class, 'ask_documents']);

    Route::get('public/joined_user_pdf_view/', [App\Http\Controllers\HomeController::class, 'joined_user_pdf_view']);
    Route::get('public/payment_user_pdf/', [App\Http\Controllers\HomeController::class, 'payment_users_pdf']);
    Route::get('public/paid_user_pdf/', [App\Http\Controllers\HomeController::class, 'paid_users_pdf']);
    Route::get('public/user_event_requests_pdf/', [App\Http\Controllers\HomeController::class, 'user_event_request_pdf']);
    Route::post('public/get_user_available/', [App\Http\Controllers\HomeController::class, 'get_users_available']);
    // Route::get('/public/confirm-driver/{id}', [App\Http\Controllers\HomeController::class, 'ConfirmDriver'])->name('confirm-driver')->middleware('user','fireauth');
    // Route::get('/public/confirm-ride/{id}', [App\Http\Controllers\HomeController::class, 'ConfirmRide'])->name('confirm-ride')->middleware('user','fireauth');

    // Event App End
    Route::post('/public/get_mesg/', [App\Http\Controllers\HomeController::class, 'ConfirmRide']);
    Route::post('/public/admin-takeit/', [App\Http\Controllers\HomeController::class, 'AdminTakeIt']);

    Route::post('/public/confirm-driver/', [App\Http\Controllers\HomeController::class, 'ConfirmDriver']);
    Route::post('/public/update-priceByCity/', [App\Http\Controllers\HomeController::class, 'updatePriceByCity']);
    Route::post('/public/get_filter_user/', [App\Http\Controllers\HomeController::class, 'getFilterUsers']);
});
Route::middleware(['fireauth'])->group(function () {
    Route::get('/email/verify', [App\Http\Controllers\Auth\ResetController::class, 'verify_email'])->name('verify');
});
// Route::group(['middleware' => 'auth:api'], function () {});

Route::post('login/{provider}/callback', 'Auth\LoginController@handleCallback');

Route::resource('/password/reset', App\Http\Controllers\Auth\ResetController::class);

Route::resource('/img', App\Http\Controllers\ImageController::class);
